<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Helpers\FileWorksTrait;
use Illuminate\Support\Facades\Storage;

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


    use FileWorksTrait;

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $distributor_number = "1";
        $unzipper_path = "public\distributor".$distributor_number;
        $resDownload = $this->downloadArchive("https://www.ingrammicro24.com/api/hourly_stock_pl.csv.zip", "public/");
        var_dump($resDownload);

        $archive_path = $resDownload['storage_path'];
        $this->unzipper($archive_path, $unzipper_path);

        $files = $this->getFileList($unzipper_path);

        $file_infos = [];
        foreach ($files as $file){
            if($file['extension']==="csv"){
                $new_array = $this->readCsv(Storage::path($file['path']));
                $file_infos = array_merge($file_infos, $new_array);
            }
        }
        var_dump(count($file_infos));
        //var_dump($file_infos);

        //csv
        //$pathCsv = Storage::path('public\test.css');
        //$this->readCsv($pathCsv);
        //$this->downloadArchive("https://www.ingrammicro24.com/api/hourly_stock_pl.csv.zip", "public/");
        //$this->unzipper("public\hourly_stock_pl.csv.zip", "public");

        //excel
        //$pathXlsx = storage_path('app\public\temp.xlsx');
        //$res = $this->readExcel($pathXlsx);
        //if(is_null($res)) return Command::SUCCESS;
        //dd($res);

        return Command::SUCCESS;
    }
}
