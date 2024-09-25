<html>

<body>
    <header>
        <table width="100%">
            <tr>
                <td width="20%" rowspan="3">
                    {{-- <img src="{{ public_path('img/hosp-svg.jpg') }}" alt="" style="width: 160px; height: 60px;"> --}}
                    <img src="{{ asset($logo) }}" alt="" style="width: 160px; height: 60px;">

                </td>
                <td width="80%" class="title text-center">
                    {{-- HOSPITAL GENERAL JAÉN --}}
                    {{$nombre}}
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
                    EDICION  {{$orden->generarCodigoEdicion()}}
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
    <table width="100%" class="mt-10">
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
            $recogio = $orden->recogidoPor();
            $tomoMuestra = $orden->tomoMuestra();
        @endphp
        @if ($recogio)
        <tr>
            <td class="text-left">Entregado a: {{$recogio->apell_nom}}</td>
            <td class="text-left" colspan="2">Tomó muestra: {{$tomoMuestra}}</td>
        </tr>
        @endif
    </table>
</body>

</html>
