<template>
    <v-card>
        <v-card-title>
            <v-icon left>{{icon}}</v-icon>
            {{ title }}
            <!-- <v-btn icon class="ml-3" :loading="loading">
                <v-icon @click="getData()">mdi-magnify</v-icon>
            </v-btn> -->
            <!-- <v-btn color="info" small @click="consultaSIS()" class="mr-3"> Consulta SIS</v-btn> -->
            <v-btn small icon color="primary" class="ml-1" @click="clickCrud('create', null, null)">
                <v-icon>mdi-plus</v-icon>
            </v-btn>

            <v-spacer></v-spacer>
        </v-card-title>

        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row dense>
                <!-- TipoFecha -->
                <v-col cols="6" sm="4" md="3">
                    <v-select dense outlined
                        :items="['Ingreso', 'Egreso']"
                        label="Tipo Fecha"
                        v-model="form.TipoFecha"
                        hide-details="auto"
                        :error="form.errors.has('TipoFecha')"
                        :error-messages="form.errors.get('TipoFecha')"
                        @change="getData()"
                    ></v-select>
                </v-col>
                <!-- Fecha -->
                <v-col cols="6" sm="4" md="3">
                    <v-text-field dense outlined clearable
                        type="date"
                        label="Fecha"
                        v-model="form.Fecha"
                        hide-details="auto"
                        :error="form.errors.has('Fecha')"
                        :error-messages="form.errors.get('Fecha')"
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>

                <!-- IdServicio -->
                <v-col cols="12" sm="4" md="6">
                    <v-autocomplete dense outlined clearable
                        :items="serviciosEmergencia"
                        label="Consultorio"
                        v-model="form.IdServicio"
                        hide-details="auto"
                        :error="form.errors.has('IdServicio')"
                        :error-messages="form.errors.get('IdServicio')"
                        @change="getData()"
                    ></v-autocomplete>
                </v-col>

                <!-- NroCuenta -->
                <v-col cols="10" sm="10" md="6">
                    <v-text-field dense outlined clearable
                        type="search"
                        label="Buscar filtro"
                        v-model="form.BuscarTexto"
                        hide-details="auto"
                        :error="form.errors.has('BuscarTexto')"
                        :error-messages="form.errors.get('BuscarTexto')"
                        @keyup.enter="getData()"
                        class="input-prepend"
                    >
                        <template #prepend>
                            <div style="width: 150px;">
                                <v-select dense outlined
                                    :items="filtros"
                                    label="Filtro"
                                    v-model="form.BuscarPor"
                                    hide-details="auto"
                                    :error="form.errors.has('BuscarPor')"
                                    :error-messages="form.errors.get('BuscarPor')"
                                    @search="getData()"
                                ></v-select>
                            </div>
                        </template>
                    </v-text-field>
                </v-col>
                <v-col cols="2" sm="2" md="2" small class="text-left">
                    <v-btn class="primary" small fab @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                </v-col>
                <v-col cols="12" sm="12" md="12" class="mb-2">
                    <v-data-table dense
                        :headers="headers"
                        :items="items"
                        :loading="loading"
                        disable-sort
                        disable-filtering
                        disable-pagination
                        hide-default-footer
                        class="mt-2 elevation-2 rounded"
                    >

                        <template v-slot:[`item.FechaHoraIngreso`]="{ item }" >
                            {{ item.FechaHoraIngreso | moment('DD/MM/YYYY HH:mm') }}
                        </template>

                        <template v-slot:[`item.Paciente`]="{ item }" >
                            {{ item.Paciente | capitalize }}
                        </template>

                        <template v-slot:[`item.ServicioActual`]="{ item }" >
                            {{ item.ServicioActual | capitalize }}
                        </template>

                        <template v-slot:[`item.LlegoAlServicio`]="{ item }" >
                            <v-icon color="green" v-if="item.LlegoAlServicio" small>mdi-check</v-icon>
                        </template>

                        <template v-slot:[`item.EstadoCuenta`]="{ item }" >
                            <v-chip x-small dark
                                :color="item.EstadoCuentaColor"
                            >{{item.EstadoCuenta}}</v-chip>
                        </template>

                        <template v-slot:[`item.Estado`]="{ item }" >
                            <v-chip x-small dark
                                :color="item.EstadoColor"
                            >{{item.Estado}}</v-chip>
                        </template>

                        <template v-slot:[`item.Filiacion`]="{ item }" >
                            <v-btn @click="goHojaFiliacion(item.IdPaciente)" icon small title="Hoja de Filiación">
                                <v-icon color="error">mdi-file-pdf-box</v-icon>
                            </v-btn>
                        </template>

                        <template v-slot:[`item.actions`]="{ item, index }" >
                            <v-menu offset-y>
                            <template v-slot:activator="{ on, attrs }">
                                    <v-btn icon small
                                        v-bind="attrs"
                                        v-on="on"
                                    >
                                        <v-icon small>mdi-cog</v-icon>
                                    </v-btn>
                                </template>
                            <v-list dense>
                                <v-list-item @click="clickCrud('edit', item, index )" icon small title="Editar Admisión">
                                    <v-list-item-title class="success--text">
                                        <v-icon small class="success--text" left>mdi-pencil</v-icon>
                                        Editar
                                    </v-list-item-title>
                                </v-list-item>
                                <!-- <v-list-item @click="printInvoice(item)" icon small title="Ticket Admisión">
                                    <v-list-item-title class="error--text">
                                            <v-icon small class="error--text" left>mdi-file</v-icon>
                                            Ticket Admisión
                                        </v-list-item-title>
                                </v-list-item>
                                <v-list-item @click="printHistoria(item)" icon small title="H.C. Emergencia">
                                    <v-list-item-title class="purple--text">
                                            <v-icon small class="purple--text" left>mdi-file-account</v-icon>
                                            H.C. Emergencia
                                        </v-list-item-title>
                                </v-list-item> -->


                                <v-list-item
                                    v-if="item.Estancias.length < 2"
                                    icon
                                    @click="printPulsera(item.IdAtencion)"
                                    small
                                >
                                <v-list-item-title>
                                            <v-icon small left>mdi-watch</v-icon>
                                            Brazalete
                                        </v-list-item-title>
                                </v-list-item>
                                <v-menu bottom offset-y v-else>
                                    <template v-slot:activator="{ on, attrs }">
                                        <v-list-item icon
                                            class="ma-0"
                                            v-bind="attrs"
                                            v-on="on"
                                            color="primary"
                                            small
                                        >
                                            <v-list-item-title class="primary--text">
                                                <v-icon small class="primary--text" left>mdi-watch</v-icon>
                                                Brazalete
                                            </v-list-item-title>
                                        </v-list-item>
                                    </template>
                                    <v-list dense>
                                    <v-list-item
                                        v-for="(estancia, index) in item.Estancias"
                                        :key="index"
                                        @click="printPulsera(item.IdAtencion, estancia.IdEstancia)"
                                    >
                                        <v-list-item-title class="success--text">
                                        <v-icon left x-small color="success"> mdi-printer </v-icon>
                                        {{ estancia.Servicio }}
                                        </v-list-item-title>
                                    </v-list-item>
                                    </v-list>
                                </v-menu>

                                <!-- Fua -->
                                <v-btn icon small title="Fua"
                                    @click="printFua(item)"
                                    v-if="EmerImprimeFua && item.IdTipoFinanciamiento==2"
                                    :color="item.IdFua ? 'info' : null"
                                >
                                    <v-icon small>mdi-table</v-icon>
                                </v-btn>
                            </v-list>
                        </v-menu>
                        </template>

                    </v-data-table>
                </v-col>
                <v-col cols="12" sm="2" md="2">
                    <v-select dense outlined
                        v-model="itemsPerPage"
                        :items="[10, 25, 50, 100]"
                        label="Ítems por página"
                        hide-details="auto"
                        @change="getData()"
                    ></v-select>
                </v-col>
                <v-col cols="12" sm="10" md="10">
                    <v-pagination
                        v-model="form.page"
                        :length="pageCount"
                        total-visible="7"
                        @input="getData(false)"
                    ></v-pagination>
                </v-col>
            </v-row>
        </v-card-text>

        <!-- <v-card-actions>
            <div style="width: 120px;">
                <v-select dense outlined
                    v-model="itemsPerPage"
                    :items="[10, 25, 50, 100]"
                    label="Item por pagina"
                    hide-details="auto"
                    @change="getData()"
                ></v-select>
            </div>
            <v-pagination class="mx-auto"
                v-model="form.page"
                :length="pageCount"
                total-visible="7"
                @input="getData(false)"
            ></v-pagination>
        </v-card-actions> -->
        <BrazaleteDoc ref="don_mdl_rep_vw" />

        <FuaForm ref="FuaForm" />
    </v-card>

