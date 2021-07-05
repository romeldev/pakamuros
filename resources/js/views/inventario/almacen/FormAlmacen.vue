<template>
  <v-dialog v-model="dialogState" max-width="60rem" height="50rem">
    <v-card>
      <v-card-title>
        <v-row>
          <v-col cols="6">
            <span class="headline">{{ formTitle }}</span>
          </v-col>
          <v-col cols="6">
            <v-autocomplete
              solo
              single-line
              hide-details
              label="Responsable"
              v-model="selectedResp"
              :items="entriesResponsables"
              append-outer-icon="mdi-plus-circle-outline"
              @click:append-outer="addResponsable()"
              return-object
              item-value="IdEmpleado"
              item-text="nombre"
              clearable
            >
            </v-autocomplete>
          </v-col>
        </v-row>
      </v-card-title>
      <v-card-text>
        <v-row>
          <v-col cols="6">
            <v-row>
              <v-col cols="12" class="py-1 px-1">
                <v-text-field
                  label="Nombre"
                  v-model="editedItem.nombre"
                  :error-messages="errors.nombre"
                  :disabled="actions === 'UPDATE'"
                >
                </v-text-field>
              </v-col>
              <v-col cols="12" class="py-1 px-1">
                <v-autocomplete
                  solo
                  label="Centro costo"
                  v-model="editedItem.id_centro_costo"
                  :items="entriesCentroCosto"
                  :error-messages="errors.id_centro_costo"
                  append-outer-icon="mdi-map-marker-plus-outline"
                  @click:append-outer="openFormCentroCosto()"
                  item-value="id"
                  item-text="nombre"
                  clearable
                >
                </v-autocomplete>
              </v-col>
            </v-row>
          </v-col>
          <v-col cols="6">
            <v-data-table
              dense
              :headers="RespHeaders"
              :items="outputResponsables"
              :loading="loading"
              loading-text="Cargando..."
              :footer-props="{
                'items-per-page-options': [5],
              }"
              :items-per-page="5"
            >
              <template v-slot:item.actions="{ item }">
                <v-btn icon @click="removeResponsable(item)"
                  ><v-icon color="error"
                    >mdi-minus-circle-outline</v-icon
                  ></v-btn
                >
              </template></v-data-table
            >
          </v-col>
        </v-row>
      </v-card-text>
      <v-card-actions>
        <v-spacer></v-spacer>
        <v-btn color="error" @click="dialogState = false">CANCELAR</v-btn>
        <v-btn color="primary" @click="save()">GUARDAR</v-btn>
      </v-card-actions>
      <form-centro-costo
        :dialog.sync="showForm.centro_costo"
        :actions.sync="action.centro_costo"
      >
      </form-centro-costo>
    </v-card>
  </v-dialog>
</template>

<script>
export default {
  props: {
    dialog: { type: Boolean, default: false },
    actions: { type: String, default: "CREATE" },
    item: { type: Object },
  },
  components: {
    FormCentroCosto: () => import("./FormCentroCosto"),
  },
  data: () => ({

    FormCentroCostoloading: false,
    dialogoBusquedaPac: false,
    loading: false,
    editedItem: {
      id: null,
      nombre: null,
      id_centro_costo: null,
      centro_costo: null,
      responsables: null
    },
    showForm: {
      centro_costo: false,
    },
    action: {
      centro_costo: "CREATE",
    },
    rules: {
      counter: (value) => 1 <= value <= 15 || "Min 1 - Max 15",
    },
    RespHeaders: [
      { text: "Responsables", value: "nombre", sortable: false },
      { text: "", value: "actions", sortable: false, width: "15px" },
    ],
    selectedResp: null,
    entriesCentroCosto: [],
    entriesResponsables: [],
    outputResponsables: [],
    errors: [],
  }),
  computed: {
    formTitle() {
      return this.actions === "CREATE"
        ? "Formulario Nuevo almacen"
        : "Formulario Actualizar almacen";
    },
    dateLabel() {
      return this.actions === "UPDATE"
        ? "Fecha actualización"
        : "Fecha apertura";
    },
    timeLabel() {
      return this.actions === "UPDATE" ? "Hora actualización" : "Hora apertura";
    },
    dialogState: {
      get() {
        if (this.dialog) {
          if (this.actions === "UPDATE") {
            this.editedItem = this.item;
          }
          this.initState();
        }
        return this.dialog;
      },
      set(val) {
        if (val === false) {
          this.editedItem = {
            id: null,
            nombre: null,
            id_estado: null,
          };
          this.errors = [];
        }
        this.$emit("update:dialog", val);
      },
    },
  },
  watch: {
    "action.centro_costo": {
      handler: function (val, oldVal) {
        if (val === "SUCCESS") {
          this.getCentrosCosto();
        }
      },
    },
  },
  mounted() {
    this.initState();
  },
  methods: {
    initState() {
      this.getCentrosCosto();
      this.getResponsables();
    },
    openFormCentroCosto() {
      this.showForm.centro_costo = true;
      this.action.centro_costo = "CREATE";
    },
    getCentrosCosto() {
      axios
        .post("/api/inventario/centro-costo/list-select")
        .then(({ data }) => {
          this.entriesCentroCosto = data;
        })
        .catch((error) => {
          Toast.fire({
            icon: "error",
            title: error.response.data.message,
          });
        });
    },
    getResponsables() {
      axios
        .post("/api/inventario/responsable/list-select")
        .then(({ data }) => {
          this.entriesResponsables = data;
        })
        .catch((error) => {
          Toast.fire({
            icon: "error",
            title: error.response.data.message,
          });
        });
    },
    save() {
      let id = this.$store.getters.GET_USER_ID;
      this.editedItem.id_empleado = id;
      this.outputResponsables.forEach(element => {
          this.editedItem.responsables = element.IdEmpleado;
      });
      let url_action =
        this.actions === "UPDATE"
          ? "/api/inventario/almacen/update"
          : "/api/inventario/almacen/store";
      axios
        .post(url_action, this.editedItem)
        .then(({ data }) => {
          if (data.status == "200") {
            Toast.fire({
              icon: "success",
              title: data.message,
            });
            this.$emit("update:actions", "SUCCESS");
            this.dialogState = false;
          } else {
            Toast.fire({
              icon: "error",
              title: data.message,
            });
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
          }
          // console.log(error.config);
        });
    },
    addResponsable() {
      if (this.selectedResp != null) {
        let foundIndex = null;
        foundIndex = this.outputResponsables.findIndex(
          (x) => x.IdEmpleado === this.selectedResp.IdEmpleado
        );
        if (foundIndex === -1) {
          this.outputResponsables.push(this.selectedResp);
          this.selectedResp = null;
        } else {
          window.alert("Responsable ya registrado");
        }
      }
    },
    removeResponsable(item) {
      let foundIndex = null;
      foundIndex = this.outputResponsables.findIndex(
        (x) => x.IdEmpleado === item.IdEmpleado
      );
      if (foundIndex != -1) {
        this.outputResponsables.splice(foundIndex, 1);
      }
    },
  },
};
</script>

<style scoped>
.input-x-small {
  height: 1.5rem !important;
  width: 10rem !important;
  font-size: 0.8rem !important;
}
.span-x-small {
  height: 1.5rem !important;
  width: 7rem !important;
  font-size: 0.8rem !important;
}
.width-input-x-small {
  width: 10rem !important;
  font-size: 0.8rem !important;
}
.height-input-x-small {
  height: 1.5rem !important;
  font-size: 0.8rem !important;
}
#btn-x-small {
  width: 1.5rem;
  height: 1.5rem;
}
</style>
