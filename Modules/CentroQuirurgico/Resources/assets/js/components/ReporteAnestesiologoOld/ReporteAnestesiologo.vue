<template>
    <v-dialog
        v-model="dialog"
        scrollable
        width="700"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card outlined :loading="loadingReporte">
            <v-card-title>
                <v-icon left>{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-1">
                <v-row>
                    <!-- DatosPaciente -->
                    <v-col cols="12">
                        <Paciente ref="Paciente" :paciente="solicitudSop.Paciente" :loading="loadingSolicitudSop"/>
                    </v-col>

                    <!-- DiagnosticosPreSop -->
                    <v-col cols="12">
                        <Diagnosticos
                            title="DIAGNÓSTICOS PRE SOP"
                            :form="solicitudSop"
                            dxKey="Diagnosticos"
                            cirugiasKey="Cirugias"
                            :readonly="true"
                        />
                    </v-col>

                    <!-- CirugiasPropuestas -->
                    <v-col cols="12">
                        <Cirugias
                            title="CIRUGIAS PROPUESTAS"
                            :form="solicitudSop"
                            cirugiasKey="Cirugias"
                            dxKey="Diagnosticos"
                            :readonly="true"
                        />
                    </v-col>

                    <!-- FechaInicioAnestesia -->
                    <v-col cols="12" sm="6">
                        <v-text-field dense outlined
                            type="datetime-local"
                            label="Anestesia - Inicio"
                            v-model="form.FechaInicioAnestesia"
                            hide-details="auto"
                            :error="form.errors.has('FechaInicioAnestesia')"
                            :error-messages="form.errors.get('FechaInicioAnestesia')"
                        ></v-text-field>
                    </v-col>

                    <!-- FechaFinAnestesia -->
                    <v-col cols="12" sm="6">
                        <v-text-field dense outlined
                            type="datetime-local"
                            label="Anestesia - Fin"
                            v-model="form.FechaFinAnestesia"
                            hide-details="auto"
                            :error="form.errors.has('FechaFinAnestesia')"
                            :error-messages="form.errors.get('FechaFinAnestesia')"
                        ></v-text-field>
                    </v-col>

                    <!-- FechaInicioCirugia -->
                    <v-col cols="12" sm="6">
                        <v-text-field dense outlined
                            type="datetime-local"
                            label="Cirugía - Inicio"
                            v-model="form.FechaInicioCirugia"
                            hide-details="auto"
                            :error="form.errors.has('FechaInicioCirugia')"
                            :error-messages="form.errors.get('FechaInicioCirugia')"
                        ></v-text-field>
                    </v-col>

                    <!-- FechaFinCirugia -->
                    <v-col cols="12" sm="6">
                        <v-text-field dense outlined
                            type="datetime-local"
                            label="Cirugía - Fin"
                            v-model="form.FechaFinCirugia"
                            hide-details="auto"
                            :error="form.errors.has('FechaFinCirugia')"
                            :error-messages="form.errors.get('FechaFinCirugia')"
                        ></v-text-field>
                    </v-col>

                    <!-- DiagnosticosPostSop -->
                    <v-col cols="12">
                        <Diagnosticos
                            title="DIAGNÓSTICOS POST SOP"
                            :form="form"
                            dxKey="DiagnosticosPostSop"
                            cirugiasKey="CirugiasRealizadas"
                        />
                        <div class="red--text text-caption ml-3"
                            v-if="form.errors.has('DiagnosticosPostSop')"
                            v-html="form.errors.get('DiagnosticosPostSop')"
                        ></div>
                    </v-col>

                    <!-- CirugiasRealizadas -->
                    <v-col cols="12">
                        <Cirugias
                            title="CIRUGIAS REALIZADAS"
                            :form="form"
                            cirugiasKey="CirugiasRealizadas"
                            dxKey="DiagnosticosPostSop"
                        />
                        <div class="red--text text-caption ml-3"
                            v-if="form.errors.has('CirugiasRealizadas')"
                            v-html="form.errors.get('CirugiasRealizadas')"
                        ></div>
                    </v-col>

                    <!-- UltimoAnestEnSala -->
                    <v-col cols="12" class="d-flex">
                        <span class="font-weight-bold pt-1 ml-3">¿Fue usted el último anestesiólogo en la sala?</span>
                        <div style="width: 100px;" class="ml-2">
                            <v-switch dense outlined
                                class="custom-switch"
                                :label="form.UltimoAnestEnSala? 'SI': 'NO'"
                                v-model="form.UltimoAnestEnSala"
                                hide-details="auto"
                                :error="form.errors.has('UltimoAnestEnSala')"
                                :error-messages="form.errors.get('UltimoAnestEnSala')"
                            ></v-switch>
                        </div>
                    </v-col>

                    <!-- IdUltimoAnestesiologo -->
                    <v-col cols="12" class="d-flex">
                        <v-autocomplete dense outlined
                            :items="medicos"
                            label="Ultimo Anestesiólogo"
                            v-model="form.IdUltimoAnestesiologo"
                            hide-details="auto"
                            :error="form.errors.has('IdUltimoAnestesiologo')"
                            :error-messages="form.errors.get('IdUltimoAnestesiologo')"
                        ></v-autocomplete>
                    </v-col>

                    <!-- IdTipoAnestesiaAplicada -->
                    <v-col cols="12" sm="6">
                        <v-select dense outlined
                            :items="meta.tiposAnestesia"
                            label="Anestesia aplicada"
                            v-model="form.IdTipoAnestesiaAplicada"
                            hide-details="auto"
                            :error="form.errors.has('IdTipoAnestesiaAplicada')"
                            :error-messages="form.errors.get('IdTipoAnestesiaAplicada')"
                        ></v-select>
                    </v-col>

                    <!-- OtraAnestesiaAplicada -->
                    <v-col cols="12" sm="6">
                        <v-textarea dense outlined
                            rows="1"
                            :items="meta.tiposAnestesia"
                            label="Otra anestesia aplicada"
                            v-model="form.OtraAnestesiaAplicada"
                            hide-details="auto"
                            :error="form.errors.has('OtraAnestesiaAplicada')"
                            :error-messages="form.errors.get('OtraAnestesiaAplicada')"
                        ></v-textarea>
                    </v-col>

                    <!-- Grafica -->
                    <v-col cols="12" sm="3">
                        <v-btn-toggle dense>
                            <v-btn :class="{ 'primary': !!form.Grafica }">
                                GRAFICA
                            </v-btn>
                            <v-btn class="primary" @click="openUploadGrafica()" v-if="!form.Grafica">
                                <v-icon class="white--text" dark>mdi-cloud-upload</v-icon>
                            </v-btn>
                            <v-btn class="primary" @click="deleteUploadGrafica()" v-else>
                                <v-icon class="white--text" dark>mdi-delete</v-icon>
                            </v-btn>
                        </v-btn-toggle>

                        <div class="red--text text-caption ml-3"
                            v-if="form.errors.has('Grafica')"
                            v-html="form.errors.get('Grafica')"
                        ></div>
                    </v-col>

                    <!-- Balance -->
                    <v-col cols="12" sm="3">
                        <v-text-field dense outlined
                            rows="1"
                            :items="meta.tiposAnestesia"
                            label="Balance"
                            v-model="form.Balance"
                            hide-details="auto"
                            :error="form.errors.has('Balance')"
                            :error-messages="form.errors.get('Balance')"
                        ></v-text-field>
                    </v-col>

                     <!-- IdTipoRecuentoGasa-->
                     <v-col cols="12" sm="6">
                        <v-select dense outlined
                            :items="meta.tiposRecuentoGasa"
                            label="Recuento de Gasas"
                            v-model="form.IdTipoRecuentoGasa"
                            hide-details="auto"
                            :error="form.errors.has('IdTipoRecuentoGasa')"
                            :error-messages="form.errors.get('IdTipoRecuentoGasa')"
                            @change="() => {
                                form.RecuentoGasasObservacion = null
                            }"
                        ></v-select>
                    </v-col>

                    <!-- RecuentoGasasObservacion -->
                    <v-col cols="12" v-if="form.IdTipoRecuentoGasa==2">
                        <v-textarea dense outlined rows="1"
                            label="Observacion de Recuento de Gasas"
                            v-model="form.RecuentoGasasObservacion"
                            hide-details="auto"
                            :error="form.errors.has('RecuentoGasasObservacion')"
                            :error-messages="form.errors.get('RecuentoGasasObservacion')"
                        ></v-textarea>
                    </v-col>

                     <!-- Drenajes -->
                     <v-col cols="12">
                        <Drenajes
                            :tiposDrenaje="meta.tiposDrenaje"
                            :form="form"
                            formKey="Drenajes"
                        />
                        <div class="red--text text-caption ml-3"
                            v-if="form.errors.has('Drenajes')"
                            v-html="form.errors.get('Drenajes')"
                        ></div>
                    </v-col>

                    <!-- Induccion -->
                    <v-col cols="12" sm="6">
                        <v-textarea dense outlined rows="1"
                            label="Inducción"
                            v-model="form.Induccion"
                            hide-details="auto"
                            :error="form.errors.has('Induccion')"
                            :error-messages="form.errors.get('Induccion')"
                        ></v-textarea>
                    </v-col>

                    <!-- Mantenimiento -->
                    <v-col cols="12" sm="6">
                        <v-textarea dense outlined rows="1"
                            label="Mantenimiento"
                            v-model="form.Mantenimiento"
                            hide-details="auto"
                            :error="form.errors.has('Mantenimiento')"
                            :error-messages="form.errors.get('Mantenimiento')"
                        ></v-textarea>
                    </v-col>

                    <!-- RecuperacionPostAnestesica -->
                    <v-col cols="12" sm="6">
                        <v-textarea dense outlined rows="1"
                            label="Recuperación Post Anestésica"
                            v-model="form.RecuperacionPostAnestesica"
                            hide-details="auto"
                            :error="form.errors.has('RecuperacionPostAnestesica')"
                            :error-messages="form.errors.get('RecuperacionPostAnestesica')"
                        ></v-textarea>
                    </v-col>

                    <!-- CondicionAbandonarSop -->
                    <v-col cols="12" sm="6">
                        <v-textarea dense outlined rows="1"
                            label="Condición al abandonar SOP"
                            v-model="form.CondicionAbandonarSop"
                            hide-details="auto"
                            :error="form.errors.has('CondicionAbandonarSop')"
                            :error-messages="form.errors.get('CondicionAbandonarSop')"
                        ></v-textarea>
                    </v-col>

                    <!-- Indicaciones -->
                    <v-col cols="12">
                        <v-textarea dense outlined rows="2"
                            label="Indicaciones"
                            v-model="form.Indicaciones"
                            hide-details="auto"
                            :error="form.errors.has('Indicaciones')"
                            :error-messages="form.errors.get('Indicaciones')"
                        ></v-textarea>
                    </v-col>

                    <!-- IdDestinoPaciente -->
                    <v-col cols="12">
                        <v-select dense outlined
                            :items="meta.destinosPaciente"
                            label="Destino del paciente"
                            v-model="form.IdDestinoPaciente"
                            hide-details="auto"
                            :error="form.errors.has('IdDestinoPaciente')"
                            :error-messages="form.errors.get('IdDestinoPaciente')"
                            @change="() => {
                                form.IdServicioDestino = null
                                form.OtroDestinoPaciente = null
                            }"
                        ></v-select>
                    </v-col>
                    <!-- IdServicioDestino -->
                    <v-col cols="12" v-if="form.IdDestinoPaciente==4">
                        <v-autocomplete dense outlined
                            :items="serviciosHos"
                            label="Servicio de destino"
                            v-model="form.IdServicioDestino"
                            hide-details="auto"
                            :error="form.errors.has('IdServicioDestino')"
                            :error-messages="form.errors.get('IdServicioDestino')"
                        ></v-autocomplete>
                    </v-col>
                    <!-- OtroDestinoPaciente -->
                    <v-col cols="12" v-if="form.IdDestinoPaciente==5">
                        <v-textarea dense outlined
                            rows="1"
                            label="Otro destino del paciente"
                            v-model="form.OtroDestinoPaciente"
                            hide-details="auto"
                            :error="form.errors.has('OtroDestinoPaciente')"
                            :error-messages="form.errors.get('OtroDestinoPaciente')"
                        ></v-textarea>
                    </v-col>
                </v-row>
            </v-card-text>

            <v-card-actions>
                <v-btn text class="warning"
                    @click="goReporte()"
                    v-if="form.IdReporteAc"
                >
                    <v-icon class="mr-1">mdi-file-pdf-box</v-icon>
                    Reporte
                </v-btn>

                <v-spacer />
                <v-btn text class="primary"
                    v-if="action=='create'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Agregar
                </v-btn>
                <v-btn text class="success"
                    v-if="action=='edit'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Modificar
                </v-btn>
                <v-btn text class="error"
                    v-if="action=='delete'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Eliminar
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>

