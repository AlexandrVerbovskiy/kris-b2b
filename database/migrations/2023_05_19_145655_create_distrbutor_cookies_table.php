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
        Schema::create('distributor_cookies', function (Blueprint $table) {
            $table->id();
            $table->text('distributor');
            $table->text('cookies')->nullable()->default(null);
            $table->text('error')->nullable()->default(null);
            $table->timestamps();
        });

        DB::table('distributor_cookies')->insert([
            ["distributor"=>"distributor 5"]
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('distributor_cookies');
    }
};
