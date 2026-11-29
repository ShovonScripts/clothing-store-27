<?php

namespace App\Filament\Resources\Categories\Pages;

use App\Filament\Resources\Categories\CategoryResource;
use App\Models\Category;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCategory extends EditRecord
{
    protected static string $resource = CategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->disabled(fn (Category $record): bool => $record->products()->exists())
                ->tooltip(fn (Category $record): ?string => $record->products()->exists()
                    ? __('Categories with products cannot be deleted. Reassign or remove their products first.')
                    : null),
        ];
    }
}
