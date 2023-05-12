<?php

namespace App\Console\Commands;

use App\Helpers\DistributorParsers\Distributor1;
use App\Helpers\DistributorParsers\Distributor2;
use App\Helpers\DistributorParsers\Distributor4;
use App\Helpers\LoggerTrait;
use App\Models\DistributorName;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class TriggerDistributor extends Command
{
    use LoggerTrait;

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
        if ($distributor_number < 1 || $distributor_number > 4) return Command::SUCCESS;

        $distributor_name = DistributorName::where("distributor", "distributor $distributor_number")->first();
        $distributor_name = $distributor_name->name;
        $distributor_name = "Distributor: " . ucfirst($distributor_name);

        try {
            if ($distributor_number == 1) {
                $distributor = new Distributor1();
            } else if ($distributor_number == 2) {
                $distributor = new Distributor2();
            } else if ($distributor_number == 4) {
                $distributor = new Distributor4();
            }

            $date = date('Y-m-d H:i:s');
            $res = $distributor->handle();
            if (array_key_exists("error", $res) && $res["error"]) {
                if (!array_key_exists("unshow", $res) || !$res["unshow"]) {
                    $this->sendTelegramMessage("Error! " . $distributor_name . ". Message: " . $res["message"] . ". Date: $date.");
                }
                return Command::SUCCESS;
            }

            $this->sendTelegramMessage("Successfully started! " . $distributor_name . ". Date: $date.");
        } catch (\Exception $e) {
            $date = date('Y-m-d H:i:s');
            $this->sendTelegramMessage("Error! " . $distributor_name . ". Message: " . $e->getMessage() . ". Date: $date.");
        } finally {
            DB::disconnect('mysql');
        }

        return Command::SUCCESS;
    }
}
