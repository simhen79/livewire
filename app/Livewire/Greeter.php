<?php

namespace App\Livewire;

use App\Enums\Greeting;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Greeter extends Component
{
    #[Validate('required|min:2')]
    public string $name = '';
    public string $greeting = '';
    public string $greetingMessage = '';
    public array $greetings = [];

    public function changeGreeting(): void
    {
        $this->reset('greetingMessage');
        $this->validate();
        $this->greetingMessage = "{$this->greeting}, {$this->name}!";
    }

    public function mount(): void
    {
        $this->greetings = Greeting::toArray();
    }

    /*public function updated($property, $value): void
    {
        if ($property === 'name') {
            $this->name = strtolower($value);
        }
    }*/

    public function updatedName($value): void
    {
        $this->greetingMessage = 'POES';
    }



    /*public function rules(): array
    {
        return [
            'name' => 'required|min:2',
        ];
    }*/

    public function render()
    {
        return view('livewire.greeter');
    }
}
