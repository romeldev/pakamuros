<template>
    <v-card class="elevation-0">
        <v-card-title>
            <v-icon left>{{icon}}</v-icon>
            <b>{{ title }}</b>
            <v-btn small icon color="primary" class="ml-1"
                @click="clickCrud()"
                v-if="$canItem('CatalogoBienes', 'Agregar')"
            >
                <v-icon>mdi-plus</v-icon>
            </v-btn>
            <v-spacer></v-spacer>
            <v-btn color="#107D42" small dark
                @click="$refs.siga.open()"
                v-if="$canItem('CatalogoBienes', 'Modificar')"
            >
                <v-icon>mdi-microsoft-excel</v-icon>Exportar
            </v-btn>
            <ModalSiga ref="siga" />


        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>

            <v-row dense>

                <v-col cols="4" sm="4" md="4">
                    <v-text-field dense outlined
                        type="search" clearable
                        label="Código"
                        v-model="form.Codigo"
                        hide-details
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>

                <v-col cols="8" sm="5" md="5">
                    <v-text-field dense outlined
                        type="search" clearable
                        label="Descripción"
                        v-model="form.Descripcion"
                        hide-details
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
                <v-col cols="4" sm="3" md="3">
                    <v-text-field dense outlined
                        type="search" clearable
                        label="Código SIGA"
                        v-model="form.CodigoSiga"
                        hide-details
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
                <v-col cols="8" sm="4" md="4">
                    <v-select dense outlined
                        clearable 
                        :items="meta.tiposFinanciamiento"
                        type="search"
                        label="Plan"
                        v-model="form.IdTipoFinanciamiento"
                        hide-details
                        @change="getData()"
                    ></v-select>
                </v-col>
                <v-col cols="6" sm="4" md="3" class="mt-n3">
                    <v-switch dense inset
                        label="Con Financiamiento"
                        true-value="1"
                        false-value="0"
                        class="custom-checkbox"
                        v-model="form.TieneFinanciamiento"
                        hide-details
                        @change="getData()"
                    ></v-switch>
                </v-col>
                <v-col cols="4" sm="3" md="2" class="mt-n3">
                    <v-switch dense inset
                        class="custom-checkbox"
                        true-value="1"
                        false-value="0"
                        label="ACTIVO"
                        v-model="form.Estado"
                        hide-details="auto"
                        :error="form.errors.has('Estado')"
                        :error-messages="form.errors.get('Estado')"
                        @change="getData()"
                    ></v-switch>
                </v-col>
                <!-- <v-col cols="9" sm="5" md="3">
                    <v-checkbox dense
                        label="Financiamiento"
                        true-value="1"
                        false-value="0"
                        v-model="form.TieneFinanciamiento"
                        hide-details
                        @change="getData()"
                    ></v-checkbox>
                </v-col> -->
                <v-col cols="2" sm="1" md="1" class="text-left">
                    <v-btn fab small class="primary" @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                </v-col>
                <v-col cols="12" class="mb-2">
                    <v-data-table
                        :headers="_headers"
                        :items="items"
                        disable-filtering
                        disable-pagination
                        disable-sort
                        hide-default-footer
                        :loading="loading"
                        class="elevation-2 rounded"
                    >
                        <template v-slot:[`item.Financiamiento`]="{ item }" >
                            {{ item.Precios.length? 'SI': 'NO' }}
                        </template>

                        <template v-slot:[`item.Precio`]="{ item }" >
                            {{ item.Precios.find(x => x.IdTipoFinanciamiento==form.IdTipoFinanciamiento)?.PrecioUnitario || '' }}
                        </template>

                        <!--template v-slot:[`item.EsActivo`]="{ item }" >
                            <v-icon small color="success" v-if="item.EsActivo">mdi-check</v-icon>
                            <v-icon small color="error" v-else>mdi-check</v-icon>
                        </template-->

                        <template v-slot:[`item.EsControlado`]="{ item }" >
                            <v-icon v-if="item.EsControlado" color="green" small>mdi-check-bold</v-icon>
                            <v-icon v-if="!item.EsControlado" color="red" small>mdi-cancel</v-icon>
                        </template>

                        <template v-slot:[`item.Estado`]="{ item }" >
                            <v-icon v-if="item.Estado" color="green" small>mdi-check-bold</v-icon>
                            <v-icon v-if="!item.Estado" color="red" small>mdi-cancel</v-icon>
                        </template>

                        <template v-slot:[`item.actions`]="{ item, index }" >
                            <v-menu offset-y>
                                <template v-slot:activator="{ on, attrs }">
                                    <v-btn icon small
                                        v-bind="attrs"
                                        v-on="on"
                                        v-if="$canItem('CatalogoBienes', 'Consultar') || $canItem('CatalogoBienes', 'Modificar') || $canItem('CatalogoBienes', 'Eliminar')"
                                    >
                                        <v-icon small>mdi-cog</v-icon>
                                    </v-btn>
                                </template>
                                <v-list class="py-0" dense>
                                    <v-list-item @click="clickCrud('show', item, index )" v-if="$canItem('CatalogoBienes', 'Consultar')">
                                        <v-list-item-title>
                                            <v-icon small left>mdi-eye</v-icon>
                                            Ver
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="clickCrud('edit', item, index )" v-if="$canItem('CatalogoBienes', 'Modificar')">
                                        <v-list-item-title class="success--text">
                                            <v-icon small class="success--text" left>mdi-pencil</v-icon>
                                            Editar
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="clickCrud('delete', item, index )" v-if="$canItem('CatalogoBienes', 'Eliminar')">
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
                        total-visible="7"
                        @input="getData(false)"
                    ></v-pagination>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