</template>

<script>
import {mapState} from 'vuex'
import BrazaleteDoc from "@moduleHosp/components/admision/BrazaleteDoc";
import FuaForm from '@moduleSIS/components/Fua/FuaForm.vue'

export default {
    components: {
        BrazaleteDoc,
        FuaForm
    },
    data() {
        return {
            icon: 'mdi-clipboard-file-outline',
            title: 'ADMISIÓN DE EMERGENCIA',
            loading: false,
            apiResource: 'hospitalizacion/admision',

            form: new Form({
                TipoFecha: null,
                Fecha: null,
                BuscarPor: null,
                BuscarTexto: null,
                IdServicio: null,
                page: null,
            }),

            pageCount: 0,
            itemsPerPage: 10,

            filtros: [
                { text: 'N° Cuenta', value: 'NroCuenta' },
                { text: 'N° Historia Clínica', value: 'NumeroHistoria' },
                { text: 'N° Archivo', value: 'NumeroArchivo' },
                { text: 'Apellidos y Nombres', value: 'ApellidosNombres' },
            ],

            headers: [
                { text: 'N° Cuenta', value: 'IdCuentaAtencion', align: 'center' },
                { text: 'Fecha Ingreso', value: 'FechaHoraIngreso', align: 'center' },
                { text: 'Paciente', value: 'Paciente' },
                { text: 'N° Historia Clínica', value: 'NumeroHistoria', align: 'center' },
                { text: 'N° Archivo', value: 'NumeroArchivo', align: 'center' },
                { text: 'Consultorio Actual', value: 'ServicioActual' },
                { text: 'Llegó al Servicio', value: 'LlegoAlServicio', align: 'center' },
                { text: 'Financiamiento', value: 'Plan', align: 'center' },
                { text: 'Estado Cuenta', value: 'EstadoCuenta', align: 'center' },
                // { text: 'Estado Atención', value: 'Estado', align: 'center' },
                { text: 'Usuario', value: 'UsuarioCrea' },
                { text: 'Filiación', value: 'Filiacion', align: 'center' },
                { text: 'Acciones', value: 'actions', width: 70, align: 'center' },
            ],

            items: [],

            meta: { },

            index: null,
        }
    },

    mounted() {
        this.loadFiltro()
        this.getData()
    },

    beforeDestroy() {
        this.finishSocket()
    },

    computed: {
        ...mapState({
            servicios: state => state.repo.maestras.servicios,
            EmerImprimeFua: state => state.system.config.EmerImprimeFua || false,
        }),

        serviciosEmergencia() {
            return this.servicios.filter(servicio => servicio.IdTipoServicio == 2)
        }
    },

    methods: {
        goHojaFiliacion(IdPaciente) {
            window.open(`/archivoclinico/pacientes/${IdPaciente}/hoja-filiacion`, '_blank')
        },

        startSocket() {
            Echo.private('auth').listen('.nuevo-triaje', (e) => {
                const data = e.payload
                this.$play();
                this.$toast('info', `Nuevo triaje registrado. Codigo: ${data.IdTriaje}`, {
                    timeout: 5000,
                })
            })
        },

        finishSocket() {
            Echo.leave("auth");
        },

        printPulsera(idAtencion, idEstancia = null) {
            this.$refs.don_mdl_rep_vw.openModal(
                `/${this.apiResource}/print/${idAtencion}${
                idEstancia ? "?idEstancia=" + idEstancia : ""
                }`
            );
        },

        async consultaSIS() {
            try {
                const {data} = await this.form.get('/consulta-sis')
            } catch (error) {
                this.$toast('error', error.message)
            } finally {

            }
        },

        printInvoice(item) {
            const url = `/emergencia/admisiones/${item.IdAtencion}/bill?session=${this.$user().session_id}`
            window.open(url,'_blank');
        },

        printHistoria(item) {
            const url = `/emergencia/admisiones/${item.IdAtencion}/historia`
            window.open(url,'_blank');
        },


        clickCrud(action='create', item=null, index=null) {
            this.$emit('click:crud', {action, item, index})
        },

        clearFiltro() {
            this.form.clear()
            this.form.reset()
            this.getData()
        },

        saveFiltro(){
            const beforeQuery = {...this.$route.query}
            const newQuery = {}

            newQuery.Fecha = this.form.Fecha
            if(this.form.Orden) newQuery.Orden = this.form.Orden
            if(this.form.IdServicio) newQuery.IdServicio = this.form.IdServicio+''
            if(this.form.BuscarPor) newQuery.BuscarPor = this.form.BuscarPor
            if(this.form.BuscarTexto) newQuery.BuscarTexto = this.form.BuscarTexto
            if(this.page) newQuery.Page = this.page+''
            if(this.itemsPerPage) newQuery.ItemsPerPage = this.itemsPerPage+''

            if( JSON.stringify(beforeQuery) !== JSON.stringify(newQuery) ){
                this.$router.replace({
                    name: this.$route.name,
                    query: newQuery
                })
            }
        },

        loadFiltro(){
            this.itemsPerPage = this.$route.query.ItemsPerPage? parseInt(this.$route.query.ItemsPerPage): 10

            this.form.TipoFecha = this.$route.query.TipoFecha || 'Ingreso'

            this.form.BuscarPor = this.$route.query.BuscarPor || 'NroCuenta'
            if(this.$route.query.BuscarTexto) this.form.BuscarTexto = this.$route.query.BuscarTexto

            this.form.IdServicio = this.$route.query.IdServicio? parseInt(this.$route.query.IdServicio): null
            this.page = this.$route.query.Page? parseInt(this.$route.query.Page): null

            if(this.$route.query.Fecha===undefined){
                this.form.Fecha = this.$moment().format('YYYY-MM-DD')
            }else{
                this.form.Fecha = this.$route.query.Fecha || null
            }

            this.getData(false)
        },


        async getData(resetPage=true) {
            if(resetPage) this.page = 1

            this.saveFiltro()

            try {
                this.loading = true
                const params = {
                    ...this.form.data(),
                    itemsPerPage: this.itemsPerPage,
                }
                const {data} = await this.form.get('/emergencia/admisiones', {params})
                this.items = data.data
                this.pageCount = data.meta.last_page
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        updateItem({action, item, index}){
            // console.log(action, item, index)
            if(action=='edit'){
                const index = this.items.findIndex(x => x.IdPaciente==item.IdPaciente)
                this.items.splice(index, 1, item)
            }else{
                this.clearFiltro()
            }
        },


        printFua(atencion) {
            if(atencion.IdFua) {
                this.$refs.FuaForm.open({
                    action: 'edit',
                    item: {
                        IdFua: atencion.IdFua
                    }
                })
            }else {
                this.$refs.FuaForm.open({
                    action: 'create',
                    item: {
                        IdAtencion: atencion.IdAtencion
                    }
                })
            }
        },
    }
}
</script>

<style scoped>
    .input-prepend >>> .v-input__prepend-outer {
        margin-top: 0px !important;
    }
</style>
