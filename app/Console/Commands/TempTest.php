<?php

namespace App\Console\Commands;

use App\Helpers\FileWorksTrait;
use App\Helpers\LoggerTrait;
use App\Helpers\RagicTrait;
use App\Models\Option;
use Illuminate\Console\Command;

class TempTest extends Command
{
    use FileWorksTrait;
    use RagicTrait;
    use LoggerTrait;

    protected $signature = 'command:test-worker {number=1}';

    protected $description = 'Command description';

    private function mainElemFunction($row, $key)
    {
        var_dump("started");
        if (is_null($row) || strlen($key) < 1) return null;

        $user_name = $row["user_name"];
        unset($row["user_name"]);
        $tab_key = $row["tab_key"];
        unset($row["tab_key"]);
        $table_key = $row["table_key"];
        unset($row["table_key"]);
        $row_key = $row["key"];
        unset($row["key"]);

        if(array_key_exists("saved", $row)) unset($row["saved"]);

        $where = $row_key . ",eq," . urlencode($row[$row_key]);
        $rows = $this->getRowByWhere($user_name, $tab_key, $table_key, $key, $where);
        $rows = json_decode($rows, true);
        $rows_ids = array_keys($rows);

        if (count($rows_ids) < 1) {
            var_dump("elems with actual sku " . $row[$row_key] . " wasn't find! Can be problems with key");
            $this->logMessage("elems with actual sku " . $row[$row_key] . " wasn't find! Can be problems with key");
            return null;
        }

        $first_id = min($rows_ids);
        $this->updateData($user_name, $tab_key, $table_key, $first_id, $key, $row);
        var_dump("success");
        return null;
    }

    public function handle()
    {
        ini_set('memory_limit', '1024M');
        $distributor_number = $this->argument('number');
        try {
            $file_path = storage_path("app/public/distributor$distributor_number/index.csv");

            if (!file_exists($file_path)) return;

            $key = Option::where("key", "ragic api key")->first()->value;
            $rows_info = $this->getRandomRawsAndMark($file_path, 90);
            $rows = $rows_info['need'];

            if (!is_null($rows)) {
                var_dump(count($rows));
                foreach ($rows as $row) {
                    $this->mainElemFunction($row, $key);
                }
            }

            if ($rows_info['last']) {
                var_dump("all done");
                //$this->deleteFile($file_path, true);
                //$this->logMessage("Distributor $distributor_number was ended!");
            }
        } catch (\Exception $e) {
            $this->logMessage($e->getMessage());
        }
    }
}
