<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatbotSubscriptionController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('themes.light.pages.chatbot-subscription', compact('user'));
    }

    public function subscribe(Request $request)
    {
        $request->validate([
            'package_id' => 'required',
            'package_name' => 'required',
            'price' => 'required|numeric',
        ]);

        // Simulasi proses pembayaran
        // Dalam implementasi nyata, ini akan memotong saldo user di DB
        // $user = Auth::user();
        // if ($user->balance < $request->price) {
        //     return response()->json([
        //         'success' => false,
        //         'message' => 'Saldo tidak mencukupi'
        //     ]);
        // }
        
        // Simulasi delay processing
        sleep(2);

        return response()->json([
            'success' => true,
            'message' => 'Berhasil berlangganan paket ' . $request->package_name
        ]);
    }
}
