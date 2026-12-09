<?php

namespace App\Livewire\Admin\Auth;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;

/** Choosing a new password, from a "forgot password" e-mail or a team invitation. */
#[Layout('layouts::auth')]
#[Title('Set your password')]
class ResetPassword extends Component
{
    #[Locked]
    public string $token = '';

    #[Locked]
    public bool $invite = false;

    public string $email = '';

    public string $password = '';

    public string $password_confirmation = '';

    public function mount(string $token): void
    {
        $this->token = $token;
        $this->email = (string) request()->query('email', '');
        $this->invite = request()->boolean('invite');
    }

    public function save(): void
    {
        $this->validate([
            'email' => 'required|string|email',
            'password' => ['required', 'string', 'confirmed', PasswordRule::min(10)],
        ]);

        // Someone who has not accepted their invitation yet gets the longer-lived invitation link.
        $pending = User::where('email', $this->email)->first()?->isPending();

        $status = Password::broker($pending ? 'invites' : null)->reset(
            ['email' => $this->email, 'password' => $this->password, 'token' => $this->token],
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => $password,
                    'remember_token' => Str::random(60),
                    'email_verified_at' => $user->email_verified_at ?? now(),
                ])->save();

                event(new PasswordReset($user));
            },
        );

        if ($status !== Password::PASSWORD_RESET) {
            $this->addError('email', $status === Password::INVALID_TOKEN
                ? 'This link has expired or was already used. Ask for a new one.'
                : __($status));

            return;
        }

        $user = User::where('email', $this->email)->firstOrFail();
        Auth::login($user);
        session()->regenerate();
        $user->forceFill(['last_login_at' => now()])->save();

        $this->redirectRoute('admin.dashboard', navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.auth.reset-password');
    }
}
