<div class="shop-page" x-data="{ filtersOpen: false }" @keydown.escape.window="filtersOpen = false">
    <div class="shop-container">
        <nav class="shop-breadcrumbs" aria-label="<?php echo e(__('Breadcrumb')); ?>">
            <a href="<?php echo e(route('home')); ?>"><?php echo e(__('Home')); ?></a>
            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m7.5 4 6 6-6 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($this->activeCategory): ?>
                <a href="<?php echo e(route('shop')); ?>"><?php echo e(__('Shop')); ?></a>
                <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m7.5 4 6 6-6 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <span aria-current="page"><?php echo e($this->activeCategory->displayName()); ?></span>
            <?php else: ?>
                <span aria-current="page"><?php echo e(__('Shop')); ?></span>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </nav>

        <div class="shop-layout">
            <aside class="shop-sidebar" aria-label="<?php echo e(__('Product filters')); ?>">
                <?php echo $__env->make('storefront.partials.shop-filters', ['filterPrefix' => 'shop-desktop'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </aside>

            <div class="shop-results">
                <header class="shop-results__header">
                    <div class="shop-results__title">
                        <p class="shop-results__eyebrow"><?php echo e(__('Find your next favourite')); ?></p>
                        <h1><?php echo e($this->activeCategory?->displayName() ?? __('Shop all products')); ?></h1>
                        <p class="shop-results__count"><?php echo e(number_format($products->total())); ?> <?php echo e($products->total() === 1 ? __('product') : __('products')); ?></p>
                    </div>

                    <div class="shop-toolbar">
                        <button type="button" class="shop-toolbar__filter" aria-controls="shop-mobile-filters" :aria-expanded="filtersOpen" @click="filtersOpen = true">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 7h16M7 12h10m-7 5h4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                            <?php echo e(__('Filters')); ?>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($this->hasActiveFilters()): ?><span class="shop-toolbar__filter-count"><?php echo e(count($sizes) + count($colors) + (int) ($priceMin > 0) + (int) ($priceMax > 0) + (int) ($categorySlug !== '')); ?></span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </button>
                        <label class="shop-toolbar__control">
                            <span><?php echo e(__('Sort')); ?></span>
                            <select wire:model.live="sort" aria-label="<?php echo e(__('Sort products')); ?>">
                                <option value="newest"><?php echo e(__('Newest')); ?></option>
                                <option value="oldest"><?php echo e(__('Oldest')); ?></option>
                                <option value="price_asc"><?php echo e(__('Price: Low to High')); ?></option>
                                <option value="price_desc"><?php echo e(__('Price: High to Low')); ?></option>
                                <option value="popular"><?php echo e(__('Most Popular')); ?></option>
                            </select>
                        </label>
                        <label class="shop-toolbar__control shop-toolbar__per-page">
                            <span><?php echo e(__('Show')); ?></span>
                            <select wire:model.live="perPage" aria-label="<?php echo e(__('Products per page')); ?>">
                                <option value="12">12</option>
                                <option value="24">24</option>
                                <option value="48">48</option>
                            </select>
                        </label>
                    </div>
                </header>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($this->hasActiveFilters()): ?>
                    <div class="shop-active-filters">
                        <span><?php echo e(__('Filters applied')); ?></span>
                        <button type="button" wire:click="clearFilters"><?php echo e(__('Clear all')); ?></button>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <div class="shop-loading" wire:loading role="status" aria-live="polite"><?php echo e(__('Updating products...')); ?></div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($products->isNotEmpty()): ?>
                    <div class="shop-product-grid" id="product-grid" wire:loading.class="is-updating">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <?php echo $__env->make('storefront.partials.product-card', ['product' => $product, 'cardKey' => 'shop-product-'.$product->id], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                    <div class="shop-pagination">
                        <?php echo e($products->links('vendor.pagination.tailwind')); ?>

                    </div>
                <?php else: ?>
                    <section class="shop-empty-state" aria-labelledby="shop-empty-title">
                        <span class="shop-empty-state__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><circle cx="10.5" cy="10.5" r="6.5" stroke="currentColor" stroke-width="1.6"/><path d="m15.5 15.5 5 5M8 10.5h5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg></span>
                        <h2 id="shop-empty-title"><?php echo e(__('No products match these filters')); ?></h2>
                        <p><?php echo e(__('Try changing a filter or clear them to see the full collection.')); ?></p>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($this->hasActiveFilters()): ?>
                            <button type="button" wire:click="clearFilters" class="shop-empty-state__button"><?php echo e(__('Clear filters')); ?></button>
                        <?php else: ?>
                            <a href="<?php echo e(route('categories')); ?>" class="shop-empty-state__button"><?php echo e(__('Browse categories')); ?></a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </section>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </div>

    <div id="shop-mobile-filters" class="shop-mobile-filters" x-cloak x-show="filtersOpen" x-transition.opacity @click.self="filtersOpen = false">
        <section class="shop-mobile-filters__panel" x-trap.inert="filtersOpen" role="dialog" aria-modal="true" aria-labelledby="shop-mobile-filters-title">
            <header class="shop-mobile-filters__header">
                <h2 id="shop-mobile-filters-title"><?php echo e(__('Filter products')); ?></h2>
                <button type="button" @click="filtersOpen = false" aria-label="<?php echo e(__('Close filters')); ?>"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></button>
            </header>
            <div class="shop-mobile-filters__body">
                <?php echo $__env->make('storefront.partials.shop-filters', ['filterPrefix' => 'shop-mobile'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
            <footer class="shop-mobile-filters__footer">
                <button type="button" @click="filtersOpen = false"><?php echo e(__('Show :count products', ['count' => $products->total()])); ?></button>
            </footer>
        </section>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\clothing-store\clothing-store\resources\views/livewire/storefront/shop.blade.php ENDPATH**/ ?>