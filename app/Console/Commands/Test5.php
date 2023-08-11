<?php

namespace App\Console\Commands;

use App\Helpers\DistributorParsers\Distributor5;
use App\Jobs\WorkerJob;
use Illuminate\Console\Command;

class Test5 extends Command
{
    protected $signature = 'command:test5';
    protected $description = 'Command test';



    public function handle()
    {
        $distributor = new Distributor5();
        $res = $distributor->handle();
        if (array_key_exists("error", $res) && $res["error"]) {
            return $this->sendRes(["error" => true, "message" => "Res section ".$res["message"]], $distributor_name->name);
        }

        $res["data"]["distributor_name"] = "Test";
        $distributor_data = $res["data"];
        $jobs_to_send = [];
        $sub_jobs_to_send = [];
        foreach ($distributor_data["body"] as $index => $row) {
            if ($index != 0 && $index % 10 == 0) {
                $jobs_to_send[] = $sub_jobs_to_send;
                $sub_jobs_to_send = [];
            }

            $sub_jobs_to_send[] = [
                'distributor_number' => $distributor_data["distributor_number"],
                'sku_id' => $distributor_data["sku_id"],
                'user_name' => $distributor_data["user_name"],
                'tab_key' => $distributor_data["tab_key"],
                'table_key' => $distributor_data["table_key"],
                'table_name' => $distributor_data["table_name"],
                'api_key' => $distributor_data["api_key"],
                'distributor_name' => $distributor_data["distributor_name"],
                'body' => $row,
                'index' => $index
            ];
        }

        if (count($sub_jobs_to_send) > 0) {
            $jobs_to_send[] = $sub_jobs_to_send;
        }

        $elems = $jobs_to_send[count($jobs_to_send) - 1];
        $jobs_to_send[count($jobs_to_send) - 1][count($elems) - 1]['last'] = true;

        foreach ($jobs_to_send as $jobs) {
            var_dump($jobs);
            WorkerJob::dispatch(["jobs" => $jobs])->onQueue("worker5");
        }
    }
}
