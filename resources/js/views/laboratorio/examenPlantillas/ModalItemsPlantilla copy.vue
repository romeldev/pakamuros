<template>
  <v-row justify="center">
    <v-dialog v-model="showModal" persistent max-width="80vw">
      <v-card>
        <v-card-title> Items de plantilla de examen : </v-card-title>
        <v-card-text class="pb-0">
          <v-data-table
            :headers="headers"
            :items="items"
            :loading="loading"
            loading-text="Consultando items..."
            class="elevation-1"
            v-model="itemsSelected"
            show-select
            item-key="IdItemPlantilla"
            item-value="IdItemPlantilla"
            disable-pagination
            :hide-default-footer="true"
          >
          </v-data-table>
          <v-row>
            <v-col cols="4" sm="3">
              <v-select
                v-model="pageSize"
                :items="pageSizes"
                label="Items per Page"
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
              ></v-pagination>
            </v-col>
          </v-row>
        </v-card-text>
        <v-card-actions>
          <v-spacer></v-spacer>
          <v-btn
            v-show="searchType === 'Editar'"
            color="blue darken-1"
            text
            @click="sincronizarItems()"
          >
            Guardar Cambios
          </v-btn>
          <v-btn color="green darken-1" text @click="close()"> Cerrar </v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>
  </v-row>
</template>

<script>
export default {
  props: ["showModal", "searchType", "searchParam", "return"],
  data: () => ({
    page: 1,
    totalPages: 0,
    loading: false,
    pageSize: 9,
    pageSizes: [3, 6, 9],
    items: [],
    itemsSelected: [],
    diagnosticSelected: "",
    headers: [],
  }),
  watch: {
    showModal(val) {
      if (val == true) {
        this.search();
        this.cargarItems();
      }
    },
  },
  mounted() {
    this.headers = [
      {
        text: "Id",
        align: "start",
        sortable: false,
        value: "IdItemPlantilla",
      },
      { text: "Descripción", value: "Descripcion" },
      { text: "Medida", value: "Medida" },
      { text: "Valor referencial", value: "ValorReferencial" },
      { text: "Tipo Campo", value: "TipoCampo" },
      { text: "Datos seleccionables", value: "DatosCombo" },
    ];
  },
  methods: {
    initialForm() {
      this.page = 1;
      this.totalPages = 0;
      this.itemsSelected = [];
      if (this.searchType === "Listar") {
        this.search();
      } else {
        this.cargarItems();
      }
    },
    controladorEvento(){
      var tipoVista = this.searchType;
      if (this.searchType === "Listar") {
      }
    },
    cargarItems() {
      axios
        .post(`/api/item-plantilla`, {
          page: this.page,
          pagesize: this.pageSize,
        })
        .then(({ data }) => {
          if (data.message == "OK") {
            if (this.searchType === "Listar") {
              //this.items = data.examenplantillas;
              //this.totalPages = data.examenplantillas.last_page;
            } else {
              this.items = data.examenplantillas.data;
              this.totalPages = data.examenplantillas.last_page;
            }
          } else {
            this.swalMessage(data.message);
          }
          this.loading = false;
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
        });
    },
    search() {
      this.loading = true;
      axios
        .post(`/api/item-plantilla/listar-por-id-examen-plantilla-select`, {
          parametro: this.searchParam,
          page: this.page,
          pagesize: this.pageSize,
        })
        .then(({ data }) => {
          if (data.message == "OK") {
            if (this.searchType === "Listar") {
              this.items = data.examenplantillas;
              //this.totalPages = data.examenplantillas.last_page;
            } else {
              this.itemsSelected = data.examenplantillas;
            }
          } else {
            this.swalMessage(data.message);
          }
          this.loading = false;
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
        });
    },
    sincronizarItems() {
      var items = [];
      this.itemsSelected.forEach((element) => {
        items.push(element.IdItemPlantilla);
      });
      axios
        .post(`/api/examen-plantillas/sincronizarItems`, {
          IdExamenPlantilla: this.searchParam,
          ItemsPlantilla: items,
        })
        .then(({ data }) => {
          this.$emit("update:showModal", false);
          Toast.fire({
            icon: "success",
            title: data.message,
          });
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
        });
    },
    handlePageChange(value) {
      this.page = value;
      if (this.searchType === "Listar") {
        this.search();
      } else {
        this.cargarItems();
      }
    },

    handlePageSizeChange(size) {
      this.pageSize = size;
      this.page = 1;
      if (this.searchType === "Listar") {
        this.search();
      } else {
        this.cargarItems();
      }
    },
    addDiagnostic(item) {
      this.$emit("update:return", item);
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
