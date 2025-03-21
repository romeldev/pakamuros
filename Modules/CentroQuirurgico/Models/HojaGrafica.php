<?php

namespace Modules\CentroQuirurgico\Models;

use App\SIGH\Models\Common\Atencion;
use Carbon\Carbon;

class HojaGrafica extends Atencion
{


    // TURNOS:
    // M=Mañana: 7:30 a 13:29
    // M=Mañana: 13:30 a 19:29
    // N=Noche: 19:30 a 7:29



    public static function calTurno($codigo, $fecha)
    {
        $turno = static::turnos()[$codigo];

        $hi = (int) explode(':', $turno[0])[0] ?? null;
        $mi = (int) explode(':', $turno[0])[1] ?? null;

        $hf = (int) explode(':', $turno[1])[0] ?? null;
        $mf = (int) explode(':', $turno[1])[1] ?? null;

        $inicio = Carbon::create($fecha->year, $fecha->month, $fecha->day, $hi, $mi);
        $fin = Carbon::create($fecha->year, $fecha->month, $fecha->day, $hf, $mf);


        if ($codigo == 'N') {
            // verficiar si la fecha $fin es menor a la fecha $inicio, sumar un dia al $fin
            if ($fin->lt($inicio)) $fin->addDay();
        }

        return (object) [
            'inicio' => $inicio,
            'fin' => $fin,
        ];
    }


    public function registrosSv()
    {
        return $this->hasMany(SignoVital::class, 'IdAtencion', 'IdAtencion');
    }

    public function registrosE24()
    {
        return $this->hasMany(Egreso24::class, 'IdAtencion', 'IdAtencion');
    }


