<?php

namespace App\Livewire\Components;

use Livewire\Component;
use Livewire\Attributes\On;

class ToastManager extends Component
{
    public $toasts = [];

    #[On('toast')]
    public function addToast($type, $message, $duration = 5000)
    {
        $id = uniqid();
        $this->toasts[] = [
            'id' => $id,
            'type' => $type,
            'message' => $message,
            'duration' => $duration,
            'timestamp' => now(),
        ];

        // Auto-remove after duration using JavaScript timeout
    }

    #[On('remove-toast')]
    public function removeToast($id)
    {
        $this->toasts = array_filter($this->toasts, fn($toast) => $toast['id'] !== $id);
    }

    public function dismissToast($id)
    {
        $this->removeToast($id);
    }

    public function render()
    {
        return view('livewire.components.toast-manager');
    }
}
