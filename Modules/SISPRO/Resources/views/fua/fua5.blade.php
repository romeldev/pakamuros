@php
    // $triaje = $fua->Atencion->AtencionCe;

    // $presion = $triaje->TriajePresion;
    // $peso = $triaje->TriajePeso;
    // $talla = $triaje->TriajeTalla;
    // $imc = $triaje->Imc;

    // dd([
    //     'presion' => $presion,
    //     'peso' => $peso,
    //     'talla' => $talla,
    //     'imc' => $imc,
    // ]);

    $resultadoActividad = function($codigo) use($fua) {
        $actividad = $fua->FuaSmis->firstWhere('Codigo', $codigo);
        return $actividad ? $actividad->Resultado : null;
    };

    $peso = $resultadoActividad('003');
    $talla = $resultadoActividad('004');
    $presion = $resultadoActividad('301');
    
    $edadGestacional = $resultadoActividad('005');
    $alturaUterina = $resultadoActividad('010');
    $tamizajeSaludMental = $resultadoActividad('407');   

    if(trim($tamizajeSaludMental)!=='') {
        $tamizajeSaludMental = $tamizajeSaludMental==0? 'NOR': 'PAT';
    }

    $consejeriaNutricional = trim($resultadoActividad('307'))!==''? 'X': '';

    $pab=$resultadoActividad('015');

    $imc = null;
    if( $peso && $talla){
        $imc = number_format($peso / (($talla / 100) ** 2), 2);
    }

    $hbGlicolisada = $resultadoActividad('414');
    $dosajeAlbuminaOrina = $resultadoActividad('415');
    $depuracionCreatina = $resultadoActividad('416');

    $controlPuerperio=$resultadoActividad('209');    
    $consejeriaIntegral=trim($resultadoActividad('013'))!==''?'X':'';
   

    // dd($peso, $talla, $presion, $edadGestacional, $alturaUterina, $imc);
