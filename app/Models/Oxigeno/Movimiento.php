<?php

namespace App\Models\Oxigeno;

use App\Models\Auditoria;
use App\Models\DepartamentoHospital;
use Illuminate\Database\Eloquent\Model;

class Movimiento extends Model
{
    protected $table = 'ox_movimiento';
    protected $dates = ['fecha'];
    protected $appends = ['servicio_des', 'fecha_des', 'hora_des'];
    public $timestamps = false;
    protected $fillable = [
        'id',
        'id_tipo_movimiento',
        'cantidad',
        'saldo',

        'id_servicio_actual',
        'ubicacion_actual',

        'id_servicio_anterior',
        'ubicacion_anterior',


        'id_tipo_receta',
        'receta',
        'comprobante',
        'guia_sismed',
        'guia_siga',
        'guia_remision',
        'orden_compra',
        'ppa',
        'guia_produccion',
        'id_contenedor',
        'tipo_destino',


        'fecha',
        'hora',
        'observacion',


        'id_carta_garantia',
        'registra_carta',
        'cmp_medico',
        'nom_medico',
        'cod_cie10',
        'des_cie10',
        'id_tipo_propietario',
        'n_iden_propietario',
        'nom_propietario',
        'estado',
        'fecha_baja',
        'fecha_devolucion',
        'mover_origen',
    ];

    public static function registrar($data = array())
    {
        $movimiento = new Movimiento();
        $movimiento->fill($data);
        $movimiento->setFechaHora();
        switch ($movimiento->id_tipo_movimiento) {
            case 5:
            case 6:
            case 7:
            case 8:
                $movimiento->cantidad = (-1) * $movimiento->cantidad;
        }
        $movimiento->save();
        Auditoria::Registrar($data["IdEmpleado"], $movimiento->getTable(), "Registrar", $movimiento->id);
        return $movimiento;
    }

    public static function actualizarStockContenedor(Movimiento $movimiento)
    {
        $contenedor = Contenedor::find($movimiento->id_contenedor);
        $contenedor->disponibilidad = $contenedor->disponibilidad + $movimiento->cantidad;
        $movimiento->saldo = $contenedor->disponibilidad;
        $contenedor->save();
        $movimiento->save();
    }

    public static function actualizarUbicacionContenedor(Movimiento $movimiento)
    {
        switch ($movimiento->tipo_destino) {
            case 'INTERNO':
                $contenedor = Contenedor::find($movimiento->id_contenedor);
                $contenedor->es_origen = false;
                $movimiento->id_servicio_anterior = $contenedor->id_servicio_actual;
                $movimiento->ubicacion_anterior = $contenedor->ubicacion_actual;
                $contenedor->id_servicio_actual = $movimiento->id_servicio_actual;
                $contenedor->ubicacion_actual = Servicio::find($movimiento->id_servicio_actual)->Nombre;
                $movimiento->ubicacion_actual = $contenedor->ubicacion_actual;
                $contenedor->save();
                $movimiento->save();
                break;
            case 'EXTERNO':
                $contenedor = Contenedor::find($movimiento->id_contenedor);
                $contenedor->es_origen = false;
                $movimiento->id_servicio_anterior = $contenedor->id_servicio_actual;
                $movimiento->ubicacion_anterior = $contenedor->ubicacion_actual;
                $contenedor->id_servicio_actual = $movimiento->id_servicio_actual;
                $contenedor->ubicacion_actual = $movimiento->ubicacion_actual;
                $contenedor->save();
                $movimiento->save();
                break;
            case 'SIN MOVIMIENTO':
                $contenedor = Contenedor::find($movimiento->id_contenedor);
                $contenedor->es_origen = true;
                $movimiento->id_servicio_anterior = $contenedor->id_servicio_actual;
                $movimiento->ubicacion_anterior = $contenedor->ubicacion_actual;
                $movimiento->id_servicio_actual = $contenedor->id_servicio_actual;
                $movimiento->ubicacion_actual = $contenedor->ubicacion_actual;
                $contenedor->save();
                $movimiento->save();
        }
    }

    public static function revertirStockContenedor(Movimiento $movimiento)
    {
        switch ($movimiento->id_tipo_movimiento) {
            case 5:
            case 6:
            case 7:
            case 8:
                $movimiento->cantidad = (-1) * $movimiento->cantidad;
        }

        $contenedor = Contenedor::find($movimiento->id_contenedor);
        $contenedor->disponibilidad = $contenedor->disponibilidad + $movimiento->cantidad;
        $contenedor->save();
    }

    public static function revertirUbicacionContenedor(Movimiento $movimiento)
    {
        $contenedor                     = Contenedor::find($movimiento->id_contenedor);
        $contenedor->id_servicio_actual = $movimiento->id_servicio_anterior;
        $contenedor->ubicacion_actual   = $movimiento->ubicacion_anterior;
        $contenedor->es_origen          = ($contenedor->id_servicio_actual == $contenedor->id_servicio_origen);
        $contenedor->save();
    }

    public function setFechaHora()
    {
        $this->fecha = date('Y-m-d');
        $this->hora = date("H:i:s");
    }

    public function getFechaDesAttribute()
    {
        return ($this->fecha) ? $this->fecha->format('d-m-Y') : '';
    }

    public function getHoraDesAttribute()
    {
        return ($this->hora) ? substr($this->hora, 0, 8) : null;
    }

    public function getEstadoDesAttribute()
    {
        return $this->estado == 1 ? 'ACTIVO' : 'ANULADO';
    }

    public function getServicioDesAttribute()
    {
        $servicio = Servicio::find($this->id_servicio_actual);
        return $servicio ? $servicio->Nombre : '';
    }

    public function tipo_movimiento()
    {
        return $this->belongsTo('App\Models\Oxigeno\TipoMovimiento', 'id_tipo_movimiento', 'id');
    }

    public function contenedor()
    {
        return $this->belongsTo('App\Models\Oxigeno\Contenedor', 'id_contenedor', 'id');
    }

    public function tipo_receta()
    {
        return $this->belongsTo('App\Models\Oxigeno\TipoReceta', 'id_tipo_receta', 'id');
    }

    public function carta_garantia()
    {
        return $this->belongsTo('App\Models\Oxigeno\CartaGarantia', 'id_carta_garantia', 'id');
    }

    public function getPlantaProductoraAttribute()
    {
        $coleccion = ["serie" => ""];
        $produccion = Produccion::find($this->guia_produccion);
        if($produccion)
        {
            return Contenedor::find($produccion->id_contenedor);
        }
        else
        {
            return $coleccion;
        }
    }


}


