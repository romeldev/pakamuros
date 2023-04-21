<template>
    <v-dialog
        v-model="dialog"
        scrollable width="600"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card :loading="loading">
            <v-app-bar flat
                color="green"
                dark
                max-height="100"
            >
                <v-icon left>{{icon}}</v-icon>
                <v-app-bar-title>{{ title }}</v-app-bar-title>

                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>

                <template v-slot:extension>
                    <v-tabs align-with-title v-model="tab">
                        <v-tab href="#tab-respuesta">Respuesta</v-tab>
                        <v-tab href="#tab-general">General</v-tab>
                    </v-tabs>
                </template>
            </v-app-bar>

            <v-card-text class="pt-3">
                <v-tabs-items v-model="tab" class="py-3">
                    <v-tab-item value="tab-respuesta">
                        <v-row>
                            <!-- InfoSolicitud -->
                            <v-col cols="12">
                                <InfoSolicitud
                                    :Interconsulta="interconsulta"
                                />
                            </v-col>

                            <!-- Fecha -->
                            <v-col cols="6">
                                <v-text-field dense
                                    type="datetime-local"
                                    label="Fecha"
                                    v-model="form.FechaRespuesta"
                                    hide-details="auto"
                                    :error="form.errors.has('FechaRespuesta')"
                                    :error-messages="form.errors.get('FechaRespuesta')"
                                ></v-text-field>
                            </v-col>
                            <!-- IdTipoInterconsulta -->
                            <v-col cols="6">
                                <v-select dense
                                    :items="meta.tiposInterconsulta"
                                    label="Tipo Interconsulta"
                                    v-model="form.IdTipoInterconsulta"
                                    hide-details="auto"
                                    :error="form.errors.has('IdTipoInterconsulta')"
                                    :error-messages="form.errors.get('IdTipoInterconsulta')"
                                    @change="changeEspecialidadS()"
                                ></v-select>
                            </v-col>

                            <!-- Hallazgos -->
                            <v-col cols="12">
                                <v-textarea dense rows="3" outlined
                                    label="Hallazgos"
                                    v-model="form.Hallazgos"
                                    hide-details="auto"
                                    :error="form.errors.has('Hallazgos')"
                                    :error-messages="form.errors.get('Hallazgos')"
                                ></v-textarea>
                            </v-col>

                            <!-- Sugerencias -->
                            <v-col cols="12">
                                <v-textarea dense rows="3" outlined
                                    label="Sugerencias"
                                    v-model="form.Sugerencias"
                                    hide-details="auto"
                                    :error="form.errors.has('Sugerencias')"
                                    :error-messages="form.errors.get('Sugerencias')"
                                ></v-textarea>
                            </v-col>

                            <!-- IdMedicoSolicitado -->
                            <!-- <v-col cols="12">
                                <v-autocomplete dense
                                    :items="[]"
                                    label="Medico"
                                    v-model="form.IdMedicoSolicitado"
                                    hide-details="auto"
                                    :error="form.errors.has('IdMedicoSolicitado')"
                                    :error-messages="form.errors.get('IdMedicoSolicitado')"
                                ></v-autocomplete>
                            </v-col> -->
                            <!-- DiagnosticosRespuesta -->
                            <v-col cols="12">
                                <InterconsultaDiagnosticos :form="form" :subclasificacionesDx="subClasificacionesDx" :Tipo="2" />
                            </v-col>
                        </v-row>
                    </v-tab-item>

                    <v-tab-item value="tab-general">
                       <InfoGeneral
                            :Atencion="interconsulta.Atencion || {}"
                            :Paciente="interconsulta.Paciente || {}"
                            :Evolucion="interconsulta.Evolucion || {}"
                            :Estancia="interconsulta.Estancia"
                        />
                    </v-tab-item>
                </v-tabs-items>
            </v-card-text>

            <v-divider class="ma-0"></v-divider>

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
                    Remover
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import InfoGeneral from './InfoGeneral.vue'
import InfoSolicitud from './InfoSolicitud.vue'
import InterconsultaDiagnosticos from './InterconsultaDiagnosticos.vue'
import { mapState } from 'vuex'

export default {
    components: {
        InfoGeneral,
        InfoSolicitud,
        InterconsultaDiagnosticos,
    },

    props: {
        IdTipoServicio: { type: Number },
    },

    data() {
        return {
            tab: null,
            icon: 'mdi-handshake',
            title: 'INTERCONSULTA',
            dialog: false,
            saving: false,
            loading: false,
            form: new Form({
                IdInterconsulta: null,
                FechaRespuesta: null,
                IdMedicoSolicitado: null,
                Hallazgos: null,
                Sugerencias: null,
                IdTipoInterconsulta: null,
                Diagnosticos: [],
            }),

            interconsulta: {},

            action: null,
            itemIndex: null,

            meta: {
                tiposInterconsulta: [],
                subClasificacionesDx: [],
            },

            loadingMeta: false,
            loadedMeta: false,
        }
    },

    computed: {
        readonly() {
            return this.action == 'delete'
        },

        ...mapState({
            subClasificacionesDx: state => state.repo.maestras.subClasificacionesDx,
        }),
    },

    methods: {
        async open({action, item=null, index=null}) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            this.itemIndex = index

            if(!this.loadedMeta) this.getMeta()

            if(action=='create'){
                this.form.IdAtencion = item.IdAtencion
                this.form.IdPaciente = item.IdPaciente
                this.form.IdServicioS = item.IdServicioS
            }else {
                this.loading = true
                const {data} = await axios.get(`/common/interconsultas/${item.IdInterconsulta}/info`)
                this.interconsulta = data.data
                this.loading = false

                this.form.IdInterconsulta = this.interconsulta.IdInterconsulta
                this.form.FechaRespuesta = this.interconsulta.FechaRespuesta || this.$moment().format('YYYY-MM-DDTHH:mm')
                this.form.IdMedicoSolicitado = this.interconsulta.IdMedicoSolicitado
                this.form.Hallazgos = this.interconsulta.Hallazgos
                this.form.Sugerencias = this.interconsulta.Sugerencias
                this.form.IdTipoInterconsulta = this.interconsulta.IdTipoInterconsulta || 1  // Por defecto 1: PRESENCIAL
                this.form.Diagnosticos = this.interconsulta.Diagnosticos.filter(x => x.Tipo==2)
            }
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
            this.item = null
            this.itemIndex = null
            this.interconsulta = {}
        },

        handleSelectDiagnostico(item) {
            this.form.IdDiagnostico = item.IdDiagnostico
            this.form.Codigo = item.CodigoCIE10.trim()
            this.form.Diagnostico = item.Descripcion
            this.$refs.BuscarDiagnostico.close()
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaInterconsultaRespuestaForm',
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

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `/emergencia/interconsultas`: `/emergencia/interconsultas/${this.form.IdInterconsulta}`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Diagnostico registrado!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Diagnostico actualizado!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Diagnostico eliminado!')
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

<style>

</style>
