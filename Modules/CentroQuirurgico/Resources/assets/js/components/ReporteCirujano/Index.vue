<template>
    <v-card outlined>
        <v-card-title class="pa-4 rounded-lg custom-sheet" elevation="15"
            style="background: linear-gradient(145deg, #4a8a62, #6fc18d); box-shadow: 0px 6px 12px rgba(0, 0, 0, 0.4), inset 0px 2px 4px rgba(255, 255, 255, 0.2); border: 1px solid rgba(255, 255, 255, 0.3);">
            <v-row align="center">
                <v-col cols="12" sm="12">
                    <div class="d-flex justify-center">
                        <span class="text-h6 font-weight-bold">{{ title }}</span>
                    </div>
                </v-col>
            </v-row>
        </v-card-title>
        <v-divider class="my-0"></v-divider>
        <v-card-text>
            <v-row>
                <v-col cols="12">
                    <v-sheet class="custom-sheet pa-4 rounded-lg" elevation="2"
                        style="border: 15px solid #E0E0E0; background-color: white;">
                        <v-row align="center">
                            <!-- Diagnóstico Pre SOP E0E0E0 -->
                            <v-col cols="12" sm="12">
                                <v-sheet class="pa-2 rounded-md text-h6" elevation="2"
                                    style="background-color: #E0E0E0; font-family: Roboto, sans-serif;">
                                    PRE OPERATORIO
                                </v-sheet>
                                <v-divider class="mt-2"></v-divider>
                            </v-col>
                            <v-col cols="12 " class="pt-0">
                                <PreOperatoerio v-if="programacionCqx" :form="form" :IdCuenta="atencion.IdCuenta"
                                :programacionCqx="programacionCqx" formKey="PreOperatoerio" />
                                <div class="red--text text-caption ml-3" v-if="form.errors.has('PreOperatoerio')"
                                v-html="form.errors.get('PreOperatoerio')"></div>
                         
                            </v-col>
                            <v-col cols="12" class="pt-0">
                                <TriajeEvolucion :triaje="signosVitales" />
                            </v-col>
                        </v-row>
                    </v-sheet>
                </v-col>
                <v-col cols="12">
                    <v-sheet class="custom-sheet pa-4 rounded-lg" elevation="2"
                        style="border: 15px solid #e3f4ea; background-color: white;">
                        <v-row align="center">
                            <v-card-text class="pt-3 pa-0">
                                <!-- Diagnóstico Pre SOP BFE3CE -->
                                <!-- <v-col cols="12" sm="12">
                                    <v-sheet class="pa-2 rounded-md text-h6" elevation="2"
                                        style="background-color: #BFE3CE; font-family: Roboto, sans-serif;">
                                        POST OPERATORIO
                                    </v-sheet>
                                </v-col> -->
                                <v-col cols="12" sm="12">
                                    <v-tabs v-model="tab" background-color="#BFE3CE" dark class="pa-0">
                                        <!-- Tab 1:  -->
                                        <!-- <v-tab>
                                            <div class="d-flex align-center">
                                                <span class="grey--text">REPORTE CIRUJÍA</span>
                                            </div>
                                        </v-tab> -->
                                        <v-tab>
                                            <div class="d-flex align-center">
                                                <span class="text-h6 font-weight-bold" style="color: black;"> POST OPERATORIO</span>
                                            </div>
                                        </v-tab>
                                   
                                      
                                    </v-tabs>
                                </v-col>
                                <!-- Contenido de las pestañas -->
                                <v-tabs-items v-model="tab">
                                    <!-- Contenido Tab 1: Resumen -->
                                    <v-tab-item>
                                        <v-card-text>
                                            <v-row dense>
                                                <v-row>
                                                    <v-col cols="12 " class="pt-0 mb-4">
                                                        <Cirujano v-if="programacionCqx"
                                                        :programacionCqx="programacionCqx" formKey="Cirujano" />
                                             
                                                    </v-col>
                                                </v-row>
                                            </v-row>
                                        </v-card-text>
                                    </v-tab-item>
                               
                           
                                </v-tabs-items>
                            </v-card-text>
                        </v-row>
                    </v-sheet>
                </v-col>
            </v-row>
        </v-card-text>
        <v-divider class="my-0"></v-divider>
        <v-card-actions>
            <Firma ref="Firma" />
            <v-spacer></v-spacer>
            <!-- <v-btn color="warning" @click="submitForm">Firmar</v-btn> -->
            <v-btn color="warning" @click="signDoc()" v-if="form.IdDocumento" :loading="generating">
                Firmar
            </v-btn>

            <!-- <v-btn style="background-color: #54956f; color: white;" @click="generateDoc()" v-if="!form.IdDocumento"
                :loading="generating" :disabled="!form.TieneMuestraQuirurgica">
                Generar
            </v-btn> -->
            <!-- <v-btn color="info" @click="showDoc()" v-if="form.IdDocumento" :loading="generating">
                    Documento
                </v-btn> -->



            <!-- <v-btn color="green" dark @click="goReport()" v-if="form.IdReporteCirujano">Documento</v-btn>
            <v-btn color="success" @click="onUpdate()" :loading="saving"
                v-if="form.IdReporteCirujano && !form.IdDocumento">Actualizar</v-btn>
            <v-btn color="green" dark @click="onSave()" :loading="saving" v-if="!form.IdReporteCirujano">Guardar</v-btn> -->
        </v-card-actions>
    </v-card>
