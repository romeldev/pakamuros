<template>
  <main>
    <v-container>
      <v-card-title>
        <v-text-field
          v-model="searchValue"
          append-icon="mdi-magnify"
          label="Ingrese el nombre a buscar"
          single-line
          hide-details
        ></v-text-field>
      </v-card-title>
      <v-data-table
        :headers="headers"
        :items="desserts"
        :search="searchValue"
        sort-by="calories"
        class="elevation-1"
      >
        <template v-slot:top>
          <v-toolbar flat>
            <v-toolbar-title>Examenes-Plantilla</v-toolbar-title>
            <v-divider class="mx-4" inset vertical></v-divider>
            <v-spacer></v-spacer>
            <v-dialog v-model="dialog" max-width="500px">
              <template v-slot:activator="{ on, attrs }">
                <v-btn
                  class="mx-4 mb-2"
                  color="primary"
                  dark
                  v-bind="attrs"
                  v-on="on"
                >
                  Registrar Examen
                </v-btn>
              </template>
              <v-card>
                <v-card-title>
                  <span class="headline">{{ formTitle }}</span>
                </v-card-title>
                <v-card-text>
                  <v-container>
                    <v-row>
                      <v-col cols="12" sm="12" md="12">
                        <div class="form-group">
                          <div class="input-group">
                            <span class="input-group-text" id="input-date"
                              >Nombre:
                            </span>
                            <v-text-field
                              class="form-control my-0 py-0"
                              :error-messages="errors.Descripcion"
                              v-model="editedItem.Descripcion"
                            ></v-text-field>
                          </div>
                        </div>
                      </v-col>
                      <v-col cols="12" sm="12" md="12" class="pt-0">
                        <v-radio-group v-model="editedItem.Estado" row>
                          <v-radio label="Activo" value="Activo"></v-radio>
                          <v-radio label="Inactivo" value="Inactivo"></v-radio>
                        </v-radio-group>
                      </v-col>
                      <v-col cols="12" class="pt-0">
                        <div class="input-group">
                          <span
                            class="input-group-text"
                            id="inputGroup-sizing-default"
                            >Area:</span
                          >
                          <div style="width: 300px !important">
                            <v-autocomplete
                              dense
                              solo
                              hide-details
                              single-line
                              class="form-control"
                              v-model="editedItem.IdAreaLaboratorio"
                              :items="areasLaboratorio"
                              :error-messages="errors.IdAreaLaboratorio"
                              item-value="IdAreaLaboratorio"
                              item-text="Nombre"
                            >
                            </v-autocomplete>
                          </div>
                        </div>
                      </v-col>
                      <v-col v-if="errors['IdAreaLaboratorio']">
                        <span class="is-invalid red--text">{{
                          errors.IdAreaLaboratorio
                        }}</span>
                      </v-col>
                    </v-row>
                  </v-container>
                </v-card-text>
                <v-card-actions class="py-0 my-0 red--text"
                  >*Examens registrados similares:
                </v-card-actions>
                <v-card-actions class="py-0 my-0"
                  ><ul>
                    <li
                      class="red--text"
                      v-for="(ite, i) in itemsSimilares"
                      :key="i"
                    >
                      {{ `${Math.round(ite.per)}%  - ${ite.nombre}` }}
                    </li>
                  </ul></v-card-actions
                >
                <v-card-actions>
                  <v-spacer></v-spacer>
                  <v-btn color="blue darken-1" text @click="close">
                    Cancelar
                  </v-btn>
                  <v-btn color="blue darken-1" text @click="save">
                    Guardar
                  </v-btn>
                </v-card-actions>
              </v-card>
            </v-dialog>
            <v-dialog v-model="dialogDelete" max-width="500px">
              <v-card>
                <v-card-title class="headline"
                  >Estas seguro que deseas eliminar esta
                  plantilla?</v-card-title
                >
                <v-card-actions>
                  <v-spacer></v-spacer>
                  <v-btn color="blue darken-1" text @click="closeDelete"
                    >Cancelar</v-btn
                  >
                  <v-btn color="blue darken-1" text @click="deleteItemConfirm"
                    >Confirmar</v-btn
                  >
                  <v-spacer></v-spacer>
                </v-card-actions>
              </v-card>
            </v-dialog>
            <v-btn
              color="green darken-1"
              dark
              class="mb-2"
              @click="dialogItemPlantilla = true"
            >
              Registrar Item-Examen
            </v-btn>
            <formulario-item-plantilla :dialog.sync="dialogItemPlantilla" />
          </v-toolbar>
        </template>
        <template v-slot:item.Estado="{ item }">
          <v-chip
            class="ma-2 py-0 my-0"
            :color="item.Estado === 'Activo' ? 'green darken-1' : 'error'"
            label
            x-small
            dark
            text-color="white"
          >
            {{ item.Estado }}
          </v-chip>
        </template>
        <template v-slot:item.items="{ item }">
          <v-icon
            small
            color="green darken-1"
            class="mr-2"
            @click="
              showItemsPlantillaModal(
                'Editar',
                item.IdExamenPlantilla,
                item.Descripcion
              )
            "
          >
            mdi-test-tube
          </v-icon>
          <v-icon
            small
            color="green darken-1"
            @click="
              showItemsPlantillaModal(
                'Listar',
                item.IdExamenPlantilla,
                item.Descripcion
              )
            "
            >mdi-eye</v-icon
          >
        </template>
        <template v-slot:item.actions="{ item }">
          <v-btn
            x-small
            outlined
            color="green darken-1"
            class="mr-2"
            @click="editItem(item)"
            >Editar</v-btn
          >
        </template>
        <template v-slot:no-data>
          <v-btn color="primary" @click="initialize()"> Reset </v-btn>
        </template>
      </v-data-table>
      <modal-items-examen-plantilla
        :title="modalTitle"
        :showModal.sync="dialogoBusquedaItem"
        :searchType="tipoBusqueda"
        :searchParam.sync="paramBusDiag"
        :return.sync="itemsPlantilla"
      ></modal-items-examen-plantilla>
    </v-container>
  </main>
