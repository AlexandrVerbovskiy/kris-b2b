<?php

namespace App\Jobs;

use App\Helpers\FileWorksTrait;
use App\Helpers\LoggerTrait;
use App\Helpers\RagicTrait;
use App\Models\DistributorStatus;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class WorkerJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    use FileWorksTrait;
    use RagicTrait;
    use LoggerTrait;

    private $distributor_jobs = null;

    public function __construct($data)
    {
        $this->distributor_jobs = $data["jobs"];
    }

    public function handle()
    {
        try {
            foreach ($this->distributor_jobs as $job) {
                $body = $job["body"];
                $user_name = $job["user_name"];
                $tab_key = $job["tab_key"];
                $table_key = $job["table_key"];
                $sku_id = $job["sku_id"];
                $api_key = $job["api_key"];
                $last = array_key_exists("last", $job) ? $job["last"]:false;
                $distributor_number = $job["distributor_number"];
                $distributor_name= $job["distributor_name"];

                $where = $sku_id . ",eq," . urlencode($body[$sku_id]);
                $rows = $this->getRowByWhere($user_name, $tab_key, $table_key, $api_key, $where);

                $rows = json_decode($rows, true);
                if (!$rows || $last) {
                    $date = date('Y-m-d H:i:s');
                    DistributorStatus::where("distributor", "distributor " . $distributor_number)->update(["status" => "unactive"]);
                    $this->sendTelegramMessage("Successfully saved! " . $distributor_name . ". Date: $date.");
                }

                if(!$rows) {
                    $this->sendDevTelegramMessage("ALARM DISTRIBUTOR $distributor_number HASN'T ROWS FOR TRIGGER JOB ACTION");
                    return;
                }

                $rows_ids = array_keys($rows);
                if (count($rows_ids) < 1) {
                    var_dump("elems with actual sku " . $body[$sku_id] . " wasn't find! Can be problems with key");
                    $this->logMessage("elems with actual sku " . $body[$sku_id] . " wasn't find! Can be problems with key");
                    continue;
                }

                var_dump($rows_ids);
                $first_id = min($rows_ids);
                $this->updateData($user_name, $tab_key, $table_key, $first_id, $api_key, $body);
                var_dump("success updated");
            }
        }catch (\Exception $e){
            var_dump($e->getMessage());
        }
        return null;
    }
}
