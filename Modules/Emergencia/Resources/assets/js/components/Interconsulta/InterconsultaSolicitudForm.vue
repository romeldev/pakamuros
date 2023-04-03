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
                            @keyup.enter="changeFechaSolicitud"
                        ></v-text-field>
                    </v-col>

                    
                    <!-- IdEspecialidadSolicitante -->
                    <v-col cols="12">
                        <v-autocomplete dense
                            :items="especialidadesInterconsulta"
                            label="Especialidad Solicitante"
                            v-model="form.IdEspecialidadSolicitante"
                            hide-details="auto"
                            :error="form.errors.has('IdEspecialidadSolicitante')"
                            :error-messages="form.errors.get('IdEspecialidadSolicitante')"
                        ></v-autocomplete>
                    </v-col>

                    <!-- IdMedicoSolicitante -->
                    <v-col cols="12">
                        <v-autocomplete dense
                            :items="medicosEspecialidadSolicitante"
                            label="Medico Solicitante"
                            v-model="form.IdMedicoSolicitante"
                            hide-details="auto"
                            :error="form.errors.has('IdMedicoSolicitante')"
                            :error-messages="form.errors.get('IdMedicoSolicitante')"
                        ></v-autocomplete>
                    </v-col>

                    <!-- IdEspecialidadSolicitada -->
                    <v-col cols="12">
                        <v-autocomplete dense
                            :items="especialidadesProgramadas"
                            item-value="IdEspecialidad"
                            item-text="Nombre"
                            label="Especialidad Solicitada"
                            v-model="form.IdEspecialidadSolicitada"
                            hide-details="auto"
                            :error="form.errors.has('IdEspecialidadSolicitada')"
                            :error-messages="form.errors.get('IdEspecialidadSolicitada')"
                            :loading="loadingEspecialidadesProgramadas"
                        >
                            <template v-slot:item="{item}">
                                <template>
                                    <v-list-item-title>{{item.Nombre}}</v-list-item-title>
                                    <v-list-item-action>
                                        <span>{{item.Interconsultas}}/6</span>
                                    </v-list-item-action>
                                </template>
                            </template>
                        </v-autocomplete>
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
                        <InterconsultaDiagnosticos :form="form" :subclasificacionesDx="subClasificacionesDx" :Tipo="1" />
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
                    Remover
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import InterconsultaDiagnosticos from './InterconsultaDiagnosticos.vue'

import {mapState}  from 'vuex'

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
                IdAtencion: null,
                IdEvolucion: null,
                IdInterconsulta: null,
                IdPaciente: null,
                IdServicio: null,
                FechaSolicitud: null,

                IdEspecialidadSolicitante: null,
                IdMedicoSolicitante: null,
                IdEspecialidadSolicitada: null,
                Resumen: null,
                IdMotivoInterconsulta: null,
                Diagnosticos: [],
            }),

            action: null,
            itemIndex: null,

            meta: {
                motivosInterconsulta: [],
                subclasificacionesDx: [],
            },

            loadingMeta: false,
            loadedMeta: false,


            especialidadesProgramadas: [],
            loadingEspecialidadesProgramadas: false,
        }
    },

    computed: {
        readonly() {
            return this.action == 'delete'
        },

        ...mapState({
            especialidades: state => state.repo.maestras.especialidades,

            medicos: state => state.repo.maestras.medicos,

            motivosInterconsulta: state => state.repo.maestras.motivosInterconsulta,

            subClasificacionesDx: state => state.repo.maestras.subClasificacionesDx,
        }),


        especialidadesInterconsulta() {
            return this.especialidades.filter(especialidad => especialidad.MedicoNoMedico == 1)
        },

        medicosDelServicio() {
            return this.medicos.filter(medico => medico.Servicios.includes(this.form.IdServicio))
        },

        medicosEspecialidadSolicitante() {
            return this.medicos.filter(medico => medico.Especialidades.includes(this.form.IdEspecialidadSolicitante))
        },
    },

    methods: {
        async changeFechaSolicitud(e) {
            let fecha  = e.target.value
            if(fecha) {
                this.form.IdEspecialidadSolicitada = null
                this.getEspecialidadesProgramadas()
            }else {
                this.$toast('warning', 'Ingrese una fecha válida')
            }
        },

        changeEspecialidadS() {
            this.form.IdMedicoSolicitante = null
        },

        openForm({action, item=null, index=null}) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            this.itemIndex = index

            const itemTmp = JSON.parse(JSON.stringify(item));

            if(!this.loadedMeta) this.getMeta()

            if(action=='create'){
                this.form.IdEvolucion = itemTmp.IdEvolucion
                this.form.IdAtencion = itemTmp.IdAtencion
                this.form.IdPaciente = itemTmp.IdPaciente
                this.form.IdServicio = itemTmp.IdServicio
                this.form.FechaSolicitud = this.$moment().format('YYYY-MM-DDTHH:mm')
                // this.form.FechaSolicitud = this.$moment('2023-02-02 12:30').format('YYYY-MM-DDTHH:mm')
            }else {
                itemTmp.FechaSolicitud = this.$moment(itemTmp.FechaSolicitud).format('YYYY-MM-DDTHH:mm'),
                this.form.fill(itemTmp)
            }
            this.getEspecialidadesProgramadas()
        },

        closeForm() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
            this.item = null
            this.itemIndex = null
            this.especialidadesProgramadas = []
        },

        handleSelectDiagnostico(item) {
            // console.log('handleSelectDiagnostico', item)
            this.form.IdDiagnostico = item.IdDiagnostico
            this.form.Codigo = item.CodigoCIE10.trim()
            this.form.Diagnostico = item.Descripcion
            this.form.Tipo = 1 // Diagnosticos de solicitud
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

        async getEspecialidadesProgramadas() {
            try {
                this.especialidadesProgramadas = []
                this.loadingEspecialidadesProgramadas = true
                const params = {
                    fecha: this.$moment(this.form.FechaSolicitud).format('YYYY-MM-DD')
                }
                const {data} = await axios.get('/emergencia/interconsultas/especialidades/programadas', {params})

                this.especialidadesProgramadas = data.data.map(item => {
                    return {
                        ...item,
                        disabled: item.Interconsultas == 4
                    }
                })
            } catch (error) {
                console.log(error.message)
                this.$toast('error', 'No se pudo consultar las especialidades programadas')
            } finally {
                this.loadingEspecialidadesProgramadas = false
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
    }
}
</script>

<style>

</style>
