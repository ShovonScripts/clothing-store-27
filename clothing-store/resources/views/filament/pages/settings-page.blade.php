<x-filament-panels::page>
    <form id="save" wire:submit="save" class="space-y-6">
        <div class="flex justify-end">
            <x-filament::button type="submit" icon="heroicon-o-check" color="primary">
                {{ __('Save Settings') }}
            </x-filament::button>
        </div>

        {{ $this->form }}
    </form>
</x-filament-panels::page>
