<?php

namespace App\Helpers\DistributorParsers;

use App\Helpers\ApiKeyGenerateTrait;
use App\Helpers\FileWorksTrait;
use App\Helpers\RagicTrait;
use App\Models\DistributorStatus;
use App\Models\Option;
use App\Models\Relation;

class Base
{
    use ApiKeyGenerateTrait;
    use RagicTrait;
    use FileWorksTrait;

    protected static $activeStatus = "active";
    protected static $unactiveStatus = "unactive";
    protected static $uploadingStatus = "upload";
    protected $userAgent = " Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/109.0.0.0 Safari/537.36";

    protected function canActivate()
    {
        $distributor = DistributorStatus::where("distributor", "distributor " . $this->distributor_number)->where("status", "upload")->get();
        if (count($distributor) > 0) return false;
        $file_path = storage_path("app/public/distributor$this->distributor_number/index.csv");
        if (file_exists($file_path)) return false;
        return true;
    }

    protected function changeDistributorStatus($new_status)
    {
        DistributorStatus::where("distributor", "distributor $this->distributor_number")->update(["status" => $new_status]);
    }

    protected function getOption($key)
    {
        return Option::where("key", $key)->first()->value;
    }

    protected function getDistributorRelations($number)
    {
        $relations = Relation::where("file_type", "distributor $number")->get();
        $res = [];
        foreach ($relations as $relation) $res[$relation->file_key] = $relation->db_key;
        return $res;
    }

    protected function fileKeysToDbKeys($info_from_files, $relations, $options_data)
    {
        foreach ($info_from_files as &$item) {
            foreach ($item as $file_key => $value) {
                if (array_key_exists($file_key, $relations)) {
                    $db_key = $relations[$file_key];
                    if (str_contains($db_key, "[s_")) {
                        $splited_key = explode("[s_", $db_key)[0];
                        if (array_key_exists($splited_key, $item)) {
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
                }else if($option_name!=="key"&&$option_name!=="saved"&&$option_name!=="user_name"&&$option_name!=="tab_key"&&$option_name!=="table_key"){
                    unset($item[$option_name]);
                }
            }
        }

        return $info_from_files;
    }

    protected function getBaseInfo()
    {
        //отримання ключових значень
        $key = $this->getOption("ragic api key");
        $user_name = $this->getOption("ragic user name");
        $tab_name = $this->getOption("ragic tab name");
        $table_name = $this->getOption("ragic table name");
        $relations = $this->getDistributorRelations($this->distributor_number);

        //отримуємо інформацію про відношення назв стовпців в ragic та їх id
        $tab_info = $this->getTableByUserTable($user_name, $tab_name, $table_name, $key);
        if ($tab_info['error']) return $tab_info;
        return ["error" => false, "key" => $key, "user_name" => $user_name, "table_key" => $tab_info['table_key'], "tab_key" => $tab_info['tab_key'], "table_name" => $tab_info['table_name'], "relations" => $relations];
    }

    protected function startFunction()
    {
        if (!$this->canActivate()) return ["error" => true, "unshow"=>true, "message" => "Can't activate distributor " . $this->distributor_number . " now! Distributor was activated previously!"];

        $this->changeDistributorStatus(self::$uploadingStatus);
        //$this->deleteFilesFromFolders($this->distributor_path);
        $base_info = $this->getBaseInfo();
        return $base_info;
    }

    //считуємо дані з csv файлів
    protected function readCsvs($files, $base_info)
    {
        try {
            $info_from_files = [];
            foreach ($files as $file) {
                if ($file['extension'] === "csv") {
                    $new_array = $this->readCsv(storage_path("app/" . $this->distributor_path . "/" . $file['path']));
                    $info_from_files = array_merge($info_from_files, $new_array);
                }
            }
            
            //переводмо ключі з файлових у базові
            $info_from_files = $this->fileKeysToDbKeys($info_from_files, $base_info['relations'],
                ["user_name" => $base_info['user_name'], "tab_key" => $base_info['tab_key'],
                    "table_key" => $base_info['table_key'], "table_name" => $base_info['table_name']]
            );
            return ["error" => false, "data" => $info_from_files];
        } catch (\Exception $e) {
            return ["error" => true, "message" => $e->getMessage()];
        }
    }
}
