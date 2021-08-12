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
        'tipo_razon_social',
        'id_atencion',
        'id_paciente',
        'id_dependencia',
        'razon_social',
        'id_servicio_origen',
        'id_servicio_destino',
        'id_empleado_registra',
        'id_empleado_transporta',
        'id_empleado_recepciona',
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
        $servicio = DB::connection('sqlsrv_sigh')->table('Servicios')->selectRaw("IdServicio,Nombre")->where('IdServicio', '=', $this->id_servicio_destino)->first();
        return DB::table('ox_contenedor')
            ->join('ox_movimiento_contenedor_contenedor AS ox_mov_cont', 'ox_contenedor.id', 'ox_mov_cont.contenedor_id')
            ->where('ox_mov_cont.movimiento_contenedor_id', $this->id)
            ->update([
                'id_servicio_origen' => $this->id_servicio_origen,
                'id_servicio_actual' => $this->id_servicio_destino,
                'ubicacion_actual'   => $servicio === null ? '': $servicio->Nombre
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
        DB::unprepared('SET IDENTITY_INSERT ox_movimientos_contenedor OFF');
        $movimiento->contenedores()->attach($request['id_contenedores']);
        $movimiento->actualizarServicioContenedor();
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
                'ubicacion_actual',
                'nom_propietario',
                'disponibilidad',
                'capacidad',
                'serie',
                'n_iden_propietario',
                'tc.descripcion as tipo',
                DB::raw("serie +'-'+tc.descripcion as text")
            )
            ->join('ox_tipo_contenedor as tc', 'id_tipo_contenedor', 'tc.id')->withPivot('recepcionado');;
    }
}
