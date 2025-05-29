<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddColumEsAnatomiaPatologicaInVConsultorio extends Migration
{
   
    public function up()
    {
        Schema::table('v_consultorio', function (Blueprint $table) {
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
                EsAnatomiaPatologica
                
            FROM
                dbo.Servicios'
            );
        });
    }
   
    public function down()
    {
        Schema::table('v_consultorio', function (Blueprint $table) {
            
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
                VigenciaReceta
                
            FROM
                dbo.Servicios'
            );

        });
    }
}
