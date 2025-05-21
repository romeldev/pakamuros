<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class InsertCqxSetDetalleEquipoRopaFromExcel extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $filas = [
            ['NombreEquipo' => 'PAQUETE N°1', 'NombreProcedencia' => 'CIRUGIA GENERAL', 'NombreInstrumento' => 'SECADOR', 'Cantidad' => 1],
            ['NombreEquipo' => 'PAQUETE N°1', 'NombreProcedencia' => 'CIRUGIA GENERAL', 'NombreInstrumento' => 'MANDIL', 'Cantidad' => 1],
            ['NombreEquipo' => 'PAQUETE N°1', 'NombreProcedencia' => 'CIRUGIA GENERAL', 'NombreInstrumento' => 'FUNDA DE MESA MAYO', 'Cantidad' => 1],
            ['NombreEquipo' => 'PAQUETE N°1', 'NombreProcedencia' => 'CIRUGIA GENERAL', 'NombreInstrumento' => 'ACOLCHADO', 'Cantidad' => 1],
            ['NombreEquipo' => 'PAQUETE N°1', 'NombreProcedencia' => 'CIRUGIA GENERAL', 'NombreInstrumento' => 'SABANA DE MEDIA LUNA', 'Cantidad' => 1],
            ['NombreEquipo' => 'PAQUETE N°1', 'NombreProcedencia' => 'CIRUGIA GENERAL', 'NombreInstrumento' => 'SECADOR', 'Cantidad' => 2],
            ['NombreEquipo' => 'PAQUETE N°1', 'NombreProcedencia' => 'CIRUGIA GENERAL', 'NombreInstrumento' => 'MANDILES', 'Cantidad' => 2],

            ['NombreEquipo' => 'PAQUETE N°2', 'NombreProcedencia' => 'CIRUGIA GENERAL', 'NombreInstrumento' => 'CAMPOS 90X90', 'Cantidad' => 4],
            ['NombreEquipo' => 'PAQUETE N°2', 'NombreProcedencia' => 'CIRUGIA GENERAL', 'NombreInstrumento' => 'SABANAS', 'Cantidad' => 2],
            ['NombreEquipo' => 'PAQUETE N°2', 'NombreProcedencia' => 'CIRUGIA GENERAL', 'NombreInstrumento' => 'PONCHO SIN BOLSILLO', 'Cantidad' => 1],
     
            
            ['NombreEquipo' => 'PAQUETE N°1', 'NombreProcedencia' => 'NEUROCIRUGIA COLUMNA', 'NombreInstrumento' => 'SECADOR', 'Cantidad' => 1],
            ['NombreEquipo' => 'PAQUETE N°1', 'NombreProcedencia' => 'NEUROCIRUGIA COLUMNA', 'NombreInstrumento' => 'MANDIL', 'Cantidad' => 1],
            ['NombreEquipo' => 'PAQUETE N°1', 'NombreProcedencia' => 'NEUROCIRUGIA COLUMNA', 'NombreInstrumento' => 'FUNDA DE MESA MAYO', 'Cantidad' => 1],
            ['NombreEquipo' => 'PAQUETE N°1', 'NombreProcedencia' => 'NEUROCIRUGIA COLUMNA', 'NombreInstrumento' => 'ACOLCHADO', 'Cantidad' => 1],
            ['NombreEquipo' => 'PAQUETE N°1', 'NombreProcedencia' => 'NEUROCIRUGIA COLUMNA', 'NombreInstrumento' => 'SABANA DE MEDIA LUNA', 'Cantidad' => 2],
            ['NombreEquipo' => 'PAQUETE N°1', 'NombreProcedencia' => 'NEUROCIRUGIA COLUMNA', 'NombreInstrumento' => 'SECADOR', 'Cantidad' => 4],
            ['NombreEquipo' => 'PAQUETE N°1', 'NombreProcedencia' => 'NEUROCIRUGIA COLUMNA', 'NombreInstrumento' => 'MANDILES', 'Cantidad' => 4],


            ['NombreEquipo' => 'PAQUETE N°2', 'NombreProcedencia' => 'NEUROCIRUGIA COLUMNA', 'NombreInstrumento' => 'CAMPOS 90X90', 'Cantidad' => 4],
            ['NombreEquipo' => 'PAQUETE N°2', 'NombreProcedencia' => 'NEUROCIRUGIA COLUMNA', 'NombreInstrumento' => 'SABANAS', 'Cantidad' => 3],
            ['NombreEquipo' => 'PAQUETE N°2', 'NombreProcedencia' => 'NEUROCIRUGIA COLUMNA', 'NombreInstrumento' => 'PONCHO SIN BOLSILLO', 'Cantidad' => 1],

           
            ['NombreEquipo' => 'PAQUETE N°1', 'NombreProcedencia' => 'OFTAMOLOGIA', 'NombreInstrumento' => 'SECADOR', 'Cantidad' => 1],
            ['NombreEquipo' => 'PAQUETE N°1', 'NombreProcedencia' => 'OFTAMOLOGIA', 'NombreInstrumento' => 'MANDIL', 'Cantidad' => 1],
            ['NombreEquipo' => 'PAQUETE N°1', 'NombreProcedencia' => 'OFTAMOLOGIA', 'NombreInstrumento' => 'FUNDA DE MESA MAYO', 'Cantidad' => 1],
            ['NombreEquipo' => 'PAQUETE N°1', 'NombreProcedencia' => 'OFTAMOLOGIA', 'NombreInstrumento' => 'ACOLCHADO', 'Cantidad' => 1],
            ['NombreEquipo' => 'PAQUETE N°1', 'NombreProcedencia' => 'OFTAMOLOGIA', 'NombreInstrumento' => 'SABANA DE MEDIA LUNA', 'Cantidad' => 1],
            ['NombreEquipo' => 'PAQUETE N°1', 'NombreProcedencia' => 'OFTAMOLOGIA', 'NombreInstrumento' => 'SECADOR', 'Cantidad' => 1],
            ['NombreEquipo' => 'PAQUETE N°1', 'NombreProcedencia' => 'OFTAMOLOGIA', 'NombreInstrumento' => 'MANDILES', 'Cantidad' => 1],
            ['NombreEquipo' => 'PAQUETE N°1', 'NombreProcedencia' => 'OFTAMOLOGIA', 'NombreInstrumento' => 'SABANAS', 'Cantidad' => 1],
            ['NombreEquipo' => 'PAQUETE N°1', 'NombreProcedencia' => 'OFTAMOLOGIA', 'NombreInstrumento' => 'CAMPO 90X90', 'Cantidad' => 2],

          
        /////
            
            ['NombreEquipo' => 'PAQUETE N°1', 'NombreProcedencia' => 'CIRUGIA LAPAROSCOPICA', 'NombreInstrumento' => 'SECADOR', 'Cantidad' => 1],
            ['NombreEquipo' => 'PAQUETE N°1', 'NombreProcedencia' => 'CIRUGIA LAPAROSCOPICA', 'NombreInstrumento' => 'MANDIL', 'Cantidad' => 1],
            ['NombreEquipo' => 'PAQUETE N°1', 'NombreProcedencia' => 'CIRUGIA LAPAROSCOPICA', 'NombreInstrumento' => 'FUNDA DE MESA MAYO', 'Cantidad' => 1],
            ['NombreEquipo' => 'PAQUETE N°1', 'NombreProcedencia' => 'CIRUGIA LAPAROSCOPICA', 'NombreInstrumento' => 'ACOLCHADO', 'Cantidad' => 1],
            ['NombreEquipo' => 'PAQUETE N°1', 'NombreProcedencia' => 'CIRUGIA LAPAROSCOPICA', 'NombreInstrumento' => 'SABANA DE MEDIA LUNA', 'Cantidad' => 1],
            ['NombreEquipo' => 'PAQUETE N°1', 'NombreProcedencia' => 'CIRUGIA LAPAROSCOPICA', 'NombreInstrumento' => 'SECADOR', 'Cantidad' => 2],
            ['NombreEquipo' => 'PAQUETE N°1', 'NombreProcedencia' => 'CIRUGIA LAPAROSCOPICA', 'NombreInstrumento' => 'MANDILES', 'Cantidad' => 2],
            
            
            ['NombreEquipo' => 'PAQUETE N°2', 'NombreProcedencia' => 'CIRUGIA LAPAROSCOPICA', 'NombreInstrumento' => 'CAMPOS 90X90', 'Cantidad' => 4],
            ['NombreEquipo' => 'PAQUETE N°2', 'NombreProcedencia' => 'CIRUGIA LAPAROSCOPICA', 'NombreInstrumento' => 'SABANAS', 'Cantidad' => 2],
            ['NombreEquipo' => 'PAQUETE N°2', 'NombreProcedencia' => 'CIRUGIA LAPAROSCOPICA', 'NombreInstrumento' => 'PONCHO SIN BOLSILLO', 'Cantidad' => 1],


            ['NombreEquipo' => 'PAQUETE N°1', 'NombreProcedencia' => 'NEUROCIRUGIA CABEZA', 'NombreInstrumento' => 'SECADOR', 'Cantidad' => 1],
            ['NombreEquipo' => 'PAQUETE N°1', 'NombreProcedencia' => 'NEUROCIRUGIA CABEZA', 'NombreInstrumento' => 'MANDIL', 'Cantidad' => 1],
            ['NombreEquipo' => 'PAQUETE N°1', 'NombreProcedencia' => 'NEUROCIRUGIA CABEZA', 'NombreInstrumento' => 'FUNDA DE MESA MAYO', 'Cantidad' => 2],
            ['NombreEquipo' => 'PAQUETE N°1', 'NombreProcedencia' => 'NEUROCIRUGIA CABEZA', 'NombreInstrumento' => 'ACOLCHADO', 'Cantidad' => 2],
            ['NombreEquipo' => 'PAQUETE N°1', 'NombreProcedencia' => 'NEUROCIRUGIA CABEZA', 'NombreInstrumento' => 'SABANA DE MEDIA LUNA', 'Cantidad' => 1],
            ['NombreEquipo' => 'PAQUETE N°1', 'NombreProcedencia' => 'NEUROCIRUGIA CABEZA', 'NombreInstrumento' => 'SECADOR', 'Cantidad' => 3],
            ['NombreEquipo' => 'PAQUETE N°1', 'NombreProcedencia' => 'NEUROCIRUGIA CABEZA', 'NombreInstrumento' => 'MANDILES', 'Cantidad' => 3],
            

            ['NombreEquipo' => 'PAQUETE N°2', 'NombreProcedencia' => 'NEUROCIRUGIA CABEZA', 'NombreInstrumento' => 'CAMPOS 90X90', 'Cantidad' => 4],
            ['NombreEquipo' => 'PAQUETE N°2', 'NombreProcedencia' => 'NEUROCIRUGIA CABEZA', 'NombreInstrumento' => 'SABANAS', 'Cantidad' => 3],
            ['NombreEquipo' => 'PAQUETE N°2', 'NombreProcedencia' => 'NEUROCIRUGIA CABEZA', 'NombreInstrumento' => 'PONCHO SIN BOLSILLO', 'Cantidad' => 1],

        ];


        foreach ($filas as $fila) {
            $idSetEquipoRopa=DB::table('cqx_SetEquipoRopa')
            ->where('Nombre',$fila['NombreEquipo'])
            ->value('IdSetEquipoRopa');


            $idProcedencia=DB::table('cqx_procedencias')
            ->where('Descripcion',$fila['NombreProcedencia'])
            ->value('IdProcedencia');

            $idInstrumento=DB::table('cqx_instrumentos')
            ->where('Nombre',$fila['NombreInstrumento'])
            ->value('IdInstrumento');

            if($idSetEquipoRopa && $idProcedencia && $idInstrumento){
                $idInstrumento=DB::table('cqx_SetDetalleEquipoRopa')->insert([
                    'IdSetEquipoRopa' => $idSetEquipoRopa,
                    'IdProcedencia' => $idProcedencia,
                    'IdInstrumento' => $idInstrumento,
                    'Cantidad' => $fila['Cantidad']
                ]);
            }


            
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::table('cqx_SetDetalleEquipoRopa')->delete();

    }
}
