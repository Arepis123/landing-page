<?php

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\TracksSaves;
use App\Support\CardPhoto;
use App\Support\SiteSettings;
use Flux\Flux;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

/** Company details (used across the site) and the digital business card at /card. */
#[Layout('layouts::admin')]
#[Title('Company & card')]
class Company extends Component
{
    use TracksSaves;
    use WithFileUploads;

    public const COMPANY_FIELDS = ['name', 'tagline', 'email', 'phone', 'whatsapp', 'location', 'ssm', 'since'];

    public const CARD_FIELDS = ['name', 'title', 'linkedin', 'github'];

    public array $company = [];

    public array $card = [];

    public $photo;

    public function mount(): void
    {
        $site = config('site');

        foreach (self::COMPANY_FIELDS as $field) {
            $this->company[$field] = (string) ($site[$field] ?? '');
        }

        foreach (self::CARD_FIELDS as $field) {
            $this->card[$field] = (string) ($site['card'][$field] ?? '');
        }
    }

    public function save(): void
    {
        $this->validate([
            'company.name' => 'required|string|max:100',
            'company.tagline' => 'required|string|max:150',
            'company.email' => 'required|email|max:150',
            'company.phone' => 'required|string|max:30',
            'company.whatsapp' => ['required', 'regex:/^\d{8,15}$/'],
            'company.location' => 'required|string|max:100',
            'company.ssm' => 'required|string|max:60',
            'company.since' => 'required|integer|min:1990|max:'.now()->year,
            'card.name' => 'required|string|max:60',
            'card.title' => 'required|string|max:80',
            'card.linkedin' => 'nullable|url:https|max:255',
            'card.github' => 'nullable|url:https|max:255',
        ], [
            'company.whatsapp.regex' => 'Use digits only, starting with the country code, e.g. 60132621525.',
        ], [
            'company.name' => 'company name', 'company.email' => 'e-mail', 'company.ssm' => 'SSM number',
            'company.since' => 'year', 'card.name' => 'name', 'card.title' => 'job title',
            'card.linkedin' => 'LinkedIn link', 'card.github' => 'GitHub link',
        ]);

        SiteSettings::save(array_merge(array_map('trim', $this->company), [
            'since' => (int) $this->company['since'],
            'card' => array_map(fn ($v) => trim($v) === '' ? null : trim($v), $this->card),
        ]));

        $this->markSaved();
        Flux::toast(heading: 'Saved', text: 'Company and card details are updated across the site.', variant: 'success');
    }

    public function updatedPhoto(): void
    {
        $this->validate(['photo' => 'image|mimes:jpg,jpeg,png,webp|max:10240|dimensions:min_width=400,min_height=400'], [
            'photo.dimensions' => 'The photo must be at least 400 × 400 pixels.',
        ]);

        try {
            CardPhoto::store($this->photo);
        } catch (\Throwable $e) {
            report($e);
            $this->addError('photo', 'That photo could not be processed. Try a JPG or PNG.');

            return;
        } finally {
            $this->photo = null;
        }

        Flux::toast(heading: 'Photo updated', text: 'The card now shows the new photo.', variant: 'success');
    }

    public function resetPhoto(): void
    {
        CardPhoto::reset();
        Flux::toast(text: 'Back to the original photo.', variant: 'success');
    }

    public function render()
    {
        return view('livewire.admin.company', [
            'photoUrl' => CardPhoto::url(),
            'customPhoto' => CardPhoto::isCustom(),
        ]);
    }
}
