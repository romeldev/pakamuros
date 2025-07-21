<template>
    <v-card class="elevation-0">
        <v-card-title>
            <v-icon left>{{ icon }}</v-icon>
            <b>{{ title }}</b>
            <v-btn small icon color="primary" class="ml-1"
                @click="clickCrud()"
                v-if="$canItem('Fuas', 'Agregar')"
            >
                <v-icon>mdi-plus</v-icon>
            </v-btn>
            <v-spacer></v-spacer>
            <v-btn icon color="error" @click="showTutoFarmacia()">
                <v-icon x-large>mdi-youtube</v-icon>
            </v-btn>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text >
            <v-row dense>
                <v-col cols="12" sm="6" md="5" lg="4">
                    <v-text-field dense outlined
                        type="search" clearable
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
                <v-col cols="12" sm="6" md="4" lg="3">
                    <CBuscadorEmpleado @selected="selected" :label="'Digitador'" />
                </v-col>
                <v-col cols="12" sm="6" md="3" lg="3">
                    <v-autocomplete dense outlined clearable
                        :items="meta.mServicios"
                        label="Servicio"
                        v-model="form.IdServicio"
                        hide-details="auto"
                        :error="form.errors.has('ServicioId')"
                        :error-messages="form.errors.get('ServicioId')"
                        @change="getData()"
                    ></v-autocomplete>
                </v-col>
                <!-- Estado -->
                <v-col cols="12" sm="6" md="3">
                    <v-autocomplete dense outlined multiple
                        :items="meta.fuaEstados"
                        label="Estado"
                        clearable
                        v-model="form.Estado"
                        hide-details="auto"
                        :error="form.errors.has('Estado')"
                        :error-messages="form.errors.get('Estado')"
                        @keyup.enter="getData()"
                    ></v-autocomplete>
                </v-col>

                <!-- Desde -->
                <v-col cols="6" sm="6" md="3">
                    <v-text-field dense outlined clearable
                        type="date"
                        label="Desde"
                        v-model="form.FechaInicio"
                        hide-details="auto"
                        :error="form.errors.has('FechaInicio')"
                        :error-messages="form.errors.get('FechaInicio')"
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
                <!-- Hasta -->
                <v-col cols="6" sm="6" md="3">
                    <v-text-field dense outlined clearable
                        type="date"
                        label="Hasta"
                        v-model="form.FechaFin"
                        hide-details="auto"
                        :error="form.errors.has('FechaFin')"
                        :error-messages="form.errors.get('FechaFin')"
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>

                <!-- Envio (estado) -->
                <v-col cols="12" sm="6" md="3">
                    <v-autocomplete dense outlined clearable
                        :items="estadosEnvio"
                        label="Envío"
                        v-model="form.EstadoEnvio"
                        hide-details="auto"
                        :error="form.errors.has('EstadoEnvio')"
                        :error-messages="form.errors.get('EstadoEnvio')"
                        @keyup.enter="getData()"
                    ></v-autocomplete>
                </v-col>
                
                <!-- FormatoManual -->
                <v-col cols="6" sm="auto">
                    <v-checkbox dense outlined
                        true-value="1"
                        false-value="0"
                        class="custom-checkbox"
                        label="Formato Manual"
                        v-model="form.FormatoManual"
                        hide-details="auto"
                        @change="getData()"
                    ></v-checkbox>
                </v-col>

                <v-col cols="2" md="1" sm="1" class="text-left">
                    <v-btn fab small class="primary ml-2" @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                </v-col>
                <!-- <v-col cols="2" sm="6" md="3">
                    <v-btn class="primary" @click="getData()">
                        <v-icon left>mdi-magnify</v-icon>
                        BUSCAR
                    </v-btn>
                </v-col> -->
                <v-col cols="12" class="mb-2 mt-2">
                    <v-data-table
                        :headers="headers"
                        :items="items"
                        disable-sort
                        disable-filtering
                        disable-pagination
                        hide-default-footer
                        :loading="loading"
                        class="elevation-2 rounded"
                    >
                        <template v-slot:[`item.FechaAtencion`]="{ item }" >
                            {{ item.FechaAtencion | moment('DD/MM/YYYY HH:mm') }}
                        </template>
                        <template v-slot:[`item.FechaRegistro`]="{ item }" >
                            {{ item.FechaRegistro | moment('DD/MM/YYYY HH:mm') }}
                        </template>

                        <template v-slot:[`item.Estado`]="{ item }" >

                            <v-chip x-small dark
                                :color="item.Estado.Color"
                            >{{item.Estado.Descripcion}}</v-chip>

                            <v-chip x-small dark label outlined
                                color="yellow darken-4"
                                v-if="item.IdPaqueteActual"
                            >PAQ ID: {{item.IdPaqueteActual}}</v-chip>

                        </template>

                        <template v-slot:[`item.EstadoEnvio`]="{ item }" >
                            <FuaSendStatus :status-value="item.EstadoEnvio" />
                        </template>

                        <template v-slot:[`item.actions`]="{ item, index }" >
                            <v-menu offset-y>
                                <template v-slot:activator="{ on, attrs }">
                                    <v-btn icon small
                                        v-bind="attrs"
                                        v-on="on"
                                        :loading="synchronizing.includes(item.IdFua)"
                                    >
                                    <v-icon color="primary" title="Actualizar">mdi-update</v-icon>
                                    </v-btn>
                                </template>
                                <v-list dense>
                                    <v-list-item @click="onSyncFua(item.IdFua, 'farmacia')">
                                        <v-list-item-title class="pink--text">
                                            <v-icon small class="pink--text" left>mdi-alpha-f-circle</v-icon>
                                            Farmacia
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="onSyncFua(item.IdFua, 'diagnosticos')">
                                        <v-list-item-title class="purple--text">
                                            <v-icon small class="purple--text" left>mdi-loupe</v-icon>
                                            Diagnósticos
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="onSyncFua(item.IdFua, 'procedimientos')">
                                        <v-list-item-title class="info--text">
                                            <v-icon small class="info--text" left>mdi-hammer-screwdriver</v-icon>
                                            Procedimientos
                                        </v-list-item-title>
                                    </v-list-item>
                                </v-list>
                            </v-menu>

                            <v-menu offset-y v-if="$canItem('Fuas', 'Consultar') || $canItem('Fuas', 'Modificar') || $canItem('Fuas', 'Eliminar')">
                                <template v-slot:activator="{ on, attrs }">
                                    <v-btn icon small
                                        v-bind="attrs"
                                        v-on="on"
                                    >
                                        <v-icon small>mdi-cog</v-icon>
                                    </v-btn>
                                </template>
                                <v-list dense>
                                    <v-list-item @click="generaReporte(item)" v-if="$canItem('Fuas', 'Consultar')">
                                        <v-list-item-title class="primary--text">
                                                    <v-icon small class="primary--text" left>mdi-file</v-icon>
                                                    Reporte
                                                </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="clickCrud('show', item, index )" v-if="$canItem('Fuas', 'Consultar')">
                                        <v-list-item-title>
                                                    <v-icon small left>mdi-eye</v-icon>
                                                    Ver
                                                </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="clickCrud('edit', item, index )" v-if="$canItem('Fuas', 'Modificar')">
                                        <v-list-item-title class="success--text">
                                                    <v-icon small class="success--text" left>mdi-pencil</v-icon>
                                                    Editar
                                                </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="clickCrud('delete', item, index )" v-if="$canItem('Fuas', 'Eliminar')">
                                        <v-list-item-title class="error--text">
                                                    <v-icon small class="error--text" left>mdi-delete</v-icon>
                                                    Eliminar
                                                </v-list-item-title>
                                    </v-list-item>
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
                        v-model="page"
                        :length="pageCount"
                        total-visible="5"
                        @input="getData(false)"
                    ></v-pagination>
                </v-col>
            </v-row>
        </v-card-text>
        <IframeVideo ref="IframeVideo" />
    </v-card>
