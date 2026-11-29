@php($sitemapUrl = (string) ($sitemapUrl ?? url('/sitemap.xml')))

<div class="space-y-3 text-sm text-gray-600 dark:text-gray-300">
    <p>{{ __('The sitemap is generated on request and always reflects the current published content.') }}</p>

    <ul class="list-disc space-y-1 ps-5">
        <li>{{ __('Homepage') }}</li>
        <li>{{ __('Published static pages') }}</li>
        <li>{{ __('Published product pages') }}</li>
        <li>{{ __('Published category pages') }}</li>
    </ul>

    <div class="flex flex-wrap items-center gap-2">
        <span class="font-medium text-gray-700 dark:text-gray-200">{{ __('Sitemap URL') }}:</span>
        <a href="{{ $sitemapUrl }}" target="_blank" rel="noopener noreferrer" class="text-primary-600 underline hover:text-primary-500 dark:text-primary-400">
            {{ $sitemapUrl }}
        </a>
    </div>
</div>
