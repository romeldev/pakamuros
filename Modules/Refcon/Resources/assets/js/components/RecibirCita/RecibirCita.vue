<template>
    <v-dialog
        v-model="dialog"
        scrollable width="600"
        persistent
    >
        <v-card :loading="loadingMeta">
            
            <v-card-title>
                <v-icon left>{{ icon }}</v-icon>
                <span>{{ title }}</span>
                <div style="width: 180px" class="ml-3">
                    <v-text-field outlined dense rounded
                        label="N° Cuenta"
                        v-model="form.IdCuenta"
                        hide-details="auto"
                        :error="form.errors.has(`IdCuenta`)"
                        :error-messages="form.errors.get(`IdCuenta`)"
                        append-icon="mdi-magnify"
                        :loading="searching"
                        :disabled="searching || form.IdAtencion!=null"
                        @keyup.enter="form.IdSolicitud? null: buscarCuenta()"
                    >
                        <template #append>
                            <v-icon @click="buscarCuenta()" v-if="!form.IdAtencion">mdi-magnify</v-icon>
                            <v-icon @click="resetForm()" v-if="form.IdAtencion">mdi-delete-empty-outline</v-icon>
                        </template>
                    </v-text-field>
                </div>
                <v-spacer></v-spacer>
                <v-btn icon @click="dialog=false">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text>
                <v-row class="mt-2">
                    <v-col cols="12">
                            <v-text-field dense outlined
                                :label="`N° de referencia  ${form.NroReferenciaOrigen? '(ID: '+form.IdReferenciaOrigen+')': ''}`"
                                v-model="form.NroReferenciaOrigen"
                                hide-details="auto"
                                :error="form.errors.has('NroReferenciaOrigen')"
                                :error-messages="form.errors.get('NroReferenciaOrigen')"
                            >
                                <template #append>
                                    <v-icon v-if="!form.IdReferenciaOrigen" @click="openBuscarReferencia()">mdi-magnify</v-icon>
                                    <v-icon v-else @click="removeReferencia()" color="error">mdi-close</v-icon>
                                </template>
                            </v-text-field>
                    </v-col>
                    <!-- IdServicioIngreso -->
                    <v-col cols="6">
                        <v-select dense outlined
                            :items="meta.servicios"
                            label="Consultorio"
                            v-model="form.IdServicio"
                            hide-details="auto"
                            :error="form.errors.has('IdServicioIngreso')"
                            :error-messages="form.errors.get('IdServicioIngreso')"
                        ></v-select>
                    </v-col>

                    <v-col cols="6">
                        <v-text-field dense outlined
                            type="date"
                            label="Fecha"
                            v-model="form.Fecha"
                            hide-details="auto"
                            :error="form.errors.has('Fecha')"
                            :error-messages="form.errors.get('Fecha')"
                        ></v-text-field>
                    </v-col>
                    <!-- HoraInicio -->
                    <v-col cols="6">
                        <v-text-field dense outlined
                            type="time"
                            label="Hora Inicio"
                            v-model="form.Hora"
                            hide-details="auto"
                            :error="form.errors.has('Hora')"
                            :error-messages="form.errors.get('Hora')"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="6">
                        <v-select dense outlined
                            :items="turnos"
                            label="Turno"
                            v-model="form.Turno"
                            hide-details="auto"
                            :error="form.errors.has('Turno')"
                            :error-messages="form.errors.get('Turno')"
                        ></v-select>
                    </v-col>
                    <v-col cols="12">
                            <Responsable
                                :form="form"
                                :meta="meta"
                                formKey="Medico"
                                title="DATOS MEDICO"
                            />
                        </v-col>

                </v-row>
               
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
        <ConsultaReferencia
            ref="ConsultaReferencia"
            can-select
            @click:select="handleConsultaReferencia"
        />
    </v-dialog>
</template>

<script>
import Responsable from './Responsable.vue'

export default {

    props:{
        error: { type: Boolean },
        errorMessages: { type: String },
    },

    components:{
        Responsable
    },

    data() {
        return {
            title: 'REGISTRAR CITA',
            icon: 'mdi-calendar-clock-outline',
            apiResource: '/refcon/referencias/bandeja-enviados',

            form : new Form({
                IdCuenta: null,
                IdReferenciaOrigen: null,
                IdReferenciaOrigen: null,
                CodigoIpressOrigen: '4210',
                IdServicio: null,
                Fecha: null,
                Hora: null,
                Turno: null,

                Medico: {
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

                Registra: {
                    Nombres: null,
                    ApellidoMaterno: null,
                    ApellidoPaterno: null,
                    FechaNacimiento: null,
                    NroDocumento: null,
                    CodigoSexo: null,
                    CodigoDocumento: null,
                    CodigoColegio: null,
                    CodigoProfesion: null

                }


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

            turnos:[
                {text:'Mañana', value:'M'},
                {text:'Tarde', value:'T'},
                {text:'Noche', value:'N'},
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


            searching: null,
            loadedMeta: false,
        }
    },

    methods: {

        async open(){
            this.items = []
            this.dialog = true
            if(!this.loadedMeta) await this.getMeta()
        },

        async getData(){
            this.items = [];
            try {
                this.loading = true
                this.form.Pagina = this.page
                this.form.Limite = this.paginate.porPagina
                const {data} = await this.form.post(`${this.apiResource}`)
                if(data.success){
                    this.items = data.data.datos
                    this.paginate = data.data?.paginate
                }
                else{
                    const error = this.getErrors(data.data ?? '')
                    this.$toast('warning', data.message+'<br>'+error)
                }              
            } catch (error) {
                this.$toast('error', error)
            }finally{
                this.loading = false
            }
       },

        openBuscarServicios() {
            this.$refs.BuscarServicios.open(this.form.CodigoIpressOrigen)
        },

        handleBuscarServicios(item) {
            this.form.CodigoUpsOrigen = item.codUps
            this.form.UpssOrigenDescripcion = item.descripcion
        },

        async buscarCuenta() {
            try {
                /*this.searching = true
                const {data} = await axios.get(`/refcon/referencias/buscar/cuenta?NroCuenta=${this.form.IdCuenta}`)
                this.fillForm(data.data)*/
            } catch (error) {
                /*if(error.response?.status === 422) {
                    const errors = error.response.data.errors.NroCuenta
                    const lis = errors.reduce((acc, item) => acc + `<li>${item}</li>`, '')
                    this.$toast('error', `<ul>${lis}</ul>`)
                }else {
                    console.error(error.message)
                    this.$toast('error', 'Ocurrió un error al buscar la cuenta.')
                }*/
            } finally {
                //this.searching = false
            }
        },

        resetForm() {
            this.form.clear()
            this.form.reset()
        },

        handleConsultaReferencia(data)
        {
            // datos generales
            this.form.IdReferenciaOrigen = data.IdReferencia
            this.form.NroReferenciaOrigen = data.NumeroReferencia

        },

        openBuscarReferencia() {
            const payload = {
                IdTipoDocumento: this.form?.Paciente?.IdTipoDocumento,
                NumeroDocumento: this.form?.Paciente?.NroDocumento,
                blockNumeroDocumento: false,
            }
            this.$refs.ConsultaReferencia.open(payload)
        },

        removeReferencia(){
            this.form.IdReferenciaOrigen = null
            this.form.NroReferenciaOrigen = null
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
