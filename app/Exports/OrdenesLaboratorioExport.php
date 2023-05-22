<?php

namespace App\Exports;

use App\Models\OrdenLaboratorio;
use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class OrdenesLaboratorioExport implements FromCollection, WithHeadings
{
    protected $ordenesLaboratorio;

    

    public function __construct(Collection $ordenesLaboratorio)
    {
        $this->ordenesLaboratorio = $ordenesLaboratorio;
    }


    public function headings(): array
    {
        return [
            '#',
            'Tipo Referencia',
            'Codigo Referencia',
            'Estado',
            'FechaCreacion',
            'IdPaciente',
            'NroHistoriaClinica',
            'ApellidosNombres'
        ];
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return $this->ordenesLaboratorio;
    }
}
