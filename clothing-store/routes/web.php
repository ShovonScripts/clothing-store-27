<?php

use App\Http\Controllers\Api\DistrictController;
use App\Http\Controllers\OrderExportController;
use App\Http\Controllers\OrderInvoiceController;
use App\Http\Controllers\Storefront\CartController;
use App\Http\Controllers\Storefront\CategoryController;
use App\Http\Controllers\Storefront\HomeController;
use App\Http\Controllers\Storefront\LocaleController;
use App\Http\Controllers\Storefront\OfferController;
use App\Http\Controllers\Storefront\PageController;
use App\Http\Controllers\Storefront\ProductController;
use App\Http\Controllers\Storefront\RobotsController;
use App\Http\Controllers\Storefront\SitemapController;
use App\Livewire\Storefront\CartPage;
use App\Livewire\Storefront\Checkout;
use App\Livewire\Storefront\OrderSuccess;
use App\Livewire\Storefront\TrackOrder;
use App\Models\Order;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/shop', [CategoryController::class, 'index'])->name('shop');
Route::get('/categories', [CategoryController::class, 'categories'])->name('categories');

Route::get('/product/{product:slug}', [ProductController::class, 'show'])->name('product.show');

Route::get('/page/{page:slug}', [PageController::class, 'show'])->name('pages.show');

Route::get('/search', [ProductController::class, 'search'])->name('search');
Route::get('/search/suggestions', [ProductController::class, 'suggestions'])
    ->middleware('throttle:search-suggestions')
    ->name('search.suggestions');

Route::post('/locale', [LocaleController::class, 'switch'])->name('locale.switch');

Route::get('/cart', CartPage::class)->name('cart.page');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');

// Test route for Playwright (only in testing)
if (app()->environment('testing')) {
    Route::post('/test/set-cart', function (Request $request) {
        $variantId = $request->input('variant_id');
        $quantity = $request->input('quantity', 1);

        try {
            app(CartService::class)->add($variantId, $quantity);

            return response()->json(['success' => true]);
        } catch (Throwable $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 422);
        }
    })->name('test.set-cart');
}
Route::get('/checkout', Checkout::class)->name('checkout');
Route::get('/order/success/{order}', OrderSuccess::class)->name('order.success');
Route::get('/track', TrackOrder::class)->name('track.order');

Route::prefix('api')->group(function () {
    Route::get('/districts', [DistrictController::class, 'index'])->name('api.districts.index');
    Route::get('/districts/{district}/areas', [DistrictController::class, 'areas'])->name('api.districts.areas');
});

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', [RobotsController::class, 'index'])->name('robots');

Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function () {
    // Filament will handle admin routes
});

// Invoice & Print routes
Route::get('/orders/{order}/invoice', [OrderInvoiceController::class, 'show'])
    ->name('orders.invoice')
    ->middleware(['auth', 'permission:print_invoices']);

Route::get('/orders/{order}/invoice/pdf', [OrderInvoiceController::class, 'pdf'])
    ->name('orders.invoice.pdf')
    ->middleware(['auth', 'permission:print_invoices']);

Route::get('/admin/orders/invoices/pdf', [OrderInvoiceController::class, 'bulkPdf'])
    ->name('orders.invoice.bulk-pdf')
    ->middleware(['auth', 'permission:print_invoices', 'signed']);

Route::get('/orders/{order}/invoice/download', [OrderInvoiceController::class, 'customerPdf'])
    ->name('orders.invoice.customer-pdf');

Route::get('/orders/{order}/packing-slip', function (Order $order) {
    return view('orders.packing-slip', compact('order'));
})->name('orders.packing-slip')->middleware(['auth', 'permission:print_packing_slips']);

// CSV Export
Route::get('/orders/export/csv', [OrderExportController::class, 'csv'])
    ->name('orders.export.csv')
    ->middleware(['auth', 'permission:export_orders']);

// API for performance measurement (local only)
if (app()->environment('local')) {
    Route::get('/api/product-slug', function () {
        $slug = Product::where('is_active', true)->value('slug');

        return response()->json(['slug' => $slug]);
    })->name('api.product-slug');
}

// Offers & Combos Routes
Route::prefix('offers')->name('offers.')->group(function () {
    Route::get('/', [OfferController::class, 'index'])->name('index');
    Route::get('/{offer:slug}', [OfferController::class, 'show'])->name('show');
    Route::get('/combo/{combo:slug}', [OfferController::class, 'comboShow'])->name('combo');
});
