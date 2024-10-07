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
    @endphp

    <header>
        <table width="100%">
            <tr>
                <td width="25%" rowspan="3">
                    @if ($logoHospital)
                        <img src="{{ $logoHospital }}" alt="" style="width: 150px; height: 60px;">
                    @endif
                </td>
          
                <td   width="50%" class="title-general text-center">
                    {{$nombre}}
                </td>
                   <!-- Logo derecho -->
                <td width="25%" rowspan="3" class="text-right">
                    @if ($logoHospital)
                        <img src="{{ $logoHospital }}" alt="Logo Derecho" style="width: 150px; height: 60px;">
                    @endif
                </td>
            </tr>
            <tr>
                <td  width="50%" class="title text-center" style="font-size: 12px;">
                    RUC: {{$ruc}}
                </td>
                {{-- <td width="20%" class="sub-title text-left">
                </td> --}}
                {{-- <td width="20%" class="sub-title text-left">
                    IMPRESION N° 01
                </td> --}}
            </tr>
            <tr>
                <td  width="50%" class="title text-center" style="font-size: 12px;">
                    DIRECCIÓN: {{$direccion}}
                </td>
                {{-- <td width="20%" class="sub-title text-left">
                </td>
              --}}
                {{-- <td width="20%" class="sub-title text-left">
                    IMPRESION N° 01
                </td> --}}
            </tr>
            
            {{-- <tr>
                <td width="80%" class="text-center" style="font-size: 12px;">
                    REPORTE DE CITAS SOLICITADAS
                </td>
                <td width="20%" class="sub-title text-left">
                </td>
            </tr> --}}
        </table>
    </header>
</body>

</html>
