<?php

namespace App\SIGH\SIGHModels\Common;

use App\Models\ModelSIGH;
use function App\SIGH\SIGHCommon\dd;

class SunasaPacienteHistorico extends ModelSIGH {

    protected $table = 'SunasaPacientesHistoricos';

    protected $primaryKey = 'idSunasaPacienteHistorico';

    protected $fillable = [
        'idPaciente',
        'CodigoIAFA',
        'idPaisTitular',
        'idTipoDocumentoTitular',
        'NroDocumentoTitular',
        'ApellidoCasada',
        'ValidacionRegIdentidad',
        'NroCarnetIdentidad',
        'EstadoDelSeguro',
        'IdAfiliacion',
        'ProductoYplan',
        'FechaInicioAfiliacion',
        'FechaFinalAfiliacion',
        'idRegimen',
        'CodigoEstablecimientoIAFA',
        'CodigoEstablecimientoRENAES',
        'idParentesco',
        'RUCempleador',
        'AnteriorIdTipoDocumentoAsegurado',
        'AnteriorNroDocumentoAsegurado',
        'DNIusarioOperacion',
        'idOperacion',
        'FechaEnvio',
        'SisSepelioParienteEncargado',
        'SisSepelioDni',
        'SisSepelioFnacimiento',
        'SisSepelioSexo',
        'SisNroAfiliacion',
        'YaNoTieneSeguro',
        'NuevoSeguro', //'No se graba en la tabla
    ];


    public function insertar()
    {
        $data = [
            'idPaciente' => $this->idPaciente,
            'CodigoIAFA' => $this->CodigoIAFA,
            'idPaisTitular' => $this->idPaisTitular,
            'idTipoDocumentoTitular' => $this->idTipoDocumentoTitular,
            'NroDocumentoTitular' => $this->NroDocumentoTitular,
            'ApellidoCasada' => $this->ApellidoCasada,
            'ValidacionRegIdentidad' => $this->ValidacionRegIdentidad,
            'NroCarnetIdentidad' => $this->NroCarnetIdentidad,
            'EstadoDelSeguro' => $this->EstadoDelSeguro,
            'IdAfiliacion' => $this->IdAfiliacion,
            'ProductoYplan' => $this->ProductoYplan,
            'FechaInicioAfiliacion' => $this->FechaInicioAfiliacion,
            'FechaFinalAfiliacion' => $this->FechaFinalAfiliacion,
            'idRegimen' => $this->idRegimen,
            'CodigoEstablecimientoIAFA' => $this->CodigoEstablecimientoIAFA,
            'CodigoEstablecimientoRENAES' => $this->CodigoEstablecimientoRENAES,
            'idParentesco' => $this->idParentesco,
            'RUCempleador' => $this->RUCempleador,
            'AnteriorIdTipoDocumentoAsegurado' => $this->AnteriorIdTipoDocumentoAsegurado,
            'AnteriorNroDocumentoAsegurado' => $this->AnteriorNroDocumentoAsegurado,
            'DNIusarioOperacion' => $this->DNIusarioOperacion,
            'idOperacion' => $this->idOperacion,
            'FechaEnvio' => $this->FechaEnvio,
            'SisSepelioParienteEncargado' => $this->SisSepelioParienteEncargado,
            'SisSepelioDni' => $this->SisSepelioDni,
            'SisSepelioFnacimiento' => $this->SisSepelioFnacimiento,
            'SisSepelioSexo' => $this->SisSepelioSexo,
            'SisNroAfiliacion' => $this->SisNroAfiliacion,
        ];
        dd($data);
    }
}
