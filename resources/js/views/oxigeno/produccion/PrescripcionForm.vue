<template>
  <v-dialog v-model="dialogState" max-width="45rem">
    <v-card>
      <v-card-title>
        <span class="headline">{{ formTitle }}</span>
      </v-card-title>
      <v-card-text>
        <v-row>
          <v-col cols="auto" class="py-1 px-1">
            <v-text-field
              type="number"
              min="0"
              label="N° Cuenta"
              style="width: 10rem !important"
              v-model="editedItem.id_atencion"
              v-on:keyup.enter="buscarAtencion()"
              append-outer-icon="mdi-magnify"
              @click:append-outer="dialogoBusquedaPac = true"
              :error-messages="errors.id_atencion"
              :disabled="actions === 'UPDATE'"
            >
            </v-text-field>
          </v-col>
          <v-col cols="auto" class="py-1 pr-1">
            <v-text-field
              type="date"
              v-model="editedItem.fecha_apertura"
              placeholder="día/mes/año"
              :label="dateLabel"
            >
            </v-text-field>
          </v-col>
          <v-col cols="auto" class="py-1">
            <v-text-field
              style="width: 6rem !important"
              v-model="editedItem.hora_apertura"
              type="time"
              :label="timeLabel"
              :error-messages="errors.hora_apertura"
            ></v-text-field>
          </v-col>
          <v-col cols="auto" class="py-1">
            <v-autocomplete
              outlined
              dense
              style="width: 10rem !important"
              label="Oxigeno L/min"
              v-model="editedItem.cantidad"
              :items="entriesFlujoConsumo"
              :error-messages="errors.cantidad"
              item-value="cantidad"
              item-text="descripcion"
              clearable
            >
            </v-autocomplete>
          </v-col>
        </v-row>
        <v-row>
          <v-col cols="auto" class="py-1 px-1">
            <v-text-field
              dense
              style="width: 17rem !important"
              v-bind:value="atencion.ApellidosNombres"
              label="Paciente"
              :error-messages="errors.id_paciente"
              :disabled="actions === 'UPDATE'"
            >
            </v-text-field>
          </v-col>
          <v-col cols="auto" class="py-1">
            <v-text-field
              dense
              v-bind:value="atencion.Servicio"
              placeholder="Servicio"
              label="Servicio"
              :disabled="actions === 'UPDATE'"
            ></v-text-field>
          </v-col>
        </v-row>
        <v-row>
          <v-col cols="6" class="py-1 px-1">
            <v-autocomplete
              dense
              solo
              class="form-control"
              label="Seleccione el prescriptor"
              v-model="editedItem.id_empleado_prescribe"
              :items="entriesPrescriptores"
              :error-messages="errors.id_empleado_prescribe"
              item-value="IdEmpleado"
              item-text="ApellidosNombres"
              clearable
            >
            </v-autocomplete>
          </v-col>
          <v-col cols="6" class="py-1 px-1">
            <v-text-field
              dense
              solo
              label="N° Receta"
              style="width: 15rem !important"
              v-model="editedItem.receta"
              :error-messages="errors.receta"
            >
            </v-text-field>
          </v-col>
        </v-row>
        <v-divider></v-divider>
        <fieldset class="mb-1">
          <legend style="font-size: 11px !important">FUENTE DE OXIGENO</legend>
          <v-row>
            <v-col cols="auto" class="py-1 px-1">
              <v-select
                outlined
                dense
                hide-details
                style="width: 15rem !important"
                label="Tipo Fuente"
                v-model="editedItem.tipo_flujo_contenedor"
                :items="entriesTiposFlujoContenedor"
                :error-messages="errors.tipo_flujo_contenedor"
                item-value="value"
                item-text="value"
              >
              </v-select>
            </v-col>
            <v-col cols="auto" class="py-1 px-1">
              <v-autocomplete
                outlined
                dense
                hide-details
                style="width: 15rem !important"
                label="Contenedor"
                v-model="contenedorSelected"
                :items="contenedoresItemsFilter"
                :disabled="editedItem.tipo_flujo_contenedor === 'RED'"
                append-outer-icon="mdi-plus-circle-outline"
                @click:append-outer="addContenedores()"
                return-object
              >
              </v-autocomplete>
            </v-col>
          </v-row>
          <v-row>
            <v-col cols="12" class="py-1 px-1">
              <v-data-table
                :headers="headers"
                no-data-text="No se ha seleccionado ninguna fuente de oxigeno"
                full-width
                dense
                :items="editedItem.contenedores"
                :footer-props="{
                  'items-per-page-options': [5],
                }"
                :items-per-page="5"
                ><template v-slot:item.actions="{ item }">
                  <v-btn
                    icon
                    @click="removeContenedor(item)"
                    :disabled="editedItem.tipo_flujo_contenedor === 'RED'"
                    ><v-icon color="error">mdi-minus-circle-outline</v-icon>
                  </v-btn>
                </template>
              </v-data-table>
            </v-col>
          </v-row>
        </fieldset>
        <modal-atenciones-red
          :showModal.sync="dialogoBusquedaPac"
          :return.sync="atencion"
        ></modal-atenciones-red>
      </v-card-text>
      <v-card-actions>
        <v-spacer></v-spacer>
        <v-btn color="error" @click="dialogState = false">CANCELAR</v-btn>
        <v-btn color="primary" @click="save()">GUARDAR</v-btn>
      </v-card-actions>
    </v-card>
  </v-dialog>
