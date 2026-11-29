<?php

declare(strict_types=1);

namespace App\Http\Controllers\Storefront;

use App\Services\SeoService;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;

class RobotsController extends Controller
{
    public function index(SeoService $seoService): Response
    {
        return response($seoService->getRobotsTxt(), 200)
            ->header('Content-Type', 'text/plain; charset=utf-8');
    }
}
