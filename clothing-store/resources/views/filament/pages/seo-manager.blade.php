<x-filament-panels::page>
    <form id="seo-manager-form" wire:submit="save" class="space-y-6">
        @can('manage_seo')
            <div class="flex flex-wrap items-center justify-end gap-2">
                <x-filament::button
                    type="button"
                    color="gray"
                    icon="heroicon-o-arrow-path"
                    wire:click="resetRobotsTxt"
                    wire:loading.attr="disabled"
                >
                    {{ __('Reset robots.txt to default') }}
                </x-filament::button>

                <x-filament::button
                    type="submit"
                    color="primary"
                    icon="heroicon-o-check"
                    wire:loading.attr="disabled"
                >
                    {{ __('Save SEO Settings') }}
                </x-filament::button>
            </div>
        @else
            <x-filament::section>
                {{ __('You have read-only access to SEO settings.') }}
            </x-filament::section>
        @endcan

        {{ $this->form }}
    </form>
</x-filament-panels::page>
