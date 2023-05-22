<template>
  <div class="card mb-0 pt-2 pt-md-0">
    <div
      class="card-header d-flex justify-space-between"
      style="background-color: #fff"
    >
      <h3 class="my-0">SOLICITUDES DE SOPORTE</h3>
      <v-btn
        depressed
        color="success"
        class="float-right text-xs mr-2"
        v-if="can(clave, 'Agregar')"
        :loading="loading"
        @click="openForm('CREATE')"
      >
        <i class="fa fa-plus"></i> &nbsp; REGISTRAR
      </v-btn>
    </div>
    <div class="card mb-0">
      <div class="card-body">
        <simple-data-table
          :applyCustomer="true"
          :resource="resource"
          :headersTable="headers"
          :filtersAvailable="Array('tipos_justificaciones', 'motivos')"
          ref="childIngresosSimpleDataTable"
        >
          <template slot="inventario" slot-scope="{ item }">
            <div>{{ item.inventario.numero_inventario }}</div>
          </template>
          <template slot="almacen" slot-scope="{ item }">
            <div>{{ item.inventario.almacen.nombre }}</div>
          </template>
          <template slot="centro_costo" slot-scope="{ item }">
            <div>{{ item.inventario.almacen.centro_costo.nombre }}</div>
          </template>
          <template slot="bien" slot-scope="{ item }">
            <div>{{ item.bien.NOMBRE_ITEM }}</div>
          </template>
          <template slot="unidad_medida" slot-scope="{ item }">
            <div>{{ item.bien.unidad_medida.NOMBRE }}</div>
          </template>
          <template slot="precio" slot-scope="{ item }">
            <div>S/.{{ item.precio }}</div>
          </template>
          <template slot="total" slot-scope="{ item }">
            <div>S/.{{ item.total }}</div>
          </template>
        </simple-data-table>
      </div>
    </div>
  <form-sol
      :dialog.sync="showForm.sol"
      :actions.sync="actionForm.sol"
      :item="itemSelected"
    ></form-sol>
  </div>
</template>

<script>
import SimpleDataTable from "../../components/SimpleDataTableBeta.vue";
import FormSol from "./FormSol.vue";
export default {
  props: { clave: { type: String, required: true } },
  components: {
    SimpleDataTable,
    FormSol,
  },
  data: () => ({
    tab: 0,
    pageSizes: [3, 6, 9],
    loading: false,
    resource: "soporte/solicitud",
    entriesItems: [],
    headers: [],
    searchTipesItems: [],
    showForm: {
      sol: false,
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
      sol: "CREATE",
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
    this.headers = [
      { text: `N° Inv.`, value: "inventario", sortable: false },
      { text: `Almancen`, value: "almacen", sortable: false },
      { text: "Centro Costo", value: "centro_costo", sortable: false },
      { text: "Nombre Producto", value: "bien", sortable: false },
      { text: "Unidad med.", value: "unidad_medida", sortable: false },
      { text: "Cantidad", value: "cantidad", sortable: false },
      { text: "Precio", value: "precio", sortable: false },
      { text: "Total", value: "total", sortable: false, width: "7rem" },
    ];
  },
  async mounted() {

  },
  methods: {
      openForm(action, item = null) {
      this.showForm.sol = true;
      this.actionForm.sol = action;
      this.itemSelected = item;
    },
  },
};
</script>

<style>
</style>
