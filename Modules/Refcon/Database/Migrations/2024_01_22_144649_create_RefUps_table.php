<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ReadImport;

class CreateRefUpsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RefUps', function (Blueprint $table) {
            $table->id('IdUps');
            $table->string('Codigo');
            $table->string('Descripcion');
            $table->boolean('Hosp');
            $table->boolean('Proc');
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
    }


    public function seed()
    {
        $data = $this->data();
        // DB::unprepared('SET IDENTITY_INSERT RefUps ON');
        $chunks = array_chunk($data, 100);
        foreach ($chunks as $chunk) {
            DB::table('RefUps')->insert($chunk);
        }
        // DB::unprepared('SET IDENTITY_INSERT RefUps OFF');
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
