<?php

namespace App\Helpers;

trait ApiKeyGenerateTrait
{
    protected $curl_headers = [];

    protected $curl_arr = array(
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    );

    protected function curlResponseHeaderCallback($ch, $headerLine)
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

    protected function curlGetArrOptions()
    {
        $arr = $this->curl_arr;
        $arr[CURLOPT_CUSTOMREQUEST] = 'GET';
        $arr[CURLOPT_HEADERFUNCTION] = array($this, "curlResponseHeaderCallback");
        return $arr;
    }

    protected function curlPostArrOptions()
    {
        $arr = $this->curl_arr;
        $arr[CURLOPT_CUSTOMREQUEST] = 'POST';
        $arr[CURLOPT_HEADERFUNCTION] = array($this, "curlResponseHeaderCallback");
        return $arr;
    }

    protected function curlGetBase($url, $cookies = null)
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

        if (curl_error($curl) || curl_errno($curl)) {
            var_dump(curl_error($curl), curl_errno($curl));
        }

        return $response;
    }

    protected function getBaseCookies()
    {
        $url = "https://eu3.ragic.com/?login";
        return $this->curlGetBase($url);
    }

    protected function getCsrf($cookies)
    {
        $url = "https://eu3.ragic.com/sims/reg/loginForm.jsp";
        $res = $this->curlGetBase($url, $cookies);

        $parts = explode('<input type="hidden" name="CSRF"', $res);
        if (count($parts) < 2) return null;

        $res = $parts[1];
        $res = explode(">", $res)[0];

        $parts = explode('value="', $res);
        if (count($parts) < 2) return null;

        $value = $parts[1];
        $value = explode('"', $value)[0];
        return $value;
    }

    protected function parseCookie($data)
    {
        $res = explode("Set-Cookie: ", $data);

        if (count($res) < 2) return null;

        $res = $res[count($res) - 1];
        $res = explode(";", $res);
        $res = $res[0];
        return $res . ";";
    }

    protected function signIn($email, $password, $token, $cookies)
    {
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
        curl_close($ch);

        if ($info['http_code'] != 302) return null;
        return true;
    }

    protected function getKey($cookies)
    {
        $url = "https://eu3.ragic.com/sims/reg/getNewAPIKey.jsp";
        return $this->curlGetBase($url, $cookies);
    }

    public function generateKey($login, $password)
    {
        $this->getBaseCookies();
        if (!array_key_exists('Set-Cookie', $this->curl_headers) || is_null($this->curl_headers['Set-Cookie'])) return ["error"=>true, "message"=> "Something is wrong with the ragic. Try restarting the page, if that doesn't help, contact the developers"];

        $cookies = $this->curl_headers['Set-Cookie'];
        $token = $this->getCsrf($cookies);
        if (is_null($token)) return ["error"=>true, "message"=> "Something is wrong with the ragic login form. Try restarting the page, if that doesn't help, contact the developers"];

        $signInRes = $this->signIn($login, $password, $token, $cookies);
        if (is_null($signInRes)||!$signInRes) return ["error"=>true, "message"=> "The login or password is incorrect"];

        $new_key = $this->getKey($cookies);
        if (strlen($new_key) < 1) return ["error"=>true, "message"=> "Key wasn't generate success"];

        return ["error"=>false, "key"=> $new_key];
    }
}
