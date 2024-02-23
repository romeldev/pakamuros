<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Modules\SISPRO\Models\Fua;

class UpdateFuas2Table extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->table('fuas', function (Blueprint $table) {
            $table->string('AfiliacionCodigo')->nullable();
            $table->string('AfiliacionNroIntegrante')->nullable();
            $table->string('AfiliacionIdPlan')->nullable();
            $table->string('IdDistritoDomicilio')->nullable();
        });

        $this->updateData();
    }

    public function updateData()
    {
        ini_set('memory_limit', '-1');
        DB::connection('sispro')->beginTransaction();
        try {
            $fuas = Fua::whereNull('AfiliacionCodigo')->get();
            foreach($fuas as $fua){
                $fua->AfiliacionCodigo = $fua->Atencion->DatosAdicionales->sisFiliacion->Codigo;
                $fua->AfiliacionNroIntegrante = $fua->Atencion->DatosAdicionales->sisFiliacion->AfiliacionNroIntegrante;
                $fua->AfiliacionIdPlan = $fua->Atencion->DatosAdicionales->sisFiliacion->IdPlan;
                $fua->IdDistritoDomicilio = $fua->Atencion->DatosAdicionales->sisFiliacion->IdDistritoDomicilio;
                $fua->save();
            }
            DB::connection('sispro')->commit();
        } catch (\Exception $e) {
            DB::connection('sispro')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sispro')->table('fuas', function (Blueprint $table) {
            $table->dropColumn('AfiliacionCodigo');
            $table->dropColumn('AfiliacionNroIntegrante');
            $table->dropColumn('AfiliacionIdPlan');
            $table->dropColumn('IdDistritoDomicilio');
        });
    }
}
