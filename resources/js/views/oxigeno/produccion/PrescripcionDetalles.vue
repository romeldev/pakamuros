<template>
  <v-row justify="center">
    <v-dialog v-model="dialogState" persistent max-width="100vw">
      <v-card>
        <v-card-title>
          <h6>Detalles de prescripción</h6>
        </v-card-title>
        <v-card-text class="pb-0">
          <v-data-table
            :headers="headers"
            :items="items"
            :loading="loading"
            loading-text="Cargando..."
            class="elevation-1"
            disable-pagination
            :hide-default-footer="true"
          >
            <template v-slot:item.cantidad="{ item }">
              <span>{{ `${parseFloat(item.cantidad)} ` }}L/min</span>
            </template>
            <template v-slot:item.total="{ item }">
              <span
                >{{ `${parseFloat(item.total).toFixed(3)} ` }}m<sup
                  >3</sup
                ></span
              >
            </template>
            <template v-slot:item.estado="{ item }">
              <v-chip :color="item.estado === 'Abierto' ? 'green' : ''" x-small>
                <b>{{ item.estado }}</b></v-chip
              >
            </template>
            <template v-slot:item.contenedores="{ item }">
              <ul>
                <li v-for="(item, key) in item.contenedores" :key="key">
                  {{ `${item.tipo} - ${item.serie}` }}
                </li>
              </ul>
            </template>
            <template v-slot:item.fecha_apertura="{ item }">
              <span>{{ `${item.fecha_apertura} ${item.hora_apertura}` }}</span>
            </template>
            <template v-slot:item.fecha_last_cal="{ item }">
              <span>{{
                `${item.fecha_last_cal ? item.fecha_last_cal : ""} ${
                  item.hora_last_cal ? item.hora_last_cal : ""
                }`
              }}</span>
            </template>
            <template v-slot:item.fecha_cierre="{ item }">
              <span>{{
                `${item.fecha_cierre ? item.fecha_cierre : ""} ${
                  item.hora_cierre ? item.hora_cierre : ""
                }`
              }}</span>
            </template>
          </v-data-table>
          <v-row>
            <v-col cols="4" sm="3">
              <v-select
                v-model="pageSize"
                :items="pageSizes"
                label="Elementos por página"
                @change="handlePageSizeChange"
              ></v-select>
            </v-col>

            <v-col cols="12" sm="9">
              <v-pagination
                v-model="page"
                :length="totalPages"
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
    dialog: { type: Boolean, default: false },
    prescripcion: { type: Object / Array },
  },
  data: () => ({
    page: 1,
    totalPages: 0,
    loading: false,
    pageSize: 6,
    pageSizes: [3, 6, 9],
    items: [],
    headers: [],
    footerProps: [],
    reglaNull: [],
    errors: [],
  }),
  computed: {
    dialogState: {
      get() {
        if (this.dialog) {
          this.search();
        }
        return this.dialog;
      },
      set(val) {
        this.$emit("update:dialog", val);
      },
    },
  },
  watch: {
    showModal(val) {
      if (val == true) {
      }
    },
  },
  mounted() {
    // Tabla
    this.headers = [
      { text: "N° Cuenta", value: "id_atencion", sortable: false },
      { text: "Receta", value: "receta", sortable: false },
      { text: "Paciente", value: "Paciente", sortable: false },
      { text: "Flujo", value: "cantidad", sortable: false },
      { text: "Consumo", value: "total", sortable: false },
      { text: "Apertura", value: "fecha_apertura", sortable: false },
      { text: "Ultimo calc.", value: "fecha_last_cal", sortable: false },
      { text: "Cierre", value: "fecha_cierre", sortable: false },
      { text: "Estado", value: "estado", sortable: false },
      { text: "Contenedores", value: "contenedores", sortable: false },
      { text: "", value: "actions", sortable: false },
    ];
    this.footerProps = {
      "disable-items-per-page": true,
    };
  },
  methods: {
    initialForm() {
      this.page = 1;
      this.totalPages = 0;
      this.items = [];
    },
    search() {
      this.loading = true;
      this.items = [];
      axios
        .post("/api/oxigeno/prescripciones/detalles", {
          id_atencion: this.prescripcion.id_atencion,
          page: this.page,
          pagesize: this.pageSize,
        })
        .then(({ data }) => {
          this.items = data.resultado.data;
          this.totalPages = data.resultado.last_page;
        })
        .catch((error) => {
          if (error.response) {
            if (error.response.status === 401) {
            }
          } else if (error.request) {
            // console.log(error.request);
          } else {
            // console.log("Error", error.message);
          }
          // console.log(error.config);
        })
        .finally(() => {
          this.loading = false;
        });
    },

    handlePageChange(value) {
      this.page = value;
      this.search();
    },

    handlePageSizeChange(size) {
      this.pageSize = size;
      this.page = 1;
      this.search();
    },
    close() {
      this.$emit("update:dialog", false);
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
