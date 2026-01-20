<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Cache;

class ClearUserIdFromCache
{

    public function handle(Logout $event)
    {
        Cache::forget('auth_user_id');
    }
}
