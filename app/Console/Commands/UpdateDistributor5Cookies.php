<?php

namespace App\Console\Commands;

use App\Helpers\DistributorParsers\Distributor5;
use App\Helpers\UtilsTrait;
use App\Models\DistributorCookies;
use Illuminate\Console\Command;
use Symfony\Component\Process\Process;


class UpdateDistributor5Cookies extends Command
{
    use UtilsTrait;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:update-cookies5';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $login = $this->getOption('distributor 5 email');
        $password = $this->getOption('distributor 5 password');
        $site_url = $this->getOption('distributor 5 link');
        var_dump("start");
        DistributorCookies::where("distributor", "distributor 5")->update(["error" => null, "cookies" => null]);

        //'export', 'OPENSSL_CONF=/etc/ssl',

        $process = new Process(['phantomjs', '/var/www/vhosts/itequipmenthub.com/phantom-scripts/shop.js', $login, $password, $site_url]);
        //$process = new Process(['phantom/phantomjs', 'phantom-scripts/shop.js', $login, $password, $site_url]);
        $process->run();

        $error = null;
        $cookies = null;
        if ($process->isSuccessful()) {
            $log = $process->getOutput();
            var_dump($log);

            if (str_contains($log, "<error>")) {
                $pattern = '/<error>(.*?)<\/error>/s';
                if (preg_match($pattern, $log, $matches)) $error = $matches[1];
            } else if (str_contains($log, "<result>")) {
                $pattern = '/<result>(.*?)<\/result>/s';
                if (preg_match($pattern, $log, $matches)) $cookies = $matches[1];
            }

            DistributorCookies::where("distributor", "distributor 5")->update(["error" => null, "cookies" => null]);
        } else {
            $error = $process->getErrorOutput();
            var_dump($error);
        }

        if ($cookies) {
            DistributorCookies::where("distributor", "distributor 5")->update(["cookies" => $cookies]);
            $res_validate_cookie = (new Distributor5())->basePage();

            if (array_key_exists("error", $res_validate_cookie) && $res_validate_cookie["error"]) {
                $error = $res_validate_cookie["message"];
                DistributorCookies::where("distributor", "distributor 5")->update(["cookies" => null]);
                var_dump($res_validate_cookie);
            } else {
                var_dump("success used cookies");
            }
        }

        if ($error) DistributorCookies::where("distributor", "distributor 5")->update(["error" => $error]);
        return Command::SUCCESS;
    }
}
