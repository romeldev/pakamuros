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
            <div style="font-size: 16px;"><strong>{{ $date }}</strong></div>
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
                                <th class="border-box" width="6%">H. Inicio</th>
                                <th class="border-box" width="6%">N° Archivo</th>
                                <th class="border-box" width="24%">Paciente</th>
                                <th style="font-weight: bold;" width="6%">N° Historia</th>
                                <th style="font-weight: bold;" width="5%">Edad</th>
                                <th class="border-box" width="8%">Teléfono</th>
                                <th class="border-box" width="7%">Financ</th>
                                {{-- <th class="border-box" width="6%">Egreso</th> --}}
                                <th class="border-box" width="7%">N° Cuenta</th>
                                <th class="border-box" width="6%">N° Ref</th>
                                <th class="border-box" width="6%">His</th>
                                <th class="border-box" width="17%">Referencia</th>
                            </tr>
                        </thead>
                        <tbody class="border-box">
                            @foreach ($citations as $hc)
                                <tr class="border-box">
                                    <td class="border-box text-center" style="font-size: 10px;">{{ $hc->HoraInicio }}</td>
                                    <td class="border-box text-center" style="font-size: 10px;">{{ $hc->NroHistoriaClinica }}</td>
                                    <td class="border-box" style="font-size: 10px;">
                                        {{ $hc->ApellidoPaterno . ' ' . $hc->ApellidoMaterno . ' ' . $hc->PrimerNombre . ' ' . $hc->SegundoNombre }}
                                    </td>
                                    <td class="border-box text-center" style="font-size: 10px;">{{ $hc->NroDocumento }}</td>
                                    <td class="border-box text-center" style="font-size: 10px;">{{ $hc->Edad }}</td>
                                    <td class="border-box text-center" style="font-size: 10px;">{{ $hc->Telefono }}</td>
                                    <td class="border-box text-center" style="font-size: 10px;">{{ $hc->FuenteFinanciamiento }}
                                    </td>
                                    {{-- <td class="border-box text-center" style="font-size: 10px;">{{ $hc->FechaEgreso ? 'SI TIENE' : 'NO TIENE' }} --}}
                                    </td>
                                    <td class="border-box text-center" style="font-size: 10px;">{{ $hc->IdCuentaAtencion }}
                                    </td>
                                    <td class="border-box text-center" style="font-size: 10px;">{{ $hc->NroReferencia }}</td>
                                    <td class="border-box text-center" style="font-size: 10px;">{{ $hc->EstadoHis ?: 'NO TIENE' }}</td>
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
