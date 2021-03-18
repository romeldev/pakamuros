<template>
  <main>
    <v-container fill-height fluid>
      <v-row align="center" justify="center">
        <v-col cols="12">
          <v-card>
            <v-card-title
              class="title font-weight-regular justify-space-between"
            >
              <span>{{ currentTitle }}</span>
              <v-avatar
                color="primary lighten-2"
                class="subheading white--text"
                size="24"
                v-text="step"
              ></v-avatar>
            </v-card-title>
            <v-window v-model="step">
              <v-window-item :value="1">
                <v-card-text>
                  <!-- Es Programa-->
                  <v-row justify="space-between">
                    <v-col cols="auto" class="py-0">
                      <div class="d-flex flex-row">
                        <div class="p-2">Es programa? *</div>
                        <div class="p-2">
                          <input
                            type="radio"
                            id="one"
                            value="true"
                            v-model="ordenLaboratorio.EsPrograma"
                          />
                          <label for="one">SI</label>
                        </div>
                        <div class="p-2">
                          <input
                            type="radio"
                            id="two"
                            value="false"
                            v-model="ordenLaboratorio.EsPrograma"
                          />
                          <label for="two">NO</label>
                        </div>
                        <div class="p-2 red--text" v-if="errors.EsPrograma">
                          *{{ errors.EsPrograma[0] }}
                        </div>
                      </div>
                    </v-col>
                    <v-col cols="auto" class="py-0 grey--text">
                      <div class="d-flex flex-row">
                        <div class="p-2 small">
                          Buscar automaticamente Ordenes previas 24hrs del
                          paciente seleccionado?
                        </div>
                        <div class="p-2">
                          <input
                            type="radio"
                            id="one"
                            value="true"
                            v-model="automaticSearchOrdenPrevias"
                          />
                          <label for="one" class="small">SI</label>
                        </div>
                        <div class="p-2 small">
                          <input
                            type="radio"
                            id="two"
                            value="false"
                            v-model="automaticSearchOrdenPrevias"
                          />
                          <label for="two">NO</label>
                        </div>
                        <div class="p-2 red--text" v-if="errors.EsPrograma">
                          *{{ errors.EsPrograma[0] }}
                        </div>
                      </div>
                    </v-col>
                  </v-row>
                  <!-- Seccion Paciente-->
                  <v-row>
                    <v-col cols="4" sm="4" md="2" class="py-0">
                      <v-select
                        dense
                        filled
                        label="Tip. Busq. Paciente"
                        v-model="tipBusSelecPac"
                        :items="tiposBusquedasPac"
                        item-value="id"
                        item-text="nombre"
                        persistent-hint
                        return-object
                        class="pr-4"
                      ></v-select>
                    </v-col>
                    <v-col cols="6" sm="6" md="4" class="py-0">
                      <v-text-field
                        :error-messages="errors.IdPaciente"
                        :rules="reglaNull"
                        v-model="paramBusPac"
                        v-on:keyup.enter="dialogoBusquedaPac = true"
                      ></v-text-field>
                    </v-col>
                    <v-col cols="2" sm="2" md="2" class="py-0">
                      <v-btn
                        color="success"
                        outlined
                        dark
                        @click="dialogoBusquedaPac = true"
                      >
                        <div class="text-wrap" style="width: 8rem">
                          Buscar Paciente
                        </div>
                        <v-icon right dark>mdi-account-search</v-icon>
                      </v-btn>
                    </v-col>
                    <v-col cols="2" sm="2" md="1" class="py-0">
                      <v-checkbox
                        v-model="ordenLaboratorio.EsExterno"
                        label="Paciente externo"
                        color="primary"
                        hide-details
                      ></v-checkbox>
                    </v-col>
                    <v-col cols="2" sm="2" md="1" class="py-0">
                      <v-btn
                        color="primary"
                        outlined
                        :disabled="!ordenLaboratorio.EsExterno"
                        @click="pacienteExtDialog = true"
                      >
                        <div class="text-wrap" style="width: 8rem">
                          Paciente Externo
                        </div>
                        <v-icon right dark>mdi-account-search</v-icon>
                      </v-btn>
                    </v-col>
                  </v-row>
                  <!-- Seccion Paciente seleccionado-->
                  <v-row v-show="paciente.NroDocumento != ''">
                    <v-col cols="12" class="py-0">
                      <table class="table table-sm">
                        <thead>
                          <tr>
                            <th scope="col">N° Hist. Clin.</th>
                            <th scope="col">Apellidos y Nombres</th>
                            <th scope="col">N° documento</th>
                            <th scope="col">Sexo</th>
                            <th scope="col">Dirección</th>
                            <th scope="col">Edad</th>
                            <th scope="col">Atenciones</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <th scope="row">
                              {{ paciente.NroHistoriaClinica }}
                            </th>
                            <td>{{ paciente.ApellidosNombres }}</td>
                            <td>{{ paciente.NroDocumento }}</td>
                            <td>{{ sexoPaciente }}</td>
                            <td>{{ paciente.DireccionDomicilio }}</td>
                            <td>{{ edadPaciente }}</td>
                            <td>
                              <v-btn
                                :disabled="disabledBtnAten"
                                x-small
                                :color="
                                  Object.keys(atencion).length === 0
                                    ? 'red lighten-1'
                                    : 'primary'
                                "
                                dark
                                @click="dialogoBusquedaAtenc = true"
                              >
                                Buscar atenciones
                              </v-btn>
                              <v-btn
                                x-small
                                dark
                                @click="buscarOrdenesPrevias(true)"
                              >
                                Ordenes previas
                              </v-btn>
                            </td>
                          </tr>
                        </tbody>
                      </table>
                    </v-col>
                  </v-row>
                  <!-- Seccion Triaje y tipo de seguro -->
                  <!-- Seccion boleta o receta -->
                  <v-row>
                    <v-col cols="6" sm="3" md="2" class="py-0">
                      <v-select
                        dense
                        filled
                        label="Tipo Referencia"
                        :error-messages="errors.TipoReferencia"
                        v-model="ordenLaboratorio.TipoReferencia"
                        :items="tiposReferencias"
                        item-value="Descripcion"
                        item-text="Descripcion"
                        class="px-0 py-0"
                        @change="ordenLaboratorio.CodigoReferencia = ''"
                      >
                      </v-select>
                    </v-col>
                    <v-col cols="6" sm="3" md="2" class="py-0">
                      <v-text-field
                        :error-messages="errors.CodigoReferencia"
                        :rules="reglaNull"
                        label="Codigo Referencia"
                        v-model="ordenLaboratorio.CodigoReferencia"
                      ></v-text-field>
                    </v-col>
                    <v-col cols="6" sm="6" md="3" class="py-0">
                      <v-autocomplete
                        :disabled="disabledByAntecion"
                        :error-messages="errors.TipoSeguro"
                        tabIndex="-5"
                        dense
                        filled
                        v-model="tipoSeguro"
                        :items="fuentesFinanciamiento"
                        item-value="IdFuenteFinanciamiento"
                        item-text="Descripcion"
                        label="Tip. Seguro"
                        return-object
                        class="px-0 py-0"
                        @change="ordenLaboratorio.CodigoSeguro = ''"
                        :rules="reglaNull"
                      >
                      </v-autocomplete>
                    </v-col>
                    <v-col
                      cols="6"
                      sm="6"
                      md="2"
                      class="py-0"
                      v-show="tipoSeguro.Descripcion == 'SIS'"
                    >
                      <v-text-field
                        :error-messages="errors.CodigoSeguro"
                        :rules="reglaNotNull"
                        label="Codigo Seguro"
                        v-model="ordenLaboratorio.CodigoSeguro"
                      ></v-text-field>
                    </v-col>
                    <v-col cols="6" sm="6" md="2">
                      <v-switch
                        :error-messages="errors.TriajeCOVID"
                        v-model="ordenLaboratorio.TriajeCOVID"
                        inset
                        :label="`${
                          ordenLaboratorio.TriajeCOVID ? 'Paso ' : 'No paso '
                        }Triaje COVID`"
                      ></v-switch>
                    </v-col>
                  </v-row>
                  <!-- Seccion Medico tratante -->
                  <!-- Seccion Diagnostico -->
                  <v-row>
                    <v-col class="py-0" cols="12" sm="6" md="4">
                      <v-autocomplete
                        :error-messages="errors.IdMedicoTratante"
                        tabIndex="-4"
                        dense
                        filled
                        label="Medico Tratante"
                        v-model="medicoTratante"
                        :items="medicos"
                        item-value="IdMedico"
                        item-text="ApellidosNombres"
                        return-object
                        class="px-0 py-0"
                        :rules="reglaNull"
                      >
                      </v-autocomplete
                    ></v-col>
                    <v-col class="py-0" cols="12" sm="6" md="2">
                      <v-select
                        dense
                        filled
                        label="Tip. Busq. Diagnostico"
                        v-model="tipBusSelecDiag"
                        :items="tiposBusquedasDiag"
                        item-text="nombre"
                        item-value="id"
                        return-object
                        class="pr-4"
                      ></v-select>
                    </v-col>
                    <v-col cols="8" sm="6" md="4" class="py-0">
                      <v-text-field
                        :error-messages="errors.CodigoCIE10"
                        :rules="reglaNull"
                        v-model="paramBusDiag"
                        v-on:keyup.enter="dialogoBusquedaDiag = true"
                      ></v-text-field>
                    </v-col>
                    <v-col class="py-0" cols="4" sm="2" md="1">
                      <v-btn
                        color="success"
                        outlined
                        dark
                        @click="dialogoBusquedaDiag = true"
                      >
                        <div class="text-wrap" style="width: 8rem">
                          Buscar Diagnostico
                        </div>
                        <v-icon right dark>mdi-virus</v-icon>
                      </v-btn>
                    </v-col>
                  </v-row>
                  <v-row v-show="diagnostico.Descripcion != ''">
                    <v-col cols="12" class="py-0">
                      <table class="table table-sm">
                        <thead>
                          <tr>
                            <th scope="col">Codigo CIE10</th>
                            <th scope="col">Descripción</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <th scope="row">
                              {{ diagnostico.CodigoCIE10 }}
                            </th>
                            <td>{{ diagnostico.Descripcion }}</td>
                          </tr>
                        </tbody>
                      </table>
                    </v-col>
                  </v-row>
                  <v-row>
                    <!-- Seccion Personal que toma muestras -->
                    <v-col class="py-0" cols="6" sm="6" md="4">
                      <v-autocomplete
                        :error-messages="errors.IdTomaMuestra"
                        dense
                        filled
                        label="Toma Muestra"
                        v-model="ordenLaboratorio.IdTomaMuestra"
                        :items="personal"
                        item-value="IdEmpleado"
                        item-text="ApellidosNombres"
                        class="px-0 py-0"
                        :rules="reglaNull"
                      >
                      </v-autocomplete>
                    </v-col>
                    <v-col class="py-0" cols="6" sm="6" md="4">
                      <v-autocomplete
                        :error-messages="errors.IdBioquimicaInmunologia"
                        dense
                        filled
                        label="Bioquimica Inmunologia"
                        v-model="ordenLaboratorio.IdBioquimicaInmunologia"
                        :items="personal"
                        item-value="IdEmpleado"
                        item-text="ApellidosNombres"
                        class="px-0 py-0"
                        :rules="reglaNull"
                      >
                      </v-autocomplete>
                    </v-col>
                    <v-col class="py-0" cols="6" sm="6" md="4">
                      <v-autocomplete
                        :error-messages="errors.IdHematologiaInmunologiaEco"
                        dense
                        filled
                        label="Hematologia Inmunologia ECO"
                        v-model="ordenLaboratorio.IdHematologiaInmunologiaEco"
                        :items="personal"
                        item-value="IdEmpleado"
                        item-text="ApellidosNombres"
                        class="px-0 py-0"
                        :rules="reglaNull"
                      >
                      </v-autocomplete>
                    </v-col>
                  </v-row>
                  <!-- Seccion Procedencia y servicio -->
                  <v-row>
                    <v-col cols="4" class="py-0">
                      <v-select
                        :error-messages="errors.IdProcedencia"
                        dense
                        filled
                        label="Procedencia"
                        v-model="procedencia"
                        :items="procedencias"
                        item-value="IdDepartamento"
                        item-text="Nombre"
                        clearable
                        return-object
                        tabIndex="-3"
                        class="px-0 py-0"
                        @change="buscarServicoPorIdProcedencia()"
                      >
                      </v-select>
                    </v-col>
                    <v-col class="py-0" cols="4">
                      <v-autocomplete
                        :error-messages="errors.IdServicio"
                        dense
                        filled
                        label="Servicio"
                        tabIndex="-2"
                        v-model="servicio"
                        :items="servicios"
                        item-value="IdServicio"
                        item-text="Nombre"
                        return-object
                        class="px-0 py-0"
                      >
                      </v-autocomplete>
                    </v-col>
                    <v-col class="py-0" cols="2">
                      <v-text-field
                        label="Cama"
                        :error-messages="errors.Cama"
                        v-model="ordenLaboratorio.Cama"
                      ></v-text-field>
                    </v-col>
                  </v-row>
                  <modal-paciente
                    :showModal.sync="dialogoBusquedaPac"
                    :searchType="tipBusSelecPac.id"
                    :searchParam="paramBusPac"
                    :return.sync="paciente"
                  ></modal-paciente>
                  <modal-atenciones
                    :showModal.sync="dialogoBusquedaAtenc"
                    :searchParam="paciente.IdPaciente"
                    :return.sync="atencion"
                  ></modal-atenciones>
                  <modal-diagnostico
                    :showModal.sync="dialogoBusquedaDiag"
                    :searchType="tipBusSelecDiag.id"
                    :searchParam="paramBusDiag"
                    :return.sync="diagnostico"
                  ></modal-diagnostico>
                  <form-paciente-ext
                    :showModal.sync="pacienteExtDialog"
                    :return.sync="paciente"
                  ></form-paciente-ext>
                  <modal-ordenes-previas
                    :showModal.sync="dialogoBusquedaOrdenesPrevias"
                    :paciente="paciente"
                    :ordenesPrevias="ordenesPrevias"
                  ></modal-ordenes-previas>
                </v-card-text>
              </v-window-item>
              <v-window-item :value="2">
                <examenes-form
                  :nuevoFormulario.sync="nuevoFormExamen"
                ></examenes-form>
              </v-window-item>
            </v-window>
          </v-card>
        </v-col>
      </v-row>
      <v-footer app class="text--accent-3" style="height: 3rem">
        <router-link
          v-if="step === 1"
          :to="{ name: 'laboratorio.orden.index' }"
        >
          <v-btn color="error"> Cancelar </v-btn>
        </router-link>
        <v-btn
          :disabled="step === 1"
          @click="step--"
          v-if="step != 1"
          color="blue-grey"
          class="white--text"
        >
          <v-icon left dark color="white">
            mdi-arrow-left-bold-box-outline
          </v-icon>
          Atras
        </v-btn>
        <v-spacer></v-spacer>
        <v-btn
          :disabled="step === 3 || loading.guardar"
          color="primary"
          :loading="loading.guardar"
          depressed
          @click="siguiente"
        >
          {{ textoBotonSiguiente }}
        </v-btn>
      </v-footer>
    </v-container>
  </main>
</template>
<script>
import ExamenesForm from "./FormularioExamenes.vue";
import FormPacienteExt from "./FormPacienteExt.vue";
import ModalPaciente from "../../ModalPaciente.vue";
import ModalDiagnostico from "../../ModalDiagnostico.vue";
import ModalAtenciones from "../../ModalAtenciones.vue";
import ModalOrdenesPrevias from "./ModalOrdenesPrevias.vue";
export default {
  components: {
    ExamenesForm,
    FormPacienteExt,
    ModalPaciente,
    ModalDiagnostico,
    ModalAtenciones,
    ModalOrdenesPrevias,
  },
  data: () => ({
    step: 1,
    dialogoBusquedaPac: false,
    dialogoBusquedaDiag: false,
    dialogoBusquedaAtenc: false,
    dialogoBusquedaOrdenesPrevias: false,
    automaticSearchOrdenPrevias: true,
    pacienteExtDialog: false,
    nuevoFormExamen: false,
    disabledBtnAten: true,
    disabledByAntecion: false,
    tiposBusquedasPac: [],
    loading: {
      guardar: false,
    },
    ordenLaboratorio: {
      IdOrdenLaboratorio: "",
      EsExterno: false,
      TipoReferencia: "",
      CodigoReferencia: "",
      Fecha: "",
      //Paciente
      IdPaciente: "",
      ApellidosNombres: "",
      NroHistoriaClinica: "",
      NroDocumento: "",
      DireccionDomicilio: "",
      Sexo: "",
      Edad: "",
      //Diagnostico
      IdDiagnostico: "",
      DescripcionDiagnostico: "",
      CodigoCIE10: "",
      //Medico Tratante
      IdMedicoTratante: "",
      DescripcionMedicoTratante: "",
      //
      IdTomaMuestra: "",
      IdBioquimicaInmunologia: "",
      IdHematologiaInmunologiaEco: "",
      TriajeCOVID: false,
      //Seguro
      IdTipoSeguro: 2,
      TipoSeguro: "",
      CodigoSeguro: "",
      //Procedencia
      IdProcedencia: "",
      DescripcionProcedencia: "",
      //Servicio
      IdServicio: "",
      DescripcionServicio: "",
      examenes: {},
      IdEmpleado: "",
      Cama: null,
      Estado: "Ingresado",
      EsPrograma: null,
    },
    ordenLaboratorioOriginal: {
      IdOrdenLaboratorio: "",
      TipoReferencia: "",
      CodigoReferencia: "",
      EsExterno: false,
      Fecha: "",
      //Paciente
      IdPaciente: "",
      ApellidosNombres: "",
      NroHistoriaClinica: "",
      NroDocumento: "",
      DireccionDomicilio: "",
      Sexo: "",
      Edad: "",
      //Diagnostico
      IdDiagnostico: "",
      DescripcionDiagnostico: "",
      CodigoCIE10: "",
      //Medico Tratante
      IdMedicoTratante: "",
      DescripcionMedicoTratante: "",
      //
      IdTomaMuestra: "",
      IdBioquimicaInmunologia: "",
      IdHematologiaInmunologiaEco: "",
      TriajeCOVID: false,
      //Seguro
      IdTipoSeguro: 2,
      TipoSeguro: "",
      CodigoSeguro: "",
      //Procedencia
      IdProcedencia: "",
      DescripcionProcedencia: "",
      //Servicio
      IdServicio: "",
      DescripcionServicio: "",
      examenes: {},
      IdEmpleado: "",
      Cama: null,
      Estado: "Ingresado",
    },
    tipBusSelecPac: {},
    reglaNotNull: [(value) => !!value || "Requerido."],
    reglaNull: [],
    paramBusPac: "",
    cabeceraPac: [],
    pacientes: [],
    paciente: {
      IdPaciente: "",
      ApellidosNombres: "",
      NroHistoriaClinica: "",
      NroDocumento: "",
      DireccionDomicilio: "",
      FechaNacimiento: "1985-07-20 00:00:00.000",
      IdTipoSexo: 1,
    },
    pacienteOriginal: {
      IdPaciente: "",
      ApellidosNombres: "",
      NroHistoriaClinica: "",
      NroDocumento: "",
      DireccionDomicilio: "",
      FechaNacimiento: "1985-07-20 00:00:00.000",
      IdTipoSexo: 1,
    },
    medicoTratante: {
      IdMedico: "",
      ApellidosNombres: "",
    },
    medicoTratanteOriginal: {
      IdMedico: "",
      ApellidosNombres: "",
    },
    medicos: [],
    tiposBusquedasDiag: [],
    tipBusSelecDiag: {},
    reglasBusDiag: [(value) => !!value || "Requerido."],
    paramBusDiag: "",
    diagnostico: {
      IdDiagnostico: "",
      Descripcion: "",
      CodigoCIE10: "",
    },
    diagnosticoOriginal: {
      IdDiagnostico: "",
      Descripcion: "",
      CodigoCIE10: "",
    },
    tipoSeguro: { IdFuenteFinanciamiento: 3, Descripcion: "SIS" },
    tipoSeguroOriginal: { IdFuenteFinanciamiento: 3, Descripcion: "SIS" },
    personal: [],
    fuentesFinanciamiento: [],
    procedencias: [],
    procedencia: null,
    procedenciaOriginal: null,
    servicios: [],
    servicio: {},
    tiposReferencias: [],
    tiposSexo: [],
    atencion: {},
    paramBusAten: "",
    ordenesPrevias: [],
    errors: [],
  }),
  watch: {
    procedencias(val) {
      if (val.length > 0) {
        //this.buscarServicoPorIdProcedencia();
      }
    },
    servicios(val) {
      if (val.length > 0) {
        //this.servicio = val[0];
      }
    },
    servicio(val) {
      this.buscarProcedenciasporIdServicio();
    },
    paciente(val) {
      let idTipoSexo = parseInt(val.IdTipoSexo);
      this.paciente.IdTipoSexo = idTipoSexo;
      this.disabledBtnAten = false;
      if (val.length != 0) {
        this.dialogoBusquedaAtenc = true;
        this.buscarOrdenesPrevias(this.automaticSearchOrdenPrevias);
      }
    },
    procedencia(val) {
      if (val === null) {
        this.getServicios();
      }
    },
    atencion(val) {
      if (val.length != 0) {
        //Limpieza
        this.ordenLaboratorio.CodigoSeguro = null;
        //Codigo
        let serv = val.servicio;
        let espec = serv.especialidad;
        let proc = espec.departamento_hospital;
        let medi = val.medico;
        this.procedencia = proc;
        this.buscarServicoPorIdProcedencia();
        let objSer = { IdServicio: serv.IdServicio, Nombre: serv.Nombre };
        this.servicio = objSer;
        this.tipoSeguro = val.fuente_financiamiento;
        this.medicos.forEach((element) => {
          if (element.IdMedico == medi.IdMedico) {
            this.medicoTratante = element;
          }
        });
        if (val.sis_fua_atencion != null) {
          this.ordenLaboratorio.CodigoSeguro = `${
            val.sis_fua_atencion.FuaDisa
          } ${val.sis_fua_atencion.FuaLote} ${Number(
            val.sis_fua_atencion.FuaNumero
          )}`;
        }
        this.disabledByAntecion = true;
      }
    },
    "ordenLaboratorio.EsExterno": {
      handler: function (val, oldVal) {
        if (val) {
          this.tipoSeguro = {
            IdFuenteFinanciamiento: 1,
            Descripcion: "PARTICULAR",
          };
        } else {
          this.tipoSeguro = { IdFuenteFinanciamiento: 3, Descripcion: "SIS" };
        }
      },
    },
  },
  computed: {
    sexoPaciente() {
      for (var i = 0; i < this.tiposSexo.length; i++) {
        if (this.tiposSexo[i].IdTipoSexo == this.paciente.IdTipoSexo) {
          return this.tiposSexo[i].Descripcion;
        }
      }
    },
    edadPaciente() {
      let date = this.paciente.FechaNacimiento;
      var edad = Moment(date, "YYYYMMDD").fromNow(true);
      //var regex = /(\d+)/g;
      //edad = edad.match(regex)[0];
      return edad;
    },
    currentTitle() {
      switch (this.step) {
        case 1:
          return "Registro de datos generales";
        case 2:
          return "Examenes a tomar";
        default:
          return "Account created";
      }
    },
    textoBotonSiguiente() {
      if (this.step != 2) {
        return "Siguiente";
      } else {
        return "Guardar orden";
      }
    },
  },
  mounted() {
    this.tiposBusquedasPac = [
      { id: "NroHistoriaClinica", nombre: "Historial clinico" },
      { id: "NroDocumento", nombre: "Doc. Identidad" },
      { id: "ApeNom", nombre: "Apell. y Nomb." },
      { id: "IdPaciente", nombre: "Id de Paciente" },
    ];
    this.tiposReferencias = [
      { Descripcion: "N° Boleta" },
      { Descripcion: "N° Receta" },
    ];
    this.tipBusSelecPac = { id: "ApeNom", nombre: "Apellidos y Nombres" };
    this.getMedicos();
    this.getPersonal();
    this.getFuentesFinanciamiento();
    this.getProcedencias();
    this.getServicios();
    this.getTiposSexo();
    this.tiposBusquedasDiag = [
      { id: "CodigoCIE10", nombre: "Codigo CIE 10" },
      { id: "Descripcion", nombre: "Descripcion" },
    ];
    this.tipBusSelecDiag = { id: "CodigoCIE10", nombre: "Codigo CIE 10" };
  },
  methods: {
    siguiente() {
      if (this.step != 2) {
        this.step++;
        this.nuevoFormExamen = false;
      } else {
        this.save();
      }
    },
    save() {
      this.loading.guardar = true;
      //examenes
      let examenes = this.$store.getters.GET_EXAMENES_ORDEN;
      this.ordenLaboratorio.examenes = examenes;

      //Paciente
      this.ordenLaboratorio.IdPaciente = this.paciente.IdPaciente;
      this.ordenLaboratorio.ApellidosNombres = this.paciente.ApellidosNombres;
      this.ordenLaboratorio.NroHistoriaClinica = this.paciente.NroHistoriaClinica;
      this.ordenLaboratorio.NroDocumento = this.paciente.NroDocumento;
      this.ordenLaboratorio.DireccionDomicilio = this.paciente.DireccionDomicilio;
      this.ordenLaboratorio.Sexo = this.sexoPaciente;
      this.ordenLaboratorio.Edad = this.edadPaciente;
      //Diagnostico
      this.ordenLaboratorio.IdDiagnostico = this.diagnostico.IdDiagnostico;
      this.ordenLaboratorio.DescripcionDiagnostico = this.diagnostico.Descripcion;
      this.ordenLaboratorio.CodigoCIE10 = this.diagnostico.CodigoCIE10;
      //Medico tratante
      this.ordenLaboratorio.IdMedicoTratante = this.medicoTratante.IdMedico;
      this.ordenLaboratorio.DescripcionMedicoTratante = this.medicoTratante.ApellidosNombres;
      //Seguro
      this.ordenLaboratorio.IdTipoSeguro = this.tipoSeguro.IdFuenteFinanciamiento;
      this.ordenLaboratorio.TipoSeguro = this.tipoSeguro.Descripcion;
      //Procedencia
      if (this.procedencia) {
        this.ordenLaboratorio.IdProcedencia = this.procedencia.IdDepartamento;
        this.ordenLaboratorio.DescripcionProcedencia = this.procedencia.Nombre;
      }
      //Servicio
      this.ordenLaboratorio.IdServicio = this.servicio.IdServicio;
      this.ordenLaboratorio.DescripcionServicio = this.servicio.Nombre;
      //Empleado
      let id = this.$store.getters.GET_USER_ID;
      this.ordenLaboratorio.IdEmpleado = id;
      this.$store.dispatch("STORE_LOG", {
        accion: "click-guardar-nueva-orden",
        tabla: "OrdenesLaboratorio",
        id_referencia: null,
        detalle: {
          FechaHoraEvento: Moment().format("Y-M-D HH:mm:ss"),
          detalles: this.ordenLaboratorio,
        },
        id_empleado: id,
      });
      axios
        .post(`/api/laboratorio/orden/store`, this.ordenLaboratorio)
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
          if (error.response.status == 422) {
            Toast.fire({
              icon: "error",
              title: "Los datos ingresados no son validos",
            });
            this.errors = error.response.data.errors;
            this.step = 1;
            if (this.errors.examenes) {
              this.swalMessage("No se seleccionado ningun examen");
            }
          } else {
            Toast.fire({
              icon: "error",
              title: error.response.data.message,
            });
            this.limpiarFormulario();
          }
          // console.log(error.config);
        })
        .finally(() => {
          this.loading.guardar = false;
        });
    },
    getMedicos() {
      axios
        .post(`/api/medico/listar`)
        .then(({ data }) => {
          if (data.message == "OK") {
            this.medicos = data.medicos;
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
    getPersonal() {
      axios
        .post(`/api/personal/listar-select`)
        .then(({ data }) => {
          if (data.message == "OK") {
            this.personal = data.personal;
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
        .post(`/api/fuentes-financiamiento/listar-select`)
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
    getProcedencias() {
      axios
        .post(`/api/procedencias/listar-select`)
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
    getServicios() {
      axios
        .post(`/api/servicios/listar`)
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
    },
    getTiposSexo() {
      axios
        .post(`/api/tipos-sexo/listar-select`)
        .then(({ data }) => {
          if (data.message == "OK") {
            this.tiposSexo = data.tipossexo;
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
      if (this.procedencia) {
        let idDepartamento = this.procedencia.IdDepartamento;
        axios
          .post(`/api/servicios/listar-por-procedencia-select`, {
            IdDepartamento: idDepartamento,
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
    buscarProcedenciasporIdServicio() {
      let IdServicio = this.servicio.IdServicio;
      axios
        .post(`/api/procedencias/listar-por-id-servicio`, {
          IdServicio: IdServicio,
        })
        .then(({ data }) => {
          if (data.message == "OK") {
            this.procedencia = data.procedencia[0];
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
    buscarOrdenesPrevias(automatic) {
      if (automatic == true) {
        axios
          .post(`/api/laboratorio/orden/buscar-previas`, {
            paciente: this.paciente,
          })
          .then(({ data }) => {
            if (data.message == "OK") {
              this.ordenesPrevias = data.resultado;
              if (this.ordenesPrevias.length > 0) {
                this.dialogoBusquedaOrdenesPrevias = true;
              }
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
    swalMessage(message, title = "Advertencia!", icon = "warning") {
      Swal.fire({
        title: title,
        text: message,
        icon: icon,
        confirmButtonText: "Ok",
      });
    },
    limpiarFormulario() {
      this.ordenLaboratorio = this.ordenLaboratorioOriginal;
      this.paciente = this.pacienteOriginal;
      this.medicoTratante = this.medicoTratanteOriginal;
      this.diagnostico = this.diagnosticoOriginal;
      this.tipoSeguro = this.tipoSeguroOriginal;
      this.procedencia = this.procedenciaOriginal;
      this.step = 1;
      this.nuevoFormExamen = true;
      this.errors = [];
      this.$router.push({ name: "laboratorio.orden.index" });
    },
  },
};
</script>

<style>
.v-input--selection-controls {
  margin-top: 0px !important;
}
.flex-center {
  display: flex;
  flex-direction: column;
  align-items: center;
}
</style>
