<?php

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\TracksSaves;
use Flux\Flux;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::admin')]
#[Title('Your account')]
class Account extends Component
{
    use TracksSaves;

    public string $name = '';

    public string $email = '';

    public string $current_password = '';

    public string $password = '';

    public string $password_confirmation = '';

    public function mount(): void
    {
        $this->name = auth()->user()->name;
        $this->email = auth()->user()->email;
    }

    public function saveProfile(): void
    {
        $this->email = Str::lower(trim($this->email));

        $data = $this->validate([
            'name' => 'required|string|max:100',
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore(auth()->id())],
        ]);

        auth()->user()->update($data);
        $this->markSaved('name', 'email');
        Flux::toast(text: 'Your details are saved.', variant: 'success');
    }

    public function savePassword(): void
    {
        $this->validate([
            'current_password' => 'required|current_password',
            'password' => ['required', 'confirmed', Password::min(10)],
        ], [], ['current_password' => 'current password', 'password' => 'new password']);

        auth()->user()->update(['password' => $this->password]);
        $this->reset('current_password', 'password', 'password_confirmation');
        $this->markSaved('current_password', 'password', 'password_confirmation');

        Flux::toast(text: 'Your password is changed.', variant: 'success');
    }

    public function render()
    {
        return view('livewire.admin.account');
    }
}
