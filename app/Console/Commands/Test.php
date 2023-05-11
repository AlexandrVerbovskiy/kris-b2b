<?php

namespace App\Console\Commands;

use App\Helpers\FileWorksTrait;
use Illuminate\Console\Command;
use phpseclib3\Net\SFTP;
use App\Helpers\DistributorParsers\Distributor4;

class Test extends Command
{
    protected $signature = 'command:test';
    protected $description = 'Command test';

    public function handle()
    {
        $distributor4 = new Distributor4();
        $res = $distributor4->handle();
        var_dump($res);
    }
}
