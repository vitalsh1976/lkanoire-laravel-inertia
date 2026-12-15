<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use getID3;
use Smalot\PdfParser\Parser as PdfParser;
use PhpOffice\PhpSpreadsheet\IOFactory as SpreadsheetIO;
use Throwable;

class FileAnalyzerService
{
    public function analyze(UploadedFile $file): array
    {
        $mime = $file->getMimeType();
        $path = $file->getRealPath();

        $type = $this->detectType($mime);
        $meta = null;

        try {
            $meta = match ($type) {
                'audio', 'video' => $this->getMediaDuration($path),
                'pdf'            => $this->getPdfPages($path),
                'excel'          => $this->getExcelSheets($path),
                'word'           => $this->getWordPages($path, $mime),
                default          => null,
            };
        } catch (Throwable $e) {
            // Если файл повреждён или защищён паролем, возвращаем тип без метаданных
            $meta = ['error' => 'Не удалось прочитать метаданные'];
        }

        return [
            'type' => $type,
            'mime' => $mime,
            'meta' => $meta,
        ];
    }

    private function detectType(?string $mime): string
    {
        if (!$mime) {
            return 'unknown';
        }

        if (str_starts_with($mime, 'audio/')) {
            return 'audio';
        }

        if (str_starts_with($mime, 'video/')) {
            return 'video';
        }

        if ($mime === 'application/pdf') {
            return 'pdf';
        }

        $excelMimes = [
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'application/vnd.oasis.opendocument.spreadsheet',
        ];
        if (in_array($mime, $excelMimes, true)) {
            return 'excel';
        }

        $wordMimes = [
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.oasis.opendocument.text',
        ];
        if (in_array($mime, $wordMimes, true)) {
            return 'word';
        }

        return 'other';
    }

    private function getMediaDuration(string $path): array
    {
        $getID3 = new getID3();
        $info = $getID3->analyze($path);

        $seconds = isset($info['playtime_seconds']) ? (int) round($info['playtime_seconds']) : null;

        return [
            'duration_seconds' => $seconds,
            'duration_formatted' => $info['playtime_string'] ?? null, // Например: "3:45"
        ];
    }

    private function getPdfPages(string $path): array
    {
        $parser = new PdfParser();
        $pdf = $parser->parseFile($path);

        return [
            'pages' => count($pdf->getPages()),
        ];
    }

    private function getExcelSheets(string $path): array
    {
        // Используем listWorksheetNames, чтобы не загружать весь файл в память
        $reader = SpreadsheetIO::createReaderForFile($path);
        $sheetNames = $reader->listWorksheetNames($path);

        return [
            'sheets' => count($sheetNames),
        ];
    }

    private function getWordPages(string $path, string $mime): array
    {
        if ($mime === 'application/vnd.openxmlformats-officedocument.wordprocessingml.document') {
            $zip = new \ZipArchive();

            if ($zip->open($path) === true) {
                // Читаем XML-файл со статистикой документа внутри архива .docx
                $xmlContent = $zip->getFromName('docProps/app.xml');
                $zip->close();

                if ($xmlContent !== false) {
                    $xml = simplexml_load_string($xmlContent);

                    if ($xml !== false && isset($xml->Pages)) {
                        $pages = (int) $xml->Pages;

                        return [
                            'pages' => $pages > 0 ? $pages : null,
                        ];
                    }
                }
            }
        }

        return ['pages' => null];
    }
}
