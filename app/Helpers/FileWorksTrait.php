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

    protected function deleteFile($path, $full_path = false)
    {
        if (!$full_path) {
            unlink(storage_path('app/' . $path));
        } else {
            unlink($path);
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

    protected function getFileList($path)
    {
        $directory = storage_path("app/".$path);
        $files = scandir($directory);

        $res = [];
        foreach ($files as $file) {
            $res[] = ['path' => $file, 'extension' => pathinfo($file, PATHINFO_EXTENSION)];
        }
        return $res;
    }

    protected function saveCsv($data, $path, $full_path = false)
    {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=data.csv');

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

    protected function addRowToCsv($elem, $full_path){
        $writer = Writer::createFromPath($full_path, 'a+');
        $writer->setDelimiter(';');
        $writer->setEnclosure('"');
        $writer->setEscape('\\');
        $writer->insertOne($elem);
        $writer->__destruct();
    }

    protected function getRandomRawAndMark($filename)
    {
        $start_time = microtime(true);
        $rows = $this->readCsv($filename, true);
        $end_time = microtime(true);
        $execution_time = $end_time - $start_time;
        var_dump("Open file time: ".$execution_time);

        var_dump(count($rows));
        if (count($rows) < 1) return ['last'=>true, 'need'=>null];

        var_dump("Before: ".count($rows));
        foreach ($rows as $key=>$row){
            if($row['saved']) unset($rows[$key]);
        }
        var_dump("After: ".count($rows));

        $row_keys = array_keys($rows);
        if (count($row_keys) < 1) return ['last'=>true, 'need'=>null];

        //$first_index = random_int(0, count($row_keys)-1);
        $first_index = count($row_keys)-1;
        $need = $rows[$row_keys[$first_index]];
        unset($row_keys[$first_index]);
        $need['saved'] = true;

        if(count($row_keys)<1) return ['last'=>true, 'need'=>$need];

        $start_time = microtime(true);
        $this->addRowToCsv($need, $filename);
        $end_time = microtime(true);
        $execution_time = $end_time - $start_time;
        var_dump("Saving file time: ".$execution_time);
        return ['last'=>false, 'need'=>$need];
    }

    protected function readCsv($filename, $by_file_key=false)
    {
        $csv = Reader::createFromPath($filename, 'r');
        $csv->setDelimiter(';');
        $csv->setHeaderOffset(0);

        $stmt = Statement::create();

        $records = $stmt->process($csv);
        $res = [];
        foreach ($records as $record) {
            if(!$by_file_key) {
                $res[] = $record;
            }else{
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
