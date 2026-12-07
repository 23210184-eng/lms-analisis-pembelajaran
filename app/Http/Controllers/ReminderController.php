<?php

namespace App\Http\Controllers;

use App\Models\Reminder;
use Illuminate\Support\Facades\Auth;

class ReminderController extends Controller
{
    public function read(Reminder $reminder)
    {
        abort_unless($reminder->user_id === Auth::id(), 403);

        $reminder->update(['read_at' => now()]);

        return back();
    }
}
