

@php
    $_ApellidosNombres = $_ApellidosNombres?? '';
    $_FechaNacimiento = $_FechaNacimiento?? '';
    $_NroDocumento = $_NroDocumento?? '';
    $_NroHistoria = $_NroHistoria?? '';
    $_Gestante = $_Gestante?? '';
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

    $_CondicionS = $_CondicionS?? '';
    $_CondicionE = $_CondicionE?? '';
    $_detalles = $_detalles?? collect([]);

    $breakPage = $breakPage?? false;
    
    $_atencion = $_atencion?? '';
    //dd($atencion);
@endphp
<style scoped>
    .custom-font {
    font-size: 10px; /* Ajusta el tamaño de la fuente como desees */
    white-space: normal;   
    overflow: hidden; /* Oculta el texto que se desborda del contenedor */
    word-wrap: break-word;  /* Permite que el texto largo se divida si es necesario */
    }
  </style>

<tr class="{{ $breakPage? 'break-page': '' }}" >
    <td class="nb">&nbsp;</td>
    <td colspan="10" class="text-left  " style='font-size: 8.5px' >NOMBRE Y APELLIDOS: {{ $_ApellidosNombres }} </td>
    {{-- <td>03</td> --}}
    {{-- <td>04</td> --}}
    {{-- <td>05</td> --}}
    {{-- <td>06</td> --}}
    {{-- <td>07</td> --}}
    {{-- <td>08</td> --}}
    {{-- <td>09</td> --}}
    {{-- <td>10</td> --}}
    <td colspan="6" class="text-left " style='font-size: 8.5px'>(*)FECHA DE NACIMIENTO: {{ $_FechaNacimiento }}</td>
    {{-- <td>12</td> --}}
    {{-- <td>13</td> --}}
    {{-- <td>14</td> --}}
    {{-- <td>15</td> --}}
    {{-- <td>16</td> --}}
    {{-- <td>17</td> --}}
    <td colspan="4" class="text-left " style='font-size: 8.5px'>FECHA ÚLTIMO RESULTADO Hb:</td>
    {{-- <td>19</td> --}}
    {{-- <td>20</td> --}}
    {{-- <td>21</td> --}}
    <td colspan="7" class="text-left  " style='font-size: 8.5px'>FECHA ÚLTIMA REGLA: {{$breakPage? '*': ''}}</td>
    {{-- <td>23</td> --}}
    {{-- <td>24</td> --}}
    {{-- <td>25</td> --}}
    {{-- <td>26</td> --}}
    {{-- <td>27</td> --}}
    {{-- <td>28</td> --}}
</tr>

<tr>
    <?php $detalle = $_detalles->get(0); ?>
    <td class="nb">&nbsp;</td>
    <td colspan="2" rowspan="6"  class="custom-font " >{{ $Dia }}</td>
    {{-- <td>03</td> --}}
    <td colspan="2" rowspan="2" class="custom-font " >{{ $_NroDocumento}}</td>
    {{-- <td>05</td> --}}
    <td colspan="2" rowspan="3"  class="custom-font " >{{ $_Financiamiento}}</td>
    {{-- <td>07</td> --}}
    <td rowspan="3" class="custom-font " >{{ $_DistritoProcedencia }}</td>
    <td rowspan="6" class="custom-font " >{{ $_Edad }}</td>
    <td rowspan="2" class="custom-font ">{{ $_TipoEdad=='A'? 'A': '' }}</td>
    <td rowspan="3" class="custom-font ">{{ $_TipoSexo==1? 'M': '' }}</td>
    <td colspan="2" rowspan="2" class="dark custom-font">PC</td>
    {{-- <td>13</td> --}}
    <td rowspan="2" class=" custom-font "  style='width: 25px;'>{{ $_PC }}</td>
    <td rowspan="2" class="dark custom-font "   >PESO</td>
    <td rowspan="2"   class="custom-font ">{{ $_Peso  }}</td>
    <td rowspan="2"  class="custom-font " >{{ $_CondicionE==1? 'N': ''  }}</td>
    <td rowspan="2" class="custom-font " >{{ $_CondicionS==1? 'N': ''  }}</td>
    <td colspan="3" class="text-left custom-font">
        <span class="dx-descrip custom-font">
            {{ strLimit($detalle? $detalle->Orden.'. '.$detalle->Descripcion: '', $descripLimit) }}
        </span>
    </td>
    {{-- <td>20</td> --}}
    {{-- <td>21</td> --}}
    <td class="custom-font ">{{ $detalle? $detalle->TipoP: '' }}</td>
    <td class="custom-font ">{{ $detalle? $detalle->TipoD: '' }}</td>
    <td class="custom-font ">{{ $detalle? $detalle->TipoR: '' }}</td>
    <td class="custom-font ">{{ $detalle? $detalle->Lab1: '' }}</td>
    <td class="custom-font ">{{ $detalle? $detalle->Lab2: '' }}</td>
    <td class="custom-font " >{{ $detalle? $detalle->Lab3: '' }}</td>
    <td class="dark custom-font">{{ $detalle? $detalle->Codigo: '' }}</td>
