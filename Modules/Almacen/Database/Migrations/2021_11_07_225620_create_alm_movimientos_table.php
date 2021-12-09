<?php

use App\Models\Configuracion\SubModulo;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAlmMovimientosTable extends Migration
{
    protected $mod_id;
    protected $sub_mod_key;

    public function __construct()
    {
        $this->mod_id = config('almacen.sisgalen.id_module');
        $this->sub_mod_key = config('almacen.sisgalen.sub_modules_keys.movimientos');
    }

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('alm_movimientos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('inventario_origen_id');
            $table->unsignedBigInteger('inventario_destino_id');
            $table->enum('tipo_movimiento',['E','S'])->default('S');
            $table->unsignedBigInteger('tipo_concepto_id');
            $table->unsignedBigInteger('tipo_documento_id');
            $table->unsignedBigInteger('estado_movimiento_id')->default(1);
            $table->unsignedBigInteger('empleado_id');
            $table->unsignedBigInteger('empleado_responsable_id')->nullable();
            $table->unsignedBigInteger('solicitud_id')->nullable();
            $table->text('descripcion')->nullable();
            $table->string('codigo_documento')->nullable();
            $table->timestamps();

            $table->foreign('inventario_origen_id')->references('id')->on('alm_inventarios');
            $table->foreign('inventario_destino_id')->references('id')->on('alm_inventarios');
            $table->foreign('tipo_concepto_id')->references('id')->on('alm_tipos_concepto');
            $table->foreign('tipo_documento_id')->references('id')->on('alm_tipos_documento');
            $table->foreign('estado_movimiento_id')->references('id')->on('alm_estados_movimiento');
        });

        DB::connection('sqlsrv_sigh')->table('ListBarItems')->insert(
            [
                'Texto'       => 'Movimientos',
                'Clave'       => $this->sub_mod_key,
                'IdListGrupo' => $this->mod_id,
                'Indice'      =>  1,
                'KeyIcon'     => 'HistoriaClinica'
            ]
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        SubModulo::deleteSubModulo($this->sub_mod_key);
        Schema::dropIfExists('alm_movimientos');
    }
}
