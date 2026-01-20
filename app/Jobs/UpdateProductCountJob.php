<?php

namespace App\Jobs;

use App\Models\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class UpdateProductCountJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;


    protected $user;
    public function __construct($user)
    {
        $this->user = $user;
    }

    public function handle(): void
    {
        $user = $this->user;

       $numOfProduct =  DB::table('products')->where('vendor_id', $this->user->id)->count();
        $user->product_count = $numOfProduct;
        $user->save();

    }
}
