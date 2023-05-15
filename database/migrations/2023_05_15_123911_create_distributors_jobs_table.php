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
        Schema::create('distributors_jobs', function (Blueprint $table) {
            $table->id();
            $table->integer('distributor');
            $table->text('sku_id');
            $table->text('user_name');
            $table->text('tab_key');
            $table->text('table_key');
            $table->text('table_name');
            $table->text('api_key');
            $table->text('body');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('distributors_jobs');
    }
};
