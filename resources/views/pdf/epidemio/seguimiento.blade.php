<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Styles -->
    <title></title>
</head>

<body>
    @php
         $logoHospital = logoHospital('base64');
    @endphp
    @if ($logoHospital)
        <watermarkimage src="{{ $logoHospital }}" alt="Marca de Agua" alpha="0.1" size="140,80">
    @endif

    
    <div class="container">
        @foreach ($records as $date => $services)
            <div class="title-general">{{ $date }}</div>
            @foreach ($services as $service => $doctors)
                @foreach ($doctors as $doctor => $citations)
                 <table class="full-width mt-10 mb-10">
                     <tr>
                         <td width="60%" class="border-bottom">
                             <strong>CONSULTORIO: </strong>{{ $service }}
                         </td>
                         <td width="40%" class="border-bottom">
                             <strong>PROFESIONAL DE LA SALUD: </strong>{{ $doctor }}
                         </td>
                     </tr>
                 </table>
                    <table class="full-width examen pb-2 border-box table-breaker">
                        <thead class="border-box">
                            <tr class="border-box">
                                <th class="border-box" width="7%">H.Inicio</th>
                                <th class="border-box" width="7%">N° H.C.</th>
                                <th class="border-box" width="25%">Apell. y Nomb.</th>
                                <th style="font-weight: bold;" width="7%">DNI/CE.</th>
                                <th style="font-weight: bold;" width="5%">EDAD</th>
                                <th class="border-box" width="8%">Teléfono</th>
                                <th class="border-box" width="8%">F.Finan.</th>
                                <th class="border-box" width="8%">N° Cuenta</th>
                                <th class="border-box" width="5%">N°Referen.</th>
                                <th class="border-box" width="20%">Referencia</th>
                            </tr>
                        </thead>
                        <tbody class="border-box">
                            @foreach ($citations as $hc)
                                <tr class="border-box">
                                    <td class="border-box" style="font-size: 10px;">{{ $hc->HoraInicio }}</td>
                                    <td class="border-box" style="font-size: 10px;">{{ $hc->NroHistoriaClinica }}</td>
                                    <td class="border-box" style="font-size: 10px;">
                                        {{ $hc->ApellidoPaterno . ' ' . $hc->ApellidoMaterno . ' ' . $hc->PrimerNombre . ' ' . $hc->SegundoNombre }}
                                    </td>
                                    <td class="border-box" style="font-size: 10px;">{{ $hc->NroDocumento }}</td>
                                    <td class="border-box" style="font-size: 10px;">{{ $hc->Edad }}</td>
                                    <td class="border-box" style="font-size: 10px;">{{ $hc->Telefono }}</td>
                                    <td class="border-box" style="font-size: 10px;">{{ $hc->FuenteFinanciamiento }}
                                    </td>
                                    <td class="border-box" style="font-size: 10px;">{{ $hc->IdCuentaAtencion }}
                                    </td>
                                    <td class="border-box" style="font-size: 10px;">{{ $hc->NroReferencia }}</td>
                                    <td class="border-box" style="font-size: 10px;">{{ $hc->Referencia }}</td>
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
