<?php

namespace App\Console\Commands;

use App\Helpers\DistributorHandleWrapperTrait;
use App\Helpers\DistributorParsers\Distributor1;
use App\Helpers\DistributorParsers\Distributor2;
use App\Helpers\DistributorParsers\Distributor4;
use App\Helpers\DistributorParsers\Distributor5;
use App\Helpers\LoggerTrait;
use App\Models\DistributorName;
use App\Models\DistributorStatus;
use Illuminate\Console\Command;

class TriggerDistributor extends Command
{
    use LoggerTrait;
    use DistributorHandleWrapperTrait;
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
        ini_set('memory_limit', '1024M');

        if (!is_numeric($this->argument('number'))) return Command::SUCCESS;
        $distributor_number = intval($this->argument('number'));

        if ($distributor_number == 2) {
            $distributor_status = DistributorStatus::where("distributor", "distributor 2")->first();
            if ($distributor_status->last_connection_success) return Command::SUCCESS;
        }

        if ($distributor_number < 1 || $distributor_number > 5) return Command::SUCCESS;

        $distributor_name = DistributorName::where("distributor", "distributor $distributor_number")->first();
        $distributor_name = $distributor_name->name;
        $distributor_name = "Distributor: " . ucfirst($distributor_name);

        if ($distributor_number == 1) {
            $distributor = new Distributor1();
        } else if ($distributor_number == 2) {
            $distributor = new Distributor2();
        } else if ($distributor_number == 4) {
            $distributor = new Distributor4();
        }

        if(!isset($distributor)) return Command::SUCCESS;

        $date = date('Y-m-d H:i:s');
        $res = $this->handleWrapper($distributor);
        var_dump($res);
        if (array_key_exists("error", $res) && $res["error"]) {
            $this->sendTelegramMessage("Error! " . $distributor_name . ". Message: " . $res["message"] . ". Date: $date.");
        }else{
            $this->sendTelegramMessage("Successfully started! " . $distributor_name . ". Date: $date.");
        }

        return Command::SUCCESS;
    }
}