    // calcular datos segun los datos de la toma de signos vitales y los registro de gresos en 24 horas
    public function calDatosPorHoja($IdEstancia = 0)
    {
        if ($IdEstancia > 0) {
            $signosVitales = $this->registrosSv->where('IdEstanciaHospitalaria', $IdEstancia);
        } else $signosVitales = $this->RegistrosSv;

        $this->setRelation('RegistrosSv', $signosVitales);
        $this->load([/*'RegistrosSv',*/'RegistrosE24.Detalles']);
        // ultima fecha de toma de signos vitales


        $fechaInicio = $this->RegistrosSv->min('Fecha') ?? Carbon::now();
        $fechaFin = $this->RegistrosSv->max('Fecha') ?? Carbon::now()->addDays(6);

        //si el primer turno es turno noche del siguiente dia, restamos un dia a la fecha de inicio
        if (self::getTurnoNocheSiguienteDia($this->RegistrosSv)) $fechaInicio = $fechaInicio->subDay();

        $fecha = $fechaInicio->clone();

        $hojas =  [];
        $nroHoja = 0;
        $indexHoja = 0;

        // dd($fechaInicio->format('Y-m-d H:i'), $fechaFin->format('Y-m-d H:i'));

        $count = [];
        $svCopy = $this->RegistrosSv->map(function ($item) { // replica de la relacion
            return $item->replicate();
        });
        $signosVitalesOrdenados = $signosVitales->sortBy('FechaCreacion');


        // while($fecha->copy()->startOfDay()->lte($fechaFin->copy()->startOfDay()))
        // {
        //     if(!isset($hojas[$nroHoja]['FechaInicio'])){
        //         // calcular inicio y fin de la hoja
        //         $hojas[$nroHoja]['FechaInicio'] = Turno::rangoPorTurno('M', $fecha->clone())->Inicio;
        //         $hojas[$nroHoja]['FechaFin'] = Turno::rangoPorTurno('N', $fecha->clone()->addDays(6))->Fin;
        //         // $hojas[$nroHoja]['FechaInicio'] = Turno::rangoPorTurno('M', $fechaInicio)->Inicio->format('Y-m-d H:i');
        //         // $hojas[$nroHoja]['FechaFin'] = Turno::rangoPorTurno('N', $fechaInicio->clone()->addDays(6))->Fin->format('Y-m-d H:i');
        //     }

        //     $hojas[$nroHoja]['SignosVitales'][$fecha->format('Y-m-d')] = $this->calSignosVitalesPorDia($fecha, /*$this->RegistrosSv*/ $svCopy);
        //     $hojas[$nroHoja]['PesosTallas'][$fecha->format('Y-m-d')] = $this->calPesosTallasPorDia($fecha, $this->RegistrosSv);
        //     $hojas[$nroHoja]['Egresos24'][$fecha->format('Y-m-d')] = $this->calEgresos24PorDia($fecha, $this->RegistrosE24);

        //     $indexHoja++;

        //     if($indexHoja==7) {
        //         $nroHoja++;
        //         $indexHoja = 0;
        //     }

        //     // $count[] = $fecha->format('Y-m-d H:i:s').' <= '.$fechaFin->format('Y-m-d H:i:s');

        //     $fecha->addDay();
        // }





        // Ordenar los signos vitales por FechaCreacion
        $signosVitalesOrdenados = $signosVitales->sortBy('FechaCreacion');
        // Si hay registros, inicializar la hoja
        if ($signosVitalesOrdenados->isNotEmpty()) {
            $hojas[$nroHoja] = [
                'FechaInicio' => $signosVitalesOrdenados->first()->FechaCreacion->format('Y-m-d H:i'),
                'FechaFin' => $signosVitalesOrdenados->last()->FechaCreacion->format('Y-m-d H:i'),
                'Intervalos' => [],  // Se llenará con las horas de la FechaCreacion
                'SignosVitales' => [],
                'PesosTallas' => [],
                'Egresos24' => [],
            ];

            // Iterar sobre cada registro de signos vitales
            foreach ($signosVitalesOrdenados as $signoVital) {
                // Guardar la hora de FechaCreacion en Intervalos
                $horaCreacion = $signoVital->FechaCreacion->format('H:i');
                $hojas[$nroHoja]['Intervalos'][] = $horaCreacion;

                // Almacenar los datos de cada registro bajo su FechaCreacion
                // $hojas[$nroHoja]['SignosVitales'][$signoVital->FechaCreacion->format('Y-m-d H:i')] =
                //     $this->calSignosVitalesPorDia($signoVital->FechaCreacion, $this->RegistrosSv);

                $hojas[$nroHoja]['PesosTallas'][$signoVital->FechaCreacion->format('Y-m-d H:i')] =
                    $this->calPesosTallasPorDia($signoVital->FechaCreacion, $this->RegistrosSv);

                $hojas[$nroHoja]['Egresos24'][$signoVital->FechaCreacion->format('Y-m-d H:i')] =
                    $this->calEgresos24PorDia($signoVital->FechaCreacion, $this->RegistrosE24);
            }
        }



        //dd($count, $hojas[0]['SignosVitales']);
        /*if(self::modificaHoja($fechaInicio, $this->RegistrosSv)) // si no hay turno mañana coge y hay turno noche que le pertenece a la fecha
            $hojas = self::modificarHoja($hojas, $fechaInicio, $this->RegistrosSv); // inserta la ultima toma del turno noche*/

        return $hojas;
    }

