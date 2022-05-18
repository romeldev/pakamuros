<template>
  <v-card elevation="0">
    <v-card-title>
      <c-basic-filters
        :form.sync="filters"
        :donwload.sync="donwload"
        :resource="apiResource"
        create
        @clicked="$refs.seleccionfiltersref.getRecordsByFilter()"
        @crudClicked="$refs.seleccionformref.openForm($event)"
      >
        <template v-slot:title> REPORTE PRODUCCION DIARIA </template>
        <template slot="filters" slot-scope="{ meta }">
          <div class="col-md-3 col-lg-2">
            <v-select
              v-model="filters.area_id"
              :items="meta.areas"
              type="date"
              label="Area"
              outlined
              clearable
              dense
              hide-details
            ></v-select>
          </div>
        </template>
        <template v-slot:datefilters>
          <div class="col-md-3 col-lg-2">
            <v-text-field
              v-model="filters.date_start"
              type="date"
              label="F. Inicio"
              outlined
              dense
              hide-details
            ></v-text-field>
          </div>
          <div class="col-md-2 col-lg-2">
            <v-text-field
              v-model="filters.time_start"
              type="time"
              label="H. Inicio"
              outlined
              dense
              hide-details
            ></v-text-field>
          </div>
          <div class="col-md-3 col-lg-2">
            <v-text-field
              v-model="filters.date_end"
              type="date"
              label="F. FIN"
              outlined
              dense
              hide-details
            ></v-text-field>
          </div>
          <div class="col-md-2 col-lg-2">
            <v-text-field
              v-model="filters.time_end"
              type="time"
              label="H. FIN"
              outlined
              dense
              hide-details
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
        <template slot="total" slot-scope="{ item }">
          <div>
            {{
              Number(item.Ingresado) +
              Number(item.Completado) +
              Number(item.Procesando)
            }}
          </div>
        </template>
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
    apiResource: "laboratorio/reports/produccion/diaria",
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
        text: "Examen",
        align: "start",
        sortable: false,
        value: "Descripcion",
      },
      {
        text: "N° Pendientes",
        align: "start",
        sortable: false,
        value: "Ingresado",
      },
      {
        text: "N° Procesando",
        align: "start",
        sortable: false,
        value: "Procesando",
      },
      {
        text: "N° Completados",
        align: "start",
        sortable: false,
        value: "Completado",
      },
      {
        text: "Total",
        align: "start",
        sortable: false,
        value: "total",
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
