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
                    <!-- FechaRespuesta -->
                    <v-col cols="12">
                        <v-text-field dense
                            type="datetime-local"
                            label="Fecha Respuesta"
                            v-model="form.FechaRespuesta"
                            hide-details="auto"
                            :error="form.errors.has('FechaRespuesta')"
                            :error-messages="form.errors.get('FechaRespuesta')"
                            disabled
                        ></v-text-field>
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
                            @change="changeEspecialidad()"
                            disabled
                        ></v-autocomplete>
                    </v-col>

                    <!-- IdMedicoSolicitado -->
                    <v-col cols="12">
                        <v-autocomplete dense
                            :items="_medicos"
                            label="Medico Solicitado"
                            v-model="form.IdMedicoSolicitado"
                            hide-details="auto"
                            :error="form.errors.has('IdMedicoSolicitado')"
                            :error-messages="form.errors.get('IdMedicoSolicitado')"
                            :loading="loadingMedicos"
                        ></v-autocomplete>
                    </v-col>

                    <!-- IdTipoInterconsulta -->
                    <v-col cols="12">
                        <v-select dense
                            :items="meta.tiposInterconsulta"
                            label="Tipo de Interconsulta"
                            v-model="form.IdTipoInterconsulta"
                            hide-details="auto"
                            :error="form.errors.has('IdTipoInterconsulta')"
                            :error-messages="form.errors.get('IdTipoInterconsulta')"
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

                    <!-- Diagnosticos -->
                    <v-col cols="12">
                        <InterconsultaDiagnosticos :form="form" :subclasificacionesDx="_subclasificacionesDx" :Tipo="2"  />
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
            title: 'INTERCONSULTA - RESPUESTA',
            dialog: false,
            saving: false,
            form: new Form({
                IdInterconsulta: null,
                Estado: null,
                FechaRespuesta: this.$moment().format('YYYY-MM-DDTHH:mm'),

                IdEspecialidadSolicitada: null,
                IdMedicoSolicitado: null,
                Hallazgos: null,
                Sugerencias: null,
                IdTipoInterconsulta: null,
                diagnosticos: [],
            }),

            action: null,
            itemIndex: null,

            meta: {
                especialidades: [],
                motivosInterconsulta: [],
                tiposInterconsulta: [],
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
            const especialidad = this.meta.especialidades.find(x => x.value == this.form.IdEspecialidadSolicitada)
            if(especialidad){
                return especialidad.medicos
            }else {
                return []
            }
        },
    },

    methods: {
        changeEspecialidad() {
            this.form.IdMedicoSolicitado = null
        },

        openForm({action, item=null, index=null}) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            this.itemIndex = index

            if(!this.loadedMeta) this.getMeta()

            console.log({item})

            if(item){
                this.form.fill(JSON.parse(JSON.stringify(item)))

                if(item.Estado==1){
                    this.form.FechaRespuesta = this.$moment().format('YYYY-MM-DDTHH:mm')
                }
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
                    this.$toast('success', 'Diagnostico registrado!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Diagnostico actualizado!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Diagnostico eliminado!')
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
