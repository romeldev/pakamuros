<template>
    <v-dialog v-model="dialog" width="900" scrollable persistent>

        <v-card>
            <v-card-title>
                Visitas
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="12">
                        <v-select dense
                            label="Servicio Actual"
                            v-model="servicioActual"
                            hide-details="auto"
                            return-object
                        ></v-select>
                    </v-col>
                    <v-col cols="12">
                        <v-data-table
                            :headers="headers"
                            :items="items"
                            disable-filtering
                            disable-pagination
                            disable-sort
                        >

                        </v-data-table>
                    </v-col>
                </v-row>
            </v-card-text>
        </v-card>
        <!-- <ResourceList ref="resourceList" @click:crud="$refs.resourceForm.openForm($event)" />
        <ResourceForm ref="resourceForm" @submited="$refs.resourceList.updateItem($event)" /> -->
    </v-dialog>
</template>

<script>
import ResourceForm from './VisitaMedicaForm.vue'
import ResourceList from './VisitaMedicaList.vue'

export default {
    components: {
        ResourceForm,
        ResourceList,
    },

    data() {
        return {
            dialog: false,
            loading: false,

            form: new Form({
                IdServicio: null,
                IdMedico: null,
                IdPaciente: null,
            }),

            headers: [
                { text: 'Fecha', value: 'Fecha' },
                { text: 'Servicio', value: 'Servicio' },
                { text: 'Medico', value: 'Medico' },
            ],

            items: [],

            servicioActual: null
        }
    },

    methods: {
        openForm(IdAtencion) {
            this.dialog = true
            this.getAtencion(IdAtencion)
            // this.$refs.resourceList.getData(IdAtencion)
        },

        async getAtencion(IdAtencion) {
            try {
                this.loading = true
                const {data} = await this.form.get(`/emergencia/atenciones/${IdAtencion}/info`)
                console.log(data)
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        }
    }
}
</script>
