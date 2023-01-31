<template>
    <v-dialog
        v-model="dialog"
        scrollable width="600"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card outlined>
            <v-card-title>
                <v-icon left>{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="closeForm()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row>
                    <!-- FechaSolicitud -->
                    <v-col cols="12">
                        <v-text-field dense
                            type="datetime-local"
                            label="Fecha Solicitud"
                            v-model="form.FechaSolicitud"
                            hide-details="auto"
                            :error="form.errors.has('FechaSolicitud')"
                            :error-messages="form.errors.get('FechaSolicitud')"
                            disabled
                        ></v-text-field>
                    </v-col>

                    <!-- IdEspecialidadSolicitante -->
                    <v-col cols="12">
                        <v-autocomplete dense
                            :items="meta.especialidades"
                            label="Especialidad Solicitante"
                            v-model="form.IdEspecialidadSolicitante"
                            hide-details="auto"
                            :error="form.errors.has('IdEspecialidadSolicitante')"
                            :error-messages="form.errors.get('IdEspecialidadSolicitante')"
                            @change="changeEspecialidadS()"
                        ></v-autocomplete>
                    </v-col>

                    <!-- IdMedicoSolicitante -->
                    <v-col cols="12">
                        <v-autocomplete dense
                            :items="_medicos"
                            label="Medico Solicitante"
                            v-model="form.IdMedicoSolicitante"
                            hide-details="auto"
                            :error="form.errors.has('IdMedicoSolicitante')"
                            :error-messages="form.errors.get('IdMedicoSolicitante')"
                            :loading="loadingMedicos"
                        ></v-autocomplete>
                    </v-col>

                    <!-- IdEspecialidadSolicitada -->
                    <v-col cols="12">
                        <v-autocomplete dense
                            :items="meta.especialidades"
                            label="Especialidad Solicitada"
                            v-model="form.IdEspecialidadSolicitada"
                            hide-details="auto"
                            :error="form.errors.has('IdEspecialidadSolicitada')"
                            :error-messages="form.errors.get('IdEspecialidadSolicitada')"
                        ></v-autocomplete>
                    </v-col>

                    <!-- IdMotivoInterconsulta -->
                    <v-col cols="12">
                        <v-select dense
                            :items="meta.motivosInterconsulta"
                            label="Motivo de Interconsulta"
                            v-model="form.IdMotivoInterconsulta"
                            hide-details="auto"
                            :error="form.errors.has('IdMotivoInterconsulta')"
                            :error-messages="form.errors.get('IdMotivoInterconsulta')"
                        ></v-select>
                    </v-col>

                    <!-- Resumen -->
                    <v-col cols="12">
                        <v-textarea dense rows="3" outlined
                            label="Resumen"
                            v-model="form.Resumen"
                            hide-details="auto"
                            :error="form.errors.has('Resumen')"
                            :error-messages="form.errors.get('Resumen')"
                        ></v-textarea>
                    </v-col>

                    <!-- Diagnosticos -->
                    <v-col cols="12">
                        <InterconsultaDiagnosticos :form="form" :subclasificacionesDx="_subclasificacionesDx" :Tipo="1" />
                    </v-col>

                    <!-- <v-col cols="12">
                        <pre>
                            {{ form.data() }}
                        </pre>
                    </v-col> -->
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
                    Remover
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
            title: 'INTERCONSULTA - SOLICITUD',
            dialog: false,
            saving: false,
            form: new Form({
                IdInterconsulta: null,
                IdAtencion: null,
                IdPaciente: null,
                IdServicio: null,
                FechaSolicitud: this.$moment().format('YYYY-MM-DDTHH:mm'),

                IdEspecialidadSolicitante: null,
                IdMedicoSolicitante: null,
                IdEspecialidadSolicitada: null,
                Resumen: null,
                IdMotivoInterconsulta: null,
                diagnosticos: [],
            }),

            action: null,
            itemIndex: null,

            meta: {
                especialidades: [],
                motivosInterconsulta: [],
                subclasificacionesDx: [],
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

        _subclasificacionesDx() {
            return this.meta.subclasificacionesDx.filter(x => x.IdTipoServicio == this.IdTipoServicio)
        },

        _medicos() {
            const especialidad = this.meta.especialidades.find(x => x.value == this.form.IdEspecialidadSolicitante)
            if(especialidad){
                return especialidad.medicos
            }else {
                return []
            }
        },
    },

    methods: {
        changeEspecialidadS() {
            this.form.IdMedicoSolicitante = null
        },

        openForm({action, item=null, index=null}) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            this.itemIndex = index

            if(!this.loadedMeta) this.getMeta()

            if(action=='create'){
                this.form.IdAtencion = item.IdAtencion
                this.form.IdPaciente = item.IdPaciente
                this.form.IdServicio = item.IdServicio
            }else {
                this.form.fill(JSON.parse(JSON.stringify(item)))
            }
        },

        closeForm() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
            this.item = null
            this.itemIndex = null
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
                    service: 'getMetaInterconsultaSolicitudForm',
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
                    this.$toast('success', 'Interconsulta registrada!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Interconsulta actualizada!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Interconsulta eliminada!')
                    this.$emit('submited', { action: this.action, item: this.form.data(), index: this.itemIndex })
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