    public function calDatos()
    {
        $this->load(['RegistrosSv', 'RegistrosE24.Detalles']);
        // ultima fecha de toma de signos vitales

        $fechaInicio = $this->RegistrosSv->min('Fecha');
        $fechaFin = $this->RegistrosSv->max('Fecha');

        $fecha = $fechaInicio->clone();



        $egresos24 = [];
        $pesosTallas = [];
        $signosVitales = [];



        $hojas =  [];
        $nroHoja = 0;

        while ($fecha->lte($fechaFin)) {

            $pesosTallas[$fecha->format('Y-m-d')] = $this->calPesosTallasPorDia($fecha, $this->RegistrosSv);
            $egresos24[$fecha->format('Y-m-d')] = $this->calEgresos24PorDia($fecha, $this->RegistrosE24);
            $signosVitales[$fecha->format('Y-m-d')] = $this->calSignosVitalesPorDia($fecha, $this->RegistrosSv);


            $hojas[$nroHoja]['Egresos24'] = $pesosTallas[$fecha->format('Y-m-d')] = $this->calPesosTallasPorDia($fecha, $this->RegistrosSv);
            $hojas[$nroHoja]['PesosTallas'] = $egresos24[$fecha->format('Y-m-d')] = $this->calEgresos24PorDia($fecha, $this->RegistrosE24);
            $hojas[$nroHoja]['SignosVitales'] = $signosVitales[$fecha->format('Y-m-d')] = $this->calSignosVitalesPorDia($fecha, $this->RegistrosSv);

            $fecha->addDay();
        }

        //diferencia en dias entre inicio y fin
        $days = $fechaFin->diffInDays($fechaInicio) + 1;
        $nroHojas = (int) ceil($days / 7);

        $data = [
            'FechaInicio' => $fechaInicio,
            'FechaFin' => $fechaFin,
            'Egresos24' => $egresos24,
            'PesosTallas' => $pesosTallas,
            'SignosVitales' => $signosVitales,
        ];
        // dd($data);
        return $data;
    }

    public function calSignosVitalesPorDia($fecha, $data)
    { //dd($data);
        $turnoInicio = Turno::rangoPorTurno('M', $fecha)->Inicio;
        $turnoFin = Turno::rangoPorTurno('N', $fecha)->Fin;

        $turnosProcesados = []; //
        /*$tomasPorTurno = $data->filter(function($sv) use($turnoInicio, $turnoFin) {
            return $sv->Fecha->gte($turnoInicio) && $sv->Fecha->lte($turnoFin);
        })
        ->sortBy('Fecha')
        ->map(function($sv){

            $turno = Turno::calculaTurnoPorFecha($sv->Fecha);

            
            $minutosTurno = $turno->Inicio->diffInMinutes($turno->Fin);
            $minutosToma = $sv->Fecha->diffInMinutes($turno->Inicio);

            $celda = $turno->Numero + $minutosToma/$minutosTurno;


            $body = [
                'Presion' => $sv->Presion,
                'Temp' => $sv->Temp,
                'Pulso' => $sv->Pulso,
                'Sato2' => $sv->Sato2,
                'Fc' => $sv->Fc,
                'Fr' => $sv->Fr,
                'Ps' => $sv->PresionSistolica,
                'Pd' => $sv->PresionDiastolica,
                'Fecha' => $sv->Fecha,
                'Hora' => $sv->Fecha->format('H:i'),
                'FechaHora' => $sv->Fecha->format('Y-m-d H:i'),

                'MinutosTurno' => $minutosTurno,
                'MinutosToma' => $minutosToma,
                'NumeroTurno' => $turno->Numero,
                'Celda' => $celda,
            ];
            
            return $body;
        })->toArray();*/

        $tomasPorTurno = $data->filter(function ($sv) use ($turnoInicio, $turnoFin) {
            return $sv->Fecha->gte($turnoInicio) && $sv->Fecha->lte($turnoFin);
        })
            ->sortBy('Fecha')
            ->map(function ($sv) use (&$turnosProcesados) {

                $turno = Turno::calculaTurnoPorFecha($sv->Fecha);
                if (in_array($turno->Numero, $turnosProcesados)) { // solo un registro por turno
                    return null;
                }

                $turnosProcesados[] = $turno->Numero;

                //dd($sv->Fecha);
                //cambio de hora a toma
                if (!$turno->DiaAnterior) {
                    $codigo = $turno->Codigo;
                    $hora = self::AsignaHoraTurno($codigo);
                    $sv->Fecha = $sv->Fecha->setTime($hora[0], $hora[1], 0);
                }

                $minutosTurno = $turno->Inicio->diffInMinutes($turno->Fin);
                $minutosToma = $sv->Fecha->diffInMinutes($turno->DiaAnterior ? $turno->Inicio->subDay()->addMinute() : $turno->Inicio); //para turnos noche que coge dia siguiente 

                $celda = $turno->Numero + $minutosToma / $minutosTurno;


                $body = [
                    'Presion' => $sv->Presion,
                    'Temp' => $sv->Temp,
                    'Pulso' => $sv->Pulso,
                    'Sato2' => $sv->Sato2,
                    'Fc' => $sv->Fc,
                    'Fr' => $sv->Fr,
                    'Ps' => $sv->PresionSistolica,
                    'Pd' => $sv->PresionDiastolica,
                    'Fecha' => $sv->Fecha,
                    'Hora' => $sv->Fecha->format('H:i'),
                    'FechaHora' => $sv->Fecha->format('Y-m-d H:i'),

                    'MinutosTurno' => $minutosTurno,
                    'MinutosToma' => $minutosToma,
                    'NumeroTurno' => $turno->Numero,
                    'Celda' => $celda,
                ];

                return $body;
            })->filter()->toArray();
        return $tomasPorTurno;
    }

