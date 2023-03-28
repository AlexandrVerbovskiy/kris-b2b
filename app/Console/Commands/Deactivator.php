<?php

namespace App\Console\Commands;

use App\Helpers\LoggerTrait;
use App\Models\DistributorStatus;
use Illuminate\Console\Command;

class Deactivator extends Command
{
    use LoggerTrait;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:deactivate {number=1}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command deactivate';

    public function handle()
    {
        $distributor_number = intval($this->argument('number'));
        DistributorStatus::where("distributor", "distributor ".$distributor_number)->update(["status"=>"unactive"]);
    }

}

