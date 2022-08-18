<template>
  <v-dialog v-model="dialog" max-width="75rem">
    <v-card>
      <v-card-title>
        <span class="headline">{{ formTitle }}</span>
      </v-card-title>
      <v-card-text>
        <div class="row">
          <div class="col-md-6 col-lg-6">
            <div class="col-12">
              <div class="form-check form-check-inline">
                <input
                  v-model="detalle.input_type"
                  class="form-check-input"
                  type="radio"
                  id="inlineradiopecosa"
                  value="pecosa"
                />
                <label class="form-check-label" for="inlineradiopecosa"
                  >PECOSA</label
                >
              </div>
              <div class="form-check form-check-inline">
                <input
                  v-model="detalle.input_type"
                  class="form-check-input"
                  type="radio"
                  value="manual"
                  id="inlineradiomanual"
                />
                <label class="form-check-label" for="inlineradiomanual"
                  >MANUAL</label
                >
              </div>
            </div>
            <template v-if="detalle.input_type == 'pecosa'">
              <fieldset>
                <legend
                  style="
                    display: flex !important;
                    justify-content: space-around !important;
                  "
                >
                  INGRESO POR PECOSA
                </legend>
                <div class="row">
                  <div class="col-12">
                    <v-autocomplete
                      v-model="detalle.centro_costo"
                      :items="centroCostoInventories"
                      label="CENTRO COSTO"
                      dense
                      outlined
                      :error-messages="detalle.errors.getAll('centro_costo')"
                      :hide-details="!detalle.errors.has('centro_costo')"
                    >
                      <template v-slot:selection="{ item }">
                        <h4 class="red--text">{{ item.text }}</h4>
                      </template>
                      <template v-slot:item="{ item, attrs, on }">
                        <v-list-item
                          v-on="on"
                          v-bind="attrs"
                          dense
                          :disabled="false"
                        >
                          <v-list-item-content>
                            <v-list-item-title>
                              {{ item.text }}</v-list-item-title
                            >
                          </v-list-item-content>
                        </v-list-item>
                      </template>
                    </v-autocomplete>
                  </div>
                  <div class="col-12 col-md-6">
                    <v-text-field
                      v-model="detalle.ano_eje"
                      label="AÑO EJECUCIÓN"
                      outlined
                      dense
                      append-icon="mdi-calendar"
                      :error-messages="detalle.errors.getAll('ano_eje')"
                      :hide-details="!detalle.errors.has('ano_eje')"
                      @change="getCentrosCostoByYear()"
                    ></v-text-field>
                  </div>
                  <div class="col-12 col-md-6">
                    <v-text-field
                      v-model="detalle.pecosa"
                      label="PECOSA"
                      dense
                      outlined
                      :disabled="isNull(detalle.ano_eje)"
                      :error-messages="detalle.errors.getAll('pecosa')"
                      append-outer-icon="mdi-magnify"
                      v-on:keyup.enter="searchPecosa()"
                      @click:append-outer="searchPecosa()"
                      :hide-details="!detalle.errors.has('pecosa')"
                    ></v-text-field>
                  </div>
                </div>
              </fieldset>
            </template>
            <template v-else>
              <modal-item-list-manual
                @add="addNewListBien"
              ></modal-item-list-manual>
            </template>
            <template>
              <fieldset class="mt-5">
                <legend
                  style="
                    display: flex !important;
                    justify-content: space-around !important;
                  "
                >
                  INVENTARIO DONDE DESCARGAR
                </legend>
                <div class="row">
                  <div class="col-12">
                    <v-select
                      v-model="detalle.inventario_id"
                      :items="entriesInventories"
                      label="Inventario"
                      dense
                      outlined
                      :hide-details="!detalle.errors.has('inventario_id')"
                      :error-messages="detalle.errors.getAll('inventario_id')"
                    ></v-select>
                  </div>
                </div>
              </fieldset>
            </template>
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
        <v-btn
          color="success"
          @click="save()"
          :loading="loading"
          :disabled="detalle.detalles.length == 0"
        >
          <v-icon left>mdi-plus-box-outline</v-icon>
          GUARDAR
        </v-btn>
        <v-btn color="error" @click="closeForm()">CERRAR</v-btn>
      </v-card-actions>
    </v-card>
  </v-dialog>
</template>

