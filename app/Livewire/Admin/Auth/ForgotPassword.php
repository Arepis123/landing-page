<?php

namespace App\Livewire\Admin\Auth;

use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::auth')]
#[Title('Forgot password')]
class ForgotPassword extends Component
{
    public string $email = '';

    public bool $sent = false;

    public function send(): void
    {
        $this->validate(['email' => 'required|string|email']);

        $key = 'forgot-password:'.request()->ip();

        if (! RateLimiter::tooManyAttempts($key, 5)) {
            RateLimiter::hit($key, 600);
            Password::sendResetLink(['email' => $this->email]);
        }

        // Same answer whether or not the address has an account, so the form cannot be used to find accounts.
        $this->sent = true;
    }

    public function render()
    {
        return view('livewire.admin.auth.forgot-password');
    }
}
