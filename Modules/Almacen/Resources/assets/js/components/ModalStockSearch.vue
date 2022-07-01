<template>
  <v-dialog v-model="showModal" persistent max-width="80rem">
    <v-card>
      <v-card-title>
        <h6>BUSCAR STOCK DE ITEM</h6>
      </v-card-title>
      <v-card-text class="pb-0">
        <div class="row">
          <template v-if="InventarioId">
            <div class="col-md-3 py-1 px-1">
              <v-select
                v-model="searchValues.inventario_id"
                :items="entriesInv"
                label="INVENTARIO"
                disabled
                hide-details
                dense
                outlined
              ></v-select>
            </div>
          </template>
          <template v-if="centroCostoId">
            <div class="col-md-3 py-1 px-1">
              <v-select
                v-model="searchValues.centro_costo_id"
                :items="entriesCenCos"
                label="CENTRO COSTO"
                disabled
                hide-details
                dense
                outlined
              ></v-select>
            </div>
          </template>
          <div class="col-md-3 py-1 px-1">
            <v-text-field
              outlined
              dense
              hide-details
              clearable
              label="CODIGO DEL BIEN"
              v-model="searchValues.codigo_bien"
            >
            </v-text-field>
          </div>
          <div class="col-md-6 py-1 px-1">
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
          <div class="col-12 py-1 px-1 text-center">
            <v-btn color="primary" @click="getRecords()">BUSCAR</v-btn>
          </div>
        </div>
        <v-row>
          <v-col cols="12">
            <v-data-table
              :headers="headers"
              :items="records"
              :loading="loading_submit"
              loading-text="Consultando items..."
              class="elevation-1"
              disable-pagination
              :hide-default-footer="true"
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
        <v-row>
          <v-col cols="12">
            <div style="width='20rem;'">
              <v-pagination
                :disabled="loading_submit"
                @current-change="getRecords"
                @input="handlePageChange"
                v-model="pagination.current_page"
                :length="pagination.last_page"
                total-visible="7"
              ></v-pagination>
            </div>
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
    InventarioId: { type: Number },
    centroCostoId: { type: Number },
    url: { type: String },
    onlyWithStock: {type: Boolean, default: true }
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
      only_with_stock: true,
      codigo_bien: null,
      NOMBRE_ITEM: null,
    }),
    pagination: { per_page: 6 },
    pageSize: 6,
    pageSizes: [3, 6, 9],
    records: new Array(),
    headers: new Array(),
    footerProps: new Array(),
    reglaNull: new Array(),
    errors: new Array(),
  }),
  computed: {
    itemsFiltered() {
      return this.records.filter((entry) => {
        let pass = true;
        if (this.searchValues.NOMBRE_ITEM != null) {
          let target = entry.NOMBRE_ITEM.toUpperCase();
          let needle = this.searchValues.NOMBRE_ITEM.toUpperCase();
          pass = target.match(needle) != null;
        }
        return pass;
      });
    },
  },
  watch: {
    showModal(val) {
      if (val == true) {
        this.searchValues.reset();
        this.searchValues.inventario_id = this.InventarioId;
        this.searchValues.centro_costo_id = this.centroCostoId;
        this.searchValues.only_with_stock = this.onlyWithStock;
        this.getRecords();
      }
    },
  },
  mounted() {
    // Tabla
    this.headers = [
      { text: "Inventario", value: "inventario_text", sortable: "false" },
      { text: "CODIGO ITEM", value: "codigo_bien", sortable: "false" },
      { text: "NOMBRE ITEM", value: "NOMBRE_ITEM", sortable: "false" },
      { text: "UNI. MEDID.", value: "unidad_medida" },
      { text: "Stock", value: "cantidad" },
      { text: "Precio", value: "precio" },
      { text: "", value: "actions", sortable: false },
    ];

    this.footerProps = {
      "disable-items-per-page": true,
    };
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
      this.page = 1;
      this.totalPages = 0;
      this.items = [];
    },
    handlePageChange(value) {
      this.page = value;
      this.getRecords();
    },
    handlePageSizeChange(size) {
      this.pagination.per_page = size;
      this.pagination.current_page = 1;
      this.getRecords();
    },
    async getRecords() {
      this.loading_submit = true;
      this.records = [];
      await axios
        .get(
          `/almacen/saldos/search/records?${this.getQueryParameters()}`
        )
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
      if ("show_btns_in_select" in item) {
        target.show_btns = item.show_btns_in_select;
        delete target.show_btns_in_select;
      }
      this.$emit("update:return", new Form(target));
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
