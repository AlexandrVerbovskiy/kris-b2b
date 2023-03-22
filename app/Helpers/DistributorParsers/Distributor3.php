<?php

namespace App\Helpers\DistributorParsers;

use App\Helpers\FileWorksTrait;
use Illuminate\Support\Facades\File;
use Symfony\Component\DomCrawler\Crawler;
use Illuminate\Console\Command;
use App\Helpers\CurlTrait;
use GuzzleHttp\Client;
use GuzzleHttp\Cookie\CookieJar;

class Distributor3 extends Base
{
    use FileWorksTrait;

    protected $distributor_number = 3;
    protected $distributor_path = "public/distributor3";

    private function basePage($client, $cookieJar, $link){
        $response = $client->get($link, [
            'cookies' => $cookieJar,
        ]);

        $crawler = new Crawler((string)$response->getBody());
        $actionLink = $crawler->filter('#kc-form-login')->attr('action');
        return ["link"=>$actionLink, 'cookieJar'=>$cookieJar];
    }

    private function authPage($client, $cookieJar, $link){
        $response = $client->request('POST', $link, [
            'headers' => [
                'accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,image/apng,*/*;q=0.8,application/signed-exchange;v=b3;q=0.7',
                'content-type' => 'application/x-www-form-urlencoded',
            ],
            'form_params' => [
                'username' => 'pl1745734',
                'password' => 'Yellowduchcoders8@gmail.com',
                'p24_chkbx' => '1',
                'login' => 'Zaloguj się',
            ],
            'cookies' => $cookieJar,
        ]);

        $crawler = new Crawler((string)$response->getBody());
        $actionLink = $crawler->filter('#kc-otp-login-form')->attr('action');
        return ["link"=>$actionLink, 'cookieJar'=>$cookieJar];
    }

    private function auth2Page($client, $cookieJar, $link, $key){
        $response = $client->request('POST', $link, [
            'headers' => [
                'accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,image/apng,*/*;q=0.8,application/signed-exchange;v=b3;q=0.7',
                'content-type' => 'application/x-www-form-urlencoded',
            ],
            'form_params' => [
                'otp' => $key
            ],
            'cookies' => $cookieJar,
        ]);
        $crawler = new Crawler((string)$response->getBody());
        $actionLink = $crawler->filter('.account [href*="shop/administracja"]')->attr('href');
        return ["link"=>$actionLink, 'cookieJar'=>$cookieJar];
    }

    private function administrationPage($client, $cookieJar, $link){
        $response = $client->request('GET', $link,  [
            'cookies' => $cookieJar,
        ]);
        $crawler = new Crawler((string)$response->getBody());
        $actionLink = $crawler->filter(".module.shopteaser.lang_pl a[href*='pricelistView']")->attr('href');
        return ["link"=>$actionLink, 'cookieJar'=>$cookieJar];
    }

    private function ftpPage($client, $cookieJar, $link){
        $response = $client->request('GET', $link,  [
            'cookies' => $cookieJar,
        ]);
        $crawler = new Crawler((string)$response->getBody());
        $actionLink = $crawler->filter("a.ftpPricelistFile ")->attr('href');
        return ["link"=>$link.$actionLink, 'cookieJar'=>$cookieJar];
    }

    private function downloadArchiveCustome($client, $cookieJar, $link){
        $file_name = explode("filename=",$link)[1];
        $directory_path = storage_path("app/public/distributor3");
        $file_path = $directory_path."/".$file_name;
        $response = $client->request('GET', $link,  [
            'cookies' => $cookieJar,
        ]);

        if(!is_dir($directory_path)) mkdir($directory_path);
        File::append($file_path, (string)$response->getBody());
        return ["path"=>$file_path];
    }

    private function parseZip($destination, $path){
        var_dump($path, $destination);
        $this->unzipper($path, $destination, true);
        //$this->deleteFile($path, true);
    }

