<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Helpers\RagicTrait;

class Ragic extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:ragic';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';


    use RagicTrait;

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        //$res = $this->regicByEmailPass("yellowduckcoders@gmail.com", "yellowduckcoders@gmail.com");
        //$key = "K0pvS29YWDVFa1pLN1VzODVJUHBBdnlXVXJqUmtiNHZMUm1yRmFMYXkrcit2KzFGSUpmWVRvVWRTU0M5MG1Uc2hvQVFUb0FMSEhnPQ==";
        //$res = $this->regicByKey($key);

        $key = "dEY5NlFHMnVIMnBmSzFmeEs2RG90NVJ0ZXN1ZGgvRjgxeGlaZEp1aHBwQkFKWXRKQko5emQ4RVliUzRRZXpROHZqeERHOU5MNmE0PQ==";
        //$user_name = "AlexBlob";
        $user_name = "yotstage";
        $tab_info = $this->getTableByUserTable($user_name, "test", "test", $key);
        if (is_null($tab_info)) return Command::SUCCESS;

        $options = $this->getTableOptions($user_name, $tab_info['tab_key'], $tab_info['table_name']);
        var_dump($options);
       /* $res = $this->saveDate($user_name, $tab_info['tab_key'], $tab_info['table_key'], $key, [
            "1000194"=>"q1",
            "1000195"=>"q2",
            "1000196"=>"q3"
        ]);*/

        $table_rows = $this->getAllDataFromTable($user_name, $tab_info['tab_key'], $tab_info['table_key'], $key);

        var_dump($table_rows);

         $this->updateData($user_name, $tab_info['tab_key'], $tab_info['table_key'],"16", $key, [
            "1000194"=>"12",
        ]);

        return Command::SUCCESS;
    }
}
