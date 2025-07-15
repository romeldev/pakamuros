<?php

namespace Modules\SISPRO\Traits;

use App\SIGH\Models\Common\AtencionDiagnostico;
use App\SIGH\Models\Common\Diagnostico;
use App\SIGH\Models\Common\Medico;
use App\SIGH\Models\Common\RecetaDetalleFarm;
use App\SIGH\Models\Common\RecetaDetalleServ;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use App\SIGH\Models\Facturacion\PuntoCarga;
use App\SIGH\Models\Maestra\RecetaEstado;
use Illuminate\Support\Facades\DB;
use Modules\ConsultaExterna\Models\AtencionProcedimiento;
use Modules\SISPRO\Models\FuaDiagnostico;
use Modules\SISPRO\Models\FuaInsumo;
use Modules\SISPRO\Models\FuaMedicamento;
use Modules\SISPRO\Models\FuaProcedimiento;

trait FuaSync
{
public function syncDiagnosticos()
    {
        //diagnosticos usandos en recetas (farm, serv) apoyo dx y procedimientos
        $atencionDiagnosticos = AtencionDiagnostico::with(['Diagnostico', 'atencion.servicioIngreso'])
            ->whereIn('IdAtencion', $this->Atenciones->pluck('IdAtencion'))
            ->get();

        $recetaDetallesFarm = RecetaDetalleFarm::whereHas('Receta', function($query) {
            $query->whereIn('idCuentaAtencion', $this->Atenciones->pluck('IdCuentaAtencion'))
            ->where('idEstado', RecetaEstado::DESPACHADO);
        })->get();

        $recetaDetallesServ = RecetaDetalleServ::whereHas('Receta', function($query) {
            $query->whereIn('idCuentaAtencion', $this->Atenciones->pluck('IdCuentaAtencion'));
        })->get();

        $procedimientos = AtencionProcedimiento::whereIn('IdAtencion', $this->Atenciones->pluck('IdAtencion'))->get();

        $items = collect([]);
        $counterDx = 0;

        // Verificar si hay que agregar el diagnóstico de laboratorio por defecto
        $agregarDxLaboratorio = $atencionDiagnosticos->contains(function($atencionDiagnostico) {
            return optional($atencionDiagnostico->atencion->servicioIngreso)->SincronizaLab == 1;
        });
        // dd($agregarDxLaboratorio);

        // 2. Si SincronizaLab = 1, agregamos el DX Z01.7 (ID 15906) al inicio, sin importar si ya existe
        if ($agregarDxLaboratorio) {
            $diagnosticoLaboratorio = Diagnostico::find(15906); // Z01.7
            if ($diagnosticoLaboratorio) {
                $items->push(new FuaDiagnostico([
                    'NumeroDx' => ++$counterDx,
                    'CodigoDx' => $diagnosticoLaboratorio->CodigoSis,
                    'TipoIE' => 'I', // Ajusta según necesidad
                    'TipoDPR' => 'D', // Ajusta según necesidad
                ]));
            }
        }

        foreach($atencionDiagnosticos as $atencionDiagnostico)
        {   
            // Si ya agregamos el DX 15906, lo omitimos para evitar duplicados
            if ($agregarDxLaboratorio && $atencionDiagnostico->IdDiagnostico == 15906) {
                continue;
            }
            $seUsaEnProcedimientos = $procedimientos->where('IdDiagnostico', $atencionDiagnostico->IdDiagnostico)->count()>0;
            $seUsaEnRecetasFarm = $recetaDetallesFarm->where('idDiagnostico', $atencionDiagnostico->IdDiagnostico)->count()>0;
            $seUsaEnRecetasServ = $recetaDetallesServ->where('idDiagnostico', $atencionDiagnostico->IdDiagnostico)->count()>0;

            if($seUsaEnProcedimientos || $seUsaEnRecetasFarm || $seUsaEnRecetasServ) {
                $counterDx++;
                $x = new FuaDiagnostico([
                    'NumeroDx' => $counterDx,
                    'CodigoDx' => $atencionDiagnostico->Diagnostico->CodigoSis,
                    'TipoIE' => $atencionDiagnostico->TipoIE,
                    'TipoDPR' => $atencionDiagnostico->SubClasificacionDx->Codigo,
                ]);
                $items->push($x);
                dd($items);
            }
        }

        $this->FuaDiagnosticos()->delete();
        $this->FuaDiagnosticos()->saveMany($items);
        return true;
    }

