<template>
    <v-dialog
        v-model="dialog"
        scrollable width="900"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card outlined>
            <v-card-title>
                <v-icon left>{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="closeForm()">
                    <v-icon color="red">mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">

                <v-row>
                    <v-col cols="12" sm="6">
                        <v-row>
                            <!-- Solicitud -->
                            <v-col cols="12">
                                <v-card outlined>
                                    <v-card-subtitle class="d-flex py-2">
                                        <v-icon left>mdi-file-document-outline</v-icon>
                                        SOLICITUD: {{ form.IdInterconsulta }}
                                    </v-card-subtitle>
                                    <v-card-text>
                                        <b>Especialidad:</b> {{ form.EspecialidadSolicitada }} <br>
                                        <b>Fecha:</b> {{ form.FechaSolicitud? $moment(form.FechaSolicitud).format('DD/MM/YYYY HH:mm'): '' }} <br>
                                        <b>Motivo:</b> {{ form.MotivoInterconsulta }} <br>
                                        <b>Resumen:</b> {{ form.Resumen }} <br>
                                        <b>Diagnósticos:</b><br>
                                        <ul v-if="item">
                                            <li v-for="(item, key) in item.Diagnosticos.filter(x => x.Tipo==1)" :key="key">
                                            {{ `${item.CodigoDiagnostico} - ${item.Diagnostico}`}}
                                            </li>
                                        </ul>
                                    </v-card-text>
                                </v-card>
                            </v-col>

                            <!-- FechaRespuesta -->
                            <v-col cols="12">
                                <v-text-field dense outlined clearable
                                    type="datetime-local"
                                    label="Fecha Respuesta"
                                    v-model="form.FechaRespuesta"
                                    hide-details="auto"
                                    :error="form.errors.has('FechaRespuesta')"
                                    :error-messages="form.errors.get('FechaRespuesta')"
                                    disabled
                                ></v-text-field>
                            </v-col>

                            <!-- IdMedicoSolicitado -->
                            <v-col cols="12">
                                <v-text-field dense outlined clearable
                                    label="Medico"
                                    v-model="form.MedicoSolicitado"
                                    hide-details="auto"
                                    :error="form.errors.has('IdMedicoSolicitado')"
                                    :error-messages="form.errors.get('IdMedicoSolicitado')"
                                    :loading="loadingMedicos"
                                    readonly
                                >
                                    <template slot="append">
                                        <BuscadorMedico btnText=""
                                            btnIcon @click:row="handleBuscadorMedico"
                                            :IdTipoServicio="1"
                                        />
                                    </template>
                                </v-text-field>
                            </v-col>

                            <!-- IdTipoInterconsulta -->
                            <v-col cols="12" sm="6">
                                <v-select dense outlined clearable
                                    :items="meta.tiposInterconsulta"
                                    label="Tipo"
                                    v-model="form.IdTipoInterconsulta"
                                    hide-details="auto"
                                    :error="form.errors.has('IdTipoInterconsulta')"
                                    :error-messages="form.errors.get('IdTipoInterconsulta')"
                                ></v-select>
                            </v-col>
                            <!-- Estado -->
                            <v-col cols="12" sm="6">
                                <v-select dense outlined clearable
                                    :items="meta.estadosInterconsulta"
                                    label="Estado"
                                    v-model="form.Estado"
                                    hide-details="auto"
                                    :error="form.errors.has('Estado')"
                                    :error-messages="form.errors.get('Estado')"
                                ></v-select>
                            </v-col>
                        </v-row>

                    </v-col>
                    <v-col cols="12" sm="6">
                        <v-row>
                            <!-- Hallazgos -->
                            <v-col cols="12">
                                <v-textarea dense rows="3" outlined clearable
                                    label="Hallazgos"
                                    v-model="form.Hallazgos"
                                    hide-details="auto"
                                    :error="form.errors.has('Hallazgos')"
                                    :error-messages="form.errors.get('Hallazgos')"
                                ></v-textarea>
                            </v-col>

                            <!-- Sugerencias -->
                            <v-col cols="12">
                                <v-textarea dense rows="3" outlined clearable
                                    label="Sugerencias"
                                    v-model="form.Sugerencias"
                                    hide-details="auto"
                                    :error="form.errors.has('Sugerencias')"
                                    :error-messages="form.errors.get('Sugerencias')"
                                ></v-textarea>
                            </v-col>

                            <!-- Diagnosticos -->
                            <v-col cols="12">
                                <InterconsultaDiagnosticos :form="form" :subclasificacionesDx="[]" :Tipo="2"  />
                            </v-col>
                        </v-row>
                    </v-col>
                </v-row>

            </v-card-text>

            <v-card-actions>
                <v-spacer />
                <v-btn text color="success"
                    v-if="action=='edit'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Guardar
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>

import InterconsultaDiagnosticos from './InterconsultaDiagnosticos.vue'

export default {
    components: {
        InterconsultaDiagnosticos,
    },

    props: {
        IdTipoServicio: { type: Number },
    },

    data() {
        return {
            icon: 'mdi-handshake',
            title: 'INTERCONSULTA - RESPUESTA',
            dialog: false,
            saving: false,
            form: new Form({
                IdInterconsulta: null,
                IdAtencion: null,
                IdEvolucion: null,
                IdPaciente: null,
                Estado: null,

                IdServicio: null,
                IdEspecialidadSolicitante: null,
                IdMedicoSolicitante: null,
                Resumen: null,
                IdMotivoInterconsulta: null,
                FechaSolicitud: null,

                IdEspecialidadSolicitada: null,
                IdMedicoSolicitado: null,
                FechaRespuesta: null,
                Hallazgos: null,
                Sugerencias: null,
                IdTipoInterconsulta: null,

                Diagnosticos: [],

                // Relaciones
                EstadoItem: null,
                EspecialidadSolicitante: null,
                MedicoSolicitante: null,
                EspecialidadSolicitada: null,
                MotivoInterconsulta: null,
                MedicoSolicitado: null,
                TipoInterconsulta: null,
            }),

            action: null,
            item: null,

            meta: {
                tiposInterconsulta: [],
                estadosInterconsulta: [],
            },
            loadingMeta: false,
            loadedMeta: false,

            medicos: [],
            loadingMedicos: false,
        }
    },

    computed: {
        readonly() {
            return this.action == 'delete'
        },

        // _subclasificacionesDx() {
        //     return this.subclasificacionesDx.filter(x => x.IdTipoServicio == this.IdTipoServicio)
        // },
    },

    methods: {
        handleBuscadorMedico(medico) {
            this.form.IdMedicoSolicitado = medico.IdMedico
            this.form.MedicoSolicitado = medico.ApellidosNombres
        },

        openForm({action, item=null}) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action

            this.item = item

            if(item){
                this.form.fill(JSON.parse(JSON.stringify(item)))
                if(item.Estado==1){
                    this.form.FechaRespuesta = this.$moment().format('YYYY-MM-DDTHH:mm')
                }else {
                    this.form.FechaRespuesta = this.$moment(item.FechaRespuesta).format('YYYY-MM-DDTHH:mm')
                }
                this.form.Diagnosticos = item.Diagnosticos.filter(x => x.Tipo == 2)
            }

            if(!this.loadedMeta) this.getMeta()
        },

        closeForm() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
            this.item = null
        },

        handleSelectDiagnostico(item) {
            // console.log('handleSelectDiagnostico', item)
            this.form.IdDiagnostico = item.IdDiagnostico
            this.form.Codigo = item.CodigoCIE10.trim()
            this.form.Diagnostico = item.Descripcion
            this.form.Tipo = 1 // diagnosticos de solicitud
            this.$refs.BuscarDiagnostico.closeForm()
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaInterconsultaForm',
                }
                const {data} = await this.form.get('/common', {params})
                this.meta = data
                this.loadedMeta = true
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false
            }
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = 'PUT'
                const url = `/common/interconsultas/${this.form.IdInterconsulta}/respuesta`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'edit'){
                    this.$toast('success', 'Respuesta guardada!')
                    this.$emit('submited', { action: this.action, item: data.data })
                }
                this.closeForm()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },

        async getMedicosPorServicio() {
            try {
                this.loadingMedicos = true
                this.medicos = []

                const items = await this.$store.dispatch('repo/main/medicosPorServicio', {
                    IdServicio: this.form.IdServicio
                })

                this.medicos = items.map( x => {
                    return {
                        value: x.IdMedico,
                        text: x.Empleado
                    }
                })
            } catch (error) {
                this.$toast('error', error.message)
                this.$toast('error', 'Ocurrió un error al cargar los medicos')
            } finally {
                this.loadingMedicos = false
            }
        },
    }
}
</script>

<style>

</style>
