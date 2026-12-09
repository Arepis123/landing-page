{{-- Move up / move down / remove buttons for a repeating row. --}}
@props(['list', 'index', 'count', 'label' => 'item'])
<div {{ $attributes->class('flex shrink-0 items-center gap-0.5') }}>
    <flux:button wire:click="move('{{ $list }}', {{ $index }}, -1)" size="sm" variant="subtle" square icon="chevron-up" :disabled="$index === 0" aria-label="Move {{ $label }} up" />
    <flux:button wire:click="move('{{ $list }}', {{ $index }}, 1)" size="sm" variant="subtle" square icon="chevron-down" :disabled="$index === $count - 1" aria-label="Move {{ $label }} down" />
    <flux:button wire:click="remove('{{ $list }}', {{ $index }})" size="sm" variant="subtle" square icon="trash" aria-label="Remove {{ $label }}" class="hover:text-red-600!" />
</div>
