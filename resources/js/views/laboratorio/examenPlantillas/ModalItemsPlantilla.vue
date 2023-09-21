<template>
  <v-row justify="center">
    <v-dialog v-model="showModal" persistent max-width="80vw">
      <v-card>
        <v-card-title class="py-0 my-0">
          {{ title }}
        </v-card-title>
        <v-card-title class="py-0 my-0">
          <v-text-field
            class="py-0 my-0"
            v-model="searchValue"
            append-icon="mdi-magnify"
            label="Ingrese el nombre a buscar"
            single-line
            hide-details
          ></v-text-field>
        </v-card-title>
        <v-card-text class="pb-0">
          <v-data-table
            :headers="headers"
            :items="items"
            :loading="loading"
            class="elevation-1"
            :search="searchValue"
            loading-text="Consultando items..."
            v-model="itemsSelected"
            :show-select="searchType === 'Editar'"
            item-key="IdPrueba"
            :custom-sort="customSort"
          >
          </v-data-table>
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
  props: {
    title: { default: "" },
    showModal: { type: Boolean, default: false },
    searchType: { type: String },
    searchParam: { type: Number / String },
    return: { type: Object / Array },
  },
  data: () => ({
    loading: false,
    items: [],
    itemsSelected: [],
    diagnosticSelected: "",
    searchValue: "",
    headers: [],
  }),
  watch: {
    modalState(val) {
      if (val === true) {
        this.controladorEvento();
      }
    },
  },
  computed: {
    modalState: {
      get() {
        return this.showModal;
      },
      set(val) {
        this.$emit("update:showModal", val);
        this.$emit("update:searchParam", "");
        this.searchValue = "";
      },
    },
  },
  mounted() {
    this.headers = [
      {
        text: "Id",
        align: "start",
        sortable: false,
        value: "IdPrueba",
      },
      { text: "Descripción", value: "Descripcion" },
      { text: "Medida", value: "Medida" },
      { text: "Valor referencial", value: "ValorReferencial" },
      { text: "Tipo Campo", value: "TipoCampo" },
      { text: "Prioridad", value: "Orden" },
      { text: "Datos seleccionables", value: "DatosCombo" },
    ];
    console.log(this.headers)
  },
  methods: {
    initialForm() {
      this.itemsSelected = [];
      this.controladorEvento();
    },
    controladorEvento() {
      var tipoVista = this.searchType;
      if (this.searchType === "Listar") {
        this.search();
      } else {
        this.cargarItems();
        this.search();
      }
    },
    cargarItems() {
      axios
        .post(`/api/prueba`)
        .then(({ data }) => {
          if (data.message == "OK") {
            this.items = data.examenplantillas;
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
        .post(`/api/prueba/listar-por-id-examen-plantilla-select`, {
          IdExamenPlantilla: this.searchParam,
        })
        .then(({ data }) => {
          if (data.message == "OK") {
            if (this.searchType === "Listar") {
              this.items = data.examenplantillas;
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
        items.push(element.IdPrueba);
      });
      let id = this.$store.getters.GET_USER_ID;
      axios
        .post(`/api/examen-plantillas/sincronizarItems`, {
          IdExamenPlantilla: this.searchParam,
          ItemsPlantilla: items,
          IdUsuario: id,
        })
        .then(({ data }) => {
          this.modalState = false;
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
    close() {
      this.items = [];
      this.itemsSelected = [];
      this.modalState = false;
    },
    customSort(items, index, isDesc) {
      if (this.itemsSelected) {
        if (this.searchType === "Editar") {
          items.sort((a, b) => {
            if (isDesc != "false") {
              let foundIndex = 1;
              foundIndex = this.itemsSelected.findIndex(
                (x) => x.IdPrueba === a.IdPrueba
              );
              return foundIndex === -1 ? 1 : -1;
            } else {
              return b[index] < a[index] ? -1 : 1;
            }
          });
        }
      }
      return items;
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
