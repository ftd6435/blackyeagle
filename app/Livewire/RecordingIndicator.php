<?php

namespace App\Livewire;

use Livewire\Component;

class RecordingIndicator extends Component
{
    public $showRecording = false;

    public function render()
    {
        return view('livewire.recording-indicator', [
            'showRecording' => $this->showRecording,
        ]);
    }
}
