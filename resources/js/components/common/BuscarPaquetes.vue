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
                <v-icon v-if="icon" left>{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-text-field solo dense single-line
                    type="search"
                    label="Buscar..."
                    v-model="search"
                    hide-details="auto"
                    :error="form.errors.has('search')"
                    :error-message="form.errors.get('search')"
                ></v-text-field>
            </v-card-title>
            <v-card-text class="px-0 pb-0">
                <v-data-table  dense
                    :mobile-breakpoint="0"
                    :headers="headers"
                    :items="items"
                    :loading="loading"
                    :search="search"
                    disable-sort
                    disable-pagination
                    hide-default-footer

                    item-key="idFactPaquete"
                    show-expand
                    single-expand
                    @item-expanded="clickExpanded"
                >
                    <template v-slot:[`item.select`]="{ item }" >
                        <v-btn icon small @click="selectItem(item)"
                            title="Seleccionar"
                            :disabled="selecting"
                        >
                            <v-icon small>mdi-cursor-pointer</v-icon>
                        </v-btn>
                    </template>

                    <template v-slot:expanded-item="{ headers, item }">
                        <td :colspan="headers.length" class="px-0">
                            <v-data-table dense id="tableDetalle"
                                :mobile-breakpoint="0"
                                :headers="headersProducto"
                                :items="item.productos"
                                disable-filtering
                                disable-sort
                                disable-pagination
                                hide-default-footer
                                :loading="loadingPack"
                            ></v-data-table>
                        </td>
                    </template>

                </v-data-table>
            </v-card-text>

            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn text @click="closeForm()">Cancelar</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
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
                { value: 'Codigo', text: 'CODIGO' },
                { value: 'Descripcion', text: 'DESCRIPCION' },
                { text: '', value: 'data-table-expand' },
            ],

            headersProducto: [
                { value: 'idPuntoCarga', text: 'PUNTO' },
                { value: 'Codigo', text: 'CODIGO' },
                { value: 'Descripcion', text: 'DESCRIPCION' },
                { value: 'Cantidad', text: 'CANT' },
                { value: 'Precio', text: 'PRECIO' },
                { value: 'Importe', text: 'IMPORTE' },
            ],

            items: [],

            selecting: false
        }
    },

    methods: {
        clickExpanded({item, value}){
            if(value && !item.productosCargados) { //isExpanded
                this.buscarProductos(item)
            }
        },

        async selectItem(item) {
            if(!item.productosCargados) {
                this.selecting = true
                await this.buscarProductos(item)
                this.selecting = false
            }

            if(!item.productosCargados) {
                this.$toast('error', 'No se pudo cargar los productos del paquete')
                return
            }

            this.$emit('click:select', {item})
        },

        openForm(IdPuntoCarga) {
            this.form.IdPuntoCarga = IdPuntoCarga
            this.dialog = true
            this.buscar()
        },

        closeForm() {
            this.clearForm();
            this.dialog = false
        },

        clearForm() {
            this.form.clear()
            this.form.reset()
            this.items = []
        },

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
