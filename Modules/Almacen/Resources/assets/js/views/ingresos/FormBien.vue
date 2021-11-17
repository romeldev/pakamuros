<template>
  <v-dialog v-model="dialogState" max-width="75rem">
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
                  v-model="detalle.inventario_id"
                  :items="entriesInventories"
                  label="Inventario"
                  hide-details
                  dense
                  outlined
                ></v-select>
              </div>
              <div class="col-12 col-md-6">
                <v-menu
                  ref="menu"
                  :close-on-content-click="false"
                  v-model="menu"
                  :nudge-right="40"
                  transition="scale-transition"
                  offset-y
                  min-width="290px"
                >
                  <template v-slot:activator="{ on, attrs }">
                    <v-text-field
                      v-model="detalle.ano_eje"
                      label="AÑO EJECUCIÓN"
                      outlined
                      hide-details
                      dense
                      append-icon="mdi-calendar"
                      v-bind="attrs"
                      v-on="on"
                    ></v-text-field>
                  </template>
                  <v-date-picker
                    ref="picker"
                    v-model="date"
                    @input="saveYear"
                    reactive
                    no-title
                    :max="new Date().toISOString().substr(0, 4)"
                  ></v-date-picker>
                </v-menu>
              </div>
              <div class="col-12 col-md-6">
                <v-text-field
                  v-model="detalle.pecosa"
                  label="PECOSA"
                  dense
                  hide-details
                  outlined
                ></v-text-field>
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
                          v-model="detalle.codigo_registro"
                          label="Cod. Regis."
                        ></v-text-field>
                      </div>
                      <div class="py-0 col-md-6 col-lg-4">
                        <v-text-field
                          dense
                          outlined
                          v-model="detalle.lote"
                          label="Lote"
                        ></v-text-field>
                      </div>
                      <div class="py-0 col-md-6 col-lg-4">
                        <v-text-field
                          dense
                          outlined
                          v-model="detalle.cantidad"
                          label="Cantidad"
                        ></v-text-field>
                      </div>
                      <div class="py-0 col-md-6 col-lg-6">
                        <v-text-field
                          dense
                          outlined
                          type="date"
                          v-model="detalle.fecha_vencimiento"
                          label="Fecha Vencimiento"
                        ></v-text-field>
                      </div>
                      <div class="py-0 col-md-6 col-lg-6">
                        <v-text-field
                          dense
                          outlined
                          v-model="detalle.precio"
                          label="Precio"
                        ></v-text-field>
                      </div>
                      <div class="py-0 col-md-6 col-lg-6">
                        <v-btn outlined color="indigo" @click="clearForm()">
                          <v-icon left>mdi-broom</v-icon>
                          LIMPIAR
                        </v-btn>
                      </div>
                      <div class="pb-0 pt-2 col-12 text-center">
                        <v-btn
                          color="error"
                          @click="nullify()"
                          :disabled="disableButtons.removeDetalle"
                        >
                          <v-icon left>mdi-close-octagon-outline</v-icon>
                          ANULAR
                        </v-btn>
                        <v-btn
                          v-if="false"
                          color="warning"
                          @click="save('UPDATE')"
                          :disabled="disableButtons.editDetalle"
                        >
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
              :items="detalle.detalles"
              :loading="loading"
              loading-text="Cargando..."
              :footer-props="{
                'items-per-page-options': [5],
              }"
              :items-per-page="5"
            >
              <template v-slot:item.actions="{ item }">
                <v-btn icon @click="editDetalle(item)" :disabled="!item.estado">
                  <v-icon color="warning">mdi-pencil-circle-outline </v-icon>
                </v-btn>
              </template>
              <template v-slot:item.estado="{ item }">
                <v-chip :color="item.estado ? 'success' : 'error'" x-small>
                  {{ item.estado ? "VIGENTE" : "ANULADO" }}
                </v-chip>
              </template>
            </v-data-table>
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
import ModalItemSearch from "../../components/ModalPecosaSearch.vue";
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
    url_root: "almacen/inventario/ingresos",
    loading: false,
    date: null,
    menu: false,
    toggle_exclusive: undefined,
    entriesInventories: new Array(),
    detalle: new Form({
      id: null,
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
      ano_eje: new Date().toISOString().substr(0, 4),
      pecosa: null,
      detalles: [],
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
        ? "FORMULARIO NUEVO INGRESO"
        : "Formulario Actualizar almacen";
    },
    RespHeaders() {
      let header = [
        { text: `Cod. Reg.`, value: "codigo_registro", sortable: false },
        { text: `Lote`, value: "lote", sortable: false },
        { text: `F.Venc.`, value: "fecha_vencimiento", sortable: false },
        { text: `Cant.`, value: "cantidad", sortable: false },
        { text: `Precio`, value: "precio", sortable: false },
        { text: `Total`, value: "total", sortable: false },
        { text: `Estado`, value: "estado", sortable: false },
        { text: "", value: "actions", sortable: false, width: "15px" },
      ];
      return header;
    },
    dialogState: {
      get() {
        if (this.dialog) {
          if (this.actions === "UPDATE") {
            this.itemSelected.inner_assign(this.item.bien);
            this.detalle.inner_assign(this.item);
            this.detalle.cantidad = null;
            this.detalle.precio = null;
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
    menu(val) {
      val && this.$nextTick(() => (this.$refs.picker.activePicker = "YEAR"));
    },
    itemSelected(val) {
      this.detalle.inner_assign(val);
    },
    "detalle.ITEM_BIEN": {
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
    saveYear(date) {
      this.$refs.menu.save(date);
      this.$refs.picker.activePicker = "YEAR";
      this.detalle.ano_eje = date.substr(0, 4);
      this.menu = false;
    },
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
          `/almacen/siga/items/buscar/${this.detalle.GRUPO_BIEN}/${this.detalle.CLASE_BIEN}/${this.detalle.FAMILIA_BIEN}/${this.detalle.ITEM_BIEN}`
        )
        .then(({ data }) => {
          this.itemSelected = data.item;
        });
    },
    async loadDetails() {
      await axios
        .get(`/${this.url_root}/detalle?${QueryString.stringify(this.detalle)}`)
        .then(({ data }) => {
          this.detalle.detalles = data.detalles;
        });
    },
    save(action = "CREATE") {
      let url_action = `/${this.url_root}/detalle/${
        action == "CREATE" ? "store" : "update"
      }`;
      this.detalle
        .post(url_action)
        .then(({ data }) => {
          if (data.status == "200") {
            Toast.fire({
              icon: "success",
              title: data.message,
            });
            this.$emit("update:actions", "SUCCESS");
            this.loadDetails();
            this.detalle.reset();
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
    nullify() {
      let url_action = `/${this.url_root}/detalle/nullify`;
      this.detalle
        .post(url_action)
        .then(({ data }) => {
          if (data.status == "200") {
            Toast.fire({
              icon: "success",
              title: data.message,
            });
            this.$emit("update:actions", "SUCCESS");
            this.loadDetails();
            this.detalle.reset();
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
    closeForm() {
      this.detalle.reset();
      this.disableButtons.reset();
      this.dialogState = false;
    },
    editDetalle(item) {
      this.detalle.inner_assign(item);
      this.disableButtons.reset();
      this.disableButtons.editDetalle = false;
      this.disableButtons.removeDetalle = false;
      this.disableButtons.saveDetalle = true;
    },
    clearForm() {
      this.disableButtons.reset();
      this.itemSelected.reset();
      this.detalle.reset();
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
