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
            <td colspan="7">EGRESOS</td>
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
            <td colspan="2">DIURESIS</td>
            @foreach ( $turnos as $turno )
                <td>{{ $turno}}</td>
            @endforeach
            <td></td>  
        </tr>
        <tr class="text-center">
            <td colspan="2">DEPOSICIÓN</td>
            @foreach ( $turnos as $turno )
                <td>{{ $turno}}</td>
            @endforeach
            <td></td>  
        </tr>
        <tr class="text-center">
            <td colspan="2">VÓMITO</td>
            @foreach ( $turnos as $turno )
                <td>{{ $turno}}</td>
            @endforeach
            <td></td>  
        </tr>
        <tr class="text-center">
            <td colspan="2">ASPIRACIÓN</td>
            @foreach ( $turnos as $turno )
                <td>{{ $turno}}</td>
            @endforeach
            <td></td>  
        </tr>

        <tr>
            <td style="width: 8%;" rowspan="3" class="vertical-text text-center">DRENAJE</td>
            <td>xx
            </td>
            @foreach ( $turnos as $turno )
                <td>{{ $turno}}</td>
            @endforeach
            <td class="text-center"></td> 
        </tr>

        <tr>
            <td>
                xx
            </td>
            @foreach ( $turnos as $turno )
                <td>{{ $turno}}</td>
            @endforeach
            <td class="text-center"></td>
        </tr>

        <tr>
            <td>
                x
            </td>
            @foreach ( $turnos as $turno )
                <td>{{ $turno}}</td>
            @endforeach
            <td class="text-center"></td>
        </tr>

        <!--tr>
            <td>
               x
            </td>
            <td class="text-center">
            </td>
            <td class="text-center"></td>
        </tr-->

        <tr>
            <td style="font-size: 11px;" rowspan="2" class="vertical-text text-center">OTROS <br> EGRESOS</td>
            <td>
                x
            </td>
            @foreach ( $turnos as $turno )
                <td>{{ $turno}}</td>
            @endforeach
            <td class="text-center"></td> 
        </tr>

        <tr>
            <td>
                x
            </td>
            @foreach ( $turnos as $turno )
                <td>{{ $turno}}</td>
            @endforeach  
            <td class="text-center"></td> 
        </tr>

        <!--tr>
            <td>
                x
            </td>
            <td class="text-center">
            </td>  
            <td class="text-center"></td> 
        </tr-->

        <tr>
            <td style="font-size: 11px;" rowspan="5" class="vertical-text text-center">PERDIDAS INSENSIBLES</td>
            <td>Basales</td>
            @foreach ( $turnos as $turno )
                <td>{{ $turno}}</td>
            @endforeach 
            <td class="text-center"></td> 
        </tr>

        <tr>
            <td>Fiebre/Febrícula</td>
            @foreach ( $turnos as $turno )
                <td>{{ $turno}}</td>
            @endforeach
            <td class="text-center"></td> 
        </tr>

        <tr>
            <td>Taquipnea</td>
            @foreach ( $turnos as $turno )
                <td>{{ $turno}}</td>
            @endforeach
            <td class="text-center"></td> 
        </tr>

        <tr>
            <td>VM/Traqueotomía</td>
            @foreach ( $turnos as $turno )
                <td>{{ $turno}}</td>
            @endforeach 
            <td class="text-center"></td> 
        </tr>

        <tr>
            <td>Sudoración/Diaforesis</td>
            @foreach ( $turnos as $turno )
                <td>{{ $turno}}</td>
            @endforeach
            <td class="text-center"></td> 
        </tr>

        <tr class="text-center">
            <td colspan="2"><strong>TOTAL DE EGRESOS</strong></td>
            <td></td>
            <td></td>
            <td></td> 
            <td></td> 
        </tr>

        
    </tbody>
    
</table>