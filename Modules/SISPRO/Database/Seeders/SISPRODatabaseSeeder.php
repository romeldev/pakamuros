<?php

namespace Modules\SISPRO\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;

class SISPRODatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        // $this->call("OthersTableSeeder");

        $this->call([
            DisaTableSeeder::class,
            ComponenteTableSeeder::class,
            SexoTableSeeder::class,
            TipoAtencionTableSeeder::class,
            CondicionMaternaTableSeeder::class,
            ModalidadAtencionTableSeeder::class,

            OrigenPersonalTableSeeder::class,
            LugarAtencionTableSeeder::class,
            DestinoAseguradoTableSeeder::class,
            TipoPersonalTableSeeder::class,
            TipoDocumentoTableSeeder::class,
            GrupoFocalizadoTableSeeder::class,
            EspecialidadTableSeeder::class,
            InstitucionSeguroTableSeeder::class,
            UpsTableSeeder::class,
            EtniaTableSeeder::class,
            CategoriaEessTableSeeder::class,
            GrupoRiesgoTableSeeder::class,
            UdrTableSeeder::class,
            IieeTableSeeder::class,
            NivelIeTableSeeder::class,
            GradoIeTableSeeder::class,
            TurnoIeTableSeeder::class,

            ServicioTableSeeder::class,
            DiagnosticoTableSeeder::class,
            InsumoTableSeeder::class,
            MedicamentoTableSeeder::class,

            CptTableSeeder::class,
            CpmsTableSeeder::class,
        ]);
    }
}