    public function convertTxtToCsv(){
        $destination = storage_path("app/public/distributor3");
        $files = $this->getFileList($destination, true);

        foreach ($files as $key=>$file){
            if($file["extension"]!="txt"){
                unset($files[$key]);
            }
        }

        $res = [];
        foreach ($files as $file){
            $path = $destination."/".$file["path"];
            $text = file_get_contents($path);
            $rows = explode("\n", $text);

            if(count($rows)<1) continue;

            $headers = $rows[0];
            $headers = explode("\t", $headers);
            var_dump($headers);

            for($i=1; $i<count($rows);$i++){
                if(strlen( $rows[$i])<1) continue;
                $elems = explode("\t", $rows[$i]);
                $new_elem = [];
                foreach ($headers as $index=>$key) $new_elem[$key] = $elems[$index];
                $res[] = $new_elem;
            }
            //$this->deleteFile($path, true);
            //$this->saveCsv($res, $destination."/index.csv", true);
        }
        return $res;
    }

    private function downloadZip($key){
        $link = "https://www.also.com/ec/cms5/5410/ShopStart.do";
        //$link = $this->getOption("distributor 3 link");

        $client = new Client([
            'allow_redirects'=>true,
        ]);
        $cookieJar = new CookieJar();

        $res1 = $this->basePage($client, $cookieJar, $link);
        $cookieJar = $res1['cookieJar'];
        $link = $res1['link'];

        $res2 = $this->authPage($client, $cookieJar, $link);
        $cookieJar = $res2['cookieJar'];
        $link = $res2['link'];

        $res3 =$this->auth2Page($client, $cookieJar, $link, $key);
        $cookieJar = $res3['cookieJar'];
        $link = $res3['link'];
        var_dump("Administrator link: ", $link);
        if(!is_string($link) || strlen($link)<1){
            var_dump("Administrator page error!");
            return ["error"=>true, "message"=>"Administrator page error"];
        }

        if(!str_contains($link, "https://www.also.com")) $link="https://www.also.com".$link;
        $res4 = $this->administrationPage($client, $cookieJar, $link);
        $cookieJar = $res4['cookieJar'];
        $link = $res4['link'];
        if(!is_string($link) || strlen($link)<1){
            var_dump("FTP page error!");
            return ["error"=>true, "message"=>"FTP page error"];
        }

        if(!str_contains($link, "https://www.also.com")) $link="https://www.also.com".$link;
        $res5 = $this->ftpPage($client, $cookieJar, $link);
        $cookieJar = $res5['cookieJar'];
        $link = $res5['link'];
        if(!is_string($link) || strlen($link)<1){
            var_dump("Archive page error!");
            return ["error"=>true, "message"=>"Archive page error"];
        }
        var_dump("File page: ".$link);

        $res6 = $this->downloadArchiveCustome($client, $cookieJar, $link);
        return $res6['path'];
    }

    public function handle($key)
    {
        try {
            //$path = $this->downloadZip($key);
            //$destination = storage_path("app/").$this->distributor_path;
            //$this->parseZip($destination, $path);
            $base_info = $this->startFunction();
            if(array_key_exists("error", $base_info) && $base_info["error"]) return $base_info;

            $info_from_files = $this->convertTxtToCsv();

            $info_from_files = $this->fileKeysToDbKeys($info_from_files, $base_info['relations'],
                ["user_name" => $base_info['user_name'], "tab_key" => $base_info['tab_key'],
                    "table_key" => $base_info['table_key'], "table_name" => $base_info['table_name']]
            );

            //var_dump("Elem: ", $info_from_files[0]);

            if (count($info_from_files) < 1) {
                $this->changeDistributorStatus($this->distributor_number, self::$unactiveStatus);
                return ["error" => false, "data" => $base_info['relations']];
            }

            $this->changeDistributorStatus($this->distributor_number, self::$activeStatus);
            return ["error" => false, "data" => ['started' => true, "data" => $info_from_files[0], "size" => memory_get_usage()]];
        } catch (\Exception $e) {
            $this->changeDistributorStatus($this->distributor_number, self::$unactiveStatus);
            return ["error" => true, "message"=> $e->getMessage()];
        }
    }
}
