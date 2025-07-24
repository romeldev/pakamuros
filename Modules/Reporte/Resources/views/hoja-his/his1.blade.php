@php
    $DescripcionEstablecimiento = $params->firstWhere('Codigo', 'CODIGO')->ValorTexto.' '.$params->firstWhere('Codigo', 'NOMBRE')->ValorTexto;
    $ups = optional($servicio->Especialidad->UpsHis)->Codigo;
    $DescripcionServicio = "{$servicio->Codigo} = {$servicio->Nombre} ({$ups})";
@endphp

<tr>
    <td class="nb">{{-- 01 --}}</td>
    <td>2</td>
    <td class="dark">AÑO</td>
    <td>3</td>
    <td class="dark">MES</td>
    <td>4</td>
    <td colspan="5" class="dark">NOMBRE DEL ESTABLECIMIENTO DE SALUD (IPRESS)</td>
    {{-- <td>08</td> --}}
    {{-- <td>09</td> --}}
    {{-- <td>10</td> --}}
    {{-- <td>11</td> --}}
    <td>5</td>
    <td colspan="7" class="dark">UNIDAD PRODUCTORA DE SERVICIOS (UPSS)</td>
    {{-- <td>14</td> --}}
    {{-- <td>15</td> --}}
    {{-- <td>16</td> --}}
    {{-- <td>17</td> --}}
    {{-- <td>18</td> --}}
    {{-- <td>19</td> --}}
    <td>6</td>
    <td colspan="8" class="dark">NOMBRE DEL RESPONSABLE DE LA ATENCIÓN</td>
    {{-- <td>22</td> --}}
    {{-- <td>23</td> --}}
    {{-- <td>24</td> --}}
    {{-- <td>25</td> --}}
    {{-- <td>26</td> --}}
    {{-- <td>27</td> --}}
    {{-- <td>28</td> --}}
</tr>

<tr>
    <td class="nb">{{-- 01 --}}</td>
    <td colspan="2">{{ $fechaInicio->format('Y') }}</td>
    {{-- <td>03</td> --}}
    <td colspan="2">{{ $fechaInicio->format('m') }}</td>
    {{-- <td>05</td> --}}
    <td colspan="6">{{ $DescripcionEstablecimiento }}</td>
    {{-- <td>07</td> --}}
    {{-- <td>08</td> --}}
    {{-- <td>09</td> --}}
    {{-- <td>10</td> --}}
    {{-- <td>11</td> --}}
    <td colspan="8">{{ $DescripcionServicio }}</td>
    {{-- <td>13</td> --}}
    {{-- <td>14</td> --}}
    {{-- <td>15</td> --}}
    {{-- <td>16</td> --}}
    {{-- <td>17</td> --}}
    {{-- <td>18</td> --}}
    {{-- <td>19</td> --}}
    <td class="dark">DNI</td>
    <td>{{ $medico->Empleado->DNI }}</td>
    <td colspan="7">{{ $medico->Empleado->ApellidosNombres }}</td>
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