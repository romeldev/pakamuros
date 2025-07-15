<?php

namespace Modules\AnatoPatologia\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\AtencionDiagnostico;
use App\SIGH\Models\Common\Diagnostico;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Evolucion;
use App\SIGH\Models\Facturacion\CatalogoServicio;
use Modules\Firma\Models\Doc;

//CABECERA DE LA SOLCITUD
class Solicitudes extends ModelSIGH
{
    // Especificar la tabla asociada a este modelo
    protected $table = 'SIGH.dbo.AnatoSolicitudes';

    // Especificar el nombre de la clave primaria si no es "id"
    protected $primaryKey = 'IdSolicitud';

    // Desactivar las marcas de tiempo si no existen en la tabla
    public $timestamps = false;

    // Especificar los campos que se pueden asignar en masa
    protected $fillable = [
        'CodigoMuestra',
        'IdTipoSolicitud',
        'IdProcedimiento',
        'IdDiagnostico',
        'Cantidad',
        'IdAtencion',
        'Estado',
        'Correlativo',
        'FechaRegistro',
        'IdUsuario',
        'IdBiopsiaPieza',
        'IdEvolucion',
        'IdOrdenProcedimiento'
    ];

    protected $casts = [
        'IdTipoSolicitud' => 'integer',
        'IdAtencion' => 'integer',
        'FechaRegistro' => 'datetime',
        'IdProcedimiento' => 'integer',
        'IdDiagnostico' => 'integer',
        'IdBiopsiaPieza' => 'integer',
        'IdUsuario' => 'integer',
        'IdEvolucion' => 'integer',
        'IdOrdenProcedimiento' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdSolicitud,
                'text'  => $item->CodigoMuestra
            ];
        });
    }

    public function saveData($request)
    {
        $this->CodigoMuestra = $request->CodigoMuestra;
        $this->Estado = $request->Estado;
        $this->IdTipoSolicitud = $request->IdTipoSolicitud;
        $this->IdAtencion = $request->IdAtencion;
        $this->FechaRegistro = $request->FechaRegistro;
        $this->IdUsuario = $request->IdUsuario;
        $this->IdBiopsiaPieza = $request->IdBiopsiaPieza;

        $this->save();

        return $this;
    }

    public function deleteData()
    {
        return $this->delete();
        return true;
    }


    public function atencionAnato()
    {                                                   //actual            pk de la otra tabla
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion');
    }
    public function solicitudAnato()
    {                                                   //actual            pk de la otra tabla
        return $this->belongsTo(TipoSolicitud::class, 'IdTipoSolicitud', 'IdTipoSolicitud');
    }
    public function evolucionesAnato()
    {                                                   //actual            pk de la otra tabla
        return $this->belongsTo(Evolucion::class, 'IdEvolucion', 'IdEvolucion');
    }
    public function biopsiaPieza()
    {                                                   //actual            pk de la otra tabla
        return $this->belongsTo(TipoBiopsiaPieza::class, 'IdBiopsiaPieza', 'IdBiopsiaPieza');
    }
    public function usuario()
    {
        return $this->belongsTo(Empleado::class, 'IdUsuario', 'IdEmpleado');  // Relación con el modelo Empleado
    }
    public function procedimiento()
    {
        return $this->belongsTo(CatalogoServicio::class, 'IdProcedimiento', 'IdProducto');  // Relación con el modelo Empleado
    }

    public function firma()
    {
        return $this->hasOne(Doc::class, 'IdReporte', 'IdSolicitud')
            ->where('TipoReporte', Doc::SOLICITUD_ANATO)
            ->withDefault(['TipoReporte' => Doc::SOLICITUD_ANATO]);
    }

    public function detalleCervical()
    {
        return $this->hasOne(DetalleCervical::class, 'IdSolicitud', 'IdSolicitud');
    }
    public function detalleCitologia()
    {
        return $this->hasOne(DetalleCitologia::class, 'IdSolicitud', 'IdSolicitud');
    }
    public function detallesBiospia()
    {
        return $this->hasOne(DetalleBiopsia::class, 'IdSolicitud', 'IdSolicitud');
    }

    public function informe()
    {
        return $this->hasOne(Informes::class, 'IdSolicitud', 'IdSolicitud');
    }
    public function diagnosticos()
    {
        return $this->belongsTo(Diagnostico::class, 'IdDiagnostico', 'IdDiagnostico');
    }
    public function diagnostico()
    {
        return $this->belongsTo(AtencionDiagnostico::class, 'IdDiagnostico', 'IdAtencionDiagnostico');
    }
}
