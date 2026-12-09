{{--
    Asks before leaving a form with unsaved changes. Goes inside the element with
    x-data="unsavedChanges([...fields])". Pass the save method to offer "Save and leave".
--}}
@props(['save' => null])
<flux:modal name="unsaved-changes" class="max-w-lg">
    <div class="space-y-6">
        <div>
            <flux:heading size="lg">Leave without saving?</flux:heading>
            <flux:text class="mt-2">You have changes on this page that aren't saved yet. If you leave now, they're lost.</flux:text>
        </div>
        <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
            <flux:modal.close>
                <flux:button variant="ghost" class="w-full sm:w-auto">Keep editing</flux:button>
            </flux:modal.close>
            <flux:button x-on:click="leave()" variant="danger">Leave without saving</flux:button>
            @if ($save)
                <flux:button x-on:click="saveAndLeave('{{ $save }}')" variant="primary">Save and leave</flux:button>
            @endif
        </div>
    </div>
</flux:modal>
