<?php

namespace App\Console\Commands;

use App\Helpers\FileWorksTrait;
use Illuminate\Console\Command;
use phpseclib3\Net\SFTP;
use App\Helpers\DistributorParsers\Distributor4;

class TestFtp extends Command
{
    protected $signature = 'command:test-ftp';
    protected $description = 'Command test';

    public function handle()
    {
        $ftp_server = "ftp.onlinux-it.setupdns.net";
        $ftp_username = "c029636";
        $ftp_password = "~#M%G8KjP6@fE9T$";

        $conn_id = ftp_connect($ftp_server);
        $login_result = ftp_login($conn_id, $ftp_username, $ftp_password);

        if(!$login_result){
            var_dump("Login error!");
            die;
        }

        var_dump("Login success");

        $files = ftp_nlist($conn_id, "/");
        $local_files = [];

        foreach ($files as $file){
            $remote_file = $file;
            $filename = pathinfo($file, PATHINFO_FILENAME);
            $extension = pathinfo($file, PATHINFO_EXTENSION);
            $file = $filename.".".$extension;

            $folder = storage_path('app/public/distributor4');
            if(!is_dir($folder)) mkdir($folder);

            $local_file = $folder."/".$file;
            if (ftp_get($conn_id, $local_file, $remote_file, FTP_BINARY)) {
                $local_files[] = $file;
            } else {
                var_dump(error_get_last());
                return ["error"=>true];
            }
        }

        ftp_close($conn_id);
        return ["error"=>false, "files"=>$local_files];
    }
}
