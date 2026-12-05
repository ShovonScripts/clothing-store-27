<div class="shop-filters">
    <div class="shop-filters__heading">
        <h2><?php echo e(__('Filters')); ?></h2>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($this->hasActiveFilters()): ?>
            <button type="button" wire:click="clearFilters" class="shop-filters__clear"><?php echo e(__('Clear all')); ?></button>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <div class="shop-filter-group">
        <label for="<?php echo e($filterPrefix); ?>-category" class="shop-filter-group__label"><?php echo e(__('Category')); ?></label>
        <select id="<?php echo e($filterPrefix); ?>-category" wire:model.live="categorySlug" class="shop-select">
            <option value=""><?php echo e(__('All categories')); ?></option>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $this->filterCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <option value="<?php echo e($category->slug); ?>"><?php echo e($category->displayName()); ?></option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $category->activeChildren; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <option value="<?php echo e($child->slug); ?>">— <?php echo e($child->displayName()); ?></option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </select>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($this->filterColors->isNotEmpty()): ?>
        <fieldset class="shop-filter-group">
            <legend class="shop-filter-group__label"><?php echo e(__('Color')); ?></legend>
            <div class="shop-filter-colors">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $this->filterColors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $color): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <label class="shop-color-option" title="<?php echo e($color->display_name); ?>">
                        <input class="peer sr-only" type="checkbox" wire:model.live="colors" value="<?php echo e($color->id); ?>" aria-label="<?php echo e($color->display_name); ?>">
                        <span class="shop-color-option__swatch" style="--shop-swatch: <?php echo e($color->hex); ?>" aria-hidden="true"></span>
                        <span class="shop-color-option__name"><?php echo e($color->display_name); ?></span>
                    </label>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        </fieldset>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <fieldset class="shop-filter-group">
        <legend class="shop-filter-group__label"><?php echo e(__('Size')); ?></legend>
        <div class="shop-filter-sizes">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['XS', 'S', 'M', 'L', 'XL', 'XXL', '3XL']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $size): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <label class="shop-size-option">
                    <input class="peer sr-only" type="checkbox" wire:model.live="sizes" value="<?php echo e($size); ?>">
                    <span><?php echo e($size); ?></span>
                </label>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>
    </fieldset>

    <fieldset class="shop-filter-group">
        <legend class="shop-filter-group__label"><?php echo e(__('Price range')); ?></legend>
        <p class="shop-filter-group__hint"><?php echo e(__('Enter prices in BDT.')); ?></p>
        <div class="shop-price-fields">
            <label for="<?php echo e($filterPrefix); ?>-price-min">
                <span><?php echo e(__('Min')); ?></span>
                <span class="shop-price-input"><span><?php echo e(config('store.currency_symbol')); ?></span><input id="<?php echo e($filterPrefix); ?>-price-min" type="number" inputmode="numeric" min="0" step="1" wire:model.live.debounce.500ms="priceMin" placeholder="0"></span>
            </label>
            <label for="<?php echo e($filterPrefix); ?>-price-max">
                <span><?php echo e(__('Max')); ?></span>
                <span class="shop-price-input"><span><?php echo e(config('store.currency_symbol')); ?></span><input id="<?php echo e($filterPrefix); ?>-price-max" type="number" inputmode="numeric" min="0" step="1" wire:model.live.debounce.500ms="priceMax" placeholder="<?php echo e(__('Any')); ?>"></span>
            </label>
        </div>
    </fieldset>
</div>
<?php /**PATH C:\xampp\htdocs\clothing-store\clothing-store\resources\views/storefront/partials/shop-filters.blade.php ENDPATH**/ ?>