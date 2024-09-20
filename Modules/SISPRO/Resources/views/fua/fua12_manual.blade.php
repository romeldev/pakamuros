@php
    $items = [];
    $items = $catalogoManual->procedimientos;
@endphp
<style>
   tr.custom-row {
    padding: 1.5px 4px !important; /* ajusta este valor según tus necesidades */
    vertical-align: baseline !important;
     line-height: 0.9 !important; 
    }
    td.custom-cell {
        padding: 1.5px 4px !important; /* ajusta este valor según tus necesidades */
    vertical-align: baseline !important;
     line-height: 0.7 !important; 
    }
    


</style>

<!-- <table class="table-manual"> -->
<table class="table-manual" >
    <tr >
        <td colspan="1" width="5%"></td>
        <td colspan="1" width="30%"></td>
        <td colspan="1" width="5%"></td>
        <td colspan="1" width="5%"></td>
        <td colspan="1" width="5%"></td>
        <td colspan="1" width="5%"></td>
        <td colspan="1" width="5%"></td>
        <td colspan="1" width="30%"></td>
        <td colspan="1" width="2%"></td>
        <td colspan="1" width="3%"></td>
        <td colspan="1" width="2%"></td>
        <td colspan="1" width="2%"></td>
    </tr>
    <tr class="custom-row">
        <td colspan="12" class="bbrl bt bold dark" style='font-weight: bold !important; '>
            PROCEDIMIENTOS/ DIAGNÓSTICOS POR IMÁGENES / LABORATORIO
        </td>
    </tr>
    <tr class ="custom-cell">
        <td colspan="1" class="bbrl bold dark" style='font-weight: bold !important;    ' >CÓDIGO</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;   '>NOMBRE</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;   '>IND</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;  '>EJE</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;   '>DX</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;  '>RES</td>

        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;  '>CÓDIGO</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;   '>NOMBRE</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;   '>IND</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;   '>EJE</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;   '>DX</td>
        <td colspan="1" class="bbr bold dark" style='font-weight: bold !important;   '>RES</td>
    </tr>

    @for ($i = 0; $i < count($items); $i+=2)
        @php
            $item1 = $items[$i]?? null;
            $codigo1 = $item1? $item1['codigo']: null;
            $producto1 = $item1? $item1['nombre']: null;

            $item2 = $items[$i+1]?? null;
            $codigo2 = $item2? $item2['codigo']: null;
            $producto2 = $item2? $item2['nombre']: null;
        @endphp
        <tr  class=' custom-row'>
            <td colspan="1" class="bbrl" style=' font-size: 6.3pt; font-weight: bold !important; '>{{ $codigo1 }}</td>
            <td colspan="1" class="bbr text-left">
                <div class="celda" style=' font-size: 6.3pt;  font-weight: bold !important;'>
                    {{ $producto1 }}</td>
                </div>
            <td colspan="1" class="bbr"></td>
            <td colspan="1" class="bbr"></td>
            <td colspan="1" class="bbr"></td>
            <td colspan="1" class="bbr"></td>

            <td colspan="1" class="bbr" style=' font-size: 6.3pt;  font-weight: bold !important;'>{{ $codigo2 }}</td>
            <td colspan="1" class="bbr text-left celda">
                <div class="celda" style=' font-size: 6.3pt; font-weight: bold !important; '>
                    {{ $producto2 }}
                </div>
            </td>
            <td colspan="1" class="bbr"></td>
            <td colspan="1" class="bbr"></td>
            <td colspan="1" class="bbr"></td>
            <td colspan="1" class="bbr"></td>
        </tr>
    @endfor
</table>