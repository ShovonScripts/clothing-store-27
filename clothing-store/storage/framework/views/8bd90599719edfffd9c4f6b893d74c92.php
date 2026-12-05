<?php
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
?>

<div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-white/10 dark:bg-gray-900">
    <div class="flex items-start gap-3">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($favicon !== ''): ?>
            <img src="<?php echo e($favicon); ?>" alt="" class="mt-0.5 h-8 w-8 rounded-full object-cover">
        <?php else: ?>
            <div class="mt-0.5 flex h-8 w-8 items-center justify-center rounded-full bg-gray-100 text-sm font-semibold text-gray-500 dark:bg-white/10 dark:text-gray-300">
                <?php echo e($siteName !== '' ? mb_strtoupper(mb_substr($siteName, 0, 1)) : 'S'); ?>

            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <div class="min-w-0">
            <div class="truncate text-sm font-medium text-gray-800 dark:text-gray-200">
                <?php echo e($siteName !== '' ? $siteName : $host); ?>

            </div>
            <div class="truncate text-xs text-gray-500 dark:text-gray-400">
                <?php echo e($displayUrl !== '' ? $displayUrl : 'https://example.com'); ?>

            </div>
        </div>
    </div>

    <div class="mt-3">
        <div class="truncate text-lg leading-6 text-[#1a0dab] dark:text-[#8ab4f8]">
            <?php echo e($title !== '' ? \Illuminate\Support\Str::limit($title, 60) : __('Homepage SEO title preview')); ?>

        </div>
        <div class="mt-1 text-sm leading-5 text-gray-600 dark:text-gray-400" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
            <?php echo e($description !== '' ? \Illuminate\Support\Str::limit($description, 160) : __('Add a homepage meta description to preview how your search result will look.')); ?>

        </div>
    </div>

    <div class="mt-4 flex flex-wrap gap-4 border-t border-gray-100 pt-3 text-xs text-gray-400 dark:border-white/10">
        <span><?php echo e(__('Title')); ?>: <?php echo e(\Illuminate\Support\Str::length($title)); ?>/60</span>
        <span><?php echo e(__('Description')); ?>: <?php echo e(\Illuminate\Support\Str::length($description)); ?>/160</span>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\clothing-store\clothing-store\resources\views/filament/pages/partials/seo-preview.blade.php ENDPATH**/ ?>