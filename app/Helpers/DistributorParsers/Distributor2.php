<?php

namespace App\Helpers\DistributorParsers;

use GuzzleHttp\Client;
use GuzzleHttp\Cookie\CookieJar;
use GuzzleHttp\RequestOptions;
use Illuminate\Support\Facades\File;
use Symfony\Component\DomCrawler\Crawler;

class Distributor2 extends Base
{
    public $distributor_number = 2;
    public $distributor_path = "public/distributor2";

    //отримуємо токен та куки для логіну на сайт
    private function getToken($client, $cookieJar)
    {
        $response = $client->get("https://is3.action.pl/user/signin", [
            'curl' => [
                CURLOPT_SSL_CIPHER_LIST => 'DEFAULT@SECLEVEL=1'
            ],
            'headers' => [
                'User-Agent' => $this->userAgent
            ],
            'cookies' => $cookieJar,
        ]);
        $crawler = new Crawler((string)$response->getBody());
        $token = $crawler->filter('#signin-form input[name="__RequestVerificationToken"]')->attr('value');

        if (is_null($token) || is_null($cookieJar) || (is_string($token) && strlen($token) < 1))
            return ["error" => true, "message" => "There was an error with the <a href='https://is3.action.pl/user/signin'>site</a>! Make sure it works properly!"];
        return ["error" => false, "token" => $token, "cookieJar" => $cookieJar];
    }

    //виконуємо вхід і витягуємо файл
    private function getFileInfo($client, $cookieJar, $link, $data)
    {
        $response = $client->post($link, [
            'curl' => [
                CURLOPT_SSL_CIPHER_LIST => 'DEFAULT@SECLEVEL=1'
            ],
            'headers' => [
                'Content-Type' => ' application/x-www-form-urlencoded',
                'User-Agent' => $this->userAgent
            ],
            'form_params' => $data,
            'cookies' => $cookieJar,
        ]);

        if (is_null($response->getBody()) || strlen((string)$response->getBody()) < 1)
            return ["error" => true, "message" => "Error with login or password!"];

        //змінюємо роздільники на ті, під які адаптовано команду Worker та зберігаємо файл
        $body_file = (string)$response->getBody();
        $body_file = str_replace("\",\"", "\";\"", $body_file);
        return ["error" => false, "data" => $body_file];
    }

    //переводимо дані з файлу в зручні для читання кроном
    private function convertFile($file_path, $base_info)
    {
        $info_from_files = $this->readCsv($file_path);
        $this->deleteFile($file_path, true);

        $info_from_files = $this->fileKeysToDbKeys($info_from_files, $base_info['relations'], $base_info);
        //$this->saveCsv($info_from_files["body"], $this->distributor_path . "/index");
        return $info_from_files;
    }

    public function generateArrayFromFileBody($body)
    {
        $body = str_replace("\xEF\xBB\xBF", "", $body);
        $res = [];
        $rows = explode("\n", $body);

        if(count($rows)<1) return [];

        $headers = [];
        foreach ($rows as $i=>$row){
            $new_array = [];
            if($i==0) {
                foreach (explode('";"', $row) as $header) {
                    $headers[] = str_replace('"', '', $header);
                }
            }else{
                foreach (explode('";"', $row) as $j=>$elem) {
                    $elem = str_replace('"', '', $elem);
                    $elem = str_replace("\n", '', $elem);
                    $new_array[$headers[$j]] = $elem;
                }
                if(count($new_array)==count($headers)) $res[] = $new_array;
            }
        }

        return $res;
    }

    public function handle()
    {
        try {
            $base_info = $this->startFunction();
            if (array_key_exists("error", $base_info) && $base_info["error"]) return $base_info;

            $link = $this->getOption("distributor 2 link");
            $link = explode("https://is3.action.pl", $link)[1];
            $link = "https://is3.action.pl/user/signin?ReturnUrl=" . $link;

            $customer_id = $this->getOption("Customer id distributor 2");
            $user_name = $this->getOption("User name distributor 2");
            $password = $this->getOption("Password distributor 2");

            $client = new Client([
                'base_uri' => 'https://is3.action.pl',
                'verify' => false
            ]);
            $cookieJar = new CookieJar();
            $res1 = $this->getToken($client, $cookieJar);
            if ($res1["error"]) return $res1;

            $arr = [
                '__RequestVerificationToken' => $res1['token'],
                'CustomerId' => $customer_id,
                'UserName' => $user_name,
                'Password' => $password,
            ];

            $res2 = $this->getFileInfo($client, $cookieJar, $link, $arr);
            $info_from_files = $this->generateArrayFromFileBody($res2["data"]);
            $info_from_files = $this->fileKeysToDbKeys($info_from_files, $base_info['relations'], $base_info);

            /* if ($res2["error"]) return $res2;
             $directory_path = storage_path("app/" . $this->distributor_path);
             $file_path = $directory_path . "/index.csv";
             if (!file_exists($directory_path)) mkdir($directory_path, 0777, true);
             File::append($file_path, $res2['data']);

             $info_from_files = $this->convertFile($file_path, $base_info);*/
            return ["error" => false, "data" => $info_from_files];
            //return ["error" => false, "data" => []];
        } catch (\Exception $e) {
            return ["error" => true, "message" => $e->getMessage()];
        }
    }

    /*public function handle()
    {
        try {
            $base_info = $this->startFunction();
            if (array_key_exists("error", $base_info) && $base_info["error"]) return $base_info;

            $link = $this->getOption("distributor 2 link");
            $link = explode("https://is3.action.pl", $link)[1];
            $link = "https://is3.action.pl/user/signin?ReturnUrl=" . $link;

            $customer_id = $this->getOption("Customer id distributor 2");
            $user_name = $this->getOption("User name distributor 2");
            $password = $this->getOption("Password distributor 2");

            $client = new Client([
                'base_uri' => 'https://is3.action.pl',
                'verify' => false
            ]);
            $cookieJar = new CookieJar();
            $res1 = $this->getToken($client, $cookieJar);
            if ($res1["error"]) return $res1;

            $arr = [
                '__RequestVerificationToken' => $res1['token'],
                'CustomerId' => $customer_id,
                'UserName' => $user_name,
                'Password' => $password,
            ];

            $res2 = $this->getFileInfo($client, $cookieJar, $link, $arr);
            if ($res2["error"]) return $res2;
            $directory_path = storage_path("app/" . $this->distributor_path);
            $file_path = $directory_path . "/index.csv";
            if (!file_exists($directory_path)) mkdir($directory_path, 0777, true);
            File::append($file_path, $res2['data']);

            $info_from_files = $this->convertFile($file_path, $base_info);
            //return ["error" => false, "data" => $info_from_files];
            return ["error" => false, "data" => []];
        } catch (\Exception $e) {
            return ["error" => true, "message" => $e->getMessage()];
        }
    }*/
}