</tr>


<tr>
    <?php $detalle = $_detalles->get(1); ?>
    <td class="nb">&nbsp;</td>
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
    {{-- <td colspan="2">PC</td> --}}
    {{-- <td>13</td> --}}
    {{-- <td>{{ $_PC }}</td> --}}
    {{-- <td >PESO</td> --}}
    {{-- <td>{{ $_Peso  }}</td> --}}
    {{-- <td>{{ $_CondicionE==1? 'N': ''  }}</td> --}}
    {{-- <td>{{ $_CondicionS==1? 'N': ''  }}</td> --}}
    <td colspan="3" class="text-left custom-font">
        <span class="dx-descrip custom-font">
            {{ strLimit($detalle? $detalle->Orden.'. '.$detalle->Descripcion: '', $descripLimit) }}
        </span>
    </td>
    {{-- <td>20</td> --}}
    {{-- <td>21</td> --}}
    <td class="custom-font ">{{ $detalle? $detalle->TipoP: '' }}</td>
    <td class="custom-font ">{{ $detalle? $detalle->TipoD: '' }}</td>
    <td class="custom-font ">{{ $detalle? $detalle->TipoR: '' }}</td>
    <td class="custom-font ">{{ $detalle? $detalle->Lab1: '' }}</td>
    <td class="custom-font ">{{ $detalle? $detalle->Lab2: '' }}</td>
    <td class="custom-font " > {{ $detalle? $detalle->Lab3: '' }}</td>
    <td class="dark custom-font">{{ $detalle? $detalle->Codigo: '' }}</td>
</tr>

<tr>
    <?php $detalle = $_detalles->get(2); ?>
    <td class="nb">&nbsp;</td>
    {{-- <td colspan="2">{{ $Dia }}</td> --}}
    {{-- <td>03</td> --}}
    <td colspan="2" rowspan="2" class="custom-font ">{{ $_NroHistoria}}</td>
    {{-- <td>05</td> --}}
    {{-- <td colspan="2">{{ $_Financiamiento}}</td> --}}
    {{-- <td>07</td> --}}
    {{-- <td>{{ $_DistritoProcedencia }}</td> --}}
    {{-- <td>{{ $_Edad }}</td> --}}
    <td rowspan="2" class="custom-font ">{{ $_TipoEdad=='M'? 'M': '' }}</td>
    {{-- <td>{{ $_TipoSexo==1? 'M': '' }}</td> --}}
    <td colspan="2" rowspan="2" class="dark  custom-font" >Pab</td>
    {{-- <td>13</td> --}}
    <td rowspan="2" class="custom-font " >{{ $_Pab  }}</td>
    <td rowspan="2" class="dark custom-font " >TALLA</td>
    <td rowspan="2"   class="custom-font ">{{ $_Talla  }}</td>
    <td rowspan="2"  class="custom-font ">{{ $_CondicionE==3? 'C': ''  }}</td>
    <td rowspan="2" class="custom-font " >{{ $_CondicionS==3? 'C': ''  }}</td>
    <td colspan="3" class="text-left custom-font">
        <span class="dx-descrip custom-font">
            {{ strLimit($detalle? $detalle->Orden.'. '.$detalle->Descripcion: '', $descripLimit) }}
        </span>
    </td>
    {{-- <td>20</td> --}}
    {{-- <td>21</td> --}}
    <td class="custom-font ">{{ $detalle? $detalle->TipoP: '' }}</td>
    <td class="custom-font ">{{ $detalle? $detalle->TipoD: '' }}</td>
    <td class="custom-font ">{{ $detalle? $detalle->TipoR: '' }}</td>
    <td class="custom-font ">{{ $detalle? $detalle->Lab1: '' }}</td>
    <td class="custom-font ">{{ $detalle? $detalle->Lab2: '' }}</td>
    <td class="custom-font ">{{ $detalle? $detalle->Lab3: '' }}</td>
    <td class="dark custom-font" >{{ $detalle? $detalle->Codigo: '' }}</td>
