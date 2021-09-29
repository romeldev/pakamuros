<template>
  <div class="card mb-0 pt-2 pt-md-0">
    <div
      class="card-header d-flex justify-space-between"
      style="background-color: #fff"
    >
      <h3 class="my-0">Control de bienes</h3>
      <v-btn
        depressed
        color="success"
        class="float-right text-xs mr-2"
        v-if="can(clave, 'Agregar')"
        :loading="loading"
        @click="openAlmacenForm('CREATE')"
      >
        <i class="fa fa-plus"></i> &nbsp; REGISTRAR
      </v-btn>
    </div>
    <div class="card mb-0">
      <div class="card-body">
        <simple-data-table :applyCustomer="true" :resource="resource">
          <tr slot="heading">
            <th width="30%">Almacen</th>
            <th width="30%">Centro Costo</th>
            <th width="25%">Fecha Reg.</th>
            <th width="25%">Fecha Act.</th>
            <th width="10%">Estado</th>
            <th width="10%"></th>
          </tr>

          <tr></tr>
          <tr slot-scope="{ index, row }" :key="index">
            <td>{{ row.nombre }}</td>
            <td>{{ row.centro_costo }}</td>
            <td>{{ row.fecha_reg }}</td>
            <td>{{ row.fecha_act }}</td>
            <td>
              <v-chip :color="row.estado ? 'success' : ''" x-small>
                <b>{{ row.estado ? "Activo" : "Inactivo" }}</b></v-chip
              >
            </td>
            <td></td>
          </tr>
        </simple-data-table>
      </div>
    </div>
    <!--<form-almacen
      :dialog.sync="showForm.almacen"
      :actions.sync="actionForm.almacen"
      :item="itemSelected"
    ></form-almacen>-->
  </div>
</template>

<script>
import SimpleDataTable from "../../components/SimpleDataTable.vue";
export default {
  props: {
    clave: { type: String, required: false, default: "INVGENALM" },
  },
  components: {
    SimpleDataTable,
    //FormAlmacen: () => import("./FormAlmacen.vue"),
  },
  data: () => ({
    pageSizes: [3, 6, 9],
    loading: false,
    resource: "inventario/bienes",
    entriesItems: [],
    headers: [],
    searchTipesItems: [],
    showForm: {
      almacen: false,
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
      almacen: "CREATE",
    },
    itemSelected: null,
  }),
  watch: {
    "actionForm.almacen": {
      handler: function (val, oldVal) {
        if (val === "SUCCESS") {
          //this.loadItems();
          this.actionForm.almacen = "CREATE";
        }
      },
    },
  },
  created() {
    this.$store.dispatch("checkSubModulosAccess", this.clave);
  },
  async mounted() {
    //this.initialForm();
    this.headers = [
      { text: "Almacen", value: "nombre", sortable: false },
      { text: "Centro costo", value: "centro_costo", sortable: false },
      { text: "Fecha Reg.", value: "fecha_reg", sortable: false },
      { text: "Fecha Act.", value: "fecha_act", sortable: false },
      { text: "Estado", value: "estado", sortable: false },
      { text: "", value: "actions", sortable: false },
    ];
    this.searchTipesItems = [
      { id: "inv_almacenes.nombre", value: "Almacen" },
      { id: "ui.nombre", value: "Ubicación" },
    ];
    this.search = await this.$store.dispatch("loadQueryParams", this.search);
  },
  methods: {
    openAlmacenForm(action, item = null) {
      this.showForm.almacen = true;
      this.actionForm.almacen = action;
      this.itemSelected = item;
    },
  },
};
</script>

<style>
</style>
