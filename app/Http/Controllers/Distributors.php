<?php

namespace App\Http\Controllers;

use App\Helpers\FileWorksTrait;
use App\Models\DistributorStatus;
use App\Helpers\ApiKeyGenerateTrait;
use App\Helpers\RagicTrait;
use App\Models\Option;
use App\Models\Relation;
use Illuminate\Support\Facades\Storage;

class Distributors
{
    private static $activeStatus = "active";
    private static $unactiveStatus = "unactive";

    use ApiKeyGenerateTrait;
    use RagicTrait;
    use FileWorksTrait;

    private function showError($message)
    {
        return json_encode(["error" => true, "message" => $message]);
    }

    private function canActivate()
    {
        $distributor = DistributorStatus::where("status", "active")->get();
        if(count($distributor)>0) return false;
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

    public function distributor1()
    {
        try {
            $distributor_number = 1;

            //перевірка чи не оновлюється зара база від цього дистрибутера(щоб не виникло якихось накладок чи збоїв)
            if (!$this->canActivate()) return $this->showError("Can't activate distributor $distributor_number now! Have active process!");

            $unzipper_path = "public\distributor" . $distributor_number;
            $this->deleteFilesFromFolders($unzipper_path);

            //отримання ключових значень
            $key = $this->getOption("ragic api key");
            $user_name = $this->getOption("ragic user name");
            $tab_name = $this->getOption("ragic tab name");
            $table_name = $this->getOption("ragic table name");
            $archive_path = $this->getOption("distributor 1 link");
            $relations = $this->getDistributorRelations($distributor_number);

            //отримуємо інформацію про відношення назв стовпців в ragic та їх id
            $tab_info = $this->getTableByUserTable($user_name, $tab_name, $table_name, $key);

            if($tab_info['error']) {
                $this->changeDistributorStatus(1, self::$unactiveStatus);
                return json_encode($tab_info);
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
                    $new_array = $this->readCsv(Storage::path($file['path']));
                    $info_from_files = array_merge($info_from_files, $new_array);
                }
            }

            //переводимо ключі з файла в ключі до бази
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

            $options = $this->getTableOptions($user_name, $tab_info['tab_key'], $tab_info['table_name']);

            foreach ($info_from_files as &$file_elem) {
                $file_elem = array_merge($file_elem, ['key'=>$options['SKU'], 'saved'=>false, 'user_name' => $user_name, 'tab_key' => $tab_info['tab_key'], 'table_key' => $tab_info['table_key']]);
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

            if(count($info_from_files)<1){
                $this->changeDistributorStatus(1, self::$unactiveStatus);
                return json_encode(["error" => false, "data" => ['started'=>false]]);
            }

            $this->deleteFilesFromFolders($unzipper_path);
            $this->deleteFile($archive_path);
            $this->saveCsv($info_from_files, $unzipper_path."\\index");

            //вказуємо крону, що можна оновлювати дані з цього дистрибютера
            $this->changeDistributorStatus(1, self::$activeStatus);
            return json_encode(["error" => false, "data" => ['started'=>true, "data"=>array_keys($info_from_files[0]), "size"=>memory_get_usage()]]);
        } catch (\Exception $e) {
            $this->changeDistributorStatus(1, self::$unactiveStatus);
            return $this->showError($e->getMessage());
        }
    }

    public function distributor2()
    {
        return $this->showError("Can't activate distributor 2 now!");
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
