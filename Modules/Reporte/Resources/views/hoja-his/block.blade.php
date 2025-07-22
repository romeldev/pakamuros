

@php
//dd($_detalles);
    $_ApellidosNombres = $_ApellidosNombres?? '';
    $_FechaNacimiento = $_FechaNacimiento?? '';
    $_FechaUltimaRegla = $_FechaUltimaRegla?? '';
    $_NroDocumento = $_NroDocumento?? '';
    $_NroHistoria = $_NroHistoria?? '';
    $_Gestante = $_Gestante?? '';
    $_IdCondicionGestante = $_IdCondicionGestante ?? '';
    $_Financiamiento = $_Financiamiento?? '';
    $_Etnia = $_Etnia?? '';

    $_Edad = $_Edad?? '';
    $_TipoEdad = $_TipoEdad?? '';
    $_TipoSexo = $_TipoSexo?? '';
    
    $_DistritoProcedencia = $_DistritoProcedencia?? '';
    $_CentroPoblado = $_CentroPoblado?? '';

    $_PC = $_PC?? '';
    $_Pab = $_Pab?? '';
    $_P_Pa = $_P_Pa?? '';
    $_Peso = $_Peso?? '';
    $_Talla = $_Talla?? '';
    $_Hb = $_Hb?? '';

    $_FECHA_RESULTADO_HB = $_FECHA_RESULTADO_HB??'';

    $_CondicionS = $_CondicionS?? '';
    $_CondicionE = $_CondicionE?? '';
    $_detalles = $_detalles?? collect([]);

    $breakPage = $breakPage?? false;
    
    $_atencion = $_atencion?? '';
    //dd($atencion);
    $CODIGO_NUMERIC_LAB = 999999;
@endphp

<tr class="{{ $breakPage? 'break-page': '' }}" >
    <td class="nb">&nbsp;</td>
    <td colspan="10" class="text-left">NOMBRE Y APELLIDOS: {{ $_ApellidosNombres }} </td>
    {{-- <td>03</td> --}}
    {{-- <td>04</td> --}}
    {{-- <td>05</td> --}}
    {{-- <td>06</td> --}}
    {{-- <td>07</td> --}}
    {{-- <td>08</td> --}}
    {{-- <td>09</td> --}}
    {{-- <td>10</td> --}}
    <td colspan="6" class="text-left">(*)FECHA DE NACIMIENTO: {{ $_FechaNacimiento }}</td>
    {{-- <td>12</td> --}}
    {{-- <td>13</td> --}}
    {{-- <td>14</td> --}}
    {{-- <td>15</td> --}}
    {{-- <td>16</td> --}}
    {{-- <td>17</td> --}}
    <td colspan="4" class="text-left">FECHA ÚLTIMO RESULTADO Hb:{{ $_FECHA_RESULTADO_HB}}</td>
    {{-- <td>19</td> --}}
    {{-- <td>20</td> --}}
    {{-- <td>21</td> --}}
    <td colspan="7" class="text-left">
        @if ($_IdCondicionGestante == 1)
            FECHA ÚLTIMA REGLA:</span>{{ $_FechaUltimaRegla}} 
        @endif
       
       {{$breakPage? '*': ''}}
    </td>
    {{-- <td>23</td> --}}
    {{-- <td>24</td> --}}
    {{-- <td>25</td> --}}
    {{-- <td>26</td> --}}
    {{-- <td>27</td> --}}
    {{-- <td>28</td> --}}
</tr>

<tr>
    <?php 
        $detalle = $_detalles->get(0);
        //dd($detalle);
        $labsNumericos = $detalle->LabsNumericos ?? [];
        //dd($labsNumericos); 
    ?>
    <td class="nb">&nbsp;</td>
    <td colspan="2" rowspan="3">{{ $Dia }}</td>
    {{-- <td>03</td> --}}
    <td colspan="2" rowspan="1">{{ $_NroDocumento}}</td>
    {{-- <td>05</td> --}}
    <td colspan="2" rowspan="2">{{ $_Financiamiento}}</td>
    {{-- <td>07</td> --}}
    <td rowspan="2">{{ $_DistritoProcedencia }}</td>
    <td rowspan="3">{{ $_Edad }}</td>
    <td rowspan="1">{{ $_TipoEdad=='A'? 'A': '' }}</td>
    <td rowspan="1">{{ $_TipoSexo==1? 'M': '' }}</td>
    <td colspan="2" rowspan="2" class="dark">PC</td>
    {{-- <td>13</td> --}}
    <td rowspan="2">{{ $_PC }}</td>
    <td rowspan="1" class="dark">PESO</td>
    <td rowspan="1">{{ $_Peso  }}</td>
    <td rowspan="1">{{ $_CondicionE==1? 'N': ''  }}</td>
    <td rowspan="1">{{ $_CondicionS==1? 'N': ''  }}</td>
    <td colspan="3" class="text-left">
        <span class="dx-descrip">
            {{ strLimit($detalle? $detalle->Orden.'. '.$detalle->Descripcion: '', $descripLimit) }}
        </span>
    </td>
    {{-- <td>20</td> --}}
    {{-- <td>21</td> --}}
    <td>{{ Optional($detalle)->TipoDx == 'P' ? 'X' : '' }}</td>
    <td>{{ Optional($detalle)->TipoDx == 'D' ? 'X' : '' }}</td>
    <td>{{ Optional($detalle)->TipoDx == 'R' ? 'X' : '' }}</td>
    <td>{{ $detalle->Lab1->Valor ?? '' }}</td>
    <td>{{ $detalle->Lab2->Valor ?? '' }}</td>
    <td>{{ $detalle->Lab3->Valor ?? '' }} </td>
    <td class="dark">{{ $detalle? $detalle->Codigo: '' }}</td>
    
