<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\TimerSession;
use Livewire\WithPagination;

class History extends Component
{
    use WithPagination;

    public function render()
    {
        $sessions = TimerSession::where('status', 'stopped')
            ->with('logs')
            ->orderBy('updated_at', 'desc')
            ->paginate(15);

        return view('livewire.history', [
            'sessions' => $sessions
        ]);
    }
}
