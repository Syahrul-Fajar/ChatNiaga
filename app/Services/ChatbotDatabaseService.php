<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductPurchaseInfo;
use App\Models\ProductMedia;
use App\Models\Category;
use App\Models\ChatMemory;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Session;

class ChatbotDatabaseService
{
    private $queryKeys = [
        'produk' => 'searchProduct',
        'terlaris' => 'getBestSellingProducts',
        'baru' => 'getNewArrivals',
        'kategori' => 'getProductsByCategory',
        'harga' => 'getProductPrice',
        'pesanan' => 'getOrderByNumber',
        'trending' => 'getTrendingProducts',
        'total produk' => 'getTotalProductCount',
        'rata-rata harga' => 'getAverageProductPrice',
        'total pesanan' => 'getTotalOrderCount',
        'pesanan pending' => 'getPendingOrdersCount',
    ];

    private $sessionId;

    public function __construct()
    {
        $this->sessionId = Session::getId();
    }
  
    public function getBestSellingProducts($limit = 5)
    {
        try {
        
            $products = Product::join('product_purchase_infos', 'products.id', '=', 'product_purchase_infos.product_id')
                ->where('products.status', 1)
                ->withSum('variants_price as quantity', 'qty')
                ->with('media')
                ->select('products.id', 'products.title', 'products.price', 'products.compare_price', 'products.slug')
                ->orderBy('product_purchase_infos.created_at', 'DESC')
                ->distinct()
                ->limit($limit)
                ->get();
            
            return $products;
        } catch (\Exception $e) {
           
            return Product::where('status', 1)
                ->withSum('variants_price as quantity', 'qty')
                ->with('media')
                ->select('id', 'title', 'price', 'compare_price', 'slug')
                ->orderBy('created_at', 'DESC')
                ->limit($limit)
                ->get();
        }
    }

 
    public function searchProduct($keyword)
    {
        return Product::where('status', 1)
            ->where(function ($query) use ($keyword) {
                $query->where('title', 'LIKE', "%{$keyword}%")
                    ->orWhere('description', 'LIKE', "%{$keyword}%")
                    ->orWhereHas('category', function($q) use ($keyword) {
                        $q->where('name', 'LIKE', "%{$keyword}%");
                    });
            })
            ->withSum('variants_price as quantity', 'qty')
            ->with('media')
            ->select('id', 'title', 'price', 'compare_price', 'description', 'slug')
            ->limit(5)
            ->get();
    }

   
    public function getProductByName($name)
    {
        return Product::where('status', 1)
            ->where('title', 'LIKE', "%{$name}%")
            ->withSum('variants_price as quantity', 'qty')
            ->with('media')
            ->select('id', 'title', 'price', 'compare_price', 'description', 'slug')
            ->first();
    }

  
    public function getProductPrice($param)
    {
        if (is_numeric($param)) {
            $product = Product::with('media')->find($param);
        } else {
            $product = Product::where('title', 'LIKE', "%{$param}%")->with('media')->first();
        }

        if (!$product) {
            return null;
        }

        return [
            'id' => $product->id,
            'name' => $product->title,
            'price' => $product->price,
            'compare_price' => $product->compare_price,
            'discount_percentage' => $product->product_discount_going,
            'image' => $product->media->formated_image ?? null
        ];
    }

   
  
    public function getNewArrivals($limit = 5)
    {
        return Product::where('status', 1)
            ->orderBy('created_at', 'DESC')
            ->withSum('variants_price as quantity', 'qty')
            ->with('media')
            ->select('id', 'title', 'price', 'compare_price', 'slug')
            ->limit($limit)
            ->get();
    }

 
    public function getProductsByCategory($categoryName = null, $limit = 5)
    {
        if (!$categoryName) {
            return $this->getAllCategories();
        }
        return Product::join('product_categories', 'products.category_id', '=', 'product_categories.id')
            ->where('product_categories.name', 'LIKE', "%{$categoryName}%")
            ->where('products.status', 1)
            ->select('products.id', 'products.title', 'products.price', 'products.compare_price', 'products.slug')
            ->limit($limit)
            ->get();
    }

  
    public function getAllCategories()
    {
        return Category::all(['id', 'name']);
    }

  
    public function getTotalProductCount()
    {
        return Product::where('status', 1)->count();
    }

  
    public function getAverageProductPrice()
    {
        return Product::where('status', 1)->avg('price');
    }

   
    public function getOrderByNumber($orderNumber)
    {
        return ProductPurchaseInfo::where('order_number', $orderNumber)
            ->with(['shippingInformation', 'productPurchaseDetails'])
            ->select('id', 'order_number', 'status', 'total', 'created_at', 'updated_at', 'shipping_information_id')
            ->first();
    }

  
    public function getTotalOrderCount()
    {
        return ProductPurchaseInfo::count();
    }


    public function getPendingOrdersCount()
    {
        return ProductPurchaseInfo::where('status', 0)->count();
    }

 
    public function formatProductForAI(Product $product): array
    {
        $image = null;
        if ($product->media && $product->media->formated_image) {
            $image = $product->media->formated_image;
        }

        return [
            'id' => $product->id,
            'name' => $product->title,
            'price' => 'Rp ' . number_format($product->price, 0, ',', '.'),
            'original_price' => $product->compare_price ? 'Rp ' . number_format($product->compare_price, 0, ',', '.') : null,
            'discount' => $product->product_discount_going . '%',
            'description' => \Illuminate\Support\Str::limit($product->description ?? '', 200),
            'stock' => $product->quantity ?? 'Tidak diketahui',
            'rating' => $product->rating ?? 'Belum ada rating',
            'image' => $image
        ];
    }

  
    public function formatProductsForAI($products): array
    {
        return $products->map(function ($product) {
            return $this->formatProductForAI($product);
        })->toArray();
    }

  
    public function getTrendingProducts($limit = 5)
    {
        return Product::join('product_purchase_infos', 'products.id', '=', 'product_purchase_infos.product_id')
            ->where('products.status', 1)
            ->with('media')
            ->select('products.id', 'products.title', 'products.price')
            ->orderBy('product_purchase_infos.created_at', 'DESC')
            ->distinct()
            ->limit($limit)
            ->get();
    }


   
    public function productExists($productId): bool
    {
        return Product::where('status', 1)->where('id', $productId)->exists();
    }

   
    public function getProductWithImage($productId)
    {
        return Product::where('id', $productId)
            ->where('status', 1)
            ->select('id', 'title', 'price', 'description')
            ->first();
    }


