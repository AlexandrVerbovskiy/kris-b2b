<?php

namespace App\Jobs;

use App\Helpers\FileWorksTrait;
use App\Helpers\LoggerTrait;
use App\Helpers\RagicTrait;
use App\Models\DistributorStatus;
use App\Models\Option;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GeneratorJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    use FileWorksTrait;
    use RagicTrait;
    use LoggerTrait;

    private $body = null;
    private $sku_id = null;
    private $user_name = null;
    private $tab_key = null;
    private $table_key = null;
    private $table_name = null;
    private $api_key = null;
    private $distributor_number = null;
    public function __construct($data)
    {
        var_dump($data);
        $this->body = $data["body"];
        $this->sku_id = $data["sku_id"];
        $this->user_name = $data["user_name"];
        $this->tab_key = $data["tab_key"];
        $this->table_key = $data["table_key"];
        $this->table_name = $data["table_name"];
        $this->api_key = $data["api_key"];
        $this->distributor_number = $data["distributor_number"];
    }

    private function deactivateDistributor(){
        DistributorStatus::where("distributor", "distributor " . $this->distributor_number)->update(["status" => "unactive"]);
    }

    private function handle()
    {
        var_dump($this->body);
        var_dump($this->sku_id);
        var_dump($this->user_name);
        var_dump($this->tab_key);
        var_dump($this->table_key);
        var_dump($this->table_name);
        var_dump($this->api_key);
        var_dump($this->distributor_number);

        /*foreach ($rows as $row) {
            var_dump($row);
        }*/
    }
}
