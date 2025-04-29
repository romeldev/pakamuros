<template>
    <v-dialog
        v-model="dialog"
        scrollable width="900"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card :loading="loading">
            <v-card-title class="d-flex pa-0">

                <v-card flat width="100%">
                    <v-card-title>
                        {{  title  }}
                        <div style="width: 180px" class="ml-3">
                            <v-text-field outlined dense rounded
                                placeholder="N° Cuenta"
                                v-model="formSearch.NumeroCuenta"
                                hide-details="auto"
                                :error="formSearch.errors.has(`NumeroCuenta`)"
                                :error-messages="formSearch.errors.get(`NumeroCuenta`)"
                                append-icon="mdi-magnify"
                                :loading="searching"
                                :disabled="searching || form.IdAtencion!=null"
                            >
                                <template #append>
                                    <v-icon @click="buscarCuenta()" v-if="!form.IdAtencion" :disabled="action!=='create'">mdi-magnify</v-icon>
                                    <v-icon @click="resetForm()" v-if="form.IdAtencion && action=='create'">mdi-delete-empty-outline</v-icon>
                                </template>
                            </v-text-field>
                        </div>

                        
                        <v-btn small icon class="ml-3" v-if="form.IdReferencia" @click="goReport()">
                            <v-icon color="error">mdi-file-pdf-box</v-icon>
                        </v-btn>

                        <v-chip small label :color="form.Estado?.Color || ''" dark class="ml-3" v-if="form.IdReferencia">
                            {{ form.Estado?.Descripcion }}
                        </v-chip>

                        <v-spacer></v-spacer>
                        <v-btn @click="close()" icon>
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
                        <Paciente :meta="meta" :form="form" class="ma-5"/>
                    </v-tab-item>
                    <v-tab-item value="datos">
                        <Datos :meta="meta" :form="form" class="ma-5"/>
                    </v-tab-item>
                    <v-tab-item value="anamnesis">
                        <Anamnesis :form="form" class="ma-2"/>
                    </v-tab-item>
                    <v-tab-item value="diagnostico">
                        <v-row class="ma-2">
                            <v-col cols="12">
                                <Diagnosticos :form="form" :meta="meta" />

                                <span class="text-caption ml-2 red--text"
                                    v-if="form.errors.has('Diagnosticos')"
                                    v-html="form.errors.get('Diagnosticos')"
                                ></span>
                            </v-col>
                            <v-col cols="12">
                                <Tratamientos :form="form" :unidadesTiempo="meta.unidadesTiempo" />
                            </v-col>
                        </v-row>
                    </v-tab-item>
                    <v-tab-item value="apoyo-dx">
                        <v-row class="ma-2">
                            <v-col cols="12">
                                <Procedimientos :form="form" />
                            </v-col>
                        </v-row>
                    </v-tab-item>
                    <v-tab-item value="anexos">
                        anexos....
                    </v-tab-item>
                    <v-tab-item value="notas">
                        <v-row class="ma-2">
                            <v-col cols="12">
                                <Notas :form="form" />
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
                <v-btn color="primary"
                    v-if="action=='create'"
                    @click="onSubmit(true)"
                    :loading="saving"
                >
                    Guardar y Enviar
                </v-btn>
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

            formSearch: new Form({
                // NumeroCuenta: '661853',
                NumeroCuenta: '651166',
            }),

            form: new Form({
                IdAtencion: null,
                IdCuenta: null,

                Paciente: {
                    IdPaciente: null,
                    CodigoDocumento: 1,
                    NroDocumento: null,
                    NroHistoria: null,
                    ApellidoMaterno: null,
                    ApellidoPaterno: null,
                    Nombres: null,
                    IdTipoSexo: null,
                    FechaNacimiento: null,
                    Direccion: null,
                    UbigeoActual: null,
                    UbigeoReniec: null,
                    Celular: null,

                    IdSiaSis: null,
                    IdFinanciador: null,    //id_financiador
                    IdTipoSeguro: null,
                    NroSeguro: null,        //num_afil
                    FechaVencimiento: null, //fecha_vencimiento_sis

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
                    NroSeguro: null,
                    FechaVenceSeguro: null,
                },

                Diagnosticos: [],
                Tratamientos: [],
                Procedimientos: [],
                Notas: null,

           
                IdCarteraServicio: null,
                DescCarteraServicio: null,

                // memory
                IpressDestinoDescripcion: null,
                UpssDestinoDescripcion: null,
                UpssOrigenDescripcion: null,

                // propios
                IdReferencia: null,
                CodigoTipoRegistro: "4", // SIHCE  Externos
                CodigoTipoAtencion: "R", //R
                CodigoTipoEnvio: "R", //R
                FechaRegistro: null,
                CodigoIpressOrigen: null,
                CodigoUpssOrigen: null,

                CodigoIpressDestino: null,
                CodigoUpssDestino: null,
                IdEspecialidad: null,
                CodigoMotivo: null,
                MotivoDescripcion: null,
                IdCondicionPaciente: null,
                Transportes: [],

                DescEstabOrigen: null,
                DescEstabDestino: null,
                DescServicioOrigen: null,
                DescServicioDestino: null,

                UpssOrigenDescripcion: null,

                ResponsableReferencia: {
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
            },
            loadingMeta: false,
            loadedMeta: false,

            tabs: [
                { text: 'Paciente', value: 'paciente' },
                { text: 'Datos', value: 'datos' },
                // { text: 'General', value: 'general' },
                { text: 'Anamnesis', value: 'anamnesis' },
                { text: 'Diagnostico', value: 'diagnostico' },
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
        })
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

            if(tab=='anamnesis') {
                const errors = this.form.errors
                let props = Object.keys(this.form.Cita).map( prop => `Cita.${prop}`)
                props.push('Cita')
                const hasAnyError = props.some( prop => errors.has(prop) )
                return hasAnyError
            }

            if(tab=='diagnostico') {
                const errors = this.form.errors.all()
                const hasAnyErrorDiagnosticos = Object.keys(errors).some( prop => prop.startsWith('Diagnosticos') )
                const hasAnyErrorTratamientos = Object.keys(errors).some( prop => prop.startsWith('Tratamientos') )
                return hasAnyErrorDiagnosticos || hasAnyErrorTratamientos
            }

            if(tab=='notas') {
                const errors = this.form.errors.all()
                const hasAnyError = Object.keys(errors).some( prop => prop.startsWith('Notas') )
                return hasAnyError
            }

            if(tab=='datos') {
                const errors = this.form.errors.all()
                const hasAnyErrorRR = Object.keys(errors).some( prop => prop.startsWith('ResponsableReferencia') )
                const hasAnyErrorRE = Object.keys(errors).some( prop => prop.startsWith('ResponsableEstab') )


                const otherFields = [
                    'IdEstabOrigen',
                    'IdEstabDestino',
                    'IdServicioOrigen',
                    'IdServicioDestino',
                    'IdEspecialidad',
                    'IdMotivoReferencia',
                    'IdCondicionPaciente',
                    'Transportes',
                ]

                const hasAnyErrorOthers = otherFields.some(field => this.form.errors.has(field))



                return hasAnyErrorRR || hasAnyErrorRE || hasAnyErrorOthers
            }
        },


        goReport() {
            const url = `/refcon/referencias/${this.form.IdReferencia}/reporte`
            window.open(url, '_blank')
        },


        resetForm() {
            this.form.clear()
            this.form.reset()
            this.formSearch.clear()
            this.formSearch.reset()
            this.formSearch.NumeroCuenta = null
        },

        async buscarCuenta() {
            try {
                this.searching = true
                const {data} = await this.formSearch.get(`/refcon/referencias/buscar/cuenta?NumeroCuenta=${this.formSearch.NumeroCuenta}`)
                this.form.fill(data.data)                
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrió un error al buscar la cuenta.')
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
                this.form.IdEstabOrigen = this.IdEstablecimiento
                this.form.FechaHora = this.$moment().format('YYYY-MM-DD HH:mm')
            }else {
                this.loading = true
                const {data} = await axios.get(`${this.apiResource}/${item.IdReferencia}`)
                this.loading = false
                this.form.fill(data.data)


                this.formSearch.NumeroCuenta = this.form.IdCuenta
            }
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.formSearch.clear()
            this.formSearch.reset()
            this.formSearch.NumeroCuenta = null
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

        async onSubmit(enviar=false) {
            try {
                this.saving = true
                this.form.clear()

                this.form.Enviar = enviar

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdReferencia}`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Referencia registrada!')
                    this.$emit('submited', { action: this.action, item: data.data })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Referencia actualizada!')
                    this.$emit('submited', { action: this.action, item: data.data })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Referencia eliminada!')
                    this.$emit('submited', { action: this.action, item: this.form.data() })
                }
                this.close()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },
    }
}
</script>