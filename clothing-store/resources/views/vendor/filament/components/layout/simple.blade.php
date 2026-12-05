@props([
    'after' => null,
    'heading' => null,
    'subheading' => null,
])

@php
    use Filament\Livewire\SimpleUserMenu;
    use Filament\Support\Enums\Width;
    use Filament\Support\Facades\FilamentView;
    use Filament\View\PanelsRenderHook;

    $livewire ??= null;

    $renderHookScopes = $livewire?->getRenderHookScopes();
    $maxContentWidth ??= (filament()->getSimplePageMaxContentWidth() ?? Width::Large);

    if (is_string($maxContentWidth)) {
        $maxContentWidth = Width::tryFrom($maxContentWidth) ?? $maxContentWidth;
    }

    $isLoginPage = $livewire instanceof \App\Filament\Pages\Auth\Login || 
                   ($livewire && str_contains(get_class($livewire), 'Auth\Login'));
@endphp

<x-filament-panels::layout.base :livewire="$livewire">
    <div class="fi-simple-layout">
        @if (($hasTopbar ?? true) && filament()->auth()->check())
            <a href="#fi-main-content" class="fi-skip-link fi-sr-only">
                {{ __('filament-panels::layout.skip_to_content.label') }}
            </a>
        @endif

        {{ FilamentView::renderHook(PanelsRenderHook::SIMPLE_LAYOUT_START, scopes: $renderHookScopes) }}

        @if (!$isLoginPage && ($hasTopbar ?? true) && filament()->auth()->check())
            <div class="fi-simple-layout-header">
                @if (filament()->hasDatabaseNotifications())
                    @livewire(filament()->getDatabaseNotificationsLivewireComponent(), [
                        'lazy' => filament()->hasLazyLoadedDatabaseNotifications(),
                        'position' => \Filament\Enums\DatabaseNotificationsPosition::Topbar,
                    ])
                @endif

                @if (filament()->hasUserMenu())
                    @livewire(SimpleUserMenu::class)
                @endif
            </div>
        @endif

        <div class="fi-simple-main-ctn @if($isLoginPage) min-h-[calc(100vh-4rem)] flex items-center justify-center py-12 @endif">
            <main
                id="fi-main-content"
                tabindex="-1"
                @class([
                    'fi-simple-main',
                    ($maxContentWidth instanceof Width) ? "fi-width-{$maxContentWidth->value}" : $maxContentWidth,
                    $isLoginPage ? 'w-full max-w-md' : '',
                ])
            >
                @if($isLoginPage)
                    <div class="bg-white rounded-2xl shadow-xl p-8 sm:p-10 border border-gray-100">
                        <div class="text-center mb-8">
                            @if(settings('store_logo'))
                                <img src="{{ \Illuminate\Support\Str::startsWith(settings('store_logo'), ['http://', 'https://', '/']) ? settings('store_logo') : '/storage/'.ltrim(settings('store_logo'), '/') }}" alt="" class="mx-auto mb-4 max-h-16 max-w-48 object-contain">
                            @else
                                <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-primary-100 text-primary-600 mb-4">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" />
                                    </svg>
                                </div>
                            @endif
                            <h1 class="text-2xl font-bold text-gray-900">{{ $heading ?? settings('store_name', config('store.name')) }}</h1>
                            @if($subheading)
                                <p class="text-gray-600 mt-2">{{ $subheading }}</p>
                            @endif
                        </div>

                        {{ $slot }}

                        @if(filament()->hasRegistration())
                            <div class="mt-6 text-center">
                                <p class="text-sm text-gray-600">
                                    {{ __('filament-panels::auth/pages/login/actions.register.before') }}
                                    <x-filament::link :href="filament()->getRegistrationUrl()" class="text-primary-600 hover:text-primary-700 font-medium">
                                        {{ __('filament-panels::auth/pages/login/actions.request_password_reset.label') }}
                                    </x-filament::link>
                                </p>
                            </div>
                        @endif
                    </div>
                @else
                    {{ $slot }}
                @endif
            </main>
        </div>

        {{ FilamentView::renderHook(PanelsRenderHook::FOOTER, scopes: $renderHookScopes) }}

        {{ FilamentView::renderHook(PanelsRenderHook::SIMPLE_LAYOUT_END, scopes: $renderHookScopes) }}
    </div>
</x-filament-panels::layout.base>
