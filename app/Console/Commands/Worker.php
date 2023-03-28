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
    protected $signature = 'command:worker {number=1}';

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

        $where = $row_key.",eq,".urlencode($row[$row_key]);
        $rows = $this->getRowByWhere($user_name, $tab_key, $table_key, $key, $where);
        $rows = json_decode($rows, true);
        $rows_ids = array_keys($rows);

        if(count($rows_ids)<1) {
            $this->logMessage("elems with actual sku ".$row[$row_key]." wasn't find! Can be problems with key");
            return null;
        }

        $first_id = min($rows_ids);
        $this->updateData($user_name, $tab_key, $table_key, $first_id, $key, $row);
        var_dump("Updated success");
        return null;
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        set_time_limit(60);
        ini_set('memory_limit', '1024M');
        if(!is_numeric($this->argument('number'))) return Command::SUCCESS;
        $distributor_number = intval($this->argument('number'));
        if($distributor_number<1 ||$distributor_number>3) return Command::SUCCESS;

        try {
            $distributors = DistributorStatus::where("distributor", "distributor " . $distributor_number)
                ->where("status", "active")
                ->get();

            if (count($distributors) < 1) return Command::SUCCESS;

            $key = Option::where("key", "ragic api key")->first()->value;

            $distributor = $distributors[0]->distributor;
            $folder = str_replace(" ", "", $distributor);
            $path = storage_path("app/public/$folder/index.csv");
            $rows_info = $this->getRandomRawsAndMark($path);

            $rows = $rows_info['need'];

            if (!is_null($rows)) {
                var_dump(count($rows));
                foreach ($rows as $row) $this->mainElemFunction($row, $key);
            }

            if ($rows_info['last']) {
                var_dump("all done");
                DB::table('statuses_distributors')->where("id", $distributors[0]->id)->update(["status" => "unactive"]);
                $this->deleteFile($path, true);
                $this->sendTelegramMessage("Distributor was ended!");
            }
        }catch (\Exception $e){
            $this->logMessage($e->getMessage());
        } finally {
            DB::disconnect('mysql');
        }
        return Command::SUCCESS;
    }
}
