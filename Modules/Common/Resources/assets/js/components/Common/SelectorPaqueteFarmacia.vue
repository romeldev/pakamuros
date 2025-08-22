<template>
    <div>
        <v-btn rounded class="orange" dark x-small @click="open()">
            <v-icon small left>{{icon}}</v-icon>
            PAQUETES
        </v-btn>
        <v-dialog v-model="dialog" width="850" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
            <v-card>
                <v-card-title>
                    <v-icon left v-if="icon">{{icon}}</v-icon>
                    {{ title }} - {{puntosCarga.text}}

                    <v-spacer></v-spacer>
                    <v-btn dark fab x-small color="error" @click="close()">
                        <v-icon>mdi-close</v-icon>
                    </v-btn>
                </v-card-title>
                <v-divider class="ma-0 mb-2"></v-divider>
                <v-card-text class="pt-3">

                    <v-row dense>
                        <v-col cols="12" sm="6">
                            <v-text-field dense filled rounded outlined
                                label="Buscar Paquete" clearable
                                v-model="search"
                                append-icon="mdi-magnify"
                                @keyup.enter="getData()"
                                hide-details="auto"
                            ></v-text-field>
                        <error-message class="ml-4 mt-1" :message="this.form.errors.get('message')"></error-message>    
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-select dense outlined clearable
                                :items="diagnosticos"
                                item-value="IdAtencionDiagnostico"
                                item-text="Diagnostico"
                                label="Seleccione Diagnóstico"
                                v-model="diagnostico"
                                @keyup.enter="getData()"
                                hide-details="auto"
                                return-object
                            ></v-select>
                        </v-col>

                        <v-col cols="12">
                            <v-data-table
                                :headers="headers"
                                :items="items"
                                disable-filtering
                                disable-pagination
                                disable-sort dense
                                hide-default-footer
                                :loading="loading"

                                single-expand

                                show-expand
                                item-key="IdFactPaquete"
                                class="custom-table rounded elevation-2 mt-2 mb-2"
                            >
                                <template v-slot:[`item.Total`]="{ item }" >
                                    {{ item.Total | decimal(2) }}
                                </template>

                                <template v-slot:expanded-item="{ headers, item }" >
                                    <td :colspan="headers.length" class="px-0">
                                        <v-data-table dense
                                            :headers="detalleHeaders"
                                            :items="item.Detalles"
                                            disable-filtering
                                            disable-pagination
                                            disable-sort
                                            hide-default-footer
                                            class="blue lighten-5 ma-2 custom-no-hover rounded elevation-2"
                                        >
                                            <template v-slot:[`item.SaldoFarm`]="{ item }" >
                                                {{ item.SaldoFarm | decimal(0) }}
                                            </template>
                                            <template v-slot:[`item.StockGeneral`]="{ item }" >
                                                {{ item.StockGeneral | decimal(0) }}
                                            </template>
                                            <template v-slot:[`item.Precio`]="{ item }" >
                                                {{ item.Precio | decimal(2) }}
                                            </template>

                                            <template v-slot:[`item.actions`]="{ item }" >
                                                <v-btn @click="selectItem(item)" icon>
                                                    <v-icon>mdi-cursor-pointer</v-icon>
                                                </v-btn>
                                            </template>

                                        </v-data-table>
                                    </td>
                                </template>

                                <template v-slot:[`item.actions`]="{ item }" >
                                    <v-btn @click="selectItem(item)" icon>
                                        <v-icon>mdi-cursor-pointer</v-icon>
                                    </v-btn>
                                </template>

                            </v-data-table>
                        </v-col>
                        <v-col cols="12">
                            <v-pagination class="mx-auto"
                                v-model="page"
                                :length="pageCount"
                                total-visible="7"
                                @input="getData(false)"
                            ></v-pagination>
                        </v-col>
                    </v-row>
                </v-card-text>
            </v-card>
        </v-dialog>
    </div>

