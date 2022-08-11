<template>
  <v-dialog v-model="showModal" persistent max-width="80rem">
    <v-card>
      <v-card-title>
        <h6>DETALLES DE MOVIMIENTO</h6>
      </v-card-title>
      <v-card-text class="pb-0">
        <div class="row">
          <div class="col-12 col-md-6">
            <v-simple-table>
              <template v-slot:default>
                <tbody>
                  <tr>
                    <td class="text-left">Estado</td>
                    <td>
                      <v-chip label outlined :color="item.estado.color" small>
                        {{ item.estado.nombre }}
                      </v-chip>
                    </td>
                  </tr>
                  <tr>
                    <td class="text-left">Origen</td>
                    <td>{{ item.origen_text }}</td>
                  </tr>
                  <tr>
                    <td class="text-left">Destino</td>
                    <td>{{ item.destino_text }}</td>
                  </tr>
                  <tr>
                    <td class="text-left">Tip. Mov.</td>
                    <td>{{ item.tipo_movimiento_text }}</td>
                  </tr>
                  <tr>
                    <td class="text-left">Concepto</td>
                    <td>{{ item.tipo_concepto.nombre }}</td>
                  </tr>
                  <tr>
                    <td class="text-left">Documento</td>
                    <td>{{ item.tipo_documento.nombre }}</td>
                  </tr>
                  <tr>
                    <td class="text-left">N° Doc.</td>
                    <td>{{ item.codigo_documento }}</td>
                  </tr>
                  <tr>
                    <td class="text-left">Realizó Ope.</td>
                    <td>{{ item.empleado_full_name }}</td>
                  </tr>
                  <tr>
                    <td class="text-left">Responsable</td>
                    <td>{{ item.emp_responsable_full_name }}</td>
                  </tr>
                  <tr>
                    <td class="text-left">Detalle</td>
                    <td>{{ item.descripcion }}</td>
                  </tr>
                </tbody>
              </template>
            </v-simple-table>
          </div>
          <v-col cols="12 col-md-6">
            <div class="row">
              <div class="col-12">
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
                    <v-btn
                      color="primary"
                      fab
                      x-small
                      dark
                      @click="addItem(item)"
                    >
                      <v-icon>mdi-plus</v-icon>
                    </v-btn>
                  </template>
                </v-data-table>
              </div>
              <div class="col-12">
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
              </div>
            </div>
          </v-col>
        </div>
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
    item: { type: Object },
    url: { type: String },
    //filtersAvailable: { type: Array, required: false, default: () => Array('inventario','centro_costo','nombre_item') },
  },
  data: () => ({
    page: 1,
    totalPages: 0,
    loading_submit: false,
    entriesInv: new Array(),
    entriesCenCos: new Array(),
    pagination: { per_page: 6 },
    pageSize: 6,
    pageSizes: [3, 6, 9],
    records: new Array(),
    headers: new Array(),
    footerProps: new Array(),
    reglaNull: new Array(),
    errors: new Array(),
  }),
  computed: {},
  watch: {
    showModal(val) {
      if (val == true) {
        this.getRecords();
      }
    },
  },
  mounted() {
    // Tabla
    this.headers = [
      {
        text: "NOMBRE ITEM",
        value: "NOMBRE_ITEM",
        sortable: "false",
        width: "50%",
      },
      { text: "UNI. MEDID.", value: "unidad_medida", width: "20%" },
      { text: "Stock", value: "cantidad", width: "15%" },
      { text: "Precio", value: "precio", width: "15%" },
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
      this.records = [];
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
        .get(`/${this.url}/detalle/${this.item.id}`)
        .then(({ data }) => {
          this.records = data.detalles;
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
