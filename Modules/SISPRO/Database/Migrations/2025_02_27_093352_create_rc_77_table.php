<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateRc77Table extends Migration
{

    public function up()
    {
        Schema::connection('sispro')->create('rc_77', function (Blueprint $table) {
            $table->increments('Id');
            $table->string('Codigo',10);
            $table->string('CodigoPreventivo',10);
            $table->boolean('Activo')->default(true);

            $table->unique(['Codigo','CodigoPreventivo']);
        });

        DB::connection('sispro')->table('rc_77')->insert($this->data());
    }

    public function down()
    {
        Schema::connection('sispro')->dropIfExists('rc_77');
    }

    public function data(){
        return [
            ['Codigo' => '002', 'CodigoPreventivo'=> '016'],
            ['Codigo' => '002', 'CodigoPreventivo'=> '007'],
            ['Codigo' => '002', 'CodigoPreventivo'=> '019'],
            ['Codigo' => '002', 'CodigoPreventivo'=> '022'],

            ['Codigo' => '001', 'CodigoPreventivo'=> '016'],
            ['Codigo' => '001', 'CodigoPreventivo'=> '007'],
            ['Codigo' => '001', 'CodigoPreventivo'=> '008'],
            ['Codigo' => '001', 'CodigoPreventivo'=> '019'],
            ['Codigo' => '001', 'CodigoPreventivo'=> '022'],

            ['Codigo' => '118', 'CodigoPreventivo'=> '007'],
            ['Codigo' => '118', 'CodigoPreventivo'=> '008'],
            ['Codigo' => '118', 'CodigoPreventivo'=> '019'],
            ['Codigo' => '118', 'CodigoPreventivo'=> '022'],

            ['Codigo' => '119', 'CodigoPreventivo'=> '007'],
            ['Codigo' => '119', 'CodigoPreventivo'=> '008'],
            ['Codigo' => '119', 'CodigoPreventivo'=> '019'],
            ['Codigo' => '119', 'CodigoPreventivo'=> '022'],

            ['Codigo' => '017', 'CodigoPreventivo'=> '008'],
            ['Codigo' => '017', 'CodigoPreventivo'=> '019'],
            ['Codigo' => '017', 'CodigoPreventivo'=> '018'],
            ['Codigo' => '017', 'CodigoPreventivo'=> '022'],

            ['Codigo' => '903', 'CodigoPreventivo'=> '008'],
            ['Codigo' => '903', 'CodigoPreventivo'=> '019'],
            ['Codigo' => '903', 'CodigoPreventivo'=> '022'],
            ['Codigo' => '903', 'CodigoPreventivo'=> '023'],
            ['Codigo' => '903', 'CodigoPreventivo'=> '024'],

            ['Codigo' => '904', 'CodigoPreventivo'=> '008'],
            ['Codigo' => '904', 'CodigoPreventivo'=> '019'],
            ['Codigo' => '904', 'CodigoPreventivo'=> '018'],
            ['Codigo' => '904', 'CodigoPreventivo'=> '022'],
            ['Codigo' => '904', 'CodigoPreventivo'=> '023'],
            ['Codigo' => '904', 'CodigoPreventivo'=> '024'],

            ['Codigo' => '009', 'CodigoPreventivo'=> '022'],
            ['Codigo' => '009', 'CodigoPreventivo'=> '024'],

            ['Codigo' => '010', 'CodigoPreventivo'=> '018'],
            ['Codigo' => '010', 'CodigoPreventivo'=> '022'],
            ['Codigo' => '010', 'CodigoPreventivo'=> '024'],

        ];
    }
}
