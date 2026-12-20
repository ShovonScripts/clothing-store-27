<div class="space-y-3">
    @forelse($logs as $log)
        @php
            $props = $log->properties ?? collect();
            $delta = (int) ($props['delta'] ?? 0);
            $oldStock = $props['old_stock'] ?? null;
            $newStock = $props['new_stock'] ?? null;
            $sku = $props['sku'] ?? '—';
            $productName = $props['product_name'] ?? __('global.product');
            $variantText = collect([$props['color'] ?? null, $props['size'] ?? null])->filter()->implode(' / ');
            $reason = $props['reason'] ?? null;
            $deltaClasses = match (true) {
                $delta > 0 => 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-500/15 dark:text-emerald-300 dark:border-emerald-500/30',
                $delta < 0 => 'bg-red-50 text-red-700 border-red-200 dark:bg-red-500/15 dark:text-red-300 dark:border-red-500/30',
                default => 'bg-gray-50 text-gray-700 border-gray-200 dark:bg-white/5 dark:text-gray-300 dark:border-white/10',
            };
        @endphp

        <div class="rounded-lg border border-gray-200 bg-white p-3.5 dark:border-white/10 dark:bg-gray-900">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-gray-900 dark:text-white truncate">
                        {{ $productName }}
                        @if($variantText)
                            <span class="font-normal text-gray-500 dark:text-gray-400">· {{ $variantText }}</span>
                        @endif
                    </p>
                    <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400 font-mono">
                        {{ __('SKU') }}: {{ $sku }}
                    </p>
                </div>
                <span class="shrink-0 inline-flex items-center rounded-md border px-2 py-0.5 text-xs font-semibold tabular-nums {{ $deltaClasses }}">
                    {{ $delta > 0 ? '+'.$delta : $delta }}
                </span>
            </div>

            <div class="mt-2 flex flex-wrap items-center justify-between gap-2 text-xs text-gray-600 dark:text-gray-300">
                <span class="tabular-nums">
                    @if($oldStock !== null && $newStock !== null)
                        {{ __('Stock') }}: <strong>{{ $oldStock }}</strong> → <strong>{{ $newStock }}</strong>
                    @else
                        {{ $log->description }}
                    @endif
                </span>
                <span class="text-gray-500 dark:text-gray-400">
                    {{ $log->causer?->name ?? __('System') }} · {{ $log->created_at?->diffForHumans() }}
                </span>
            </div>

            @if($reason)
                <p class="mt-2 rounded bg-gray-50 px-2.5 py-1.5 text-xs text-gray-600 dark:bg-white/5 dark:text-gray-300">
                    {{ $reason }}
                </p>
            @endif
        </div>
    @empty
        <div class="rounded-lg border border-gray-200 bg-white p-8 text-center dark:border-white/10 dark:bg-gray-900">
            <p class="text-sm font-medium text-gray-900 dark:text-white">{{ __('No stock adjustments yet') }}</p>
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ __('Every restock, deduction, or threshold update will appear here.') }}</p>
        </div>
    @endforelse
</div>
