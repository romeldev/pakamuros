<template>
  <v-card elevation="0">
    <v-card-title>
      <seleccionfilters
        :form.sync="filters"
        :donwload.sync="donwload"
        :resource="apiResource"
        @clicked="$refs.seleccionfiltersref.getRecordsByFilter()"
        @crudClicked="$refs.seleccionformref.openForm($event)"
      >
        <template v-slot:title> DONACIONES </template>
      </seleccionfilters>
    </v-card-title>
    <v-card-text class="py-1">
      <c-simple-data-table
        :apiResource="apiResource"
        :headers="headers"
        :filters="filters"
        :donwload.sync="donwload"
        ref="seleccionfiltersref"
      ></c-simple-data-table>
    </v-card-text>
    <seleccionform
      ref="seleccionformref"
      :apiResource="apiResource"
    ></seleccionform>
  </v-card>
</template>

<script>
export default {
  name: "bancosangre",
  components: {
    seleccionform: () => import("./components/SeleccionForm.vue"),
    seleccionfilters: () => import("./components/SeleccionFilters.vue"),
  },
  data: () => ({
    donwload: false,
    apiResource: "bancosangre/donacion/seleccion",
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
        text: "Nota Salida",
        align: "start",
        sortable: false,
        value: "MovNumero",
      },
      {
        text: "Tipo",
        align: "start",
        sortable: false,
        value: "MovTipo",
      },
      {
        text: "Doc.Tipo",
        align: "start",
        sortable: false,
        value: "Abreviatura",
      },
      {
        text: "Doc.Numero",
        align: "start",
        sortable: false,
        value: "DocumentoNumero",
      },
      {
        text: "Fecha",
        align: "start",
        sortable: false,
        value: "fechaCreacion",
      },
      {
        text: "Estado",
        align: "start",
        sortable: false,
        value: "Estado",
      },
      {
        text: "Concepto",
        align: "start",
        sortable: false,
        value: "Concepto",
      },
      {
        text: "Total",
        align: "start",
        sortable: false,
        value: "Total",
      },
    ];
  },
  methods: {
    callAction(action) {
      console.log(action);
    },
    openCreate() {},
  },
};
</script>
