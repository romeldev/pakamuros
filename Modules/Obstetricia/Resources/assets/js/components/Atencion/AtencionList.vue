<template>
    <v-card class="elevation-0">
        <v-card-title>
            <v-icon left>{{ icon }}</v-icon>
            <b>{{ title }}</b>

            <!-- <v-btn icon class="ml-3" color="primary" @click="clearFiltro()">
                <v-icon>mdi-magnify</v-icon>
            </v-btn>
            <v-spacer></v-spacer> -->
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row dense>
                <!-- BuscarTexto / BuscarPor -->
                <v-col cols="12" sm="6" md="5">
                    <v-text-field dense outlined clearable type="search" label="Buscar filtro"
                        v-model="form.BuscarTexto" hide-details="auto" :error="form.errors.has('BuscarTexto')"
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
                    <v-autocomplete dense outlined clearable :items="_tiposServicios" label="Tipo de servicio"
                        v-model="form.IdTipoServicio" hide-details="auto" :error="form.errors.has('IdTipoServicio')"
                        :error-messages="form.errors.get('IdTipoServicio')" @change="() => {
                            form.IdServicio = null
                            getData()
                        }"></v-autocomplete>
                </v-col>

                <!-- IdServicio -->
                <v-col cols="6" sm="6" md="4">
                    <v-select dense outlined clearable :items="_servicios" label="Consultorio" v-model="form.IdServicio"
                        hide-details="auto" :error="form.errors.has('IdServicio')"
                        :error-messages="form.errors.get('IdServicio')" @change="getData()"></v-select>
                </v-col>

                <!-- Fecha -->
                <v-col cols="6" sm="6" md="3">
                    <v-text-field dense clearable outlined type="date" label="Fecha" v-model="form.Fecha"
                        hide-details="auto" :error="form.errors.has('Fecha')" :error-messages="form.errors.get('Fecha')"
                        @change="getData()"></v-text-field>
                </v-col>


                <v-col cols="6" sm="3" md="2">
                    <v-checkbox dense class="custom-checkbox" true-value="1" false-value="0" label="Solo SIN ALTA"
                        v-model="form.SoloSinEgreso" hide-details="auto" :error="form.errors.has('SoloSinEgreso')"
                        :error-messages="form.errors.get('SoloSinEgreso')" @change="getData()"></v-checkbox>
                </v-col>
                <v-col cols="2" sm="1" md="2">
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
                            <v-icon color="green" v-if="item.LlegoAlServicio" small
                                title="Confirmado">mdi-check</v-icon>
                            <v-icon color="error" v-else small title="Pendiente">mdi-clock-outline</v-icon>
                        </template>
                        <!-- <template v-slot:[`item.TipoPaciente`]="{ item }">
                            <v-chip x-small dark v-if="item.TipoPaciente === 'Adulto'" color="primary">Adulto</v-chip>
                            <v-chip x-small dark v-else color="warning">Pediátrico</v-chip>
                        </template> -->
                        <template v-slot:[`item.actions`]="{ item }">
                            <!-- <v-btn x-small rounded outlined color="info"
                                @click="$router.push({ name: 'obstetricia.atencion.index', params: { id: item.IdAtencion } })">
                                Atención
                            </v-btn> -->
                            <v-btn icon color="info" title="Atender"
                                @click="$router.push({ name: 'obstetricia.atencion.index', params: { id: item.IdAtencion } })">
                                <v-icon>mdi-arrow-right-drop-circle</v-icon>
                            </v-btn>

                            <v-menu offset-y>
                                <template v-slot:activator="{ on, attrs }">
                                    <v-btn icon small v-bind="attrs" v-on="on">
                                        <v-icon small>mdi-cog</v-icon>
                                    </v-btn>
                                </template>
                                <v-list dense>
                                    <!--         <v-list-item @click="$refs.Nacimientos.open( item )"> 
                                        <v-list-item-title>
                                            <v-icon small left>mdi-baby</v-icon>
                                            Nacimientos
                                        </v-list-item-title>
                                    </v-list-item> -->
                                    <!-- <v-list-item @click="generatePapeleta(item)" :disabled="!item.TieneAlta"> 
                                        <v-list-item-title class="success--text">
                                            <v-icon small class="success--text" left>mdi-file-document-arrow-right-outline</v-icon>
                                            Papeleta
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="generateHistoria(item)" :disabled="!item.TieneAlta">
                                        <v-list-item-title class="error--text">
                                            <v-icon small class="error--text" left>mdi-file-account-outline</v-icon>
                                            Historia
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="generateEpicrisis(item)" :disabled="!item.TieneAlta">
                                        <v-list-item-title class="warning--text">
                                            <v-icon small class="warning--text" left>mdi-file-replace-outline</v-icon>
                                            Epicrisis
                                        </v-list-item-title>
                                    </v-list-item> -->
                                    <v-list-item :disabled="item.TieneAlta">
                                        <v-list-item-title v-if="item.Estancias.length < 2"
                                            @click="generateBrazalete(item)" class="cyan--text cursor-pointer">
                                            <v-icon small class="cyan--text" left>mdi-printer</v-icon>
                                            Brazalate
                                        </v-list-item-title>
                                        <v-menu bottom offset-x open-on-hover v-else>
                                            <template v-slot:activator="{ on, attrs }">
                                                <v-list-item v-bind="attrs" v-on="on" class="pl-0"
                                                    :disabled="item.TieneAlta">
                                                    <v-list-item-title class="cyan--text cursor-pointer">
                                                        <v-icon small class="cyan--text" left>mdi-watch</v-icon>
                                                        Brazalate
                                                    </v-list-item-title>
                                                </v-list-item>
                                            </template>
                                            <v-list dense>
                                                <v-list-item v-for="(row, index) in item.Estancias" :key="index"
                                                    @click="generateBrazalete(item, row.IdEstancia)">
                                                    <v-list-item-title class="primary--text cursor-pointer">
                                                        <v-icon small left class="primary--text">mdi-printer</v-icon>
                                                        {{ row.Servicio }}
                                                    </v-list-item-title>
                                                </v-list-item>
                                            </v-list>
                                        </v-menu>
                                    </v-list-item>
                                </v-list>
                            </v-menu>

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

            <BrazaleteDoc ref="don_mdl_rep_vw" @selected="cargarPaciente($event)"></BrazaleteDoc>
            <Nacimientos ref="Nacimientos" />
        </v-card-text>
    </v-card>
