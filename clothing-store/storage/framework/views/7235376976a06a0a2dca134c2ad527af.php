<div class="min-h-screen bg-gray-50">
    <?php
        $isProduct = $landing->isProductTarget();
        $isCombo = $landing->isComboTarget();
        $targetName = $landing->getTargetDisplayName();
        $youtubeEmbedUrl = $landing->getYoutubeEmbedUrl();
        $activeImage = $gallery[$activeImageIndex] ?? ($gallery[0] ?? null);
        $ctaLabel = $landing->cta_label ?: __('Buy Now');
        $outOfStock = $this->isOutOfStock();
        $bkashAvailable = $this->bkashAvailable;
        $codEnabled = $this->codEnabled;
    ?>

    <div class="container mx-auto max-w-6xl px-4 py-6 sm:py-10">
        <!-- Promotional Hero Section -->
        <section class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-10 p-4 sm:p-6 lg:p-8">
                <!-- Gallery & Media Column -->
                <div class="lg:col-span-6 space-y-4">
                    <div class="relative aspect-[4/5] w-full overflow-hidden rounded-xl bg-gray-100">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activeImage): ?>
                            <img src="<?php echo e($activeImage['large']); ?>"
                                 alt="<?php echo e($activeImage['alt']); ?>"
                                 class="h-full w-full object-cover"
                                 fetchpriority="high">
                        <?php else: ?>
                            <div class="flex h-full w-full items-center justify-center text-gray-300">
                                <svg class="h-20 w-20" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/>
                                </svg>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($discountPercentage > 0): ?>
                            <span class="absolute top-3 left-3 inline-flex items-center rounded-full bg-red-600 px-3 py-1 text-xs sm:text-sm font-bold text-white shadow">
                                <?php echo e($discountPercentage); ?>% <?php echo e(__('OFF')); ?>

                            </span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <span class="absolute top-3 right-3 inline-flex items-center rounded-full bg-gray-900/80 px-3 py-1 text-xs font-semibold text-white">
                            <?php echo e($isCombo ? __('Combo Bundle') : __('Special Offer')); ?>

                        </span>
                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($gallery) > 1): ?>
                        <div class="flex gap-2 overflow-x-auto pb-1" role="list" aria-label="<?php echo e(__('Offer gallery')); ?>">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $gallery; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <button type="button"
                                        wire:click="setActiveImage(<?php echo e($index); ?>)"
                                        aria-label="<?php echo e(__('View image :num', ['num' => $index + 1])); ?>"
                                        aria-pressed="<?php echo e($activeImageIndex === $index ? 'true' : 'false'); ?>"
                                        class="h-16 w-16 sm:h-20 sm:w-20 flex-shrink-0 overflow-hidden rounded-lg border-2 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-primary <?php echo e($activeImageIndex === $index ? 'border-primary' : 'border-transparent hover:border-gray-300'); ?>">
                                    <img src="<?php echo e($image['thumb']); ?>" alt="<?php echo e($image['alt']); ?>" class="h-full w-full object-cover" loading="lazy">
                                </button>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($youtubeEmbedUrl): ?>
                        <div class="aspect-video w-full overflow-hidden rounded-xl bg-black">
                            <iframe src="<?php echo e($youtubeEmbedUrl); ?>"
                                    title="<?php echo e($landing->headline); ?> - <?php echo e(__('Video')); ?>"
                                    class="h-full w-full border-0"
                                    loading="lazy"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                    referrerpolicy="strict-origin-when-cross-origin"
                                    allowfullscreen></iframe>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <!-- Offer Details & CTA Column -->
                <div class="lg:col-span-6 flex flex-col justify-between space-y-6">
                    <div class="space-y-4">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center rounded-full bg-primary/10 px-3 py-1 text-xs font-semibold text-primary">
                                <?php echo e($isCombo ? __('Exclusive Combo') : __('Featured Product Offer')); ?>

                            </span>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($outOfStock): ?>
                                <span class="inline-flex items-center rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                    <?php echo e(__('Out of Stock')); ?>

                                </span>
                            <?php else: ?>
                                <span class="inline-flex items-center rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                    <?php echo e(__('In Stock')); ?> (<?php echo e($maxStock); ?> <?php echo e(__('available')); ?>)
                                </span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <div>
                            <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-gray-900 leading-tight">
                                <?php echo e($landing->headline); ?>

                            </h1>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($targetName !== $landing->headline): ?>
                                <p class="mt-1.5 text-base sm:text-lg font-medium text-gray-700">
                                    <?php echo e($targetName); ?>

                                </p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <!-- Pricing Block -->
                        <div class="rounded-xl bg-gray-50 border border-gray-200 p-4 space-y-2">
                            <div class="flex flex-wrap items-baseline gap-3">
                                <span class="text-2xl sm:text-3xl font-extrabold text-gray-900">
                                    ৳<?php echo e(number_format($offerUnitPrice / 100, 2)); ?>

                                </span>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($regularUnitPrice && $regularUnitPrice > $offerUnitPrice): ?>
                                    <span class="text-base sm:text-lg text-gray-500 line-through">
                                        ৳<?php echo e(number_format($regularUnitPrice / 100, 2)); ?>

                                    </span>
                                    <span class="inline-flex items-center rounded-md bg-red-100 px-2.5 py-0.5 text-xs sm:text-sm font-bold text-red-700">
                                        <?php echo e(__('Save')); ?> ৳<?php echo e(number_format($savingsAmount / 100, 2)); ?> (<?php echo e($discountPercentage); ?>%)
                                    </span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <p class="text-xs text-gray-600">
                                <?php echo e(__('Cash on Delivery & Manual bKash available across Bangladesh')); ?>

                            </p>
                        </div>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($landing->description): ?>
                            <p class="text-sm sm:text-base text-gray-700 leading-relaxed">
                                <?php echo e($landing->description); ?>

                            </p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isCombo && $landing->combo): ?>
                            <div class="rounded-xl border border-gray-200 p-4 space-y-3">
                                <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-700">
                                    <?php echo e(__('What is included in this combo')); ?>

                                </h2>
                                <ul class="divide-y divide-gray-100">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $landing->combo->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <li class="py-2 flex items-center justify-between gap-3 text-sm">
                                            <div class="min-w-0">
                                                <p class="font-medium text-gray-900 truncate">
                                                    <?php echo e($item->product?->getDisplayNameAttribute() ?? __('Product')); ?>

                                                </p>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->variant): ?>
                                                    <p class="text-xs text-gray-500"><?php echo e($item->variant->getVariantLabel()); ?></p>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </div>
                                            <span class="flex-shrink-0 font-semibold text-gray-700">× <?php echo e($item->quantity); ?></span>
                                        </li>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </ul>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($landing->promo_content): ?>
                            <div class="prose prose-sm sm:prose max-w-none text-gray-700">
                                <?php echo \Illuminate\Support\Str::markdown($landing->promo_content, ['html_input' => 'strip', 'allow_unsafe_links' => false]); ?>

                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <!-- Primary Buy Now CTA -->
                    <div class="pt-4 border-t border-gray-100 space-y-3">
                        <button type="button"
                                wire:click="openCheckout"
                                <?php if($outOfStock): echo 'disabled'; endif; ?>
                                class="w-full min-h-[48px] px-6 py-3.5 rounded-xl bg-primary text-white font-semibold text-base sm:text-lg shadow-sm hover:bg-primary/90 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed">
                            <?php echo e($outOfStock ? __('Currently Out of Stock') : $ctaLabel); ?>

                        </button>
                        <div class="grid grid-cols-3 gap-2 text-center text-xs text-gray-600">
                            <div class="rounded-lg bg-gray-50 py-2 px-1"><?php echo e(__('Fast Delivery')); ?></div>
                            <div class="rounded-lg bg-gray-50 py-2 px-1"><?php echo e(__('COD & bKash')); ?></div>
                            <div class="rounded-lg bg-gray-50 py-2 px-1"><?php echo e(__('Easy Return')); ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Inline Order Confirmation (Same Page, No Redirect) -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($completedOrder): ?>
            <section id="offer-order-confirmation" class="mt-8 bg-white rounded-2xl border-2 border-green-500 shadow-sm p-5 sm:p-8" aria-live="polite">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-6 border-b border-gray-100">
                    <div class="flex items-start gap-3">
                        <div class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-full bg-green-100 text-green-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-xl sm:text-2xl font-bold text-gray-900"><?php echo e(__('Order Confirmed!')); ?></h2>
                            <p class="text-sm text-gray-600 mt-0.5">
                                <?php echo e(__('Order Number')); ?>: <span class="font-mono font-semibold text-gray-900"><?php echo e($completedOrder['order_number']); ?></span>
                            </p>
                        </div>
                    </div>
                    <span class="inline-flex items-center self-start rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-800">
                        <?php echo e($completedOrder['status_label']); ?> · <?php echo e($completedOrder['payment_status_label']); ?>

                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 py-6">
                    <div class="space-y-2 text-sm">
                        <h3 class="font-semibold text-gray-900"><?php echo e(__('Delivery Details')); ?></h3>
                        <p class="text-gray-700"><?php echo e($completedOrder['shipping_name']); ?> (<?php echo e($completedOrder['shipping_phone']); ?>)</p>
                        <p class="text-gray-600"><?php echo e($completedOrder['shipping_address']); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($completedOrder['district_name']): ?>, <?php echo e($completedOrder['district_name']); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></p>
                        <p class="text-gray-600"><?php echo e(__('Payment')); ?>: <?php echo e($completedOrder['payment_method_label']); ?></p>
                    </div>

                    <div class="space-y-2 text-sm">
                        <h3 class="font-semibold text-gray-900"><?php echo e(__('Order Summary')); ?></h3>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $completedOrder['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $orderedItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <div class="flex justify-between gap-2 text-gray-700">
                                <span><?php echo e($orderedItem['name']); ?> (<?php echo e($orderedItem['size']); ?> / <?php echo e($orderedItem['color']); ?>) × <?php echo e($orderedItem['qty']); ?></span>
                                <span class="font-medium">৳<?php echo e(number_format($orderedItem['line_total'] / 100, 2)); ?></span>
                            </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <div class="border-t border-gray-100 pt-2 space-y-1">
                            <div class="flex justify-between text-gray-600">
                                <span><?php echo e(__('Subtotal')); ?></span>
                                <span>৳<?php echo e(number_format($completedOrder['subtotal'] / 100, 2)); ?></span>
                            </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($completedOrder['discount'] > 0): ?>
                                <div class="flex justify-between text-green-600">
                                    <span><?php echo e(__('Discount')); ?></span>
                                    <span>-৳<?php echo e(number_format($completedOrder['discount'] / 100, 2)); ?></span>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <div class="flex justify-between text-gray-600">
                                <span><?php echo e(__('Delivery Charge')); ?></span>
                                <span>৳<?php echo e(number_format($completedOrder['delivery_charge'] / 100, 2)); ?></span>
                            </div>
                            <div class="flex justify-between font-bold text-base text-gray-900 pt-1">
                                <span><?php echo e(__('Total')); ?></span>
                                <span>৳<?php echo e(number_format($completedOrder['total'] / 100, 2)); ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap gap-3 pt-4 border-t border-gray-100">
                    <a href="<?php echo e(route('orders.invoice.customer-pdf', ['order' => $completedOrder['id']])); ?>" target="_blank" class="px-4 py-2.5 rounded-lg border border-gray-300 bg-white text-sm font-medium text-gray-800 hover:bg-gray-50">
                        <?php echo e(__('Download PDF Invoice')); ?>

                    </a>
                    <a href="<?php echo e(route('track.order')); ?>" class="px-4 py-2.5 rounded-lg border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50">
                        <?php echo e(__('Track Order')); ?>

                    </a>
                    <button type="button" wire:click="startNewOrder" class="px-4 py-2.5 rounded-lg bg-primary text-white text-sm font-medium hover:bg-primary/90">
                        <?php echo e(__('Place Another Order')); ?>

                    </button>
                </div>
            </section>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <!-- Same-Page Checkout Form Section -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showCheckout && ! $completedOrder): ?>
            <section id="offer-checkout" class="mt-8" aria-labelledby="offer-checkout-heading">
                <div class="mb-4">
                    <h2 id="offer-checkout-heading" class="text-xl sm:text-2xl font-bold text-gray-900">
                        <?php echo e(__('Complete Your Order')); ?>

                    </h2>
                    <p class="text-sm text-gray-600">
                        <?php echo e(__('Select your options and enter your delivery details below.')); ?>

                    </p>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($error): ?>
                    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
                        <?php echo e($error); ?>

                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['throttle'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
                        <?php echo e($message); ?>

                    </div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                    <!-- Left Form Controls -->
                    <div class="lg:col-span-7 space-y-5">
                        <!-- Variant / Combo Options Card -->
                        <div class="bg-white rounded-xl border border-gray-200 p-4 sm:p-6 space-y-5">
                            <h3 class="text-base sm:text-lg font-semibold text-gray-900">
                                <?php echo e($isCombo ? __('Combo Options & Quantity') : __('Select Size, Color & Quantity')); ?>

                            </h3>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isProduct): ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($availableColors->isNotEmpty()): ?>
                                    <div>
                                        <span class="block text-sm font-medium text-gray-700 mb-2"><?php echo e(__('Color')); ?></span>
                                        <div class="flex flex-wrap gap-2">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $availableColors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $colorOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                                <button type="button"
                                                        wire:click="selectColor(<?php echo e($colorOption['id']); ?>)"
                                                        aria-pressed="<?php echo e($selectedColorId === $colorOption['id'] ? 'true' : 'false'); ?>"
                                                        class="inline-flex items-center gap-2 min-h-[42px] px-3 py-2 rounded-lg border text-sm font-medium transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-primary <?php echo e($selectedColorId === $colorOption['id'] ? 'border-primary bg-primary/5 text-gray-900' : 'border-gray-300 bg-white text-gray-700 hover:bg-gray-50'); ?> <?php echo e(! $colorOption['in_stock'] ? 'opacity-60' : ''); ?>">
                                                    <span class="h-4 w-4 rounded-full border border-gray-300 flex-shrink-0" style="background-color: <?php echo e($colorOption['hex']); ?>"></span>
                                                    <span><?php echo e($colorOption['name']); ?></span>
                                                </button>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                        </div>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($availableSizes->isNotEmpty()): ?>
                                    <div>
                                        <span class="block text-sm font-medium text-gray-700 mb-2"><?php echo e(__('Size')); ?></span>
                                        <div class="flex flex-wrap gap-2">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $availableSizes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sizeOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                                <button type="button"
                                                        wire:click="selectSize('<?php echo e($sizeOption['size']); ?>')"
                                                        <?php if(! $sizeOption['in_stock']): echo 'disabled'; endif; ?>
                                                        aria-pressed="<?php echo e($selectedSize === $sizeOption['size'] ? 'true' : 'false'); ?>"
                                                        class="min-h-[42px] min-w-[48px] px-3.5 py-2 rounded-lg border text-sm font-semibold transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-primary <?php echo e($selectedSize === $sizeOption['size'] ? 'border-primary bg-primary text-white' : 'border-gray-300 bg-white text-gray-800 hover:bg-gray-50'); ?> disabled:opacity-40 disabled:line-through disabled:cursor-not-allowed">
                                                    <?php echo e($sizeOption['size']); ?>

                                                </button>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                        </div>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isCombo && $landing->combo): ?>
                                <div class="space-y-4">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $landing->combo->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <?php
                                            $itemVariants = $item->product
                                                ? $item->product->variants->where('is_active', true)
                                                : collect();
                                        ?>
                                        <div class="rounded-lg border border-gray-200 p-3.5 space-y-2">
                                            <div class="flex items-center justify-between gap-2">
                                                <span class="text-sm font-semibold text-gray-900">
                                                    <?php echo e($item->product?->getDisplayNameAttribute() ?? __('Product')); ?>

                                                </span>
                                                <span class="text-xs font-medium text-gray-600">
                                                    <?php echo e(__('Qty')); ?>: <?php echo e($item->quantity); ?> × <?php echo e($quantity); ?> = <?php echo e($item->quantity * $quantity); ?>

                                                </span>
                                            </div>

                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->product_variant_id && $item->variant): ?>
                                                <p class="text-xs text-gray-600">
                                                    <?php echo e(__('Fixed Variant')); ?>: <span class="font-medium text-gray-900"><?php echo e($item->variant->getVariantLabel()); ?></span>
                                                    (<?php echo e($item->variant->stock); ?> <?php echo e(__('in stock')); ?>)
                                                </p>
                                            <?php else: ?>
                                                <div>
                                                    <label for="combo-item-<?php echo e($item->id); ?>" class="block text-xs font-medium text-gray-700 mb-1">
                                                        <?php echo e(__('Choose Size / Color')); ?>

                                                    </label>
                                                    <select id="combo-item-<?php echo e($item->id); ?>"
                                                            wire:model.live="comboVariantSelections.<?php echo e($item->id); ?>"
                                                            class="w-full min-h-[42px] px-3 py-2 rounded-lg border border-gray-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary">
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $itemVariants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $variant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                                            <option value="<?php echo e($variant->id); ?>" <?php if($variant->stock < $item->quantity): echo 'disabled'; endif; ?>>
                                                                <?php echo e($variant->getVariantLabel()); ?> — <?php echo e($variant->stock > 0 ? $variant->stock.' '.__('in stock') : __('Out of stock')); ?>

                                                            </option>
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                                    </select>
                                                </div>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            <!-- Quantity -->
                            <div>
                                <label for="offer-quantity" class="block text-sm font-medium text-gray-700 mb-2"><?php echo e(__('Quantity')); ?></label>
                                <div class="inline-flex items-center rounded-lg border border-gray-300 bg-white">
                                    <button type="button"
                                            wire:click="decrementQuantity"
                                            <?php if($quantity <= 1): echo 'disabled'; endif; ?>
                                            aria-label="<?php echo e(__('Decrease quantity')); ?>"
                                            class="h-11 w-11 flex items-center justify-center text-lg font-semibold text-gray-700 hover:bg-gray-50 disabled:opacity-40">
                                        −
                                    </button>
                                    <input id="offer-quantity"
                                           type="number"
                                           min="1"
                                           max="<?php echo e(max(1, $maxStock)); ?>"
                                           wire:model.live="quantity"
                                           class="h-11 w-16 border-x border-gray-300 text-center text-sm font-semibold text-gray-900 focus:outline-none">
                                    <button type="button"
                                            wire:click="incrementQuantity"
                                            <?php if($quantity >= max(1, $maxStock)): echo 'disabled'; endif; ?>
                                            aria-label="<?php echo e(__('Increase quantity')); ?>"
                                            class="h-11 w-11 flex items-center justify-center text-lg font-semibold text-gray-700 hover:bg-gray-50 disabled:opacity-40">
                                        +
                                    </button>
                                </div>
                                <p class="mt-1 text-xs text-gray-500">
                                    <?php echo e(__('Max available: :count', ['count' => $maxStock])); ?>

                                </p>
                            </div>
                        </div>

                        <!-- Contact & Delivery Details -->
                        <div class="bg-white rounded-xl border border-gray-200 p-4 sm:p-6 space-y-4">
                            <h3 class="text-base sm:text-lg font-semibold text-gray-900"><?php echo e(__('Delivery Information')); ?></h3>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="offer-name" class="block text-sm font-medium text-gray-700 mb-1">
                                        <?php echo e(__('Full Name')); ?> <span class="text-red-500">*</span>
                                    </label>
                                    <input id="offer-name" type="text" wire:model.blur="form.name" required
                                           class="w-full min-h-[44px] px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['form.name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-xs text-red-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>

                                <div>
                                    <label for="offer-phone" class="block text-sm font-medium text-gray-700 mb-1">
                                        <?php echo e(__('Phone Number')); ?> <span class="text-red-500">*</span>
                                    </label>
                                    <input id="offer-phone" type="tel" wire:model.blur="form.phone" required placeholder="01XXXXXXXXX"
                                           class="w-full min-h-[44px] px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['form.phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-xs text-red-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </div>

                            <!-- Delivery Zone -->
                            <div>
                                <span class="block text-sm font-medium text-gray-700 mb-2">
                                    <?php echo e(__('Delivery Zone')); ?> <span class="text-red-500">*</span>
                                </span>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $zoneCharges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $zoneKey => $zoneInfo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <label class="flex items-center justify-between p-3.5 border-2 rounded-xl cursor-pointer transition-colors <?php echo e($form['delivery_zone'] === $zoneKey ? 'border-primary bg-primary/5' : 'border-gray-200 hover:bg-gray-50'); ?>">
                                            <span class="flex items-center gap-2.5">
                                                <input type="radio" wire:model.live="form.delivery_zone" value="<?php echo e($zoneKey); ?>" class="h-4 w-4 text-primary">
                                                <span>
                                                    <span class="block text-sm font-semibold text-gray-900"><?php echo e($zoneInfo['label']); ?></span>
                                                    <span class="block text-xs text-gray-500"><?php echo e($zoneInfo['days']); ?></span>
                                                </span>
                                            </span>
                                            <span class="text-sm font-bold text-gray-900">৳<?php echo e(number_format($zoneInfo['charge'] / 100, 0)); ?></span>
                                        </label>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['form.delivery_zone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-xs text-red-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="offer-district" class="block text-sm font-medium text-gray-700 mb-1">
                                        <?php echo e(__('District')); ?> <span class="text-red-500">*</span>
                                    </label>
                                    <select id="offer-district" wire:model.live="form.district_id" required
                                            class="w-full min-h-[44px] px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary">
                                        <option value=""><?php echo e(__('Select district')); ?></option>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $districts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $district): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                            <option value="<?php echo e($district['id']); ?>"><?php echo e($district['name']); ?></option>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    </select>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['form.district_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-xs text-red-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>

                                <div>
                                    <label for="offer-area" class="block text-sm font-medium text-gray-700 mb-1">
                                        <?php echo e(__('Area / Thana')); ?> <span class="text-red-500">*</span>
                                    </label>
                                    <input id="offer-area" type="text" wire:model.blur="form.area" required placeholder="e.g., Dhanmondi, Mirpur..."
                                           class="w-full min-h-[44px] px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['form.area'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-xs text-red-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </div>

                            <div>
                                <label for="offer-address" class="block text-sm font-medium text-gray-700 mb-1">
                                    <?php echo e(__('Full Delivery Address')); ?> <span class="text-red-500">*</span>
                                </label>
                                <textarea id="offer-address" rows="2" wire:model.blur="form.address" required placeholder="House, Road, Block, Landmark..."
                                          class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary"></textarea>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['form.address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-xs text-red-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <div>
                                <label for="offer-note" class="block text-sm font-medium text-gray-700 mb-1">
                                    <?php echo e(__('Order Note (Optional)')); ?>

                                </label>
                                <input id="offer-note" type="text" wire:model.blur="form.note" placeholder="Any delivery note..."
                                       class="w-full min-h-[44px] px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary">
                            </div>

                            <!-- Honeypot -->
                            <div class="hidden" aria-hidden="true">
                                <label for="offer-website">Website</label>
                                <input id="offer-website" type="text" wire:model="honeypot" tabindex="-1" autocomplete="off">
                            </div>
                        </div>

                        <!-- Payment Method -->
                        <div class="bg-white rounded-xl border border-gray-200 p-4 sm:p-6 space-y-4">
                            <h3 class="text-base sm:text-lg font-semibold text-gray-900">
                                <?php echo e(__('Payment Method')); ?> <span class="text-red-500">*</span>
                            </h3>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($codEnabled): ?>
                                    <label class="flex items-center gap-3 p-4 border-2 rounded-xl cursor-pointer transition-colors <?php echo e($form['payment_method'] === 'cod' ? 'border-primary bg-primary/5' : 'border-gray-200 hover:bg-gray-50'); ?>">
                                        <input type="radio" wire:model.live="form.payment_method" value="cod" class="h-4 w-4 text-primary">
                                        <div>
                                            <span class="block text-sm font-semibold text-gray-900"><?php echo e(__('Cash on Delivery')); ?></span>
                                            <span class="block text-xs text-gray-500"><?php echo e(__('Pay cash upon delivery')); ?></span>
                                        </div>
                                    </label>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($bkashAvailable): ?>
                                    <label class="flex items-center gap-3 p-4 border-2 rounded-xl cursor-pointer transition-colors <?php echo e($form['payment_method'] === 'bkash_send_money' ? 'border-primary bg-primary/5' : 'border-gray-200 hover:bg-gray-50'); ?>">
                                        <input type="radio" wire:model.live="form.payment_method" value="bkash_send_money" class="h-4 w-4 text-primary">
                                        <div>
                                            <span class="block text-sm font-semibold text-gray-900"><?php echo e(__('bKash Send Money')); ?></span>
                                            <span class="block text-xs text-gray-500"><?php echo e(__('Manual bKash transfer + TrxID')); ?></span>
                                        </div>
                                    </label>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['form.payment_method'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-xs text-red-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showBkashFields && $bkashAvailable): ?>
                                <div class="rounded-xl border border-pink-200 bg-pink-50 p-4 space-y-4">
                                    <?php if (isset($component)) { $__componentOriginal878eb3e20fc32651d6a8028dfd60f99c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal878eb3e20fc32651d6a8028dfd60f99c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.storefront.bkash-instructions','data' => ['total' => $pricing['total'] ?? null]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('storefront.bkash-instructions'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['total' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($pricing['total'] ?? null)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal878eb3e20fc32651d6a8028dfd60f99c)): ?>
<?php $attributes = $__attributesOriginal878eb3e20fc32651d6a8028dfd60f99c; ?>
<?php unset($__attributesOriginal878eb3e20fc32651d6a8028dfd60f99c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal878eb3e20fc32651d6a8028dfd60f99c)): ?>
<?php $component = $__componentOriginal878eb3e20fc32651d6a8028dfd60f99c; ?>
<?php unset($__componentOriginal878eb3e20fc32651d6a8028dfd60f99c); ?>
<?php endif; ?>

                                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                        <div>
                                            <label for="offer-bkash-sender" class="block text-xs font-medium text-pink-900 mb-1">
                                                <?php echo e(__('Sender Number')); ?> <span class="text-red-500">*</span>
                                            </label>
                                            <input id="offer-bkash-sender" type="tel" wire:model.blur="form.bkash_sender" placeholder="01XXXXXXXXX" required
                                                   class="w-full min-h-[42px] px-3 py-2 border border-pink-200 bg-white rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-pink-500">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['form.bkash_sender'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-xs text-red-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </div>

                                        <div>
                                            <label for="offer-bkash-trxid" class="block text-xs font-medium text-pink-900 mb-1">
                                                <?php echo e(__('TrxID')); ?> <span class="text-red-500">*</span>
                                            </label>
                                            <input id="offer-bkash-trxid" type="text" wire:model.blur="form.bkash_trxid" placeholder="C12AB34D" required
                                                   class="w-full min-h-[42px] px-3 py-2 border border-pink-200 bg-white rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-pink-500">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['form.bkash_trxid'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-xs text-red-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </div>

                                        <div>
                                            <label for="offer-bkash-amount" class="block text-xs font-medium text-pink-900 mb-1">
                                                <?php echo e(__('Amount Sent (BDT)')); ?> <span class="text-red-500">*</span>
                                            </label>
                                            <input id="offer-bkash-amount" type="number" step="0.01" min="0.01" wire:model.blur="form.bkash_amount"
                                                   placeholder="<?php echo e($pricing ? number_format($pricing['total'] / 100, 2, '.', '') : ''); ?>" required
                                                   class="w-full min-h-[42px] px-3 py-2 border border-pink-200 bg-white rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-pink-500">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['form.bkash_amount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-xs text-red-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>

                    <!-- Right Sticky Order Summary & Submit -->
                    <div class="lg:col-span-5">
                        <div class="bg-white rounded-xl border border-gray-200 p-4 sm:p-6 space-y-5 lg:sticky lg:top-24" aria-live="polite">
                            <h3 class="text-base sm:text-lg font-semibold text-gray-900"><?php echo e(__('Order Summary')); ?></h3>

                            <div class="flex items-start justify-between gap-3 pb-4 border-b border-gray-100 text-sm">
                                <div>
                                    <p class="font-semibold text-gray-900"><?php echo e($targetName); ?></p>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isProduct && $selectedVariant): ?>
                                        <p class="text-xs text-gray-500"><?php echo e($selectedVariant->getVariantLabel()); ?> × <?php echo e($quantity); ?></p>
                                    <?php elseif($isCombo): ?>
                                        <p class="text-xs text-gray-500"><?php echo e(__('Combo Bundle')); ?> × <?php echo e($quantity); ?></p>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                                <span class="font-semibold text-gray-900">
                                    ৳<?php echo e(number_format(($offerUnitPrice * $quantity) / 100, 2)); ?>

                                </span>
                            </div>

                            <!-- Optional Coupon -->
                            <div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pricing && $pricing['coupon']): ?>
                                    <div class="flex items-center justify-between rounded-lg bg-green-50 border border-green-200 p-3 text-sm">
                                        <div>
                                            <p class="font-medium text-green-800"><?php echo e($pricing['coupon']['code']); ?></p>
                                            <p class="text-xs text-green-700">-৳<?php echo e(number_format($pricing['coupon']['discount'] / 100, 2)); ?></p>
                                        </div>
                                        <button type="button" wire:click="removeCoupon" class="text-xs font-medium text-red-600 hover:underline"><?php echo e(__('Remove')); ?></button>
                                    </div>
                                <?php else: ?>
                                    <label for="offer-coupon" class="sr-only"><?php echo e(__('Coupon Code')); ?></label>
                                    <div class="flex gap-2">
                                        <input id="offer-coupon" type="text" wire:model.blur="form.coupon_code" placeholder="<?php echo e(__('Coupon code (optional)')); ?>"
                                               class="flex-1 min-h-[42px] px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary">
                                        <button type="button" wire:click="applyCoupon" class="min-h-[42px] px-4 py-2 rounded-lg border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50">
                                            <?php echo e(__('Apply')); ?>

                                        </button>
                                    </div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['form.coupon_code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <p class="mt-1 text-xs text-red-600"><?php echo e($message); ?></p>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pricing): ?>
                                <dl class="space-y-2 text-sm border-t border-gray-100 pt-4">
                                    <div class="flex justify-between">
                                        <dt class="text-gray-600"><?php echo e(__('Subtotal')); ?></dt>
                                        <dd class="font-medium text-gray-900">৳<?php echo e(number_format($pricing['subtotal'] / 100, 2)); ?></dd>
                                    </div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pricing['discount'] > 0): ?>
                                        <div class="flex justify-between text-green-600">
                                            <dt><?php echo e(__('Coupon Discount')); ?></dt>
                                            <dd class="font-medium">-৳<?php echo e(number_format($pricing['discount'] / 100, 2)); ?></dd>
                                        </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <div class="flex justify-between">
                                        <dt class="text-gray-600"><?php echo e(__('Delivery Charge')); ?></dt>
                                        <dd class="font-medium text-gray-900">৳<?php echo e(number_format($pricing['delivery_charge'] / 100, 2)); ?></dd>
                                    </div>
                                    <div class="flex justify-between border-t border-gray-100 pt-3 text-base font-bold text-gray-900">
                                        <dt><?php echo e(__('Order Total')); ?></dt>
                                        <dd>৳<?php echo e(number_format($pricing['total'] / 100, 2)); ?></dd>
                                    </div>
                                </dl>
                            <?php else: ?>
                                <p class="text-sm text-gray-500"><?php echo e(__('Select district and options to calculate total.')); ?></p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            <button type="button"
                                    wire:click="submit"
                                    wire:loading.attr="disabled"
                                    wire:target="submit"
                                    <?php if($outOfStock): echo 'disabled'; endif; ?>
                                    class="w-full min-h-[48px] px-6 py-3.5 rounded-xl bg-primary text-white font-semibold text-base shadow-sm hover:bg-primary/90 transition-colors disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2">
                                <span wire:loading.remove wire:target="submit"><?php echo e(__('Confirm Order')); ?></span>
                                <span wire:loading wire:target="submit" class="inline-flex items-center gap-2">
                                    <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    <?php echo e(__('Placing Order...')); ?>

                                </span>
                            </button>
                        </div>
                    </div>
                </div>
            </section>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    document.addEventListener('offers:scroll-to-checkout', function () {
        requestAnimationFrame(function () {
            var el = document.getElementById('offer-checkout');
            if (el) {
                el.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
    document.addEventListener('offers:scroll-to-confirmation', function () {
        requestAnimationFrame(function () {
            var el = document.getElementById('offer-order-confirmation');
            if (el) {
                el.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
</script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\xampp\htdocs\clothing-store\clothing-store\resources\views/livewire/storefront/offers-index.blade.php ENDPATH**/ ?>