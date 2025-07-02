<template>
    <v-dialog
        v-model="dialog"
        scrollable width="600"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card :loading="loadingMeta">
            <v-card-title>
                <v-icon left>{{ icon }}</v-icon>
                <span>{{ title }}</span>
                <div style="width: 180px" class="ml-2 mt-n1 mb-0">
                    <v-text-field outlined dense rounded
                        label="N° Cuenta"
                        v-model="form.IdCuenta"
                        hide-details="auto"
                        :error="form.errors.has(`IdCuenta`)"
                        :error-messages="form.errors.get(`IdCuenta`)"
                        append-icon="mdi-magnify"
                        :loading="searching"
                        maxlength="8"
                        @keyup.enter="buscarCuenta()"
                    >
                        <template #append>
                            <v-icon @click="buscarCuenta()" v-if="!form.IdReferenciaOrigen">mdi-magnify</v-icon>
                            <v-icon @click="resetForm()" color="error" v-if="form.IdReferenciaOrigen">mdi-close</v-icon>
                        </template>
                    </v-text-field>
                </div>
                <v-spacer></v-spacer>
                <v-btn fab dark x-small color="error" @click="dialog=false">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pa-0">
                <v-tabs
                    background-color="blue lighten-5"
                    v-model="tab"
                >
                    <v-tabs-slider color="blue lighten-1"></v-tabs-slider>
                    <v-tab :href="`#cita`">
                        <span :class="hasErrors('cita')? 'red--text': null">
                            CITA
                        </span>
                    </v-tab>
                    <v-tab :href="`#medico`">
                        <span :class="hasErrors('medico')? 'red--text': null">
                            MÉDICO
                        </span>
                    </v-tab>
                </v-tabs>
                <v-tabs-items v-model="tab">
                    <v-tab-item value="cita">
                        <v-col cols="12" class="pa-4">
                            <Cita
                                :form="form"
                                :meta="meta"
                            />
                        </v-col>
                    </v-tab-item>
                    <v-tab-item value="medico">
                        <v-col cols="12" class="pa-4">
                            <Responsable
                                :form="form"
                                :meta="meta"
                                formKey="Medico"
                                title="DATOS MEDICO"
                            />
                        </v-col>
                    </v-tab-item>
                </v-tabs-items>
                
               
            </v-card-text>
            <v-card-actions>
                <v-spacer />
                <v-btn color="primary"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Registrar
                </v-btn>
            </v-card-actions>
        </v-card>

    </v-dialog>
</template>

<script>
import { mapState } from 'vuex'
import Responsable from './Responsable.vue'
import Cita from './Cita.vue'

export default {

    props:{
        error: { type: Boolean },
        errorMessages: { type: String },
    },

    components:{
        Responsable,
        Cita,
    },

    data() {
        return {
            title: 'REGISTRAR CITA',
            icon: 'mdi-calendar-clock-outline',
            apiResource: '/refcon/integracion/recibir-cita',
            tab: 'cita',
            form : new Form({
                IdCuenta: null,
                IdAtencion: null,
                NroReferenciaOrigen: null,
                IdReferenciaOrigen: null,
                CodigoIpressOrigen: null,
                IdServicio: null,
                Fecha: null,
                Hora: null,
                Turno: null,
                Paciente:{
                    IdTipoDocumento: null,
                    NroDocumento: null,
                    Nombre: null,
                },

                Medico: {
                    IdEmpleado: null,
                    Nombres: null,
                    ApellidoMaterno: null,
                    ApellidoPaterno: null,
                    FechaNacimiento: null,
                    NroDocumento: null,
                    CodigoSexo: null,
                    CodigoDocumento: null,
                    CodigoColegio: null,
                    CodigoProfesion: null

                },

            }),

            items: [],

            headers: [
                { text: 'Id Referencia', value: 'IdReferencia' },
                { text: 'N° Referencia', value: 'Numero' },
                { text: 'Upss Origen', value: 'UpsOrigen' },
                { text: 'Estado', value: 'Estado' },
                { text: 'Fecha Observado', value: 'FechaObservacion' },
                { text: 'Observación', value: 'Observacion' },
                
            ],

            meta:{
                documentos:[],
                sexos:[],
                colegios:[],
                profesiones:[],

            },

            dialog: false,
            loading: false,
            loadingMeta: false,
            saving: false,


            searching: null,
            loadedMeta: false,
        }
    },

    computed:{
        ...mapState({
            servicios: state => state.repo.maestras.servicios,
            config: state => state.system.config,
        }),
    },

    methods: {

        async open({cuenta = null} = {}){
            this.resetForm()
            this.form.IdCuenta = cuenta
            this.form.CodigoIpressOrigen = this.config.CodigoEstablecimiento.replace(/^0+/, '')
            this.dialog = true
            if(!this.loadedMeta) await this.getMeta()
            if(cuenta) this.buscarCuenta() 
        },

        async onSubmit(){
            let success = false
            try {
                this.saving = true
                const {data} = await this.form.post(`${this.apiResource}`)
                if(data.success){
                    this.resetForm()
                    this.dialog = false
                    success = true
                }
                else{
                    const error = this.getErrors(data.data ?? '')
                    this.$toast('warning', data.message+'<br>'+error)
                }            
            } catch (error) {
                this.$toast('error', error)
            }finally{
                this.saving = false
                this.$emit('submited', success)
            }
       },

        async buscarCuenta() {
            try {
                this.searching = true
                const {data} = await axios.get(`/refcon/integracion/buscar/cuenta?IdCuenta=${this.form.IdCuenta}`)            
                this.form.fill(data)
                if(!this.form.IdReferenciaOrigen) this.form.NroReferenciaOrigen = null
            } catch (error) {
                if(error.response?.status === 422) {
                    const errors = error.response.data.errors.IdCuenta
                    const lis = errors.reduce((acc, item) => acc + `<li>${item}</li>`, '')
                    this.$toast('error', `<ul>${lis}</ul>`)
                }else {
                    console.error(error.message)
                    this.$toast('error', 'Ocurrió un error al buscar la cuenta.')
                }
            } finally {
                this.searching = false
            }
        },

        resetForm() {
            this.form.clear()
            this.form.reset()
        },

        removeReferencia(){
            this.form.IdReferenciaOrigen = null
            this.form.NroReferenciaOrigen = null
        },
        hasErrors(tab) {

            if(tab=='medico') {
                const errors = this.form.errors.all()
                const hasAnyErrorMedico = Object.keys(errors).some( prop => prop.startsWith('Medico') )
                return hasAnyErrorMedico
            }
            if(tab=='cita') {
                const errors = this.form.errors.all()
                const hasAnyErrorCita = Object.keys(errors).some( prop => !prop.startsWith('Medico') )
                return hasAnyErrorCita
            }
        },

        getErrors(data){
            if(Array.isArray(data) &&
                data.every(e => typeof e === 'object' && e !== null)){
                    const items = data.map(e => `<li>${e.error}</li>`).join('')
                    return `<ul>${items}</ul>`
            }
            return data
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaRecibirCitaForm',
                }
                const {data} = await this.form.get('/refcon/common', {params})
                this.meta = data.data
                this.loadedMeta = true
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener los meta datos')
            } finally {
                this.loadingMeta = false
            }
        },


    }
}
</script>

<style>

</style>
