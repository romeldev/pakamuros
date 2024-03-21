<template>
    <v-dialog
        v-model="dialog"
        scrollable
        width="700"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card outlined>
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
                        <Paciente ref="Paciente" :paciente="paciente"/>
                    </v-col>

                    <!-- DiagnosticosPreSop -->
                    <v-col cols="12">
                        <Diagnosticos
                            title="DIAGNÓSTICOS PRE SOP"
                            :form="form"
                            dxKey="DiagnosticosPreSop"
                            cirugiasKey="CirugiasPropuestas"
                            :readonly="false"
                        />
                    </v-col>

                    <!-- CirugiasPropuestas -->
                    <v-col cols="12">
                        <Cirugias
                            title="CIRUGIAS PROPUESTAS"
                            :form="form"
                            cirugiasKey="CirugiasPropuestas"
                            dxKey="DiagnosticosPreSop"
                            :readonly="false"
                        />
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
                        <v-btn-toggle dense>
                            <v-btn>
                                BALANCE
                            </v-btn>
                            <v-btn class="warning">
                                <v-icon class="white--text" dark>mdi-cloud-upload</v-icon>
                            </v-btn>
                        </v-btn-toggle>

                        <div class="red--text text-caption ml-3"
                            v-if="form.errors.has('Balance')"
                            v-html="form.errors.get('Balance')"
                        ></div>
                    </v-col>

                     <!-- IdTipoRecuentoGasa Y RecuentoGasasObservacion-->
                     <v-col cols="12" sm="6">
                        <v-row>
                            <!-- IdTipoRecuentoGasa -->
                            <v-col cols="12">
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
                                <v-textarea dense outlined rows="3"
                                    label="Recuento de Gasas (observación)"
                                    v-model="form.RecuentoGasasObservacion"
                                    hide-details="auto"
                                    :error="form.errors.has('RecuentoGasasObservacion')"
                                    :error-messages="form.errors.get('RecuentoGasasObservacion')"
                                ></v-textarea>
                            </v-col>
                        </v-row>
                    </v-col>

                     <!-- Drenajes -->
                     <v-col cols="12" sm="6">
                        <v-row>
                            <!-- IdDrenajes -->
                            <v-col cols="12">
                                <v-select dense outlined
                                    multiple
                                    :items="meta.tiposDrenaje"
                                    label="Drenaje"
                                    v-model="form.IdDrenajes"
                                    hide-details="auto"
                                    :error="form.errors.has('IdDrenajes')"
                                    :error-messages="form.errors.get('IdDrenajes')"
                                ></v-select>
                            </v-col>

                            <!-- NroDrenajeTabular -->
                            <v-col cols="12" v-if="form.IdDrenajes.includes(1)">
                                <v-text-field dense outlined
                                    label="N° Drenaje Tabular"
                                    v-model="form.NroDrenajeTabular"
                                    hide-details="auto"
                                    :error="form.errors.has('NroDrenajeTabular')"
                                    :error-messages="form.errors.get('NroDrenajeTabular')"
                                ></v-text-field>
                            </v-col>

                            <!-- OtrosDrenajes -->
                            <v-col cols="12" v-if="form.IdDrenajes.includes(4)">
                                <v-textarea dense outlined
                                    rows="1"
                                    label="Otros drenajes"
                                    v-model="form.OtrosDrenajes"
                                    hide-details="auto"
                                    :error="form.errors.has('OtrosDrenajes')"
                                    :error-messages="form.errors.get('OtrosDrenajes')"
                                ></v-textarea>
                            </v-col>
                        </v-row>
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
                                form.OtroDestinoPaciente = null
                            }"
                        ></v-select>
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
                <v-spacer />
                <v-btn text color="primary"
                    v-if="action=='create'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Agregar
                </v-btn>
                <v-btn text color="success"
                    v-if="action=='edit'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Modificar
                </v-btn>
                <v-btn text color="error"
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

export default {
    components: {
        Diagnosticos,
        Cirugias,
        Paciente,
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
                UltimoAnestEnSala: false,
                IdUltimoAnestesiologo: null,
                IdTipoAnestesiaAplicada: null,
                Grafica: null,
                Balance: null,
                IdTipoRecuentoGasa: null,
                RecuentoGasasObservacion: null,
                IdDrenajes: [],
                NroDrenajeTabular: null,
                OtrosDrenajes: null,

                Induccion: null,
                Mantenimiento: null,
                RecuperacionPostAnestesica: null,
                CondicionAbandonarSop: null,
                Indicaciones: null,
                IdDestinoPaciente: null,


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


            paciente: {},
        }
    },

    computed: {
        readonly() {
            return ['delete', 'show'].includes(this.action)
        },

        ...mapState({
            medicos: state => state.repo.maestras.medicos,
        }),
    },

    methods: {

        deleteUploadGrafica() {
            this.form.Grafica = null
        },

        openUploadGrafica() {
            // agrir un dialogo para subir un pdf de forma programatica (generado el input file y simulando el click)
            const input = document.createElement('input')
            input.type = 'file'
            input.style.display = 'none'
            input.accept = 'application/pdf'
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

            if(!this.loadedMeta) await this.getMeta()

            if(this.action!=='create'){
                const itemTmp = JSON.parse(JSON.stringify(item))
                this.form.fill(itemTmp)
            }else {
                const solicitudSoap = await this.getSolicitudSop(item.IdSolicitudSop)

                if(solicitudSoap){

                    this.form.IdSolicitudSop = solicitudSoap.id

                    solicitudSoap.diagnosticos.forEach(dx => {
                        this.form.DiagnosticosPreSop.push({
                            IdDiagnostico: dx.IdDiagnostico,
                            Codigo: dx.CodigoCIE10,
                            Descripcion: dx.Descripcion
                        })
                    })

                    solicitudSoap.intervenciones.forEach(item => {
                        const dx = this.form.DiagnosticosPreSop.find(x => x.Codigo === item.CodigoCIE10)
                        this.form.CirugiasPropuestas.push({
                            IdProducto: item.IdProducto,
                            Codigo: item.Codigo,
                            Nombre: item.Descripcion,
                            IdDiagnostico: dx?.IdDiagnostico || null,
                            Tipo: item.tipo,
                        })
                    })

                    this.paciente = {
                        NumeroHistoria: solicitudSoap.NroDocumento,
                        NumeroArchivo: solicitudSoap.NroHistoriaClinica,
                        IdPaciente: solicitudSoap.paciente_id,
                        ApellidosNombres: solicitudSoap.paciente_text,
                        Edad: solicitudSoap.edad_text,
                    }
                }
            }
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },

        async getSolicitudSop(IdSolicitudSop) {
            try {
                this.loadingSolicitudSop = true
                const {data} = await this.form.get(`/cqx/sop/solicitud/${IdSolicitudSop}`)
                return data
            } catch (error) {
                this.$toast('error', 'Error al obtener los datos de la solicitud SOP')
                return null
            } finally {
                this.loadingSolicitudSop = false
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
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdReporteAnestesiologo}`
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
