<template>
  <v-dialog v-model="dialogState" max-width="60rem">
    <v-card>
      <v-card-title>
        <span class="headline">{{ formTitle }}</span>
      </v-card-title>
      <v-card-text>
        <v-row>
          <v-col cols="auto" class="py-1">
            <v-autocomplete
              outlined
              dense
              style="width: 15rem !important"
              label="Motivo"
              v-model="editedItem.id_motivo"
              :items="entriesMotivosMovimiento"
              :error-messages="errors.id_motivo"
              item-value="id"
              item-text="nombre"
            >
            </v-autocomplete>
          </v-col>
          <v-col cols="auto" class="py-1 px-1">
            <v-autocomplete
              outlined
              dense
              style="width: 15rem !important"
              label="Serv. Origen"
              v-model="editedItem.id_servicio_origen"
              :items="entriesServicios"
              :error-messages="errors.id_servicio_origen"
              item-value="IdServicio"
              item-text="Nombre"
            >
            </v-autocomplete>
          </v-col>
          <v-col cols="auto" class="py-1 pr-1">
            <v-autocomplete
              outlined
              dense
              style="width: 15rem !important"
              label="Serv. Destino"
              v-model="editedItem.id_servicio_destino"
              :items="entriesServicios"
              :error-messages="errors.id_servicio_destino"
              item-value="IdServicio"
              item-text="Nombre"
            >
            </v-autocomplete>
          </v-col>
        </v-row>
        <v-row>
          <v-col cols="auto" class="py-1">
            <v-text-field
              type="date"
              dense
              v-model="editedItem.fecha_traslado"
              :error-messages="errors.fecha_traslado"
              placeholder="día/mes/año"
              label="Fecha traslado"
            >
            </v-text-field>
          </v-col>
          <v-col cols="auto" class="py-1">
            <v-text-field
            dense
              style="width: 6rem !important"
              v-model="editedItem.hora_traslado"
              type="time"
              label="Hora traslado"
              :error-messages="errors.hora_traslado"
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
    item: { type: Object },
  },
  components: {
    //ModalAtencionesRed: () => import("./ModalAtencionesRed"),
  },
  data: () => ({
    loading: false,
    dialogoBusquedaPac: false,
    editedItem: {
      id_paciente: null,
      paciente: null,
      id_motivo: "4",
      id_servicio_origen: null,
      id_servicio_destino: null,
      id_empleado_registra: null,
      id_empleado_transporta: null,
      id_empleado_recibe: null,
      fecha_traslado: null,
      observacion: null,
    },
    rules: {
      counter: (value) => 1 <= value <= 15 || "Min 1 - Max 15",
    },
    entriesMotivosMovimiento: [],
    entriesServicios: [],
    errors: [],
  }),
  computed: {
    formTitle() {
      return this.actions === "CREATE"
        ? "Nueva Prescripción"
        : "Actualizar Consumo";
    },
    dialogState: {
      get() {
        if (this.dialog) {
          if (this.actions === "UPDATE") {
            this.editedItem = this.item;
            this.editedItem.receta = null;
            //this.editedItem.cantidad = null;
            this.buscarAtencion();
          }
          this.initState();
        }
        return this.dialog;
      },
      set(val) {
        if (val === false) {
          this.editedItem = {
            id_paciente: null,
            id_atencion: null,
            cantidad: null,
            fecha_apertura: "",
            hora_apertura: "",
          };
          this.atencion = {
            ApellidosNombres: null,
            IdAtencion: null,
            Servicio: null,
          };
          this.errors = [];
        }
        this.$emit("update:dialog", val);
      },
    },
  },
  watch: {
    "atencion.IdAtencion": {
      handler: function (val, oldVal) {
        this.editedItem.id_atencion = val;
      },
    },
  },
  mounted() {
    this.getMotivosMovimiento();
    this.getServicios();
  },
  methods: {
    initState() {
      let date = Moment(new Date()).format("YYYY-MM-DD HH:mm");
      this.editedItem.fecha_traslado = date.substr(0, 10);
      this.editedItem.hora_traslado = date.substr(11, 17);
    },
    getMotivosMovimiento() {
      axios
        .post("/api/oxigeno/movimiento-contenedor/motivos-select")
        .then(({ data }) => {
          this.entriesMotivosMovimiento = data.resultados;
        })
        .catch((error) => {
          Toast.fire({
            icon: "error",
            title: error.response.data.message,
          });
        });
    },
    getServicios() {
      axios
        .post("/api/oxigeno/movimiento-contenedor/servicios-select")
        .then(({ data }) => {
          this.entriesServicios = data.resultados;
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
    save() {
      let id = this.$store.getters.GET_USER_ID;
      this.editedItem.id_empleado_apertura = id;
      let url_action =
        this.actions === "UPDATE"
          ? "/api/oxigeno/item/update"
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
