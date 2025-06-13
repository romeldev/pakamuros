<template>
    <v-dialog
        v-model="dialog"
        scrollable width="700"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card :loading="loading">
            <v-card-title>
                <v-row>
                    <v-col cols="12" class="d-flex">
                        <v-icon left v-if="icon">{{icon}}</v-icon>
                        {{ title }}
                        <v-spacer></v-spacer>
                        <v-btn dark fab x-small color="error" @click="close()">
                            <v-icon>mdi-close</v-icon>
                        </v-btn>
                    </v-col>
                </v-row>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <!-- IdServicio -->
                    <v-col cols="12" v-if="form.Paciente.IdPaciente">
                        <v-alert text color="info" dense class="mb-0">
                            <v-icon left color="info" v-if="form.Paciente.IdTipoSexo===1">mdi-face-man</v-icon>
                            <v-icon left color="info" v-if="form.Paciente.IdTipoSexo===2">mdi-face-woman</v-icon>
                            {{ form.Paciente.ApellidosNombres }}  <label>({{ form.Paciente.Edad }})</label>
                            <br>
                            <label>N° Historia: {{ form.Paciente.NumeroHistoria }}</label>
                            <label style="margin-left: 20px">N° Archivo: {{ form.Paciente.NumeroArchivo }}</label>
                        </v-alert>
                    </v-col>
                    <!-- IdServicio -->
                    <v-col cols="12">
                        <v-autocomplete dense outlined
                            :items="_servicios"
                            label="Servicio"
                            v-model="form.IdServicio"
                            hide-details="auto"
                            :error="form.errors.has('IdServicio')"
                            :error-messages="form.errors.get('IdServicio')"
                            :readonly="readonly"
                            @change="() => {
                                form.IdMedico = null
                            }"
                        ></v-autocomplete>
                    </v-col>
                    <!-- IdMedico -->
                    <v-col cols="12">
                        <v-autocomplete dense outlined
                            :items="_medicos"
                            label="Médico"
                            v-model="form.IdMedico"
                            hide-details="auto"
                            :error="form.errors.has('IdMedico')"
                            :error-messages="form.errors.get('IdMedico')"
                            :readonly="readonly"
                        ></v-autocomplete>
                    </v-col>
                    <!-- Fecha -->
                    <v-col cols="12" sm="6">
                        <v-text-field dense outlined
                            type="datetime-local"
                            label="Fecha"
                            v-model="form.Fecha"
                            hide-details="auto"
                            :error="form.errors.has('Fecha')"
                            :error-messages="form.errors.get('Fecha')"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>
                    <!-- IdCama -->
                    <v-col cols="12" sm="6">
                        <v-autocomplete dense outlined
                            :items="_camas"
                            :label="form.IdCama? `Cama (ID:${form.IdCama})`: 'Cama'"
                            v-model="form.IdCama"
                            hide-details="auto"
                            :error="form.errors.has('IdCama')"
                            :error-messages="form.errors.get('IdCama')"
                            :readonly="readonly"
                        ></v-autocomplete>
                    </v-col>
                    <!-- IdDestino -->
                    <v-col cols="12" sm="6">
                        <v-autocomplete dense rows="2" outlined
                            :items="meta.destinosAtencion"
                            label="Destino"
                            v-model="form.IdDestino"
                            hide-details="auto"
                            :error="form.errors.has('IdDestino')"
                            :error-messages="form.errors.get('IdDestino')"
                            :readonly="readonly"
                            :loading="loadingMeta"
                        ></v-autocomplete>
                    </v-col>
                    <!-- IdTipo -->
                    <v-col cols="12" sm="6">
                        <v-autocomplete dense rows="2" outlined
                            :items="meta.tiposAlta"
                            label="Tipo"
                            v-model="form.IdTipo"
                            hide-details="auto"
                            :error="form.errors.has('IdTipo')"
                            :error-messages="form.errors.get('IdTipo')"
                            :readonly="readonly"
                        ></v-autocomplete>
                    </v-col>
                    <!-- IdCondicion -->
                    <v-col cols="12" sm="6">
                        <v-autocomplete dense rows="2" outlined
                            :items="meta.condicionesAlta"
                            label="Condición"
                            v-model="form.IdCondicion"
                            hide-details="auto"
                            :error="form.errors.has('IdCondicion')"
                            :error-messages="form.errors.get('IdCondicion')"
                            :readonly="readonly"
                        ></v-autocomplete>
                    </v-col>
                    <!-- NroActaDef -->
                    <v-col cols="12" sm="6">
                        <v-text-field dense rows="2" outlined
                            label="N° Acta defunción"
                            v-model="form.NroActaDef"
                            hide-details="auto"
                            :error="form.errors.has('NroActaDef')"
                            :error-messages="form.errors.get('NroActaDef')"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>
                    <!-- Enfermedad -->
                    <v-col cols="12">
                        <v-textarea dense rows="2" outlined
                            label="Enfermedad actual"
                            v-model="form.Enfermedad"
                            hide-details="auto"
                            :error="form.errors.has('Enfermedad')"
                            :error-messages="form.errors.get('Enfermedad')"
                            :readonly="readonly"
                        ></v-textarea>
                    </v-col>
                    <!-- Procedimientos -->
                    <v-col cols="12">
                        <v-textarea dense rows="2" outlined
                            label="Procedimientos"
                            v-model="form.Procedimientos"
                            hide-details="auto"
                            :error="form.errors.has('Procedimientos')"
                            :error-messages="form.errors.get('Procedimientos')"
                            :readonly="readonly"
                        ></v-textarea>
                    </v-col>
                    <!-- Tratamientos -->
                    <v-col cols="12">
                        <v-textarea dense rows="2" outlined
                            label="Tratamientos"
                            v-model="form.Tratamientos"
                            hide-details="auto"
                            :error="form.errors.has('Tratamientos')"
                            :error-messages="form.errors.get('Tratamientos')"
                            :readonly="readonly"
                        ></v-textarea>
                    </v-col>
                    <!-- Pronostico -->
                    <v-col cols="12">
                        <v-textarea dense rows="2" outlined
                            label="Pronostico y evolución"
                            v-model="form.Pronostico"
                            hide-details="auto"
                            :error="form.errors.has('Pronostico')"
                            :error-messages="form.errors.get('Pronostico')"
                            :readonly="readonly"
                        ></v-textarea>
                    </v-col>
                    <!-- Recomendaciones -->
                    <v-col cols="12">
                        <v-textarea dense rows="2" outlined
                            label="Recomendaciones"
                            v-model="form.Recomendaciones"
                            hide-details="auto"
                            :error="form.errors.has('Recomendaciones')"
                            :error-messages="form.errors.get('Recomendaciones')"
                            :readonly="readonly"
                        ></v-textarea>
                    </v-col>
                    <!-- Diagnosticos -->
                    <v-col cols="12">
                        <DiagnosticosEgreso
                            ref="DiagnosticosEgreso"
                            :form="form" formKey="Diagnosticos"
                            :readonly="readonly"
                        />
                        <error-message :message="form.errors.get('Diagnosticos')" class="ml-2 mt-1"></error-message>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-btn v-if="form.TieneEgreso" outlined color="success" @click="generatePapeleta()">
                    <v-icon left>mdi-file-document-arrow-right-outline</v-icon>
                    PAPELETA
                </v-btn>
                <v-btn v-if="form.TieneEgreso" outlined color="orange" @click="generateEpicrisis()">
                    <v-icon left>mdi-file-replace-outline</v-icon>
                    EPICRISIS
                </v-btn>
                <v-btn v-if="form.TieneEgreso" outlined color="info" @click="generateInformeAlta()">
                    <v-icon left>mdi-file-document-outline</v-icon>
                    INFORME
                </v-btn>

                <v-spacer></v-spacer>
                <v-btn color="primary"
                    @click="onSubmit()"
                    v-if="action=='create'"
                    :loading="saving"
                >Crear</v-btn>
                <v-btn color="success"
                    @click="onSubmit()"
                    v-if="action=='edit'"
                    :loading="saving"
                >Actualizar</v-btn>
                <v-btn color="error"
                    @click="onSubmit()"
                    v-if="action=='delete' && form.TieneEgreso"
                    :loading="saving"
                >Eliminar</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import DiagnosticosEgreso from './DiagnosticosEgreso.vue'
