<template>
  <v-dialog v-model="showModal" persistent width="65rem">
    <v-card>
      <v-tabs v-model="tab" center-active fixed-tabs>
        <v-tab>Gestión de caja</v-tab>
        <v-tab>Servicios</v-tab>
      </v-tabs>
      <v-tabs-items v-model="tab">
        <v-tab-item>
          <v-card>
            <PendientePagoFarm :filters="filters" />
          </v-card>
        </v-tab-item>
        <v-tab-item>DEMO 2</v-tab-item>
      </v-tabs-items>
    </v-card>
  </v-dialog>
</template>
<script>
import PendientePagoFarm from "./PendientePagoFarm.vue";
export default {
  components: {
    PendientePagoFarm,
  },
  data: () => ({
    tab: null,
    showModal: false,
    filters: new Form({
      idCaja: "",
      period: "between_dates",
      date_start: Moment().startOf("month").format("YYYY-MM-DD"),
      date_end: Moment().format("YYYY-MM-DD"),
    }),
  }),
  methods: {
    open(data) {
      this.showModal = true;
    },
    close() {
      this.showModal = false;
    },
  },
};
</script>

<style>
</style>
