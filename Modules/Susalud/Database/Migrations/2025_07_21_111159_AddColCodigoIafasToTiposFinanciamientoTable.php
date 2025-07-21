<?php

use App\SIGH\Models\Common\TipoFinanciamiento;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColCodigoIafasToTiposFinanciamientoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('TiposFinanciamiento', function (Blueprint $table) {
            if(!Schema::connection('sigh')->hasColumn('TiposFinanciamiento', 'CodigoIafas')) {
                $table->string('CodigoIafas')->nullable();
            }
        });

        $this->seed();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('TiposFinanciamiento', function (Blueprint $table) {
            if(Schema::connection('sigh')->hasColumn('TiposFinanciamiento', 'CodigoIafas')) {
                $table->dropColumn('CodigoIafas');
            }
        });
    }

    public function seed()
    {
        $items = [
            ['IdTipoFinanciamiento' => 2, 'CodigoIafas' => '10001' ], // SIS
            ['IdTipoFinanciamiento' => 24, 'CodigoIafas' => '10005' ], // SALUDPOL
            ['IdTipoFinanciamiento' => 25, 'CodigoIafas' => '10002' ], // ESSALUD
        ];
        foreach ($items as $item) {
            $model = TipoFinanciamiento::find($item['IdTipoFinanciamiento']);
            if ($model) {
                $model->update(['CodigoIafas' => $item['CodigoIafas']]);
            }
        }
    }
}
