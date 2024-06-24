@php
    $turnos = ['M','T','N'];
@endphp
<table style="font-size: 10px">
    <thead>
        <tr>
            <td class="nb"></td>
            <td class="nb" width="8px"></td>
            <td class="nb" width="15px"></td>
            <td class="nb" width="60px"></td>
            <td class="nb" width="60px"></td>
            <td class="nb" width="60px"></td>
            <td class="nb" width="60px"></td>
        </tr>
        <tr class="text-center">
            <td colspan="7">INGRESOS</td>
        </tr>
        <tr class="text-center">
            <td colspan="3"></td>
            @foreach ( $turnos as $turno )
                <th >{{ $turno}}</th>
            @endforeach
            <td >TOTAL</td>
        </tr>
    </thead>
    <tbody>
        <tr class="text-center">
            <td class="vertical-text" rowspan="3"> Vía Oral / Enteral</td>
            <td colspan="2">DIETA</td>
            @foreach ( $turnos as $turno )
                <td></td>
            @endforeach
            <td></td>  
        </tr>
        <tr class="text-center">
            <td colspan="2">HIDRATACIÓN</td>
            @foreach ( $turnos as $turno )
                <td></td>
            @endforeach
            <td></td>  
        </tr>
        <tr class="text-center">
            <td colspan="2">TRATAMIENTO</td>
            @foreach ( $turnos as $turno )
                <td></td>
            @endforeach
            <td></td>  
        </tr>

        <tr>
            <td rowspan="10" class="vertical-text text-center">Vía <br>Paren<br>teral</td>
            <td rowspan="4" class="vertical-text text-center">Solu<br>ciones</td>
            <td>Cloruro de Sodio al 0.9%</td>
            @foreach ( $turnos as $turno )
                <td></td>
            @endforeach
            <td class="text-center"></td> 
        </tr>

        <tr>
            <td>Dextrosa</td>
            @foreach ( $turnos as $turno )
                <td></td>
            @endforeach
            <td class="text-center"></td>
        </tr>
        <tr>
            <td>
                &nbsp;
            </td>
            @foreach ( $turnos as $turno )
                <td></td>
            @endforeach
            <td class="text-center"></td>
        </tr>
        <tr>
            <td>
                &nbsp;
            </td>
            @foreach ( $turnos as $turno )
                <td></td>
            @endforeach
            <td class="text-center"></td>
        </tr>

        <!--tr>
            <td>
            </td>
            <td v-for="(item, index) in turno" class="text-center">
            </td>
            <td></td>
        </tr-->

        <tr>
            <td rowspan="4" class="vertical-text">Hemode<br>rivados</td>
            <td>Paquete Globular</td>
            @foreach ( $turnos as $turno )
                <td></td>
            @endforeach
            <td class="text-center"></td> 
        </tr>

        <tr>
            <td>Plasma Fresco Congelado</td>
            @foreach ( $turnos as $turno )
                <td></td>
            @endforeach
            <td class="text-center"></td> 
        </tr>

        <tr>
            <td>
                &nbsp;
            </td>
            @foreach ( $turnos as $turno )
                <td></td>
            @endforeach
            <td class="text-center"></td> 
        </tr>

        <tr>
            <td>
                &nbsp;
            </td>
            @foreach ( $turnos as $turno )
                <td></td>
            @endforeach
            <td class="text-center"></td> 
        </tr>

        <!--tr>
            <td>
            </td>
            <td v-for="(item, index) in turno"  class="text-center">
            </td>
            <td></td> 
        </tr-->

        <tr class="text-center">
            <td colspan="2">TRATAMIENTO</td>
            @foreach ( $turnos as $turno )
                <td></td>
            @endforeach
            <td></td> 
        </tr>

        <tr class="text-center">
            <td colspan="2">NUTRICIÓN</td>
            @foreach ( $turnos as $turno )
                <td></td>
            @endforeach
            <td></td> 
        </tr>

        <tr class="text-center">
            <td colspan="3">AGUA DE OXIDACIÓN</td>
            @foreach ( $turnos as $turno )
                <td></td>
            @endforeach
            <td></td> 
        </tr>
        <tr class="text-center">
            <td colspan="3"><strong>TOTAL DE INGRESOS</strong></td>
            <td></td>
            <td></td>
            <td></td> 
            <td></td> 
        </tr>
    </tbody>
    
</table>