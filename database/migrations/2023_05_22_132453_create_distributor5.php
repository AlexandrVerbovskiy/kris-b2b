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
            ["distributor"=>"distributor 5", "name"=>"Frontierbv"]
        ]);

        DB::table('options')->insert(
            [
                ['key' => 'distributor 5 link', 'value' => 'https://shop.frontierbv.nl/'],
                ['key' => 'distributor 5 email', 'value' => 'info@yotstore.com'],
                ['key' => 'distributor 5 password', 'value' => '@a*jcS*4#59Yf']
            ]
        );

        DB::table('relations')->insert([
            ["file_type"=>"distributor 5", "file_key"=>"sku", "db_key"=>"SKU"],
            ["file_type"=>"distributor 5", "file_key"=>"qty", "db_key"=>"Frontier Stock"]
        ]);

        DB::table('statuses_distributors')->insert([
            'distributor' => 'distributor 5',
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
        DB::table('distributors_names')->where(["distributor"=> "distributor 5"])->delete();
        DB::table('options')->whereIn('key', ['distributor 5 link', 'distributor 5 email', 'distributor 5 password'])->delete();
        DB::table('relations')->where(["file_type"=> "distributor 5"])->delete();
        DB::table('statuses_distributors')->where(["distributor"=> "distributor 5"])->delete();
    }
};
