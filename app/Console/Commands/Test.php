<?php

namespace App\Console\Commands;

use App\Helpers\DistributorParsers\Distributor1;
use App\Helpers\DistributorParsers\Distributor2;
use App\Helpers\RagicTrait;
use App\Jobs\TestJob;
use Illuminate\Console\Command;
use App\Helpers\DistributorParsers\Distributor3;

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

    use RagicTrait;

    public function handle()
    {
        /*$key = $this->argument('key');
        $distributor3 = new Distributor3();
        $res = $distributor3->handle($key);
        var_dump("Res: ", $res);*/

        /*$distributor1 = new Distributor1();
        $res = $distributor1->handle();
        var_dump($res);*/

        /*$distributor3 = new Distributor3();
        $res = $distributor3->handle("592037");
        var_dump($res);*/

        //$this->getTableOptions("yotstage", "test2", "4");
        //TestJob::dispatch("asdasda")->onQueue("test");
    }
}