</tr>
<tr>
    <?php $detalle = $_detalles->get(3); ?>
    <td class="nb">&nbsp;</td>
    {{-- <td colspan="2">{{ $Dia }}</td> --}}
    {{-- <td>03</td> --}}
    {{-- <td colspan="2">{{ $_NroHistoria}}</td> --}}
    {{-- <td>05</td> --}}
    <td colspan="2" rowspan="3" class="custom-font ">{{ $_Etnia }}</td>
    {{-- <td>07</td> --}}
    <td rowspan="3" class="custom-font ">{{ $_CentroPoblado }}</td>
    {{-- <td>{{ $_Edad }}</td> --}}
    {{-- <td>{{ $_TipoEdad=='M'? 'M': '' }}</td> --}}
    <td rowspan="3" class="custom-font ">{{ $_TipoSexo==2? 'F': '' }}</td>
    {{-- <td colspan="2">Pab</td> --}}
    {{-- <td>13</td> --}}
    {{-- <td>{{ $_Pab  }}</td> --}}
    {{-- <td>TALLA</td> --}}
    {{-- <td>{{ $_Talla  }}</td> --}}
    {{-- <td>{{ $_CondicionE==1? 'C': ''  }}</td> --}}
    {{-- <td>{{ $_CondicionS==1? 'C': ''  }}</td> --}}
    <td colspan="3" class="text-left custom-font">
        <span class="dx-descrip  custom-font">
            {{ strLimit($detalle? $detalle->Orden.'. '.$detalle->Descripcion: '', $descripLimit) }}
        </span>
    </td>
    {{-- <td>20</td> --}}
    {{-- <td>21</td> --}}
    <td class="custom-font ">{{ $detalle? $detalle->TipoP: '' }}</td>
    <td class="custom-font ">{{ $detalle? $detalle->TipoD: '' }}</td>
    <td class="custom-font ">{{ $detalle? $detalle->TipoR: '' }}</td>
    <td class="custom-font ">{{ $detalle? $detalle->Lab1: '' }}</td>
    <td class="custom-font ">{{ $detalle? $detalle->Lab2: '' }}</td>
    <td class="custom-font ">{{ $detalle? $detalle->Lab3: '' }}</td>
    <td class="dark custom-font" >{{ $detalle? $detalle->Codigo: '' }}</td>
