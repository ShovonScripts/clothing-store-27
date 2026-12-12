<footer class="bg-gray-50 border-t border-gray-100 mt-auto">
    <?php ($storeName = settings('store_name', config('store.name'))); ?>
    <?php ($storeLogo = settings('store_logo')); ?>
    <div class="container mx-auto px-4 py-12">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="lg:col-span-1">
                <a href="<?php echo e(route('home')); ?>" class="flex items-center gap-2 mb-4" aria-label="<?php echo e($storeName); ?> - Home">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($storeLogo): ?>
                        <img src="<?php echo e(\Illuminate\Support\Str::startsWith($storeLogo, ['http://', 'https://', '/']) ? $storeLogo : '/storage/'.ltrim($storeLogo, '/')); ?>" alt="" class="max-h-10 max-w-40 object-contain">
                    <?php else: ?>
                        <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" />
                            </svg>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <span class="text-xl font-bold text-primary"><?php echo e($storeName); ?></span>
                </a>
                <p class="text-sm text-gray-600 mb-4"><?php echo e(__('Men\'s fashion for the modern Bangladeshi gentleman. Quality clothing, fair prices, delivered to your door.')); ?></p>
                <div class="flex gap-4">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(settings('facebook_url')): ?>
                        <a href="<?php echo e(settings('facebook_url')); ?>" target="_blank" rel="noopener noreferrer" class="text-gray-400 hover:text-primary transition-colors" aria-label="Facebook">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                        </a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(settings('instagram_url')): ?>
                        <a href="<?php echo e(settings('instagram_url')); ?>" target="_blank" rel="noopener noreferrer" class="text-gray-400 hover:text-primary transition-colors" aria-label="Instagram">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(settings('tiktok_url')): ?>
                        <a href="<?php echo e(settings('tiktok_url')); ?>" target="_blank" rel="noopener noreferrer" class="text-gray-400 hover:text-primary transition-colors" aria-label="TikTok">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.548.621a11.83 11.83 0 0 0-2.502.31C8.413 1.367 7.023 3.057 6.603 4.923a11.436 11.436 0 0 0-1.017 3.272c-.182 1.418.04 2.837.574 4.087a13.158 13.158 0 0 0 1.647 3.736c.39.531.853 1.013 1.338 1.404.487.389.987.752 1.5.99.298.14.605.19.89.19.41 0 .81-.11 1.195-.258.733-.27 1.425-.68 2.045-1.13.414-.318.813-.67 1.19-1.042.382-.384.725-.795 1.018-1.21.425-.606.773-1.237 1.044-1.886.342-.827.544-1.68.602-2.548.058-.887.086-1.778.086-2.676 0-2.373-.34-4.665-1.016-6.804a7.442 7.442 0 0 0-2.797-4.12c-.838-.782-1.843-1.39-2.85-1.647-.41-.098-.838-.147-1.254-.147-.435 0-.873.053-1.275.155a7.44 7.44 0 0 0-3.79 1.13 9.152 9.152 0 0 0-1.33 3.52c-.146.885-.09 1.774.162 2.627.22.767.635 1.505 1.152 2.22.32.448.704.845 1.127 1.18.406.326.852.59 1.3.73.68.21 1.395.256 2.076.11.607-.127 1.168-.397 1.658-.797.73-.59 1.328-1.342 1.787-2.076.27-.438.473-.878.574-1.338a13.148 13.148 0 0 0-.574-4.087 11.413 11.413 0 0 0-3.272-1.017c-1.866-.42-3.556-2.11-4.924-4.302a11.82 11.82 0 0 0-.31-2.502c-.17-.822-.366-1.64-.621-2.449-.256-.81-.556-1.62-.899-2.418a11.798 11.798 0 0 1-1.018-3.639c-.188-1.017-.282-2.052-.282-3.102 0-2.403.37-4.762 1.105-7.03.736-2.268 1.923-4.415 3.537-6.115 1.613-1.7 3.614-3.032 5.845-3.763 2.23-.73 4.597-1.09 6.975-1.09 2.44 0 4.807.394 7.05 1.19 2.243.795 4.336 2.127 6.115 3.998z"/></svg>
                        </a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            <div>
                <h3 class="text-sm font-semibold text-gray-900 mb-4"><?php echo e(__('Quick Links')); ?></h3>
                <?php ($customFooterMenu = app(\App\Services\SettingsService::class)->footerMenu()); ?>
                <ul class="space-y-2 text-sm text-gray-600">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($customFooterMenu)): ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $customFooterMenu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menuItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <li><a href="<?php echo e($menuItem['url']); ?>" <?php if($menuItem['open_in_new_tab']): ?> target="_blank" rel="noopener noreferrer" <?php endif; ?> class="hover:text-primary transition-colors"><?php echo e($menuItem['label']); ?></a></li>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <?php else: ?>
                        <li><a href="<?php echo e(route('shop')); ?>" class="hover:text-primary transition-colors"><?php echo e(__('Shop All')); ?></a></li>
                        <li><a href="<?php echo e(route('categories')); ?>" class="hover:text-primary transition-colors"><?php echo e(__('Categories')); ?></a></li>
                        <li><a href="<?php echo e(route('pages.show', 'about')); ?>" class="hover:text-primary transition-colors"><?php echo e(__('About Us')); ?></a></li>
                        <li><a href="<?php echo e(route('pages.show', 'contact')); ?>" class="hover:text-primary transition-colors"><?php echo e(__('Contact')); ?></a></li>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-semibold text-gray-900 mb-4"><?php echo e(__('Support')); ?></h3>
                <ul class="space-y-2 text-sm text-gray-600">
                    <li><a href="<?php echo e(route('pages.show', 'delivery-info')); ?>" class="hover:text-primary transition-colors"><?php echo e(__('Delivery Information')); ?></a></li>
                    <li><a href="<?php echo e(route('pages.show', 'return-exchange')); ?>" class="hover:text-primary transition-colors"><?php echo e(__('Returns & Exchanges')); ?></a></li>
                    <li><a href="<?php echo e(route('pages.show', 'size-guide')); ?>" class="hover:text-primary transition-colors"><?php echo e(__('Size Guide')); ?></a></li>
                    <li><a href="<?php echo e(route('pages.show', 'privacy-policy')); ?>" class="hover:text-primary transition-colors"><?php echo e(__('Privacy Policy')); ?></a></li>
                    <li><a href="<?php echo e(route('pages.show', 'terms')); ?>" class="hover:text-primary transition-colors"><?php echo e(__('Terms of Service')); ?></a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-semibold text-gray-900 mb-4"><?php echo e(__('Contact Us')); ?></h3>
                <ul class="space-y-2 text-sm text-gray-600">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(settings('store_phone')): ?>
                        <li class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 2.257a11.042 11.042 0 005.516 5.516l2.257-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                            <a href="tel:<?php echo e(settings('store_phone')); ?>" class="hover:text-primary transition-colors"><?php echo e(settings('store_phone')); ?></a>
                        </li>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(settings('store_email')): ?>
                        <li><a href="mailto:<?php echo e(settings('store_email')); ?>" class="hover:text-primary transition-colors"><?php echo e(settings('store_email')); ?></a></li>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(settings('store_website')): ?>
                        <li><a href="<?php echo e(settings('store_website')); ?>" class="hover:text-primary transition-colors" target="_blank" rel="noopener noreferrer"><?php echo e(__('Visit our website')); ?></a></li>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(settings('store_address')): ?>
                        <li class="flex items-start gap-2">
                            <svg class="w-5 h-5 shrink-0 text-gray-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 21s-7-5.686-7-11a7 7 0 1114 0c0 5.314-7 11-7 11z" /><circle cx="12" cy="10" r="2.5" /></svg>
                            <span><?php echo e(settings('store_address')); ?></span>
                        </li>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(settings('whatsapp_api_number')): ?>
                        <li class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                            <a href="https://wa.me/<?php echo e(settings('whatsapp_api_number')); ?>" target="_blank" rel="noopener noreferrer" class="hover:text-primary transition-colors"><?php echo e(__('WhatsApp')); ?></a>
                        </li>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </ul>
            </div>
        </div>

        <div class="mt-8 pt-8 border-t border-gray-200">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-sm text-gray-500 text-center md:text-left">
                    &copy; <?php echo e(date('Y')); ?> <?php echo e($storeName); ?>. <?php echo e(__('All rights reserved.')); ?>

                </p>
                <div class="flex items-center gap-4 text-sm text-gray-500">
                    <a href="<?php echo e(route('pages.show', 'privacy-policy')); ?>" class="hover:text-primary transition-colors"><?php echo e(__('Privacy Policy')); ?></a>
                    <a href="<?php echo e(route('pages.show', 'terms')); ?>" class="hover:text-primary transition-colors"><?php echo e(__('Terms of Service')); ?></a>
                </div>
            </div>
            <p class="text-xs text-gray-400 text-center mt-4">
                <?php echo e(__('Web Developer:')); ?>

                <a href="https://wa.me/8810841104424" target="_blank" rel="noopener noreferrer" class="hover:text-primary transition-colors">Shovon</a>
                <span class="mx-1">&middot;</span>
                <?php echo e(__('Content Designer:')); ?>

                <a href="https://wa.me/8801580672143" target="_blank" rel="noopener noreferrer" class="hover:text-primary transition-colors">Drew Mahadi</a>
            </p>
        </div>
    </div>
</footer>
<?php /**PATH C:\xampp\htdocs\clothing-store\clothing-store\resources\views/components/storefront/footer.blade.php ENDPATH**/ ?>