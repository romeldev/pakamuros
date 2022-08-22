<template>
  <div class="text-center">
    <v-dialog v-model="dialog" persistent :max-width="dialogWidth">
      <template v-slot:activator="{ on, attrs }">
        <v-text-field
          dense
          outlined
          shaped
          v-bind="attrs"
          v-model="form.atencion_id"
          label="N° Cuenta"
          hide-details="auto"
          :error="form.errors.has('atencion_id')"
          :error-messages="form.errors.get('atencion_id')"
          append-icon="mdi-account-search-outline"
          clearable
          clear-icon="mdi-close-circle"
          @click:append="buscarInterfaz"
          @click:clear="limpiarVista"
          v-on:keyup.enter="buscarInterfaz"
          @change="form.isUpdated = true"
        ></v-text-field>
      </template>
      <v-card>
        <v-card-title>
          <h6>NUEVA LISTA DE BIENES</h6>
        </v-card-title>
        <v-card-text class="pb-0">
          <v-form ref="form">
            <div class="row">
              <div class="col-12"></div>
            </div>
          </v-form>
        </v-card-text>
        <v-card-actions>
          <v-spacer></v-spacer>
          <v-btn color="danger" text @click="close()"> Cerrar</v-btn>
          <v-btn color="primary" text @click="add()">
            GUARDAR NUEVA LISTA</v-btn
          >
        </v-card-actions>
      </v-card>
    </v-dialog>
    <c-modal-paciente
      ref="pacienteRef"
      @selected="cargarPaciente($event)"
    ></c-modal-paciente>
    <c-modal-atencion
      ref="atencionRef"
      @selected="cargarAtencion($event)"
    ></c-modal-atencion>
  </div>
</template>

