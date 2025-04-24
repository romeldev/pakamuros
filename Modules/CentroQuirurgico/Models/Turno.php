<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;



class Turno extends ModelBase
{
    protected $table = 'cqx_turnos';
    protected $primaryKey = 'Id';

    protected $fillable = [
        "descripcion",
        "sop",
        "activo",
        'Inicio',
        'Fin',
    ];

    public $casts = [
        'sop'       => 'boolean',
        'activo'    => 'boolean'
    ];



    public function getHoraInicioAttribute()
    {
        return (int) explode(':', $this->Inicio)[0]?? null;
    }

    public function getMinutoInicioAttribute()
    {
        return (int) explode(':', $this->Inicio)[1]?? null;
    }

    public function getHoraFinAttribute()
    {
        return (int) explode(':', $this->Fin)[0]?? null;
    }

    public function getMinutoFinAttribute()
    {
        return (int) explode(':', $this->Fin)[1]?? null;
    }

    public static function data()
    {
        return Cache::remember('turnos', 60, function () {
            return Turno::all();
        });
    }
    public function getNumeroAttribute()
    {
        switch($this->Codigo) {
            case 'M': return 0;
            case 'T': return 1;
            case 'N': return 2;
        }
    }
    public static function generarHoraAleatoria($fecha, $codigo=null) {

        $turnos = Turno::data();

        $turno = $turnos->where('Codigo', $codigo)->first();

        $start = Carbon::create($fecha->year, $fecha->month, $fecha->day, $turno->HoraInicio, $turno->MinutoInicio);

        $end = Carbon::create($fecha->year, $fecha->month, $fecha->day, $turno->HoraFin, $turno->MinutoFin);

        if($start->gt($end)) {
            $end->addDay();
        }

        $randomTimestamp = mt_rand( $start->timestamp, $end->timestamp);
        return Carbon::createFromTimestamp($randomTimestamp);
    }


    public static function rangoPorTurno($codigo, $fecha ,$anterior = false)
    {
        $turno = Turno::data()->where('Codigo', $codigo)->first();

        $start = Carbon::create($fecha->year, $fecha->month, $fecha->day, $turno->HoraInicio, $turno->MinutoInicio);

        $end = Carbon::create($fecha->year, $fecha->month, $fecha->day, $turno->HoraFin, $turno->MinutoFin);

        if($start->gt($end)) {
            $end->addDay();
        }

        return (object) [
            'Codigo' => $codigo,
            'Inicio' => $start,
            'Fin' => $end,
            'Minutos' => $start->diffInMinutes($end),
            'Numero' => $turno->Numero,
            'DiaAnterior' => $anterior,
        ];
    }

    public static function calculaTurnoPorFecha($fecha)
    {
        $turnoM = Turno::rangoPorTurno('M', $fecha);
        $turnoT = Turno::rangoPorTurno('T', $fecha);
        $turnoN = Turno::rangoPorTurno('N', $fecha);

        // dd([
        //     'M' => $turnoM->Inicio->format('Y-m-d H:i').' - '.$turnoM->Fin->format('Y-m-d H:i'),
        //     'T' => $turnoT->Inicio->format('Y-m-d H:i').' - '.$turnoT->Fin->format('Y-m-d H:i'),
        //     'N' => $turnoN->Inicio->format('Y-m-d H:i').' - '.$turnoN->Fin->format('Y-m-d H:i'),
        // ]);

        if($fecha->gte($turnoM->Inicio) && $fecha->lte($turnoM->Fin)) {
            return $turnoM;
        }

        if($fecha->gte($turnoT->Inicio) && $fecha->lte($turnoT->Fin)) {
            return $turnoT;          
        }

        if($fecha->gte($turnoN->Inicio) && $fecha->lte($turnoN->Fin)) {
            return $turnoN;   
        }
        if($fecha->lt($turnoM->Inicio)){ // si es menor es un dia anterior
            $turnoN->DiaAnterior = true;
            return $turnoN;
        }
    }
    public function saveData($request){
        
        $this->Codigo = $request->Codigo;
        $this->Descripcion = $request->Descripcion;
        $this->Inicio = $request->Inicio;
        $this->Fin = $request->Fin;
        $this->Color = $request->Color;
        $this->save();
        return $this;
    }

    public function deleteData(){
        return $this->delete();
    }




    public function scopeDisplaySelect($query)
    {
        return $query->orderBy('descripcion')->get()->transform(function ($row) {
            return [
                'value' => $row->id,
                'text' =>  $row->descripcion
            ];
        });
    }

    public function scopeIsSOP($query)
    {
        return $query->where('sop', true);
    }

    public function scopeIsNotSOP($query)
    {
        return $query->where('sop', false);
    }
}
