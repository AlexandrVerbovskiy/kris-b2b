<?php

namespace App\Console\Commands;

use App\ExcelImport;
use Illuminate\Console\Command;
use League\Csv\Reader;
use League\Csv\Statement;
use Illuminate\Support\Facades\Storage;
use ZipArchive;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Http;

use Maatwebsite\Excel\Facades\Excel;
use App\Imports\MyImport;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\ToCollection;

class Worker extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:worker';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    private function downloadArchive($url, $filePath){
        $filename = basename($url);
        $extension = pathinfo($filename, PATHINFO_EXTENSION);
        $path = storage_path('app/'.$filePath . $filename);

        $response = Http::withOptions(['sink' => $path])->get($url);

        if ($response->ok()) {
            echo "File saved to storage at path: " . $path;
        } else {
            echo "Failed to download file";
        }
    }

    private function unzipper($zipFile, $destinationPath){
        if (file_exists(storage_path('app/' . $zipFile))) {
            $zip = new ZipArchive;
            if ($zip->open(storage_path('app/' . $zipFile)) === true) {
                $zip->extractTo(storage_path('app/' . $destinationPath));
                $zip->close();
            }
        }
    }

    private function readCsv($filename)
    {
        $csv = Reader::createFromPath($filename, 'r');
        $csv->setDelimiter(';');
        $csv->setHeaderOffset(0);

        $stmt = Statement::create();

        $records = $stmt->process($csv);
        foreach ($records as $record) {
            var_dump($record);
        }
    }

    public function readExcel($path)
    {
        // Використовуємо Laravel Excel, щоб зчитати дані з файлу
        $data = Excel::toArray(new ExcelImport, $path);

        // Отримуємо перший рядок, який містить заголовки
        $headers = array_shift($data);

        // Проходимось по кожному рядку даних та створюємо об'єкти
        $objects = array_map(function ($row) use ($headers) {
            // Створюємо новий об'єкт
            $object = new stdClass();

            // Заповнюємо об'єкт даними з рядка
            foreach ($headers as $index => $header) {
                $value = $row[$index] ?? null;
                $object->$header = $value;
            }

            // Повертаємо об'єкт
            return $object;
        }, $data);

        // Повертаємо масив об'єктів
        return $objects;
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        //$pathCsv = Storage::path('public\test.css');
        //$this->readCsv($pathCsv);

        //$this->downloadArchive("https://www.ingrammicro24.com/api/hourly_stock_pl.csv.zip", "public/");

        //$this->unzipper("public\hourly_stock_pl.csv.zip", "public");

        $pathXlsx = storage_path('app\public\temp.xlsx');
        $res = $this->readExcel($pathXlsx);

        dd($res);

        return Command::SUCCESS;
    }
}
