<?php

namespace CustomBlockParser\Controllers;

use App\Application\GeneratePlannerCommand;
use App\Csv\CsvPlannerSource;
use CustomBlockParser\Http\Response;
use finfo;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class HomeController extends Controller
{
    public function index(): Response
    {
        if (is_post()) {
            return $this->handleUpload();
        }

        return $this->view('index.html.twig');
    }

    private function handleUpload(): Response
    {
        [$sourceFile, $outputFilename] = $this->getFile();

        $command = new GeneratePlannerCommand();
        $spreadsheet = $command->generate($sourceFile);

        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        if (headers_sent($file, $line)) {
            throw new \RuntimeException("Headers already sent in $file on line $line");
        }

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $outputFilename . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    private function getFile(): array
    {
        $sourceFile = $_FILES['file']['tmp_name'];

        $fileInfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $fileInfo->file($sourceFile);

        if ($mimeType != 'text/csv') {
            throw new \RuntimeException('Invalid file type');
        }

        $date = (new CsvPlannerSource($sourceFile))->getExportDate();

        $outputFilename = basename($_FILES['file']['name'], '.csv');
        $outputFilename .= '_' . $date . '.xlsx';
        $outputFilename = strtolower(str_replace('-', ' ', $outputFilename));
        $outputFilename = strtolower(preg_replace('/\s+/', '_', $outputFilename));

        return [$sourceFile, $outputFilename];
    }
}