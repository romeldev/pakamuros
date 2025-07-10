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
                    
                </div>
                <v-spacer></v-spacer>
                <v-btn fab dark x-small color="error" @click="dialog=false">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
                
            </v-card-title>
            <v-divider class="ma-0"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="12" sm="6">
                        <v-text-field outlined dense rounded
                            label="N° Cuenta"
                            v-model="form.IdCuenta"
                            hide-details="auto"
                            :error="form.errors.has(`IdCuenta`)"
                            :error-messages="form.errors.get(`IdCuenta`)"
                            append-icon="mdi-magnify"
                            :loading="searching"
                            @keyup.enter="buscarCuenta()"
                        >
                            <template #append>
                                <v-icon @click="buscarCuenta()" v-if="!form.IdReferencia">mdi-magnify</v-icon>
                                <v-icon @click="resetForm()" color="error" v-if="form.IdReferencia">mdi-close</v-icon>
                            </template>
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" sm="6">
                            <v-text-field dense outlined
                                :label="`N° de referencia  ${form.NroReferencia? '(ID: '+form.IdReferencia+')': ''}`"
                                v-model="form.NroReferencia"
                                hide-details="auto"
                                :error="form.errors.has('IdReferencia')"
                                :error-messages="form.errors.get('IdReferencia')"
                            >
                                <template #append>
                                    <v-icon v-if="!form.IdReferenciaOrigen" @click="openBuscarReferencia()">mdi-magnify</v-icon>
                                    <v-icon v-else @click="removeReferencia()" color="error">mdi-close</v-icon>
                                </template>
                            </v-text-field>
                    </v-col>
                    <!-- PACIENTE -->
                    <v-col cols="12" sm="12">
                        <v-text-field dense outlined
                            label="Paciente"
                            v-model="form.Paciente.Nombre"
                            hide-details="auto"
                            :error="form.errors.has('Paciente.Nombre')"
                            :error-messages="form.errors.get('Paciente.Nombre')"
                            disabled
                        ></v-text-field>
                    </v-col>

                    <v-col cols="12" sm="6">
                        <v-autocomplete dense outlined
                            :items="meta.Condiciones" clearable
                            label="Condición del Paciente"
                            v-model="form.Condicion"
                            hide-details="auto"
                            :error="form.errors.has('Condicion')"
                            :error-messages="form.errors.get('Condicion')"
                        ></v-autocomplete>
                    </v-col>

                    <v-col cols="12" sm="6">
                        <v-autocomplete dense outlined
                            :items="meta.OpcionesLlegoPaciente" clearable
                            label="Llegó el Paciente?"
                            v-model="form.LlegoPaciente"
                            hide-details="auto"
                            :error="form.errors.has('LlegoPaciente')"
                            :error-messages="form.errors.get('LlegoPaciente')"
                        ></v-autocomplete>
                    </v-col>

                    <v-col cols="6" sm="6">
                        <v-text-field dense outlined
                            type="date" clearable
                            label="Fecha"
                            v-model="form.FechaCita"
                            hide-details="auto"
                            :error="form.errors.has('FechaCita')"
                            :error-messages="form.errors.get('FechaCita')"
                        ></v-text-field>
                    </v-col>
                    <!-- HoraInicio -->
                    <v-col cols="6" sm="6">
                        <v-text-field dense outlined
                            type="time" clearable
                            label="Hora Inicio"
                            v-model="form.Hora"
                            hide-details="auto"
                            :error="form.errors.has('Hora')"
                            :error-messages="form.errors.get('Hora')"
                        ></v-text-field>
                    </v-col>
                    
                    <ConsultaReferencia
                        ref="ConsultaReferencia"
                        can-select
                        @click:select="handleConsultaReferencia"
                    />
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer />
                <v-btn color="warning"
                    @click="omitir()"
                    :disabled="saving"
                >
                    OMITIR
                </v-btn>
                <v-btn color="primary"
                    @click="onSubmit()"
                    :loading="saving"
                    :disabled="searching || loadingMeta"
                >
                    RECIBIR
                </v-btn>
            </v-card-actions>
        </v-card>

    </v-dialog>
</template>

<script>
import { mapState } from 'vuex'

export default {

    props:{
        error: { type: Boolean },
        errorMessages: { type: String },
    },

    components:{

    },

    data() {
        return {
            title: 'RECIBIR REFERENCIA PACIENTE',
            icon: 'mdi-hand-extended',
            apiResource: '/refcon/integracion/recibir/referencia/paciente',
            form : new Form({
                IdCuenta: null,
                IdAtencion: null,
                NroReferencia: null,
                IdReferencia: null,
                CodigoRenipressDestino: null,
                Condicion: null,
                FechaCita: null,
                Hora: null,
                LlegoPaciente: null,
                Paciente:{
                    IdTipoDocumento: null,
                    NroDocumento: null,
                    Nombre: null,
                },

            }),


            meta:{
                Condiciones:[],
                OpcionesLlegoPaciente: [],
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
            if(cuenta) await this.buscarCuenta()
        },

        async onSubmit(){
            let action = 'error'
            try {
                
                this.saving = true
                const {data} = await this.form.post(`${this.apiResource}`)
                if(data.success){
                    this.resetForm()
                    this.dialog = false
                    action = 'send'
                    this.$toast('success', 'Paciente recibido en refcon')
                }
                else{
                    const error = this.getErrors(data.data ?? '')
                    this.$toast('warning', data.message+'<br>'+error)
                }            
            } catch (error) {
                this.$toast('error', error)
            }finally{
                this.saving = false
                this.$emit('submited',action)
            }
       },

        async buscarCuenta() {
            try {
                this.searching = true
                const {data} = await axios.get(`/refcon/integracion/buscar/cuenta/recibir/referencia?IdCuenta=${this.form.IdCuenta}`)            
                this.form.fill(data)
                this.form.LlegoPaciente = 'S'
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
        handleConsultaReferencia(data){
            this.form.IdReferencia = data.IdReferencia
            this.form.NroReferencia = data.NumeroReferencia
        },

        openBuscarReferencia() {
            const payload = {
                IdTipoDocumento: this.form?.Paciente?.IdTipoDocumento,
                NumeroDocumento: this.form?.Paciente?.NroDocumento,
                blockNumeroDocumento: false,
            }
            this.$refs.ConsultaReferencia.open(payload)
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaRecibirReferenciaPacienteForm',
                }
                const {data} = await this.form.get('/refcon/common', {params})
                this.meta = data
                this.loadedMeta = true
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener los meta datos')
            } finally {
                this.loadingMeta = false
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

        omitir(){
            this.dialog = false
            this.$emit('submited','omitir')
        }


    }
}
</script>

<style>

</style>
