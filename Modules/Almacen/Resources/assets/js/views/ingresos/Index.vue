<template>
  <div class="card mb-0 pt-2 pt-md-0">
    <div
      class="card-header d-flex justify-space-between"
      style="background-color: #fff"
    >
      <h3 class="my-0">INGRESOS A ALMACEN</h3>
      <v-btn
        depressed
        color="success"
        class="float-right text-xs mr-2"
        v-if="can(clave, 'Agregar')"
        :loading="loading"
        @click="openBienForm('CREATE')"
      >
        <i class="fa fa-plus"></i> &nbsp; REGISTRAR
      </v-btn>
    </div>
    <div class="card mb-0">
      <div class="card-body">
        <simple-data-table :applyCustomer="true" :resource="resource">
          <tr slot="heading">
            <th width="65%" class="py-1">Nombre Producto</th>
            <th class="py-1" width="10%">Cantidad</th>
            <th class="py-1" width="10%">Precio</th>
            <th class="py-1" width="10%">Total</th>
            <th class="py-1" width="5%">Acciones</th>
          </tr>

          <tr></tr>
          <tr slot-scope="{ index, row }" :key="index">
            <td>{{ row.bien.NOMBRE_ITEM }}</td>
            <td>{{ row.cantidad }}</td>
            <td>S/. {{ row.precio }}</td>
            <td>S/. {{ row.total }}</td>
            <td></td>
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
import FormBien from './FormBien.vue';
export default {
  props: {
    clave: { type: String, required: false, default: "INVGENALM" },
  },
  components: {
    SimpleDataTable,
    FormBien,
  },
  data: () => ({
    pageSizes: [3, 6, 9],
    loading: false,
    resource: "almacen/inventario",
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
