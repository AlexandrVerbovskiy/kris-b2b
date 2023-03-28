<?php

namespace App\Helpers\DistributorParsers;

class Distributor1 extends Base
{
    protected $distributor_number = 1;
    protected $distributor_path = "public/distributor1";

    //завантажаємо архів, отримуємо файли
    private function readZip($archive_path)
    {
        $resDownload = $this->downloadArchive($archive_path, "public/");
        if($resDownload["error"]) return $resDownload;

        $archive_path = $resDownload['storage_path'];
        $res = $this->unzipper($archive_path, $this->distributor_path);
        if($res["error"]) return $res;

        $files = $this->getFileList($this->distributor_path);
        if($files["error"]) return $files;
        $files['archive_path'] = $archive_path;
        return $files;
    }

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
            return ["error"=>false, "data"=>$info_from_files];
        }catch(\Exception $e){
            return ["error"=>true, "message"=>$e->getMessage()];
        }
    }

    public function handle()
    {
        ini_set('memory_limit', '1024M');

        try {
            $base_info = $this->startFunction();
            if (array_key_exists("error", $base_info) && $base_info["error"]) return $base_info;

            $archive_link = $this->getOption("distributor 1 link");
            $res_getting_files = $this->readZip($archive_link);
            if ($res_getting_files["error"]) return $res_getting_files;

            $files = $res_getting_files["files"];
            $archive_path = $res_getting_files["archive_path"];

            $res_reading_csvs = $this->readCsvs($files, $base_info);
            if ($res_reading_csvs["error"]) return $res_reading_csvs;

            $info_from_files = $res_reading_csvs["data"];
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
            return ["error" => true, "message" => $e->getMessage()];
        }
    }
}
