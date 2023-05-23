<?php

namespace App\Console\Commands;

use App\Helpers\DistributorParsers\Distributor5;
use Illuminate\Console\Command;

class Test5 extends Command
{
    protected $signature = 'command:test5';
    protected $description = 'Command test';



    public function handle()
    {
        $distributor = new Distributor5();
        $res = $distributor->handle();
        var_dump($res);
    }
}
