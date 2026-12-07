<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\DB;

class LogUserLogin
{
    public function handle(Login $event): void
    {
        DB::table('activity_logs')->insert([
            'user_id' => $event->user->getAuthIdentifier(),
            'action'  => 'login',
        ]);
    }
}