    public function calPesosTallasPorDia($fecha, $data)
    {
        $start = Turno::rangoPorTurno('M', $fecha)->Inicio;
        $end = Turno::rangoPorTurno('N', $fecha)->Fin;

        $ultimaTomaSv = $data->filter(function ($sv) use ($start, $end) {
            return $sv->Fecha->gte($start) && $sv->Fecha->lte($end);
        })->sortByDesc('Fecha')->first();

        /*$ultimaTomaSv = $data->filter(function($sv) use ($fecha) {
            return $sv->Fecha->isSameDay($fecha);
        })->sortByDesc('Fecha')->first();*/

        return [
            'Peso' => $ultimaTomaSv ? $ultimaTomaSv->Peso : null,
            'Talla' => $ultimaTomaSv ? $ultimaTomaSv->Talla : null,
            'Sato2' => $ultimaTomaSv ? $ultimaTomaSv->Sato2 : null,
        ];
    }

    public function calEgresos24PorDia($fecha, $data)
    {
        $start = Turno::rangoPorTurno('M', $fecha)->Inicio;
        $end = Turno::rangoPorTurno('N', $fecha)->Fin;

        /*$items = $data->filter(function($egreso) use ($fecha) {
            return $egreso->FechaRegistro->isSameDay($fecha);
        });*/

        $items = $data->filter(function ($egreso) use ($start, $end) {
            return $egreso->FechaRegistro->gte($start) && $egreso->FechaRegistro->lte($end);
        });

        // Aplanar detalles
        $detallesPlain = $items->map(function ($egreso) {
            return $egreso->Detalles;
        })->flatten();


        $arr['DIUR'] = $detallesPlain->where('Codigo', 'DIUR')->sum('Valor');
        $arr['DEP'] = $detallesPlain->where('Codigo', 'DEP')->sum('Valor');
        $arr['VOM'] = $detallesPlain->where('Codigo', 'VOM')->sum('Valor');
        $arr['ASP'] = $detallesPlain->where('Codigo', 'ASP')->sum('Valor');
        $arr['DRE01'] = $detallesPlain->where('Codigo', 'DRE01')->sum('Valor');
        $arr['OE01'] = $detallesPlain->where('Codigo', 'OE01')->sum('Valor');
        $arr['OE02'] = $detallesPlain->where('Codigo', 'OE02')->sum('Valor');

        return $arr;
    }

