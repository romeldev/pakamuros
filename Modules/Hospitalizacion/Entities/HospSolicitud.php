<?php

namespace Modules\Hospitalizacion\Entities;

use App\Models\Admision\TipoEdad;
use App\Models\Atencion;
use App\Models\Paciente;
use App\Models\Servicio;
use App\SIGH\Models\Common\Cama;
use App\User;
use Illuminate\Database\Eloquent\Model;
use Modules\CentroQuirurgico\Models\SOPSolicitud;
use Modules\Firma\Models\Doc;
use Modules\Reporte\Traits\ReporteHosp;

class HospSolicitud extends Model
{   
    use ReporteHosp;
    protected $connection = 'sqlsrv';
    protected $dateFormat = "d-m-Y H:i:s";
    protected $table = "hosp_solicitudes";

    protected $fillable = [
        "especialista_id",
        "paciente_id",
        "servicio_id",
        "atencion_id",
        "tipo_edad_id",
        "edad",
        "fecha_hospitalizacion",
        "hora_hospitalizacion",
        "fecha_estimada_qx",
        "apoderado",
        // "cama",deprecated
        // "cama_id",deprecated
        "serv_dest_id",
        "telefono_apoderado",
        "observacion",
    ];
    protected $casts = [
        'fecha_hospitalizacion' => 'date:Y-m-d',
        'fecha_estimada_qx' => 'date:Y-m-d',
        'hora_hospitalizacion' => 'time:H:i:s',
        'serv_dest_id' => 'integer',
        'especialista_id' => 'integer',
        'paciente_id' => 'integer',
        'servicio_id' => 'integer',
        'atencion_id' => 'integer',
        'tipo_edad_id' => 'integer',
    ];

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'atencion_id')->withDefault();
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'paciente_id');
    }

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'servicio_id');
    }

    public function servicio_destino()
    {
        return $this->belongsTo(Servicio::class, 'serv_dest_id');
    }

    public function diagnosticosPivot()
    {
        return $this->hasMany(HospDiagnosticoSolicitud::class, 'solicitud_id');
    }

    public function especialista()
    {
        return $this->belongsTo(User::class, 'especialista_id');
    }

    public function tipo_edad()
    {
        return $this->belongsTo(TipoEdad::class, 'tipo_edad_id');
    }

    public function solicitudesSalaOperacion()
    {
        return $this->hasMany(SOPSolicitud::class, 'solicitud_hosp_id');
    }

    public function cama_sgh()
    {
        return $this->belongsTo(Cama::class, 'cama_id');
    }

    public function firma()
    {
        return $this->hasOne(Doc::class, 'IdReporte', 'id')
            ->where('TipoReporte', Doc::SOLICITUD_HOSP)
            ->withDefault(['TipoReporte' => Doc::SOLICITUD_HOSP]);
    }

    public function getEdadTextAttribute()
    {
        return $this->edad . ' ' . needle($this->tipo_edad)->Descripcion;
    }

    public function getCamaTextAttribute()
    {
        return isset($this->cama_sgh) ? trim(implode('-', [
            "CAMA ".$this->cama_sgh->Codigo,
            $this->cama_sgh->servicioUbicacionActual->Nombre,
        ])) : $this->cama;
    }

    public function saveData($data){
        $this->especialista_id = $data['EspecialistaId'] ?? auth()->id();
        $this->paciente_id = $data['PacienteId'];
        $this->servicio_id = $data['ServicioId'];
        $this->atencion_id = $data['AtencionId'];
        $this->tipo_edad_id = $data['TipoEdadId'];
        $this->edad = $data['Edad'];
        $this->fecha_hospitalizacion = $data['FechaHospitalizacion'];
        $this->hora_hospitalizacion = $data['HoraHospitalizacion'];
        $this->fecha_estimada_qx = $data['FechaEstimadaQx'];
        $this->apoderado = $data['Apoderado'];
        $this->serv_dest_id = $data['ServDestId'];
        $this->telefono_apoderado = $data['TelefonoApoderado'];
        $this->observacion = $data['Observacion'];
        $this->save();
        $diagnosticos = collect($data['Diagnosticos'])->map(function ($item) {
            return new HospDiagnosticoSolicitud([
                'diagnostico_id' => $item['IdDiagnostico']
            ]);
        });
        $this->diagnosticosPivot()->delete();
        $this->diagnosticosPivot()->saveMany($diagnosticos);
        $this->saveReporteSolicitudHosp();
        return $this;
    }
}
