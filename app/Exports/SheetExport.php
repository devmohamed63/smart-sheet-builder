<?php

namespace App\Exports;

use App\Models\Sheet;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;

class SheetExport implements FromArray, WithHeadings, WithStyles, WithEvents
{
    protected $sheet;

    public function __construct(Sheet $sheet)
    {
        $this->sheet = $sheet;
    }

    /**
     * @return array
     */
    public function array(): array
    {
        $data = $this->sheet->data ?? [];
        $columns = $this->sheet->columns ?? [];
        $direction = $this->sheet->direction ?? 'rtl';
        
        // Ensure data rows are properly ordered by column indices
        $formattedData = [];
        foreach ($data as $row) {
            $formattedRow = [];
            foreach ($columns as $index => $column) {
                $formattedRow[] = $row[$index] ?? '';
            }
            // Reverse row order for RTL
            if ($direction === 'rtl') {
                $formattedRow = array_reverse($formattedRow);
            }
            $formattedData[] = $formattedRow;
        }
        
        return $formattedData;
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        $columns = $this->sheet->columns ?? [];
        $direction = $this->sheet->direction ?? 'rtl';
        
        // Reverse columns order for RTL
        if ($direction === 'rtl') {
            return array_reverse($columns);
        }
        
        return $columns;
    }

    /**
     * Apply styles to the worksheet
     */
    public function styles(Worksheet $sheet)
    {
        $direction = $this->sheet->direction ?? 'rtl';
        $alignment = $direction === 'rtl' ? Alignment::HORIZONTAL_RIGHT : Alignment::HORIZONTAL_LEFT;
        
        // Apply direction to all cells
        $highestRow = $sheet->getHighestRow();
        $highestColumn = $sheet->getHighestColumn();
        
        // Professional color scheme
        $headerBgColor = '4472C4'; // Professional blue
        $headerTextColor = 'FFFFFF'; // White
        $borderColor = 'D9D9D9'; // Light gray
        
        // Style header row with professional colors
        $sheet->getStyle('A1:' . $highestColumn . '1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 12,
                'color' => ['rgb' => $headerTextColor],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => $headerBgColor],
            ],
            'alignment' => [
                'horizontal' => $alignment,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => $borderColor],
                ],
            ],
        ]);
        
        // Style data rows
        if ($highestRow > 1) {
            $sheet->getStyle('A2:' . $highestColumn . $highestRow)->applyFromArray([
                'alignment' => [
                    'horizontal' => $alignment,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => $borderColor],
                    ],
                ],
            ]);
            
            // Alternate row colors for better readability
            for ($row = 2; $row <= $highestRow; $row++) {
                if ($row % 2 == 0) {
                    $sheet->getStyle('A' . $row . ':' . $highestColumn . $row)->applyFromArray([
                        'fill' => [
                            'fillType' => Fill::FILL_SOLID,
                            'startColor' => ['rgb' => 'F2F2F2'], // Light gray for even rows
                        ],
                    ]);
                }
            }
        }
        
        return [];
    }

    /**
     * Register events
    */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $direction = $this->sheet->direction ?? 'rtl';
                $worksheet = $event->sheet->getDelegate();
                $spreadsheet = $event->sheet->getParent();
                
                // Set RTL direction on the worksheet
                if ($direction === 'rtl') {
                    $worksheet->setRightToLeft(true);
                    // Also set on the active sheet
                    $spreadsheet->getActiveSheet()->setRightToLeft(true);
                } else {
                    $worksheet->setRightToLeft(false);
                    $spreadsheet->getActiveSheet()->setRightToLeft(false);
                }
                
                // Auto-size columns based on content
                $columns = $this->sheet->columns ?? [];
                $data = $this->sheet->data ?? [];
                $totalColumns = count($columns);
                
                // Calculate width for each column
                foreach ($columns as $index => $column) {
                    // For RTL, headings are reversed, so we need to map to correct Excel column
                    // In headings(), we reverse the array, so first column in original array
                    // becomes last column in Excel for RTL
                    if ($direction === 'rtl') {
                        // For RTL: reverse the index (last in array = first in Excel display)
                        $excelColumnIndex = $totalColumns - $index;
                    } else {
                        // For LTR: same order
                        $excelColumnIndex = $index + 1;
                    }
                    
                    $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($excelColumnIndex);
                    
                    // Calculate max width based on header name
                    $maxLength = mb_strlen($column);
                    
                    // Check all data rows for this column to find longest content
                    foreach ($data as $row) {
                        $cellValue = $row[$index] ?? '';
                        $cellLength = mb_strlen((string)$cellValue);
                        if ($cellLength > $maxLength) {
                            $maxLength = $cellLength;
                        }
                    }
                    
                    // Set column width (add padding: 2 characters for better readability)
                    // Minimum width: 10, Maximum width: 60 (increased for long content)
                    $calculatedWidth = max(10, min(60, $maxLength + 2));
                    $worksheet->getColumnDimension($columnLetter)->setWidth($calculatedWidth);
                }
            },
        ];
    }
}
