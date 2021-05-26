<template>
  <v-dialog v-model="dialogState" max-width="50vw">
    <v-card>
      <v-card-title>
        <span class="headline">{{ formTitle }}</span>
      </v-card-title>
      <v-card-text>
        <v-row>
          <v-col cols="auto" class="py-1 px-1">
            <div class="input-group">
              <span class="input-group-text span-x-small">N° Cuenta:</span>
              <input
                class="form-control height-input-x-small"
                style="width: 6rem !important"
                type="number"
                v-model="editedItem.id_atencion"
                v-on:keyup.enter="buscarAtencion()"
                label="Fecha Inicio"
              />
              <v-btn
                x-small
                fab
                id="btn-x-small"
                @click="dialogoBusquedaPac = true"
              >
                <v-icon>mdi-magnify</v-icon>
              </v-btn>
            </div>
          </v-col>
          <v-col cols="auto" class="py-1 pr-1">
            <div class="input-group">
              <span class="input-group-text span-x-small" id="input-date"
                >Fecha Apertura:
              </span>
              <input
                class="form-control input-x-small"
                type="date"
                v-model="editedItem.fecha_apertura"
                placeholder="día/mes/año"
                label="Fecha Inicio"
              />
            </div>
          </v-col>
          <v-col cols="auto" class="py-1">
            <div class="input-group">
              <span class="input-group-text span-x-small" id="input-date"
                >Hora Apertura:
              </span>
              <input
                class="form-control height-input-x-small"
                style="width: 6rem !important"
                v-model="editedItem.hora_apertura"
                type="time"
                placeholder="día/mes/año"
                label="Fecha Inicio"
              />
            </div>
          </v-col>
        </v-row>
        <v-row>
          <v-col cols="auto" class="py-1 px-1">
            <div class="input-group">
              <span class="input-group-text span-x-small">Paciente:</span>
              <input
                class="form-control height-input-x-small"
                style="width: 17rem !important"
                v-bind:value="atencion.ApellidosNombres"
                label="Fecha Inicio"
              />
            </div>
          </v-col>
          <v-col cols="auto" class="py-1">
            <div class="input-group">
              <span class="input-group-text span-x-small">Servicio: </span>
              <input
                class="form-control input-x-small"
                v-bind:value="atencion.Servicio"
                placeholder="Oxigeno en litros"
                label="Fecha Inicio"
              />
            </div>
          </v-col>
        </v-row>
        <v-row
          ><v-col cols="auto" class="py-1 px-1">
            <div class="input-group">
              <span class="input-group-text span-x-small">Consumo: </span>
              <input
                class="form-control input-x-small"
                type="number"
                min="0"
                v-model="editedItem.cantidad"
                placeholder="Oxigeno en litros"
                label="Fecha Inicio"
              />
            </div> </v-col
        ></v-row>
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
  props: { dialog: { type: Boolean, default: false } },
  components: {
    ModalAtencionesRed: () => import("./ModalAtencionesRed"),
  },
  data: () => ({
    loading: false,
    dialogoBusquedaPac: false,
    editedItem: {
      id_paciente: null,
      id_atencion: null,
      cantidad: null,
      lote: null,
      fecha_apertura: "",
      hora_apertura: "",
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
      return "Formulario Nueva Prescripción";
    },
    dialogState: {
      get() {
        return this.dialog;
      },
      set(val) {
        if (val === false) {
          this.editedItem = {
            id_paciente: null,
            id_atencion: null,
            cantidad: null,
            lote: null,
            fecha_apertura: "",
            hora_apertura: "",
          };
          this.atencion = {
            ApellidosNombres: null,
            IdAtencion: null,
            Servicio: null,
          };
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
    "atencion.IdPaciente": {
      handler: function (val, oldVal) {
        console.log();
        this.editedItem.id_paciente = val;
      },
    },
  },
  mounted() {
    let date = Moment(new Date()).format("YYYY-MM-DD HH:mm");
    console.log(date);
    this.editedItem.fecha_apertura = date.substr(0, 10);
    this.editedItem.hora_apertura = date.substr(11, 17);
  },
  methods: {
    save() {
      let id = this.$store.getters.GET_USER_ID;
      this.editedItem.id_empleado_apertura = id;
      axios
        .post("/api/oxigeno/prescripcion/store", this.editedItem)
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
        .catch((error) => {
          Toast.fire({
            icon: "error",
            title: error.response.data.message,
          });
          if (error.response.status == 422) {
            //console.log(errors);
            this.errors = error.response.data.errors;
          } else {
            this.dialogState = false;
          }
          // console.log(error.config);
        });
    },
    buscarAtencion() {
      this.loading = true;
      this.items = [];
      axios
        .post("/api/oxigeno/buscar/atenciones-covid", {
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
