<template>
  <v-card elevation="0">
    <v-card-title class="py-2">
      <notasalidafilters
        :form.sync="filters"
        :donwload.sync="donwload"
        :resource="url"
        @clicked="search"
      ></notasalidafilters>
    </v-card-title>
    <v-card-text class="py-1">
      <simpledatatable
        :resource="url"
        :headers="headers"
        :donwload.sync="donwload"
        :filters.sync="filters"
        ref="rpnotasalida"
      >
        <template slot="Total" slot-scope="{ item }">
          <div>{{ formatMoney(item.Total) }}</div>
        </template>
      </simpledatatable>
    </v-card-text>
  </v-card>
</template>

<script>
export default {
  components: {
    simpledatatable: () => import("@common/SimpleDataTable.vue"),
    notasalidafilters: () => import("./components/NotaSalidaFilters.vue"),
  },
  data: () => ({
    donwload: false,
    headers: [],
    url: "farmacia/reportes/nota_salida",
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
    search() {
      this.$refs.rpnotasalida.getRecordsByFilter();
    },
    formatMoney(val) {
      return formattermoney.format(val);
    },
  },
};
</script>

<style>
</style>
