<?php

namespace App\Console\Commands;

use App\Helpers\ApiKeyGenerateTrait;
use App\Helpers\FileWorksTrait;
use App\Helpers\LoggerTrait;
use App\Helpers\RagicTrait;
use App\Models\Option;
use Illuminate\Console\Command;

class Test extends Command
{
    use LoggerTrait;
    use ApiKeyGenerateTrait;
    use RagicTrait;
    use FileWorksTrait;

    protected $signature = 'command:test';
    protected $description = 'Command test';

    protected function getOption($key)
    {
        return Option::where("key", $key)->first()->value;
    }

    public function handle()
    {
        //отримання ключових значень
        $api_key = $this->getOption("ragic api key");
        $user_name = $this->getOption("ragic user name");
        $tab_name = $this->getOption("ragic tab name");
        $sub_table_name = $this->getOption("ragic table name");


        //table by user table
        $url = "https://eu3.ragic.com/$user_name?api&APIKey=$api_key";
        $data = $this->curlGet($url);
        if (!$data){
            var_dump(["error"=>true, "message"=>"Something went wrong! Refresh the page and try again"]);
            return Command::SUCCESS;
        }
        $data = json_decode($data, true);

        if (!$data[$user_name] || !array_key_exists('children', $data[$user_name])) {
            var_dump(["error"=>true, "message"=>"Something went wrong! Refresh the page and try again"]);
            return Command::SUCCESS;
        }

        $finded_tab_key = null;
        foreach ($data[$user_name]['children'] as $key => $elem) {
            if (array_key_exists('name', $elem) && strtolower($elem['name']) === strtolower($tab_name)) {
                $finded_tab_key = $key;
            }
        }

        if (!$finded_tab_key) {
            $this->baseSendTelegramMessage($this->dev_chat_id, "TEST! API key is not valid. Check whether the account data is correct, if so, wait a bit, or enter a new key manually");
            $data = $this->curlGet($url);
            if (!$data){
                var_dump(["error"=>true, "message"=>"Something went wrong! Refresh the page and try again"]);
                return Command::SUCCESS;
            }
            $data = json_decode($data, true);

            if (!$data[$user_name] || !array_key_exists('children', $data[$user_name])) {
                var_dump(["error"=>true, "message"=>"Something went wrong! Refresh the page and try again"]);
                return Command::SUCCESS;
            }

            $finded_tab_key = null;
            foreach ($data[$user_name]['children'] as $key => $elem) {
                if (array_key_exists('name', $elem) && strtolower($elem['name']) === strtolower($tab_name)) {
                    $finded_tab_key = $key;
                }
            }
        }

        if (!$finded_tab_key) {
            $this->baseSendTelegramMessage($this->dev_chat_id, "TEST! API key is not valid. Check whether the account data is correct, if so, wait a bit, or enter a new key manually");
        }

        var_dump("SUCCESS");
        return Command::SUCCESS;
    }
}
