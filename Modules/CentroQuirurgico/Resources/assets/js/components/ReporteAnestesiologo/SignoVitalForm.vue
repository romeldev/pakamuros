<template>

    <div>
        <v-btn icon small @click="open()" title="Historial">
            <v-icon color="#000000" left>mdi-heart-pulse</v-icon>
            <!--v-icon left>mdi-history</v-icon-->
        </v-btn>
        <v-dialog v-model="dialog" max-width="40vw" max-height="40vh" persistent>
            <v-card>
                <v-card-title>
                    <v-icon left v-if="icon">{{ icon }}</v-icon>
                    {{ title }}
                    <v-spacer></v-spacer>
                    <v-btn icon @click="close()">
                        <v-icon>mdi-close</v-icon>
                    </v-btn>
                </v-card-title>

                <v-card-text class="pt-3 pa-0">
                    <v-tabs v-model="tab" background-color="#ebbb1c" dark class="pa-0">
                        <!-- Tab 1: Resumen -->
                        <v-tab>
                            <div class="d-flex align-center">
                                <span>Monitoreo</span>
                              
                            </div>
                        </v-tab>
                        <v-tab>
                            <div class="d-flex align-center">
                                <span>Medicamentos</span>
                            </div>
                        </v-tab>
                        <v-tab>
                            <div class="d-flex align-center">
                                <span>Balance</span>
                            </div>
                        </v-tab>
                        <!-- Tab 2: Atención -->
                        <v-tab>
                            <div class="d-flex align-center">
                                <span>Visor Gráfica</span>
                            </div>
                        </v-tab> 
                        <!-- Tab 3: ID, FECHA CREACIÓN, TIEMPO RESTANTE -->
                        <v-tab>
                            <div class="d-flex  ">
                                <!-- Uso de `dynamicTabTitle` sin paréntesis para que Vue lo trate como computed -->
                                <span v-html="dynamicTabContent" class="no-wrap align-left"></span>
                            </div>
                        </v-tab>
                    </v-tabs>

                    <!-- Contenido de las pestañas -->
                    <v-tabs-items v-model="tab">
                        <!-- Contenido Tab 1: Resumen -->
                        <<v-tab-item>
                            <v-card-text>
                                <v-row dense>
                                    <v-col cols="12 ">
                                        <Signos :form="form" formKey="Signos" />
                                        <div class="red--text text-caption ml-3" v-if="form.errors.has('Signos')"
                                            v-html="form.errors.get('Signos')"></div>
                                    </v-col>
                                </v-row>
                            </v-card-text>
                        </v-tab-item> 
                        <!-- <v-tab-item>
                            <v-card-text>
                                <v-row dense>
                                    <v-col cols="12">
                                        <Signos ref="Signos" :IdAtencion="IdAtencion" />
                                      
                                    </v-col>
                                </v-row>
                            </v-card-text>
                        </v-tab-item> -->
                        <!-- Contenido Tab 3: Atención -->

                        <v-tab-item>
                            <v-card-text>
                                <v-row dense>
                                    <v-col cols="12">
                                        <RecetaForm :form="form" formKey="RecetaForm" />
                                        <div class="red--text text-caption ml-3" v-if="form.errors.has('RecetaForm')"
                                            v-html="form.errors.get('RecetaForm')"></div>
                                    </v-col>
                                </v-row>
                            </v-card-text>
                        </v-tab-item>


                        <!-- Contenido Tab 3: Atención -->

                        <v-tab-item>
                            <v-card-text>
                                <v-container>
                                    <v-row dense>
                                        <v-col cols="12 ">
                                            <Balance :form="form" formKey="Balance" />
                                            <div class="red--text text-caption ml-3" v-if="form.errors.has('Balance')"
                                                v-html="form.errors.get('Balance')"></div>
                                        </v-col>
                                    </v-row>
                                </v-container>
                            </v-card-text>

                        </v-tab-item>


                        <!-- Contenido Tab 2: Atención -->
                        <v-tab-item>
                            <!-- Columna 2: Visor PDF -->
                            <v-col cols="12" md="12">
                                <v-sheet outlined class="pa-4" style="border-radius: 8px; background-color: #f9f9f9;">
                                    <div style="height: 76vh; border: 1px solid #ddd; position: relative;">
                                        <v-progress-circular v-if="isLoadingPdf" indeterminate color="primary" size="50"
                                            style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);"></v-progress-circular>
                                        <iframe v-if="pdfUrl" :src="`${pdfUrl}#toolbar=0&view=fitH`" width="100%"
                                            height="100%" style="border: none;" @load="isLoadingPdf = false"></iframe>
                                    </div>
                                </v-sheet>
                            </v-col>
                        </v-tab-item>
                    </v-tabs-items>
                </v-card-text>
            </v-card>
        </v-dialog>


    </div>
</template>

<script>