import { mapState } from 'vuex'
export default {
    components: {
        DiagnosticosEgreso
    },

    data() {
        return {
            icon: 'mdi-clipboard-file-outline',
            title: 'EGRESO DEL PACIENTE',
            dialog: false,
            saving: false,
            loading: false,
            action: 'create',

            IdAtencion: null,
            form: new Form({
                IdAtencion: null,
                Fecha: null,
                IdServicio: null,
                IdMedico: null,
                IdCama: null,

                IdDestino: null,
                IdTipo: null,
                IdCondicion: null,
                NroActaDef: null,
                Enfermedad: null,
                Procedimientos: null,
                Tratamientos: null,
                Pronostico: null,
                Recomendaciones: null,

                Diagnosticos: [],
                Paciente: {},
                IdTipoServicio: null,

                // datos de control
                TieneEgreso: false,
            }),

            meta: {
                tiposReferencia: [],
                destinosAtencion: [],
                tiposAlta: [],
                condicionesAlta: [],
                camas: [],
            },
            loadingMeta: false,
            loadedMeta: false,
        }
    },

    mounted() {
        
    },

    computed: {
        readonly() {
            return ['delete', 'show'].includes(this.action)
        },

        ...mapState({
            servicios: state => state.repo.maestras.servicios || [],
            medicos: state => state.repo.maestras.medicos || [],
        }),

        _servicios() {
            return this.servicios.filter(x => x.IdTipoServicio === this.form.IdTipoServicio)
        },

        _medicos() {
            return this.medicos.filter( x => x.Servicios.includes(this.form.IdServicio))
        },

        _camas() {
            return this.meta.camas.filter(x => x.IdServicio === this.form.IdServicio)
        }
    },

    methods: {
        async open({action='create', item}){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action

            this.$nextTick(() => {
                this.$refs.DiagnosticosEgreso.resetInputs();
            })

            if(!this.loadedMeta) this.getMeta()

            const data = await this.getItem(item.IdAtencion)
            
            if(action==='create') {
                data.Fecha = this.$moment().format('YYYY-MM-DDTHH:mm')
                this.form.fill(data)
            }else {
                data.Fecha = this.$moment(data.Fecha).format('YYYY-MM-DDTHH:mm')
                this.form.fill(data)
            }


            
        },

        close(){
            this.form.clear()
            this.form.reset()
            this.paciente = {}
            this.deudasText = null
            this.dialog = false
            this.triajeIngresoEncontrado = false
            this.cuentaOrigenEncontrada = false
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaAltaForm'
                }
                const {data} = await axios.get('/emergencia/common', {params})
                this.meta = data
                this.loadedMeta = true
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false
            }
        },

        async getItem(IdAtencion) {
            let item = null
            try {
                this.loading = true
                const {data} = await this.form.get(`/emergencia/egresos/${IdAtencion}`)
                item = data.data
            } catch (error) {
                this.$toast('error', 'Ocurrió un error al obtener los datos del egreso');
            } finally {
                this.loading = false
                return item
            }
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()
                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `/emergencia/egresos`: `/emergencia/egresos/${this.form.IdAtencion}`
                const {data} = await this.form.submit(method, url)
                // return

                if( this.action== 'create'){
                    this.$toast('success', 'Egreso registrado!')
                    this.$emit('submited', {action: this.action, item: data.data })

                    // cambiar al modo lectura
                    this.form.clear()
                    this.form.reset()
                    let item = data.data
                    item.Fecha = this.$moment(item.Fecha).format('YYYY-MM-DDTHH:mm')
                    this.form.fill(item)
                    this.action = 'show'

                }else if( this.action== 'edit'){
                    this.$toast('success', 'Egreso actualizado!')
                    this.$emit('submited', {action: this.action, item: data.data })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Egreso anulado!')
                    this.$emit('submited', {action: this.action, item: this.form.data() })
                    this.close()
                }
            } catch (error) {
                if( !error.response || (error.response && error.response.status!=422)){
                    this.$toast('error', error.message)
                }
            } finally {
                this.saving = false
            }
        },

        generatePapeleta() {
            const url = `/emergencia/atenciones/${this.form.IdAtencion}/papeleta`
            window.open(url,'_blank');
        },

        generateEpicrisis() {
            const url = `/emergencia/atenciones/${this.form.IdAtencion}/epicrisis`
            window.open(url,'_blank');
        },

        generateInformeAlta() {
            const url = `/emergencia/atenciones/${this.form.IdAtencion}/informe-alta`
            window.open(url,'_blank');
        },
    }
}
</script>

<style>

</style>
