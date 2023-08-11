<?php
namespace App\Console\Commands;

use App\Models\DistributorStatus;
use Illuminate\Console\Command;

class ResetDistributorStatuses extends Command
{
    protected $signature = 'command:reset-statuses';
    protected $description = 'Command test';

    public function handle()
    {
        DistributorStatus::where("distributor", "distributor 2")->update(["last_connection_success"=>false]);
        return Command::SUCCESS;
    }
}