        // para el fua 071 evaluar si ya tiene el CodigoPrestacional 071. Si ya lo tiene asegurarse de que vaya al inicio de la lista y si no lo tiene agreagar al inicio
        // if($this->CodigoPrestacion=='071') {
        //     $indexDefaulDx = $items->search(function($item, $key) {
        //         return $item->CodigoDx=='Z017';
        //     });

        //     if($indexDefaulDx===false) {
        //         $items->prepend(new FuaDiagnostico([
        //             'NumeroDx' => ++$counterDx,
        //             'CodigoDx' => 'Z017',
        //             'TipoIE' => 'I',
        //             'TipoDPR' => 'D',
        //         ]));
        //     }
        //     $items->map(function($item, $key) {
        //         $item->NumeroDx = $key+1;
        //         return $item;
        //     });
        // }

    public function syncMedicamentosInsumos()
    {
        $IdAtenciones = $this->FuaAtenciones->pluck('IdAtencion');
        // dd($IdAtenciones);
        $detalles = DB::connection('sigh')->select("
            select
            rtrim(Productos.Codigo) as Codigo,
            Detalles.Precio,
            rtrim(Diagnosticos.CodigoSis) as CodigoDx,
            Productos.TipoProducto,
            Productos.Nombre,
            sum(Detalles.CantidadPedida) as CantidadPrescrita,
            sum(Detalles.CantidadDespachada) as CantidadEntregada
            from RecetaCabecera as Recetas
            left join RecetaDetalle as Detalles on Detalles.IdReceta = Recetas.IdReceta
            left join FactCatalogoBienesInsumos as Productos on Productos.IdProducto = Detalles.IdItem
            left join Atenciones on Atenciones.IdCuentaAtencion = Recetas.IdCuentaAtencion
            left join Diagnosticos on Diagnosticos.IdDiagnostico = Detalles.IdDiagnostico
            where Recetas.IdPuntoCarga = ?
            and Recetas.IdEstado = ?
            and Atenciones.IdAtencion in (?)
            group by Productos.Codigo, Productos.Nombre, Detalles.Precio, Diagnosticos.CodigoSis, Productos.TipoProducto
        ", [PuntoCarga::FARMACIA, RecetaEstado::DESPACHADO, $IdAtenciones->implode(',')]);

        $detalles = collect($detalles);

        $fuaMedicamentos = $detalles->where('TipoProducto', CatalogoBienInsumo::TIPO_MEDICAMENTO)->map(function($detalle) {
            $dx = $this->FuaDiagnosticos->where('CodigoDx', $detalle->CodigoDx)->first();
            return new FuaMedicamento([
                'Codigo' => $detalle->Codigo,
                'CantidadPrescrita' => $detalle->CantidadPrescrita,
                'CantidadEntregada' => $detalle->CantidadEntregada?? 0,
                'PrecioUnitario' => $detalle->Precio,
                'NumeroDx' => $dx? $dx->NumeroDx: null,
                'CodigoDx' => $dx? $dx->CodigoDx: null,
            ]);
        });
        $this->FuaMedicamentos()->delete();
        $this->FuaMedicamentos()->saveMany($fuaMedicamentos);

        $fuaInsumos = $detalles->where('TipoProducto', CatalogoBienInsumo::TIPO_INSUMO)->map(function($detalle) {
            $dx = $this->FuaDiagnosticos->where('CodigoDx', $detalle->CodigoDx)->first();
            return new FuaInsumo([
                'Codigo' => $detalle->Codigo,
                'CantidadPrescrita' => $detalle->CantidadPrescrita,
                'CantidadEntregada' => $detalle->CantidadEntregada?? 0,
                'PrecioUnitario' => $detalle->Precio,
                'NumeroDx' => $dx? $dx->NumeroDx: null,
                'CodigoDx' => $dx? $dx->CodigoDx: null,
            ]);
        });
        $this->FuaInsumos()->delete();
        $this->FuaInsumos()->saveMany($fuaInsumos);
        // dd($fuaMedicamentos->toArray(), $fuaInsumos->toArray());
        return true;
    }

    public function syncProcedimientos()
    {
        // PROCEDIMIENTOS EJECUTADOS EN LA ATENCION
        $procedimientos = AtencionProcedimiento::with([
            'Producto',
            'Diagnostico',
            'Responsable.TipoEmpleado',
            'Responsable.TipoDocumento',
        ])
        ->whereIn('IdAtencion', $this->Atenciones->pluck('IdAtencion'))->get();

        $items = collect([]);

        foreach($procedimientos as $procedimiento)
        {
            $dx = $this->FuaDiagnosticos->where('CodigoDx', $procedimiento->Diagnostico->CodigoSis)->first();
            $empleado = $procedimiento->Responsable;

            $fuaProcedimiento = new FuaProcedimiento([
                'Codigo' => $procedimiento->Producto->CodigoCpt,
                'CantidadPrescrita' => $procedimiento->CantidadSolicitada,
                'CantidadEjecutada' => $procedimiento->CantidadEjecutada?? 0,
                'PrecioUnitario' => 0,
                'NumeroDx' => $dx? $dx->NumeroDx: null,
                'CodigoDx' => $dx? $dx->CodigoDx: null,
                'CodigoCPMS' => $procedimiento->Producto->Codigo,
                'Resultado' => $procedimiento->Resultado,
                'IdTipoDocProf' => $empleado->TipoDocumento->CodigoSIS,
                'NroDocProf' => $empleado->NroDocumento,
                'IdTipoPersonal' => $empleado->TipoEmpleado->IdTipoPersonal,
                'IdEspecialidad' => null,
            ]);
            // dd($fuaProcedimiento->toArray());
            $items->push($fuaProcedimiento);
        }

        // PRODUCTOS DE RECETA DE SERVICIOS
        $detalles = DB::connection('sigh')->select("
            select
            rtrim(Productos.Codigo) as Codigo,
            rtrim(Productos.CodigoCpt) as CodigoCpt,
            Detalles.Precio,
            rtrim(Diagnosticos.CodigoSis) as CodigoDx,
            Productos.Nombre,
            sum(Detalles.CantidadPedida) as CantidadPrescrita,
            sum(Detalles.CantidadDespachada) as CantidadEntregada,
            Recetas.IdMedicoReceta as IdMedico
            from RecetaCabecera as Recetas
            left join RecetaDetalle as Detalles on Detalles.IdReceta = Recetas.IdReceta
            left join FactCatalogoServicios as Productos on Productos.IdProducto = Detalles.IdItem
            left join Atenciones on Atenciones.IdCuentaAtencion = Recetas.IdCuentaAtencion
            left join Diagnosticos on Diagnosticos.IdDiagnostico = Detalles.IdDiagnostico
            where Recetas.IdPuntoCarga <> ?
            and Recetas.IdEstado = ?
            and Atenciones.IdAtencion in (?)
            group by Productos.Codigo, Productos.CodigoCpt,Productos.Nombre, Detalles.Precio, Diagnosticos.CodigoSis, Recetas.IdMedicoReceta
        ", [PuntoCarga::FARMACIA, RecetaEstado::REGISTRADO, $this->Atenciones->pluck('IdAtencion')->implode(',')]);
        $detalles = collect($detalles);

        $detallesMedicos = Medico::with([
            'Empleado.TipoDocumento',
            'Empleado.TipoEmpleado',
        ])->whereIn('IdMedico', $detalles->pluck('IdMedico')->unique()->toArray())->get();

        foreach($detalles as $detalle)
        {
            $medico = $detallesMedicos->where('IdMedico', $detalle->IdMedico)->first();
            $empleado = $medico->Empleado;

            $dx = $this->FuaDiagnosticos->where('CodigoDx', $detalle->CodigoDx)->first();

            $fuaProcedimiento = new FuaProcedimiento([
                'Codigo' => $detalle->CodigoCpt,
                'CantidadPrescrita' => $detalle->CantidadPrescrita,
                'CantidadEjecutada' => $detalle->CantidadEntregada?? 0,
                'PrecioUnitario' => $detalle->Precio,
                'NumeroDx' => $dx? $dx->NumeroDx: null,
                'CodigoDx' => $dx? $dx->CodigoDx: null,
                'CodigoCPMS' => $detalle->Codigo,
                'Resultado' => null,
                'IdTipoDocProf' => $empleado->TipoDocumento->CodigoSIS,
                'NroDocProf' => $empleado->NroDocumento,
                'IdTipoPersonal' => $empleado->TipoEmpleado->IdTipoPersonal,
                'IdEspecialidad' => null,
            ]);
            // dd($fuaProcedimiento->toArray());
            $items->push($fuaProcedimiento);
        }

        $this->FuaProcedimientos()->delete();
        $this->FuaProcedimientos()->saveMany($items);
        // dd('FuaProcedimientos', $this->FuaProcedimientos->toArray());
        return true;
    }

    public function syncData()
    {
        dd('evaluar la posivilidad de este calculo ya que al tener varias atenciones de cual sacar los datos?');
    }
}
