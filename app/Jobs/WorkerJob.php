<?php

namespace App\Jobs;

use App\Helpers\FileWorksTrait;
use App\Helpers\LoggerTrait;
use App\Helpers\RagicTrait;
use App\Models\DistributorName;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Option;

class WorkerJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    use FileWorksTrait;
    use RagicTrait;
    use LoggerTrait;

    private $distributor_number = null;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($data)
    {
        $this->distributor_number = $data["distributor_number"];
    }

    private function mainElemFunction($row, $key)
    {
        if (is_null($row) || strlen($key) < 1) return null;

        $user_name = $row["user_name"];
        unset($row["user_name"]);
        $tab_key = $row["tab_key"];
        unset($row["tab_key"]);
        $table_key = $row["table_key"];
        unset($row["table_key"]);
        $row_key = $row["key"];
        unset($row["key"]);

        if (array_key_exists("saved", $row)) unset($row["saved"]);

        $where = $row_key . ",eq," . urlencode($row[$row_key]);
        $rows = $this->getRowByWhere($user_name, $tab_key, $table_key, $key, $where);
        $rows = json_decode($rows, true);
        $rows_ids = array_keys($rows);

        if (count($rows_ids) < 1) {
            var_dump("elems with actual sku " . $row[$row_key] . " wasn't find! Can be problems with key");
            $this->logMessage("elems with actual sku " . $row[$row_key] . " wasn't find! Can be problems with key");
            return null;
        }

        var_dump($rows_ids);

        $first_id = min($rows_ids);
        $this->updateData($user_name, $tab_key, $table_key, $first_id, $key, $row);
        var_dump("success");
        return null;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try {

            ini_set('memory_limit', '1024M');
            $distributor_number = $this->distributor_number;
            $distributor_name = DistributorName::where("distributor", "distributor $distributor_number")->first();
            $distributor_name = $distributor_name->name;

            $distributor_name = "Distributor: " . ucfirst($distributor_name);
        } catch (\Exception $e) {
            var_dump($e->getMessage());
        }


        try {
            var_dump("file");
            $file_path = storage_path("app/public/distributor$distributor_number/index.csv");
            if (!file_exists($file_path)) return;

            var_dump("has file");

            $key = Option::where("key", "ragic api key")->first()->value;
            $rows_info = $this->getRandomRawsAndMark($file_path, 100);
            $rows = $rows_info['need'];

            if (!is_null($rows)) {
                var_dump(count($rows));
                foreach ($rows as $row) {
                    $this->mainElemFunction($row, $key);
                }
            }

            if ($rows_info['last']) {
                var_dump("all done");
                if (file_exists($file_path)) {
                    $this->deleteFile($file_path, true);
                    $date = date('Y-m-d H:i:s');
                    $this->sendTelegramMessage("Successfully saved! " . $distributor_name . ". Date: $date.");
                }
            }
        } catch (\Exception $e) {
            $date = date('Y-m-d H:i:s');
            $this->sendTelegramMessage("Error! " . $distributor_name . ". Message: " . $e->getMessage() . ". Date: $date.");
        }
    }
}
