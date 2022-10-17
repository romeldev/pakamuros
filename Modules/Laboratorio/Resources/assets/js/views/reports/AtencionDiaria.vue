<template>
  <v-card elevation="0">
    <v-card-title>
      <c-basic-filters
        :form.sync="filters"
        :resource="apiResource"
        :donwload.sync="donwload"
        :pdf="false"
        create
        @clicked="$refs.dataRef.getRecordsByFilter()"
        @crudClicked="$refs.frmRef.openForm($event)"
      >
        <template v-slot:title> ATENCIONES DIARIAS </template>
      </c-basic-filters>
    </v-card-title>
    <v-card-text class="py-1">
      <c-simple-data-table
        :apiResource="apiResource"
        :headers="headers"
        :filters="filters"
        :donwload.sync="donwload"
        height="60vh"
        ref="dataRef"
      >
        <template slot="actions" slot-scope="{ item }">
          <v-menu bottom offset-y>
            <template v-slot:activator="{ on, attrs }">
              <v-btn
                class="ma-0"
                v-bind="attrs"
                v-on="on"
                color="primary"
                x-small
              >
                ACCIONES
                <v-icon right>
                  mdi-arrow-down-drop-circle-outline
                </v-icon></v-btn
              >
            </template>
            <v-list dense>
              <v-list-item @click="print(item)">
                <v-list-item-title class="success--text">
                  <v-icon left x-small color="success"> mdi-printer </v-icon>
                  GENERAR ORDEN
                </v-list-item-title>
              </v-list-item>
            </v-list>
          </v-menu>
        </template>
      </c-simple-data-table>
    </v-card-text>
  </v-card>
</template>

<script>
export default {
  components: {},
  data: () => ({
    donwload: false,
    apiResource: "laboratorio/reports/atenciones",
    headers: [],
    filters: {
      period: "between_dates",
      date_start: Moment().startOf("month").format("YYYY-MM-DD"),
      time_start: null,
      date_end: Moment().format("YYYY-MM-DD"),
      time_end: null,
      month_start: Moment().format("YYYY-MM"),
      month_end: Moment().format("YYYY-MM"),
    },
  }),
  mounted() {
    this.headers = [
      {
        text: "N° Cuenta",
        align: "start",
        sortable: false,
        value: "id_atencion",
      },
      {
        text: "Tip.Ref.",
        align: "start",
        sortable: false,
        value: "TipoReferencia",
      },
      {
        text: "Estado.Impre.",
        align: "start",
        sortable: false,
        value: "EstadoImpresion",
      },
      {
        text: "NroDoc.",
        align: "start",
        sortable: false,
        value: "NroDocumento",
      },
      {
        text: "H.C.",
        align: "start",
        sortable: false,
        value: "NroHistoriaClinica",
      },
      {
        text: "ApellidosNombres",
        align: "start",
        sortable: false,
        value: "ApellidosNombres",
      },
      {
        text: "Sexo",
        align: "start",
        sortable: false,
        value: "Sexo",
      },
      {
        text: "Edad",
        align: "start",
        sortable: false,
        value: "Edad",
      },
      {
        text: "F.C.Orden",
        align: "start",
        sortable: false,
        value: "OlFechaCreacion",
      },
      {
        text: "F.C.Examen",
        align: "start",
        sortable: false,
        value: "ExFechaCreacion",
      },
      {
        text: "TipoSeguro",
        align: "start",
        sortable: false,
        value: "TipoSeguro",
      },
      {
        text: "Procedencia",
        align: "start",
        sortable: false,
        value: "DescripcionProcedencia",
      },
      {
        text: "TIP.SERVICIO",
        align: "start",
        sortable: false,
        value: "TIPO_SERVICIO",
      },
      {
        text: "Servicio",
        align: "start",
        sortable: false,
        value: "DescripcionServicio",
      },
      {
        text: "Medico",
        align: "start",
        sortable: false,
        value: "DescripcionMedicoTratante",
      },
      {
        text: "Examen",
        align: "start",
        sortable: false,
        value: "examen",
      },
      {
        text: "Area",
        align: "start",
        sortable: false,
        value: "area_lab",
      },
    ];
  },
  methods: {
    print(orden) {
      window.open(`/${this.apiResource}/print/${orden.id}`, "_blank");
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
