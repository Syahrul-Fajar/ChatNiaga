<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Services\ChatbotDatabaseService;

class ChatbotController extends Controller
{
    protected $dbService;

    public function __construct(ChatbotDatabaseService $dbService)
    {
        $this->dbService = $dbService;
    }

    public function chat(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
            'chat_session_id' => 'nullable|string' 
        ]);

        $message = $request->input('message');
        $chatSessionId = $request->input('chat_session_id', 'default');
        $apiKey = config('gemini.api_key');

        if (!$apiKey) {
            Log::error('Gemini API key not configured');
            return response()->json([
                'success' => false,
                'message' => 'Maaf, layanan chatbot sedang tidak tersedia. Silakan coba lagi nanti.'
            ]);
        }

        try {
            $userId = auth()->id();
            $history = session()->get("chatbot_history.{$chatSessionId}", []);

            // Step 1: Analyze Intent using Gemini (with history for context)
            $intentData = $this->analyzeIntent($message, $history, $apiKey);
            
            // Step 2: Fetch Data from DB based on Intent
            $dbContext = '';
            if ($intentData && isset($intentData['intent']) && $intentData['intent'] !== 'general_chat') {
                $dbData = $this->dbService->getIntentData($intentData['intent'], $intentData['parameters'] ?? []);
                
                if ($dbData) {
                    $formattedData = $this->formatDbDataForContext($dbData, $intentData['intent']);
                    $dbContext = "Data yang ditemukan dari database untuk konteks '{$intentData['intent']}':\n" . $formattedData;
                }
            }

            // Step 3: Generate Final Response
            $contents = $this->buildConversationContents($message, $chatSessionId, $dbContext);

            $response = Http::timeout(30)->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key={$apiKey}", [
                'contents' => $contents
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $reply = $data['candidates'][0]['content']['parts'][0]['text'] ?? 'Maaf, saya tidak dapat memproses pesan Anda saat ini.';
                $reply = trim($reply);

                $this->saveToConversationHistory($chatSessionId, $message, $reply);

                return response()->json([
                    'success' => true,
                    'message' => $reply,
                    'has_database_context' => !empty($dbContext)
                ]);
            } else {
                Log::error('Gemini API error: ' . $response->body());
                return response()->json([
                    'success' => false,
                    'message' => 'Maaf, terjadi kesalahan pada sistem. Silakan coba lagi nanti.'
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Chatbot error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Maaf, layanan chatbot sedang mengalami gangguan. Silakan coba lagi nanti.'
            ]);
        }
    }

    private function analyzeIntent($message, $history, $apiKey)
    {
        // Format recent history for context (last 5 messages)
        $recentHistory = array_slice($history, -5);
        $historyContext = "";
        foreach ($recentHistory as $msg) {
            $role = $msg['role'] == 'user' ? 'User' : 'Assistant';
            $historyContext .= "$role: {$msg['content']}\n";
        }

        $prompt = "Analisis pesan terakhir pengguna berdasarkan konteks percakapan sebelumnya. Tentukan intent (tujuan) serta parameter yang relevan untuk e-commerce.
        
        Daftar Intent:
        - latest_products: Menanyakan produk terbaru/new arrivals.
        - best_sellers: Menanyakan produk terlaris/populer/trending.
        - search_product: Mencari produk spesifik, kategori, atau rekomendasi. Parameter: 'query' (kata kunci). Jika user menjawab pertanyaan 'produk apa?', ini masuk sini.
        - product_detail: Menanyakan detail/harga/spesifikasi produk tertentu. Parameter: 'product_name'.
        - check_stock: Menanyakan stok/ketersediaan produk tertentu. Parameter: 'product_name'.
        - order_tracking: Melacak status pesanan. Parameter: 'order_number'.
        - general_chat: Sapaan, pertanyaan umum, atau jika butuh klarifikasi lebih lanjut.
        
        Konteks Percakapan:
        {$historyContext}
        
        Pesan Terakhir Pengguna: \"{$message}\"
        
        Kembalikan HANYA format JSON valid (tanpa markdown ```json):
        {
            \"intent\": \"nama_intent\",
            \"parameters\": {
                \"query\": \"...\",
                \"product_name\": \"...\",
                \"order_number\": \"...\"
            }
        }";

        try {
            $response = Http::timeout(10)->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key={$apiKey}", [
                'contents' => [
                    ['parts' => [['text' => $prompt]]]
                ],
                'generationConfig' => [
                    'temperature' => 0.1,
                    'responseMimeType' => 'application/json'
                ]
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $text = $data['candidates'][0]['content']['parts'][0]['text'] ?? '{}';
                $text = str_replace(['```json', '```'], '', $text);
                return json_decode($text, true);
            }
        } catch (\Exception $e) {
            Log::error('Intent Analysis Error: ' . $e->getMessage());
        }

        return ['intent' => 'general_chat'];
    }

    private function formatDbDataForContext($data, $intent)
    {
        if (is_iterable($data)) {
            if ($data->isEmpty()) return "Tidak ada data ditemukan.";
            
            $output = "";
            $count = 1;
            foreach ($data as $item) {
                $name = $item->title ?? $item->name ?? 'Produk';
                $price = isset($item->price) ? "Rp " . number_format($item->price, 0, ',', '.') : '';
                $stock = $item->quantity ?? 'N/A';
                $desc = \Illuminate\Support\Str::limit($item->description ?? '', 100);
                
                $image = null;
                if ($item->media && $item->media->formated_image) {
                    $image = $item->media->formated_image;
                }
                
                $output .= "{$count}. $name | Harga: $price | Stok: $stock\n";
                if ($image) {
                    $output .= "   Image: $image\n";
                }
                $count++;
            }
            return $output;
        } elseif ($data instanceof \Illuminate\Database\Eloquent\Model) {
             // Check if it's a Product or Order
             if ($data instanceof \App\Models\Product) {
                 $name = $data->title ?? $data->name ?? 'Produk';
                 $price = isset($data->price) ? "Rp " . number_format($data->price, 0, ',', '.') : '';
                 $stock = $data->quantity ?? 'N/A';
                 $status = isset($data->status) ? "Status: " . $data->status : '';
                 $desc = $data->description ?? '';
                 
                 $image = null;
                 if ($data->media && $data->media->formated_image) {
                     $image = $data->media->formated_image;
                 }
                 
                 $output = "Nama: $name\nHarga: $price\nStok: $stock\nStatus: $status\nDeskripsi: $desc";
                 if ($image) {
                     $output .= "\nImage: $image";
                 }
                 return $output;
             } elseif ($data instanceof \App\Models\ProductPurchaseInfo) {
                 $statusText = \App\Models\Order::getStatus($data->status);
                 $total = "Rp " . number_format($data->total, 0, ',', '.');
                 $date = $data->created_at ? $data->created_at->format('d M Y H:i') : '-';
                 $orderNumber = $data->order_number;
                 
                 $items = "";
                 if ($data->productPurchaseDetails) {
                     foreach ($data->productPurchaseDetails as $detail) {
                         $items .= "- {$detail->product_name} (Qty: {$detail->quantity})\n";
                     }
                 }
                 
                 $shipping = "";
                 if ($data->shippingInformation) {
                     $shipping = "Alamat: " . $data->shippingInformation->address . ", " . $data->shippingInformation->state . " " . $data->shippingInformation->zipCode;
                 }
                 
                 return "Order #$orderNumber\nStatus: $statusText\nTotal: $total\nTanggal: $date\n\nItem:\n$items\n$shipping";
             }
        }
        
        return json_encode($data);
    }

    private function buildConversationContents($currentMessage, $chatSessionId, $dbContext = '')
    {
        $systemPrompt = "Anda adalah customer service di ChatNiaga AI. 
        Tugas anda:
        1. Jawab pertanyaan seputar produk, pesanan, dan layanan.
        2. PENTING: Gunakan bahasa Indonesia yang ramah dan sopan.
        3. PENTING: JANGAN gunakan format Markdown bold (tanda bintang ganda **) karena sistem tampilan tidak mendukungnya. Gunakan teks biasa.
        4. Jika menyajikan daftar produk, gunakan nomor (1. 2. 3.) dan baris baru (enter) agar rapi dan enak dibaca.
        5. Jika data produk tersedia, sampaikan nama, harga, dan stok dengan jelas.
        6. Jika ada URL gambar (Image: ...), TAMPILKAN gambar tersebut menggunakan format Markdown image: ![Nama Produk](url). Ini akan dirender sebagai gambar oleh sistem.
        
        Contoh format yang benar:
        Berikut adalah produk rekomendasi kami:
        1. Sepatu Nike - Rp 500.000 (Stok: 5)
        ![Sepatu Nike](https://example.com/image.jpg)
        
        2. Baju Adidas - Rp 200.000 (Stok: 10)
        ![Baju Adidas](https://example.com/image2.jpg)
        ";

        if (!empty($dbContext)) {
            $systemPrompt .= "\n\nData Real-time dari Database:\n" . $dbContext;
            $systemPrompt .= "\n\nGunakan data di atas untuk menjawab. Jika stok kosong atau sedikit, informasikan ke user.";
        }
        
        $contents = [];
        $history = session()->get("chatbot_history.{$chatSessionId}", []);

        // Add System Prompt at the beginning
        // For Gemini API, system instructions are often better placed in the first 'user' turn or system instruction parameter (if supported by client lib, here we append to history).
        // But to keep context clean, we'll pretend the system prompt is context for the current turn.
        
        // Reconstruct history for the API call
        foreach ($history as $item) {
            if ($item['role'] === 'user') {
                $contents[] = [
                    'role' => 'user',
                    'parts' => [
                        ['text' => $item['content']]
                    ]
                ];
            } elseif ($item['role'] === 'assistant') {
                $contents[] = [
                    'role' => 'model',
                    'parts' => [
                        ['text' => $item['content']]
                    ]
                ];
            }
        }

        $currentParts = [];
        
        // If it's the start, prepend system prompt. 
        // If mid-conversation, we still need to enforce the "No Markdown" rule strongly, so we prepend it to the current message hiddenly.
        $instruction = $systemPrompt;
        
        if (empty($history)) {
             $finalMessage = $instruction . "\n\nPertanyaan pengguna: " . $currentMessage;
        } else {
             // Re-inject formatting instruction to ensure adherence
             $finalMessage = "Ingat: Jangan pakai bold (**), gunakan list angka dan baris baru.\n\n" . $instruction . "\n\nPertanyaan pengguna: " . $currentMessage;
        }

        $contents[] = [
            'role' => 'user',
            'parts' => [['text' => $finalMessage]]
        ];

        return $contents;
    }

    private function saveToConversationHistory($chatSessionId, $userMessage, $assistantMessage)
    {
        $history = session()->get("chatbot_history.{$chatSessionId}", []);

        $history[] = [
            'role' => 'user',
            'content' => $userMessage,
            'timestamp' => now()->toIso8601String()
        ];

        $history[] = [
            'role' => 'assistant',
            'content' => $assistantMessage,
            'timestamp' => now()->toIso8601String()
        ];

        if (count($history) > 40) {
            $history = array_slice($history, -40);
        }

        session()->put("chatbot_history.{$chatSessionId}", $history);
    }

    public function clearChat()
    {
        return response()->json([
            'success' => true,
            'message' => 'Chat berhasil dibersihkan.'
        ]);
    }

    public function textToSpeech(Request $request)
    {
        $request->validate([
            'text' => 'required|string|max:5000',
            'voice_id' => 'nullable|string'
        ]);

        $text = $request->input('text');
        $voiceId = $request->input('voice_id', 'RWiGLY9uXI70QL540WNd'); // Default voice ID
        $apiKey = config('elevenlabs.api_key');

        if (!$apiKey) {
            Log::error('ElevenLabs API key not configured');
            return response()->json([
                'success' => false,
                'message' => 'Maaf, layanan text-to-speech sedang tidak tersedia (API Key missing).'
            ], 500);
        }

        try {
            $response = Http::timeout(30)->withHeaders([
                'xi-api-key' => $apiKey,
                'Content-Type' => 'application/json',
                'Accept' => 'audio/mpeg'
            ])->post("https://api.elevenlabs.io/v1/text-to-speech/{$voiceId}", [
                'text' => $text,
                'model_id' => 'eleven_multilingual_v2',
                'voice_settings' => [
                    'stability' => 0.5, 
                    'similarity_boost' => 0.75,
                    'style' => 0.06,
                    'use_speaker_boost' => true
                ]
            ]);

            if ($response->successful()) {
                return response($response->body())
                    ->header('Content-Type', 'audio/mpeg')
                    ->header('Content-Disposition', 'inline; filename="speech.mp3"');
            } else {
                Log::error('ElevenLabs API error: ' . $response->body());
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal memproses audio dari layanan eksternal.'
                ], 500);
            }

        } catch (\Exception $e) {
            Log::error('ElevenLabs TTS error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Maaf, layanan text-to-speech sedang tidak tersedia.'
            ], 500);
        }
    }

    public function getVoices()
    {
        try {
            $apiKey = config('elevenlabs.api_key');

            if (!$apiKey) {
                Log::error('ElevenLabs API key not configured');
                return response()->json([
                    'success' => false,
                    'message' => 'ElevenLabs API key tidak dikonfigurasi.'
                ], 500);
            }

            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'xi-api-key' => $apiKey,
                'Content-Type' => 'application/json'
            ])->get('https://api.elevenlabs.io/v1/voices');

            if ($response->successful()) {
                $data = $response->json();
                return response()->json([
                    'success' => true,
                    'voices' => $data['voices'] ?? []
                ]);
            } else {
                Log::error('ElevenLabs API error: ' . $response->body());
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal mengambil daftar suara dari ElevenLabs.'
                ], 500);
            }
        } catch (\Exception $e) {
            Log::error('ElevenLabs get voices error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Tidak dapat mengambil daftar suara.'
            ], 500);
        }
    }

    public function chatPage()
    {
        return view('themes.light.pages.ai-chat');
    }

    public function speechToText(Request $request)
    {
        $request->validate([
            'audio' => 'required|file|mimes:webm,mp3,wav,ogg,m4a'
        ]);

        try {
            $file = $request->file('audio');
            $apiKey = config('gemini.api_key');

            if (!$apiKey) {
                return response()->json([
                    'success' => false,
                    'message' => 'Maaf, layanan speech-to-text sedang tidak tersedia.'
                ], 500);
            }
           
            $audioContent = base64_encode(file_get_contents($file->getRealPath()));
           
            $mimeType = match ($file->getClientOriginalExtension()) {
                'webm' => 'audio/webm',
                'mp3' => 'audio/mpeg',
                'wav' => 'audio/wav',
                'ogg' => 'audio/ogg',
                'm4a' => 'audio/mp4',
                default => $file->getClientMimeType()
            };

            $response = Http::timeout(60)->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key={$apiKey}", [
                'contents' => [
                    [
                        'parts' => [
                            [
                                'inline_data' => [
                                    'mime_type' => $mimeType,
                                    'data' => $audioContent
                                ]
                            ],
                            [
                                'text' => 'Dengarkan audio ini dan transkripsi ke dalam teks bahasa Indonesia. Hanya keluarkan teks transkripsi tanpa penjelasan lain.'
                            ]
                        ]
                    ]
                ]
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $transcription = $data['candidates'][0]['content']['parts'][0]['text'] ?? '';

                return response()->json([
                    'success' => true,
                    'transcription' => trim($transcription)
                ]);
            } else {
                Log::error('Gemini STT error: ' . $response->body());
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal memproses audio.'
                ], 500);
            }
        } catch (\Exception $e) {
            Log::error('Speech-to-text error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses audio: ' . $e->getMessage()
            ], 500);
        }
    }
}
