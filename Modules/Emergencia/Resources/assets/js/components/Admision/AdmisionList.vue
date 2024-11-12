<template>
    <v-card outlined class="mt-2">
        <v-card-title>
            <v-icon left>{{icon}}</v-icon>
            {{ title }}
            <!-- <v-btn icon class="ml-3" :loading="loading">
                <v-icon @click="getData()">mdi-magnify</v-icon>
            </v-btn> -->
            <v-spacer></v-spacer>
            <!-- <v-btn color="info" small @click="consultaSIS()" class="mr-3"> Consulta SIS</v-btn> -->
            <v-btn color="primary" small @click="clickCrud('create', null, null)" rounded>
                <v-icon left>mdi-plus</v-icon>
                Nuevo
            </v-btn>
        </v-card-title>

        <v-card-text class="pa-0">
            <v-row class="pa-3 mb-3">
                <!-- IdTipoServicio -->
                <v-col cols="12" sm="6">
                    <v-autocomplete dense outlined
                        :items="_tiposServicios"
                        label="Tipo de servicio"
                        v-model="form.IdTipoServicio"
                        hide-details="auto"
                        :error="form.errors.has('IdTipoServicio')"
                        :error-messages="form.errors.get('IdTipoServicio')"
                        @change="() => {
                            form.IdServicio = null
                            getData()
                        }"
                    ></v-autocomplete>
                </v-col>
                <!-- IdServicio -->
                <v-col cols="12" sm="6">
                    <v-autocomplete dense outlined clearable
                        :items="_servicios"
                        label="Servicio"
                        v-model="form.IdServicio"
                        hide-details="auto"
                        :error="form.errors.has('IdServicio')"
                        :error-messages="form.errors.get('IdServicio')"
                        @change="getData()"
                    ></v-autocomplete>
                </v-col>

                <!-- TipoFecha -->
                <v-col cols="12" sm="6" md="2">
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
                <v-col cols="12" sm="6" md="2">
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

                <!-- NroCuenta -->
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense outlined
                        type="search"
                        placeholder="Buscar filtro"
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
                                    placeholder="Filtro"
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
            </v-row>

            <v-data-table
                :headers="_headers"
                :items="items"
                :loading="loading"
                disable-sort
                disable-filtering
                disable-pagination
                hide-default-footer
                mobile-breakpoint="0"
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

                <template v-slot:[`item.Recibido`]="{ item }" >
                    <v-icon color="green" v-if="item.Recibido" title="Confirmado">mdi-check-bold</v-icon>
                    <v-icon color="error" v-else title="Pendiente">mdi-clock-outline</v-icon>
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
                        <v-icon small>mdi-file-pdf-box</v-icon>
                    </v-btn>
                </template>

                <template v-slot:[`item.Egreso`]="{ item }" >
                    <v-menu offset-y>
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn x-small
                                :class="item.TieneEgreso? 'success': ''"
                                v-bind="attrs"
                                v-on="on"
                            >
                                Egreso
                                <v-icon right>mdi-arrow-top-right</v-icon>
                            </v-btn>
                        </template>
                        <v-list dense class="py-0">
                            <v-list-item @click="openEgresoForm('create', item)" v-if="!item.TieneEgreso">
                                <v-list-item-title>Generar</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="openEgresoForm('show', item)" v-if="item.TieneEgreso">
                                <v-list-item-title>Ver</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="openEgresoForm('delete', item)" v-if="item.TieneEgreso">
                                <v-list-item-title>Eliminar</v-list-item-title>
                            </v-list-item>
                        </v-list>
                    </v-menu>
                </template>

                <template v-slot:[`item.actions`]="{ item, index }" >
                    <v-btn @click="clickCrud('edit', item, index )" icon small title="Ver Admision">
                        <v-icon small>mdi-eye</v-icon>
                    </v-btn>
                    <!--v-btn @click="printInvoice(item)" icon small title="Ticket Admision">
                        <v-icon small>mdi-receipt</v-icon>
                    </v-btn>
                    <v-btn @click="printHistoria(item)" icon small title="HC.Emergencia">
                        <v-icon small>mdi-file</v-icon>
                    </v-btn-->


                    <v-btn
                        v-if="item.Estancias.length < 2"
                        icon
                        @click="printPulsera(item.IdAtencion)"
                        small
                    >
                        <v-icon small>mdi-watch</v-icon>
                    </v-btn>
                    <v-menu bottom offset-y v-else>
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn icon
                                class="ma-0"
                                v-bind="attrs"
                                v-on="on"
                                color="primary"
                                small
                            >
                                <v-icon small>mdi-watch</v-icon>
                            </v-btn>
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

                    

                </template>
            </v-data-table>
        </v-card-text>

        <v-card-actions>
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
        </v-card-actions>
        <BrazaleteDoc ref="don_mdl_rep_vw" />

        <FuaForm ref="FuaForm" />
        <EgresoForm ref="EgresoForm" @submited="handleEgresoForm" />
    </v-card>
