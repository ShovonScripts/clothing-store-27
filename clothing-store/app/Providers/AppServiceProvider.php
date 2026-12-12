<?php

namespace App\Providers;

use App\Models\Page;
use App\Models\Product;
use App\Observers\PageObserver;
use App\Observers\ProductObserver;
use App\Services\DeliveryChargeService;
use Filament\Forms\Components\BaseFileUpload;
use Filament\Forms\Components\FileUpload;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->scoped(DeliveryChargeService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('checkout', function (Request $request) {
            return Limit::perMinutes(10, 5)->by($request->ip());
        });

        RateLimiter::for('tracking', function (Request $request) {
            return Limit::perMinute(10)->by($request->ip());
        });

        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });

        RateLimiter::for('search-suggestions', function (Request $request) {
            return Limit::perMinute(30)->by($request->ip());
        });

        Page::observe(PageObserver::class);
        Product::observe(ProductObserver::class);

        // Ensure Filament FileUpload previews/metadata fetch from the active browser origin/port
        // rather than a mismatched APP_URL host (e.g. localhost vs 127.0.0.1:8000).
        FileUpload::configureUsing(function (FileUpload $fileUpload): void {
            $fileUpload->getUploadedFileUsing(static function (BaseFileUpload $component, string $file, string|array|null $storedFileNames): ?array {
                $uploaded = $component->getUploadedFile($file, $storedFileNames);

                if ($uploaded === null || blank($uploaded['url'] ?? null)) {
                    return $uploaded;
                }

                $path = parse_url((string) $uploaded['url'], PHP_URL_PATH);
                $host = parse_url((string) $uploaded['url'], PHP_URL_HOST);
                $appHost = parse_url((string) config('app.url'), PHP_URL_HOST);

                if ($path && str_starts_with($path, '/storage/') && ($component->getDiskName() === 'public' || $host === $appHost || in_array($host, ['localhost', '127.0.0.1'], true))) {
                    $uploaded['url'] = asset(ltrim($path, '/'));
                }

                return $uploaded;
            });
        });
    }
}
