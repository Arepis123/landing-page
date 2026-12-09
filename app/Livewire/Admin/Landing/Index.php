<?php

namespace App\Livewire\Admin\Landing;

use App\Support\LandingContent;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::admin')]
#[Title('Landing page')]
class Index extends Component
{
    public function render()
    {
        return view('livewire.admin.landing.index', [
            'sections' => LandingContent::sections(),
        ]);
    }
}
