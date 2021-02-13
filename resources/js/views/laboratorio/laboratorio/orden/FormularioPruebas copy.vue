<template>
  <v-card-text>
    <v-row justify="center">
      <v-col cols="6" class="py-0">
        <v-row justify="start">
          <v-col class="py-0" cols="12">Buscar pruebas por Examen:</v-col>
        </v-row>
        <v-row>
          <v-col class="py-0" cols="12">
            <v-autocomplete
              dense
              filled
              rounded
              v-model="examen"
              :items="examenplantillas"
              item-value="IdExamenPlantilla"
              item-text="Descripcion"
              class="px-0 py-0"
              return-object
              @change="searchItemForExamenId()"
            >
            </v-autocomplete>
          </v-col>
        </v-row>
      </v-col>
    </v-row>
    <v-row justify="center">
      <v-col class="text-center">
        Pruebas disponibles
        <v-icon>mdi-arrow-right-bold-outline</v-icon> Pruebas seleccionadas
      </v-col>
    </v-row>
    <v-row>
      <v-col cols="6">
        <v-card>
          <v-card-title>
            <v-btn v-show="items.length > 0" @click="addAll" color="primary"
              ><v-col><v-row>Agregar</v-row><v-row>todos</v-row></v-col></v-btn
            >
            <v-spacer></v-spacer>
            <v-text-field
              v-model="searchItems"
              append-icon="mdi-magnify"
              label="Buscar"
              single-line
              hide-details
            ></v-text-field>
          </v-card-title>
          <v-data-table :headers="headers" :items="items" :search="searchItems">
            <template v-slot:item.actions="{ item }">
              <v-btn color="primary" fab x-small dark @click="add(item)">
                <v-icon>mdi-plus</v-icon>
              </v-btn>
            </template>
          </v-data-table>
        </v-card>
      </v-col>
      <v-col cols="6">
        <v-card>
          <v-card-title>
            <v-btn
              v-show="itemsSelected.length > 0"
              @click="removeAll"
              color="error"
              ><v-col><v-row>Remover</v-row><v-row>todos</v-row></v-col></v-btn
            >
            <v-spacer></v-spacer>
            <v-text-field
              v-model="searchItemsSelected"
              append-icon="mdi-magnify"
              label="Buscar"
              single-line
              hide-details
            ></v-text-field>
          </v-card-title>
          <v-data-table
            :headers="headers"
            :items="itemsSelected"
            :search="searchItemsSelected"
          >
            <template v-slot:item.actions="{ item }">
              <v-btn color="error" fab x-small dark @click="remove(item)">
                <v-icon>mdi-minus</v-icon>
              </v-btn>
            </template>
          </v-data-table>
        </v-card>
      </v-col>
    </v-row>
  </v-card-text>
</template>

<script>
export default {
  data: () => ({
    examenplantillas: [],
    examen: {},
    items: [],
    itemsSelected: [],
    headers: [],
    searchItems: "",
    searchItemsSelected: "",
  }),
  watch: {
    examenplantillas(val) {
      if (this.examenplantillas.length > 0) {
        this.examen = this.examenplantillas[0];
        this.searchItemForExamenId();
      }
    },
    itemsSelected(val){
      this.$store.commit('SET_PRUEBA_ORDEN',JSON.stringify(this.itemsSelected));
    }
  },
  created() {
    this.getExamenes();
    this.headers = [
      { text: "Descripción", value: "Descripcion" },
      { text: "Medida", value: "Medida" },
      { text: "Valore referencial", value: "ValorReferencial" },
      { text: "", value: "actions" },
    ];
  },
  methods: {
    getExamenes() {
      axios
        .post(`/api/examen-plantillas/listar-select`)
        .then(({ data }) => {
          if (data.message == "OK") {
            this.examenplantillas = data.examenplantillas;
          } else {
            this.swalMessage(data.message);
          }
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
    searchItemForExamenId() {
      this.loading = true;
      axios
        .post(`/api/prueba/listar-por-id-examen-plantilla-select`, {
          IdExamenPlantilla: this.examen.IdExamenPlantilla,
        })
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
    save() {},
    add(item) {
      let index = this.items.indexOf(item);
      var itemRemovido = this.items.splice(index, 1);
      this.itemsSelected.push(itemRemovido[0]);
    },
    addAll() {
      this.items.map((item) => {
        this.itemsSelected.push(item);
      });
      this.items = [];
    },
    remove(item) {
      let index = this.items.indexOf(item);
      var itemRemovido = this.itemsSelected.splice(index, 1);
      this.items.push(itemRemovido[0]);
    },
    removeAll() {
      this.items = this.itemsSelected;
      this.itemsSelected = [];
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