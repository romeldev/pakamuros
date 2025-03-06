<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Common\Models\HisColegio;

class UpdateRefHisColegiosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('HisColegios', function (Blueprint $table) {
            if( Schema::hasColumn('HisColegios', 'CodigoRefcon') ){
                $table->dropColumn('CodigoRefcon');      
            }
        });

        Schema::table('HisColegios', function (Blueprint $table) {
            if( !Schema::hasColumn('HisColegios', 'CodigoRefcon') ){
                $table->string('CodigoRefcon')->nullable();        
            }
        });

        foreach($this->data() as $row)
        {
            HisColegio::where('IdColegio', $row['IdColegio'])->update(
                ['CodigoRefcon' => $row['CodigoRefcon']]
            );
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('HisColegios', function (Blueprint $table) {
            if( Schema::hasColumn('HisColegios', 'CodigoRefcon') ){
                $table->dropColumn('CodigoRefcon');      
            }
        });
    }

    public function data()
    {
        return [
            ['IdColegio' => 1, 'CodigoRefcon' => '01' ],
            ['IdColegio' => 2, 'CodigoRefcon' => '02' ],
            ['IdColegio' => 3, 'CodigoRefcon' => '03' ],
            ['IdColegio' => 4, 'CodigoRefcon' => '04' ],
            ['IdColegio' => 5, 'CodigoRefcon' => '05' ],
            ['IdColegio' => 6, 'CodigoRefcon' => '06' ],
            ['IdColegio' => 7, 'CodigoRefcon' => '07' ],
            ['IdColegio' => 8, 'CodigoRefcon' => '08' ],
            ['IdColegio' => 9, 'CodigoRefcon' => '09' ],
            ['IdColegio' => 10, 'CodigoRefcon' => '10' ],
            ['IdColegio' => 11, 'CodigoRefcon' => '11' ],
        ];
    }
}
