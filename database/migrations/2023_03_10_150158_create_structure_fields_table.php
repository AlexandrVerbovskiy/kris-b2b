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
        Schema::create('structure_fields', function (Blueprint $table) {
            $table->id();
            $table->string('type')->default('distributor1');
            $table->string('key');
            $table->timestamps();
        });

        DB::table('structure_fields')->insert(
            [['key' => 'SKU'], ['key' => 'Manufacturer'], ['key' => 'Description'],


                ['key' => 'Category'],
                ['key' => 'Malta Qty'],
                ['key' => 'Country of Origin'],
                ['key' => 'Distributor Qty'],
                ['key' => 'Commodity Code'],
                ['key' => 'Weight'],
                ['key' => 'Lenght'],
                ['key' => 'Height'],
                ['key' => 'Width'],
                ['key' => 'Picture'],
                ['key' => 'Datasheet'],
                ['key' => 'Notes'],
                ['key' => 'Global Price'],
                ['key' => 'End of Sale Announcment'],
                ['key' => 'Single Price'],
                ['key' => 'Project Price'],
                ['key' => 'Ingram Stock'],
                ['key' => 'Ingram Incoming Stock'],
                ['key' => 'Ingram Date'],
                ['key' => 'Also Stock'],
                ['key' => 'Also Incoming Stock'],
                ['key' => 'Also Date'],
                ['key' => 'TD Synnex Stock'],
                ['key' => 'TD Synnex Incoming Stock'],
                ['key' => 'TD Synnex Date'],
                ['key' => 'Action Stock'],
                ['key' => 'Action Incoming Stock'],
                ['key' => 'Action Date'],
                ['key' => 'Allnet Stock'],
                ['key' => 'Created By'],
                ['key' => 'Creation Time'],
                ['key' => 'Last Modified By'],
                ['key' => 'Last Modified Time']
            ]
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('structure_fields');
    }
};
