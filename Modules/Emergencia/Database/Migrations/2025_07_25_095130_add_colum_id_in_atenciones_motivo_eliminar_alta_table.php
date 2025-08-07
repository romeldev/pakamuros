<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddColumIdInAtencionesMotivoEliminarAltaTable extends Migration
{

    public function up()
    {
        Schema::connection('sigh')->table('AtencionesMotivoEliminarAlta', function (Blueprint $table) {

            $table->id('IdAtencionesMotivoEliminarAlta');
            $table->index('IdAtencion','IdAtencion_idx');

        });
    }

    public function down()
    {   
        DB::connection('sigh')->statement("
            DECLARE @pk NVARCHAR(200);
            SELECT @pk = kc.name
            FROM sys.key_constraints kc
            JOIN sys.tables t ON kc.parent_object_id = t.object_id
            WHERE kc.type = 'PK' AND t.name = 'AtencionesMotivoEliminarAlta';

            IF @pk IS NOT NULL
            EXEC('ALTER TABLE AtencionesMotivoEliminarAlta DROP CONSTRAINT ' + @pk);
        ");

        Schema::connection('sigh')->table('AtencionesMotivoEliminarAlta', function (Blueprint $table) {

            //$table->dropPrimary('PK_IdAtencionesMotivoEliminarAlta');
            $table->dropColumn('IdAtencionesMotivoEliminarAlta');
            $table->dropIndex('IdAtencion_idx');

        });
    }
}
