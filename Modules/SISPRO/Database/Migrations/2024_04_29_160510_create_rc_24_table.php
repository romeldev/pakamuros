<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRc24Table extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->create('rc_24', function (Blueprint $table) {
            $table->unsignedInteger('IdRegla');
            $table->string('CodigoCpms');
            $table->boolean('Activo')->default(true);
            $table->primary('IdRegla');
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
        Schema::dropIfExists('rc_24');
    }

    public function seed()
    {
        DB::connection('sispro')->table('rc_24')->insert($this->data());
    }

    public function data()
    {
        return [
            [ 'IdRegla' => 1, 'CodigoCpms' => '01987' ],
            [ 'IdRegla' => 2, 'CodigoCpms' => '59401' ],
            [ 'IdRegla' => 3, 'CodigoCpms' => '85018' ],
            [ 'IdRegla' => 4, 'CodigoCpms' => '88141' ],
            [ 'IdRegla' => 5, 'CodigoCpms' =>  '89060.01' ],
            [ 'IdRegla' => 6, 'CodigoCpms' =>	'90801' ],
            [ 'IdRegla' => 7, 'CodigoCpms' =>	'90805' ],
            [ 'IdRegla' => 8, 'CodigoCpms' =>	'90806' ],
            [ 'IdRegla' => 9, 'CodigoCpms' =>	'90846' ],
            [ 'IdRegla' => 10, 'CodigoCpms' =>	'90847' ],
            [ 'IdRegla' => 11, 'CodigoCpms' =>	'90849' ],
            [ 'IdRegla' => 12, 'CodigoCpms' =>	'90853' ],
            [ 'IdRegla' => 13, 'CodigoCpms' =>	'90857' ],
            [ 'IdRegla' => 14, 'CodigoCpms' =>	'90860' ],
            [ 'IdRegla' => 15, 'CodigoCpms' =>	'90861' ],
            [ 'IdRegla' => 16, 'CodigoCpms' =>	'90885' ],
            [ 'IdRegla' => 17, 'CodigoCpms' =>	'92015' ],
            [ 'IdRegla' => 18, 'CodigoCpms' =>	'92100' ],
            [ 'IdRegla' => 19, 'CodigoCpms' =>	'92225' ],
            [ 'IdRegla' => 20, 'CodigoCpms' =>	'92250' ],
            [ 'IdRegla' => 21, 'CodigoCpms' =>	'92260' ],
            [ 'IdRegla' => 22, 'CodigoCpms' =>	'92390' ],
            [ 'IdRegla' => 23, 'CodigoCpms' =>	'92531' ],
            [ 'IdRegla' => 24, 'CodigoCpms' =>	'92532' ],
            [ 'IdRegla' => 25, 'CodigoCpms' =>	'94010' ],
            [ 'IdRegla' => 26, 'CodigoCpms' =>	'94664' ],
            [ 'IdRegla' => 27, 'CodigoCpms' =>	'94760' ],
            [ 'IdRegla' => 28, 'CodigoCpms' =>	'95060' ],
            [ 'IdRegla' => 29, 'CodigoCpms' =>	'96100.01' ],
            [ 'IdRegla' => 30, 'CodigoCpms' =>	'96100.11' ],
            [ 'IdRegla' => 31, 'CodigoCpms' => '96101' ],
            [ 'IdRegla' => 32, 'CodigoCpms' => '96110' ],
            [ 'IdRegla' => 33, 'CodigoCpms' => '96111' ],
            [ 'IdRegla' => 34, 'CodigoCpms' => '96116' ],
            [ 'IdRegla' => 35, 'CodigoCpms' => '96118' ],
            [ 'IdRegla' => 36, 'CodigoCpms' => '97001' ],
            [ 'IdRegla' => 37, 'CodigoCpms' => '97003' ],
            [ 'IdRegla' => 38, 'CodigoCpms' => '99173' ],
            [ 'IdRegla' => 39, 'CodigoCpms' =>	'99199.01' ],
            [ 'IdRegla' => 40, 'CodigoCpms' => '99203' ],
            [ 'IdRegla' => 41, 'CodigoCpms' => '99204' ],
            [ 'IdRegla' => 42, 'CodigoCpms' => '99206' ],
            [ 'IdRegla' => 43, 'CodigoCpms' => '99207' ],
            [ 'IdRegla' => 44, 'CodigoCpms' => '99208' ],
            [ 'IdRegla' => 45, 'CodigoCpms' => '99209' ],
            [ 'IdRegla' => 46, 'CodigoCpms' => '99210' ],
            [ 'IdRegla' => 47, 'CodigoCpms' => '99211' ],
            [ 'IdRegla' => 48, 'CodigoCpms' => '99214' ],
            [ 'IdRegla' => 49, 'CodigoCpms' => '99215' ],
            [ 'IdRegla' => 50, 'CodigoCpms' =>	'99215.01' ],
            [ 'IdRegla' => 51, 'CodigoCpms' =>	'99215.02' ],
            [ 'IdRegla' => 52, 'CodigoCpms' => '99252' ],
            [ 'IdRegla' => 53, 'CodigoCpms' => '99349' ],
            [ 'IdRegla' => 54, 'CodigoCpms' => '99381' ],
            [ 'IdRegla' => 55, 'CodigoCpms' => '99382' ],
            [ 'IdRegla' => 56, 'CodigoCpms' => '99383' ],
            [ 'IdRegla' => 57, 'CodigoCpms' => '99384' ],
            [ 'IdRegla' => 58, 'CodigoCpms' => '99401' ],
            [ 'IdRegla' => 59, 'CodigoCpms' =>	'99401.05' ],
            [ 'IdRegla' => 60, 'CodigoCpms' =>	'99401.29' ],
            [ 'IdRegla' => 61, 'CodigoCpms' =>	'99402.04' ],
            [ 'IdRegla' => 62, 'CodigoCpms' =>	'99402.05' ],
            [ 'IdRegla' => 63, 'CodigoCpms' =>	'99402.09' ],
            [ 'IdRegla' => 64, 'CodigoCpms' =>	'99403.01' ],
            [ 'IdRegla' => 65, 'CodigoCpms' => '99412' ],
            [ 'IdRegla' => 66, 'CodigoCpms' => '99489' ],
            [ 'IdRegla' => 67, 'CodigoCpms' =>	'99499.01' ],
            [ 'IdRegla' => 68, 'CodigoCpms' =>	'99499.03' ],
            [ 'IdRegla' => 69, 'CodigoCpms' =>	'99499.08' ],
            [ 'IdRegla' => 70, 'CodigoCpms' =>	'99499.09' ],
            [ 'IdRegla' => 71, 'CodigoCpms' =>	'99499.10' ],
            [ 'IdRegla' => 72, 'CodigoCpms' =>	'99499.11' ],
            [ 'IdRegla' => 73, 'CodigoCpms' =>	'99499.12' ],
            [ 'IdRegla' => 74, 'CodigoCpms' => '99509' ],
            [ 'IdRegla' => 75, 'CodigoCpms' => '99510' ],
            [ 'IdRegla' => 76, 'CodigoCpms' => 'C0011' ],
            [ 'IdRegla' => 77, 'CodigoCpms' => 'D0140' ],
            [ 'IdRegla' => 78, 'CodigoCpms' => 'D0150' ],
            [ 'IdRegla' => 79, 'CodigoCpms' => 'D3110' ],
            [ 'IdRegla' => 80, 'CodigoCpms' => 'D3120' ],
            [ 'IdRegla' => 81, 'CodigoCpms' => 'D3220' ],
            [ 'IdRegla' => 82, 'CodigoCpms' => 'D3221' ],
            [ 'IdRegla' => 83, 'CodigoCpms' => 'D3230' ],
            [ 'IdRegla' => 84, 'CodigoCpms' => 'D3240' ],
            [ 'IdRegla' => 85, 'CodigoCpms' => 'D3310' ],
            [ 'IdRegla' => 86, 'CodigoCpms' => 'D3311' ],
            [ 'IdRegla' => 87, 'CodigoCpms' => 'D3320' ],
            [ 'IdRegla' => 88, 'CodigoCpms' => 'D3330' ],
            [ 'IdRegla' => 89, 'CodigoCpms' => 'D3331' ],
            [ 'IdRegla' => 90, 'CodigoCpms' => 'D3346' ],
            [ 'IdRegla' => 91, 'CodigoCpms' => 'D3347' ],
            [ 'IdRegla' => 92, 'CodigoCpms' => 'D3348' ],
            [ 'IdRegla' => 93, 'CodigoCpms' => 'D3351' ],
            [ 'IdRegla' => 94, 'CodigoCpms' => 'D3353' ],
            [ 'IdRegla' => 95, 'CodigoCpms' => 'D4355' ],
            [ 'IdRegla' => 96, 'CodigoCpms' => 'D9952' ],
            [ 'IdRegla' => 97, 'CodigoCpms' => 'E2395' ],
            [ 'IdRegla' => 98, 'CodigoCpms' => 'E2396' ],
            [ 'IdRegla' => 99, 'CodigoCpms' => 'E2399' ],
            [ 'IdRegla' => 100, 'CodigoCpms' => 'E3321' ],
        ];

    }
}
