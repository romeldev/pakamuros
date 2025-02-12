<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddColumIdCondicionHisInTiposCondicionTrabajo extends Migration
{

    public function up()
    {
        /*Schema::connection('sigh')->table('TiposCondicionTrabajo', function (Blueprint $table) {
            $table->unsignedInteger('IdCondicionHis')->nullable();
        });*/

        if (Schema::connection('sigh')->hasTable('TiposCondicionTrabajo')) {
            if (!Schema::connection('sigh')->hasColumn('TiposCondicionTrabajo', 'IdCondicionHis')) {
                Schema::connection('sigh')->table('TiposCondicionTrabajo', function (Blueprint $table) {
                    $table->unsignedInteger('IdCondicionHis')->nullable();
                });
            }
        }        

        DB::connection('sigh')->table('TiposCondicionTrabajo')->where('Descripcion','Nombrados')->update(['IdCondicionHis'=>1]);
        DB::connection('sigh')->table('TiposCondicionTrabajo')->where('Descripcion','Contratado')->update(['IdCondicionHis'=>2]);
        DB::connection('sigh')->table('TiposCondicionTrabajo')->where('Descripcion','Serumistas rentados')->update(['IdCondicionHis'=>3]);
        DB::connection('sigh')->table('TiposCondicionTrabajo')->where('Descripcion','Serumistas equivalente')->update(['IdCondicionHis'=>3]);
        DB::connection('sigh')->table('TiposCondicionTrabajo')->where('Descripcion','Residentes')->update(['IdCondicionHis'=>4]);
        DB::connection('sigh')->table('TiposCondicionTrabajo')->where('Descripcion','Internos')->update(['IdCondicionHis'=>5]);
        DB::connection('sigh')->table('TiposCondicionTrabajo')->where('Descripcion','Alumnos')->update(['IdCondicionHis'=>6]);
        DB::connection('sigh')->table('TiposCondicionTrabajo')->where('Descripcion','Agente comunitario')->update(['IdCondicionHis'=>7]);
        DB::connection('sigh')->table('TiposCondicionTrabajo')->where('Descripcion','Otros (especifique)')->update(['IdCondicionHis'=>8]);
        DB::connection('sigh')->table('TiposCondicionTrabajo')->where('Descripcion','Destacado')->update(['IdCondicionHis'=>9]);
        DB::connection('sigh')->table('TiposCondicionTrabajo')->where('Descripcion','Locación de servicios')->update(['IdCondicionHis'=>8]);

        DB::connection('sigh')->table('TiposCondicionTrabajo')->insert(['Descripcion'=>'Otra entidad','Estado'=>'1', 'IdCondicionHis'=>10]);
    }

    public function down()
    {
        Schema::connection('sigh')->table('TiposCondicionTrabajo', function (Blueprint $table) {
            $table->dropColumn('IdCondicionHis');
        });
        DB::connection('sigh')->table('TiposCondicionTrabajo')->where('Descripcion','Otra entidad')->delete();
    }
}
