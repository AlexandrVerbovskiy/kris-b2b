<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Helpers\DistributorParsers\Distributor3;

class Test extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:test {key}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command test';


    public function handle()
    {
        $key = $this->argument('key');
        $distributor3 = new Distributor3();
        $res = $distributor3->handle($key);
        var_dump("Res: ", $res);
    }


    /**
     * Execute the console command.
     *
     * @return int
     */
    /**/
}
