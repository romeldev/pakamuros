<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\CentroQuirurgico\Models\RQConfigLab;

class CreateCqxRqConfigLabTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('CqxRqConfigLab', function (Blueprint $table) {
            $table->id();
            $table->string('Parametro');
            $table->string('Codigo');
        });

        RQConfigLab::insert($this->data());
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('CqxRqConfigLab');
    }

    private function data()
    {
        return [
            ['Codigo' => json_encode(['85018']), 'Parametro' => 'Hemoglobina'],
            ['Codigo' => json_encode(['85014']), 'Parametro' => 'Hematocrito'],
            ['Codigo' => json_encode(['85590']), 'Parametro' => 'Plaquetas'],
            ['Codigo' => json_encode(['86900']), 'Parametro' => 'GrupoSanguineo'],
            ['Codigo' => json_encode(['86901']), 'Parametro' => 'FactorRH'],
            ['Codigo' => json_encode(['85610']), 'Parametro' => 'TiempoProtrombina'],
            ['Codigo' => json_encode(['85730']), 'Parametro' => 'TiempoTromboplastina'],
            ['Codigo' => json_encode(['85610']), 'Parametro' => 'INR'],
            ['Codigo' => json_encode(['82947']), 'Parametro' => 'Glucosa'],
            ['Codigo' => json_encode(['84520']), 'Parametro' => 'Urea'],
            ['Codigo' => json_encode(['82565']), 'Parametro' => 'Creatinina'],
            ['Codigo' => json_encode(['84295']), 'Parametro' => 'Sodio'],
            ['Codigo' => json_encode(['84133','84132']), 'Parametro' => 'Potasio'],
            ['Codigo' => json_encode(['SADB001']), 'Parametro' => 'Cloro'],
            ['Codigo' => json_encode(['86703', '87389']), 'Parametro' => 'VIH'],
            ['Codigo' => json_encode(['86706', '87340']), 'Parametro' => 'HepatitisB'],
            ['Codigo' => json_encode(['86593','86592']), 'Parametro' => 'Sifilis'],
            ['Codigo' => json_encode([]), 'Parametro' => 'Otros'],
        ];
    }
}
