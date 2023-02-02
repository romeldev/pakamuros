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
                    <!-- Fecha -->
                    <v-col cols="12">
                        <v-text-field dense
                            type="date"
                            label="Fecha"
                            v-model="form.Fecha"
                            hide-details="auto"
                            :error="form.errors.has('Fecha')"
                            :error-messages="form.errors.get('Fecha')"
                        ></v-text-field>
                    </v-col>

                    <!-- Hallazgos -->
                    <v-col cols="12">
                        <v-textarea dense rows="3" outlined
                            label="Resumen"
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

                    <!-- IdTipoInterconsulta -->
                    <v-col cols="12">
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

                    <!-- IdMedico -->
                    <v-col cols="12">
                        <v-autocomplete dense
                            :items="meta.medicos"
                            label="Medico"
                            v-model="form.IdMedico"
                            hide-details="auto"
                            :error="form.errors.has('IdMedico')"
                            :error-messages="form.errors.get('IdMedico')"
                        ></v-autocomplete>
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
            title: 'INTERCONSULTA - RESPUESTA',
            dialog: false,
            saving: false,
            form: new Form({
                IdInterconsulta: null,
                IdInterconsultaResuesta: null,
                Fecha: null,
                Hallazgos: null,
                Sugerencias: null,
                IdTipoInterconsulta: null,
                IdMedico: null,
                Diagnosticos: [],
            }),

            action: null,
            itemIndex: null,

            meta: {
                medicos: [],
                tiposInterconsulta: [],
                subclasificacionesDx: [],
            },

            loadingMeta: false,
            loadedMeta: false,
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
            const especialidad = this.meta.especialidades.find(x => x.value == this.form.IdEspecialidadS)
            if(especialidad){
                return especialidad.medicos
            }else {
                return []
            }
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

            if(action=='create'){
                this.form.IdAtencion = item.IdAtencion
                this.form.IdPaciente = item.IdPaciente
                this.form.IdServicioS = item.IdServicioS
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
            this.form.IdDiagnostico = item.IdDiagnostico
            this.form.Codigo = item.CodigoCIE10.trim()
            this.form.Diagnostico = item.Descripcion
            this.$refs.BuscarDiagnostico.closeForm()
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaInterconsultaSolicitudForm',
                }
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
    }
}
</script>

<style>

</style>
