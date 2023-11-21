@php
    $triaje = $fua->Atencion->AtencionCe;

    $smis = $fua->FuaSmis;

    $smiVal = function($codigo) use ($smis) {
        $smi = $smis->firstWhere('Codigo', $codigo);
        return $smi ? $smi->Resultado : '';
    };


    $peso = $smiVal('003');
    $talla = $smiVal('004');
    $presion = $smiVal('301');
    $imc = null;
    if($peso && $talla) {
        $imc = number_format($peso / (($talla / 100) ** 2), 2);
    }

    $nroCpn = $smiVal('300');
    $edadGest = $smiVal('005');
    $alturaUterina = $smiVal('010');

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
        <td colspan="14" class="bbrl bold dark bt">ATIVIDADES PREVENTIVAS Y OTROS</td>
    </tr>
    <tr>
        <td colspan="3" class="bbrl bold dark">PESO (Kg)</td>
        <td colspan="3" class="bbr">{{ $peso }}</td>
        <td colspan="2" class="bbr bold dark">TALLA (cm)</td>
        <td colspan="2" class="bbr">{{ $talla }}</td>
        <td colspan="2" class="bbr bold dark">P.A.(mmHg)</td>
        <td colspan="2" class="bbr">{{ $presion }}</td>
    </tr>
    <tr>
        <td colspan="2" class="bbrl bold dark">DE LA GESTANTE</td>
        <td colspan="5" class="bbr bold dark">RECIEN NACIDO</td>
        <td colspan="5" class="bbr bold dark">GESTANTE/ RN/ NIÑO/ ADOLESCENTE/ JOVEN Y ADULTO/ ADULTO MAYOR</td>
        <td colspan="2" class="bbr bold dark">JOVEN Y ADULTO</td>
    </tr>
    <tr>
        <td colspan="1" class="bbrl bold dark">CPN (N°)</td>
        <td colspan="1" class="bbr wx">{{ $nroCpn}}</td>
        <td colspan="4" class="bbr bold dark">EDAD GEST RN (SEM)</td>
        <td colspan="1" class="bbr wx">{{--*--}}</td>
        <td colspan="2" class="bbr bold dark">CRED N°</td>
        <td colspan="1" class="bbr wx">{{--*--}}</td>
        <td colspan="1" class="bbr bold dark">PAB (cm)</td>
        <td colspan="1" class="bbr wx">{{--*--}}</td>
        <td colspan="1" class="bbr bold dark">EVALUACION INTEGRAL</td>
        <td colspan="1" class="bbr wx">{{--*--}}</td>
    </tr>

    <tr>
        <td colspan="1" class="bbrl bold dark">EDAD GEST</td>
        <td colspan="1" class="bbr wx">{{ $edadGest }}</td>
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
        <td colspan="1" class="bbr wx">{{ $alturaUterina }}</td>
        <!-- <td colspan="1" class="bbr">APGAR</td>
        <td colspan="1" class="bbr">1°</td>
        <td colspan="1" class="bbr">{{--*--}}</td>
        <td colspan="1" class="bbr">5°</td>
        <td colspan="1" class="bbrl">{{--*--}}</td> -->
        <td colspan="2" class="bbr bold dark">BAJO PESO AL NACER</td>
        <td colspan="1" class="bbr wx">{{--*--}}</td>
        <td colspan="1" class="bbr bold dark">CONSEJERIA NUTRICIONAL</td>
        <td colspan="1" class="bbr wx">{{--*--}}</td>
        <td colspan="1" class="bbr bold dark">VACAM</td>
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
        <td colspan="1" class="bbr wx">{{--*--}}</td>
        <td colspan="1" class="bbr bold dark">TAMIZAJE DE SALUD MENTAL</td>
        <td colspan="1" class="bbr wx">{{--*--}}</td>
    </tr>
    <tr>
        <td colspan="1" class="bbrl bold dark">CONTROL PUERP (N°)</td>
        <td colspan="1" class="bbr wx">{{--*--}}</td>
        <td colspan="5" class="bbr"></td>
        <td colspan="2" class="bbr bold dark">N° FAMILIARES DE GEST / PUERP. CASA MAT.</td>
        <td colspan="1" class="bbr wx">{{--*--}}</td>
        <td colspan="1" class="bbr bold dark">IMC (Kg/M<sup>2</sup>)</td>
        <td colspan="1" class="bbr wx">{{ $imc }}</td>
        <td colspan="2" class="bbr">{{--*--}}</td>
    </tr>
</table>
