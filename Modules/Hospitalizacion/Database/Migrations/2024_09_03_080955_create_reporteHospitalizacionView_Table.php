<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;


class CreateReporteHospitalizacionViewTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::connection('sigh')->statement("CREATE VIEW ReporteHospitalizacionView AS
        SELECT 
            RIGHT(REPLICATE('0', 10) + CAST((SELECT TOP 1 Codigo FROM Establecimientos WHERE Codigo = '04210') AS VARCHAR(10)), 10) AS RENIPRESS,
            RIGHT(REPLICATE('0', 6) + CAST((SELECT TOP 1 IdDistrito FROM Establecimientos WHERE Codigo = '04210') AS VARCHAR(6)), 6) AS E_UBIG,
            (SELECT TOP 1 SUBSTRING(RIGHT(REPLICATE('0', 6) + CAST(IdDistrito AS VARCHAR(6)), 6), 1, 2)
            FROM Establecimientos  
            WHERE Codigo = '04210') AS E_CDPTO,
            (SELECT TOP 1 SUBSTRING(RIGHT(REPLICATE('0', 6) + CAST(IdDistrito AS VARCHAR(6)), 6), 3, 2)
            FROM Establecimientos  
            WHERE Codigo = '04210') AS E_CPROV,
            (SELECT TOP 1 SUBSTRING(RIGHT(REPLICATE('0', 6) + CAST(IdDistrito AS VARCHAR(6)), 6), 5, 2)
            FROM Establecimientos 
            WHERE Codigo = '04210') AS E_CDIST,
            (SELECT TOP 1 concat(replicate('0',2-len(CódigoDisa)),CódigoDisa)
                            FROM      Establecimientos
                            WHERE   Codigo = '04210') AS COD_DISA,
            (SELECT TOP 1  concat(replicate('0',2-len(CodigoRed)),CodigoRed)   
                            FROM      Establecimientos
                            WHERE   Codigo = '04210') AS COD_RED,
            (SELECT TOP 1 concat(replicate('0',2-len(CodigoMicrorred)),CodigoMicrorred)  
                            FROM      Establecimientos
                            WHERE   Codigo = '04210') AS COD_MRED,
            COALESCE(pc.NroHistoriaClinica, '') AS NUMHC,
            CONCAT(COALESCE(pc.PrimerNombre COLLATE SQL_Latin1_General_CP1_CI_AS, ''),
            ' ',
            COALESCE(pc.SegundoNombre COLLATE SQL_Latin1_General_CP1_CI_AS, ''),
            ' ',
            COALESCE(pc.TercerNombre COLLATE SQL_Latin1_General_CP1_CI_AS, '')
            ) AS NOMB,
            CONCAT(COALESCE(pc.ApellidoPaterno COLLATE SQL_Latin1_General_CP1_CI_AS, ''),
            ' ',
            COALESCE(pc.ApellidoMaterno COLLATE SQL_Latin1_General_CP1_CI_AS, '')
            ) AS APELL,
            CONCAT(COALESCE(pc.IdDocIdentidad,'' ),
            COALESCE(pc.NroDocumento, '' )  
            ) AS DOC_IDEN, 
            CASE 
                WHEN pc.IdEtnia = 80 THEN '58'
                ELSE ''
            END AS  ETNIA, 
            pc.IdTipoSexo as SEXO,
            CASE 
                WHEN DATEDIFF(HOUR, pc.FechaNacimiento, GETDATE()) < 24 THEN DATEDIFF(HOUR, pc.FechaNacimiento, GETDATE()) -- Edad en horas
                WHEN DATEDIFF(DAY, pc.FechaNacimiento, GETDATE()) < 30 THEN DATEDIFF(DAY, pc.FechaNacimiento, GETDATE()) -- Edad en días
                WHEN DATEDIFF(MONTH, pc.FechaNacimiento, GETDATE()) < 12 THEN DATEDIFF(MONTH, pc.FechaNacimiento, GETDATE()) % 12 -- Edad en meses
                ELSE DATEDIFF(YEAR, pc.FechaNacimiento, GETDATE()) -- Edad en años
            END AS EDAD,
            CASE 
                WHEN DATEDIFF(HOUR, pc.FechaNacimiento, GETDATE()) < 24 THEN '4' -- Horas
                WHEN DATEDIFF(DAY, pc.FechaNacimiento, GETDATE()) < 30 THEN '3' -- Días
                WHEN DATEDIFF(MONTH, pc.FechaNacimiento, GETDATE()) < 12 THEN '2' -- Meses
                ELSE '1' -- Años
            END AS TIPOEDAD,
                CASE WHEN pc.IdDistritoDomicilio IS NULL THEN '' 
                WHEN pc.IdDistritoDomicilio = 0 THEN '' 
                ELSE RIGHT(REPLICATE('0', 6) + 
                CAST(pc.IdDistritoDomicilio AS VARCHAR(6)), 6) END AS UBIGEO, 
                SUBSTRING(RIGHT(REPLICATE('0', 6) + CAST(pc.IdDistritoDomicilio AS VARCHAR(6)), 6), 1, 2)
            AS CDPTO,

            SUBSTRING(RIGHT(REPLICATE('0', 6) + CAST(pc.IdDistritoDomicilio AS VARCHAR(6)), 6), 3, 2)
            AS CPROV,
            SUBSTRING(RIGHT(REPLICATE('0', 6) + CAST(pc.IdDistritoDomicilio AS VARCHAR(6)), 6), 5, 2)
            AS CDIST,
            ISNULL(FORMAT(CAST(a.FechaIngreso AS DATE), 'MM/dd/yyyy'), '') AS FECING,
            ISNULL(format(cast(a.FechaEgreso as date),'MM/dd/yyyy'),'')    as FECEGR,
            CASE 
                WHEN a.FechaIngreso IS NULL THEN ''
                WHEN COALESCE(a.FechaIngreso, GETDATE()) IS NULL THEN ''
                ELSE CAST(DATEDIFF(DAY, a.FechaIngreso, COALESCE(a.FechaEgreso, GETDATE())) + 1 AS VARCHAR(255))
            END AS TOTALEST,
        -- serv.codigoServicioSuSalud AS UPS,
            --sc.CodigoSuSalud,
                        
        CASE 
                WHEN serv.IdServicio = 218 THEN '240100'
                WHEN serv.IdServicio  = 219 THEN '241400'
                WHEN serv.IdServicio  = 361 THEN '241400'
                WHEN serv.IdServicio  = 363 THEN '241400'
                WHEN serv.IdServicio  = 357 THEN '241800'
                WHEN serv.IdServicio  = 213 THEN '242500'
                WHEN serv.IdServicio  = 290 THEN '243200'
                WHEN serv.IdServicio  = 365 THEN '250103'
                WHEN serv.IdServicio  = 366 THEN '250103'
                WHEN serv.IdServicio  = 358 THEN '250103'
                WHEN serv.IdServicio  = 364 then '250105'
                WHEN serv.IdServicio  = 213 then '250108'
                WHEN serv.IdServicio  = 358 then '250200'
                WHEN serv.IdServicio  = 6 then '240100'
                WHEN serv.IdServicio = 7 then '240100'
                WHEN serv.IdServicio  = 55 then '240100'
                WHEN serv.IdServicio  = 56 then '240100'
                WHEN serv.IdServicio  = 235 then '240100'
                WHEN serv.IdServicio  = 343 then '240100'
                --WHEN tablados.codigo_H = 219 then '241400'
                WHEN serv.IdServicio  = 11 then '241400'
                WHEN serv.IdServicio  = 12 then '241400'
                --ELSE tablados.codigoServicioSuSalud_H
            ELSE ''
        END AS UPS,
            CASE 
            WHEN a.IdTipoAlta = 1 THEN '1'
            WHEN a.IdTipoAlta = 2 THEN '2'
            WHEN a.IdTipoAlta = 4 OR a.IdTipoAlta = 5 OR a.IdTipoAlta = 6 THEN '3'
            WHEN a.IdTipoAlta = 3 THEN '4'
        -- WHEN at.IdTipoAlta = 5 THEN '5'
        --  WHEN at.IdTipoAlta = 6 THEN '3'
            WHEN a.IdTipoAlta = 7 THEN '5'
            ELSE ''
            END AS  CONDICION,
            concat(replicate('0',2-len(hf.IdCodigoFinancHis)),hf.IdCodigoFinancHis) AS FINANCIA,
            Diag.CODDIAG1,
            Diag.CODDIAG2,
            Diag.CODDIAG3,
            Diag.CODDIAG4,
            '' AS CEMORB1,
            '' AS CEMORB2,
            '' AS CODCPT1,
            '' AS CODCPT2,
            '' AS CODCPT3,
            '' AS CODCPT4,
            '' AS ESTADIO,
            '' AS VALOR_T,
            '' AS VALOR_N,
            '' AS VALOR_M,
            '' AS TRATAMIENTO,
            '' AS PROF_PARTO,
            ISNULL(FORMAT(CAST(AN.FechaNacimiento AS DATE), 'MM/dd/yyyy'), '') AS FECPARTO,
            COALESCE(
            CASE 
                WHEN AN.IdCondicionRn = 1 THEN '1'
            WHEN AN.IdCondicionRn = 2 THEN '0'
        END, '') AS RNVIVO,

            COALESCE(
        CASE 
            WHEN AN.IdCondicionRn = 1 THEN '0'
            WHEN AN.IdCondicionRn = 2 THEN '1'
        END, '') AS RNMUERTO,
            CONCAT(
            LTRIM(RTRIM(COALESCE(empmed.idTipoDocumento, ''))),
            LTRIM(RTRIM(COALESCE(empmed.NroDocumento COLLATE SQL_Latin1_General_CP1_CI_AS, ''))),
            LTRIM(RTRIM(COALESCE(med.idColegioHIS COLLATE SQL_Latin1_General_CP1_CI_AS, '')))
            ) AS CODPSAL,
            ISNULL(FORMAT(CAST(a.FechaEgreso AS DATE), 'MM/dd/yyyy'), '') AS FECHAREG,
            1 as ESTADO

        FROM 
        PACIENTES pc 
        INNER JOIN ATENCIONES a on a.IdPaciente=pc.IdPaciente
        LEFT JOIN Servicios serv on serv.IdServicio=a.IdServicioEgreso 
        LEFT JOIN HIS_Financiador hf on hf.IdFuenteFinanciamiento=a.idFuenteFinanciamiento
        LEFT JOIN AtencionesNacimientos AN ON a.IdAtencion= AN.IdAtencion
        LEFT JOIN Medicos med ON med.IdMedico = a.IdMedicoEgreso
        LEFT JOIN Empleados empmed ON empmed.IdEmpleado = med.IdEmpleado
        LEFT JOIN Especialidades e ON e.IdEspecialidad= serv.IdEspecialidad
        LEFT JOIN ServicioCatalogo sc ON sc.IdServicioCatalogo= e.IdServicioCatalogo

        OUTER APPLY (
                SELECT
                    COALESCE(NULLIF(MAX(CASE WHEN DiagIndex = 1 THEN codigoCIEsinPto ELSE NULL END), ''), '') AS CODDIAG1,
                    COALESCE(NULLIF(MAX(CASE WHEN DiagIndex = 2 THEN codigoCIEsinPto ELSE NULL END), ''), '') AS CODDIAG2,
                    COALESCE(NULLIF(MAX(CASE WHEN DiagIndex = 3 THEN codigoCIEsinPto ELSE NULL END), ''), '') AS CODDIAG3,
                    COALESCE(NULLIF(MAX(CASE WHEN DiagIndex = 4 THEN codigoCIEsinPto ELSE NULL END), ''), '') AS CODDIAG4
                FROM (
                SELECT d.codigoCIEsinPto,  ROW_NUMBER() OVER (ORDER BY d.codigoCIEsinPto) AS DiagIndex
                    FROM 
                    AtencionesDiagnosticos ad 
                    INNER JOIN Diagnosticos d ON d.IdDiagnostico = ad.IdDiagnostico
                    WHERE IdAtencion = a.IdAtencion AND idOrdenDx IN (1, 2) AND idClasificacionDx = 3 AND IdSubclasificacionDx= 522
                ) AS SubQuery
            ) Diag
        WHERE a.IdTipoServicio=3 AND a.FechaEgreso IS NOT NULL --AND a.FechaEgreso BETWEEN '20240801' AND '20240831'
        AND a.idEstadoAtencion <> 0
           
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::connection('sigh')->statement("DROP VIEW ReporteHospitalizacionView");
    }
}