</tr>
<tr>
    <?php $detalle = $_detalles->get(4); ?>
    <td class="nb">&nbsp;</td>
    {{-- <td colspan="2">{{ $Dia }}</td> --}}
    {{-- <td>03</td> --}}
    <td colspan="2" rowspan="2" class="custom-font ">{{ $_Gestante }}</td>
    {{-- <td>05</td> --}}
    {{-- <td colspan="2">{{ $_Etnia }}</td> --}}
    {{-- <td>07</td> --}}
    {{-- <td>{{ $_CentroPoblado }}</td> --}}
    {{-- <td>{{ $_Edad }}</td> --}}
    <td rowspan="2" class="custom-font ">{{ $_TipoEdad=='D'? 'D': '' }}</td>
    {{-- <td>{{ $_TipoSexo==2? 'F': '' }}</td> --}}
    <td colspan="2" rowspan="2" class="dark custom-font " >P_Pa</td>
    {{-- <td>13</td> --}}
    <td rowspan="2" class="custom-font ">{{ $_P_Pa  }}</td>
    <td rowspan="2" class="dark custom-font " >Hb</td>
    <td rowspan="2" class="custom-font ">{{ $_Hb }}</td>
    <td rowspan="2" class="custom-font ">{{ $_CondicionE==2? 'R': '' }}</td>
    <td rowspan="2" class="custom-font ">{{ $_CondicionS==2? 'R': '' }}</td>
    <td colspan="3" class="text-left custom-font">
        <span class="dx-descrip custom-font">
            {{ strLimit($detalle? $detalle->Orden.'. '.$detalle->Descripcion: '', $descripLimit) }}
        </span>
    </td>
    {{-- <td>20</td> --}}
    {{-- <td>21</td> --}}
    <td class="custom-font "> {{ $detalle? $detalle->TipoP: '' }}</td>
    <td class="custom-font ">{{ $detalle? $detalle->TipoD: '' }}</td>
    <td class="custom-font ">{{ $detalle? $detalle->TipoR: '' }}</td>
    <td class="custom-font ">{{ $detalle? $detalle->Lab1: '' }}</td>
    <td class="custom-font ">{{ $detalle? $detalle->Lab2: '' }}</td>
    <td class="custom-font ">{{ $detalle? $detalle->Lab3: '' }}</td>
    <td class="dark custom-font">{{ $detalle? $detalle->Codigo: '' }}</td>
</tr>

<tr>
    <?php $detalle = $_detalles->get(5); ?>
    <td class="nb">&nbsp;</td>
    {{-- <td colspan="2">{{ $Dia }}</td> --}}
    {{-- <td>03</td> --}}
    {{-- <td colspan="2">{{ $_Gestante }}</td> --}}
    {{-- <td>05</td> --}}
    {{-- <td colspan="2">{{ $_Etnia }}</td> --}}
    {{-- <td>07</td> --}}
    {{-- <td>{{ $_CentroPoblado }}</td> --}}
    {{-- <td>{{ $_Edad }}</td> --}}
    {{-- <td>{{ $_TipoEdad=='D'? 'D': '' }}</td> --}}
    {{-- <td>{{ $_TipoSexo==2? 'F': '' }}</td> --}}
    {{-- <td colspan="2">P_Pa</td> --}}
    {{-- <td>13</td> --}}
    {{-- <td>{{ $_P_Pa  }}</td> --}}
    {{-- <td>Hb</td> --}}
    {{-- <td>{{ $_Hb }}</td> --}}
    {{-- <td>{{ $_CondicionE==1? 'R': ''  }}</td> --}}
    {{-- <td>{{ $_CondicionS==1? 'R': ''  }}</td> --}}
    <td colspan="3" class="text-left custom-font">
        <span class="dx-descrip custom-font">
            {{ strLimit($detalle? $detalle->Orden.'. '.$detalle->Descripcion: '', $descripLimit) }}
        </span>
    </td>
    {{-- <td>20</td> --}}
    {{-- <td>21</td> --}}
    <td class="custom-font ">{{ $detalle? $detalle->TipoP: '' }}</td>
    <td class="custom-font ">{{ $detalle? $detalle->TipoD: '' }}</td>
    <td class="custom-font ">{{ $detalle? $detalle->TipoR: '' }}</td>
    <td class="custom-font ">{{ $detalle? $detalle->Lab1: '' }}</td>
    <td class="custom-font ">{{ $detalle? $detalle->Lab2: '' }}</td>
    <td class="custom-font ">{{ $detalle? $detalle->Lab3: '' }}</td>
    <td class="dark custom-font" >{{ $detalle? $detalle->Codigo: '' }}</td>
</tr>

<tr >
    <td colspan="28" class="nb"  ></td>
</tr>
