<template>
  <v-dialog v-model="dialogState" max-width="60rem" height="50rem">
    <v-card>
      <v-card-text class="mt-3">
        <div class="row">
          <div class="col-12 col-md-6">
              <div class="col-12">
                  <span class="headline">{{ formTitle }}</span>
              </div>
            <div class="col-12">
              <v-text-field
                label="Nombre"
                v-model="editedItem.nombre"
                :error-messages="errors.nombre"
                :disabled="actions === 'UPDATE'"
              >
              </v-text-field>
            </div>
            <div class="col-12">
              <v-autocomplete
                solo
                label="Centro costo"
                v-model="editedItem.centro_costo_id"
                :items="entriesCentroCosto"
                :error-messages="errors.centro_costo_id"
                append-outer-icon="mdi-map-marker-plus-outline"
                @click:append-outer="openFormCentroCosto()"
                item-value="id"
                item-text="nombre"
                clearable
              >
              </v-autocomplete>
            </div>
          </div>
          <div class="col-12 col-md-6">
            <div class="row">
              <div class="col-12">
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
              </div>
              <div class="col-12">
                <v-data-table
                  dense
                  :headers="RespHeaders"
                  :items="editedItem.responsables"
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
              </div>
            </div>
          </div>
        </div>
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
      centro_costo_id: null,
      centro_costo: null,
      responsables: [],
      responsables_id: [],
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
            centro_costo_id: null,
            centro_costo: null,
            responsables: [],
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
          this.getFormMeans();
        }
      },
    },
  },
  mounted() {
    this.initState();
  },
  methods: {
    initState() {
      this.getFormMeans();
      this.getResponsables();
    },
    openFormCentroCosto() {
      this.showForm.centro_costo = true;
      this.action.centro_costo = "CREATE";
    },
    getFormMeans() {
      axios
        .post("/almacen/almacen/form-alm")
        .then(({ data }) => {
          this.entriesCentroCosto = data.centro_costo;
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
        .post("/almacen/responsable/list-select")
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
      this.editedItem.empleado_id = id;
      let resp = [];
      this.editedItem.responsables.forEach((element) => {
        resp.push(element.IdEmpleado);
      });
      this.editedItem.responsables_id = resp;
      let url_action =
        this.actions === "UPDATE"
          ? "/almacen/almacen/update"
          : "/almacen/almacen/store";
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
        foundIndex = this.editedItem.responsables.findIndex(
          (x) => x.IdEmpleado === this.selectedResp.IdEmpleado
        );
        if (foundIndex === -1) {
          this.editedItem.responsables.push(this.selectedResp);
          this.selectedResp = null;
        } else {
          window.alert("Responsable ya registrado");
        }
      }
    },
    removeResponsable(item) {
      let foundIndex = null;
      foundIndex = this.editedItem.responsables.findIndex(
        (x) => x.IdEmpleado === item.IdEmpleado
      );
      if (foundIndex != -1) {
        this.editedItem.responsables.splice(foundIndex, 1);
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
