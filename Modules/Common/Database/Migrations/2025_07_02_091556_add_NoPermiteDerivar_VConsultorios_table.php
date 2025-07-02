<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddNoPermiteDerivarVConsultoriosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
           DB::connection('sigh')->statement('ALTER VIEW VConsultorios AS
            SELECT
                IdServicio AS IdConsultorio,
                IdTipoServicio,
                IdEspecialidad AS IdServicio,
                Nombre,
                Codigo,
                UsaFUA AS GeneraFua,
                idEstado AS Activo,
                IdProducto,
                soloTipoSexo AS IdTipoSexo,
                TipoEdad AS IdTipoEdad,
                MinimaEdad AS EdadMinima,
                maximaEdad AS EdadMaxima,
                UsaGalenHos AS GeneraFuaEnCita,
                CostoCeroCE,
                Triaje AS RequiereTriaje,
                UsaModuloNinoSano,
                UsaModuloMaterno,
                EsTriaje AS EsTriajeEmer,
                EsTopico AS EsTopicoEmer,
                EsObservacionEmergencia AS EsObservacionEmer,
                codigoServicioRenaes AS CodigoRenaes,
                TiempoPromedioAtencion,
                Color,
                RegistraCondicionMaterna,
                UsaModuloOdontologico,
                GeneraFuaEnBuzon,
                SincronizaLab,
                CondicionMaterna,
                GeneraOrden,
                HisProgramas,
                IdsFarmacia,
                RupturaAdscripcion,
                GeneraRecetaDU,
                GeneraOrdenTerapia,
                TopicoAmbulatorio,
                VigenciaReceta,
                EsAnatomiaPatologica,
                GeneraCitaRefcon,
                NoPermiteDerivar
                
            FROM
                dbo.Servicios'
            );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::connection('sigh')->statement('ALTER VIEW VConsultorios AS
            SELECT
                IdServicio AS IdConsultorio,
                IdTipoServicio,
                IdEspecialidad AS IdServicio,
                Nombre,
                Codigo,
                UsaFUA AS GeneraFua,
                idEstado AS Activo,
                IdProducto,
                soloTipoSexo AS IdTipoSexo,
                TipoEdad AS IdTipoEdad,
                MinimaEdad AS EdadMinima,
                maximaEdad AS EdadMaxima,
                UsaGalenHos AS GeneraFuaEnCita,
                CostoCeroCE,
                Triaje AS RequiereTriaje,
                UsaModuloNinoSano,
                UsaModuloMaterno,
                EsTriaje AS EsTriajeEmer,
                EsTopico AS EsTopicoEmer,
                EsObservacionEmergencia AS EsObservacionEmer,
                codigoServicioRenaes AS CodigoRenaes,
                TiempoPromedioAtencion,
                Color,
                RegistraCondicionMaterna,
                UsaModuloOdontologico,
                GeneraFuaEnBuzon,
                SincronizaLab,
                CondicionMaterna,
                GeneraOrden,
                HisProgramas,
                IdsFarmacia,
                RupturaAdscripcion,
                GeneraRecetaDU,
                GeneraOrdenTerapia,
                TopicoAmbulatorio,
                VigenciaReceta,
                EsAnatomiaPatologica,
                GeneraCitaRefcon
                
            FROM
                dbo.Servicios'
            );
    }
}
