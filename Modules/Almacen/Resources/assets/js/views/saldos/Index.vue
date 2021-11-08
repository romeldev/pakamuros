<template>
  <div>
    <v-tabs fixed-tabs background-color="indigo" dark v-model="tab">
      <v-tab>DESDE ALMACEN PRINCIPAL</v-tab>
      <v-tab>DEVOLUCIÓN</v-tab>
      <v-tab>PRESTAMO</v-tab>
    </v-tabs>
    <v-tabs-items v-model="tab">
      <v-tab-item>
          <ingresos-almacen></ingresos-almacen>
      </v-tab-item>
    </v-tabs-items>
  </div>
</template>

<script>
import IngresosAlmacen from './IngresosAlmacen.vue';
export default {
  props: {
    clave: { type: String, required: false, default: "INVGENALM" },
  },
  components: {
    IngresosAlmacen,
  },
  data: () => ({
    tab: 0,
  }),
  watch: {
  },
  created() {
    //this.$store.dispatch("checkSubModulosAccess", this.clave);
  },
  async mounted() {
    //this.search = await this.$store.dispatch("loadQueryParams", this.search);
  },
  methods: {

  },
};
</script>

<style>
</style>
