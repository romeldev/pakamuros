<template>
    <table width="100%" border="1">
        <thead>
            <tr class="text-center">
                <th colspan="6">EGRESOS</th>
            </tr>
            <tr class="text-center">
                <th style="width: 40%;" colspan="2"></th>
                <th class="form-celda">M</th>
                <th class="form-celda">T</th>
                <th class="form-celda">N</th>
                <th class="form-celda">TOTAL</th>
            </tr>
        </thead>
        <tbody>
            <tr class="text-center">
               <td colspan="2">DIURESIS</td>
               <td></td>
               <td></td>
               <td></td>
               <td></td>  
            </tr>
            <tr class="text-center">
               <td colspan="2">DEPOSICIÓN</td>
               <td></td>
               <td></td>
               <td></td>
               <td></td>  
            </tr>
            <tr class="text-center">
               <td colspan="2">VÓMITO</td>
               <td></td>
               <td></td>
               <td></td>
               <td></td>  
            </tr>
            <tr class="text-center">
               <td colspan="2">ASPIRACIÓN</td>
               <td></td>
               <td></td>
               <td></td>
               <td></td>  
            </tr>

            <tr>
               <td style="width: 8%;" rowspan="3" class="vertical-text text-center">DRENAJE</td>
               <td>A</td>
               <td></td>
               <td></td>
               <td></td> 
               <td></td> 
            </tr>

            <tr>
                <td>B</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>C</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
               <td style="font-size: 11px;" rowspan="2" class="vertical-text text-center">OTROS <br> EGRESOS</td>
               <td>A</td>
               <td></td>
               <td></td>
               <td></td> 
               <td></td> 
            </tr>

            <tr>
               <td>B</td>
               <td></td>
               <td></td>
               <td></td> 
               <td></td> 
            </tr>

            <tr>
               <td style="font-size: 11px;" rowspan="5" class="vertical-text text-center">PERDIDAS INSENSIBLES</td>
               <td>Basales</td>
               <td></td>
               <td></td>
               <td></td> 
               <td></td> 
            </tr>

            <tr>
               <td>Fiebre/Febrícula</td>
               <td></td>
               <td></td>
               <td></td> 
               <td></td> 
            </tr>

            <tr>
               <td>Taquipnea</td>
               <td></td>
               <td></td>
               <td></td> 
               <td></td> 
            </tr>

            <tr>
               <td>VM/Traqueotomía</td>
               <td></td>
               <td></td>
               <td></td> 
               <td></td> 
            </tr>

            <tr>
               <td>Sudoración/Diaforesis</td>
               <td></td>
               <td></td>
               <td></td> 
               <td></td> 
            </tr>

            <tr>
               <td colspan="2"><strong>TOTAL DE EGRESOS</strong></td>
               <td></td>
               <td></td>
               <td></td> 
               <td></td> 
            </tr>

            
        </tbody>
        
    </table>
</template>

<script>

export default {
    props: {
        IdAtencion: { type: Number },
        Atencion: { type: Object },
        readMode: { type: Boolean, default: false },
    },

}
</script>
<style>   
</style>
