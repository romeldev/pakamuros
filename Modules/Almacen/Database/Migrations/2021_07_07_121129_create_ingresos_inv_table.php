<?php

use App\Models\Configuracion\SubModulo;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateIngresosInvTable extends Migration
{
    protected $mod_id;
    protected $sub_mod_key;

    public function __construct()
    {
        $this->mod_id      = config('almacen.sisgalen.id_module');
        $this->sub_mod_key = config('almacen.sisgalen.sub_modules_keys.ingresos');
    }
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('alm_ingresos_inv', function (Blueprint $table) {
            $table->id();
            $table->string('ano_eje')->nullable();
            $table->string('pecosa')->nullable();
            $table->string('centro_costo')->nullable();
            $table->unsignedInteger('inventario_id');
            $table->unsignedInteger('empleado_id');

            $table->timestamps();
        });

        /*DB::connection('sqlsrv')->statement('
        ALTER TABLE alm_ingresos_inv
        ADD CONSTRAINT uc_ingresos_inv UNIQUE (ano_eje, pecosa)
        ');*/


        DB::connection('sqlsrv_sigh')->table('ListBarItems')->insert(
            [
                'Texto'       => 'Ingresos',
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
        Schema::dropIfExists('alm_ingresos_inv');
    }
}
