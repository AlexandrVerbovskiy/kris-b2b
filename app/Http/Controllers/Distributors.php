<?php

namespace App\Http\Controllers;

use App\Helpers\FileWorksTrait;
use App\Models\DistributorStatus;
use App\Helpers\ApiKeyGenerateTrait;
use App\Helpers\RagicTrait;
use App\Models\Option;
use App\Models\Relation;
use Illuminate\Support\Facades\Storage;
use GuzzleHttp\Client;
use GuzzleHttp\Cookie\CookieJar;
use Symfony\Component\DomCrawler\Crawler;
use Illuminate\Support\Facades\File;
use function Illuminate\Events\queueable;

class Distributors
{
    private static $activeStatus = "active";
    private static $unactiveStatus = "unactive";
    private static $uploadingStatus = "upload";
    private $userAgent = " Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/109.0.0.0 Safari/537.36";

    use ApiKeyGenerateTrait;
    use RagicTrait;
    use FileWorksTrait;

    private function showError($message)
    {
        return json_encode(["error" => true, "message" => $message]);
    }

    private function canActivate()
    {
        $distributor = DistributorStatus::whereNot("status", "unactive")->get();
        if (count($distributor) > 0) return false;
        return true;
    }

    private function changeDistributorStatus($number, $new_status)
    {
        DistributorStatus::where("distributor", "distributor $number")->update(["status" => $new_status]);
    }

    private function getOption($key)
    {
        return Option::where("key", $key)->first()->value;
    }

    private function getDistributorRelations($number)
    {
        $relations = Relation::where("file_type", "distributor $number")->get();
        $res = [];
        foreach ($relations as $relation) $res[$relation->file_key] = $relation->db_key;
        return $res;
    }

    private function fileKeysToDbKeys($info_from_files, $relations, $options_data)
    {
        foreach ($info_from_files as &$item) {
            foreach ($item as $file_key => $value) {
                if (array_key_exists($file_key, $relations)) {
                    $db_key = $relations[$file_key];
                    if (str_contains($db_key, "[s_")) {
                        $splited_key = explode("[s_", $db_key)[0];
                        if (array_key_exists($db_key, $item)) {
                            $item[$splited_key] += floatval($item[$file_key]);
                        } else {
                            $item[$splited_key] = floatval($item[$file_key]);
                        }
                    } else {
                        $item[$db_key] = $item[$file_key];
                    }
                }
                unset($item[$file_key]);
            }
        }

        //$options = $this->getTableOptions($user_name, $tab_info['tab_key'], $tab_info['table_name']);
        $options = $this->getTableOptions($options_data['user_name'], $options_data['tab_key'], $options_data['table_name']);

        foreach ($info_from_files as &$file_elem) {
            $file_elem = array_merge($file_elem, ['key' => $options['SKU'], 'saved' => false, 'user_name' => $options_data['user_name'], 'tab_key' => $options_data['tab_key'], 'table_key' => $options_data['table_key']]);
        }

        //переводимо текстові ключі в їх id
        foreach ($info_from_files as &$item) {
            foreach ($item as $option_name => $value) {
                if (array_key_exists($option_name, $options)) {
                    $item[$options[$option_name]] = "" . $item[$option_name];
                    unset($item[$option_name]);
                }
            }
        }

        return $info_from_files;
    }

    private function getBaseInfo($distributor_number)
    {
        //отримання ключових значень
        $key = $this->getOption("ragic api key");
        $user_name = $this->getOption("ragic user name");
        $tab_name = $this->getOption("ragic tab name");
        $table_name = $this->getOption("ragic table name");
        $relations = $this->getDistributorRelations($distributor_number);

        //отримуємо інформацію про відношення назв стовпців в ragic та їх id
        $tab_info = $this->getTableByUserTable($user_name, $tab_name, $table_name, $key);
        if ($tab_info['error']) return $tab_info;
        return ["error" => false, "key" => $key, "user_name" => $user_name, "table_key" => $tab_info['table_key'], "tab_key" => $tab_info['tab_key'], "table_name" => $tab_info['table_name'], "relations" => $relations];
    }

