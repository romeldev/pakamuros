<template>
  <v-dialog v-model="dialogState" max-width="60rem">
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
                  v-model="bien.inventario_id"
                  :items="entriesInventories"
                  label="Inventario"
                  hide-details
                  dense
                  outlined
                ></v-select>
              </div>
              <div class="col-12">
                <v-btn-toggle v-model="toggle_exclusive" multiple>
                  <v-text-field
                    outlined
                    dense
                    hide-details
                    label="GRUPO"
                    v-model="bien.GRUPO_BIEN"
                    :disabled="bien.inventario_id == null"
                  >
                  </v-text-field>
                  <v-text-field
                    outlined
                    dense
                    hide-details
                    label="CLASE"
                    v-model="bien.CLASE_BIEN"
                    :disabled="bien.inventario_id == null"
                  >
                  </v-text-field>
                  <v-text-field
                    outlined
                    dense
                    hide-details
                    label="FAMILIA"
                    v-model="bien.FAMILIA_BIEN"
                    :disabled="bien.inventario_id == null"
                  >
                  </v-text-field>
                  <v-text-field
                    outlined
                    dense
                    hide-details
                    label="BIEN"
                    v-model="bien.ITEM_BIEN"
                    :disabled="bien.inventario_id == null"
                    v-on:keyup.enter="buscarItem()"
                    append-outer-icon="mdi-magnify"
                    @click:append-outer="openItemSearch()"
                  >
                  </v-text-field>
                </v-btn-toggle>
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
                      AGREGAR
                    </legend>
                    <div class="row">
                      <div class="py-0 col-md-6 col-lg-4">
                        <v-text-field
                          dense
                          outlined
                          v-model="bien.codigo_registro"
                          label="Cod. Regis."
                        ></v-text-field>
                      </div>
                      <div class="py-0 col-md-6 col-lg-4">
                        <v-text-field
                          dense
                          outlined
                          v-model="bien.lote"
                          label="Lote"
                        ></v-text-field>
                      </div>
                      <div class="py-0 col-md-6 col-lg-4">
                        <v-text-field
                          dense
                          outlined
                          v-model="bien.cantidad"
                          label="Cantidad"
                        ></v-text-field>
                      </div>
                      <div class="py-0 col-md-6 col-lg-6">
                        <v-text-field
                          dense
                          outlined
                          type="date"
                          v-model="bien.fecha_vencimiento"
                          label="Fecha Vencimiento"
                        ></v-text-field>
                      </div>
                      <div class="py-0 col-md-6 col-lg-6">
                        <v-text-field
                          dense
                          outlined
                          v-model="bien.precio"
                          label="Precio"
                        ></v-text-field>
                      </div>
                      <div class="py-0 col-12 text-center">
                        <v-btn color="error" :disabled="disableButtons.removeDetalle">
                          <v-icon left>mdi-close-octagon-outline</v-icon>
                          QUITAR
                        </v-btn>
                        <v-btn color="warning" :disabled="disableButtons.editDetalle">
                          <v-icon left>mdi-content-save-edit-outline</v-icon>
                          MODIFICAR
                        </v-btn>
                        <v-btn
                          color="success"
                          @click="save()"
                          :disabled="disableButtons.saveDetalle"
                        >
                          <v-icon left>mdi-plus-box-outline</v-icon>
                          AGREGAR
                        </v-btn>
                      </div>
                    </div>
                  </fieldset>
                </template>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-6">
            <div>{{ `Detalles:${this.itemSelected.NOMBRE_ITEM}` }}</div>
            <v-data-table
              dense
              :headers="RespHeaders"
              :items="bien.detalles"
              :loading="loading"
              loading-text="Cargando..."
              :footer-props="{
                'items-per-page-options': [5],
              }"
              :items-per-page="5"
            >
              <template v-slot:item.actions="{ item }">
                <v-btn icon @click="editDetalle(item)"
                  ><v-icon color="warning"
                    >mdi-pencil-circle-outline</v-icon
                  ></v-btn
                >
              </template></v-data-table
            >
          </div>
        </div>
      </v-card-text>
      <v-card-actions>
        <v-spacer></v-spacer>
        <v-btn color="error" @click="closeForm()">CERRAR</v-btn>
      </v-card-actions>
    </v-card>
    <modal-item-search
      :showModal.sync="showForm.itemSearch"
      :return.sync="itemSelected"
    ></modal-item-search>
  </v-dialog>
