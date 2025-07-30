<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;
use App\SIGH\Models\Facturacion\CatalogoServicio;
use Awobaz\Compoships\Compoships;
use Carbon\Carbon;
use Modules\Emergencia\Events\EstanciaEvent;
use Modules\Enfermeria\Models\SignoVital;
use Modules\Obstetricia\Models\SignoVital as SignoVitalObstetricia;

class Estancia extends ModelSIGH {

    use Compoships;

    protected $table = 'AtencionesEstanciaHospitalaria';

    protected $primaryKey = 'IdEstanciaHospitalaria';

    public $timestamps = true;
    const CREATED_AT = 'CreatedAt';
    const UPDATED_AT = 'UpdatedAt';

    protected $fillable = [
        'Secuencia',
        'FechaOcupacion',
        'HoraOcupacion',
        'FechaDesocupacion',
        'HoraDesocupacion',
        'IdServicio',
        'IdCama',
        'DiasEstancia',
        'IdMedicoOrdena',
        'IdFacturacionServicio',
        'IdAtencion',
        'LlegoAlServicio',
        'idProducto',
        'IdMedicoOrdenaOrigen',
        'IdDiagnostico',
        'IdUsuarioAuditoria',

        // (new)
        'FechaRegistro',
    ];

    protected $casts = [
        'Secuencia' => 'integer',
        'FechaOcupacion' => 'date',
        'FechaDesocupacion' => 'date',
        'LlegoAlServicio' => 'boolean',

        'IdServicio' => 'integer',
        'IdCama' => 'integer',
        'IdMedicoOrdena' => 'integer',
        'IdFacturacionServicio' => 'integer',
        'IdAtencion' => 'integer',
        'idProducto' => 'integer',
        'IdMedicoOrdenaOrigen' => 'integer',
        'IdDiagnostico' => 'integer',
        'IdUsuarioAuditoria' => 'integer',

        'FechaRegistro' => 'datetime',
    ];

    protected $appends = [
        'IdMedicoEnvia',
        'IdMedicoRecibe',
        'FechaHoraOcupacion',
        'FechaHoraDesocupacion',
    ];

    public function factProducto()
    {
        return $this->hasOne(EstanciaFactProducto::class, 'IdEstanciaHospitalaria', 'IdEstancia')->withDefault();
    }

    public function evoluciones()
    {
        return $this->hasMany(Evolucion::class, ['IdAtencion', 'SecuenciaEstancia'], ['IdAtencion', 'Secuencia']);
    }

    public function signosVitales()
    {
        return $this->hasMany(SignoVital::class, 'IdEstanciaHospitalaria' );
    }
     public function signosVitalesObs()
    {
        return $this->hasMany(SignoVitalObstetricia::class, 'IdEstanciaHospitalaria' );
    }

    public function getIdEstanciaAttribute()
    {
        return $this->IdEstanciaHospitalaria;
    }
    public function setIdEstanciaAttribute($value)
    {
        return $this->attributes['IdEstanciaHospitalaria'] = $value;
    }

    public function setFechaHoraOcupacionAttribute($value)
    {
        if(!$value instanceof Carbon){
            $value = Carbon::parse($value);
        }

        $this->FechaOcupacion = $value->format('Y-m-d');
        $this->HoraOcupacion = $value->format('H:i');
    }

    public function getFechaHoraOcupacionAttribute()
    {
        if($this->FechaOcupacion) {
            if($this->HoraOcupacion) {
                return Carbon::parse($this->FechaOcupacion->format('d-m-Y') . ' ' . $this->HoraOcupacion);
            }else {
                return $this->FechaOcupacion;
            }
        }else {
            return null;
        }
    }

    public function getFechaHoraDesocupacionAttribute()
    {
        if($this->FechaDesocupacion) {
            if($this->HoraOcupacion) {
                return Carbon::parse($this->FechaDesocupacion->format('d-m-Y') . ' ' . $this->HoraDesocupacion);
            }else {
                return $this->FechaDesocupacion;
            }
        }else {
            return null;
        }
    }

    public function getIdMedicoEnviaAttribute()
    {
        return $this->IdMedicoOrdenaOrigen;
    }

    public function setIdMedicoEnviaAttribute($value)
    {
        $this->attributes['IdMedicoOrdenaOrigen'] = $value;
    }

    public function getIdMedicoRecibeAttribute()
    {
        return $this->IdMedicoOrdena;
    }

    public function setIdMedicoRecibeAttribute($value)
    {
        $this->attributes['IdMedicoOrdena'] = $value;
    }

    public function getRecibidoAttribute()
    {
        return $this->LlegoAlServicio;
    }

    public function setRecibidoAttribute($value)
    {
        $this->attributes['LlegoAlServicio'] = $value;
    }

