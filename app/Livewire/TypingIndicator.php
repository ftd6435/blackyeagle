<?php

namespace App\Livewire;

use Livewire\Component;

class TypingIndicator extends Component
{
    public $showTyping = false;

    public function render()
    {
        return view('livewire.typing-indicator', [
            'showTyping' => $this->showTyping,
        ]);
    }
}
