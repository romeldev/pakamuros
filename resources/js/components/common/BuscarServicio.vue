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
                            <v-col cols="2">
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
                            <!-- id_tipo_servicio -->
                            <v-col cols="4">
                                <v-select dense outlined
                                    :items="servicioTipos"
                                    item-value="IdTipoServicio"
                                    item-text="DescripcionLarga"
                                    label="Tipo de Servicio"
                                    v-model="idTipoServicio"
                                    hide-details="auto"
                                    :error="form.errors.has('id_tipo_servicio')"
                                    :error-message="form.errors.get('id_tipo_servicio')"
                                    :disabled="bloqueoTipoServicio"
                                ></v-select>
                            </v-col>

                            <v-col cols="2">
                                <v-btn-toggle dense>
                                    <v-btn @click="buscar()">
                                        <v-icon>mdi-magnify</v-icon>
                                    </v-btn>

                                    <v-btn @click="clearForm()">
                                        <v-icon>mdi-broom</v-icon>
                                    </v-btn>
                                </v-btn-toggle>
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
            icon: 'mdi-cube',
            title: 'Buscar Servicio',
            loading: false,
            dialog: false,
            form: new Form({
                codigo: null,
                nombre: null,
            }),

            headers: [
                { value: 'Codigo', text: 'Codigo' },
                { value: 'Nombre', text: 'Nombre' },
                { value: 'Especialidad', text: 'Especialidad' },
                { value: 'actions', text: '' },
            ],

            idTipoServicio: null,
            bloqueoTipoServicio: false,

            items: [],

            idTipoServicio: null,
            servicioTipos: [],
            servicioTipos: [],
        }
    },

    mounted() {
        this.getServicioTipos()
    },

    methods: {
        selectItem(item) {
            this.$emit('selected', item)
        },

        openForm(idTipoServicio=null) {
            if(idTipoServicio) {
                this.idTipoServicio = idTipoServicio
                this.bloqueoTipoServicio = true
            }
            this.buscar()
            this.dialog = true
        },

        closeForm() {
            this.idTipoServicio = null
            this.clearForm();
            this.dialog = false
        },

        clearForm() {
            if(this.bloqueoTipoServicio==false) {
                this.idTipoServicio = null
            }
            this.form.clear()
            this.form.reset()
            this.items = []
        },

        async getServicioTipos() {
            try {
                this.loading = true
                this.items = []
                const params = {
                    service: 'getServicioTipos'
                }
                const {data} = await this.form.get('/common', {params})
                this.servicioTipos = data.servicio_tipos
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        async buscar() {
            try {
                this.loading = true
                this.items = []
                const params = {
                    id_tipo_servicio: this.idTipoServicio,
                    ...this.form.data()
                }
                const {data} = await this.form.get('/buscar/servicios', {params})
                this.items = data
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