<template>
    <v-card class="mt-5" outlined>
        <v-card-title>
            Admision de Emergencia
            <v-spacer></v-spacer>
            <v-btn color="primary" @click="$refs.adminisionIngreso.openForm('new', null)">
                <v-icon left>mdi-plus</v-icon>
                Nuevo
            </v-btn>

            <v-btn icon @click="getData()">
                <v-icon left>mdi-load</v-icon>
            </v-btn>
        </v-card-title>

        <v-card-text class="px-0">
            <v-data-table
                :headers="headers"
                :items="items"
                :loading="loading"
            >
                
            </v-data-table>
        </v-card-text>

        <AdminisionIngreso ref="adminisionIngreso" />
    </v-card>
</template>

<script>
import AdminisionIngreso from "./components/registrar/Ingreso.vue";

export default {
    components: {
        AdminisionIngreso
    },

    data() {
        return {
            title: 'Adminision de Emergencia',
            loading: false,
            headers: [
                { text: 'N° Cuenta', value: 'NroCuenta' },
                { text: 'Paciente', value: 'Paciente' },
                { text: 'Historia', value: 'NroHistoriaClinica' },
                { text: 'F.Nacimiento', value: 'FechaNacimiento' },
                { text: 'F.Ingreso', value: 'FechaIngreso' },
                { text: 'F.Egreso', value: 'FechaEgreso' },
                { text: 'Servicio Actual', value: 'ServicioActual' },
                { text: 'Pago Consulta', value: 'text' },
                { text: 'Tipo Numeracion', value: 'TipoNumeracion' },
                { text: 'F.Egreso Adm', value: 'NroCuenta' },
                { text: 'Plan', value: 'text' },
                { text: 'Usuario', value: 'text' },
            ],

            items: [],

            form: new Form({
                NroDocumento: null,
            })
        }
    },

    mounted() {
        this.getData()
    },

    methods: {
        async getData() {
            try {
                this.loading = true
                const params = { ...this.form.data() }
                const {data} = await this.form.get('/emergencia/admision/atenciones', {params})
                this.items = data.data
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