<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>HIS</title>
    <link href="{{ asset('his/style.css') }}" rel="stylesheet">
</head>
<body>


    <table width="100%">
        <tr>
            <td>#</td>
            <td width="60px">01</td>
            <td>02</td>
            <td width="10px">03</td>
            <td>04</td>
            <td width="20px">05</td>
            <td width="20px">06</td>
            <td width="20px">07</td>
            <td>08</td>
            <td width="45px">09</td>
            <td>10</td>
            <td width="45px">11</td>
            <td width="20px">12</td>
            <td width="20px">13</td>
            <td>14</td>
            <td width="20px">15</td>
            <td width="20px">16</td>
            <td width="20px">17</td>
            <td width="20px">18</td>
            <td width="20px">19</td>
            <td width="20px">20</td>
            <td width="70px">21</td>
        </tr>


      

        @include('consultaexterna::reports.his.thead')

        @foreach ($atenciones as $atencion)

            @php
                $paciente = $atencion->Paciente;

                $Dia = '5';
                $puerpera = '';
                $Etnia = $paciente->IdEtnia;
                $Financiamiento = $atencion->IdFormaPago;
                
                $ApellidosNombres = $paciente->ApellidosNombres;
                $NroDocumento = $paciente->NroDocumento;
                $NroHistoria = $paciente->NroHistoria;
                $FechaNacimiento = $paciente->FechaNacimiento->format('d/m/Y');

                $DistritoProcedencia = $paciente->DistritoProcedencia->Nombre
                    .' ('.$paciente->DistritoProcedencia->Provincia->Nombre.')'
                    .' ('.$paciente->DistritoProcedencia->Provincia->Departamento->Nombre.')';

                $CentroPoblado = '';

                $Edad = $atencion->Edad;
                $TipoEdad = $atencion->TipoEdad->Codigo;
                $TipoSexo = $paciente->Sexo->IdTipoSexo;
                $Triaje = $atencion->AtencionCe;


                $CondicionS = $atencion->IdTipoCondicionAlServicio;
                $CondicionE = $atencion->IdTipoCondicionALEstab;

                // 1	Nuevo
                // 2	Reingreso
                // 3	Continuador


                $detalles = collect([]);

                $counter = 1;

                foreach ($atencion->AtencionDiagnosticos as $key => $dx) {
                    $item = (object) [
                        'Orden' => $counter,
                        'Descripcion' => $dx->Diagnostico->Descripcion,
                        'TipoP' => $dx->SubClasificacionDx->Codigo=='P'? 'X': '',
                        'TipoD' => $dx->SubClasificacionDx->Codigo=='D'? 'X': '',
                        'TipoR' => $dx->SubClasificacionDx->Codigo=='R'? 'X': '',
                        'Lab1' => '1',
                        'Lab2' => '2',
                        'Lab3' => '3',
                        'Codigo' => $dx->Diagnostico->Codigo,
                    ];
                    $detalles->push($item);
                    $counter++;
                }

                foreach ($atencion->RecetasDetallesServ as $key => $detalleServ) {
                    $item = (object) [
                        'Orden' => $counter,
                        'Descripcion' => $detalleServ->Item->Nombre,
                        'TipoP' => '',
                        'TipoD' => '',
                        'TipoR' => '',
                        'Lab1' => '',
                        'Lab2' => '',
                        'Lab3' => '',
                        'Codigo' => $detalleServ->Item->Codigo,
                    ];
                    $detalles->push($item);
                    $counter++;
                }

                foreach ($atencion->RecetasDetallesServ as $key => $detalleServ) {
                    $item = (object) [
                        'Orden' => $counter,
                        'Descripcion' => $detalleServ->Item->Nombre,
                        'TipoP' => '',
                        'TipoD' => '',
                        'TipoR' => '',
                        'Lab1' => '',
                        'Lab2' => '',
                        'Lab3' => '',
                        'Codigo' => $detalleServ->Item->Codigo,
                    ];
                    $detalles->push($item);
                    $counter++;
                }


                // if($detalles->count()>7){
                //     dd($detalles);
                // }
            @endphp

            <tr>
                <td colspan="6" class="no-border">
                    PACIENTE: {{ $ApellidosNombres }}
                </td>
                <td colspan="7" class="no-border">
                    FECHA NACIMIENTO: {{ $FechaNacimiento }}
                </td>
                <td colspan="9" class="no-border">
                    FECHA RESULTADO DE Hb:
                </td>
            </tr>

            <tr>
                <?php $detalle = $detalles->get(0); ?>
                <td>#</td>
                <td rowspan="6" align="center">{{ $Dia }}</td>
                <td rowspan="2" align="center">{{ $NroDocumento }}</td>
                <td rowspan="3" align="center">{{ $Etnia }}</td>
                <td rowspan="3">{{ $DistritoProcedencia }}</td>
                <td rowspan="6" align="center">{{ $Edad }}</td>
                <td rowspan="2" align="center">{{ $TipoEdad=='A'? 'A': '' }}</td>
                <td rowspan="3" align="center">{{ $TipoSexo==1? 'M': '' }}</td>
                <td rowspan="2">PC</td>
                <td rowspan="2">{{-- * --}}</td>
                <td rowspan="2">PESO</td>
                <td rowspan="2" align="center">{{ $Triaje->TriajePeso }}</td>
                <td rowspan="2" align="center">{{ $CondicionE==1? 'N': '' }}</td>
                <td rowspan="2" align="center">{{ $CondicionS==1? 'N': '' }}</td>
                <td class="text-left">{{ $detalle? $detalle->Orden.'. '.$detalle->Descripcion: '' }}</td>
                <td>{{ $detalle? $detalle->TipoP: '' }}</td>
                <td>{{ $detalle? $detalle->TipoD: '' }}</td>
                <td>{{ $detalle? $detalle->TipoR: '' }}</td>
                <td>{{ $detalle? $detalle->Lab1: '' }}</td>
                <td>{{ $detalle? $detalle->Lab2: '' }}</td>
                <td>{{ $detalle? $detalle->Lab3: '' }}</td>
                <td>{{ $detalle? $detalle->Codigo: '' }}</td>
            </tr>
            <tr>
                <?php $detalle = $detalles->get(1); ?>
                <td>#</td>
                {{-- <td>01</td> --}}
                {{-- <td>02</td> --}}
                {{-- <td>03</td> --}}
                {{-- <td>04</td> --}}
                {{-- <td>05</td> --}}
                {{-- <td>06</td> --}}
                {{-- <td>07</td> --}}
                {{-- <td>08</td>
                <td>09</td>
                <td>10</td>
                <td>11</td>
                <td>12</td>
                <td>13</td> --}}
                {{-- <td>14</td> --}}
                <td class="text-left">{{ $detalle? $detalle->Orden.'. '.$detalle->Descripcion: '' }}</td>
                <td>{{ $detalle? $detalle->TipoP: '' }}</td>
                <td>{{ $detalle? $detalle->TipoD: '' }}</td>
                <td>{{ $detalle? $detalle->TipoR: '' }}</td>
                <td>{{ $detalle? $detalle->Lab1: '' }}</td>
                <td>{{ $detalle? $detalle->Lab2: '' }}</td>
                <td>{{ $detalle? $detalle->Lab3: '' }}</td>
                <td>{{ $detalle? $detalle->Codigo: '' }}</td>
            </tr>
            <tr>
                <?php $detalle = $detalles->get(2); ?>
                <td>#</td>
                {{-- <td>01</td> --}}
                <td rowspan="2" align="center">{{ $NroHistoria }}</td>
                {{-- <td>03</td> --}}
                {{-- <td>04</td> --}}
                {{-- <td>05</td> --}}
                <td rowspan="2" align="center">{{ $TipoEdad=='M'? 'M': '' }}</td>
                {{-- <td>07</td> --}}
                <td rowspan="2">Pab</td>
                <td rowspan="2">{{-- * --}}</td>
                <td rowspan="2">TALLA</td>
                <td rowspan="2" align="center">{{ $Triaje->TriajeTalla }}</td>
                <td rowspan="2" align="center">{{ $CondicionE==3? 'C': '' }}</td>
                <td rowspan="2" align="center">{{ $CondicionS==3? 'C': '' }}</td>
                {{-- <td>14</td> --}}
                <td class="text-left">{{ $detalle? $detalle->Orden.'. '.$detalle->Descripcion: '' }}</td>
                <td>{{ $detalle? $detalle->TipoP: '' }}</td>
                <td>{{ $detalle? $detalle->TipoD: '' }}</td>
                <td>{{ $detalle? $detalle->TipoR: '' }}</td>
                <td>{{ $detalle? $detalle->Lab1: '' }}</td>
                <td>{{ $detalle? $detalle->Lab2: '' }}</td>
                <td>{{ $detalle? $detalle->Lab3: '' }}</td>
                <td>{{ $detalle? $detalle->Codigo: '' }}</td>
            </tr>
            <tr>
                <?php $detalle = $detalles->get(3); ?>
                <td>#</td>
                {{-- <td>01</td> --}}
                {{-- <td>02</td> --}}
                <td rowspan="3" align="center">{{ $Financiamiento }}</td>
                <td rowspan="3">{{ $CentroPoblado }}</td>
                {{-- <td>05</td> --}}
                {{-- <td>06</td> --}}
                <td rowspan="3" align="center">{{ $TipoSexo==2? 'F': '' }}</td>
                {{-- <td>08</td>
                <td>09</td>
                <td>10</td>
                <td>11</td>
                <td>12</td>
                <td>13</td> --}}
                {{-- <td>14</td> --}}
                <td class="text-left">{{ $detalle? $detalle->Orden.'. '.$detalle->Descripcion: '' }}</td>
                <td>{{ $detalle? $detalle->TipoP: '' }}</td>
                <td>{{ $detalle? $detalle->TipoD: '' }}</td>
                <td>{{ $detalle? $detalle->TipoR: '' }}</td>
                <td>{{ $detalle? $detalle->Lab1: '' }}</td>
                <td>{{ $detalle? $detalle->Lab2: '' }}</td>
                <td>{{ $detalle? $detalle->Lab3: '' }}</td>
                <td>{{ $detalle? $detalle->Codigo: '' }}</td>
            </tr>
            <tr>
                <?php $detalle = $detalles->get(4); ?>
                <td>#</td>
                {{-- <td>01</td> --}}
                <td rowspan="2">{{ $puerpera }}</td>
                {{-- <td>03</td> --}}
                {{-- <td>04</td> --}}
                {{-- <td>05</td> --}}
                <td rowspan="2" align="center">{{ $TipoEdad=='D'? 'D': '' }}</td>
                {{-- <td>07</td> --}}
                <td rowspan="2">P_Pr</td>
                <td rowspan="2">{{-- * --}}</td>
                <td rowspan="2">Hb</td>
                <td rowspan="2">{{-- * --}}</td>
                <td rowspan="2" align="center">{{ $CondicionE==2? 'R': '' }}</td>
                <td rowspan="2" align="center">{{ $CondicionS==2? 'R': '' }}</td>
                {{-- <td>14</td> --}}
                <td class="text-left">{{ $detalle? $detalle->Orden.'. '.$detalle->Descripcion: '' }}</td>
                <td>{{ $detalle? $detalle->TipoP: '' }}</td>
                <td>{{ $detalle? $detalle->TipoD: '' }}</td>
                <td>{{ $detalle? $detalle->TipoR: '' }}</td>
                <td>{{ $detalle? $detalle->Lab1: '' }}</td>
                <td>{{ $detalle? $detalle->Lab2: '' }}</td>
                <td>{{ $detalle? $detalle->Lab3: '' }}</td>
                <td>{{ $detalle? $detalle->Codigo: '' }}</td>
            </tr>
            <tr>
                <?php $detalle = $detalles->get(5); ?>
                <td>#</td>
                {{-- <td>01</td> --}}
                {{-- <td>02</td> --}}
                {{-- <td>03</td> --}}
                {{-- <td>04</td> --}}
                {{-- <td>05</td> --}}
                {{-- <td>06</td> --}}
                {{-- <td>07</td> --}}
                {{-- <td>08</td>
                <td>09</td>
                <td>10</td>
                <td>11</td>
                <td>12</td>
                <td>13</td> --}}
                {{-- <td>14</td> --}}
                <td class="text-left">{{ $detalle? $detalle->Orden.'. '.$detalle->Descripcion: '' }}</td>
                <td>{{ $detalle? $detalle->TipoP: '' }}</td>
                <td>{{ $detalle? $detalle->TipoD: '' }}</td>
                <td>{{ $detalle? $detalle->TipoR: '' }}</td>
                <td>{{ $detalle? $detalle->Lab1: '' }}</td>
                <td>{{ $detalle? $detalle->Lab2: '' }}</td>
                <td>{{ $detalle? $detalle->Lab3: '' }}</td>
                <td>{{ $detalle? $detalle->Codigo: '' }}</td>
            </tr>

            @if ($detalles->count() > 6)

                @for ($i = 6; $i < $detalles->count(); $i++)
                <tr>

                    <?php $detalle = $detalles->get($i); ?>
                    <td>#</td>
                    <td colspan="13"></td>
                    {{-- <td>02</td>
                    <td>03</td>
                    <td>04</td>
                    <td>05</td>
                    <td>06</td>
                    <td>07</td>
                    <td>08</td>
                    <td>09</td>
                    <td>10</td>
                    <td>11</td>
                    <td>12</td>
                    <td>13</td> --}}
                    <td class="text-left">{{ $detalle? $detalle->Orden.'. '.$detalle->Descripcion: '' }}</td>
                    <td>{{ $detalle? $detalle->TipoP: '' }}</td>
                    <td>{{ $detalle? $detalle->TipoD: '' }}</td>
                    <td>{{ $detalle? $detalle->TipoR: '' }}</td>
                    <td>{{ $detalle? $detalle->Lab1: '' }}</td>
                    <td>{{ $detalle? $detalle->Lab2: '' }}</td>
                    <td>{{ $detalle? $detalle->Lab3: '' }}</td>
                    <td>{{ $detalle? $detalle->Codigo: '' }}</td>
                    
                </tr>
                @endfor
            @endif

        @endforeach

    </table>
</body>
</html>
