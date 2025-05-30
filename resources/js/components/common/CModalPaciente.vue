<template>
    <v-dialog v-model="showModal" persistent scrollable :fullscreen="$vuetify.breakpoint.smAndDown" :max-width="dialogWidth">
      <v-card>
        <v-card-title>
          <v-icon left>mdi-account-search</v-icon>
                BUSCAR PACIENTE
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
        </v-card-title>
        <v-divider class="ma-0 mb-2"></v-divider>
                <v-card-text class="pt-3">
          <v-row dense>
            <v-col cols="12" sm="4" md="4">
              <v-select
                dense outlined
                label="Filtro"
                v-model="tipBusSelecPac"
                :items="tiposBusquedasPac"
                item-value="id"
                item-text="nombre"
                hide-details="auto"
                persistent-hint
              ></v-select>
            </v-col>
            <v-col cols="10" sm="5" md="5">
              <v-text-field outlined dense clearable
                label="Buscar" hide-details="auto"
                ref="paciente_input_buscar"
                :error-messages="errors.IdPaciente"
                :rules="reglaNull"
                v-model="paramBusPac"
                v-on:keyup.enter="getRecordsByFilter(true)"
              ></v-text-field>
            </v-col>
            <v-col cols="2" md="2" sm="2" class="text-left">
                    <v-btn fab small class="primary" @click="getRecordsByFilter(true)"><v-icon>mdi-magnify</v-icon></v-btn>
                </v-col>
            <v-col cols="12">
              <v-data-table
                :headers="headers"
                :items="items" dense
                :loading="loading"
                loading-text="Consultando pacientes..."
                class="elevation-2 rounded mt-2 mb-2"
                disable-pagination disable-sort
                :hide-default-footer="true"
              >
                <template v-slot:[`item.ApellidosNombres`]="{ item }">
                  {{ item.ApellidosNombres | capitalize}}
                </template>
                <template v-slot:item.actions="{ item }">
                  <v-btn style="width: 24px; height: 24px;" fab dark color="primary"
                    @click="addPaciente(item)"
                  >
                    <v-icon small>mdi-plus</v-icon>
                  </v-btn>
                </template>
              </v-data-table>
            </v-col>
            <v-col cols="12" sm="2">
              <v-select
                v-model="pagination.per_page"
                :items="pageSizes" dense outlined
                label="Ítems por página" hide-details="auto"
                @change="handlePageSizeChange"
              ></v-select>
            </v-col>

            <v-col cols="12" sm="10">
              <v-pagination
                v-model="pagination.current_page"
                :length="pagination.last_page"
                total-visible="6" hide-details="auto"
                next-icon="mdi-menu-right"
                prev-icon="mdi-menu-left"
                @input="handlePageChange"
                class="align-content-end"
              ></v-pagination>
            </v-col>
          </v-row>

        </v-card-text>
        <!-- <v-card-actions>
          <v-spacer></v-spacer>
          <v-btn color="blue darken-1" text @click="close()"> Cerrar</v-btn>
        </v-card-actions> -->
      </v-card>
    </v-dialog>
</template>

<script>
export default {
  props: {
    apiResource: { type: String, default: "common" },
    metaService: { type: String, default: "getPacientes" },
    dialogWidth: { type: String, default: "60rem" },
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
      { id: "NroHistoriaClinica", nombre: "N° Archivo", },
      { id: "NroDocumento", nombre: "N° Historia Clínica", },
      { id: "ApeNom", nombre: "Apellidos y nombres" },
      { id: "IdPaciente", nombre: "ID", },
    ];

    // Opcion seleccionada del combo
    this.tipBusSelecPac = "ApeNom";

    // Tabla
    this.headers = [
      {
        text: "Id",
        align: "center",
        value: "IdPaciente",
      },
      { text: "Apellidos y Nombres", value: "ApellidosNombres" },
      { text: "N° Historia Clínica", value: "NroDocumento", align: 'center' },
      { text: "N° Archivo", value: "NroHistoriaClinica", align: 'center' },
      { text: "Acciones", value: "actions", width: "5rem", align: 'center'},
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
