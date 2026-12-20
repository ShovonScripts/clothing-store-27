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

        <div @class(['fi-simple-main-ctn', 'fi-login-main-ctn' => $isLoginPage])>
            <main
                id="fi-main-content"
                tabindex="-1"
                @class(['fi-simple-main', ($maxContentWidth instanceof Width) ? "fi-width-{$maxContentWidth->value}" : $maxContentWidth, 'fi-login-main' => $isLoginPage])
            >
                @if($isLoginPage)
                    <section class="fi-login-card" aria-labelledby="fi-login-title">
                        <header class="fi-login-brand">
                            @php
                                $loginLogo = settings('store_logo');
                                $loginLogoUrl = null;
                                if (filled($loginLogo)) {
                                    $relative = \Illuminate\Support\Str::startsWith($loginLogo, '/')
                                        ? ltrim($loginLogo, '/')
                                        : 'storage/'.ltrim($loginLogo, '/');
                                    $loginLogoUrl = file_exists(public_path($relative)) ? '/'.$relative : null;
                                }
                            @endphp
                            @if($loginLogoUrl)
                                <img src="{{ $loginLogoUrl }}" alt="{{ $heading ?? 'Admin' }}" class="fi-login-brand-logo">
                            @else
                                <div class="fi-login-brand-mark" aria-hidden="true">
                                    <svg class="fi-login-brand-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                                        <path d="M5 8.5h14l1.2 12H3.8L5 8.5Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                                        <path d="M9 9V6a3 3 0 0 1 6 0v3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                                    </svg>
                                </div>
                            @endif
                            <p class="fi-login-eyebrow">{{ __('Store Administration') }}</p>
                            <h1 id="fi-login-title" class="fi-login-title">{{ $heading ?? __('Admin Portal') }}</h1>
                            @if($subheading)
                                <p class="fi-login-subtitle">{{ $subheading }}</p>
                            @endif
                        </header>

                        <div class="fi-login-form">
                            {{ $slot }}
                        </div>

                        @if(filament()->hasRegistration())
                            <div class="fi-login-registration">
                                <p>
                                    {{ __('filament-panels::auth/pages/login/actions.register.before') }}
                                    <x-filament::link :href="filament()->getRegistrationUrl()">
                                        {{ __('filament-panels::auth/pages/login/actions.request_password_reset.label') }}
                                    </x-filament::link>
                                </p>
                            </div>
                        @endif
                        <footer class="fi-login-footer">
                            <span>{{ __('Authorized team members only') }}</span>
                            <a href="{{ url('/') }}" class="fi-login-back-link">← {{ __('Back to Storefront') }}</a>
                        </footer>
                    </section>
                @else
                    {{ $slot }}
                @endif
            </main>
        </div>

        {{ FilamentView::renderHook(PanelsRenderHook::FOOTER, scopes: $renderHookScopes) }}

        {{ FilamentView::renderHook(PanelsRenderHook::SIMPLE_LAYOUT_END, scopes: $renderHookScopes) }}
    </div>
</x-filament-panels::layout.base>
