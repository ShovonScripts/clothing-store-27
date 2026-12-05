<x-filament-panels::page>
    <form id="save-offer-landing" wire:submit="save" class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <a href="{{ route('offers.index') }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-1.5 text-sm font-medium text-primary-600 hover:underline">
                    <span>{{ __('Open /offers page') }}</span>
                    <x-filament::icon icon="heroicon-o-arrow-top-right-on-square" class="h-4 w-4" />
                </a>
            </div>

            @if(\App\Filament\Pages\OfferLandingPageSettings::canEdit())
                <x-filament::button type="submit" icon="heroicon-o-check" color="primary">
                    {{ __('Save Landing Page') }}
                </x-filament::button>
            @else
                <x-filament::section>
                    {{ __('You have read-only access to this configuration.') }}
                </x-filament::section>
            @endif
        </div>

        {{ $this->form }}
    </form>
</x-filament-panels::page>
