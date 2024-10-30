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
                <td width="80%" class="title text-center">
                    {{-- HOSPITAL GENERAL JAÉN --}}
                       {{-- HOSPITAL GENERAL DE JAÉN --}}
                       <strong class="title">{{ $headerPage->nombre_establecimiento }}</strong> <br>
                       <span class="">RUC: {{ $headerPage->ruc }}</span> <br>
                       <span class="single-line;" style="white-space: nowrap;  margin-left: -55px;">{{ $headerPage->direccion }}</span> <br>
                </td>
                <td width="20%" class="sub-title text-left">
                    ORDEN   N° {{ $orden->IdOrdenLaboratorio }}
                </td>
            </tr>
            <tr>
                <td width="80%" class="title text-center">
                    LABORATORIO CLINICO
                </td>
                <td width="20%" class="sub-title text-left">
                    EDICION  {{$orden->generarCodigoEdicion}}
                </td>
            </tr>
            <tr>
                <td width="80%" class="title text-center">

                </td>
                <td width="20%" class="sub-title text-left">
                    IMPRESION N° {{$orden->NumeroImpresion+1}}
                </td>
            </tr>
        </table>
    </header>
    {{-- <table width="100%" class="mt-10"> --}}
        <table width="100%" >
        <thead>
            <tr>
                <th colspan="4" class="sub-title text-left">
                    DATOS DEL PACIENTE
                </th>
            </tr>
        </thead>
        <tr>
            <td width="50%" class="text-left">
                Apellidos y Nombres: {{ $orden->ApellidosNombres }}
            </td>
            <td width="25%" class="text-left">
                @if ($orden->IdPaciente != 0)
                    Edad: {{ $orden->Edad }}
                @endif
            </td>
            <td width="25%" class="text-left">
                N° H.C.: {{ $orden->NroHistoriaClinica }}
            </td>
        </tr>
        <tr>
            <td width="50%">
                Servicio: {{ $orden->DescripcionServicio }}
            </td>
            <td width="25%">
                Sexo: {{ $orden->Sexo }}
            </td>
            <td width="25%">
                N° Cuenta: {{ $orden->id_atencion }}
            </td>
        </tr>
        @php
            $recogio = $orden->ultimaRecogida;
            $tomoMuestra = $orden->tomoMuestra;
        @endphp
        @if ($recogio)
        <tr>
            <td class="text-left">Entregado a: {{$recogio->apell_nom}}</td>
            <td class="text-left" colspan="2">Tomó muestra: {{$tomoMuestra->FullName}}</td>
        </tr>
        @endif
    </table>
</body>

</html>
