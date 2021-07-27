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
        <hr />
        <fieldset
          class="mb-1"
          v-if="['1', '2'].some((elem) => elem === editedItem.id_motivo)"
        >
          <legend
            style="
              display: flex !important;
              justify-content: space-around !important;
            "
          >
            <div class="form-check form-check-inline">
              <input
                type="radio"
                class="form-check-input"
                name="procedencia"
                v-model="editedItem.tipo_paciente"
                value="INTERNO"
              />
              <label class="form-check-label" for="flexCheckDefault">
                Paciente (Con N° de cuenta)
              </label>
            </div>
            <div class="form-check form-check-inline">
              <input
                type="radio"
                class="form-check-input"
                name="procedencia"
                v-model="editedItem.tipo_paciente"
                value="EXTERNO"
              />
              <label class="form-check-label" for="flexCheckDefault">
                Externo (Con Boleta)
              </label>
            </div>
          </legend>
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
          </v-row>
        </fieldset>
        <modal-atenciones-red
          :showModal.sync="show.atencionModal"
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
    ModalAtencionesRed: () => import("../produccion/ModalAtencionesRed"),
  },
  data: () => ({
    loading: false,
    dialogoBusquedaPac: false,
    editedItem: {
      id_motivo: "4",
      is_externo: false,
      tipo_paciente: "INTERNO",
      nro_serie: null,
      nro_documento: null,
      id_atencion: null,
      id_paciente: null,
      paciente: null,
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
    entriesPrescriptores: [],
    show: {
      atencionModal: false,
    },
    atencion: {
      ApellidosNombres: null,
      IdAtencion: null,
      Servicio: null,
    },
    errors: [],
  }),
  computed: {
    formTitle() {
      return this.actions === "CREATE"
        ? "Nuevo Movimiento"
        : "Actualizar Movimiento";
    },
    dialogState: {
      get() {
        if (this.dialog) {
          if (this.actions === "UPDATE") {
            this.editedItem = this.item;
            this.editedItem.receta = null;
          }
          this.initState();
        }
        return this.dialog;
      },
      set(val) {
        if (val === false) {
          this.editedItem = {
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
