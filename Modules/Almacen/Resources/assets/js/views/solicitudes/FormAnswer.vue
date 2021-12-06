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
              <div class="col-md-4 col-12">
                <v-select
                  hide-details
                  dense
                  outlined
                  :disabled="!is_create"
                  label="ESTADO"
                  :items="entriesEstadosSol"
                  v-model="form.estado_solicitud_id"
                >
                  <template v-slot:item="{ item, attrs, on }">
                    <v-list-item
                      v-on="on"
                      v-bind="attrs"
                      dense
                      :disabled="!item.is_option"
                    >
                      <v-list-item-content>
                        <v-list-item-title> {{ item.text }}</v-list-item-title>
                      </v-list-item-content>
                    </v-list-item>
                  </template>
                </v-select>
              </div>
              <div class="col-md-4 col-12">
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
              <div class="col-md-4 col-12">
                <v-text-field
                  dense
                  outlined
                  :disabled="!is_create"
                  v-model="form.nro_referencia"
                  :hide-details="!form.errors.has('nro_referencia')"
                  :error-messages="form.errors.getAll('nro_referencia')"
                >
                  <template slot="label">
                    <div class="red--text"><sup>*</sup>N° REFERENCIA</div>
                  </template>
                </v-text-field>
              </div>
              <div class="col-md-6 col-12">
                <v-select
                  v-model="form.centro_costo_requiere_id"
                  :items="entriesCentroCostoSol"
                  label="CENTRO COSTO SOLICITANTE"
                  hide-details
                  dense
                  outlined
                  disabled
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
                  disabled
                ></v-select>
              </div>
              <div class="col-12">
                <v-select
                  v-model="form.inventario_requerido_id"
                  :items="entriesInvFiltred"
                  :hide-details="!form.errors.has('inventario_requerido_id')"
                  dense
                  outlined
                  :disabled="!is_create"
                  :error-messages="
                    form.errors.getAll('inventario_requerido_id')
                  "
                >
                  <template slot="label">
                    <div class="red--text">
                      <sup>*</sup>INVENTARIO QUE DESCARGA
                    </div>
                  </template>
                </v-select>
              </div>
              <div class="col-12">
                <v-autocomplete
                  outlined
                  dense
                  :hide-details="!form.errors.has('empleado_responsable_id')"
                  label="RESPONSABLE DE RECEPCIONAR LOS BIENES"
                  v-model="form.empleado_responsable_id"
                  :items="entriesResponsables"
                  :error-messages="
                    form.errors.getAll('empleado_responsable_id')
                  "
                  clearable
                >
                </v-autocomplete>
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
                          rows="2"
                          outlined
                          disabled
                          v-model="form.descripcion_solicitud"
                        ></v-textarea>
                      </div>
                      <div class="col-12">
                        <v-textarea
                          label="DETALLE DE RESPUESTA"
                          hide-details
                          rows="2"
                          outlined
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
                  <template v-slot:item.precio="{ item }">
                    <div>S/.{{ item.precio }}</div>
                  </template>
                  <template v-slot:item.actions="{ item }">
                    <v-btn
                      icon
                      @click="checkAtion(item)"
                      :disabled="isNull(form.inventario_requerido_id)"
                    >
                      <v-icon color="success">
                        {{
                          `${
                            item.cantidad_solicitada == item.cantidad_atendida
                              ? "mdi-checkbox-marked-outline"
                              : "mdi-checkbox-blank-outline"
                          }`
                        }}
                      </v-icon>
                    </v-btn>
                    <v-btn
                      icon
                      @click="openAnswerForm(item)"
                      :disabled="
                        (is_create
                          ? !form.show_btns.answer
                          : !form.show_btns.editAnswer) ||
                        isNull(form.inventario_requerido_id)
                      "
                    >
                      <v-icon color="primary">
                        mdi-clipboard-list-outline
                      </v-icon>
                    </v-btn>
                  </template>
                </v-data-table>
              </div>
              <div class="col-12 text-right">
                <v-btn color="error" @click="closeForm()">CERRAR</v-btn>
                <v-btn
                  color="primary"
                  :loading="this.form.busy"
                  @click="save()"
                  :disabled="
                    is_create
                      ? !form.show_btns.answer
                      : !form.show_btns.editAnswer
                  "
                  >GUARDAR</v-btn
                >
              </div>
            </div>
          </div>
        </div>
      </v-card-text>
    </v-card>
    <form-cant-atendida
      :showModal.sync="showForm.answer"
      :valueReturn.sync="itemSelected"
    ></form-cant-atendida>
  </v-dialog>
