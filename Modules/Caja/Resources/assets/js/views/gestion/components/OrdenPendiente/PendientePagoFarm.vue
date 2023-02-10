<template>
  <CSimpleDataTable
    :alterApiResource="apiResource"
    :headers="headers"
    :filters="filtersComputed"
    @dblclick="emitir(item)"
    ref="seleccionfiltersref"
  >
    <template slot="actions" slot-scope="{ item }">
      <v-btn icon small @click="emitir(item)">
        <v-icon color="primary"> mdi-plus-circle-outline </v-icon>
      </v-btn>
    </template>
  </CSimpleDataTable>
</template>

<script>
export default {
  props: {
    filters: {
      type: Object,
      required: false,
    },
  },
  computed: {
    filtersComputed() {
      let filters = {
        service: "getOrdenesPendientesPago",
        tipo: "B",
      };
      return Object.assign(this.filters, filters);
    },
  },
  data: () => ({
    apiResource: "/caja/common",
    headers: [
      {
        text: "CODIGO",
        value: "Nro_PreVta",
        align: "start",
        sortable: true,
      },
      {
        text: "FechaCreación",
        value: "FechaCreacion",
        align: "start",
        sortable: true,
      },
      {
        text: "idOrden",
        value: "idOrden",
        align: "start",
        sortable: true,
      },
      {
        text: "HC",
        value: "hc",
        align: "start",
        sortable: false,
      },
      {
        text: "Paciente",
        value: "pacienteText",
        align: "start",
        sortable: false,
      },
      {
        text: "N°DocIdentidad",
        value: "NroDocumento",
        align: "start",
        sortable: false,
      },
      {
        text: "N°Preventa",
        value: "idPreventa",
        align: "start",
        sortable: false,
      },
      {
        text: "Observaciones",
        value: "Descripcion",
        align: "start",
        sortable: false,
      },
      {
        text: "",
        value: "actions",
        align: "start",
        sortable: false,
      },
    ],
  }),
  methods: {
    emitir(item) {
        console.log(item);
    },
  },
};
</script>

<style>
</style>
