<?php

namespace App\Filament\Exports;

use App\Models\DataService;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;

class DataServiceExporter extends Exporter
{
    protected static ?string $model = DataService::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('vehicle_name')
                ->label('Nama Kendaraan'),
            ExportColumn::make('rupiah')
                ->label('Biaya (IDR)')
                ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.')),
            ExportColumn::make('date')
                ->label('Tanggal')
                ->formatStateUsing(fn ($state) => $state->format('d/m/Y')),
            ExportColumn::make('created_at')
                ->label('Dibuat')
                ->formatStateUsing(fn ($state) => $state->format('d/m/Y H:i')),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Your data service export has completed and ' . number_format($export->successful_rows) . ' ' . str('row')->plural($export->successful_rows) . ' exported.';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . number_format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to export.';
        }

        return $body;
    }
}
