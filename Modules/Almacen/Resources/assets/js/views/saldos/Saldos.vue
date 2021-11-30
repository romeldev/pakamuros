<template>
  <div class="card mb-0 pt-2 pt-md-0">
    <div
      class="card-header d-flex justify-space-between"
      style="background-color: #fff"
    >
      <h3 class="my-0">SALDOS DISPONIBLES</h3>
    </div>
    <div class="card mb-0">
      <div class="card-body">
        <simple-data-table
          :applyCustomer="true"
          :resource="resource"
          :filtersAvailable="Array('inventario', 'nombre_item')"
          ref="childIngresosSimpleDataTable"
        >
          <tr slot="heading">
            <th class="py-1" width="5%">N° Inv.</th>
            <th class="py-1" width="10%">Almancen</th>
            <th class="py-1" width="10%">Centro Costo</th>
            <th class="py-1" width="35%">Nombre Producto</th>
            <th class="py-1" width="10%">Unidad Medida</th>
            <th class="py-1" width="10%">Cantidad</th>
            <th class="py-1" width="10%">Precio</th>
            <th class="py-1" width="10%">Total</th>
          </tr>

          <tr></tr>
          <tr slot-scope="{ index, row }" :key="index">
            <td>{{ row.inventario.numero_inventario }}</td>
            <td>{{ row.inventario.almacen.nombre }}</td>
            <td>{{ row.inventario.almacen.centro_costo.nombre }}</td>
            <td>{{ row.bien.NOMBRE_ITEM }}</td>
            <td>{{ row.bien.unidad_medida.NOMBRE }}</td>
            <td>{{ row.cantidad }}</td>
            <td>S/.{{ row.precio }}</td>
            <td>S/.{{ row.total }}</td>
          </tr>
        </simple-data-table>
      </div>
    </div>
    <form-bien
      :dialog.sync="showForm.bien"
      :actions.sync="actionForm.bien"
      :item="itemSelected"
    ></form-bien>
  </div>
</template>

<script>
import SimpleDataTable from "../../components/SimpleDataTable.vue";
import FormBien from "./FormBien.vue";
export default {
  props: {
    clave: { type: String, required: false, default: "OXPRESC" },
  },
  components: {
    SimpleDataTable,
    FormBien,
  },
  data: () => ({
    tab: 0,
    pageSizes: [3, 6, 9],
    loading: false,
    resource: "almacen/saldos",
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
  },
};
</script>

<style>
</style>
