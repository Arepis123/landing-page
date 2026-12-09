<?php

namespace App\Livewire\Admin\Enquiries;

use App\Models\Enquiry;
use Flux\Flux;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts::admin')]
class Show extends Component
{
    public Enquiry $enquiry;

    public function mount(Enquiry $enquiry): void
    {
        $this->enquiry = $enquiry;

        if ($enquiry->isUnread()) {
            $enquiry->update(['read_at' => now()]);
        }
    }

    public function markUnread(): void
    {
        $this->enquiry->update(['read_at' => null]);

        Flux::toast(text: 'Marked as unread.');
        $this->redirectRoute('admin.enquiries.index', navigate: true);
    }

    public function delete(): void
    {
        $this->enquiry->delete();

        Flux::toast(text: 'Enquiry deleted.', variant: 'success');
        $this->redirectRoute('admin.enquiries.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.enquiries.show')->title($this->enquiry->name.' · Enquiries');
    }
}
