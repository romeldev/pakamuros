<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Susalud\Database\Seeders\CatalogoSeeder;

class CREATECATALOGOSTABLES extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $tables = DB::table('SUSALUD_HOMOTABLASCATALOGO')->get();
        $columns = DB::table('SUSALUD_HOMOCAMPOSCATALOGO')->get();

        $tableStructs = $tables->map(function ($table) use ($columns) {
            $tableName = $table->NO_TABCATA;
            $tableCode = $table->CO_TABCATA;
            return [
                'name' => $tableName,
                'columns' => $this->getColumnsForTable($tableCode, $columns),
            ];
        })->toArray();


        foreach ($tableStructs as $struct) {
            Schema::create('SUSALUD_'.$struct['name'], function (Blueprint $table) use ($struct) {
                $table->id('ID'); // Por defecto, puedes personalizar

                foreach ($struct['columns'] as $col) {
                    $column = $table->addColumn(
                        $col['type'],
                        $col['name'],
                        $col['parameters'] ?? []
                    );

                    if (!empty($col['nullable'])) {
                        $column->nullable();
                    }
                }

                $table->timestamp('CREATED_AT', 7)->nullable();
                $table->timestamp('UPDATED_AT', 7)->nullable();
            });
        }

        ( new CatalogoSeeder())->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $tables = DB::table('SUSALUD_HOMOTABLASCATALOGO')->get();
        
        foreach ($tables as $table) {
            Schema::dropIfExists('SUSALUD_'.$table->NO_TABCATA);
        }
    }

    private function getColType(string $originalType): string
    {
        switch ($originalType) {
            case 'CADENA':
                return 'string';
            case 'NUMERO':
                return 'integer';
            default:
                throw new \Exception("Tipo de dato no soportado: $originalType");
        }
    }

    private function getColumnsForTable(string $tableCode, $columns)
    {
        return $columns->where('CO_TABCATA', $tableCode)->map(function ($col) {
            $originalLen = $col->DE_LENCAM ?? null;
            $originalType = $col->DE_TIPODATO ? strtoupper($col->DE_TIPODATO) : null;

            $name = $col->DE_CAMTAB;
            $type = $this->getColType($originalType);
            $nullable = true;
            $parameters = [];

            if (!empty($originalLen)) {
                if ($originalType === 'CADENA') {
                    $parameters['length'] = (int) $originalLen;
                }
            }

            return [
                'type' => $type,
                'name' => $name,
                'nullable' => $nullable,
                'parameters' => $parameters,
            ];
        })->values()->toArray();
    }
}