</tr>
<tr>
    <?php 
        $detalle = $_detalles->get(1);
        $labsNumericos = $detalle->LabsNumericos ?? []; 
    ?>
    <td class="nb">&nbsp;</td>
    <td colspan="2" rowspan="1">{{ $_NroHistoria}}</td>
    {{-- <td colspan="2">{{ $Dia }}</td> --}}
    {{-- <td>03</td> --}}
    {{-- <td colspan="2">{{ $_NroDocumento}}</td> --}}
    {{-- <td>05</td> --}}
    {{-- <td colspan="2">{{ $_Financiamiento}}</td> --}}
    {{-- <td>07</td> --}}
    {{-- <td>{{ $_DistritoProcedencia }}</td> --}}
    {{-- <td>{{ $_Edad }}</td> --}}
    {{-- <td>{{ $_TipoEdad=='A'? 'A': '' }}</td> --}}
    {{-- <td>{{ $_TipoSexo==1? 'M': '' }}</td> --}}
    <td rowspan="1">{{ $_TipoEdad=='M'? 'M': '' }}</td>
    <td rowspan="2">{{ $_TipoSexo==2? 'F': '' }}</td>
    <td rowspan="1" class="dark">TALLA</td>
    <td rowspan="1">{{ $_Talla  }}</td>
    <td rowspan="1">{{ $_CondicionE==3? 'C': ''  }}</td>
    <td rowspan="1">{{ $_CondicionS==3? 'C': ''  }}</td>
    {{-- <td colspan="2">PC</td> --}}
    {{-- <td>13</td> --}}
    {{-- <td>{{ $_PC }}</td> --}}
    {{-- <td>PESO</td> --}}
    {{-- <td>{{ $_Peso  }}</td> --}}
    {{-- <td>{{ $_CondicionE==1? 'N': ''  }}</td> --}}
    {{-- <td>{{ $_CondicionS==1? 'N': ''  }}</td> --}}
    <td colspan="3" class="text-left">
        <span class="dx-descrip">
            {{ strLimit($detalle? $detalle->Orden.'. '.$detalle->Descripcion: '', $descripLimit) }}

        </span> 
    </td>
    {{-- <td>20</td> --}}
    {{-- <td>21</td> --}}
    <td>{{ Optional($detalle)->TipoDx == 'P' ? 'X' : '' }}</td>
    <td>{{ Optional($detalle)->TipoDx == 'D' ? 'X' : '' }}</td>
    <td>{{ Optional($detalle)->TipoDx == 'R' ? 'X' : '' }}</td>
    <td>{{ $detalle->Lab1->Valor ?? '' }}</td>
    <td>{{ $detalle->Lab2->Valor ?? '' }}</td>
    <td>{{ $detalle->Lab3->Valor ?? '' }} </td>
    <td class="dark">{{ $detalle? $detalle->Codigo: '' }}</td>
</tr>
<tr>
    <?php 
        $detalle = $_detalles->get(2);
        $labsNumericos = $detalle->LabsNumericos ?? []; 
    ?>
    <td class="nb">&nbsp;</td>
    {{-- <td colspan="2">{{ $Dia }}</td> --}}
    {{-- <td>03</td> --}}
    <td colspan="2" rowspan="1">{{ $_Gestante }}</td>
    <td colspan="2" rowspan="1">{{ $_Etnia }}</td>
    <td rowspan="1">{{ $_CentroPoblado }}</td>
    <td rowspan="1">{{ $_TipoEdad=='D'? 'D': '' }}</td>
    {{-- <td>05</td> --}}
    {{-- <td colspan="2">{{ $_Financiamiento}}</td> --}}
    {{-- <td>07</td> --}}
    {{-- <td>{{ $_DistritoProcedencia }}</td> --}}
    {{-- <td>{{ $_Edad }}</td> --}}
    {{-- <td>{{ $_TipoSexo==1? 'M': '' }}</td> --}}
    <td colspan="2" rowspan="1" class="dark">Pab</td>
    {{-- <td>13</td> --}}
    <td rowspan="1">{{ $_Pab  }}</td>
    <td rowspan="1" class="dark">Hb</td>
    <td rowspan="1">{{ $_Hb }}</td>
    <td rowspan="1">{{ $_CondicionE==2? 'R': '' }}</td>
    <td rowspan="1">{{ $_CondicionS==2? 'R': '' }}</td>

    <td colspan="3" class="text-left">
        <span class="dx-descrip">
            {{ strLimit($detalle? $detalle->Orden.'. '.$detalle->Descripcion: '', $descripLimit) }}
        </span>
        
    </td>
    {{-- <td>20</td> --}}
    {{-- <td>21</td> --}}
    <td>{{ Optional($detalle)->TipoDx == 'P' ? 'X' : '' }}</td>
    <td>{{ Optional($detalle)->TipoDx == 'D' ? 'X' : '' }}</td>
    <td>{{ Optional($detalle)->TipoDx == 'R' ? 'X' : '' }}</td>
    <td>{{ $detalle->Lab1->Valor ?? '' }}</td>
    <td>{{ $detalle->Lab2->Valor ?? '' }}</td>
    <td>{{ $detalle->Lab3->Valor ?? '' }}</td>
    <td class="dark">{{ $detalle? $detalle->Codigo: '' }}</td>
</tr>

<tr>
    <td colspan="28" class="nb"></td>
</tr>
