<?php
namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class StatisticsExport implements FromCollection, WithHeadings
{
    protected $collection;

    public function __construct($collection)
    {
        $this->collection = $collection;
    }

    public function collection()
    {
        return $this->collection->map(function ($item) {
            return [
                'التصنيف' => $item['label'],
                'العدد' => $item['total'],
                'النسبة' => $item['percentage'] ?? 'N/A'
            ];
        });
    }

    public function headings(): array
    {
        return [
            'التصنيف',
            'العدد',
            'النسبة %'
        ];
    }
}
