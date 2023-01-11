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
                            :items="opcionesFarmacias"
                            label="Farmacia"
                            v-model="form.IdFarmacia"
                            hide-details="auto"
                            :error="form.errors.has('IdFarmacia')"
                            :error-message="form.errors.get('IdFarmacia')"
                            @change="onSearch()"
                        ></v-select>
                    </v-col>

                    <v-col cols="12" sm="6">
                        <v-text-field solo dense single-line
                            type="search"
                            label="Medicamento"
                            v-model="form.Medicamento"
                            hide-details="auto"
                            :error="form.errors.has('Medicamento')"
                            :error-message="form.errors.get('Medicamento')"
                            @search="onSearch()"
                        ></v-text-field>
                    </v-col>
                </v-row>
            </v-card-title>

            <v-card-text class="px-0 pb-0">
                <v-data-table dense
                    :fixed-header="!$vuetify.breakpoint.xsOnly"
                    :height="!$vuetify.breakpoint.xsOnly ?'350px': 'auto'"
                    :headers="headers"
                    :items="items"
                    disable-sort
                    disable-filtering
                    :loading="loading"
                    :options.sync="options"
                    :server-items-length="totalItems"
                >
                    <template v-slot:[`item.actions`]="{ item, index }" >
                        <v-btn icon @click="selectItem(item, index)" title="Seleccionar">
                            <v-icon>mdi-cursor-pointer</v-icon>
                        </v-btn>
                    </template>


                    <!-- <template v-slot:footer.prepend>
                        hola mundo
                    </template> -->

                </v-data-table>

                <!-- <div class="table-footer-prepend d-flex pl-2 align-center">
                </div> -->
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    props: {
        farmacias: { type: Array, default: () => [] },
    },

    data() {
        return {
            icon: 'mdi-cube',
            title: 'Buscar Medicamentos',
            loading: false,
            dialog: false,
            search: "",
            form: new Form({
                IdFarmacia: -1, // todos los items
                Medicamento: null,
            }),

            headers: [
                { value: 'actions', text: '', align: 'center', width: 60 },
                { value: 'Codigo', text: 'CODIGO' },
                { value: 'Nombre', text: 'NOMBRE' },
            ],

            items: [],
            loading: false,

            options: {
                page: 1,
                itemsPerPage: 10,
            },
            totalItems: 0,

            IdTipoFinanciamiento: null,
            farmacia: null,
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
        opcionesFarmacias(){
            return [
                { text: 'TODOS LOS ITEMS', value: -1 },
                { text: 'SOLO ITEMS CON SALDOS', value: 0 },
                ...this.farmacias
            ]
        }
    },

    methods: {
        onSearch() {
            if(this.options.page==1){
                console.log('pagina 1: carga manual')
                this.getData()
            }else{
                console.log(`pagina ${this.options.page}: carga watch`)
                this.options.page = 1 //busca en automatico
            }
        },

        async selectItem(item) {
            this.$emit('click:select', {item})
        },

        async openForm(IdTipoFinanciamiento) {
            this.dialog = true
            this.IdTipoFinanciamiento = IdTipoFinanciamiento
        },

        closeForm() {
            this.clearForm();
            this.dialog = false
            this.IdTipoFinanciamiento = null
        },

        clearForm() {
            this.form.clear()
            this.form.reset()
            // this.items = []
        },

        async getData() {
            try {
                this.items = []
                this.loading = true
                const params = {
                    ...this.form.data(),
                    ...this.options,
                    IdTipoFinanciamiento: this.IdTipoFinanciamiento,
                }
                const {data} = await this.form.get('/buscar/catalogo/medicamentos', {params})
                this.items = data.data
                this.totalItems = data.total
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
    .table-footer-prepend {
        margin-top: -58px;
        height: 58px;
    }

</style>
