<?php

namespace App\Console\Commands;

use App\Models\Option;
use Illuminate\Console\Command;
use App\Helpers\ApiKeyGenerateTrait;

class GenerateApiKey extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:generate-key';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    use ApiKeyGenerateTrait;

    public function handle()
    {
        $login = Option::where("key", "ragic login")->first()->value;
        $password = Option::where("key", "ragic password")->first()->value;
        $res_generating_key = $this->generateKey($login, $password);
        if (!$res_generating_key['error']) {
            Option::where("key", "ragic api key")->update(["value" => $res_generating_key['key']]);
        } else {
            //$res_generating_key['message'];
        }

        return Command::SUCCESS;
    }
}
