<?php

namespace App\Exports;

use App\Models\FuelFilling;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use Carbon\Carbon;

class FuelFillingExport implements FromCollection, WithHeadings, WithMapping, WithColumnFormatting
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate = null, $endDate = null)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $query = FuelFilling::query();
        
        if ($this->startDate && $this->endDate) {
            $query->whereBetween('date', [$this->startDate, $this->endDate]);
        }
        
        return $query->orderBy('date', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'Date',
            'Starting KM',
            'Ending KM', 
            'Miles Traveled',
            'Fuel Liters',
            'Price per Liter',
            'Total Cost'
        ];
    }

    public function map($fuelFilling): array
    {
        return [
            Carbon::parse($fuelFilling->date)->format('d/m/Y'),
            $fuelFilling->starting_km,
            $fuelFilling->ending_km,
            $fuelFilling->miles_traveled,
            $fuelFilling->fuel_liters,
            $fuelFilling->price_per_liter,
            $fuelFilling->total_cost
        ];
    }

    public function columnFormats(): array
    {
        return [
            'B' => NumberFormat::FORMAT_NUMBER,
            'C' => NumberFormat::FORMAT_NUMBER,
            'D' => NumberFormat::FORMAT_NUMBER_00,
            'E' => NumberFormat::FORMAT_NUMBER_00,
            'F' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
            'G' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
        ];
    }
}
