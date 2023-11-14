@foreach ($atenciones as $atencion)
    @php
        $paciente = $atencion->Paciente;

        $Dia = $fecha->format('d');
        $puerpera = '';
        $Gestante = '';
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


        $PC = '';
        $Pab = '';
        $P_Pa = '';
        $Peso = $Triaje->TriajePeso;
        $Talla = $Triaje->TriajeTalla;
        $Hb = '';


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

        
    @endphp

    <tr>
        <td>01</td>
        <td colspan="10">NOMBRE Y APELLIDOS: {{ $ApellidosNombres }}</td>
        {{-- <td>03</td> --}}
        {{-- <td>04</td> --}}
        {{-- <td>05</td> --}}
        {{-- <td>06</td> --}}
        {{-- <td>07</td> --}}
        {{-- <td>08</td> --}}
        {{-- <td>09</td> --}}
        {{-- <td>10</td> --}}
        <td colspan="6">(*)FECHA DE NACIMIENTO: {{ $FechaNacimiento }}</td>
        {{-- <td>12</td> --}}
        {{-- <td>13</td> --}}
        {{-- <td>14</td> --}}
        {{-- <td>15</td> --}}
        {{-- <td>16</td> --}}
        {{-- <td>17</td> --}}
        <td colspan="4">FECHA ÚLTIMO RESULTADO Hb:</td>
        {{-- <td>19</td> --}}
        {{-- <td>20</td> --}}
        {{-- <td>21</td> --}}
        <td colspan="7">FECHA ÚLTIMA REGLA:</td>
        {{-- <td>23</td> --}}
        {{-- <td>24</td> --}}
        {{-- <td>25</td> --}}
        {{-- <td>26</td> --}}
        {{-- <td>27</td> --}}
        {{-- <td>28</td> --}}
    </tr>

    <tr>
        <?php $detalle = $detalles->get(0); ?>
        <td>01</td>
        <td colspan="2" rowspan="6">{{ $Dia }}</td>
        {{-- <td>03</td> --}}
        <td colspan="2" rowspan="2">{{ $NroDocumento}}</td>
        {{-- <td>05</td> --}}
        <td colspan="2" rowspan="3">{{ $Financiamiento}}</td>
        {{-- <td>07</td> --}}
        <td rowspan="3">{{ $DistritoProcedencia }}</td>
        <td rowspan="6">{{ $Edad }}</td>
        <td rowspan="2">{{ $TipoEdad=='A'? 'A': '' }}</td>
        <td rowspan="3">{{ $TipoSexo==1? 'M': '' }}</td>
        <td colspan="2" rowspan="2">PC</td>
        {{-- <td>13</td> --}}
        <td rowspan="2">{{ $PC }}</td>
        <td rowspan="2">PESO</td>
        <td rowspan="2">{{ $Peso  }}</td>
        <td rowspan="2">{{ $CondicionE==1? 'N': ''  }}</td>
        <td rowspan="2">{{ $CondicionS==1? 'N': ''  }}</td>
        <td colspan="3" class="text-left">
            <span class="dx-descrip">
                {{ $detalle? $detalle->Orden.'. '.$detalle->Descripcion: '' }}
            </span>
        </td>
        {{-- <td>20</td> --}}
        {{-- <td>21</td> --}}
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
        <td>01</td>
        {{-- <td colspan="2">{{ $Dia }}</td> --}}
        {{-- <td>03</td> --}}
        {{-- <td colspan="2">{{ $NroDocumento}}</td> --}}
        {{-- <td>05</td> --}}
        {{-- <td colspan="2">{{ $Financiamiento}}</td> --}}
        {{-- <td>07</td> --}}
        {{-- <td>{{ $DistritoProcedencia }}</td> --}}
        {{-- <td>{{ $Edad }}</td> --}}
        {{-- <td>{{ $TipoEdad=='A'? 'A': '' }}</td> --}}
        {{-- <td>{{ $TipoSexo==1? 'M': '' }}</td> --}}
        {{-- <td colspan="2">PC</td> --}}
        {{-- <td>13</td> --}}
        {{-- <td>{{ $PC }}</td> --}}
        {{-- <td>PESO</td> --}}
        {{-- <td>{{ $Peso  }}</td> --}}
        {{-- <td>{{ $CondicionE==1? 'N': ''  }}</td> --}}
        {{-- <td>{{ $CondicionS==1? 'N': ''  }}</td> --}}
        <td colspan="3" class="text-left">
            <span class="dx-descrip">
                {{ $detalle? $detalle->Orden.'. '.$detalle->Descripcion: '' }}
            </span>
        </td>
        {{-- <td>20</td> --}}
        {{-- <td>21</td> --}}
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
        <td>01</td>
        {{-- <td colspan="2">{{ $Dia }}</td> --}}
        {{-- <td>03</td> --}}
        <td colspan="2" rowspan="2">{{ $NroHistoria}}</td>
        {{-- <td>05</td> --}}
        {{-- <td colspan="2">{{ $Financiamiento}}</td> --}}
        {{-- <td>07</td> --}}
        {{-- <td>{{ $DistritoProcedencia }}</td> --}}
        {{-- <td>{{ $Edad }}</td> --}}
        <td rowspan="2">{{ $TipoEdad=='M'? 'M': '' }}</td>
        {{-- <td>{{ $TipoSexo==1? 'M': '' }}</td> --}}
        <td colspan="2" rowspan="2">Pab</td>
        {{-- <td>13</td> --}}
        <td rowspan="2">{{ $Pab  }}</td>
        <td rowspan="2">TALLA</td>
        <td rowspan="2">{{ $Talla  }}</td>
        <td rowspan="2">{{ $CondicionE==3? 'C': ''  }}</td>
        <td rowspan="2">{{ $CondicionS==3? 'C': ''  }}</td>
        <td colspan="3" class="text-left">
            <span class="dx-descrip">
                {{ $detalle? $detalle->Orden.'. '.$detalle->Descripcion: '' }}
            </span>
        </td>
        {{-- <td>20</td> --}}
        {{-- <td>21</td> --}}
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
        <td>01</td>
        {{-- <td colspan="2">{{ $Dia }}</td> --}}
        {{-- <td>03</td> --}}
        {{-- <td colspan="2">{{ $NroHistoria}}</td> --}}
        {{-- <td>05</td> --}}
        <td colspan="2" rowspan="3">{{ $Etnia }}</td>
        {{-- <td>07</td> --}}
        <td rowspan="3">{{ $CentroPoblado }}</td>
        {{-- <td>{{ $Edad }}</td> --}}
        {{-- <td>{{ $TipoEdad=='M'? 'M': '' }}</td> --}}
        <td rowspan="3">{{ $TipoSexo==2? 'F': '' }}</td>
        {{-- <td colspan="2">Pab</td> --}}
        {{-- <td>13</td> --}}
        {{-- <td>{{ $Pab  }}</td> --}}
        {{-- <td>TALLA</td> --}}
        {{-- <td>{{ $Talla  }}</td> --}}
        {{-- <td>{{ $CondicionE==1? 'C': ''  }}</td> --}}
        {{-- <td>{{ $CondicionS==1? 'C': ''  }}</td> --}}
        <td colspan="3" class="text-left">
            <span class="dx-descrip">
                {{ $detalle? $detalle->Orden.'. '.$detalle->Descripcion: '' }}
            </span>
        </td>
        {{-- <td>20</td> --}}
        {{-- <td>21</td> --}}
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
        <td>01</td>
        {{-- <td colspan="2">{{ $Dia }}</td> --}}
        {{-- <td>03</td> --}}
        <td colspan="2" rowspan="2">{{ $Gestante }}</td>
        {{-- <td>05</td> --}}
        {{-- <td colspan="2">{{ $Etnia }}</td> --}}
        {{-- <td>07</td> --}}
        {{-- <td>{{ $CentroPoblado }}</td> --}}
        {{-- <td>{{ $Edad }}</td> --}}
        <td rowspan="2">{{ $TipoEdad=='D'? 'D': '' }}</td>
        {{-- <td>{{ $TipoSexo==2? 'F': '' }}</td> --}}
        <td colspan="2" rowspan="2">P_Pa</td>
        {{-- <td>13</td> --}}
        <td rowspan="2">{{ $P_Pa  }}</td>
        <td rowspan="2">Hb</td>
        <td rowspan="2">{{ $Hb }}</td>
        <td rowspan="2">{{ $CondicionE==2? 'R': '' }}</td>
        <td rowspan="2">{{ $CondicionS==2? 'R': '' }}</td>
        <td colspan="3" class="text-left">
            <span class="dx-descrip">
                {{ $detalle? $detalle->Orden.'. '.$detalle->Descripcion: '' }}
            </span>
        </td>
        {{-- <td>20</td> --}}
        {{-- <td>21</td> --}}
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
        <td>01</td>
        {{-- <td colspan="2">{{ $Dia }}</td> --}}
        {{-- <td>03</td> --}}
        {{-- <td colspan="2">{{ $Gestante }}</td> --}}
        {{-- <td>05</td> --}}
        {{-- <td colspan="2">{{ $Etnia }}</td> --}}
        {{-- <td>07</td> --}}
        {{-- <td>{{ $CentroPoblado }}</td> --}}
        {{-- <td>{{ $Edad }}</td> --}}
        {{-- <td>{{ $TipoEdad=='D'? 'D': '' }}</td> --}}
        {{-- <td>{{ $TipoSexo==2? 'F': '' }}</td> --}}
        {{-- <td colspan="2">P_Pa</td> --}}
        {{-- <td>13</td> --}}
        {{-- <td>{{ $P_Pa  }}</td> --}}
        {{-- <td>Hb</td> --}}
        {{-- <td>{{ $Hb }}</td> --}}
        {{-- <td>{{ $CondicionE==1? 'R': ''  }}</td> --}}
        {{-- <td>{{ $CondicionS==1? 'R': ''  }}</td> --}}
        <td colspan="3" class="text-left">
            <span class="dx-descrip">
                {{ $detalle? $detalle->Orden.'. '.$detalle->Descripcion: '' }}
            </span>
        </td>
        {{-- <td>20</td> --}}
        {{-- <td>21</td> --}}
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
                <td>01</td>
                <td colspan="17"></td>
                <td colspan="3" class="text-left">
                    <span class="dx-descrip">
                        {{ $detalle? $detalle->Orden.'. '.$detalle->Descripcion: '' }}
                    </span>
                </td>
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

    <tr>
        <td colspan="28" class="nb"></td>
    </tr>

@endforeach