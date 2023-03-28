<?php

namespace App\Console\Commands;

use App\Helpers\DistributorParsers\Distributor1;
use App\Helpers\DistributorParsers\Distributor2;
use Illuminate\Console\Command;

class TriggerDistributor extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:trigger {number=1}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command test';

    public function handle()
    {
        if(!is_numeric($this->argument('number'))) return Command::SUCCESS;
        $distributor_number = intval($this->argument('number'));
        if($distributor_number<1 ||$distributor_number>3) return Command::SUCCESS;

        if($distributor_number == 1){
            $distributor = new Distributor1();
        }else if($distributor_number == 2){
            $distributor = new Distributor2();
        }

        $res = $distributor->handle();
        if(array_key_exists("error", $res) && $res["error"]){
            $date = date('Y-m-d H:i:s');
            $message = "Date: $date. Error: ".$res["message"].". Distributor: ".$distributor_number."\n";
            $file = storage_path("app/public/log.txt");
            file_put_contents($file, $message, FILE_APPEND);
        }

        return Command::SUCCESS;
    }
}
