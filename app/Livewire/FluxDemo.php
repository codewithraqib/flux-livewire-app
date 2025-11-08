<?php

namespace App\Livewire;

use Livewire\Component;

class FluxDemo extends Component
{
    public $name = '';
    public $email = '';
    public $password = '';
    public $message = '';
    public $country = '';
    public $terms = false;
    public $newsletter = false;
    public $plan = 'free';
    public $showModal = false;

    public function simulateLoading()
    {
        sleep(2); // Simulate a loading delay
        session()->flash('message', 'Livewire is working perfectly! The component state was updated successfully.');
    }

    public function render()
    {
        return view('livewire.flux-demo')
            ->layout('layouts.app');
    }
}
