<template>
  <v-card elevation="0" outlined>
    <v-card-title>
      <c-basic-filters
        :form.sync="filters"
        :resource="apiResource"
        :donwload.sync="donwload"
        :pdf="false"
        @clicked="$refs.seleccionfiltersref.getRecordsByFilter()"
        @crudClicked="$refs.seleccionformref.openForm($event)"
      >
        <template v-slot:title> INGRESOS </template>
        <template slot="filters" slot-scope="{ meta }">
          <v-col cols="12" sm="4" md="3">
            <v-autocomplete
              label="Admisionista"
              v-model="filters.admisionista_id"
              :items="meta.admisionistas"
              hide-details
              dense
              outlined
              clearable
            ></v-autocomplete>
          </v-col>
          <v-col cols="6" sm="4" md="3">
            <v-autocomplete
              label="Tipo Financiamiento"
              v-model="filters.fuente_finan_id"
              :items="meta.fuentes_finan"
              hide-details
              dense
              outlined
              clearable
            ></v-autocomplete>
          </v-col>
          <v-col cols="6" sm="4" md="3">
            <v-autocomplete
              label="Tipo Servicio"
              v-model="filters.tipo_servicio_id"
              :items="meta.tipos_servicio"
              hide-details
              dense
              outlined
              clearable
            ></v-autocomplete>
          </v-col>

          <v-col cols="12" sm="4" md="3">
            <v-text-field
              label="Paciente"
              v-model="paciente.ApellidosNombres"
              hide-details
              dense
              outlined
              clearable
              readonly
              append-icon="mdi-account-search-outline"
              clear-icon="mdi-close-circle"
              @click:append="$refs.don_mdl_don.openModal()"
              @click:clear="clearPaciente"
              v-on:keyup.enter="$refs.don_mdl_don.openModal()"
            ></v-text-field>
          </v-col>
          <v-col cols="6" sm="4" md="3">
            <v-autocomplete
              label="Tipo Alta"
              v-model="filters.tipo_alta_id"
              :items="meta.tipos_alta"
              hide-details
              dense
              outlined
              clearable
            ></v-autocomplete>
          </v-col>
        </template>
        <template v-slot:datefilters>
          <v-col cols="6" sm="4" md="3">
            <v-select
              hide-details
              dense clearable
              outlined
              :items="tipos_periodos"
              v-model="filters.tipo_periodo"
              label="Buscar en Periodo por"
            ></v-select>
          </v-col>
          <v-col cols="6" sm="4" md="3">
            <v-text-field
              hide-details
              dense clearable
              outlined
              type="date"
              v-model="filters.date_start"
              label="Fecha Inicio"
            ></v-text-field>
          </v-col>
          <v-col cols="6" sm="4" md="3">
            <v-text-field
              hide-details
              dense
              outlined
              type="time"
              v-model="filters.time_start"
              clearable
              label="Hora inicio"
            ></v-text-field>
          </v-col>
          <v-col cols="5" sm="4" md="3">
            <v-text-field
              hide-details
              dense clearable
              outlined
              type="date"
              v-model="filters.date_end"
              label="Fecha Fin"
            ></v-text-field>
          </v-col>
          <v-col cols="5" sm="4" md="3">
            <v-text-field
              hide-details
              dense
              outlined
              type="time"
              clearable
              v-model="filters.time_end"
              label="Hora fin"
            ></v-text-field>
          </v-col>
          <!-- <v-col cols="2" sm="4" md="3">
                <v-btn color="primary" fab small @click.prevent="$emit('clicked')" :loading="loading_submit">
                    <v-icon> mdi-magnify </v-icon>
                </v-btn>
            </v-col> -->
        </template>
      </c-basic-filters>
    </v-card-title>
    <v-card-text>
      <c-simple-data-table
        :apiResource="apiResource"
        :headers="headers"
        :filters="filters"
        :donwload.sync="donwload"
        ref="seleccionfiltersref"
      >
        <template slot="PacienteFullName" slot-scope="{ item }">
          <div>{{ item.PacienteFullName }}</div>
        </template>
        <template slot="hc" slot-scope="{ item }">
          <div>{{ item.hc }}</div>
        </template>
        <template slot="ServicioIngreso" slot-scope="{ item }">
          <div>{{ item.ServicioIngresoText }}</div>
          <v-chip label small :color="item.TipoServicioColor"
            >{{ item.TipoServicioText }}
          </v-chip>
        </template>
        <template slot="FuenteFinanciamiento" slot-scope="{ item }">
          <v-chip
            v-if="!isNull(item.DescripcionSis)"
            outlined
            label
            small
            color="primary"
            >{{ item.DescripcionSis }}
          </v-chip>
          <div v-else>{{ item.FuenteFinanciamiento }}</div>
        </template>
        <template slot="FechaEgreso" slot-scope="{ item }">
          <div>
            {{
              item.FechaEgreso ? `${item.FechaEgreso} ${item.HoraEgreso} ` : ""
            }}
          </div>
        </template>
        <template slot="Estado" slot-scope="{ item }">
          <v-chip label small outlined :color="item.EstadoColor"
            >{{ item.Estado }}
          </v-chip>
        </template>
      </c-simple-data-table>
    </v-card-text>
    <c-modal-paciente
      ref="don_mdl_don"
      @selected="cargarPaciente($event)"
    ></c-modal-paciente>
    <c-modal-report-view
      ref="don_mdl_rep_vw"
      @printed="LogPrinted()"
    ></c-modal-report-view>
  </v-card>
</template>

<script>
import CModalReportView from "../../../../../../../resources/js/components/common/CModalReportView.vue";
export default {
  components: { CModalReportView },
  data: () => ({
    donwload: false,
    apiResource: "hospitalizacion/reporte/ingresos",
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
      fuente_finan_id: null,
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
        value: "IdAtencion",
      },
      {
        text: "Paciente",
        align: "center",
        sortable: false,
        value: "PacienteFullName",
      },
      {
        text: "N° H. Clínica",
        align: "center",
        sortable: false,
        value: "hc",
      },
      {
        text: "Lugar Origen",
        align: "center",
        sortable: false,
        value: "origenText",
      },
      {
        text: "Fecha Ingreso",
        align: "center",
        sortable: false,
        value: "FechaIngreso",
      },
      {
        text: "Consultorio Ingreso",
        align: "center",
        sortable: false,
        value: "ServicioIngreso",
      },
      {
        text: "P. de la Salud Ingreso",
        align: "center",
        sortable: false,
        value: "MedicoIngresoText",
      },
      {
        text: "Fecha Egreso",
        align: "center",
        sortable: false,
        value: "FechaEgreso",
      },
      {
        text: "Alta",
        align: "center",
        sortable: false,
        value: "tipoAlta",
      },
      {
        text: "Plan",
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
        text: "Admisionista",
        align: "center",
        sortable: false,
        value: "empleado_text",
      },
    //   {
    //     text: "Reg.",
    //     align: "center",
    //     sortable: false,
    //     value: "FechaCreacion",
    //   },
    ];
  },
  methods: {
    print(idAtencion, idEstancia = null) {
      this.$refs.don_mdl_rep_vw.openModal(
        `/${this.apiResource}/print/${idAtencion}${
          idEstancia ? "?idEstancia=" + idEstancia : ""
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

<style>
</style>
