<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ChangeGeneraNuevoIngreso extends Migration
{
    public function up()
{
    // Obtener y eliminar la restricción DEFAULT asociada
    DB::statement("
        DECLARE @ConstraintName NVARCHAR(MAX);
        SELECT @ConstraintName = d.name
        FROM sys.default_constraints d
        JOIN sys.columns c ON d.parent_object_id = c.object_id AND d.parent_column_id = c.column_id
        WHERE c.name = 'GeneraNuevoIngreso' AND c.object_id = OBJECT_ID('evoluciones');
        IF @ConstraintName IS NOT NULL
            EXEC('ALTER TABLE evoluciones DROP CONSTRAINT ' + @ConstraintName);
    ");

    Schema::table('evoluciones', function (Blueprint $table) {
        $table->renameColumn('GeneraNuevoIngreso', 'GeneraEnfermedadActual');
    });

    Schema::table('evoluciones', function (Blueprint $table) {
        $table->boolean('GeneraEnfermedadActual')->default(false)->change();
    });
}

public function down()
{
    // Obtener y eliminar la restricción DEFAULT asociada
    DB::statement("
        DECLARE @ConstraintName NVARCHAR(MAX);
        SELECT @ConstraintName = d.name
        FROM sys.default_constraints d
        JOIN sys.columns c ON d.parent_object_id = c.object_id AND d.parent_column_id = c.column_id
        WHERE c.name = 'GeneraEnfermedadActual' AND c.object_id = OBJECT_ID('evoluciones');
        IF @ConstraintName IS NOT NULL
            EXEC('ALTER TABLE evoluciones DROP CONSTRAINT ' + @ConstraintName);
    ");

    Schema::table('evoluciones', function (Blueprint $table) {
        $table->renameColumn('GeneraEnfermedadActual', 'GeneraNuevoIngreso');
    });

    Schema::table('evoluciones', function (Blueprint $table) {
        $table->boolean('GeneraNuevoIngreso')->default(false)->change();
    });
}
}
