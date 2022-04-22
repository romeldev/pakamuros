<template>
  <v-card elevation="0">
    <v-card-title class="py-2">
      <actionsbuttons @clicked="callAction"></actionsbuttons>
    </v-card-title>
    <v-card-title>
      <donacionfilters
        :form.sync="filters"
        :donwload.sync="donwload"
        :resource="url"
        @clicked="$refs.donacionref.getRecordsByFilter()"
      ></donacionfilters>
    </v-card-title>
    <v-card-text class="py-1">
      <simpledatatable
        :resource="url"
        :headers="headers"
        :filters="filters"
        :donwload.sync="donwload"
        ref="donacionref"
      ></simpledatatable>
    </v-card-text>
  </v-card>
</template>

<script>
export default {
  name: "bancosangre",
  components: {
    simpledatatable: () => import("@common/SimpleDataTable.vue"),
    actionsbuttons: () => import("@common/ActionsButtons.vue"),
    donacionfilters: () => import("./components/DonacionFilters.vue"),
  },
  data: () => ({
    donwload: false,
    url: "bancosangre/donacion",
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
      callAction(action){
          console.log(action)
      }
  }
};
</script>
