<template>
    <div>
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
                    <div class="d-inline-flex align-center">
                        <v-edit-dialog
                            :return-value.sync="form.DIET[index]"
                            @save="saveValor(form.DIET[index], item, 1)"
                        >
                            <span class="fixed-width-span">{{ form.DIET[index] }}</span>
                            <template v-slot:input>
                                <v-text-field
                                v-model="form.DIET[index]"
                                    single-line
                                    counter
                                    type="Number"
                                ></v-text-field>
                            </template>
                        </v-edit-dialog>
                        <v-btn icon small @click="getHistorial(1,item)">
                            <v-icon small>mdi-eye</v-icon>
                        </v-btn>
                    </div>
                </td>
                <td></td>  
                </tr>
                <tr class="text-center">
                <td colspan="2">HIDRATACIÓN</td>
                <td v-for="(item, index) in turno" :key="index">
                        <v-edit-dialog>
                            <span class="fixed-width-span"></span>
                            <template v-slot:input>
                                <v-text-field
                                v-model="form.HIDR[index]"
                                    single-line
                                    counter
                                ></v-text-field>
                            </template>
                        </v-edit-dialog>
                </td>

                <td></td>  
                </tr>
                <tr class="text-center">
                <td colspan="2">TRATAMIENTO</td>
                <td v-for="(item, index) in turno" :key="index">
                        <v-edit-dialog>
                            <span class="fixed-width-span"></span>
                            <template v-slot:input>
                                <v-text-field
                                v-model="form.TRATVOE[index]"
                                    single-line
                                    counter
                                ></v-text-field>
                            </template>
                        </v-edit-dialog>
                </td>

                <td></td>  
                </tr>

                <tr>
                <td rowspan="10" class="vertical-text text-center">Vía Parenteral</td>
                <td rowspan="4" class="vertical-text text-center">Soluciones</td>
                <td>Cloruro de Sodio al 0.9%</td>
                <td v-for="(item, index) in turno" :key="index">
                        <v-edit-dialog>
                            <span class="fixed-width-span"></span>
                            <template v-slot:input>
                                <v-text-field
                                    v-model="form.NACL[index]"
                                    single-line
                                    counter
                                ></v-text-field>
                            </template>
                        </v-edit-dialog>
                </td>
                <td></td> 
                </tr>

                <tr>
                    <td>Dextrosa</td>
                    <td v-for="(item, index) in turno" :key="index">
                        <v-edit-dialog>
                            <span class="fixed-width-span"></span>
                            <template v-slot:input>
                                <v-text-field
                                    v-model="form.DEXT[index]"
                                    single-line
                                    counter
                                ></v-text-field>
                            </template>
                        </v-edit-dialog>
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
                        <v-edit-dialog>
                            <span class="fixed-width-span"></span>
                            <template v-slot:input>
                                <v-text-field
                                    v-model="form.SOL01[index]"
                                    single-line
                                    counter
                                ></v-text-field>
                            </template>
                        </v-edit-dialog>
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
                        <v-edit-dialog>
                            <span class="fixed-width-span"></span>
                            <template v-slot:input>
                                <v-text-field
                                    v-model="form.SOL02[index]"
                                    single-line
                                    counter
                                ></v-text-field>
                            </template>
                        </v-edit-dialog>
                    </td>
                    <td></td>
                </tr>

                <tr>
                    <td rowspan="4" class="vertical-text">Hemoderivados</td>
                    <td>Paquete Globular</td>
                    <td v-for="(item, index) in turno" :key="index">
                        <v-edit-dialog>
                            <span class="fixed-width-span"></span>
                            <template v-slot:input>
                                <v-text-field
                                    v-model="form.PG[index]"
                                    single-line
                                    counter
                                ></v-text-field>
                            </template>
                        </v-edit-dialog>
                    </td>
                    <td></td> 
                </tr>

                <tr>
                    <td>Plasma Fresco Congelado</td>
                    <td v-for="(item, index) in turno" :key="index">
                        <v-edit-dialog>
                            <span class="fixed-width-span"></span>
                            <template v-slot:input>
                                <v-text-field
                                    v-model="form.PFC[index]"
                                    single-line
                                    counter
                                ></v-text-field>
                            </template>
                        </v-edit-dialog>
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
                        <v-edit-dialog>
                            <span class="fixed-width-span"></span>
                            <template v-slot:input>
                                <v-text-field
                                    v-model="form.HEM01[index]"
                                    single-line
                                    counter
                                ></v-text-field>
                            </template>
                        </v-edit-dialog>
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
                        <v-edit-dialog>
                            <span class="fixed-width-span"></span>
                            <template v-slot:input>
                                <v-text-field
                                    v-model="form.HEM02[index]"
                                    single-line
                                    counter
                                ></v-text-field>
                            </template>
                        </v-edit-dialog>
                    </td>
                    <td></td> 
                </tr>

                <tr class="text-center">
                    <td colspan="2">TRATAMIENTO</td>
                    <td v-for="(item, index) in turno" :key="index">
                        <v-edit-dialog 
                            @open="openValor(props.item)"
                            @save="saveValor"
                        >
                            <span class="fixed-width-span"></span>
                            <template v-slot:input>
                                <v-text-field
                                    v-model="form.TRATVPA[index]"
                                    single-line
                                    counter
                                ></v-text-field>
                            </template>
                        </v-edit-dialog>
                    </td>
                    <td></td> 
                </tr>

                <tr class="text-center">
                    <td colspan="2">NUTRICIÓN</td>
                    <td v-for="(item, index) in turno" :key="index">
                        <v-edit-dialog>
                            <span class="fixed-width-span"></span>
                            <template v-slot:input>
                                <v-text-field
                                    v-model="form.NUTR[index]"
                                    single-line
                                    counter
                                ></v-text-field>
                            </template>
                        </v-edit-dialog>
                    </td>
                    <td></td> 
                </tr>

                <tr class="text-center">
                    <td colspan="3">AGUA DE OXIDACIÓN</td>
                    <td v-for="(item, index) in turno" :key="index">
                        <v-edit-dialog>
                            <span class="fixed-width-span"></span>
                            <template v-slot:input>
                                <v-text-field
                                    v-model="form.H2OX[index]"
                                    single-line
                                    counter
                                ></v-text-field>
                            </template>
                        </v-edit-dialog>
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
        <Historial ref="historial" :historial="historial" />
    </div>
