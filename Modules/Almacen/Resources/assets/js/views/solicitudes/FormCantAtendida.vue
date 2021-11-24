<template>
  <v-dialog v-model="dialogState" persistent max-width="80rem">
    <v-card>
      <v-card-title>
        <h6>DETALLE DE BIEN SOLICITADO:</h6>
      </v-card-title>
      <v-card-text class="pb-0">
        <div class="row">
          <div class="col-12 col-md-6">
            <div class="row">
              <div class="col-12">
                <v-text-field
                  outlined
                  dense
                  hide-details
                  block
                  color="primary"
                  label="NOMBRE DEL BIEN"
                  disabled
                  v-model="form.NOMBRE_ITEM"
                >
                </v-text-field>
              </div>
              <div class="col-6 col-md-4">
                <v-text-field
                  outlined
                  dense
                  hide-details
                  block
                  color="primary"
                  label="STOCK"
                  disabled
                  v-model="form.max_saldo"
                >
                </v-text-field>
              </div>
              <div class="col-6 col-md-4">
                <v-text-field
                  outlined
                  dense
                  hide-details
                  block
                  color="primary"
                  label="SOLICITADO"
                  disabled
                  v-model="form.cantidad_solicitada"
                >
                </v-text-field>
              </div>
              <div class="col-6 col-md-4">
                <v-text-field
                  outlined
                  dense
                  hide-details
                  type="number"
                  block
                  color="primary"
                  disabled
                  label="ATENDIDO"
                  v-model="form.cantidad_atendida"
                >
                </v-text-field>
              </div>
              <div class="col-6 col-md-4">
                <v-text-field
                  outlined
                  dense
                  hide-details
                  type="number"
                  block
                  color="primary"
                  label="NUEVO INGRESO"
                  v-model="detalle.cantidad_atendida"
                >
                </v-text-field>
              </div>
              <div class="col-6 col-md-4">
                <v-btn color="primary" @click="addItem()"
                  >CARGAR ATENCIÓN</v-btn
                >
              </div>
            </div>
          </div>
          <div class="col-12 col-md-6">
            <div class="row">
              <div class="col-12">
                <v-data-table
                  dense
                  :headers="headers"
                  :items="form.detalles"
                  :loading="loading_submit"
                  loading-text="Consultando items..."
                  class="elevation-1"
                  :footer-props="{
                    'items-per-page-options': [5],
                  }"
                  :items-per-page="5"
                >
                  <template v-slot:item.precio="{ item }">
                    S/.{{ item.precio }}
                  </template>
                  <template v-slot:item.actions="{ item, index }">
                    <v-btn
                      color="error"
                      fab
                      v-if="isNull(item.id)"
                      x-small
                      dark
                      @click="removeItem(index)"
                    >
                      <v-icon>mdi-minus</v-icon>
                    </v-btn>
                  </template>
                </v-data-table>
              </div>
            </div>
          </div>
        </div>
      </v-card-text>
      <v-card-actions>
        <v-spacer></v-spacer>
        <v-btn color="error" @click="close()" :loading="loading_submit">
          Cerrar
        </v-btn>
      </v-card-actions>
    </v-card>
  </v-dialog>
</template>

