<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\TimerSession;

class Timer extends Component
{
    public $sessionId = null;
    public $state = 'stopped'; // stopped, running, paused
    public $logs = [];
    public $accumulatedTime = 0; // in seconds
    public $lastStartTime = null;

    public function mount()
    {
        $this->loadActiveSession();
    }

    public function loadActiveSession()
    {
        $session = TimerSession::where('status', '!=', 'stopped')->first();
        
        if ($session) {
            $this->sessionId = $session->id;
            $this->state = $session->status;
            $this->accumulatedTime = $session->accumulated_time;
            $this->lastStartTime = $session->last_started_at;
            $this->fetchLogs();
        } else {
            $this->state = 'stopped';
            $this->accumulatedTime = 0;
            $this->lastStartTime = null;
            $this->sessionId = null;
            $this->logs = [];
        }
    }

    #[Livewire\Attributes\On('echo:timer-channel,.TimerStateChanged')]
    public function syncState()
    {
        $this->loadActiveSession();
        if ($this->state === 'stopped') {
            $this->dispatch('timer-stopped');
        }
    }

    public function fetchLogs()
    {
        if ($this->sessionId) {
            $this->logs = \App\Models\TimerLog::where('timer_session_id', $this->sessionId)
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(fn($log) => [
                    'action' => $log->action,
                    'time' => $log->created_at->format('H:i:s')
                ])
                ->toArray();
        }
    }

    public function start()
    {
        // Validation: Cannot start if there is already an active session
        if (TimerSession::where('status', '!=', 'stopped')->exists()) {
            $this->loadActiveSession();
            return;
        }

        $session = TimerSession::create([
            'status' => 'running',
            'accumulated_time' => 0,
            'last_started_at' => now()->timestamp
        ]);

        $this->sessionId = $session->id;
        $this->state = 'running';
        $this->accumulatedTime = 0;
        $this->lastStartTime = $session->last_started_at;

        $session->logs()->create(['action' => 'Started']);
        $this->fetchLogs();

        broadcast(new \App\Events\TimerStateChanged('started'));
    }

    public function pause($currentAccumulated)
    {
        if (!$this->sessionId) return;
        
        $session = TimerSession::find($this->sessionId);
        
        // Validation: Cannot pause if session is outdated, stopped, or already paused
        if (!$session || $session->status !== 'running') {
            $this->loadActiveSession();
            return;
        }

        $session->update([
            'status' => 'paused',
            'accumulated_time' => (int) $currentAccumulated,
            'last_started_at' => null
        ]);

        $this->state = 'paused';
        $this->accumulatedTime = (int) $currentAccumulated;
        $this->lastStartTime = null;

        $session->logs()->create(['action' => 'Paused']);
        $this->fetchLogs();

        broadcast(new \App\Events\TimerStateChanged('paused'));
    }

    public function resume()
    {
        if (!$this->sessionId) return;
        
        $session = TimerSession::find($this->sessionId);
        
        // Validation: Cannot resume if session is outdated, stopped, or already running
        if (!$session || $session->status !== 'paused') {
            $this->loadActiveSession();
            return;
        }

        $session->update([
            'status' => 'running',
            'last_started_at' => now()->timestamp
        ]);

        $this->state = 'running';
        $this->lastStartTime = $session->last_started_at;

        $session->logs()->create(['action' => 'Resumed']);
        $this->fetchLogs();

        broadcast(new \App\Events\TimerStateChanged('resumed'));
    }

    public function stop($currentAccumulated)
    {
        if (!$this->sessionId) return;
        
        $session = TimerSession::find($this->sessionId);
        
        // Validation: Cannot stop if session is outdated or already stopped
        if (!$session || $session->status === 'stopped') {
            $this->loadActiveSession();
            return;
        }

        $session->update([
            'status' => 'stopped',
            'accumulated_time' => (int) $currentAccumulated,
            'last_started_at' => null
        ]);

        $totalFormatted = gmdate("H:i:s", (int) $currentAccumulated);
        $session->logs()->create(['action' => "Stopped (Total: $totalFormatted)"]);

        $this->state = 'stopped';
        $this->accumulatedTime = 0;
        $this->lastStartTime = null;
        $this->sessionId = null;
        $this->logs = [];

        $this->dispatch('timer-stopped');
        broadcast(new \App\Events\TimerStateChanged('stopped'));
    }

    public function render()
    {
        return view('livewire.timer');
    }
}
