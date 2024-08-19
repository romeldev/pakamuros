<?php

namespace App\SIGH\Models\Facturacion;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Servicio;
use App\SIGH\Models\Common\TipoFinanciamiento;
use App\SIGH\Models\Maestra\EstadoFacturacion;
use App\SIGH\Models\Facturacion\PuntoCarga;
use App\Traits\HasAudit;
use Illuminate\Support\Facades\DB;

class OrdenServicio extends ModelSIGH {

    // use HasAudit;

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



    public function ordenServicioPago()
    {
        return $this->hasOne(OrdenServicioPago::class, 'idOrden', 'IdOrden');
    }

    // NOTE: deprecated (buscar coicidencias para eliminar)
    public function facturacionServicioDespachos()
    {
        return $this->hasMany(ServicioDespacho::class, 'idOrden', 'IdOrden');
        // ->where('IdProducto', '4598') // para emergencia
    }

    public function despachos()
    {
        return $this->hasMany(ServicioDespacho::class, 'idOrden', 'IdOrden');
        // ->where('IdProducto', '4598') // para emergencia
    }

    public function serviciosDespachos()
    {
        return $this->hasMany(ServicioDespacho::class, 'idOrden', 'IdOrden');
        // ->where('IdProducto', '4598') // para emergencia
    }

    public function despacho()
    {
        return $this->hasOne(ServicioDespacho::class, 'idOrden', 'IdOrden');
        // ->where('IdProducto', '4598') // para emergencia
    }

    public function facturacionServicioFinanciamiento()
    {
        return $this->hasMany(ServicioFinanciamiento::class, ['idOrden', 'IdTipoFinanciamiento'], ['IdOrden','idTipoFinanciamiento'] );
        // idOrden
        // idProducto
        // IdTipoFinanciamiento
    }

    public function estado(){
        return $this->belongsTo(EstadoFacturacion::class, 'IdEstadoFacturacion', 'IdEstadoFacturacion');
    }

    public function tipoFinanciamiento(){ //all
        return $this->belongsTo(TipoFinanciamiento::class, 'idTipoFinanciamiento','IdTipoFinanciamiento');
    }

    public function puntoCarga(){ //all
        return $this->belongsTo(PuntoCarga::class, 'IdPuntoCarga','IdPuntoCarga');
    }

    public function servicioPaciente(){ //all
        return $this->belongsTo(Servicio::class, 'IdServicioPaciente','IdServicio');
    }

