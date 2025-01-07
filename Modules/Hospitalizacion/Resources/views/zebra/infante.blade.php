<!DOCTYPE html>
<html lang="en">
    @php
        $logoHospital = logoHospital('base64');
    @endphp
<head>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ticket</title>
    <!-- Styles -->
    {{-- <link rel="stylesheet" href="{{ asset('css/style_pdf_print.css') }}"> --}}
    {!! cssInLine('css/style_pdf_print.css') !!}
    <style>
        table tr td {
            font-size: 10px;
        }

        .content-size {
            /* width: 100mm; */
            height: 55mm;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .pl-30 {
            padding-left: 30mm;
        }

        .pl-10 {
            padding-left: 10mm;
        }

        .pl-130 {
            padding-left: 130mm;
        }

        .pt-5 {
            padding-top: 5mm !important;
        }
    </style>

</head>
@php
    // dd($data);
@endphp

<body>
    <div class="pl-130 pt-5">
        <table>
            <tbody>
                <tr>
                    <td>
                        <div class="content-size">
                            <svg viewBox="0 0 200 50">
                                <text x="10" y="10" font-size="10">{{ $data['paciente_text'] }}</text>
                                <text>
                                    <tspan x="10" y="20" font-size="10">{{ $data['doc_text'] }}</tspan>
                                    <tspan x="100" y="20" font-size="10">{{ $data['edad_text'] }}</tspan>
                                </text>
                                <text>
                                    <tspan x="10" y="30" font-size="10">F.NAC
                                        {{ $data['fechaNacimiento'] }}
                                    </tspan>
                                    <tspan x="100" y="30" font-size="10">HC {{ $data['hc'] }}</tspan>
                                </text>
                                <text>
                                    <tspan x="10" y="40" font-size="10">F.ING
                                        {{ $data['fechaHoraIngreso'] }}
                                    </tspan>
                                    <tspan x="10" y="50" font-size="10">{{ trim(strtoupper($data['servicio'])) }}
                                    </tspan>
                                </text>
                                <g>
                                    <rect x="155" y="20" width="10" height="10" stroke="black" fill="white" />
                                    <rect x="155" y="30" width="10" height="10" stroke="black" fill="white" />
                                    <rect x="155" y="40" width="10" height="10" stroke="black" fill="white" />
                                </g>
                                <text>
                                    <tspan x="155" y="18" font-size="10">RIESGO</tspan>
                                    <tspan x="167" y="28" font-size="10">ALTO</tspan>
                                    <tspan x="167" y="38" font-size="10">MEDIO</tspan>
                                    <tspan x="167" y="48" font-size="10">BAJO</tspan>
                                </text>
                            </svg>
                        </div>
                    </td>
                    <td>
                        @if ($logoHospital)
                            <img src="{{ $logoHospital }}" alt="Logo" style="width: 45px; height: 45px;">
                        @endif
                        <!--img src="{{ public_path('img/hosp-svg.jpg') }}" alt=""
                            style="width: 100px; height: 35px;"-->
                    </td>
                    <td class="pl-10">
                        <img src={{ 'data:image/png;base64,' . DNS1D::getBarcodePNG($data['nroDoc'], 'C128') }}
                            alt="barcode" width="50" height="20" />
                        <span>{{ $data['hc'] }}</span>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</body>

</html>
