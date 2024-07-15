<template>
    <v-dialog
        v-model="dialog"
        scrollable width="900"
        persistent
        :fullscreen="$vuetify.breakpoint.xsOnly"
    >
        <v-card outlined :loading="loading">
            <v-card-title>
                <v-icon left>{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-1">
                <v-row>
                    <!-- Filtro -->
                    <v-col cols="12" sm="4">
                        <v-row>
                            <!-- IdTipoServicio -->
                            <v-col cols="12">
                                <v-autocomplete dense outlined
                                    :items="tiposServicios"
                                    item-text="Descripcion"
                                    item-value="IdTipoServicio"
                                    label="Tipo de servicio"
                                    v-model="form.IdTipoServicio"
                                    hide-details="auto"
                                    @change="() => {
                                        form.IdServicio = null
                                    }"
                                ></v-autocomplete>
                            </v-col>
                            <!-- IdServicio -->
                            <v-col cols="12">
                                <v-autocomplete clearable dense outlined
                                    :items="_servicios"
                                    item-text="Nombre"
                                    item-value="IdServicio"
                                    label="Servicio"
                                    v-model="form.IdServicio"
                                    hide-details="auto"
                                ></v-autocomplete>
                            </v-col>

                            <!-- IdServicio -->
                            <v-col cols="12">
                                <v-btn @click="getData()" text class="info" block>BUSCAR</v-btn>
                            </v-col>
                           
                        </v-row>
                    </v-col>

                    <!-- Atenciones -->
                    <v-col cols="12" sm="8">

                        {{  form.data() }}
                        tabla de resultados/atenciones
                    </v-col>
                </v-row>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    props: {
        tiposServicios: {
            type: Array,
            default: () => [],
        },
        servicios: {
            type: Array,
            default: () => [],
        },
    },

    data() {
        return {
            icon: 'mdi-account-injury',
            title: 'SELECCIONAR PACIENTE',
            dialog: false,
            saving: false,
            loading: false,
            form: new Form({
                IdTipoServicio: null,
                IdServicio: null,
            }),

            items: [],

            meta: {},
            loadedMeta: false,
            loadingMeta: false,
        }
    },

    computed: {
        _servicios() {
            if(this.form.IdTipoServicio) {
                return this.servicios.filter(x => x.IdTipoServicio === this.form.IdTipoServicio)
            }else {
                return this.servicios
            }
        }
    },

    methods: {
        async open(cama) {
            this.dialog = true

            const servicio = this.servicios.find(x => x.IdServicio === cama.IdServicioPropietario)
            if(servicio) {
                this.form.IdTipoServicio = servicio.IdTipoServicio
                this.form.IdServicio = servicio.IdServicio
            }

            console.log(servicio, cama)

        },

        close() {
            this.dialog = false
        },

        async getData() {
            try {
                this.loading = true
                this.items = []
                const { data } = await axios.get('/common/camas')
                this.items = data.data
            } catch (error) {
                this.$toast('error', 'Error al cargar las camas')
            } finally {
                this.loading = false
            }
        },
    }
}
</script>

<style>

</style>
