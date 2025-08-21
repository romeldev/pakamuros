<?php

namespace Modules\Common\Models;

use App\Models\Servicio;
use App\Models\ModelSIGH;
use App\SIGH\Models\Common\ServicioCodPrestacional;
use App\SIGH\Models\Farmacia\Almacen;
use App\SIGH\Models\Maestra\TipoServicio;
use Modules\Common\Models\ServicioV;
use Modules\Facturacion\Models\PuntoCarga;
use Modules\SISPRO\Models\Maestra\Servicio as ServicioSis;

/*El Consultorio es un alias vinculado a la tabla servicios */
class Consultorio  extends ModelSIGH
{
    protected $table = 'VConsultorios';

    protected $primaryKey = 'IdConsultorio';

    protected $fillable = [
        'IdTipoServicio',
        'IdServicio',
        'Nombre',
        'Codigo',
        'GeneraFua',
        'Activo',
        'IdProducto',

        'IdTipoSexo',
        'IdTipoEdad',
        'EdadMinima',
        'EdadMaxima',

        'GeneraFuaEnCita',
        'GeneraOrden',
        'CostoCeroCE',
        'RequiereTriaje',

        'UsaModuloNinoSano',
        'UsaModuloMaterno',

        'EsTriajeEmer',
        'EsTopicoEmer',
        'EsObservacionEmer',

        'CodigoRenaes',
        'TiempoPromedioAtencion',
        'Color',
        'SincronizaLab',
        'RegistraCondicionMaterna',
        'UsaModuloOdontologico',
        'GeneraFuaEnBuzon',
        'HisProgramas',
        'IdsFarmacia',
        'RupturaAdscripcion',
        'GeneraRecetaDU',
        'TopicoAmbulatorio',

        'GeneraOrdenTerapia',
        'VigenciaReceta',
        'EsProcedimiento',
        'EsAnatomiaPatologica',
        'GeneraCitaRefcon',
        'EsTerapia'
    ];