    public static function buildDatasets($data, $nroHoja, $fechaInicioHoja)
    {
        $dataTemp = [];
        $dataFc = [];
        $dataFr = [];
        $dataPa = [];
        $dataTemp = static::generateDatasetFake(35, 40);
        $dataFc = static::generateDatasetFake(40, 160);
        $dataFr = static::generateDatasetFake(10, 70);

        // $dataTemp = static::generateDatasetFromData('Temp', $data, $nroHoja, $fechaInicioHoja);
        // $dataFc = static::generateDatasetFromData('Fc', $data, $nroHoja, $fechaInicioHoja);
        // $dataFr = static::generateDatasetFromData('Fr', $data, $nroHoja, $fechaInicioHoja);
        // $dataPa = static::generateDatasetFromData('Presion', $data, $nroHoja, $fechaInicioHoja);

        $datasets = [
            'PA' => [
                'minValue' => 0,
                'maxValue' => 300,
                'center' => [15, 121],
                'color' => 'grey',
                'circle' => false,
                'data' => $dataPa,
                'minCell' => 36,
                'maxCell' => 66,
                'type' => 'barras',
            ],
            'TEMP' => [
                'minValue' => 35,
                'maxValue' => 41,
                'center' => [105, 286],
                'color' => 'blue',
                'circle' => true,
                'maxColorValue' => 37,
                'maxColor' => 'blue',
                'data' => $dataTemp,
                // 'data' => [
                //     [0.5, 40],
                //     [0.7, 40],
                //     [1.5, 36],
                //     [2.5, 37],
                //     [3.5, 41.5],
                //     [4.5, 34.5],
                // ],
                'minCell' => 36,
                'maxCell' => 66,
                'type' => 'lineas-temp',
            ],
            'FC' => [
                'minValue' => 40,
                'maxValue' => 160,
                'center' => [195, 616],
                'color' => 'red',
                'circle' => true,
                'data' => $dataFc,
                'minCell' => 1,
                'maxCell' => 61,
                'type' => 'lineas',
            ],
            'FR' => [
                'minValue' => 10,
                'maxValue' => 70,
                'center' => [105, 671],
                'color' => 'blue',
                'circle' => true,
                'data' => $dataFr,
                'minCell' => 1,
                'maxCell' => 31,
                'type' => 'lineas',
            ],
        ];

        return $datasets;
    }

    public static function generateDatasetFromData($key, $data, $nroHoja, $fechaInicioHoja)
    {
        $points = [];

        $counter = 0;


        foreach ($data as $fechaTurno => $tomasPorTurno) {
            foreach ($tomasPorTurno as $toma) {
                $valorY = $toma[$key]; // valor real tomado
                $valorX = null; // valor en celdas basado en la fecha y hora de la toma


                $nroDia = $fechaInicioHoja->diffInDays($toma['Fecha']);

                $valorX = ($nroDia * 3) + $toma['Celda'];

                // $valorX = $valorX - (7 * $nroHoja);

                $points[] = [$valorX, $valorY];
            }
        }

        if ($nroHoja == 1) {
            // dd($points, $nroHoja);
        }

        return $points;
    }

    public static function generateDatasetFromDataOld($key, $data)
    {
        $hojaFechaInicio = null;
        $hojaFechaFin = null;


        $points = [];

        $counter = 1;

        foreach ($data as $fechaTurno => $tomasPorTurno) {
            if ($hojaFechaInicio == null) {
                $turnoM = static::calTurno('M', Carbon::create($fechaTurno));
                $turnoN = static::calTurno('N', Carbon::create($fechaTurno)->addDays(6));
                $hojaFechaInicio = $turnoM->inicio;
                $hojaFechaFin = $turnoN->fin;

                $totalMinutos = $hojaFechaInicio->diffInMinutes($hojaFechaFin);

                // if($counter==2) {
                //     dd('establecer tiempo');
                // }
            }

            foreach ($tomasPorTurno as $toma) {
                $valorX = $toma[$key]; // valor real tomado
                $valorY = null; // valor en px basado en la fecha y hora de la toma


                $valorYMinutos = $toma['Fecha']->diffInMinutes($hojaFechaInicio);

                $x0 = 270;
                $x1 = 900;

                $y0 = 0;
                $y1 = $totalMinutos;


                $y = $valorYMinutos;
                $valorY = interpolar($y0, $x0, $y1, $x1, $y);

                $valorYC = ($valorY - 270) / 30;

                // dd([
                //     'x0' => $x0,
                //     'x1' => $x1, 
                //     'y0' => $y0,
                //     'y1' => $y1,
                //     'y' => $y,
                //     'X' => $valorY,
                // ]);



                // $point = [$valorY, $valorX];
                $point = [$valorYC, $valorX];

                $points[] = $point;



                // if($counter==2){
                //     dd($counter, [
                //         'x0' => $x0.' px',
                //         'x1' => $x1.' px', 
                //         'y0' => $y0.' min',
                //         'y1' => $y1.' min',
                //         'y' => $y.' min',
                //         'X' => $valorY.' px',
                //     ]);
                // }

                $counter++;
            }
        }

        return $points;
    }

