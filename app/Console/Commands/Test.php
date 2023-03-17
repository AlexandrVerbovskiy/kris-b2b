<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Helpers\FileWorksTrait;

class Test extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command test';

    use FileWorksTrait;

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $need = ["name"=>"test", "pass"=>"test"];
        $filename = storage_path("app\\public\\test.csv");
        if (!file_exists($filename)) {
            $this->saveCsv([0=>$need], $filename, true);
        }else {
            $this->addRowToCsv($need, $filename);
        }
        return Command::SUCCESS;
    }
}
