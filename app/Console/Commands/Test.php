<?php

namespace App\Console\Commands;

use App\Helpers\ApiKeyGenerateTrait;
use App\Helpers\DistributorParsers\Distributor1;
use App\Helpers\FileWorksTrait;
use App\Helpers\LoggerTrait;
use App\Helpers\RagicTrait;
use App\Models\Option;
use Illuminate\Console\Command;

class Test extends Command
{
    use LoggerTrait;
    use ApiKeyGenerateTrait;
    use RagicTrait;
    use FileWorksTrait;

    protected $signature = 'command:test';
    protected $description = 'Command test';

    protected function getOption($key)
    {
        return Option::where("key", $key)->first()->value;
    }

    public function handle()
    {
        $api_key = $this->getOption("ragic api key");
        $user_name = $this->getOption("ragic user name");
        $tab_name = $this->getOption("ragic tab name");
        $table_name = $this->getOption("ragic table name");

        $tab_info = $this->getTableByUserTable($user_name, $tab_name, $table_name, $api_key);

        $res = $this->getRowByWhere($user_name, $tab_info["tab_key"], $tab_info["table_key"], $api_key, "2000211,eq,Y148305");
        var_dump($res);

        return Command::SUCCESS;
    }
}