    public static function generateDatasetFake($min, $max, $cant = 21)
    {
        $arr = [];
        for ($i = 0; $i < $cant; $i++) {

            $x = $i + mt_rand(100000, 900000) / 1000000.0;

            $y = rand($min, $max) + mt_rand(100000, 900000) / 1000000.0;

            $arr[] = [$x, $y];
        }

        return $arr;
    }

    public static function getTurnoNocheSiguienteDia($data)
    {
        if (count($data) == 0) return false;
        $firstToma = $data->sortBy('Fecha')->first();
        $turno = Turno::calculaTurnoPorFecha($firstToma->Fecha);
        return $turno->DiaAnterior;
    }

    public static function existeTurnoM($fecha, $data)
    {
        //dd($data);
        $turnoM = Turno::rangoPorTurno('M', $fecha);
        $svTurnoM = $data->filter(function ($sv) use ($turnoM) {
            return $sv->Fecha->gte($turnoM->Inicio) && $sv->Fecha->lte($turnoM->Fin);
        });
        //dd($svTurnoM);
        return !$svTurnoM->isEmpty();
    }

    public static function ultimoRegistroTurnoN($fecha, $data)
    {
        $fecha = $fecha->copy();
        $fechaAnterior = $fecha->subDay();
        $turnoN = Turno::rangoPorTurno('N', $fechaAnterior);
        $svTurnoN = $data->filter(function ($sv) use ($turnoN) {
            return $sv->Fecha->gte($turnoN->Inicio) && $sv->Fecha->lte($turnoN->Fin);
        })->sortBy('Fecha');
        $sv = $svTurnoN->last();

        $turnoM = Turno::rangoPorTurno('M', $fecha);

        $minutosTurno = $turnoN->Inicio->diffInMinutes($turnoN->Fin);
        $minutosToma = $turnoM->Fin->subMinutes(30)->diffInMinutes($turnoM->Inicio);

        $celda = $turnoM->Numero + $minutosToma / $minutosTurno;


        return  [
            'Presion' => $sv->Presion,
            'Temp' => $sv->Temp,
            'Pulso' => $sv->Pulso,
            'Sato2' => $sv->Sato2,
            'Fc' => $sv->Fc,
            'Fr' => $sv->Fr,
            'Ps' => $sv->PresionSistolica,
            'Pd' => $sv->PresionDiastolica,
            'Fecha' => $sv->Fecha,
            'Hora' => $sv->Fecha->format('H:i'),
            'FechaHora' => $sv->Fecha->addDay()->format('Y-m-d H:i'),

            'MinutosTurno' => $minutosTurno,
            'MinutosToma' => $minutosToma,
            'NumeroTurno' => $turnoM->Numero, //$turnoN->Numero,
            'Celda' => $celda,
        ];
    }

    public static function modificaHoja($fechaInicio, $sv)
    {
        if (!self::existeTurnoM($fechaInicio, $sv)) {
            if (self::getTurnoNocheSiguienteDia($sv)) {
                return true;
            }
        }
        return false;
    }

    public static function modificarHoja($hojas, $fechaInicio, $sv)
    {
        $signosVitales = &$hojas[0]['SignosVitales'][$fechaInicio->format('Y-m-d')];
        array_unshift($signosVitales, self::ultimoRegistroTurnoN($fechaInicio, $sv));
        return $hojas;
    }

    public static function AsignaHoraTurno($codigo)
    {
        //$turno = Turno::data()->where('Codigo', $codigo)->first();
        $turno = Turno::rangoPorTurno($codigo, now());
        $hora = $turno->Inicio->addMinutes($turno->Minutos / 2)->format('H:i');
        $hora = explode(':', $hora);
        //dd($hora);
        switch ($codigo) {
            case 'M':
                return $hora; //[10,30];
            case 'T':
                return $hora; //[16,30];
            case 'N':
                return [11, 59];
        }
    }
}
