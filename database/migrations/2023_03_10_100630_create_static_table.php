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
        Schema::create('options', function (Blueprint $table) {
            $table->id();
            $table->string('key');
            $table->text('value');
            $table->timestamps();
        });

        DB::table('options')->insert(
            array(array(
                'key'=>'1 distributor',
                'value' => 'https://www.ingrammicro24.com/api/hourly_stock_pl.csv.zip'
            ), array(
                'key'=>'2 distributor',
                'value' => 'https://www.ingrammicro24.com/api/hourly_stock_pl.csv.zip'
            ), array(
                'key'=>'3 distributor',
                'value' => 'https://www.ingrammicro24.com/api/hourly_stock_pl.csv.zip'
            )
                )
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
