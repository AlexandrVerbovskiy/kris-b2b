<?php

namespace App\Helpers;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\File;

trait LoggerTrait
{
    private $client_chat_id = "-1001937417222";
    private $dev_chat_id = "-724099907";
    private $bot_key = "6031321858:AAHEP1RdOuEfFw0jPoxCAlW6uTVgM7PMMf4";

    private function baseSendTelegramMessage($chat_id, $mess)
    {
        $client = new Client();
        $url = "https://api.telegram.org/bot$this->bot_key/sendMessage?chat_id=$chat_id&text=$mess";
        $client->request('get', $url);
    }

    private function sendTelegramMessage($mess)
    {
        $mess = urlencode($mess);
        $this->baseSendTelegramMessage($this->dev_chat_id, $mess);
        $this->baseSendTelegramMessage($this->client_chat_id, $mess);
    }

    private function sendDevTelegramMessage($mess)
    {
        $mess = urlencode($mess);
        $this->baseSendTelegramMessage($this->dev_chat_id, "Test: ".$mess);
    }


    //rr

    private function logMessage($mess)
    {
        $date = date('Y-m-d H:i:s');
        $message = "Date: $date. Error: " . $mess . "\n";
        $file = storage_path("app/public/log.txt");
        file_put_contents($file, $message, FILE_APPEND);
    }
}
