<?php

namespace App\Exports;

use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;

class BienContenedorOxigenoExport implements FromCollection
{
    protected $contenedores;

    public function __construct(Collection $contenedores)
    {
        $this->contenedores = $contenedores;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $rpta = array();

        $rpta[] = collect([
            "tipo_contenedor" => "TIPO CONTENEDOR",
            "marca" => "MARCA",
            "material" => "MATERIAL",
            "serie" => "SERIE",
            "id_tipo_propietario" => "TIPO PROPIETARIO",
            "ubicacion" => "UBICACIÓN",
            "capacidad" => "CAPACIDAD (m3)",
            "capacidad_produccion" => "CAPACIDAD PROD (m3/h)",
            "disponibilidad" => "DISPONIBILIDAD (m3)",
            'valvula' => 'VÁLVULA',
            'regulador' => 'REGULADOR',
            'manometro' => 'MANOMETRO',
            'flujometro' => 'FLUJÓMETRO',
            'frasco_humidificador' => 'FRASCO HUMIDIFICADOR',
            'carro_portable' => 'CARRO PORTABLE',
        ]);

        foreach ($this->contenedores as $contenedor) {
            $rpta[] = collect([
                "tipo_contenedor" => $contenedor->tipo_contenedor->descripcion,
                "marca" => $contenedor->marca->descripcion,
                "material" => $contenedor->material,
                "serie" => $contenedor->serie,
                "id_tipo_propietario" => $contenedor->tipo_propietario->descripcion,
                "ubicacion" => $contenedor->ubicacion_actual,
                "capacidad" => ($contenedor->id_tipo_contenedor != 4)?$contenedor->capacidad:0,
                "capacidad_produccion" => ($contenedor->id_tipo_contenedor == 4)?$contenedor->capacidad_produccion:0,
                "disponibilidad" => ($contenedor->id_tipo_contenedor != 4)?$contenedor->disponibilidad:0,
                'valvula' => $contenedor->valvula,
                'regulador' => $contenedor->regulador,
                'manometro' => $contenedor->manometro,
                'flujometro' => $contenedor->flujometro,
                'frasco_humidificador' => $contenedor->frasco_humidificador,
                'carro_portable' => $contenedor->carro_portable,
            ]);
        }
        return collect($rpta);
    }
}