<script>
export default {
  components: {},
  props: {
    dialogWidth: { type: String, default: "65rem" },
    btnText: { type: String, default: "CREAR LISTA DE BIENES" },
  },
  data: () => ({
    // Interfaz
    dialog: false,
    nroCuenta: "",
    nroCuentaRelacionada: "",
    tipoReporte: "mensual",
    solicitud_modal_atencion: true,
    enableTextFieldNroCuenta: true,
    outputs: {},

    // Paciente
    dialogPaciente: false,
    paciente: {},

    // Atencion
    dialogAtencion: false,
    atencion: {
      fuente_financiamiento: {},
    },

    // Combo atenciones
    comboAtencionesOpciones: [],
    comboAtencionesSeleccion: [],

    // Combo mensual
    comboMensualOpciones: [],
    comboMensualSeleccion: null,

    // Otros
    loading: false,
    form: new Form({
      id: null,
      atencion_id: null,
      solicitud_id: null,
      tomo_prueba_id: null,
      valido_prueba_id: null,
      gruposanguineo_id: null,
      titulacion: null,
      score: null,
      hemoglobina: null,
      hematocrito: null,
      fenotipo_id: null,
    }),
  }),
  watch: {
    dialogPaciente: function (val) {
      if (
        val === false &&
        this.solicitud_modal_atencion &&
        this.paciente.IdPaciente != undefined
      ) {
        this.solicitud_modal_atencion = false;
        this.seleccionarCuenta();
      }
    },

    comboAtencionesOpciones: function (val) {
      if (this.comboAtencionesOpciones.length > 0) {
        if (
          this.nroCuentaRelacionada != undefined &&
          this.nroCuentaRelacionada != 0
        ) {
          let objeto = this.comboAtencionesOpciones.find(
            (row) => row.IdAtencion == this.nroCuentaRelacionada
          );
          this.comboAtencionesSeleccion.push(objeto.IdAtencion);
        }
      }
    },

    comboAtencionesSeleccion: function (val) {
      //this.listarComboMeses();
    },

    atencion: function (val) {
      if (this.atencion.IdAtencion !== null) {
        this.nroCuenta = this.atencion.IdAtencion;
        this.buscarCuenta();
      }
    },
  },
  computed: {
    likesAllAtenciones() {
      return (
        this.comboAtencionesSeleccion.length ===
        this.comboAtencionesOpciones.length
      );
    },
    likesSomeAtenciones() {
      return (
        this.comboAtencionesSeleccion.length > 0 && !this.likesAllAtenciones
      );
    },
    icon() {
      if (this.likesAllAtenciones) return "mdi-close-box";
      if (this.likesSomeAtenciones) return "mdi-minus-box";
      return "mdi-checkbox-blank-outline";
    },

    cuentasString() {
      let cuentaString =
        this.comboAtencionesSeleccion.length > 0
          ? this.nroCuenta + ","
          : this.nroCuenta;
      return `${cuentaString}${this.comboAtencionesSeleccion}`;
    },
  },
  mounted() {
    this.inicializar();
  },
  methods: {
    close() {
      this.dialog = false;
      this.newList = [];
    },
    cargarPaciente(data) {
      this.$refs.atencionRef.openModal(data);
    },
    cargarAtencion(data) {
        console.log(data);
    },
    addBien(bien) {
      let bienCode = `${bien.GRUPO_BIEN}${bien.CLASE_BIEN}${bien.FAMILIA_BIEN}${bien.ITEM_BIEN}`;
      let index = this.newList.findIndex(
        (x) =>
          bienCode ==
          `${x.GRUPO_BIEN}${x.CLASE_BIEN}${x.FAMILIA_BIEN}${x.ITEM_BIEN}`
      );
      if (index != -1) return;
      bien.edit = true;
      this.newList.push(bien);
    },
    add() {
      if (this.validateForm()) {
        this.$emit("add", this.newList);
        Toast.fire({
          icon: "success",
          title: "NUEVA LISTA DE BIENES CARGADA SATISFACTORIAMENTE",
        });
        this.close();
      }
    },
    validateForm() {
      return this.newList.every(
        (x) =>
          !this.isNull(x.lote) &&
          !this.isNull(x.precio) &&
          !this.isNull(x.cantidad)
      );
    },
    removeTable(item, index) {
      this.newList.splice(index, 1);
    },
    inicializar() {
      this.limpiarVista();
    },
    setOutputs() {
      this.outputs = {
        descripcion: "",
        nroHistoria: "",
        nombrePaciente: "",
      };
      this.nroCuentaRelacionada = "";
      this.comboMensualOpciones = [];
      this.comboMensualSeleccion = null;
      this.comboAtencionesOpciones = [];
      this.comboAtencionesSeleccion = [];
    },
    limpiarVista() {
      this.nroCuenta = "";
      this.nroCuentaRelacionada = "";
      this.enableTextFieldNroCuenta = true;
      this.setPaciente();
      this.setAtencion();
      this.setOutputs();
    },
    setPaciente() {
      this.paciente = {
        ApellidosNombres: null,
        DireccionDomicilio: null,
        FechaNacimiento: null,
        IdPaciente: null,
        IdTipoSexo: null,
        NroDocumento: null,
        NroHistoriaClinica: null,
      };
    },
    setAtencion() {
      this.atencion = {
        Edad: null,
        FechaEgreso: null,
        FechaIngreso: null,
        FuenteFinanciamiento: null,
        IdAtencion: null,
        Medico: null,
        NroRecetas: null,
        Servicio: null,
      };
    },

    tooglePaciente() {
      this.solicitud_modal_atencion = true;
      this.dialogPaciente = true;
      this.setAtencion();
    },

    seleccionarCuenta() {
      if (this.paciente.IdPaciente == undefined) {
        this.solicitud_modal_atencion = true;
        this.dialogPaciente = true;
        return;
      }
      this.dialogAtencion = true;
    },

    buscarInterfaz() {
      if (this.nroCuenta == null || this.nroCuenta.length < 1) {
        this.$refs.pacienteRef.openModal();
        this.tooglePaciente();
      } else {
        this.buscarCuenta();
      }
    },
    buscarCuenta() {
      this.loading = true;
      axios
        .post("/api/farmacia/reportes/consumo_cuenta/componentes", {
          nroCuenta: this.nroCuenta,
        })
        .then(({ data }) => {
          if (data.status === 500) {
            this.enableTextFieldNroCuenta = true;
            this.$store.dispatch("TOASTR_MESSAGE", {
              message: data.message,
              icon: "error",
            });
            this.setOutputs();
          } else {
            this.enableTextFieldNroCuenta = false;
            this.outputs = data.result;
            this.comboMensualOpciones = data.result.meses;
            this.nroCuentaRelacionada = data.result.nroCuentaRelacionada;
            this.comboAtencionesOpciones = data.result.lista_atenciones;
          }
          this.loading = false;
        });
    },
  },
};
</script>

<style>
</style>
