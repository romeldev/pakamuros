<template>
  <v-card elevation="0">
    <v-card-title class="py-2">
      <v-btn small color="primary" class="mr-2" @click="openFormOrden()"
        ><v-icon left> mdi-file-outline </v-icon>AGREGAR</v-btn
      >
      <v-btn small color="primary" class="mr-2" @click="openFormOrden('edit')"
        ><v-icon left> mdi-lead-pencil </v-icon>MODIFICAR</v-btn
      >
      <v-btn small color="primary" class="mr-2" @click="openFormOrden('search')"
        ><v-icon left> mdi-magnify </v-icon>CONSULTAR</v-btn
      >
    </v-card-title>
    <v-card-text class="py-1">
        <simpledatatable :resource="url" :headers="headers" :filters="filters"></simpledatatable>
    </v-card-text>
  </v-card>
</template>

<script>
export default {
  name: "bancosangre",
  components: {
   simpledatatable: () => import("@common/SimpleDataTable.vue"),
  },
  data: () => ({
      headers : [],
      filters : new Object,
      url: "bancosangre"
  }),
};
</script>
