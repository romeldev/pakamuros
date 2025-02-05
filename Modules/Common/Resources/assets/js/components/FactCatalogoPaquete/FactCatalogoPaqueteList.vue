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
            <v-btn color="#107D42" dark small :loading="form.busy" @click="generateReport()"><v-icon>mdi-microsoft-excel</v-icon>Exportar</v-btn>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>

        <v-card-text>
            <v-row dense>
                        <v-col cols="12" md="3" sm="4">
                            <v-text-field dense outlined
                                type="search" clearable
                                label="Código del Paquete"
                                v-model="form.Codigo"
                                hide-details
                                @keyup.enter="getData()"
                            ></v-text-field>
                        </v-col>

                        <v-col cols="10" md="4" sm="6">
                            <v-text-field dense outlined
                                type="search" clearable
                                label="Nombre del Paquete"
                                v-model="form.Descripcion"
                                hide-details
                                @keyup.enter="getData()"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="10" sm="6" md="3" >
                    <v-switch dense inset
                        class="mt-1"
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

                        <v-col cols="2" sm="2" md="2" class="text-left">
                            <v-btn fab small class="primary" @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                        </v-col>
                        <v-col cols="12" sm="12" md="12" class="mb-2 mt-2">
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
                                        <v-list class="py-0 align-items-left" dense>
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
export default {
    data() {
        return {
            icon: 'mdi-package',
            title: 'PAQUETES / KITS',
            apiResource: '/common/factcatalogopaquete',
            loading: false,

            headers: [
                // { text: 'ID', value: 'idFactPaquete', align: 'center', width: 80},
                { text: 'Código', value: 'Codigo' },
                { text: 'Nombre del Paquete', value: 'Descripcion', align: 'left' },

                { text: 'Fecha de Creación', value: 'FechaCreacion', align: 'center'  },
                // { text: 'Usuario', value: 'idUsuario', align: 'center' },
                { text: 'Nombre Usuario', value: 'nombreUsuario' },
                { text: 'Punto de Carga', value: 'nombrePuntoCarga', align: 'center' },
                { text: "Estado", value: "Estado", align: 'center' },

                { text: 'Acciones', value: 'actions', width: 80, align: 'center' },
            ],

            form: new Form({
                Descripcion: null,
                Activo: '1'
            }),

            items: [],
            itemsPerPage: 10,
            pageCount: 0,
            page: 1,

            loadedMeta: false,
            loadingMeta: false,

        }
    },
    mounted() {
        this.getData()
    },
    computed: {
        _headers() {
            if(this.form.idFactPaquete){
                return this.headers
            }
            else {
                return this.headers.filter(x => x.value != 'Precio')
            }
        }
    },

    methods: {
        clickCrud(action='create', item=null){
            this.$emit('click:crud',{action, item})
        },
        generateReport() {
            window.open(`/common/paquete/lista`,'_blank');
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
                const foundIndex = this.items.findIndex(x => x.idFactPaquete == item.idFactPaquete)
                this.items.splice(foundIndex, 1)
            } else if(action=='edit'){
                const foundIndex = this.items.findIndex(x => x.idFactPaquete == item.idFactPaquete)
                this.items.splice(foundIndex, 1, item)
            }
        },

    }
}
</script>

<style scoped>

</style>
