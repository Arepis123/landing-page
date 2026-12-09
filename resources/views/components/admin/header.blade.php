{{-- Page title row for admin screens, with optional buttons on the right. --}}
@props(['heading', 'subheading' => null])
<div {{ $attributes->class('mb-8 flex flex-wrap items-end justify-between gap-4') }}>
    <div class="min-w-0">
        @isset($before)
            <div class="mb-2">{{ $before }}</div>
        @endisset
        <flux:heading size="xl" level="1">{{ $heading }}</flux:heading>
        @if ($subheading)
            <flux:text class="mt-1">{{ $subheading }}</flux:text>
        @endif
    </div>
    @isset($actions)
        <div class="flex flex-wrap items-center gap-2">{{ $actions }}</div>
    @endisset
</div>
