<template>
    <v-dialog
        v-model="dialog"
        scrollable width="1100"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card :loading="loading">
            <v-card-title class="d-flex pa-0">
                <v-card flat width="100%">
                    <v-card-title class="pl-6 pr-6">
                        <v-icon left v-if="icon">{{ icon }}</v-icon>
                        {{  title  }}
                        <div style="width: 200px" class="ml-2 mt-n1 mb-n1">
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
                                    <v-icon @click="buscarCuenta()" v-if="!form.IdAtencion" :disabled="action!=='create'">mdi-magnify</v-icon>
                                    <v-icon @click="resetForm()" v-if="form.IdAtencion && action=='create'">mdi-delete-empty-outline</v-icon>
                                </template>
                            </v-text-field>
                        </div>

                        
                        <v-btn small icon class="ml-2" v-if="form.IdReferencia" @click="goReport()">
                            <v-icon color="error">mdi-file-pdf-box</v-icon>
                        </v-btn>

                        <v-chip small label :color="form.Estado?.Color || ''" dark class="ml-3" v-if="form.IdReferencia">
                            {{ form.Estado?.Descripcion }}
                        </v-chip>

                        <v-spacer></v-spacer>
                        <v-btn @click="close()" fab dark x-small color="error">
                            <v-icon>mdi-close</v-icon>
                        </v-btn>
                    </v-card-title>
                </v-card>

                <v-tabs
                    background-color="blue lighten-5"
                    show-arrows
                    v-model="tab"
                >
                    <v-tabs-slider color="blue lighten-1"></v-tabs-slider>
                    <v-tab
                        v-for="(item, key) in tabs"
                        :key="key"
                        :href="`#${item.value}`"
                    >

                        <span :class="hasErrors(item.value)? 'red--text': null">
                            {{ item.text }}
                        </span>
                        <!-- <span>
                            {{ item.text }}
                            <v-icon color="error" small v-if="hasErrors(item.value)">mdi-information</v-icon>
                        </span> -->
                    </v-tab>
                </v-tabs>

            </v-card-title>

            <v-card-text class="pa-0">
                <v-tabs-items v-model="tab">
                    <v-tab-item value="paciente">
                        <Paciente :meta="meta" :form="form" class="ma-5" :readonly="readonly" :clearable="clearable"/>
                    </v-tab-item>
                    <v-tab-item value="datos">
                        <Datos :meta="meta" :form="form" class="ma-5" :readonly="readonly" :clearable="clearable"/>
                    </v-tab-item>
                    <v-tab-item value="anamnesis">
                        <Anamnesis :form="form" class="ma-2" :readonly="readonly" :clearable="clearable"/>
                    </v-tab-item>
                    <v-tab-item value="diagnostico-tratamiento">
                        <v-row class="ma-2">
                            <v-col cols="12">
                                <Diagnosticos :form="form" :meta="meta" :readonly="readonly" :clearable="clearable"/>

                                <span class="text-caption ml-2 red--text"
                                    v-if="form.errors.has('Diagnosticos')"
                                    v-html="form.errors.get('Diagnosticos')"
                                ></span>
                            </v-col>
                            <v-col cols="12">
                                <Tratamientos :form="form" :unidadesTiempo="meta.unidadesTiempo" :readonly="readonly" :clearable="clearable"/>
                            </v-col>
                        </v-row>
                    </v-tab-item>
                    <v-tab-item value="apoyo-dx">
                        <v-row class="ma-2">
                            <v-col cols="12">
                                <Procedimientos :form="form" :readonly="readonly" :clearable="clearable"/>
                            </v-col>
                        </v-row>
                    </v-tab-item>
                    <v-tab-item value="anexos">
                        anexos....
                    </v-tab-item>
                    <v-tab-item value="notas">
                        <v-row class="ma-2">
                            <v-col cols="12">
                                <Notas :form="form" :readonly="readonly" :clearable="clearable"/>
                            </v-col>
                        </v-row>
                    </v-tab-item>
                </v-tabs-items>
            </v-card-text>

            <v-card-actions>
                <v-spacer />
                <v-btn color="primary"
                    v-if="action=='create'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Guardar
                </v-btn>
                <!--v-btn color="primary"
                    v-if="action=='create'"
                    @click="onSubmit(true)"
                    :loading="saving"
                >
                    Guardar y Enviar
                </v-btn-->
                <v-btn color="success"
                    v-if="action=='edit'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Modificar
                </v-btn>
                <v-btn color="error"
                    v-if="action=='delete'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Eliminar
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import Paciente from './Paciente.vue'
import Datos from './Datos.vue'
// import General from './General.vue'
import Anamnesis from './Anamnesis.vue'
import Diagnosticos from './Diagnosticos.vue'
import Tratamientos from './Tratamientos.vue'
import Procedimientos from './Procedimientos.vue'
import Notas from './Notas.vue'

