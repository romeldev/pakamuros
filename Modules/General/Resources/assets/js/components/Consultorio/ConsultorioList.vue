<template>
    <v-card class="elevation-0">
        <v-card-title >
            <v-icon left>{{icon}}</v-icon>
            <b>{{ title }}</b>
            <v-btn small icon color="primary" class="ml-1"
                @click="clickCrud()"
                v-if="$canItem('CatalogoBienes', 'Agregar')"
            >
                <v-icon>mdi-plus</v-icon>
            </v-btn>

            <v-spacer></v-spacer>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>

            <v-row dense>
                <v-col cols="12" sm="6" md="4">
                    <v-select dense outlined clearable
                        :items="tiposServicios"
                        label="Tipo de servicio"
                        v-model="form.IdTipoServicio"
                        hide-details
                        @change="getData()"
                    ></v-select>
                </v-col>
                <v-col cols="12" sm="6" md="4">
                        <v-autocomplete dense outlined v-model="form.Servicio" :items="meta.servicioList" label="Servicio"
                            clearable hide-details="auto" @change="getData()"></v-autocomplete>
                    </v-col>
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense outlined
                        type="search" clearable
                        label="Nombre"
                        v-model="form.Nombre"
                        hide-details
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
                <v-col cols="10" sm="4" md="4">
                    <v-text-field dense outlined
                        type="search" clearable
                        label="Código"
                        v-model="form.Codigo"
                        hide-details
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
                <v-col cols="10" sm="4" md="4">
                    <v-switch dense inset
                        class="mt-1"
                        true-value="1"
                        false-value="0"
                        label="ACTIVO"
                        v-model="form.Activo"
                        hide-details="auto"
                        :error="form.errors.has('Activo')"
                        :error-messages="form.errors.get('Activo')"
                        @change="getData()"
                    ></v-switch>
                </v-col>
                <v-col cols="2" sm="2" md="2" class="text-left">
                    <v-btn fab small class="primary" @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                </v-col>
                <v-col cols="12" class="mb-2 mt-2">
                    <v-data-table
                        :headers="_headers"
                        :items="items"
                        disable-filtering
                        disable-pagination
                        disable-sort
                        hide-default-footer
                        class="elevation-2 rounded"
                        :loading="loading"
                    >
                        <template v-slot:[`item.Activo`]="{ item }" >
                            <v-icon v-if="item.Activo" color="green" small>mdi-check-bold</v-icon>
                            <v-icon small v-else color="error">mdi-cancel</v-icon>
                        </template>
                        <template v-slot:[`item.EsPuntoCarga`]="{ item }" >
                            <v-icon v-if="item.EsPuntoCarga" color="green" small>mdi-check-bold</v-icon>
                        </template>

                        <template v-slot:[`item.actions`]="{ item, index }" >
                            <v-menu offset-y>
                                <template v-slot:activator="{ on, attrs }">
                                    <v-btn icon small
                                        v-bind="attrs"
                                        v-on="on"
                                        v-if="$canItem('Servicios', 'Consultar') || $canItem('Servicios', 'Modificar') || $canItem('Servicios', 'Eliminar')"
                                    >
                                        <v-icon small>mdi-cog</v-icon>
                                    </v-btn>
                                </template>
                                <v-list class="py-0" dense>
                                    <v-list-item @click="clickCrud('show', item, index )" v-if="$canItem('Servicios', 'Consultar')">
                                        <v-list-item-title>
                                            <v-icon small left>mdi-eye</v-icon>
                                            Ver
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="clickCrud('edit', item, index )" v-if="$canItem('Servicios', 'Modificar')">
                                        <v-list-item-title class="success--text">
                                            <v-icon small class="success--text" left>mdi-pencil</v-icon>
                                            Editar
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="clickCrud('delete', item, index )" v-if="$canItem('Servicios', 'Eliminar')">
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
import { mapState } from 'vuex'
export default {
    data() {
        return {
            icon: 'mdi-store-cog-outline',
            title: 'CONSULTORIOS',
            apiResource: '/common/consultorios',
            loading: false,

            headers: [
                { text: 'Código', value: 'Codigo', width: 80, align: 'center' },
                { text: 'Nombre', value: 'Nombre'  },
                { text: 'Tipo Servicio', value: 'tipoServicio' },
                { text: 'Servicio', value: 'Servicio' },
                { text: 'Estado', value: 'Activo', width: 80, align: 'center' },
                { text: 'Punto de Carga', value: 'EsPuntoCarga', width: 100, align: 'center' },
                { text: 'Acciones', value: 'actions', width: 80, align: 'center' },
            ],

            form: new Form({
                Codigo: null,
                Nombre: null,
                IdTipoServicio: null,
                Servicio: null,
                Activo: '1'
            }),

            items: [],
            itemsPerPage: 10,
            pageCount: 0,
            page: 1,

            meta: {
                tiposFinanciamiento: [],
                servicioList: [],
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
        },

        ...mapState({
            tiposServicios: state => state.repo.maestras.tiposServicios,
        })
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
                const foundIndex = this.items.findIndex(x => x.IdConsultorio == item.IdConsultorio)
                this.items.splice(foundIndex, 1)
            } else if(action=='edit'){
                const foundIndex = this.items.findIndex(x => x.IdConsultorio == item.IdConsultorio)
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
