<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIdGrupoFileToAtencionFilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('atencion_files', function (Blueprint $table) {
            $table->foreignId('IdGrupoFile')->nullable()->constrained('GruposFiles', 'id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('atencion_files', function (Blueprint $table) {
            $table->dropColumn('IdGrupoFile');
        });
    }
}