    protected $casts = [
        'IdTipoServicio' => 'integer',
        'IdServicio' => 'integer',
        'UsaFua' => 'boolean',
        'Activo' => 'boolean',
        'IdProducto' => 'integer',

        'IdTipoSexo' => 'integer',
        'IdTipoEdad' => 'integer',
        'EdadMinima' => 'integer',
        'EdadMaxima' => 'integer',

        'GeneraFuaEnCita' => 'boolean',
        'GeneraOrden' => 'boolean',
        // 'CostoCeroCE' => 'boolean',
        'RequiereTriaje' => 'boolean',

        'UsaModuloNinoSano' => 'boolean',
        'UsaModuloMaterno' => 'boolean',
        'UsaModuloOdontologico' => 'boolean',
        'RegistraCondicionMaterna' => 'boolean',

        'EsTriajeEmer' => 'boolean',
        'EsTopicoEmer' => 'boolean',
        'EsObservacionEmer' => 'boolean',

        'TiempoPromedioAtencion' => 'integer',
        'SincronizaLab'=>'boolean',
        'GeneraFuaEnBuzon'=>'boolean',
        'HisProgramas' => 'boolean',
        'RupturaAdscripcion' => 'boolean',
        'GeneraRecetaDU' => 'boolean',
        'TopicoAmbulatorio' => 'boolean',

        'GeneraOrdenTerapia' => 'boolean',
        'EsProcedimiento' => 'boolean',
        'EsAnatomiaPatologica' => 'boolean',
        'GeneraCitaRefcon' => 'boolean',
        'EsTerapia' => 'boolean',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdConsultorio,
                'text'  => $item->Nombre
            ];
        });
    }

    public function servicio()
    {
        return $this->belongsTo(ServicioV::class, 'IdServicio', 'IdServicio')->withDefault();
    }

    public function puntoCarga()
    {
        return $this->hasOne(PuntoCarga::class, 'idServicio', 'IdConsultorio')->withDefault();
    }

    public function servicios()
    {
        return $this->belongsTo(Servicio::class, 'IdServicio', 'IdServicio')->withDefault();
    }
    public function TipoServicios()
    {
        return $this->belongsTo(TipoServicio::class, 'IdTipoServicio')->withDefault();
    }

    public function serviciosSis()
    {
        return $this->belongsToMany(ServicioSis::class, 'SIGH.dbo.ServiciosCodPrestacional', 'idservicio', 'FuaCodigoPrestacion', 'IdConsultorio', 'IdServicio');
        // return $this->belongsToMany(CatalogoBien::class, 'RecetaDetalle',                    'idReceta',    'idItem',        'idReceta',            'IdProducto')
    }

    public function getFarmaciasAttribute(){
        $ids =  explode(";", $this->IdsFarmacia);
        return !empty($this->IdsFarmacia) ? Almacen::whereIn('idAlmacen',$ids)->get() : collect([]);
    }

    public function saveData($request)
    {
        $this->IdServicio = $request->IdServicio;
        $this->IdTipoServicio = $this->servicio->IdTipoServicio;
                       //SE CAMBIO DE 'Servicio' a 'servicio' en la relación pues no dejaba guardar
        $this->Nombre = $request->Nombre;
        $this->Codigo = $request->Codigo;
        $this->GeneraFua = $request->GeneraFua;
        $this->Activo = $request->Activo;
        $this->IdProducto = $request->IdProducto;

        $this->IdTipoSexo = $request->IdTipoSexo;
        $this->IdTipoEdad = $request->IdTipoEdad;
        $this->EdadMinima = $request->IdTipoEdad? $request->EdadMinima: null;
        $this->EdadMaxima = $request->IdTipoEdad? $request->EdadMaxima: null;

        $this->GeneraFuaEnCita = $request->GeneraFuaEnCita?? null;
        $this->CostoCeroCE = $request->CostoCeroCe? 'S': null;
        $this->RequiereTriaje = $request->RequiereTriaje?? null;
        $this->UsaModuloNinoSano = $request->UsaModuloNinoSano?? null;
        $this->UsaModuloMaterno = $request->UsaModuloMaterno?? null;
        $this->UsaModuloOdontologico = $request->UsaModuloOdontologico?? null;
        $this->RegistraCondicionMaterna = $request->RegistraCondicionMaterna;

        $this->EsTriajeEmer = $request->EsTriajeEmer?? false;
        $this->EsTopicoEmer = $request->EsTopicoEmer?? false;
        $this->EsObservacionEmer = $request->EsObservacionEmer?? false;

        $this->CodigoRenaes = $request->CodigoRenaes;
        $this->TiempoPromedioAtencion = $request->TiempoPromedioAtencion;
        $this->Color = $request->Color;
        $this->GeneraFuaEnBuzon = $request->GeneraFuaEnBuzon;
        $this->SincronizaLab=$request->SincronizaLab;
        $this->GeneraOrden = $request->GeneraOrden;
        $this->HisProgramas = $request->HisProgramas;
        $this->IdsFarmacia = $this->getFarmacias($request->Farmacias);
        $this->RupturaAdscripcion = $request->RupturaAdscripcion;

        $this->GeneraRecetaDU = $request->GeneraRecetaDU;
        $this->TopicoAmbulatorio = $request->TopicoAmbulatorio;

        $this->GeneraOrdenTerapia = $request->GeneraOrdenTerapia;
        $this->VigenciaReceta = $request->VigenciaReceta ?? 1;
        $this->EsProcedimiento = $request->EsProcedimiento;
        $this->EsAnatomiaPatologica = $request->EsAnatomiaPatologica;
        $this->GeneraCitaRefcon = $request->GeneraCitaRefcon;
        $this->EsTerapia = $request->EsTerapia;
        $this->save();

        $this->saveServicios($request);
        $this->savePuntoCarga($request);
        $this->saveServiciosSis($request->ServiciosSis);

        return $this;
    }

    public function saveServiciosSis($data)
    {
        $data = collect($data);

        $codigos = $data->map(function($row){
            return [
                'idServicio' => $this->IdConsultorio,
                'nombre' => $this->Nombre,
                'FuaCodigoPrestacion' => $row['Codigo'],

            ];
        });

        ServicioCodPrestacional::where('idservicio', $this->IdConsultorio)->delete();
        ServicioCodPrestacional::insert($codigos->toArray());
        return;


        $data = $data->mapWithKeys(function($row){
            return [
                $row['Codigo'] => [
                    'nombre' => $this->Nombre,
                ]
            ];
        })->toArray();

        $this->ServiciosSis()->sync($data);
    }
    public function saveServicios($data)
    {
        // $servicios = new Servicio();
        $rpta = Servicio::where('IdServicio', $data->IdServicio)->update(['RegistraCondicionMaterna' =>  $data->RegistraCondicionMaterna]); //Actualizo con estado 1

    }


    public function savePuntoCarga($request)
    {
        if($request->EsPuntoCarga) {
            if(!$this->PuntoCarga->IdPuntoCarga){
                $ultimoPunto = PuntoCarga::orderBy('IdPuntoCarga', 'desc')->first();
                $this->PuntoCarga->IdPuntoCarga = $ultimoPunto? $ultimoPunto->IdPuntoCarga+1: 1;
            }

            $this->PuntoCarga->Descripcion = $this->Nombre;
            $this->PuntoCarga->idServicio = $this->IdConsultorio;
            $this->PuntoCarga->IdUPS = $this->Servicio->IdUps;
            $this->PuntoCarga->save();
            $this->load('PuntoCarga');
        }else {
            $this->PuntoCarga()->delete();
        }
    }

    public function getFarmacias($data){

        $ids = collect($data)->pluck('IdFarmacia')->implode(';');
        return $ids == '' ? null : $ids;
    }

    public function deleteData()
    {
        $this->PuntoCarga()->delete();
        $this->ServiciosSis()->detach();
        return $this->delete();
    }
}
