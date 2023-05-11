<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Http;
use League\Csv\Reader;
use League\Csv\Statement;
use Maatwebsite\Excel\Facades\Excel;
use League\Csv\Writer;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

trait FileWorksTrait
{
    protected function downloadArchive($url, $filePath)
    {
        $filename = basename($url);
        $path = storage_path('app/' . $filePath . $filename);
        $response = Http::withOptions(['sink' => $path, 'timeout' => 60])->get($url);

        if ($response->ok())
            return ["error" => false, "path" => $path, "storage_path" => $filePath . $filename];
        return ["error" => true, "message" => "An error occurred while uploading the archive"];
    }

    protected function unzipper($zip, $destination, $full_path = false)
    {
        try {
            if (!$full_path) {
                $zipFilePath = storage_path('app/' . $zip);
                $destinationPath = storage_path('app/' . $destination);
            } else {
                $zipFilePath = $zip;
                $destinationPath = $destination;
            }

            if (file_exists($zipFilePath)) {
                $zip = new ZipArchive;
                if ($zip->open($zipFilePath) === true) {
                    $zip->extractTo($destinationPath);
                    $zip->close();
                }
            }
            return ["error" => false];
        } catch (\Exception $e) {
            return ["error" => true, "message" => $e->getMessage()];
        }
    }

    protected function deleteFile($path, $full_path = false)
    {
        if (!$full_path) {
            if (file_exists(storage_path('app/' . $path))) unlink(storage_path('app/' . $path));
        } else {
            if (file_exists($path)) unlink($path);
        }
    }

    protected function deleteFilesFromFolders($path)
    {
        $files = glob(storage_path('app/' . $path) . '/*'); // Get an array of all files in the folder

        foreach ($files as $file) {
            if (is_file($file)) {
                unlink($file); // Delete the file
            }
        }
    }

    protected function getFileList($path, $full_path = false)
    {
        try {
            if ($full_path) {
                $directory = $path;
            } else {
                $directory = storage_path("app/" . $path);
            }
            $files = scandir($directory);

            $res = [];
            foreach ($files as $file) {
                $res[] = ['path' => $file, 'extension' => pathinfo($file, PATHINFO_EXTENSION)];
            }
            return ["error" => false, "files" => $res];
        } catch (\Exception $e) {
            return ["error" => true, "message" => $e->getMessage()];
        }
    }

    protected function saveCsv($data, $path, $full_path = false)
    {
        if (!$full_path) {
            $writer = Writer::createFromPath(storage_path('app/' . $path) . '.csv', 'a+');
        } else {
            $writer = Writer::createFromPath($path, 'w+');
        }
        $writer->setDelimiter(';');
        $writer->setEnclosure('"');
        $writer->setEscape('\\');

        $writer->insertOne(array_keys($data[0]));
        $writer->insertAll($data);
        $writer->__destruct();
    }

    protected function addRowToCsv($elem, $full_path)
    {
        $writer = Writer::createFromPath($full_path, 'a+');
        $writer->setDelimiter(';');
        $writer->setEnclosure('"');
        $writer->setEscape('\\');
        $writer->insertOne($elem);
        $writer->__destruct();
    }

    protected function getRandomRawsAndMark($filename, $count = 100)
    {
        $rows = $this->readCsv($filename, true);
        if (count($rows) < 1) return ['last' => true, 'need' => null];

        foreach ($rows as $key => $row) {
            if ($row['saved']) unset($rows[$key]);
        }

        if ($count > count($rows)) $count = count($rows);
        if ($count == 0) return ['last' => true, 'need' => null];

        $random_keys = array_rand($rows, $count);
        if ($count < 2) $random_keys = [$random_keys];

        $random_elements = array();
        foreach ($random_keys as $key) {
            $rows[$key]["saved"] = true;
            $this->addRowToCsv($rows[$key], $filename);
            $random_elements[] = $rows[$key];
            unset($rows[$key]);
        }
        if (count($rows) < 1) return ['last' => true, 'need' => $random_elements];

        return ['last' => false, 'need' => $random_elements];
    }

    protected function readCsv($filename, $by_file_key = false, $delimiter = ";")
    {
        if (!file_exists($filename)) return [];
        $csv = Reader::createFromPath($filename, 'r');
        $csv->setDelimiter($delimiter);
        $csv->setHeaderOffset(0);

        $stmt = Statement::create();

        $records = $stmt->process($csv);

        $res = [];
        foreach ($records as $record) {
            if (!$by_file_key) {
                $res[] = $record;
            } else {
                /*if(array_key_exists($record[$record["key"]], $res)){
                    var_dump($record[$record["key"]]);
                }*/
                $res[$record[$record["key"]]] = $record;
            }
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
