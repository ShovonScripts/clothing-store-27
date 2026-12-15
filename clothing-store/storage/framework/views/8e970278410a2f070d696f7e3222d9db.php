<div
    class="relative"
    x-data="{
        zoomed: false,
        originX: 50,
        originY: 50,
        onMouseMove(e) {
            if (window.innerWidth < 768) return;
            const rect = e.currentTarget.getBoundingClientRect();
            this.originX = Math.max(0, Math.min(100, ((e.clientX - rect.left) / rect.width) * 100));
            this.originY = Math.max(0, Math.min(100, ((e.clientY - rect.top) / rect.height) * 100));
            this.zoomed = true;
        },
        onMouseLeave() {
            this.zoomed = false;
        }
    }"
>
    <div
        class="aspect-square bg-gray-100 rounded-xl overflow-hidden relative"
        @mousemove="onMouseMove($event)"
        @mouseleave="onMouseLeave()"
    >
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($currentImage): ?>
            <img <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'gallery-main-'.e($currentImageIndex).''; ?>wire:key="gallery-main-<?php echo e($currentImageIndex); ?>"
                 src="<?php echo e($currentImage['url']); ?>"
                 alt="<?php echo e($currentImage['alt']); ?>"
                 :style="zoomed ? `transform: scale(1.85); transform-origin: ${originX}% ${originY}%;` : 'transform: scale(1);'"
                 class="w-full h-full object-cover animate-gallery-fade transition-transform duration-150 ease-out cursor-zoom-in"
                 loading="eager"
                 fetchpriority="high">
        <?php else: ?>
            <div class="w-full h-full flex items-center justify-center bg-gray-100">
                <svg class="w-16 h-16 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/>
                </svg>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($hasMultipleImages): ?>
            <button type="button"
                    wire:click="previousImage"
                    class="absolute left-2 top-1/2 -translate-y-1/2 p-2 bg-white/80 rounded-full hover:bg-white shadow-lg focus:outline-none focus:ring-2 focus:ring-primary"
                    aria-label="<?php echo e(__('Previous image')); ?>">
                <svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </button>

            <button type="button"
                    wire:click="nextImage"
                    class="absolute right-2 top-1/2 -translate-y-1/2 p-2 bg-white/80 rounded-full hover:bg-white shadow-lg focus:outline-none focus:ring-2 focus:ring-primary"
                    aria-label="<?php echo e(__('Next image')); ?>">
                <svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </button>

            <div class="absolute bottom-2 left-1/2 -translate-x-1/2 flex gap-1" role="tablist" aria-label="<?php echo e(__('Image thumbnails')); ?>">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <button type="button"
                            wire:click="setCurrentImage(<?php echo e($index); ?>)"
                            class="w-2 h-2 rounded-full transition-all focus:outline-none focus:ring-2 focus:ring-primary
                                <?php echo e($index == $currentImageIndex ? 'bg-primary' : 'bg-white/70 hover:bg-white'); ?>"
                            role="tab"
                            aria-selected="<?php echo e($index == $currentImageIndex ? 'true' : 'false'); ?>"
                            aria-label="<?php echo e(__('Image :number', ['number' => $index + 1])); ?>"></button>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($hasMultipleImages): ?>
        <div class="mt-3 overflow-x-auto pb-2">
            <div class="flex gap-2 min-w-max">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <button type="button"
                            wire:click="setCurrentImage(<?php echo e($index); ?>)"
                            class="relative w-20 h-20 flex-shrink-0 rounded-lg overflow-hidden border-2 transition-all
                                <?php echo e($index == $currentImageIndex ? 'border-primary' : 'border-transparent hover:border-gray-300'); ?>"
                            aria-label="<?php echo e(__('View image :number', ['number' => $index + 1])); ?>"
                            aria-current="<?php echo e($index == $currentImageIndex ? 'true' : 'false'); ?>">
                        <img src="<?php echo e($image['thumb']); ?>" alt="<?php echo e($image['alt']); ?>" class="w-full h-full object-cover">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($index == $currentImageIndex): ?>
                            <div class="absolute inset-0 bg-primary/20"></div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </button>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH C:\xampp\htdocs\clothing-store\clothing-store\resources\views/livewire/storefront/product-gallery.blade.php ENDPATH**/ ?>