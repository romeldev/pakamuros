<template>
  <v-card>
    <v-tabs v-model="tab" center-active fixed-tabs>
      <v-tab>Gestión de caja</v-tab>
      <v-tab>Servicios</v-tab>
    </v-tabs>
    <v-tabs-items v-model="tab">
      <v-tab-item>
        <v-card>
          <CajaGestion />
        </v-card>
      </v-tab-item>
      <v-tab-item>DEMO 2</v-tab-item>
    </v-tabs-items>
  </v-card>
</template>

<script>
import CajaGestion from "./Gestion.vue";
export default {
  components: {
    CajaGestion,
  },
  data: () => ({
    tab: null,
  }),
};
</script>

<style>
</style>