</template>

<script>
export default {
  data: () => ({
    dialog: false,
    searchValue: "",
    dialogItemPlantilla: false,
    modalTitle: "",
    dialogDelete: false,
    dialogoBusquedaItem: false,
    loading: false,
    loadingLaboratorio: false,
    headers: [],
    desserts: [],
    itemsPlantilla: [],
    areasLaboratorio: [],
    tipoBusqueda: "",
    paramBusDiag: "",
    editedIndex: -1,
    editedItem: {
      IdExamenPlantilla: "",
      Descripcion: "",
      IdAreaLaboratorio: "1",
      Estado: "Activo",
      IdEmpleado: "",
    },
    defaultItem: {
      IdExamenPlantilla: "",
      Descripcion: "",
      IdAreaLaboratorio: "1",
      Estado: "Activo",
      IdEmpleado: "",
    },
    errors: [],
  }),

  computed: {
    formTitle() {
      return this.editedIndex === -1 ? "Ingrese los datos" : "Edite los datos";
    },
    itemsSimilares() {
      let _lista = [];
      this.desserts.forEach((element) => {
        let per = this.similarity(
          this.editedItem.Descripcion,
          element.Descripcion
        );
        per = per * 100;
        if (per > 45) {
          let _item = { per: per, nombre: element.Descripcion };
          _lista.push(_item);
        }
      });
      _lista.sort(function (a, b) {
        return b.per - a.per;
      });
      return _lista;
    },
  },

  watch: {
    dialog(val) {
      val || this.close();
    },
    dialogDelete(val) {
      val || this.closeDelete();
    },
    dialogoBusquedaItem(val) {
      if (!val) {
        this.getExamenPlantillas();
      }
    },
  },

  created() {
    this.$store.dispatch("is", "LA");
    this.initialize();
  },
  mounted() {
    /*Echo.join("laboratorio")
      .here((users) => ((console.log('here')),console.log(users)))
      .joining((user) => ((console.log('joining')),console.log(user)))
      .leaving(
        (user) => ((console.log('leaving')),console.log(user))
      );*/
  },
  methods: {
    initialize() {
      this.getExamenPlantillas();
      this.getAreasLaboratorio();
      this.headers = [
        {
          text: "ID",
          align: "start",
          sortable: false,
          value: "IdExamenPlantilla",
        },
        { text: "Descripcion", value: "Descripcion" },
        { text: "Estado", value: "Estado" },
        { text: "Area", value: "Nombre" },
        { text: "N° de items", value: "pruebas_count" },
        { text: "Fecha y hora de creación", value: "FechaCreacion" },
        { text: "Items", value: "items", sortable: false },
        { text: "Acciones", value: "actions", sortable: false },
      ];
    },
    getExamenPlantillas() {
      axios.post("/api/examen-plantillas").then(({ data }) => {
        this.desserts = data.examenplantillas;
        this.loading = false;
      });
    },
    getAreasLaboratorio() {
      this.loadingLaboratorio = true;
      axios.post("/api/laboratorio/areas/listar-select").then(({ data }) => {
        this.areasLaboratorio = data.resultado;
        this.loadingLaboratorio = false;
      });
    },
    showItemsPlantillaModal(tipo, param, title) {
      this.tipoBusqueda = tipo;
      this.paramBusDiag = param;
      this.modalTitle = title;
      this.dialogoBusquedaItem = true;
    },
    editItem(item) {
      this.editedIndex = { IdPersonal: item.IdPersonal };
      this.editedItem = Object.assign({}, item);
      this.dialog = true;
    },

    deleteItem(item) {
      this.editedIndex = this.desserts.indexOf(item);
      this.editedItem = Object.assign({}, item);
      this.dialogDelete = true;
    },

    deleteItemConfirm() {
      this.desserts.splice(this.editedIndex, 1);
      this.closeDelete();
    },

    close() {
      this.dialog = false;
      this.$nextTick(() => {
        this.editedItem = Object.assign({}, this.defaultItem);
        this.editedIndex = -1;
        this.errors = [];
      });
    },
    closeDelete() {
      this.dialogDelete = false;
      this.$nextTick(() => {
        this.editedItem = Object.assign({}, this.defaultItem);
        this.editedIndex = -1;
      });
    },
    save() {
      let id = this.$store.getters.GET_USER_ID;
      this.editedItem.IdEmpleado = id;
      this.errors = [];
      if (this.editedIndex === -1) {
        axios
          .post("/api/examen-plantillas/store", this.editedItem)
          .then(({ data }) => {
            if (data.status == "200") {
              this.initialize();
              Toast.fire({
                icon: "success",
                title: data.message,
              });
              this.close();
            }
          })
          .catch((error) => {
            Toast.fire({
              icon: "error",
              title: error.response.data.message,
            });
            if (error.response.status == 422) {
              //console.log(errors);
              this.errors = error.response.data.errors;
            } else {
              this.close();
            }
            // console.log(error.config);
          });
      } else {
        let url = "/api/examen-plantillas/update";
        axios
          .post(url, this.editedItem)
          .then(({ data }) => {
            if (data.status == "200") {
              this.initialize();
              Toast.fire({
                icon: "success",
                title: data.message,
              });
              this.close();
            }
          })
          .catch((error) => {
            Toast.fire({
              icon: "error",
              title: error.response.data.message,
            });
            if (error.response.status == 422) {
              //console.log(errors);
              this.errors = error.response.data.errors;
            } else {
              this.close();
            }
            // console.log(error.config);
          });
      }
    },
    swalMessage(message, title = "Advertencia!", icon = "warning") {
      Swal.fire({
        title: title,
        text: message,
        icon: icon,
        confirmButtonText: "OK",
      });
    },
    editDistance(s1, s2) {
      s1 = s1.toLowerCase();
      s2 = s2.toLowerCase();

      var costs = new Array();
      for (var i = 0; i <= s1.length; i++) {
        var lastValue = i;
        for (var j = 0; j <= s2.length; j++) {
          if (i == 0) costs[j] = j;
          else {
            if (j > 0) {
              var newValue = costs[j - 1];
              if (s1.charAt(i - 1) != s2.charAt(j - 1))
                newValue =
                  Math.min(Math.min(newValue, lastValue), costs[j]) + 1;
              costs[j - 1] = lastValue;
              lastValue = newValue;
            }
          }
        }
        if (i > 0) costs[s2.length] = lastValue;
      }
      return costs[s2.length];
    },
    similarity(s1, s2) {
      var longer = s1;
      var shorter = s2;
      if (s1.length < s2.length) {
        longer = s2;
        shorter = s1;
      }
      var longerLength = longer.length;
      if (longerLength == 0) {
        return 1.0;
      }
      return (
        (longerLength - this.editDistance(longer, shorter)) /
        parseFloat(longerLength)
      );
    },
  },
};
</script>

<style></style>
