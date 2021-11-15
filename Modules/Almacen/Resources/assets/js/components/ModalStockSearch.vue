<template>
  <v-dialog v-model="showModal" persistent max-width="900px">
    <v-card>
      <v-card-title>
        <h6>Buscar Item</h6>
      </v-card-title>
      <v-card-text class="pb-0">
        <div class="row">
          <div class="col-12 py-1 px-1">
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
          <div class="col-12 py-1 px-1">
            <v-autocomplete
              outlined
              dense
              hide-details
              clearable
              label="GRUPO BIEN"
              @change="getClases()"
              v-model="searchValues.GRUPO_BIEN"
              :items="entriesGrupos"
            >
            </v-autocomplete>
          </div>
          <div class="col-12 py-1 px-1">
            <v-autocomplete
              outlined
              dense
              hide-details
              clearable
              @change="getFamilias()"
              label="CLASE BIEN"
              v-model="searchValues.CLASE_BIEN"
              :items="entriesClases"
            >
            </v-autocomplete>
          </div>
          <div class="col-12 py-1 px-1">
            <v-autocomplete
              outlined
              dense
              hide-details
              clearable
              label="FAMILIA BIEN"
              v-model="searchValues.FAMILIA_BIEN"
              :items="entriesFamilias"
            >
            </v-autocomplete>
          </div>
          <div class="col-12 py-1 px-1">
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
              <template v-slot:item.codigo="{ item }">
                {{
                  `${item.GRUPO_BIEN}.${item.CLASE_BIEN}.${item.FAMILIA_BIEN}.${item.ITEM_BIEN}`
                }}
              </template>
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
    url: { type: String },
  },
  data: () => ({
    page: 1,
    totalPages: 0,
    loading_submit: false,
    entriesInv: new Array(),
    searchValues: new Form({
      inventario_id: null,
      TIPO_BIEN: "B",
      GRUPO_BIEN: null,
      CLASE_BIEN: null,
      FAMILIA_BIEN: null,
      NOMBRE_ITEM: null,
    }),
    pagination: { per_page: 6 },
    pageSize: 6,
    pageSizes: [3, 6, 9],
    records: new Array(),
    entriesGrupos: new Array(),
    entriesClases: new Array(),
    entriesFamilias: new Array(),
    entriesItems: new Array(),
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
        this.getRecords();
      }
    },
    "searchValues.GRUPO_BIEN": {
      handler: function (val, oldVal) {
        Object.assign(this.searchValues, { CLASE_BIEN: null });
      },
    },
    "searchValues.CLASE_BIEN": {
      handler: function (val, oldVal) {
        Object.assign(this.searchValues, { FAMILIA_BIEN: null });
      },
    },
    "searchValues.FAMILIA_BIEN": {
      handler: function (val, oldVal) {
        Object.assign(this.searchValues, { ITEM_BIEN: null });
      },
    },
  },
  mounted() {
    // Tabla
    this.headers = [
      { text: "CODIGO", value: "codigo", sortable: "false" },
      { text: "NOMBRE ITEM", value: "NOMBRE_ITEM", sortable: "false" },
      { text: "UNI. MEDID.", value: "unidad_medida" },
      { text: "Saldo", value: "cantidad" },
      { text: "Precio", value: "precio" },
      { text: "", value: "actions", sortable: false },
    ];

    this.footerProps = {
      "disable-items-per-page": true,
    };
    this.getGrupos();
    this.getResources();
  },
  methods: {
    async getResources() {
      await axios.get(`/${this.url}/form-means`).then(({ data }) => {
        this.entriesInv = data.inventario_origen;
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
    async getGrupos() {
      await axios.get(`/almacen/siga/grupos`).then((response) => {
        this.entriesGrupos = response.data.grupos;
      });
    },
    async getClases() {
      await axios
        .get(`/almacen/siga/clases/${this.searchValues.GRUPO_BIEN}`)
        .then((response) => {
          this.entriesClases = response.data.clases;
        });
    },
    async getFamilias() {
      await axios
        .get(
          `/almacen/siga/familias/${this.searchValues.GRUPO_BIEN}/${this.searchValues.CLASE_BIEN}`
        )
        .then((response) => {
          this.entriesFamilias = response.data.familias;
        });
    },
    async getRecords() {
      this.loading_submit = true;
      await axios
        .get(
          `/almacen/saldos/by-inventario/records?${this.getQueryParameters()}`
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
