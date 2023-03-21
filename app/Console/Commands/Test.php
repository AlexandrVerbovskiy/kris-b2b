<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Helpers\FileWorksTrait;
use App\Helpers\CurlTrait;
use Illuminate\Support\Facades\Storage;

class Test extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command test';

    use FileWorksTrait;
    use CurlTrait;

    /**
     * Execute the console command.
     *
     * @return int
     */
   public function handle()
    {
        $res1 = $this->curlGetBase("https://is3.action.pl/user/signin");
        $cookie = $this->getCookies();

        $token = explode("__RequestVerificationToken", $res1)[1];
        $token = explode(">", $token)[0];
        if (!str_contains($token, "value=\"")) return null;

        $token = explode("value=\"", $token)[1];
        $token = explode("\"", $token)[0];
        if (!$token) return null;

        $customer_id = "79792";
        $user_name = "yellowduckcoders@gmail.com";
        $password = "111B^Pntiyellowduckcoders@gmail.com";
        $data = [
            "__RequestVerificationToken" => $token,
            "CustomerId" => $customer_id,
            "UserName" => $user_name,
            "Password" => $password
        ];

        /*/products/downloadpricelist?PriceListType=Csv*/

        /*$res = $this->curlPostBase("https://is3.action.pl/user/signin",
            http_build_query($data), $cookie,
            ["Content-type: application/x-www-form-urlencoded", 'Content-Length: '.strlen(http_build_query($data)), "Transfer-Encoding: chunked"]
        );*/

        $url = "https://is3.action.pl/user/signin";

        // create context
        $options = array(
            'http' => array(
                'method' => 'POST',
                'header' => 'Content-Type: application/x-www-form-urlencoded'."\r\n".
                    'Content-Length: '.strlen($this->convertArrayToXFormUrlencoded($data))."\r\n".
                    'Cookie: '.$cookie."\r\n",
                'content' => $this->convertArrayToXFormUrlencoded($data),
            ),
        );

        $context = stream_context_create($options);

// make the request
       $res = file_get_contents($url, false, $context);

       Storage::put('attempt1.html', $res);
        var_export($this->curl_headers);
        die;

        return Command::SUCCESS;
    }

        /*if ($response) {
            $file = new Illuminate\Http\UploadedFile($response, 'index.csv');
            $file->store(storage_path("app/public/distributor2/"));
        }*/
}
