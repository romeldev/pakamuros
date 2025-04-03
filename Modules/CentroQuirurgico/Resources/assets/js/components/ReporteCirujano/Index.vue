<template>
    <v-card outlined>
        <!--       <v-card-title  class="cqx white--text align-center " dark>
            {{ title }}
        </v-card-title> -->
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
                                <v-divider class="mt-2"></v-divider> <!-- Línea separadora -->
                            </v-col>
                            <v-col cols="12 " class="pt-0">
                                <PreOperatoerio :form="form" :IdCuenta="atencion.IdCuenta" formKey="Diagnosticos" />
                                <div class="red--text text-caption ml-3" v-if="form.errors.has('Diagnosticos')"
                                    v-html="form.errors.get('Diagnosticos')"></div>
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
                                <v-col cols="12" sm="12">
                                    <v-sheet class="pa-2 rounded-md text-h6" elevation="2"
                                        style="background-color: #BFE3CE; font-family: Roboto, sans-serif;">
                                        POST OPERATORIO
                                    </v-sheet>
                                </v-col>
                                <v-col cols="12" sm="12">
                                    <v-tabs v-model="tab" background-color="#BFE3CE" dark class="pa-0">
                                        <!-- Tab 1:  -->
                                        <v-tab>
                                            <div class="d-flex align-center">
                                                <span class="grey--text">Fecha de Anestesiología</span>
                                            </div>
                                        </v-tab>
                                        <v-tab>
                                            <div class="d-flex align-center">
                                                <span class="grey--text">Profesionales de la Salud </span>
                                            </div>
                                        </v-tab>
                                        <v-tab>
                                            <div class="d-flex align-center">
                                                <span class="grey--text">Datos Generales </span>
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
                                                    <v-row align="center" class="pa-4 " elevation="2">
                                                        <!-- InicioAnestesia -->
                                                        <v-col cols="12" sm="6">
                                                            <v-text-field dense outlined type="datetime-local"
                                                                label="Anestesia - Inicio"
                                                                v-model="form.InicioAnestesia" hide-details="auto"
                                                                :error="form.errors.has('InicioAnestesia')"
                                                                :error-messages="form.errors.get('InicioAnestesia')"
                                                                :disabled="true"></v-text-field>
                                                        </v-col>
                                                        <!-- FinAnestesia -->
                                                        <v-col cols="12" sm="6">
                                                            <v-text-field dense outlined type="datetime-local"
                                                                label="Anestesia - Fin" v-model="form.FinAnestesia"
                                                                hide-details="auto"
                                                                :error="form.errors.has('FinAnestesia')"
                                                                :error-messages="form.errors.get('FinAnestesia')"
                                                                :disabled="true"></v-text-field>
                                                        </v-col>
                                                        <!-- InicioCirugia -->
                                                        <v-col cols="12" sm="6">
                                                            <v-text-field dense outlined type="datetime-local"
                                                                label="Cirugía - Inicio" v-model="form.InicioCirugia"
                                                                hide-details="auto"
                                                                :error="form.errors.has('InicioCirugia')"
                                                                :error-messages="form.errors.get('InicioCirugia')"
                                                                :disabled="true"></v-text-field>
                                                        </v-col>
                                                        <!-- FinCirugia -->
                                                        <v-col cols="12" sm="6">
                                                            <v-text-field dense outlined type="datetime-local"
                                                                label="Cirugía - Fin" v-model="form.FinCirugia"
                                                                hide-details="auto"
                                                                :error="form.errors.has('FinCirugia')"
                                                                :error-messages="form.errors.get('FinCirugia')"
                                                                :disabled="true"></v-text-field>
                                                        </v-col>
                                                    </v-row>
                                                </v-row>
                                            </v-row>
                                        </v-card-text>
                                    </v-tab-item>
                                    <!-- Contenido Tab 2: Atención -->
                                    <v-tab-item>
                                        <v-card-text>
                                            <v-row dense>
                                                <v-col cols="12 " class="pt-0">
                                                    <v-row>
                                                        <!-- Diagnosticos -->
                                                        <v-col cols="12 " sm="6">
                                                            <Cirujanos :form="form" :IdCuenta="atencion.IdCuenta"
                                                                formKey="Cirujanos" />
                                                            <div class="red--text text-caption ml-3"
                                                                v-if="form.errors.has('Cirujanos')"
                                                                v-html="form.errors.get('Cirujanos')"></div>
                                                        </v-col>
                                                        <v-col cols="12 " sm="6">
                                                            <Anestesiologos :form="form" :IdCuenta="atencion.IdCuenta"
                                                                formKey="Anestesiologos" />
                                                            <div class="red--text text-caption ml-3"
                                                                v-if="form.errors.has('Anestesiologos')"
                                                                v-html="form.errors.get('Anestesiologos')">
                                                            </div>
                                                        </v-col>
                                                        <v-col cols="12 " sm="6">
                                                            <Enfermeras :form="form" formKey="Enfermeras" />
                                                            <div class="red--text text-caption ml-3"
                                                                v-if="form.errors.has('Enfermeras')"
                                                                v-html="form.errors.get('Enfermeras')"></div>
                                                        </v-col>
                                                        <v-col cols="12 " sm="6">
                                                            <Tecnicos :form="form" formKey="Tecnicos" />
                                                            <div class="red--text text-caption ml-3"
                                                                v-if="form.errors.has('Tecnicos')"
                                                                v-html="form.errors.get('Tecnicos')"></div>
                                                        </v-col>
                                                    </v-row>
                                                </v-col>
                                            </v-row>
                                        </v-card-text>
                                    </v-tab-item>
                                    <v-tab-item>
                                        <v-card-text>
                                            <v-row dense>
                                                <v-col cols="12 " class="pt-0">
                                                    <v-row>
                                                        <!-- Diagnosticos -->
                                                        <v-col cols="12" sm="6">
                                                            <Diagnosticos :form="form" formKey="Diagnosticos" />
                                                            <div class="red--text text-caption ml-3"
                                                                v-if="form.errors.has('Diagnosticos')"
                                                                v-html="form.errors.get('Diagnosticos')"></div>
                                                        </v-col>

                                                        <!-- Procedimientos -->
                                                        <v-col cols="12" sm="6">
                                                            <Procedimientos :form="form" formKey="Procedimientos" />
                                                            <div class="red--text text-caption ml-3"
                                                                v-if="form.errors.has('Procedimientos')"
                                                                v-html="form.errors.get('Procedimientos')">
                                                            </div>
                                                        </v-col>

                                                        <!-- Drenajes -->
                                                        <v-col cols="12" sm="6">
                                                            <Drenajes :form="form" formKey="Drenajes"
                                                                :tiposDrenaje="tiposDrenaje" />
                                                            <div class="red--text text-caption ml-3"
                                                                v-if="form.errors.has('Drenajes')"
                                                                v-html="form.errors.get('Drenajes')"></div>
                                                        </v-col>

                                                        <v-col cols="12" sm="6">
                                                            <v-sheet class="header-box header-azul d-flex py-2 ">
                                                                <span class=" font-weight-bold mr-3 ">HALLAZGOS
                                                                    QUIRÚRGICOS</span>
                                                            </v-sheet>
                                                            <v-sheet class="header-box">
                                                                <span class="header-text"> </span>
                                                            </v-sheet>
                                                            <v-textarea dense outlined rows="1"
                                                                v-model="form.HallazgosQuirurgicos" hide-details="auto"
                                                                :error="form.errors.has('HallazgosQuirurgicos')"
                                                                :error-messages="form.errors.get('HallazgosQuirurgicos')"
                                                                class="custom-textarea"
                                                                placeholder="Escriba los hallazgos quirúrgicos aquí..."></v-textarea>
                                                        </v-col>
                                                        <v-col cols="12" sm="6">
                                                            <v-sheet class="header-box header-azul d-flex py-2 ">
                                                                <span class=" font-weight-bold mr-3 ">TÉCNICA
                                                                    QUIRÚRGICA</span>
                                                            </v-sheet>
                                                            <v-sheet class="header-box">
                                                                <span class="header-text"> </span>
                                                            </v-sheet>
                                                            <v-textarea dense outlined rows="1"
                                                                v-model="form.ProcedimientoQuirurgico"
                                                                hide-details="auto"
                                                                :error="form.errors.has('ProcedimientoQuirurgico')"
                                                                :error-messages="form.errors.get('ProcedimientoQuirurgico')"
                                                                placeholder="Escriba técnicas quirúrgicas aquí..."></v-textarea>
                                                        </v-col>

                                                        <v-col cols="12" sm="6">
                                                            <span class="header-box header-azul d-flex py-2 ">RECUENTO
                                                                DE
                                                                GASAS</span>
                                                            <thead>
                                                                <tr style="background-color: #124a71; color: white;">
                                                                    <th class="header-box  pa-2">Estado</th>
                                                                    <th class="header-box  pa-2">Observaciones
                                                                    </th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td style="width: 30%;">
                                                                        <v-select dense outlined
                                                                            :items="tiposRecuentoGasas"
                                                                            v-model="form.IdTipoRecuentoGasa"
                                                                            hide-details="auto"
                                                                            :error="form.errors.has('IdTipoRecuentoGasa')"
                                                                            :error-messages="form.errors.get('IdTipoRecuentoGasa')"
                                                                            @change="form.RecuentoGasasObservacion = form.IdTipoRecuentoGasa == 2 ? form.RecuentoGasasObservacion : null">
                                                                        </v-select>
                                                                    </td>
                                                                    <td style="width: 70%;">
                                                                        <v-textarea dense outlined rows="1"
                                                                            label="Observación"
                                                                            v-model="form.RecuentoGasasObservacion"
                                                                            hide-details="auto"
                                                                            :error="form.errors.has('RecuentoGasasObservacion')"
                                                                            :error-messages="form.errors.get('RecuentoGasasObservacion')"
                                                                            :disabled="form.IdTipoRecuentoGasa != 2">
                                                                        </v-textarea>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </v-col>
                                                              <!-- Observaciones -->
                                                         <v-col cols="12" >
                                                            <v-textarea dense outlined rows="2" label="Observaciones"
                                                                v-model="form.Observaciones" hide-details="auto"
                                                                :error="form.errors.has('Observaciones')"
                                                                :error-messages="form.errors.get('Observaciones')"
                                                                class="custom-textarea"></v-textarea>
                                                        </v-col> 
                                                        <!-- <v-col cols="12" sm="6">
                                                            <v-switch dense class="v-custom-switch"
                                                                label="Tiene muestra quirúrgica"
                                                                v-model="form.TieneMuestraQuirurgica"
                                                                hide-details="auto"
                                                                :error="form.errors.has('TieneMuestraQuirurgica')"
                                                                :error-messages="form.errors.get('TieneMuestraQuirurgica')"></v-switch>
                                                        </v-col> -->
                                                        <!-- <template>
                                                            <div> -->
                                                                <!-- Switch de "Tiene muestra quirúrgica" -->
                                                                <v-col cols="12" >
                                                                    <v-switch dense class="v-custom-switch"
                                                                        label="Tiene muestra quirúrgica"
                                                                        v-model="form.TieneMuestraQuirurgica"
                                                                        hide-details="auto"
                                                                        :error="form.errors.has('TieneMuestraQuirurgica')"
                                                                        :error-messages="form.errors.get('TieneMuestraQuirurgica')"></v-switch>
                                                                </v-col>
                                                                <v-col cols="12" >

                                                                <AnatomiaPatologica ref="AnatomiaPatologica" :readonly="readonly"
                                                                    :Atencion="atencion"
                                                                    :IdAtencion="atencion.IdAtencion"
                                                                    :IdPaciente="atencion.IdPaciente"
                                                                    :IdServicio="atencion.IdServicioIngreso"
                                                                    :IdMedico="atencion.IdMedicoIngreso"
                                                                    :Diagnosticos="diagnosticos" :readMode="readonly"
                                                                    v-if="form.TieneMuestraQuirurgica" />
                                                                </v-col>
                                                            <!-- </div>
                                                        </template> -->
                                                  
                                                    </v-row>
                                                </v-col>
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
            <v-btn color="green" dark @click="goReport()" v-if="form.IdReporteCirujano">Documento</v-btn>
            <v-btn color="success" @click="onUpdate()" :loading="saving"
                v-if="form.IdReporteCirujano && !form.IdDocumento">Actualizar</v-btn>
            <v-btn color="green" dark @click="onSave()" :loading="saving" v-if="!form.IdReporteCirujano">Guardar</v-btn>
        </v-card-actions>
    </v-card>
