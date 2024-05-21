<html>

<body>
    @php
        $datosGenerales = \Modules\Common\Models\Parametro::where('Tipo', 'DATOS_GENERALES')->get();
        $getValue = function($codigo) use($datosGenerales) {
            return $datosGenerales->firstWhere('Codigo', $codigo)->ValorTexto ?? '';
        };

        $nombre =  $getValue('NOMBRE');
        $ruc =  $getValue('RUC_EESS');
        $direccion =  $getValue('DIRECCION');
        $telefono =  $getValue('TELEFONO');
        $logoHospital = logoHospital('base64');
        $logoRegion = logoRegion('base64');
    @endphp
    <header>
        <table width="100%">            
            <tr>
                
                <td width="15%" rowspan="3" class="border-bottom">
                    <img src="{{ asset(isset($logoHospital) ? $logoHospital : 'img/logo/escudo.png') }}" alt=""
                        style="width: 65px; height: 60px;">
                </td>
                <td width="70%" class="text-center border-bottom">
                    <strong  class="title">{{$nombre}}</strong> <br>
                    <span>RUC: {{$ruc}}</span> <br>
                    <span>{{$direccion}}</span> <br>
                    <span>TELF: {{$telefono}}</span> <br>
                    <span>{{ isset($departamento) ? $departamento : '' }}</span> <br>
                    <span>{{ isset($servicio) ? $servicio : '' }}</span>
                </td>
                <td width="15%" class="border-bottom mr-0">
                    <img src="{{ asset(isset($img_2) ? $img_2 : $logoRegion )}} " alt=""
                        style="width: 80px; height: 60px;">
                </td>
            </tr>
        </table>
    </header>

</body>
