<?php

namespace App\Helpers\DistributorParsers;

class Distributor1 extends Base
{
    protected $distributor_number = 1;
    protected $distributor_path = "public/distributor1";

    private function readZip($archive_path){
        //завантажаємо архів, отримуємо файли
        $resDownload = $this->downloadArchive($archive_path, "public/");
        $archive_path = $resDownload['storage_path'];
        $this->unzipper($archive_path, $this->distributor_path);
        $files = $this->getFileList($this->distributor_path);
        return $files;
    }

    private function readCsvs($files, $base_info){
        //считуємо дані з csv файлів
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
        return $info_from_files;
    }

    public function handle(){
        ini_set('memory_limit', '1024M');

        try {
            $base_info = $this->startFunction();
            if(array_key_exists("error", $base_info) && $base_info["error"]) return $base_info;

            $archive_path = $this->getOption("distributor 1 link");
            $files = $this->readZip($archive_path);
            $info_from_files = $this->readCsvs($files, $base_info);

            if (count($info_from_files) < 1) {
                $this->changeDistributorStatus($this->distributor_number, self::$unactiveStatus);
                return ["error" => false, "data" => $base_info['relations']];
            }

            $this->deleteFilesFromFolders($this->distributor_path);
            $this->deleteFile($archive_path);
            $this->saveCsv($info_from_files, $this->distributor_path . "/index");

            //вказуємо крону, що можна оновлювати дані з цього дистрибютера
            $this->changeDistributorStatus($this->distributor_number, self::$activeStatus);
            return ["error" => false, "data" => ['started' => true, "data" => array_keys($info_from_files[0]), "size" => memory_get_usage()]];
        } catch (\Exception $e) {
            $this->changeDistributorStatus($this->distributor_number, self::$unactiveStatus);
            return ["error" => true, "message"=> $e->getMessage()];
        }
    }
}