    public function distributor1()
    {
        ini_set('memory_limit', '1024M');
        $distributor_number = 1;
        $unzipper_path = "public/distributor" . $distributor_number;

        try {
            //перевірка чи не оновлюється зара база від цього дистрибутера(щоб не виникло якихось накладок чи збоїв)
            if (!$this->canActivate()) return $this->showError("Can't activate distributor $distributor_number now! Have active process!");

            $this->changeDistributorStatus($distributor_number, self::$uploadingStatus);
            $this->deleteFilesFromFolders($unzipper_path);

            $archive_path = $this->getOption("distributor 1 link");
            $base_info = $this->getBaseInfo($distributor_number);

            if ($base_info['error']) {
                $this->changeDistributorStatus($distributor_number, self::$unactiveStatus);
                return json_encode($base_info);
            }

            //завантажаємо архів, отримуємо файли
            $resDownload = $this->downloadArchive($archive_path, "public/");
            $archive_path = $resDownload['storage_path'];
            $this->unzipper($archive_path, $unzipper_path);
            $files = $this->getFileList($unzipper_path);

            //считуємо дані з csv файлів
            $info_from_files = [];

            foreach ($files as $file) {
                if ($file['extension'] === "csv") {
                    $new_array = $this->readCsv(storage_path("app/public/distributor" . $distributor_number . "/" . $file['path']));
                    $info_from_files = array_merge($info_from_files, $new_array);
                }
            }

            //переводимо ключі з файла в ключі до бази
            $info_from_files = $this->fileKeysToDbKeys($info_from_files, $base_info['relations'],
                ["user_name" => $base_info['user_name'], "tab_key" => $base_info['tab_key'],
                    "table_key" => $base_info['table_key'], "table_name" => $base_info['table_name']]
            );

            if (count($info_from_files) < 1) {
                $this->changeDistributorStatus($distributor_number, self::$unactiveStatus);
                return json_encode(["error" => false, "data" => $base_info['relations']]);
            }

            $this->deleteFilesFromFolders($unzipper_path);
            $this->deleteFile($archive_path);
            $this->saveCsv($info_from_files, $unzipper_path . "/index");

            //вказуємо крону, що можна оновлювати дані з цього дистрибютера
            $this->changeDistributorStatus($distributor_number, self::$activeStatus);
            return json_encode(["error" => false, "data" => ['started' => true, "data" => array_keys($info_from_files[0]), "size" => memory_get_usage()]]);
        } catch (\Exception $e) {
            $this->changeDistributorStatus($distributor_number, self::$unactiveStatus);
            return $this->showError($e->getMessage());
        }
    }

    public function distributor2()
    {
        $distributor_number = 2;
        $path = "public/distributor" . $distributor_number;

        try {
            //перевірка чи не оновлюється зара база від цього дистрибутера(щоб не виникло якихось накладок чи збоїв)
            if (!$this->canActivate()) return $this->showError("Can't activate distributor $distributor_number now! Have active process!");

            $this->deleteFilesFromFolders($path);
            $this->changeDistributorStatus($distributor_number, self::$uploadingStatus);

            $link = $this->getOption("distributor 2 link");
            $link = explode("https://is3.action.pl", $link)[1];
            $link="https://is3.action.pl/user/signin?ReturnUrl=".$link;
            $customer_id = $this->getOption("Customer id distributor 2");
            $user_name = $this->getOption("User name distributor 2");
            $password = $this->getOption("Password distributor 2");
            $base_info = $this->getBaseInfo($distributor_number);

            if ($base_info['error']) {
                $this->changeDistributorStatus($distributor_number, self::$unactiveStatus);
                return json_encode($base_info);
            }

            //отримуємо токен та куки для логіну на сайт
            $cookieJar = new CookieJar();
            $client = new Client();
            $response = $client->get("https://is3.action.pl/user/signin", [
                'headers' => [
                    'User-Agent' => $this->userAgent
                ],
                'cookies' => $cookieJar,
            ]);
            $crawler = new Crawler((string)$response->getBody());
            $token = $crawler->filter('#signin-form input[name="__RequestVerificationToken"]')->attr('value');

            if (is_null($token) || is_null($cookieJar) || (is_string($token) && strlen($token) < 1)) {
                $this->changeDistributorStatus($distributor_number, self::$unactiveStatus);
                return $this->showError("There was an error with the <a href='https://is3.action.pl/user/signin'>site</a>! Make sure it works properly!");
            }

            //виконуємо вхід і отримуємо файл
            $arr = [
                '__RequestVerificationToken' => $token,
                'CustomerId' => $customer_id,
                'UserName' => $user_name,
                'Password' => $password,
            ];
            $client = new Client();
            $response = $client->post($link, [
                'headers' => [
                    'Content-Type' => ' application/x-www-form-urlencoded',
                    'User-Agent' => $this->userAgent
                ],
                'form_params' => $arr,
                'cookies' => $cookieJar,
            ]);

            if (is_null($response->getBody()) || strlen((string)$response->getBody()) < 1) {
                $this->changeDistributorStatus($distributor_number, self::$unactiveStatus);
                return $this->showError("Error with login or password!");
            }

            //змінюємо роздільники на ті, під які адаптовано команду Worker та зберігаємо файл
            $body_file = (string)$response->getBody();
            $body_file = str_replace("\",\"", "\";\"", $body_file);
            $file_path = storage_path("app/".$path . "/temp.csv");
            File::append($file_path, $body_file);

            $info_from_files = $this->readCsv($file_path);
            $this->deleteFile($file_path, true);

            $info_from_files = $this->fileKeysToDbKeys($info_from_files, $base_info['relations'],
                ["user_name" => $base_info['user_name'], "tab_key" => $base_info['tab_key'],
                    "table_key" => $base_info['table_key'], "table_name" => $base_info['table_name']]
            );

            $this->saveCsv($info_from_files, $path . "/index");

            $this->changeDistributorStatus($distributor_number, self::$activeStatus);
            return json_encode(["error" => false, "data" => ['started' => true, "data" => $info_from_files[0], "size" => memory_get_usage()]]);
        } catch (\Exception $e) {
            $this->changeDistributorStatus($distributor_number, self::$unactiveStatus);
            return $this->showError($e->getMessage());
        }
    }

    public function distributor3()
    {
        return $this->showError("Can't activate distributor 3 now!");
    }

    public function distributor4()
    {
        return $this->showError("Can't activate distributor 4 now!");
    }
}
