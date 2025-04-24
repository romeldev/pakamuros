<template>
    <v-card class="elevation-0">
        <v-card-title>
            <v-icon left>{{ icon }}</v-icon>
            <b>{{ title }}</b>

            <!-- <v-btn small icon color="primary" class="ml-1"
                @click="clickCrud('create', null, null)"
            >
                <v-icon>mdi-plus</v-icon>
            </v-btn> -->
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row dense>
                <!-- BuscarTexto / BuscarPor -->
                <v-col cols="12" sm="6" md="5">
                    <v-text-field dense outlined clearable type="search" label="Buscar filtro" v-model="form.BuscarTexto"
                        hide-details="auto" :error="form.errors.has('BuscarTexto')"
                        :error-messages="form.errors.get('BuscarTexto')" @search="getData()" class="input-prepend">
                        <template #prepend>
                            <div style="width: 150px;">
                                <v-select dense outlined :items="filtros" label="Filtro" v-model="form.BuscarPor"
                                    hide-details="auto" :error="form.errors.has('BuscarPor')"
                                    :error-messages="form.errors.get('BuscarPor')" @search="getData()"></v-select>
                            </div>
                        </template>
                    </v-text-field>
                </v-col>
                <!-- Tipo Servicio -->
                <v-col cols="12" sm="6" md="3">
                    <v-autocomplete dense outlined clearable
                        :items="_tiposServicios"
                        label="Tipo de servicio"
                        v-model="form.IdTipoServicio"
                        hide-details="auto"
                        :error="form.errors.has('IdTipoServicio')"
                        :error-messages="form.errors.get('IdTipoServicio')"
                        @change="() => {
                            form.IdServicio = null
                            getData()
                        }"
                    ></v-autocomplete>
                </v-col>

                <!-- IdServicio -->
                <v-col cols="6" sm="6" md="4">
                    <v-autocomplete dense outlined clearable :items="_servicios" label="Consultorio"
                        v-model="form.IdServicio" hide-details="auto" :error="form.errors.has('IdServicio')"
                        :error-messages="form.errors.get('IdServicio')" @change="getData()"></v-autocomplete>
                </v-col>

                   <!-- Fecha -->
                   <v-col cols="6" sm="6" md="3">
                    <v-text-field dense clearable outlined type="date" label="Fecha" v-model="form.Fecha"
                        hide-details="auto" :error="form.errors.has('Fecha')" :error-messages="form.errors.get('Fecha')"
                        @change="getData()"></v-text-field>
                </v-col>


                <v-col cols="6" sm="6" md="2">
                    <v-checkbox dense
                        class="custom-checkbox"
                        true-value="1"
                        false-value="0"
                        label="Solo SIN ALTA"
                        v-model="form.SoloSinEgreso"
                        hide-details="auto"
                        :error="form.errors.has('SoloSinEgreso')"
                        :error-messages="form.errors.get('SoloSinEgreso')"
                        @change="getData()"
                    ></v-checkbox>
                </v-col>
                <v-col cols="2" sm="1" md="1">
                    <v-btn class="primary right" fab small @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                </v-col>
                <v-col cols="12" sm="12" md="12" class="mt-2 mb-2">
                    <v-data-table :headers="headers" :items="items" :loading="loading" disable-sort disable-filtering
                        disable-pagination hide-default-footer class="elevation-2 rounded">
                        <template v-slot:[`item.FechaHoraIngreso`]="{ item }">
                            {{ item.FechaHoraIngreso | moment('DD/MM/YYYY HH:mm') }}
                        </template>

                        <template v-slot:[`item.EstadoCuenta`]="{ item }">
                            <v-chip x-small dark :color="item.EstadoCuentaColor">{{ item.EstadoCuenta }}</v-chip>
                        </template>

                        <template v-slot:[`item.LlegoAlServicio`]="{ item }">
                            <v-icon color="green" v-if="item.LlegoAlServicio" small title="Confirmado">mdi-check</v-icon>
                            <v-icon color="error" v-else small title="Pendiente">mdi-clock-outline</v-icon>
                        </template>
                        <template v-slot:[`item.TipoPaciente`]="{ item }">
                            <v-chip x-small dark v-if="item.TipoPaciente === 'Adulto'" color="primary">Adulto</v-chip>
                            <v-chip x-small dark v-else color="warning">Pediátrico</v-chip>
                        </template>
                        <template v-slot:[`item.actions`]="{ item }">
                            <v-btn x-small rounded outlined color="info"
                                @click="$router.push({ name: 'topico.atencion.index', params: { id: item.IdAtencion } })">
                                Atención
                            </v-btn>

                            <!-- <v-menu offset-y>
                                <template v-slot:activator="{ on, attrs }">
                                    <v-btn icon small v-bind="attrs" v-on="on">
                                        <v-icon small>mdi-cog</v-icon>
                                    </v-btn>
                                </template>
                                <v-list dense>
                                    <v-list-item @click="clickCrud('show', item)">
                                        <v-list-item-title>
                                                    <v-icon small left>mdi-eye</v-icon>
                                                    Ver
                                                </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="clickCrud('edit', item)">
                                        <v-list-item-title class="success--text">
                                                    <v-icon small class="success--text" left>mdi-pencil</v-icon>
                                                    Editar
                                                </v-list-item-title>
                                    </v-list-item>
                                    <!-- <v-list-item @click="clickCrud('delete', item)">
                                        <v-list-item-title class="error--text">
                                                    <v-icon small class="error--text" left>mdi-delete</v-icon>
                                                    Eliminar
                                                </v-list-item-title>
                                    </v-list-item> 
                                </v-list>
                            </v-menu> -->

                        </template>
                    </v-data-table>
                </v-col>
                <v-col cols="12" sm="2" md="2">
                    <v-select dense outlined v-model="itemsPerPage" :items="[10, 25, 50, 100]" label="Ítems por página"
                        hide-details="auto" @change="getData()"></v-select>
                </v-col>
                <v-col cols="12" sm="10" md="10">
                    <v-pagination v-model="form.page" :length="pageCount" total-visible="7"
                        @input="getData(false)"></v-pagination>
                </v-col>
            </v-row>

            <!-- <BrazaleteDoc ref="don_mdl_rep_vw" @selected="cargarPaciente($event)"></BrazaleteDoc>
            <Nacimientos ref="Nacimientos" /> -->
        </v-card-text>
    </v-card>