</template>

<script>
import IframeVideo from './IframeVideo.vue'
import FuaSendStatus from './FuaSendStatus.vue'

export default {
    components: {
        IframeVideo,
        FuaSendStatus,
    },

    data() {
        return {
            icon: 'mdi-file-multiple-outline',
            title: 'REGISTRO DE FUAS',
            loading: false,
            apiResource: '/sis/fuas',

            form: new Form({
                IdCuenta: null,
                BuscarPor: 'NroCuenta',
                BuscarTexto: null,
                // BuscarPor: 'IdFua',
                // BuscarTexto: '766106',
                FechaInicio: null,
                FechaFin: this.$moment().format('YYYY-MM-DD'),
                Estado: null,
                FormatoManual: 0,
                IdServicio: null,
                IdDigitador: null,
                EstadoEnvio: null,
            }),

            headers: [
                { text: 'ID', value: 'IdFua', align: 'center' },
                { text: 'Fecha Atención', value: 'FechaAtencion', align: 'center' },
                { text: 'Lote', value: 'Lote', align: 'center' },
                { text: 'Correlativo', value: 'Correlativo', align: 'center' },
                { text: 'Servicio', value: 'CodigoPrestacion', align: 'center' },
                { text: 'Periodo', value: 'Periodo', align: 'center' },
                { text: 'N° Cuenta', value: 'Cuentas', align: 'center' },
                { text: 'Mes', value: 'Mes', align: 'center' },
                { text: 'Asegurado', value: 'Asegurado' },
                { text: 'Fecha Creación', value: 'FechaRegistro', align: 'center' },
                { text: 'Digitador', value: 'Digitador' },
                { text: 'Estado', value: 'Estado', align: 'center' },
                { text: 'Envío', value: 'EstadoEnvio', align: 'center' },
                { text: 'Auditor', value: 'Auditor', align: 'center' },
                { text: 'Acciones', value: 'actions', width: 100, align: 'center' },
            ],

            items: [],

            synchronizing: [],

            itemsPerPage: 25,
            pageCount: 0,
            page: 1,

            filtros: [
                { text: 'N° Cuenta', value: 'NroCuenta' },
                { text: 'N° Documento', value: 'NroDocumento' },
                { text: 'N° Historia', value: 'NroHistoria' },
                { text: 'Asegurado', value: 'Asegurado' },
                { text: 'Correlativo', value: 'Correlativo' },
                { text: 'ID FUA', value: 'IdFua' },
            ],

            estadosEnvio: [
                'PENDIENTE',
                'PROCESANDO',
                'OBSERVADO',
                'ACEPTADO',
            ],

            /*fuaEstados: [
                { text: 'ABIERTO', value: 1 },
                { text: 'CERRADO', value: 2 },
                { text: 'EMPAQUETADO', value: 3 },
                { text: 'ENVIADO', value: 4 },
                { text: 'OBSERVADO', value: 5 },
            ],*/

            loadingMeta: false,
            meta:{
                mServicios: [],
                fuaEstados: [],
            }

        }
    },

    mounted() {


        if(this.$route.query.IdCuenta) {
            this.form.IdCuenta = this.$route.query.IdCuenta
        }
        this.getData()
        this.getMeta()
    },

    methods: {
        showTutoFarmacia() {
            // const url = 'https://www.youtube.com/embed/QXridEKmQ8k?si=W3zbzrSp8wKwLj6N'
            // const url = 'https://drive.google.com/file/d/1raqowscK4SmUAWBuYQrMdL2TSUQfgM9X/view'
            const url = 'https://drive.google.com/file/d/1raqowscK4SmUAWBuYQrMdL2TSUQfgM9X/preview'

            this.$refs.IframeVideo.open({ url: url, title: 'Actualizar despacho de farmacia'});
        },

        clickCrud(action='create', item=null, index=null) {
            this.$emit('click:crud', { action, item, index })
        },

        updateItem({ action, item }){
            if(action=='create'){
                this.items.unshift(item)
            } else if(action=='delete'){
                const index = this.items.findIndex(x => x.IdFua == item.IdFua)
                this.items.splice(index, 1)
            } else if(action=='edit'){
                const index = this.items.findIndex(x => x.IdFua == item.IdFua)
                this.items.splice(index, 1, item)
            }
        },

        async getData(resetPage=true) {
            if(resetPage) this.page = 1
            try {
                this.loading = true
                const params = {
                    ...this.form.data(),
                    itemsPerPage: this.itemsPerPage,
                    page: this.page,
                }
                const {data} = await this.form.get(`${this.apiResource}`, {params})
                this.items = data.data
                this.pageCount = data.data.length==0? 0: data.meta.last_page
                this.loading = true
            } catch (error) {
                console.log(error)
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        async onSyncFua(IdFua, Context) {
            try {
                this.synchronizing.push(IdFua)
                const params = { Context }
                const {data} = await this.form.get(`${this.apiResource}/${IdFua}/sync`, {params})


                if(Context=='farmacia'){
                    if(data.success) {
                        this.$toast('success', 'Medicamentos sincronizados correctamente')
                    } else {
                        this.$toast('error', 'Error al sincronizar medicamentos')
                    }
                }

                if(Context=='procedimientos'){
                    if(data.success) {
                        this.$toast('success', 'Procedimientos sincronizados correctamente')
                    } else {
                        this.$toast('error', 'Error al sincronizar procedimientos')
                    }
                }

                if(Context=='diagnosticos'){
                    if(data.success) {
                        this.$toast('success', 'Diagnósticos sincronizados correctamente')
                    } else {
                        this.$toast('error', 'Error al sincronizar diagnósticos')
                    }
                }

            } catch (error) {
                console.log(error)
                this.$toast('error', error.message)
            } finally {
                this.loading = false
                this.synchronizing.splice(this.synchronizing.findIndex(x => x == IdFua), 1)
            }
        },

        generaReporte(item) {
            window.open(`/sis/fuas/${item.IdFua}/pdf`,'_blank');
        },

        async getMeta() {
            try {
                this.loadingMeta = true;
                const params = {service: "getMetaFuaList"};
                const { data } = await this.form.get("/sis/common", { params });
                this.meta = data;
                this.loadedMeta = true;
            } catch (error) {
                this.$toast("error", error.message);
            } finally {
                this.loadingMeta = false;
            }
        },

        selected(IdEmpleado){
            this.form.IdDigitador = IdEmpleado
            this.getData()
        }
    }
}
</script>

<style scoped>
    .input-prepend >>> .v-input__prepend-outer {
        margin-top: 0px !important;
    }
    .custom-checkbox >>> .v-label {
        margin-bottom: 0 !important;
    }
</style>
