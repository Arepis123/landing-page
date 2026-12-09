<?php

namespace App\Livewire\Admin\Enquiries;

use App\Models\Enquiry;
use Flux\Flux;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts::admin')]
#[Title('Enquiries')]
class Index extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: 'all')]
    public string $filter = 'all';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedFilter(): void
    {
        $this->resetPage();
    }

    public function markAllRead(): void
    {
        $count = Enquiry::unread()->update(['read_at' => now()]);

        Flux::toast(text: $count ? "Marked {$count} as read." : 'Nothing unread.', variant: 'success');
    }

    public function render()
    {
        $term = trim($this->search);

        $enquiries = Enquiry::query()
            ->when($this->filter === 'unread', fn ($q) => $q->unread())
            ->when($term !== '', fn ($q) => $q->where(fn ($q) => $q
                ->where('name', 'like', "%{$term}%")
                ->orWhere('email', 'like', "%{$term}%")
                ->orWhere('company', 'like', "%{$term}%")
                ->orWhere('phone', 'like', "%{$term}%")
                ->orWhere('message', 'like', "%{$term}%")))
            ->latest()
            ->paginate(20);

        return view('livewire.admin.enquiries.index', [
            'enquiries' => $enquiries,
            'unread' => Enquiry::unread()->count(),
        ]);
    }
}
