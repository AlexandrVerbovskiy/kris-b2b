<?php

namespace App\Console\Commands;

use App\Models\Option;
use Illuminate\Console\Command;
use Symfony\Component\Process\Process;


class TriggerDistributor5 extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:trigger5';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    protected function getOption($key)
    {
        return Option::where("key", $key)->first()->value;
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $login =  $this->getOption('distributor 5 email');
        $password = $this->getOption('distributor 5 password');
        //$server_url =  url("/");
        $server_url =  "http://127.0.0.1:8000";
        $site_url = $this->getOption('distributor 5 link');

        $process = new Process(['phantom/phantomjs', 'phantom/shop.js', $login, $password, $site_url, $server_url]);
        $process->run();
        return Command::SUCCESS;
    }
}
