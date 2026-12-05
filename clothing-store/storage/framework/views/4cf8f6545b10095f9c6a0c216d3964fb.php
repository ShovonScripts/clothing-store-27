<?php $__env->startSection('title', __('Products & Combos') . ' - ' . settings('store_name', config('store.name'))); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .offers-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 1.5rem;
    }

    .offer-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 1rem;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .offer-card:hover {
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        border-color: #d1d5db;
        transform: translateY(-2px);
    }

    .offer-badge {
        position: absolute;
        top: 0.75rem;
        left: 0.75rem;
        z-index: 10;
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.25rem 0.5rem;
        border-radius: 0.375rem;
    }

    .combo-badge {
        background: linear-gradient(135deg, #8b5cf6, #a855f7);
        color: white;
    }

    .product-badge {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
    }

    .featured-badge {
        background: linear-gradient(135deg, #f59e0b, #d97706);
        color: white;
    }

    .promo-badge {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
    }

    .offer-image {
        aspect-ratio: 4/5;
        object-fit: cover;
        width: 100%;
    }

    .offer-content {
        padding: 1rem;
    }

    .offer-name {
        font-weight: 600;
        color: #111827;
        margin-bottom: 0.5rem;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .offer-price {
        display: flex;
        align-items: baseline;
        gap: 0.5rem;
        margin-bottom: 0.5rem;
    }

    .offer-price .offer-price-value {
        font-size: 1.25rem;
        font-weight: 700;
        color: #111827;
    }

    .offer-price .regular-price {
        font-size: 0.875rem;
        color: #9ca3af;
        text-decoration: line-through;
    }

    .discount-badge {
        background: #ef4444;
        color: white;
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.125rem 0.375rem;
        border-radius: 0.25rem;
    }

    .offer-actions {
        display: flex;
        gap: 0.5rem;
        margin-top: 1rem;
    }

    .offer-actions .btn {
        flex: 1;
        padding: 0.5rem 1rem;
        font-size: 0.875rem;
        font-weight: 500;
        border-radius: 0.5rem;
        transition: all 0.2s;
    }

    .btn-primary {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: white;
        border: none;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #1d4ed8, #1e40af);
    }

    .btn-outline {
        background: white;
        color: #2563eb;
        border: 1px solid #2563eb;
    }

    .btn-outline:hover {
        background: #eff6ff;
    }

    .filters-sidebar {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 1rem;
        padding: 1.5rem;
        height: fit-content;
        position: sticky;
        top: 5rem;
    }

    .filter-section {
        margin-bottom: 1.5rem;
        padding-bottom: 1.5rem;
        border-bottom: 1px solid #e5e7eb;
    }

    .filter-section:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }

    .filter-title {
        font-weight: 600;
        font-size: 0.875rem;
        color: #111827;
        margin-bottom: 0.75rem;
    }

    .filter-option {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 0;
        cursor: pointer;
    }

    .filter-option input[type="checkbox"],
    .filter-option input[type="radio"] {
        width: 1rem;
        height: 1rem;
        accent-color: #2563eb;
    }

    .filter-option label {
        font-size: 0.875rem;
        color: #374151;
        cursor: pointer;
        flex: 1;
    }

    .sort-select {
        width: 100%;
        padding: 0.5rem 0.75rem;
        border: 1px solid #d1d5db;
        border-radius: 0.5rem;
        font-size: 0.875rem;
        background: white;
    }

    .clear-filters {
        width: 100%;
        margin-top: 1rem;
        padding: 0.5rem;
        background: transparent;
        color: #ef4444;
        border: 1px solid #ef4444;
        border-radius: 0.5rem;
        font-size: 0.875rem;
        font-weight: 500;
    }

    .clear-filters:hover {
        background: #fef2f2;
    }

    @media (max-width: 1023px) {
        .filters-sidebar {
            position: fixed;
            inset: 0;
            z-index: 50;
            background: white;
            border-radius: 0;
            padding: 1.5rem;
            overflow-y: auto;
            transform: translateX(100%);
            transition: transform 0.3s ease;
        }

        .filters-sidebar.open {
            transform: translateX(0);
        }

        .filters-overlay {
            position: fixed;
            inset: 0;
            z-index: 40;
            background: rgba(0, 0, 0, 0.5);
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .filters-overlay.open {
            opacity: 1;
            visibility: visible;
        }
    }

    .mobile-filter-toggle {
        display: none;
    }

    @media (max-width: 1023px) {
        .mobile-filter-toggle {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 0.5rem;
            font-weight: 500;
        }

        .mobile-filter-toggle:focus {
            outline: 2px solid #2563eb;
            outline-offset: 2px;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="offers-page">
    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('storefront.offers-index');

$__keyOuter = $__key ?? null;

$__key = null;
$__componentSlots = [];

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-1551743979-0', $__key);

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
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\clothing-store\clothing-store\resources\views/storefront/offers/index.blade.php ENDPATH**/ ?>