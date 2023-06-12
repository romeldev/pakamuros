<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateArchColordigitoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('arch_colordigito', function (Blueprint $table) {
            $table->id();
            $table->string('digito', 2);
            $table->string('color', 50);
            $table->timestamps();
        });


        DB::table('arch_colordigito')->insert([
            ['digito' => 0, 'color' => '#E61313'],
            ['digito' => 1, 'color' => '#BFFF00'],
            ['digito' => 2, 'color' => '#804000'],
            ['digito' => 3, 'color' => '#2D572C'],
            ['digito' => 4, 'color' => '#FF8000'],
            ['digito' => 5, 'color' => '#D29BFD'],
            ['digito' => 6, 'color' => '#00aae4'],
            ['digito' => 7, 'color' => '#e30052'],
            ['digito' => 8, 'color' => '#0000ff '],
            ['digito' => 9, 'color' => '#000000']
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('arch_colordigito');
    }
}