</template>

<script>
import { mapState } from 'vuex'
import BrazaleteDoc from "@moduleHosp/components/admision/BrazaleteDoc";
import Nacimientos from "../Atencion/Nacimiento.vue";

export default {
    components: { BrazaleteDoc, Nacimientos },
    data() {
        return {
            icon: 'mdi-clipboard-file-outline',
            title: 'ATENCIONES - OBSTETRICIA',
            loading: false,
            pageCount: 0,
            itemsPerPage: 10,
            apiResource: '/obstetricia/atenciones',

            form: new Form({
                // Fecha: this.$moment().format('YYYY-MM-DD'),
                Fecha: this.$moment().format('YYYY-MM-DD'),
                BuscarPor: 'NroCuenta',
                SoloSinEgreso: '1',
                BuscarTexto: null,
                IdServicio: null,
                SoloSinEgreso: '1',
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
                // { text: 'N° Archivo', value: 'NroHistoriaClinica', align: 'center' },
                // { text: 'N° Historia Clínica', value: 'NroDocumento', align: 'center' },
                { text: 'Consultorio Actual', value: 'ServicioActual' },
                { text: 'Atendido', value: 'LlegoAlServicio', align: 'center' },
                { text: 'P. de la Salud', value: 'MedicoIngreso' },
                // { text: 'Pago Consulta', value: 'text' },
                // { text: 'Tipo Numeracion', value: 'TipoNumeracion' },
                // { text: 'F.Egreso Adm', value: 'FechaEgresoAdministrativo' },
                { text: 'Estado Cuenta', value: 'EstadoCuenta', align: 'center' },
                { text: 'Financiamiento', value: 'Plan', align: 'center' },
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
            return this.tiposServicios.filter(x => [2, 3].includes(x.IdTipoServicio))
        },

        // _servicios() {
        //     return this.servicios.filter(x => x.IdTipoServicio === this.form.IdTipoServicio)
        // },
        _servicios() {
            const especialidadesPermitidas = [147, 271, 347];
            return this.servicios.filter(
                x => x.IdTipoServicio === this.form.IdTipoServicio &&
                    especialidadesPermitidas.includes(x.IdEspecialidad)
            );
        },
    },

    mounted() {
        this.getData()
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

        generateHistoria(item) {
            const url = `/emergencia/atenciones/${item.IdAtencion}/historia`
            window.open(url, '_blank');
        },

        generatePapeleta(item) {
            const url = `/emergencia/atenciones/${item.IdAtencion}/papeleta`
            window.open(url, '_blank');
        },

        generateEpicrisis(item) {
            const url = `/emergencia/atenciones/${item.IdAtencion}/epicrisis`
            window.open(url, '_blank');
        },

        generateBrazalete(item, idEstancia = null) {
            this.$refs.don_mdl_rep_vw.openModal(
                `/hospitalizacion/admision/print/${item.IdAtencion}${idEstancia ? "?idEstancia=" + idEstancia : ""
                }`
            );
            //window.open(`/${this.apiResource}/print/${idAtencion}`, "_blank");
        },
    }
}
</script>

<style scoped>
.input-prepend>>>.v-input__prepend-outer {
    margin-top: 0px !important;
}

/* work with scoped */
/* /deep/ .v-input__prepend-outer {
        margin-top: 0px !important;
    } */
.custom-checkbox>>>.v-label {
    margin-bottom: 0 !important;
}

.cursor-pointer {
    cursor: pointer;
}
</style>
