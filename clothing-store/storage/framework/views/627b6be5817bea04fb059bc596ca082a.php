<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(settings('whatsapp_api_number')): ?>
<a href="https://wa.me/<?php echo e(settings('whatsapp_api_number')); ?>?text=<?php echo e(urlencode(__('Hi, I have a question about your products.'))); ?>" 
   target="_blank" 
   rel="noopener noreferrer"
   class="fixed bottom-6 right-6 z-50 bg-green-500 text-white p-3 rounded-full shadow-lg hover:bg-green-600 hover:-translate-y-0.5 active:scale-95 transition-all duration-200"
   aria-label="<?php echo e(__('Chat on WhatsApp')); ?>">
    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.454.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.471.099-.174.05-.372-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.42.01-.643.078-.223.068-.482.14-.74.213-.257.074-.55.16-.825.273-.274.113-.559.22-.84.324-.282.103-.559.189-.842.273-.283.085-.558.182-.837.249-.278.068-.553.1-.813.114-.274.005-.573-.062-.846-.2-.273-.14-.547-.382-.826-.655-.278-.274-.527-.598-.713-.845-.188-.25-.382-.51-.574-.669-.19-.15-.402-.273-.603-.373-.198-.098-.413-.173-.618-.223zM12 2C6.477 2 2 6.477 2 12c0 1.825.425 3.537 1.168 5.084L2 22l5.452-1.248A9.955 9.955 0 0012 22c5.523 0 10-4.477 10-10S17.523 2 12 2z"/>
    </svg>
</a>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?><?php /**PATH C:\xampp\htdocs\clothing-store\clothing-store\resources\views/components/storefront/whatsapp-float.blade.php ENDPATH**/ ?>