    public function calDiasEstancia()
    {
        try {
            if($this->FechaOcupacion && $this->HoraOcupacion && $this->FechaDesocupacion && $this->HoraDesocupacion) {
                $horaFechaOcupacion = Carbon::parse($this->FechaOcupacion->format('d-m-Y').' '.$this->HoraOcupacion);
                $horaFechaDesocupacion = Carbon::parse($this->FechaDesocupacion->format('d-m-Y').' '.$this->HoraDesocupacion);
                $horas = $horaFechaDesocupacion->diffInHours($horaFechaOcupacion);
                // $dias = number_format($horas/24, 3);
                $dias = number_format($horas / 24, 2, '.', '');
                return $dias;
            }
            return 0;
        } catch (\Exception $e) {
            return 0;
        }

    }

    public function medicoEnvia()
    {
        return $this->belongsTo(Medico::class, 'IdMedicoEnvia', 'IdMedico')->withDefault();
    }

    public function medicoRecibe()
    {
        return $this->belongsTo(Medico::class, 'IdMedicoRecibe', 'IdMedico')->withDefault();
    }


    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'IdServicio', 'IdServicio')->withDefault();
    }

    public function cama()
    {
        return $this->belongsTo(Cama::class, 'IdCama', 'IdCama')->withDefault();
    }

    public function diagnostico()
    {
        return $this->belongsTo(Diagnostico::class, 'IdDiagnostico', 'IdDiagnostico')->withDefault();
    }

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion');
    }

    public function producto()
    {
        return $this->belongsTo(CatalogoServicio::class, 'idProducto', 'IdProducto');
    }
    

    public static function anterior($IdEstancia): ?Estancia
    {
        $estancia = Estancia::find($IdEstancia);
        $estanciaAnterior = Estancia::where('IdAtencion', $estancia->IdAtencion)
            ->where('Secuencia', $estancia->Secuencia-1)
            ->latest('Secuencia')
            ->first();

        return $estanciaAnterior;
    }


    public function saveData($request)
    {
        $isNew = !$this->IdEstancia;

        if($isNew) {
            $this->IdAtencion = $request->IdAtencion;
            $this->Secuencia = $this->Atencion->estancias()->max('Secuencia') + 1;
        }

        $this->FechaRegistro = $request->FechaRegistro;
        $this->IdServicio = $request->IdServicio;
        $this->IdMedicoEnvia = $request->IdMedicoEnvia;
        $this->IdProducto = $this->Servicio->IdProducto;
        $this->IdDiagnostico = $request->IdDiagnostico;
        $this->Recibido = false;
        $this->IdUsuarioAuditoria = auth()->id();
        $this->save();


        // TODO: cerrar estancia anterior (DESOCUPACION)

        // Actualizar servicioEgreso en la atencion (Nota: actualizar al momento de ocupar/recibir la estancia)
        // Liberar cama en la estancia anterior (Nota: liberar la cama al mometo de ocupar/recibir la estancia)
        if ($isNew) {
            Cama::desocupar($this->Atencion->IdPaciente);
        }
        // 🔔 Emitir evento cuando se guarda con éxito
        $pacienteNombre = $this->atencion->paciente->ApellidosNombres ?? 'Paciente desconocido';
        event(new EstanciaEvent($this->IdServicio, $this->IdMedicoEnvia, auth()->id(), 'success', $pacienteNombre));
        return $this;
    }

    public function deleteData()
    {
        $atencion = $this->atencion;

        // LIBERAR CAMA
        if($this->IdCama){
            $camasDesocupadas = Cama::desocupar($atencion->IdPaciente);
        }

        // ESTANCIA ANTERIOR
        $estanciaAnterior = $atencion->estancias()->firstWhere('Secuencia', $this->Secuencia-1);
        if($estanciaAnterior) {
            $estanciaAnterior->FechaDesocupacion = null;
            $estanciaAnterior->HoraDesocupacion = null;
            $estanciaAnterior->DiasEstancia = null;

            if($estanciaAnterior->Recibido && $estanciaAnterior->IdCama) {
                Cama::ocupar($estanciaAnterior->IdCama, $this->atencion->IdPaciente);
            }
            $estanciaAnterior->save();

            // Actualizar servicioEgreso en la atencion
            $atencion->update([
                'IdServicioEgreso' => $estanciaAnterior->IdServicio,
            ]);
        }

        $this->delete();
        return true;
    }

    public function ocupar($IdMedico)
    {
        $this->IdMedicoRecibe = $IdMedico;
        $this->Recibido = true;
        $this->FechaOcupacion = now()->format('Y-m-d');
        $this->HoraOcupacion = now()->format('H:i');
        $this->save();

        $estanciaPrevia = $this->Atencion->Estancias()->where('Secuencia', $this->Secuencia-1)->first();
        if($estanciaPrevia) {
            $estanciaPrevia->desocupar();
        }

        // Actualizar servicioEgreso en la atencion
        $this->Atencion->update([
            'IdServicioEgreso' => $this->IdServicio,
        ]);
    }

    public function desocupar()
    {
        $this->FechaDesocupacion = now()->format('Y-m-d');
        $this->HoraDesocupacion = now()->format('H:i');
        $this->save();
    }
}
