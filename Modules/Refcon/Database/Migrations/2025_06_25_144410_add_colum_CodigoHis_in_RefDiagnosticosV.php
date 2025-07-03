<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;


class AddColumCodigoHisInRefDiagnosticosV extends Migration
{

    public function up()
    {
        DB::statement('ALTER VIEW RefDiagnosticosV AS
            SELECT
                IdDiagnostico,
                Descripcion,
                ltrim(rtrim(CodigoCIE10)) as Codigo,
                CodigoSis,
                ltrim(rtrim(codigoCIEsinPto)) as CodigoSinPto,
                ltrim(rtrim(CodigoHis)) as CodigoHis
                
            FROM
                SIGH..Diagnosticos'
            );
    }


    public function down()
    {
         DB::statement('ALTER VIEW RefDiagnosticosV AS
            SELECT
                IdDiagnostico,
                Descripcion,
                ltrim(rtrim(CodigoCIE10)) as Codigo,
                CodigoSis,
                ltrim(rtrim(codigoCIEsinPto)) as CodigoSinPto
                
            FROM
                SIGH..Diagnosticos'
            );
    }
}
