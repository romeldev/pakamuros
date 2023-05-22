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
                                <v-autocomplete dense outlined
                                    :items="departamentos"
                                    item-value="IdDepartamento"
                                    item-text="Nombre"
                                    label="Departamento"
                                    v-model="form.IdDepartamento"
                                    hide-details="auto"
                                    :error="form.errors.has('IdDepartamento')"
                                    :error-message="form.errors.get('IdDepartamento')"
                                    @change="getProvincias()"
                                    :loading="loadingDepartamentos"
                                ></v-autocomplete>
                            </v-col>

                            <!-- IdProvincia -->
                            <v-col cols="4">
                                <v-autocomplete dense outlined
                                    :items="provincias"
                                    item-value="IdProvincia"
                                    item-text="Nombre"
                                    label="Provincia"
                                    v-model="form.IdProvincia"
                                    hide-details="auto"
                                    :error="form.errors.has('IdProvincia')"
                                    :error-message="form.errors.get('IdProvincia')"
                                    :disabled="bloqueoTipoServicio"
                                    @change="getDistritos()"
                                    :loading="loadingProvincias"
                                ></v-autocomplete>
                            </v-col>

                            <!-- IdDistrito -->
                            <v-col cols="4">
                                <v-autocomplete dense outlined
                                    :items="distritos"
                                    item-value="IdDistrito"
                                    item-text="Nombre"
                                    label="Distrito"
                                    v-model="form.IdDistrito"
                                    hide-details="auto"
                                    :error="form.errors.has('IdDistrito')"
                                    :error-message="form.errors.get('IdDistrito')"
                                    :disabled="bloqueoTipoServicio"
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
                NoMinsa: 0
            }),

            headers: [
                { value: 'select', text: '', width: 40 },
                { value: 'Codigo', text: 'Codigo', width: 120 },
                { value: 'Nombre', text: 'Nombre' },
                { value: 'Distrito', text: 'Distrito' },
                { value: 'Provincia', text: 'Provincia' },
                { value: 'Departamento', text: 'Departamento' },
            ],

            idTipoServicio: null,
            bloqueoTipoServicio: false,

            items: [],

            idTipoServicio: null,
            servicioTipos: [],
            servicioTipos: [],

            departamentos: [],
            provincias: [],
            distritos: [],

            loadingDepartamentos: false,
            loadingProvincias: false,
            loadingDistritos: false,
            loadedDistritos: false,

            options: {
                page: 1,
                itemsPerPage: 10,
            },
            totalItems: 0,

            loadItemsAtFirstTime: false,

        }
    },

    watch: {
        options: {
            deep: true,
            handler () {
                if(!this.loadItemsAtFirstTime){
                    this.loadItemsAtFirstTime = true
                }else{
                    this.getData()
                }
            },
        },
    },

    mounted() {

    },

    methods: {
        selectItem(item) {
            this.$emit('click:select', {item})
        },

        async openForm(NoMinsa=0) {
            this.dialog = true
            this.form.NoMinsa = NoMinsa

            if( !this.loadedDepartamentos) this.getDepartamentos()
            // if(this.form.IdDepartamento) this.getProvincias()
            // if(this.form.IdDistrito) this.getDistritos()
        },

        closeForm() {
            this.idTipoServicio = null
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
                const {data} = await this.form.get('/buscar/establecimientos', {params})
                this.items = data.data
                this.totalItems = data.meta.total
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        async getDepartamentos() {
            try {
                this.loadingDepartamentos = true
                this.departamentos = await this.$store.dispatch('repo/ubigeo/departamentos')
                this.loadedDepartamentos = true
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingDepartamentos = false
            }
        },

        async getProvincias() {
            this.form.IdProvincia = null
            this.form.IdDistrito = null
            this.provincias = []
            this.distritos = []

            try {
                this.loadingProvincias = true
                this.provincias = await this.$store.dispatch('repo/ubigeo/provincias', {
                    IdDepartamento: this.form.IdDepartamento
                })
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingProvincias = false
            }
        },

        async getDistritos() {
            this.form.IdDistrito = null
            this.distritos = []
            try {
                this.loadingDistritos = true
                this.distritos = await this.$store.dispatch('repo/ubigeo/distritos', {
                    IdProvincia: this.form.IdProvincia
                })
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingDistritos = false
            }
        },
    }
}
</script>

<style>

</style>
