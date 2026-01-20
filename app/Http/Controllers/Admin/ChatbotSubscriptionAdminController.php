<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ChatbotSubscriptionAdminController extends Controller
{
    public function index()
    {
        // Dummy Data Generation
        $users = $this->generateDummyUsers();
        $chartData = $this->generateChartData($users);
        $totalRevenue = $users->sum('price');
        $avgRevenue = $users->avg('price');
        $activeSubscribers = $users->where('days_remaining', '>', 0)->count();

        return view('admin.chatbot.revenue', compact('users', 'chartData', 'totalRevenue', 'avgRevenue', 'activeSubscribers'));
    }

    private function generateDummyUsers()
    {
        // Data Statis (5 User Pro Promo 25500)
        // Sebaran: Pertengahan Oktober - Awal November
        $staticData = [
            // Oct Mid (Active)
            ['Dewi Sartika', 'Pro Promo', 25500, 25, false], // ~25 Oct (Active, expired in 5 days)
            ['Andi Wijaya', 'Pro Promo', 25500, 35, false],  // ~15 Oct (Expired 5 days ago)
            
            // Nov Early (Active)
            ['Siti Aminah', 'Pro Promo', 25500, 15, false],  // ~4 Nov
            ['Budi Santoso', 'Pro Promo', 25500, 12, true],  // ~7 Nov (Impact)
            ['Eko Prasetyo', 'Pro Promo', 25500, 5, true],   // ~14 Nov (Impact)
        ];

        $users = collect();
        $now = Carbon::now();

        foreach ($staticData as $index => $data) {
            $name = $data[0];
            $plan = $data[1];
            $price = $data[2];
            $daysAgo = $data[3];
            $hasImpact = $data[4];

            $purchaseDate = $now->copy()->subDays($daysAgo);
            $expiryDate = $purchaseDate->copy()->addDays(30);
            
            // Calculate days remaining
            $daysRemaining = 0;
            if ($expiryDate->greaterThan($now)) {
                $daysRemaining = $now->diffInDays($expiryDate);
            }
            
            $status = $daysRemaining > 0 ? 'Active' : 'Expired';

            // Impact Metrics (Static)
            $salesIncrease = 0;
            $clicksIncrease = 0;

            if ($hasImpact) {
                if ($index == 3) { // Budi
                    $salesIncrease = 0.5;
                    $clicksIncrease = 85;
                } elseif ($index == 4) { // Eko
                    $salesIncrease = 1.2;
                    $clicksIncrease = 156;
                }
            }
            
            $users->push((object)[
                'id' => $index + 1,
                'name' => $name,
                'email' => strtolower(str_replace(' ', '.', $name)) . '@gmail.com',
                'plan' => $plan,
                'price' => $price,
                'purchase_date' => $purchaseDate->format('d M Y'),
                'purchase_date_raw' => $purchaseDate, 
                'expiry_date' => $expiryDate->format('d M Y'),
                'days_remaining' => (int)$daysRemaining,
                'status' => $status,
                'sales_increase' => number_format($salesIncrease, 1), 
                'clicks_increase' => $clicksIncrease
            ]);
        }
        
        return $users->sortByDesc('purchase_date_raw');
    }

    private function generateChartData($users)
    {
        
        $months = ['September' => 0, 'October' => 0, 'November' => 0];
        
        foreach ($users as $user) {
            $monthName = $user->purchase_date_raw->format('F');
            if (isset($months[$monthName])) {
                $months[$monthName] += $user->price;
            }
        }

        return [
            'categories' => array_keys($months),
            'data' => array_values($months)
        ];
    }
}
