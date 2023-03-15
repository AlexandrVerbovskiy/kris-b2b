<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Http;
use League\Csv\Reader;
use League\Csv\Statement;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

trait FileWorksTrait
{
    protected function downloadArchive($url, $filePath)
    {
        $filename = basename($url);
        $path = storage_path('app/' . $filePath . $filename);
        $response = Http::withOptions(['sink' => $path])->get($url);

        if ($response->ok())
            return ["error" => false, "path" => $path, "storage_path" => $filePath . $filename];
        return ["error" => true, "message" => "An error occurred while uploading the archive"];
    }

    protected function unzipper($zipFile, $destinationPath)
    {
        if (file_exists(storage_path('app/' . $zipFile))) {
            $zip = new ZipArchive;
            if ($zip->open(storage_path('app/' . $zipFile)) === true) {
                $zip->extractTo(storage_path('app/' . $destinationPath));
                $zip->close();
            }
        }
    }

    protected function getFileList($path)
    {
        $files = Storage::files($path);
        $res = [];
        foreach ($files as $file) {
            $res[] = ['path' => $file, 'extension' => pathinfo($file, PATHINFO_EXTENSION)];
        }
        return $res;
    }

    protected function readCsv($filename)
    {
        $csv = Reader::createFromPath($filename, 'r');
        $csv->setDelimiter(';');
        $csv->setHeaderOffset(0);

        $stmt = Statement::create();

        $records = $stmt->process($csv);
        $res = [];
        foreach ($records as $record) {
            $res[] = $record;
        }
        return $res;
    }

    protected function readExcel($path)
    {
        // Використовуємо Laravel Excel, щоб зчитати дані з файлу
        $data = Excel::toArray(new ExcelImport, $path);
        if (count($data) < 1) return null;

        $body = $data[0];
        if (count($body) < 1) return null;

        $headers = $body[0];

        $res = [];
        for ($i = 1; $i < count($body); $i++) {
            $obj = [];
            foreach ($headers as $index => $header) {
                $obj[$header] = $body[$i][$index];
            }
            $res[] = $obj;
        }

        return $res;
    }
}
