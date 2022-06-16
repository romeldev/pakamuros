<template>
  <div class="card mb-0 pt-2 pt-md-0">
    <div
      class="card-header d-flex justify-space-between"
      style="background-color: #fff"
    >
      <h3 class="my-0">INGRESOS A INVENTARIO DESDE ALMACÉN PRINCIPAL</h3>
      <v-btn
        depressed
        color="success"
        class="float-right text-xs mr-2"
        v-if="can(clave, 'Agregar')"
        :loading="loading"
        @click="$refs.formIngInv.openForm({ action: 'CREATE' })"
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
          :filtersAvailable="Array('inventario')"
          ref="childIngresosSimpleDataTable"
        >
          <template slot="inventario" slot-scope="{ item }">
            <div>{{ item.inventario.almacen.nombre }}</div>
          </template>
          <template slot="centro_costo" slot-scope="{ item }">
            <div>{{ item.inventario.almacen.centro_costo.nombre }}</div>
          </template>
          <template slot="actions" slot-scope="{ item }">
            <v-menu bottom offset-y>
              <template v-slot:activator="{ on, attrs }">
                <v-btn
                  class="ma-0"
                  v-bind="attrs"
                  v-on="on"
                  color="primary"
                  x-small
                >
                  Acciones
                  <v-icon right dark>
                    mdi-arrow-down-drop-circle-outline
                  </v-icon></v-btn
                >
              </template>
              <v-list>
                <v-list-item
                  @click="$refs.watchIngInv.openForm({ item: item })"
                >
                  <v-list-item-title class="success--text">
                    <v-icon color="success" left dark> mdi-eye-outline </v-icon>
                    Ver Detalles
                  </v-list-item-title>
                </v-list-item>
                <v-list-item
                  v-if="item.show_btns.edit"
                  @click="
                    $refs.formIngInv.openForm({ item: item, action: 'UPDATE' })
                  "
                >
                  <v-list-item-title class="blue--text">
                    <v-icon color="blue" left dark> mdi-pencil-outline </v-icon>
                    Editar
                  </v-list-item-title>
                </v-list-item>
                <v-list-item
                  @click="eliminar(item)"
                  color="red"
                  v-if="item.show_btns.delete"
                >
                  <v-list-item-title class="red--text">
                    <v-icon color="red" left dark>mdi-trash-can-outline</v-icon>
                    Eliminar
                  </v-list-item-title>
                </v-list-item>
              </v-list>
            </v-menu>
          </template>
        </simple-data-table>
      </div>
    </div>
    <form-bien
      ref="formIngInv"
      @submit="$refs.childIngresosSimpleDataTable.getRecords()"
    ></form-bien>
    <form-view ref="watchIngInv"></form-view>
  </div>
</template>

<script>
import SimpleDataTable from "../../components/SimpleDataTableBeta.vue";
import FormBien from "./FormBien.vue";
import FormView from "./FormView.vue";
export default {
  props: {
    clave: { type: String, required: false, default: "OXPRESC" },
  },
  components: {
    SimpleDataTable,
    FormBien,
    FormView,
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
    //this.$store.dispatch("checkSubModulosAccess", this.clave);
    this.headers = [
      { text: `N° Inv.`, value: "inventario_id", sortable: false },
      { text: `Almancen`, value: "inventario", sortable: false },
      { text: "Centro Costo", value: "centro_costo", sortable: false },
      { text: "Año Eje", value: "ano_eje", sortable: false },
      { text: "Pecosa", value: "pecosa", sortable: false },
      { text: "F. Registro", value: "fecha_creacion_text", sortable: false },
      { text: "Registro", value: "empleado_text", sortable: false },
      { text: "", value: "actions", sortable: false, width: "7rem" },
    ];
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
    eliminar(item) {
      this.loading = true;
      axios
        .delete(`/${this.resource}/${item.id}`)
        .then(({ data }) => {
          Toast.fire({
            icon: "success",
            title: data,
          });
          this.$refs.childIngresosSimpleDataTable.getRecords();
        })
        .catch((error) => {
          Toast.fire({
            icon: "error",
            title: error.response.data.message,
          });
        })
        .finally(() => {
          this.loading = false;
        });
    },
  },
};
</script>

<style>
</style>
