<html>
    @php
    ($headerPage = \App\Helpers\PDFHelper::getDatosEncabezadoPdf());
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

<body>
    <header>
        <table width="100%">
            <tr>
                <td width="20%" rowspan="3">
                    {{-- <img src="{{ public_path('img/hosp-svg.jpg') }}" alt="" style="width: 160px; height: 60px;"> --}}
                    <img src="{{ $logoHospital }}" alt="" style="width: 160px; height: 60px;">
                </td>
                <td width="80%" class="title-general text-center">
                    {{-- HOSPITAL GENERAL JAÉN --}}
                    <strong class="title">{{ $headerPage->nombre_establecimiento }}</strong> <br>
                    <span class="">RUC: {{ $headerPage->ruc }}</span> <br>
                    {{-- <span class="">{{ $headerPage->direccion }}</span> <br> --}}
                    <span class="single-line;" style="white-space: nowrap;  margin-left: -55px;">{{ $headerPage->direccion }}</span> <br>
                </td>
                <td width="20%" class="sub-title text-left">
                    EDICION N° 01

                </td>
            </tr>
            <tr>
                <td width="80%" class="title text-center">
                    ESTADISTICA E INFORMATICA
                </td>
                <td width="20%" class="sub-title text-left">
                    IMPRESION N° 01
                </td>
            </tr>
            <tr>
                <td width="80%" class="text-center" style="font-size: 12px;">
                    REPORTE DE PACIENTES POR INMUNOLOGIA
                </td>
                <td width="20%" class="sub-title text-left">
                </td>
            </tr>
        </table>
    </header>
</body>

</html>
