<?php

namespace Modules\Emergencia\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;

class EmergenciaDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $this->call([
            // DietaTableSeeder::class,
            DietaConsistenciaTableSeeder::class,
            DietaTipoRacionTableSeeder::class,
            DietaTipo1TableSeeder::class,
            DietaTipo2TableSeeder::class,
            InterconsultaMotivoTableSeeder::class,
        ]);
    }
}
