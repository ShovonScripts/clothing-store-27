<?php

declare(strict_types=1);

namespace App\Filament\Resources\SizeCharts\Pages;

use App\Filament\Resources\SizeCharts\Schemas\SizeChartForm;
use App\Filament\Resources\SizeCharts\SizeChartResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSizeChart extends EditRecord
{
    protected static string $resource = SizeChartResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        return SizeChartForm::formatRecordDataForForm($data);
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return SizeChartForm::normalizeFormDataForStorage($data);
    }
}
