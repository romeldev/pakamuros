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
                    color="indigo"
                    dark
                    v-bind="attrs"
                    v-on="on"
                >
                    <v-icon left>mdi-magnify</v-icon>
                    Examen P({{IdPuntoCarga}})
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
                                <v-btn value="Paquete" title="Paquete">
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
                    <v-data-table dense
                        :headers="_headers"
                        :items="items"
                        :loading="loading"
                        item-key="Codigo"
                        @click:row="clickRow"

                        disable-sort
                        disable-filter
                        disable-pagination
                        hide-default-footer
                        mobile-breakpoint="0"
                    >
                        <template v-slot:[`item.SaldoCantidad`]="{ item }" >
                            {{ item.SaldoCantidad | decimal(0) }}
                        </template>
                        <template v-slot:[`item.StockFarmacia`]="{ item }" >
                            {{ getStockFarmacia(item.Saldos) | decimal(0) }}
                        </template>
                        <template v-slot:[`item.StockGeneral`]="{ item }" >
                            {{ item.StockGeneral | decimal(0) }}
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
        IdPuntoCarga: { type: Number, default: null },
        IdFarmacia: { type: Number },
        IdTipoFinanciamiento: { type: Number },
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
        _headers() {
            if(this.searchBy=='Paquete') {
                return [
                    { value: 'Codigo', text: 'Codigo' },
                    { value: 'Descripcion', text: 'Descripcion' },
                ]
            }else {
                if(this.IdPuntoCarga==5) {
                    return [
                        { value: 'Codigo', text: 'Codigo' },
                        { value: 'Nombre', text: 'Descripcion' },
                        // { value: 'SaldoCantidad', text: 'Stock', align: 'right' },
                        { value: 'StockFarmacia', text: 'Stock Farm', align: 'right' },
                        { value: 'StockGeneral', text: 'Stock General', align: 'right' },
                    ]
                }else {
                    return [
                        { value: 'Codigo', text: 'Codigo' },
                        { value: 'Nombre', text: 'Descripcion' },
                    ]
                }
            }
        }
    },

    methods: {
        getStockFarmacia(saldos){
            const saldo = saldos.find(x => x.IdAlmacen==this.IdFarmacia)
            return saldo? saldo.Cantidad: 0
        },

        clickRow(item) {
            console.log('item', item)
            this.$emit('click:row', item)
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
        },

        async getData(resetPage=true) {
            if(this.canFetch==false) return this.canFetch=true


            if(resetPage) this.page = 1

            try {
                this.loading = true
                this.form.clear()
                const url = this.getApiUrl()

                const params = {
                    ...this.form.data(),
                    page: this.page,
                    IdPuntoCarga: this.IdPuntoCarga,
                    IdTipoFinanciamiento: this.IdTipoFinanciamiento,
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
</style>
