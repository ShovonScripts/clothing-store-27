@php
    $announcement = trim((string) settings('announcement_text', ''));
    $enabled = (bool) settings('announcement_enabled', false);
    $link = trim((string) settings('announcement_link', ''));
    $speed = (string) settings('announcement_speed', 'normal');
    $duration = match ($speed) {
        'slow' => '38s',
        'fast' => '14s',
        default => '24s',
    };
@endphp

@if($enabled && $announcement !== '')
    <div class="store-marquee" role="region" aria-label="{{ __('Store announcements') }}" style="--marquee-duration: {{ $duration }};">
        <div class="store-marquee__track">
            <div class="store-marquee__group">
                @for ($i = 0; $i < 4; $i++)
                    @if ($link !== '')
                        <a href="{{ $link }}" class="store-marquee__item">
                            <span>{{ $announcement }}</span>
                            <span class="store-marquee__sep" aria-hidden="true">◆</span>
                        </a>
                    @else
                        <span class="store-marquee__item">
                            <span>{{ $announcement }}</span>
                            <span class="store-marquee__sep" aria-hidden="true">◆</span>
                        </span>
                    @endif
                @endfor
            </div>
            <div class="store-marquee__group" aria-hidden="true">
                @for ($i = 0; $i < 4; $i++)
                    @if ($link !== '')
                        <a href="{{ $link }}" tabindex="-1" class="store-marquee__item">
                            <span>{{ $announcement }}</span>
                            <span class="store-marquee__sep">◆</span>
                        </a>
                    @else
                        <span class="store-marquee__item">
                            <span>{{ $announcement }}</span>
                            <span class="store-marquee__sep">◆</span>
                        </span>
                    @endif
                @endfor
            </div>
        </div>
    </div>
@endif
