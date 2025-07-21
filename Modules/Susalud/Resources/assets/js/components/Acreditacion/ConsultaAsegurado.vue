<template>
    <v-dialog
        v-model="dialog"
        scrollable width="900"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card>
            <v-card-title class="pa-0">
                <v-app-bar
                    color="susalud"
                    dark
                >
                    <!-- <v-app-bar-nav-icon></v-app-bar-nav-icon> -->
                    <v-avatar size="36" class="mr-2">
                        <img
                            src="/build/img/susalud/logo.png"
                            alt="SUSALUD"
                        >
                    </v-avatar>

                    <v-toolbar-title>{{ title }}</v-toolbar-title>
                    <v-spacer></v-spacer>

                    <v-btn icon @click="close()">
                        <v-icon>mdi-close</v-icon>
                    </v-btn>
                </v-app-bar>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-card outlined tile>
                    <v-card-title>
                        <span>BUSQUEDA DEL ASEGURADO</span>
                        <v-spacer></v-spacer>

                        <v-btn class="susalud" dark icon @click="onSearch" :loading="loading">
                            <v-icon>mdi-magnify</v-icon>
                        </v-btn>
                    </v-card-title>
                    <v-card-text>
                        <v-row>
                            <v-col cols="12">
                                <v-autocomplete dense outlined
                                    :items="_iafas"
                                    label="IAFAS"
                                    v-model="form.idReceptor"
                                    hide-details="auto"
                                    :error="form.errors.has('idReceptor')"
                                    :error-messages="form.errors.get('idReceptor')"
                                ></v-autocomplete>
                            </v-col>
        
                            <v-col cols="12" sm="6" md="4">
                                <v-select dense outlined
                                    :items="tiposConsulta"
                                    v-model="tipoConsulta"
                                    label="Tipo de consulta"
                                    hide-details="auto"
                                    @change="changeTipoConsulta"
                                ></v-select>
                            </v-col>
        
                            <v-col cols="12" sm="6" md="4" v-if="tipoConsulta === 'documento'">
                                <v-select dense outlined
                                    :items="meta.tiposDocumentos"
                                    label="Tipo de documento"
                                    v-model="form.tiDocumento"
                                    hide-details="auto"
                                    :error="form.errors.has('tiDocumento')"
                                    :error-messages="form.errors.get('tiDocumento')"
                                ></v-select>
                            </v-col>
        
                            <v-col cols="12" sm="6" md="4" v-if="tipoConsulta === 'documento'">
                                <v-text-field dense outlined
                                    label="N° de documento"
                                    v-model="form.nuDocumento"
                                    hide-details="auto"
                                    :error="form.errors.has('nuDocumento')"
                                    :error-messages="form.errors.get('nuDocumento')"
                                    @keyup.enter="onSearch"
                                ></v-text-field>
                            </v-col>
        
                            <v-col cols="12" sm="6" md="4" v-if="tipoConsulta === 'nombre'">
                                <v-text-field dense outlined
                                    label="Apellido paterno"
                                    v-model="form.apPaternoPaciente"
                                    hide-details="auto"
                                    :error="form.errors.has('apPaternoPaciente')"
                                    :error-messages="form.errors.get('apPaternoPaciente')"
                                ></v-text-field>
                            </v-col>
        
                            <v-col cols="12" sm="6" md="4" v-if="tipoConsulta === 'nombre'">
                                <v-text-field dense outlined
                                    label="Apellido materno"
                                    v-model="form.apMaternoPaciente"
                                    hide-details="auto"
                                    :error="form.errors.has('apMaternoPaciente')"
                                    :error-messages="form.errors.get('apMaternoPaciente')"
                                ></v-text-field>
                            </v-col>
        
                            <v-col cols="12" v-if="tipoConsulta === 'nombre'">
                                <v-text-field dense outlined
                                    label="Nombres"
                                    v-model="form.noPaciente"
                                    hide-details="auto"
                                    :error="form.errors.has('noPaciente')"
                                    :error-messages="form.errors.get('noPaciente')"
                                    @keyup.enter="onSearch"
                                ></v-text-field>
                            </v-col>
                        </v-row>
                    </v-card-text>
                </v-card>

                <v-card outlined tile class="mt-3">
                    <v-card-text class="pa-0">
                        <v-data-table
                            :headers="headers"
                            :items="items"
                            disable-sort
                            disable-filtering
                            disable-pagination
                            hide-default-footer
                            :loading="loading"
                            class="susalud-data-table"
                        >
                            <template v-slot:[`item.paciente`]="{ item }" >
                                {{ item.apPaternoPaciente }} {{ item.apMaternoPaciente }} {{ item.noPaciente }}
                            </template>
                            <template v-slot:[`item._estado`]="{ item }" >
                                <EstadoAsegurado :text="item._estado" />

                                <v-btn
                                    class="susalud mt-1" small
                                    @click="goAcreditar(item)"
                                    :loading="loadingCodigo"
                                    v-if="!!form.idReceptor && form.idReceptor !== 'SUSALUD'"
                                    :disabled="item._estado != 'VIGENTE'"
                                >Acreditar</v-btn>
                                <v-btn
                                    class="susalud mt-1" small
                                    @click="onConsultaSeguro(item)"
                                    :loading="loadingCodigo"
                                    v-if="!!form.idReceptor && form.idReceptor == 'SUSALUD'"
                                >Consultar</v-btn>
                            </template>
                            <!-- <template v-slot:[`item.actions`]="{ item }" >
                                <v-btn
                                    class="warning" small
                                    :loading="loadingCodigo"
                                    v-if="form.idReceptor === 'SUSALUD'"
                                    @click="onConsultaSeguro(item)"
                                >Consulta seguro</v-btn>
                            </template> -->
                        </v-data-table>
                    </v-card-text>
                </v-card>
            </v-card-text>
            
            <v-card-actions>
                <div v-if="!!acreditacion">
                    <v-chip label outlined color="info" @click="onSearchAcreditacion(acreditacion, 'documento')">
                        {{ acreditacion.idTipoDocumento }} - {{ acreditacion.nroDocumento }}
                    </v-chip>
                    <v-chip label outlined color="info" @click="onSearchAcreditacion(acreditacion, 'nombre')">
                        {{ `${acreditacion.apellidoPaterno} ${acreditacion.apellidoMaterno}, ${acreditacion.nombre}` }}
                    </v-chip>
                </div>
            </v-card-actions>
        </v-card>

        <SolicitarAutorizacion ref="SolicitarAutorizacion" @click:accept="handleAcceptAutorization" />
    </v-dialog>
