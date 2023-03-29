<?php

namespace App\Console\Commands;

use App\Jobs\WorkerJob;
use App\Models\Option;
use Illuminate\Console\Command;
use App\Helpers\FileWorksTrait;
use App\Helpers\RagicTrait;
use App\Helpers\LoggerTrait;
use Illuminate\Support\Facades\DB;

class Worker extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:worker {number=1}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    use FileWorksTrait;
    use RagicTrait;
    use LoggerTrait;

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        if (!is_numeric($this->argument('number'))) return Command::SUCCESS;
        $distributor_number = intval($this->argument('number'));
        if ($distributor_number < 1 || $distributor_number > 3) return Command::SUCCESS;
        WorkerJob::dispatch($distributor_number)->onQueue("worker");
        return Command::SUCCESS;
    }
}
