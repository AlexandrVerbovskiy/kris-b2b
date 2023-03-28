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

    private function basePage($client, $cookieJar, $link)
    {
        $response = $client->get($link, [
            'cookies' => $cookieJar,
        ]);

        $crawler = new Crawler((string)$response->getBody());
        $auth_form = $crawler->filter('#kc-form-login');
        if ($auth_form->count() < 1) return ["error" => true, 'message' => "Something went wrong! Check if the <a href='$link'>site</a> is working"];

        $actionLink = $auth_form->attr('action');
        return ["error" => false, "link" => $actionLink, 'cookieJar' => $cookieJar];
    }

    private function authPage($client, $cookieJar, $link, $data)
    {
        $response = $client->request('POST', $link, [
            'headers' => [
                'accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,image/apng,*/*;q=0.8,application/signed-exchange;v=b3;q=0.7',
                'content-type' => 'application/x-www-form-urlencoded',
            ],
            'form_params' => $data,
            'cookies' => $cookieJar,
        ]);

        $crawler = new Crawler((string)$response->getBody());
        $key_auth2_form = $crawler->filter('#kc-otp-login-form');
        if ($key_auth2_form->count() < 1) return ["error" => true, 'message' => "The distributor's login or password is incorrect"];

        $actionLink = $key_auth2_form->attr('action');
        return ["error" => false, "link" => $actionLink, 'cookieJar' => $cookieJar];
    }

    private function auth2Page($client, $cookieJar, $link, $key)
    {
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
        $button_to_administration = $crawler->filter('.account [href*="shop/administracja"]');
        if ($button_to_administration->count() < 1) return ["error" => true, 'message' => "Invalid code for double authorization"];

        $actionLink = $button_to_administration->attr('href');
        if (!is_string($actionLink) || strlen($actionLink) < 1) return ["error" => true, "message" => "Invalid code for double authorization"];

        return ["error" => false, "link" => $actionLink, 'cookieJar' => $cookieJar];
    }

    private function administrationPage($client, $cookieJar, $link)
    {
        $response = $client->request('GET', $link, [
            'cookies' => $cookieJar,
        ]);
        $crawler = new Crawler((string)$response->getBody());
        $price_list_button = $crawler->filter(".module.shopteaser.lang_pl a[href*='pricelistView']");
        if ($price_list_button->count() < 1) return ["error" => true, 'message' => "FTP page error"];

        $actionLink = $price_list_button->attr('href');
        if (!is_string($actionLink) || strlen($actionLink) < 1) return ["error" => true, "message" => "FTP page error"];

        return ["error" => false, "link" => $actionLink, 'cookieJar' => $cookieJar];
    }

    private function ftpPage($client, $cookieJar, $link)
    {
        $response = $client->request('GET', $link, [
            'cookies' => $cookieJar,
        ]);
        $crawler = new Crawler((string)$response->getBody());
        $download_file_button = $crawler->filter("a.ftpPricelistFile");
        if ($download_file_button->count() < 1) return ["error" => true, 'message' => "Archive page error"];

        $actionLink = $download_file_button->attr('href');
        if (!is_string($actionLink) || strlen($actionLink) < 1) return ["error" => true, "message" => "Archive page error"];

        return ["error" => false, "link" => $link . $actionLink, 'cookieJar' => $cookieJar];
    }

    private function downloadArchiveCustome($client, $cookieJar, $link)
    {
        $file_name = explode("filename=", $link)[1];
        $directory_path = storage_path("app/" . $this->distributor_path);
        $file_path = $directory_path . "/" . $file_name;
        $response = $client->request('GET', $link, [
            'cookies' => $cookieJar,
        ]);

        if ($response->getStatusCode() !== 200) return ["error" => true, "message" => "Archive download error"];

        if (!is_dir($directory_path)) mkdir($directory_path);
        File::append($file_path, (string)$response->getBody());
        return ["error" => false, "path" => $file_path];
    }

    private function parseZip($destination, $path)
    {
        $this->unzipper($path, $destination, true);
        $this->deleteFile($path, true);
    }

    public function readText()
    {
        $destination = storage_path("app/" . $this->distributor_path);
        $get_files_res = $this->getFileList($destination, true);
        if($get_files_res["error"]) return $get_files_res;

        $files = $get_files_res["files"];

        foreach ($files as $key => $file) {
            if ($file["extension"] != "txt") {
                unset($files[$key]);
            }
        }

        $res = [];
        foreach ($files as $file) {
            $path = $destination . "/" . $file["path"];
            $text = file_get_contents($path);
            $rows = explode("\n", $text);

            if (count($rows) < 1) continue;

            $headers = $rows[0];
            $headers = explode("\t", $headers);

            for ($i = 1; $i < count($rows); $i++) {
                if (strlen($rows[$i]) < 1) continue;
                $elems = explode("\t", $rows[$i]);
                $new_elem = [];
                foreach ($headers as $index => $key) $new_elem[$key] = $elems[$index];
                $res[] = $new_elem;
            }
            $this->deleteFile($path, true);
        }
        return $res;
    }

    private function downloadZip($key)
    {
        //$link = "https://www.also.com/ec/cms5/5410/ShopStart.do";
        //$username = "pl1745734";
        //$password = "Yellowduchcoders8@gmail.com";
        $link = $this->getOption("distributor 3 link");
        $username = $this->getOption("distributor 3 username");
        $password = $this->getOption("distributor 3 password");

        $user_info = [
            'username' => $username,
            'password' => $password,
            'p24_chkbx' => '1',
            'login' => 'Zaloguj się',
        ];

        $client = new Client([
            'allow_redirects' => true,
        ]);
        $cookieJar = new CookieJar();

        $res1 = $this->basePage($client, $cookieJar, $link);
        if ($res1['error']) return $res1;

        $cookieJar = $res1['cookieJar'];
        $link = $res1['link'];

        $res2 = $this->authPage($client, $cookieJar, $link, $user_info);
        if ($res2['error']) return $res2;

        $cookieJar = $res2['cookieJar'];
        $link = $res2['link'];

        $res3 = $this->auth2Page($client, $cookieJar, $link, $key);
        if ($res3['error']) return $res3;

        $cookieJar = $res3['cookieJar'];
        $link = $res3['link'];

        if (!str_contains($link, "https://www.also.com")) $link = "https://www.also.com" . $link;
        $res4 = $this->administrationPage($client, $cookieJar, $link);
        if ($res4['error']) return $res4;

        $cookieJar = $res4['cookieJar'];
        $link = $res4['link'];

        if (!str_contains($link, "https://www.also.com")) $link = "https://www.also.com" . $link;
        $res5 = $this->ftpPage($client, $cookieJar, $link);
        if ($res5['error']) return $res5;

        $cookieJar = $res5['cookieJar'];
        $link = $res5['link'];

        $res6 = $this->downloadArchiveCustome($client, $cookieJar, $link);
        if ($res6['error']) return $res6;
        return ["error" => false, "path" => $res6['path']];
    }

    public function handle($key)
    {
        try {
            $base_info = $this->startFunction();
            if (array_key_exists("error", $base_info) && $base_info["error"]) {
                $this->changeDistributorStatus($this->distributor_number, self::$unactiveStatus);
                return $base_info;
            }

            $download_archive_res = $this->downloadZip($key);
            if ($download_archive_res["error"]) {
                $this->changeDistributorStatus($this->distributor_number, self::$unactiveStatus);
                return $download_archive_res;
            }

            $path = $download_archive_res["path"];
            $destination = storage_path("app/") . $this->distributor_path;
            $this->parseZip($destination, $path);

            $info_from_files = $this->readText();

            $info_from_files = $this->fileKeysToDbKeys($info_from_files, $base_info['relations'],
                ["user_name" => $base_info['user_name'], "tab_key" => $base_info['tab_key'],
                    "table_key" => $base_info['table_key'], "table_name" => $base_info['table_name']]
            );

            //var_dump("Elem converted: ", $info_from_files[0]);

            if (count($info_from_files) < 1) {
                $this->changeDistributorStatus($this->distributor_number, self::$unactiveStatus);
                return ["error" => false, "data" => $base_info['relations']];
            }else{
                $this->saveCsv($info_from_files, $destination."/index.csv", true);
            }

            $this->changeDistributorStatus($this->distributor_number, self::$activeStatus);
            return ["error" => false, "data" => ['started' => true, "data" => "done", "size" => memory_get_usage()]];
        } catch (\Exception $e) {
            $this->changeDistributorStatus($this->distributor_number, self::$unactiveStatus);
            return ["error" => true, "message" => $e->getMessage()];
        }
    }
}
