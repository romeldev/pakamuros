<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Reporte de Citas Solicitadas</title>
    <style>
        .container {
            margin: 20px;
        }
        .title-general {
            font-size: 18px;
            font-weight: bold;
            margin: 20px 0 10px 0;
        }
        .full-width {
            width: 100%;
            border-collapse: collapse;
        }
        .border-bottom {
            border-bottom: 1px solid #000;
        }
        .examen {
            margin-top: 10px;
        }
        .border-box {
            border: 1px solid #000;
        }
        th, td {
            padding: 5px;
            text-align: left;
            font-size: 10px;
        }
    </style>
</head>

<body>
    @php
        $logoHospital = logoHospital('base64');
    @endphp

    @if ($logoHospital)
        <watermarkimage src="{{ $logoHospital }}" alt="Marca de Agua" alpha="0.1" size="140,80"></watermarkimage>
    @endif

    <div class="container">
        @foreach ($records as $date => $services)
        <div  class="sub-title text-center">
            Reporte de Citas Solicitadas
        </div>
            <div class="title-general">{{ $date }}</div>
            @foreach ($services as $service => $doctors)
                @foreach ($doctors as $doctor => $citations)
                    <table class="full-width mt-10 mb-10">
                        <tr>
                            <td width="60%" class="border-bottom">
                                <strong>SERVICIO: </strong>{{ $service }}
                            </td>
                            <td width="40%" class="border-bottom">
                                <strong>MEDICO: </strong>{{ $doctor }}
                            </td>
                        </tr>
                    </table>
                    <table class="full-width examen pb-2 border-box table-breaker">
                        <thead class="border-box">
                            <tr class="border-box">
                                <th class="border-box" width="7%" style="text-transform: uppercase;">H.C.</th> <!-- N° H.C. -->
                                <th class="border-box" width="9%" style="text-transform: uppercase;">N° Archivo</th> <!-- N° Archivo Cliente -->
                                <th class="border-box" width="25%" style="text-transform: uppercase;">Paciente</th> <!-- Paciente -->
                                <th class="border-box" width="10%" style="text-transform: uppercase;">Fecha Cita</th> <!-- Fecha Cita -->
                                <th class="border-box" width="15%" style="text-transform: uppercase;">Prof. Médico</th> <!-- PROFESION_MEDICO -->
                                <th class="border-box" width="15%" style="text-transform: uppercase;">Nombre Médico</th> <!-- NOMBRE_MEDICO -->
                                <th class="border-box" width="10%" style="text-transform: uppercase;">Fecha Atención</th> <!-- Fecha Atención -->
                                <th class="border-box" width="10%" style="text-transform: uppercase;">Especialidad</th> <!-- ESPECIALIDAD -->
                                <th class="border-box" width="10%" style="text-transform: uppercase;">Consultorio</th> <!-- CONSULTORIO -->
                            </tr>
                        </thead>
                        <tbody class="border-box" >
                            @foreach ($citations as $hc)
                                <tr class="border-box">
                                    <td class="border-box" style="text-transform: capitalize;" >{{ $hc->Nº_HC }}</td> <!-- N° H.C. -->
                                    <td class="border-box" style="text-transform: capitalize;">{{ $hc->Nº_Archivo_Cli }}</td> <!-- N° Archivo Cliente -->
                                    <td class="border-box" style="text-transform: capitalize;">{{ $hc->Paciente }}</td> <!-- Paciente -->
                                    <td class="border-box" style="text-transform: capitalize;">{{ $hc->Fecha_Cita }}</td> <!-- Fecha Cita -->
                                    <td class="border-box" style="text-transform: capitalize;">{{ $hc->PROFESION_MEDICO }}</td> <!-- PROFESION_MEDICO -->
                                    <td class="border-box" style="text-transform: capitalize;">{{ $hc->NOMBRE_MEDICO }}</td> <!-- NOMBRE_MEDICO -->
                                    <td class="border-box" style="text-transform: capitalize;">{{ $hc->Fecha_Atencion }}</td> <!-- Fecha Atención -->
                                    <td class="border-box" style="text-transform: capitalize;">{{ $hc->ESPECIALIDAD }}</td> <!-- ESPECIALIDAD -->
                                    <td class="border-box" style="text-transform: capitalize;">{{ $hc->CONSULTORIO }}</td> <!-- CONSULTORIO -->
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endforeach
            @endforeach
        @endforeach
    </div>
</body>

</html>
