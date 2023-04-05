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
        Schema::create('distributors_names', function (Blueprint $table) {
            $table->id();
            $table->text('distributor');
            $table->text('name');
            $table->timestamps();
        });

        DB::table('distributors_names')->insert([
            ["distributor"=>"distributor 1", "name"=>"distributor 1"],
            ["distributor"=>"distributor 2", "name"=>"distributor 2"],
            ["distributor"=>"distributor 3", "name"=>"distributor 3"]
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('distributors_names');
    }
};
