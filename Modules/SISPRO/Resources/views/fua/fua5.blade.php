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
<table>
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
        <td colspan="14" class="bbrl bold dark bt" style='font-weight: bold !important;'>ATIVIDADES PREVENTIVAS Y OTROS</td>
    </tr>
    <tr>
        <td colspan="1" class="bbrl bold dark"  style='font-weight: bold !important;'>PESO (Kg)</td>
        <td colspan="1" class="bbr" style='font-size: 9pt'>{{ $peso }}</td>
        <td colspan="3" class="bbr bold dark"  style='font-weight: bold !important;'>TALLA (cm)</td>
        <td colspan="1" class="bbr" style='font-size: 9pt'>{{ $talla }}</td>
        <td colspan="2" class="bbr bold dark"  style='font-weight: bold !important;'>P.A.(mmHg)</td>
        <td colspan="2" class="bbr" style='font-size: 9pt'>{{ $presion }}</td>
        <td colspan="1" class="bbr bold dark"  style='font-weight: bold !important;'>IMC(Kg/m2)</td>
        <td colspan="1" class="bbr" style='font-size: 9pt'>{{ $imc }}</td>
        <td colspan="1" class="bbr bold dark"  style='font-weight: bold !important;'>P.AB(cm)</td>
        <td colspan="1" class="bbr" style='font-size: 9pt'>{{ $pab }}</td>
    </tr>
    <tr>
        <td colspan="2" class="bbrl bold dark" style='font-weight: bold !important;'>DE LA GESTANTE</td>
        <td colspan="5" class="bbr bold dark" style='font-weight: bold !important;'>RECIEN NACIDO</td>
        <td colspan="5" class="bbr bold dark" style='font-weight: bold !important;'>GESTANTE/ RN/ NIÑO/ ADOLESCENTE/ JOVEN Y ADULTO/ ADULTO MAYOR</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important;'>JOVEN Y ADULTO</td>
    </tr>
    <tr>
        <td colspan="1" class="bbrl bold dark" style='font-weight: bold !important;'>CPN (N°)</td>
        <td colspan="1" class="bbr wx">{{--*--}}</td>
        <td colspan="4" class="bbr bold dark" style='font-weight: bold !important;'>EDAD GEST RN (SEM)</td>
        <td colspan="1" class="bbr wx">{{--*--}}</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important;'>CRED N°</td>
        <td colspan="1" class="bbr wx">{{--*--}}</td>
        <td colspan="1" class="bbr bold dark"></td>
        <td colspan="1" class="bbr wx"></td>
        {{-- <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;'>PAB (cm)</td>
        <td colspan="1" class="bbr wx">{{$pab}}</td> --}}
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;'>EVALUACION INTEGRAL</td>
        <td colspan="1" class="bbr wx">{{--*--}}</td>
    </tr>

    <tr>
        <td colspan="1" class="bbrl bold dark" style='font-weight: bold !important;'>EDAD GEST</td>
        <td colspan="1" class="bbr wx" style='font-size: 9pt'>
            {{ $edadGestacional }}
        </td>
        <td colspan="1" class="bbr" rowspan="2" style='font-weight: bold !important;'>APGAR</td>
        <td colspan="1" class="bbr bold dark" rowspan="2" style='font-weight: bold !important;'>1°</td>
        <td colspan="1" class="bbr wx" rowspan="2">{{--*--}}</td>
        <td colspan="1" class="bbr bold dark" rowspan="2" style='font-weight: bold !important;'>5°</td>
        <td colspan="1" class="bbr wx" rowspan="2">{{--*--}}</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important;'>R.N PREMATURO</td>
        <td colspan="1" class="bbr wx">{{--*--}}</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;'>TAP/EEPD o TEPSI</td>
        <td colspan="1" class="bbr wx">{{--*--}}</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important;'>ALDULTO MAYOR</td>
    </tr>
    <tr>
        <td colspan="1" class="bbrl bold dark" style='font-weight: bold !important;'>ALTURA UTERINA</td>
        <td colspan="1" class="bbr wx" style='font-size: 9pt'>
            {{ $alturaUterina }}
        </td>
        <!-- <td colspan="1" class="bbr">APGAR</td>
        <td colspan="1" class="bbr">1°</td>
        <td colspan="1" class="bbr">{{--*--}}</td>
        <td colspan="1" class="bbr">5°</td>
        <td colspan="1" class="bbrl">{{--*--}}</td> -->
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important;'>BAJO PESO AL NACER</td>
        <td colspan="1" class="bbr wx">{{--*--}}</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;' >CONSEJERIA NUTRICIONAL</td>
        <td colspan="1" class="bbr wx" style='font-size: 9pt'>{{ $consejeriaNutricional }}</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;'>VACAM</td>
        <td colspan="1" class="bbr wx">{{--*--}}</td>
    </tr>
    <tr>
        <td colspan="1" class="bbrl bold dark" style='font-weight: bold !important;'>PARTO VERTICAL</td>
        <td colspan="1" class="bbr wx">{{--*--}}</td>
        <td colspan="4" class="bbr bold dark" style='font-weight: bold !important;'>Corte Tardio de Cordón (2 a 3 min)</td>
        <td colspan="1" class="bbr wx">{{--*--}}</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important;'>ENFER. CONGENITA / SECUELA AL NACER</td>
        <td colspan="1" class="bbr wx">{{--*--}}</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;'>CONSEJERIA INTEGRAL</td>
        <td colspan="1" class="bbr wx" style='font-size: 9pt'>{{$consejeriaIntegral}}</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;'>TAMIZAJE DE SALUD MENTAL</td>
        <td colspan="1" class="bbr wx" style='font-size: 9pt'>{{$tamizajeSaludMental}}</td>
    </tr>
    <tr>
        <td colspan="1" rowspan="2" class="bbrl bold dark" style='font-weight: bold !important;'>CONTROL PUERP (N°)</td>
        <td colspan="1" rowspan="2" class="bbr wx" style='font-size: 9pt'>{{$controlPuerperio}}</td>
        <td colspan="12" class="bbr bold dark" style='font-weight: bold !important;'>TAMIZAJE DE PATOLOGÍAS CRÓNICAS</td>
    </tr>
    <tr>
        <td colspan="3" class="bbr">&nbsp</td>
        <td colspan="2" class="bbr dark" style='font-weight: bold !important;'>HB.GLICOSILADA (mg/dL)</td>
        <td colspan="1" class="bbr">{!! $hbGlicolisada?? '&nbsp' !!}</td>
        <td colspan="2" class="bbr dark" style="width: 60px; font-weight: bold !important;" >DOSAJE DE ALBUMINA EN ORINA (ug/mL)</td>
        <td colspan="1" class="bbr">{!! $dosajeAlbuminaOrina?? '&nbsp' !!}</td>
        <td colspan="1" class="bbr dark" style="width: 64px; font-weight: bold !important;" >DEPURACION DE CREATININA (mL/min)</td>
        <td colspan="2" class="bbr">{!! $depuracionCreatina?? '&nbsp' !!}</td>
    </tr>
</table>