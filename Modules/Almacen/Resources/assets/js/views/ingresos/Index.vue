<template>
  <div>
    <v-tabs fixed-tabs background-color="indigo" dark v-model="tab">
      <v-tab>INGRESOS</v-tab>
      <v-tab>PRODUCTOS INGRESADOS</v-tab>
      <v-tab>DETALLE INGRESO</v-tab>
    </v-tabs>
    <v-tabs-items v-model="tab">
      <v-tab-item>
        <ingresos-inventario :clave="clave"></ingresos-inventario>
      </v-tab-item>
      <v-tab-item>
        <producto-ingresado :clave="clave"></producto-ingresado>
      </v-tab-item>
      <v-tab-item>
        <producto-ingresado-detalle :clave="clave"></producto-ingresado-detalle>
      </v-tab-item>
    </v-tabs-items>
  </div>
</template>

<script>
import IngresosInventario from "./IngresoInventario.vue";
import ProductoIngresado from "./ProductoIngresado.vue";
import ProductoIngresadoDetalle from "./ProductoIngresadoDetalle.vue";
export default {
  props: {
    clave: { type: String, required: false, default: "INVGENALM" },
  },
  components: {
    IngresosInventario,
    ProductoIngresado,
    ProductoIngresadoDetalle
  },
  data: () => ({
    tab: 0,
  }),
  watch: {},
  created() {
    //this.$store.dispatch("checkSubModulosAccess", this.clave);

  },
  async mounted() {
    //this.search = await this.$store.dispatch("loadQueryParams", this.search);
  },
  methods: {},
};
</script>

<style>
</style>
