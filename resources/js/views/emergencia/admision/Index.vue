<template>
  <v-card elevation="0">
    <v-card-title>
      <c-basic-filters
        :form.sync="filters"
        :resource="apiResource"
        @clicked="$refs.seleccionfiltersref.getRecordsByFilter()"
        @crudClicked="$refs.seleccionformref.openForm($event)"
      >
        <template v-slot:title> ADMISION EMERGENCIA</template>
        <template slot="filters">
          <div class="col-md-4 col-lg-3">
            <v-text-field
              v-model="filters.almacen_id"
              label="Paciente"
              hide-details
              dense
              outlined
              clearable
              readonly
              append-icon="mdi-account-search-outline"
              clear-icon="mdi-close-circle"
              @click:append="$refs.don_mdl_don.openModal()"
              @click:clear="limpiarPostulante"
              v-on:keyup.enter="$refs.don_mdl_don.openModal()"
            ></v-text-field>
          </div>
        </template>
      </c-basic-filters>
    </v-card-title>
    <v-card-text class="py-1">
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
          <div>{{ item.Paciente.NroHistoriaClinica }}</div>
        </template>
        <template slot="fechanacimiento" slot-scope="{ item }">
          <div>{{ item.Paciente.FechaNacimiento }}</div>
        </template>
        <template slot="ServicioIngreso" slot-scope="{ item }">
          <div>{{ item.ServicioIngreso.Nombre }}</div>
        </template>
        <template slot="Estado" slot-scope="{ item }">
          <v-chip
            label
            small
            outlined
            :color="item.IdEstado == 1 ? 'success' : ''"
            >{{ item.Estado }}</v-chip
          >
        </template>
        <template slot="actions" slot-scope="{ item }">
          <v-btn icon @click="print(item.IdAtencion)">
            <v-icon>mdi-printer</v-icon></v-btn
          >
        </template>
      </c-simple-data-table>
    </v-card-text>
    <c-modal-paciente
      ref="don_mdl_don"
      @selected="cargarDonante($event)"
    ></c-modal-paciente>
  </v-card>
</template>

<script>
export default {
  data: () => ({
    donwload: false,
    apiResource: "emergencia/admision",
    headers: [],
    filters: {
      period: "between_dates",
      date_start: Moment().format("YYYY-MM-DD"),
      date_end: Moment().format("YYYY-MM-DD"),
      month_start: Moment().format("YYYY-MM"),
      month_end: Moment().format("YYYY-MM"),
      almacen_id: null,
    },
  }),
  mounted() {
    this.headers = [
      {
        text: "N° Cuenta",
        align: "start",
        sortable: false,
        value: "IdAtencion",
      },
      {
        text: "Paciente",
        align: "start",
        sortable: false,
        value: "PacienteFullName",
      },
      {
        text: "H.C.",
        align: "start",
        sortable: false,
        value: "hc",
      },
      {
        text: "F. Nacimiento",
        align: "start",
        sortable: false,
        value: "fechanacimiento",
      },
      {
        text: "F. Ingreso",
        align: "start",
        sortable: false,
        value: "FechaIngreso",
      },
      {
        text: "F. Egreso",
        align: "start",
        sortable: false,
        value: "FechaEgreso",
      },
      {
        text: "S. Ingreso",
        align: "start",
        sortable: false,
        value: "ServicioIngreso",
      },
      {
        text: "Plan",
        align: "start",
        sortable: false,
        value: "FuenteFinanciamiento",
      },
      {
        text: "Estado",
        align: "start",
        sortable: false,
        value: "Estado",
      },
      {
        text: "",
        align: "start",
        sortable: false,
        value: "actions",
        width: "5",
      },
    ];
  },
  methods: {
    print(idAtencion) {
      window.open(`/emergencia/print/${idAtencion}`, "_blank");
    },
  },
};
</script>

<style>
</style>
