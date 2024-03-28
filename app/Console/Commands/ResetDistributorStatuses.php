<?php

namespace App\Console\Commands;

use App\Helpers\LoggerTrait;
use App\Models\DistributorStatus;
use Carbon\Carbon;
use Illuminate\Console\Command;

class ResetDistributorStatuses extends Command
{
    use LoggerTrait;

    protected $signature = 'command:reset-statuses';
    protected $description = 'Command test';

    public function handle()
    {
        $bugged_distributors = DistributorStatus::where('updated_at', '<', Carbon::now()->subDays(1))
            ->where(["status" => "active"])
            ->get();

        if (count($bugged_distributors)) {
            DistributorStatus::where('updated_at', '<', Carbon::now()->subDays(1))
                ->where(["status" => "active"])
                ->update(["status" => "unactive"]);
            $names = [];

            foreach ($bugged_distributors as $bugged_distributor) {
                $names[] = $bugged_distributor->distributor;
            }

            $names = implode(", ", $names);
            $mess = "Distributors: $names - were bugged. Now they status deactivated";
            var_dump($mess);
            $this->sendDevTelegramMessage($mess);
        }

        return Command::SUCCESS;
    }
}
