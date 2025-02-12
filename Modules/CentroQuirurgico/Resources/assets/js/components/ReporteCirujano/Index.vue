<template>
    <v-card outlined>
        <v-card-title>
            {{ title }}
        </v-card-title>
        <v-divider class="my-0"></v-divider>
        <v-card-text>
            <v-row>
                <v-col cols="12" md="6">
                    <v-row>
                        <v-col cols="12">
                            <v-row align="center">
                                <!-- Título -->
                                <v-col cols="4" class="d-flex align-center gap-2 ma-0 pa-0  ">
                                    <span class="black--text text-caption ml-5" style="white-space: nowrap;">DIAGNÓSTICO
                                        PRE SOP:</span>
                                    <v-sheet class="pa-1 rounded-lg text-center mt-0 ml-4" color="grey lighten-3"
                                        elevation="1" style="width: auto; min-width: 80px; height: 30px;">
                                        {{ resultado }}
                                    </v-sheet>
                                </v-col>
                                <v-col cols="4" class="d-flex align-center gap-2 ma-0 pa-0">
                                    <span class="black--text text-caption ml-5">CIRUGIA PROPUESTA:</span>
                                    <v-sheet class="pa-1 rounded-lg text-center mt-0 ml-4" color="grey lighten-3"
                                        elevation="1" style="width: auto; min-width: 80px; height: 30px;">
                                        {{ resultado }}
                                    </v-sheet>
                                </v-col>
                                <v-col cols="4" class="d-flex align-center gap-2 ma-0 pa-0" style="flex-wrap: wrap;">
                                    <span class="black--text text-caption ml-5">
                                        DIAGNÓSTICO POST SOP:
                                    </span>
                                    <v-sheet class="pa-1 rounded-lg text-center mt-0 ml-4" color="grey lighten-3"
                                        elevation="1" style="width: auto; min-width: 80px; height: 30px;">
                                        {{ resultado }}
                                    </v-sheet>
                                </v-col>
                            </v-row>
                        </v-col>


                        <!-- Diagnosticos -->
                        <v-col cols="12">
                            <Diagnosticos :form="form" formKey="Diagnosticos" />
                            <div class="red--text text-caption ml-3" v-if="form.errors.has('Diagnosticos')"
                                v-html="form.errors.get('Diagnosticos')"></div>
                        </v-col>
                        <v-col cols="12">
                            <v-row align="center">
                                <!-- Título -->
                                <v-col cols="4" class="d-flex align-center gap-2 ma-0 pa-0  ">
                                    <span class="black--text text-caption ml-5" style="white-space: nowrap;">CIRUJIA REALIZADA:</span>
                                    <v-sheet class="pa-1 rounded-lg text-center mt-0 ml-4" color="grey lighten-3"
                                        elevation="1" style="width: auto; min-width: 80px; height: 30px;">
                                        {{ resultado }}
                                    </v-sheet>
                                </v-col>
                            </v-row>
                        </v-col>
                        <!-- Procedimientos -->
                        <v-col cols="12">
                            <Procedimientos :form="form" formKey="Procedimientos" />
                            <div class="red--text text-caption ml-3" v-if="form.errors.has('Procedimientos')"
                                v-html="form.errors.get('Procedimientos')"></div>
                        </v-col>

                        <!-- Drenajes -->
                        <v-col cols="12">
                            <Drenajes :form="form" formKey="Drenajes" :tiposDrenaje="tiposDrenaje" />
                            <div class="red--text text-caption ml-3" v-if="form.errors.has('Drenajes')"
                                v-html="form.errors.get('Drenajes')"></div>
                                
                        </v-col>
                    </v-row>
                </v-col>
                <v-col cols="12" md="6">
                    <v-row>
                        <!-- HallazgosQuirurgicos -->
                        <v-col cols="12">
                            <v-textarea dense outlined rows="3" label="Hallazgos quirúrgico"
                                v-model="form.HallazgosQuirurgicos" hide-details="auto"
                                :error="form.errors.has('HallazgosQuirurgicos')"
                                :error-messages="form.errors.get('HallazgosQuirurgicos')"></v-textarea>
                        </v-col>
                        <!-- ProcedimientoQuirurgico -->
                        <v-col cols="12">
                            <v-textarea dense outlined rows="3" label="Procedimiento quirúrgico"
                                v-model="form.ProcedimientoQuirurgico" hide-details="auto"
                                :error="form.errors.has('ProcedimientoQuirurgico')"
                                :error-messages="form.errors.get('ProcedimientoQuirurgico')"></v-textarea>
                        </v-col>
                        <!-- IdTipoRecuentoGasa -->
                        <v-col cols="12">
                            <v-select dense outlined :items="tiposRecuentoGasas" label="Recuento de gasas"
                                v-model="form.IdTipoRecuentoGasa" hide-details="auto"
                                :error="form.errors.has('IdTipoRecuentoGasa')"
                                :error-messages="form.errors.get('IdTipoRecuentoGasa')" @change="() => {
                                    form.RecuentoGasasObservacion = null
                                }"></v-select>
                        </v-col>
                        <!-- RecuentoGasasObservacion -->
                        <v-col cols="12" v-if="form.IdTipoRecuentoGasa==2">
                            <v-textarea dense outlined rows="1" label="Observación de recuento de gasas"
                                v-model="form.RecuentoGasasObservacion" hide-details="auto"
                                :error="form.errors.has('RecuentoGasasObservacion')"
                                :error-messages="form.errors.get('RecuentoGasasObservacion')"></v-textarea>
                        </v-col>
                        <!-- TieneMuestraQuirurgica -->
                        <v-col cols="12">
                            <v-switch dense class="v-custom-switch" label="Tiene muestra quirúrgica"
                                v-model="form.TieneMuestraQuirurgica" hide-details="auto"
                                :error="form.errors.has('TieneMuestraQuirurgica')"
                                :error-messages="form.errors.get('TieneMuestraQuirurgica')"></v-switch>
                        </v-col>
                        <!-- Observaciones -->
                        <v-col cols="12">
                            <v-textarea dense outlined rows="3" label="Observaciones" v-model="form.Observaciones"
                                hide-details="auto" :error="form.errors.has('Observaciones')"
                                :error-messages="form.errors.get('Observaciones')"></v-textarea>
                        </v-col>
                    </v-row>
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

            <v-btn color="info" @click="generateDoc()" v-if="!form.IdDocumento" :loading="generating">
                Generar
            </v-btn>
            <v-btn color="info" @click="showDoc()" v-if="form.IdDocumento" :loading="generating">
                Documento
            </v-btn>

            <v-btn color="success" @click="onUpdate()" :loading="saving"
                v-if="form.IdReporteCirujano && !form.IdDocumento">Actualizar</v-btn>

            <v-btn color="cqx" @click="onSave()" :loading="saving" v-if="!form.IdReporteCirujano">Guardar</v-btn>
        </v-card-actions>
    </v-card>
