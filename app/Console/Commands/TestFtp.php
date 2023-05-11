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

        $remote_file = "/c029636.csv";
        $local_file = "kris_test.csv";

        $conn_id = ftp_connect($ftp_server);
        $login_result = ftp_login($conn_id, $ftp_username, $ftp_password);

        if(!$login_result){
            var_dump("Login error!");
            die;
        }

        var_dump("Login success");

        $files = ftp_nlist($conn_id, "/");
        var_dump(error_get_last());
        var_dump($files);


        /*if (ftp_get($conn_id, $local_file, $remote_file, FTP_BINARY)) {
            echo "Файл успішно завантажено\n";
        } else {
            echo "Помилка завантаження файлу: ";
            print_r( error_get_last() );
        }*/

        ftp_close($conn_id);
    }
}
