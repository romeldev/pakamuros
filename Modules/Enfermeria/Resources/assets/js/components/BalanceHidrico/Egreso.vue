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
               <td rowspan="3" class="vertical-text text-center">DRENAJE</td>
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
               <td rowspan="2" class="vertical-text text-center">OTROS EGRESOS</td>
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
