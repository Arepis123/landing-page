<div class="max-w-5xl pb-24" x-data="unsavedChanges(['company', 'card'])">
    <x-admin.header heading="Company & card" subheading="Company details appear on the landing page, the business card and progress pages.">
        <x-slot:actions>
            <flux:button :href="route('card')" target="_blank" size="sm" icon="arrow-top-right-on-square">View card</flux:button>
        </x-slot:actions>
    </x-admin.header>

    <div class="flex flex-col gap-6">
        <flux:card class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <div>
                <flux:heading size="lg">Company</flux:heading>
                <flux:text class="mt-1">Enquiries from the contact form are sent to this e-mail address.</flux:text>
            </div>
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:col-span-2">
                <flux:input wire:model="company.name" label="Company name" />
                <flux:input wire:model="company.tagline" label="Tagline" />
                <flux:input wire:model="company.email" type="email" label="E-mail" />
                <flux:input wire:model="company.phone" label="Phone" placeholder="+60 13-262 1525" />
                <flux:input wire:model="company.whatsapp" label="WhatsApp number" description:trailing="Digits only, with country code." />
                <flux:input wire:model="company.location" label="Location" />
                <flux:input wire:model="company.ssm" label="SSM registration" />
                <flux:input wire:model="company.since" type="number" label="In business since" description:trailing="Used for the years figure and {since}." />
            </div>
        </flux:card>

        <flux:card class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <div>
                <flux:heading size="lg">Business card</flux:heading>
                <flux:text class="mt-1">Shown at {{ config('site.domain') }}/card and in the contact file people save to their phone.</flux:text>
            </div>
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:col-span-2">
                <flux:input wire:model="card.name" label="Name" />
                <flux:input wire:model="card.title" label="Job title" />
                <flux:input wire:model="card.linkedin" type="url" label="LinkedIn" placeholder="https://www.linkedin.com/in/…" />
                <flux:input wire:model="card.github" type="url" label="GitHub" placeholder="Optional" />
            </div>
        </flux:card>

        <flux:card class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <div>
                <flux:heading size="lg">Photo</flux:heading>
                <flux:text class="mt-1">Uploads are cropped to a square headshot and a phone banner, keeping the top of the photo. Saved straight away.</flux:text>
            </div>
            <div class="flex flex-col gap-5 sm:flex-row sm:items-start lg:col-span-2">
                <img src="{{ $photoUrl }}" alt="Current card photo" class="size-28 shrink-0 rounded-full object-cover ring-2 ring-brand-500/40">
                <div class="flex min-w-0 flex-1 flex-col gap-3">
                    <flux:file-upload wire:model="photo" accept="image/jpeg,image/png,image/webp">
                        <flux:file-upload.dropzone heading="Drop a photo here or click to choose" text="JPG, PNG or WebP, at least 400 × 400, up to 10 MB" inline with-progress />
                    </flux:file-upload>
                    <flux:error name="photo" />
                    @if ($customPhoto)
                        <div>
                            <flux:button wire:click="resetPhoto" wire:confirm="Go back to the original photo?" size="sm" variant="ghost" icon="arrow-uturn-left">Use the original photo</flux:button>
                        </div>
                    @endif
                </div>
            </div>
        </flux:card>
    </div>

    <div class="fixed inset-x-0 bottom-0 z-10 border-t border-zinc-200 bg-white/90 backdrop-blur lg:start-64 dark:border-white/10 dark:bg-zinc-900/90">
        <div class="mx-auto flex max-w-7xl items-center justify-end gap-3 px-6 py-3 lg:px-8">
            <flux:text size="sm" x-show="dirty" x-cloak>Unsaved changes</flux:text>
            <flux:button wire:click="save" variant="primary" icon="check">Save details</flux:button>
        </div>
    </div>

    <x-admin.unsaved-changes save="save" />
</div>
