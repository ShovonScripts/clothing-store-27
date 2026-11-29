<?php

declare(strict_types=1);

namespace App\Http\Controllers\Storefront;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class LocaleController extends Controller
{
    public function switch(Request $request): JsonResponse
    {
        $locale = $request->input('locale', 'en');

        if (! in_array($locale, ['en', 'bn'], true)) {
            $locale = 'en';
        }

        return response()->json(['success' => true, 'locale' => $locale])
            ->cookie('locale', $locale, 60 * 24 * 365, '/', null, false, true, false, 'lax');
    }
}
