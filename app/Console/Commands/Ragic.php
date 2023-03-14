<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use League\Csv\Reader;
use League\Csv\Statement;
use Illuminate\Support\Facades\Storage;
use ZipArchive;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Http;

class Ragic extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:ragic';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    private static $ignored_options = ["Create Date", "Last Update Date"];

//https://www.ragic.com/AUTH?api&login_type=sessionId&u=yellowduckcoders@gmail.com&p=yellowduckcoders@gmail.com&json=1

    protected function curlGet($url, $api_key = null)
    {
        $curl_array = array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
        );

        if(!is_null($api_key)) $curl_array[CURLOPT_HTTPHEADER] = ["Authorization: Basic $api_key"];

        $curl = curl_init();
        curl_setopt_array($curl, $curl_array);

        $response = curl_exec($curl);
        if (curl_errno($curl)) {
            echo 'Error: ' . curl_error($curl);
        }
        curl_close($curl);
        return $response;
    }

    protected function curlPost($url, $api_key, $data)
    {
        $ch = curl_init();

        curl_setopt_array($ch, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS =>json_encode($data),
            CURLOPT_HTTPHEADER => array(
                "Authorization: Basic $api_key",
                'Content-Type: application/json'
            ),
        ));

        $response = curl_exec($ch);
        if (curl_errno($ch)) {
            echo 'Error: ' . curl_error($ch);
        }

        curl_close($ch);
        return $response;
    }

    private function regicByEmailPass($email, $pass)
    {
        $url = "https://www.ragic.com/AUTH?api&login_type=sessionId&u=$email&p=$pass&json=1";
        return $this->curlGet($url);
    }

    private function regicByKey($key)
    {
        $url = "https://www.ragic.com/demo/sales/1?api&APIKey=$key";
        return $this->curlGet($url);
    }

    private function getTableByUserTable($user_name, $tab_name, $sub_table_name, $api_key)
    {
        $url = "https://eu3.ragic.com/$user_name?api&APIKey=$api_key";
        $data = $this->curlGet($url);
        if (!$data) return null;
        $data = json_decode($data, true);

        if (!$data[$user_name] || !array_key_exists('children', $data[$user_name])) return null;

        $finded_tab_key = null;
        foreach ($data[$user_name]['children'] as $key => $elem) {
            if (array_key_exists('name', $elem) && strtolower($elem['name']) === strtolower($tab_name)) {
                $finded_tab_key = $key;
            }
        }

        if (!$finded_tab_key) return null;

        $tab = $data[$user_name]['children'][$finded_tab_key];

        if (!$tab || !array_key_exists('children', $tab)) return null;

        $finded_table_key = null;
        $finded_table_type = null;
        foreach ($tab['children'] as $key => $elem) {
            if (array_key_exists('name', $elem) && strtolower($elem['name']) === strtolower($sub_table_name)) {
                $finded_table_key = $key;
                $finded_table_type = $elem['type'];
            }
        }

        $table_name = $finded_table_key . "_" . ucfirst($finded_table_type) . $finded_table_key;
        return ["table_key"=>$finded_table_key,"table_name" => $table_name, "tab_key" => $finded_tab_key];
    }

    private function getTableOptions($user_name, $tab_key, $table_key)
    {
        $url = "https://eu3.ragic.com/sims/listingFieldSelector.jsp?a=$user_name&p=%2F$tab_key&fn=$table_key";
        $data = $this->curlGet($url);
        $exploded = explode("<option", $data);
        if (count($exploded) < 2) return null;

        $options = array();

        foreach ($exploded as $row) {
            if (str_contains($row, "</option>")) {
                $option = explode("</option>", $row)[0];
                $key = explode("fieldName=\"", $option)[1];
                $key = explode("\"", $key)[0];

                $value = explode("value=\"", $option)[1];
                $value = explode("\"", $value)[0];

                $ignore = false;
                foreach (self::$ignored_options as $ignored_option) {
                    if (strtolower($ignored_option) == strtolower($key)) $ignore = true;
                }

                if (!$ignore) $options[$key] = $value;
            }
        }
        return $options;
    }

    private function saveDate($user_name, $tab_key, $table_key, $api_key, $body){
        $url = "https://eu3.ragic.com/$user_name$tab_key/$table_key/api";
        $this->curlPost($url, $api_key, $body);
    }

    private function getAllDataFromTable($user_name, $tab_key, $table_key, $api_key){
        $url = "https://eu3.ragic.com/$user_name$tab_key/$table_key/api";
        $data = $this->curlGet($url, $api_key);
        return $data;
    }

    private function updateData($user_name, $tab_key, $table_key, $row_id, $api_key, $body){
        $url = "https://eu3.ragic.com/$user_name$tab_key/$table_key/$row_id/api";
        $this->curlPost($url, $api_key, $body);
    }


    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        //$res = $this->regicByEmailPass("yellowduckcoders@gmail.com", "yellowduckcoders@gmail.com");
        //$key = "K0pvS29YWDVFa1pLN1VzODVJUHBBdnlXVXJqUmtiNHZMUm1yRmFMYXkrcit2KzFGSUpmWVRvVWRTU0M5MG1Uc2hvQVFUb0FMSEhnPQ==";
        //$res = $this->regicByKey($key);

        $key = "dEY5NlFHMnVIMnBmSzFmeEs2RG90NVJ0ZXN1ZGgvRjhHMHBta0M3VWpJY1RXUHFJU09oNjRXb3FKN3RaenNxOUFOY0dSei9JZk9jPQ==";
        //$user_name = "AlexBlob";
        $user_name = "yotstage";
        $tab_info = $this->getTableByUserTable($user_name, "test", "test", $key);
        if (is_null($tab_info)) return Command::SUCCESS;

        $this->getTableOptions($user_name, $tab_info['tab_key'], $tab_info['table_name']);
        /*$this->saveDate($user_name, $tab_info['tab_key'], $tab_info['table_key'], $key, [
            "1000194"=>"q1",
            "1000195"=>"q2",
            "1000196"=>"q3"
        ]);*/

         $this->updateData($user_name, $tab_info['tab_key'], $tab_info['table_key'],"12", $key, [
            "1000194"=>"qe1",
            "1000195"=>"qe2",
            "1000196"=>"qe3"
        ]);

        return Command::SUCCESS;
    }
}
