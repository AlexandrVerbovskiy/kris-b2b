<?php

namespace App\Console\Commands;

use App\Helpers\DistributorParsers\Distributor1;
use App\Helpers\DistributorParsers\Distributor2;
use App\Helpers\LoggerTrait;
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
        try {
            if (!is_numeric($this->argument('number'))) return Command::SUCCESS;
            $distributor_number = intval($this->argument('number'));
            if ($distributor_number < 1 || $distributor_number > 3) return Command::SUCCESS;

            if ($distributor_number == 1) {
                $distributor = new Distributor1();
            } else if ($distributor_number == 2) {
                $distributor = new Distributor2();
            }

            $date = date('Y-m-d H:i:s');
            $res = $distributor->handle();
            if (array_key_exists("error", $res) && $res["error"]) {
                if (!array_key_exists("unshow", $res) || !$res["unshow"]) {
                    $this->sendTelegramMessage("Error! " . "Distributor: " . $distributor_number . ". Message: " . $res["message"] . ". Date: $date.");
                }
                return Command::SUCCESS;
            }

            $this->sendTelegramMessage("Successfully started! " . "Distributor: " . $distributor_number . ". Date: $date.");
        } catch (\Exception $e) {
            $date = date('Y-m-d H:i:s');
            $this->sendTelegramMessage("Error! " . "Distributor: " . $distributor_number . ". Message: " . $e->getMessage() . ". Date: $date.");
        } finally {
            DB::disconnect('mysql');
        }

        return Command::SUCCESS;
    }
}
