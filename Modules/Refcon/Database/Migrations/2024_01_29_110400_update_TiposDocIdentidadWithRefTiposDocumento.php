<?php

use App\SIGH\Models\Maestra\DocIdentidad;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateTiposDocIdentidadWithRefTiposDocumento extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('TiposDocIdentidad', function (Blueprint $table) {
            if( !Schema::connection('sigh')->hasColumn('TiposDocIdentidad', 'CodigoRefcon') ){
                $table->integer('CodigoRefcon')->nullable();      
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
        Schema::connection('sigh')->table('TiposDocIdentidad', function (Blueprint $table) {
            $table->dropColumn('CodigoRefcon');
        });
    }

    public function seed()
    {
        $data = [
            ['IdDocIdentidad' => 1, 'CodigoRefcon' => 1],
            ['IdDocIdentidad' => 2, 'CodigoRefcon' => 2],
            ['IdDocIdentidad' => 3, 'CodigoRefcon' => 3],
            ['IdDocIdentidad' => 4, 'CodigoRefcon' => 4],
        ];

        foreach($data as $row)
        {
            DocIdentidad::where('IdDocIdentidad', $row['IdDocIdentidad'])->update(
                ['CodigoRefcon' => $row['CodigoRefcon']]
            );
        }

    }
}
