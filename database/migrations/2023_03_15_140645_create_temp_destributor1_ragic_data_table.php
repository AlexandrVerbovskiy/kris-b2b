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
        Schema::create('temp_destributor1_ragic_data', function (Blueprint $table) {
            $table->id();
            $table->text('_ragicId');
            $table->string('SKU');
            $table->text('Ingram Stock');
            $table->text('Ingram Incoming Stock');
            $table->timestamps();
        });

        Schema::table('temp_destributor1_ragic_data', function (Blueprint $table) {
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
        Schema::dropIfExists('temp_destributor1_ragic_data');
    }
};
