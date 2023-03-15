<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('options', function (Blueprint $table) {
            $table->id();
            $table->string('key');
            $table->text('value');
            $table->timestamps();
        });

        DB::table('options')->insert(
            [[
                'key' => 'distributor 1 link',
                'value' => 'https://www.ingrammicro24.com/api/hourly_stock_pl.csv.zip'
            ], [
                'key' => 'distributor 2 link',
                'value' => 'https://www.ingrammicro24.com/api/hourly_stock_pl.csv.zip'
            ], [
                'key' => 'distributor 3 link',
                'value' => 'https://www.ingrammicro24.com/api/hourly_stock_pl.csv.zip'
            ], [
                'key' => 'ragic login',
                'value' => 'yellowduckcoders@gmail.com'
            ], [
                'key' => 'ragic password',
                'value' => 'yellowduckcoders@gmail.com'
            ], [
                'key' => 'ragic api key',
                'value' => ''
            ], [
                'key' => 'ragic user name',
                'value' => 'yotstage'
            ], [
                'key' => 'ragic tab name',
                'value' => 'test'
            ], [
                'key' => 'ragic table name',
                'value' => 'real test'
            ]]
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('options');
    }
};
