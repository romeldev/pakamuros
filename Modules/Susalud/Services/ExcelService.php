<?php

namespace Modules\Susalud\Services;

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use \Illuminate\Support\Collection;

class ExcelService
{
    protected Spreadsheet $spreadsheet;

    public function __construct(string $path)
    {
        if($path) {
            $this->load($path);
        }
    }

    public function load(string $path): void
    {
        if (!file_exists($path)) {
            throw new \Exception("El archivo no existe: $path");
        }

        $this->spreadsheet = IOFactory::load($path);
    }

    public function getSheetByName(string $sheetName, bool $withHeader = false, bool $withCreatedAt = false ): ?Collection
    {
        if(!$this->spreadsheet->sheetNameExists($sheetName)) {
            throw new \Exception("La hoja no existe: $sheetName");
        }

        $sheet = $this->spreadsheet->getSheetByName($sheetName);

        $data = $sheet->toArray(null, true, true, true);

        if($withHeader) {
            $header = array_shift($data);
            $data = array_map(function($row) use ($header, $withCreatedAt) {
                $row =  array_combine($header, $row);
                $row['CREATED_AT'] = now();
                return $row;
            }, $data);
        }

        return collect($data);
    }

    public function getSheetNames(): array
    {
        return $this->spreadsheet->getSheetNames();
    }

    public function getSpreadsheet(): Spreadsheet
    {
        return $this->spreadsheet;
    }
}