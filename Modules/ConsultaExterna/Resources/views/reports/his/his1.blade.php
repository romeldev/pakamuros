@php
    $DescripcionEstablecimiento = $params->firstWhere('Codigo', 'CODIGO')->ValorTexto.' '.$params->firstWhere('Codigo', 'NOMBRE')->ValorTexto;

    $DescripcionServicio = "{$servicio->Codigo} = {$servicio->Nombre} ({$servicio->codigoServicioHIS})";
@endphp
<style scoped>
    .custom-font {
    font-size: 20px; /* Ajusta el tamaño de la fuente como desees */
    white-space: nowrap; /* Evita que el texto se ajuste a la línea siguiente */
    overflow: hidden; /* Oculta el texto que se desborda del contenedor */
    text-overflow: ellipsis; /* Agrega puntos suspensivos si el texto se desborda */
    }
  </style>
<tr>
    <td class="nb">{{-- 01 --}}</td>
    <td style='font-size: 10px'>2</td>
    <td class="dark" style='font-size: 8px'>AÑO</td>
    <td style='font-size: 10px'>3</td>
    <td class="dark" style='font-size: 8px'>MES</td>
    <td style='font-size: 10px'>4</td>
    <td colspan="5" class="dark " style='font-size: 8px'>NOMBRE DEL ESTABLECIMIENTO DE SALUDd (IPRESS)</td>
    {{-- <td>08</td> --}}
    {{-- <td>09</td> --}}
    {{-- <td>10</td> --}}
    {{-- <td>11</td> --}}
    <td style='font-size: 10px'>5</td>
    <td colspan="7" class="dark  " style='font-size: 8px'>UNIDAD PRODUCTORA DE SERVICIOS (UPSS)</td>
    {{-- <td>14</td> --}}
    {{-- <td>15</td> --}}
    {{-- <td>16</td> --}}
    {{-- <td>17</td> --}}
    {{-- <td>18</td> --}}
    {{-- <td>19</td> --}}
    <td style='font-size: 10px'>6</td>
    <td colspan="8" class="dark " style='font-size: 8px'>NOMBRE DEL RESPONSABLE DE LA ATENCIÓN</td>
    {{-- <td>22</td> --}}
    {{-- <td>23</td> --}}
    {{-- <td>24</td> --}}
    {{-- <td>25</td> --}}
    {{-- <td>26</td> --}}
    {{-- <td>27</td> --}}
    {{-- <td>28</td> --}}
</tr>

<tr>
    <td class="nb " >{{-- 01 --}}</td>
    <td colspan="2" style='font-size: 10px'>{{ $fechaInicio->format('Y') }}</td>
    {{-- <td>03</td> --}}
    <td colspan="2" style='font-size: 10px' >{{ $fechaInicio->format('m') }}</td>
    {{-- <td>05</td> --}}
    <td colspan="6" style='font-size: 10px' >{{ $DescripcionEstablecimiento }}</td>
    {{-- <td>07</td> --}}
    {{-- <td>08</td> --}}
    {{-- <td>09</td> --}}
    {{-- <td>10</td> --}}
    {{-- <td>11</td> --}}
    <td colspan="8"  style='font-size: 10px'>{{ $DescripcionServicio }}</td>
    {{-- <td>13</td> --}}
    {{-- <td>14</td> --}}
    {{-- <td>15</td> --}}
    {{-- <td>16</td> --}}
    {{-- <td>17</td> --}}
    {{-- <td>18</td> --}}
    {{-- <td>19</td> --}}
    <td class="dark " style='font-size: 8px' >DNI</td>
    <td  style='font-size: 10px'>{{ $medico->Empleado->DNI }}</td>
    <td colspan="7" style='font-size: 10px' >{{ $medico->Empleado->ApellidosNombres }}</td>
    {{-- <td>23</td> --}}
    {{-- <td>24</td> --}}
    {{-- <td>25</td> --}}
    {{-- <td>26</td> --}}
    {{-- <td>27</td> --}}
    {{-- <td>28</td> --}}
</tr>

<tr>
    <td colspan="28" class="nb"></td>
</tr>