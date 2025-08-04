<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeColumNullableAndUniqueInTipoRecetaAtencionTable extends Migration
{

    public function up()
    {
        Schema::connection('sigh')->table('TipoRecetaAtencion', function (Blueprint $table) {
            $table->string('Codigo',5)->nullable(false)->change()->unique('codigo_unique');
        });
    }


    public function down()
    {
        Schema::connection('sigh')->table('TipoRecetaAtencion', function (Blueprint $table) {
            $table->dropUnique('codigo_unique');
            $table->string('Codigo',5)->nullable()->change();
        });
    }
}
