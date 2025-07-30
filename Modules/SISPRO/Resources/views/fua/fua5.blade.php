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

    use Carbon\Carbon;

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

    $fechaNac = $fua->atencion->paciente->FechaNacimiento;
    $imc = null;

    $fechaNacimiento = Carbon::parse($fechaNac);
    $edad = $fechaNacimiento->diffInYears(Carbon::now());
    
    // Verificar si es mayor o igual a 12 años
    if ($edad >= 12 && $peso && $talla) {
        $imc = number_format($peso / (($talla / 100) ** 2), 2);
    }

    $hbGlicolisada = $resultadoActividad('414');
    $dosajeAlbuminaOrina = $resultadoActividad('415');
    $depuracionCreatina = $resultadoActividad('416');

    $controlPuerperio=$resultadoActividad('209');    
    $consejeriaIntegral=trim($resultadoActividad('013'))!==''?'X':'';

    $controlPreNatal=$resultadoActividad('300');
   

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
        <td colspan="14" class="bbrl bold dark bt" style='font-weight: bold !important; padding: 1px;'>ATIVIDADES PREVENTIVAS Y OTROS</td>
    </tr>
    <tr>
        <td colspan="1" class="bbrl bold dark"  style='font-weight: bold !important; padding: 1px;'>PESO (Kg)</td>
        <td colspan="1" class="bbr" style='font-size: 9pt; padding: 1px;'>{{ $peso }}</td>
        <td colspan="3" class="bbr bold dark"  style='font-weight: bold !important; padding: 1px;'>TALLA (cm)</td>
        <td colspan="1" class="bbr" style='font-size: 9pt; padding: 1px;'>{{ $talla }}</td>
        <td colspan="2" class="bbr bold dark"  style='font-weight: bold !important; padding: 1px;'>P.A.(mmHg)</td>
        <td colspan="2" class="bbr" style='font-size: 9pt; padding: 1px;'>{{ $presion }}</td>
        <td colspan="1" class="bbr bold dark"  style='font-weight: bold !important; padding: 1px;'>IMC(Kg/m2)</td>
        <td colspan="1" class="bbr" style='font-size: 9pt; padding: 1px;'>{{ $imc }}</td>
        <td colspan="1" class="bbr bold dark"  style='font-weight: bold !important; padding: 1px;'>P.AB(cm)</td>
        <td colspan="1" class="bbr" style='font-size: 9pt; padding: 1px;'>{{ $pab }}</td>
    </tr>
    <tr>
        <td colspan="2" class="bbrl bold dark" style='font-weight: bold !important; padding: 1px;'>DE LA GESTANTE</td>
        <td colspan="5" class="bbr bold dark" style=' font-weight: bold !important; padding: 1px;'>RECIEN NACIDO</td>
        <td colspan="5" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>GESTANTE/ RN/ NIÑO/ ADOLESCENTE/ JOVEN Y ADULTO/ ADULTO MAYOR</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>JOVEN Y ADULTO</td>
    </tr>
    <tr>
        <td colspan="1" class="bbrl bold dark" style='font-weight: bold !important; padding: 1px;'>CPN (N°)</td>
        <td colspan="1" class="bbr wx">{{$controlPreNatal}}</td>
        <td colspan="4" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>EDAD GEST RN (SEM)</td>
        <td colspan="1" class="bbr wx">{{--*--}}</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>CRED N°</td>
        <td colspan="1" class="bbr wx">{{--*--}}</td>
        <td colspan="1" class="bbr bold dark"></td>
        <td colspan="1" class="bbr wx"></td>
        {{-- <td colspan="1" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>PAB (cm)</td>
        <td colspan="1" class="bbr wx">{{$pab}}</td> --}}
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>EVALUACION INTEGRAL</td>
        <td colspan="1" class="bbr wx">{{--*--}}</td>
    </tr>

    <tr>
        <td colspan="1" class="bbrl bold dark" style='font-weight: bold !important; padding: 1px;'>EDAD GEST</td>
        <td colspan="1" class="bbr wx" style='font-size: 9pt; padding: 1px;'>
            {{ $edadGestacional }}
        </td>
        <td colspan="1" class="bbr" rowspan="2" style='font-weight: bold !important; padding: 1px;'>APGAR</td>
        <td colspan="1" class="bbr bold dark" rowspan="2" style='font-weight: bold !important; padding: 1px;'>1°</td>
        <td colspan="1" class="bbr wx" rowspan="2">{{--*--}}</td>
        <td colspan="1" class="bbr bold dark" rowspan="2" style='font-weight: bold !important; padding: 1px;'>5°</td>
        <td colspan="1" class="bbr wx" rowspan="2">{{--*--}}</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>R.N PREMATURO</td>
        <td colspan="1" class="bbr wx">{{--*--}}</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>TAP/EEPD o TEPSI</td>
        <td colspan="1" class="bbr wx">{{--*--}}</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>ALDULTO MAYOR</td>
    </tr>
    <tr>
        <td colspan="1" class="bbrl bold dark" style='font-weight: bold !important; padding: 1px;'>ALTURA UTERINA</td>
        <td colspan="1" class="bbr wx" style='font-size: 9pt; padding: 1px;'>
            {{ $alturaUterina }}
        </td>
        <!-- <td colspan="1" class="bbr">APGAR</td>
        <td colspan="1" class="bbr">1°</td>
        <td colspan="1" class="bbr">{{--*--}}</td>
        <td colspan="1" class="bbr">5°</td>
        <td colspan="1" class="bbrl">{{--*--}}</td> -->
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>BAJO PESO AL NACER</td>
        <td colspan="1" class="bbr wx">{{--*--}}</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;' >CONSEJERIA NUTRICIONAL</td>
        <td colspan="1" class="bbr wx" style='font-size: 9pt; padding: 1px;'>{{ $consejeriaNutricional }}</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>VACAM</td>
        <td colspan="1" class="bbr wx">{{--*--}}</td>
    </tr>
    <tr>
        <td colspan="1" class="bbrl bold dark" style='font-weight: bold !important; padding: 1px;'>PARTO VERTICAL</td>
        <td colspan="1" class="bbr wx">{{--*--}}</td>
        <td colspan="4" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>Corte Tardio de Cordón (2 a 3 min)</td>
        <td colspan="1" class="bbr wx">{{--*--}}</td>
        <td colspan="2" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>ENFER. CONGENITA / SECUELA AL NACER</td>
        <td colspan="1" class="bbr wx">{{--*--}}</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>CONSEJERIA INTEGRAL</td>
        <td colspan="1" class="bbr wx" style='font-size: 9pt; padding: 1px;'>{{$consejeriaIntegral}}</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>TAMIZAJE DE SALUD MENTAL</td>
        <td colspan="1" class="bbr wx" style='font-size: 9pt; padding: 1px;'>{{$tamizajeSaludMental}}</td>
    </tr>
    <tr>
        <td colspan="1" rowspan="2" class="bbrl bold dark" style='font-weight: bold !important; padding: 1px;'>CONTROL PUERP (N°)</td>
        <td colspan="1" rowspan="2" class="bbr wx" style='font-size: 9pt; padding: 1px;'>{{$controlPuerperio}}</td>
        <td colspan="12" class="bbr bold dark" style='font-weight: bold !important; padding: 1px;'>TAMIZAJE DE PATOLOGÍAS CRÓNICAS</td>
    </tr>
    <tr>
        <td colspan="3" class="bbr">&nbsp</td>
        <td colspan="2" class="bbr dark" style='width: 10px; font-weight: bold !important; padding: 1px;'>HB.GLICOSILADA (mg/dL)</td>
        <td colspan="1" class="bbr" style="width: 50px;" >{!! $hbGlicolisada?? '&nbsp' !!}</td>
        <td colspan="2" class="bbr dark" style="width: 60px; font-weight: bold !important;" >DOSAJE DE ALBUMINA EN ORINA (ug/mL)</td>
        <td colspan="1" class="bbr">{!! $dosajeAlbuminaOrina?? '&nbsp' !!}</td>
        <td colspan="1" class="bbr dark" style="width: 64px; font-weight: bold !important;" >DEPURACION DE CREATININA (mL/min)</td>
        <td colspan="2" class="bbr" style="width: 50px;" >{!! $depuracionCreatina?? '&nbsp' !!}</td>
    </tr>
</table>