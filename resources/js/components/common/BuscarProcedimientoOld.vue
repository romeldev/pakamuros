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
                        :fixed-header="!$vuetify.breakpoint.xsOnly"
                        :height="!$vuetify.breakpoint.xsOnly ?'320px': 'auto'"

                        :headers="headers"
                        :items="items"
                        :loading="loading"
                        :search="search"
                        disable-sort
                        disable-pagination
                        hide-default-footer
                        item-key="IdProducto"
                        v-model="selected"
                        show-select
                        mobile-breakpoint="0"
                    >
                        <template v-slot:[`item.actions`]="{ item, index }" >
                            <v-btn icon title="Seleccionar"
                                @click="selectItem(item, index)"
                                :loading="loadingPrecio  && index==selectedIndex"
                            >
                                <v-icon>mdi-cursor-pointer</v-icon>
                            </v-btn>
                        </template>

                    </v-data-table>
            </v-card-text>

            <v-card-actions>
                <b>{{ selected.length }} Seleccionados</b>
                <v-spacer></v-spacer>
                <v-btn text @click="closeForm()">Cancelar</v-btn>
                <v-btn text color="primary"
                    @click="$emit('click:agregar', { items: selected})"
                    :disabled="selected.length==0"
                >
                    <v-icon left>mdi-plus</v-icon>
                    Agregar
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
export default {

    props: {
        apiResource: { type: String, default: '/buscar/procedimientos' }
    },

    data() {
        return {
            icon: 'mdi-cube',
            title: 'Buscar Procedimientos',
            loading: false,
            dialog: false,
            search: "",
            form: new Form({
                IdPuntoCarga: null,
                IdCuentaAtencion: null,
            }),

            headers: [
                { value: 'actions', text: '', align: 'center', width: 60 },
                { value: 'IdProducto', text: 'IdProducto' },
                { value: 'Codigo', text: 'CODIGO' },
                { value: 'Nombre', text: 'NOMBRE' },
                // { value: 'idEstado', text: 'IDESTADO', align: 'center' },
            ],

            selected: [],

            items: [],

            IdTipoFinanciamiento: null,
            loadingPrecio : false,
            selectedIndex: null,
        }
    },

    methods: {
        async selectItem(item, index) {
            // consultar precio
            this.selectedIndex = index
            item.IdPuntoCarga = this.form.IdPuntoCarga
            item.Cantidad = 1
            const result = await this.getPrecioStock(item)
            if(result=='error') return
            item = result[0]
            this.$emit('click:select', {item})
        },

        async getPrecioStock( ...items ) {
            try {
                this.loadingPrecio = true
                const {data} = await axios.post('/buscar/medicamentos/precios-saldos-dinamic', {
                    IdTipoFinanciamiento: this.IdTipoFinanciamiento,
                    items: items,
                })
                return data.data
            } catch (error) {
                this.$toast('Error', 'No se pudo obtener el precio del procedimiento')
                return 'error'
            } finally {
                this.loadingPrecio = false
            }
        },

        openForm(IdPuntoCarga, IdCuentaAtencion=null, IdTipoFinanciamiento=null) {
            this.form.IdPuntoCarga = IdPuntoCarga
            this.form.IdCuentaAtencion = IdCuentaAtencion
            this.IdTipoFinanciamiento = IdTipoFinanciamiento
            this.selected = []
            this.dialog = true
            this.buscar()
        },

        closeForm() {
            this.clearForm();
            this.dialog = false
            this.form.IdTipoFinanciamiento = null
        },

        clearForm() {
            this.form.clear()
            this.form.reset()
            this.items = []
        },

        async buscar() {
            try {
                this.loading = true
                this.items = []
                const params = {
                    ...this.form.data()
                }
                const {data} = await this.form.get(this.apiResource, {params})
                this.items = data.procedimientos.map( x => {
                    x.IdProducto = parseInt(x.IdProducto)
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

<style>

</style>
