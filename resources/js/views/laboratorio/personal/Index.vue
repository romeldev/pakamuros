<template>
  <v-data-table
    :headers="headers"
    :items="desserts"
    sort-by="calories"
    class="elevation-1"
  >
    <template v-slot:top>
      <v-toolbar flat>
        <v-toolbar-title>Personal</v-toolbar-title>
        <v-divider class="mx-4" inset vertical></v-divider>
        <v-spacer></v-spacer>
        <v-dialog v-model="dialog" max-width="800px">
          <template v-slot:activator="{ on, attrs }">
            <v-btn color="primary" dark class="mb-2" v-bind="attrs" v-on="on">
              Registrar nuevo
            </v-btn>
          </template>
          <v-card>
            <v-card-title>
              <span class="headline">{{ formTitle }}</span>
            </v-card-title>

            <v-card-text>
              <v-container>
                <v-row>
                  <v-col cols="12" sm="12" md="6" class="py-0">
                    <v-text-field
                      :error-messages="errors.ApellidoPaterno"
                      v-model="editedItem.ApellidoPaterno"
                      label="Apellido P."
                    ></v-text-field>
                  </v-col>
                  <v-col cols="12" sm="12" md="6" class="py-0">
                    <v-text-field
                      :error-messages="errors.ApellidoMaterno"
                      v-model="editedItem.ApellidoMaterno"
                      label="Apellido M."
                    ></v-text-field>
                  </v-col>
                  <v-col cols="12" sm="12" md="12" class="py-0">
                    <v-text-field
                      :error-messages="errors.Nombres"
                      v-model="editedItem.Nombres"
                      label="Nombres"
                    ></v-text-field>
                  </v-col>
                  <v-col cols="12" sm="6" md="4" class="py-0">
                    <v-select
                      label="Tip. Doc."
                      v-model="editedItem.TipoDocumento"
                      :items="tiposDocumento"
                    >
                    </v-select>
                  </v-col>
                  <v-col cols="12" sm="6" md="4" class="py-0">
                    <v-text-field
                      :error-messages="errors.NumeroDocumento"
                      v-model="editedItem.NumeroDocumento"
                      label="N° Doc. Identidad"
                    ></v-text-field>
                  </v-col>
                  <v-col cols="12" sm="6" md="4" class="py-0">
                    <v-text-field
                      :error-messages="errors.Telefono"
                      v-model="editedItem.Telefono"
                      label="N° Telfono"
                    ></v-text-field>
                  </v-col>
                  <v-col cols="12" sm="6" md="4" class="py-0">
                    <v-text-field
                      :error-messages="errors.Profesion"
                      v-model="editedItem.Profesion"
                      label="Profesión"
                    ></v-text-field>
                  </v-col>
                  <v-col cols="12" sm="6" md="4" class="py-0">
                    <v-text-field
                      :error-messages="errors.FechaNacimiento"
                      v-model="editedItem.FechaNacimiento"
                      label="Fecha Nacimiento (dia-mes-año)"
                    ></v-text-field>
                  </v-col>
                  <v-col cols="12" sm="6" md="4" class="py-0">
                    <v-text-field
                      :error-messages="errors.FechaIngreso"
                      v-model="editedItem.FechaIngreso"
                      label="Fecha Ingreso (dia-mes-año)"
                    ></v-text-field>
                  </v-col>
                </v-row>
              </v-container>
            </v-card-text>

            <v-card-actions>
              <v-spacer></v-spacer>
              <v-btn color="blue darken-1" text @click="close"> Cancelar </v-btn>
              <v-btn color="blue darken-1" text @click="save"> Guardar </v-btn>
            </v-card-actions>
          </v-card>
        </v-dialog>
        <v-dialog v-model="dialogDelete" max-width="500px">
          <v-card>
            <v-card-title class="headline"
              >Estas seguro que deseas eliminar este personal?</v-card-title
            >
            <v-card-actions>
              <v-spacer></v-spacer>
              <v-btn color="blue darken-1" text @click="closeDelete">Cancelar</v-btn>
              <v-btn color="blue darken-1" text @click="deleteItemConfirm"
                >Confirmar</v-btn
              >
              <v-spacer></v-spacer>
            </v-card-actions>
          </v-card>
        </v-dialog>
      </v-toolbar>
    </template>
    <template v-slot:item.ApellidoPaterno="{ item }">
      {{ `${item.ApellidoPaterno} ${item.ApellidoMaterno} ${item.Nombres}` }}
    </template>
    <template v-slot:item.FechaNacimiento="{ item }"> {{ edadPaciente(item) }} </template>
    <template v-slot:item.actions="{ item }">
      <v-icon small class="mr-2" @click="editItem(item)"> mdi-pencil </v-icon>
    </template>
  </v-data-table>
</template>

<script>
export default {
  data: () => ({
    dialog: false,
    dialogDelete: false,
    loading: false,
    headers: [],
    desserts: [],
    editedIndex: -1,
    editedItem: {
      IdPersonal: "",
      ApellidoPaterno: "",
      ApellidoMaterno: "",
      Nombres: "",
      TipoDocumento: "",
      NumeroDocumento: "",
      Telefono: "",
      Profesion: "",
      FechaNacimiento: "",
      FechaIngreso: "",
      IdEmpleado: "",
    },
    defaultItem: {
      IdPersonal: "",
      ApellidoPaterno: "",
      ApellidoMaterno: "",
      Nombres: "",
      TipoDocumento: "",
      NumeroDocumento: "",
      Telefono: "",
      Profesion: "",
      FechaNacimiento: "",
      FechaIngreso: "",
      IdEmpleado: "",
    },
    errors: [],
    tiposDocumento: ["DNI", "CARNET EXT."],
  }),

  computed: {
    formTitle() {
      return this.editedIndex === -1 ? "Nuevo Personal" : "Edicion de Personal";
    },
  },

  watch: {
    dialog(val) {
      val || this.close();
    },
    dialogDelete(val) {
      val || this.closeDelete();
    },
  },

  created() {
    this.$store.dispatch("is", "LA");
    this.initialize();
  },
  methods: {
    initialize() {
      axios.post("/api/personal").then(({ data }) => {
        this.desserts = data.personal;
        this.loading = false;
      });
      this.headers = [
        {
          text: "ID",
          align: "start",
          sortable: false,
          value: "IdPersonal",
        },
        { text: "Apellidos y Nombres", value: "ApellidoPaterno" },
        { text: "Tip. Doc.", value: "TipoDocumento" },
        { text: "N° Doc.", value: "NumeroDocumento" },
        { text: "Profesion", value: "Profesion" },
        { text: "Edad", value: "FechaNacimiento" },
        { text: "Fecha Ingreso", value: "FechaIngreso" },
        { text: "Actions", value: "actions", sortable: false },
      ];
    },
    edadPaciente(item) {
      let date = item.FechaNacimiento;
      var edad = Moment(date, "YYYYMMDD").fromNow(true);
      //var regex = /(\d+)/g;
      //edad = edad.match(regex)[0];
      return edad;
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
      if (this.editedIndex === -1) {
        axios
          .post("/api/personal/store", this.editedItem)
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
        let url = "/api/personal/update";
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
    swalMessage(msg, title = "Advertencia!", icon = "warning") {
      Swal.fire({
        title: title,
        text: msg,
        icon: icon,
        confirmButtonText: "OK",
      });
    },
  },
};
</script>

<style></style>
