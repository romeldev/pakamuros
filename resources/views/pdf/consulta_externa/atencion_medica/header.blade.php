<html>

<body>
    <header>
        <table width="100%">
            <tr>
                <td width="20%" rowspan="3">
                    <img src="{{ public_path('img/hosp-svg.jpg') }}" alt="" style="width: 160px; height: 60px;">
                </td>
                <td width="80%" class="title text-center">
                    <strong>HOSPITAL GENERAL JAÉN</strong>
                </td>
                <td width="20%" class="sub-title text-left">
                    <strong>N° CUENTA: {{ $atencion->NroCuenta }}</strong>
                </td>
            </tr>
            <tr>
                <td width="80%" class="title text-center">
                    <strong>DETALLE DE ATENCIÓN MÉDICA DEL PACIENTE</strong>
                </td>
                <td width="20%" class="sub-title text-left">
                    <strong>HC: {{ $atencion->NroHistoriaClinicaMain }}</strong>
                </td>
            </tr>
            <tr>
                <td width="80%" class="title text-center">

                </td>
                <td width="20%" class="sub-title text-left">
                    <strong>PLAN: {{ strtoupper($atencion->TipoFinanciamiento) }}</strong>
                </td>
            </tr>
        </table>
    </header>

    <table width="100%" class="mt-10">
        <thead>
            <tr>
                <th colspan="4" class="sub-title text-left">
                    <strong>DATOS DEL PACIENTE</strong>
                </th>
            </tr>
        </thead>
        <tr>
            <td width="50%" class="text-left">
                Apellidos y Nombres: {{ $atencion->NombreCompleto }}
            </td>
            <td width="50%" class="text-left">
                    Edad: {{ $atencion->Edad }} ({{ $atencion->TipoEdad }})
            </td>
        </tr>

        <tr>
            <td width="50%">
                Servicio: {{ $atencion->ServicioIngreso }}
            </td>
            <td width="50%">
                Sexo: {{ $atencion->TipoSexo }}
            </td>
        </tr>
        <tr>
            <td width="50%">
                Fecha / Hora de Cita: {{ $atencion->FechaIngreso }} {{ $atencion->HoraIngreso }}
            </td>
            <td width="50%">
                Fecha / Hora de atención: {{ $atencion->FechaAtencion }} {{ $atencion->HoraAtencion }}
            </td>
        </tr>
        <tr>
            <th colspan="4" class="sub-title text-left">
                <strong>DATOS DEL PROFESIONAL ASISTENCIAL</strong>
            </th>
        </tr>

        <tr>
            <td colspan="4">
                Apellidos y nombres: {{ $atencion->NombreMedico }}
            </td>
        </tr>
    </table>
    <hr>

</body>

</html>
