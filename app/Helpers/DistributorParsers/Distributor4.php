<?php

namespace App\Helpers\DistributorParsers;

use Illuminate\Support\Facades\Storage;
use function PHPUnit\Framework\directoryExists;

class Distributor4 extends Base
{
    protected $distributor_number = 4;
    protected $distributor_path = "public/distributor4";

    //считуємо дані з csv файлів
    private function readCsvs($files, $base_info)
    {
        try {
            $info_from_files = [];
            foreach ($files as $file) {
                if ($file['extension'] === "csv") {
                    $new_array = $this->readCsv(storage_path("app/public/distributor" . $this->distributor_number . "/" . $file['path']));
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

    public function handle()
    {
        ini_set('memory_limit', '1024M');

        try {
            $base_info = $this->startFunction();
            if (array_key_exists("error", $base_info) && $base_info["error"]) return $base_info;

            //$archive_link = $this->getOption("distributor 4 link");
            //if ($res_getting_files["error"]) return $res_getting_files;

            $res_reading_files = $this->getFileList($this->distributor_path);
            if($res_reading_files["error"]) return $res_reading_files;

            $files = $res_reading_files["files"];
            $this->changeDistributorStatus(self::$unactiveStatus);
            $res_reading_csvs = $this->readCsvs($files, $base_info);
            if ($res_reading_csvs["error"]) return $res_reading_csvs;

            $info_from_files = $res_reading_csvs["data"];
            if (count($info_from_files) < 1) return ["error" => false, "data" => $base_info['relations']];

            $this->deleteFilesFromFolders($this->distributor_path);
            $this->saveCsv($info_from_files, $this->distributor_path . "/index");

            return ["error" => false, "data" => ['started' => true, "data" => array_keys($info_from_files[0]), "size" => memory_get_usage()]];
        } catch (\Exception $e) {
            return ["error" => true, "message" => $e->getMessage()];
        } finally {
            $this->changeDistributorStatus(self::$unactiveStatus);
        }
    }
}
