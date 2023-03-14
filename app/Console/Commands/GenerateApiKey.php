<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class GenerateApiKey extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:generate-key';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    private $curl_headers = [];

    private $curl_arr = array(
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    );

    public function curlResponseHeaderCallback($ch, $headerLine)
    {
        if (strpos($headerLine, ': ') !== false) {
            if (strpos($headerLine, 'Set-Cookie') !== false) {
                $str = explode('Set-Cookie: ', $headerLine);
                $str[0] = 'Set-Cookie';
                $str[1] = explode('; ', $str[1])[0];
            } else {
                $str = explode(': ', $headerLine);
            }
            if (!isset($this->curl_headers[$str[0]])) {
                $this->curl_headers[$str[0]] = trim($str[1]);
            } else {
                if (!is_array($this->curl_headers[$str[0]])) {
                    $this->curl_headers[$str[0]] = [$this->curl_headers[$str[0]]];
                }
                $this->curl_headers[$str[0]] = trim($str[1]);
            }
        }

        return strlen($headerLine);
    }

    private function curlGetArrOptions()
    {
        $arr = $this->curl_arr;
        $arr[CURLOPT_CUSTOMREQUEST] = 'GET';
        $arr[CURLOPT_HEADERFUNCTION] = array($this, "curlResponseHeaderCallback");
        return $arr;
    }

    private function curlPostArrOptions()
    {
        $arr = $this->curl_arr;
        $arr[CURLOPT_CUSTOMREQUEST] = 'POST';
        $arr[CURLOPT_HEADERFUNCTION] = array($this, "curlResponseHeaderCallback");
        return $arr;
    }

    private function curlGet($url, $cookies = null)
    {
        $headers = [];

        if (!is_null($cookies)) $headers[] = "Cookie: $cookies";

        $curl_array = $this->curlGetArrOptions();
        $curl_array[CURLOPT_URL] = $url;
        $curl_array[CURLOPT_HTTPHEADER] = $headers;

        $this->curl_headers = [];
        $curl = curl_init();

        curl_setopt_array($curl, $curl_array);

        $response = curl_exec($curl);
        curl_close($curl);

        if (curl_error($curl)||curl_errno($curl)) {
            var_dump(curl_error($curl), curl_errno($curl));
        }

        return $response;
    }

    private function getBaseCookies(){
        $url="https://eu3.ragic.com/?login";
        return $this->curlGet($url);
    }

    private function getCsrf($cookies){
        $url = "https://eu3.ragic.com/sims/reg/loginForm.jsp";
        $res = $this->curlGet($url, $cookies);

        $parts = explode('<input type="hidden" name="CSRF"', $res);
        if(count($parts)<2) return null;

        $res = $parts[1];
        $res = explode(">", $res)[0];

        $parts = explode('value="', $res);
        if(count($parts)<2) return null;

        $value = $parts[1];
        $value = explode('"', $value)[0];
        return $value;
    }

    private function parseCookie($data){
        $res = explode("Set-Cookie: ", $data);

        if(count($res)<2) return null;

        $res = $res[count($res)-1];
        $res = explode(";", $res);
        $res = $res[0];
        return $res.";";
    }

    private function signIn($email, $password, $token, $cookies){
        $url = "https://eu3.ragic.com/?login";
        $data = array(
            'u' => $email,
            'p' => $password,
            'auto' => 'on',
            'rem' => '',
            'de' => '',
            'CSRF' => $token
        );
        $headers = array(
            'Content-type: application/x-www-form-urlencoded',
            "Cookie: $cookies"
        );
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        $result = curl_exec($ch);
        $info = curl_getinfo($ch);
        var_dump($info['http_code']);
        curl_close($ch);

        return $result;
    }

    private function generateKey($cookies){
        $url="https://eu3.ragic.com/sims/reg/getNewAPIKey.jsp";
        return $this->curlGet($url, $cookies);
    }

    public function handle()
    {
        $this->getBaseCookies();
        $cookies = $this->curl_headers['Set-Cookie'];
        $token = $this->getCsrf($cookies);
        if(is_null($token)) return Command::SUCCESS;
        $this->signIn("yellowduckcoders@gmail.com", "yellowduckcoders@gmail.com", $token, $cookies);
        $new_key = $this->generateKey($cookies);

        var_export($new_key);

        return Command::SUCCESS;
    }
}