</template>

<script>
import Historial from '../BalanceHidrico/Historial.vue'
export default {
    props: {
        parametros: { type: Array, default: () => []},
        IdAtencion: { type: Number },
        IdBalanceHidrico: {type: Number},
        detalle: { type: Array, default: () => []},
    },
    components: {
        Historial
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
            tempValor: '',
            originalValor: null,  
            menu: false,
            historial: [],
        }
    },

    mounted(){
        //console.log(this.parametros.find(obj => obj.Codigo == 'Dieta').Editable)
        //console.log('detalle::'+JSON.stringify(this.detalle));
        this.poblarDatos(this.detalle);
    },

    methods: {
        async saveValor(valor,index,IdParametro){
            try {
                this.saving = true
                const { data } = await axios.post("/enfermeria/balance-hidrico", {
                    IdAtencion: this.IdAtencion,
                    Valor : valor,
                    Turno: index,
                    IdParametro: IdParametro,
                    IdBalanceHidrico: this.IdBalanceHidrico
                });
                this.poblarDatos(data.data)
                this.$toast('success', 'Valor registrado')
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrio un error al guardar los datos')
            } finally {
                this.saving = false
            }
        },

        cancel() {
        },

        poblarDatos(data) {
            data.forEach(item => {
                // Verificar si el código ya existe en el formulario, de lo contrario inicializarlo
               /*if (!this.form[item.Codigo]) {
                this.$set(this.form, item.Codigo, {});
                }*/
                this.$set(this.form[item.Codigo], item.Turno, parseFloat(item.Total));
            });

        },
        async getHistorial(IdParametro,Turno){
            try {
                this.$refs.historial.dialog = true
                this.$refs.historial.loading = true
                this.historial = []
                const params = {
                    IdParametro: IdParametro,
                    IdBalanceHidrico: this.IdBalanceHidrico,
                    Turno: Turno
                }
                const {data} = await axios.get("/enfermeria/balance-hidrico/historial",{params})
                this.historial = data.data
                
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrio un error al obtener historial')
            }
            finally{
                this.$refs.historial.loading = false
            }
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
