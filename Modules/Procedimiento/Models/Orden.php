<?php

namespace Modules\Procedimiento\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Evolucion;
use App\SIGH\Models\Common\Medico;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Common\RecetaFarm;
use App\SIGH\Models\Common\RecetaServ;
use App\SIGH\Models\Common\Servicio;
use App\SIGH\Models\Maestra\ClasificacionDx;
use App\SIGH\Models\Maestra\FuenteFinanciamiento;
use App\SIGH\Models\Maestra\SubClasificacionDx;
use App\SIGH\Models\Maestra\TipoServicio;
use Carbon\Carbon;
use Modules\AnatoPatologia\Models\Solicitudes;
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
        'Complicacion',
        'ComplicacionText',
        'Condicion',
        'OtraCondicion',
        'FechaEgreso',
        'FechaIngreso',

        'IdUsuario',

        'Estado',
        'IdUsuarioAnula',
        'MotivoAnula',
        'FechaAnula',
        'Hallazgo',
    ];

    protected $casts = [
        'FechaRegistro' => 'datetime',
        'IdAtencion' => 'integer',
        'IdTipoServicio' => 'integer',
        'IdFuenteFinanciamiento' => 'integer',
        'IdServicioSolicita' => 'integer',
        'IdMedicoSolicita' => 'integer',
        'IdPaciente' => 'integer',
        'IdReceta' => 'integer',
        'IdEvolucion' => 'integer',
        'IdServicioAtiende' => 'integer',
        'IdMedicoAtiende' => 'integer',
        'Complicacion' => 'boolean',
        'FechaEgreso' => 'datetime',
        'FechaIngreso' => 'datetime',
        'IdUsuario' => 'integer',

        'Estado' => 'boolean',
        'IdUsuarioAnula' => 'integer',
        'FechaAnula' => 'datetime', 
        
    ];

    public function getNombreCompletoAttribute()
    {
        $apellidoPaterno    = $this->ApellidoPaterno ?? "";
        $apellidoMaterno    = $this->ApellidoMaterno ?? "";
        $nombres            = $this->Nombres ?? "";

        return trim("$apellidoPaterno $apellidoMaterno $nombres");
    }

    public function getTieneEgresoAttribute()
    {
        return !!$this->FechaEgreso;
    }

    public function getEsConsultaExternaAttribute()
    {
        return $this->IdTipoServicio == TipoServicio::CONSULTA_EXTERNA;
    }

    public function fuenteFinanciamiento()
    {
        return $this->belongsTo(FuenteFinanciamiento::class, 'IdFuenteFinanciamiento', 'IdFuenteFinanciamiento');
    }

    public function tipoServicio()
    {
        return $this->belongsTo(TipoServicio::class, 'IdTipoServicio', 'IdTipoServicio');
    }

    public function recetaSolicita() // receta que genera la orden
    {
        return $this->hasOne(RecetaServ::class, 'idReceta', 'IdReceta');
    }

    public function solicitudesAnato()
    {
        return $this->hasMany(Solicitudes::class, 'IdOrdenProcedimiento', 'IdOrden');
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

    public function atencionProcedimiento() // Atencion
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
        return $this->hasMany(OrdenDiagnostico::class, 'IdOrden', 'IdOrden')->where('IdClasificacionDx', ClasificacionDx::ATENCION_CONSULTA_EXTERNA);
    }

    public function DiagnosticosEgresoProc()
    {
        return $this->hasMany(OrdenDiagnostico::class, 'IdOrden', 'IdOrden')->where('IdClasificacionDx', ClasificacionDx::EGRESO);
    }

    public function recetasFarm()
    {
        return $this->hasMany(RecetaFarm::class, 'IdOrdenProcedimiento', 'IdOrden');
    }

    public function recetasServ()
    {
        return $this->hasMany(RecetaServ::class, 'IdOrdenProcedimiento', 'IdOrden');
    }

    public function evolucion()
    {
        return $this->belongsTo(Evolucion::class, 'IdEvolucion', 'IdEvolucion');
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
            'Recomendaciones',
            'Hallazgo',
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
        if(!$this->IdOrden){
            $this->IdUsuario = userId();
            $this->FechaIngreso = now();
            $this->FechaRegistro = now();
        }
        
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
            $dx['IdSubclasificacionDx'] = $item['IdSubClasificacionDx'];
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

    public function deleteEgresoProcedimiento()
    {   
        if ($this->IdTipoServicio == TipoServicio::CONSULTA_EXTERNA) {

            $atencion = $this->AtencionProcedimiento;
            $atencion->FechaEgreso = null;
            $atencion->HoraEgreso = null;
            $atencion->save();

            $atencion->DatosAdicionales->IdTipoReferenciaDestino = null;
            $atencion->DatosAdicionales->IdEstablecimientoDestino = null;
            $atencion->DatosAdicionales->NroReferenciaDestino = null;
            $atencion->DatosAdicionales->save();

        }
        
        $this->FechaEgreso = null;
        $this->deleteInformeProcedimiento();
        $this->save();
    }

    public function saveEgresoProcedimiento($request)
    {   
        if ($this->IdTipoServicio == TipoServicio::CONSULTA_EXTERNA) {

            $atencion = $this->AtencionProcedimiento;
            $fechaHoraEgreso = Carbon::parse($request->FechaHoraEgreso);
            $atencion->FechaEgreso = $fechaHoraEgreso->format('Y-m-d');
            $atencion->HoraEgreso = $fechaHoraEgreso->format('H:i');
            $atencion->IdMedicoEgreso = $atencion->IdMedicoIngreso;
            $atencion->IdServicioEgreso = $atencion->IdServicioIngreso;
            $atencion->IdDestinoAtencion = $request->IdDestinoAtencion;
            $atencion->IdCondicionAlta = $request->IdCondicionAlta;
            $atencion->save();

            if (in_array($atencion->DestinoAtencion->Codigo, ['I'])) {
                $atencion->DatosAdicionales->ProximaCita = $request->ProximaCita;
                $atencion->DatosAdicionales->save();
            }

            $atencion->AtencionCe->NroHistoriaClinica = $this->Paciente->NroHistoriaClinica;
            $atencion->AtencionCe->CitaObservaciones = $request->Observaciones;
            $atencion->AtencionCe->save();

            // Guardar condicion el paciente
            $atencion->saveCondicionPaciente();

            //$atencion->saveProcedimientosDatosAdicionales($request);

            $this->FechaEgreso = $fechaHoraEgreso;
        } else  $this->FechaEgreso = now();
        
        $this->Recomendaciones = $request->Recomendaciones;
        $this->Complicacion = $request->Complicacion;
        $this->ComplicacionText = $request->ComplicacionText;
        $this->Condicion = $request->Condicion;
        $this->OtraCondicion = $request->OtraCondicion;   

        $this->saveInformeProcedimiento();
        $this->save();
    }

    public function copyDxIngreso(){

        $diagnosticosIngreso = $this->EsConsultaExterna ? $this->AtencionProcedimiento->DiagnosticosIngresoProc : $this->DiagnosticosIngresoProc;
        $diagnosticosEgreso = $this->EsConsultaExterna ? $this->AtencionProcedimiento->DiagnosticosEgresoProc : $this->DiagnosticosEgresoProc;

        $idsDiagnosticoEgreso = $diagnosticosEgreso->pluck('IdDiagnostico')->toArray();

        $subClasificacionDx = SubClasificacionDx::where('IdClasificacionDx', ClasificacionDx::EGRESO)
                                                    ->get()
                                                    ->keyBy('Codigo');

        foreach ($diagnosticosIngreso as $diagnostico) {
            if (!in_array($diagnostico->IdDiagnostico, $idsDiagnosticoEgreso)) {
                $subClasificacionDx = $subClasificacionDx->get($diagnostico->SubClasificacionDx->Codigo);
                $new = $diagnostico->replicate();
                $new->IdSubclasificacionDx = optional($subClasificacionDx)->IdSubclasificacionDx;
                $new->IdClasificacionDx = ClasificacionDx::EGRESO;
                $new->save();
            }
        }
    }

    public function anular($request){

        $this->Estado = false;
        $this->MotivoAnula = $request->Motivo;
        $this->IdUsuarioAnula = userId();
        $this->FechaAnula = now();
        $this->save();
    }

}