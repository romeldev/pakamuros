<?php

namespace Modules\Refcon\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\Refcon\Models\TipoDx;

class TipoDxTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();


        DB::unprepared('SET IDENTITY_INSERT '.TipoDx::tableName().' ON');

        foreach ($this->data() as $row) {
            TipoDx::updateOrCreate(
                ['IdTipoDx' => $row['IdTipoDx']],
                $row
            );
        }

        DB::unprepared('SET IDENTITY_INSERT '.TipoDx::tableName().' OFF');
    }

    public function data()
    {
        return [
            [ 'IdTipoDx' => 1, 'Codigo' => 'D', 'Descripcion' => 'DEFINITIVO' ],
            [ 'IdTipoDx' => 2, 'Codigo' => 'P', 'Descripcion' => 'PRESUNTIVO' ],
            [ 'IdTipoDx' => 3, 'Codigo' => 'R', 'Descripcion' => 'REPETITIVO' ],
        ];
    }
}
