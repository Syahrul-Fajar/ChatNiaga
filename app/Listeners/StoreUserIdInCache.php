<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Auth\Events\Authenticated;
use Illuminate\Support\Facades\Cache;

class StoreUserIdInCache
{

    public function handle(Authenticated $event)
    {
        Cache::put('auth_user_id', $event->user->id, now()->addHours(10));
    }
}
