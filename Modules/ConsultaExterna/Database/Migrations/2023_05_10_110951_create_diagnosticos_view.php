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

        $viewExists = DB::connection('sigh')->selectOne("SELECT COUNT(*) as view_count FROM sys.views WHERE object_id = OBJECT_ID(N'dbo.DiagnosticosView')");

        if ($viewExists->view_count == 0) {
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
