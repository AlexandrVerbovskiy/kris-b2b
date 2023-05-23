<?php

namespace App\Console\Commands;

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

        DistributorCookies::where("distributor", "distributor 5")->update(["error" => null, "cookies" => null]);

        $process = new Process(['phantom/phantomjs', 'phantom/shop.js', $login, $password, $site_url]);
        $process->run();

        $error = null;
        $cookies = null;
        if ($process->isSuccessful()) {
            $log = $process->getOutput();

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
        }

        if ($error) DistributorCookies::where("distributor", "distributor 5")->update(["error" => $error]);
        if ($cookies) DistributorCookies::where("distributor", "distributor 5")->update(["cookies" => $cookies]);

        return Command::SUCCESS;
    }
}
