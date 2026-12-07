<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ActivityController extends Controller
{
    public function heartbeat(Request $request)
    {
        $data = $request->validate([
            'log_id' => ['required', 'integer'],
        ]);

        $updated = DB::table('activity_logs')
            ->where('id', $data['log_id'])
            ->where('user_id', $request->user()->id)
            ->where('action', 'view_material')
            ->where('duration_seconds', '<', 7200)
            ->where('updated_at', '<=', now()->subSeconds(25))
            ->update([
                'duration_seconds' => DB::raw('LEAST(duration_seconds + 30, 7200)'),
                'updated_at' => now(),
            ]);

        if ($updated === 0) {
            $exists = DB::table('activity_logs')
                ->where('id', $data['log_id'])
                ->where('user_id', $request->user()->id)
                ->where('action', 'view_material')
                ->exists();

            if (! $exists) {
                return response()->json(['ok' => false], 404);
            }
        }

        return response()->json(['ok' => true]);
    }
}
