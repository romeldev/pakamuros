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
                {{ title }}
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
                                    v-model="form.codigo"
                                    hide-details="auto"
                                    :error="form.errors.has('codigo')"
                                    :error-message="form.errors.get('codigo')"
                                ></v-text-field>
                            </v-col>
                            <!-- nombre -->
                            <v-col cols="4">
                                <v-text-field dense outlined
                                    label="Nombres"
                                    v-model="form.nombre"
                                    hide-details="auto"
                                    :error="form.errors.has('nombre')"
                                    :error-message="form.errors.get('nombre')"
                                ></v-text-field>
                            </v-col>
                            <!-- actions -->
                            <v-col cols="4">
                                <v-btn-toggle dense>
                                    <v-btn @click="buscar()">
                                        <v-icon>mdi-magnify</v-icon>
                                    </v-btn>

                                    <v-btn @click="clearForm()">
                                        <v-icon>mdi-broom</v-icon>
                                    </v-btn>
                                </v-btn-toggle>
                            </v-col>

                            <!-- departamento_id -->
                            <v-col cols="4">
                                <v-autocomplete dense outlined
                                    :items="departamentos"
                                    item-value="IdDepartamento"
                                    item-text="Nombre"
                                    label="Departamento"
                                    v-model="form.departamento_id"
                                    hide-details="auto"
                                    :error="form.errors.has('departamento_id')"
                                    :error-message="form.errors.get('departamento_id')"
                                    @change="getProvincias()"
                                ></v-autocomplete>
                            </v-col>

                            <!-- provincia_id -->
                            <v-col cols="4">
                                <v-autocomplete dense outlined
                                    :items="provincias"
                                    item-value="IdProvincia"
                                    item-text="Nombre"
                                    label="Provincia"
                                    v-model="form.provincia_id"
                                    hide-details="auto"
                                    :error="form.errors.has('provincia_id')"
                                    :error-message="form.errors.get('provincia_id')"
                                    :disabled="bloqueoTipoServicio"
                                    @change="getDistritos()"
                                ></v-autocomplete>
                            </v-col>

                            <!-- distrito_id -->
                            <v-col cols="4">
                                <v-autocomplete dense outlined
                                    :items="distritos"
                                    item-value="IdDistrito"
                                    item-text="Nombre"
                                    label="Distrito"
                                    v-model="form.distrito_id"
                                    hide-details="auto"
                                    :error="form.errors.has('distrito_id')"
                                    :error-message="form.errors.get('distrito_id')"
                                    :disabled="bloqueoTipoServicio"
                                ></v-autocomplete>
                            </v-col>
                        </v-row>
                    </v-col>
                </v-row>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="12">
                        <v-data-table
                            :headers="headers"
                            :items="items"
                            :loading="loading"
                            disable-filtering
                            disable-sort
                        >
                            <template v-slot:[`item.esActivo`]="{ item }" >
                                <v-icon color="success" small
                                    v-if="item.esActivo=='1'"
                                >mdi-check</v-icon>
                            </template>

                            <template v-slot:[`item.actions`]="{ item }" >
                                <v-btn icon @click="selectItem(item)" title="Seleccionar">
                                    <v-icon>mdi-cursor-pointer</v-icon>
                                </v-btn>
                            </template>

                        </v-data-table>
                    </v-col>
                </v-row>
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
                codigo: null,
                nombre: null,
                distrito_id: null,
                provincia_id: null,
                departamento_id: null,
            }),

            headers: [
                { value: 'codigo', text: 'Codigo' },
                { value: 'Nombre', text: 'Nombre' },
                { value: 'Distrito', text: 'Distrito' },
                { value: 'Provincia', text: 'Provincia' },
                { value: 'Departamento', text: 'Departamento' },
                { value: 'actions', text: '' },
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
        }
    },

    mounted() {
        // this.getServicioTipos()
        this.getDepartamentos()
    },

    methods: {

        selectDefaultDepartamento() {
            this.form.departamento_id = '6'
            this.getProvincias()
        },

        selectItem(item) {
            this.$emit('selected', item)
        },

        async openForm() {
            this.dialog = true
            // await this.buscar()
            this.selectDefaultDepartamento()
        },

        closeForm() {
            this.idTipoServicio = null
            this.clearForm();
            this.dialog = false
        },

        clearForm() {
            this.form.clear()
            this.form.reset()
            this.items = []
            this.selectDefaultDepartamento()
        },

        async buscar() {
            try {
                this.loading = true
                this.items = []
                const params = {
                    id_tipo_servicio: this.idTipoServicio,
                    ...this.form.data()
                }
                const {data} = await this.form.get('/buscar/establecimientos', {params})
                this.items = data
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        async getDepartamentos() {
            try {
                const params = {
                    service: 'getDepartamentos'
                }
                const {data} = await this.form.get('/common', {params})
                this.departamentos = data.departamentos
            } catch (error) {
                this.$toast('error', error.message)
            }
        },

        async getProvincias() {
            try {
                const params = {
                    service: 'getProvinciasPorDepartamento',
                    departamento_id: this.form.departamento_id
                }
                const {data} = await this.form.get('/common', {params})
                this.provincias = data.provincias
            } catch (error) {
                this.$toast('error', error.message)
            }
        },

        async getDistritos() {
            try {
                const params = {
                    service: 'getDistritosPorProvincia',
                    provincia_id: this.form.provincia_id
                }
                const {data} = await this.form.get('/common', {params})
                this.distritos = data.distritos
            } catch (error) {
                this.$toast('error', error.message)
            }
        },
    }
}
</script>

<style>

</style>