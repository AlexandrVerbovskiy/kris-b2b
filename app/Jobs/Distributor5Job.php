<?php

namespace App\Jobs;

use App\Helpers\DistributorHandleWrapperTrait;
use App\Helpers\DistributorParsers\Distributor5;
use App\Helpers\LoggerTrait;
use App\Models\DistributorName;
use App\Models\DistributorStatus;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class Distributor5Job implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    use LoggerTrait;
    use DistributorHandleWrapperTrait;

    public function sendRes($res, $name)
    {
        $date = date('Y-m-d H:i:s');
        if (array_key_exists("error", $res) && $res["error"]) {
            DistributorStatus::where("distributor", "distributor 5")->update(["status" => "unactive"]);
            $this->sendTelegramMessage("Error! $name. Message: " . $res["message"] . ". Date: $date.");
        } else {
            $this->sendTelegramMessage("Successfully started! $name. Date: $date.");
        }
        return null;
    }


    public function handle()
    {
        $distributor = new Distributor5();
        DistributorStatus::where("distributor", "distributor 5")->update(["status" => "upload"]);

        try {
            $distributor_name = DistributorName::where("distributor", "distributor 5")->first();
            $this->sendTelegramMessage("Started a startup attempt ".$distributor_name->name."!");

            $unactive_distributors = DistributorStatus::where("distributor", "distributor 5")->where("status", "upload")->get();
            if (count($unactive_distributors) < 1) {
                return $this->sendRes(["error" => true, "unshow" => true, "message" => "First section Can't activate distributor 5 now! Distributor was activated previously!"], $distributor_name->name);
            }

            DistributorStatus::where("distributor", "distributor 5")->update(["status" => "active"]);

            $res = $distributor->handle();

            var_dump($res);

            if (array_key_exists("error", $res) && $res["error"]) {
                return $this->sendRes(["error" => true, "message" => "Res section ".$res["message"]], $distributor_name->name);
            }

            $res["data"]["distributor_name"] = $distributor_name->name;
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
                WorkerJob::dispatch(["jobs" => $jobs])->onQueue("worker5");
            }
            return $this->sendRes(["error" => false], $distributor_name->name);
        } catch (\Exception $e) {
            var_dump($e);
            return $this->sendRes(["error" => true, "message" => "Unpredictable ".$e->getMessage()], "Distributor 5");
        } finally {
            DB::disconnect('mysql');
        }
    }
}
