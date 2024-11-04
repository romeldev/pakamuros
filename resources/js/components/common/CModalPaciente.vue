<template>
    <v-dialog v-model="showModal" persistent :max-width="dialogWidth">
      <v-card>
        <v-card-title>
          <h6>Buscar paciente</h6>
        </v-card-title>
        <v-card-text class="pb-0">
          <v-row>
            <v-col cols="5" class="py-0">
              <v-select
                dense
                filled
                label="Tipo Busqueda Paciente"
                v-model="tipBusSelecPac"
                :items="tiposBusquedasPac"
                item-value="id"
                item-text="nombre"
                persistent-hint
                class="pr-4"
              ></v-select>
            </v-col>
            <v-col cols="5" class="py-0">
              <v-text-field
                ref="paciente_input_buscar"
                :error-messages="errors.IdPaciente"
                :rules="reglaNull"
                v-model="paramBusPac"
                v-on:keyup.enter="getRecordsByFilter(true)"
              ></v-text-field>
            </v-col>
            <v-col cols="2">
              <v-btn
                color="primary"
                block
                dark
                class="align-content-end"
                @click="getRecordsByFilter(true)"
              >
                <span class="fa fa-search"></span>
              </v-btn>
            </v-col>
          </v-row>

          <v-data-table
            :headers="headers"
            :items="items"
            :loading="loading"
            loading-text="Consultando pacientes..."
            class="elevation-1"
            disable-pagination
            :hide-default-footer="true"
          >
            <template v-slot:[`item.ApellidosNombres`]="{ item }">
              {{ item.ApellidosNombres | capitalize}}
            </template>
            <template v-slot:item.actions="{ item }">
              <v-btn
                color="primary"
                fab
                x-small
                dark
                @click="addPaciente(item)"
              >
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
</template>

<script>
export default {
  props: {
    apiResource: { type: String, default: "common" },
    metaService: { type: String, default: "getPacientes" },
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
    tipBusSelecPac: {},
    tiposBusquedasPac: [],
    paramBusPac: "",
    showModal: false,
    reglaNull: [],
    errors: [],
  }),
  mounted() {
    // Combo
    this.tiposBusquedasPac = [
      { id: "NroHistoriaClinica", nombre: "N° Archivo" },
      { id: "NroDocumento", nombre: "N° Historia Clínica" },
      { id: "ApeNom", nombre: "Apellidos y nombres" },
      { id: "IdPaciente", nombre: "ID de Paciente" },
    ];

    // Opcion seleccionada del combo
    this.tipBusSelecPac = "ApeNom";

    // Tabla
    this.headers = [
      {
        text: "Id",
        align: "start",
        sortable: false,
        value: "IdPaciente",
      },
      { text: "Apellidos y Nombres", value: "ApellidosNombres" },
      { text: "N° Historia Clínica", value: "NroDocumento" },
      { text: "N° Archivo", value: "NroHistoriaClinica" },
      { text: "", value: "actions", sortable: false, width: "5rem"},
    ];

    this.footerProps = {
      "disable-items-per-page": true,
    };
  },
  methods: {
    initialForm() {
      this.items = [];
      this.paramBusPac = "";
      this.tipBusSelecPac = "ApeNom";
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
        .get(`/${this.apiResource}?${this.getQueryParameters()}`)
        .then(({ data }) => {
          if (data.data.length == 1) {
            this.addPaciente(data.data[0]);
          }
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
        tipo: this.tipBusSelecPac,
        parametro: this.paramBusPac,
        service: this.metaService,
      });
    },
    openModal(data) {
      this.initialForm();
      if (data && data.filter) {
        this.tipBusSelecPac = data.filter.type;
        this.paramBusPac = data.filter.parameter;
        this.getRecordsByFilter(true);
      }
      this.showModal = true;
    },
    addPaciente(item) {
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
