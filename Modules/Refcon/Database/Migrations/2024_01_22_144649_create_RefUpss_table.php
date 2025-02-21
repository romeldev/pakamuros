<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ReadImport;

class CreateRefUpssTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RefUpss', function (Blueprint $table) {
            $table->string('Codigo');
            $table->string('Descripcion');
            $table->boolean('Hosp');
            $table->boolean('Proc');

            $table->primary('Codigo');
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
        Schema::dropIfExists('RefUps');

        Schema::dropIfExists('RefUpss');
    }


    public function seed()
    {
        $data = $this->data();
        // DB::unprepared('SET IDENTITY_INSERT RefUpss ON');
        $chunks = array_chunk($data, 100);
        foreach ($chunks as $chunk) {
            DB::table('RefUpss')->insert($chunk);
        }
        // DB::unprepared('SET IDENTITY_INSERT RefUpss OFF');
    }

    public function data()
    {
        $data = Excel::toCollection(new ReadImport(), base_path('Modules/Refcon/Database/Seeders/data/ups.xlsx'))[0];

        $items = $data->map(function($item) {
            return [
                'Codigo' => $item['codigo'],
                'Descripcion' => $item['descripcion'],
                'Hosp' => $item['hosp'],
                'Proc' => $item['proc'],
            ];
        })->values()->toArray();

        return $items;
    }
}
