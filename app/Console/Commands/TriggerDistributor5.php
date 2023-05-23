<?php

namespace App\Console\Commands;

use App\Helpers\DistributorHandleWrapperTrait;
use App\Helpers\DistributorParsers\Distributor5;
use App\Helpers\LoggerTrait;
use App\Jobs\Distributor5Job;
use Illuminate\Console\Command;

class TriggerDistributor5 extends Command
{

    protected $signature = 'command:trigger5';

    protected $description = 'Command test';

    public function handle(){
        Distributor5Job::dispatch()->onQueue("distributor");
        return Command::SUCCESS;
    }
}
