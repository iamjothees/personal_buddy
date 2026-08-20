<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TimerSession;
use App\Events\TimerStateChanged;

class WebhookController extends Controller
{
    public function start(Request $request)
    {
        // Don't start if one is already running/paused
        if (TimerSession::where('status', '!=', 'stopped')->exists()) {
            return response()->json(['message' => 'Session already active']);
        }

        $session = TimerSession::create([
            'status' => 'running',
            'accumulated_time' => 0,
            'last_started_at' => now()->timestamp
        ]);

        $session->logs()->create(['action' => 'Started via MCU']);

        broadcast(new TimerStateChanged('started'));

        return response()->json(['status' => 'started', 'session_id' => $session->id]);
    }

    public function pause(Request $request)
    {
        $session = TimerSession::where('status', 'running')->first();
        if (!$session) return response()->json(['message' => 'No running session']);

        $now = now()->timestamp;
        $accumulated = $session->accumulated_time + ($now - $session->last_started_at);

        $session->update([
            'status' => 'paused',
            'accumulated_time' => $accumulated,
            'last_started_at' => null
        ]);

        $session->logs()->create(['action' => 'Paused via MCU']);

        broadcast(new TimerStateChanged('paused'));

        return response()->json(['status' => 'paused', 'accumulated' => $accumulated]);
    }

    public function resume(Request $request)
    {
        $session = TimerSession::where('status', 'paused')->first();
        if (!$session) return response()->json(['message' => 'No paused session']);

        $session->update([
            'status' => 'running',
            'last_started_at' => now()->timestamp
        ]);

        $session->logs()->create(['action' => 'Resumed via MCU']);

        broadcast(new TimerStateChanged('resumed'));

        return response()->json(['status' => 'resumed']);
    }

    public function stop(Request $request)
    {
        $session = TimerSession::where('status', '!=', 'stopped')->first();
        if (!$session) return response()->json(['message' => 'No active session']);

        $accumulated = $session->accumulated_time;
        if ($session->status === 'running') {
            $accumulated += (now()->timestamp - $session->last_started_at);
        }

        $session->update([
            'status' => 'stopped',
            'accumulated_time' => $accumulated,
            'last_started_at' => null
        ]);

        $totalFormatted = gmdate("H:i:s", $accumulated);
        $session->logs()->create(['action' => "Stopped via MCU (Total: $totalFormatted)"]);

        broadcast(new TimerStateChanged('stopped'));

        return response()->json(['status' => 'stopped', 'total' => $accumulated]);
    }
}
