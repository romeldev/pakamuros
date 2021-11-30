<template>
  <v-dialog v-model="dialogState" max-width="80rem">
    <v-card>
      <v-card-title>
        <span class="headline">{{ formTitle }}</span>
      </v-card-title>
      <v-card-text>
        <div class="row">
          <div class="col-md-6 col-lg-6">
            <div class="row">
              <div class="col-md-6 col-12">
                <v-select
                  hide-details
                  dense
                  outlined
                  disabled
                  label="ESTADO"
                  :items="entriesEstadosSol"
                  v-model="form.estado_solicitud_id"
                >
                </v-select>
              </div>
              <div class="col-md-6 col-12">
                <v-select
                  hide-details
                  dense
                  outlined
                  disabled
                  label="TIPO"
                  :items="entriesTiposSol"
                  v-model="form.tipo_solicitud_id"
                >
                </v-select>
              </div>
              <template v-if="false">
                <div class="col-md-4 col-12">
                  <v-text-field
                    hide-details
                    dense
                    outlined
                    disabled
                    label="N° REFERENCIA"
                    v-model="form.nro_referencia"
                  >
                  </v-text-field>
                </div>
              </template>
              <div class="col-md-6 col-12">
                <v-select
                  v-model="form.inventario_requiere_id"
                  :items="entriesInventories"
                  label="CENTRO COSTO SOLICITANTE"
                  hide-details
                  dense
                  outlined
                ></v-select>
              </div>
              <div class="col-md-6 col-12">
                <v-select
                  v-model="form.centro_costo_requerido_id"
                  :items="entriesCentroCostoResp"
                  label="CENTRO COSTO SOLICITADO"
                  hide-details
                  dense
                  outlined
                  :disabled="form.inventario_requiere_id == null"
                ></v-select>
              </div>
              <div class="col-12">
                <v-btn
                  @click="openItemSearch()"
                  block
                  color="primary"
                  :disabled="form.centro_costo_requerido_id == null"
                >
                  <v-icon left> mdi-magnify </v-icon>
                  BUSCAR STOCK DISPONIBLE
                </v-btn>
              </div>
              <div class="col-12">
                <template>
                  <fieldset>
                    <legend
                      style="
                        display: flex !important;
                        justify-content: space-around !important;
                      "
                    >
                      DETALLES
                    </legend>
                    <div class="row">
                      <div class="col-12">
                        <v-textarea
                          label="DETALLE DE SOLICITUD"
                          hide-details
                          outlined
                          v-model="form.descripcion_solicitud"
                        ></v-textarea>
                      </div>
                      <div class="col-12">
                        <v-textarea
                          label="DETALLE DE RESPUESTA"
                          hide-details
                          outlined
                          disabled
                          v-model="form.descripcion_respuesta"
                        ></v-textarea>
                      </div>
                    </div>
                  </fieldset>
                </template>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-6">
            <div class="row">
              <div class="col-12">
                <v-data-table
                  dense
                  :headers="RespHeaders"
                  :items="form.detalles"
                  :loading="loading"
                  loading-text="Cargando..."
                  :footer-props="{
                    'items-per-page-options': [5],
                  }"
                  :items-per-page="5"
                >
                  <template v-slot:item.cantidad_solicitada="{ item }">
                    <v-text-field
                      dense
                      hide-details
                      outlined
                      :disabled="!item.show_btns.edit"
                      v-model="item.cantidad_solicitada"
                    ></v-text-field>
                  </template>
                  <template v-slot:item.precio="{ item }">
                    <div>S/.{{ item.precio }}</div>
                  </template>
                  <template v-slot:item.actions="{ item }">
                    <v-btn
                      icon
                      @click="removeBien(item)"
                      :disabled="!item.show_btns.delete"
                    >
                      <v-icon color="warning">
                        mdi-minus-circle-outline
                      </v-icon>
                    </v-btn>
                  </template>
                </v-data-table>
              </div>
              <div class="col-12 text-right">
                <v-btn color="error" @click="closeForm()">CERRAR</v-btn>
                <v-btn
                  color="primary"
                  @click="save()"
                  :loading="this.form.busy"
                  :disabled="!form.show_btns.edit"
                  >GUARDAR</v-btn
                >
              </div>
            </div>
          </div>
        </div>
      </v-card-text>
    </v-card>
    <modal-stock-search
      :showModal.sync="showForm.itemSearch"
      :return.sync="itemSelected"
      :centroCostoId.sync="form.centro_costo_requerido_id"
      :url="url_root"
    ></modal-stock-search>
  </v-dialog>
