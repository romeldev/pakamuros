<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCatalogoDiagnosticosView extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("
            IF OBJECT_ID('CatalogoDiagnosticosV', 'V') IS NULL
            BEGIN
                EXEC ('CREATE VIEW CatalogoDiagnosticosV AS
                SELECT
                IdDiagnostico,
                Descripcion,
                ltrim(rtrim(CodigoCIE10)) as Codigo,
                CodigoSis,
                ltrim(rtrim(codigoCIEsinPto)) as CodigoSinPto
                FROM SIGH..Diagnosticos')
            END            
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("
            IF OBJECT_ID('CatalogoDiagnosticosV', 'V') IS NOT NULL
            BEGIN
                DROP VIEW CatalogoDiagnosticosV;
            END
        ");
    }
}