</template>

<script>
import FormCantAtendida from "./FormCantAtendida.vue";
export default {
  props: {
    dialog: { type: Boolean, default: false },
    actions: { type: String, default: "CREATE" },
    item: { type: Object },
  },
  components: { FormCantAtendida },
  data: () => ({
    url_root: "almacen/solicitudes",
    lock: false,
    loading: false,
    toggle_exclusive: undefined,
    entriesInventories: new Array(),
    entriesCentroCostoSol: new Array(),
    entriesCentroCostoResp: new Array(),
    entriesEstadosSol: new Array(),
    entriesTiposSol: new Array(),
    entriesResponsables: new Array(),
    form: new Form({
      id: null,
      centro_costo_requiere_id: null,
      centro_costo_requerido_id: null,
      inventario_requiere_id: null,
      inventario_requerido_id: null,
      empleado_solicita_id: null,
      empleado_responde_id: null,
      empleado_responsable_id: null,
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
        answer: true,
        editAnswer: true,
      },
    }),
    showForm: {
      answer: false,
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
      cantidad_sobrante: 0,
      cantidad_faltante: 0,
      max_saldo: 0,
      precio: 0,
      id: null,
      detalles: [],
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
        ? "FORMULARIO RESPONDER SOLICITUD"
        : "FORMULARIO ACTUALIZAR RESPUESTA SOLICITUD";
    },
    is_create() {
      return this.actions === "CREATE";
    },
    entriesInvFiltred() {
      return this.entriesInventories.filter((element) => {
        return element.centro_coste_id == this.form.centro_costo_requerido_id;
      });
    },
    RespHeaders() {
      let header = [
        { text: `Bien`, value: "NOMBRE_ITEM", sortable: false },
        { text: `Stock`, value: "max_saldo", sortable: false },
        {
          text: "Solicitado",
          value: "cantidad_solicitada",
          sortable: false,
        },
        { text: "", value: "actions", sortable: false, width: "7rem" },
      ];
      header.splice(3, 0, {
        text: `Atendido`,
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
    dialog(val) {
      if (val) {
        this.form.innerAssignForm(this.item);
        this.form.estado_solicitud_id = 2;
      }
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
    "form.inventario_requerido_id": {
      handler: function (val, oldVal) {
        if (val != null) {
          this.loadDetails();
        }
      },
    },
    "itemSelected.cantidad_atendida": {
      handler: function (val, oldVal) {
        if (this.itemSelected.id != null) {
          let item = this.form.detalles.find(
            (element) => element.id == this.itemSelected.id
          );
          item.cantidad_atendida = this.itemSelected.cantidad_atendida;
          item.detalles = this.itemSelected.detalles;
        }
      },
    },
  },
  mounted() {
    this.getResources();
  },
  methods: {
    openAnswerForm(item) {
      this.showForm.answer = true;
      this.itemSelected.innerAssignForm(item);
    },
    checkAtion(item) {
      if (
        item.cantidad_atendida != item.cantidad_solicitada &&
        item.detalles.length == 0
      ) {
        item.cantidad_atendida = item.cantidad_solicitada;
      } else {
        item.cantidad_atendida = item.detalles.sum("cantidad_atendida");
      }
    },
    async getResources() {
      await axios.get(`/${this.url_root}/form-sol`).then(({ data }) => {
        this.entriesInventories = data.inventories;
        this.entriesCentroCostoSol = data.centro_costo_resp;
        this.entriesCentroCostoResp = data.centro_costo_resp;
        this.entriesEstadosSol = data.estados_sol;
        this.entriesTiposSol = data.tipos_sol;
        this.entriesResponsables = data.responsables;
      });
    },
    async loadDetails(inv_id = null) {
      this.loading = true;
      await axios
        .get(
          `/${this.url_root}/detalle?id=${this.form.id}${
            inv_id ? "&inventario_requerido_id=" + inv_id : ""
          }`
        )
        .then(({ data }) => {
          this.form.detalles = data.detalles;
        });
      this.loading = false;
    },
    save() {
      let url_action = `/${this.url_root}/respuesta/${
        this.is_create ? "store" : "update"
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
            this.dialogState = false;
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
