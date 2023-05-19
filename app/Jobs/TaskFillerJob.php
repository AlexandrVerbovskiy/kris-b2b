<?php

namespace App\Jobs;

use App\Helpers\ApiKeyGenerateTrait;
use App\Helpers\DistributorParsers\Distributor3;
use App\Helpers\FileWorksTrait;
use App\Helpers\LoggerTrait;
use App\Helpers\RagicTrait;
use App\Models\DistributorJob;
use App\Models\DistributorStatus;
use App\Models\Option;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class TaskFillerJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    use ApiKeyGenerateTrait;
    use RagicTrait;
    use FileWorksTrait;
    use LoggerTrait;

    private $distributor_data = null;

    public function __construct($data)
    {
        $this->distributor_data = $data["distributor_data"];
    }

    public function handle()
    {
        ini_set('memory_limit', '1024M');
        $distributor_data = $this->distributor_data;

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
            Worker2Job::dispatch(["jobs" => $jobs])->onQueue("worker" . $distributor_data["distributor_number"]);
        }
        var_dump("success", $this->distributor_data["distributor_number"]);
    }
}