</template>

<script>
import { mapState } from 'vuex'
export default {
    props: {
        IdPuntoCarga: { type: Number },
        IdFarmacia: { type: Number },
        IdServicio: { type: Number },
        IdTipoFinanciamiento: { type: Number },
        diagnosticos: { type: Array, default: () => [] },
    },

    data() {
        return {
            icon: 'mdi-package',
            title: 'PAQUETES',
            apiResource: '/common/catalogo/paquetes',
            dialog: false,
            loading: false,

            index: null,
            action: null,
            form : new Form({}),
            headers: [
                { text: 'CÓDIGO', value: 'Codigo', },
                { text: 'DESCRIPCIÓN', value: 'Descripcion' },
                { text: 'TOTAL', value: 'Total', align: 'right'  },
                { text: 'SELECT', value: 'actions', width: '50', align: 'center'  }
            ],

            diagnostico: null,
            search: null,
            items: [],
            itemsPerPage: 10,
            pageCount: 0,
            page: 1,

        }
    },

    computed: {
        detalleHeaders() {
            if(this.IdPuntoCarga==5) {
                return [
                    { value: 'Codigo', text: 'Código', align: 'center' },
                    { value: 'Nombre', text: 'Descripción' },
                    { value: 'SaldoFarm', text: 'Stock Farm', align: 'center' },
                    { value: 'StockGeneral', text: 'Stock General', align: 'center' },
                    { value: 'Cantidad', text: 'Cantidad', align: 'center' },
                    { value: 'Precio', text: 'Precio', align: 'right' },
                ]
            }else {
                return [
                    { value: 'Codigo', text: 'Código', align: 'center' },
                    { value: 'Nombre', text: 'Descripción' },
                    { value: 'Cantidad', text: 'Cantidad', align: 'center' },
                    { value: 'Precio', text: 'Precio', align: 'right' },
                ]
            }
        },

        ...mapState({
            'puntosOrdenesMedicas' : state => state.repo.maestras.puntosOrdenesMedicas,
        }),

        puntosCarga() {
            if(this.IdPuntoCarga==5) {
                return {
                    value: 5,
                    text: 'Farmacia'
                }
            }else{
                return this.puntosOrdenesMedicas.find(item => item.IdPuntoCarga == this.IdPuntoCarga==1)|| {}
            }
        },
    },

    methods: {
        selectItem(item) {
            const data = {
                paquete: item,
                diagnostico: this.diagnostico
            }
            // console.log('selectItem', data)
            this.$emit('click:select', data)
        },

        resetFiltro() {
            this.diagnostico = null
            this.search = null
            this.items = [],
            this.itemsPerPage = 10
            this.pageCount = 0
            this.page = 1
        },

        open() {
            this.resetFiltro()
            this.dialog = true
            this.getData()
        },

        close() {
            this.dialog = false
        },

        async getData(resetPage=true) {
            if(resetPage) this.page = 1

            try {
                this.loading = true
                const params = {
                    IdPuntoCarga: this.IdPuntoCarga,
                    IdFarmacia: this.IdFarmacia,
                    IdTipoFinanciamiento: this.IdTipoFinanciamiento,
                    diagnosticos: this.diagnosticos,
                    IdServicio: this.IdServicio,

                    itemsPerPage: this.itemsPerPage,
                    page: this.page,
                    search: this.search,
                }

                const {data} = await this.form.get('/common/catalogo/paquetes', {params})

                this.items = data.data
                this.pageCount = data.data.length==0? 0: data.meta.last_page
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },
    }
}
</script>

<style scoped>
    .custom-table >>> .v-data-table__expanded__content {
        box-shadow: none !important;
    }

    .custom-no-hover tbody tr:hover {
        background-color: transparent !important; /* Anula el estilo de fondo de hover */
        color: inherit !important; /* Anula el estilo de color de hover */
        /* Otros estilos personalizados si es necesario */
    }
</style>
