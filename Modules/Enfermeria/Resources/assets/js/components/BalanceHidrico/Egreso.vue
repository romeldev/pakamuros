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
        parametros: { type: Array, default: () => []}
    },

}
</script>
<style scoped>
    .vertical-text {
        writing-mode: vertical-rl;
        text-orientation: mixed;
        word-break: break-word;
        width: 25px;
        white-space: normal;
        transform: rotate(180deg);
    }
    .form-celda {
        width: 15%;
    }

    .input-cell {
        width: 100% !important;
        outline: 0 !important;
    }
    .input-cell:focus {
        border: solid;
        border-width: 1px !important;
        border-color: #2B81D6 !important
    }   
</style>
