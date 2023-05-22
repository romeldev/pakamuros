<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class ProcedureHgjPreviosResultados extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::connection('sqlsrv')->statement("
        CREATE PROCEDURE hgj_previously_result_in_prueba( @IdPrueba NVARCHAR(15),@P_Clave NVARCHAR(15),@P_limit NVARCHAR(2))
        AS
        BEGIN
        SET dateformat dmy;
        DECLARE @select_query AS NVARCHAR(MAX) ='',
                @P_IdPaciente VARCHAR(MAX),
                @P_ClaveExamen VARCHAR(MAX),
        		@P_ApellNom NVARCHAR(MAX),
        		@P_dni NVARCHAR(MAX),
        		@P_fecha DATE,
        		@P_time TIME,
        		@condition NVARCHAR(MAX);

        ;WITH paciente AS(
                          SELECT p.Descripcion,p.EsPlantilla, p.Resultado, p.IdExamen, p.clave_p, E.clave_e, ol.IdPaciente, ol.NroDocumento, ol.ApellidosNombres,
        				         ol.FechaCreacion
                          FROM Pruebas AS p
                          INNER JOIN Examenes AS e ON p.IdExamen = e.IdExamen
                          INNER JOIN OrdenesLaboratorio AS ol ON e.IdOrdenLaboratorio = ol.IdOrdenLaboratorio
        				  WHERE p.IdPrueba = @IdPrueba
        )

        SELECT TOP 1 @P_IdPaciente = IdPaciente,@P_dni = NroDocumento, @P_ApellNom = ApellidosNombres, @P_ClaveExamen = clave_e,
                     @P_fecha = CAST(FechaCreacion AS DATE), @P_time = CAST(FechaCreacion AS time)
        FROM paciente;

        SET @condition  = CASE WHEN @P_IdPaciente = '0'
        		               THEN CASE WHEN LEN(@P_dni) < 8 THEN ' AND ol.ApellidosNombres LIKE '''+@P_ApellNom+''''
        								 ELSE ' AND ol.NroDocumento LIKE '''+@P_dni+'''' END
        					   ELSE ' AND ol.IdPaciente = '''+@P_IdPaciente+'''' END;

        SET @select_query = 'SELECT TOP '+ @P_limit +' p.IdPrueba, p.Descripcion,p.EsPlantilla, p.Resultado, p.IdExamen, p.clave_p,e.clave_e, ol.IdPaciente,
                             ol.NroDocumento, ol.ApellidosNombres, ol.FechaCreacion,'''+ CAST(@P_fecha AS NVARCHAR(MAX))+''' AS fecha,'''+ CAST(@P_time AS NVARCHAR(8))+''' AS time
                             FROM Pruebas AS p
                             INNER JOIN Examenes AS e ON p.IdExamen = e.IdExamen
                             INNER JOIN OrdenesLaboratorio AS ol ON e.IdOrdenLaboratorio = ol.IdOrdenLaboratorio
        					 WHERE e.clave_e IS NOT NULL AND p.clave_p = ' + @P_Clave +' AND e.clave_e = ' + @P_ClaveExamen + ' AND p.IdPrueba != '+ @IdPrueba + @condition +
        					 ' ORDER BY p.IdPrueba DESC'

        EXECUTE(@select_query)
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
        DB::statement("DROP PROCEDURE hgj_previously_result_in_prueba");
    }
}
