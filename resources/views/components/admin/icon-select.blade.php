{{-- Icon picker: a select of App\Support\Icons with a preview of the chosen icon. Pass wire:model.live. --}}
@props(['value' => null, 'label' => null])
@php($preview = in_array($value, \App\Support\Icons::OPTIONS, true) ? $value : 'question-mark-circle')
<flux:field>
    @if ($label)
        <flux:label>{{ $label }}</flux:label>
    @endif
    <div class="flex items-center gap-2">
        <div class="grid size-10 shrink-0 place-items-center rounded-lg bg-brand-500/12 text-brand-700 dark:text-brand-400">
            <flux:icon :icon="$preview" variant="mini" />
        </div>
        <flux:select {{ $attributes }}>
            @foreach (\App\Support\Icons::OPTIONS as $icon)
                <flux:select.option :value="$icon">{{ \App\Support\Icons::label($icon) }}</flux:select.option>
            @endforeach
        </flux:select>
    </div>
    <flux:error :name="$attributes->wire('model')->value()" />
</flux:field>
