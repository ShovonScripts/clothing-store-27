<?php

declare(strict_types=1);

namespace App\Filament\Resources\SizeCharts\Pages;

use App\Filament\Resources\SizeCharts\Schemas\SizeChartForm;
use App\Filament\Resources\SizeCharts\SizeChartResource;
use Filament\Resources\Pages\CreateRecord;

class CreateSizeChart extends CreateRecord
{
    protected static string $resource = SizeChartResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return SizeChartForm::normalizeFormDataForStorage($data);
    }
}
