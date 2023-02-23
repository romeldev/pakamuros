<template>
  <CSimpleDataTable
    :alterApiResource="apiResource"
    :headers="headers"
    :filters="filtersComputed"
    @dblclick:row="$emit('click:row', $event)"
    ref="dataTableRef"
  >
    <template slot="actions" slot-scope="{ item }">
      <v-btn icon small @click="$emit('click:row', item)">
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
        tipo: "F",
      };
      return Object.assign( filters, this.filters);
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
        text: "IdOrden",
        value: "IdOrden",
        align: "start",
        sortable: true,
      },
      {
        text: "HC",
        value: "NroHistoriaClinica",
        align: "start",
        sortable: false,
      },
      {
        text: "Paciente",
        value: "PacienteText",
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
        value: "IdPreventa",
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
    search() {
      this.$refs.dataTableRef.getRecords();
    },
  },
};
</script>

<style>
</style>
