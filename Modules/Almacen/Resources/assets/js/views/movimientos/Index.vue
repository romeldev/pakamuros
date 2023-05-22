<template>
  <div class="card mb-0 pt-2 pt-md-0">
    <div
      class="card-header d-flex justify-space-between"
      style="background-color: #fff"
    >
      <h3 class="my-0">MOVIMIENTOS DE INVENTARIO</h3>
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
        <simple-data-table
          :applyCustomer="true"
          :resource="resource"
          :headersTable="headers"
          :filtersAvailable="Array('invOrigen', 'invDestino', 'movTipo')"
          ref="childIngresosSimpleDataTable"
        >
          <template slot="tipo_concepto" slot-scope="{ item }">
            {{ item.tipo_concepto.nombre }}
          </template>
          <template slot="tipo_documento" slot-scope="{ item }">
            {{ item.tipo_documento.nombre }}
          </template>
          <template slot="estado" slot-scope="{ item }">
            <v-chip label outlined :color="item.estado.color" small>{{
              item.estado.nombre
            }}</v-chip>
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
                  :loading="loading"
                >
                  Acciones
                  <v-icon right dark>
                    mdi-arrow-down-drop-circle-outline
                  </v-icon></v-btn
                >
              </template>
              <v-list>
                <v-list-item
                  v-if="can(clave, 'Modificar') && item.show_btns.edit"
                  @click="openBienForm('UPDATE', item)"
                >
                  <v-list-item-title class="blue--text">
                    <v-icon color="blue" left dark> mdi-pencil-outline </v-icon>
                    Editar</v-list-item-title
                  >
                </v-list-item>
                <v-list-item @click="openDetallesModal(item)">
                  <v-list-item-title class="success--text">
                    <v-icon color="success" left dark> mdi-eye-outline </v-icon>
                    Ver Detalles</v-list-item-title
                  >
                </v-list-item>
                <v-list-item
                  @click="anular(item)"
                  color="red"
                  v-if="can(clave, 'Eliminar') && item.show_btns.delete"
                >
                  <v-list-item-title class="red--text">
                    <v-icon color="red" left dark
                      >mdi-close-box-multiple-outline</v-icon
                    >
                    Anular</v-list-item-title
                  >
                </v-list-item>
              </v-list>
            </v-menu>
          </template>
        </simple-data-table>
      </div>
    </div>
    <form-mov
      :dialog.sync="showForm.bien"
      :actions.sync="actionForm.bien"
      :item="itemSelected"
      :url="resource"
    ></form-mov>
    <modal-watch-mov
      :showModal.sync="showForm.detalles"
      :item="itemSelected"
      :url="resource"
    ></modal-watch-mov>
  </div>
</template>

<script>
import SimpleDataTable from "../../components/SimpleDataTableBeta.vue";
import FormMov from "./FormMov.vue";
import ModalWatchMov from "./ModalWatchMov.vue";
export default {
  props: {
    clave: { type: String, required: false, default: "OXPRESC" },
  },
  components: {
    SimpleDataTable,
    FormMov,
    ModalWatchMov,
  },
  data: () => ({
    tab: 0,
    pageSizes: [3, 6, 9],
    loading: false,
    resource: "almacen/movimientos",
    entriesItems: [],
    headers: [],
    searchTipesItems: [],
    showForm: {
      bien: false,
      detalles: false,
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
    itemSelected: {
      id: null,
    },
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
      { text: `Origen`, value: "origen_text", sortable: false },
      { text: `Destino`, value: "destino_text", sortable: false },
      { text: "Tipo Mov", value: "tipo_movimiento_text", sortable: false },
      { text: "Concepto", value: "tipo_concepto", sortable: false },
      { text: "Documento", value: "tipo_documento", sortable: false },
      { text: "Cod. Doc.", value: "codigo_documento", sortable: false },
      { text: "Registro", value: "empleado_full_name", sortable: false },
      { text: "F.Registro", value: "fecha_creacion_text", sortable: false },
      { text: "Estado", value: "estado", sortable: false },
      { text: "", value: "actions", sortable: false, width: "7rem" },
    ];
  },
  async mounted() {
    //this.search = await this.$store.dispatch("loadQueryParams", this.search);
  },
  methods: {
    refreshRecords() {
      this.$refs.childIngresosSimpleDataTable.getRecords();
    },
    openBienForm(action, item = null) {
      this.actionForm.bien = action;
      this.itemSelected = item;
      this.showForm.bien = true;
    },
    openDetallesModal(item) {
      this.itemSelected = item;
      this.showForm.detalles = true;
    },
    anular(item) {
      let url_action = `/${this.resource}/nullify`;
      let temp = new Form(item);
      this.loading = true;
      temp
        .post(url_action)
        .then(({ data }) => {
          if (data.status == "200") {
            this.refreshRecords();
            Toast.fire({
              icon: "success",
              title: data.message,
            });
          } else {
            Toast.fire({
              icon: "error",
              title: data.message,
            });
          }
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
