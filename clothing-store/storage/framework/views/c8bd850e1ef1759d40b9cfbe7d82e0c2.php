<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'total' => null,
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'total' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $bkashNumber = (string) settings('bkash_number', '');
    $instructionsEn = trim((string) settings('bkash_instructions_en', ''));
    $instructionsBn = trim((string) settings('bkash_instructions_bn', ''));
    $formattedTotal = $total !== null ? '৳'.number_format(((int) $total) / 100, 2) : null;
?>

<div class="space-y-4 mb-5">
    
    <div
        x-data="{
            copied: false,
            number: <?php echo \Illuminate\Support\Js::from($bkashNumber)->toHtml() ?>,
            copyNumber() {
                if (!this.number) return;
                const finish = () => {
                    this.copied = true;
                    setTimeout(() => { this.copied = false; }, 2000);
                };
                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(this.number).then(finish).catch(() => this.fallbackCopy(finish));
                } else {
                    this.fallbackCopy(finish);
                }
            },
            fallbackCopy(done) {
                const input = document.createElement('input');
                input.value = this.number;
                input.setAttribute('readonly', '');
                input.style.position = 'absolute';
                input.style.left = '-9999px';
                document.body.appendChild(input);
                input.select();
                try { document.execCommand('copy'); } catch (e) {}
                document.body.removeChild(input);
                done();
            }
        }"
        class="rounded-lg bg-white border border-pink-200 p-3.5 sm:p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3"
    >
        <div>
            <p class="text-xs font-medium text-pink-700">
                বিকাশ সেন্ড মানি নম্বর / bKash Send Money Number
            </p>
            <div class="flex flex-wrap items-center gap-2 mt-1">
                <span class="text-lg sm:text-xl font-bold font-mono tracking-wide text-pink-900 select-all" x-text="number"><?php echo e($bkashNumber); ?></span>
                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-pink-100 text-pink-800">
                    Personal
                </span>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($formattedTotal): ?>
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        Pay: <?php echo e($formattedTotal); ?>

                    </span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        <button
            type="button"
            @click="copyNumber()"
            :class="copied
                ? 'bg-emerald-600 text-white border-emerald-600 hover:bg-emerald-700'
                : 'bg-pink-600 text-white border-pink-600 hover:bg-pink-700'"
            class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-lg border text-xs sm:text-sm font-semibold transition-colors shadow-sm shrink-0 cursor-pointer"
        >
            <svg x-show="!copied" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
            </svg>
            <svg x-show="copied" x-cloak class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
            <span x-show="!copied">Copy Number / কপি করুন</span>
            <span x-show="copied" x-cloak>Copied! / কপি হয়েছে</span>
        </button>
    </div>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($instructionsBn !== '' || $instructionsEn !== ''): ?>
        <div class="rounded-lg bg-pink-100/60 border border-pink-200 px-3.5 py-2.5 text-xs sm:text-sm text-pink-900 space-y-1">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($instructionsBn !== ''): ?>
                <p><strong class="text-pink-950">বাংলা:</strong> <?php echo e($instructionsBn); ?></p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($instructionsEn !== ''): ?>
                <p><strong class="text-pink-950">English:</strong> <?php echo e($instructionsEn); ?></p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-xs sm:text-sm">
        <div class="rounded-lg bg-white/90 border border-pink-200 p-3.5 space-y-2">
            <h4 class="font-semibold text-pink-900 flex items-center gap-1.5">
                <span class="inline-block w-2 h-2 rounded-full bg-pink-600"></span>
                কীভাবে বিকাশে পেমেন্ট করবেন (বাংলা)
            </h4>
            <ol class="list-decimal list-inside space-y-1.5 text-gray-700 leading-relaxed">
                <li>আপনার ফোনের <strong>bKash অ্যাপ</strong> খুলুন অথবা ডায়াল করুন <strong>*247#</strong>।</li>
                <li>মেনু থেকে <strong>Send Money</strong> সিলেক্ট করুন এবং উপরের <strong class="font-mono"><?php echo e($bkashNumber); ?></strong> (Personal) নম্বরটি দিন।</li>
                <li>পেমেন্টের পরিমাণ <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($formattedTotal): ?><strong class="text-pink-800"><?php echo e($formattedTotal); ?></strong><?php else: ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?> লিখে আপনার বিকাশ <strong>PIN</strong> দিয়ে সেন্ড মানি সম্পন্ন করুন।</li>
                <li>টাকা পাঠানোর পর বিকাশ থেকে পাওয়া <strong>TrxID</strong> (যেমন: <code class="font-mono bg-pink-50 px-1 rounded">C12AB34D</code>), যে নম্বর থেকে পাঠিয়েছেন (<strong>Sender Number</strong>) ও টাকার পরিমাণ (<strong>Amount</strong>) নিচের ঘরে লিখে অর্ডার সাবমিট করুন।</li>
            </ol>
        </div>

        <div class="rounded-lg bg-white/90 border border-pink-200 p-3.5 space-y-2">
            <h4 class="font-semibold text-pink-900 flex items-center gap-1.5">
                <span class="inline-block w-2 h-2 rounded-full bg-pink-600"></span>
                How to Pay via bKash (English)
            </h4>
            <ol class="list-decimal list-inside space-y-1.5 text-gray-700 leading-relaxed">
                <li>Open your <strong>bKash App</strong> or dial <strong>*247#</strong> from your mobile.</li>
                <li>Select <strong>Send Money</strong> and enter the store number <strong class="font-mono"><?php echo e($bkashNumber); ?></strong> (Personal) using the Copy button above.</li>
                <li>Enter <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($formattedTotal): ?><strong class="text-pink-800"><?php echo e($formattedTotal); ?></strong><?php else: ?> the exact order total <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?> and confirm with your bKash <strong>PIN</strong>.</li>
                <li>After sending money, enter the <strong>TrxID</strong> from your confirmation SMS (e.g. <code class="font-mono bg-pink-50 px-1 rounded">C12AB34D</code>), your <strong>Sender Number</strong>, and the <strong>Amount (BDT)</strong> below to place your order.</li>
            </ol>
        </div>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\clothing-store\clothing-store\resources\views/components/storefront/bkash-instructions.blade.php ENDPATH**/ ?>