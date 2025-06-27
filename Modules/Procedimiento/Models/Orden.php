<?php

namespace Modules\Procedimiento\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Medico;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Common\Servicio;
use Modules\Firma\Models\Doc;
use Modules\Reporte\Traits\ReporteInformeProcedimiento;

class Orden extends ModelBase {

    use ReporteInformeProcedimiento;

    protected $table = 'SISJAEN.dbo.ProcOrdenes';

    protected $primaryKey = 'IdOrden';
    public $timestamps = false;


    protected $fillable = [
        'IdAtencion',
        'IdTipoServicio',
        'IdServicioSolicita',
        'IdMedicoSolicita',
        'IdPaciente',
        'NroDocumento',
        'ApellidoPaterno',
        'ApellidoMaterno',
        'Nombres',
        'IdReceta',
        'IdEvolucion',
        'IdServicioAtiende',
        'IdMedicoAtiende',
        'DescripcionMotivo',
        'DescripcionProcedimiento',
        'DescripcionResultado',
        'Recomendaciones',
        'FechaRegistro',
        'IdUsuario',
    ];

    protected $casts = [
        'FechaRegistro' => 'datetime',
        'IdAtencion' => 'integer',
    ];

    public function getNombreCompletoAttribute()
    {
        $apellidoPaterno    = $this->ApellidoPaterno ?? "";
        $apellidoMaterno    = $this->ApellidoMaterno ?? "";
        $nombres            = $this->Nombres ?? "";

        return trim("$apellidoPaterno $apellidoMaterno $nombres");
    }

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion');
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'IdPaciente', 'IdPaciente');
    }

    public function servicioSolicita()
    {
        return $this->belongsTo(Servicio::class, 'IdServicioSolicita', 'IdServicio')->withDefault();
    }

    public function medicoSolicita()
    {
        return $this->belongsTo(Medico::class, 'IdMedicoSolicita', 'IdMedico')->withDefault();
    }

    public function servicioAtiende()
    {
        return $this->belongsTo(Servicio::class, 'IdServicioAtiende', 'IdServicio')->withDefault();
    }

    public function medicoAtiende()
    {
        return $this->belongsTo(Medico::class, 'IdMedicoAtiende', 'IdMedico')->withDefault();
    }

    public function atencionProcedimiento()
    {
        return $this->belongsTo(AtencionProcedimiento::class, 'IdAtencion', 'IdAtencion');
    }

    public function docInformeProcedimiento()
    {
        return $this->hasOne(Doc::class, 'IdReporte', 'IdOrden')
            ->where('TipoReporte', Doc::INFORME_PROCEDIMIENTO)
            ->withDefault(['TipoReporte' => Doc::INFORME_PROCEDIMIENTO]);
    }

    public function saveDatosOrden($request){
        $this->fill($request->only([
            'DescripcionMotivo',
            'DescripcionProcedimiento',
            'DescripcionResultado',
            'Recomendaciones'
        ]))->save();
    }




}