<script>
import ModalItemListManual from "../../components/ModalItemListManual.vue";
import ModalItemSearch from "../../components/ModalPecosaSearch.vue";
export default {
  components: {
    ModalItemSearch,
    ModalItemListManual,
    //FormCentroCosto: () => import("./FormCentroCosto"),
  },
  data: () => ({
    url_root: "almacen/inventario/ingresos",
    dialog: false,
    action: "CREATE",
    item: null,
    loading: false,
    hideDetails: true,
    date: null,
    menu: false,
    toggle_exclusive: undefined,
    entriesInventories: new Array(),
    centroCostoInventories: new Array(),
    detalle: new Form({
      input_type: "pecosa",
      id: null,
      inventario_id: null,
      centro_costo: null,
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
        { text: `Codigo`, value: "codigo", sortable: false },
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
  },
  watch: {
    menu(val) {
      val && this.$nextTick(() => (this.$refs.picker.activePicker = "YEAR"));
    },
    "detalle.pecosa": {
      handler: function (val, oldVal) {
        this.detalle.detalles = [];
      },
    },
  },
  mounted() {
    this.initState();
    this.getCentrosCostoByYear();
  },
  methods: {
    async openForm(data) {
      this.detalle.clear();
      this.detalle.reset();
      this.action = data.action;
      this.item = data.item;
      if (data.item) {
        this.detalle.innerAssignForm(this.item);
        this.detalle.input_type = this.item.pecosa ? "pecosa" : "manual";
        this.loadDetails();
      }
      this.dialog = true;
    },
    addNewListBien(listBien) {
      this.detalle.detalles = listBien.map((x) => {
        let newBien = {
          CENTRO_COSTO: null,
          CLASE_BIEN: null,
          FAMILIA_BIEN: null,
          GRUPO_BIEN: null,
          ITEM_BIEN: null,
          NOMBRE_BIEN: null,
          TIPO_BIEN: null,
          ano_eje: null,
          cantidad: null,
          cantidad_sol: null,
          lote: null,
          nro_pedido: null,
          pecosa: null,
          precio: null,
          unidad_medida: null,
          fecha_vencimiento: null,
        };
        newBien.inner_assign(x);
        newBien.NOMBRE_BIEN = x.NOMBRE_ITEM;
        return newBien;
      });
    },
    saveYear(date) {
      this.$refs.menu.save(date);
      this.$refs.picker.activePicker = "YEAR";
      this.detalle.ano_eje = date.substr(0, 4);
      this.menu = false;
    },
    initState() {
      this.getResources();
      this.loading = false;
    },
    async getResources() {
      await axios.get(`/${this.url_root}/form-bien`).then(({ data }) => {
        this.entriesInventories = data.inventories;
      });
    },
    async getCentrosCostoByYear() {
      this.detalle.centro_costo = null;
      await axios
        .get(
          `/almacen/siga/centro-costo/search-by-year?year=${this.detalle.ano_eje}`
        )
        .then(({ data }) => {
          this.centroCostoInventories = data.centros_costo;
        });
    },
    async searchPecosa() {
      if (this.detalle.pecosa == null) {
        this.$store.dispatch("TOASTR_MESSAGE", {
          message: "INGRESE PECOSA",
          icon: "warning",
        });
        return false;
      }
      if (this.detalle.centro_costo == null) {
        this.$store.dispatch("TOASTR_MESSAGE", {
          message: "INGRESE CENTRO COSTO",
          icon: "warning",
        });
        return false;
      }
      this.loading = true;
      await this.detalle
        .get(
          `/almacen/pecosa/search/${this.detalle.ano_eje}/${this.detalle.pecosa}/${this.detalle.centro_costo}`
        )
        .then(({ data }) => {
          this.detalle.detalles = data.detalles;
          //this.detalle.centro_costo = data.centro_costo.CENTRO_COSTO;
        })
        .finally(() => {
          this.loading = false;
        });
    },
    async loadDetails() {
      this.loading = true;
      await axios
        .get(`/${this.url_root}/detalle`, { params: this.detalle.data() })
        .then(({ data }) => {
          this.detalle.detalles = data.detalles;
        })
        .finally(() => {
          this.loading = false;
        });
    },
    save() {
      this.hideDetails = true;
      this.loading = true;
      let url_action = `/${this.url_root}/detalle/${
        this.action == "CREATE" ? "store" : "update"
      }`;
      this.detalle
        .post(url_action)
        .then(({ data }) => {
          Toast.fire({
            icon: "success",
            title: data,
          });
          this.$emit("submit");
          this.loadDetails();
          this.detalle.reset();
          this.disableButtons.reset();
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
      this.dialog = false;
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
