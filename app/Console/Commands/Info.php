<?php

namespace App\Console\Commands;

use App\Helpers\FileWorksTrait;
use Illuminate\Console\Command;

class Info extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:info';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command info';

    use FileWorksTrait;

    private function showInfo($distributor){
        $path = storage_path("app/public/$distributor/index.csv");
        $rows = $this->readCsv($path, true);
        foreach ($rows as $key=>$row){
            if($row['saved']) unset($rows[$key]);
        }
        var_dump("$distributor: ".count($rows));
    }

    public function handle()
    {
        $this->showInfo("distributor1");
        $this->showInfo("distributor2");
        $this->showInfo("distributor3");
    }
}
