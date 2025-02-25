<template>
    <v-card outlined>
        <v-card-title class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            {{ title }}
            <v-btn icon color="error" @click="showTutoFarmacia()" class="ml-3">
                <v-icon>mdi-youtube</v-icon>
            </v-btn>

            <v-btn small class="error ml-3" href="/oauth/logout">logout</v-btn>

            <v-spacer></v-spacer>
            <v-btn small color="primary" rounded class="ml-3"
                @click="clickCrud()"
                v-if="$canItem('Fuas', 'Agregar')"
            >
                <v-icon left>mdi-plus</v-icon>
                Nuevo
            </v-btn>
        </v-card-title>
        <v-card-text class="px-0 py-0">
            <v-row class="px-3">
                <!-- Desde -->
                <v-col cols="12" sm="6" md="2">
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
                <!-- IdServicio -->
                <v-col cols="12" sm="6" md="2">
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

                <!-- Estado -->
                <v-col cols="12" sm="6" md="2">
                    <v-select dense outlined multiple
                        :items="meta.fuaEstados"
                        label="Estado"
                        v-model="form.Estado"
                        hide-details="auto"
                        :error="form.errors.has('Estado')"
                        :error-messages="form.errors.get('Estado')"
                        @keyup.enter="getData()"
                    ></v-select>
                </v-col>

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

                <!-- FormatoManual -->
                <v-col cols="12" sm="6" md="2">
                    <v-checkbox dense outlined
                        true-value="1"
                        false-value="0"
                        label="Formato Manual"
                        v-model="form.FormatoManual"
                        hide-details="auto"
                        @change="getData()"
                    ></v-checkbox>
                </v-col>

                <v-col cols="12" sm="6" md="4" class="pt-0 mb-1">
                    <v-select dense outlined clearable
                        :items="meta.mServicios"
                        label="Servicio"
                        v-model="form.IdServicio"
                        hide-details="auto"
                        :error="form.errors.has('ServicioId')"
                        :error-messages="form.errors.get('ServicioId')"
                        @change="getData()"
                    ></v-select>
                </v-col>

                <v-col cols="12" sm="6" md="4" class="pt-0 mb-1">
                    <CBuscadorEmpleado @selected="selected" :label="'Digitador'" />
                </v-col>

            </v-row>
            <v-data-table dense
                :headers="headers"
                :items="items"
                disable-sort
                disable-filtering
                disable-pagination
                hide-default-footer
                :loading="loading"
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
                </template>

                <template v-slot:[`item.actions`]="{ item, index }" >
                    <v-menu offset-y>
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn icon small
                                v-bind="attrs"
                                v-on="on"
                                :loading="synchronizing.includes(item.IdFua)"
                            >
                                 <v-icon>mdi-update</v-icon>
                            </v-btn>
                        </template>
                        <v-list dense class="py-0">
                            <v-list-item @click="onSyncFua(item.IdFua, 'diagnosticos')">
                                <v-list-item-title>
                                    Diágnosticos
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="onSyncFua(item.IdFua, 'farmacia')">
                                <v-list-item-title>
                                    Farmacia
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="onSyncFua(item.IdFua, 'procedimientos')">
                                <v-list-item-title>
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
                                <v-icon>mdi-cog</v-icon>
                            </v-btn>
                        </template>
                        <v-list dense class="py-0">
                            <v-list-item @click="generaReporte(item)" v-if="$canItem('Fuas', 'Consultar')">
                                <v-list-item-title>
                                    <v-icon left>mdi-file</v-icon>
                                    Reporte
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('show', item, index )" v-if="$canItem('Fuas', 'Consultar')">
                                <v-list-item-title>
                                    <v-icon left>mdi-eye</v-icon>
                                    Ver
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('edit', item, index )" v-if="$canItem('Fuas', 'Modificar')">
                                <v-list-item-title>
                                    <v-icon left>mdi-pencil</v-icon>
                                    Editar
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('delete', item, index )" v-if="$canItem('Fuas', 'Eliminar')">
                                <v-list-item-title class="error--text">
                                    <v-icon left color="error">mdi-delete</v-icon>
                                    Eliminar
                                </v-list-item-title>
                            </v-list-item>
                        </v-list>
                    </v-menu>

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
                v-model="page"
                :length="pageCount"
                total-visible="7"
                @input="getData(false)"
            ></v-pagination>
        </v-card-actions>
        <IframeVideo ref="IframeVideo" />
    </v-card>
</template>

<script>
import IframeVideo from './IframeVideo.vue'

export default {
    components: {
        IframeVideo,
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
                IdDigitador: null
            }),

            headers: [
                { text: 'ID', value: 'IdFua' },
                { text: 'Fecha', value: 'FechaAtencion' },
                { text: 'Lote', value: 'Lote' },
                { text: 'Correlativo', value: 'Correlativo' },
                { text: 'Servicio', value: 'CodigoPrestacion' },
                { text: 'Periodo', value: 'Periodo' },
                { text: 'Mes', value: 'Mes' },
                { text: 'Asegurado', value: 'Asegurado' },
                { text: 'F.Creacion', value: 'FechaRegistro' },
                { text: 'Digitador', value: 'Digitador' },
                { text: 'Estado', value: 'Estado' },
                { text: 'Cuenta', value: 'Cuentas' },
                { text: '', value: 'actions', width: 100, align: 'center' },
            ],

            items: [],

            synchronizing: [],

            itemsPerPage: 25,
            pageCount: 0,
            page: 1,

            filtros: [
                { text: 'Cuenta', value: 'NroCuenta' },
                { text: 'Documento', value: 'NroDocumento' },
                { text: 'Historia', value: 'NroHistoria' },
                { text: 'Asegurado', value: 'Asegurado' },
                { text: 'Correlativo', value: 'Correlativo' },
                { text: 'ID', value: 'IdFua' },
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
</style>
