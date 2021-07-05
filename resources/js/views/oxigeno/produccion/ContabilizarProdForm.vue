<template>
  <v-dialog v-model="dialogState" max-width="45rem">
    <v-card>
      <v-card-title>
        <span class="headline">{{ formTitle }}</span>
      </v-card-title>
      <v-card-text>
        <v-row>
          <v-col cols="12" class="py-1 px-1">
            <v-select
              dense
              solo
              hide-details
              disabled
              v-model="editedItem.produccion.id_contenedor"
              :error-messages="errors.id_contenedor"
              item-text="descripcion"
              item-value="id"
              :items="entriesPlantas"
              label="Seleccione planta productora"
              class="mt-0 pt-0"
            >
            </v-select>
          </v-col>
        </v-row>
        <v-row>
          <v-col cols="12" class="py-1 px-1">
            <v-select
              dense
              solo
              hide-details
              disabled
              v-model="editedItem.id_contenedor_red"
              item-text="descripcion"
              item-value="id"
              :items="entriesContenedores"
              label="Seleccione cilindro/red a re-abastecer:"
              class="mt-0 pt-0"
            >
            </v-select>
          </v-col>
        </v-row>
        <v-row>
          <v-col cols="6" class="py-1 pl-1">
            <v-autocomplete
              solo
              label="Responsable de planta"
              v-model="editedItem.produccion.responsable_planta"
              :items="entriesPersonal"
              :error-messages="errors.responsable_planta"
              item-value="ApellidosNombres"
              item-text="ApellidosNombres"
              clearable
            >
            </v-autocomplete>
          </v-col>
          <v-col cols="6" class="py-1 pr-1">
            <v-autocomplete
              solo
              label="Químico responsable"
              v-model="editedItem.produccion.quimico_responsable"
              :items="entriesPersonal"
              :error-messages="errors.quimico_responsable"
              item-value="ApellidosNombres"
              item-text="ApellidosNombres"
              clearable
            >
            </v-autocomplete>
          </v-col>
        </v-row>
        <v-row>
          <v-col cols="auto" class="py-2 pr-1">
            <v-text-field
              v-model="editedItem.produccion.registro_sanitario"
              :error-messages="errors.registro_sanitario"
              label="Registro sanitario (Opcional)"
              class="my-0 py-0"
            >
            </v-text-field> </v-col
        ></v-row>
      </v-card-text>
      <v-card-actions>
        <v-spacer></v-spacer>
        <v-btn color="error" @click="dialogState = false">CANCELAR</v-btn>
        <v-btn color="primary" @click="closeLote()">GUARDAR</v-btn>
      </v-card-actions>
    </v-card>
  </v-dialog>
</template>

<script>
export default {
  props: {
    dialog: { type: Boolean, default: false },
    actions: { type: String, required: false, default: "CREATE" },
  },
  components: {
    //ModalAtencionesRed: () => import("./ModalAtencionesRed"),
  },
  data: () => ({
    loading: false,
    dialogoBusquedaPac: false,
    editedItem: {
      id_empleado: null,
      contenedores: [],
      id_contenedor_red: 1,
      cantidad: null,
      produccion: {
        id: null,
        id_contenedor: 1067,
        lote: null,
        fecha: null,
        hora: null,
        responsable_planta: null,
        quimico_responsable: null,
        cantidad_llenado: null,
        estado: null,
      },
      fecha_apertura: "",
      hora_apertura: "",
      receta: null,
    },
    rules: {
      counter: (value) => 1 <= value <= 15 || "Min 1 - Max 15",
    },
    entriesContenedores: [],
    entriesPlantas: [],
    entriesPersonal: [],
    items_detail: [],
    errors: [],
  }),
  computed: {
    formTitle() {
      return this.actions === "CREATE"
        ? "Formulario Contabilizar Producción"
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
          this.initState();
        }
        return this.dialog;
      },
      set(val) {
        if (val === false) {
          (this.editedItem = {
            id_empleado: null,
            contenedores: [],
            id_contenedor_red: 1,
            cantidad: null,
            produccion: {
              id: null,
              id_contenedor: 1067,
              lote: null,
              fecha: null,
              hora: null,
              responsable_planta: null,
              quimico_responsable: null,
              cantidad_llenado: null,
              estado: null,
            },
            fecha_apertura: "",
            hora_apertura: "",
            receta: null,
          }),
            (this.errors = []);
        }
        this.$emit("update:actions", "SUCCESS");
        this.$emit("update:dialog", val);
      },
    },
  },
  watch: {},
  created() {
    this.editedItem.id_empleado = this.$store.getters.GET_USER_ID;
  },
  mounted() {
    this.getPrescriptores();
    this.getPersonal();
    this.getFlujoConsumo();
    this.getPlantas();
    this.getContenedores();
  },
  methods: {
    initState() {
      let date = Moment(new Date()).format("YYYY-MM-DD HH:mm");
      this.editedItem.fecha_apertura = date.substr(0, 10);
      this.editedItem.hora_apertura = date.substr(11, 17);
    },
    getPersonal() {
      axios
        .post("/api/oxigeno/personal-select")
        .then(({ data }) => {
          this.entriesPersonal = data.resultados;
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
    getPlantas() {
      axios
        .post("/api/oxigeno/contenedor/select", { consulta: "IP" })
        .then(({ data }) => {
          this.entriesPlantas = data;
        });
    },

    getContenedores() {
      axios
        .post("/api/oxigeno/contenedor/select", { consulta: "IPR" })
        .then(({ data }) => {
          this.entriesContenedores = data;
        });
    },
    closeLote() {
      this.loading = true;
      this.editedItem.id_empleado = this.$store.getters.GET_USER_ID;
      axios
        .post("/api/oxigeno/prescripciones/lote/cerrar", this.editedItem)
        .then(({ data }) => {
          if (data.status == "200") {
            Toast.fire({
              icon: "success",
              title: data.message,
            });
            this.dialogState = false;
          } else {
            Toast.fire({
              icon: "error",
              title: data.message,
            });
          }
        })
        .finally(() => {
          this.loading = false;
        });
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
