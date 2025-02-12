<template>
    <v-dialog
        v-model="dialog"
        persistent
        scrollable
        width="950"
    >
        <v-card>
            <v-card-title>
                <v-icon v-if="icon" left>{{ icon }}</v-icon>
                {{ title }} {{ form.NoMinsa? 'No Minsa': '' }}
                <v-spacer></v-spacer>
                <v-btn @click="closeForm()" dark fab x-small color="error">
                    <v-icon>mdi-close</v-icon>
                </v-btn>

            </v-card-title>
                <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row dense>
                    <!-- IdDepartamento -->
                            <v-col cols="12" sm="6" md="4">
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
                            <v-col cols="12" sm="6" md="4">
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
                            <v-col cols="12" sm="6" md="4">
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
                            <!-- Codigo -->
                            <v-col cols="12" sm="6" md="4">
                                <v-text-field dense outlined
                                    label="Código" clearable
                                    v-model="form.Codigo"
                                    hide-details="auto"
                                    :error="form.errors.has('Codigo')"
                                    :error-message="form.errors.get('Codigo')"
                                    @keyup.enter="getData()"
                                ></v-text-field>
                            </v-col>
                            <!-- Nombre -->
                            <v-col cols="8" sm="6" md="4">
                                <v-text-field dense outlined
                                    label="Nombre" clearable
                                    v-model="form.Nombre"
                                    hide-details="auto"
                                    :error="form.errors.has('Nombre')"
                                    :error-message="form.errors.get('Nombre')"
                                    @keyup.enter="getData()"
                                    autofocus
                                ></v-text-field>
                            </v-col>
                            <!-- actions -->
                            <v-col cols="4" sm="6" md="2">
                                <v-btn-toggle dense>
                                    <v-btn @click="getData()" color="primary">
                                        <v-icon color="white">mdi-magnify</v-icon>
                                    </v-btn>

                                    <v-btn @click="clearForm()" color="red">
                                        <v-icon color="white">mdi-broom</v-icon>
                                    </v-btn>
                                </v-btn-toggle>
                            </v-col>
                            <v-col cols="12">
                                <v-data-table dense
                                    :headers="headers"
                                    :items="items"
                                    disable-sort
                                    disable-filtering
                                    disable-pagination
                                    hide-default-footer
                                    :loading="loading"
                                    class="elevation-2 rounded mb-2 mt-2"
                                >
                                    <template v-slot:[`item.select`]="{ item }" >
                                        <v-btn icon @click="selectItem(item)" title="Seleccionar">
                                            <v-icon>mdi-cursor-pointer</v-icon>
                                        </v-btn>
                                    </template>
                                </v-data-table>
                            </v-col>
                            <v-col cols="12" sm="2" md="2">
                                <v-select dense outlined
                                    v-model="itemsPerPage"
                                    :items="[10, 25, 50, 100]"
                                    label="Ítems por página"
                                    hide-details="auto"
                                    @change="getData()"
                                ></v-select>
                            </v-col>
                            <v-col cols="12" sm="10" md="10">
                                <v-pagination class="mx-auto"
                                    v-model="page"
                                    :length="pageCount"
                                    total-visible="5"
                                    @input="getData(false)"
                                ></v-pagination>
                            </v-col>
                        </v-row>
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
                { value: 'select', text: 'Seleccionar', width: 60, align: 'center' },
                { value: 'Codigo', text: 'Código', width: 120, align: 'center' },
                { value: 'Nombre', text: 'Nombre' },
                { value: 'Distrito', text: 'Distrito' },
                { value: 'Provincia', text: 'Provincia' },
                { value: 'Departamento', text: 'Departamento' },
            ],

            items: [],
            page: 1,
            itemsPerPage: 10,
            pageCount: 0,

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
            this.page = 1
            this.distritos = []
        },

        async getData(resetPage=true) {
            if(resetPage) this.page = 1
            try {
                this.loading = true
                const params = {
                    ...this.form.data(),
                    page: this.page,
                    itemsPerPage: this.itemsPerPage,
                }
                const {data} = await this.form.get('/common/search/establecimientos', {params})
                this.items = data.data
                this.pageCount = data.data.length==0? 0: data.meta.last_page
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
