<?php

namespace App\Helpers;

trait CurlTrait{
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
}