</template>

<script>
import {mapState} from 'vuex'
import BrazaleteDoc from "@moduleHosp/components/admision/BrazaleteDoc";
import FuaForm from '@moduleSIS/components/Fua/FuaForm.vue'
import EgresoForm from '../Egreso/EgresoForm.vue'

export default {
    components: {
        BrazaleteDoc,
        FuaForm,
        EgresoForm,
    },
    data() {
        return {
            icon: 'mdi-clipboard-file-outline',
            title: 'ADMISIÓN - EMERGENCIA | HOSPITALIZACIÓN',
            loading: false,
            apiResource: 'hospitalizacion/admision',

            form: new Form({
                IdTipoServicio: null,
                IdServicio: null,
                TipoFecha: null,
                Fecha: null,
                BuscarPor: null,
                BuscarTexto: null,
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
                { text: 'Cuenta', value: 'IdCuentaAtencion' },
                { text: 'F.Ingreso', value: 'FechaHoraIngreso' },
                { text: 'Paciente', value: 'Paciente' },
                { text: 'Historia', value: 'NumeroHistoria' },
                { text: 'Archivo', value: 'NumeroArchivo' },
                { text: 'Servicio Actual', value: 'ServicioActual' },
                { text: 'Recibido', value: 'Recibido' },
                { text: 'Financ.', value: 'Plan' },
                { text: 'Estado Cuenta', value: 'EstadoCuenta', align: 'center' },
                { text: 'Usuario', value: 'UsuarioCrea' },
                { text: 'Filiacion', value: 'Filiacion' },
                { text: 'Egreso', value: 'Egreso', align: 'center' },
                { text: '', value: 'actions', width: 140, align: 'center' },
            ],

            items: [],

            meta: { },

            index: null,
        }
    },

    created() {
        if(localStorage.getItem('AdmisionEmerHosp.IdTipoServicio')) {
            this.form.IdTipoServicio = parseInt(localStorage.getItem('AdmisionEmerHosp.IdTipoServicio')) || null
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
            tiposServicios: state => state.repo.maestras.tiposServicios,
            servicios: state => state.repo.maestras.servicios,
            EmerImprimeFua: state => state.system.config.EmerImprimeFua || false,
        }),

        _tiposServicios() {
            return this.tiposServicios.filter( x => [2, 3].includes(x.IdTipoServicio))
        },

        _servicios() {
            return this.servicios.filter( x => x.IdTipoServicio === this.form.IdTipoServicio)
        },

        serviciosEmergencia() {
            return this.servicios.filter(servicio => servicio.IdTipoServicio == 2)
        },

        _headers() {
            if(this.form.IdTipoServicio == 3) {
                return this.headers
            }else {
                return this.headers.filter(x => x.value !== 'Egreso')
            }
        }
    },

    watch: {
        'form.IdTipoServicio': (val) => {
            if(val){
                localStorage.setItem('AdmisionEmerHosp.IdTipoServicio', val)
            }else {
                localStorage.removeItem('AdmisionEmerHosp.IdTipoServicio')
            }
        },
    },

    methods: {
        openEgresoForm(action, item) {
            this.$refs.EgresoForm.open({action, item})
        },

        handleEgresoForm({action, item}) {
            let atencion = this.items.find(x => x.IdAtencion == item.IdAtencion)

            if( atencion === undefined ) return

            if(action === 'create') {
                atencion.TieneEgreso = true
                atencion.FechaHoraEgreso = item.Fecha
                atencion.Recibido = true
            }

            if(action === 'delete') {
                atencion.TieneEgreso = false
                atencion.FechaHoraEgreso = null
                atencion.Recibido = false
            }
        },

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

            if(action==='create') {
                item = {
                    IdTipoServicio: this.form.IdTipoServicio,
                }
            }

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
            if(this.form.IdTipoServicio) newQuery.IdTipoServicio = this.form.IdTipoServicio+''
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



            if(this.$route.query.IdTipoServicio !== undefined) {
                console.log('obtener de la ruta')
                this.form.IdTipoServicio = parseInt(this.$route.query.IdTipoServicio) || null
            }else {
                // valor por defecto
                console.log('valor por defecto', this.form.IdTipoServicio)
            }


            // this.form.IdTipoServicio = this.$route.query.IdTipoServicio? parseInt(this.$route.query.IdTipoServicio): null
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
