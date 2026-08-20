<?php

namespace App\Livewire;

use Livewire\Component;

class Timer extends Component
{
    public $state = 'stopped'; // stopped, running, paused
    public $logs = [];
    public $accumulatedTime = 0; // in seconds
    public $lastStartTime = null;

    public function start()
    {
        $this->state = 'running';
        $this->lastStartTime = now()->timestamp;
        array_unshift($this->logs, ['action' => 'Started', 'time' => now()->toDateTimeString()]);
    }

    public function pause($currentAccumulated)
    {
        $this->state = 'paused';
        $this->accumulatedTime = $currentAccumulated;
        $this->lastStartTime = null;
        array_unshift($this->logs, ['action' => 'Paused', 'time' => now()->toDateTimeString()]);
    }

    public function resume()
    {
        $this->state = 'running';
        $this->lastStartTime = now()->timestamp;
        array_unshift($this->logs, ['action' => 'Resumed', 'time' => now()->toDateTimeString()]);
    }

    public function stop($currentAccumulated)
    {
        $this->state = 'stopped';
        $this->accumulatedTime = $currentAccumulated;
        $this->lastStartTime = null;
        array_unshift($this->logs, ['action' => 'Stopped (Total: ' . gmdate("H:i:s", $currentAccumulated) . ')', 'time' => now()->toDateTimeString()]);
        $this->accumulatedTime = 0; // Reset after stopping
    }

    public function render()
    {
        return view('livewire.timer');
    }
}
