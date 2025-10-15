<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLocationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table ->string('name')->nullable()  ; 
            $table ->string('address')->nullabe() ; 
            $table ->string('lng') ->nullable() ; 
            $table ->string('lat') ->nullable() ; 
            $table ->string('max_distance') ->nullable() ;
            $table ->string('office_id') ->nullable(); 
            $table ->integer('is_office') ->nullable() ; 
            $table ->string('company_id') ->nullabe() ;
            $table ->integer('admin_show') ->nullable() ; 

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
        Schema::dropIfExists('locations');
    }
}
