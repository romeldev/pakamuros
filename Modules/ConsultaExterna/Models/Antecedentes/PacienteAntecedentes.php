<?php

namespace Modules\ConsultaExterna\Models\Antecedentes;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Empleado;
use Modules\ConsultaExterna\Models\Antecedentes\DetalleQuirurgico;

class PacienteAntecedentes extends ModelBase
{
    protected $table = 'PacienteAntecedentes';
    protected $primaryKey   = "IdPacienteAntecedente";
    public $timestamps      = false;

    protected $fillable = [
        'IdPaciente',
        'IdAtencion',
        'IdEmpleado',
        'IdTipoAntecedente',
        'Descripcion',
        'FechaCreacion',
        'MedicacionActual'
    ];

    public $casts = [
        'FechaCreacion' => 'date',
        'IdTipoAntecedente' => 'integer',
        'IdEmpleado' => 'integer',
        'IdAtencion' => 'integer',
        'IdPaciente' => 'integer',

    ];

    // public function detallePatologico()
    // {
    //     return $this->hasMany(DetallePatologico::class, 'IdPacienteAntecedente', 'IdPacienteAntecedente');
    // }
    // public function detallePatologico()
    // {
    //     return $this->hasOne(DetallePatologico::class, 'IdAntecedente'); // ajusta la FK si es diferente
    // }

    public function detallePatologico()
    {
        return $this->belongsTo(DetallePatologico::class, 'IdPacienteAntecedente', 'IdPacienteAntecedente')->withDefault();
    }
    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion')->withDefault();
    }
    public function detalleFamiliar()
    {
        return $this->belongsTo(DetalleFamiliar::class, 'IdPacienteAntecedente', 'IdPacienteAntecedente')->withDefault();
    }
    public function detalleQuirurgico()
    {
        return $this->belongsTo(DetalleQuirurgico::class, 'IdPacienteAntecedente', 'IdPacienteAntecedente')->withDefault();
    }
    public function detalleAlergia()
    {
        return $this->belongsTo(DetalleAlergia::class, 'IdPacienteAntecedente', 'IdPacienteAntecedente')->withDefault();
    }
    public function detalleGinecologico()
    {
        return $this->belongsTo(DetalleGinecologico::class, 'IdPacienteAntecedente', 'IdPacienteAntecedente')->withDefault();
    }
    public function detalleObstetrico()
    {
        return $this->belongsTo(DetalleObstetrico::class, 'IdPacienteAntecedente', 'IdPacienteAntecedente')->withDefault();
    }
    public function detalleNeuro()
    {
        return $this->belongsTo(DetalleNeuro::class, 'IdPacienteAntecedente', 'IdPacienteAntecedente')->withDefault();
    }
    public function empleados()
    {
        return $this->belongsTo(Empleado::class, 'IdEmpleado', 'IdEmpleado')->withDefault();
    }
}