    public function InsertarPrioridad($IdPrioridad)
    {
        if($IdPrioridad==1){
            $codigoSIS = '99285';
        }else if($IdPrioridad==2){
            $codigoSIS = '99284';
        }else if($IdPrioridad==3){
            $codigoSIS = '99283';
        }else{
            $codigoSIS = '99282';
        }

        $cServicio = CatalogoServicio::firstWhere('codigoSIS', $codigoSIS);
        $financiamiento = $cServicio->financiamientos()->where('IdTipoFinanciamiento', $this->idTipoFinanciamiento)->first();
        $IdProducto = $financiamiento? $financiamiento->IdProducto: null;
        $Precio = $financiamiento? $financiamiento->PrecioUnitario: null;

        $ordernServicio = OrdenServicio::create([
            'IdPuntoCarga' => $this->IdPuntoCarga,
            'IdPaciente' => $this->IdPaciente,
            'IdCuentaAtencion' => $this->IdCuentaAtencion,
            'IdServicioPaciente' => $this->IdServicioPaciente,
            'idTipoFinanciamiento' => $this->idTipoFinanciamiento,
            'idFuenteFinanciamiento' => $this->idFuenteFinanciamiento,
            'FechaCreacion' => $this->FechaCreacion,
            'IdUsuario' => $this->IdUsuario,
            'FechaDespacho' => $this->FechaDespacho,
            'IdUsuarioDespacho' => $this->IdUsuarioDespacho,
            'IdEstadoFacturacion' => $this->IdEstadoFacturacion,
            'FechaHoraRealizaCp' => $this->FechaHoraRealizaCpt
        ]);
        // dd('ordernServicio', $ordernServicio->toArray());

        if( $IdProducto ){
            $servicioDespacho = ServicioDespacho::create([
                'idOrden' => $ordernServicio->IdOrden,
                'IdProducto' => $IdProducto,
                'Cantidad' => 1,
                'Precio' => $Precio,
                'Total' => $Precio,
                'labConfHIS' => '',
                'grupoHIS' => 0,
                'subgrupoHIS' => 0
            ]);
            // dd('servicioDespacho', $servicioDespacho->toArray());
        }

        if( $IdProducto ){
            $servicioFinanciamiento = ServicioFinanciamiento::create([
                'idOrden' => $ordernServicio->IdOrden,
                'idProducto' => $IdProducto,
                'IdTipoFinanciamiento' => $this->idTipoFinanciamiento,
                'CantidadFinanciada' => 1,
                'PrecioFinanciado' => $Precio,
                'TotalFinanciado' => $Precio,
                'FechaAutoriza' => $this->FechaCreacion,
                'IdUsuarioAutoriza' => $this->IdUsuario,
                'idFuenteFinanciamiento' => $this->idFuenteFinanciamiento,
            ]);
            // dd('servicioFinanciamiento', $servicioFinanciamiento->toArray());
        }


        $result = DB::connection('sigh')
            ->table('FactOrdenServicio')
            // ->join('Atenciones', 'FactOrdenServicio.IdCuentaAtencion', 'Atenciones.IdCuentaAtencion')
            ->join('FacturacionServicioDespacho', 'FacturacionServicioDespacho.idOrden', 'FactOrdenServicio.IdOrden')
            ->join('FactCatalogoServicios', 'FactCatalogoServicios.IdProducto', 'FacturacionServicioDespacho.IdProducto')
            ->whereIn('FactCatalogoServicios.codigoSIS', ['062', '063']) // TODO: en nueva version ATENCION POR EMERGENCIA, ATENCION POR EMERGENCIA CON OBSERVACION
            // ->whereIn('FactCatalogoServicios.codigoSIS', ['99281']) // OLD: ATENCION POR EMERGENCIA, ATENCION POR EMERGENCIA CON OBSERVACION
            ->where('FactOrdenServicio.IdCuentaAtencion', $this->IdCuentaAtencion)
            ->select([
                'FactOrdenServicio.*',
                'FactCatalogoServicios.codigoSIS'
            ])
            ->get();

        $esRegistro = $result->count();

        if($esRegistro==1){
            $IdOrdenB = $result->first()->IdOrden;
            $t3 = ServicioFinanciamiento::where('idOrden', $IdOrdenB)->delete();
            $t2 = ServicioDespacho::where('idOrden', $IdOrdenB)->delete();
            $t1 = OrdenServicio::where('idOrden', $IdOrdenB)->delete();
            // dd($t1, $t2, $t3);
        }
    }

