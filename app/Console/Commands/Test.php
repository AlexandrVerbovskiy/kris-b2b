<?php

namespace App\Console\Commands;

use App\Helpers\ApiKeyGenerateTrait;
use App\Helpers\DistributorHandleWrapperTrait;
use App\Helpers\DistributorParsers\Distributor5;
use App\Helpers\FileWorksTrait;
use App\Helpers\LoggerTrait;
use App\Helpers\RagicTrait;
use App\Models\Option;
use Illuminate\Console\Command;

class Test extends Command
{
    use LoggerTrait;
    use DistributorHandleWrapperTrait;
    protected $signature = 'command:test';
    protected $description = 'Command test';

    private function baseDistributor($distributor)
    {
        ini_set('memory_limit', '1024M');
        $res = $this->handleWrapper($distributor);
        if(array_key_exists("error", $res) && $res["error"]) return ["error" => true, "message" => $res["message"]];
        return $res;
    }

    public function handle()
    {
        $res = $this->baseDistributor(new Distributor5());
        var_dump($res);
        return Command::SUCCESS;
    }
}