</template>

<script>
import PreOperatoerio from '../ReporteCirujano/PreOperatoerio.vue'
import TriajeEvolucion from '../../../../../../Emergencia/Resources/assets/js/components/Evolucion/TriajeEvolucion.vue'
import Cirujano from '../Cirujano/Index.vue'


//import AnatomiaPatologica from '../../../../../../AnatoPatologia/Resources/assets/js/components/Solicitudes/Index.vue'




import { mapState, mapGetters } from 'vuex'
export default {
    props: {
        atencion: {
            type: Object,
            required: true,
        },


    },
    components: {
        PreOperatoerio,
        TriajeEvolucion,
        Cirujano
    },


    data() {
        return {
            title: 'REPORTE CIRUJANO',
            apiResource: '/cqx/reporte-cirujano',
            saving: false,
            tabdos: 0,
            tabtres: 0,
            tab: 0, // Inicia en la primera pestaña
            programacionCqx: null,


            form: new Form({

                IdReporteCirujano: null,
                IdProgramacion: null,
                IdAtencion: null,
               
            }),

            generating: false,
        }
    },
    mounted() {
        this.$nextTick(() => {
            console.log('cirujanopadre', this.atencion);
            if (this.atencion?.AtencionPrevia === null) {
                this.programacionCqx = this.atencion.ProgramacionCqx;
            } else if (this.atencion?.AtencionPrevia?.ProgramacionCqx) {
                this.programacionCqx = this.atencion.AtencionPrevia.ProgramacionCqx;
            }
            console.log('🌐 Evaluando programacionCqx:', this.programacionCqx);
            // console.log('📅 Fecha Inicio:', this.programacionCqx?.InicioAnestesia);
            // console.log('📅 Fecha Fin:', this.programacionCqx?.FinAnestesia);
            // console.log('📅 Fecha Fin:', this.programacionCqx?.InicioCirujia);
            // console.log('📅 Fecha Fin:', this.programacionCqx?.FinCirujia);
            // this.getdatafechas();
        });
    },

      // mounted() {
    //     this.getdatafechas();
    // } 

    computed: {
        ...mapState({

            reporteCirujano: state => state.cqx.atencion.reporteCirujano,

            tiposRecuentoGasas: state => state.cqx.meta.tiposRecuentoGasas,
            tiposDrenaje: state => state.cqx.meta.tiposDrenaje,

            atencion: (state) => state.cqx.atencion.data,
            paciente: (state) => state.cqx.atencion.data.Paciente || {},
            emerHosp: (state) => state.enfermeria.atencion.atencion.EmerHosp,
            evoluciones: (state) => state.emergencia.atencion.evoluciones || [], // <- Asegurar que existe
            readonly() {
                return ['delete', 'show'].includes(this.action)
            }

        }),
        ...mapGetters({
            evolucionActual: 'cqx/atencion/GET_EVOLUCION_ACTUAL',
        }),

        signosVitales() {
          //  console.log("🔁 Usando evolución actual:", this.evolucionActual);
            return this.evolucionActual?.SignoVital || null;
        },

    },

    watch: {
        'reporteCirujano': {
            deep: true,
            immediate: true,
            handler(value) {
                if (value?.IdReporteCirujano) {
                    this.form.fill(value)
                } else {
                    this.form.reset()
                    this.form.IdProgramacion = this.programacion.IdProgramacion
                }
            },
        }
    },


    methods: {
        getdatafechas(){
            const datosGuardados = localStorage.getItem('datosCirugia');
            console.log('Datos recuperados:', datosGuardados);
            if (datosGuardados) {
                const datos = JSON.parse(datosGuardados);
                this.form.InicioAnestesia = datos.InicioAnestesia;
                this.form.FinAnestesia = datos.FinAnestesia;
                this.form.InicioCirugia = datos.InicioCirugia;
                this.form.FinCirugia = datos.FinCirugia;
                console.log('Datos recuperados:', datos);
            } else {
                console.log('No hay datos guardados en localStorage.');
            }
        },
        showFormulario() {
            if (this.form.TieneMuestraQuirurgica) {
                this.showAnatomiaFormulario = true;
            }
        },

        signDoc() {
            this.$refs.Firma.open(this.form.IdDocumento)
        },

        async generateDoc() {
            try {
                this.generating = true
                const { data } = await this.form.get(`${this.apiResource}/${this.form.IdReporteCirujano}/generate`)
                this.$toast('success', 'Documento generado correctamente');
                this.$store.commit('cqx/atencion/SET_DOC_REPORTE_CIRUJANO', data.data)
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al generar documento');
            } finally {
                this.generating = false
            }
        },

        showDoc() {
            const url = `${this.apiResource}/${this.form.IdReporteCirujano}/documento`
            window.open(url, '_blank')
        },
        goReport() {
            const url = `${this.apiResource}/${this.form.IdReporteCirujano}/report`
            window.open(url, '_blank')
        },

        async onSave() {
            this.form.IdProgramacion = this.programacion.IdProgramacion
            try {
                this.saving = true
                const { data } = await this.form.post(`${this.apiResource}`)
                this.$store.commit('cqx/atencion/SET_REPORTE_CIRUJANO', data.data)
                this.$toast('success', 'Reporte Cirujano guardado correctamente');
            } catch (error) {
                console.error(error)
            } finally {
                this.saving = false
            }
        },

        async onUpdate() {
            try {
                this.saving = true
                const { data } = await this.form.put(`${this.apiResource}/${this.form.IdReporteCirujano}`)
                this.$store.commit('cqx/atencion/SET_REPORTE_CIRUJANO', data.data)
                this.$toast('success', 'Reporte Cirujano actualizado correctamente');
            } catch (error) {
                console.error(error)
            } finally {
                this.saving = false
            }
        }
    },

  
}
</script>

