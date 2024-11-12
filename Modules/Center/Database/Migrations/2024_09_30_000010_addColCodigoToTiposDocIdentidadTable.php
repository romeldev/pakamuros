<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColCodigoToTiposDocIdentidadTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('TiposDocIdentidad', function (Blueprint $table) {
            if (!Schema::connection('sigh')->hasColumn('TiposDocIdentidad', 'Codigo')) {
                $table->string('Codigo', 6)->nullable();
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
            if (Schema::connection('sigh')->hasColumn('TiposDocIdentidad', 'Codigo')) {
                $table->dropColumn('Codigo');
            }
        });
    }

    public function seed()
    {
        $data = [
            [ 'IdDocIdentidad' => 0,  'Codigo' => 'SDI' ],
            [ 'IdDocIdentidad' => 1,  'Codigo' => 'DNI' ],
            [ 'IdDocIdentidad' => 2,  'Codigo' => 'CEX' ],
            [ 'IdDocIdentidad' => 3,  'Codigo' => 'PAS' ],
            [ 'IdDocIdentidad' => 4,  'Codigo' => 'DIE' ],
            [ 'IdDocIdentidad' => 5,  'Codigo' => 'CRN' ],
            [ 'IdDocIdentidad' => 6,  'Codigo' => 'CFP' ],
            [ 'IdDocIdentidad' => 7,  'Codigo' => 'CIU' ],
            [ 'IdDocIdentidad' => 8,  'Codigo' => 'MDH' ],
            [ 'IdDocIdentidad' => 9,  'Codigo' => 'MAH' ],
            [ 'IdDocIdentidad' => 10, 'Codigo' => 'SRT' ],
            [ 'IdDocIdentidad' => 11, 'Codigo' => 'CED' ],
        ];

        foreach ($data as $item) {
            DB::connection('sigh')
                ->table('TiposDocIdentidad')
                ->where('IdDocIdentidad', $item['IdDocIdentidad'])
                ->update(['Codigo' => $item['Codigo']])
            ;
        }
    }
}
