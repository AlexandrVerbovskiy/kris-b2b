<?php

namespace App\Console\Commands;

use App\Models\DistributorStatus;
use App\Models\Option;
use Illuminate\Console\Command;
use App\Helpers\FileWorksTrait;
use App\Helpers\RagicTrait;
use App\Helpers\LoggerTrait;
use Illuminate\Support\Facades\DB;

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
    use RagicTrait;
    use LoggerTrait;

    private function mainElemFunction($row, $key){
        var_dump("start");
        $user_name = $row["user_name"];
        unset($row["user_name"]);
        $tab_key = $row["tab_key"];
        unset($row["tab_key"]);
        $table_key = $row["table_key"];
        unset($row["table_key"]);
        $row_key = $row["key"];
        unset($row["key"]);

        $where = $row_key.",eq,".$row[$row_key];
        $start_time_p = microtime(true);
        $timestamp = floor($start_time_p);
        $microseconds = ($start_time_p - $timestamp) * 1000000;
        $start_time_mess = " Started time: ".date('H:i:s', $timestamp) . '.' . sprintf('%06d', $microseconds);

        $rows = $this->getRowByWhere($user_name, $tab_key, $table_key, $key, $where);

        $end_time_p = microtime(true);
        $execution_time_p = $end_time_p - $start_time_p;
        $timestamp = floor($end_time_p);
        $microseconds = ($end_time_p - $timestamp) * 1000000;
        $end_time_mess = " End time: ".date('H:i:s', $timestamp) . '.' . sprintf('%06d', $microseconds);
        $this->logMessage("Getting row info where key = : ".$row[$row_key]." ".$execution_time_p.$start_time_mess.$end_time_mess);

        $rows = json_decode($rows, true);
        $rows_ids = array_keys($rows);

        if(count($rows_ids)<1) {
            var_dump("elems with actual sku wasn't find! Can be problems with key");
            return Command::SUCCESS;
        }

        $first_id = min($rows_ids);
        $start_time_p = microtime(true);
        $timestamp = floor($start_time_p);
        $microseconds = ($start_time_p - $timestamp) * 1000000;
        $start_time_mess = " Started time: ".date('H:i:s', $timestamp) . '.' . sprintf('%06d', $microseconds);

        $this->updateData($user_name, $tab_key, $table_key, $first_id, $key, $row);

        $end_time_p = microtime(true);
        $execution_time_p = $end_time_p - $start_time_p;
        $timestamp = floor($end_time_p);
        $microseconds = ($end_time_p - $timestamp) * 1000000;
        $end_time_mess = " End time: ".date('H:i:s', $timestamp) . '.' . sprintf('%06d', $microseconds);
        $this->logMessage("Updating row info where key = : ".$row[$row_key]." ".$execution_time_p.$start_time_mess.$end_time_mess);
        return null;
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $start_time = microtime(true);
        $distributors = DistributorStatus::where("status", "active")->get();
        if(count($distributors)<1) return Command::SUCCESS;

        $key = Option::where("key", "ragic api key")->first()->value;

        $distributor = $distributors[0]->distributor;
        $folder = str_replace(" ", "",$distributor);
        $path = storage_path("app/public/$folder/index.csv");
        $start_time_p = microtime(true);
        $rows_info = $this->getRandomRawsAndMark($path);
        $end_time_p = microtime(true);
        $execution_time_p = $end_time_p - $start_time_p;
        var_dump("Get random elems script work time: ".$execution_time_p);

        $rows = $rows_info['need'];

        if(!is_null($rows)) {
            foreach ($rows as $row) {
                $this->mainElemFunction($row, $key);
            }

            $end_time = microtime(true);
            $execution_time = $end_time - $start_time;
            var_dump("Full script work time: " . $execution_time);
            var_dump("Const work time: " . ($execution_time - $execution_time_p));
            var_dump("Dynamic work time for 120k: " . $execution_time_p);
        }

        if($rows_info['last']){
            var_dump("all done");
            DB::table('statuses_distributors')->where("id", $distributors[0]->id)->update(["status"=> "unactive"]);
            $this->deleteFile($path, true);
            $this->sendTelegramMessage("Distributor was ended!");
        }
        return Command::SUCCESS;
    }
}
