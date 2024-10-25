<template>
    <v-dialog v-model="showModal" persistent :max-width="dialogWidth"
        :fullscreen="$vuetify.breakpoint.smAndDown">
      <v-card>
        <v-card-title>
            <v-icon left>mdi-account-search-outline</v-icon>
            Buscar Paciente
            <v-spacer></v-spacer>
            <v-btn dark fab x-small color="error" @click="close()">
                <v-icon >mdi-close</v-icon>
            </v-btn>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text class="pt-3">
          <v-row dense>
            <v-col cols="12" sm="5" md="5">
              <v-select
                dense outlined clearable
                label="Tipo Búsqueda Paciente"
                v-model="tipBusSelecPac"
                :items="tiposBusquedasPac"
                item-value="id"
                item-text="nombre"
                persistent-hint
              ></v-select>
            </v-col>
            <v-col cols="10" sm="5" md="5">
              <v-text-field outlined dense clearable
                ref="paciente_input_buscar"
                label="Buscar Filtro"
                :error-messages="errors.IdPaciente"
                :rules="reglaNull"
                v-model="paramBusPac"
                v-on:keyup.enter="getRecordsByFilter(true)"
              ></v-text-field>
            </v-col>
            <v-col cols="2" sm="2" md="2">
                <v-btn
                    dark fab small
                    class="primary"
                    @click="getRecordsByFilter(true)"
                >
                <v-icon>mdi-magnify</v-icon>
                </v-btn>
            </v-col>
            <v-col cols="12" sm="12" md="12" class="mt-n5 mb-2">
                <v-data-table dense
                    disable-sort
                    :headers="headers"
                    :items="items"
                    :loading="loading"
                    loading-text="Consultando pacientes..."
                    class="mt-2 elevation-2 rounded"
                    disable-pagination
                    :hide-default-footer="true"
                >
                    <template v-slot:[`item.ApellidosNombres`]="{ item }">
                    {{ item.ApellidosNombres | capitalize}}
                    </template>
                    <template v-slot:item.actions="{ item }">
                    <v-btn
                        icon @click="addPaciente(item)"
                    >
                        <v-icon color="primary" >mdi-plus</v-icon>
                    </v-btn>
                    </template>
                </v-data-table>
            </v-col>
            <v-col cols="12" sm="2" md="2">
                <v-select
                    outlined dense
                    v-model="pagination.per_page"
                    :items="pageSizes"
                    label="Ítems por página"
                    @change="handlePageSizeChange"
                ></v-select>
            </v-col>
            <v-col cols="12" sm="10" md="10">
                <v-pagination
                v-model="pagination.current_page"
                :length="pagination.last_page"
                total-visible="7"
                next-icon="mdi-menu-right"
                prev-icon="mdi-menu-left"
                @input="handlePageChange"
              ></v-pagination>
            </v-col>
          </v-row>


          <!-- <v-row class="mt-2">
            <v-col cols="3" sm="2">
              <v-select
              width="80px" outlined dense
                v-model="pagination.per_page"
                :items="pageSizes"
                label="Elementos por página"
                @change="handlePageSizeChange"
              ></v-select>
            </v-col>

            <v-col cols="9" sm="10">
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
          </v-row> -->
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
    dialogWidth: { type: String, default: "65rem" },
  },
  data: () => ({
    page: 1,
    totalPages: 0,
    loading: false,
    pagination: { per_page: 5 },
    pageSizes: [5, 10, 20],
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
        text: "ID",
        align: "start",
        sortable: false,
        value: "IdPaciente",
      },
      { text: "Apellidos y Nombres", value: "ApellidosNombres" },
      { text: "N° Historia Clínica", value: "NroDocumento" },
      { text: "N° Archivo", value: "NroHistoriaClinica" },
      { text: "Acciones", value: "actions", sortable: false, width: "5rem"},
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
      this.pagination = { per_page: 5 };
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
