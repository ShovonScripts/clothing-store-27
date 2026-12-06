<x-filament-panels::page>
    <form id="save-email" wire:submit="save" class="space-y-6">
        @can('manage_settings')
            <div class="flex justify-end">
                <x-filament::button type="submit" icon="heroicon-o-check" color="primary">
                    {{ __('Save Email & SMTP Settings') }}
                </x-filament::button>
            </div>
        @else
            <x-filament::section>
                {{ __('You have read-only access to settings.') }}
            </x-filament::section>
        @endcan

        {{ $this->form }}
    </form>
</x-filament-panels::page>
