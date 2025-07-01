<?php

namespace Modules\Susalud\Services;

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use \Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

class MigrateService
{
    public function exec()
    {
        

        $config = $this->loadConfig();



    }

    private function loadConfig()
    {
        // cargar execel que tiente las tablas de configuracion para creacion de tablas y campos
        $dbUpdate = "D:\susalud\BDUPDATE.xlsx";

        if (!file_exists($dbUpdate)) {
            throw new \Exception("El archivo de configuración no existe: $dbUpdate");
        }

        // Cargar el archivo Excel
        $spreadsheet = IOFactory::load($dbUpdate);

        // Obtener listado de hojas
        $sheetNames = $spreadsheet->getSheetNames();

        $requiredSheets = [
            "HOMOTABLASCATALOGO",
            "HOMOCAMPOSCATALOGO",
        ];

        // validar que las hojas requeridas existan
        foreach ($requiredSheets as $sheet) {
            if (!in_array($sheet, $sheetNames)) {
                throw new \Exception("La hoja requerida no existe: $sheet");
            }
        }

        $tables = $this->getDataFromSheet($spreadsheet, "HOMOTABLASCATALOGO");
        $columns = $this->getDataFromSheet($spreadsheet, "HOMOCAMPOSCATALOGO");


        $structs = [];
        foreach( $tables as $table) {
            $name = $table['NO_TABCATA'];
            $tableColumns = $columns->where('CO_TABCATA', $table['CO_TABCATA']);
            $cols = $tableColumns->map(function ($col) {

                $originalLen = $col['DE_LENCAM']?? null;
                $originalType = $col['DE_TIPODATO'] ? strtoupper($col['DE_TIPODATO']): null;

                $name = $col['DE_CAMTAB'];
                $type = $this->getColType($originalType);
                $nullable = true;
                $parameters = [];

                if(!empty($originalLen)) {
                    if($originalType === 'CADENA') {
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

            $structs[] = [
                'name' => $name,
                'columns' => $cols,
            ];
        }

        foreach ($structs as $struct) {
            $this->migrateStruct($struct);
        }
    }

    private function migrateStruct(array $struct)
    {
        Schema::create('susalud.'.$struct['name'], function (Blueprint $tableBlueprint) use ($struct) {
            $tableBlueprint->bigIncrements('id'); // Por defecto, puedes personalizar

            foreach ($struct['columns'] as $col) {
                $column = $tableBlueprint->addColumn(
                    $col['type'],
                    $col['name'],
                    $col['parameters'] ?? []
                );

                if (!empty($col['nullable'])) {
                    $column->nullable();
                }
            }
            $tableBlueprint->timestamps(); // Agrega created_at y updated_at
        });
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

    private function getDataFromSheet(Spreadsheet $spreadsheet, string $sheetName): Collection
    {
        $data = [];

        $sheet = $spreadsheet->getSheetByName($sheetName);
        $rows = $sheet->toArray(null, true, true, true);

        $headers = array_shift($rows);
        $headers = array_map('trim', $headers); // Limpia espacios

        foreach ($rows as $row) {
            $assoc = [];
            foreach ($headers as $colKey => $headerName) {
                $assoc[$headerName] = $row[$colKey] ?? null;
            }
            $data[] = $assoc;
        }

        return collect($data);
    }
}