    public function determineKey($question)
    {
        $question = strtolower($question);
        foreach ($this->queryKeys as $key => $method) {
            if (str_contains($question, $key)) {
                return $key;
            }
        }
        return null;
    }

    public function getIntentData($intent, $parameters = [])
    {
        switch ($intent) {
            case 'latest_products':
            case 'new_arrivals':
                return $this->getNewArrivals();
            
            case 'best_sellers':
            case 'trending_products':
                return $this->getBestSellingProducts();
            
            case 'search_product':
            case 'product_recommendation':
                $query = $parameters['query'] ?? $parameters['product_name'] ?? '';
                if (empty($query) || strtolower($query) == 'produk') {
                     return $this->getBestSellingProducts();
                }
                return $this->searchProduct($query);

            case 'product_detail':
            case 'check_price':
            case 'check_stock':
                $name = $parameters['product_name'] ?? $parameters['query'] ?? '';
                return $this->getProductByName($name);

            case 'order_tracking':
            case 'check_order':
                $orderNumber = $parameters['order_number'] ?? '';
                return $this->getOrderByNumber($orderNumber);
                
            case 'all_products':
                return Product::where('status', 1)
                    ->withSum('variants_price as quantity', 'qty')
                    ->with('media')
                    ->select('id', 'title', 'price', 'description')
                    ->limit(20)
                    ->get();

            default:
                return null;
        }
    }

    public function extractParams($question, $key)
    {
        
        if ($key == 'produk') {
            
            $parts = explode('produk', $question);
            return trim($parts[1] ?? '');
        }
        if ($key == 'harga') {
           
            preg_match('/harga (\w+)/', $question, $matches);
            return $matches[1] ?? null;
        }
        if ($key == 'pesanan') {
            preg_match('/pesanan (\w+)/', $question, $matches);
            return $matches[1] ?? null;
        }
        if ($key == 'kategori') {
            $parts = explode('kategori', $question);
            return trim($parts[1] ?? '');
        }
        return null;
    }


    public function formatResponse($data, $key)
    {
        if (!$data) {
            return "Maaf, data tidak ditemukan.";
        }

        switch ($key) {
            case 'produk':
                return $this->formatProductsForAI($data);
            case 'terlaris':
            case 'baru':
            case 'trending':
                return $this->formatProductsForAI($data);
            case 'harga':
                return [
                    'name' => $data['name'],
                    'price' => $data['price'],
                    'compare_price' => $data['compare_price'],
                    'image' => $data['image'] ?? null
                ];
            case 'pesanan':
                $statusText = isset($data->status) ? \App\Models\Order::getStatus($data->status) : 'Unknown';
                $items = $data->productPurchaseDetails ? $data->productPurchaseDetails->map(function($item) {
                    return $item->product_name . ' x' . $item->quantity;
                })->implode(', ') : '';
                
                $shipping = $data->shippingInformation ? $data->shippingInformation->address . ', ' . $data->shippingInformation->state : '';

                return [
                    'order_number' => $data->order_number,
                    'status' => $statusText,
                    'total' => $data->total,
                    'items' => $items,
                    'shipping_address' => $shipping,
                    'date' => $data->created_at ? $data->created_at->format('d M Y') : ''
                ];
            case 'kategori':
                return $this->formatProductsForAI($data);
            case 'total produk':
                return "Total produk: $data";
            case 'rata-rata harga':
                return "Rata-rata harga produk: Rp " . number_format($data, 0, ',', '.');
            case 'total pesanan':
                return "Total pesanan: $data";
            case 'pesanan pending':
                return "Pesanan pending: $data";
            default:
                return $data;
        }
    }


    public function processQuery($question, $userId = null)
    {
        $key = $this->determineKey($question);
        if ($key && isset($this->queryKeys[$key]) && method_exists($this, $this->queryKeys[$key])) {
            $method = $this->queryKeys[$key];
            $params = $this->extractParams($question, $key);

            
            if (in_array($key, ['produk', 'harga', 'pesanan', 'kategori'])) {
                $data = $this->$method($params);
            } else {
                $data = $this->$method();
            }

            $response = $this->formatResponse($data, $key);
            $this->saveMemory($question, is_array($response) ? json_encode($response) : $response, $userId);
            return $response;
        }
        return "Maaf, saya tidak mengerti pertanyaan Anda.";
    }

  
    public function saveMemory($question, $response, $userId = null)
    {
        ChatMemory::create([
            'user_id' => $userId,
            'session_id' => $this->sessionId,
            'question' => $question,
            'response' => $response
        ]);
    }

 
    public function getMemory($limit = 10)
    {
        return ChatMemory::where('session_id', $this->sessionId)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get()
            ->reverse(); 
    }


    public function getContext()
    {
        $memories = $this->getMemory();
        $context = "";
        foreach ($memories as $memory) {
            $context .= "Q: " . $memory->question . "\nA: " . $memory->response . "\n";
        }
        return $context;
    }
}
