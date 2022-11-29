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
                <v-btn icon @click="closeForm()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text>
                <v-row>
                    <v-col cols="12" sm="6">
                        <v-select solo dense single-line
                            :items="_diagnosticos"
                            label="Diagnostico"
                            v-model="form.IdDiagnostico"
                            hide-details="auto"
                            :error="form.errors.has('IdDiagnostico')"
                            :error-messages="form.errors.get('IdDiagnostico')"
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
                    <v-col cols="12" v-if="_esFarmacia">
                        <v-select solo dense single-line
                            :items="_farmacias"
                            label="Farmacia"
                            v-model="form.IdFarmacia"
                            hide-details="auto"
                            :error="form.errors.has('IdFarmacia')"
                            :error-messages="form.errors.get('IdFarmacia')"
                        ></v-select>
                    </v-col>
                    <!-- <v-col>
                        <pre>{{ form.data() }}</pre>
                    </v-col> -->
                </v-row>
            </v-card-text>
            <v-card-text class="px-0 pb-0">
                <!-- @item-expanded="clickExpanded" -->
                <v-data-table  dense
                    :mobile-breakpoint="0"
                    :headers="headers"
                    :items="_items"
                    :loading="loading"
                    :search="search"
                    disable-sort

                    item-key="IdFactPaquete"
                    show-expand
                    single-expand
                >
                    <template v-slot:[`footer.prepend`]="">
                        prepend
                    </template>

                    <template v-slot:[`item.Importe`]="{ item }" >
                        {{ parseFloat(item.Importe).toFixed(2) }}
                    </template>

                    <template v-slot:[`item.select`]="{ item, index }" >
                        <v-btn icon small
                            @click="selectItem(item, index)"
                            :loading="loadingPrecios  && index==selectedIndex"
                            :disabled="loadingPrecios  && index!=selectedIndex"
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
        farmacias: { type: Array, default: () => [] },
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
                IdTipoFinanciamiento: null,
                IdFarmacia: null,
                IdDiagnostico: null,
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
            loadingPrecios : false,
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
        },

        _farmacias(){
            return [
                { text: 'TODOS LOS ITEMS', value: -1 },
                { text: 'SOLO ITEMS CON SALDOS', value: 0 },
                ...this.farmacias
            ]
        },

        _esFarmacia() {
            return this.form.IdPuntoCarga == 5
        }
    },

    methods: {
        validarDatos() {
            this.form.clear()
            this.form.IdDiagnostico===null && this.form.errors.set('IdDiagnostico', 'Seleccione un diagnostico')
            this._esFarmacia && this.form.IdFarmacia===null && this.form.errors.set('IdFarmacia', 'Seleccione loadingPreciosuna farmacia')
            return this.form.errors.any()==false
        },

        async selectItem(item, index) {
            this.selectedIndex = index

            if(this.validarDatos()==false) return

            const detalles = item.items
                .filter(x => x.IdPuntoCarga == this.form.IdPuntoCarga) // TODO: forzar a seleccionar solo detalles con el mismo punto que el paquete
                .map(x => {
                    return {
                        IdProducto: x.IdProducto,
                        Codigo: x.Codigo,
                        Nombre: x.Nombre,
                        Cantidad: x.Cantidad,
                        IdPuntoCarga: x.IdPuntoCarga,
                    }
                })

            const result = await this.getPrecioStock(detalles)

            if(result=='error') return

            item.IdPuntoCarga = this.form.IdPuntoCarga
            item.items = result.map(x => {
                return { ...x,
                    IdDiagnostico: this.form.IdDiagnostico,
                }
            })
            this.$emit('click:select', {item})
        },

        async getPrecioStock( items ) {
            try {
                this.loadingPrecios = true
                const {data} = await axios.post('/buscar/medicamentos/precios-saldos-dinamic', {
                    IdTipoFinanciamiento: this.form.IdTipoFinanciamiento,
                    items: items,
                    IdFarmacia: (this.form.IdFarmacia>0? this.form.IdFarmacia: null)
                })
                return data.data
            } catch (error) {
                this.$toast('Error', 'No se pudo obtener precios de items')
                return 'error'
            } finally {
                this.loadingPrecios = false
            }
        },

        openForm(IdPuntoCarga, IdTipoFinanciamiento) {
            this.form.IdPuntoCarga = IdPuntoCarga
            this.form.IdTipoFinanciamiento = IdTipoFinanciamiento
            this.dialog = true

            if(this._esFarmacia) this.form.IdFarmacia = -1

            if(!this.loadedItems) {
                this.getData()
            }
        },

        closeForm() {
            this.clearForm();
            this.dialog = false
            this.form.IdFarmacia = null
        },

        clearForm() {
            this.form.clear()
            this.form.reset()
            this.form.IdTipoFinanciamiento = null
            this.form.IdDiagnostico = null
            this.form.IdFarmacia = null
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
    }
}
</script>

<style scoped>
    #tableDetalle >>> tr:hover {
        background-color: transparent !important;
    }
</style>
