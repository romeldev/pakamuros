<template>
    <v-dialog
        v-model="dialog"
        persistent
        scrollable
        width="900"
    >
        <v-card>
            <v-card-title>
                <v-icon v-if="icon" left>{{ icon }}</v-icon>
                {{ title }} {{ form.NoMinsa? 'No Minsa': '' }}
                <v-spacer></v-spacer>
                <v-btn @click="closeForm()" icon>
                    <v-icon>mdi-close</v-icon>
                </v-btn>
                <v-row class="pt-3">
                    <v-col cols="12">
                        <v-row>
                            <!-- Codigo -->
                            <v-col cols="4">
                                <v-text-field dense outlined
                                    label="Codigo"
                                    v-model="form.Codigo"
                                    hide-details="auto"
                                    :error="form.errors.has('Codigo')"
                                    :error-message="form.errors.get('Codigo')"
                                    @keyup.enter="getData()"
                                ></v-text-field>
                            </v-col>
                            <!-- Nombre -->
                            <v-col cols="4">
                                <v-text-field dense outlined
                                    label="Nombre"
                                    v-model="form.Nombre"
                                    hide-details="auto"
                                    :error="form.errors.has('Nombre')"
                                    :error-message="form.errors.get('Nombre')"
                                    @keyup.enter="getData()"
                                ></v-text-field>
                            </v-col>
                            <!-- actions -->
                            <v-col cols="4">
                                <v-btn-toggle dense>
                                    <v-btn @click="getData()">
                                        <v-icon>mdi-magnify</v-icon>
                                    </v-btn>

                                    <v-btn @click="clearForm()">
                                        <v-icon>mdi-broom</v-icon>
                                    </v-btn>
                                </v-btn-toggle>
                            </v-col>
                            <!-- IdDepartamento -->
                            <v-col cols="4">
                                <v-autocomplete dense outlined clearable
                                    :items="meta.departamentos"
                                    label="Departamento"
                                    v-model="form.IdDepartamento"
                                    hide-details="auto"
                                    :error="form.errors.has('IdDepartamento')"
                                    :error-message="form.errors.get('IdDepartamento')"
                                    @change="changeDepartamento()"
                                    :loading="loadingMeta"
                                ></v-autocomplete>
                            </v-col>

                            <!-- IdProvincia -->
                            <v-col cols="4">
                                <v-autocomplete dense outlined clearable
                                    :items="_provincias"
                                    label="Provincia"
                                    v-model="form.IdProvincia"
                                    hide-details="auto"
                                    :error="form.errors.has('IdProvincia')"
                                    :error-message="form.errors.get('IdProvincia')"
                                    @change="changeProvincia()"
                                ></v-autocomplete>
                            </v-col>

                            <!-- IdDistrito -->
                            <v-col cols="4">
                                <v-autocomplete dense outlined clearable
                                    :items="distritos"
                                    label="Distrito"
                                    v-model="form.IdDistrito"
                                    hide-details="auto"
                                    :error="form.errors.has('IdDistrito')"
                                    :error-message="form.errors.get('IdDistrito')"
                                    :loading="loadingDistritos"
                                ></v-autocomplete>
                            </v-col>
                        </v-row>
                    </v-col>
                </v-row>
            </v-card-title>
            <v-card-text class="pa-0">
                <v-data-table
                    :headers="headers"
                    :items="items"
                    :loading="loading"
                    disable-filtering
                    disable-sort
                    :options.sync="options"
                    :server-items-length="totalItems"
                    mobile-breakpoint="0"
                >
                    <template v-slot:[`item.select`]="{ item }" >
                        <v-btn icon @click="selectItem(item)" title="Seleccionar">
                            <v-icon>mdi-cursor-pointer</v-icon>
                        </v-btn>
                    </template>
                </v-data-table>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
export default {

    props: {
        closeAfterSelect: {
            type: Boolean,
            default: true,
        },
    },

    data() {
        return {
            icon: 'mdi-build',
            title: 'Buscar Establecimiento',
            loading: false,
            dialog: false,

            form: new Form({
                Codigo: null,
                Nombre: null,
                IdDistrito: null,
                IdProvincia: null,
                IdDepartamento: null, //6: Cajamarca
                NoMinsa: false,
            }),

            headers: [
                { value: 'select', text: '', width: 40 },
                { value: 'Codigo', text: 'Codigo', width: 120 },
                { value: 'Nombre', text: 'Nombre' },
                { value: 'Distrito', text: 'Distrito' },
                { value: 'Provincia', text: 'Provincia' },
                { value: 'Departamento', text: 'Departamento' },
            ],

            items: [],

       
            options: {
                page: 1,
                itemsPerPage: 10,
            },
            totalItems: 0,

            meta: {
                departamentos: [],
                provincias: [],
            },
            loadingMeta: false,
            loadedMeta: false,

            distritos: [],
            loadingDistritos: false,
        }
    },

    computed: {
        _provincias() {
            return this.meta.provincias.filter(x => x.IdDepartamento == this.form.IdDepartamento) || []
        },
    },

    methods: {

        changeDepartamento() {
            this.form.IdProvincia = null
            this.form.IdDistrito = null
            this.distritos = []
        },

        changeProvincia() {
            this.form.IdDistrito = null
            this.distritos = []
            if(this.form.IdProvincia) this.getDistritos()
        },

        selectItem(item) {
            this.$emit('click:select', {item})
            if(this.closeAfterSelect) this.closeForm()
        },

        async openForm(NoMinsa=false) {
            this.dialog = true
            this.form.NoMinsa = NoMinsa

            if(!this.loadedMeta) this.getMeta()
        },

        closeForm() {
            this.clearForm();
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },

        clearForm() {
            this.form.clear()
            this.form.reset()
            this.items = []
            this.options.page = 1
            this.distritos = []
        },

        async getData() {
            try {
                this.loading = true
                // this.items = []
                const params = {
                    ...this.form.data(),
                    page: this.options.page,
                    itemsPerPage: this.options.itemsPerPage,
                }
                const {data} = await this.form.get('/common/search/establecimientos', {params})
                this.items = data.data
                this.totalItems = data.meta.total
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaSearchEstablecimiento'
                }
                const {data} = await this.form.get('/common', {params})
                this.meta = data.data
                this.loadedMeta = true
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrio un error al cargar los metadatos')
            } finally {
                this.loadingMeta = false
            }
        },

        async getDistritos() {
            try {
                this.loadingDistritos = true
                const params = {
                    service: 'getMetaSearchEstablecimientoDistritos',
                    IdProvincia: this.form.IdProvincia
                }
                const {data} = await this.form.get('/common', {params})
                this.distritos = data.data.Distritos
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrio un error al obtener los distritos')
            } finally {
                this.loadingDistritos = false
            }
        },
    }
}
</script>

<style>

</style>
