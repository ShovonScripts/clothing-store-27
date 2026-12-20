@props([
    'total' => null,
])

@php
    $bkashNumber = (string) settings('bkash_number', '');
    $instructionsBn = trim((string) settings('bkash_instructions_bn', ''));
    $formattedTotal = $total !== null ? '৳'.number_format(((int) $total) / 100) : null;
@endphp

<div class="space-y-4 mb-5">
    {{-- বিকাশ নম্বর ও কপি বাটন --}}
    <div
        x-data="{
            copied: false,
            number: @js($bkashNumber),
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
        class="rounded-xl bg-white border border-pink-200 p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3"
    >
        <div>
            <p class="text-xs font-semibold text-pink-700">
                বিকাশ সেন্ড মানি নম্বর
            </p>
            <div class="flex flex-wrap items-center gap-2 mt-1">
                <span class="text-xl sm:text-2xl font-bold font-mono tracking-wide text-pink-950 select-all" x-text="number">{{ $bkashNumber }}</span>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-pink-100 text-pink-800">
                    পার্সোনাল
                </span>
                @if ($formattedTotal)
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 tabular-nums">
                        মোট বিল: {{ $formattedTotal }}
                    </span>
                @endif
            </div>
        </div>

        <button
            type="button"
            @click="copyNumber()"
            :class="copied
                ? 'bg-emerald-600 text-white border-emerald-600 hover:bg-emerald-700'
                : 'bg-pink-600 text-white border-pink-600 hover:bg-pink-700'"
            class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl border text-xs sm:text-sm font-bold transition-colors shrink-0 cursor-pointer"
        >
            <svg x-show="!copied" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
            </svg>
            <svg x-show="copied" x-cloak class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
                <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
            <span x-show="!copied">নম্বর কপি করুন</span>
            <span x-show="copied" x-cloak>কপি হয়েছে!</span>
        </button>
    </div>

    {{-- ধাপে ধাপে বাংলা নির্দেশনা --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs sm:text-sm">
        <div class="rounded-xl bg-white border border-pink-200/80 p-3.5 flex items-start gap-3">
            <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-pink-600 text-xs font-bold text-white">১</span>
            <div>
                <p class="font-bold text-pink-950">ধাপ ১: বিকাশ খুলুন</p>
                <p class="mt-0.5 text-gray-600 leading-relaxed">আপনার ফোনের <strong>bKash অ্যাপ</strong> খুলুন অথবা ডায়াল করুন <strong class="font-mono">*247#</strong>।</p>
            </div>
        </div>

        <div class="rounded-xl bg-white border border-pink-200/80 p-3.5 flex items-start gap-3">
            <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-pink-600 text-xs font-bold text-white">২</span>
            <div>
                <p class="font-bold text-pink-950">ধাপ ২: Send Money করুন</p>
                <p class="mt-0.5 text-gray-600 leading-relaxed">মেনু থেকে <strong>Send Money</strong> সিলেক্ট করে <strong class="font-mono text-pink-900">{{ $bkashNumber }}</strong> নম্বরটি দিন।</p>
            </div>
        </div>

        <div class="rounded-xl bg-white border border-pink-200/80 p-3.5 flex items-start gap-3">
            <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-pink-600 text-xs font-bold text-white">৩</span>
            <div>
                <p class="font-bold text-pink-950">ধাপ ৩: টাকা পাঠান</p>
                <p class="mt-0.5 text-gray-600 leading-relaxed">পরিমাণ @if($formattedTotal)<strong class="text-emerald-700 tabular-nums">{{ $formattedTotal }}</strong>@else<strong>মোট বিল</strong>@endif লিখে আপনার বিকাশ <strong>PIN</strong> দিয়ে পেমেন্ট সম্পন্ন করুন।</p>
            </div>
        </div>

        <div class="rounded-xl bg-white border border-pink-200/80 p-3.5 flex items-start gap-3">
            <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-pink-600 text-xs font-bold text-white">৪</span>
            <div>
                <p class="font-bold text-pink-950">ধাপ ৪: তথ্য দিয়ে অর্ডার করুন</p>
                <p class="mt-0.5 text-gray-600 leading-relaxed">বিকাশ মেসেজের <strong>TrxID</strong>, <strong>প্রেরক নম্বর</strong> এবং <strong>টাকার পরিমাণ</strong> নিচে লিখে অর্ডার সাবমিট করুন।</p>
            </div>
        </div>
    </div>

    @if ($instructionsBn !== '')
        <p class="rounded-lg bg-pink-100/70 border border-pink-200 px-3.5 py-2 text-xs text-pink-950">
            <strong>বিশেষ নির্দেশনা:</strong> {{ $instructionsBn }}
        </p>
    @endif
</div>
