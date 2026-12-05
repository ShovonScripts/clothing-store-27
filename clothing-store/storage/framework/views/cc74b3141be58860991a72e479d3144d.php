<?php
    $isPrimary = $variant === 'primary';
    $headingTag = $isPrimary ? 'h1' : 'h2';
    $imageUrl = null;
    if ($banner->image_path) {
        $imageUrl = \Illuminate\Support\Str::startsWith($banner->image_path, ['http://', 'https://', '/'])
            ? $banner->image_path
            : '/storage/'.ltrim($banner->image_path, '/');
    } elseif ($banner->relationLoaded('media') && ($mediaUrl = $banner->getFirstMediaUrl('images', 'large'))) {
        $path = parse_url($mediaUrl, PHP_URL_PATH);
        $host = parse_url($mediaUrl, PHP_URL_HOST);
        $imageUrl = ($path && $host && in_array($host, ['localhost', '127.0.0.1'], true) && str_starts_with($path, '/storage/'))
            ? $path
            : $mediaUrl;
    }
?>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($banner->button_link): ?>
    <a class="home-banner-card home-banner-card--<?php echo e($variant); ?>" href="<?php echo e($banner->button_link); ?>" aria-label="<?php echo e($banner->button_text ? $banner->title . ': ' . $banner->button_text : $banner->title); ?>">
<?php else: ?>
    <article class="home-banner-card home-banner-card--<?php echo e($variant); ?>">
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($imageUrl): ?>
        <img class="home-banner-card__image" src="<?php echo e($imageUrl); ?>" alt="" <?php if($isPrimary): ?> fetchpriority="high" <?php else: ?> loading="lazy" <?php endif; ?>>
    <?php else: ?>
        <span class="home-banner-card__artwork home-banner-card__artwork--<?php echo e($banner->getAttribute('fallback_style') ?? $variant); ?>" aria-hidden="true"></span>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <span class="home-banner-card__shade" aria-hidden="true"></span>
    <div class="home-banner-card__content">
        <span class="home-banner-card__eyebrow"><?php echo e($isPrimary ? __('The new collection') : __('Discover the edit')); ?></span>
        <<?php echo e($headingTag); ?> class="home-banner-card__title"><?php echo e($banner->title ?: settings('store_name', config('store.name'))); ?></<?php echo e($headingTag); ?>>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($banner->subtitle): ?>
            <span class="home-banner-card__subtitle"><?php echo e($banner->subtitle); ?></span>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($banner->button_text && $banner->button_link): ?>
            <span class="home-banner-card__cta">
                <?php echo e($banner->button_text); ?>

                <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M3.5 10h13m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </span>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($banner->button_link): ?>
    </a>
<?php else: ?>
    </article>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php /**PATH C:\xampp\htdocs\clothing-store\clothing-store\resources\views/storefront/partials/home-banner-card.blade.php ENDPATH**/ ?>