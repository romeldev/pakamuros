<template>
    <v-row>
        <v-col cols="12">
            <v-sheet class="pa-4 rounded-lg cqx" elevation="2">
                <v-row align="center">
                    <!-- Título centrado   style="background-color: #19c3d5;"-->
                    <v-col cols="11" class="text-center">
                        <span class="text-h6 font-weight-bold">REPORTE ENFERMERÍA</span>
                    </v-col>
                </v-row>
            </v-sheet>
        </v-col>
        <v-col cols="12">
            <v-sheet class="pa-4 rounded-lg" elevation="2" style="background-color: #E0E0E0;">
                <v-row align="center">
                    <!-- Diagnóstico Pre SOP -->
                    <v-col cols="12" sm="12">
                        <span class="text-h6 font-family: Roboto, sans-serif">PRE OPERATORIO</span>
                        <v-divider class="mt-2"></v-divider> <!-- Línea separadora  19c3d52e -->
                    </v-col>
                    <v-col cols="12 " class="pt-0">
                        <PreOperatoerio :form="form" :IdCuenta="atencion.IdCuenta" formKey="PreOperatoerio" />
                        <div class="red--text text-caption ml-3" v-if="form.errors.has('PreOperatoerio')"
                            v-html="form.errors.get('PreOperatoerio')"></div>
                    </v-col>
                    <v-col cols="12" class="pt-0">
                        <TriajeEvolucion :triaje="signosVitales" />
                    </v-col>
                    <!-- <v-col cols="12 " class="pt-0">
                        <ChequeoPreSopList ref="ChequeoPreSopList" @click:crud="handleCrudClick" />
                    </v-col> -->
                </v-row>
            </v-sheet>
        </v-col>
        <v-col cols="12">
            <v-sheet class="pa-4 rounded-lg" elevation="2" style="background-color: #d4f2ef;">
                <v-card-text class="pt-3 pa-0">
                    <v-tabs v-model="tab" background-color="#2cbdb7" dark class="pa-0">
                        <!-- Tab 1: Resumen -->
                        <v-tab>
                            <div class="d-flex align-center">
                                <span>Listado de Reportes</span>

                            </div>
                        </v-tab>
                        <v-tab>
                            <div class="d-flex align-center">
                                <span>Listado de Instrumentos </span>
                            </div>
                        </v-tab>
                    </v-tabs>

                    <!-- Contenido de las pestañas -->
                    <v-tabs-items v-model="tab">
                        <!-- Contenido Tab 1: Resumen -->
                        <v-tab-item>
                            <v-card-text>
                                <v-row dense>
                                    <v-col cols="12 " class="pt-0">
                                        <ChequeoPreSopList :form="form" :IdCuenta="atencion.IdCuenta"
                                            ref="ChequeoPreSopList" @click:crud="handleCrudClick" />
                                    </v-col>
                                </v-row>
                            </v-card-text>
                        </v-tab-item>

                        <!-- Contenido Tab 3: Atención -->
                        <v-tab-item>
                            <v-card-text>
                                <v-row dense>
                                    <v-col cols="12 " class="pt-0">
                                        <InstrumentosEnfermeriaList :form="form" formKey="InstrumentosEnfermeriaList" />
                                        <div class="red--text text-caption ml-3"
                                            v-if="form.errors.has('InstrumentosEnfermeriaList')"
                                            v-html="form.errors.get('InstrumentosEnfermeriaList')"></div>
                                    </v-col>
                                </v-row>
                            </v-card-text>
                        </v-tab-item>
                    </v-tabs-items>
                </v-card-text>

                <v-row align="center">
                    <v-col cols="12" md="4" class="d-flex justify-center">
                        <v-card-title class="text-center">
                            <v-btn class="cqx btn-fixed" @click="openChequeoPreSop('create')" v-if="!IdReporte">
                                CHEQUEO PRE OPERATORIO
                            </v-btn>
                        </v-card-title>
                        <v-card-text v-if="IdReporte">
                            <iframe :src="`/cqx/reportes-chequeos-pre-sop/${IdReporte}/reporte`" width="100%"
                                height="500px" frameborder="0"></iframe>
                        </v-card-text>
                        <ChequeoPreSopForm ref="ChequeoPreSopForm" @submited="refreshList" />
                    </v-col>
                    <v-col cols="12" md="4" class="d-flex justify-center">
                        <v-card-title class="text-center">
                            <v-btn class="cqx btn-fixed" @click="openMaterialQuirurgico()" v-if="true">
                                REGISTRO DE MATERIAL QUIRÚRGICO
                            </v-btn>
                            <!-- <v-btn-toggle v-else dense>
                                <v-btn @click="openMaterialQuirurgico('delete')">
                                    <v-icon>mdi-delete-empty-outline</v-icon>
                                </v-btn>
                                <v-btn @click="openMaterialQuirurgico('edit')">
                                    <v-icon>mdi-pencil</v-icon>
                                </v-btn>
                            </v-btn-toggle> -->
                        </v-card-title>
                        <!-- <v-card-text v-if="IdReporte">
                            <iframe :src="`/cqx/reportes-chequeos-pre-sop/${IdReporte}/reporte`" width="100%"
                                height="500px" frameborder="0"></iframe>
                        </v-card-text> -->
                        <InstrumentosEnfermeria ref="InstrumentosEnfermeria" />
                    </v-col>
                    <v-col cols="12" md="4" class="d-flex justify-center">
                        <v-card-title class="text-center">

                            <v-btn class="cqx btn-fixed" @click="openCirugiaSeguraForm('create')" v-if="true">
                                LVCS
                            </v-btn>

                        </v-card-title>
                        <v-card-text v-if="IdReporte">
                            <iframe :src="`/cqx/reportes-chequeos-pre-sop/${IdReporte}/reporte`" width="100%"
                                height="500px" frameborder="0"></iframe>
                        </v-card-text>
                        <CirugiaSeguraForm ref="CirugiaSeguraForm" @submited="refreshList" />
                    </v-col>
                </v-row>
            </v-sheet>
        </v-col>


    </v-row>
