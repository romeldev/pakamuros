<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class UpdateConsultorioViewInVconsultorios extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $nombreVista='VConsultorios';
        
        $exists=DB::connection('sigh')->select("SELECT COUNT(*) AS count 
        FROM INFORMATION_SCHEMA.VIEWS WHERE TABLE_NAME = '$nombreVista'");
        
        if($exists[0]->count>0){        
             DB::connection('sigh')->statement("DROP VIEW VConsultorios");
        }       

        DB::connection('sigh')->statement("
                CREATE VIEW $nombreVista AS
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
                    SincronizaLab
                FROM            
                    Servicios");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::connection('sigh')->statement("DROP VIEW VConsultorios");
    }
}
