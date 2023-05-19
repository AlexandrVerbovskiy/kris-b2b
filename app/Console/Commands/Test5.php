<?php

namespace App\Console\Commands;

use App\Helpers\ApiKeyGenerateTrait;
use App\Helpers\DistributorHandleWrapperTrait;
use App\Helpers\DistributorParsers\Distributor1;
use App\Helpers\DistributorParsers\Distributor2;
use App\Helpers\DistributorParsers\Distributor3;
use App\Helpers\DistributorParsers\Distributor4;
use App\Helpers\FileWorksTrait;
use App\Helpers\LoggerTrait;
use App\Helpers\RagicTrait;
use App\Models\Option;
use GuzzleHttp\Client;
use GuzzleHttp\Cookie\CookieJar;
use Illuminate\Console\Command;
use Symfony\Component\DomCrawler\Crawler;

class Test5 extends Command
{
    use LoggerTrait;
    use ApiKeyGenerateTrait;
    use RagicTrait;
    use FileWorksTrait;
    use DistributorHandleWrapperTrait;

    protected $signature = 'command:test5';
    protected $description = 'Command test';

    private function loginPage()
    {
        $client = new Client();
        $cookieJar = new CookieJar();

        $response = $client->request("get", "https://shop.frontierbv.nl/account/login", [
            'cookies' => $cookieJar
        ]);
        $crawler = new Crawler($response->getBody()->getContents());
        $key = $crawler->filter("input[type=hidden][name=key]");
        if ($key->count() < 1) return false;

        $session_id = $cookieJar->getCookieByName("session_id");
        if (!$session_id) return false;

        return ["cookie" => $cookieJar, "key" => $key->attr("value")];
    }

    private function login($key, $cookie)
    {
        $send_data = ['headers' => [
            'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,image/apng,*/*;q=0.8,application/signed-exchange;v=b3;q=0.7',
            'Accept-Language' => 'uk-UA,uk;q=0.9,en-US;q=0.8,en;q=0.7,zh-TW;q=0.6,zh;q=0.5,ru;q=0.4',
            'Content-Type' => 'application/x-www-form-urlencoded; charset=UTF-8'

        ],
            'form_params' => [
                'email' => 'info@yotstore.com',
                'password' => '@a*jcS*4#59Yf',
                'key' => $key,
                'type' => 'login'
            ],
            'cookie'=>$cookie
        ];

        $client = new Client();
        $response = $client->request("post", "https://shop.frontierbv.nl/account/loginPost", $send_data);
        return $response->getBody()->getContents();
    }

    public function handle()
    {
        $res = $this->loginPage();
        if (!$res) {
            var_dump("error login page");
            return Command::SUCCESS;
        }

        $res = $this->login($res["key"], $res["cookie"]);
        var_dump($res);
        return Command::SUCCESS;
    }
}
