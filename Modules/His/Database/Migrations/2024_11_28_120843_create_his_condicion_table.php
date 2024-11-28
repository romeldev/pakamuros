<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateHisCondicionTable extends Migration
{

    public function up()
    {
        Schema::create('HisCondiciones', function (Blueprint $table) {
            $table->unsignedInteger('IdCondicion')->primary();
            $table->string('Descripcion');
            $table->string('Estado',1);
        });

        DB::table('HisCondiciones')->insert([
            ['IdCondicion'=>1,'Descripcion'=>'NOMBRADO','Estado'=>'1'],
            ['IdCondicion'=>2,'Descripcion'=>'CONTRATADO','Estado'=>'1'],
            ['IdCondicion'=>3,'Descripcion'=>'SERUM','Estado'=>'1'],
            ['IdCondicion'=>4,'Descripcion'=>'RESIDENTE','Estado'=>'1'],
            ['IdCondicion'=>5,'Descripcion'=>'INTERNO','Estado'=>'1'],
            ['IdCondicion'=>6,'Descripcion'=>'ALUMNO','Estado'=>'1'],
            ['IdCondicion'=>7,'Descripcion'=>'AGENTE COMUNITARIO','Estado'=>'1'],
            ['IdCondicion'=>8,'Descripcion'=>'OTROS','Estado'=>'1'],
            ['IdCondicion'=>9,'Descripcion'=>'DESTACADO','Estado'=>'1'],
            ['IdCondicion'=>10,'Descripcion'=>'OTRA ENTIDAD','Estado'=>'1'],

        ]);
    }


    public function down()
    {
        Schema::dropIfExists('HisCondiciones');
    }
}
