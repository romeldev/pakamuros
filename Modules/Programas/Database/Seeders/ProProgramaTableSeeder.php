<?php

namespace Modules\Programas\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\Programas\Models\Programa;

class ProProgramaTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $data = $this->data();

        DB::unprepared('SET IDENTITY_INSERT '.Programa::tableName().' ON');
        foreach($data as $row)
        {
            Programa::updateOrCreate(
                [ 'IdPrograma' => $row['IdPrograma'] ],
                $row
            );
        }
        DB::unprepared('SET IDENTITY_INSERT '.Programa::tableName().' OFF');
    }

    public function data()
    {
        return [
            [ 'IdPrograma' => 1, 'Nombre' => 'Materno' ],
            [ 'IdPrograma' => 2, 'Nombre' => 'Cred' ],
        ];
    }
}