<script>
import ConsolidadoMensualPacienteVue from "../../../../../../../resources/js/views/laboratorio/reportes/ConsolidadoMensualPaciente.vue";
export default {
  props: {
    showModal: { type: Boolean, default: false },
    valueReturn: { type: Object },
    url: { type: String },
    //filtersAvailable: { type: Array, required: false, default: () => Array('inventario','centro_costo','nombre_item') },
  },
  data: () => ({
    page: 1,
    totalPages: 0,
    loading_submit: false,
    entriesInv: new Array(),
    entriesCenCos: new Array(),
    form: new Form({
      id: null,
      solicitud_id: null,
      NOMBRE_ITEM: null,
      cantidad_atendida: 0,
      cantidad_solicitada: 0,
      cantidad_sobrante: 0,
      cantidad_faltante: 0,
      max_saldo: 0,
      precio: 0,
      show_btns: {
        edit: false,
        delete: false,
      },
      detalles: [],
    }),
    detalle: new Form({
      id: null,
      solicitud_detalle_id: null,
      cantidad_atendida: 0,
      created_at: null,
      precio: 0,
      show_btns: {
        edit: false,
        delete: false,
      },
    }),
    records: new Array(),
    headers: new Array(),
    footerProps: new Array(),
    reglaNull: new Array(),
    errors: new Array(),
  }),
  computed: {
    nombre() {
      return this.valueReturn.NOMBRE_ITEM;
    },
    totalAtendido() {
      return this.form.detalles.sum("cantidad_atendida");
    },
    dialogState: {
      get() {
        return this.showModal;
      },
      set(val) {
        if (val === false) {
          this.errors = [];
        }
        this.$emit("update:showModal", val);
      },
    },
  },
  watch: {
    showModal(val) {
      if (val) {
        this.form.innerAssignForm(this.valueReturn);
        this.detalle.solicitud_detalle_id = this.form.id;
        this.detalle.precio = this.form.precio;
      }
    },
    "form.cantidad_atendida": {
      handler(val, oldVal) {},
    },
  },
  mounted() {
    // Tabla
    this.headers = [
      { text: "Atendido", value: "cantidad_atendida", sortable: "false" },
      { text: "Precio", value: "precio", sortable: "false" },
      { text: "F. Registro", value: "created_at" },
      { text: "", value: "actions", sortable: false },
    ];
    this.getResources();
  },
  methods: {
    async getResources() {
      await axios.get(`/almacen/inventarios/select-all`).then(({ data }) => {
        this.entriesInv = data.inventarios;
      });
      await axios.get(`/almacen/centro-costo/select-all`).then(({ data }) => {
        this.entriesCenCos = data.centros_costo;
      });
    },
    initialForm() {
      this.form.reset();
    },
    async getRecords() {
      this.loading_submit = true;
      await axios
        .get(`/almacen/saldos/search/records?${this.getQueryParameters()}`)
        .then(({ data }) => {
          this.records = data.data;
          this.pagination = data;
          this.pagination.per_page = parseInt(data.per_page);
        });
      this.loading_submit = false;
    },
    getQueryParameters() {
      return QueryString.stringify({
        page: this.pagination.current_page,
        per_page: this.pagination.per_page,
        ...this.searchValues,
      });
    },
    addItem() {
      let tempForm = Object.assign({}, this.form.data());
      let tempCantAtem = this.detalle.cantidad_atendida;
      let tempTotalAten =
        parseFloat(this.detalle.cantidad_atendida) + this.totalAtendido;
      this.detalle.created_at = Moment(new Date()).format("DD-MM-YYYY HH:mm");
      if (
        tempCantAtem > 0 &&
        tempTotalAten <= tempForm.cantidad_solicitada &&
        tempForm.cantidad_atendida != tempForm.cantidad_solicitada
      ) {
        tempForm.detalles.push(Object.assign({}, this.detalle.data()));
        tempForm.cantidad_atendida = tempTotalAten;
        this.detalle.cantidad_atendida = 0;
        this.form.innerAssignForm(tempForm);
        this.$emit("update:valueReturn", this.form);
      } else {
        window.alert("CANTIDAD NO VALIDA");
      }
    },
    removeItem(index) {
      if (index != -1) {
        this.form.detalles.splice(index, 1);
        this.form.cantidad_atendida = this.totalAtendido;
        this.$emit("update:valueReturn", this.form);
      }
    },
    close() {
      this.dialogState = false;
      this.initialForm();
    },
    swalMessage(message, title = "Advertencia!", icon = "warning") {
      Swal.fire({
        title: title,
        text: message,
        icon: icon,
        confirmButtonText: "Ok",
      });
    },
  },
};
</script>

<style>
</style>
