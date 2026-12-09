<?php

namespace App\Livewire\Admin;

use App\Models\User;
use App\Notifications\TeamInvitation;
use Flux\Flux;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

/** Everyone on the team has full admin access. New members are invited by e-mail. */
#[Layout('layouts::admin')]
#[Title('Team')]
class Team extends Component
{
    public string $name = '';

    public string $email = '';

    /** Invitation link from the last invite, to share another way if e-mail does not arrive. */
    public ?string $inviteLink = null;

    public ?string $invitedName = null;

    public bool $inviteEmailed = false;

    public function invite(): void
    {
        $this->email = Str::lower(trim($this->email));

        $this->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:users,email',
        ], ['email.unique' => 'Someone on the team already uses this e-mail.']);

        $user = User::create([
            'name' => trim($this->name),
            'email' => $this->email,
            'password' => Str::password(40), // unusable until they choose their own
        ]);

        $this->sendInvite($user);
        $this->reset('name', 'email');
        Flux::modal('invite')->close();
    }

    public function resend(int $id): void
    {
        $user = User::findOrFail($id);
        abort_unless($user->isPending(), 404);

        $this->sendInvite($user);
    }

    public function remove(int $id): void
    {
        $user = User::findOrFail($id);

        if ($user->is(auth()->user())) {
            Flux::toast(text: "You can't remove yourself.", variant: 'danger');

            return;
        }

        $user->delete();
        Flux::toast(text: "{$user->name} no longer has access.", variant: 'success');
    }

    private function sendInvite(User $user): void
    {
        $token = Password::broker('invites')->createToken($user);
        $this->inviteLink = route('password.reset', ['token' => $token, 'email' => $user->email, 'invite' => 1]);
        $this->invitedName = $user->name;

        try {
            $user->notify(new TeamInvitation($token, auth()->user()->name));
            $this->inviteEmailed = true;
            Flux::toast(heading: 'Invitation sent', text: "{$user->name} has an e-mail with a link to set a password.", variant: 'success');
        } catch (\Throwable $e) {
            report($e);
            $this->inviteEmailed = false;
            Flux::toast(heading: 'E-mail not sent', text: 'Share the invitation link below instead.', variant: 'warning');
        }
    }

    public function render()
    {
        return view('livewire.admin.team', [
            'users' => User::orderBy('name')->get(),
        ]);
    }
}