<style scoped>
.v-custom-switch {
    margin-top: 0;
}

.header-box {
    background-color: #124A71;
    /* Fondo blanco */
    padding: 8px;
    border-radius: 4px;
    text-align: center;
    font-weight: bold;
    border: 1px solid #BDBDBD;
    height: 32px;
}

/* Cabecera Azul */
.header-azul {
    background-color: white;
    font-weight: 700 !important;
    color: rgba(0, 0, 0, 0.6);
    font-family: "Roboto", sans-serif;

}

.custom-textarea {
    background-color: white;
    border-radius: 4px;
    border: 1px solid #BDBDBD;


}

.custom-sheet {
    /* Degradado suave */
    box-shadow:
        0px 10px 20px rgba(0, 0, 0, 0.5),
        /* Sombra principal abajo */
        0px 4px 6px rgba(255, 255, 255, 0.1) inset,
        /* Luz interna para brillo */
        0px -3px 8px rgba(255, 255, 255, 0.2);
    /* Sombra superior para efecto elevado */
    border: 2px solid rgba(255, 255, 255, 0.3);
    /* Borde con brillo */
    border-radius: 12px;
    /* Bordes redondeados */
    transition: all 0.3s ease-in-out;
    /* Suaviza la animación */
}

/* Efecto flotante al pasar el mouse */
.custom-sheet:hover {
    transform: translateY(-7px);
    /* Se eleva un poco */
    box-shadow:
        0px 14px 25px rgba(0, 0, 0, 0.6),
        /* Sombra más intensa al elevarse */
        0px 6px 8px rgba(255, 255, 255, 0.15) inset,
        0px -3px 8px rgba(255, 255, 255, 0.3);
}

.fixed-overlay-sheet {
    background: linear-gradient(90deg, rgba(224, 235, 228, 0.8), rgba(111, 193, 141, 0.8));
    /* Verde translúcido */
    box-shadow: 0px 10px 20px rgba(0, 0, 0, 0.6);
    /* Sombra más intensa para alto relieve */
    border-radius: 12px;
    /* Bordes redondeados */
    border: 5px solid rgba(255, 255, 255, 0.014);
    /* Borde con brillo */
    padding: 16px;
    backdrop-filter: blur(20px);
    /* Efecto de difuminado en el fondo */

    z-index: 20;
    /* Para que se superponga */
}
</style>