@endphp
<table >
    <tr>
        <td colspan="1" width=""></td>
        <td colspan="1" width="20px"></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width="20px"></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width="20px"></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width="20px"></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width="20px"></td>
        <td colspan="1" width=""></td>
        <td colspan="1" width="20px"></td>
    </tr>
    <tr>
        <td colspan="14" class="bbrl bold dark bt" style ='font-size: 6.5pt; ' >ATIVIDADES PREVENTIVAS Y OTROS</td>
    </tr>
    <tr>
        <td colspan="1" class="bbrl bold dark" style="font-size: 8.1">PESO (Kg)</td>
        <td colspan="1" class="bbr">{{ $peso }}</td>
        <td colspan="3" class="bbr bold dark" style="font-size: 8.1">TALLA (cm)</td>
        <td colspan="1" class="bbr">{{ $talla }}</td>
        <td colspan="2" class="bbr bold dark" style="font-size: 8.1">P.A.(mmHg)</td>
        <td colspan="2" class="bbr">{{ $presion }}</td>
        <td colspan="1" class="bbr bold dark" style="font-size: 8.1">IMC(Kg/m2)</td>
        <td colspan="1" class="bbr">{{ $imc }}</td>
        <td colspan="1" class="bbr bold dark" style="font-size: 8.1">P.AB(cm)</td>
        <td colspan="1" class="bbr">{{ $pab }}</td>
    </tr>
    <tr>
        <td colspan="2" class="bbrl bold dark" style="font-size: 8.1">DE LA GESTANTE</td>
        <td colspan="5" class="bbr bold dark" style="font-size: 8.1">RECIEN NACIDO</td>
        <td colspan="5" class="bbr bold dark" style="font-size: 8.1">GESTANTE/ RN/ NIÑO/ ADOLESCENTE/ JOVEN Y ADULTO/ ADULTO MAYOR</td>
        <td colspan="2" class="bbr bold dark" style="font-size: 8.1"> JOVEN Y ADULTO</td>
    </tr>
    <tr>
        <td colspan="1" class="bbrl bold dark" style="width: 64px; font-size: 8.1">CPN (N°)</td>
        <td colspan="1" class="bbr wx">{{--*--}}</td>
        <td colspan="4" class="bbr bold dark" >EDAD GEST RN (SEM)</td>
        <td colspan="1" class="bbr wx">{{--*--}}</td>
        <td colspan="2" class="bbr bold dark">CRED N°</td>
        <td colspan="1" class="bbr wx">{{--*--}}</td>
        <td colspan="1" class="bbr bold dark"></td>
        <td colspan="1" class="bbr wx"></td>
        {{-- <td colspan="1" class="bbr bold dark">PAB (cm)</td>
        <td colspan="1" class="bbr wx">{{$pab}}</td> --}}
        <td colspan="1" class="bbr bold dark" style="width: 64px">EVALUACION INTEGRAL</td>
        <td colspan="1" class="bbr wx">{{--*--}}</td>
    </tr>

    <tr>
        <td colspan="1" class="bbrl bold dark">EDAD GEST</td>
        <td colspan="1" class="bbr wx">
            {{ $edadGestacional }}
        </td>
        <td colspan="1" class="bbr" rowspan="2">APGAR</td>
        <td colspan="1" class="bbr bold dark" rowspan="2">1°</td>
        <td colspan="1" class="bbr wx" rowspan="2">{{--*--}}</td>
        <td colspan="1" class="bbr bold dark" rowspan="2">5°</td>
        <td colspan="1" class="bbr wx" rowspan="2">{{--*--}}</td>
        <td colspan="2" class="bbr bold dark">R.N PREMATURO</td>
        <td colspan="1" class="bbr wx">{{--*--}}</td>
        <td colspan="1" class="bbr bold dark">TAP/EEPD o TEPSI</td>
        <td colspan="1" class="bbr wx">{{--*--}}</td>
        <td colspan="2" class="bbr bold dark">ALDULTO MAYOR</td>
    </tr>
    <tr>
        <td colspan="1" class="bbrl bold dark">ALTURA UTERINA</td>
        <td colspan="1" class="bbr wx">
            {{ $alturaUterina }}
        </td>
        <!-- <td colspan="1" class="bbr">APGAR</td>
        <td colspan="1" class="bbr">1°</td>
        <td colspan="1" class="bbr">{{--*--}}</td>
        <td colspan="1" class="bbr">5°</td>
        <td colspan="1" class="bbrl">{{--*--}}</td> -->
        <td colspan="2" class="bbr bold dark">BAJO PESO AL NACER</td>
        <td colspan="1" class="bbr wx">{{--*--}}</td>
        <td colspan="1" class="bbr bold dark">CONSEJERIA NUTRICIONAL</td>
        <td colspan="1" class="bbr wx">{{ $consejeriaNutricional }}</td>
        <td colspan="1" class="bbr bold dark" style="width: 64px">VACAM</td>
        <td colspan="1" class="bbr wx">{{--*--}}</td>
    </tr>
    <tr>
        <td colspan="1" class="bbrl bold dark">PARTO VERTICAL</td>
        <td colspan="1" class="bbr wx">{{--*--}}</td>
        <td colspan="4" class="bbr bold dark">Corte Tardio de Cordón (2 a 3 min)</td>
        <td colspan="1" class="bbr wx">{{--*--}}</td>
        <td colspan="2" class="bbr bold dark">ENFER. CONGENITA / SECUELA AL NACER</td>
        <td colspan="1" class="bbr wx">{{--*--}}</td>
        <td colspan="1" class="bbr bold dark">CONSEJERIA INTEGRAL</td>
        <td colspan="1" class="bbr wx">{{$consejeriaIntegral}}</td>
        <td colspan="1" class="bbr bold dark" style="width: 64px">TAMIZAJE DE SALUD MENTAL</td>
        <td colspan="1" class="bbr wx">{{$tamizajeSaludMental}}</td>
    </tr>
    <tr>
        <td colspan="1" rowspan="2" class="bbrl bold dark">CONTROL PUERP (N°)</td>
        <td colspan="1" rowspan="2" class="bbr wx">{{$controlPuerperio}}</td>
        <td colspan="12" class="bbr bold dark">TAMIZAJE DE PATOLOGÍAS CRÓNICAS</td>
    </tr>
    <tr>
        <td colspan="3" class="bbr" >&nbsp</td>
        <td colspan="2" class="bbr dark " style="font-size: 8.1">HB.GLICOSILADA (mg/dL)</td>
        <td colspan="1" class="bbr">{!! $hbGlicolisada?? '&nbsp' !!}</td>
        <td colspan="2" class="bbr dark" style="width: 100px; font-size: 8.1">DOSAJE DE ALBUMINA EN ORINA (ug/mL)</td>
        <td colspan="1" class="bbr">{!! $dosajeAlbuminaOrina?? '&nbsp' !!}</td>
        <td colspan="1" class="bbr dark" style="width: 64px; font-size: 8.1">DEPURACION DE CREATININA (mL/min)</td>
        <td colspan="2" class="bbr">{!! $depuracionCreatina?? '&nbsp' !!}</td>
    </tr>
</table>
