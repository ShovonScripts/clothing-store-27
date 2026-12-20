<?php

declare(strict_types=1);

namespace App\Enums;

enum NavigationGroup: string
{
    case Orders = 'Orders';
    case Catalog = 'Catalog';
    case Customers = 'Customers';
    case Marketing = 'Marketing';
    case Banners = 'Banners';
    case Content = 'Content';
    case Delivery = 'Delivery';
    case SEO = 'SEO';
    case Settings = 'Settings';
}
