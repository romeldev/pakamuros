<template>
  <div>
    <v-tabs fixed-tabs background-color="indigo" dark v-model="tab">
      <v-tab>RED PRESCRIPCIÓN</v-tab>
      <v-tab>TANQUES</v-tab>
    </v-tabs>
    <v-tabs-items v-model="tab">
      <v-tab-item>
        <modulo-produccion-red />
      </v-tab-item>
      <v-tab-item>
        <modulo-produccion />
      </v-tab-item>
    </v-tabs-items>
  </div>
</template>

<script>
import ModuloProduccion from "./Produccion";
import ModuloProduccionRed from "./Prescripcion";
export default {
  components: {
    ModuloProduccion,
    ModuloProduccionRed,
  },
  data: () => ({
    tab: null,
  }),
};
</script>

<style></style>
