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
              <div class="col-12">
                <v-select
                  hide-details
                  dense
                  outlined
                  disabled
                  label="ESTADO MOVIMIENTO"
                  :items="entriesEstadosMov"
                  v-model="form.estado_movimiento_id"
                >
                </v-select>
              </div>
              <div class="col-12 col-md-6">
                <v-select
                  hide-details
                  dense
                  outlined
                  label="TIPO MOVIMIENTO"
                  :items="entriesTiposMov"
                  v-model="form.tipo_movimiento"
                >
                </v-select>
              </div>
              <div class="col-12 col-md-6">
                <v-select
                  hide-details
                  dense
                  outlined
                  label="CONCEPTO MOVIMIENTO"
                  :items="entriesConceptoMovFiltered"
                  v-model="form.tipo_concepto_id"
                  auto
                >
                </v-select>
              </div>
              <div class="col-12 col-md-6">
                <v-select
                  hide-details
                  dense
                  outlined
                  label="TIPO DOC."
                  :items="entriesTiposDoc"
                  v-model="form.tipo_documento_id"
                >
                </v-select>
              </div>
              <div class="col-12 col-md-6">
                <v-text-field
                  outlined
                  dense
                  hide-details
                  label="CODIGO DOC."
                  v-model="form.codigo_documento"
                >
                </v-text-field>
              </div>
              <div class="col-12">
                <v-select
                  v-model="form.inventario_origen_id"
                  :items="entriesInvOrigenFiltered"
                  label="INVENTARIO ORIGEN"
                  hide-details
                  dense
                  outlined
                ></v-select>
              </div>
              <div class="col-12">
                <v-select
                  v-model="form.inventario_destino_id"
                  :items="entriesInvDestinoFiltered"
                  label="INVENTARIO DESTINO"
                  hide-details
                  dense
                  outlined
                  :disabled="form.inventario_origen_id == null"
                ></v-select>
              </div>
              <template v-if="reqSolicitud">
                <div class="col-12">
                  <v-text-field
                    hide-details
                    dense
                    outlined
                    label="SOLICITUD"
                    v-bind:value="solicitudText"
                    append-outer-icon="mdi-magnify"
                    @click:append-outer="openSolicitudSearch()"
                  >
                  </v-text-field>
                </div>
              </template>
              <template v-if="!reqSolicitud">
                <div class="col-12">
                  <fieldset>
                    <legend
                      style="
                        display: flex !important;
                        justify-content: space-around !important;
                      "
                    >
                      BUSQUEDA DE BIEN O PRODUCTO
                    </legend>
                    <v-btn-toggle v-model="toggle_exclusive" multiple>
                      <v-text-field
                        outlined
                        dense
                        hide-details
                        label="GRUPO"
                        v-model="itemSearchVal.GRUPO_BIEN"
                        :disabled="form.inventario_destino_id == null"
                      >
                      </v-text-field>
                      <v-text-field
                        outlined
                        dense
                        hide-details
                        label="CLASE"
                        v-model="itemSearchVal.CLASE_BIEN"
                        :disabled="form.inventario_destino_id == null"
                      >
                      </v-text-field>
                      <v-text-field
                        outlined
                        dense
                        hide-details
                        label="FAMILIA"
                        v-model="itemSearchVal.FAMILIA_BIEN"
                        :disabled="form.inventario_destino_id == null"
                      >
                      </v-text-field>
                      <v-text-field
                        outlined
                        dense
                        hide-details
                        label="BIEN"
                        v-model="itemSearchVal.ITEM_BIEN"
                        :disabled="form.inventario_destino_id == null"
                        v-on:keyup.enter="buscarItem()"
                        append-outer-icon="mdi-magnify"
                        @click:append-outer="openItemSearch()"
                      >
                      </v-text-field>
                    </v-btn-toggle>
                  </fieldset>
                </div>
              </template>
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
                          label="INGRESE DETALLE DE MOVIMIENTO"
                          hide-details
                          outlined
                          v-model="form.descripcion"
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
                  <template v-slot:item.ITEM_BIEN="{ item }">
                    <div>
                      {{
                        `${item.GRUPO_BIEN}.${item.CLASE_BIEN}.${item.FAMILIA_BIEN}.${item.ITEM_BIEN}`
                      }}
                    </div>
                  </template>
                  <template v-slot:item.cantidad="{ item }">
                    <v-text-field
                      dense
                      hide-details
                      outlined
                      :disabled="!item.show_btns.edit"
                      v-model="item.cantidad"
                      @change="checkedValue(item)"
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
                <v-btn color="primary" @click="save()">GUARDAR</v-btn>
              </div>
            </div>
          </div>
        </div>
      </v-card-text>
    </v-card>
    <modal-stock-search
      :showModal.sync="showForm.itemSearch"
      :return.sync="itemSelected"
      :InventarioId="form.inventario_origen_id"
      :url="url"
    ></modal-stock-search>
    <modal-solicitud-search
      :showModal.sync="showForm.solicitudSearch"
      :return.sync="solicitudSelected"
      :InventarioId="form.inventario_origen_id"
      :url="url"
    ></modal-solicitud-search>
  </v-dialog>
