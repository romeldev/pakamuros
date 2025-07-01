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
                    <v-app-bar-nav-icon></v-app-bar-nav-icon>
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
                            class="custom-header"
                        >
                            <template v-slot:[`item.paciente`]="{ item }" >
                                {{ item.apPaternoPaciente }} {{ item.apMaternoPaciente }} {{ item.noPaciente }}
                            </template>
                            <template v-slot:[`item.actions`]="{ item }" >
                                <v-btn class="primary" small @click="goAcreditar(item)" :loading="loadingCodigo">acreditar</v-btn>
                            </template>
                        </v-data-table>
                    </v-card-text>
                </v-card>
            </v-card-text>
        </v-card>

        <SolicitarAutorizacion ref="SolicitarAutorizacion" />
    </v-dialog>
</template>

<script>
import SolicitarAutorizacion from './SolicitarAutorizacion.vue'
export default {

    components: {
        SolicitarAutorizacion,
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
                // nuDocumento: '72918104',
                nuDocumento: '71949473',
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
                { text: 'Estado', value: '_estado' },
                { text: 'Codigo(aseg)', value: '_codigoAsegurado' },
                { text: 'Nacimiento', value: '_nacimiento' },
                { text: 'Genero', value: '_genero' },
                { text: '', value: 'actions' },
            ],

            loadingCodigo: false,

        }
    },

    mounted() {
        this.open()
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

        async open(data = null) {
            this.dialog = true
            if(!this.loadedMeta) this.getMeta()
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
                this.form.nuDocumento = '72918104'
            }
        },

        onSearch() {
            if(this.form.idReceptor === 'SUSALUD') {
                this.items = []
                this.consultaSeguros()
            } else {
                this.items = []
                this.consultaAsegurado()
            }
        },

        async goAcreditar(item) {
            this.loadingCodigo = true
            const body = this.aseguradoToCodigo(item);
            const consultaCodigo = await this.consultaAseguradoCodigo(body)
            this.loadingCodigo = false

            console.log('consultaCodigo', consultaCodigo)

            this.$refs.SolicitarAutorizacion.open({
                asegurado: item,
                codigo: consultaCodigo,
            })
        },

        aseguradoToCodigo(item)
        {
            return {
                "idReceptor": this.form.idReceptor,
                "apPaternoPaciente": item.apPaternoPaciente,// sometimes
                "noPaciente": item.noPaciente,              // sometimes
                "coAfPaciente": item.coAfPaciente,          // required
                "apMaternoPaciente": item.apMaternoPaciente,// optional
                "tiDocumento": item.tiDoPaciente,           // sometimes
                "nuDocumento": item.nuDoPaciente,           // sometimes
                "coProducto": item.coProducto,              // required
                "deProducto": item.coDescripcion,           // required
                "coInProducto": "",                         // optional
                "nuCobertura": "",                          // optional
                "deCobertura": "",                          // optional
                "caServicio": "",                           // optional
                "coCalservicio": "",                        // optional
                "beMaxInicial": "",                         // optional
                "coTiCobertura": "",                        // optional
                "coSuTiCobertura": "",                      // optional
                "coAplicativoTx": "",                       // optional
                "coEspecialidad": "",                       // required(no)
                "coParentesco": item.coParentesco,          // required
                "nuPlan": item.nuPlan,                      // required
                "nuAutOrigen": "",                          // optional
                "tiAccidente": "",                          // optional
                "feAccidente": "",                          // optional
                "tiCaContratante": item.tiCaContratante,    // required(no)
                "noPaContratante": item.noPaContratante,    // required
                "noContratante": item.noContratante,        // required
                "noMaContratante": item.noMaContratante,    // required
                "tiDoContratante": item.tiDoContratante,    // required
                "idReContratante": item.idReContratante,    // required
                "coReContratante": item.coReContratante,    // required
            }
        },

        async consultaAseguradoCodigo(body) {
            let response = null
            try {
                const {data} = await axios.post('/susalud/siteds/consulta-asegurado-codigo', body)
                response = data
            } catch (error) {
                console.log('error', error.message)
            }
            return response;
        },

        async consultaSeguros() {
            try {
                this.loading = true
                this.form.clear()
                const params = {
                    ...this.form.data()
                }
                const {data} = await axios.post('/susalud/siteds/consulta-seguros', params)
                this.items = data.data
            } catch (error) {
                this.$toast('error', error.message)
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
                this.items = data.data
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        
    },
}
</script>


<style>
.v-expansion-panel-content__wrap {
    padding: 0 !important;
}
</style>

