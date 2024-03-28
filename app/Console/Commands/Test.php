<?php

namespace App\Console\Commands;

use App\Helpers\ApiKeyGenerateTrait;
use App\Helpers\DistributorHandleWrapperTrait;
use App\Helpers\DistributorParsers\Distributor1;
use App\Helpers\DistributorParsers\Distributor2;
use App\Helpers\FileWorksTrait;
use App\Helpers\LoggerTrait;
use App\Helpers\RagicTrait;
use App\Models\Option;
use Illuminate\Console\Command;
use App\Jobs\WorkerJob;


class Test extends Command
{
    use LoggerTrait;
    use ApiKeyGenerateTrait;
    use RagicTrait;
    use FileWorksTrait;
    use DistributorHandleWrapperTrait;

    protected $signature = 'command:test';
    protected $description = 'Command test';

    protected function getOption($key)
    {
        return Option::where("key", $key)->first()->value;
    }

    public function handle()
    {
        try {
            $distributor = new Distributor2();
            $res = $this->handleWrapper($distributor);
            var_dump($res);

        }catch (\Exception $e){
            var_dump($e->getMessage());
        }
        return Command::SUCCESS;
    }
}
