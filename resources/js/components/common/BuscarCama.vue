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
                            <!-- tipo_servicio_id -->
                            <v-col cols="4">
                                <v-select dense outlined
                                    :items="servicioTipos"
                                    item-value="IdTipoServicio"
                                    item-text="DescripcionLarga"
                                    label="Tipo de Servicio"
                                    v-model="form.IdTipoServicio"
                                    hide-details="auto"
                                    :error="form.errors.has('IdTipoServicio')"
                                    :error-message="form.errors.get('IdTipoServicio')"
                                    :disabled="bloqueoTipoServicio"
                                    @change="getServiciosPorTipoServicio()"
                                ></v-select>
                            </v-col>
                            <!-- IdServicio -->
                            <v-col cols="4">
                                <v-select dense outlined
                                    :items="servicios"
                                    item-value="IdServicio"
                                    item-text="DescripcionLarga"
                                    label="Servicio"
                                    v-model="form.IdServicio"
                                    hide-details="auto"
                                    :error="form.errors.has('IdServicio')"
                                    :error-message="form.errors.get('IdServicio')"
                                    :disabled="bloqueoServicio"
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
            icon: 'mdi-bed',
            title: 'Buscar Cama',
            loading: false,
            dialog: false,
            form: new Form({
                IdTipoServicio: null,
                IdServicio: null,
            }),

            headers: [
                { value: 'actions', text: '' },
                { value: 'Codigo', text: 'Codigo Cama' },
                { value: 'EstadoDescripcion', text: 'Estado' },
                { value: 'ApellidoMaterno', text: 'Ap.Paterno' },
                { value: 'ApellidoPaterno', text: 'Ap.Materno' },
                { value: 'SegundoNombre', text: '1er Nombre' },
                { value: 'PrimerNombre', text: '2do Nombre' },
                { value: 'Historia', text: 'Historia' },
            ],

            bloqueoTipoServicio: false,
            bloqueoServicio: false,

            items: [],
            servicioTipos: [],
            servicios: [],
        }
    },

    mounted() {
        this.getServicioTipos()
    },

    methods: {
        selectItem(item) {
            this.$emit('selected', item)
        },

        async openForm(IdTipoServicio=null, IdServicio=null){
            this.form.IdTipoServicio = IdTipoServicio+"" 
            this.form.IdServicio = IdServicio+""
            this.bloqueoTipoServicio = !!IdTipoServicio
            this.bloqueoServicio = !!IdServicio

            if( this.form.IdServicio) {
                this.getServiciosPorTipoServicio()
            }
            this.dialog = true
            this.buscar()
        },

        closeForm() {
            this.clearForm();
            this.dialog = false
        },

        clearForm() {
            this.form.clear()
            this.form.reset()
            this.items = []
        },

        async getServiciosPorTipoServicio() {
            try {
                this.items = []
                this.form.servicio_id = null
                this.loading = true
                const params = {
                    IdTipoServicio: this.form.IdTipoServicio,
                    service: 'getServiciosPorTipoServicio'
                }
                const {data} = await this.form.get('/common', {params})
                this.servicios = data.servicios
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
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
                    ...this.form.data()
                }
                const {data} = await this.form.get('/buscar/camas-disponibles', {params})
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