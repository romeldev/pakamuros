<template>
    <v-card class="mt-5" outlined>
        <v-card-title>

            <v-row>
                <v-col cols="12" class="d-flex">
                    Admision de Emergencia
                    <v-spacer></v-spacer>
                    <v-btn color="primary" @click="openAdmisionIngreso('new', null)">
                        <v-icon left>mdi-plus</v-icon>
                        Nuevo
                    </v-btn>

                    <v-btn fab small outlined class="ml-3" @click="getData()">
                        <v-icon>mdi-magnify</v-icon>
                    </v-btn>
                </v-col>
                <v-col cols="12">
                    <v-row>
                        <!-- IdServicio -->
                        <v-col cols="12" sm="4" md="3" lg="2">
                            <v-select dense
                                :items="meta.servicios"
                                item-value="IdServicio"
                                item-text="DservicioHosp"
                                label="Servicio"
                                v-model="form.IdServicio"
                                hide-details="auto"
                                :error="form.errors.has('IdServicio')"
                                :error-message="form.errors.get('IdServicio')"
                            ></v-select>
                        </v-col>
                        <!-- Fecha -->
                        <v-col cols="12" sm="4" md="3" lg="2">
                            <v-text-field dense
                                type="date"
                                label="Fecha"
                                v-model="form.Fecha"
                                hide-details="auto"
                                :error="form.errors.has('Fecha')"
                                :error-message="form.errors.get('Fecha')"
                            ></v-text-field>
                        </v-col>
                        <!-- NroCuenta -->
                        <v-col cols="12" sm="4" md="3" lg="2">
                            <v-text-field dense
                                type="number"
                                label="N° Cuenta"
                                v-model="form.NroCuenta"
                                hide-details="auto"
                                :error="form.errors.has('NroCuenta')"
                                :error-message="form.errors.get('NroCuenta')"
                            ></v-text-field>
                        </v-col>
                        <!-- NroDocumento -->
                        <v-col cols="12" sm="4" md="3" lg="2">
                            <v-text-field dense
                                type="number"
                                label="DNI"
                                v-model="form.NroDocumento"
                                hide-details="auto"
                                :error="form.errors.has('NroDocumento')"
                                :error-message="form.errors.get('NroDocumento')"
                            ></v-text-field>
                        </v-col>
                        <!-- NroHistoria -->
                        <v-col cols="12" sm="4" md="3" lg="2">
                            <v-text-field dense
                                label="N° Historia"
                                v-model="form.NroHistoria"
                                hide-details="auto"
                                :error="form.errors.has('NroHistoria')"
                                :error-message="form.errors.get('NroHistoria')"
                            ></v-text-field>
                        </v-col>
                        <!-- Apellidos -->
                        <v-col cols="12" sm="4" md="3" lg="2">
                            <v-text-field dense
                                label="Apellidos"
                                v-model="form.Apellidos"
                                hide-details="auto"
                                :error="form.errors.has('Apellidos')"
                                :error-message="form.errors.get('Apellidos')"
                            ></v-text-field>
                        </v-col>
                    </v-row>
                </v-col>
            </v-row>
        </v-card-title>

        <v-card-text class="px-0">
            <v-data-table dense
                :headers="headers"
                :items="items"
                :loading="loading"
            >
                <template v-slot:[`item.FechaNacimiento`]="{ item }">
                    {{ item.FechaNacimiento | moment('L') }}
                </template>
                <template v-slot:[`item.FechaIngreso`]="{ item }">
                    {{ item.FechaIngreso | moment('L LT') }}
                </template>
                <template v-slot:[`item.FechaEgreso`]="{ item }">
                    {{ item.FechaEgreso | moment('L LT') }}
                </template>

                <template v-slot:[`item.actions`]="{ item }">
                    <v-btn icon small @click="openAdmisionIngreso('edit', item)" title="probar">
                        <v-icon small>mdi-pencil</v-icon>
                    </v-btn>
                </template>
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
                { text: 'N° Cuenta', value: 'IdCuentaAtencion' },
                { text: 'Paciente', value: 'Paciente' },
                { text: 'Historia', value: 'NroHistoriaClinica' },
                { text: 'F.Nacimiento', value: 'FechaNacimiento' },
                { text: 'F.Ingreso', value: 'FechaIngreso' },
                { text: 'F.Egreso', value: 'FechaEgreso' },
                { text: 'Servicio Actual', value: 'ServicioActual' },
                { text: 'Pago Consulta', value: 'text' },
                { text: 'Tipo Numeracion', value: 'TipoNumeracion' },
                { text: 'F.Egreso Adm', value: 'NroCuenta' },
                { text: 'Plan', value: 'Plan' },
                { text: 'Usuario', value: 'text' },
                { text: '', value: 'actions' },
            ],

            items: [],

            form: new Form({
                NroDocumento: null,
                IdServicio: '245',
                Fecha: this.$moment().format('YYYY-MM-DD'),
                NroCuenta: null,
                NroDocumento: null,
                NroHistoria: null,
                Apellidos: null,

            }),

            meta: { servicios: [] }
        }
    },

    mounted() {
        this.getMeta()
        this.getData()
    },

    methods: {

        openAdmisionIngreso(action='new', item='null') {
            this.$refs.adminisionIngreso.openForm(action, item)
        },

        async getMeta() {
            try {
                const params = { service: 'getMetaAdmisionIndex' }
                const {data} = await this.form.get('/emergencia/common', {params})
                this.meta = data
            } catch (error) {
                this.$toast('error', error.message)
            }
        },

        async getData() {
            try {
                this.items = []
                this.loading = true
                const params = { ...this.form.data() }
                const {data} = await this.form.get('/emergencia/admision/atenciones', {params})
                this.items = data.data
                console.log('this.items', this.items)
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