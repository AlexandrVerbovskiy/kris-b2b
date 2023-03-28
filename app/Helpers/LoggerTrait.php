<?php

namespace App\Helpers;

use Illuminate\Support\Facades\File;

trait LoggerTrait
{
    private $chat_id = "-1001716757706";

    private function sendTelegramMessage($mess)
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
        $curl_array[CURLOPT_URL] = "https://api.telegram.org/bot5878051876:AAFPUbc21So8OP7HFhqYagLadizacrCBSzc/sendMessage?chat_id=$this->chat_id&text=$mess";
        curl_setopt_array($curl, $curl_array);
        $response = curl_exec($curl);
        curl_close($curl);
    }

    private function logMessage($mess)
    {
        $date = date('Y-m-d H:i:s');
        $message = "Date: $date. Error: " . $mess . "\n";
        $file = storage_path("app/public/log.txt");
        file_put_contents($file, $message, FILE_APPEND);
    }
}
