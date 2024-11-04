<template>
    <v-card outlined>
        <v-card-title class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            <b class="mt-1">{{ title }}</b>
            <v-btn small icon color="primary" class="ml-3"
                @click="clickCrud()"
                v-if="$canItem('CatalogoBienes', 'Agregar')"
            >
                <v-icon>mdi-plus</v-icon>
            </v-btn>
            <v-btn small icon color="success" class="ml-3"
                @click="$refs.siga.open()"
                v-if="$canItem('CatalogoBienes', 'Modificar')"
            >
                <v-icon>mdi-microsoft-excel</v-icon>
            </v-btn>
            <ModalSiga ref="siga" />

            <v-spacer></v-spacer>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text class="pa-0">

            <v-row class="pa-3">
                <v-col cols="12" sm="4">
                    <v-select dense outlined
                        clearable
                        :items="meta.tiposFinanciamiento"
                        type="search"
                        placeholder="Plan"
                        v-model="form.IdTipoFinanciamiento"
                        hide-details
                        @change="getData()"
                    ></v-select>
                </v-col>
                <v-col cols="12" sm="4">
                    <v-text-field dense outlined
                        type="search"
                        placeholder="Código"
                        v-model="form.Codigo"
                        hide-details
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="4">
                    <v-text-field dense outlined
                        type="search"
                        placeholder="Código SIGA"
                        v-model="form.CodigoSiga"
                        hide-details
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="4">
                    <v-text-field dense outlined
                        type="search"
                        placeholder="Descripción"
                        v-model="form.Descripcion"
                        hide-details
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="4">
                    <v-checkbox dense
                        label="Tiene Financiamiento"
                        true-value="1"
                        false-value="0"
                        v-model="form.TieneFinanciamiento"
                        hide-details
                        @change="getData()"
                    ></v-checkbox>
                </v-col>
                <v-col cols="12" sm="4">
                    <v-btn class="primary" @click="getData()">Buscar</v-btn>
                </v-col>
            </v-row>
            <v-data-table dense
                :headers="_headers"
                :items="items"
                disable-filtering
                disable-pagination
                disable-sort
                hide-default-footer
                :loading="loading"
            >
                <template v-slot:[`item.Financiamiento`]="{ item }" >
                    {{ item.Precios.length? 'SI': 'NO' }}
                </template>
                <template v-slot:[`item.Precio`]="{ item }" >
                    {{ item.Precios.find(x => x.IdTipoFinanciamiento==form.IdTipoFinanciamiento)?.PrecioUnitario || '' }}
                </template>
                <template v-slot:[`item.EsActivo`]="{ item }" >
                    <v-icon small color="success" v-if="item.EsActivo">mdi-check</v-icon>
                    <v-icon small color="error" v-else>mdi-check</v-icon>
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
                                <v-list-item-title>Ver</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('edit', item, index )" v-if="$canItem('CatalogoBienes', 'Modificar')">
                                <v-list-item-title>Editar</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('delete', item, index )" v-if="$canItem('CatalogoBienes', 'Eliminar')">
                                <v-list-item-title>Eliminar</v-list-item-title>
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
            icon: 'mdi-table',
            title: 'BIENES E INSUMOS',
            apiResource: '/common/catalogo-bienes-insumos',
            loading: false,

            headers: [
                { text: 'Codigo', value: 'Codigo' },
                { text: 'CodigoSIGA', value: 'CodigoSiga' },
                { text: 'Nombre', value: 'Nombre' },
                { text: 'T.Producto', value: 'TipoProductoDescripcion' },
                { text: 'Financiamiento', value: 'Financiamiento', align: 'center' },
                { text: 'Precio', value: 'Precio', align: 'right' },
                { text: '', value: 'actions', width: 80, align: 'center' },
            ],

            form: new Form({
                Descripcion: null,
                Codigo: null,
                CodigoSiga: null,
                IdTipoFinanciamiento: null,
                TieneFinanciamiento: false,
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

</style>
