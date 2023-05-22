<?php

use App\Models\Configuracion\SubModulo;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAlmSolicitudesTable extends Migration
{
    protected $mod_id;
    protected $sub_mod_key;

    public function __construct()
    {
        $this->mod_id = config('almacen.sisgalen.id_module');
        $this->sub_mod_key = config('almacen.sisgalen.sub_modules_keys.solicitudes');
    }

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('alm_solicitudes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('solicitud_id')->nullable();
            $table->unsignedBigInteger('nro_solicitud_por_centro_costo');
            $table->unsignedBigInteger('empleado_solicita_id');
            $table->unsignedBigInteger('empleado_responde_id')->nullable();
            $table->unsignedBigInteger('empleado_responsable_id')->nullable();
            $table->unsignedBigInteger('inventario_requiere_id');
            $table->unsignedBigInteger('inventario_requerido_id')->nullable();
            $table->unsignedBigInteger('centro_costo_requiere_id');
            $table->unsignedBigInteger('centro_costo_requerido_id');
            $table->unsignedBigInteger('estado_solicitud_id');
            $table->unsignedBigInteger('tipo_solicitud_id');
            $table->string('nro_referencia')->nullable();
            $table->text('descripcion_solicitud')->nullable();
            $table->text('descripcion_respuesta')->nullable();
            $table->dateTime('fecha_respuesta', 0)->nullable();
            $table->timestamps();

            $table->foreign('centro_costo_requiere_id')->references('id')->on('alm_centros_costo');
            $table->foreign('centro_costo_requerido_id')->references('id')->on('alm_centros_costo');
            $table->foreign('inventario_requiere_id')->references('id')->on('alm_inventarios');
            $table->foreign('inventario_requerido_id')->references('id')->on('alm_inventarios');
            $table->foreign('estado_solicitud_id')->references('id')->on('alm_estados_solicitud');
            $table->foreign('tipo_solicitud_id')->references('id')->on('alm_tipos_solicitud');
        });

        DB::connection('sqlsrv_sigh')->table('ListBarItems')->insert(
            [
                'Texto'       => 'Solicitudes',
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
        Schema::dropIfExists('alm_solicitudes');
    }
}
