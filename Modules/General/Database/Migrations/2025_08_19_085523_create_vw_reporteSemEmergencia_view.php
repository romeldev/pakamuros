<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateVwReporteSemEmergenciaView extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::connection('sigh')->statement("CREATE VIEW ReporteSemEmergenciaView AS
    select
        RIGHT(REPLICATE('0', 10) + CAST ((SELECT TOP 1 Codigo FROM Establecimientos WHERE   Codigo = '04210') AS VARCHAR(10)), 10) AS RENIPRESS,
        RIGHT(REPLICATE('0', 10) + CAST ((SELECT TOP 1 IdDistrito FROM Establecimientos WHERE   Codigo = '04210') AS VARCHAR(6)), 6) AS E_UBIG,
        (SELECT TOP 1 concat(replicate('0',2-len(CódigoDisa)),CódigoDisa) FROM Establecimientos WHERE   Codigo = '04210') AS COD_DISA,
        (SELECT TOP 1  concat(replicate('0',2-len(CodigoRed)),CodigoRed) FROM Establecimientos WHERE   Codigo = '04210') AS COD_RED,
        (SELECT TOP 1 concat(replicate('0',2-len(CodigoMicrorred)),CodigoMicrorred) FROM Establecimientos WHERE   Codigo = '04210') AS COD_MRED,
        format(cast(A.FechaIngreso AS date), 'MM/dd/yyyy') AS FECATE, 
        cast(A.HoraIngreso AS varchar) AS HORATE, 
        COALESCE (pc.NroHistoriaClinica, '') AS NUMHC, 
        CONCAT(COALESCE (pc.IdDocIdentidad, ''), COALESCE (pc.NroDocumento, '')) AS DOC_IDEN,  
        CASE 
                WHEN pc.IdEtnia = 80 THEN '58'
                ELSE ''
        END AS  ETNIA, 
        concat(replicate('0',2-len(hf.IdCodigoFinancHis)),hf.IdCodigoFinancHis) AS FINANCIA,
        pc.IdTipoSexo AS SEXO, 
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
                ELSE '1'
        END AS TIPOEDAD,
        CONCAT(COALESCE (pc.PrimerNombre COLLATE SQL_Latin1_General_CP1_CI_AS, ''), ' ', COALESCE (pc.SegundoNombre COLLATE SQL_Latin1_General_CP1_CI_AS, ''), ' ', 
        COALESCE (pc.TercerNombre COLLATE SQL_Latin1_General_CP1_CI_AS, '')) AS NOMB, 
        CONCAT(COALESCE (pc.ApellidoPaterno COLLATE SQL_Latin1_General_CP1_CI_AS, ''), ' ', 
        COALESCE (pc.ApellidoMaterno COLLATE SQL_Latin1_General_CP1_CI_AS, '')) AS APELL, 
        COALESCE (pc.DireccionDomicilio, '') AS DIRECC, 
        CASE 
            WHEN pc.IdDistritoDomicilio IS NULL 
            THEN ''
            WHEN pc.IdDistritoDomicilio = 0 THEN '' ELSE RIGHT(REPLICATE('0', 6) + CAST(pc.IdDistritoDomicilio AS VARCHAR(6)), 6) END AS UBIG_RESHA, 
        CASE 
            WHEN pc.IdDistritoProcedencia IS NULL 
            THEN '' WHEN pc.IdDistritoProcedencia = 0 THEN '' ELSE RIGHT(REPLICATE('0', 6) + CAST(pc.IdDistritoProcedencia AS VARCHAR(6)), 6) END AS UBIG_PROCE, 
        COALESCE (DA.NombreAcompaniante, '') AS ACOMPANA, 
        '000000000' AS ADOC_IDEN,
        CASE 
                WHEN EC.Descripcion = 'Agresión' THEN '04'
                WHEN EC.Descripcion = 'Accidente de tránsito peatón' THEN '03'
                WHEN EC.Descripcion = 'Accidente de tránsito ocupante' THEN '03'
                WHEN EC.Descripcion = 'Auto Agresión' THEN '05'
                WHEN EC.Descripcion = 'Accidenite Laboral' THEN '01'
                WHEN EC.Descripcion = 'Agresión Animal' THEN '04'
                WHEN EC.Descripcion = 'Accidente recreacional' THEN '07'
                WHEN EC.Descripcion = 'Caidas' THEN '07'
                WHEN EC.Descripcion = 'Accidenite domiciliario' THEN '02'
                WHEN EC.Descripcion = 'Envenenamiento' THEN '08'
                WHEN EC.Descripcion = 'Enfermedad Súbita' THEN '10'
                WHEN EC.Descripcion = 'Enfermedad Común' THEN '11'
                ELSE '07'
        END AS MOTATEN,
        CASE WHEN pc.IdDistritoProcedencia IS NULL 
                THEN '' 
                WHEN pc.IdDistritoProcedencia = 0 THEN '' 
                ELSE RIGHT(REPLICATE('0', 6) + CAST(pc.IdDistritoProcedencia AS VARCHAR(6)), 6) 
        END AS SITOCURREN,
        CASE
                WHEN S.codigoServicioSuSalud  IS NULL THEN '230102'
                WHEN S.codigoServicioSuSalud = '230000' THEN '230101'
                WHEN S.IdServicio = '105' THEN '230106'
                WHEN S.IdServicio = '130' THEN '230101'
                WHEN S.IdServicio = '131' THEN '230102'
                WHEN S.IdServicio = '132' THEN '230103'
                WHEN S.IdServicio = '133' THEN '230103'
                WHEN S.IdServicio = '134' THEN '230103'
                WHEN S.IdServicio = '135' THEN '230101'
                WHEN S.IdServicio = '136' THEN '230103'
                WHEN S.IdServicio = '1358' THEN '230103'
                WHEN S.IdServicio = '137' THEN '230106'
                WHEN S.IdServicio = '299' THEN '230106'
                ELSE S.codigoServicioSuSalud
        END AS UPS,
        Diag.CODDIAG1, 
        ISNULL(sd1.codigo, '') AS TIPDIAG1, 
        Diag.CODDIAG2, 
        ISNULL(sd2.codigo, '') AS TIPDIAG2, 
        Diag.CODDIAG3, 
        ISNULL(sd3.codigo, '') AS TIPDIAG3, 
        Diag.CODDIAG4, 
        ISNULL(sd4.codigo, '') AS TIPDIAG4, 
            '' AS CODCPT1, 
            '' AS CODCPT2, 
            '' AS CODCPT3, 
            '' AS CODCPT4, 
        CASE 
                WHEN A.IdTipoAlta = 1 THEN '1'
                WHEN A.IdTipoAlta = 2 THEN '2'
                WHEN A.IdTipoAlta = 4 OR A.IdTipoAlta = 5 OR A.IdTipoAlta = 6 THEN '3'
                WHEN A.IdTipoAlta = 3 THEN '4'
                WHEN A.IdTipoAlta = 7 THEN '5'
                ELSE ''
        END AS  CONDICION,
        ISNULL(format(cast(A.FechaEgreso AS date), 'MM/dd/yyyy'), '') AS FECEGR, 
        CAST(COALESCE (A.HoraEgreso, '') AS varchar) AS HOREGR,
        CASE 
                WHEN TDA.IdDestinoAtencion = 20 THEN '01'
                WHEN TDA.IdDestinoAtencion = 21 THEN '02'
                WHEN TDA.IdDestinoAtencion = 24 THEN '03'
                --WHEN TDA.IdDestinoAtencion = 26 THEN '04'
                WHEN TDA.IdDestinoAtencion = 26 THEN '04'
                WHEN TDA.IdDestinoAtencion = 25 THEN '05'
                ELSE ''
        END AS  DESTINO, 
        CASE
                WHEN TDA.IdDestinoAtencion =21 THEN '0000004210'
                WHEN TDA.IdDestinoAtencion =24 THEN '0000004210'
                ELSE ''
        END AS DES_EESS,
        CASE
                WHEN TDA.IdDestinoAtencion IN (21,24) THEN 
                        
        CASE 
                WHEN tablados.codigo_H = 218 THEN '240100'
                WHEN tablados.codigo_H = 219 THEN '241400'
                WHEN tablados.codigo_H = 361 THEN '241400'
                WHEN tablados.codigo_H = 363 THEN '241400'
                WHEN tablados.codigo_H = 357 THEN '241800'
                WHEN tablados.codigo_H = 213 THEN '242500'
                WHEN tablados.codigo_H = 290 THEN '243200'
                WHEN tablados.codigo_H = 365 THEN '250103'
                WHEN tablados.codigo_H = 366 THEN '250103'
                WHEN tablados.codigo_H = 358 THEN '250103'
                WHEN tablados.codigo_H = 364 then '250105'
                WHEN tablados.codigo_H = 213 then '250108'
                WHEN tablados.codigo_H = 358 then '250200'
                WHEN tablados.codigo_H = 6 then '240100'
                WHEN tablados.codigo_H = 7 then '240100'
                WHEN tablados.codigo_H = 55 then '240100'
                WHEN tablados.codigo_H = 56 then '240100'
                WHEN tablados.codigo_H = 235 then '240100'
                WHEN tablados.codigo_H = 343 then '240100'
                --WHEN tablados.codigo_H = 219 then '241400'
                WHEN tablados.codigo_H = 11 then '241400'
                WHEN tablados.codigo_H = 12 then '241400'
                --ELSE tablados.codigoServicioSuSalud_H
            ELSE ''
            END
            ELSE ''
        END AS DES_UPS,
        CONCAT(LTRIM(RTRIM(COALESCE (empmed.idTipoDocumento, ''))), 
        LTRIM(RTRIM(COALESCE (empmed.NroDocumento COLLATE SQL_Latin1_General_CP1_CI_AS, ''))), 
        LTRIM(RTRIM(COALESCE (med.idColegioHIS COLLATE SQL_Latin1_General_CP1_CI_AS, '')))) AS CODPSAL, 
        S.EsObservacionEmergencia AS OBSERV,
        CASE 
            WHEN s.EsObservacionEmergencia = 1 
            THEN ISNULL(FORMAT(CAST(eh.FechaOcupacion AS DATE), 'MM/dd/yyyy'), '') 
            ELSE '' 
        END AS OFECING,
        CASE 
            WHEN s.EsObservacionEmergencia = 1 
            THEN COALESCE(eh.HoraOcupacion, '') 
            ELSE '' 
        END AS OHORING,
            CASE 
                WHEN s.EsObservacionEmergencia = 1 
                THEN ISNULL(FORMAT(CAST(eh.FechaDesocupacion AS DATE), 'MM/dd/yyyy'), '') 
                ELSE '' 
            END AS OFECEGR,
            CASE 
                WHEN s.EsObservacionEmergencia = 1
                THEN COALESCE(eh.HoraDesocupacion, '') 
                ELSE '' 
            END AS OHOREGR,
        -- ISNULL(FORMAT(CAST(eh.FechaOcupacion AS DATE), 'MM/dd/yyyy'), '') AS OFECING, 
        --COALESCE (eh.HoraOcupacion, '') AS OHORING, 
        --ISNULL(FORMAT(CAST(eh.FechaDesocupacion AS DATE), 'MM/dd/yyyy'), '') AS OFECEGR, 
        --COALESCE (eh.HoraDesocupacion, '') AS OHOREGR,
        CASE
        WHEN s.EsObservacionEmergencia = 1 THEN 
        CASE 
                WHEN eh.FechaOcupacion IS NULL THEN ''
                WHEN COALESCE(eh.FechaOcupacion, GETDATE()) IS NULL THEN ''
                ELSE CAST(DATEDIFF(DAY, eh.FechaOcupacion, COALESCE(eh.FechaDesocupacion, GETDATE())) + 1 AS VARCHAR(255))
                END
                ELSE '' 
                END AS TOTALEST,
        CASE
        WHEN s.EsObservacionEmergencia = 1 THEN 
        CASE 
                WHEN eh.IdCama IS NULL THEN '' 
                WHEN eh.IdCama = 0 THEN '' 
                ELSE CAST(eh.IdCama AS VARCHAR(255)) 
                END
                ELSE ''
                END AS OCAMA,
                CASE 
            WHEN s.EsObservacionEmergencia = 1 THEN 
                CONCAT(
                    LTRIM(RTRIM(COALESCE(CAST(empmedath.idTipoDocumento AS VARCHAR(255)), ''))),
                    LTRIM(RTRIM(COALESCE(CAST(empmedath.NroDocumento AS VARCHAR(255)) COLLATE SQL_Latin1_General_CP1_CI_AS, ''))),
                    LTRIM(RTRIM(COALESCE(CAST(medath.idColegioHIS AS VARCHAR(255)) COLLATE SQL_Latin1_General_CP1_CI_AS, '')))
                )
            ELSE ''
        END AS OCODPSAL,
        -- CONCAT(LTRIM(RTRIM(COALESCE (CAST(empmedath.idTipoDocumento AS VARCHAR(255)), ''))), 
        -- LTRIM(RTRIM(COALESCE (CAST(empmedath.NroDocumento AS VARCHAR(255)) 
        -- COLLATE SQL_Latin1_General_CP1_CI_AS, ''))), 
        --  LTRIM(RTRIM(COALESCE (CAST(medath.idColegioHIS AS VARCHAR(255)) COLLATE SQL_Latin1_General_CP1_CI_AS,
        --'')))) AS OCODPSAL,
        CASE
            WHEN s.EsObservacionEmergencia = 1 THEN Diagn.OCODDIAG1
            ELSE ''
        END AS OCODDIAG1,
        CASE
            WHEN s.EsObservacionEmergencia = 1 THEN Diagn.OCODDIAG2
            ELSE ''
        END AS OCODDIAG2,
        -- Diagn.OCODDIAG1, 
        -- Diagn.OCODDIAG2,
        ISNULL(FORMAT(CAST(A.FechaEgreso AS DATE), 'MM/dd/yyyy'), '') AS FECHAREG,
        1 AS ESTADO, 
        A.IdTipoGravedad AS PRIORIDAD, 
        CAST(4 AS INT) AS FORM_ING
        from
        Pacientes pc 
        INNER JOIN Atenciones A on A.IdPaciente = pc.IdPaciente
        INNER JOIN AtencionesEstanciaHospitalaria eh on A.IdAtencion=eh.IdAtencion
        and CAST(EH.FechaDesocupacion AS DATE) = CAST(A.FechaEgreso AS DATE)
        and eh.HoraDesocupacion=a.HoraEgreso
        INNER JOIN Servicios S on S.IdServicio= A.IdServicioEgreso
        --inner join Servicios serv on serv.IdServicio= eh.IdServicio
        LEFT JOIN AtencionesDatosAdicionales DA ON DA.idAtencion = A.IdAtencion 
        LEFT JOIN  AtencionesEmergencia AEMERG ON AEMERG.IdAtencion = A.IdAtencion /*INNER JOIN EmergenciaCausaExternaMorbilidad EE ON EE.IdCausaExternaMorbilidad = AEMERG.IdCausaExternaMorbilidad*/ 
        LEFT JOIN EmergenciaCausaExternaMorbilidad EC ON AEMERG.IdCausaExternaMorbilidad = EC.IdCausaExternaMorbilidad 
        LEFT JOIN TiposDestinoAtencion TDA ON TDA.IdDestinoAtencion = A.IdDestinoAtencion /*inner join   Servicios S ON S.IdTipoServicio=ts.IdTipoServicio*/ 
        LEFT JOIN Medicos med ON med.IdMedico = A.IdMedicoEgreso 
        LEFT JOIN  Medicos medath ON medath.IdMedico = eh.IdMedicoOrdena 
        LEFT JOIN Empleados empmed ON empmed.IdEmpleado = med.IdEmpleado 
        LEFT JOIN Empleados empmedath ON empmedath.IdEmpleado = medath.IdEmpleado 
        LEFT JOIN HIS_Financiador hf ON hf.IdFuenteFinanciamiento = A.idFuenteFinanciamiento

        OUTER APPLY (
            SELECT 
                COALESCE(MAX(CASE WHEN DiagIndex = 1 THEN codigoCIEsinPto ELSE '' END), '') AS CODDIAG1,
                COALESCE(MAX(CASE WHEN DiagIndex = 2 THEN codigoCIEsinPto ELSE '' END), '') AS CODDIAG2,
                COALESCE(MAX(CASE WHEN DiagIndex = 3 THEN codigoCIEsinPto ELSE '' END), '') AS CODDIAG3,
                COALESCE(MAX(CASE WHEN DiagIndex = 4 THEN codigoCIEsinPto ELSE '' END), '') AS CODDIAG4,
                MAX(CASE WHEN DiagIndex = 1 THEN IdSubclasificacionDx ELSE NULL END) AS SubclasificacionDx1,
                MAX(CASE WHEN DiagIndex = 2 THEN IdSubclasificacionDx ELSE NULL END) AS SubclasificacionDx2,
                MAX(CASE WHEN DiagIndex = 3 THEN IdSubclasificacionDx ELSE NULL END) AS SubclasificacionDx3,
                MAX(CASE WHEN DiagIndex = 4 THEN IdSubclasificacionDx ELSE NULL END) AS SubclasificacionDx4
            FROM (
                SELECT 
                    codigoCIEsinPto, 
                    IdSubclasificacionDx,
                    DENSE_RANK() OVER (ORDER BY codigoCIEsinPto) AS DiagIndex
                FROM (
                    SELECT DISTINCT 
                        d.codigoCIEsinPto, 
                        ad.IdSubclasificacionDx
                    FROM 
                        AtencionesDiagnosticos ad
                    INNER JOIN 
                        Diagnosticos d ON d.IdDiagnostico = ad.IdDiagnostico
                    WHERE 
                        ad.IdAtencion = A.IdAtencion 
                        AND ad.idOrdenDx IN (1, 2) 
                        AND ad.idClasificacionDx IN (1, 2, 3)
                ) AS DistinctDiagnosticos -- Elimina diagnósticos duplicados
            ) AS SubQuery
        ) AS Diag


            LEFT JOIN
            SubclasificacionDiagnosticos sd1 ON sd1.IdSubclasificacionDx = Diag.SubclasificacionDx1 AND sd1.IdTipoServicio IN (2, 3, 4) LEFT JOIN
            SubclasificacionDiagnosticos sd2 ON sd2.IdSubclasificacionDx = Diag.SubclasificacionDx2 AND sd1.IdTipoServicio IN (2, 3, 4) LEFT JOIN
            SubclasificacionDiagnosticos sd3 ON sd3.IdSubclasificacionDx = Diag.SubclasificacionDx3 AND sd1.IdTipoServicio IN (2, 3, 4) LEFT JOIN
            SubclasificacionDiagnosticos sd4 ON sd4.IdSubclasificacionDx = Diag.SubclasificacionDx4 AND sd1.IdTipoServicio IN (2, 3, 4)
            OUTER APPLY ( 
            SELECT
                COALESCE(MAX(CASE WHEN DiagnIndex = 1 THEN CAST(IdDiagnostico AS VARCHAR) ELSE NULL END),  Diag.CODDIAG1) AS OCODDIAG1,
                COALESCE(MAX(CASE WHEN DiagnIndex = 2 THEN CAST(IdDiagnostico AS VARCHAR) ELSE NULL END),  Diag.CODDIAG2) AS OCODDIAG2
            FROM (
            SELECT aehh.IdDiagnostico, ROW_NUMBER() OVER (ORDER BY aehh.IdDiagnostico) AS DiagnIndex
            FROM        
                AtencionesDiagnosticos aehh
                where  IdAtencion = A.IdAtencion and aehh.IdDiagnostico IN (1, 2)--aehh.IdDiagnostico IN (1, 2)
                )AS SubQueryy
                ) Diagn
            LEFT JOIN (
            SELECT 
            S1.codigoServicioSuSalud AS codigoServicioSuSalud_E,
            S2.codigoServicioSuSalud AS codigoServicioSuSalud_H,
            s1.IdServicio AS codigo_E,
            s2.IdServicio AS codigo_H,
            A.IdAtencion,
            aten.IdcuentaatencionE,
            aten.IdcuentaatencionH
            FROM 
            Atenciones A
            LEFT JOIN AtencionesEmerHosp aten ON aten.IdcuentaatencionE = A.IdAtencion OR aten.IdcuentaatencionH = A.IdAtencion
            LEFT JOIN Servicios S1 ON aten.IdcuentaatencionE = A.IdAtencion AND A.IdServicioEgreso = S1.IdServicio
            LEFT JOIN Servicios S2 ON aten.IdcuentaatencionH = A.IdAtencion AND A.IdServicioEgreso = S2.IdServicio

             WHERE 
            S2.codigoServicioSuSalud IS NOT NULL 
            ) tablados on A.IdAtencion=tablados.IdcuentaatencionE 
            where   A.IdTipoServicio=2 and A.FechaEgreso is not null --and S.EsObservacionEmergencia=1 
            AND (s.EsObservacionEmergencia = 1 OR s.EsObservacionEmergencia = 0)
            --ORDER BY A.FechaEgreso DESC 
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
       DB::connection('sigh')->statement("DROP VIEW ReporteSemEmergenciaView");
    }
}
