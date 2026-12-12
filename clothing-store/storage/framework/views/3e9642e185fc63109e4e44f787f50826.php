<header class="store-header sticky top-0 z-40 bg-white" x-data="{ mobileMenuOpen: false, openDropdown: null, openMobileCategory: null }" @keydown.escape.window="mobileMenuOpen = false; openDropdown = null; openMobileCategory = null">
    <?php
        $cartCount = (int) app(\App\Services\CartService::class)->count();
        $storeName = settings('store_name', config('store.name'));
        $storeLogo = settings('store_logo');
        $customHeaderMenu = app(\App\Services\SettingsService::class)->headerMenu();
        $rootCategories = collect();
        try {
            $rootCategories = \App\Models\Category::active()->root()->with('activeChildren')->orderBy('sort_order')->get();
        } catch (\Exception $e) {
            $rootCategories = collect();
        }
    ?>

    <div class="store-header__top">
        <div class="store-header__inner">
            <button type="button" @click="mobileMenuOpen = !mobileMenuOpen" class="store-header__menu-toggle lg:hidden" aria-controls="mobile-navigation" :aria-expanded="mobileMenuOpen" :aria-label="mobileMenuOpen ? '<?php echo e(__('Close menu')); ?>' : '<?php echo e(__('Open menu')); ?>'">
                <svg x-show="!mobileMenuOpen" class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                <svg x-show="mobileMenuOpen" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
            </button>

            <a href="<?php echo e(route('home')); ?>" class="store-header__brand" aria-label="<?php echo e($storeName); ?> - <?php echo e(__('Home')); ?>">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($storeLogo): ?>
                    <img src="<?php echo e(\Illuminate\Support\Str::startsWith($storeLogo, ['http://', 'https://', '/']) ? $storeLogo : '/storage/'.ltrim($storeLogo, '/')); ?>" alt="<?php echo e($storeName); ?>" class="store-header__logo">
                <?php else: ?>
                    <span class="store-header__mark" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2 2 7l10 5 10-5-10-5ZM2 17l10 5 10-5M2 12l10 5 10-5"/></svg></span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <span class="store-header__name"><?php echo e($storeName); ?></span>
            </a>

            <nav class="store-header__primary hidden lg:flex" aria-label="<?php echo e(__('Main navigation')); ?>">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($customHeaderMenu)): ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $customHeaderMenu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menuItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <?php ($isActiveLink = request()->fullUrlIs($menuItem['url']) || request()->is(ltrim($menuItem['url'], '/'))); ?>
                        <a href="<?php echo e($menuItem['url']); ?>" <?php if($menuItem['open_in_new_tab']): ?> target="_blank" rel="noopener noreferrer" <?php endif; ?> <?php if($isActiveLink): ?> aria-current="page" <?php endif; ?>><?php echo e($menuItem['label']); ?></a>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <?php else: ?>
                    <a href="<?php echo e(route('home')); ?>" <?php if(request()->routeIs('home')): ?> aria-current="page" <?php endif; ?>><?php echo e(__('Home')); ?></a>
                    <a href="<?php echo e(route('offers.index')); ?>" <?php if(request()->routeIs('offers.*')): ?> aria-current="page" <?php endif; ?> class="store-header__offers-link">
                        <span><?php echo e(__('Products & Combos')); ?></span>
                        <span class="store-header__offers-badge"><?php echo e(__('HOT')); ?></span>
                    </a>
                    <a href="<?php echo e(route('shop')); ?>" <?php if(request()->routeIs('shop')): ?> aria-current="page" <?php endif; ?>><?php echo e(__('Shop')); ?></a>
                    <a href="<?php echo e(route('categories')); ?>" <?php if(request()->routeIs('categories')): ?> aria-current="page" <?php endif; ?>><?php echo e(__('Categories')); ?></a>
                    <a href="<?php echo e(route('pages.show', 'size-guide')); ?>" <?php if(request()->is('page/size-guide')): ?> aria-current="page" <?php endif; ?>><?php echo e(__('Size Guide')); ?></a>
                    <a href="<?php echo e(route('pages.show', 'delivery-info')); ?>" <?php if(request()->is('page/delivery-info')): ?> aria-current="page" <?php endif; ?>><?php echo e(__('Delivery')); ?></a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </nav>

            <div class="store-header__actions">
                <a href="<?php echo e(route('search')); ?>" class="store-header__search" aria-label="<?php echo e(__('Search products')); ?>" <?php if(request()->routeIs('search')): ?> aria-current="page" <?php endif; ?>>
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8" stroke="currentColor" stroke-width="1.7"/><path d="m16 16 4.5 4.5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                </a>
                <a href="<?php echo e(route('cart.page')); ?>" class="store-header__cart" aria-label="<?php echo e(__('global.cart')); ?><?php if($cartCount): ?> (<?php echo e($cartCount); ?>)<?php endif; ?>">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3 4h2l2.1 10.1a2 2 0 0 0 2 1.6h8.8a2 2 0 0 0 1.9-1.4L21 8H6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/><circle cx="10" cy="20" r="1" fill="currentColor"/><circle cx="18" cy="20" r="1" fill="currentColor"/></svg>
                    <span class="hidden xl:inline"><?php echo e(__('global.cart')); ?></span>
                    <span id="cart-count" aria-live="polite" aria-atomic="true" class="store-header__cart-count <?php echo e($cartCount > 0 ? '' : 'hidden'); ?>"><?php echo e($cartCount); ?></span>
                </a>
            </div>
        </div>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($rootCategories->isNotEmpty()): ?>
        <div class="store-header__categories hidden lg:block">
            <nav class="store-header__category-inner" aria-label="<?php echo e(__('Shop by category')); ?>">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $rootCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <?php ($catName = $category->displayName()); ?>
                    <?php ($catName = is_string($catName) ? $catName : ''); ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($category->activeChildren->isNotEmpty()): ?>
                        <div class="store-header__category-item" @click.outside="openDropdown = openDropdown === '<?php echo e($category->id); ?>' ? null : openDropdown" @keydown.escape.stop="openDropdown = null">
                            <button type="button" class="store-header__category-trigger" @click="openDropdown = openDropdown === '<?php echo e($category->id); ?>' ? null : '<?php echo e($category->id); ?>'" :aria-expanded="openDropdown === '<?php echo e($category->id); ?>'" aria-haspopup="true" aria-controls="category-menu-<?php echo e($category->id); ?>">
                                <?php echo e($catName); ?>

                                <svg viewBox="0 0 20 20" fill="none" aria-hidden="true" :class="openDropdown === '<?php echo e($category->id); ?>' ? 'rotate-180' : ''"><path d="m5 7.5 5 5 5-5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </button>
                            <div id="category-menu-<?php echo e($category->id); ?>" x-cloak x-show="openDropdown === '<?php echo e($category->id); ?>'" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-1" class="store-header__dropdown" role="group" aria-label="<?php echo e($catName); ?> <?php echo e(__('subcategories')); ?>" @click="if ($event.target.closest('a')) openDropdown = null">
                                <a class="store-header__dropdown-parent" href="<?php echo e(route('shop', ['category' => $category->slug])); ?>"><?php echo e(__('Shop all')); ?> <?php echo e($catName); ?> <svg class="store-header__link-arrow" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $category->activeChildren; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <?php ($childName = $child->displayName()); ?>
                                    <?php ($childName = is_string($childName) ? $childName : ''); ?>
                                    <a href="<?php echo e(route('shop', ['category' => $child->slug])); ?>"><?php echo e($childName); ?><svg class="store-header__link-arrow" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </div>
                        </div>
                    <?php else: ?>
                        <a class="store-header__category-link" href="<?php echo e(route('shop', ['category' => $category->slug])); ?>"><?php echo e($catName); ?></a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <a href="<?php echo e(route('shop')); ?>" class="store-header__all-categories"><?php echo e(__('View all')); ?> <svg class="store-header__link-arrow" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
            </nav>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div id="mobile-navigation" x-cloak x-show="mobileMenuOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2" class="store-header__mobile lg:hidden">
        <nav aria-label="<?php echo e(__('Mobile navigation')); ?>">
            <form action="<?php echo e(route('search')); ?>" method="GET" class="mb-3 flex items-center gap-2">
                <input type="search" name="q" value="<?php echo e(request('q', '')); ?>" placeholder="<?php echo e(__('Search products...')); ?>" aria-label="<?php echo e(__('Search products')); ?>" class="flex-1 min-w-0 px-3.5 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                <button type="submit" class="px-3.5 py-2 text-sm font-medium bg-primary text-white rounded-lg"><?php echo e(__('Search')); ?></button>
            </form>
            <div class="store-header__mobile-main">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($customHeaderMenu)): ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $customHeaderMenu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menuItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <?php ($isActiveLink = request()->fullUrlIs($menuItem['url']) || request()->is(ltrim($menuItem['url'], '/'))); ?>
                        <a href="<?php echo e($menuItem['url']); ?>" <?php if($menuItem['open_in_new_tab']): ?> target="_blank" rel="noopener noreferrer" <?php endif; ?> <?php if($isActiveLink): ?> aria-current="page" <?php endif; ?>><?php echo e($menuItem['label']); ?><svg class="store-header__link-arrow" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <?php else: ?>
                    <a href="<?php echo e(route('home')); ?>" <?php if(request()->routeIs('home')): ?> aria-current="page" <?php endif; ?>><?php echo e(__('Home')); ?><svg class="store-header__link-arrow" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
                    <a href="<?php echo e(route('offers.index')); ?>" <?php if(request()->routeIs('offers.*')): ?> aria-current="page" <?php endif; ?>><?php echo e(__('Products & Combos')); ?><span class="store-header__offers-badge"><?php echo e(__('HOT')); ?></span></a>
                    <a href="<?php echo e(route('shop')); ?>" <?php if(request()->routeIs('shop')): ?> aria-current="page" <?php endif; ?>><?php echo e(__('Shop')); ?><svg class="store-header__link-arrow" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
                    <a href="<?php echo e(route('categories')); ?>" <?php if(request()->routeIs('categories')): ?> aria-current="page" <?php endif; ?>><?php echo e(__('Categories')); ?><svg class="store-header__link-arrow" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
                    <a href="<?php echo e(route('pages.show', 'size-guide')); ?>" <?php if(request()->is('page/size-guide')): ?> aria-current="page" <?php endif; ?>><?php echo e(__('Size Guide')); ?><svg class="store-header__link-arrow" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
                    <a href="<?php echo e(route('pages.show', 'delivery-info')); ?>" <?php if(request()->is('page/delivery-info')): ?> aria-current="page" <?php endif; ?>><?php echo e(__('Delivery')); ?><svg class="store-header__link-arrow" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($rootCategories->isNotEmpty()): ?>
                <div class="store-header__mobile-categories">
                    <p><?php echo e(__('Browse categories')); ?></p>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $rootCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <?php ($catName = $category->displayName()); ?>
                        <?php ($catName = is_string($catName) ? $catName : ''); ?>
                        <div class="store-header__mobile-category">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($category->activeChildren->isNotEmpty()): ?>
                                <button type="button" @click="openMobileCategory = openMobileCategory === '<?php echo e($category->id); ?>' ? null : '<?php echo e($category->id); ?>'" :aria-expanded="openMobileCategory === '<?php echo e($category->id); ?>'" aria-controls="mobile-category-<?php echo e($category->id); ?>">
                                    <?php echo e($catName); ?><svg viewBox="0 0 20 20" fill="none" aria-hidden="true" class="transition-transform duration-200" :class="openMobileCategory === '<?php echo e($category->id); ?>' ? 'rotate-180' : ''"><path d="m5 7.5 5 5 5-5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </button>
                                <div id="mobile-category-<?php echo e($category->id); ?>" x-cloak x-show="openMobileCategory === '<?php echo e($category->id); ?>'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="store-header__mobile-children">
                                    <a href="<?php echo e(route('shop', ['category' => $category->slug])); ?>"><?php echo e(__('Shop all')); ?> <?php echo e($catName); ?></a>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $category->activeChildren; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <?php ($childName = $child->displayName()); ?>
                                        <?php ($childName = is_string($childName) ? $childName : ''); ?>
                                        <a href="<?php echo e(route('shop', ['category' => $child->slug])); ?>"><?php echo e($childName); ?></a>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </div>
                            <?php else: ?>
                                <a href="<?php echo e(route('shop', ['category' => $category->slug])); ?>"><?php echo e($catName); ?><svg class="store-header__link-arrow" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <a href="<?php echo e(route('cart.page')); ?>" class="store-header__mobile-cart"><?php echo e(__('global.cart')); ?> <span class="store-header__mobile-cart-count <?php echo e($cartCount > 0 ? '' : 'hidden'); ?>"><?php echo e($cartCount); ?></span></a>
        </nav>
    </div>
</header>
<?php /**PATH C:\xampp\htdocs\clothing-store\clothing-store\resources\views/components/storefront/header.blade.php ENDPATH**/ ?>