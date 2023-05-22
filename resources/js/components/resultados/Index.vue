<template>
  <div>
    <v-tabs fixed-tabs background-color="indigo" dark v-model="tab">
      <v-tab>Laboratorio</v-tab>
    </v-tabs>
    <v-tabs-items v-model="tab">
      <v-tab-item>
        <modulo-laboratorio />
      </v-tab-item>
    </v-tabs-items>
  </div>
</template>

<script>
import ModuloLaboratorio from "./laboratorio/Index";
export default {
  components: {
    ModuloLaboratorio,
  },
  data: () => ({
    tab: null,
  }),
};
</script>

<style></style>
