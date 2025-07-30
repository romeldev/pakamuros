<?php

namespace Modules\CentroQuirurgico\Models;

use Carbon\Carbon;
use Carbon\CarbonTimeZone;
use App\SIGH\Models\Common\Atencion;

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
    // public function calDatosPorHoja($IdEstancia = 0)
    // {
    //     if ($IdEstancia > 0) {
    //         $signosVitales = $this->registrosSv->where('IdEstanciaHospitalaria', $IdEstancia);
    //     } else $signosVitales = $this->RegistrosSv;

    //     $this->setRelation('RegistrosSv', $signosVitales);
    //     $this->load([/*'RegistrosSv',*/'RegistrosE24.Detalles']);
    //     // ultima fecha de toma de signos vitales


    //     $fechaInicio = $this->RegistrosSv->min('Fecha') ?? Carbon::now();
    //     $fechaFin = $this->RegistrosSv->max('Fecha') ?? Carbon::now()->addDays(6);

    //     //si el primer turno es turno noche del siguiente dia, restamos un dia a la fecha de inicio
    //     if (self::getTurnoNocheSiguienteDia($this->RegistrosSv)) $fechaInicio = $fechaInicio->subDay();

    //     $fecha = $fechaInicio->clone();

    //     $hojas =  [];
    //     $nroHoja = 0;
    //     $indexHoja = 0;

    //     // dd($fechaInicio->format('Y-m-d H:i'), $fechaFin->format('Y-m-d H:i'));

    //     $count = [];
    //     $svCopy = $this->RegistrosSv->map(function ($item) { // replica de la relacion
    //         return $item->replicate();
    //     });
    //     $signosVitalesOrdenados = $signosVitales->sortBy('Fecha');




    //     // Ordenar los signos vitales por FechaCreacion
    //     $signosVitalesOrdenados = $signosVitales->sortBy('Fecha');
    //     // Si hay registros, inicializar la hoja
    //     if ($signosVitalesOrdenados->isNotEmpty()) {
    //         $hojas[$nroHoja] = [
    //             'FechaInicio' => $signosVitalesOrdenados->first()->Fecha->format('Y-m-d H:i'),
    //             'FechaFin' => $signosVitalesOrdenados->last()->Fecha->format('Y-m-d H:i'),
    //             'Intervalos' => [],  // Se llenará con las horas de la FechaCreacion
    //             'SignosVitales' => [],
    //             'PesosTallas' => [],
    //             'Egresos24' => [],
    //         ];

    //         // Iterar sobre cada registro de signos vitales
    //         foreach ($signosVitalesOrdenados as $signoVital) {
    //             // Guardar la hora de FechaCreacion en Intervalos
    //             $fechaCreacion = $signoVital->Fecha->format('d/m');
    //             $hojas[$nroHoja]['fecha'][] = $fechaCreacion;

    //             $horaCreacion = $signoVital->Fecha->format('H:i');
    //             $hojas[$nroHoja]['Intervalos'][] = $horaCreacion;



    //             $hojas[$nroHoja]['SignosVitales'][$signoVital->Fecha->format('Y-m-d H:i')] =
    //                 $this->callSignosVitales($signoVital->Fecha, $this->RegistrosSv);


    //             $hojas[$nroHoja]['PesosTallas'][$signoVital->Fecha->format('Y-m-d H:i')] =
    //                 $this->calPesosTallasPorDia($signoVital->Fecha, $this->RegistrosSv);

    //             $hojas[$nroHoja]['Egresos24'][$signoVital->Fecha->format('Y-m-d H:i')] =
    //                 $this->calEgresos24PorDia($signoVital->Fecha, $this->RegistrosE24);
    //         }
    //     }




    //     return $hojas;
    // }
    public function calDatosPorHoja($IdEstancia = 0)
    {
        if ($IdEstancia > 0) {
            $signosVitales = $this->registrosSv->where('IdEstanciaHospitalaria', $IdEstancia);

            // Si no hay signos en la estancia actual, buscamos otra estancia de la atención que sí tenga signos
            if ($signosVitales->isEmpty()) {
                $signosVitales = $this->registrosSv->sortByDesc('Fecha')->filter(function ($sv) {
                    return $sv->IdEstanciaHospitalaria !== null;
                });

                if ($signosVitales->isNotEmpty()) {
                    // Tomamos la última estancia con signos vitales registrados
                    $IdEstancia = $signosVitales->first()->IdEstanciaHospitalaria;
                    $signosVitales = $this->registrosSv->where('IdEstanciaHospitalaria', $IdEstancia);
                }
            }
        } else {
            $signosVitales = $this->RegistrosSv;
        }

        $this->setRelation('RegistrosSv', $signosVitales);
        $this->load(['RegistrosE24.Detalles']);

        $fechaInicio = $this->RegistrosSv->min('Fecha') ?? Carbon::now();
        $fechaFin = $this->RegistrosSv->max('Fecha') ?? Carbon::now()->addDays(6);

        if (self::getTurnoNocheSiguienteDia($this->RegistrosSv)) {
            $fechaInicio = $fechaInicio->subDay();
        }

        $hojas = [];
        $nroHoja = 0;

       //  $signosVitalesOrdenados = $signosVitales->sortBy('Fecha');
       // $signosVitalesOrdenados = $signosVitales->sortBy('Fecha')->take(21);
        $signosVitalesOrdenados = $signosVitales->sortBy('Fecha')->values()->filter(function ($item, $key) {
            return $key % 2 === 0;
        })->take(21);


        if ($signosVitalesOrdenados->isNotEmpty()) {
            $hojas[$nroHoja] = [
                'FechaInicio' => $signosVitalesOrdenados->first()->Fecha->format('Y-m-d H:i'),
                'FechaFin' => $signosVitalesOrdenados->last()->Fecha->format('Y-m-d H:i'),
                'Intervalos' => [],
                'SignosVitales' => [],
                'PesosTallas' => [],
                'Egresos24' => [],
            ];

            foreach ($signosVitalesOrdenados as $signoVital) {
                $fechaCreacion = $signoVital->Fecha->format('d/m');
                $hojas[$nroHoja]['fecha'][] = $fechaCreacion;

                $horaCreacion = $signoVital->Fecha->format('H:i');
                $hojas[$nroHoja]['Intervalos'][] = $horaCreacion;

                $key = $signoVital->Fecha->format('Y-m-d H:i');
                $hojas[$nroHoja]['SignosVitales'][$key] = $this->callSignosVitales($signoVital->Fecha, $this->RegistrosSv);
                $hojas[$nroHoja]['PesosTallas'][$key] = $this->calPesosTallasPorDia($signoVital->Fecha, $this->RegistrosSv);
                $hojas[$nroHoja]['Egresos24'][$key] = $this->calEgresos24PorDia($signoVital->Fecha, $this->RegistrosE24);
            }
            // $signosVitalesOrdenados = $signosVitales->sortBy('Fecha');
            // $chunks = $signosVitalesOrdenados->chunk(21); // Divide en bloques de 21 registros

            // foreach ($chunks as $nroHoja => $grupo) {
            //     $hojas[$nroHoja] = [
            //         'FechaInicio' => $grupo->first()->Fecha->format('Y-m-d H:i'),
            //         'FechaFin' => $grupo->last()->Fecha->format('Y-m-d H:i'),
            //         'Intervalos' => [],
            //         'SignosVitales' => [],
            //         'PesosTallas' => [],
            //         'Egresos24' => [],
            //     ];

            //     foreach ($grupo as $signoVital) {
            //         $fechaCreacion = $signoVital->Fecha->format('d/m');
            //         $hojas[$nroHoja]['fecha'][] = $fechaCreacion;

            //         $horaCreacion = $signoVital->Fecha->format('H:i');
            //         $hojas[$nroHoja]['Intervalos'][] = $horaCreacion;

            //         $key = $signoVital->Fecha->format('Y-m-d H:i');
            //         $hojas[$nroHoja]['SignosVitales'][$key] = $this->callSignosVitales($signoVital->Fecha, $this->RegistrosSv);
            //         $hojas[$nroHoja]['PesosTallas'][$key] = $this->calPesosTallasPorDia($signoVital->Fecha, $this->RegistrosSv);
            //         $hojas[$nroHoja]['Egresos24'][$key] = $this->calEgresos24PorDia($signoVital->Fecha, $this->RegistrosE24);
            //     }
        }

        return $hojas;
    }



    public function callSignosVitales($Fecha, $RegistrosSv)
    {
        return $RegistrosSv->filter(function ($data) use ($Fecha) {
            // Asegurar que exista 'Fecha'
            if (!isset($data['Fecha'])) {
                return false;
            }

            // Convertir a Carbon si no lo es
            $fechaRegistro = $data['Fecha'] instanceof Carbon
                ? $data['Fecha']
                : Carbon::parse($data['Fecha']);

            // Comparar fecha exacta (hasta minutos)
            return $fechaRegistro->format('Y-m-d H:i') === $Fecha->format('Y-m-d H:i') &&
                isset($data['Temp'], $data['Fr']);
        })->map(function ($data) {
            return [
                'PA'   => $data['Presion'],
                'TEMP' => $data['Temp'],
                'FC'   => $data['Fc'],
                'FR'   => $data['Fr'],
            ];
        })->values(); // Reindexar colección si es necesario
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

        if (!($fecha instanceof Carbon)) {
            $fecha = Carbon::parse($fecha, new CarbonTimeZone('America/Lima'));
        }

        // Convertir todas las fechas a objetos Carbon antes de filtrar y ordenar
        $data->each(function ($sv) {
            if (!($sv->Fecha instanceof Carbon)) {
                $sv->Fecha = Carbon::parse($sv->Fecha, new CarbonTimeZone('America/Lima'));
            }
        });

        //dd($data);

        // Filtrar los datos que coinciden con la fecha y hora exacta dada y ordenarlos de manera descendente
        $ultimaTomaSv = $data->filter(function ($sv) use ($fecha) {
            return $sv->Fecha->eq($fecha); // Ahora se compara la fecha y hora exacta
        })->sortByDesc(function ($sv) {
            return $sv->Fecha->timestamp;
        })->first();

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
        $index = 0.5;



        foreach ($data as $fecha => $valores) {

            foreach ($valores as $registro) {

                // PA
                if (!empty($registro['PA'])) {
                    $dataPa[] = [$index, (string) $registro['PA']];
                }
                // Temp
                if (!empty($registro['TEMP'])) {
                    $dataTemp[] = [$index, (float) $registro['TEMP']];
                }
                // FC
                if (!empty($registro['FC'])) {
                    $dataFc[] = [$index, (float) $registro['FC']];
                }

                // FR
                if (!empty($registro['FR'])) {
                    $dataFr[] = [$index, (float) $registro['FR']];
                }
                $index += 1.0;
            }
        }
        // dd($dataPa);
        // dd($dataTemp);
        // dd($dataFc);
        // dd($dataFr);

        // $dataTemp = static::generateDatasetFake(35, 40);
        // $dataFc = static::generateDatasetFake(40, 160);
        // $dataFr = static::generateDatasetFake(10, 70);



        $datasets = [
            'PA' => [
                'minValue' => 0,
                'maxValue' => 300,
                'center' => [15, 121],
                'color' => 'grey',
                'circle' => false,
                // 'data' => [
                //     [0.5, "120/80"],
                //     [1.5, "110/60"]
                // ],
                'data' => $dataPa,
                'minCell' => 13,
                'maxCell' => 43,
                'type' => 'barras',
            ],
            'TEMP' => [
                'minValue' => 35,
                'maxValue' => 41,
                'center' => [105, 544],
                'color' => 'blue',
                'circle' => false,
                'maxColorValue' => 37,
                'maxColor' => 'blue',
                'data' => $dataTemp,
                // 'data' => [
                //     [0.5, 41],
                //     [1.5, 35],
                // ],
                'minCell' => 13,
                'maxCell' => 43,
                'type' => 'lineas-temp',
            ],
            'FC' => [
                'minValue' => 40,
                'maxValue' => 160,
                'center' => [195, 874],
                'color' => 'red',
                'circle' => false,
                // 'data' => [
                //     [0.5, 150],
                //     [1.5, 160],
                // ],
                'data' => $dataFc,
                'minCell' => -22,
                'maxCell' => 38, // ???
                'type' => 'lineas',
            ],
            'FR' => [
                'minValue' => 10,
                'maxValue' => 70,
                'center' => [105, 929],
                'color' => 'blue',
                'circle' => false,
                // 'data' => [
                //     [0.5, 55],
                //     [1.5, 70],
                // ],
                'data' => $dataFr,
                'minCell' => -22,
                'maxCell' => 8,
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
