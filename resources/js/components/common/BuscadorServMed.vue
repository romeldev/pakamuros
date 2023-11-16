<template>
    <div class="text-center">
        <v-menu
            v-model="menu"
            :close-on-content-click="false"
            :close-on-press-espace="true"
            :nudge-width="200"
            offset-y

            max-width="420"
        >
            <template v-slot:activator="{ on, attrs }">
                <v-btn
                    color="info"
                    dark
                    v-bind="attrs"
                    v-on="on"
                    rounded
                    small
                >
                    <v-icon left>mdi-magnify</v-icon>
                    {{ title }}
                    <!-- Examen P({{IdPuntoCarga}}) -->
                </v-btn>
            </template>

            <v-card>
                <v-card-title>
                    <v-text-field dense solo
                        class="select-prepend"
                        type="search"
                        autofocus
                        ref="search"
                        placeholder="Buscar"
                        v-model="form.search"
                        @keydown.stop="onKeyDown"
                        @keyup.enter="getData()"
                        hide-details="auto"
                        :error="form.errors.has('search')"
                        :error-messages="form.errors.get('search')"

                    >
                        <template #prepend>
                            <v-btn-toggle dense
                                mandatory
                                v-model="searchBy"
                                @change="changeFilter"
                            >
                                <v-btn value="Paquete" title="Paquete" :disabled="TienePaquetes==false">
                                    <v-icon>mdi-package</v-icon>
                                </v-btn>

                                <v-btn value="Producto" title="Producto">
                                    <v-icon>mdi-cube-outline</v-icon>
                                </v-btn>
                            </v-btn-toggle>

                        </template>
                    </v-text-field>
                </v-card-title>

                <v-card-text class="pa-0">
                    <v-data-table dense v-if="searchBy=='Producto'"
                        :headers="productoHeaders"
                        :items="items"
                        :loading="loading"
                        item-key="Codigo"
                        @click:row="clickRow"

                        disable-sort
                        disable-filter
                        disable-pagination
                        hide-default-footer
                        mobile-breakpoint="0"

                        fixed-header
                        height="300px"
                    >
                        <template v-slot:[`item.SaldoCantidad`]="{ item }" >
                            {{ item.SaldoCantidad | decimal(0) }}
                        </template>
                        <template v-slot:[`item.SaldoFarm`]="{ item }" >
                            {{ item.SaldoFarm | decimal(0) }}
                        </template>
                        <template v-slot:[`item.StockGeneral`]="{ item }" >
                            {{ item.StockGeneral | decimal(0) }}
                        </template>
                        <template v-slot:[`item.Precio`]="{ item }" >
                            {{ item.Precio | decimal(2) }}
                        </template>
                    </v-data-table>

                    <v-data-table dense v-if="searchBy=='Paquete'"
                        :headers="paqueteHeaders"
                        :items="items"
                        :loading="loading"
                        item-key="Codigo"
                        @click:row="clickRow"

                        disable-sort
                        disable-filter
                        disable-pagination
                        hide-default-footer
                        mobile-breakpoint="0"

                        show-expand
                        single-expand
                        :expanded.sync="expanded"
                    >
                        <template v-slot:[`item.Precio`]="{ item }" >
                            {{ item.Detalles.length>0 ? item.Detalles.reduce((a, b) => a + parseFloat(b.Producto.Precio), 0) : 0 | decimal(2) }}
                        </template>

                        <template v-slot:expanded-item="{ headers, item }" >
                            <td :colspan="headers.length" class="table-detail">
                                <v-data-table dense
                                    :headers="productoHeaders"
                                    :items="item.Detalles"
                                    :loading="loading"
                                    item-key="Codigo"

                                    disable-sort
                                    disable-filter
                                    disable-pagination
                                    hide-default-footer
                                    mobile-breakpoint="0"
                                >
                                    <template v-slot:[`item.Codigo`]="{ item }" >
                                        {{ item.Producto.Codigo }}
                                    </template>
                                    <template v-slot:[`item.Nombre`]="{ item }" >
                                        {{ item.Producto.Nombre }}
                                    </template>
                                    <template v-slot:[`item.SaldoFarm`]="{ item }" >
                                        {{ item.Producto.SaldoFarm | decimal(0) }}
                                    </template>
                                    <template v-slot:[`item.StockGeneral`]="{ item }" >
                                        {{ item.Producto.StockGeneral | decimal(0) }}
                                    </template>
                                    <template v-slot:[`item.Precio`]="{ item }" >
                                        {{ item.Producto.Precio | decimal(2) }}
                                    </template>
                                </v-data-table>
                            </td>
                        </template>
                    </v-data-table>

                </v-card-text>
                <v-card-actions>
                    <v-pagination class="mx-auto"
                        v-model="page"
                        :length="pageCount"
                        total-visible="7"
                        @input="getData(false)"
                    ></v-pagination>
                </v-card-actions>
            </v-card>
        </v-menu>
    </div>
