<?php

namespace App\Console\Commands;

use App\Helpers\ApiKeyGenerateTrait;
use App\Helpers\DistributorParsers\Distributor1;
use App\Helpers\DistributorParsers\Distributor2;
use App\Helpers\DistributorParsers\Distributor3;
use App\Helpers\DistributorParsers\Distributor4;
use App\Helpers\FileWorksTrait;
use App\Helpers\LoggerTrait;
use App\Helpers\RagicTrait;
use App\Jobs\GeneratorJob;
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
        $distributor = new Distributor2();
        $res = $distributor->handle();
        if(!$res["error"]) {
            GeneratorJob::dispatch($res["data"]["content"])->onQueue("generator");
            var_dump("started");
        }else{
            var_dump("Error");
            var_dump($res["message"]);
        }

        //return Command::SUCCESS;
    }
}
