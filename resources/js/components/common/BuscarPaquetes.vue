<template>
    <v-dialog
        v-model="dialog"
        persistent
        scrollable
        width="900"
        :fullscreen="$vuetify.breakpoint.xsOnly"
    >
        <v-card>

            <v-card-title>
                <v-row>
                    <v-col cols="12" class="pb-0 d-flex">
                        <v-icon v-if="icon" left>{{ icon }}</v-icon>
                        {{ title }}
                        <v-spacer></v-spacer>

                        <v-btn icon @click="closeForm()">
                            <v-icon>mdi-close</v-icon>
                        </v-btn>
                    </v-col>

                    <v-col cols="12" sm="6">
                        <v-select solo dense single-line
                            :items="_diagnosticos"
                            label="Diagnostico"
                            v-model="IdDiagnostico"
                            hide-details="auto"
                            :error="ErrorDiagnostico!=null"
                            :error-messages="ErrorDiagnostico"
                        ></v-select>
                    </v-col>
                    <v-col cols="12" sm="6">
                        <v-text-field solo dense single-line
                            type="search"
                            label="Buscar"
                            v-model="search"
                            hide-details="auto"
                            :error="form.errors.has('search')"
                            :error-message="form.errors.get('search')"
                            @search="getData()"
                        ></v-text-field>
                    </v-col>

                </v-row>
            </v-card-title>
            <v-card-text class="px-0 pb-0">
                <!-- @item-expanded="clickExpanded" -->
                <v-data-table  dense
                    :mobile-breakpoint="0"
                    :headers="headers"
                    :items="_items"
                    :loading="loading"
                    :search="search"
                    disable-sort
                    disable-pagination
                    hide-default-footer

                    item-key="IdFactPaquete"
                    show-expand
                    single-expand
                >
                    <template v-slot:[`item.Importe`]="{ item }" >
                        {{ parseFloat(item.Importe).toFixed(2) }}
                    </template>

                    <template v-slot:[`item.select`]="{ item, index }" >
                        <v-btn icon small
                            @click="selectItem(item, index)"
                            :loading="loadingPrecio  && index==selectedIndex"
                            title="Seleccionar"
                        >
                            <v-icon small>mdi-cursor-pointer</v-icon>
                        </v-btn>
                    </template>

                    <template v-slot:expanded-item="{ headers, item }">
                        <td :colspan="headers.length" class="px-0">
                            <v-data-table dense id="tableDetalle"
                                :mobile-breakpoint="0"
                                :headers="headersProducto"
                                :items="item.items"
                                disable-filtering
                                disable-sort
                                disable-pagination
                                hide-default-footer
                                :loading="loadingPack"
                            >
                                <template v-slot:[`item.Precio`]="{ item }" >
                                    {{ parseFloat(item.Precio).toFixed(2) }}
                                </template>
                                <template v-slot:[`item.Importe`]="{ item }" >
                                    {{ parseFloat(item.Importe).toFixed(2) }}
                                </template>
                            </v-data-table>
                        </td>
                    </template>

                </v-data-table>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    props: {
        diagnosticos: { type: Array, default: () => [] },
    },

    data() {
        return {
            icon: 'mdi-cube',
            title: 'Buscar Paquetes',
            loading: false,
            loadingPack: false,

            dialog: false,
            search: "",
            form: new Form({
                IdPuntoCarga: null,
            }),

            headers: [
                { text: '', value: 'select' },
                { value: 'IdPuntoCarga', text: 'PUNTO' },
                { value: 'Codigo', text: 'CODIGO' },
                { value: 'Descripcion', text: 'DESCRIPCION' },
                // { value: 'Importe', text: 'IMPORTE', align: 'right' },
                { text: '', value: 'data-table-expand' },
            ],

            headersProducto: [
                { value: 'IdPuntoCarga', text: 'PUNTO' },
                { value: 'Codigo', text: 'CODIGO' },
                { value: 'Nombre', text: 'DESCRIPCION' },
                // { value: 'Cantidad', text: 'CANT', align: 'right' },
                // { value: 'Precio', text: 'PRECIO', align: 'right' },
                // { value: 'Importe', text: 'IMPORTE', align: 'right' },
            ],

            items: [],
            loadedItems: false,
            IdTipoFinanciamiento: null,
            loadingPrecio : false,
            selectedIndex: null,

            IdDiagnostico: null,
            ErrorDiagnostico: null,
        }
    },

    computed: {
        _items() {
            return this.items.filter(x => x.IdPuntoCarga == this.form.IdPuntoCarga)
            // return this.items
        },

        _diagnosticos() {
            return this.diagnosticos.map(x => {
                return {
                    'value': x.IdDiagnostico,
                    'text': `${x.Codigo} - ${x.Diagnostico}`,
                }
            })
        }
    },

    methods: {
        ingresaDiagnostico() {
            this.ErrorDiagnostico = null
            if(!this.IdDiagnostico){
                this.ErrorDiagnostico = 'Seleccione el diagnostico'
                return false
            }
            return true
        },

        async selectItem(item, index) {
            if(this.ingresaDiagnostico()==false) return

            item.items = item.items.map( x => {
               return {
                    IdProducto: x.IdProducto,
                    Codigo: x.Codigo,
                    Nombre: x.Nombre,
                    Cantidad: x.Cantidad,
                    IdPuntoCarga: x.IdPuntoCarga,
                    IdDiagnostico: this.IdDiagnostico,
               }
            })

            this.selectedIndex = index
            item.IdPuntoCarga = this.form.IdPuntoCarga
            const result = await this.getPrecioStock(item.items)
            if(result=='error') return
            item.items = result
            this.$emit('click:select', {item})
        },

        async getPrecioStock( items ) {
            try {
                this.loadingPrecio = true
                const {data} = await axios.post('/buscar/medicamentos/precios-saldos-dinamic', {
                    IdTipoFinanciamiento: this.IdTipoFinanciamiento,
                    items: items,
                    IdFarmacia: (this.form.IdFarmacia>0? this.form.IdFarmacia: null)
                })
                return data.data
            } catch (error) {
                this.$toast('Error', 'No se pudo obtener precios de items')
                return 'error'
            } finally {
                this.loadingPrecio = false
            }
        },

        openForm(IdPuntoCarga, IdTipoFinanciamiento) {
            this.form.IdPuntoCarga = IdPuntoCarga
            this.IdTipoFinanciamiento = IdTipoFinanciamiento
            this.dialog = true

            if(!this.loadedItems) {
                this.getData()
            }
        },

        closeForm() {
            this.clearForm();
            this.dialog = false
        },

        clearForm() {
            this.form.clear()
            this.form.reset()
            this.IdTipoFinanciamiento = null
            this.IdDiagnostico = null
        },

        async getData() {
            try {
                this.loading = true
                this.items = []
                this.items = await this.$store.dispatch('repo/main/paquetes')
                this.loadedItems = true
            } catch (error) {
                this.$toast('error', 'No se pudo cargar los paquetes')
            } finally {
                this.loading = false
            }
        },


        // TODO: ya no se usa
        async buscarProductos(paquete) {
            try {
                this.loadingPack = true
                const {data} = await this.form.get(`/buscar/paquetes/${paquete.idFactPaquete}`)
                paquete.productos = data.items
                paquete.productosCargados = true
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingPack = false
            }
        },

        // TODO: ya no se usa
        async buscar() {
            try {
                this.loading = true
                this.items = []
                const params = {
                    ...this.form.data()
                }
                const {data} = await this.form.get('/buscar/paquetes', {params})

                this.items = data.paquetes.map( x => {
                    x.productos = []
                    x.productosCargados = false
                    x.idFactPaquete = parseInt(x.idFactPaquete)
                    return x;
                })


            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        }
    }
}
</script>

<style scoped>
    #tableDetalle >>> tr:hover {
        background-color: transparent !important;
    }
</style>
