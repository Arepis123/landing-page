<?php

namespace App\Livewire\Admin;

use App\Models\Enquiry;
use App\Models\ProgressPage;
use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::admin')]
#[Title('Dashboard')]
class Dashboard extends Component
{
    public function render()
    {
        return view('livewire.admin.dashboard', [
            'unread' => Enquiry::unread()->count(),
            'thisMonth' => Enquiry::where('created_at', '>=', now()->startOfMonth())->count(),
            'latest' => Enquiry::latest()->take(5)->get(),
            'pages' => ProgressPage::with('modules')->latest('updated_at')->get(),
            'team' => User::count(),
        ]);
    }
}
