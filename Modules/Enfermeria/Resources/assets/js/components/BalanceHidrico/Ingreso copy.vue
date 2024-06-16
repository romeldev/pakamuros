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
                <!--template v-slot:[`item`]="props"-->
                    <v-edit-dialog
                    >
                        <span class="fixed-width-span"></span>
                        <template v-slot:input>
                            <v-text-field
                               v-model="form.DIET[index]"
                                single-line
                                counter
                            ></v-text-field>
                        </template>
                    </v-edit-dialog>
                <!--/template-->
                    <!--input
                        v-model="form.DIET[index]"
                        @keyup.enter="saveRegistro($event,index)"
                        type="number"
                        :class="{
                            'input-cell': true,
                        }"
                    -->
               </td>
               <td></td>  
            </tr>
            <tr class="text-center">
               <td colspan="2">HIDRATACIÓN</td>
               <td v-for="(item, index) in turno" :key="index">
                    <input
                        v-model="form.HIDR[index]"
                        type="number"
                        :class="{
                            'input-cell': true,
                        }"
                    >
               </td>

               <td></td>  
            </tr>
            <tr class="text-center">
               <td colspan="2">TRATAMIENTO</td>
               <td v-for="(item, index) in turno" :key="index">
                    <input
                        v-model="form.TRATVOE[index]"
                        type="number"
                        :class="{
                            'input-cell': true,
                        }"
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
                        v-model="form.NACL[index]"
                        type="number"
                        :class="{
                            'input-cell': true,
                        }"
                    >
               </td>
               <td></td> 
            </tr>

            <tr>
                <td>Dextrosa</td>
                <td v-for="(item, index) in turno" :key="index">
                    <input
                        v-model="form.DEXT[index]"
                        type="number"
                        :class="{
                            'input-cell': true,
                        }"
                    >
                </td>
                <td></td>
            </tr>
            <tr>
                <td>
                    <input
                        v-model="form.SOLA"
                        :class="{
                            'input-cell': true,
                        }"
                    >
                </td>
                <td v-for="(item, index) in turno" :key="index">
                    <input
                        v-model="form.SOL01[index]"
                        type="number"
                        :class="{
                            'input-cell': true,
                        }"
                    >
                </td>
                <td></td>
            </tr>
            <tr>
                <td>
                    <input
                        v-model="form.SOLB"
                        :class="{
                            'input-cell': true,
                        }"
                    >
                </td>
                <td v-for="(item, index) in turno" :key="index">
                    <input
                        v-model="form.SOL02[index]"
                        type="number"
                        :class="{
                            'input-cell': true,
                        }"
                    >
                </td>
                <td></td>
            </tr>

            <tr>
                <td rowspan="4" class="vertical-text">Hemoderivados</td>
                <td>Paquete Globular</td>
                <td v-for="(item, index) in turno" :key="index">
                    <input
                        v-model="form.PG[index]"
                        type="number"
                        :class="{
                            'input-cell': true,
                        }"
                    >
                </td>
                <td></td> 
            </tr>

            <tr>
                <td>Plasma Fresco Congelado</td>
                <td v-for="(item, index) in turno" :key="index">
                    <input
                        v-model="form.PFC[index]"
                        type="number"
                        :class="{
                            'input-cell': true,
                        }"
                    >
                </td>
                <td></td> 
            </tr>

            <tr>
                <td>
                    <input
                        v-model="form.HEMA"
                        :class="{
                            'input-cell': true,
                        }"
                    >
                </td>
                <td v-for="(item, index) in turno" :key="index">
                    <input
                        v-model="form.HEM01[index]"
                        type="number"
                        :class="{
                            'input-cell': true,
                        }"
                    >
                </td>
                <td></td> 
            </tr>

            <tr>
                <td>
                    <input
                        v-model="form.HEMB"
                        :class="{
                            'input-cell': true,
                        }"
                    >
                </td>
                <td v-for="(item, index) in turno" :key="index">
                    <input
                        v-model="form.HEM02[index]"
                        type="number"
                        :class="{
                            'input-cell': true,
                        }"
                    >
                </td>
                <td></td> 
            </tr>

            <tr class="text-center">
                <td colspan="2">TRATAMIENTO</td>
                <td v-for="(item, index) in turno" :key="index">
                    <input
                        v-model="form.TRATVPA[index]"
                        type="number"
                        :class="{
                            'input-cell': true,
                        }"
                    > 
                </td>
                <td></td> 
            </tr>

            <tr class="text-center">
                <td colspan="2">NUTRICIÓN</td>
                <td v-for="(item, index) in turno" :key="index">
                    <input
                        v-model="form.NUTR[index]"
                        type="number"
                        :class="{
                            'input-cell': true,
                        }"
                    > 
                </td>
                <td></td> 
            </tr>

            <tr class="text-center">
                <td colspan="3">AGUA DE OXIDACIÓN</td>
                <td v-for="(item, index) in turno" :key="index">
                    <input
                        v-model="form.H2OX[index]"
                        type="number"
                        :class="{
                            'input-cell': true,
                        }"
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
        parametros: { type: Array, default: () => []},
    },
    data() {
        return {
            
            form:  new Form({
                DIET: [],
                HIDR: [],
                TRATVOE: [],
                NACL: [],
                DEXT: [],
                SOL01: [],
                SOL02: [],
                PG: [],
                PFC: [],
                HEM01: [],
                HEM02: [],
                TRATVPA: [],
                NUTR: [],
                H2OX: [],

            }),
            
            turno: ['M','T','N'],

        }
    },

    mounted(){
        //console.log('parametros::'+JSON.stringify(this.parametros));
        //console.log(this.parametros.find(obj => obj.Codigo == 'Dieta').Editable)
        //console.log(jsonData);
    },

    methods: {
        saveRegistro(event,index){
            
        }
    }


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

    /*.v-small-dialog__menu-content {
        min-width: 66px !important;
        max-width: 120px !important;

    }*/
</style>