</template>

<script>
import ModalItemSearch from "../../components/ModalItemSearch.vue";
export default {
  props: {
    dialog: { type: Boolean, default: false },
    actions: { type: String, default: "CREATE" },
    item: { type: Object },
  },
  components: {
    ModalItemSearch,
    //FormCentroCosto: () => import("./FormCentroCosto"),
  },
  data: () => ({
    url_root: "almacen/inventario/cabecera",
    loading: false,
    toggle_exclusive: undefined,
    entriesInventories: new Array(),
    bien: new Form({
      inventario_id: null,
      TIPO_BIEN: "B",
      GRUPO_BIEN: null,
      CLASE_BIEN: null,
      FAMILIA_BIEN: null,
      ITEM_BIEN: null,
      lote: null,
      fecha_vencimiento: null,
      cantidad: null,
      precio: null,
      codigo_registro: null,
      detalles: [],
    }),
    showForm: {
      itemSearch: false,
    },
    action: {},
    selectedResp: null,
    itemSelected: {
      TIPO_BIEN: "B",
      GRUPO_BIEN: null,
      CLASE_BIEN: null,
      FAMILIA_BIEN: null,
      ITEM_BIEN: null,
      NOMBRE_ITEM: "",
    },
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
        ? "FORMULARIO NUEVO INGRESO"
        : "Formulario Actualizar almacen";
    },
    RespHeaders() {
      let header = [
        { text: `Lote`, value: "lote", sortable: false },
        { text: `F.Venc.`, value: "fecha_vencimiento", sortable: false },
        { text: `Cant.`, value: "cantidad", sortable: false },
        { text: `Precio`, value: "precio", sortable: false },
        { text: `Total`, value: "total", sortable: false },
        { text: "", value: "actions", sortable: false, width: "15px" },
      ];
      return header;
    },
    dialogState: {
      get() {
        if (this.dialog) {
          if (this.actions === "UPDATE") {
            this.bien.fill(this.item);
            this.bien.cantidad = null;
            this.bien.precio = null;
          }
          this.initState();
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
    itemSelected(val) {
      this.bien.inner_assign(val);
    },
    "bien.ITEM_BIEN": {
      handler: function (val, oldVal) {
          this.disableButtons.saveDetalle = false;
        if (val != null) {
          this.loadDetails();
        }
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
    async getResources() {
      await axios.get(`/${this.url_root}/form-bien`).then(({ data }) => {
        this.entriesInventories = data.inventories;
      });
    },
    async buscarItem() {
      await axios
        .get(
          `/almacen/siga/items/buscar/${this.bien.GRUPO_BIEN}/${this.bien.CLASE_BIEN}/${this.bien.FAMILIA_BIEN}/${this.bien.ITEM_BIEN}`
        )
        .then(({ data }) => {
          this.itemSelected = data.item;
        });
    },
    async loadDetails() {
      await axios
        .get(`/${this.url_root}/detalle?${QueryString.stringify(this.bien)}`)
        .then(({ data }) => {
          this.bien.detalles = data.detalles;
        });
    },
    save() {
      let url_action =
        this.actions === "UPDATE"
          ? `/${this.url_root}/detalle/update`
          : `/${this.url_root}/detalle/store`;
      this.bien
        .post(url_action)
        .then(({ data }) => {
          if (data.status == "200") {
            Toast.fire({
              icon: "success",
              title: data.message,
            });
            this.$emit("update:actions", "SUCCESS");
            this.loadDetails();
            this.bien.reset();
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
            //console.log(errors);
            this.errors = error.response.data.errors;
          }
          // console.log(error.config);
        });
    },
    closeForm() {
      this.bien.reset();
      this.disableButtons.reset();
      this.dialogState = false;
    },
    editDetalle(item) {
      this.bien.lote = item.lote;
      this.bien.fecha_vencimiento = item.fecha_vencimiento;
      this.bien.cantidad = item.cantidad;
      this.bien.precio = item.precio;
      this.bien.codigo_registro = item.codigo_registro;
      this.disableButtons.reset();
      this.disableButtons.editDetalle = false;
      this.disableButtons.removeDetalle = false;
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
