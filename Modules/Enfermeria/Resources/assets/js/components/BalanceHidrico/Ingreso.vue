<template>
    <table width="100%" border="1">
        <thead>
            <tr class="text-center">
                <th colspan="7">INGRESOS</th>
            </tr>
            <tr class="text-center">
                <th style="width: 55%;" colspan="3"></th>
                <th v-for="(item, index) in turno" :key="index" class="form-celda">{{ item }}</th>
                <th class="form-celda">TOTAL</th>
            </tr>
        </thead>
        <tbody>
            <tr class="text-center">
               <td class="vertical-text" rowspan="3"> Vía Oral / <br> Enteral</td>
               <td colspan="2">DIETA</td>
               <td v-for="(item, index) in turno" :key="index">
                    <input
                        v-model="form.Dieta[index]"
                        type="number"
                        :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`Dieta.${index}`)
                        }"
                        :title="form.errors.get(`Dieta.${index}`) || '' "
                    >
               </td>
               <td></td>  
            </tr>
            <tr class="text-center">
               <td colspan="2">HIDRATACIÓN</td>
               <td v-for="(item, index) in turno" :key="index">
                    <input
                        v-model="form.Hidratacion[index]"
                        type="number"
                        :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`Hidratacion.${index}`)
                        }"
                        :title="form.errors.get(`Hidratacion.${index}`) || '' "
                    >
               </td>

               <td></td>  
            </tr>
            <tr class="text-center">
               <td colspan="2">TRATAMIENTO</td>
               <td v-for="(item, index) in turno" :key="index">
                    <input
                        v-model="form.TratamientoE[index]"
                        type="number"
                        :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`TratamientoE.${index}`)
                        }"
                        :title="form.errors.get(`TratamientoE.${index}`) || '' "
                    >
               </td>

               <td></td>  
            </tr>

            <tr>
               <td rowspan="10" class="vertical-text text-center">Vía Parenteral</td>
               <td rowspan="4" class="vertical-text text-center">Soluciones</td>
               <td>Cloruro de Sodio al 0.9%</td>
               <td v-for="(item, index) in turno" :key="index">
                    <input
                        v-model="form.NaCl[index]"
                        type="number"
                        :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`NaCl.${index}`)
                        }"
                        :title="form.errors.get(`Transfusiones.${index}`) || '' "
                    >
               </td>
               <td></td> 
            </tr>

            <tr>
                <td>Dextrosa</td>
                <td v-for="(item, index) in turno" :key="index">
                    <input
                        v-model="form.Dextrosa[index]"
                        type="number"
                        :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`Dextrosa.${index}`)
                        }"
                        :title="form.errors.get(`Dextrosa.${index}`) || '' "
                    >
                </td>
                <td></td>
            </tr>
            <tr>
                <td>
                    <input
                        v-model="form.SolucionA"
                        :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`Transfusiones`)
                        }"
                        :title="form.errors.get(`Transfusiones`) || '' "
                    >
                </td>
                <td>
                    <input
                        v-model="form.Transfusiones"
                        type="number"
                        :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`Transfusiones`)
                        }"
                        :title="form.errors.get(`Transfusiones`) || '' "
                    >
                </td>
                <td>
                    <input
                        v-model="form.Transfusiones"
                        type="number"
                        :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`Transfusiones`)
                        }"
                        :title="form.errors.get(`Transfusiones`) || '' "
                    >
                </td>
                <td>
                    <input
                        v-model="form.Transfusiones"
                        type="number"
                        :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`Transfusiones`)
                        }"
                        :title="form.errors.get(`Transfusiones`) || '' "
                    >
                </td>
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
                <td v-for="(item, index) in turno" :key="index">
                    <input
                        v-model="form.Pg[index]"
                        type="number"
                        :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`Pg.${index}`)
                        }"
                        :title="form.errors.get(`Pg.${index}`) || '' "
                    >
                </td>
                <td></td> 
            </tr>

            <tr>
                <td>Plasma Fresco Congelado</td>
                <td v-for="(item, index) in turno" :key="index">
                    <input
                        v-model="form.PfC[index]"
                        type="number"
                        :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`PfC.${index}`)
                        }"
                        :title="form.errors.get(`PfC.${index}`) || '' "
                    >
                </td>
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
                <td v-for="(item, index) in turno" :key="index">
                    <input
                        v-model="form.TratamientoP[index]"
                        type="number"
                        :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`TratamientoP.${index}`)
                        }"
                        :title="form.errors.get(`TratamientoP.${index}`) || '' "
                    > 
                </td>
                <td></td> 
            </tr>

            <tr class="text-center">
                <td colspan="2">NUTRICIÓN</td>
                <td v-for="(item, index) in turno" :key="index">
                    <input
                        v-model="form.Nutricion[index]"
                        type="number"
                        :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`Nutricion.${index}`)
                        }"
                        :title="form.errors.get(`Nutricion.${index}`) || '' "
                    > 
                </td>
                <td></td> 
            </tr>

            <tr class="text-center">
                <td colspan="3">AGUA DE OXIDACIÓN</td>
                <td v-for="(item, index) in turno" :key="index">
                    <input
                        v-model="form.AguaOx[index]"
                        type="number"
                        :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`AguaOx.${index}`)
                        }"
                        :title="form.errors.get(`AguaOx.${index}`) || '' "
                    >
                </td>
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
        /*IdAtencion: { type: Number },
        Atencion: { type: Object },
        readMode: { type: Boolean, default: false },*/
        Parametros: { type: Array, default: () => []}
    },
    data() {
        return {
            
            form:  new Form({
                Dieta: [],
                Hidratacion: [],
                TratamientoE: [],
                NaCl: [],
                Dextrosa: [],
                SolucionA: [], //libre
                SolucionB: [], //libre
                Pg: [],
                PfC: [],
                HemoA: [],
                HemoB: [],
                TratamientoP: [],
                Nutricion: [],
                AguaOx: [],
            }),

            Dieta: null,
            Hidratacion: null,
            TratamientoVOE: null,
            NaCl: null,
            Dextrosa: null,
            SOL01: null,
            SOL02: null,
            Pg: null,
            PfC: null,
            HEM01: null,
            HEM02: null,
            TratamientoVPA: null,
            Nutricion: null,
            AguaOx: null,
            
            turno: ['M','T','N']
        }
    },

    mounted(){
        console.log('parametros::'+this.Parametros);
    },

    created(){
        console.log('parametros2::'+this.Parametros);
    }

}
</script>
<style>   
</style>
