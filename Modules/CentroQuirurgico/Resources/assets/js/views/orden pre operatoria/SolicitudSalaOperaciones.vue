<template>
  <div>
    <v-toolbar dense outlined flat fixed class="mt-2">
      <v-toolbar-title>Solicitud de sala de operaciones</v-toolbar-title>
    </v-toolbar>
    <div>
      <!-- Seccion Paciente-->
      <v-row>
        <v-col cols="4" class="mb-0 pb-0">
          <div class="form-group">
            <div class="input-group">
              <span class="input-group-text"
              style="width: 150px !important" id="input-date">Fecha: </span>
              <v-text-field
                class="form-control my-0 py-0"
                :error-messages="errors.FechaEstimadaQX"
                name="txtFecha"
                type="date"
                v-model="solicitud.Fecha"
              ></v-text-field>
            </div>
          </div>
        </v-col>
        <v-col cols="8" class="mb-0 pb-0">
          <div class="input-group">
            <span
              class="input-group-text"
              style="width: 200px !important"
              id="inputGroup-sizing-default"
              >Nombres y apellidos:</span
            >
            <v-text-field
              class="form-control my-0 py-0"
              :error-messages="errors.IdPaciente"
              v-model="paciente.ApellidosNombres"
            ></v-text-field>
            <v-btn
              depressed
              class="btn btn-outline-secondary"
              color="primary"
              :loading="dialogoBusquedaPac"
              @click="dialogoBusquedaPac = true"
            >
              Buscar paciente
            </v-btn>
          </div>
        </v-col>
      </v-row>
      <!-- Tipo de diagnostico y diagnostico-->
      <v-row>
        <v-col cols="4" class="py-0">
          <v-radio-group v-model="solicitud.IdFuenteFinanciamiento" row>
            <v-radio
              v-for="(item, i) in fuentesFinanciamiento"
              :key="i"
              :label="item.Descripcion"
              :value="item.IdFuenteFinanciamiento"
            ></v-radio>
          </v-radio-group>
        </v-col>
        <v-col cols="8" class="py-0">
          <div class="input-group">
            <span
              class="input-group-text"
              id="inputGroup-sizing-default"
              style="width: 200px !important"
              >Diagnostivo:</span
            >
            <v-text-field
              class="form-control my-0 py-0"
              :error-messages="errors.diagnostico"
              v-model="diagnostico.Descripcion"
            ></v-text-field>
            <v-btn
              depressed
              class="btn btn-outline-secondary"
              color="primary"
              :loading="dialogoBusquedaDiag"
              @click="dialogoBusquedaDiag = true"
            >
              Buscar diagnostico
            </v-btn>
          </div>
        </v-col>
      </v-row>
      <!-- Sección Intervención quirurgica-->
      <v-row>
        <v-col cols="4" class="py-0">
          <div class="form-group">
            <div class="input-group">
              <span class="input-group-text"
              style="width: 150px !important"
              id="input-date">Fecha intervencion: </span>
              <v-text-field
                class="form-control my-0 py-0"
                :error-messages="errors.FechaEstimadaQX"
                name="txtFecha"
                type="date"
                v-model="solicitud.FechaEstimadaQX"
              ></v-text-field>
            </div>
          </div>
        </v-col>
        <v-col cols="8" class="py-0">
          <div class="input-group">
            <span
              class="input-group-text"
              id="inputGroup-sizing-default"
              style="width: 100px !important"
              >Intervención:</span
            >
            <v-text-field
              class="form-control my-0 py-0"
              :error-messages="errors.DescripcionIntervencion"
              v-model="intervencion.Nombre"
              v-on:keyup.enter="dialogoBusquedaInterv = true"
            ></v-text-field>
            <v-btn
              depressed
              class="btn btn-outline-secondary"
              color="primary"
              :loading="dialogoBusquedaInterv"
              @click="dialogoBusquedaInterv = true"
            >
              Buscar intervención
            </v-btn>
          </div>
        </v-col>
      </v-row>
      <v-row>
        <v-col cols="4" class="py-0">
          <div class="input-group">
            <v-autocomplete
              :error-messages="errors.IdMedico"
              dense
              solo
              hide-details
              single-line
              class="form-control"
              label="Seleccione cirujano"
              v-model="solicitud.IdMedico"
              :items="cirujanos"
              item-value="IdMedico"
              item-text="ApellidosNombres"
              clearable
            >
            </v-autocomplete>
          </div>
        </v-col>
        <v-col cols="4" class="py-0">
          <div class="form-group">
            <div class="input-group">
              <span class="input-group-text" style="width: 200px !important" id="input-edad"
                >Tiempo Operatorio (Min):
              </span>
              <v-text-field
                type="time"
                :error-messages="errors.TiempoOperatorio"
                class="form-control my-0 py-0"
                v-model="solicitud.TiempoOperatorio"
              ></v-text-field>
            </div>
          </div>
        </v-col>
        <v-col cols="4" class="py-0">
          <div class="form-group">
            <div class="input-group">
              <span class="input-group-text" style="width: 200px !important" id="input-edad"
                >Tiempo Anestesia (Min):
              </span>
              <v-text-field
                type="time"
                :error-messages="errors.TiempoAnestesia"
                class="form-control my-0 py-0"
                v-model="solicitud.TiempoAnestesia"
              ></v-text-field>
            </div>
          </div>
        </v-col>
      </v-row>
      <v-row>
        <v-col cols="12" class="pt-0">
          <div class="input-group">
            <v-autocomplete
              :error-messages="errors.Asistentes"
              dense
              solo
              hide-details
              single-line
              multiple
              class="form-control"
              label="Seleccione asistentes"
              v-model="solicitud.Asistentes"
              :items="asistentes"
              item-value="IdEmpleado"
              item-text="ApellidosNombres"
              clearable
            >
            </v-autocomplete>
          </div>
        </v-col>
      </v-row>
      <v-row>
        <v-col cols="4" class="py-0">
          <div class="form-group">
            <div class="input-group">
              <span class="input-group-text"
              style="width: 150px !important" id="input-edad">Hemoglobina: </span>
              <v-text-field
                type="text"
                :error-messages="errors.Hemoglobina"
                class="form-control my-0 py-0"
                v-model="solicitud.Hemoglobina"
              ></v-text-field>
            </div>
          </div>
        </v-col>
        <v-col cols="4" class="py-0">
          <div class="form-group">
            <div class="input-group">
              <span class="input-group-text" style="width: 200px !important" id="input-edad">Grupo sanguineo: </span>
              <v-text-field
                type="text"
                :error-messages="errors.GrupoSanguineo"
                class="form-control my-0 py-0"
                v-model="solicitud.GrupoSanguineo"
              ></v-text-field>
            </div>
          </div>
        </v-col>
        <v-col cols="4" class="py-0">
          <v-checkbox
            v-model="solicitud.NecesitaTransfusion"
            :label="`Necesita transfusión?: ${
              solicitud.NecesitaTransfusion ? 'Si' : 'No'
            }`"
          ></v-checkbox>
        </v-col>
      </v-row>
      <v-row>
        <v-col cols="4" class="pt-0">
          <div class="input-group">
            <span
              class="input-group-text"
              id="inputGroup-sizing-default"
              style="width: 150px !important"
              >Procedencia:</span
            >
            <div>
              <v-autocomplete
                dense
                solo
                hide-details
                single-line
                class="form-control"
                label="Seleccione la procedencia"
                v-model="orden.IdProcedencia"
                :items="procedencias"
                item-value="IdDepartamento"
                item-text="Nombre"
                persistent-hint
                clearable
                @change="buscarServicoPorIdProcedencia()"
              ></v-autocomplete>
            </div>
          </div>
        </v-col>
        <v-col cols="4" class="pt-0">
          <div class="input-group">
            <span
              class="input-group-text"
              id="inputGroup-sizing-default"
              style="width: 200px !important"
              >Servicio:</span
            >
            <div>
              <v-autocomplete
                dense
                solo
                hide-details
                single-line
                class="form-control"
                label="Seleccione el servicio"
                v-model="orden.IdServicio"
                :items="servicios"
                item-value="IdServicio"
                item-text="Nombre"
                clearable
              >
              </v-autocomplete>
            </div>
          </div>
        </v-col>
      </v-row>
      <v-row>
        <v-col class="py-0">
          <div class="input-group">
            <span class="input-group-text">Observaciones</span>
            <textarea
              class="form-control my-0 py-0"
              aria-label="With textarea"
              v-model="solicitud.Observaciones"
            ></textarea>
          </div>
        </v-col>
      </v-row>
      <button class="btn btn-block btn-primary text-white mt-3" @click="save()">
        Registrar
      </button>
    </div>
    <modal-diagnostico
      :showModal.sync="dialogoBusquedaDiag"
      :return.sync="diagnostico"
    ></modal-diagnostico>
    <modal-intervencion
      :showModal.sync="dialogoBusquedaInterv"
      :return.sync="intervencion"
    ></modal-intervencion>
    <modal-paciente
      :showModal.sync="dialogoBusquedaPac"
      :return.sync="paciente"
    ></modal-paciente>
    <modal-atenciones
      :showModal.sync="dialogoBusquedaAtenc"
      :searchParam="paciente.IdPaciente"
      :return.sync="atencion"
    ></modal-atenciones>
  </div>
</template>

<script>
//import ModalDiagnostico from "../../laboratorio/ModalDiagnostico";
import ModalDiagnostico from "../ModalCIE10";
import ModalPaciente from "../ModalPaciente";
import ModalIntervencion from "../ModalIntervencion";
import ModalAtenciones from "../ModalAtenciones";
export default {
  components: {
    ModalDiagnostico,
    ModalIntervencion,
    ModalPaciente,
    ModalAtenciones,
  },
  data: () => ({
    loading: {
      btnDiagnostico: false,
      btnIntervencion: false,
      btnSave: false,
    },
    disabledBtnAten: false,
    dialogoBusquedaDiag: false,
    dialogoBusquedaInterv: false,
    dialogoBusquedaPac: false,
    dialogoBusquedaAtenc: false,
    diagnostico: {
      IdDiagnostico: "",
      Descripcion: "",
      CodigoCIE10: "",
    },
    intervencion: {
      IdProducto: "",
      Nombre: "",
      Codigo: "",
    },
    paciente: {
      IdPaciente: "",
      ApellidosNombres: "",
      NroHistoriaClinica: "",
      NroDocumento: "",
      DireccionDomicilio: "",
      FechaNacimiento: "1985-07-20 00:00:00.000",
      IdTipoSexo: 1,
    },
    atencion: null,
    fuentesFinanciamiento: [],
    cirujanos: [],
    asistentes: [],
    procedencias: [],
    servicios: [],
    asistentesSelected: [],
    solicitud: {
      FechaEstimadaQX: new Date().toISOString().substr(0, 10),
      Fecha: new Date().toISOString().substr(0, 10),
      IdSolicitudSalaOperaciones: null,
      IdOrdenOperatoria: null,
      IdPaciente: null,
      IdAtencion: null,
      IdFuenteFinanciamiento: null,
      IdDiagnostico: null,
      IdProducto: null,
      TiempoOperatorio: null,
      TiempoAnestesia: null,
      IdMedico: null,
      Hemoglobina: null,
      GrupoSanguineo: null,
      NecesitaTransfusion: false,
      Observaciones: null,
      IdUsuario: null,
      Asistentes: [],
    },
    orden: {
      IdOrdenOperatoria: null,
      IdPaciente: null,
      IdProcedencia: 1,
      IdServicio: null,
    },
    menu: false,
    errors: {
      FechaEstimadaQX: null,
      IdPaciente: null,
      IdAtencion: null,
      IdFuenteFinanciamiento: null,
      IdDiagnostico: null,
      DescripcionDiagnostico: null,
      IdProductoIntervencion: null,
      DescripcionIntervencion: null,
      TiempoOperatorio: null,
      TiempoAnestesia: null,
      IdMedicoCirujano: null,
      DescripcionCirujano: null,
      IdEmpleadoAsistente: null,
      DescripcionAsistente: null,
      Hemoglobina: null,
      GrupoSanguineo: null,
      NecesitaTransfusion: false,
      Observaciones: null,
      IdEmpleado: null,
    },
  }),
  watch: {
    paciente(val) {
      let idTipoSexo = parseInt(val.IdTipoSexo);
      this.paciente.IdTipoSexo = idTipoSexo;
      this.disabledBtnAten = false;
      if (val.length != 0) {
        this.solicitud.IdPaciente = val.IdPaciente;
        this.dialogoBusquedaAtenc = true;
      }
    },
    diagnostico(val) {
      if (val.length != 0) {
        this.solicitud.IdDiagnostico = val.IdDiagnostico;
      }
    },
    intervencion(val) {
      if (val.length != 0) {
        this.solicitud.IdProducto = val.IdProducto;
      }
    },
    atencion(val) {
      if (val.length != 0) {
        this.solicitud.IdAtencion = val.IdAtencion;
      }
    },
  },
  computed: {},
  created() {
    this.getMedicos();
    this.getAsistentes();
    this.getFuentesFinanciamiento();
    this.getProcedencias();
    this.buscarServicoPorIdProcedencia();
  },
  methods: {
    getMedicos() {
      axios
        .post(`/api/cqx/cirujano/listar`)
        .then(({ data }) => {
          if (data.message == "OK") {
            this.cirujanos = data.respuesta;
          } else {
            this.swalMessage(data.message);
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
        });
    },
    getFuentesFinanciamiento() {
      axios
        .post(`/api/cqx/fuentes-financiamiento/listar-select`)
        .then(({ data }) => {
          if (data.message == "OK") {
            this.fuentesFinanciamiento = data.fuentesFinanciamiento;
          } else {
            this.swalMessage(data.message);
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
        });
    },
    getAsistentes() {
      axios
        .post(`/api/cqx/asistentes/listar`)
        .then(({ data }) => {
          if (data.message == "OK") {
            this.asistentes = data.respuesta;
          } else {
            this.swalMessage(data.message);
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
        });
    },
    getProcedencias() {
      axios
        .post(`/api/cqx/procedencias/listar-select`)
        .then(({ data }) => {
          if (data.message == "OK") {
            this.procedencias = data.procedencias;
          } else {
            this.swalMessage(data.message);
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
        });
    },
    buscarServicoPorIdProcedencia() {
      if (this.orden.IdProcedencia === undefined) {
        this.servicios = [];
        this.orden.IdProcedencia = null;
        this.orden.IdServicio = null;
      } else {
        axios
          .post(`/api/cqx/servicios/listar-por-procedencia-select`, {
            IdDepartamento: this.orden.IdProcedencia,
          })
          .then(({ data }) => {
            if (data.message == "OK") {
              this.servicios = data.servicios;
            } else {
              this.swalMessage(data.message);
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
          });
      }
    },
    save() {
      this.loading.guardar = true;
      //Empleado
      let id = this.$store.getters.GET_USER_ID;
      this.solicitud.IdUsuario = id;
      axios
        .post(`/api/cqx/solicitud/sala-operaciones`, this.solicitud)
        .then(({ data }) => {
          if (data.status == "200") {
            Toast.fire({
              icon: "success",
              title: data.message,
            });
            this.limpiarFormulario();
          } else {
            if (data.status == "500") {
              this.swalMessage(data.message);
            } else {
              this.swalMessage(data.message);
            }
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
            this.limpiarFormulario();
          }
          // console.log(error.config);
        })
        .finally(() => {
          this.loading.guardar = false;
        });
    },
    limpiarFormulario() {
      for (var key in this.solicitud) {
        this.solicitud[key] = null;
      }
      for (var key in this.diagnostico) {
        this.diagnostico[key] = "";
      }
      for (var key in this.paciente) {
        this.paciente[key] = "";
      }
      this.atencion = null;
    },
    swalMessage(message, title = "Advertencia!", icon = "warning") {
      Swal.fire({
        title: title,
        text: message,
        icon: icon,
        confirmButtonText: "Ok",
      });
    },
  },
};
</script>

<style></style>
