@php
    $title = trim((string) ($title ?? ''));
    $description = trim((string) ($description ?? ''));
    $url = trim((string) ($url ?? ''));
    $siteName = trim((string) ($siteName ?? ''));
    $favicon = trim((string) ($favicon ?? ''));

    if ($url !== '' && ! str_contains($url, '://')) {
        $url = 'https://'.ltrim($url, '/');
    }

    $parsedUrl = $url !== '' ? parse_url($url) : [];
    $host = $parsedUrl['host'] ?? '';
    $path = trim((string) ($parsedUrl['path'] ?? ''), '/');
    $displayUrl = $host !== ''
        ? trim($host.' '.($path !== '' ? '› '.str_replace('/', ' › ', $path) : ''))
        : $url;
@endphp

<div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-white/10 dark:bg-gray-900">
    <div class="flex items-start gap-3">
        @if($favicon !== '')
            <img src="{{ $favicon }}" alt="" class="mt-0.5 h-8 w-8 rounded-full object-cover">
        @else
            <div class="mt-0.5 flex h-8 w-8 items-center justify-center rounded-full bg-gray-100 text-sm font-semibold text-gray-500 dark:bg-white/10 dark:text-gray-300">
                {{ $siteName !== '' ? mb_strtoupper(mb_substr($siteName, 0, 1)) : 'S' }}
            </div>
        @endif

        <div class="min-w-0">
            <div class="truncate text-sm font-medium text-gray-800 dark:text-gray-200">
                {{ $siteName !== '' ? $siteName : $host }}
            </div>
            <div class="truncate text-xs text-gray-500 dark:text-gray-400">
                {{ $displayUrl !== '' ? $displayUrl : 'https://example.com' }}
            </div>
        </div>
    </div>

    <div class="mt-3">
        <div class="truncate text-lg leading-6 text-[#1a0dab] dark:text-[#8ab4f8]">
            {{ $title !== '' ? \Illuminate\Support\Str::limit($title, 60) : __('Homepage SEO title preview') }}
        </div>
        <div class="mt-1 text-sm leading-5 text-gray-600 dark:text-gray-400" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
            {{ $description !== '' ? \Illuminate\Support\Str::limit($description, 160) : __('Add a homepage meta description to preview how your search result will look.') }}
        </div>
    </div>

    <div class="mt-4 flex flex-wrap gap-4 border-t border-gray-100 pt-3 text-xs text-gray-400 dark:border-white/10">
        <span>{{ __('Title') }}: {{ \Illuminate\Support\Str::length($title) }}/60</span>
        <span>{{ __('Description') }}: {{ \Illuminate\Support\Str::length($description) }}/160</span>
    </div>
</div>