</template>

<script>
export default {
  props: {
    dialog: { type: Boolean, default: false },
    actions: { type: String, default: "CREATE" },
    prescripcion: { type: Object },
  },
  components: {
    ModalAtencionesRed: () => import("./ModalAtencionesRed"),
  },
  data: () => ({
    loading: false,
    dialogoBusquedaPac: false,
    editedItem: {
      id_paciente: null,
      id_empleado_prescribe: null,
      id_atencion: null,
      cantidad: null,
      fecha_apertura: "",
      hora_apertura: "",
      receta: null,
      tipo_flujo_contenedor: "RED",
      contenedores: [],
    },
    atencion: {
      ApellidosNombres: null,
      IdAtencion: null,
      Servicio: null,
    },
    rules: {
      counter: (value) => 1 <= value <= 15 || "Min 1 - Max 15",
    },
    entriesPrescriptores: [],
    entriesFlujoConsumo: [],
    entriesContenedores: [],
    contenedorSelected: null,
    entriesTiposFlujoContenedor: [{ value: "RED" }, { value: "CILINDRO" }],
    errors: [],
    headers: [],
  }),
  computed: {
    formTitle() {
      return this.actions === "CREATE"
        ? "Formulario Nueva Prescripción"
        : "Formulario Actualizar Consumo";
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
            Object.assign(this.editedItem, this.prescripcion);
            if (this.editedItem.tipo_flujo_contenedor != "RED") {
              this.editedItem.contenedores = [];
            }
            this.editedItem.receta = null;
            //this.editedItem.cantidad = null;
            this.buscarAtencion();
          } else {
            this.editedItem.contenedores = [
              {
                id: "1",
                id_tipo_contenedor: "5",
                disponibilidad: ".14",
                capacidad: "100000.00",
                serie: "R. HOSPITAL 01",
                n_iden_propietario: "20230089630",
                tipo: "RED",
                text: "R. HOSPITAL 01-RED",
              },
            ];
          }
          //this.initState();
        }
        return this.dialog;
      },
      set(val) {
        if (val === false) {
          Object.assign(this.editedItem, {
            id_paciente: null,
            id_empleado_prescribe: null,
            id_atencion: null,
            cantidad: null,
            fecha_apertura: "",
            hora_apertura: "",
            receta: null,
            tipo_flujo_contenedor: "RED",
            contenedores: [],
          });
          Object.assign(this.atencion, {
            ApellidosNombres: null,
            IdAtencion: null,
            Servicio: null,
          });
          this.errors = [];
        }
        this.$emit("update:dialog", val);
      },
    },
    contenedoresItems() {
      return this.entriesContenedores.map((entry) => {
        const text = `${entry.serie}-${entry.tipo}`;
        return Object.assign({}, entry, { text });
      });
    },
    contenedoresItemsFilter() {
      return this.contenedoresItems.filter((entry) => {
        const { id_tipo_contenedor } = entry;
        if (
          this.editedItem.tipo_flujo_contenedor === "CILINDRO" &&
          id_tipo_contenedor == 1
        ) {
          return true;
        }
        if (
          this.editedItem.tipo_flujo_contenedor !== "CILINDRO" &&
          id_tipo_contenedor != 1
        ) {
          return true;
        }
        return false;
      });
    },
  },
  watch: {
    "atencion.IdAtencion": {
      handler: function (val, oldVal) {
        this.editedItem.id_atencion = val;
      },
    },
    "atencion.IdPaciente": {
      handler: function (val, oldVal) {
        this.editedItem.id_paciente = val;
      },
    },
    "editedItem.tipo_flujo_contenedor": {
      handler: function (val, oldVal) {
        let contenedores = this.editedItem.contenedores;
        if (val === "CILINDRO") {
          contenedores = contenedores.filter(
            (item) => item.id_tipo_contenedor == 1
          );
        } else {
          contenedores.forEach((element, index) => {
            if (element.id_tipo_contenedor == 1) {
              contenedores.splice(index, 1);
            }
          });
          contenedores = [
            {
              id: "1",
              id_tipo_contenedor: "5",
              disponibilidad: ".14",
              capacidad: "100000.00",
              serie: "R. HOSPITAL 01",
              n_iden_propietario: "20230089630",
              tipo: "RED",
              text: "R. HOSPITAL 01-RED",
            },
          ];
        }
        this.editedItem.contenedores = contenedores;
      },
    },
  },
  mounted() {
    this.getPrescriptores();
    this.getFlujoConsumo();
    this.getContenedores();
    this.headers = [
      { text: "Serie", value: "serie", sortable: false, width: "22%" },
      { text: "Tipo", value: "tipo", sortable: false, width: "26%" },
      { text: "Capacidad", value: "capacidad", sortable: false, width: "20%" },
      {
        text: "Disponibilidad",
        value: "disponibilidad",
        sortable: false,
        width: "20%",
      },
      { text: "", value: "actions", sortable: false, width: "12%" },
    ];
  },
  methods: {
    initState() {
      let date = Moment(new Date()).format("YYYY-MM-DD HH:mm");
      this.editedItem.fecha_apertura = date.substr(0, 10);
      this.editedItem.hora_apertura = date.substr(11, 17);
    },
    getContenedores() {
      axios
        .post("/api/oxigeno/contenedor/select-from-hospital")
        .then(({ data }) => {
          this.entriesContenedores = data;
        })
        .catch((error) => {
          Toast.fire({
            icon: "error",
            title: error.response.data.message,
          });
        });
    },
    getPrescriptores() {
      axios
        .post("/api/oxigeno/prescriptores-select")
        .then(({ data }) => {
          this.entriesPrescriptores = data.resultados;
        })
        .catch((error) => {
          Toast.fire({
            icon: "error",
            title: error.response.data.message,
          });
        });
    },
    getFlujoConsumo() {
      axios
        .post("/api/oxigeno/flujo-consumo-select")
        .then(({ data }) => {
          this.entriesFlujoConsumo = data.resultados;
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
      this.editedItem.id_empleado_apertura = id;
      let resp = [];
      this.editedItem.contenedores.forEach((element) => {
        resp.push(element.id);
      });
      if (this.editedItem.contenedores.length === 0) {
        return this.$store.dispatch("SWAL_MESSAGE", {
          message: "Debes de seleccionar al menos una fuente de oxigeno",
        });
      }
      this.editedItem.id_contenedores = resp;
      let url_action =
        this.actions === "UPDATE"
          ? "/api/oxigeno/prescripcion/update"
          : "/api/oxigeno/prescripcion/store";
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
    buscarAtencion() {
      this.loading = true;
      this.items = [];
      axios
        .post("/api/oxigeno/buscar/atenciones", {
          tipo: "IdAtencion",
          parametro: this.editedItem.id_atencion,
          page: 1,
          pagesize: 6,
        })
        .then(({ data }) => {
          if (data.resultado.data.length > 0) {
            this.atencion = data.resultado.data[0];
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
        })
        .finally(() => {
          this.loading = false;
        });
    },
    addContenedores() {
      if (this.contenedorSelected != null) {
        let foundIndex = null;
        foundIndex = this.editedItem.contenedores.findIndex(
          (x) => x.id === this.contenedorSelected.id
        );
        if (foundIndex === -1) {
          this.editedItem.contenedores.push(this.contenedorSelected);
          this.contenedorSelected = null;
        } else {
          window.alert("Contendor ya registrado");
        }
      } else {
        window.alert("Seleccione primero un contenedor");
      }
    },
    removeContenedor(item) {
      let foundIndex = null;
      foundIndex = this.editedItem.contenedores.findIndex(
        (x) => x.id === item.id
      );
      if (foundIndex != -1) {
        this.editedItem.contenedores.splice(foundIndex, 1);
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
fieldset {
  display: block;
  margin-inline-start: 2px !important;
  margin-inline-end: 2px !important;
  padding-block-start: 0.35em !important;
  padding-inline-start: 0.75em !important;
  padding-inline-end: 0.75em !important;
  padding-block-end: 0.625em !important;
  min-inline-size: min-content !important;
  border-width: 1px !important;
  border-style: groove !important;
  border-color: threedface !important;
  border-image: initial !important;
  width: 100%;
  height: 100%;
}
legend {
  font-size: 14px;
  display: block !important;
  padding-inline-start: 2px !important;
  padding-inline-end: 2px !important;
  border-width: initial !important;
  border-style: none !important;
  border-color: initial !important;
  border-image: initial !important;
}
</style>
