<div class="fi-wi-widget fi-bkash-widget">
    @if (! $isConfigured && $bkashEnabled)
        <div class="fi-bkash-alert" role="alert">
            <x-filament::icon icon="heroicon-o-exclamation-triangle" class="fi-bkash-alert-icon" />
            <div class="fi-bkash-alert-content">
                <h2 class="fi-bkash-alert-title">{{ __('bKash needs setup') }}</h2>
                <p>{{ __('bKash is enabled, but the receiving number is missing or invalid. Customers cannot pay with bKash until it is configured.') }}</p>
            </div>
            <a class="fi-bkash-alert-link" href="{{ route('filament.admin.pages.settings-page') }}">
                {{ __('Set up bKash') }}
                <x-filament::icon icon="heroicon-m-arrow-right" class="fi-bkash-alert-link-icon" />
            </a>
        </div>
    @endif
</div>