import { mapState } from 'vuex'

import Diagnosticos from './Diagnosticos.vue';
import Cirugias from './Cirugias.vue';
import Paciente from './Paciente.vue';
import Drenajes from './Drenajes.vue';

export default {
    components: {
        Diagnosticos,
        Cirugias,
        Paciente,
        Drenajes,
    },

    data() {
        return {
            icon: 'mdi-table',
            title: 'CQX - REPORTE ANESTESIÓLOGO',
            apiResource: '/cqx/reportes-anestesiologicos',
            apiMeta: '/common/cqx/reporte-anestesiologo/meta',
            dialog: false,
            saving: false,
            loading: false,


            form: new Form({
                IdReporteAc: null,
                IdSolicitudSop: null,

                FechaInicioAnestesia: null,
                FechaFinAnestesia: null,
                FechaInicioCirugia: null,
                FechaFinCirugia: null,

                UltimoAnestEnSala: false,
                IdUltimoAnestesiologo: null,
                IdTipoAnestesiaAplicada: null,

                OtraAnestesiaAplicada: null,

                Grafica: null,
                Balance: null,
                IdTipoRecuentoGasa: null,
                RecuentoGasasObservacion: null,
                Drenajes: [],

                Induccion: null,
                Mantenimiento: null,
                RecuperacionPostAnestesica: null,
                CondicionAbandonarSop: null,
                Indicaciones: null,
                IdDestinoPaciente: null,
                IdServicioDestino: null,
                OtroDestinoPaciente: null,

                DiagnosticosPreSop: [],
                CirugiasPropuestas: [],
                DiagnosticosPostSop: [],
                CirugiasRealizadas: [],

                // relaciones
                DiagnosticoPreSop: null,
                DiagnosticoPostSop: null,
                CirugiaRealizada: null,
            }),

            action: null,

            meta: {
                tiposAnestesia: [],
                tiposRecuentoGasa: [],
                tiposDrenaje: [],
                destinosPaciente: [],
            },
            loadingMeta: false,
            loadedMeta: false,

            loadingSolicitudSop: false,
            loadingReporte: false,
            paciente: {},

            solicitudSop: new Form({
                IdSolicitudSop: null,
                Diagnosticos: [],
                Cirugias: [],
                Paciente: {},
            }),

            calculating: false,
        }
    },

    computed: {
        readonly() {
            return ['delete', 'show'].includes(this.action)
        },

        ...mapState({
            medicos: state => state.repo.maestras.medicos,
            servicios: state => state.repo.maestras.servicios,
        }),

        serviciosHos() {
            return this.servicios.filter(s => s.IdTipoServicio==3)
        }
    },

    methods: {

        goReporte() {
            // abrir el reporte en una nueva pestaña
            const url = `/cqx/reportes-anestesiologicos/${this.form.IdReporteAc}/reporte`
            window.open(url, '_blank')
        },

        deleteUploadGrafica() {
            this.form.Grafica = null
        },

        openUploadGrafica() {
            // agrir un dialogo para subir un pdf de forma programatica (generado el input file y simulando el click)
            const input = document.createElement('input')
            input.type = 'file'
            input.style.display = 'none'
            // input.accept = 'application/pdf'
            input.accept = 'image/*'

            document.body.appendChild(input)
            input.click()

            const vm = this
            input.onchange = (e) => {
                const file = e.target.files[0]
                var reader = new FileReader();
                reader.onload = function(event) {
                    const contenidoBase64 = event.target.result;
                    vm.form.Grafica = contenidoBase64
                    document.body.removeChild(input);
                };
                // Leer el archivo como base64
                reader.readAsDataURL(file);
            }

        },

        handleBuscarDiagnostico(data) {
            this.form.IdDiagnosticoPostSop = data.IdDiagnostico
            this.form.DiagnosticoPostSop = `${data.Codigo} - ${data.Descripcion}`
        },

        handleBuscarServicio(data) {
            this.form.IdCirugiaRealizada = data.IdProducto
            this.form.CirugiaRealizada = `${data.Codigo} - ${data.Nombre}`
        },

        async open({action, item=null}) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action

            if(!this.loadedMeta) this.getMeta()

            // cargar datos de la solicitud

            if(this.action!=='create'){
                const reporteAc = await this.getReporteAc(item.IdReporteAc)
                if(reporteAc) {
                    this.solicitudSop.fill(reporteAc.InfoSolicitudSop)
                    delete reporteAc.InfoSolicitudSop

                    const reporteAcTmp = reporteAc
                    reporteAcTmp.FechaInicioAnestesia = reporteAc.FechaInicioAnestesia? this.$moment(reporteAc.FechaInicioAnestesia).format('YYYY-MM-DDTHH:mm'): null
                    reporteAcTmp.FechaFinAnestesia = reporteAc.FechaFinAnestesia? this.$moment(reporteAc.FechaFinAnestesia).format('YYYY-MM-DDTHH:mm'): null
                    reporteAcTmp.FechaInicioCirugia = reporteAc.FechaInicioCirugia? this.$moment(reporteAc.FechaInicioCirugia).format('YYYY-MM-DDTHH:mm'): null
                    reporteAcTmp.FechaFinCirugia = reporteAc.FechaFinCirugia? this.$moment(reporteAc.FechaFinCirugia).format('YYYY-MM-DDTHH:mm'): null
                    this.form.fill(reporteAcTmp)
                }
            }else {
                // await this.getSolicitudSop(item.IdSolicitudSop)
                // this.form.IdSolicitudSop = this.solicitudSop.IdSolicitudSop
                await this.calReport(item.IdProgramacion)
                this.form.IdSolicitudSop = this.solicitudSop.IdSolicitudSop
            }
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },

        async calReport(IdProgramacion) {
            try {
                this.calculating = true
                const params = {
                    IdProgramacion: IdProgramacion
                }
                const {data} = await this.form.get(`${this.apiResource}/calc/report`, {params})
            } catch (error) {
                this.$toast('error', 'Error al calcular los datos del reporte')
            } finally {
                this.calculating = false
            }
        },

        async getSolicitudSop(IdSolicitudSop) {
            this.solicitudSop.clear()
            this.solicitudSop.reset()
            try {
                this.loadingSolicitudSop = true
                const {data} = await this.form.get(`/cqx/solicitudes-sop/${IdSolicitudSop}`)
                this.solicitudSop.fill(data.data)
            } catch (error) {
                this.$toast('error', 'Error al obtener los datos de la solicitud SOP')
            } finally {
                this.loadingSolicitudSop = false
            }
        },

        async getReporteAc(IdReporteAc) {
            try {
                this.loadingReporte = true
                const {data} = await this.form.get(`${this.apiResource}/${IdReporteAc}`)
                return data.data
            } catch (error) {
                this.$toast('error', 'Error al obtener los datos del reporte anestesiólogo')
                return null
            } finally {
                this.loadingReporte = false
            }
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaReporteAnestesiologo',
                }
                const {data} = await this.form.get('/cqx/common', {params})
                this.meta = data.data
                this.loadedMeta = true
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener los meta datos')
            } finally {
                this.loadingMeta = false
            }
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdReporteAc}`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Reporte Anestesiólogo registrado!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Reporte Anestesiólogo actualizado!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Reporte Anestesiólogo eliminado!')
                    this.$emit('submited', { action: this.action, item: this.form.data(), index: this.itemIndex })
                }
                this.close()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },
    }
}
</script>

<style scoped>

    .custom-switch {
        margin-top: 0px;
    }

    .custom-switch >>> label {
        margin-bottom: 0px;
    }

</style>