</template>

<script>
import Diagnosticos from '../ReporteCirujano/Diagnosticos.vue'
import Procedimientos from '../ReporteCirujano/Procedimientos.vue'
import Drenajes from '../ReporteCirujano/Drenajes.vue'
import { mapState } from 'vuex'
export default {
    components: {
        Diagnosticos,
        Procedimientos,
        Drenajes,
    },

    data() {
        return {
            title: 'Reporte Cirujano',
            apiResource: '/cqx/reporte-cirujano',
            saving: false,

            form: new Form({
                IdReporteCirujano: null,
                IdProgramacion: null,
                HallazgosQuirurgicos: null,
                ProcedimientoQuirurgico: null,
                IdTipoRecuentoGasa: null,
                RecuentoGasasObservacion: null,
                TieneMuestraQuirurgica: false,
                Observaciones: null,
                Diagnosticos: [],
                Procedimientos: [],
                Drenajes: [],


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
        })
    },

    watch: {
        'reporteCirujano': {
            deep: true,
            immediate: true,
            handler(value) {
                if(value?.IdReporteCirujano) {
                    this.form.fill(value)
                } else {
                    this.form.reset()
                    this.form.IdProgramacion = this.programacion.IdProgramacion
                }
            },
        }
    },

    methods: {
        signDoc() {
            this.$refs.Firma.open(this.form.IdDocumento)
        },

        async generateDoc(){
            try {
                this.generating = true
                const {data} = await this.form.get(`${this.apiResource}/${this.form.IdReporteCirujano}/generate`)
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

        async onSave() {
            this.form.IdProgramacion = this.programacion.IdProgramacion
            try {
                this.saving = true
                const {data} = await this.form.post(`${this.apiResource}`)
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
                const {data} = await this.form.put(`${this.apiResource}/${this.form.IdReporteCirujano}`)
                this.$store.commit('cqx/atencion/SET_REPORTE_CIRUJANO', data.data)
                this.$toast('success', 'Reporte Cirujano actualizado correctamente');
            } catch (error) {
                console.error(error)
            } finally {
                this.saving = false
            }
        }
    }
}
</script>

<style scoped>
.v-custom-switch {
    margin-top: 0;
}
</style>