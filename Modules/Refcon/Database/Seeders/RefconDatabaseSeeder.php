<?php

namespace Modules\Refcon\Database\Seeders;

use App\SIGH\Models\SIS\TipoDocumento;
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
        ]);
    }
}