</template>

<script>
import ChequeoPreSopForm from '../../components/ReporteEnfermeria/ChequeoPreSopForm.vue'
import ChequeoPreSopList from '../../components/ReporteEnfermeria/ChequeoPreSopList.vue'
import CirugiaSeguraForm from '../../components/ReporteEnfermeria/CirugiaSeguraForm.vue'
// import PreOperatoerio from '../ReporteAnestesiologo/PreOperatorio.vue'
import PreOperatoerio from './PreOperatorio.vue'
 import InstrumentosEnfermeria from '../InstrumentosEnfermeria/InstrumentosEnfermeriaForm.vue'
 import InstrumentosEnfermeriaList from '../InstrumentosEnfermeria/Index.vue'
 import TriajeEvolucion from '../../../../../../Emergencia/Resources/assets/js/components/Evolucion/TriajeEvolucion.vue'



import { mapState,mapGetters } from 'vuex';
import { ref } from 'vue';
export default {
    props: {
        atencion: {
            type: Object,
            required: true,
        },


    },
    components: {
        ChequeoPreSopForm,
        CirugiaSeguraForm,
        PreOperatoerio,
        InstrumentosEnfermeria,
        ChequeoPreSopList,
        InstrumentosEnfermeriaList,
        TriajeEvolucion,


    },
    data() {
        return {
            title: 'Reporte Anestesiólogo',
            apiResource: '/cqx/reportes-chequeos-pre-sop',
            saving: false,
            estanciasX: [],
            btnActivo: false,
            tabdos: 0,
            tabtres: 0,
            tab: 0, // Inicia en la primera pestaña
            IdReporte: null, 
            programacionCqx: null,




            form: new Form({
                IdProgramacion: null,
                IdReporte: null, 
                IdAtencion: null,
                InstrumentosEnfermeriaList: [],
            }),
        }
    },
    mounted() {
        //   console.log("🆔 atencion:", this.atencion);

        this.$nextTick(() => {
            console.log('enfermeriagopadre', this.atencion);
            if(this.atencion.AtencionPrevia === null){
                  this.programacionCqx = this.atencion.ProgramacionCqx
            }
             this.programacionCqx = this.atencion.AtencionPrevia.ProgramacionCqx
            console.log('🌐 Evaluando programacionCqx:', this.programacionCqx); // <--- esto lo fuerza
        });
    },

    computed: {
        ...mapState({
            atencion: (state) => state.cqx.atencion.data,
            paciente: (state) => state.cqx.atencion.data.Paciente || {},
            emerHosp: (state) => state.enfermeria.atencion.atencion.EmerHosp,
            evoluciones: (state) => state.cqx.atencion.evoluciones,
            readonly() {
                return ['delete', 'show'].includes(this.action)
            }
        }),
        ...mapGetters({
            evolucionActual: 'cqx/atencion/GET_EVOLUCION_ACTUAL',
        }),

        signosVitales() {
         //   console.log("🔁 Usando evolución actual:", this.evolucionActual);
            return this.evolucionActual?.SignoVital || null;
        },


    },

    methods: {
        // openChequeoPreSop() {
        //     this.btnActivo = !this.btnActivo; // Alterna el color del botón
        // },
        async handleCrudClick({ action, item }) {
            console.log('Tipo', item.Tipo)

            if (action === 'show' && item.Tipo === 'chequeo-pre-sop') {
                this.$refs.ChequeoPreSopForm.open({ action: 'show', id: item?.IdReporte, atencion: this.atencion });
            }

            if (action === 'edit' && item.Tipo === 'chequeo-pre-sop') {
                this.$refs.ChequeoPreSopForm.open({ action: 'edit', id: item?.IdReporte, atencion: this.atencion });
            }

            if (action === 'show' && item.Tipo === 'LVCS') {
                this.$refs.CirugiaSeguraForm.open({ action: 'show', id: item?.IdReporte, atencion: this.atencion });
            }

            if (action === 'edit' && item.Tipo === 'LVCS') {
                this.$refs.CirugiaSeguraForm.open({ action: 'edit', id: item?.IdReporte, atencion: this.atencion });
            }


            if (action === 'delete') {
                console.log("HOla")
                console.log("item", item)

                try {
                    this.saving = true;
                    await axios.delete(`${this.apiResource}/${item.IdReporte}`); // Usar DELETE con el ID del item
                    this.$toast('success', 'Reporte eliminado correctamente');

                    // Recargar la lista
                    this.$refs.ChequeoPreSopList.getData();
                } catch (error) {
                    console.error("❌ Error al eliminar el reporte:", error);
                    this.$toast('error', 'Error al eliminar el reporte');
                } finally {
                    this.saving = false;
                }
            }

            if (action === 'show') {
                console.log("Mostrando reporte:", item);
            }
        },

        openChequeoPreSop(action) {
            console.log("Referencia de ChequeoPreSop:", this.$refs.ChequeoPreSopForm);
            if (this.$refs.ChequeoPreSopForm) {
                if (action == 'create') {
                    this.$refs.ChequeoPreSopForm.open({ action: 'create', id: null, atencion: this.atencion });
                } else {
                    this.$refs.ChequeoPreSopForm.open({ action: action, id: this.IdReporte, atencion: this.atencion });
                }
            } else {
                console.error("No se encontró la referencia a ChequeoPreSopForm.");
            }
        },
        openCirugiaSeguraForm(action) {
            console.log("Referencia de ChequeoPreSop:", this.$refs.CirugiaSeguraForm);
            if (this.$refs.CirugiaSeguraForm) {
                if (action == 'create') {
                    this.$refs.CirugiaSeguraForm.open({ action: 'create', id: null, atencion: this.atencion });
                } else {
                    this.$refs.CirugiaSeguraForm.open({ action: action, id: this.IdReporte, atencion: this.atencion });
                }
            } else {
                console.error("No se encontró la referencia a ChequeoPreSopForm.");
            }
        },

        refreshList(event) {
            console.log("✅ Evento submited recibido en ReporteEnfermeria:", event);

            if (this.$refs.ChequeoPreSopList) {
                this.$refs.ChequeoPreSopList.getData(); // Recargar datos
            } else {
                console.error("❌ No se encontró la referencia a ChequeoPreSopList.");
            }

            this.$forceUpdate(); // Forzar actualización
        },
        openMaterialQuirurgico(action) {
            if (action == 'create') {
                this.$refs.InstrumentosEnfermeria.open({ action: 'create', id: null, atencion: this.atencion })
            } else {
                this.$refs.InstrumentosEnfermeria.open({ action: action, id: this.IdReporte, atencion: this.atencion })
            }
        },

    },


}
</script>

<style scoped>
.btn-fixed {
    width: 210px !important;
    /* Asegura el tamaño fijo */
    height: 60px !important;
    /* Tamaño uniforme */
    white-space: normal;
    text-wrap: wrap !important;
    /* Fuerza el ajuste del texto */
    word-break: break-word !important;
    /* Rompe palabras si es necesario */
    display: block;
    /* Hace que el botón se expanda correctamente */
    text-align: center;
    /* Asegura que el texto esté centrado */
    /* height: 50px; */
    /* text-transform: uppercase;  */
}

.enfermeria {
    background-color: #ff5722 !important;
    /* Color cuando está activo */
    color: white !important;
    transition: background-color 0.3s ease;
    /* Suaviza la transición */
}
</style>