</template>

<script>
import ModalStockSearch from "../../components/ModalStockSearch.vue";
export default {
  props: {
    dialog: { type: Boolean, default: false },
    actions: { type: String, default: "CREATE" },
    item: { type: Object },
  },
  components: {
    ModalStockSearch,
    //FormCentroCosto: () => import("./FormCentroCosto"),
  },
  data: () => ({
    url_root: "almacen/solicitudes",
    loading: false,
    toggle_exclusive: undefined,
    entriesInventories: new Array(),
    entriesCentroCostoSol: new Array(),
    entriesCentroCostoResp: new Array(),
    entriesEstadosSol: new Array(),
    entriesTiposSol: new Array(),
    form: new Form({
      id: null,
      centro_costo_requiere_id: null,
      centro_costo_requerido_id: null,
      inventario_requiere_id: null,
      inventario_requerido_id: null,
      empleado_solicita_id: null,
      empleado_responde_id: null,
      estado_solicitud_id: 1,
      tipo_solicitud_id: 1,
      nro_referencia: null,
      descripcion_solicitud: null,
      descripcion_respuesta: null,
      fecha_respuesta: null,
      created_at: null,
      detalles: [],
      show_btns: {
        edit: true,
        delete: true,
      },
    }),
    showForm: {
      itemSearch: false,
    },
    action: {},
    selectedResp: null,
    itemSelected: new Form({
      TIPO_BIEN: "B",
      GRUPO_BIEN: null,
      CLASE_BIEN: null,
      FAMILIA_BIEN: null,
      ITEM_BIEN: null,
      NOMBRE_ITEM: "",
      cantidad_solicitada: 0,
      cantidad_atendida: 0,
      max_saldo: 0,
      precio: 0,
      id: null,
      show_btns: {
        edit: true,
        delete: true,
      },
    }),
    disableButtons: new Form({
      removeDetalle: true,
      editDetalle: true,
      saveDetalle: true,
    }),
    errors: [],
  }),
  computed: {
    formTitle() {
      return this.actions === "CREATE"
        ? "FORMULARIO NUEVA SOLICITUD"
        : "FORMULARIO ACTUALIZAR SOLICITUD";
    },
    RespHeaders() {
      let is_create = this.actions === "CREATE";
      let header = [
        { text: `Bien`, value: "NOMBRE_ITEM", sortable: false },
        { text: `Stock`, value: "max_saldo", sortable: false },
        {
          text: `${is_create ? "Solicito" : "Solicitado"}`,
          value: "cantidad_solicitada",
          sortable: false,
        },
        { text: "", value: "actions", sortable: false, width: "15px" },
      ];
      header.splice(3, 0, {
        text: `Entregado`,
        value: "cantidad_atendida",
        sortable: false,
      });
      header.splice(4, 0, {
        text: `Precio`,
        value: "precio",
        sortable: false,
      });
      return header;
    },
    dialogState: {
      get() {
        if (this.dialog) {
          if (this.actions === "UPDATE") {
            this.form.innerAssignForm(this.item);
          }
          //this.getResources();
        }
        return this.dialog;
      },
      set(val) {
        if (val === false) {
          this.errors = [];
        }
        this.$emit("update:dialog", val);
      },
    },
  },
  watch: {
    "itemSelected.NOMBRE_ITEM": {
      handler: function (val, oldVal) {
        if (val != null) {
          this.addBien();
        }
      },
    },
    "form.centro_costo_requerido_id": {
      handler: function (val, oldVal) {
        this.form.detalles = [];
      },
    },
    "form.id": {
      handler: function (val, oldVal) {
        if (val != null) {
          this.loadDetails();
        }
      },
    },
  },
  mounted() {
    this.getResources();
  },
  methods: {
    openItemSearch() {
      this.showForm.itemSearch = true;
    },
    async getResources() {
      await axios.get(`/${this.url_root}/form-sol`).then(({ data }) => {
        this.entriesInventories = data.inventories;
        this.entriesCentroCostoSol = data.centro_costo_sol;
        this.entriesCentroCostoResp = data.centro_costo_resp;
        this.entriesEstadosSol = data.estados_sol;
        this.entriesTiposSol = data.tipos_sol;
      });
    },
    async loadDetails() {
      this.loading = true;
      await axios
        .get(`/${this.url_root}/detalle?id=${this.form.id}`)
        .then(({ data }) => {
          this.form.detalles = data.detalles;
        });
      this.loading = false;
    },
    save() {
      let url_action = `/${this.url_root}/${
        this.actions == "CREATE" ? "store" : "update"
      }`;
      this.form
        .post(url_action)
        .then(({ data }) => {
          if (data.status == "200") {
            Toast.fire({
              icon: "success",
              title: data.message,
            });
            this.$emit("update:actions", "SUCCESS");
            this.form.reset();
            this.disableButtons.reset();
            this.dialogState = false;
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
          if (error.response.status == 422) {
            this.errors = error.response.data.errors;
          }
        });
    },
    addBien() {
        console.log(this.itemSelected);
      let temp_item = { ...this.itemSelected.data() };
      if (temp_item.ITEM_BIEN != null) {
        let foundIndex = null;
        foundIndex = this.form.detalles.findIndex(
          (x) =>
            x.TIPO_BIEN === temp_item.TIPO_BIEN &&
            x.GRUPO_BIEN === temp_item.GRUPO_BIEN &&
            x.CLASE_BIEN === temp_item.CLASE_BIEN &&
            x.FAMILIA_BIEN === temp_item.FAMILIA_BIEN &&
            x.ITEM_BIEN === temp_item.ITEM_BIEN
        );
        if (foundIndex === -1) {
          this.form.detalles.push(temp_item);
          this.itemSelected.reset();
        } else {
          window.alert("Bien ya registrado");
        }
      }
    },
    removeBien(item) {
      let foundIndex = null;
      foundIndex = this.form.detalles.findIndex(
        (x) =>
          x.TIPO_BIEN === item.TIPO_BIEN &&
          x.GRUPO_BIEN === item.GRUPO_BIEN &&
          x.CLASE_BIEN === item.CLASE_BIEN &&
          x.FAMILIA_BIEN === item.FAMILIA_BIEN &&
          x.ITEM_BIEN === item.ITEM_BIEN
      );
      console.log(foundIndex, item);
      if (foundIndex != -1) {
        this.form.detalles.splice(foundIndex, 1);
      }
    },
    closeForm() {
      this.form.reset();
      this.itemSelected.reset();
      this.disableButtons.reset();
      this.dialogState = false;
    },
  },
};
</script>
<style scoped>
fieldset {
  display: block;
  margin-inline-start: 2px !important;
  margin-inline-end: 2px !important;
  padding-block-start: 0.35em !important;
  padding-inline-start: 0.75em !important;
  padding-inline-end: 0.75em !important;
  padding-block-end: 0.625em !important;
  min-inline-size: min-content !important;
  border-width: 1px !important;
  border-style: groove !important;
  border-color: threedface !important;
  border-image: initial !important;
  width: 100%;
}
legend {
  font-size: 14px;
  display: block !important;
  padding-inline-start: 2px !important;
  padding-inline-end: 2px !important;
  border-width: initial !important;
  border-style: none !important;
  border-color: initial !important;
  border-image: initial !important;
}
</style>
