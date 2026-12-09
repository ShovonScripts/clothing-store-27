<?php $__env->startSection('title', ($query !== '' ? __('Search').': '.$query : __('Search')).' - '.settings('store_name', config('store.name'))); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gray-50">
    <div class="container mx-auto px-4 py-8">
        <div
            class="max-w-3xl mx-auto mb-8"
            x-data="{
                q: <?php echo \Illuminate\Support\Js::from($query)->toHtml() ?>,
                suggestions: [],
                open: false,
                loading: false,
                timer: null,
                fetchSuggestions() {
                    clearTimeout(this.timer);
                    const term = this.q.trim();
                    if (term.length < 2) {
                        this.suggestions = [];
                        this.open = false;
                        return;
                    }
                    this.loading = true;
                    this.timer = setTimeout(async () => {
                        try {
                            const res = await fetch('<?php echo e(route('search.suggestions')); ?>?q=' + encodeURIComponent(term));
                            if (res.ok) {
                                this.suggestions = await res.json();
                                this.open = this.suggestions.length > 0;
                            }
                        } catch (e) {
                            this.suggestions = [];
                        } finally {
                            this.loading = false;
                        }
                    }, 200);
                }
            }"
            @click.outside="open = false"
            @keydown.escape.window="open = false"
        >
            <form action="<?php echo e(route('search')); ?>" method="GET" class="relative">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($categorySlug !== ''): ?>
                    <input type="hidden" name="category" value="<?php echo e($categorySlug); ?>">
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($sort !== 'newest'): ?>
                    <input type="hidden" name="sort" value="<?php echo e($sort); ?>">
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <input
                    type="search"
                    name="q"
                    x-model="q"
                    @input="fetchSuggestions()"
                    @focus="if (suggestions.length) open = true"
                    placeholder="<?php echo e(__('Search by product name, category, or SKU...')); ?>"
                    class="w-full bg-white border border-gray-300 rounded-xl px-5 py-3.5 text-base sm:text-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent pr-14 shadow-sm"
                    aria-label="<?php echo e(__('Search products')); ?>"
                    autocomplete="off"
                    autofocus
                >
                <button type="submit" aria-label="<?php echo e(__('Search')); ?>" class="absolute right-3 top-1/2 -translate-y-1/2 p-2 text-gray-500 hover:text-primary">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </button>

                <!-- Live Autocomplete Suggestions -->
                <div
                    x-cloak
                    x-show="open"
                    class="absolute z-30 left-0 right-0 mt-2 bg-white border border-gray-200 rounded-xl shadow-xl overflow-hidden divide-y divide-gray-100"
                >
                    <template x-for="item in suggestions" :key="item.id">
                        <a :href="item.url" class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 transition-colors">
                            <img :src="item.image || '<?php echo e(asset('images/placeholder.svg')); ?>'" :alt="item.name" class="w-11 h-11 rounded-lg object-cover bg-gray-100 flex-shrink-0">
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate" x-text="item.name"></p>
                                <p class="text-xs text-gray-500" x-show="item.sku" x-text="'SKU: ' + item.sku"></p>
                            </div>
                            <span class="text-sm font-semibold text-gray-900 flex-shrink-0" x-text="item.price_formatted"></span>
                        </a>
                    </template>
                </div>
            </form>
        </div>

        <!-- Filter & Sort Bar -->
        <div class="bg-white border border-gray-200 rounded-xl p-4 mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="text-sm text-gray-600">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($query !== ''): ?>
                    <span><?php echo e($products->total()); ?> <?php echo e(__('results for')); ?> "<span class="font-semibold text-gray-900"><?php echo e($query); ?></span>"</span>
                <?php else: ?>
                    <span><?php echo e(__('Showing :count products', ['count' => $products->total()])); ?></span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($query !== '' || $categorySlug !== '' || $sort !== 'newest'): ?>
                    <a href="<?php echo e(route('search')); ?>" class="ml-3 text-primary hover:underline font-medium"><?php echo e(__('Reset')); ?></a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <form action="<?php echo e(route('search')); ?>" method="GET" class="flex flex-wrap items-center gap-3">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($query !== ''): ?>
                    <input type="hidden" name="q" value="<?php echo e($query); ?>">
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <select name="category" onchange="this.form.submit()" aria-label="<?php echo e(__('Category')); ?>" class="border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary">
                    <option value=""><?php echo e(__('All Categories')); ?></option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <option value="<?php echo e($category->slug); ?>" <?php if($categorySlug === $category->slug): echo 'selected'; endif; ?>>
                            <?php echo e($category->getDisplayNameAttribute()); ?>

                        </option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </select>

                <select name="sort" onchange="this.form.submit()" aria-label="<?php echo e(__('Sort by')); ?>" class="border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary">
                    <option value="newest" <?php if($sort === 'newest'): echo 'selected'; endif; ?>><?php echo e(__('Newest')); ?></option>
                    <option value="popular" <?php if($sort === 'popular'): echo 'selected'; endif; ?>><?php echo e(__('Most Popular')); ?></option>
                    <option value="price_asc" <?php if($sort === 'price_asc'): echo 'selected'; endif; ?>><?php echo e(__('Price: Low to High')); ?></option>
                    <option value="price_desc" <?php if($sort === 'price_desc'): echo 'selected'; endif; ?>><?php echo e(__('Price: High to Low')); ?></option>
                </select>
            </form>
        </div>

        <main>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($products->isNotEmpty()): ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6" id="product-grid">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <?php echo $__env->make('storefront.partials.product-card', ['product' => $product], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>

                <div class="mt-8 flex justify-center">
                    <?php echo e($products->links('vendor.pagination.tailwind')); ?>

                </div>
            <?php else: ?>
                <div class="text-center py-16 bg-white rounded-xl border border-gray-100">
                    <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <h2 class="text-xl font-medium text-gray-900 mb-2"><?php echo e(__('No products found')); ?></h2>
                    <p class="text-gray-600 mb-6"><?php echo e(__('Try different keywords or browse our categories.')); ?></p>
                    <a href="<?php echo e(route('shop')); ?>" class="inline-flex items-center px-5 py-2.5 bg-primary text-white rounded-lg font-medium hover:bg-primary/90 transition-colors"><?php echo e(__('Browse all products')); ?></a>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </main>
    </div>

    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('storefront.cart-drawer');

$__keyOuter = $__key ?? null;

$__key = null;
$__componentSlots = [];

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-3693342377-0', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key, $__componentSlots);

echo $__html;

unset($__html);
unset($__key);
$__key = $__keyOuter;
unset($__keyOuter);
unset($__name);
unset($__params);
unset($__componentSlots);
unset($__split);
?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\clothing-store\clothing-store\resources\views/storefront/search.blade.php ENDPATH**/ ?>