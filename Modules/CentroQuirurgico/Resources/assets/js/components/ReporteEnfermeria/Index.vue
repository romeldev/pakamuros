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
                </v-row>
            </v-sheet>
        </v-col>
        <v-col cols="12">
            <v-sheet class="pa-4 rounded-lg" elevation="2" style="background-color: #d4f2ef;">
                <v-row align="center">
                    <v-col cols="12" md="4" class="d-flex justify-center">
                        <v-card-title class="text-center">
                            <v-btn   class="cqx btn-fixed" @click="openChequeoPreSop()" v-if="!IdReporte">
                                CHEQUEO PRE OPERATORIO
                            </v-btn>
                            <v-btn-toggle v-else dense>
                                <v-btn @click="openChequeoPreSop('delete')">
                                    <v-icon>mdi-delete-empty-outline</v-icon>
                                </v-btn>
                                <v-btn @click="openChequeoPreSop('edit')">
                                    <v-icon>mdi-pencil</v-icon>
                                </v-btn>
                            </v-btn-toggle>
                        </v-card-title>
                        <v-card-text v-if="IdReporte">
                            <iframe :src="`/cqx/reportes-chequeos-pre-sop/${IdReporte}/reporte`" width="100%"
                                height="500px" frameborder="0"></iframe>
                        </v-card-text>
                        <ChequeoPreSop ref="ChequeoPreSop" />
                    </v-col>
                    <v-col cols="12" md="4" class="d-flex justify-center">
                        <v-card-title class="text-center">
                            <v-btn class="cqx btn-fixed" @click="openMaterialQuirurgico()" v-if="true">
                                REGISTRO DE MATERIAL QUIRÚRGICO
                            </v-btn>
                            <v-btn-toggle v-else dense>
                                <v-btn @click="openMaterialQuirurgico('delete')">
                                    <v-icon>mdi-delete-empty-outline</v-icon>
                                </v-btn>
                                <v-btn @click="openMaterialQuirurgico('edit')">
                                    <v-icon>mdi-pencil</v-icon>
                                </v-btn>
                            </v-btn-toggle>
                        </v-card-title>
                        <v-card-text v-if="IdReporte">
                            <iframe :src="`/cqx/reportes-chequeos-pre-sop/${IdReporte}/reporte`" width="100%"
                                height="500px" frameborder="0"></iframe>
                        </v-card-text>
                        <MaterialQuirurgico ref="MaterialQuirurgico" />
                    </v-col>
                    <v-col cols="12" md="4" class="d-flex justify-center">
                        <v-card-title class="text-center">

                            <v-btn class="cqx btn-fixed" @click="openCirugiaSegura()" v-if="true">
                                LVCS
                            </v-btn>
                            <v-btn-toggle v-else dense>
                                <v-btn @click="openCirugiaSegura('delete')">
                                    <v-icon>mdi-delete-empty-outline</v-icon>
                                </v-btn>
                                <v-btn @click="openCirugiaSegura('edit')">
                                    <v-icon>mdi-pencil</v-icon>
                                </v-btn>
                            </v-btn-toggle>
                        </v-card-title>
                        <v-card-text v-if="IdReporte">
                            <iframe :src="`/cqx/reportes-chequeos-pre-sop/${IdReporte}/reporte`" width="100%"
                                height="500px" frameborder="0"></iframe>
                        </v-card-text>
                        <CirugiaSegura ref="CirugiaSegura" />
                    </v-col>
                </v-row>
            </v-sheet>
        </v-col>


    </v-row>
</template>

<script>
import ChequeoPreSop from '../../components/ReporteEnfermeria/ChequeoPreSop.vue';
import CirugiaSegura from '../../components/ReporteEnfermeria/CirugiaSegura.vue';
import PreOperatoerio from  '../ReporteAnestesiologo/PreOperatorio.vue'
import MaterialQuirurgico from  '../../components/ReporteEnfermeria/MaterialQuirurgico.vue';


import { mapState } from 'vuex';
import { ref } from 'vue';
export default {
    props: {

        programacion: {
            type: Object,
            required: true,
        },

    },
    components: {
        ChequeoPreSop,
        CirugiaSegura,
        PreOperatoerio,
        MaterialQuirurgico

    },
    data() {
        return {
            title: 'Reporte Anestesiólogo',
            apiResource: '/cqx/reporte-anestesiologo',
            saving: false,
            estanciasX : [],
            btnActivo: false,

          

            form: new Form({
                IdProgramacion: null,
                IdAtencion: null,
            }),
        }
    },

    computed: {
        ...mapState({
            atencion: (state) => state.cqx.atencion.data,
            paciente: (state) => state.cqx.atencion.data.Paciente || {},
            emerHosp: (state) => state.enfermeria.atencion.atencion.EmerHosp,
            readonly() {
            return ['delete', 'show'].includes(this.action)
        }


        }),
     

    },

    methods: {
        // openChequeoPreSop() {
        //     this.btnActivo = !this.btnActivo; // Alterna el color del botón
        // },
        openChequeoPreSop(action) {
    console.log("Referencia de ChequeoPreSop:", this.$refs.ChequeoPreSop);
    if (this.$refs.ChequeoPreSop) {
        if (action == 'create') {
            this.$refs.ChequeoPreSop.open({ action: 'create', id: null, atencion: this.atencion });
        } else {
            this.$refs.ChequeoPreSop.open({ action: action, id: this.IdReporte, atencion: this.atencion });
        }
    } else {
        console.error("No se encontró la referencia a ChequeoPreSop.");
    }
},

        openMaterialQuirurgico(action) {
            if(action == 'create') {
                this.$refs.MaterialQuirurgico.open({action: 'create', id: null, atencion: this.atencion })
            }else {
                this.$refs.MaterialQuirurgico.open({action: action, id: this.IdReporte, atencion: this.atencion })
            }
        },
        openCirugiaSegura(action) {
            if(action == 'create') {
                this.$refs.CirugiaSegura.open({action: 'create', id: null, atencion: this.atencion })
            }else {
                this.$refs.CirugiaSegura.open({action: action, id: this.IdReporte, atencion: this.atencion })
            }
        },
    },

    mounted() {
        // this.$nextTick(() => {
        //     this.openChequeoPreSop()
        // })
    }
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