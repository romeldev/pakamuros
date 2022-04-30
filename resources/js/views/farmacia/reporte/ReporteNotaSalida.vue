<template>
  <v-card elevation="0">
    <v-card-title class="py-2">
      <notasalidafilters
        :form.sync="filters"
        :donwload.sync="donwload"
        :resource="apiResource"
        @clicked="$refs.rpnotasalida.getRecordsByFilter()"
      ></notasalidafilters>
    </v-card-title>
    <v-card-text class="py-1">
      <simpledatatable
        :apiResource="apiResource"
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
    simpledatatable: () => import("@common/CSimpleDataTable.vue"),
    notasalidafilters: () => import("./components/NotaSalidaFilters.vue"),
  },
  data: () => ({
    donwload: false,
    headers: [],
    apiResource: `farmacia/reportes/nota_salida`,
    filters: {
      period: "between_dates",
      date_start: Moment().startOf("month").format("YYYY-MM-DD"),
      date_end: Moment().format("YYYY-MM-DD"),
      month_start: Moment().format("YYYY-MM"),
      month_end: Moment().format("YYYY-MM"),
      almacen_id: null,
      concepto_id: null,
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
    formatMoney(val) {
      return formattermoney.format(val);
    },
  },
};
</script>

<style>
</style>