import { mapState } from 'vuex'
export default {
    components: {
        Paciente,
        Datos,
        // General,
        Anamnesis,
        Diagnosticos,
        Tratamientos,
        Procedimientos,
        Notas,
    },

    data() {
        return {
            tab: 'tab-datos',
            icon: 'mdi-table',
            title: 'REFERENCIA',
            apiResource: '/refcon/referencias',
            dialog: false,
            saving: false,
            loading: false,

            IdCuenta: null,

            form: new Form({
                IdAtencion: null,
                IdCuenta: null,

                Paciente: {
                    IdPaciente: null,
                    CodigoDocumento: "1", // DNI
                    NroDocumento: null,
                    NroHistoria: null,
                    ApellidoMaterno: null,
                    ApellidoPaterno: null,
                    Nombres: null,
                    CodigoSexo: null,
                    FechaNacimiento: null,
                    Direccion: null,
                    UbigeoActual: null,
                    UbigeoReniec: null,
                    Celular: null,

                    UbigeoActualDescripcion: null,
                    UbigeoReniecDescripcion: null,
                },

                Cita: {
                    ResumenAnamnesis: null,
                    ResumenExamenFisico: null,

                    Temperatura: null,
                    Peso: null,
                    Talla: null,
                    Presion: null,
                    FrecuenciaCardiaca: null,
                    FrecuenciaRespiratoria: null,

                    CodigoFinanciador: null,
                    CodigoSeguro: null,
                    NroSeguro: null,
                    FechaVenceSeguro: null,
                },

                Diagnosticos: [],
                Tratamientos: [],
                Procedimientos: [],
                NotasObs: null,

           
                IdCarteraServicio: null,
                DescCarteraServicio: null,

                // memory
                IpressDestinoDescripcion: null,
                UpssDestinoDescripcion: null,
                UpssOrigenDescripcion: null,

                // propios
                IdSolicitud: null,
                CodigoTipoRegistro: "4", // SIHCE  Externos
                CodigoTipoAtencion: "R", //R
                CodigoTipoEnvio: "R", //R
                FechaRegistro: null,
                CodigoIpressOrigen: null,
                CodigoUpssOrigen: null,

                CodigoIpressDestino: null,
                CodigoUpssDestino: null,
                CodigoEspecialidad: null,
                CodigoMotivo: null,
                MotivoDescripcion: null,
                CodigoCondicion: null,
                Transportes: [],

                DescEstabOrigen: null,
                DescEstabDestino: null,
                DescServicioOrigen: null,
                DescServicioDestino: null,

                UpssOrigenDescripcion: null,

                ResponsableSolicitud: {
                    CodigoDocumento: 1,
                    NroDocumento: null,
                    ApellidoPaterno: null,
                    ApellidoMaterno: null,
                    Nombres: null,
                    IdProfesion: null,
                    IdColegio: null,
                    DescColegio: null,
                    IdSexo: null,
                    FechaNacimiento: null,
                    IdEmpleado: null,
                },
                ResponsableEstablecimiento: {
                    CodigoDocumento: 1,
                    NroDocumento: null,
                    ApellidoPaterno: null,
                    ApellidoMaterno: null,
                    Nombres: null,
                    IdProfesion: null,
                    IdColegio: null,
                    DescColegio: null,
                    IdSexo: null,
                    FechaNacimiento: null,
                    IdEmpleado: null,
                },
                ResponsableTutor: {
                    CodigoDocumento: 1,
                    NroDocumento: null,
                    ApellidoPaterno: null,
                    ApellidoMaterno: null,
                    Nombres: null,
                    IdSexo: null,
                    FechaNacimiento: null,
                    IdEmpleado: null,
                    Celular: null,
                },
                ResponsableAcompania: {
                    CodigoDocumento: 1,
                    NroDocumento: null,
                    ApellidoPaterno: null,
                    ApellidoMaterno: null,
                    Nombres: null,
                    IdProfesion: null,
                    IdColegio: null,
                    DescColegio: null,
                    IdSexo: null,
                    FechaNacimiento: null,
                    IdEmpleado: null,
                },
            
                Estado: null,
                TipoServicio: 1,
            }),

            action: null,

            meta: {
                financiadores: [],
                seguros: [],
                documentos: [],
                especialidades: [],
                motivos: [],
                calificaciones: [],
                condiciones: [],
                transportes: [],
                sexos: [],
                tiposRegistro: [],
                unidades: [],
                tiposDx: [],
                colegios: [],
                profesiones: [],
                tiposServicio: [],
            },
            loadingMeta: false,
            loadedMeta: false,

            tabs: [
                { text: 'Paciente', value: 'paciente' },
                { text: 'Datos', value: 'datos' },
                // { text: 'General', value: 'general' },
                { text: 'Anamnesis', value: 'anamnesis' },
                { text: 'Diagnóstico/Tratamiento', value: 'diagnostico-tratamiento' },
                { text: 'Apoyo Dx', value: 'apoyo-dx' },
                // { text: 'Anexos', value: 'anexos' },
                { text: 'Notas', value: 'notas' },
            ],

            searching: null,
        }
    },

    computed: {
        ...mapState({
            CodigoEstablecimiento: state => state.system.config.CodigoEstablecimiento,
            IdEstablecimiento: state => state.system.config.IdEstablecimiento,
        }),

        _miCodigoIpresSusalud() {
            return this.CodigoEstablecimiento? this.CodigoEstablecimiento.padStart(8, '0'): null
        },
        readonly() {
            return ['show', 'delete'].includes(this.action)
        },

        clearable() {
            return ['create', 'edit'].includes(this.action)
        },
    },

    methods: {

        hasErrors(tab) {

            if(tab=='paciente') {
                const errors = this.form.errors
                let props = Object.keys(this.form.Paciente).map( prop => `Paciente.${prop}`)
                props.push('Paciente')
                const hasAnyError = props.some( prop => errors.has(prop) )
                return hasAnyError
            }

            if(tab=='diagnostico') {
                const errors = this.form.errors.all()
                const hasAnyErrorDiagnosticos = Object.keys(errors).some( prop => prop.startsWith('Diagnosticos') )
                const hasAnyErrorTratamientos = Object.keys(errors).some( prop => prop.startsWith('Tratamientos') )
                return hasAnyErrorDiagnosticos || hasAnyErrorTratamientos
            }

            if(tab=='anamnesis') {
                const errors = this.form.errors.all()
                const hasAnyError = Object.keys(errors).some( prop => prop.startsWith('Cita') )
                return hasAnyError
            }

            if(tab=='notas-obs') {
                const errors = this.form.errors.all()
                const hasAnyError = Object.keys(errors).some( prop => prop.startsWith('NotasObs') )
                return hasAnyError
            }

            if(tab=='datos') {
                const errors = this.form.errors.all()
                const hasAnyErrorRS = Object.keys(errors).some( prop => prop.startsWith('ResponsableSolicitud') )
                const hasAnyErrorRE = Object.keys(errors).some( prop => prop.startsWith('ResponsableEstablecimiento') )
                const hasAnyErrorRT = Object.keys(errors).some( prop => prop.startsWith('ResponsableTutor') )
                const hasAnyErrorRA = Object.keys(errors).some( prop => prop.startsWith('ResponsableAcompania') )


                const otherFields = [
                    'IdEstabOrigen',
                    'IdEstabDestino',
                    'IdServicioOrigen',
                    'IdServicioDestino',
                    'IdEspecialidad',
                    'IdMotivoReferencia',
                    'IdCondicionPacienteCon',
                    'Transportes',
                ]

                const hasAnyErrorOthers = otherFields.some(field => this.form.errors.has(field))



                return hasAnyErrorRS || hasAnyErrorRE || hasAnyErrorRT || hasAnyErrorRA || hasAnyErrorOthers
            }
        },

        goReport() {
            const url = `/refcon/referencias/${this.form.IdReferencia}/reporte`
            window.open(url, '_blank')
        },


        resetForm() {
            this.form.clear()
            this.form.reset()
        },

        async buscarCuenta() {
            try {
                this.searching = true
                const {data} = await axios.get(`/refcon/referencias/buscar/cuenta?NroCuenta=${this.form.IdCuenta}`)
                this.fillForm(data.data)
            } catch (error) {
                if(error.response?.status === 422) {
                    const errors = error.response.data.errors.NroCuenta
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
        
        async open({action, item=null}) {
            this.dialog = true
            this.action = action
            this.tab = 'datos'

            if(!this.loadedMeta) await this.getMeta()

            if(action==='create'){
                this.form.FechaRegistro = this.$moment().format('YYYY-MM-DD HH:mm')
                this.form.CodigoIpressOrigen = this._miCodigoIpresSusalud
                if(item?.IdCuenta) {
                    this.form.IdAtencion = item.IdAtencion
                    this.form.IdCuenta = item.IdCuenta
                    this.buscarCuenta()
                }
            }else {
                this.loading = true
                const {data} = await axios.get(`${this.apiResource}/${item.IdSolicitud}`)
                this.loading = false
                this.fillForm(data.data)
            }
        },

        fillForm(data) {
            const itemTmp = data
            itemTmp.FechaRegistro = itemTmp.FechaRegistro? this.$moment(itemTmp.FechaRegistro).format('YYYY-MM-DD\THH:mm'): null


            itemTmp.Cita.FechaVenceSeguro = itemTmp.Cita.FechaVenceSeguro? this.$moment(itemTmp.Cita.FechaVenceSeguro).format('YYYY-MM-DD'): null


            this.form.fill(itemTmp)   
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaReferenciaForm',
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

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdSolicitud}`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Referencia registrada!')
                    this.$emit('submited', { action: this.action, item: data.data })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Referencia actualizada!')
                    this.$emit('submited', { action: this.action, item: data.data })
                }
                else if( this.action== 'delete'){
                    this.$toast('success', 'Referencia eliminada!')
                    this.$emit('submited', {action: this.action, item: this.form.data() })
                    
                }
                this.close()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },

        async onDelete(id) {
            var deleted = false;
            try {
                this.deleting = true
                this.form.clear()
                const {data} = await axios.delete(`${this.apiResource}/${id}`)
                this.$toast('info', 'Referencia eliminada!')
                this.$emit('submited', { action: 'delete', item: { IdSolicitud:  id } })
                this.close();
                deleted = true;
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.deleting = false
                return deleted;
            }
        },

        async onSend(id) {
            try {
                this.sending = true
                this.form.clear()
                const {data} = await axios.post(`${this.apiResource}/${id}/send`)
                const envio = data.send
                if(data.contrareferencia.IsSent) {
                    this.$toast('success', 'Contrareferencia enviada!')
                }else {
                    const error = this.getErrors(envio.data ?? 'Ocurrio en el envio de la contrareferencia!')
                    this.$toast('warning', envio.message+'<br>'+error)
                    //this.$toast('warning', 'Ocurrio en el envio de la contrareferencia!')
                }

                this.$emit('submited', { action: 'send', item: data.contrareferencia })
                this.close();
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.deleting = false
                this.sending = false
            }
        },

        async onSign(id) {
            const originUrl = window.location.origin
            const config = {
                onSignature: true, // Abre el formulario y se ejecuta la firma directamente
                token: {
                    meta: {
                        docs: [
                            { TipoReporte: 'CONTRAREFERENCIA', IdReporte: id, Source: `${originUrl}/reporte/hoja-contrareferencia/${id}` },
                        ]
                    },
                    param: {
                        // oneByOne: true, // true: Firmar un documento a la vez (cuando hay varios documentos)
                        certificationSignature: true, // Unico firmante
                        // para especificar la posicion de la firma visiblePosition debe ser false
                        visiblePosition : true,
                        positionx: 20,
                        positiony: 800,
                        // stampWordWrap: 60,
                        signatureStyle: 2,
                    }
                }
            }

            this.$refs.FirmaDigital.open(config)
        },

        getErrors(data){
            if(Array.isArray(data) &&
                data.every(e => typeof e === 'object' && e !== null)){
                    const items = data.map(e => `<li>${e.error}</li>`).join('')
                    return `<ul>${items}</ul>`
            }
            return data
        }

       
    }
}
</script>