import ModalSiga from "./ModalSiga.vue"
export default {
    components: {
        ModalSiga,
    },
    data() {
        return {
            icon: 'mdi-pill',
            title: 'BIENES E INSUMOS',
            apiResource: '/common/catalogo-bienes-insumos',
            loading: false,

            headers: [
                { text: 'Código', value: 'Codigo', width: 80, align: 'center' },
                { text: 'Código SIGA', value: 'CodigoSiga', align: 'center' },
                { text: 'Nombre', value: 'Nombre' },
                { text: 'Tipo Producto', value: 'TipoProductoDescripcion', align: 'center' },
                { text: 'Financiamiento', value: 'Financiamiento', align: 'center' },
                { text: 'Precio', value: 'Precio', align: 'right' },
                { text: 'Es Controlado', value: 'EsControlado', align: 'center' },
                { text: 'Estado', value: 'Estado', align: 'right' },
                { text: 'Acciones', value: 'actions', width: 80, align: 'center' },
            ],

            form: new Form({
                Descripcion: null,
                Codigo: null,
                CodigoSiga: null,
                IdTipoFinanciamiento: null,
                TieneFinanciamiento: false,
                Estado: '1'
            }),

            items: [],
            itemsPerPage: 10,
            pageCount: 0,
            page: 1,

            meta: {
                tiposFinanciamiento: [],
            },
            loadedMeta: false,
            loadingMeta: false,
        }
    },

    created() {
        this.getMeta()
    },

    mounted() {
        this.getData()
    },

    computed: {
        _headers() {
            if(this.form.IdTipoFinanciamiento){
                return this.headers
            } else {
                return this.headers.filter(x => x.value != 'Precio')
            }
        }
    },

    methods: {
        clickCrud(action='create', item=null){
            this.$emit('click:crud',{action, item})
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
                const {data} = await axios.get(`${this.apiResource}`, {params})
                this.items = data.data
                this.pageCount = data.data.length==0? 0: data.meta.last_page
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        updateItem({action, item}){
            if(action=='create'){
                this.items.unshift(item)
            } else if(action=='delete'){
                const foundIndex = this.items.findIndex(x => x.IdProducto == item.IdProducto)
                this.items.splice(foundIndex, 1)
            } else if(action=='edit'){
                const foundIndex = this.items.findIndex(x => x.IdProducto == item.IdProducto)
                this.items.splice(foundIndex, 1, item)
            }
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaCatalogoBienList',
                }
                const {data} = await this.form.get('/common', {params})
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

<style scoped>
    .custom-checkbox >>> .v-label {
        margin-bottom: 0 !important;
    }
</style>
