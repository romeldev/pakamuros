<table width="100%" border="1">
    <thead>
        <tr class="text-center">
            <th colspan="7">INGRESOS</th>
        </tr>
        <tr class="text-center">
            <th style="width: 55%;" colspan="3"></th>
            @foreach ( $turno as $key => $turno )
                <th class="form-celda">{{ $turno}}</th>
            @endforeach
            <th class="form-celda">TOTAL</th>
        </tr>
    </thead>
    
    
</table>