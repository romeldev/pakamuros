<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Maestra\Distrito;

class ReferenciaPaciente extends ModelBase {

    protected $table = 'RefReferenciasPacientes';

    protected $primaryKey = 'IdReferenciaPaciente';

    public $timestamps = false;

    protected $fillable = [
        'IdReferencia',
        'IdPaciente',
        'IdTipoDocumento',
        'NroDocumento',
        'NroHistoria',
        'ApellidoMaterno',
        'ApellidoPaterno',
        'Nombres',
        'IdTipoSexo',
        'FechaNacimiento',
        'Direccion',
        'IdDistritoActual',
        'IdDistritoReniec',
        'Celular',
        'IdSiaSis',
        'IdFinanciador',
        'IdTipoSeguro',
        'NroSeguro',
        'FechaVencimiento',
    ];

    protected $casts = [
        'IdReferencia' => 'integer',
        'IdPaciente' => 'integer',
        'IdTipoDocumento' => 'integer',
        'IdTipoSexo' => 'integer',
        'FechaNacimiento' => 'datetime',
        'IdDistritoActual' => 'integer',
        'IdDistritoReniec' => 'integer',
        'IdSiaSis' => 'integer',
        'IdFinanciador' => 'integer',
        'IdTipoSeguro' => 'integer',
        'FechaVencimiento' => 'datetime',
    ];

    public function distritoActual()
    {
        return $this->belongsTo(Distrito::class, 'IdDistritoActual', 'IdDistrito')->withDefault();
    }

    public function distritoReniec()
    {
        return $this->belongsTo(Distrito::class, 'IdDistritoReniec', 'IdDistrito')->withDefault();
    }

    public function tipoSexo()
    {
        return $this->belongsTo(TipoSexo::class, 'IdTipoSexo', 'IdTipoSexo')->withDefault();
    }

    public function financiador()
    {
        return $this->belongsTo(Financiador::class, 'IdFinanciador', 'IdFinanciador')->withDefault();
    }

    public function getApellidosNombresAttribute()
    {
        return trim(implode(" ", [
            $this->ApellidoPaterno,
            $this->ApellidoMaterno,
            $this->Nombres,
        ]));
    }

    public function getEdadTextDetailAttribute()
    {
        $fechaNacimiento = $this->FechaNacimiento;
        $fecha = $this->FechaHora;
        $edad = $fechaNacimiento->diff($fecha);
        $edadText = '';
        if ($edad->y > 0) {
            $edadText .= $edad->y . ' Año(s) ';
        }
        if ($edad->m > 0) {
            $edadText .= $edad->m . ' Mes(es) ';
        }
        if ($edad->d > 0) {
            $edadText .= $edad->d . ' día(s) ';
        }
        return trim($edadText);
    }

}

