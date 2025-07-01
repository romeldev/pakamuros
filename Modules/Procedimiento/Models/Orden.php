<?php

namespace Modules\Procedimiento\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Diagnostico;
use App\SIGH\Models\Common\Medico;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Common\RecetaFarm;
use App\SIGH\Models\Common\Servicio;
use App\SIGH\Models\Maestra\ClasificacionDx;
use Modules\Facturacion\Models\CatalogoServicio;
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
        'IdFuenteFinanciamiento',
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

    public function procedimientos()
    {
        return $this->hasMany(OrdenProcedimiento::class, 'IdOrden', 'IdOrden');
    }

    public function diagnosticos()
    {
        return $this->hasMany(OrdenDiagnostico::class, 'IdOrden', 'IdOrden');
    }

    public function DiagnosticosIngresoProc()
    {
        return $this->hasMany(OrdenDiagnostico::class, 'IdOrden', 'IdOrden')->where('IdClasificacionDx', ClasificacionDx::EVOLUCION_MEDICA);
    }

    public function DiagnosticosEgresoProc()
    {
        return $this->hasMany(OrdenDiagnostico::class, 'IdOrden', 'IdOrden')->where('IdClasificacionDx', ClasificacionDx::EGRESO);
    }

    public function recetasFarm()
    {
        return $this->hasMany(RecetaFarm::class, 'IdOrdenProcedimiento', 'IdOrden');
    }

    /*public function procedimientos()
    {
        return $this->belongsToMany(CatalogoServicio::class, OrdenProcedimiento::class, 'IdOrden', 'IdProducto', 'IdOrden', 'IdProducto');
    }

    public function diagnosticos()
    {
        return $this->belongsToMany(Diagnostico::class, OrdenDiagnostico::class, 'IdOrden', 'IdDiagnostico', 'IdOrden', 'IdDiagnostico');
    }*/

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

    public function saveData($request){

        $this->IdAtencion = $request->IdAtencion;
        $this->IdTipoServicio = $request->IdTipoServicio;
        $this->IdServicioSolicita = $request->IdServicioSolicita;
        $this->IdMedicoSolicita = $request->IdMedicoSolicita;
        $this->IdPaciente = $request->IdPaciente;
        $this->IdFuenteFinanciamiento = $request->IdFuenteFinanciamiento;
        $this->NroDocumento = $request->NroDocumento;
        $this->ApellidoPaterno = $request->ApellidoPaterno;
        $this->ApellidoMaterno = $request->ApellidoMaterno;
        $this->Nombres = $request->Nombres;
        $this->IdReceta = $request->IdReceta;
        $this->IdEvolucion = $request->IdEvolucion;
        $this->IdServicioAtiende = $request->IdServicioAtiende;
        $this->IdMedicoAtiende = $request->IdMedicoAtiende;
        $this->IdUsuario = userId();
        $this->FechaRegistro = now();
        $this->save();

        $this->saveDiagnosticos($request->Diagnosticos);
        $this->saveProcedimientos($request->Procedimientos);

        return $this;

    }

    public function saveDiagnosticos($data){

        $data = collect($data)->map( function($item){
            $dx['IdOrden'] = $this->IdOrden;
            $dx['IdDiagnostico'] = $item['IdDiagnostico'];
            $dx['IdClasificacionDx'] = $item['IdClasificacionDx'];
            $dx['IdSubClasificacionDx'] = $item['IdSubClasificacionDx'];
            return new OrdenDiagnostico($dx);
        });

        $this->diagnosticos()->delete();
        $this->diagnosticos()->saveMany($data);

    }

    public function saveProcedimientos($data){

        $data = collect($data)->map(function($item){
            $pro['IdOrden'] = $this->IdOrden;
            $pro['IdProducto'] = $item['IdProducto'];
            $pro['IdDiagnostico'] = $item['IdDiagnostico'];
            $pro['CantidadSolicitada'] = $item['CantidadSolicitada'];
            $pro['FechaRegistro'] = now();
            $pro['IdResponsable'] = $this->MedicoAtiende->Empleado->IdEmpleado;
            return new OrdenProcedimiento($pro);

        });

        $this->procedimientos()->delete();
        $this->procedimientos()->saveMany($data);

    }




}