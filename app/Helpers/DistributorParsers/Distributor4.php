<?php

namespace App\Helpers\DistributorParsers;

class Distributor4 extends Base
{
    public $distributor_number = 4;
    public $distributor_path = "public/distributor4";

    //завантажуємо файли через ftp
    private function downloadFtp()
    {
        $ftp_server = $this->getOption("distributor 4 link");
        $ftp_username = $this->getOption("distributor 4 username");
        $ftp_password = $this->getOption("distributor 4 password");

        $conn_id = ftp_connect($ftp_server);
        $login_result = ftp_login($conn_id, $ftp_username, $ftp_password);

        if (!$login_result) return ["error" => true, "message" => "Ftp login error"];

        $files = ftp_nlist($conn_id, "/");
        $local_files = [];

        if (!$files) return ["error" => true, "message" => "No files found"];

        foreach ($files as $file) {
            $remote_file = $file;
            $filename = pathinfo($file, PATHINFO_FILENAME);
            $extension = pathinfo($file, PATHINFO_EXTENSION);
            $file = $filename . "." . $extension;

            $folder = storage_path('app/' . $this->distributor_path);
            if (!is_dir($folder)) mkdir($folder);

            $local_file = $folder . "/" . $file;
            if (ftp_get($conn_id, $local_file, $remote_file, FTP_BINARY)) {
                $local_files[] = $file;
            } else {
                return ["error" => true, "message" => error_get_last()];
            }
        }

        ftp_close($conn_id);
        return ["error" => false, "files" => $local_files];
    }

    public function handle()
    {
        ini_set('memory_limit', '1024M');

        try {
            $base_info = $this->startFunction();
            if (array_key_exists("error", $base_info) && $base_info["error"]) return $base_info;

            $res_reading_files = $this->downloadFtp();
            if ($res_reading_files["error"]) return $res_reading_files;

            $files = $res_reading_files["files"];
            $parsed_files = [];
            foreach ($files as $file) {
                $parsed_files[] = ['path' => $file, 'extension' => pathinfo($file, PATHINFO_EXTENSION)];
            }
            $files = $parsed_files;

            $res_reading_csvs = $this->readCsvs($files, $base_info);
            if ($res_reading_csvs["error"]) return $res_reading_csvs;

            $info_from_files = $res_reading_csvs["data"];
            if (count($info_from_files) < 1) return ["error" => false, "data" => $base_info['relations']];

            $this->deleteFilesFromFolders($this->distributor_path);
            $this->saveCsv($info_from_files["body"], $this->distributor_path . "/index");

            return ["error" => false, "data" => $info_from_files];
        } catch (\Exception $e) {
            return ["error" => true, "message" => $e->getMessage()];
        }
    }
}
