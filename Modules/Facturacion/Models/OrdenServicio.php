<?php

namespace Modules\Facturacion\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Auditoria;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Facturacion\CatalogoServicio;

class OrdenServicio extends ModelSIGH {

    use \Awobaz\Compoships\Compoships;


    protected $table = 'FactOrdenServicio';

    protected $primaryKey = 'IdOrden';

    protected $fillable = [
        'IdPuntoCarga',
        'IdPaciente',
        'IdCuentaAtencion',
        'IdServicioPaciente',
        'idTipoFinanciamiento',
        'idFuenteFinanciamiento',
        'FechaCreacion',
        'IdUsuario',
        'FechaDespacho',
        'IdUsuarioDespacho',
        'IdEstadoFacturacion',
        'FechaHoraRealizaCpt',
    ];

    protected $casts = [
        'FechaCreacion' => 'datetime',
        'FechaDespacho' => 'datetime',
        'FechaHoraRealizaCpt' => 'datetime',
        'IdPuntoCarga' => 'integer',
        'IdPaciente' => 'integer',
        'IdCuentaAtencion' => 'integer',
        'IdServicioPaciente' => 'integer',
        'idTipoFinanciamiento' => 'integer',
        'idFuenteFinanciamiento' => 'integer',
        'IdUsuario' => 'integer',
        'IdUsuarioDespacho' => 'integer',
        'IdEstadoFacturacion' => 'integer',
    ];

