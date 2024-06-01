<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColGeneraFuaEnBuzonToServicios extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('Servicios', function (Blueprint $table) {
            if (!Schema::connection('sigh')->hasColumn('Servicios', 'GeneraFuaEnBuzon')) {
                $table->boolean('GeneraFuaEnBuzon')->nullable(false);
            }
        });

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
            GeneraFuaEnBuzon
        FROM
            dbo.Servicios
        ');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('Servicios', function (Blueprint $table) {
            if (Schema::connection('sigh')->hasColumn('Servicios', 'GeneraFuaEnBuzon')) {
                $table->dropColumn('GeneraFuaEnBuzon');
            }
        });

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
            UsaModuloOdontologico
        FROM
            dbo.Servicios
        ');
    }
}
