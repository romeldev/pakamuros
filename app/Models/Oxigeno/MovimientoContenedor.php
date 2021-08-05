<?php

namespace App\Models\Oxigeno;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class MovimientoContenedor extends Model
{
    protected $table = 'ox_movimientos_contenedor';
    public $timestamps = false;
    public $incrementing = true;
    protected $dates = ['fecha_reg', 'fecha_traslado'];
    protected $appends = ['fecha_hora_traslado'];
    protected $with = ['contenedores'];
    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'fecha_reg' => 'datetime:d-m-Y h:i A',
        'fecha_traslado' => 'datetime:d-m-Y',
    ];

    protected $fillable = [
        'id',
        'id_motivo',
        'serie',
        'nro_documento',
        'tipo_cliente',
        'id_atencion',
        'id_paciente',
        'id_dependencia',
        'cliente',
        'id_servicio_origen',
        'id_servicio_destino',
        'id_empleado_registra',
        'id_empleado_transporta',
        'id_empleado_recibe',
        'fecha_traslado',
        'hora_traslado',
        'observacion',
    ];

    public function getFechaHoraTrasladoAttribute()
    {
        return  date('Y-m-d', strtotime($this->fecha_traslado)) . " " . date('h:i A', strtotime($this->hora_traslado));
    }

    public function actualizarServicioContenedor()
    {
        return DB::table('ox_contenedor')->where('id', '=', $this->id_contenedor)
            ->update([
                'id_servicio_origen' => $this->id_servicio_origen,
                'id_servicio_actual' => $this->id_servicio_destino,
            ]);
    }

    public static function registrar(Request $request)
    {
        $last_mov = DB::table('ox_movimientos_contenedor')->orderBy('id', 'desc')->first();
        $request->merge([
            'id'        => $last_mov == null ? 1 : (int) $last_mov->id + 1
        ]);
        DB::unprepared('SET IDENTITY_INSERT ox_movimientos_contenedor ON');
        $movimiento = self::create($request->all());
        $movimiento->actualizarServicioContenedor();
        DB::unprepared('SET IDENTITY_INSERT ox_movimientos_contenedor OFF');
        return $movimiento;
    }
    /**
     * The contenedores that belong to the prescripcion.
     */
    public function contenedores()
    {
        return $this->belongsToMany('App\Models\Oxigeno\Contenedor', "ox_movimiento_contenedor_contenedor", "movimiento_contenedor_id", "contenedor_id", "id", "id")
            ->select(
                'ox_contenedor.id',
                'id_tipo_contenedor',
                'id_servicio_actual',
                'disponibilidad',
                'capacidad',
                'serie',
                'n_iden_propietario',
                'tc.descripcion as tipo',
                DB::raw("serie +'-'+tc.descripcion as text")
            )
            ->join('ox_tipo_contenedor as tc', 'id_tipo_contenedor', 'tc.id');
    }
    public function scopeSelectedView($query)
    {
        return $query->select('Examenes.IdExamen', 'Examenes.Descripcion', 'Examenes.custom_view', "Examenes.IdOrdenLaboratorio", "Examenes.clave_e")->where("custom_view", "!=", NULL);
    }
}