    public function InsertarPrioridadParticular($IdPrioridad)
    {
        // exec GenerarEnfermeriaParticular

        $codigoSIS = null;

        if($IdPrioridad==1){
            $codigoSIS = '99285';
        }else if($IdPrioridad==2){
            $codigoSIS = '99284';
        }else if($IdPrioridad==3){
            $codigoSIS = '99283';
        }else{ // TODO: esta valor no esta programado en el procedimiento pero como aun asi lo detecta?
            // $codigoSIS = '99282';
        }


        // dd([
        //     'Prioridad' => $IdPrioridad,
        //     'codigoSIS' => $codigoSIS,
        // ]);

        $cServicio = CatalogoServicio::firstWhere('codigoSIS', $codigoSIS);
        $financiamiento = $cServicio->financiamientos()->where('IdTipoFinanciamiento', $this->idTipoFinanciamiento)->first();
        $IdProducto = $financiamiento? $financiamiento->IdProducto: null;
        $Precio = $financiamiento? $financiamiento->PrecioUnitario: null;

        $ordernServicio = OrdenServicio::create([
            'IdPuntoCarga' => $this->IdPuntoCarga,
            'IdPaciente' => $this->IdPaciente,
            'IdCuentaAtencion' => $this->IdCuentaAtencion,
            'IdServicioPaciente' => $this->IdServicioPaciente,
            'idTipoFinanciamiento' => $this->idTipoFinanciamiento,
            'idFuenteFinanciamiento' => $this->idFuenteFinanciamiento,
            'FechaCreacion' => $this->FechaCreacion,
            'IdUsuario' => $this->IdUsuario,
            'FechaDespacho' => $this->FechaDespacho,
            'IdUsuarioDespacho' => $this->IdUsuarioDespacho,
            'IdEstadoFacturacion' => $this->IdEstadoFacturacion,
            'FechaHoraRealizaCp' => $this->FechaHoraRealizaCpt
        ]);
        // dd('ordernServicio', $ordernServicio->toArray());

        if($IdProducto){
            $servicioDespacho = ServicioDespacho::create([
                'idOrden' => $ordernServicio->IdOrden,
                'IdProducto' => $IdProducto,
                'Cantidad' => 1,
                'Precio' => $Precio,
                'Total' => $Precio,
                'labConfHIS' => '',
                'grupoHIS' => 0,
                'subgrupoHIS' => 0
            ]);
            // dd('servicioDespacho', $servicioDespacho->toArray());
        }

        $ordenServicioPago = OrdenServicioPago::create([
            'idComprobantePago' => null,
            'idOrden' => $ordernServicio->IdOrden,
            'FechaCreacion' => $this->FechaCreacion,
            'IdUsuario' => $this->IdUsuario,
            'IdEstadoFacturacion' => 1,
            'ImporteExonerado' => 0,
            'idUsuarioExonera' => 0,
        ]);
        // dd('ordenServicioPago', $ordenServicioPago->toArray());

        if($IdProducto){
            $servicioPago = ServicioPago::create([
                'idOrdenPago' => $ordenServicioPago->idOrdenPago,
                'idProducto' => $IdProducto,
                'Cantidad' => 1,
                'Precio' => $Precio,
                'Total' => $Precio,
            ]);
            // dd('servicioPago', $servicioPago->toArray());
        }

        $result = DB::connection('sigh')
            ->table('FactOrdenServicio')
            // ->join('Atenciones', 'FactOrdenServicio.IdCuentaAtencion', 'Atenciones.IdCuentaAtencion')
            ->join('FacturacionServicioDespacho', 'FacturacionServicioDespacho.idOrden', 'FactOrdenServicio.IdOrden')
            ->join('FactCatalogoServicios', 'FactCatalogoServicios.IdProducto', 'FacturacionServicioDespacho.IdProducto')
            ->whereIn('FactCatalogoServicios.codigoSIS', ['062', '063']) // TODO: en nueva version ATENCION POR EMERGENCIA, ATENCION POR EMERGENCIA CON OBSERVACION
            // ->whereIn('FactCatalogoServicios.codigoSIS', ['99281']) // OLD: ATENCION POR EMERGENCIA, ATENCION POR EMERGENCIA CON OBSERVACION
            ->where('FactOrdenServicio.IdCuentaAtencion', $this->IdCuentaAtencion)
            ->select([
                'FactOrdenServicio.*',
                'FactCatalogoServicios.codigoSIS'
            ])
            ->get();

        if($result->count()==1){
            $IdOrdenB = $result->first()->IdOrden;
            $IdOrdenPagoB = OrdenServicioPago::where('idOrden', $IdOrdenB)->first()->idOrdenPago;

            $t4 = ServicioPago::where('idOrdenPago', $IdOrdenPagoB)->delete();
            $t3 = OrdenServicioPago::where('idOrden', $IdOrdenB)->delete();
            $t2 = ServicioDespacho::where('idOrden', $IdOrdenB)->delete();
            $t1 = OrdenServicio::where('idOrden', $IdOrdenB)->delete();
            // dd($t1, $t2, $t3, $t4);
        }
    }
}