</template>

<script>
export default {

    props: {
        TienePaquetes: { type: Boolean },
        IdPuntoCarga: { type: Number, default: null },
        IdTipoFinanciamiento: { type: Number },
        IdFarmacia: { type: Number },
        title: { type: String, default: 'Producto' },
        hideStockZero: { type: Boolean, default: false },
    },

    data: () => ({
        menu: false,

        searchBy: 'Producto', // Producto, Paquete

        form: new Form({
            search: null,
        }),

        loading: false,

        items: [],

        allowEscKey: true,

        canFetch: false,

        page: 1,
        pageCount: 0,
        itemsPerPage: 10,
        expanded: [],
    }),

    watch: {
        menu(value) {
            this.clearData()
            if(value){
                // this.clearData()
                // this.$nextTick(() => {
                //     this.$refs.search.focus()
                // })
            }else {
                // this.$refs.search.blur()
            }
        },

        'form.search'() {
            this.allowEscKey = true; // establece la variable de estado en true cuando se escribe texto
        }
    },

    computed: {
        productoHeaders() {
            if(this.IdPuntoCarga==5) {
                return [
                    { value: 'Codigo', text: 'Codigo' },
                    { value: 'Nombre', text: 'Descripcion' },
                    { value: 'SaldoFarm', text: 'Stock Farm', align: 'right' },
                    { value: 'StockGeneral', text: 'Stock General', align: 'right' },
                    { value: 'Precio', text: 'Precio', align: 'right' },
                ]
            }else {
                return [
                    { value: 'Codigo', text: 'Codigo' },
                    { value: 'Nombre', text: 'Descripcion' },
                    { value: 'Precio', text: 'Precio', align: 'right' },
                ]
            }
        },

        paqueteHeaders() {
            return [
                { value: 'Codigo', text: 'Codigo' },
                { value: 'Descripcion', text: 'Descripcion' },
                { value: 'Precio', text: 'PrecioTotal', align: 'right'  },
            ]
        },
    },

    methods: {

        focusOnSearch() {
            this.$nextTick(() => {
                this.$refs.search.focus()
            })
        },

        getStockFarmacia(saldos){
            const saldo = saldos.find(x => x.IdAlmacen==this.IdFarmacia)
            return saldo? saldo.Cantidad: 0
        },

        clickRow(item) {
            this.$emit('click:row', {item, isPack: this.searchBy=='Paquete'})
        },

        changeFilter() {
            this.form.clear()
            this.form.reset()
            this.items = []
            this.page = 1
            this.pageCount = 0
        },

        onKeyDown(event) {
            this.canFetch = true

            if (event.keyCode === 27 && this.allowEscKey) { // 27 es el código de la tecla "Esc"
                event.preventDefault(); // evita que se cierre el campo de texto
                this.allowEscKey = false; // establece la variable de estado en false
                this.form.search = ''
            }
        },

        clearData() {
            this.form.clear()
            this.form.reset()
            this.items = []
            this.page = 1
            this.pageCount = 0
            this.canFetch = false
            this.expanded = []
        },

        async getData(resetPage=true) {
            if(this.canFetch==false) return this.canFetch=true


            if(resetPage) this.page = 1

            try {
                this.loading = true
                this.form.clear()
                this.expanded = []
                const url = this.getApiUrl()

                const params = {
                    ...this.form.data(),
                    page: this.page,
                    IdPuntoCarga: this.IdPuntoCarga,
                    IdTipoFinanciamiento: this.IdTipoFinanciamiento,
                    hideStockZero: this.hideStockZero,
                    IdFarmacia: this.IdFarmacia,
                }

                const {data} = await this.form.get(url, {params})

                this.items = data.data
                this.pageCount = data.meta.last_page

            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        getApiUrl() {
            if(this.IdPuntoCarga==5){ // Farmacia
                return this.searchBy=='Paquete'
                    ? '/buscarV2/catalogo/paquetes-medicamentos'
                    : '/buscarV2/catalogo/medicamentos'
            }else { // servicios
                return this.searchBy=='Paquete'
                    ? '/buscarV2/catalogo/paquetes-servicios'
                    : '/buscarV2/catalogo/servicios'
            }
        }
    }
}
</script>

<style scoped>
    .select-prepend > .v-input__prepend-outer {
        margin-top: 0px !important;
    }


    .table-detail {
        padding: 0px !important;
    }

</style>
