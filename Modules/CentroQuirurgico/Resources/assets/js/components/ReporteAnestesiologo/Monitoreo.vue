<template>

    <div>
        <v-btn icon small @click="open()" title="Monitoreo">
            <v-icon color="#000000" left>mdi-monitor-dashboard</v-icon>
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
                    <v-tabs v-model="tab" background-color="#f0e47a" class="pa-0">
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
                        <v-tab>
                            <v-col cols="12" md="12">
                                <div v-if="!pdfUrl" class="d-flex justify-center">
                                    <v-btn @click="mostrarGraficaSV()"
                                        :style="{ backgroundColor: '#f0e47a', color: '#333' }" elevation="2"
                                        class="px-4">
                                        <v-icon left dark>mdi-chart-line</v-icon>
                                        Ver gráfica
                                    </v-btn>
                                </div>
                            </v-col>
                        </v-tab>

                        <!-- <v-tab @click.prevent="mostrarGraficaSV()" class="d-flex align-center" style="cursor: pointer;">
                            <v-icon left>mdi-chart-line</v-icon>
                            <span>Gráfica </span>
                        </v-tab> -->
                    </v-tabs>

                    <!-- Contenido de las pestañas -->
                    <v-tabs-items v-model="tab">
                        <!-- Contenido Tab 1: Resumen -->
                        <v-tab-item>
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

                        <!-- Contenido Tab 3: Atención -->

                        <!-- <v-tab-item>
                            <v-card-text>
                                <v-row dense>
                                    <v-col cols="12">
                                        <RecetaForm :form="form" formKey="RecetaForm" />
                                        <div class="red--text text-caption ml-3" v-if="form.errors.has('RecetaForm')"
                                            v-html="form.errors.get('RecetaForm')"></div>
                                    </v-col>
                                </v-row>
                            </v-card-text>
                        </v-tab-item> -->


                        <!-- Contenido Tab 3: Atención -->
                        <v-tab-item>
                            <v-card-text>
                                <v-row dense>
                                    <v-col cols="12 ">
                                        <Medicamentos :form="form" formKey="Medicamentos" />
                                        <div class="red--text text-caption ml-3" v-if="form.errors.has('Medicamentos')"
                                            v-html="form.errors.get('Medicamentos')"></div>
                                    </v-col>
                                </v-row>
                            </v-card-text>
                        </v-tab-item>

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


                        <!-- <v-tab-item>
                         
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
                        </v-tab-item> -->
                    </v-tabs-items>
                </v-card-text>
            </v-card>
        </v-dialog>


    </div>
</template>

<script>

import { mapState, mapGetters } from 'vuex'
import SignoVital from '../SignoVital/SignoVitalList.vue'
import SignoVitalForm from '../SignoVital/SignoVitalForm.vue'
import Medicamentos from '../../views/atencion/medicamentos-quirurgico.vue'
import Signos from '../../views/atencion/signos.vue'
import Balance from '../../views/atencion/balance-hidrico.vue'





export default {
    components: {

        Medicamentos,
        Balance,
        SignoVital,
        SignoVitalForm,
        Signos,

    },

    data() {
        return {
            icon: 'mdi-monitor-dashboard',
            title: 'DATOS MONITOREO',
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
                IdAtencion: null,

            }),

            index: null,
            action: null,
            loadedData: false,
            ingreso: {},

        }
    },
    // mounted() {
    //     this.mostrarGraficaSV()

    // },

    computed: {
        // ...mapState({
        //     atencion: (state) => state.cqx.atencion.atencion,
        //     paciente: (state) => state.cqx.atencion.paciente,
        //     emerHosp: (state) => state.enfermeria.atencion.atencion.EmerHosp,
        //     triajeValoresNormales: state => state.repo.maestras.triajeValoresNormales,
        // }),
        ...mapGetters({
            estancia: 'cqx/atencion/GET_ESTANCIA_ACTUAL',
        }),
        ...mapState({
            triajeValoresNormales: state => state.repo.maestras.triajeValoresNormales,
            atencion: (state) => state.cqx.atencion.data,
            paciente: (state) => state.cqx.atencion.data.Paciente || {},
            // emerHosp: (state) => state.enfermeria.atencion.atencion.EmerHosp,
        }),
        _estancias() {
            if (this.emerHosp) {
                this.estanciasX = this.estanciasX || []; // Si es undefined, lo inicializa como un array vacío
                this.estanciasX.sort((a, b) => b.IdEstancia - a.IdEstancia || b.Secuencia - a.Secuencia);
            }
            return (this.estanciasX || []).filter(estancia => estancia.TieneSignos > 0);
        },

        loadingForm() {
            return (this.loadingMeta || this.loading);
        },

    },

    methods: {
        mostrarGraficaSV(estancia = null) {
            const IdAtencion = estancia ? estancia.IdAtencion : this.atencion.IdAtencion;
            const IdEstancia = this.atencion.IdEstancia;
            const timestamp = new Date().getTime(); // Para evitar caché

            const url = `/cqx/grafica-sv?IdAtencion=${IdAtencion}&IdEstancia=${IdEstancia}&_=${timestamp}`;

            window.open(url, '_blank'); // 👈 Abre en nueva pestaña
        },
        // mostrarGraficaSV(estancia) {

        //     let IdAtencion = estancia ? estancia.IdAtencion : this.atencion.IdAtencion
        //     let IdEstancia =  this.atencion.IdEstancia


        //     console.log('IdAtencion',IdAtencion)
        //     console.log('estanciaaa',this.atencion);

        //     const timestamp = new Date().getTime(); // Genera un valor único

        //     this.pdfUrl = `/cqx/grafica-sv?IdAtencion=${IdAtencion}&IdEstancia=${IdEstancia }&_=${timestamp}`

        //     // const path = `/cqx/grafica-sv?IdAtencion=${IdAtencion}&IdEstancia=${estancia?.IdEstancia ?? 0}`
        //     // window.open(path, '_blank')
        // },

        open(params = {}) {
            const { action = 'create', item = null, index = null, ingreso } = params //Falta colocar la variable ingreso
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            this.ingreso = ingreso
            if (action === 'create') {

            } else {
                const itemTmp = JSON.parse(JSON.stringify(item))
                //   itemTmp.Fecha = this.$moment(itemTmp.Fecha).format('YYYY-MM-DDTHH:mm')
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
                 //   console.log("hola1")
                   // this.mostrarGraficaSV()
                    this.$toast('success', 'Signos Vitales Registrados!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                    this.$emit('submited', { item: data.data })

                    // this.close()
                } else if (this.action == 'edit') {
                  //  console.log("hola2")
                    this.$toast('success', 'Signos Vitales Actualizados!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                    this.$emit('submited', { item: data.data })
                    this.close()
                } else if (this.action == 'delete') {
                    this.$toast('info', 'Signos Vitales Eliminados!')
                  //  console.log("hola3")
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
