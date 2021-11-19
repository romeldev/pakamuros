<template>
  <v-dialog v-model="showModal" persistent max-width="80rem">
    <v-card>
      <v-card-title>
        <h6>DETALLE DE BIEN SOLICITADO: {{nombre}}</h6>
      </v-card-title>
      <v-card-text class="pb-0">
        <div class="row">
          <div class="col-12 col-md-6 py-1 px-1">
            <v-text-field
              outlined
              dense
              hide-details
              clearable
              label="NOMBRE DEL BIEN"
              v-model="searchValues.NOMBRE_ITEM"
            >
            </v-text-field>
          </div>
        </div>
        <v-row>
          <v-col cols="12">
            <v-data-table
              dense
              :headers="headers"
              :items="records"
              :loading="loading_submit"
              loading-text="Consultando items..."
              class="elevation-1"
              :footer-props="{
                'items-per-page-options': [5],
              }"
              :items-per-page="5"
            >
              <template v-slot:item.unidad_medida="{ item }">
                {{
                  `${
                    item.bien.unidad_medida != null
                      ? item.bien.unidad_medida.ABREVIATURA
                      : ""
                  }`
                }}
              </template>
              <template v-slot:item.precio="{ item }">
                S/.{{ item.precio }}
              </template>
              <template v-slot:item.actions="{ item }">
                <v-btn color="primary" fab x-small dark @click="addItem(item)">
                  <v-icon>mdi-plus</v-icon>
                </v-btn>
              </template>
            </v-data-table>
          </v-col>
        </v-row>
      </v-card-text>
      <v-card-actions>
        <v-spacer></v-spacer>
        <v-btn color="error" @click="close()" :loading="loading_submit">
          Cerrar</v-btn
        >
      </v-card-actions>
    </v-card>
  </v-dialog>
</template>

<script>
export default {
  props: {
    showModal: { type: Boolean, default: false },
    return: { type: Object },
    url: { type: String },
    //filtersAvailable: { type: Array, required: false, default: () => Array('inventario','centro_costo','nombre_item') },
  },
  data: () => ({
    page: 1,
    totalPages: 0,
    loading_submit: false,
    entriesInv: new Array(),
    entriesCenCos: new Array(),
    searchValues: new Form({
      inventario_id: null,
      centro_costo_id: null,
      NOMBRE_ITEM: null,
    }),
    records: new Array(),
    headers: new Array(),
    footerProps: new Array(),
    reglaNull: new Array(),
    errors: new Array(),
  }),
  computed: {
    nombre() {
       return this.return.NOMBRE_ITEM;
    },
  },
  watch: {
    showModal(val) {
      if (val == true) {
        this.searchValues.reset();
      }
    },
  },
  mounted() {
    // Tabla
    this.headers = [
      { text: "Inventario", value: "inventario_text", sortable: "false" },
      { text: "NOMBRE ITEM", value: "NOMBRE_ITEM", sortable: "false" },
      { text: "UNI. MEDID.", value: "unidad_medida" },
      { text: "Stock", value: "cantidad" },
      { text: "Precio", value: "precio" },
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
    initialForm() {},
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
    addItem(item) {
      let target = Object.assign({}, this.return);
      target.inner_assign(item);
      target.cantidad = 1;
      if ("show_btns_in_select" in target) {
        target.show_btns = target.show_btns_in_select;
        delete target.show_btns_in_select;
      }
      if (this.return.constructor.name === "Form") {
        this.$emit("update:return", new Form(target));
      } else {
        this.$emit("update:return", target);
      }
      this.close();
    },
    close() {
      this.$emit("update:showModal", false);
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
