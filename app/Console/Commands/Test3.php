<?php

namespace App\Console\Commands;

use App\Helpers\CurlTrait;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class Test3 extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:test3';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command test3';

    use CurlTrait;

    public function handle()
    {
        $url="https://www.also.com/ec/cms5/5410/ShopStart.do";
        $res = $this->curlGetBase($url);
        if(!str_contains($res, 'id="kc-form-login"')) return;

        Storage::put('test3.html', $res);
        $login_link = explode('id="kc-form-login"', $res)[1];
        $login_link = explode('action="', $login_link)[1];
        $login_link = explode('"', $login_link)[0];
        var_dump("Link: ".$login_link);
        $signin_data = [
            "email"=>"pl1745734",
            "password"=>"Yellowduchcoders8@gmail.com",
            "p24_chkbx"=>1,
            "login"=>"Zaloguj się"
        ];

        dd($this->curl_headers['Set-Cookie']);

        //$cookie = $this->getCookies(["AUTH_SESSION_ID", "AUTH_SESSION_ID_LEGACY", "KC_RESTART", "KEYCLOAK_LOCALE", "K-AUTH_SESSION_ID-gdomfgbm"]);
        dd($cookie);
        $res = $this->curlPostBase($login_link, $this->convertArrayToXFormUrlencoded($signin_data), $cookie);
        Storage::put('test3_1.html', $res);

        //$cookie = "AUTH_SESSION_ID=cfb6c278-52e0-46e8-a13d-d236a656a472.kc-v18-node3-23098; AUTH_SESSION_ID_LEGACY=cfb6c278-52e0-46e8-a13d-d236a656a472.kc-v18-node3-23098; KC_RESTART=eyJhbGciOiJIUzI1NiIsInR5cCIgOiAiSldUIiwia2lkIiA6ICI4NjUxYTcxOS0zOGM5LTQ2MTQtOTVkYi04NWIwNGYxOGE0NjAifQ.eyJjaWQiOiJwZWdhc29zLXNob3AtNTQxMCIsInB0eSI6Im9wZW5pZC1jb25uZWN0IiwicnVyaSI6Imh0dHBzOi8vd3d3LmFsc28uY29tL2VjL2NtczUvNTQxMC9TaG9wU3RhcnQuZG8iLCJhY3QiOiJBVVRIRU5USUNBVEUiLCJub3RlcyI6eyJzY29wZSI6Im9wZW5pZCIsImlzcyI6Imh0dHBzOi8vd2VibG9naW4uYWxzby5jb20vYXV0aC9yZWFsbXMvYWxzby1jdXN0b21lcnMiLCJyZXNwb25zZV90eXBlIjoiY29kZSIsImNsaWVudF9yZXF1ZXN0X3BhcmFtX3BnLXNhbGVzb3JnLW5vIjoiNTQxMCIsImNsaWVudF9yZXF1ZXN0X3BhcmFtX2tjX2xvY2FsZSI6InBsIiwicmVkaXJlY3RfdXJpIjoiaHR0cHM6Ly93d3cuYWxzby5jb20vZWMvY21zNS81NDEwL1Nob3BTdGFydC5kbyIsInN0YXRlIjoiYmUyNWVhNjFiNzQzZjUzOGIwOTFkZWQ1OTliY2NhNWQxNjc5Mzk5MzI0MzY5In19.b3vJIYRDV6K09ClW2E7QqC5-eB6pI56zkF9W5PIvaog; KEYCLOAK_LOCALE=pl; K-AUTH_SESSION_ID-gdomfgbm=951E9177EB0B0C83A0A4C21061DA5A2E;";
        //$cookie = "K-AUTH_SESSION_ID-gdomfgbm=CC6FCB943D0204CE93094F7B4B652C60; KEYCLOAK_LOCALE=pl; KC_RESTART=eyJhbGciOiJIUzI1NiIsInR5cCIgOiAiSldUIiwia2lkIiA6ICI4NjUxYTcxOS0zOGM5LTQ2MTQtOTVkYi04NWIwNGYxOGE0NjAifQ.eyJjaWQiOiJwZWdhc29zLXNob3AtNTQxMCIsInB0eSI6Im9wZW5pZC1jb25uZWN0IiwicnVyaSI6Imh0dHBzOi8vd3d3LmFsc28uY29tL2VjL2NtczUvNTQxMC9TaG9wU3RhcnQuZG8iLCJhY3QiOiJBVVRIRU5USUNBVEUiLCJub3RlcyI6eyJzY29wZSI6Im9wZW5pZCIsImlzcyI6Imh0dHBzOi8vd2VibG9naW4uYWxzby5jb20vYXV0aC9yZWFsbXMvYWxzby1jdXN0b21lcnMiLCJyZXNwb25zZV90eXBlIjoiY29kZSIsImNsaWVudF9yZXF1ZXN0X3BhcmFtX3BnLXNhbGVzb3JnLW5vIjoiNTQxMCIsImNsaWVudF9yZXF1ZXN0X3BhcmFtX2tjX2xvY2FsZSI6InBsIiwicmVkaXJlY3RfdXJpIjoiaHR0cHM6Ly93d3cuYWxzby5jb20vZWMvY21zNS81NDEwL1Nob3BTdGFydC5kbyIsInN0YXRlIjoiNTljNWZlYmIyNWJlMDhiMmJkNzg4MTA1ZjBkYTM1MDYxNjc5NDA4NDA1MzQwIn19.W00uWWbvyhiAIFn2JwQkSs4BkUQE_dn42M6rQQ0h_2E; AUTH_SESSION_ID_LEGACY=f6430683-d30e-4eb1-aae4-f90d58fe199e.kc-v18-node1-30117; AUTH_SESSION_ID=f6430683-d30e-4eb1-aae4-f90d58fe199e.kc-v18-node1-30117";
        //$login_link = "https://weblogin.also.com/auth/realms/also-customers/login-actions/authenticate?execution=35b58095-3e37-45a7-8f34-0d453221b927&client_id=pegasos-shop-5410&tab_id=aMgVmb17gbc";
        //$login_link = "https://weblogin.also.com/auth/realms/also-customers/login-actions/authenticate?session_code=xHalbYjjbgkck7JSZe8XE4RiHsJmfk6F0zBkts-vv6s&amp;execution=4feabba7-019e-4d6a-9f82-6d74850e7073&amp;client_id=pegasos-shop-5410&amp;tab_id=jjAOJeOZo3s";

        $res = $this->curlPostBase($login_link, $this->convertArrayToXFormUrlencoded($signin_data), $cookie);
        Storage::put('test3_1.html', $res);
        var_dump("Ok");
        return Command::SUCCESS;
    }
}
