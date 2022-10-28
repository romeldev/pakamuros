<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left v-if="icon">{{ icon }}</v-icon>
            {{ title }}
            <v-spacer></v-spacer>
            <v-btn small color="primary" class="ml-3" text
                @click="clickCrud('create')"
                :disabled="loading"
            >
                <v-icon small left>mdi-plus</v-icon> Nueva
            </v-btn>
        </v-card-subtitle>
        <v-card-text>
            <v-data-table dense
                :headers="headers"
                :items="items"
                disable-filtering
                disable-pagination
                disable-sort
                hide-default-footer
                :loading="loading"
            >
                <template v-slot:[`item.Fecha`]="{ item }" >
                    <!-- {{ item.Fecha | moment('DD/MM/YYYY HH:mm') }} -->
                    {{ item.Fecha }}
                </template>
                <template v-slot:[`item.actions`]="{ item, index }" >
                    <v-btn icon small @click="clickCrud('edit', item, index )">
                        <v-icon small>mdi-eye</v-icon>
                    </v-btn>
                </template>
            </v-data-table>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        IdAtencion: { type: Number },
    },

    data() {
        return {
            icon: 'mdi-file-document-multiple-outline',
            title: 'RECETAS Y SOLICITUDES',
            loading: false,

            headers: [
                { text: 'Fecha', value: 'Fecha' },
                { text: 'Servicio', value: 'NombreServicio' },
                { text: 'Medico', value: 'NombreMedico' },
                { text: '', value: 'actions', align: 'right' },
            ],

            form: new Form({
                IdAtencion: this.IdAtencion,
                IdCuenta: null,
                Paciente: null,
                IdMedicoActual: null,
                IdServicioActual: null,
                MedicoActual: null,
                ServicioActual: null,
                RecetaGrupos: [],
            }),
        }
    },

    mounted() {
        // this.getData(123)
    },

    computed: {
        items() {
            return this.form.RecetaGrupos
        }
    },

    methods: {
        clickCrud(action='create', item=null, index=null) {
            if(action=='create'){
                item = {
                    Fecha: null,
                    IdCuenta: this.form.IdCuenta,
                    IdMedico: this.form.IdMedicoActual,
                    IdServicio: this.form.IdServicioActual,
                    NombreMedico: this.form.MedicoActual,
                    NombreServicio: this.form.ServicioActual,
                    Paciente: this.form.Paciente,
                }
            }

            this.$emit('click:crud', {action, item, index})
        },

        async getData() {
            console.log('getData Recetasg rupos', this.IdAtencion)
            try {
                this.loading = true
                const params = {

                }
                const {data} = await this.form.get(`/emergencia/recetas`, {params})
                this.form.fill(data.data)
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },


    }
}
</script>

<style>

</style>
