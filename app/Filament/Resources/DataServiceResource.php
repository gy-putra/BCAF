<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DataServiceResource\Pages;
use App\Filament\Resources\DataServiceResource\RelationManagers;
use App\Filament\Exports\DataServiceExporter;
use App\Models\DataService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions\Exports\Enums\ExportFormat;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Support\RawJs;

class DataServiceResource extends Resource
{
    protected static ?string $model = DataService::class;

    protected static ?string $navigationIcon = 'heroicon-o-wrench-screwdriver';

    protected static ?string $navigationGroup = 'Vehicle Data';

    protected static ?string $navigationLabel = 'Data Service';

    protected static ?string $modelLabel = 'Data Service';

    protected static ?string $pluralModelLabel = 'Data Services';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('vehicle_name')
                    ->label('Nama Kendaraan')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('Masukkan nama kendaraan'),

                Forms\Components\TextInput::make('rupiah')
                    ->label('Biaya (IDR)')
                    ->required()
                    ->numeric()
                    ->prefix('Rp')
                    ->placeholder('0')
                    ->mask(RawJs::make('$money($input)'))
                    ->stripCharacters(',')
                    ->minValue(0)
                    ->step(1000),

                Forms\Components\DatePicker::make('date')
                    ->label('Tanggal')
                    ->required()
                    ->default(now())
                    ->displayFormat('d/m/Y')
                    ->format('Y-m-d'),

                Forms\Components\Textarea::make('description')
                    ->label('Deskripsi')
                    ->placeholder('Masukkan deskripsi service (opsional)')
                    ->rows(3)
                    ->maxLength(1000),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('vehicle_name')
                    ->label('Nama Kendaraan')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('rupiah')
                    ->label('Biaya (IDR)')
                    ->money('IDR')
                    ->sortable()
                    ->summarize([
                        Tables\Columns\Summarizers\Sum::make()
                            ->money('IDR')
                            ->label('Total Biaya'),
                    ]),

                Tables\Columns\TextColumn::make('date')
                    ->label('Tanggal')
                    ->date('d/m/Y')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('description')
                    ->label('Deskripsi')
                    ->searchable()
                    ->limit(50)
                    ->wrap(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\Filter::make('date')
                    ->form([
                        Forms\Components\DatePicker::make('date_from')
                            ->label('Dari Tanggal'),
                        Forms\Components\DatePicker::make('date_until')
                            ->label('Sampai Tanggal'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['date_from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('date', '>=', $date),
                            )
                            ->when(
                                $data['date_until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('date', '<=', $date),
                            );
                    }),
            ])
            ->headerActions([
                Tables\Actions\ExportAction::make()
                    ->exporter(DataServiceExporter::class)
                    ->formats([
                        ExportFormat::Xlsx,
                    ])
                    ->label('Export XLSX')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('date', 'desc')
            ->groups([
                Tables\Grouping\Group::make('date')
                    ->label('Tanggal')
                    ->date()
                    ->collapsible(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDataServices::route('/'),
            'create' => Pages\CreateDataService::route('/create'),
            'edit' => Pages\EditDataService::route('/{record}/edit'),
        ];
    }
}
