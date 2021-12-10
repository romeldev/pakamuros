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
          :headersTable="headers"
          ref="childInventarioSimpleDataTable"
        >
          <template slot="almacen" slot-scope="{ item }">
            {{
              `${item.almacen.nombre} - ${item.almacen.centro_costo.nombre} `
            }}
          </template>
          <template slot="estado" slot-scope="{ item }">
            <v-chip :color="item.estado.id == 1 ? 'success' : ''" x-small>
              <b>{{ item.estado.nombre }}</b>
            </v-chip>
          </template>
          <template slot="actions" slot-scope="{ item }">
            <v-menu bottom offset-y>
              <template v-slot:activator="{ on, attrs }">
                <v-btn class="ma-2" v-bind="attrs" v-on="on" color="primary" small>
                  Acciones
                  <v-icon right dark>
                    mdi-arrow-down-drop-circle-outline
                  </v-icon></v-btn
                >
              </template>
              <v-list dense>
                <v-list-item
                  v-if="can(clave, 'Modificar') && item.show_btns.edit"
                  @click="openInvForm('UPDATE', item)"
                >
                  <v-list-item-title class="blue--text">
                    <v-icon color="blue" left dark> mdi-pencil-outline </v-icon>
                    Editar</v-list-item-title
                  >
                </v-list-item>
              </v-list>
            </v-menu>
          </template>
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
import SimpleDataTable from "../../components/SimpleDataTableBeta.vue";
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
    //this.$store.dispatch("checkSubModulosAccess", this.clave);
    this.headers = [
      { text: "N° Inventario", value: "numero_inventario", sortable: false },
      { text: "Almacen", value: "almacen", sortable: false },
      { text: "Fecha Apertura", value: "fecha_creacion", sortable: false },
      {
        text: "Ultima actualización",
        value: "fecha_modificacion",
        sortable: false,
      },
      { text: "Estado", value: "estado", sortable: false },
      { text: "", value: "actions", sortable: false },
    ];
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
