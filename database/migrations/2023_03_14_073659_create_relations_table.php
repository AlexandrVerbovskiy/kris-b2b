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
        Schema::create('relations', function (Blueprint $table) {
            $table->id();
            $table->text('db_key');
            $table->text('file_key');
            $table->text('file_type');
            $table->timestamps();
        });

        DB::table('relations')->insert([
            ["file_type"=>"distributor 1", "file_key"=>"p_pn", "db_key"=>"SKU"],
            ["file_type"=>"distributor 1", "file_key"=>"inDeliveryFree", "db_key"=>"Ingram Incoming Stock"],
            ["file_type"=>"distributor 1", "file_key"=>"imStock", "db_key"=>"Ingram Stock[s_1]"],
            ["file_type"=>"distributor 1", "file_key"=>"stockfree", "db_key"=>"Ingram Stock[s_2]"],

            ["file_type"=>"distributor 2", "file_key"=>"Stock", "db_key"=>"Action Stock"],
            ["file_type"=>"distributor 2", "file_key"=>"Manufacturer's code", "db_key"=>"SKU"],
            ["file_type"=>"distributor 2", "file_key"=>"Estimated Time of Arrival", "db_key"=>"Action Date"],
            ["file_type"=>"distributor 2", "file_key"=>"Incoming stock", "db_key"=>"Action Incoming Stock"],

            ["file_type"=>"distributor 3", "file_key"=>"ManufacturerPartNumber", "db_key"=>"SKU"],
            ["file_type"=>"distributor 3", "file_key"=>"AvailableQuantity", "db_key"=>"Also Stock"],
            ["file_type"=>"distributor 3", "file_key"=>"EndOfLife", "db_key"=>"End of Sale Announcment"],
            ["file_type"=>"distributor 3", "file_key"=>"GrossMass", "db_key"=>"Weight"],
            ["file_type"=>"distributor 3", "file_key"=>"AvailableNextDate", "db_key"=>"Also Date"],
            ["file_type"=>"distributor 3", "file_key"=>"AvailableNextQuantity", "db_key"=>"Also Incoming Stock"],
            ["file_type"=>"distributor 3", "file_key"=>"PackageLength", "db_key"=>"Length"],
            ["file_type"=>"distributor 3", "file_key"=>"PackageWidth", "db_key"=>"Width"],
            ["file_type"=>"distributor 3", "file_key"=>"PackageHeight", "db_key"=>"Height"],
            ["file_type"=>"distributor 3", "file_key"=>"CountryOfOrigin", "db_key"=>"Country of Origin"],
            ["file_type"=>"distributor 3", "file_key"=>"CommodityCode", "db_key"=>"Commodity Code"]
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('relations');
    }
};
