<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\TimerSession;
use Livewire\Attributes\On;

class Dashboard extends Component
{
    public $recentSessions = [];

    public function mount()
    {
        $this->loadRecentSessions();
    }

    #[On('timer-stopped')]
    #[On('echo:timer-channel,.TimerStateChanged')]
    public function loadRecentSessions()
    {
        $this->recentSessions = TimerSession::where('status', 'stopped')
            ->orderBy('updated_at', 'desc')
            ->take(3)
            ->get();
    }

    public function render()
    {
        return view('livewire.dashboard');
    }
}
