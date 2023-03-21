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

    private function cookieToArray($cookie){
        $res = [];
        $cookies = explode(";", $cookie);
        foreach ($cookies as $row){
            if(str_contains($row, "=")) {
                $pos = strpos($row, "=");
                $key = substr($row, 0, $pos);
                $value = substr($row, $pos + 1);
                $res[$key] = $value;
            }
        }
        return $res;
    }

    protected function curlResponseHeaderCallback($ch, $headerLine)
    {
        if (strpos($headerLine, ': ')!==false) {
            if (strpos($headerLine, 'Set-Cookie')!==false) {
                $str = explode('Set-Cookie: ', $headerLine);
                $str[0] = 'Set-Cookie';
                $str[1] = explode('; ', $str[1])[0];
            } else {
                $str = explode(': ', $headerLine);
            }

            if (!isset($this->curl_headers[$str[0]])) {
                if(strpos($headerLine, 'Set-Cookie') !==false ){
                    $this->curl_headers[$str[0]] = $this->cookieToArray($str[1]);
                }else {
                    $this->curl_headers[$str[0]] = trim($str[1]);
                }
            } else {
                if (!is_array($this->curl_headers[$str[0]])) {
                    $this->curl_headers[$str[0]] = [$this->curl_headers[$str[0]]];
                }

                if(strpos($headerLine, 'Set-Cookie') !==false ){

                    $this->curl_headers[$str[0]] = array_merge($this->cookieToArray($str[1]), $this->curl_headers[$str[0]]);
                }else{
                    $this->curl_headers[$str[0]] = trim($str[1]);
                }
            }
        }

        return strlen($headerLine);
    }

    protected function getCookies($need = null){
        if(!array_key_exists('Set-Cookie', $this->curl_headers)) return "";
        $rows = [];
        foreach ($this->curl_headers['Set-Cookie'] as $key=>$value) {
            if(!is_null($need)) {
                foreach ($need as $elem){
                    if($key==$elem){
                        $rows[] = $key . "=" . $value;
                    }
                }
            }else{
                $rows[] = $key . "=" . $value;
            }
        }
        return implode(";", $rows);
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

    protected function curlGetBase($url, $cookies = null, $need_cookies = false)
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

    private function curlPostBase($url, $data, $cookies = null, $request_params = [])
    {
        $headers = $request_params;

        if (!is_null($cookies)) $headers[] = "Cookie: $cookies";

        $curl_array = $this->curlPostArrOptions();
        $curl_array[CURLOPT_URL] = $url;
        $curl_array[CURLOPT_HTTPHEADER] = $headers;
        $curl_array[CURLOPT_POSTFIELDS] = $data;
        $curl_array[CURLOPT_TIMEOUT] = 10;
        $curl_array[CURLOPT_CONNECTTIMEOUT] = 10;

        $this->curl_headers = [];
        $curl = curl_init();

        curl_setopt_array($curl, $curl_array);

        $info = curl_getinfo($curl);

        $response = curl_exec($curl);
        curl_close($curl);

        if (curl_error($curl) || curl_errno($curl)) {
            var_dump(curl_error($curl), curl_errno($curl));
        }

        return $response;
    }

    private function convertArrayToXFormUrlencoded($data){
        $res = [];
        foreach ($data as $key=>$value){
            $res[] = $key."=".urlencode($value);
        }
        return implode("&", $res);
    }
}
