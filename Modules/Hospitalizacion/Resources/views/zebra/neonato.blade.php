@extends('hospitalizacion::zebra.brazalete')
    @php
        $logoHospital = logoHospital('base64');
    @endphp
@section('content')
    <div class="pl-67 pt-2">
        <table>
            <tbody>
                <tr>
                    <td>
                        <div class="content-size">
                            <svg viewBox="0 0 220 65">
                                <text>
                                    <tspan x="10" y="10" font-size="10">{{ $data['paciente_text'] }}</tspan>
                                    <tspan x="10" y="20" font-size="10">HC: {{ $data['nroDoc'] }}</tspan>
                                    <tspan x="10" y="30" font-size="10">SEXO : {{ $data['sexo'] }}</tspan>
                                    <tspan x="10" y="40" font-size="10">F.NAC: {{ $data['fechaNacimiento'] }}
                                    </tspan>
                                    <tspan x="10" y="50" font-size="10">F.ING :
                                        {{ $data['fechaHoraIngreso'] }}
                                    </tspan>
                                    <tspan x="7" y="60" font-size="10">
                                        {{ trim(strtoupper($data['servicio'])) }}
                                    </tspan>
                                </text>
                                {{-- <text>
                                    <tspan x="100" y="30" font-size="10">HC: {{ $data['nroDoc'] }}</tspan>
                                    <tspan x="100" y="40" font-size="10">HC {{ $data['hc'] }}</tspan>
                                </text> --}}
                            </svg>
                        </div>
                    </td>
                    <td class="pt-4">
                        @if ($logoHospital)
                            <img src="{{ $logoHospital }}" alt="Logo" style="width: 45px; height: 45px;">
                        @endif
                        <!--img src="{{ public_path('img/hosp-svg.jpg') }}" alt="" style="width: 100px; height: 35px;"-->
                    </td>
                    <td class="pl-30 pt-4">
                        <img src={{ 'data:image/png;base64,' . DNS1D::getBarcodePNG($data['nroDoc'], 'C128') }}
                            alt="barcode" width="50" height="20" />
                        <span>{{ $data['hc'] }}</span>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
@endsection
