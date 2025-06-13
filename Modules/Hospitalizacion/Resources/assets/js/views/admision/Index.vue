<template>
    <v-card elevation="0">
        <v-card-title>
            <c-basic-filters  iconTag="gif-cita" textTag="ADMISIÓN" :form.sync="filters" :resource="apiResource" :donwload.sync="donwload" :pdf="false"
                :excel="false" @clicked="$refs.seleccionfiltersref.getRecordsByFilter()"
                @crudClicked="$refs.seleccionformref.openForm($event)">
                <template v-slot:title> ADMISIÓN </template>
                <template slot="filters" slot-scope="{ meta }">
                    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                        <v-autocomplete label="Admisionista" v-model="filters.admisionista_id" :items="meta.admisionistas"
                            hide-details dense outlined clearable></v-autocomplete>
                    </div>
                    <!-- <div class="col-sm-6 col-md-4 col-lg-3">
                        <v-autocomplete label="Tipo Servicio" v-model="filters.tipo_servicio_id"
                            :items="meta.tipos_servicio" hide-details dense outlined clearable></v-autocomplete>
                    </div> -->
                    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                        <v-autocomplete label="Tipo Alta" v-model="filters.tipo_alta_id" :items="meta.tipos_alta"
                            hide-details dense outlined clearable></v-autocomplete>
                    </div>
                    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                        <v-text-field label="Paciente" v-model="paciente.ApellidosNombres" hide-details dense outlined
                            clearable readonly append-icon="mdi-account-search-outline" clear-icon="mdi-close-circle"
                            @click:append="$refs.don_mdl_don.openModal()" @click:clear="clearPaciente"
                            v-on:keyup.enter="$refs.don_mdl_don.openModal()"></v-text-field>
                    </div>
                </template>
                <template v-slot:datefilters>
                    <div class="col-12 col-sm-6 col-md-3 col-lg-3">
                        <v-select hide-details dense outlined :items="tipos_periodos" v-model="filters.tipo_periodo"
                            label="Buscar en Periodo por"></v-select>
                    </div>
                    <div class="col-12 col-sm-6 col-md-3 col-lg-3">
                        <v-text-field hide-details dense outlined type="date" v-model="filters.date_start" clearable
                            label="Fecha Inicio"></v-text-field>
                    </div>
                    <div class="col-12 col-sm-6 col-md-3 col-lg-2">
                        <v-text-field hide-details dense outlined type="time" v-model="filters.time_start" clearable
                            label="Hora Inicio"></v-text-field>
                    </div>
                    <div class="col-12 col-sm-6 col-md-3 col-lg-3">
                        <v-text-field hide-details dense outlined type="date" v-model="filters.date_end" clearable
                            label="Fecha Fin"></v-text-field>
                    </div>
                    <div class="col-10 col-sm-5 col-md-3 col-lg-2">
                        <v-text-field hide-details dense outlined type="time" clearable v-model="filters.time_end"
                            label="Hora Fin"></v-text-field>
                    </div>
                </template>
            </c-basic-filters>
        </v-card-title>
        <v-card-text class="py-1">
            <c-simple-data-table :apiResource="apiResource" :headers="headers" :filters="filters" :donwload.sync="donwload"
                ref="seleccionfiltersref">
                <template slot="PacienteFullName" slot-scope="{ item }">
                    <div>{{ item.PacienteFullName | capitalize }}</div>
                </template>
                <template slot="hc" slot-scope="{ item }">
                    <div>{{ item.Paciente.NroHistoriaClinica }}</div>
                </template>
                <template slot="fechanacimiento" slot-scope="{ item }">
                    <div>{{ item.Paciente.FechaNacimiento }}</div>
                </template>
                <template slot="ServicioIngreso" slot-scope="{ item }">
                    <div>{{ item.ServicioIngreso.Nombre | capitalize }}</div>
                    <v-chip dark color="#C05461" label x-small>{{ item.TipoServicio.Descripcion }}
                    </v-chip>
                </template>
                <template slot="FechaEgreso" slot-scope="{ item }">
                    <div>
                        {{
                            item.FechaEgreso ? `${item.FechaEgreso} ${item.HoraEgreso} ` : ""
                        }}
                    </div>
                </template>
                <template slot="Estado" slot-scope="{ item }">
                    <v-tooltip bottom>
                        <template v-slot:activator="{ on, attrs }">
                            <v-chip dark x-small :color="item.EstadoColor" v-on="on" v-bind="attrs">
                            {{ item.Estado }}
                            </v-chip>
                        </template>
                        <span>{{ item.tipoAlta }}</span>
                    </v-tooltip>
                </template>
                <template slot="actions" slot-scope="{ item }">
                    <v-btn v-if="item.estancias.length < 2" icon @click="print(item.IdAtencion)">
                        <v-icon>mdi-printer</v-icon>
                    </v-btn>
                    <v-menu bottom offset-y v-else>
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn class="ma-0" v-bind="attrs" v-on="on" color="primary" x-small>
                                Estancias
                                <v-icon right>
                                    mdi-arrow-down-drop-circle-outline
                                </v-icon></v-btn>
                        </template>
                        <v-list dense>
                            <v-list-item v-for="(estancia, index) in item.estancias" :key="index"
                                @click="print(item.IdAtencion, estancia.id)">
                                <v-list-item-title class="success--text">
                                    <v-icon left x-small color="success"> mdi-printer </v-icon>
                                    {{ estancia.servicio }}
                                </v-list-item-title>
                            </v-list-item>
                        </v-list>
                    </v-menu>
                </template>
            </c-simple-data-table>
        </v-card-text>
        <CModalPaciente ref="don_mdl_don" @selected="cargarPaciente($event)"></CModalPaciente>
        <BrazaleteDoc ref="don_mdl_rep_vw" @selected="cargarPaciente($event)"></BrazaleteDoc>
        <!-- <CModalReportView
      ref="don_mdl_rep_vw"
      @printed="LogPrinted()"
    ></CModalReportView> -->
    </v-card>
