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
                            v-model="diagnostico"
                            hide-details="auto"
                            :error="form.errors.has('diagnostico')"
                            :error-messages="form.errors.get('diagnostico')"
                            return-object
                        ></v-select>
                    </v-col>
                    <v-col cols="12" sm="6">
                        <v-text-field solo dense single-line
                            type="search"
                            label="Buscar"
                            v-model="form.Nombre"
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
                    :items="items"
                    disable-filtering
                    :loading="loading"
                    :options.sync="options"
                    :server-items-length="totalItems"

                    item-key="idFactPaquete"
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

            dialog: false,

            form: new Form({
                Nombre: null,
                IdPuntoCarga: null,
                IdTipoFinanciamiento: null,
                IdCuentaAtencion: null,
                IdFarmacia: null,
            }),

            headers: [
                { text: '', value: 'select' },
                { value: 'Codigo', text: 'CODIGO' },
                { value: 'Descripcion', text: 'DESCRIPCION' },
                { text: '', value: 'data-table-expand' },
            ],

            headersProducto: [
                { value: 'IdProducto', text: 'IdProducto' },
                { value: 'Codigo', text: 'CODIGO' },
                { value: 'Nombre', text: 'DESCRIPCION' },
            ],

            items: [],

            diagnostico: null,

            options: {
                page: 1,
                itemsPerPage: 10,
            },
            totalItems: 0,
        }
    },

    watch: {
        options: {
            deep: true,
            handler () {
                this.getData()
            },
        },
    },

    computed: {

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
            this.diagnostico==null && this.form.errors.set('diagnostico', 'Seleccione un diagnostico')
            return this.form.errors.any()==false
        },

        async selectItem(item, index) {
            if(this.validarDatos()==false) return

            this.$emit('click:select', { paquete: item, diagnostico: this.diagnostico, IdFarmacia: this.form.IdFarmacia })
        },

        openForm(IdPuntoCarga, IdCuentaAtencion=null, IdTipoFinanciamiento=null ) {
            this.form.IdPuntoCarga = IdPuntoCarga
            this.form.IdCuentaAtencion = IdCuentaAtencion
            this.form.IdTipoFinanciamiento = IdTipoFinanciamiento
            this.dialog = true
            this.getData()
            if(this._esFarmacia) this.form.IdFarmacia = -1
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
            this.diagnostico = null
        },

        async getData() {
            try {
                this.loading = true
                const params = {
                    ...this.form.data(),
                    ...this.options,
                    IdPuntoCarga: this.form.IdPuntoCarga,
                    IdCuentaAtencion: this.form.IdCuentaAtencion,
                }
                const {data} = await this.form.get(`/buscar/catalogo/paquetes`, {params})
                
                this.items = data.data
                this.totalItems = data.total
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