</template>

<script>
import Diagnosticos from '../ReporteCirujano/Diagnosticos.vue'
import Procedimientos from '../ReporteCirujano/Procedimientos.vue'
import Drenajes from '../ReporteCirujano/Drenajes.vue'
import PreOperatoerio from '../ReporteCirujano/PreOperatoerio.vue'
import Cirujanos from './Cirujano.vue'
import Anestesiologos from './Anestesiologo.vue'
import Enfermeras from '../ReporteAnestesiologo/Enfermeros.vue'
import Tecnicos from '../ReporteAnestesiologo//TecEnfermeros.vue'
import TriajeEvolucion from '../../../../../../Emergencia/Resources/assets/js/components/Evolucion/TriajeEvolucion.vue'
import AnatomiaPatologica from '@moduleAnatoPato/components/Solicitudes/Index.vue'

//import AnatomiaPatologica from '../../../../../../AnatoPatologia/Resources/assets/js/components/Solicitudes/Index.vue'




import { mapState, mapGetters } from 'vuex'
export default {
    components: {
        Diagnosticos,
        Procedimientos,
        PreOperatoerio,
        Cirujanos,
        Drenajes,
        Anestesiologos,
        Enfermeras,
        Tecnicos,
        TriajeEvolucion,
        AnatomiaPatologica
    },


    data() {
        return {
            title: 'REPORTE CIRUJANO',
            apiResource: '/cqx/reporte-cirujano',
            saving: false,
            tabdos: 0,
            tabtres: 0,
            tab: 0, // Inicia en la primera pestaña

            form: new Form({


                InicioAnestesia: null,
                FinAnestesia: null,
                InicioCirugia: null,
                FinCirugia: null,


                IdReporteCirujano: null,
                IdProgramacion: null,
                IdAtencion: null,
                HallazgosQuirurgicos: null,
                ProcedimientoQuirurgico: null,
                IdTipoRecuentoGasa: null,
                RecuentoGasasObservacion: null,
                TieneMuestraQuirurgica: false,
                Observaciones: null,
                Cirujanos: [],
                Anestesiologos: [],
                Diagnosticos: [],
                Procedimientos: [],
                Drenajes: [],
                Enfermeras: [],
                Tecnicos: [],
                BuscarPor: 'NroCuenta',
                generating: false,
                showAnatomiaFormulario: false, // Control para mostrar el formulario


                IdDocumento: null,
                TieneFirmas: false,
            }),

            generating: false,
        }
    },

    computed: {
        ...mapState({
            programacion: state => state.cqx.atencion.programacion,
            reporteCirujano: state => state.cqx.atencion.reporteCirujano,

            tiposRecuentoGasas: state => state.cqx.meta.tiposRecuentoGasas,
            tiposDrenaje: state => state.cqx.meta.tiposDrenaje,

            atencion: (state) => state.cqx.atencion.data,
            paciente: (state) => state.cqx.atencion.data.Paciente || {},
            emerHosp: (state) => state.enfermeria.atencion.atencion.EmerHosp,
            evoluciones: (state) => state.emergencia.atencion.evoluciones || [], // <- Asegurar que existe

        }),
        signosVitales() {
            console.log("Evoluciones en Centro Quirúrgico:", this.evoluciones); // <- Ver si hay datos
            const evolucion = this.evoluciones.find(x => x.IdEvolucion == this.IdEvolucion) || {};
            return evolucion.SignoVital;
        }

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

    mounted() {
        this.getdatafechas();
    } 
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