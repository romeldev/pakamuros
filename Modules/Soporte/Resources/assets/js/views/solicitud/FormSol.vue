<template>
  <div>
    <v-dialog v-model="dialogState" max-width="50rem">
      <v-card>
        <v-card-title>
          <span class="headline">{{ formTitle }}</span>
        </v-card-title>
        <v-card-text>
          <div class="row">
            <div class="col-md-6">
              <v-select
                v-model="itemForm.motivo_id"
                :error-messages="itemForm.errors.getAll('motivo_id')"
                :hide-details="!itemForm.errors.has('motivo_id')"
                :items="entriesMotivos"
                dense
                label="MOTIVO"
                outlined
              >
              </v-select>
            </div>
            <div class="col-md-6">
              <v-select
                v-model="itemForm.tipo_justificacion_id"
                :error-messages="
                  itemForm.errors.getAll('tipo_justificacion_id')
                "
                :hide-details="!itemForm.errors.has('tipo_justificacion_id')"
                :items="entriesTiposJust"
                dense
                label="TIPO JUSTIFICACIÓN"
                outlined
              >
              </v-select>
            </div>
            <div class="col-12">
              <fieldset>
                <legend><h3>JUSTIFICACIÓN</h3></legend>
                <div class="row">
                  <div class="col-md-4">
                    <v-text-field
                      v-model="itemForm.justificacion"
                      :error-messages="itemForm.errors.getAll('justificacion')"
                      :hide-details="!itemForm.errors.has('justificacion')"
                      dense
                      label="CODIGO"
                      outlined
                    >
                    </v-text-field>
                  </div>
                  <div class="col-md-4">
                    <v-text-field
                      v-model="itemForm.fecha_justificacion"
                      :error-messages="
                        itemForm.errors.getAll('fecha_justificacion')
                      "
                      :hide-details="
                        !itemForm.errors.has('fecha_justificacion')
                      "
                      dense
                      type="date"
                      label="FECHA EMISION"
                      outlined
                    >
                    </v-text-field>
                  </div>
                  <div class="col-md-4">
                    <v-text-field
                      v-model="itemForm.hora_justificacion"
                      :error-messages="
                        itemForm.errors.getAll('hora_justificacion')
                      "
                      :hide-details="!itemForm.errors.has('hora_justificacion')"
                      dense
                      type="time"
                      label="HORA EMISION"
                      outlined
                    >
                    </v-text-field>
                  </div>
                </div>
              </fieldset>
            </div>
            <div class="col-12">
              <fieldset>
                <legend>
                  <h3>PACIENTE</h3>
                </legend>
                <div class="row">
                  <div class="col-md-4">
                    <v-text-field
                      v-model="itemForm.paciente_hc"
                      :error-messages="itemForm.errors.getAll('paciente_hc')"
                      :hide-details="!itemForm.errors.has('paciente_hc')"
                      dense
                      label="N° H.C."
                      outlined
                      append-outer-icon="mdi-magnify"
                      v-on:keyup.enter="getPaciente()"
                      @change="getPaciente()"
                      @click:append-outer="openSearchPaciente()"
                    >
                    </v-text-field>
                  </div>
                  <template v-if="!isNull(paciente.ApellidosNombres)">
                    <div class="col-md-8">
                      <div>
                        <h4>{{ paciente.ApellidosNombres }}</h4>
                      </div>
                    </div>
                  </template>
                  <div class="col-md-6">
                    <v-select
                      v-model="itemForm.servicio_id"
                      :error-messages="itemForm.errors.getAll('servicio_id')"
                      :hide-details="!itemForm.errors.has('servicio_id')"
                      :items="entriesServicios"
                      dense
                      label="SERVICIO"
                      outlined
                    >
                    </v-select>
                  </div>
                </div>
              </fieldset>
            </div>
            <div class="col-12">
              <v-textarea
                v-model="itemForm.description"
                :error-messages="itemForm.errors.getAll('description')"
                :hide-details="!itemForm.errors.has('description')"
                dense
                rows="3"
                label="DETALLES"
                outlined
              ></v-textarea>
            </div>
          </div>
        </v-card-text>
        <v-card-actions>
          <v-spacer></v-spacer>
          <v-btn color="error" @click="dialogState = false">CANCELAR</v-btn>
          <v-btn color="primary" @click="save()">GUARDAR</v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>
    <modal-paciente
      :showModal.sync="show.modalPaciente"
      :item.sync="paciente"
    ></modal-paciente>
  </div>
</template>

<script>
import ModalPaciente from "@moduleSoporte/components/ModalPaciente.vue";
export default {
  props: {
    dialog: { type: Boolean, default: false },
    actions: { type: String, default: "CREATE" },
    item: { type: Object },
  },
  components: {
    ModalPaciente,
  },
  data: () => ({
    url_root: "soporte/solicitud",
    loading: false,
    entriesMotivos: new Array(),
    entriesTiposJust: new Array(),
    entriesServicios: new Array(),
    itemForm: new Form({
      id: null,
      empleado_id: null,
      estado_id: null,
      motivo_id: null,
      paciente_id: null,
      paciente_hc: null,
      servicio_id: null,
      tipo_justificacion_id: null,
      justificacion: null,
      description: null,
    }),
    show: {
      modalPaciente: false,
    },
    paciente: {},
    errors: [],
  }),
  computed: {
    is_create() {
      return this.actions === "CREATE";
    },
    formTitle() {
      return this.is_create
        ? "FORMULARIO NUEVA SOLICITUD DE SOPORTE"
        : "FORMULARIO ACTUALIZAR SOLICITUD DE SOPORTE";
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
          this.itemForm.reset();
          this.errors = [];
        }
        this.$emit("update:dialog", val);
      },
    },
  },
  watch: {
    dialog(val) {
      if (this.actions === "UPDATE") {
        this.itemForm.fill({ ...this.item });
      }
    },
    paciente(val) {
      if (val.IdPaciente) {
        this.itemForm.paciente_id = val.IdPaciente;
        this.itemForm.paciente_hc = val.NroHistoriaClinica;
      }
    },
  },
  mounted() {
    //this.getValuesForm();
  },
  methods: {
    initState() {
      this.getValuesForm();
    },
    openSearchPaciente() {
      this.show.modalPaciente = true;
    },
    async getValuesForm() {
      await axios.get(`/${this.url_root}/form`).then(({ data }) => {
        this.entriesMotivos = data.motivos;
        this.entriesTiposJust = data.tipos_justificaciones;
        this.entriesServicios = data.servicios;
      });
    },
    async getPaciente() {
      await axios
        .get(
          `/${this.url_root}/search-paciente?hc=${this.itemForm.paciente_hc}`
        )
        .then(({ data }) => {
          this.paciente = data.paciente;
        });
    },
    save() {
      let url_action = `/${this.url_root}/${
        this.is_create ? "store" : "update"
      }`;
      this.itemForm
        .post(url_action, this.itemForm)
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
          if (error.response.status == 422) {
            Toast.fire({
              icon: "error",
              title: "Los datos ingresados no son validos",
            });
            this.errors = error.response.data.errors;
          } else {
            Toast.fire({
              icon: "error",
              title: error.response.data.message,
            });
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
