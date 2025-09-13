<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FuelFillingResource\Pages;
use App\Filament\Resources\FuelFillingResource\RelationManagers;
use App\Models\FuelFilling;
use App\Exports\FuelFillingExport;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Support\RawJs;
use pxlrbt\FilamentExcel\Actions\Tables\ExportAction;
use pxlrbt\FilamentExcel\Exports\ExcelExport;

class FuelFillingResource extends Resource
{
    protected static ?string $model = FuelFilling::class;

    protected static ?string $navigationIcon = 'heroicon-o-beaker';
    
    protected static ?string $navigationGroup = 'Vehicle Data';
    
    protected static ?string $navigationLabel = 'Fuel Filling';
    
    protected static ?string $modelLabel = 'Fuel Filling';
    
    protected static ?string $pluralModelLabel = 'Fuel Filling';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\DatePicker::make('date')
                    ->label('Tanggal')
                    ->required()
                    ->default(now())
                    ->displayFormat('d/m/Y'),
                    
                Forms\Components\TextInput::make('starting_km')
                    ->label('Kilometer Awal')
                    ->required()
                    ->numeric()
                    ->suffix('km')
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Forms\Get $get, Forms\Set $set) {
                        self::calculateFields($get, $set);
                    }),
                    
                Forms\Components\TextInput::make('ending_km')
                    ->label('Kilometer Akhir')
                    ->required()
                    ->numeric()
                    ->suffix('km')
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Forms\Get $get, Forms\Set $set) {
                        self::calculateFields($get, $set);
                    }),
                    
                Forms\Components\TextInput::make('price_per_liter')
                    ->label('Harga per Liter')
                    ->required()
                    ->numeric()
                    ->prefix('Rp')
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Forms\Get $get, Forms\Set $set) {
                        self::calculateFields($get, $set);
                    }),
                    
                Forms\Components\TextInput::make('miles_traveled')
                    ->label('Jarak Tempuh')
                    ->numeric()
                    ->suffix('km')
                    ->disabled()
                    ->dehydrated(),
                    
                Forms\Components\TextInput::make('fuel_liters')
                    ->label('Liter Bahan Bakar')
                    ->numeric()
                    ->suffix('L')
                    ->disabled()
                    ->dehydrated(),
                    
                Forms\Components\TextInput::make('total_cost')
                    ->label('Total Biaya')
                    ->numeric()
                    ->prefix('Rp')
                    ->disabled()
                    ->dehydrated(),
            ]);
    }
    
    protected static function calculateFields(Forms\Get $get, Forms\Set $set): void
    {
        $startingKm = (float) $get('starting_km');
        $endingKm = (float) $get('ending_km');
        $pricePerLiter = (float) $get('price_per_liter');
        
        if ($startingKm && $endingKm && $endingKm > $startingKm) {
            $milesTraveled = $endingKm - $startingKm;
            $set('miles_traveled', $milesTraveled);
            
            // Assuming average fuel consumption of 10 km/L
            $fuelLiters = $milesTraveled / 10;
            $set('fuel_liters', round($fuelLiters, 2));
            
            if ($pricePerLiter) {
                $totalCost = $fuelLiters * $pricePerLiter;
                $set('total_cost', round($totalCost, 2));
            }
        }
    }

    public static function table(Table $table): Table
    {
        return $table
            ->headerActions([
                ExportAction::make()
                    ->label('Export Excel')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('success')
                    ->form([
                        Forms\Components\DatePicker::make('date_from')
                            ->label('Dari Tanggal')
                            ->default(now()->startOfMonth()),
                        Forms\Components\DatePicker::make('date_until')
                            ->label('Sampai Tanggal')
                            ->default(now()),
                    ])
                    ->exports([
                        ExcelExport::make()
                            ->fromTable()
                            ->withFilename(fn () => 'fuel-filling-' . now()->format('Y-m-d') . '.xlsx')
                            ->modifyQueryUsing(function ($query) {
                                // Filter akan diterapkan berdasarkan form data yang tersedia
                                return $query->orderBy('date', 'desc');
                            })
                    ])
            ])
            ->columns([
                Tables\Columns\TextColumn::make('date')
                    ->label('Tanggal')
                    ->date('d/m/Y'),
                    // ->sortable(),
                    
                Tables\Columns\TextColumn::make('starting_km')
                    ->label('KM Awal')
                    ->numeric()
                    ->suffix(' km'),
                    // ->sortable(),
                    
                Tables\Columns\TextColumn::make('ending_km')
                    ->label('KM Akhir')
                    ->numeric()
                    ->suffix(' km'),
                    // ->sortable(),
                    
                Tables\Columns\TextColumn::make('miles_traveled')
                    ->label('Jarak Tempuh')
                    ->numeric()
                    ->suffix(' km'),
                    // ->sortable(),
                    
                Tables\Columns\TextColumn::make('fuel_liters')
                    ->label('Liter BBM')
                    ->numeric(decimalPlaces: 2)
                    ->suffix(' L'),
                    // ->sortable(),
                    
                Tables\Columns\TextColumn::make('price_per_liter')
                    ->label('Harga/L')
                    ->money('IDR'),
                    // ->sortable(),
                    
                Tables\Columns\TextColumn::make('total_cost')
                    ->label('Total Biaya')
                    ->money('IDR')
                    // ->sortable()
                    ->summarize(Tables\Columns\Summarizers\Sum::make()
                        ->money('IDR')
                        ->label('Total Keseluruhan')),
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
            'index' => Pages\ListFuelFillings::route('/'),
            'create' => Pages\CreateFuelFilling::route('/create'),
            'edit' => Pages\EditFuelFilling::route('/{record}/edit'),
        ];
    }
}
