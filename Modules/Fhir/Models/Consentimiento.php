<?php

namespace Modules\Fhir\Models;

use App\Models\ModelSIGH;

class Consentimiento extends ModelSIGH {

    protected $table = "Consentimientos";

    protected $primaryKey = 'IdConsentimiento';

    const TIPO_ENVIO_RENHICE = 'ENVIO_RENHICE';

    const AUTORIZANTE_PACIENTE = 'PACIENTE';
    const AUTORIZANTE_APODERADO = 'APODERADO';

    protected $fillable = [
        'Tipo',
        'Fecha', // fecha de registro
        'IdPaciente',
        'IdAtencion',
        'IdEmpleado',

        'TipoAutorizante',
        'IdTipoDocumento',
        'NroDocumento',
        'Nombres',
        'Apellidos',
        'Extra',
        'Huella',
    ];

    protected $casts = [
        'Fecha' => 'datetime',
        'IdPaciente' => 'integer',
        'IdAtencion' => 'integer',
        'IdEmpleado' => 'integer',
        'IdTipoDocumento' => 'integer',
        'Extra' => 'array',
        'Huella' => 'string',
    ];

    public function saveData($request)
    {
        $this->Tipo = self::TIPO_ENVIO_RENHICE;
        $this->Fecha = $request->Fecha;
        $this->IdPaciente = $request->IdPaciente;
        $this->IdAtencion = $request->IdAtencion;
        $this->IdEmpleado = auth()->id();

        $this->TipoAutorizante = $request->TipoAutorizante;
        $this->IdTipoDocumento = $request->IdTipoDocumento;
        $this->NroDocumento = $request->NroDocumento;
        $this->Nombres = $request->Nombres;
        $this->Apellidos = $request->Apellidos;
        $this->Respuesta = $request->Respuesta;
        $extra['Observaciones'] = $request->Observaciones;
        $this->Huella = $request->Huella;
        $this->Extra = $extra;
        $this->save();

        return $this;
    }

}
