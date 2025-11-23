<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class DailyReportExport implements FromCollection, WithHeadings, WithTitle, WithStyles, WithColumnWidths, WithColumnFormatting
{
    protected $stats;

    public function __construct($stats)
    {
        $this->stats = $stats;
    }

    public function collection()
    {
        $data = collect([
            ['التاريخ', $this->stats['date']],
            ['إجمالي الطلبات', (int)$this->stats['total_orders']],
            ['الطلبات المكتملة', (int)$this->stats['completed_orders']],
        ]);

        // Add total revenue if available
        if (isset($this->stats['total_revenue'])) {
            $data->push(['إجمالي الإيرادات', (float)$this->stats['total_revenue']]);
        }

        $data->push(['', '']);
        $data->push(['الفئة', 'العدد']);

        foreach ($this->stats['tests_by_category'] as $item) {
            $data->push([$item->name_ar, (int)$item->count]);
        }

        return $data;
    }

    public function headings(): array
    {
        return ['البيان', 'القيمة'];
    }

    public function title(): string
    {
        return $this->stats['type'] === 'monthly' ? 'التقرير الشهري' : 'التقرير اليومي';
    }

    public function columnWidths(): array
    {
        return [
            'A' => 40,
            'B' => 20,
        ];
    }

    public function columnFormats(): array
    {
        return [
            'B' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1, // Format numbers with commas
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Set RTL direction for all cells
        $sheet->getStyle('A1:B' . ($sheet->getHighestRow()))->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_RIGHT)
            ->setVertical(Alignment::VERTICAL_CENTER);

        // Style header row
        $sheet->getStyle('A1:B1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 12,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'E0E0E0'],
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                ],
            ],
        ]);

        // Style data rows
        $highestRow = $sheet->getHighestRow();
        if ($highestRow > 1) {
            $sheet->getStyle('A2:B' . $highestRow)->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                    ],
                ],
            ]);
        }

        // Make numbers column numeric with proper formatting
        // Format rows 2-4 (stats) as numbers
        if ($highestRow >= 2) {
            $sheet->getStyle('B2:B' . min(4, $highestRow))->getNumberFormat()
                ->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
        }
        
        // Format category counts as numbers
        $categoryStartRow = 6; // After empty row and header
        if ($highestRow >= $categoryStartRow) {
            $sheet->getStyle('B' . $categoryStartRow . ':B' . $highestRow)->getNumberFormat()
                ->setFormatCode(NumberFormat::FORMAT_NUMBER);
        }

        return [];
    }
}