    public function estadoFacturacion()
    {
        return $this->belongsTo(EstadoFacturacion::class, 'IdEstadoFacturacion', 'IdEstadoFacturacion')->withDefault();
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'IdPaciente', 'IdPaciente')->withDefault();
    }

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdCuentaAtencion', 'IdCuentaAtencion')->withDefault();
    }

    // tiene muchos servicios a travez de la tabla serviciosDespachos
    public function servicios()
    {
        return $this->belongsToMany(CatalogoServicio::class, ServicioDespacho::tableName(), 'idOrden', 'IdProducto', 'IdOrden', 'IdProducto');
    }

    public function serviciosDespacho()
    {
        return $this->hasMany(ServicioDespacho::class, 'idOrden', 'IdOrden');
    }

    public function ordenesServicioPago()
    {
        return $this->hasMany(OrdenServicioPago::class, 'idOrden', 'IdOrden');
    }

    // Acceso directo serviciosPago a travez de ordenesServicioPago 
    public function serviciosPago()
    {
        return $this->hasManyThrough(ServicioPago::class, OrdenServicioPago::class, 'idOrden', 'idOrdenPago', 'IdOrden', 'idOrdenPago');
    }

    public function serviciosFinanciamiento()
    {
        return $this->hasMany(ServicioFinanciamiento::class, ['idOrden', 'IdTipoFinanciamiento'], ['IdOrden', 'idTipoFinanciamiento']);
    }

    public function saveData($request)
    {
        $isNew = $this->IdOrden==null;
        $this->IdPuntoCarga = $request->IdPuntoCarga;
        $this->IdPaciente = $request->IdPaciente;
        $this->IdCuentaAtencion = $request->IdCuentaAtencion;
        $this->IdServicioPaciente = $request->IdServicioPaciente;
        $this->idTipoFinanciamiento = $request->IdTipoFinanciamiento;
        $this->idFuenteFinanciamiento = $request->IdFuenteFinanciamiento;
        $this->FechaCreacion = now();
        $this->IdUsuario = auth()->id();
        $this->FechaDespacho = $request->FechaDespacho;
        $this->IdUsuarioDespacho = auth()->id();
        $this->IdEstadoFacturacion = $request->IdEstadoFacturacion;
        $this->FechaHoraRealizaCpt = $request->FechaHoraRealizaCpt;
        $this->save();

        // Agregar auditoria
        Auditoria::AgregarV(
            auth()->id(),
            $isNew? Auditoria::AGREGAR: Auditoria::MODIFICAR,
            $this->IdOrden,
            OrdenServicio::tableName(),
            0,
            deviceName(),
            $this->Paciente->NroHistoria.' '.$this->Paciente->ApellidosNombres
        );





        // Agregar servicios de despacho
        // exec FacturacionServicioDespachoAgregar 237029,1770,1,460.9200,460.9200,'',0,0,4792,NULL,3942
        $this->saveServiciosDespacho($request->Detalles);


        // Agregar financiamientos
        // exec FacturacionServicioFinanciamientosAgregar 237029,1770,2,3,1,460.9200,460.9200,'2023-08-17 08:11:00',4792,4792
        // $this->saveServiciosFinanciamiento($request->Detalles);

        if($isNew==false) {

            $this->savePuntos();
        }

        dd('ok');

        $this->load(['ServiciosDespacho.Servicio', 'ServiciosFinanciamiento.Servicio']);
        // dd('OrdenServicio', $this->toArray());
        return $this;
    }

    public function updateData($request)
    {
        Auditoria::AgregarV(
            auth()->id(),
            Auditoria::MODIFICAR,
            $this->IdOrden,
            OrdenServicio::tableName(),
            0,
            deviceName(),
            $this->Paciente->NroHistoria.' '.$this->Paciente->ApellidosNombres
        );

        $a = ServicioFinanciamiento::where('idOrden', $this->IdOrden)->delete();
        $b = Auditoria::Agregar(auth()->id() ,Auditoria::ELIMINAR, $this->IdOrden, ServicioFinanciamiento::tableName());

        $c = ServicioDespacho::where('idOrden', $this->IdOrden)->delete();
        $b = Auditoria::Agregar(auth()->id() ,Auditoria::ELIMINAR, $this->IdOrden, ServicioFinanciamiento::tableName());


        dd($a, $b->toArray());
    }

    public function savePuntos() {

        $atenciones = Atencion::where('idEstadoAtencion', '<>', 0)->where('IdCuentaAtencion', $this->IdCuentaAtencion)->get();

        dd('atenciones', $atenciones);



        // exec FacturacionCuentasAtencionxIdCuentaAtencion 0,543254
        // go
        // exec FacturacionCuentasAtencionPtosEliminarXcuenta 543254
        // go
        // exec FacturacionServicioFinanciamientosConsultarXIdCuentaAtencion 543254
        // go
        // exec FacturacionCuentasAtencionPtosXIdCuenta 543254
        // go
        // exec FacturacionCuentasAtencionPtosActualizar 1,543254,6,10.1000,0.0000,0.0000
        // go
        // exec FacturacionCuentasAtencionPtosXIdCuenta 543254
        // go
        // exec FacturacionCuentasAtencionPtosActualizar 1,543254,1,387.5100,0.0000,0.0000
        // go
        // exec FacturacionCuentasAtencionPtosXIdCuenta 543254
        // go
        // exec FacturacionCuentasAtencionPtosActualizar 0,543254,1,430.8700,0.0000,0.0000
        // go
        // exec sp_reset_connection
        // go
        // exec FacturacionfarmMovimientoVentasConsultarXIdCuentaAtencion 543254
        // go
        // exec FacturacionCuentasAtencionPtosXIdCuenta 543254
        // go
        // exec FacturacionCuentasAtencionPtosActualizar 1,543254,5,0.5400,0.0000,0.0000
        // go
        // exec FacturacionCajaComprobantesPagoConsultarXIdCuentaAtencion 543254
        // go
        // exec FacturacionReembolsosXcuentaAtencion 543254
        // go
        // exec FacturacionCuentasAtencionActualizaImportes 543254,0.0000,441.5100,0.0000,441.5100
    }

    public function saveServiciosDespacho($data)
    {
        $data = collect($data)->mapWithKeys(function($row){
            return [
                $row['IdProducto'] => [
                    'IdProducto' => $row['IdProducto'],
                    'Cantidad' => $row['Cantidad'],
                    'Precio' => $row['Precio'],
                    'Total' => $row['Cantidad'] * $row['Precio'],
                    'labConfHIS' => $row['LabConfHIS'],
                    'GrupoHIS' => $row['GrupoHIS'],
                    'SubGrupoHIS' => $row['SubGrupoHIS'],
                    'idReceta' => $row['IdReceta'],
                    'idDiagnostico' => $row['IdDiagnostico'],
                ]
            ];
        })->toArray();

        $this->servicios()->detach();
        $this->servicios()->sync($data);
    }

    public function saveServiciosFinanciamiento($data)
    {
        $data = collect($data)->map(function($row){
            $data = [
                // idOrden
                'idProducto' => $row['IdProducto'],
                // 'IdTipoFinanciamiento' => $this->idTipoFinanciamiento,
                'idFuenteFinanciamiento' => $this->idFuenteFinanciamiento,
                'CantidadFinanciada' => $row['IdProducto'],
                'PrecioFinanciado' => $row['Precio'],
                'TotalFinanciado' => $row['Cantidad'] * $row['Precio'],
                'FechaAutoriza' => now(),
                'IdUsuarioAutoriza' => auth()->id(),
            ];
            return new ServicioFinanciamiento($data);
        });

        $this->serviciosFinanciamiento()->delete();
        $this->serviciosFinanciamiento()->saveMany($data);

        Auditoria::Agregar(auth()->id() ,Auditoria::AGREGAR, $this->IdOrden, ServicioFinanciamiento::tableName());
    }
}
