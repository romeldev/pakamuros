<template>
    <table width="100%" border="1">
        <thead>
            <tr class="text-center">
                <th colspan="7">INGRESOS</th>
            </tr>
            <tr class="text-center">
                <th style="width: 55%;" colspan="3"></th>
                <th class="form-celda">M</th>
                <th class="form-celda">T</th>
                <th class="form-celda">N</th>
                <th class="form-celda">TOTAL</th>
            </tr>
        </thead>
        <tbody>
            <tr class="text-center">
               <td class="vertical-text" rowspan="3"> Vía Oral / <br> Enteral</td>
               <td colspan="2">DIETA</td>
               <td></td>
               <td></td>
               <td></td>
               <td></td>  
            </tr>
            <tr class="text-center">
               <td colspan="2">HDRATACIÓN</td>
               <td></td>
               <td></td>
               <td></td>
               <td></td>  
            </tr>
            <tr class="text-center">
               <td colspan="2">TRATAMIENTO</td>
               <td></td>
               <td></td>
               <td></td>
               <td></td>  
            </tr>

            <tr>
               <td rowspan="10" class="vertical-text text-center">Vía Parenteral</td>
               <td rowspan="4" class="vertical-text text-center">Soluciones</td>
               <td>Cloruro de Sodio al 0.9%</td>
               <td></td>
               <td></td>
               <td></td> 
               <td></td> 
            </tr>

            <tr>
                <td>Dextrosa</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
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
                <td rowspan="4" class="vertical-text">Hemoderivados</td>
                <td>Paquete Globular</td>
                <td></td>
                <td></td>
                <td></td> 
                <td></td> 
            </tr>

            <tr>
                <td>Plasma Fresco Congelado</td>
                <td></td>
                <td></td>
                <td></td> 
                <td></td> 
            </tr>

            <tr>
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

            <tr class="text-center">
                <td colspan="2">TRATAMIENTO</td>
                <td></td>
                <td></td>
                <td></td> 
                <td></td> 
            </tr>

            <tr class="text-center">
                <td colspan="2">NUTRICIÓN</td>
                <td></td>
                <td></td>
                <td></td> 
                <td></td> 
            </tr>

            <tr class="text-center">
                <td colspan="3">AGUA DE OXIDACIÓN</td>
                <td></td>
                <td></td>
                <td></td> 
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
