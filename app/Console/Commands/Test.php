<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Helpers\FileWorksTrait;
use App\Helpers\CurlTrait;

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
    use CurlTrait;

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $link = "https://weblogin.also.com/auth/realms/also-customers/login-actions/authenticate";
        $client_id = "pegasos-shop-5410";
        $tab_id = "HqXlJ5pduHg";
        $user_email="";
        $password = "";
        var_dump($link."?response_type=code&scope=openid&client_id=$client_id&tab_id=$tab_id");
        die;
        $res = $this->curlGetBase($link."?response_type=code&scope=openid&client_id=$client_id&tab_id=$tab_id");
        var_dump($res);
        return Command::SUCCESS;
    }
}