</template>

<script>
import ModalStockSearch from "../../components/ModalStockSearch.vue";
import ModalSolicitudSearch from "../../components/ModalSolicitudSearch.vue";
export default {
  props: {
    dialog: { type: Boolean, default: false },
    actions: { type: String, default: "CREATE" },
    item: { type: Object },
    url: { type: String },
  },
  components: {
    ModalStockSearch,
    ModalSolicitudSearch,
  },
  data: () => ({
    loading: false,
    toggle_exclusive: undefined,
    entriesInvOrigen: new Array(),
    entriesInvDestino: new Array(),
    entriesEstadosMov: new Array(),
    entriesTiposMov: new Array(),
    entriesConceptoMov: new Array(),
    entriesTiposDoc: new Array(),
    form: new Form({
      id: null,
      inventario_origen_id: null,
      inventario_destino_id: null,
      tipo_movimiento: "S",
      tipo_concepto_id: null,
      tipo_documento_id: null,
      estado_movimiento_id: 1,
      empleado_id: null,
      solicitud_id: null,
      codigo_documento: null,
      descripcion: null,
      detalles: [],
    }),
    showForm: {
      itemSearch: false,
      solicitudSearch: false,
    },
    action: {},
    selectedResp: null,
    itemSearchVal: new Form({
      TIPO_BIEN: "B",
      GRUPO_BIEN: null,
      CLASE_BIEN: null,
      FAMILIA_BIEN: null,
      ITEM_BIEN: null,
      NOMBRE_ITEM: "",
    }),
    itemSelected: new Form({
      TIPO_BIEN: "B",
      GRUPO_BIEN: null,
      CLASE_BIEN: null,
      FAMILIA_BIEN: null,
      ITEM_BIEN: null,
      NOMBRE_ITEM: "",
      cantidad: 0,
      max_saldo: 0,
      precio: 0,
      id: null,
      show_btns: {
        edit: true,
        delete: true,
      },
    }),
    solicitudSelected: new Form({
      id: null,
      nro_solicitud_por_centro_costo: null,
      centro_costo_solicita_id: null,
      centro_costo_solicitado_id: null,
      estado_solicitud_id: null,
      tipo_solicitud: null,
      detalles: new Array()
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
        ? "FORMULARIO NUEVO MOVIMIENTO"
        : "FORMULARIO ACTUALIZAR MOVIMIENTO";
    },
    reqSolicitud() {
      if (this.form.tipo_concepto_id != null) {
        let element = this.entriesConceptoMov.find(
          (item) => item.value == this.form.tipo_concepto_id
        );
        return element.req_solicitud;
      }
      return false;
    },
    solicitudText() {
      return this.form.solicitud_id == null
        ? ""
        : `SOLICITUD N° ${this.form.solicitud_id} SELECCIONADA`;
    },
    RespHeaders() {
      let is_create = this.actions === "CREATE";
      let header = [
        { text: `Cod. Bien.`, value: "ITEM_BIEN", sortable: false },
        { text: `Bien`, value: "NOMBRE_ITEM", sortable: false },
        {
          text: `${is_create ? "Solicito" : "Solicitado"}`,
          value: "cantidad_solicitada",
          sortable: false,
        },
        { text: "", value: "actions", sortable: false, width: "15px" },
      ];
      header.splice(3, 0, {
        text: `Stock`,
        value: "max_saldo",
        sortable: false,
      });
      header.splice(4, 0, {
        text: `Precio`,
        value: "precio",
        sortable: false,
      });
      return header;
    },
    entriesConceptoMovFiltered() {
      return this.entriesConceptoMov.filter((item) => {
        return this.form.tipo_movimiento == "S"
          ? item.es_salida
          : item.es_entrada;
      });
    },
    entriesInvOrigenFiltered() {
      return this.entriesInvOrigen.filter((item) => {
        return this.reqSolicitud
          ? item.value != 1
          : true;
      });
    },
    entriesInvDestinoFiltered() {
      return this.entriesInvDestino.filter((item) => {
        return this.reqSolicitud
          ? item.value != 1
          : true;
      });
    },
    dialogState: {
      get() {
        if (this.dialog) {
          if (this.actions === "UPDATE") {
            this.form.innerAssignForm(this.item);
          }
          //this.initState();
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
    "form.ITEM_BIEN": {
      handler: function (val, oldVal) {
        this.disableButtons.saveDetalle = false;
        if (val != null) {
        }
      },
    },
    "form.id": {
      handler: function (val, oldVal) {
        //this.disableButtons.saveDetalle = false;
        if (val != null) {
          this.loadDetails();
        }
      },
    },
    "form.tipo_movimiento": {
      handler: function (val, oldVal) {
        this.form.tipo_concepto_id = null;
      },
    },
    "form.tipo_concepto_id": {
      handler: function (val, oldVal) {
        this.form.tipo_documento_id = null;
        this.form.codigo_documento = null;
        this.form.inventario_origen_id = null;
        this.form.inventario_destino_id = null;
      },
    },
    "form.inventario_origen_id": {
      handler: function (val, oldVal) {
        this.form.detalles = [];
      },
    },
    "solicitudSelected.id": {
      handler: function (val, oldVal) {
        this.form.solicitud_id = val;
        this.form.detalles = this.solicitudSelected.detalles;
      },
    },
  },
  mounted() {
    this.initState();
  },
  methods: {
    initState() {
      this.getResources();
    },
    openItemSearch() {
      this.showForm.itemSearch = true;
    },
    openSolicitudSearch() {
      this.showForm.solicitudSearch = true;
    },
    async getResources() {
      await axios.get(`/${this.url}/form-means`).then(({ data }) => {
        this.entriesInvOrigen = data.inventario_origen;
        this.entriesInvDestino = data.inventario_destino;
        this.entriesEstadosMov = data.estados_mov;
        this.entriesTiposMov = data.tipos_mov;
        this.entriesConceptoMov = data.conceptos_mov;
        this.entriesTiposDoc = data.tipos_doc;
      });
    },
    async buscarItem() {
      await axios
        .get(
          `/almacen/siga/item/buscar/${this.itemSearchVal.GRUPO_BIEN}/${this.itemSearchVal.CLASE_BIEN}/${this.itemSearchVal.FAMILIA_BIEN}/${this.itemSearchVal.ITEM_BIEN}`
        )
        .then(({ data }) => {
          this.itemSelected.innerAssignForm(data.item);
        });
    },
    async loadDetails() {
      await axios
        .get(`/${this.url}/detalle?id=${this.form.id}`)
        .then(({ data }) => {
          this.form.detalles = data.detalles;
        });
    },
    save() {
      let url_action = `/${this.url}/${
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
          this.itemSearchVal.reset();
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
    checkedValue(item) {
      if (this.form.tipo_movimiento == "S" && item.cantidad > item.max_saldo) {
        this.$store.dispatch("SWAL_MESSAGE", {
          message:
            "La cantidad ingresada excede el stock del inventario origen",
        });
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
