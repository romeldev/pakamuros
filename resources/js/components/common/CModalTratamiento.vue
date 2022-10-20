<template>
  <v-row justify="center">
    <v-dialog v-model="showModal" persistent :max-width="dialogWidth">
      <v-card>
        <v-card-title>
          <h6>BUSCAR TRATAMIENTO</h6>
        </v-card-title>
        <v-card-text class="pb-0">
          <div class="row">
            <div class="col-md-3">
              <v-select
                dense
                outlined
                label="Tip. Busq. Diagnóstico"
                v-model="tipBusqueda"
                hide-details
                :items="tiposBusquedas"
                persistent-hint
              ></v-select>
            </div>
            <div class="col-md-9">
              <v-text-field
                dense
                outlined
                :error-messages="errors.IdPaciente"
                :rules="reglaNull"
                v-model="valorBusqueda"
                append-icon="mdi-magnify"
                hide-details
                @click:append="getRecordsByFilter(true)"
                v-on:keyup.enter="getRecordsByFilter(true)"
              ></v-text-field>
            </div>
          </div>

          <v-data-table
            :headers="headers"
            :items="items"
            :loading="loading"
            loading-text="Consultando..."
            class="elevation-1"
            disable-pagination
            dense
            :hide-default-footer="true"
          >
            <template v-slot:item.actions="{ item }">
              <v-btn color="primary" fab x-small dark @click="addItem(item)">
                <v-icon>mdi-plus</v-icon>
              </v-btn>
            </template>
          </v-data-table>
          <v-row>
            <v-col cols="4" sm="3">
              <v-select
                v-model="pagination.per_page"
                :items="pageSizes"
                label="Elementos por página"
                @change="handlePageSizeChange"
              ></v-select>
            </v-col>

            <v-col cols="12" sm="9">
              <v-pagination
                v-model="pagination.current_page"
                :length="pagination.last_page"
                total-visible="7"
                next-icon="mdi-menu-right"
                prev-icon="mdi-menu-left"
                @input="handlePageChange"
                class="align-content-end"
              ></v-pagination>
            </v-col>
          </v-row>
        </v-card-text>
        <v-card-actions>
          <v-spacer></v-spacer>
          <v-btn color="blue darken-1" text @click="close()"> Cerrar</v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>
  </v-row>
</template>

<script>
export default {
  props: {
    apiResource: { type: String, default: "common" },
    metaService: { type: String, default: "getTratamientos" },
    dialogWidth: { type: String, default: "80rem" },
  },
  data: () => ({
    page: 1,
    totalPages: 0,
    loading: false,
    pagination: { per_page: 6 },
    pageSizes: [6, 9, 15],
    items: [],
    headers: [],
    footerProps: [],
    tipBusqueda: null,
    tiposBusquedas: [],
    valorBusqueda: null,
    showModal: false,
    reglaNull: [],
    errors: [],
  }),
  watch: {
    showModal(val) {
      if (val == true) {
        this.valorBusqueda = null;
        this.tipBusqueda = "Nombre";
      }
    },
  },
  mounted() {
    // Combo
    this.tiposBusquedas = [
      { value: "Codigo", text: "CODIGO" },
      { value: "Nombre", text: "NOMBRE" },
    ];

    // Tabla
    this.headers = [
      {
        text: "Código",
        align: "start",
        sortable: false,
        value: "Codigo",
        width: "5rem"
      },
      { text: "Nombre", value: "Nombre" },
      { text: "", value: "actions", sortable: false, width: "5rem" },
    ];

    this.footerProps = {
      "disable-items-per-page": true,
    };
  },
  methods: {
    initialForm() {
      this.items = [];
      this.pagination = { per_page: 6 };
    },
    async handlePageChange(value) {
      this.page = value;
      await this.getRecordsByFilter();
    },
    async handlePageSizeChange(size) {
      this.pagination.per_page = size;
      this.pagination.current_page = 1;
      await this.getRecordsByFilter();
    },
    async getRecordsByFilter(newSearch = false) {
      if (newSearch) {
        this.pagination.current_page = 1;
      }
      this.loading = await true;
      await this.getRecords();
      this.loading = await false;
    },
    getRecords() {
      return new Form()
        .get(`${this.apiResource}?${this.getQueryParameters()}`)
        .then(({ data }) => {
          this.items = data.data;
          this.pagination = data.meta;
          this.pagination.per_page = parseInt(data.meta.per_page);
          this.loading = false;
        });
    },
    getQueryParameters() {
      return QueryString.stringify({
        page: this.pagination.current_page,
        per_page: this.pagination.per_page,
        tipBusqueda: this.tipBusqueda,
        valorBusqueda: this.valorBusqueda,
        service: this.metaService,
      });
    },
    openModal() {
      this.initialForm();
      this.showModal = true;
    },
    addItem(item) {
      this.$emit("selected", item);
      this.close();
    },
    close() {
      this.showModal = false;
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