import { mapState, mapGetters } from 'vuex'
import Balance from '../BalanceHidrico/BalanceList.vue'
import SignoVital from '../SignoVital/SignoVitalList.vue'
import SignoVitalForm from '../SignoVital/SignoVitalForm.vue'
//import Balance from '../../../../../../Enfermeria/Resources/assets/js/components/BalanceHidrico/BalanceList.vue'
import RecetaForm from '../ReporteAnestesiologo/Recetas.vue'
import Signos from '../../views/atencion/signos.vue'
import balanceHi from  '../../views/atencion/balance-hidrico.vue'

//import Signos from '../../../../../../Enfermeria/Resources/assets/js/views/atencion/signos.vue'



export default {
    components: {
       
        RecetaForm,
        Balance,
        SignoVital,
        SignoVitalForm,
        Signos,
        balanceHi
        
   },
   
    data() {
        return {
            icon: 'mdi-heart-pulse',
            title: 'SIGNOS VITALES',
            dialog: false,
            saving: false,
            loading: false,
            apiResource: '/cqx/signos-vitales',
            estanciasX: [],
            pdfUrl: null,
            
            tabdos: 0,
            tabtres: 0,
            tab: 0, // Inicia en la primera pestaña
            isLoadingPdf: true,

            //  apiResource: '/enfermeria/signos-vitales',

            form: new Form({
                IdSignoVital: null,
                IdAtencion: null,
                Temp: null,
                Peso: null,
                Talla: null,
                Pulso: null,
                Sato2: null,
                Fc: null,
                Fr: null,
                PresionSistolica: null,
                PresionDiastolica: null,
                Fecha: null,
                IdEstancia: null,
                Pab: null,
            }),


            index: null,
            action: null,
            loadedData: false,

            ingreso: {},

            PESO: 1,    //no
            TALLA: 2,   //no
            PS: 4,
            PD: 5,
            TEMP: 6,
            FC: 7,
            FR: 8,
            PULSO: 9,
            SAT: 10,
        }
    },
    mounted() {
        this.mostrarGraficaSV()
        this.obtenerSignosVitales()

    },

    computed: {
        ...mapState({
            atencion: (state) => state.cqx.atencion.atencion,
            paciente: (state) => state.cqx.atencion.paciente,
            emerHosp: (state) => state.enfermeria.atencion.atencion.EmerHosp,
        }),
        ...mapGetters({
            estancia: 'cqx/atencion/GET_ESTANCIA_ACTUAL',
        }),


   
   
        // ...mapState({
        //     triajeValoresNormales: state => state.repo.maestras.triajeValoresNormales,

        //     atencion: (state) => state.cqx.atencion.data,
        //     paciente: (state) => state.cqx.atencion.data.Paciente || {},
        //     emerHosp: (state) => state.enfermeria.atencion.atencion.EmerHosp,
        // }),
        // _estancias() {
        //     if (this.emerHosp) {
        //         this.estanciasX = this.estanciasX || []; // Si es undefined, lo inicializa como un array vacío
        //         this.estanciasX.sort((a, b) => b.IdEstancia - a.IdEstancia || b.Secuencia - a.Secuencia);
        //     }
        //     return (this.estanciasX || []).filter(estancia => estancia.TieneSignos > 0);
        // },


        // edadDias() {
        //     let tipoEdad = this.ingreso.IdTipoEdad
        //     let edad = this.isNull(this.ingreso.Edad) ? 0 : parseInt(this.ingreso.Edad)
        //     if (isNaN(edad)) edad = 0

        //     if (!this.isNull(tipoEdad)) {
        //         if (tipoEdad == 1) { //anios
        //             return edad * 365
        //         }
        //         if (tipoEdad == 2) { //mes
        //             return edad * 30
        //         }
        //         if (tipoEdad == 3) { //dias
        //             return edad
        //         }
        //     }
        //     return 0
        // },

        // _valoresNormales() {
        //     const IdTipoSexo = parseInt(this.ingreso.IdTipoSexo)

        //     const EdadDias300Anios = 300 * 365;

        //     return this.triajeValoresNormales.filter(x => {
        //         const EdadFinalEnDia = x.EdadFinalEnDia != null ? x.EdadFinalEnDia : EdadDias300Anios

        //         const matchSexo = [IdTipoSexo, 0].includes(x.SexoPaciente)

        //         const matchEdad = x.EdadInicialEnDia <= this.edadDias && this.edadDias <= EdadFinalEnDia

        //         return matchSexo && matchEdad
        //     })
        // },

        // loadingForm() {
        //     return (this.loadingMeta || this.loading);
        // },
        // vnPS() { return this.getValorNormal(this.PS) },
        // vnPD() { return this.getValorNormal(this.PD) },
        // vnFR() { return this.getValorNormal(this.FR) },
        // vnFC() { return this.getValorNormal(this.FC) },
        // vnSAT() { return this.getValorNormal(this.SAT) },
        // vnPulso() { return this.getValorNormal(this.PULSO) },
        // vnTemp() { return this.getValorNormal(this.TEMP) },
    },

    methods: {
        mostrarGraficaSV(estancia) {
            let IdAtencion = estancia ? estancia.IdAtencion : this.atencion.IdAtencion
            const timestamp = new Date().getTime(); // Genera un valor único

            this.pdfUrl = `/cqx/grafica-sv?IdAtencion=${IdAtencion}&IdEstancia=${estancia?.IdEstancia ?? 0}&_=${timestamp}`

            // const path = `/cqx/grafica-sv?IdAtencion=${IdAtencion}&IdEstancia=${estancia?.IdEstancia ?? 0}`
            // window.open(path, '_blank')
        },
        // async obtenerSignosVitales() {
        //     // api get ruta backend
        //     this.loadingMeta = true;
        //     let IdAtencion = this.atencion.IdAtencion;
        //     let IdEstancia = 0; // Puedes personalizarlo si es otro valor
        //     const { data } = await this.form.get("/cqx/datos-signos", {
        //         params: {
        //             IdAtencion: IdAtencion,
        //             IdEstancia: IdEstancia
        //         }
        //     });

        //     console.log("datos", data)

        //     if (data.signos_vitales) {

        //         this.form.IdSignoVital = data.signos_vitales.IdSignoVital;
        //         this.form.IdAtencion = data.signos_vitales.IdAtencion;

        //         this.form.Peso = data.signos_vitales.Peso;
        //         this.form.Talla = data.signos_vitales.Talla;
        //         this.form.Pulso = data.signos_vitales.Pulso;
        //         this.form.Sato2 = data.signos_vitales.Sato2;
        //         this.form.Fc = data.signos_vitales.Fc;
        //         this.form.Fr = data.signos_vitales.Fr;
        //         this.form.Temp = data.signos_vitales.Temp;
        //         this.form.Pab = data.signos_vitales.Pab;
        //         this.form.PresionSistolica = data.signos_vitales.PresionSistolica;
        //         this.form.Fecha = this.$moment(data.signos_vitales.Fecha).format('YYYY-MM-DDTHH:mm');

        //     } 


        // },

        rangeStr(vn) {
            let range = this.rangeArr(vn)

            if (range.length > 0) {
                return '[' + range.join(' - ') + ' ]'
            }
            return ''
        },

        rangeArr(vn) {
            let range = []
            if (vn) {
                range = [
                    parseInt(vn.ValorNormalMinimo),
                    parseInt(vn.ValorNormalMaximo),
                ]
            }
            return range
        },

        getValorNormal(key) {
            let range = []
            let item = this._valoresNormales.find(x => x.IdTriajeVariable == key) || null
            return item
        },
        // async open({action='create', item=null, index=null, ingreso}){ 
        //     this.form.clear()
        //     this.form.reset()
        //     this.dialog = true
        //     this.action = action
        //     this.ingreso = ingreso
        //     if(action==='create'){
        //         this.form.IdAtencion = item.IdAtencion
        //         this.form.Peso = item.Peso
        //         this.form.Talla = item.Talla
        //         this.form.Sato2 = item.Sato2
        //         this.form.Fecha = this.$moment().format('YYYY-MM-DDTHH:mm')
        //     }else{
        //         const itemTmp = JSON.parse(JSON.stringify(item))
        //         itemTmp.Fecha = this.$moment(itemTmp.Fecha).format('YYYY-MM-DDTHH:mm')
        //         this.form.fill(itemTmp)
        //     }
        // },

        open(params = {}) {
            const { action = 'create', item = null, index = null, ingreso } = params //Falta colocar la variable ingreso
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            this.ingreso = ingreso
           // this.obtenerSignosVitales()
            if (action === 'create') {
                this.form.IdAtencion = item.IdAtencion
                this.form.Peso = item.Peso
                this.form.Talla = item.Talla
                this.form.Sato2 = item.Sato2
                this.form.Fecha = this.$moment().format('YYYY-MM-DDTHH:mm')
            } else {
                const itemTmp = JSON.parse(JSON.stringify(item))
                itemTmp.Fecha = this.$moment(itemTmp.Fecha).format('YYYY-MM-DDTHH:mm')
                this.form.fill(itemTmp)
            }
            
        },



        close() {
            this.form.clear()
            this.form.reset()
            this.action = null
            this.item = null
            this.index = null
            this.dialog = false
            this.ingreso = {}
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action == 'edit' ? 'PUT' : (this.action == 'delete' ? 'DELETE' : 'POST')
                const url = method == 'POST' ? `${this.apiResource}` : `${this.apiResource}/${this.form.IdSignoVital}`
                const { data } = await this.form.submit(method, url)
                // return
                if (this.action == 'create') {
                    console.log("hola1")
                    this.mostrarGraficaSV()
                    this.obtenerSignosVitales()

                    this.$toast('success', 'Signos Vitales Registrados!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.index })

                    this.$emit('submited', { item: data.data })

                    // this.close()
                } else if (this.action == 'edit') {
                    console.log("hola2")

                    this.$toast('success', 'Signos Vitales Actualizados!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.index })

                    this.$emit('submited', { item: data.data })

                    this.close()
                } else if (this.action == 'delete') {
                    this.$toast('info', 'Signos Vitales Eliminados!')
                    console.log("hola3")

                    this.$emit('submited', { action: this.action, item: this.form.data(), index: this.index })
                    this.$emit('submited', { item: data.data })

                    this.close()

                }


            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },
    }
}
</script>

<style></style>
