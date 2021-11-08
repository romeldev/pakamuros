<template>
  <div>
    <v-tabs fixed-tabs background-color="indigo" dark v-model="tab">
      <v-tab>INGRESOS</v-tab>
      <v-tab>SALIDAS</v-tab>
    </v-tabs>
    <v-tabs-items v-model="tab">
      <v-tab-item>
        <movimientos-ingreso></movimientos-ingreso>
      </v-tab-item>
    </v-tabs-items>
  </div>
</template>

<script>
import MovimientosIngreso from "./ingresos/movimientosIngreso.vue";
export default {
  props: {
    clave: { type: String, required: false, default: "OXPRESC" },
  },
  components: {
    MovimientosIngreso,
  },
  data: () => ({
    tab: 0,
    pageSizes: [3, 6, 9],
    loading: false,
    resource: "almacen/inventario/ingresos",
    entriesItems: [],
    headers: [],
    searchTipesItems: [],
    showForm: {
      bien: false,
    },
    search: {
      tipo: "",
      param: "",
      estadoBusSelec: "0",
      page: 1,
      totalPages: 0,
      pageSize: 9,
    },
    actionForm: {
      bien: "CREATE",
    },
    itemSelected: null,
  }),
  watch: {
    "actionForm.bien": {
      handler: function (val, oldVal) {
        if (val === "SUCCESS") {
          //this.loadItems();
          this.$refs.childIngresosSimpleDataTable.getRecords();
          this.actionForm.bien = "CREATE";
        }
      },
    },
  },
  created() {
    this.$store.dispatch("checkSubModulosAccess", this.clave);
  },
  async mounted() {
    //this.search = await this.$store.dispatch("loadQueryParams", this.search);
  },
  methods: {
    openBienForm(action, item = null) {
      this.showForm.bien = true;
      this.actionForm.bien = action;
      this.itemSelected = item;
    },
  },
};
</script>

<style>
</style>
