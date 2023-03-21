<?php

namespace App\Console\Commands;

use App\Helpers\FileWorksTrait;
use Illuminate\Console\Command;

class Test2Worker extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:test_w2';

    use FileWorksTrait;

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command test';

    public function saveDistributor2InNormalFormat($name="index"){
        $distributor = "distributor2";
        $folder = str_replace(" ", "",$distributor);
        $path = storage_path("app/public/$folder/$name.csv");
        var_dump($path);
        $res = $this->readCsv($path, false, ",");
        $this->deleteFile($path, true);
        $this->saveCsv($res, "public/distributor2/index");
    }

    public function handle()
    {
        $distributor = "distributor2";
        $folder = str_replace(" ", "",$distributor);
        $path = storage_path("app/public/$folder/index.csv");
        var_dump($path);
        $res = $this->readCsv($path, false);
        var_dump($res);
    }
}
