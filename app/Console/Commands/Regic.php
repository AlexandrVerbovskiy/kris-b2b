<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use League\Csv\Reader;
use League\Csv\Statement;
use Illuminate\Support\Facades\Storage;
use ZipArchive;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Http;

class Regic extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:regic';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';
//https://www.ragic.com/AUTH?api&login_type=sessionId&u=yellowduckcoders@gmail.com&p=yellowduckcoders@gmail.com&json=1

    protected function curlGet(){
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => "",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET'
        ));
        $response = curl_exec($curl);
        curl_close($curl);
        return $response;
    }

    protected function curlPost($url, $api_key, $data){
        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "Content-type: application/json",
            "Authorization: Basic " . base64_encode($api_key . ":")
        ));
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            echo 'Error: ' . curl_error($ch);
        } else {
            echo 'Record created: ' . $response;
        }

        curl_close($ch);
    }

    private function regicByEmailPass($email, $pass){
        $url = "https://www.ragic.com/AUTH?api&login_type=sessionId&u=$email&p=$pass&json=1";
        return $this->curlGet($url);
    }

    private function regicByKey($key){
        $url = "https://www.ragic.com/demo/sales/1?api&APIKey=$key";
        return $this->curlGet($url);
    }

    private function insert($your_database_id, $your_sheet_name,$api_key, $data){
        $url = "https://eu3.ragic.com/api/$your_database_id/$your_sheet_name/records";
        $this->curlPost($url, $api_key, $data);
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        //$res = $this->regicByEmailPass("yellowduckcoders@gmail.com", "yellowduckcoders@gmail.com");
        $key = "dEY5NlFHMnVIMnBmSzFmeEs2RG90NVJ0ZXN1ZGgvRjhrdEtjRGkybVNtK3lkNnZINk9ucUxnSmIwMWdyZTlzT29NdlV6cnJsUE5jPQ==";
        //$res = $this->regicByKey($key);

        $this->insert("ragicinventory-management","13_Sheet13", $key,  array(
            "reter" => "value1",
            "ertert" => "value2",
            "dfd" => "value3"
        ));
        return Command::SUCCESS;
    }
}
