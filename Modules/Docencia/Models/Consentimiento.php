<?php

namespace Modules\Docencia\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Common\PacienteRepresentante;
use App\SIGH\Models\Maestra\DocIdentidad;
use Awobaz\Compoships\Database\Eloquent\Relations\BelongsTo;
use Modules\Common\Models\Empleado;
use Modules\Common\Models\Servicio;
use Modules\Maestro\Models\TipoEdad;

class Consentimiento extends ModelBase {

    protected $table = 'DcConsentimientos';

    protected $primaryKey = 'IdConsentimiento';

    public $timestamps = false;

    const R_PACIENTE = 1;
    const R_PADRE = 2;
    const R_MADRE = 3;
    const R_LEGAL = 4;

    const TC_CONTINUADOR = 3;

    protected $fillable = [
        'IdAtencion',
        'IdServicio',
        'IdPaciente',
        'IdTipoDoc',
        'NroDoc',
        'IdTipoEdad',
        'Edad',
        'Fecha',
        'Hora',
        'TipoRepresentante',
        'IdTipoDocRepresentante',
        'NroDocRepresentante',
        'ApellidosNombreRepresentante',
        'Autorizado',
        'Video',
        'Audio',
        'Foto',
        'IdUsuario',
        'IdUsuarioModifica',
        'FechaRegistro',
        'FechaModifica',

    ];

    protected $casts = [
        'IdAtencion' => 'integer',
        'IdServicio' => 'integer',
        'IdPaciente' => 'integer',
        'IdTipoDoc' => 'integer',
        'IdTipoEdad' => 'integer',
        'Edad' => 'integer',
        'Fecha' => 'date',
        'TipoRepresentante' => 'integer',
        'IdTipoDocRepresentante' => 'integer',
        'Autorizado' => 'boolean',
        'Video' => 'boolean',
        'Audio' => 'boolean',
        'Foto' => 'boolean',
        'IdUsuario' => 'integer',
        'IdUsuarioModifica' => 'integer',
        'FechaRegistro' => 'date',
        'FechaModifica' => 'date',
    ];

    public static function tipoRepresentante()
    {
        return collect([
            (object)['value' => self::R_PACIENTE, 'text' => 'Paciente'],
            (object)['value' => self::R_PADRE, 'text' => 'Padre'],
            (object)['value' => self::R_MADRE, 'text' => 'Madre'],
            (object)['value' => self::R_LEGAL, 'text' => 'Representante Legal'],
        ]);
    }

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion');
    }

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'IdServicio', 'IdServicio');
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'IdPaciente', 'IdPaciente');
    }

    public function tipoDocumento()
    {
        return $this->belongsTo(DocIdentidad::class, 'IdTipoDoc','IdDocIdentidad');
    }

    public function tipoDocumentoRepresentante()
    {
        return $this->belongsTo(DocIdentidad::class, 'IdTipoDocRepresentante','IdDocIdentidad');
    }

    public function tipoEdad()
    {
        return $this->belongsTo(TipoEdad::class, 'IdTipoEdad', 'IdTipoEdad');
    }

    public function usuarioRegistra()
    {
        return $this->belongsTo(Empleado::class, 'IdUsuario', 'IdEmpleado');
    }

    public function usuarioModifica()
    {
        return $this->belongsTo(Empleado::class, 'IdUsuarioModifica', 'IdEmpleado');
    }

    public function saveData($request)
    {
        $this->IdAtencion = $request->IdAtencion;
        $this->IdServicio = $request->IdServicio;
        $this->IdPaciente = $request->IdPaciente;
        $this->IdTipoDoc = $this->Paciente->IdDocIdentidad;
        $this->NroDoc = $this->Paciente->NroDocumento;
        $this->IdTipoEdad = $request->IdTipoEdad;
        $this->Edad = $request->Edad;
        $this->Fecha = $request->Fecha;
        $this->Hora = $request->Hora;
        $this->TipoRepresentante = $request->TipoRepresentante;
        $this->IdTipoDocRepresentante = $request->IdTipoDocRepresentante;
        $this->NroDocRepresentante = $request->NroDocRepresentante;
        $this->ApellidosNombreRepresentante = $request->ApellidosNombreRepresentante;
        $this->Autorizado = $request->Autorizado;
        $this->Video = $request->Video;
        $this->Audio = $request->Audio;
        $this->Foto = $request->Foto;
        if($this->IdConsentimiento){
            $this->IdUsuarioModifica = userId();
            $this->FechaModifica = now();
        }else{
            $this->IdUsuario = userId();
            $this->FechaRegistro = now();
        }
        $this->save();
        return $this;

    }
    
}
