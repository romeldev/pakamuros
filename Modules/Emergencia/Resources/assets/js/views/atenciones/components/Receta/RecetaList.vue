<template>
    <v-card outlined>
        <v-card-title>
            <v-icon left v-if="icon">{{ icon }}</v-icon>
            {{ title }}
            <v-btn small color="primary" class="ml-3" @click="clickCrud('create')" :disabled="loading">
                <v-icon small left>mdi-plus</v-icon> Nueva
            </v-btn>
        </v-card-title>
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
    data() {
        return {
            icon: 'mdi-cube',
            title: 'RECETAS',
            IdAtencion: 12,
            loading: false,

            headers: [
                { text: 'Fecha', value: 'Fecha' },
                { text: 'Servicio', value: 'NombreServicio' },
                { text: 'Medico', value: 'NombreMedico' },
                { text: '', value: 'actions', align: 'right' },
            ],

            IdAtencion: 12,

            form: new Form({
                IdAtencion: null,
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
        this.getData()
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
                console.log(item)
            }

            this.$emit('click:crud', {action, item, index})
        },

        async getData() {
            try {
                this.loading = true
                const {data} = await this.form.get(`/emergencia/atenciones/${this.IdAtencion}/en-receta`)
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
