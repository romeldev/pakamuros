<?php

namespace Modules\Susalud\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Modules\Susalud\Services\MigrateService;

class TestController extends Controller
{
    protected MigrateService $migrateService;

    public function __construct(MigrateService $migrateService)
    {
        $this->migrateService = $migrateService;
    }

    public function __invoke(Request $request)
    {
        $this->migrateService->exec();

        dd('Migración ejecutada correctamente!');

        $structTable = [
            "name" => "misproductos",
            "columns" => [
                [
                    "name" => "nombre",
                    "type" => "string",
                    "nullable" => false,
                    "parameters" => [
                        "length" => 50
                    ]
                ],
                [
                    "name" => "precio",
                    "type" => "decimal",
                    "parameters" => [
                        "total" => 8,
                        "places" => 2
                    ]
                ],
                [
                    "name" => "descripcion",
                    "type" => "text",
                    "nullable" => true
                ],
            ],
        ];
        
        

        Schema::create('susalud.'.$structTable['name'], function (Blueprint $tableBlueprint) use ($structTable) {
            $tableBlueprint->bigIncrements('id'); // Por defecto, puedes personalizar

            foreach ($structTable['columns'] as $col) {
                // $type = $col['type'];
                // $name = $col['name'];

                // $column = $tableBlueprint->$type($name, $col['length'] ?? null);

                // // Opcional: aplicar precision/scale para decimales
                // if ($type === 'decimal') {
                //     $precision = $col['precision'] ?? 8;
                //     $scale = $col['scale'] ?? 2;
                //     // $column = $tableBlueprint->decimal($name, $precision, $scale);
                // }

                // // Nullable
                // if (!empty($col['nullable'])) {
                //     $column->nullable();
                // }

                $column = $tableBlueprint->addColumn(
                    $col['type'],
                    $col['name'],
                    $col['parameters'] ?? []
                );

                // Nullable
                if (!empty($col['nullable'])) {
                    $column->nullable();
                }


            }

            $tableBlueprint->timestamps(); // Agrega created_at y updated_at
        });

        dd("tabla creada");
    }


}
