<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDiagnosticosView extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::connection('sigh')->statement("CREATE VIEW DiagnosticosView AS
            SELECT  
            IdDiagnostico,
            CodigoCIE2004,
            Descripcion,
            IdCapitulo,
            IdGrupo,
            IdCategoria,
            CodigoExportacion,
            CodigoCIE9,
            CodigoCIE10,
            Gestacion,
            Morbilidad,
            Intrahospitalario,
            Restriccion,
            EdadMaxDias,
            EdadMinDias,
            IdTipoSexo,
            ClaseDxHIS,
            DescripcionMINSA,
            RTRIM(codigoCIEsinPto) AS codigoCIEsinPto,
            FechaInicioVigencia,
            EsActivo
            FROM Diagnosticos
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::connection('sigh')->statement("DROP VIEW DiagnosticosView");
    }
}
