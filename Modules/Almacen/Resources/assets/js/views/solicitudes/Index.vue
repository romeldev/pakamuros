<template>
  <div class="card mb-0 pt-2 pt-md-0">
    <div
      class="card-header d-flex justify-space-between"
      style="background-color: #fff"
    >
      <h3 class="my-0">Solicitudes</h3>
      <v-btn
        depressed
        color="success"
        class="float-right text-xs mr-2"
        v-if="can(clave, 'Agregar')"
        :loading="loading"
        @click="openSolicitudForm('CREATE')"
      >
        <i class="fa fa-plus"></i> &nbsp; REGISTRAR
      </v-btn>
    </div>
    <div class="card mb-0">
      <div class="card-body">
        <simple-data-table
          :applyCustomer="true"
          :resource="resource"
          :filtersAvailable="Array('inventario')"
          ref="childIngresosSimpleDataTable"
          :headersTable="headers"
        >
          <template slot="nro_solicitud_por_centro_costo" slot-scope="{ item }">
            <div>{{ item.nro_solicitud_por_centro_costo }}</div>
          </template>
          <template slot="estado_solicitud" slot-scope="{ item }">
            <v-chip small outlined label :color="item.estado_solicitud.color">
              <v-avatar left>
                <v-icon>{{ item.estado_solicitud.icon }}</v-icon>
              </v-avatar>
              {{ item.estado_solicitud.nombre }}
            </v-chip>
          </template>
          <template slot="centro_costo_solicita" slot-scope="{ item }">
            <div>{{ item.centro_costo_solicita.nombre }}</div>
          </template>
          <template slot="centro_costo_solicitado" slot-scope="{ item }">
            <div>{{ item.centro_costo_solicitado.nombre }}</div>
          </template>
          <template slot="tipo_solicitud" slot-scope="{ item }">
            <v-btn small text :color="item.tipo_solicitud.color" class="px-0">
              {{ item.tipo_solicitud.nombre }}
              <v-avatar right>
                <v-icon>{{ item.tipo_solicitud.icon }}</v-icon>
              </v-avatar>
            </v-btn>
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
                  v-if="can(clave, 'Modificar') && item.show_btns.edit"
                  @click="openSolicitudForm('UPDATE', item)"
                >
                  <v-list-item-title class="blue--text">
                    <v-icon color="blue" left dark> mdi-pencil-outline </v-icon>
                    Editar</v-list-item-title
                  >
                </v-list-item>
                <v-list-item
                  v-if="can(clave, 'Modificar') && item.show_btns.answer"
                  @click="openAnswerForm('CREATE', item)"
                >
                  <v-list-item-title class="warning--text">
                    <v-icon color="warning" left dark> mdi-share </v-icon>
                    Responder</v-list-item-title
                  >
                </v-list-item>
                <v-list-item
                  v-if="can(clave, 'Modificar') && item.show_btns.editAnswer"
                  @click="openAnswerForm('UPDATE', item)"
                >
                  <v-list-item-title class="warning--text">
                    <v-icon color="warning" left dark>
                      mdi-share-all-outline
                    </v-icon>
                    Editar Respuesta</v-list-item-title
                  >
                </v-list-item>
                <v-list-item
                  v-if="can(clave, 'Modificar') && item.show_btns.return"
                  @click="requestReturn(item)"
                >
                  <v-list-item-title class="primary--text">
                    <v-icon color="primary" left dark>
                      mdi-share-circle
                    </v-icon>
                    Solicitar Devolución</v-list-item-title
                  >
                </v-list-item>
                <v-list-item @click="openViewForm(item)">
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
    <form-solicitud
      :dialog.sync="showForm.bien"
      :actions.sync="actionForm.bien"
      :item="itemSelected"
    ></form-solicitud>
    <form-answer
      :dialog.sync="showForm.answer"
      :actions.sync="actionForm.answer"
      :item="itemSelected"
    ></form-answer>
    <form-view
      :dialog.sync="showForm.view"
      :actions.sync="actionForm.view"
      :item="itemSelected"
    ></form-view>
  </div>
</template>

<script>
import SimpleDataTable from "../../components/SimpleDataTableBeta.vue";
import FormSolicitud from "./FormSolicitud.vue";
import FormAnswer from "./FormAnswer.vue";
import FormView from "./FormView.vue";
export default {
  props: {
    clave: { type: String, required: false, default: "OXPRESC" },
  },
  components: {
    SimpleDataTable,
    FormSolicitud,
    FormAnswer,
    FormView,
  },
  data: () => ({
    tab: 0,
    pageSizes: [3, 6, 9],
    loading: false,
    resource: "almacen/solicitudes",
    entriesItems: [],
    headers: [],
    searchTipesItems: [],
    showForm: {
      bien: false,
      answer: false,
      view: false,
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
      answer: "CREATE",
    },
    itemSelected: null,
  }),
  watch: {
    "actionForm.bien": {
      handler: function (val, oldVal) {
        if (val === "SUCCESS") {
          //this.loadItems();
          this.refreshRecords();
          this.actionForm.bien = "CREATE";
        }
      },
    },
    "actionForm.answer": {
      handler: function (val, oldVal) {
        if (val === "SUCCESS") {
          //this.loadItems();
          this.refreshRecords();
          this.actionForm.bien = "CREATE";
        }
      },
    },
  },
  created() {
    this.$store.dispatch("checkSubModulosAccess", this.clave);
    this.headers = [
      { text: `N°`, value: "nro_solicitud_por_centro_costo", sortable: false },
      { text: `Estado`, value: "estado_solicitud", sortable: false },
      { text: "Solicitante", value: "centro_costo_solicita", sortable: false },
      { text: "Solicitado", value: "centro_costo_solicitado", sortable: false },
      { text: "T. Solicitud", value: "tipo_solicitud", sortable: false },
      { text: "F. Registro", value: "fecha_creacion_text", sortable: false },
      { text: "F. Respuesta", value: "fecha_respuesta_text", sortable: false },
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
    openSolicitudForm(action, item = null) {
      this.showForm.bien = true;
      this.actionForm.bien = action;
      this.itemSelected = item;
    },
    openAnswerForm(action, item = null) {
      this.showForm.answer = true;
      this.actionForm.answer = action;
      this.itemSelected = item;
    },
    openViewForm(item = null) {
      this.showForm.view = true;
      this.itemSelected = item;
    },
    requestReturn(item) {
      let url_action = `/almacen/solicitudes/store`;
      let new_data = this.genReqReturnData(item);
      let temp = new Form(new_data);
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
        });
    },
    genReqReturnData(data) {
      return {
        solicitud_id: data.id,
        centro_costo_requiere_id: data.centro_costo_requerido_id,
        centro_costo_requerido_id: data.centro_costo_requiere_id,
        inventario_requiere_id: data.inventario_requerido_id,
        estado_solicitud_id: 1,
        tipo_solicitud_id: 2,
        detalles: [],
      };
    },
    anular(item) {
      let url_action = `/almacen/solicitudes/nullify`;
      let temp = new Form(item);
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
        });
    },
  },
};
</script>

<style>
</style>
