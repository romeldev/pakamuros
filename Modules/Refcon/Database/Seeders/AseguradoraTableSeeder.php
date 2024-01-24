<?php

namespace Modules\Refcon\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\Refcon\Models\Aseguradora;

class AseguradoraTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();


        DB::unprepared('SET IDENTITY_INSERT '.Aseguradora::tableName().' ON');

        Aseguradora::create([
            'IdAseguradora' => 3,
            'Descripcion' => 'SIS',
        ]);

        DB::unprepared('SET IDENTITY_INSERT '.Aseguradora::tableName().' OFF');
    }
}