</template>

<script>
import CModalReportView from "../../../../../../../resources/js/components/common/CModalReportView.vue";
import BrazaleteDoc from "@moduleHosp/components/admision/BrazaleteDoc";
export default {
    components: { CModalReportView, BrazaleteDoc },
    data: () => ({
        donwload: false,
        apiResource: "hospitalizacion/admision",
        headers: [],
        filters: {
            period: "between_dates",
            tipo_periodo: "fecha_admision",
            date_start: Moment().startOf("month").format("YYYY-MM-DD"),
            time_start: null,
            date_end: Moment().format("YYYY-MM-DD"),
            time_end: null,
            month_start: Moment().format("YYYY-MM"),
            month_end: Moment().format("YYYY-MM"),
            paciente_id: null,
            tipo_servicio_id: null,
            tipo_alta_id: null,
        },
        paciente: new Form({
            IdPaciente: null,
            ApellidosNombres: null,
        }),
        tipos_periodos: [
            {
                value: "fecha_admision",
                text: "Fecha Admisión",
            },
            {
                value: "fecha_registro",
                text: "Fecha Registro",
            },
        ],
    }),
    mounted() {
        this.headers = [
            {
                text: "N° Cuenta",
                align: "center",
                sortable: false,
                value: "IdCuentaAtencion",
            },
            {
                text: "Paciente",
                align: "start",
                sortable: false,
                value: "PacienteFullName",
            },
            {
                text: "N° Historia Clínica",
                align: "center",
                sortable: false,
                value: "hc",
            },
            {
                text: "Fecha Ingreso",
                align: "center",
                sortable: false,
                value: "FechaIngreso",
            },
            {
                text: "Servicio Ingreso",
                align: "center",
                sortable: false,
                value: "ServicioIngreso",
            },
            {
                text: "Fecha Egreso",
                align: "center",
                sortable: false,
                value: "FechaEgreso",
            },
            // {
            //     text: "Alta",
            //     align: "center",
            //     sortable: false,
            //     value: "tipoAlta",
            // },
            {
                text: "Financiamiento",
                align: "center",
                sortable: false,
                value: "FuenteFinanciamiento",
            },
            {
                text: "Estado Cuenta",
                align: "center",
                sortable: false,
                value: "Estado",
            },
            {
                text: "Usuario Registra",
                align: "start",
                sortable: false,
                value: "empleado_text",
            },
            {
                text: "Fecha Registro",
                align: "center",
                sortable: false,
                value: "FechaCreacion",
            },
            {
                text: "Acciones",
                align: "center",
                sortable: false,
                value: "actions",
                width: "5",
            },
        ];
    },
    methods: {
        print(idAtencion, idEstancia = null) {
            this.$refs.don_mdl_rep_vw.openModal(
                `/${this.apiResource}/print/${idAtencion}${idEstancia ? "?idEstancia=" + idEstancia : ""
                }`
            );
            //window.open(`/${this.apiResource}/print/${idAtencion}`, "_blank");
        },
        clearPaciente() {
            this.paciente.clear();
            this.paciente.reset();
            this.filters.paciente_id = null;
        },
        cargarPaciente(value) {
            if (value.IdPaciente) {
                this.paciente.fillForce(value);
                this.filters.paciente_id = value.IdPaciente;
            }
        },
    },
};
</script>

<style></style>
