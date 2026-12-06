<?php

declare(strict_types=1);

namespace App\Filament\Resources\SizeCharts\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SizeChartForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('Basic Information'))
                    ->schema([
                        TextInput::make('name')
                            ->label(__('Name (English)'))
                            ->required()
                            ->maxLength(255)
                            ->placeholder(__('e.g., T-Shirt / Polo (inches)')),
                        TextInput::make('name_bn')
                            ->label(__('Name (Bengali)'))
                            ->maxLength(255),
                        Toggle::make('is_active')
                            ->label(__('Active'))
                            ->default(true),
                    ])->columns(2),

                Section::make(__('Measurements Table'))
                    ->description(__('Add column headers first, then add one row per size with comma-separated values matching the columns.'))
                    ->schema([
                        TagsInput::make('headers')
                            ->label(__('Table Columns (Headers)'))
                            ->placeholder(__('Type column name and press Enter (e.g. Size, Chest, Length)'))
                            ->required()
                            ->helperText(__('Example tags: Size, Chest, Length, Shoulder')),
                        Repeater::make('rows')
                            ->label(__('Measurement Rows'))
                            ->schema([
                                TextInput::make('values')
                                    ->label(__('Row Values (comma-separated)'))
                                    ->placeholder('M, 38-40, 27-28, 17-18')
                                    ->required(),
                            ])
                            ->minItems(1)
                            ->defaultItems(1)
                            ->addActionLabel(__('Add Size Row'))
                            ->reorderable()
                            ->columnSpanFull(),
                    ])->columns(1),
            ]);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public static function normalizeFormDataForStorage(array $data): array
    {
        $headers = array_values(array_filter(
            array_map(static fn ($h): string => trim((string) $h), $data['headers'] ?? []),
            static fn (string $h): bool => $h !== '',
        ));

        $rows = [];
        foreach ($data['rows'] ?? [] as $row) {
            if (is_array($row) && array_key_exists('values', $row)) {
                $cells = array_map('trim', explode(',', (string) $row['values']));
                $rows[] = $cells;
            } elseif (is_array($row)) {
                $rows[] = array_values(array_map(static fn ($c): string => trim((string) $c), $row));
            }
        }

        $data['headers'] = $headers;
        $data['rows'] = $rows;

        return $data;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public static function formatRecordDataForForm(array $data): array
    {
        $formattedRows = [];
        foreach ($data['rows'] ?? [] as $row) {
            if (is_array($row)) {
                $formattedRows[] = ['values' => implode(', ', $row)];
            }
        }

        $data['rows'] = $formattedRows;

        return $data;
    }
}
