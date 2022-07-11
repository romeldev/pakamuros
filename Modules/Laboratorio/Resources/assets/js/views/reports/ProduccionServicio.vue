<template>
  <v-card elevation="0">
    <v-card-title>
      <c-basic-filters
        :form.sync="filters"
        :donwload.sync="donwload"
        :resource="apiResource"
        :pdf='false'
        @clicked="$refs.seleccionfiltersref.getRecordsByFilter()"
        @crudClicked="$refs.seleccionformref.openForm($event)"
      >
        <template v-slot:title> REPORTE PRODUCCION POR SERVICIO </template>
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
      </c-simple-data-table>
    </v-card-text>
  </v-card>
</template>

<script>
export default {
  name: "labRepProdDia",
  components: {},
  data: () => ({
    donwload: false,
    apiResource: "laboratorio/reports/produccion/servicio",
    headers: [],
    filters: {
      period: "between_dates",
      area_id: null,
      date_start: Moment().format("YYYY-MM-DD"),
      time_start: "07:00",
      date_end: Moment().format("YYYY-MM-DD"),
      time_end: "19:00",
      month_start: Moment().format("YYYY-MM"),
      month_end: Moment().format("YYYY-MM"),
      almacen_id: null,
    },
  }),
  mounted() {
    this.headers = [
      {
        text: "Tip. Servicio",
        align: "start",
        sortable: false,
        value: "tipo_servicio",
      },
      {
        text: "Servicio",
        align: "start",
        sortable: false,
        value: "servicio",
      },
      {
        text: "Examen",
        align: "start",
        sortable: false,
        value: "examen",
      },
      {
        text: "Cantidad",
        align: "start",
        sortable: false,
        value: "cant",
      },
    ];
  },
  methods: {
    callAction(action) {
      console.log(action);
    },
  },
};
</script>
