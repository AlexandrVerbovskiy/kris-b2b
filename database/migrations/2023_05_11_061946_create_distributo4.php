<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::table('distributors_names')->insert([
            ["distributor"=>"distributor 4", "name"=>"Allnet"]
        ]);

        DB::table('options')->insert(
            [
                ['key' => 'distributor 4 link', 'value' => 'ftp.onlinux-it.setupdns.net'],
                ['key' => 'distributor 4 username', 'value' => 'c029636'],
                ['key' => 'distributor 4 password', 'value' => '~#M%G8KjP6@fE9T$']
            ]
        );

        DB::table('relations')->insert([
            ["file_type"=>"distributor 4", "file_key"=>"products_manufacturers_model", "db_key"=>"SKU"],
            ["file_type"=>"distributor 4", "file_key"=>"mag_italia", "db_key"=>"Allnet Stock"],
            ["file_type"=>"distributor 4", "file_key"=>"in_arrivo", "db_key"=>"Allnet Incoming Stock"],
            ["file_type"=>"distributor 4", "file_key"=>"dataarrivo", "db_key"=>"Allnet Date"],
        ]);

        DB::table('statuses_distributors')->insert([
            'distributor' => 'distributor 4',
            'status' => 'unactive'
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::table('distributors_names')->where(["distributor"=> "distributor 4"])->delete();
        DB::table('options')->whereIn('key', ['distributor 4 link', 'distributor 4 username', 'distributor 4 password'])->delete();
        DB::table('relations')->where(["file_type"=> "distributor 4"])->delete();
        DB::table('statuses_distributors')->where(["distributor"=> "distributor 4"])->delete();
    }
};
