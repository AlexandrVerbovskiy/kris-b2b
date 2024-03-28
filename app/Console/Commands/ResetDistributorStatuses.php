<?php

namespace App\Console\Commands;

use App\Models\DistributorStatus;
use Carbon\Carbon;
use Illuminate\Console\Command;

class ResetDistributorStatuses extends Command
{
    protected $signature = 'command:reset-statuses';
    protected $description = 'Command test';

    public function handle()
    {
        //DistributorStatus::where("distributor", "distributor 2")->update(["last_connection_success"=>false]);
        /*DistributorStatus::where('updated_at', '>', Carbon::now()->subDays(1))
            ->whereDate(["status" => "active"])
            ->update(["status"=> "unactive"]);*/
        var_dump(Carbon::now()->subDays(-1)->toString());

        var_dump(DistributorStatus::where('updated_at', '<', Carbon::now()->subDays(-1))->get()->pluck('id'));

        return Command::SUCCESS;
    }
}
