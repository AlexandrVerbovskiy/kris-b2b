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
                'value' => 'https://is3.action.pl/products/downloadpricelist?PriceListType=Csv'
            ], [
                'key' => 'Customer id distributor 2',
                'value' => '79792'
            ], [
                'key' => 'User name distributor 2',
                'value' => 'yellowduckcoders@gmail.com'
            ], [
                'key' => 'Password distributor 2',
                'value' => '111B^Pntiyellowduckcoders@gmail.com'
            ], [
                'key' => 'distributor 3 link',
                'value' => 'https://www.also.com/ec/cms5/5410/ShopStart.do'
            ],[
                'key' => 'distributor 3 username',
                'value' => 'pl1745734'
            ],[
                'key' => 'distributor 3 password',
                'value' => 'Yellowduchcoders8@gmail.com'
            ], [
                'key' => 'ragic login',
                'value' => 'yellowduckcoders@gmail.com'
            ], [
                'key' => 'ragic password',
                'value' => 'yellowduckcoders@gmail.com'
            ], [
                'key' => 'ragic api key',
                'value' => 'dEY5NlFHMnVIMnBmSzFmeEs2RG90NVJ0ZXN1ZGgvRjgzVUpYSWh2c09yODdReGxTNm9jSk91bWJvSmJRK2hpYXpOeThzeGUwa3lJPQ=='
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
