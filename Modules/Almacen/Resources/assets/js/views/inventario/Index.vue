<template>
  <div class="card mb-0 pt-2 pt-md-0">
    <div
      class="card-header d-flex justify-space-between"
      style="background-color: #fff"
    >
      <h3 class="my-0">INVENTARIOS</h3>
      <v-btn
        depressed
        color="success"
        class="float-right text-xs mr-2"
        v-if="can(clave, 'Agregar')"
        :loading="loading"
        @click="openInvForm('CREATE')"
      >
        <i class="fa fa-plus"></i> &nbsp; REGISTRAR
      </v-btn>
    </div>
    <div class="card mb-0">
      <div class="card-body">
        <simple-data-table
          :applyCustomer="true"
          :resource="resource"
          :filtersAvailable="Array('almacen')"
          ref="childInventarioSimpleDataTable"
        >
          <tr slot="heading">
            <th class="py-1" width="10%">N° Inventario</th>
            <th class="py-1" width="40%">Almacen</th>
            <th class="py-1" width="15%">Fecha Apertura</th>
            <th class="py-1" width="15%">Ultima actualización</th>
            <th class="py-1" width="15%">Estado</th>
            <th class="py-1" width="5%">Acciones</th>
          </tr>

          <tr></tr>
          <tr slot-scope="{ index, row }" :key="index">
            <td>{{ row.numero_inventario }}</td>
            <td>
              {{
                `${row.almacen.nombre} - ${row.almacen.centro_costo.nombre} `
              }}
            </td>
            <td>{{ row.fecha_creacion }}</td>
            <td>{{ row.fecha_modificacion }}</td>
            <td>
              <v-chip :color="row.estado.id == 1 ? 'green' : ''" x-small>
                <b>{{ row.estado.nombre }}</b>
              </v-chip>
            </td>
            <td></td>
          </tr>
        </simple-data-table>
      </div>
    </div>
    <form-inv
      :dialog.sync="showForm.inv"
      :actions.sync="actionForm.inv"
      :item="itemSelected"
    ></form-inv>
  </div>
</template>

<script>
import SimpleDataTable from "../../components/SimpleDataTable.vue";
import FormInv from "./FormInv.vue";
export default {
  props: {
    clave: { type: String, required: false, default: "INVGENALM" },
  },
  components: {
    SimpleDataTable,
    FormInv,
  },
  data: () => ({
    pageSizes: [3, 6, 9],
    loading: false,
    resource: "almacen/inventarios",
    entriesItems: [],
    headers: [],
    searchTipesItems: [],
    showForm: {
      inv: false,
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
      inv: "CREATE",
    },
    itemSelected: null,
  }),
  watch: {
    "actionForm.inv": {
      handler: function (val, oldVal) {
        if (val === "SUCCESS") {
          //this.loadItems();
          this.$refs.childInventarioSimpleDataTable.getRecords();
          this.actionForm.inv = "CREATE";
        }
      },
    },
  },
  created() {
    this.$store.dispatch("checkSubModulosAccess", this.clave);
  },
  async mounted() {
    // this.search = await this.$store.dispatch("loadQueryParams", this.search);
  },
  methods: {
    openInvForm(action, item = null) {
      this.showForm.inv = true;
      this.actionForm.inv = action;
      this.itemSelected = item;
    },
  },
};
</script>

<style>
</style>
