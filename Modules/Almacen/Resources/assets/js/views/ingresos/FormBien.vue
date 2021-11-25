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
                  dense
                  outlined
                  :hide-details="hideDetails"
                ></v-select>
              </div>
              <div class="col-12 col-md-6">
                <v-text-field
                  v-model="detalle.ano_eje"
                  label="AÑO EJECUCIÓN"
                  outlined
                  :error-messages="errors.ano_eje"
                  dense
                  append-icon="mdi-calendar"
                  :hide-details="hideDetails"
                ></v-text-field>
              </div>
              <div class="col-12 col-md-6">
                <v-text-field
                  v-model="detalle.pecosa"
                  label="PECOSA"
                  dense
                  outlined
                  :error-messages="errors.pecosa"
                  append-outer-icon="mdi-magnify"
                  v-on:keyup.enter="searchPecosa()"
                  @click:append-outer="searchPecosa()"
                  :hide-details="hideDetails"
                ></v-text-field>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-6">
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
              <template v-slot:item.precio="{ item }">
                <div>S/.{{ parseFloat(item.precio).toFixed(2) }}</div>
              </template>
            </v-data-table>
          </div>
        </div>
      </v-card-text>
      <v-card-actions>
        <v-spacer></v-spacer>
        <v-btn color="success" @click="save()" :loading="loading" :disabled="detalle.detalles.length == 0">
          <v-icon left>mdi-plus-box-outline</v-icon>
          GUARDAR
        </v-btn>
        <v-btn color="error" @click="closeForm()">CERRAR</v-btn>
      </v-card-actions>
    </v-card>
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
    hideDetails: true,
    date: null,
    menu: false,
    toggle_exclusive: undefined,
    entriesInventories: new Array(),
    detalle: new Form({
      id: null,
      inventario_id: null,
      ano_eje: new Date().toISOString().substr(0, 4),
      pecosa: null,
      detalles: [],
    }),
    action: {},
    selectedResp: null,
    disableButtons: new Form({
      removeDetalle: true,
      editDetalle: true,
      saveDetalle: true,
    }),
    errors: {},
  }),
  computed: {
    formTitle() {
      return this.actions === "CREATE"
        ? "FORMULARIO NUEVO INGRESO"
        : "Formulario Actualizar almacen";
    },
    RespHeaders() {
      let is_create = this.actions === "CREATE";
      let header = [
        { text: `Bien`, value: "NOMBRE_BIEN", sortable: false },
        {
          text: `${is_create ? "Solicitado" : "Solicitado"}`,
          value: "cantidad_sol",
          sortable: false,
        },
        {
          text: `Atendido`,
          value: "cantidad",
          sortable: false,
        },
        {
          text: `Precio`,
          value: "precio",
          sortable: false,
        },
      ];
      return header;
    },
    dialogState: {
      get() {
        if (this.dialog) {
          if (this.actions === "UPDATE") {
            /*this.detalle.inner_assign(this.item);
            this.detalle.cantidad = null;
            this.detalle.precio = null;*/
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
    async getResources() {
      await axios.get(`/${this.url_root}/form-bien`).then(({ data }) => {
        this.entriesInventories = data.inventories;
      });
    },
    async searchPecosa() {
      this.loading = true;
      if (this.detalle.pecosa == null) {
        this.$store.dispatch("TOASTR_MESSAGE", {
          message: "INGRESE PECOSA",
          icon: "warning",
        });
        return false;
      }
      await axios
        .get(
          `/almacen/pecosa/search/${this.detalle.ano_eje}/${this.detalle.pecosa}`
        )
        .then(({ data }) => {
          this.detalle.detalles = data.detalles;
        })
        .finally(() => {
          this.loading = false;
        });
    },
    async loadDetails() {
      this.loading = true;
      await axios
        .get(`/${this.url_root}/detalle?${QueryString.stringify(this.detalle)}`)
        .then(({ data }) => {
          this.detalle.detalles = data.detalles;
        })
        .finally(() => {
          this.loading = false;
        });
    },
    save(action = "CREATE") {
      this.hideDetails = true;
      this.loading = true;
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
            this.hideDetails = false;
            this.errors = error.response.data.errors;
          }
        })
        .finally(() => {
          this.loading = false;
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
