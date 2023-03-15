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
        Schema::create('statuses_distributors', function (Blueprint $table) {
            $table->id();
            $table->text('distributor');
            $table->text('status');
            $table->timestamps();
        });

        DB::table('statuses_distributors')->insert([
            [
                'distributor' => 'distributor 1',
                'status' => 'unactive'
            ],[
                'distributor' => 'distributor 2',
                'status' => 'unactive'
            ],[
                'distributor' => 'distributor 3',
                'status' => 'unactive'
            ],[
                'distributor' => 'distributor 4',
                'status' => 'unactive'
            ]
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('statuses_distributors');
    }
};
