<?php

namespace App\Models\Oxigeno;

use App\Models\Auditoria;
use App\Models\DepartamentoHospital;
use Illuminate\Database\Eloquent\Model;

class Contenedor extends Model
{
    protected $table = 'ox_contenedor';
    protected $dates = ['f_prueba', 'fecha_baja'];
    protected $appends = ['estado_descripcion', 'esorigen_descripcion', 'descripcion', 'servicio_des', 'servicio_actual_des', 'servicio_origen_des'];
    public $timestamps = false;
    protected $casts    = [
        'capacidad' => 'float',
        'capacidad_produccion' => 'float',
        'disponibilidad' => 'float'
    ];
    protected $fillable = [
        'id_tipo_contenedor',
        'id_marca',
        'capacidad',
        'capacidad_produccion',
        'material',
        'serie',
        'n_epatrimonial',
        'id_tipo_propietario',
        'n_iden_propietario',
        'nom_propietario',
        'f_prueba',
        'est_conservacion',
        'disponibilidad',
        'id_servicio_origen',
        'es_origen',
        'id_servicio_actual',
        'ubicacion_actual',
        'estado',
        'motivo_baja',
        'usuario_baja',
        'fecha_baja',
        'observacion',
        'valvula',
        'regulador',
        'manometro',
        'flujometro',
        'frasco_humidificador',
        'carro_portable',
    ];

    public static function registrar($data = Array())
    {
        $contenedor = new Contenedor();
        $contenedor->fill($data);
        $contenedor->save();
        Auditoria::Registrar($data["IdEmpleado"], $contenedor->getTable(), "Registrar", $contenedor->id);

        // Registrar el stock inicial


        return $contenedor;
    }

    public static function registrarStockInicial(Contenedor $contenedor)
    {
        $movimiento = new Movimiento();
        $movimiento->fill(
          [
              'id_tipo_movimiento' => 9,
              'id_contenedor' => $contenedor->id,
              'cantidad' => $contenedor->disponibilidad,
              'saldo' => $contenedor->disponibilidad,
              'tipo_destino' => 'SIN MOVIMIENTO',
              'id_servicio_actual' => $contenedor->id_servicio_actual,
              'ubicacion_actual' => $contenedor->ubicacion_actual,
              'id_servicio_origen' => $contenedor->id_servicio_actual,
              'ubicacion_anterior' => $contenedor->ubicacion_actual
          ]);
        $movimiento->setFechaHora();
        $movimiento->save();
    }

    public function getEstadoDescripcionAttribute()
    {
        return $this->estado==1?"ACTIVO":"DE BAJA";
    }

    public function getEsorigenDescripcionAttribute()
    {
        return $this->es_origen==1?"SÍ":"NO";
    }

    public function getDescripcionAttribute()
    {
        $tipo = $this->tipo_contenedor->descripcion;
        if($this->id_tipo_contenedor != 4)
        {
            return "$tipo - SERIE: {$this->serie} | CAP: {$this->capacidad} m3 | DISP: {$this->disponibilidad} m3";
        }
        else
        {
            return "$tipo - SERIE: {$this->serie} | CAP. PROD: {$this->capacidad_produccion} m3/h";
        }
    }

    public function getServicioDesAttribute()
    {
        $servicio = Servicio::find($this->id_servicio_actual);
        return $servicio ? $servicio->Nombre: '';
    }

    public function getServicioActualDesAttribute()
    {
        $servicio = Servicio::find($this->id_servicio_actual);
        return $servicio ? $servicio->DescripcionLarga: '';
    }

    public function getServicioOrigenDesAttribute()
    {
        $servicio = Servicio::find($this->id_servicio_origen);
        return $servicio ? $servicio->DescripcionLarga: '';
    }

    public function marca()
    {
        return $this->belongsTo('App\Models\Oxigeno\Marca','id_marca','id');
    }

    public function tipo_propietario()
    {
        return $this->belongsTo('App\Models\Oxigeno\TipoPropietario','id_tipo_propietario','id');
    }

    public function tipo_contenedor()
    {
        return $this->belongsTo('App\Models\Oxigeno\TipoContenedor','id_tipo_contenedor','id');
    }
}
