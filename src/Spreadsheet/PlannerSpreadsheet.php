<?php

namespace App\Spreadsheet;

use App\Domain\CustomBlock;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;

final class PlannerSpreadsheet
{
    public function generate(array $blocks, string $date): Spreadsheet
    {
        $sheet = (new Spreadsheet())->getActiveSheet();

        $sheet->fromArray([
            ['CB Number', 'Custom Block', 'Aisles', 'SSZ', 'Vehicle', 'Notes']
        ]);

        for ($i = 1; $i <= 99; $i++) {
            $sheet->setCellValue('A' . ($i + 1), $i);
        }

        /** @var CustomBlock $block */
        foreach ($blocks as $block) {
            $row = $block->number + 1;
            $sheet->setCellValue("A$row", $block->number);
            $sheet->setCellValue("B$row", $block->name);
            $sheet->setCellValue("C$row", $block->aisles);
        }

        $sheet->setTitle($date);

        $this->format($sheet);

        return $sheet->getParent();
    }

    private function format($sheet): void
    {
        foreach (['A' => 10, 'B' => 40, 'C' => 30, 'D' => 10, 'E' => 14, 'F' => 30] as $c => $w) {
            $sheet->getColumnDimension($c)->setWidth($w);
        }

        $sheet->getStyle('A1:F100')->applyFromArray([
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN],
            ],
        ]);

        $sheet->getStyle('A2:F100')->applyFromArray([
            'alignment' => [
                'vertical' => Alignment::VERTICAL_TOP,
            ],
        ]);

        $sheet->getStyle('A1:F1')->applyFromArray([
            'font' => ['bold' => true],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
                'wrapText' => true,
            ],
        ]);

        $sheet->getRowDimension(1)->setRowHeight(24);

        $sheet->getStyle('A1:F1')->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FFD3D3D3');

        $sheet->getStyle('A2:A100')->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->getStyle('C2:C100')->getAlignment()->setWrapText(true);
        $sheet->getStyle('F2:F100')->getAlignment()->setWrapText(true);

        $sheet->getPageSetup()
            ->setOrientation(PageSetup::ORIENTATION_LANDSCAPE)
            ->setFitToPage(true)
            ->setFitToWidth(1)
            ->setFitToHeight(0)
            ->setRowsToRepeatAtTopByStartAndEnd(1, 1);

        $sheet->getHeaderFooter()->setOddFooter('&L&B&A&B&CPage &P of &N');

        $sheet->freezePane('A2');
        $sheet->setSelectedCell('A2');
    }
}
