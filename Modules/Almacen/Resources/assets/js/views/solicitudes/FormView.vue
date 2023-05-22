<template>
  <v-dialog v-model="dialogState" max-width="80rem">
    <v-card>
      <v-card-title>
        <span class="headline">{{ formTitle }}</span>
      </v-card-title>
      <v-card-text>
        <div class="row">
          <div class="col-md-6 col-lg-6">
            <v-simple-table>
              <template v-slot:default>
                <tbody>
                  <tr>
                    <td class="text-left">Estado</td>
                    <td>
                      <v-chip
                        small
                        outlined
                        label
                        :color="item.estado_solicitud.color"
                      >
                        <v-avatar left>
                          <v-icon>{{ item.estado_solicitud.icon }}</v-icon>
                        </v-avatar>
                        {{ item.estado_solicitud.nombre }}
                      </v-chip>
                    </td>
                  </tr>
                  <tr>
                    <td class="text-left">TIPO</td>
                    <td>{{ item.tipo_solicitud.nombre }}</td>
                  </tr>
                  <tr>
                    <td class="text-left">N° REFERENCIA</td>
                    <td>{{ item.nro_referencia }}</td>
                  </tr>
                  <tr>
                    <td class="text-left">CENTRO COSTO SOLICITANTE</td>
                    <td>{{ item.centro_costo_solicita.nombre }}</td>
                  </tr>
                  <tr>
                    <td class="text-left">CENTRO COSTO SOLICITADO</td>
                    <td>{{ item.centro_costo_solicitado.nombre }}</td>
                  </tr>
                  <tr>
                    <td class="text-left">INVENTARIO REQUIERE</td>
                    <td>{{ item.inv_requiere_text }}</td>
                  </tr>
                  <tr>
                    <td class="text-left">INVENTARIO REQUERIDO</td>
                    <td>{{ item.inv_requerido_text }}</td>
                  </tr>
                  <tr>
                    <td class="text-left">EMPLEADO SOLICITA</td>
                    <td>{{ item.emp_solicita_text }}</td>
                  </tr>
                  <tr>
                    <td class="text-left">EMPLEADO RESPONDE</td>
                    <td>{{ item.emp_responde_text }}</td>
                  </tr>
                  <tr>
                    <td class="text-left">DETALLE DE SOLICITUD</td>
                    <td>{{ item.descripcion_solicitud }}</td>
                  </tr>
                  <tr>
                    <td class="text-left">DETALLE DE RESPUESTA</td>
                    <td>{{ item.descripcion_respuesta }}</td>
                  </tr>
                </tbody>
              </template>
            </v-simple-table>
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
                    <v-btn icon>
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
                    <v-btn icon @click="openAnswerForm(item)">
                      <v-icon color="primary">
                        mdi-clipboard-list-outline
                      </v-icon>
                    </v-btn>
                  </template>
                </v-data-table>
              </div>
              <div class="col-12 text-right">
                <v-btn color="error" @click="closeForm()">CERRAR</v-btn>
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
        : "DETALLES DE SOLICITUD";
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
    async getResources() {
      await axios.get(`/${this.url_root}/form-sol`).then(({ data }) => {
        this.entriesInventories = data.inventories;
        this.entriesCentroCostoSol = data.centro_costo_resp;
        this.entriesCentroCostoResp = data.centro_costo_resp;
        this.entriesEstadosSol = data.estados_sol;
        this.entriesTiposSol = data.tipos_sol;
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
