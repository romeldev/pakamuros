<?php

namespace Modules\Refcon\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;

class RefconDatabaseSeeder extends Seeder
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
            TipoDocumentoTableSeeder::class,
            EspecialidadTableSeeder::class,
            MotivoReferenciaTableSeeder::class,
            CondicionPacienteTableSeeder::class,
            TipoTransporteTableSeeder::class,
            ProfesionTableSeeder::class,
            ColegioTableSeeder::class,
            TipoSexoTableSeeder::class,
            FinanciadorTableSeeder::class,
            TipoSeguroTableSeeder::class,
           
            UnidadTiempoTableSeeder::class,
            TipoAtencionTableSeeder::class,
            TipoEnvioTableSeeder::class,
            TipoRegistroTableSeeder::class,
            TipoDxTableSeeder::class,
            EstadoReferenciaTableSeeder::class,

            EstadoReferenciaColorTableSeeder::class,
        ]);
    }
}
