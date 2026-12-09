{{-- One form field of a landing page section. Expects $field, $model, $value and $wide. --}}
@php($help = $field['help'] ?? null)
<div @class(['sm:col-span-2' => $wide])>
    @if ($field['type'] === 'icon')
        <x-admin.icon-select wire:model.live="{{ $model }}" :value="$value" :label="$field['label']" />
    @elseif ($field['type'] === 'projects')
        <flux:checkbox.group wire:model="{{ $model }}" :label="$field['label']">
            <div class="flex flex-wrap gap-x-6 gap-y-2">
                @foreach ($projectOptions as $key => $name)
                    <flux:checkbox :value="$key" :label="$name" />
                @endforeach
            </div>
        </flux:checkbox.group>
    @else
        <flux:field>
            <flux:label>{{ $field['label'] }}</flux:label>
            @if (in_array($field['type'], ['textarea', 'lines'], true))
                <flux:textarea wire:model="{{ $model }}" :rows="$field['type'] === 'lines' ? 5 : 3" resize="vertical" />
            @else
                <flux:input wire:model="{{ $model }}" />
            @endif
            <flux:error :name="$model" />
            @if ($help)
                <flux:description>{{ $help }}</flux:description>
            @endif
        </flux:field>
    @endif
</div>