</template>

<script>
import SolicitarAutorizacion from './SolicitarAutorizacion.vue'
import EstadoAsegurado from './EstadoAsegurado.vue'
export default {

    components: {
        SolicitarAutorizacion,
        EstadoAsegurado,
    },

    data() {
        return {
            icon: 'mdi-file-document',
            title: 'SUSALUD - ACREDITACIÓN',
            apiResource: '/susalud/acreditaciones',
            dialog: false,
            saving: false,
            loading: false,
            toggleBtn: 0,

            form: new Form({
                
            }),

            action: null,

            meta: {
                tiposDocumentos: [],
                iafas: [],
            },
            loadingMeta: false,
            loadedMeta: false,

            tipoConsulta: 'documento',
            tiposConsulta: [
                { text: 'Documento', value: 'documento' },
                { text: 'Nombre', value: 'nombre' },
            ],

            form: new Form({
                tiDocumento: '1',
                nuDocumento: null,
                apPaternoPaciente: null,
                apMaternoPaciente: null,
                noPaciente: null,
                // idReceptor: 'SUSALUD', // requerido consulta asegurado
                idReceptor: '10001', // requerido consulta asegurado
            }),

            items: [],

            headers: [
                { text: 'IAFAS', value: '_aseguradora' },
                { text: 'Producto', value: '_producto' },
                { text: 'Paciente', value: 'paciente' },
                { text: 'Parentesco', value: '_parentesco' },
                { text: 'Contratante', value: '_contratante' },
                { text: 'Estado', value: '_estado', align: 'center' },
                { text: 'Codigo(aseg)', value: '_codigoAsegurado' },
                { text: 'Nacimiento', value: '_nacimiento' },
                { text: 'Genero', value: '_genero' },
                // { text: '', value: 'actions' },
            ],

            loadingCodigo: false,

            acreditacion: null,
        }
    },

    mounted() {
        // this.open()
    },

    computed: {
        readonly() {
            return false
        },

        _iafas() {
            return [
                { text: 'Consulta general al registro de afiliados', value: 'SUSALUD' },
                ...this.meta.iafas
            ]
        },
    },

    methods: {

        onSearchAcreditacion(acreditacion, tipoConsulta) {
            this.tipoConsulta = tipoConsulta
            this.form.tiDocumento = null
            this.form.nuDocumento = null
            this.form.apPaternoPaciente = null
            this.form.apMaternoPaciente = null
            this.form.noPaciente = null

            if(tipoConsulta === 'documento') {
                this.form.tiDocumento = acreditacion.idTipoDocumento
                this.form.nuDocumento = acreditacion.nroDocumento
            } else if(tipoConsulta === 'nombre') {
                this.form.apPaternoPaciente = acreditacion.apellidoPaterno
                this.form.apMaternoPaciente = acreditacion.apellidoMaterno
                this.form.noPaciente = acreditacion.nombre
            }
            this.onSearch()
        },

        handleAcceptAutorization(data) {
            this.$emit('click:accept', { action: 'create', item: data })
            this.close()
        },

        async goAcreditar(asegurado) {
            this.$refs.SolicitarAutorizacion.open(this.form.idReceptor, asegurado, this.acreditacion)
        },

        onConsultaSeguro(regafi) {
            this.form.idReceptor = regafi.coAseguradora
            this.items = []
            
            // verificar si tiene appelidos y nombres configurar busqueda por nombre
            if(regafi.apMaternoPaciente && regafi.apPaternoPaciente && regafi.noPaciente) {
                this.tipoConsulta = 'nombre'
                this.form.apPaternoPaciente = regafi.apPaternoPaciente
                this.form.apMaternoPaciente = regafi.apMaternoPaciente
                this.form.noPaciente = regafi.noPaciente
                this.form.tiDocumento = null
                this.form.nuDocumento = null
            } else {
                this.tipoConsulta = 'documento'
                this.form.tiDocumento = regafi.tiDoPaciente || '1'
                this.form.nuDocumento = regafi.nuDoPaciente
            }

            this.consultaAsegurado();
        },

        async open(data = null) {
            this.dialog = true
            if(!this.loadedMeta) this.getMeta()
            this.acreditacion = data?.item || null
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
            this.items = []
            this.acreditacion = null
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaAcreditacionForm',
                }
                const {data} = await this.form.get('/susalud/common', {params})
                this.meta = data
                this.loadedMeta = true
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener los meta datos')
            } finally {
                this.loadingMeta = false
            }
        },

        changeTipoConsulta() {
            this.form.tiDocumento = null
            this.form.nuDocumento = null
            this.form.apPaternoPaciente = null
            this.form.apMaternoPaciente = null
            this.form.noPaciente = null

            if( this.tipoConsulta === 'documento' ) {
                this.form.tiDocumento = '1' // DNI
            }
        },

        onSearch() {
            if(this.form.idReceptor === 'SUSALUD') {
                this.items = []
                this.consultaRegafi()
            } else {
                this.items = []
                this.consultaAsegurado()
            }
        },

        async consultaRegafi() {
            try {
                this.loading = true
                this.form.clear()
                const params = {
                    ...this.form.data()
                }
                const {data} = await axios.post('/susalud/siteds/consulta-regafi', params)
                this.items = data.data.detalles ?? []
            } catch (error) {
                if( error.response?.status === 422 ) {
                    this.form.errors.set(error.response.data.errors)
                }else {
                    this.$toast('error', error.message)
                }
            } finally {
                this.loading = false
            }
        },

        async consultaAsegurado() {
            try {
                this.loading = true
                this.form.clear()
                const params = {
                    ...this.form.data()
                }
                const {data} = await axios.post('/susalud/siteds/consulta-asegurado', params)
                this.items = data.data.detalles ?? []
            } catch (error) {
                if( error.response?.status === 422 ) {
                    this.form.errors.set(error.response.data.errors)
                }else {
                    const errorMessage = error.response.data.message || error.message
                    this.$toast('error', errorMessage)
                }
            } finally {
                this.loading = false
            }
        },

    },
}
</script>
