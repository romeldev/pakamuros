<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\Imports\ReadImport;
use Maatwebsite\Excel\Facades\Excel;

class CreateRefEstabsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

        Schema::create('RefEstabs', function (Blueprint $table) {
            $table->id('IdEstab');
            $table->string('IdRegistro')->nullable();
            $table->string('NombreEstablecimiento')->nullable();
            $table->string('UbigueoEstablecimiento')->nullable();
            $table->string('CodigoDisa')->nullable();
            $table->string('Disa')->nullable();
            $table->string('CodigoRed')->nullable();
            $table->string('Red')->nullable();
            $table->string('CodigoMicroRed')->nullable();
            $table->string('MicroRed')->nullable();
            $table->string('CodigoUnico')->nullable();
            $table->string('CodigoSector')->nullable();
            $table->string('DescripcionSector')->nullable();
            $table->string('Departamento')->nullable();
            $table->string('Provincia')->nullable();
            $table->string('Distrito')->nullable();
            $table->string('CategoriaEstablecimiento')->nullable();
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
        Schema::dropIfExists('RefEstabs');
    }

    public function seed()
    {

        dd(__DIR__ . '/../Seeder/data/MAESTRO_EESS.xlsx');
        
        $path = realpath(__DIR__ . '/../Seeder/data/MAESTRO_EESS.xlsx');
        // $path = realpath(base_path('Modules\Refcon\Database\Seeders\data\MAESTRO_EESS.xlsx'));

        dd($path);

        $data = Excel::toCollection(new ReadImport(), $path)[0];
        // $data = Excel::toCollection(new ReadImport(), base_path('Modules\Refcon\Database\Seeders\data\MAESTRO_EESS.xlsx'))[0];

        $data = collect($data)->map(function($row) {
            $codigo_unico= $row['codigo_unico']? strval($row['codigo_unico']): null;
            if($codigo_unico!==null){
                $codigo_unico = fill($row['codigo_unico'], '0', 5);
            }

            return [
                'IdRegistro' => $row['id_establecimiento']? strval($row['id_establecimiento']): null,
                'NombreEstablecimiento' => $row['nombre_establecimiento']? strval($row['nombre_establecimiento']): null,
                'UbigueoEstablecimiento' => $row['ubigueo_establecimiento']? strval($row['ubigueo_establecimiento']): null,
                'CodigoDisa' => $row['codigo_disa']? strval($row['codigo_disa']): null,
                'Disa' => $row['disa']? strval($row['disa']): null,
                'CodigoRed' => $row['codigo_red']? strval($row['codigo_red']): null,
                'Red' => $row['red']? strval($row['red']): null,
                'CodigoMicroRed' => $row['codigo_microred']? strval($row['codigo_microred']): null,
                'MicroRed' => $row['microred']? strval($row['microred']): null,
                'CodigoUnico' => $codigo_unico,
                'CodigoSector' => $row['codigo_sector']? strval($row['codigo_sector']): null,
                'DescripcionSector' => $row['descripcion_sector']? strval($row['descripcion_sector']): null,
                'Departamento' => $row['departamento']? strval($row['departamento']): null,
                'Provincia' => $row['provincia']? strval($row['provincia']): null,
                'Distrito' => $row['distrito']? strval($row['distrito']): null,
                'CategoriaEstablecimiento' => $row['categoria_establecimiento']? strval($row['categoria_establecimiento']): null,
            ];
        });


        $chunks = $data->chunk(100);
        foreach ($chunks as $chunk)
        {
            DB::table('RefEstabs')->insert($chunk->toArray());
        }

        
    }
}
