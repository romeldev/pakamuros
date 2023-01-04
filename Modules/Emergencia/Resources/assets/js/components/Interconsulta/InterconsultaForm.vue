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
                    <!-- IdServicioIngreso -->
                    <v-col cols="12">
                        <v-select dense
                            :items="meta.servicios"
                            item-value="IdServicio"
                            item-text="Nombre"
                            :label="`Servicio ${form.IdServicioIngreso||''}`"
                            v-model="form.IdServicioIngreso"
                            hide-details="auto"
                            :error="form.errors.has('IdServicioIngreso')"
                            :error-messages="form.errors.get('IdServicioIngreso')"
                            @change="handleServicio"
                        ></v-select>
                    </v-col>

                    <!-- IdMedico -->
                    <v-col cols="12">
                        <v-autocomplete dense
                            :items="medicos"
                            :label="`Medico ${form.IdMedico||''}`"
                            v-model="form.IdMedico"
                            hide-details="auto"
                            :error="form.errors.has('IdMedico')"
                            :error-messages="form.errors.get('IdMedico')"
                            :loading="loadingMedicos"
                        ></v-autocomplete>
                    </v-col>

                    <!-- MotivoSolicitud -->
                    <v-col cols="12">
                        <v-textarea dense rows="3"
                            label="Motivo de solicitud"
                            v-model="form.MotivoSolicitud"
                            hide-details="auto"
                            :error="form.errors.has('MotivoSolicitud')"
                            :error-messages="form.errors.get('MotivoSolicitud')"
                            readonly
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
                    Remover
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>

export default {
    data() {
        return {
            icon: 'mdi-handshake',
            title: 'INTERCONSULTA - SOLICITUD',
            dialog: false,
            saving: false,
            form: new Form({
                IdInterconsulta: null,
                IdAtencion: null,
                IdEstancia: null,
                IdServicioSolicita: null,
                IdMedicoSolicita: null,
                MotivoSolicitud: null,
            }),

            action: null,
            itemIndex: null,

            meta: {
                servicios: [],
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
    },

    methods: {
        openForm({action, item=null, index=null}) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            this.itemIndex = index

            if(!this.loadedMeta) this.getMeta()

            if(action!='create'){
                this.form.fill(JSON.parse(JSON.stringify(item)))
            }else {
                this.form.IdVisitaMedica = item.IdVisitaMedica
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
            this.$refs.BuscarDiagnostico.closeForm()
        },

        handleServicio() {
            this.form.IdMedico = null
            this.getMedicosPorServicio(this.form.IdMedico)
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = { service: 'getMetaAtencionDiagnosticoForm' }
                const {data} = await this.form.get('/emergencia/common', {params})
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
                const url = method=='POST'? `/emergencia/visita-diagnosticos`: `/emergencia/visita-diagnosticos/${this.form.IdVisitaDiagnostico}`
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