</template>

<script>
import { mapState } from 'vuex'

export default {
    data() {
        return {
            icon: 'mdi-clipboard-file-outline',
            title: 'ATENCIONES - CARDIOLOGÍA',
            loading: false,
            pageCount: 0,
            itemsPerPage: 10,
            codigoBarras: null,
            apiResource: '/topico/cardiologia/atenciones',

            form: new Form({
                // Fecha: this.$moment().format('YYYY-MM-DD'),
                Fecha: null,
                BuscarPor: 'NroCuenta',
                SoloSinEgreso: '1',
                BuscarTexto: null,
                IdServicio: null,
                // SoloSinEgreso: '1',
                page: 1,
            }),

            filtros: [
                { text: 'N° Cuenta', value: 'NroCuenta' },
                { text: 'N° Historia Clínica', value: 'NroDocumento' },
                { text: 'N° Archivo', value: 'NroHistoriaClinica' },
                { text: 'Apellidos', value: 'ApellidosNombres' },
            ],

            headers: [
                // { text: 'ID', value: 'IdAtencion' },
                { text: 'N° Cuenta', value: 'IdCuentaAtencion', align: 'center' },
                { text: 'Fecha Ingreso', value: 'FechaHoraIngreso', align: 'center' },
                { text: 'Paciente', value: 'Paciente' },
                // { text: 'Fecha Nacimiento', value: 'FechaNac', align: 'center' },
                // { text: 'Tipo Paciente', value: 'TipoPaciente', align: 'center' },
                { text: 'N° Archivo', value: 'NroHistoriaClinica', align: 'center' },
                { text: 'N° Historia Clínica', value: 'NroDocumento', align: 'center' },
                { text: 'Consultorio Actual', value: 'ServicioActual' },
                // { text: 'Llegó al Consultorio', value: 'LlegoAlServicio', align: 'center' },
                { text: 'Estado Cuenta', value: 'EstadoCuenta', align: 'center' },
                // { text: 'Tipo Financiamiento', value: 'Plan', align: 'center' },
                // { text: 'Usuario', value: 'text' },
                { text: 'Acciones', value: 'actions', align: 'center' },
            ],

            items: [],
            totalItems: 0,

            meta: { servicios: [] },

            options: {
                page: 1,
                itemsPerPage: 10,
            },
            totalItems: 0,
        }
    },

    computed: {
        ...mapState({
            servicios: state => state.repo.maestras.servicios,
            tiposServicios: state => state.repo.maestras.tiposServicios,
        }),

        serviciosEmergencia() {
            return this.servicios.filter(servicio => servicio.IdTipoServicio == 2)
        },

        _tiposServicios() {
            return this.tiposServicios.filter( x => [1, 2, 3].includes(x.IdTipoServicio))
        },

        _servicios() {
            return this.servicios.filter( x => x.IdTipoServicio === this.form.IdTipoServicio)
        },
    },

    mounted() {
        this.getData();
    },

    methods: {

        clickCrud(action = 'create', item = null, index = null) {
            this.$emit('click:crud', { action, item, index })
        },

        clearFiltro() {
            this.form.clear()
            this.form.reset()
            this.getData()
        },

        async getData(resetPage = true) {

            if (resetPage) this.form.page = 1

            try {
                this.loading = true
                const params = {
                    ...this.form.data(),
                    itemsPerPage: this.itemsPerPage,
                }
                const { data } = await this.form.get(this.apiResource, { params })
                console.log("hola mundo")
                this.items = data.data
                this.pageCount = data.meta.last_page
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        updateItem({ action, item, index }) {
            //console.log(action, item, index)
            if (action == 'edit') {
                const index = this.items.findIndex(x => x.IdPaciente == item.IdPaciente)
                this.items.splice(index, 1, item)
            } else {
                this.clearFiltro()
            }
        },
    }
}
</script>

<style scoped>
    .input-prepend>>>.v-input__prepend-outer {
        margin-top: 0px !important;
    }
  .custom-checkbox >>> .v-label {
      margin-bottom: 0 !important;
  }
</style>
