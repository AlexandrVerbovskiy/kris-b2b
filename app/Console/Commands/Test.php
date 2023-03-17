<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Helpers\FileWorksTrait;
use App\Helpers\TelegramTrait;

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
    use TelegramTrait;

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        try {
            $this->sendMessage("Command started!");
            $need = ["name" => "test", "pass" => random_int(0, 120000)];
            $filename = storage_path("app/public/test.csv");
            if (!file_exists($filename)) {
                $this->saveCsv([0 => $need], $filename, true);
                $this->sendMessage("File saved success!");
            } else {
                $this->addRowToCsv($need, $filename);
                $this->sendMessage("Row added success!");
            }
            $this->sendMessage("Command ended!");
            return Command::SUCCESS;
        }catch (\Exception $e){
            $this->sendMessage("Error: ".$e->getMessage());
        }
    }
}
