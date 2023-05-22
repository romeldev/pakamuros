<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddRowListbaritemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $id = DB::connection('sqlsrv_sigh')->table('ListBarItems')->insertGetId([
            "Texto"         => "Enfermería",
            "Clave"         => "EnfermeriaHospitalizacion",
            "IdListGrupo"   => 300,
            "Indice"        => 6,
            "KeyIcon"       => "AdmisionHospitalizacion"
        ]);

        DB::connection('sqlsrv_sigh')->insert("insert into RolesItems(IdListItem, IdRol, Agregar, Modificar, Eliminar, Consultar) values ($id, 1, 1, 1, 1, 1)");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $id = DB::connection('sqlsrv_sigh')->table('ListBarItems')->where('Clave', 'H_Enfermeria')->first()->IdListItem;
        DB::connection('sqlsrv_sigh')->delete("delete from RolesItems where IdRol = 1 and IdListItem = $id");
        DB::connection('sqlsrv_sigh')->delete("delete from ListBarItems where IdListItem = $id");
    }
}
