<template>
    <v-card class="mt-5" outlined>
        <v-card-title>
            <v-row>
                <v-col cols="12" class="d-flex">
                    Admision de Emergencia
                    <v-spacer></v-spacer>
                    <v-btn color="primary" @click="openAdmisionIngreso('create', null)">
                        <v-icon left>mdi-plus</v-icon>
                        Nuevo
                    </v-btn>

                    <v-btn icon class="ml-3" @click="getData()" title="Buscar">
                        <v-icon>mdi-magnify</v-icon>
                    </v-btn>
                    <v-btn icon class="ml-3" @click="clearFiltro()" title="Limpiar">
                        <v-icon>mdi-broom</v-icon>
                    </v-btn>
                </v-col>
                <v-col cols="12">
                    <v-row>
                        <!-- IdServicio -->
                        <v-col cols="12" sm="4" md="3" lg="2">
                            <v-select dense clearable
                                :items="meta.servicios"
                                item-value="IdServicio"
                                item-text="DservicioHosp"
                                label="Servicio"
                                v-model="form.IdServicio"
                                hide-details="auto"
                                :error="form.errors.has('IdServicio')"
                                :error-message="form.errors.get('IdServicio')"
                                @change="getData()"
                            ></v-select>
                        </v-col>
                        <!-- Fecha -->
                        <v-col cols="12" sm="4" md="3" lg="2">
                            <v-text-field dense clearable
                                type="date"
                                label="Fecha"
                                v-model="form.Fecha"
                                hide-details="auto"
                                :error="form.errors.has('Fecha')"
                                :error-message="form.errors.get('Fecha')"
                                @keyup.enter="getData()"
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
                                @keyup.enter="getData()"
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
                                @keyup.enter="getData()"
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
                                @keyup.enter="getData()"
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
                                @keyup.enter="getData()"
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
                disable-filtering
                disable-sort
                :options.sync="options"
                :server-items-length="totalItems"
            >
                <template v-slot:[`item.Paciente`]="{ item }">
                    {{ [item.ApellidoPaterno, item.ApellidoMaterno, item.PrimerNombre, item.SegundoNombre].join(" ") }}
                </template>
                <template v-slot:[`item.FechaNacimiento`]="{ item }">
                    {{ item.FechaNacimiento | moment('L') }}
                </template>
                <template v-slot:[`item.FechaIngreso`]="{ item }">
                    {{ item.FechaIngreso | moment('DD/MM/YYYY HH:mm') }}
                </template>
                <template v-slot:[`item.FechaEgreso`]="{ item }">
                    {{ item.FechaEgreso!=null? ($moment(item.FechaEgreso).format('L')): '' }}
                </template>
                <template v-slot:[`item.FechaEgresoAdministrativo`]="{ item }">
                    {{ item.FechaEgresoAdministrativo!=null? ($moment(item.FechaEgresoAdministrativo).format('L')): '' }}
                </template>

                <template v-slot:[`item.actions`]="{ item }">
                    <v-btn icon small @click="openAdmisionIngreso('edit', item)" title="probar">
                        <v-icon small>mdi-pencil</v-icon>
                    </v-btn>
                </template>
            </v-data-table>
        </v-card-text>

        <AdminisionIngreso ref="adminisionIngreso" @submited="handleAdmisionRegistro" />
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
            title: 'ADMISION DE EMERGENCIA',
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
                { text: 'F.Egreso Adm', value: 'FechaEgresoAdministrativo' },
                { text: 'Plan', value: 'Plan' },
                { text: 'Usuario', value: 'text' },
                { text: '', value: 'actions' },
            ],

            items: [],

            form: new Form({
                NroDocumento: null,
                IdServicio: '245', // topico de cirugia
                Fecha: null,
                // Fecha: this.$moment().format('YYYY-MM-DD'),
                NroCuenta: null,
                NroDocumento: null,
                NroHistoria: null,
                Apellidos: null,
                page: 1,

            }),

            meta: { servicios: [] },


            totalItems: 0,
            options: {
                page: 1,
                itemsPerPage: 5,
            }
        }
    },

    watch: {
      options: {
        handler () {
          this.getData()
        },
        deep: true,
      },
    },

    mounted() {
        this.getMeta()
        this.getData()
    },

    methods: {

        handleAdmisionRegistro({action, atencion}) {
            console.log(action, atencion)
            this.$refs.adminisionIngreso.closeForm()
            this.clearFiltro()
        },
        clearFiltro() {
            this.form.clear()
            this.form.reset()
            this.options.page = 1
            this.getData()
        },

        openAdmisionIngreso(action='create', item='null') {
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
            console.log(this.options)
            try {
                // this.items = []
                this.loading = true
                const params = {
                    ...this.form.data(),
                    page: this.options.page,
                    itemsPerPage: this.options.itemsPerPage,
                }
                const {data} = await this.form.get('/emergencia/atenciones', {params})

                this.items = data.data
                this.totalItems = data.total

                console.log('totalItems', this.totalItems)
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
