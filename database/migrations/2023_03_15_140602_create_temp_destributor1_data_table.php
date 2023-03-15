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
        Schema::create('temp_destributor1_data', function (Blueprint $table) {
            $table->id();
            $table->text('user_name');
            $table->text('tab_key');
            $table->text('table_key');
            $table->string('SKU');
            $table->text('Ingram Stock');
            $table->text('Ingram Incoming Stock');
            $table->timestamps();
        });

        Schema::table('temp_destributor1_data', function (Blueprint $table) {
            $table->index(['SKU']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('temp_destributor1_data');

    }
};
