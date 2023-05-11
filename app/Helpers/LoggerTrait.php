<?php

namespace App\Helpers;

use Illuminate\Support\Facades\File;

trait LoggerTrait
{
    private $client_chat_id = "-1001937417222";
    private $dev_chat_id = "-724099907";
    private $bot_key = "6031321858:AAHEP1RdOuEfFw0jPoxCAlW6uTVgM7PMMf4";

    private function baseSendTelegramMessage($chat_id, $mess)
    {
        $curl_arr = array(
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1
        );

        $curl = curl_init();
        $curl_array = $curl_arr;
        $curl_array[CURLOPT_CUSTOMREQUEST] = 'GET';
        $curl_array[CURLOPT_URL] = "https://api.telegram.org/bot$this->bot_key/sendMessage?chat_id=$chat_id&text=$mess";
        curl_setopt_array($curl, $curl_array);
        $response = curl_exec($curl);
        curl_close($curl);
    }

    private function sendTelegramMessage($mess)
    {
        $mess = urlencode($mess);
        $this->baseSendTelegramMessage($this->dev_chat_id, "Test: ".$mess);
        //$this->baseSendTelegramMessage($this->client_chat_id, $mess);
    }

    private function logMessage($mess)
    {
        $date = date('Y-m-d H:i:s');
        $message = "Date: $date. Error: " . $mess . "\n";
        $file = storage_path("app/public/log.txt");
        file_put_contents($file, $message, FILE_APPEND);
    }
}
