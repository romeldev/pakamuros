<<<<<<< HEAD
<<<<<<< HEAD
<<<<<<< HEAD
(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[6],{

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=script&lang=js&":
/*!****************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=script&lang=js& ***!
  \****************************************************************************************************************************************************************************************************/
=======
(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[6],{

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=script&lang=js&":
/*!*********************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=script&lang=js& ***!
  \*********************************************************************************************************************************************************************************************/
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
<<<<<<< HEAD
  name: "FormPatologiaClinica",
  props: {
    showModal: {
      type: Boolean,
      "default": false
    },
    action: {
      type: String
    },
    ordenSelected: {
      type: Object / Array,
      "default": {}
    },
    boletaSelected: {
      type: Object / Array,
      "default": {}
    },
    "return": {
      type: Object / Array,
      "default": []
    }
  },
  data: function data() {
    return {
      tab: "1",
      cabecera: {
        nro_movim: "",
        estado: "Registrado",
        fech_reg: new Date().toLocaleString("en-GB", {
          timeZone: "America/Lima"
        }).substr(0, 10),
        fech_cpt: "".concat(new Date().toLocaleString("en-GB", {
          timeZone: "America/Lima"
        }).substr(0, 17).replace(",", ""))
      },
      orden: {
        IdMovimiento: null,
        IdOrden: null,
        IdPaciente: null,
        FechaCreacion: null,
        IdCuentaAtencion: null,
        nroHistoriaClinica: null,
        ApellidoPaterno: null,
        ApellidoMaterno: null,
        regOrden: null,
        IdMedicoIngreso: null
      },
      entriesPaciente: {
        NroHistoriaClinica: "",
        IdTipoNumeracion: "",
        ApellidoPaterno: "",
        ApellidoMaterno: "",
        PrimerNombre: "",
        SegundoNombre: "",
        IdTipoSexo: "Seleccione sexo...",
        FechaNacimiento: "",
        HoraNac: "",
        Edad: ""
      },
      detalleFacOrden: [],
      entriesPruebas: [],
      entriesTipFinFarm: [],
      entriesMedicosSolicita: [],
      entriesRegistranOrden: [],
      entriesTiposNumeracionHistoria: [],
      entriesRecetas: [],
      entriesAtencion: {
        IdFormaPago: "",
        servicio: {},
        dFuenteFinanciamiento: "",
        IdMedicoIngreso: "",
        medico_detalles: ""
      },
      entriesComprobante: {
        idOrdenPago: "",
        RazonSocial: "",
        IdPaciente: "",
        IdCuentaAtencion: ""
      },
      pruebaSelected: {},
      search: {
        nroCuenta: "",
        serie: "",
        correlativo: "",
        nroReceta: ""
      },
      chkOpciones: {
        IAFANoCubre: false,
        tieneCuenta: true
      },
      medicoSolitaSelected: {
        idEmpleado: "",
        ApNom: "",
        Colegiatura: ""
      }
    };
  },
  watch: {
    "entriesComprobante.IdCuentaAtencion": {
      handler: function handler(val, oldVal) {
        if (val) {
          this.search.nroCuenta = val;
          this.atencionesSelecionarPorCuenta();
        } else {
          var _rs = this.entriesComprobante.RazonSocial.split(" ");
          this.entriesPaciente.ApellidoPaterno = _rs[0] ? _rs[0] : "";
          this.entriesPaciente.ApellidoMaterno = _rs[1] ? _rs[1] : "";
          this.entriesPaciente.PrimerNombre = _rs[2] ? _rs[2] : "";
          this.entriesPaciente.SegundoNombre = _rs[3] ? _rs[3] : "";
        }
      }
    },
    "entriesAtencion.IdPaciente": {
      handler: function handler(val, oldVal) {
        if (val) {
          this.searcPacientePorId(val);
        }
      }
    },
    "entriesRecetas.idCuentaAtencion": {
      handler: function handler(val, oldVal) {
        if (val) {
          this.search.nroCuenta = val;
          this.atencionesSelecionarPorCuenta();
        }
      }
    },
    "atencion.IdEmpleado": {
      handler: function handler(val, oldVal) {
        if (val) {
          var index = this.entriesMedicosSolicita.findIndex(function (element) {
            return element.idEmpleado == val;
          });
          Object.assign(this.medicoSolitaSelected, this.entriesMedicosSolicita[index]);
        }
      }
    }
  },
  computed: {
    title: function title() {
      switch (this.action) {
        case "edit":
          return "Modificar Órdenes Anatomía Patológica";
        case "search":
          return "Consultar Órdenes Anatomía Patológica";
        default:
          return "Agregar Órdenes Anatomía Patológica";
      }
    },
    modalState: {
      get: function get() {
        return this.showModal;
      },
      set: function set(val) {
        this.$emit("update:showModal", val);
      }
    },
    subTotalPrueba: function subTotalPrueba() {
      var price = 0;
      if (this.pruebaSelected.IdProducto) {
        price = parseFloat(this.pruebaSelected.Cantidad) * parseFloat(this.pruebaSelected.PrecioUnitario);
      }
      return price;
    },
    pruebasItems: function pruebasItems() {
      return this.entriesPruebas.map(function (entry) {
        var Nombre = "".concat(entry.Codigo, "-").concat(entry.Nombre);
        return Object.assign({}, entry, {
          Nombre: Nombre
        });
      });
    },
    atencion: function atencion() {
      var detalles = "";
      var _this$entriesAtencion = this.entriesAtencion,
        _this$entriesAtencion2 = _this$entriesAtencion.FechaIngreso,
        FechaIngreso = _this$entriesAtencion2 === void 0 ? "" : _this$entriesAtencion2,
        _this$entriesAtencion3 = _this$entriesAtencion.dTipoServicio,
        dTipoServicio = _this$entriesAtencion3 === void 0 ? "" : _this$entriesAtencion3,
        _this$entriesAtencion4 = _this$entriesAtencion.estadoCta,
        estadoCta = _this$entriesAtencion4 === void 0 ? "" : _this$entriesAtencion4,
        _this$entriesAtencion5 = _this$entriesAtencion.IdFormaPago,
        IdFormaPago = _this$entriesAtencion5 === void 0 ? "" : _this$entriesAtencion5,
        _this$entriesAtencion6 = _this$entriesAtencion.IdEmpleado,
        IdEmpleado = _this$entriesAtencion6 === void 0 ? "" : _this$entriesAtencion6;
      FechaIngreso = FechaIngreso.length > 9 ? new Date(FechaIngreso).toLocaleString("en-GB", {
        timeZone: "America/Lima"
      }).substr(0, 10) : "";
      if (FechaIngreso.length > 9) {
        detalles = "F.Ing: ".concat(FechaIngreso, " - ").concat(dTipoServicio, " - (Est: ").concat(estadoCta, ")");
      }
      this.orden.IdMedicoIngreso = IdEmpleado;
      IdFormaPago = this.chkOpciones.IAFANoCubre ? 1 : IdFormaPago;
      return Object.assign({}, this.entriesAtencion, {
        detalles: detalles,
        IdFormaPago: IdFormaPago
      });
    },
    datosPaciente: function datosPaciente() {
      var _this$entriesPaciente = this.entriesPaciente.FechaNacimiento,
        FechaNacimiento = _this$entriesPaciente === void 0 ? "" : _this$entriesPaciente;
      var HoraNac = FechaNacimiento.substr(11, 16);
      FechaNacimiento = FechaNacimiento.substr(0, 10);
      return Object.assign({}, this.entriesPaciente, {
        FechaNacimiento: FechaNacimiento,
        HoraNac: HoraNac
      });
    }
  },
  mounted: function mounted() {},
  created: function created() {
    this.getPruebasSelect();
    this.getTiposFinanciamientoFarmacia();
    this.getRegistranOrden();
    this.getMedicosSolita();
    this.getTiposNumeracionHistoria();
  },
  methods: {
    getPruebasSelect: function getPruebasSelect() {
      var _this = this;
      this.loading = true;
      axios.post("/api/laboratorio/anato-patologica/listar-pruebas-select", {
        param: this.search
      }).then(function (_ref) {
        var data = _ref.data;
        _this.entriesPruebas = data.resultado;
      })["catch"](function (error) {
        if (error.response) {
          if (error.response.status === 401) {}
        } else if (error.request) {} else {}
      })["finally"](function () {
        _this.loading = false;
      });
    },
    getTiposFinanciamientoFarmacia: function getTiposFinanciamientoFarmacia() {
      var _this2 = this;
      this.loading = true;
      axios.post("/api/laboratorio/anato-patologica/listar-tipos-financiamiento-farmacia").then(function (_ref2) {
        var data = _ref2.data;
        _this2.entriesTipFinFarm = data.resultado;
      })["catch"](function (error) {
        if (error.response) {
          if (error.response.status === 401) {}
        } else if (error.request) {} else {}
      })["finally"](function () {
        _this2.loading = false;
      });
    },
    getRegistranOrden: function getRegistranOrden() {
      var _this3 = this;
      this.loading = true;
      axios.post("/api/laboratorio/anato-patologica/listar-registran-orden").then(function (_ref3) {
        var data = _ref3.data;
        _this3.entriesRegistranOrden = data.resultado;
      })["catch"](function (error) {
        if (error.response) {
          if (error.response.status === 401) {}
        } else if (error.request) {} else {}
      })["finally"](function () {
        _this3.loading = false;
      });
    },
    getMedicosSolita: function getMedicosSolita() {
      var _this4 = this;
      this.loading = true;
      axios.post("/api/laboratorio/anato-patologica/listar-medico-solicita").then(function (_ref4) {
        var data = _ref4.data;
        _this4.entriesMedicosSolicita = data.resultado;
      })["catch"](function (error) {
        if (error.response) {
          if (error.response.status === 401) {}
        } else if (error.request) {} else {}
      })["finally"](function () {
        _this4.loading = false;
      });
    },
    getTiposNumeracionHistoria: function getTiposNumeracionHistoria() {
      var _this5 = this;
      this.loading = true;
      axios.post("/api/laboratorio/anato-patologica/listar-tipos-numeracion-historia").then(function (_ref5) {
        var data = _ref5.data;
        _this5.entriesTiposNumeracionHistoria = data.resultado;
      })["catch"](function (error) {
        if (error.response) {
          if (error.response.status === 401) {}
        } else if (error.request) {} else {}
      })["finally"](function () {
        _this5.loading = false;
      });
    },
    searcPacientePorId: function searcPacientePorId(idPaciente) {
      var _this6 = this;
      this.loading = true;
      axios.post("/api/laboratorio/anato-patologica/buscar-paciente-por-id", {
        param: {
          idPaciente: idPaciente
        }
      }).then(function (_ref6) {
        var data = _ref6.data;
        _this6.entriesPaciente = data.resultado;
      })["catch"](function (error) {
        if (error.response) {
          if (error.response.status === 401) {}
        } else if (error.request) {} else {}
      })["finally"](function () {
        _this6.loading = false;
      });
    },
    atencionesSelecionarPorCuenta: function atencionesSelecionarPorCuenta() {
      var _this7 = this;
      this.loading = true;
      axios.post("/api/laboratorio/anato-patologica/atenciones-selecionar-por-cuenta", {
        param: this.search
      }).then(function (_ref7) {
        var data = _ref7.data;
        if (data.resultado.length > 0) {
          _this7.entriesAtencion = data.resultado[0];
          //Object.assign(this.entriesAtencion, data.resultado[0]);
        }
      })["catch"](function (error) {
        if (error.response) {
          if (error.response.status === 401) {}
        } else if (error.request) {} else {}
      })["finally"](function () {
        _this7.loading = false;
      });
    },
    comprobantePorNroSerie: function comprobantePorNroSerie() {
      var _this8 = this;
      this.loading = true;
      axios.post("/api/laboratorio/anato-patologica/buscar-comprobantes-por-nro-serie", {
        param: this.search
      }).then(function (_ref8) {
        var data = _ref8.data;
        if (data.resultado.length > 0) {
          _this8.entriesComprobante = data.resultado[0];
        }
      })["catch"](function (error) {
        if (error.response) {
          if (error.response.status === 401) {}
        } else if (error.request) {} else {}
      })["finally"](function () {
        _this8.loading = false;
      });
    },
    recetasConCabeceraYdetalleSoloCpt: function recetasConCabeceraYdetalleSoloCpt() {
      var _this9 = this;
      this.loading = true;
      axios.post("/api/laboratorio/anato-patologica/buscar-detalles-recetas", {
        param: this.search
      }).then(function (_ref9) {
        var data = _ref9.data;
        if (data.resultado.length > 0) {
          _this9.entriesRecetas = data.resultado[0];
        }
      })["catch"](function (error) {
        if (error.response) {
          if (error.response.status === 401) {}
        } else if (error.request) {} else {}
      })["finally"](function () {
        _this9.loading = false;
      });
    },
    addDetalleFacOrden: function addDetalleFacOrden() {
      var _this10 = this;
      var foundIndex = null;
      foundIndex = this.detalleFacOrden.findIndex(function (x) {
        return x.IdProducto === _this10.pruebaSelected.IdProducto;
      });
      if (foundIndex === -1 && this.pruebaSelected.IdProducto) {
        this.pruebaSelected.SubTotal = this.subTotalPrueba;
        var _temp = {};
        var Nombre = this.pruebaSelected.Nombre;
        Nombre = Nombre.split("-");
        Nombre = Nombre[1];
        Object.assign(_temp, this.pruebaSelected, {
          Nombre: Nombre
        });
        this.detalleFacOrden.unshift(_temp);
      } else {
        this.$store.dispatch("SWAL_MESSAGE", {
          message: "Esta prueba ya se encuentra registrada"
        });
      }
      this.pruebaSelected = {};
    },
    removeDetalleFacOrden: function removeDetalleFacOrden(_ref10) {
      var IdProducto = _ref10.IdProducto;
      var foundIndex = null;
      foundIndex = this.detalleFacOrden.findIndex(function (x) {
        return x.IdProducto === IdProducto;
      });
      this.detalleFacOrden.splice(foundIndex, 1);
    },
    saveOrden: function saveOrden() {
      var _this11 = this;
      this.loading = true;
      var id = this.$store.getters.GET_USER_ID;
      var param = {
        param: {
          IdUsuario: id
        }
      };
      axios.post("/api/laboratorio/anato-patologica/registrar-orden", param).then(function (_ref11) {
        var data = _ref11.data;
        console.log(data);
      })["catch"](function (error) {
        if (error.response) {
          if (error.response.status === 401) {}
        } else if (error.request) {} else {}
      })["finally"](function () {
        _this11.loading = false;
      });
    },
    clearFormDetalleFacOrden: function clearFormDetalleFacOrden() {},
    save: function save() {},
    close: function close() {
      this.$emit("update:showModal", false);
=======
  props: {
    dialog: {
      type: Boolean,
      "default": false
    },
    actions: {
      type: String,
      required: false,
      "default": "CREATE"
    }
  },
  components: {
    //ModalAtencionesRed: () => import("./ModalAtencionesRed"),
  },
  data: function data() {
    return {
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
          estado: null
        },
        fecha_apertura: "",
        hora_apertura: "",
        receta: null
      },
      rules: {
        counter: function counter(value) {
          return 1 <= value <= 15 || "Min 1 - Max 15";
        }
      },
      entriesContenedores: [],
      entriesPlantas: [],
      entriesPersonal: [],
      items_detail: [],
      errors: []
    };
  },
  computed: {
    formTitle: function formTitle() {
      return this.actions === "CREATE" ? "Formulario Contabilizar Producción" : "Formulario Actualizar Consumo";
    },
    dateLabel: function dateLabel() {
      return this.actions === "UPDATE" ? "Fecha actualización" : "Fecha apertura";
    },
    timeLabel: function timeLabel() {
      return this.actions === "UPDATE" ? "Hora actualización" : "Hora apertura";
    },
    dialogState: {
      get: function get() {
        if (this.dialog) {
          this.initState();
        }
        return this.dialog;
      },
      set: function set(val) {
        if (val === false) {
          this.editedItem = {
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
              estado: null
            },
            fecha_apertura: "",
            hora_apertura: "",
            receta: null
          }, this.errors = [];
        }
        this.$emit("update:actions", "SUCCESS");
        this.$emit("update:dialog", val);
      }
    }
  },
  watch: {},
  created: function created() {
    this.editedItem.id_empleado = this.$store.getters.GET_USER_ID;
  },
  mounted: function mounted() {
    this.getPrescriptores();
    this.getPersonal();
    this.getFlujoConsumo();
    this.getPlantas();
    this.getContenedores();
  },
  methods: {
    initState: function initState() {
      var date = Moment(new Date()).format("YYYY-MM-DD HH:mm");
      this.editedItem.fecha_apertura = date.substr(0, 10);
      this.editedItem.hora_apertura = date.substr(11, 17);
    },
    getPersonal: function getPersonal() {
      var _this = this;
      axios.post("/api/oxigeno/personal-select").then(function (_ref) {
        var data = _ref.data;
        _this.entriesPersonal = data.resultados;
      })["catch"](function (error) {
        Toast.fire({
          icon: "error",
          title: error.response.data.message
        });
      });
    },
    getPrescriptores: function getPrescriptores() {
      var _this2 = this;
      axios.post("/api/oxigeno/prescriptores-select").then(function (_ref2) {
        var data = _ref2.data;
        _this2.entriesPrescriptores = data.resultados;
      })["catch"](function (error) {
        Toast.fire({
          icon: "error",
          title: error.response.data.message
        });
      });
    },
    getFlujoConsumo: function getFlujoConsumo() {
      var _this3 = this;
      axios.post("/api/oxigeno/flujo-consumo-select").then(function (_ref3) {
        var data = _ref3.data;
        _this3.entriesFlujoConsumo = data.resultados;
      })["catch"](function (error) {
        Toast.fire({
          icon: "error",
          title: error.response.data.message
        });
      });
    },
    getPlantas: function getPlantas() {
      var _this4 = this;
      axios.post("/api/oxigeno/contenedor/select", {
        consulta: "IP"
      }).then(function (_ref4) {
        var data = _ref4.data;
        _this4.entriesPlantas = data;
      });
    },
    getContenedores: function getContenedores() {
      var _this5 = this;
      axios.post("/api/oxigeno/contenedor/select", {
        consulta: "IPR"
      }).then(function (_ref5) {
        var data = _ref5.data;
        _this5.entriesContenedores = data;
      });
    },
    closeLote: function closeLote() {
      var _this6 = this;
      this.loading = true;
      this.editedItem.id_empleado = this.$store.getters.GET_USER_ID;
      axios.post("/api/oxigeno/prescripciones/lote/cerrar", this.editedItem).then(function (_ref6) {
        var data = _ref6.data;
        if (data.status == "200") {
          Toast.fire({
            icon: "success",
            title: data.message
          });
          _this6.dialogState = false;
        } else {
          Toast.fire({
            icon: "error",
            title: data.message
          });
        }
      })["finally"](function () {
        _this6.loading = false;
      });
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
    }
  }
});

/***/ }),

<<<<<<< HEAD
/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=template&id=0009de4e&scoped=true&":
/*!**************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=template&id=0009de4e&scoped=true& ***!
  \**************************************************************************************************************************************************************************************************************************************************************************************/
=======
/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=template&id=1d44bc4e&scoped=true&":
/*!*******************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=template&id=1d44bc4e&scoped=true& ***!
  \*******************************************************************************************************************************************************************************************************************************************************************************/
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "render", function() { return render; });
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return staticRenderFns; });
var render = function render() {
  var _vm = this,
    _c = _vm._self._c;
<<<<<<< HEAD
  return _c("v-row", {
    attrs: {
      justify: "center"
    }
  }, [_c("v-dialog", {
    attrs: {
      persistent: "",
      fullscreen: "",
      "max-width": "80vw"
    },
    model: {
      value: _vm.modalState,
      callback: function callback($$v) {
        _vm.modalState = $$v;
      },
      expression: "modalState"
    }
  }, [_c("v-card", [_c("v-card-title", {
    staticClass: "py-1"
  }, [_vm._v("\n        " + _vm._s(_vm.title) + "\n      ")]), _vm._v(" "), _c("v-card-text", [_c("v-row", [_c("v-col", {
    staticClass: "pt-0 px-1",
    attrs: {
      cols: "9"
    }
  }, [_c("fieldset", [_c("legend", [_vm._v("Datos de cabecera")]), _vm._v(" "), _c("v-row", [_c("v-col", {
    staticClass: "px-1 pt-1 pb-1 mt-1",
    attrs: {
      cols: "3"
    }
  }, [_c("div", {
    staticClass: "input-group"
  }, [_c("span", {
    staticClass: "input-group-text input-x-small",
    staticStyle: {
      width: "5rem !important"
    }
  }, [_vm._v("N° Movim:\n                    ")]), _vm._v(" "), _c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.cabecera.nro_movim,
      expression: "cabecera.nro_movim"
    }],
    staticClass: "form-control input-x-small",
    staticStyle: {
      width: "4rem !important"
    },
    attrs: {
      type: "number",
      disabled: ""
    },
    domProps: {
      value: _vm.cabecera.nro_movim
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.$set(_vm.cabecera, "nro_movim", $event.target.value);
      }
    }
  })])]), _vm._v(" "), _c("v-col", {
    staticClass: "px-1 pt-1 pb-1 mt-1",
    attrs: {
      cols: "3"
    }
  }, [_c("div", {
    staticClass: "input-group"
  }, [_c("span", {
    staticClass: "input-group-text input-x-small",
    staticStyle: {
      width: "5rem !important"
    }
  }, [_vm._v("Estado:\n                    ")]), _vm._v(" "), _c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.cabecera.estado,
      expression: "cabecera.estado"
    }],
    staticClass: "form-control input-x-small",
    staticStyle: {
      width: "6rem !important"
    },
    attrs: {
      type: "text",
      disabled: ""
    },
    domProps: {
      value: _vm.cabecera.estado
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.$set(_vm.cabecera, "estado", $event.target.value);
      }
    }
  })])]), _vm._v(" "), _c("v-col", {
    staticClass: "px-1 pt-1 pb-1 mt-1",
    attrs: {
      cols: "3"
    }
  }, [_c("div", {
    staticClass: "input-group"
  }, [_c("span", {
    staticClass: "input-group-text input-x-small",
    staticStyle: {
      width: "5rem !important"
    }
  }, [_vm._v("Fech.Reg:\n                    ")]), _vm._v(" "), _c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.cabecera.fech_reg,
      expression: "cabecera.fech_reg"
    }],
    staticClass: "form-control input-x-small",
    attrs: {
      type: "datetime",
      disabled: ""
    },
    domProps: {
      value: _vm.cabecera.fech_reg
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.$set(_vm.cabecera, "fech_reg", $event.target.value);
      }
    }
  })])]), _vm._v(" "), _c("v-col", {
    staticClass: "px-1 pt-1 pb-1 mt-1",
    attrs: {
      cols: "3"
    }
  }, [_c("div", {
    staticClass: "input-group"
  }, [_c("span", {
    staticClass: "input-group-text input-x-small",
    staticStyle: {
      width: "5rem !important"
    }
  }, [_vm._v("F. CPT:\n                    ")]), _vm._v(" "), _c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.cabecera.fech_cpt,
      expression: "cabecera.fech_cpt"
    }],
    staticClass: "form-control input-x-small",
    attrs: {
      type: "datetime"
    },
    domProps: {
      value: _vm.cabecera.fech_cpt
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.$set(_vm.cabecera, "fech_cpt", $event.target.value);
      }
    }
  })])])], 1), _vm._v(" "), _c("v-row", [_c("v-col", {
    staticClass: "pt-0 px-2",
    attrs: {
      cols: "12"
    }
  }, [_c("fieldset", [_c("legend", {
    staticStyle: {
      display: "flex !important",
      "justify-content": "space-around !important"
    }
  }, [_c("div", {
    staticClass: "form-check form-check-inline"
  }, [_c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.tab,
      expression: "tab"
    }],
    staticClass: "form-check-input",
    attrs: {
      type: "radio",
      name: "procedencia",
      value: "1"
    },
    domProps: {
      checked: _vm._q(_vm.tab, "1")
    },
    on: {
      change: function change($event) {
        _vm.tab = "1";
      }
    }
  }), _vm._v(" "), _c("label", {
    staticClass: "form-check-label",
    attrs: {
      "for": "flexCheckDefault"
    }
  }, [_vm._v("\n                          Paciente (Con N° de cuenta)\n                        ")])]), _vm._v(" "), _c("div", {
    staticClass: "form-check form-check-inline"
  }, [_c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.tab,
      expression: "tab"
    }],
    staticClass: "form-check-input",
    attrs: {
      type: "radio",
      name: "procedencia",
      value: "0"
    },
    domProps: {
      checked: _vm._q(_vm.tab, "0")
    },
    on: {
      change: function change($event) {
        _vm.tab = "0";
      }
    }
  }), _vm._v(" "), _c("label", {
    staticClass: "form-check-label",
    attrs: {
      "for": "flexCheckDefault"
    }
  }, [_vm._v("\n                          Externo (Con Boleta)\n                        ")])])]), _vm._v(" "), _vm.tab == "1" ? _c("v-row", [_c("v-col", {
    staticClass: "mb-1 pb-1",
    attrs: {
      cols: "12"
    }
  }, [_c("v-row", [_c("v-col", {
    staticClass: "py-1 pl-2 pr-0",
    attrs: {
      cols: "3"
    }
  }, [_c("div", {
    staticClass: "input-group"
  }, [_c("span", {
    staticClass: "input-group-text input-x-small",
    staticStyle: {
      width: "5rem !important"
    }
  }, [_vm._v("N° Cuenta:\n                              ")]), _vm._v(" "), _c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.search.nroCuenta,
      expression: "search.nroCuenta"
    }],
    staticClass: "form-control input-x-small",
    attrs: {
      type: "number"
    },
    domProps: {
      value: _vm.search.nroCuenta
    },
    on: {
      keyup: function keyup($event) {
        if (!$event.type.indexOf("key") && _vm._k($event.keyCode, "enter", 13, $event.key, "Enter")) return null;
        return _vm.atencionesSelecionarPorCuenta();
      },
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.$set(_vm.search, "nroCuenta", $event.target.value);
      }
    }
  }), _vm._v(" "), _c("v-btn", {
    attrs: {
      "x-small": "",
      fab: "",
      id: "btn-x-small"
    }
  }, [_c("v-icon", [_vm._v("mdi-magnify")])], 1)], 1)]), _vm._v(" "), _c("v-col", {
    staticClass: "py-1 pl-1 pr-0",
    attrs: {
      cols: "6"
    }
  }, [_c("div", {
    staticClass: "input-group"
  }, [_c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.atencion.detalles,
      expression: "atencion.detalles"
    }],
    staticClass: "form-control input-x-small",
    attrs: {
      type: "text",
      disabled: ""
    },
    domProps: {
      value: _vm.atencion.detalles
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.$set(_vm.atencion, "detalles", $event.target.value);
      }
    }
  })])]), _vm._v(" "), _c("v-col", {
    staticClass: "py-1 pl-2 pr-2",
    attrs: {
      cols: "3"
    }
  }, [_c("div", {
    staticClass: "input-group"
  }, [_c("span", {
    staticClass: "input-group-text input-x-small",
    staticStyle: {
      width: "5rem !important"
    }
  }, [_vm._v("N° Receta:\n                              ")]), _vm._v(" "), _c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.search.nroReceta,
      expression: "search.nroReceta"
    }],
    staticClass: "form-control input-x-small",
    attrs: {
      type: "number"
    },
    domProps: {
      value: _vm.search.nroReceta
    },
    on: {
      keyup: function keyup($event) {
        if (!$event.type.indexOf("key") && _vm._k($event.keyCode, "enter", 13, $event.key, "Enter")) return null;
        return _vm.recetasConCabeceraYdetalleSoloCpt();
      },
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.$set(_vm.search, "nroReceta", $event.target.value);
      }
    }
  }), _vm._v(" "), _c("v-btn", {
    attrs: {
      "x-small": "",
      fab: "",
      id: "btn-x-small"
    }
  }, [_c("v-icon", [_vm._v("mdi-magnify")])], 1)], 1)])], 1), _vm._v(" "), _c("v-row", [_c("v-col", {
    staticClass: "py-1 pl-2 pr-0",
    attrs: {
      cols: "9"
    }
  }, [_c("div", {
    staticClass: "input-group"
  }, [_c("span", {
    staticClass: "input-group-text input-x-small",
    staticStyle: {
      width: "7rem !important"
    }
  }, [_vm._v("Procedencia:\n                              ")]), _vm._v(" "), _c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.atencion.servicio.Nombre,
      expression: "atencion.servicio.Nombre"
    }],
    staticClass: "form-control input-x-small",
    staticStyle: {
      width: "7rem !important"
    },
    attrs: {
      type: "text",
      disabled: ""
    },
    domProps: {
      value: _vm.atencion.servicio.Nombre
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.$set(_vm.atencion.servicio, "Nombre", $event.target.value);
      }
    }
  }), _vm._v(" "), _c("select", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.atencion.IdFormaPago,
      expression: "atencion.IdFormaPago"
    }],
    staticClass: "form-select form-control input-x-small",
    staticStyle: {
      width: "4rem !important"
    },
    attrs: {
      id: "inputGroupSelectPac"
    },
    on: {
      change: function change($event) {
        var $$selectedVal = Array.prototype.filter.call($event.target.options, function (o) {
          return o.selected;
        }).map(function (o) {
          var val = "_value" in o ? o._value : o.value;
          return val;
        });
        _vm.$set(_vm.atencion, "IdFormaPago", $event.target.multiple ? $$selectedVal : $$selectedVal[0]);
      }
    }
  }, _vm._l(_vm.entriesTipFinFarm, function (tipFinFarm, i_tff) {
    return _c("option", {
      key: i_tff,
      attrs: {
        disabled: ""
      },
      domProps: {
        value: tipFinFarm.IdTipoFinanciamiento
      }
    }, [_vm._v("\n                                  " + _vm._s(tipFinFarm.Descripcion) + "\n                                ")]);
  }), 0)])]), _vm._v(" "), _c("v-col", {
    staticClass: "py-1 pl-2 pr-0",
    attrs: {
      cols: "3"
    }
  }, [_c("div", {
    staticClass: "form-check form-check-inline"
  }, [_c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.chkOpciones.IAFANoCubre,
      expression: "chkOpciones.IAFANoCubre"
    }],
    staticClass: "form-check-input",
    attrs: {
      type: "checkbox",
      name: "procedencia"
    },
    domProps: {
      checked: Array.isArray(_vm.chkOpciones.IAFANoCubre) ? _vm._i(_vm.chkOpciones.IAFANoCubre, null) > -1 : _vm.chkOpciones.IAFANoCubre
    },
    on: {
      change: function change($event) {
        var $$a = _vm.chkOpciones.IAFANoCubre,
          $$el = $event.target,
          $$c = $$el.checked ? true : false;
        if (Array.isArray($$a)) {
          var $$v = null,
            $$i = _vm._i($$a, $$v);
          if ($$el.checked) {
            $$i < 0 && _vm.$set(_vm.chkOpciones, "IAFANoCubre", $$a.concat([$$v]));
          } else {
            $$i > -1 && _vm.$set(_vm.chkOpciones, "IAFANoCubre", $$a.slice(0, $$i).concat($$a.slice($$i + 1)));
          }
        } else {
          _vm.$set(_vm.chkOpciones, "IAFANoCubre", $$c);
        }
      }
    }
  }), _vm._v(" "), _c("label", {
    staticClass: "form-check-label",
    attrs: {
      "for": "flexCheckDefault"
    }
  }, [_vm._v("\n                                IAFA NO CUBRE\n                              ")])])])], 1), _vm._v(" "), _c("v-row", [_c("v-col", {
    staticClass: "py-1 pl-2 pr-2",
    attrs: {
      cols: "6"
    }
  }, [_c("div", {
    staticClass: "input-group"
  }, [_c("span", {
    staticClass: "input-group-text input-x-small",
    staticStyle: {
      width: "7rem !important"
    }
  }, [_vm._v("Fte.Finan/IAFA:\n                              ")]), _vm._v(" "), _c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.atencion.dFuenteFinanciamiento,
      expression: "atencion.dFuenteFinanciamiento"
    }],
    staticClass: "form-control input-x-small",
    attrs: {
      type: "text",
      disabled: ""
    },
    domProps: {
      value: _vm.atencion.dFuenteFinanciamiento
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.$set(_vm.atencion, "dFuenteFinanciamiento", $event.target.value);
      }
    }
  })])]), _vm._v(" "), _c("v-col", {
    staticClass: "py-1 pl-2 pr-2",
    attrs: {
      cols: "3"
    }
  }, [_c("div", {
    staticClass: "input-group"
  }, [_c("span", {
    staticClass: "input-group-text input-x-small",
    staticStyle: {
      width: "7rem !important"
    }
  }, [_vm._v("N° Cita:\n                              ")]), _vm._v(" "), _c("input", {
    staticClass: "form-control input-x-small",
    attrs: {
      type: "number"
    }
  })])])], 1)], 1)], 1) : _vm._e(), _vm._v(" "), _vm.tab == "0" ? _c("v-row", [_c("v-col", {
    staticClass: "mb-1 pb-1",
    attrs: {
      cols: "12"
    }
  }, [_c("v-row", [_c("v-col", {
    staticClass: "py-1 pl-2 pr-0",
    attrs: {
      cols: "4"
    }
  }, [_c("div", {
    staticClass: "input-group"
  }, [_c("span", {
    staticClass: "input-group-text input-x-small",
    staticStyle: {
      width: "5rem !important"
    }
  }, [_vm._v("N° Boleta:\n                              ")]), _vm._v(" "), _c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.search.serie,
      expression: "search.serie"
    }],
    staticClass: "form-control input-x-small",
    attrs: {
      type: "text"
    },
    domProps: {
      value: _vm.search.serie
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.$set(_vm.search, "serie", $event.target.value);
      }
    }
  }), _vm._v(" "), _c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.search.correlativo,
      expression: "search.correlativo"
    }],
    staticClass: "form-control input-x-small",
    staticStyle: {
      width: "3rem !important"
    },
    attrs: {
      type: "number"
    },
    domProps: {
      value: _vm.search.correlativo
    },
    on: {
      keyup: function keyup($event) {
        if (!$event.type.indexOf("key") && _vm._k($event.keyCode, "enter", 13, $event.key, "Enter")) return null;
        return _vm.comprobantePorNroSerie();
      },
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.$set(_vm.search, "correlativo", $event.target.value);
      }
    }
  })])]), _vm._v(" "), _c("v-col", {
    staticClass: "py-1 pl-1 pr-0",
    attrs: {
      cols: "5"
    }
  }), _vm._v(" "), _c("v-col", {
    staticClass: "py-1 pl-2 pr-2",
    attrs: {
      cols: "3"
    }
  }, [_c("div", {
    staticClass: "input-group"
  }, [_c("span", {
    staticClass: "input-group-text input-x-small",
    staticStyle: {
      width: "5rem !important"
    }
  }, [_vm._v("N° Orden:\n                              ")]), _vm._v(" "), _c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.entriesComprobante.idOrdenPago,
      expression: "entriesComprobante.idOrdenPago"
    }],
    staticClass: "form-control input-x-small",
    attrs: {
      type: "number",
      disabled: ""
    },
    domProps: {
      value: _vm.entriesComprobante.idOrdenPago
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.$set(_vm.entriesComprobante, "idOrdenPago", $event.target.value);
      }
    }
  })])])], 1)], 1)], 1) : _vm._e(), _vm._v(" "), _c("v-row", [_c("v-col", {
    staticClass: "py-1 pl-2 pr-2",
    attrs: {
      cols: "6"
    }
  }, [_c("div", {
    staticClass: "input-group"
  }, [_c("span", {
    staticClass: "input-group-text input-x-small",
    staticStyle: {
      width: "7rem !important"
    }
  }, [_vm._v("Registra Orden:\n                          ")]), _vm._v(" "), _c("select", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.orden.regOrden,
      expression: "orden.regOrden"
    }],
    staticClass: "form-select form-control input-x-small",
    staticStyle: {
      width: "4rem !important"
    },
    attrs: {
      id: "inputGroupSelectPac"
    },
    on: {
      change: function change($event) {
        var $$selectedVal = Array.prototype.filter.call($event.target.options, function (o) {
          return o.selected;
        }).map(function (o) {
          var val = "_value" in o ? o._value : o.value;
          return val;
        });
        _vm.$set(_vm.orden, "regOrden", $event.target.multiple ? $$selectedVal : $$selectedVal[0]);
      }
    }
  }, _vm._l(_vm.entriesRegistranOrden, function (regOrden, i_ro) {
    return _c("option", {
      key: i_ro,
      domProps: {
        value: regOrden.IdEmpleado
      }
    }, [_vm._v("\n                              " + _vm._s(regOrden.ApNom) + "\n                            ")]);
  }), 0)])])], 1), _vm._v(" "), _c("v-row", [_c("v-col", {
    staticClass: "pt-1 pb-3 pl-2 pr-2",
    attrs: {
      cols: "6"
    }
  }, [_c("div", {
    staticClass: "input-group"
  }, [_c("span", {
    staticClass: "input-group-text input-x-small",
    staticStyle: {
      width: "7rem !important"
    }
  }, [_vm._v("Medico Solicita:\n                          ")]), _vm._v(" "), _c("select", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.medicoSolitaSelected,
      expression: "medicoSolitaSelected"
    }],
    staticClass: "form-select form-control input-x-small",
    staticStyle: {
      width: "4rem !important"
    },
    attrs: {
      id: "inputGroupSelectPac"
    },
    on: {
      change: function change($event) {
        var $$selectedVal = Array.prototype.filter.call($event.target.options, function (o) {
          return o.selected;
        }).map(function (o) {
          var val = "_value" in o ? o._value : o.value;
          return val;
        });
        _vm.medicoSolitaSelected = $event.target.multiple ? $$selectedVal : $$selectedVal[0];
      }
    }
  }, _vm._l(_vm.entriesMedicosSolicita, function (medSolic, i_ms) {
    return _c("option", {
      key: i_ms,
      domProps: {
        value: medSolic
      }
    }, [_vm._v("\n                              " + _vm._s(medSolic.ApNom) + "\n                            ")]);
  }), 0)])]), _vm._v(" "), _c("v-col", {
    staticClass: "pt-1 pb-3 pl-2 pr-2",
    attrs: {
      cols: "3"
    }
  }, [_c("div", {
    staticClass: "input-group"
  }, [_c("span", {
    staticClass: "input-group-text input-x-small",
    staticStyle: {
      width: "7rem !important"
    }
  }, [_vm._v("N° Colegiatura:\n                          ")]), _vm._v(" "), _c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.medicoSolitaSelected.Colegiatura,
      expression: "medicoSolitaSelected.Colegiatura"
    }],
    staticClass: "form-control input-x-small",
    attrs: {
      type: "text",
      disabled: ""
    },
    domProps: {
      value: _vm.medicoSolitaSelected.Colegiatura
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.$set(_vm.medicoSolitaSelected, "Colegiatura", $event.target.value);
      }
    }
  })])])], 1)], 1)])], 1)], 1)]), _vm._v(" "), _c("v-col", {
    staticClass: "pt-0 pb-1 px-1",
    attrs: {
      cols: "3"
    }
  }, [_c("fieldset", [_c("legend", {
    staticClass: "pb-0 mb-0"
  }, [_vm._v("Datos del paciente")]), _vm._v(" "), _c("div", {
    staticClass: "input-group"
  }, [_c("span", {
    staticClass: "input-group-text input-x-small"
  }, [_vm._v("N° H.C: ")]), _vm._v(" "), _c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.datosPaciente.NroHistoriaClinica,
      expression: "datosPaciente.NroHistoriaClinica"
    }],
    staticClass: "form-control input-x-small",
    attrs: {
      type: "number",
      disabled: ""
    },
    domProps: {
      value: _vm.datosPaciente.NroHistoriaClinica
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.$set(_vm.datosPaciente, "NroHistoriaClinica", $event.target.value);
      }
    }
  }), _vm._v(" "), _c("select", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.datosPaciente.IdTipoNumeracion,
      expression: "datosPaciente.IdTipoNumeracion"
    }],
    staticClass: "form-select form-control input-x-small",
    staticStyle: {
      width: "4rem !important"
    },
    attrs: {
      id: "inputGroupSelectPac"
    },
    on: {
      change: function change($event) {
        var $$selectedVal = Array.prototype.filter.call($event.target.options, function (o) {
          return o.selected;
        }).map(function (o) {
          var val = "_value" in o ? o._value : o.value;
          return val;
        });
        _vm.$set(_vm.datosPaciente, "IdTipoNumeracion", $event.target.multiple ? $$selectedVal : $$selectedVal[0]);
      }
    }
  }, _vm._l(_vm.entriesTiposNumeracionHistoria, function (tipNumHis, i_tnh) {
    return _c("option", {
      key: i_tnh,
      attrs: {
        disabled: ""
      },
      domProps: {
        value: tipNumHis.IdTipoNumeracion
      }
    }, [_vm._v("\n                    " + _vm._s(tipNumHis.DescripcionLarga) + "\n                  ")]);
  }), 0)]), _vm._v(" "), _c("div", {
    staticClass: "input-group mt-1"
  }, [_c("span", {
    staticClass: "input-group-text input-x-small",
    staticStyle: {
      width: "8rem !important"
    }
  }, [_vm._v("Apellido Paterno:\n                ")]), _vm._v(" "), _c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.datosPaciente.ApellidoPaterno,
      expression: "datosPaciente.ApellidoPaterno"
    }],
    staticClass: "form-control input-x-small",
    staticStyle: {
      width: "8rem !important"
    },
    attrs: {
      type: "text"
    },
    domProps: {
      value: _vm.datosPaciente.ApellidoPaterno
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.$set(_vm.datosPaciente, "ApellidoPaterno", $event.target.value);
      }
    }
  })]), _vm._v(" "), _c("div", {
    staticClass: "input-group mt-1"
  }, [_c("span", {
    staticClass: "input-group-text input-x-small",
    staticStyle: {
      width: "8rem !important"
    }
  }, [_vm._v("Apellido Materno:\n                ")]), _vm._v(" "), _c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.datosPaciente.ApellidoMaterno,
      expression: "datosPaciente.ApellidoMaterno"
    }],
    staticClass: "form-control input-x-small",
    staticStyle: {
      width: "8rem !important"
    },
    attrs: {
      type: "text"
    },
    domProps: {
      value: _vm.datosPaciente.ApellidoMaterno
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.$set(_vm.datosPaciente, "ApellidoMaterno", $event.target.value);
      }
    }
  })]), _vm._v(" "), _c("div", {
    staticClass: "input-group mt-1"
  }, [_c("span", {
    staticClass: "input-group-text input-x-small",
    staticStyle: {
      width: "8rem !important"
    }
  }, [_vm._v("Primer Nombre:\n                ")]), _vm._v(" "), _c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.datosPaciente.PrimerNombre,
      expression: "datosPaciente.PrimerNombre"
    }],
    staticClass: "form-control input-x-small",
    staticStyle: {
      width: "8rem !important"
    },
    attrs: {
      type: "text"
    },
    domProps: {
      value: _vm.datosPaciente.PrimerNombre
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.$set(_vm.datosPaciente, "PrimerNombre", $event.target.value);
      }
    }
  })]), _vm._v(" "), _c("div", {
    staticClass: "input-group mt-1"
  }, [_c("span", {
    staticClass: "input-group-text input-x-small",
    staticStyle: {
      width: "8rem !important"
    }
  }, [_vm._v("Segundo Nombre:\n                ")]), _vm._v(" "), _c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.datosPaciente.SegundoNombre,
      expression: "datosPaciente.SegundoNombre"
    }],
    staticClass: "form-control input-x-small",
    staticStyle: {
      width: "8rem !important"
    },
    attrs: {
      type: "text"
    },
    domProps: {
      value: _vm.datosPaciente.SegundoNombre
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.$set(_vm.datosPaciente, "SegundoNombre", $event.target.value);
      }
    }
  })]), _vm._v(" "), _c("div", {
    staticClass: "input-group mt-1"
  }, [_c("span", {
    staticClass: "input-group-text input-x-small",
    staticStyle: {
      width: "8rem !important"
    }
  }, [_vm._v("Sexo:")]), _vm._v(" "), _c("select", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.datosPaciente.IdTipoSexo,
      expression: "datosPaciente.IdTipoSexo"
    }],
    staticClass: "form-select form-control input-x-small",
    attrs: {
      id: "inputGroupSelectPac"
    },
    on: {
      change: function change($event) {
        var $$selectedVal = Array.prototype.filter.call($event.target.options, function (o) {
          return o.selected;
        }).map(function (o) {
          var val = "_value" in o ? o._value : o.value;
          return val;
        });
        _vm.$set(_vm.datosPaciente, "IdTipoSexo", $event.target.multiple ? $$selectedVal : $$selectedVal[0]);
      }
    }
  }, [_c("option", {
    attrs: {
      disabled: "",
      selected: ""
    }
  }, [_vm._v("Seleccione sexo...")]), _vm._v(" "), _c("option", {
    attrs: {
      disabled: "",
      value: "1"
    }
  }, [_vm._v("Masculino")]), _vm._v(" "), _c("option", {
    attrs: {
      disabled: "",
      value: "2"
    }
  }, [_vm._v("Femenino")])])]), _vm._v(" "), _c("div", {
    staticClass: "input-group mt-1"
  }, [_c("span", {
    staticClass: "input-group-text input-x-small",
    staticStyle: {
      width: "7rem !important"
    }
  }, [_vm._v("F.Nacimiento:\n                ")]), _vm._v(" "), _c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.datosPaciente.FechaNacimiento,
      expression: "datosPaciente.FechaNacimiento"
    }],
    staticClass: "form-control input-x-small",
    attrs: {
      type: "date",
      id: "dateOfPadding"
    },
    domProps: {
      value: _vm.datosPaciente.FechaNacimiento
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.$set(_vm.datosPaciente, "FechaNacimiento", $event.target.value);
      }
    }
  }), _vm._v(" "), _c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.datosPaciente.HoraNac,
      expression: "datosPaciente.HoraNac"
    }],
    staticClass: "form-control input-x-small",
    attrs: {
      type: "time",
      id: "timeOfPadding"
    },
    domProps: {
      value: _vm.datosPaciente.HoraNac
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.$set(_vm.datosPaciente, "HoraNac", $event.target.value);
      }
    }
  })]), _vm._v(" "), _c("div", {
    staticClass: "input-group mt-1",
    staticStyle: {
      width: "8rem !important"
    }
  }, [_c("span", {
    staticClass: "input-group-text input-x-small",
    staticStyle: {
      width: "5rem !important"
    }
  }, [_vm._v("Edad:\n                ")]), _vm._v(" "), _c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.datosPaciente.Edad,
      expression: "datosPaciente.Edad"
    }],
    staticClass: "form-control input-x-small",
    attrs: {
      type: "text",
      disabled: ""
    },
    domProps: {
      value: _vm.datosPaciente.Edad
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.$set(_vm.datosPaciente, "Edad", $event.target.value);
      }
    }
  })])])])], 1), _vm._v(" "), _c("v-row", [_c("v-col", {
    staticClass: "pt-0 pb-1 px-1",
    attrs: {
      cols: "2"
    }
  }, [_c("div", {
    staticClass: "input-group"
  }, [_c("span", {
    staticClass: "input-group-text input-x-small",
    staticStyle: {
      width: "5rem !important"
    }
  }, [_vm._v("FUM:\n              ")]), _vm._v(" "), _c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.cabecera.fech_reg,
      expression: "cabecera.fech_reg"
    }],
    staticClass: "form-control input-x-small",
    attrs: {
      type: "date",
      id: "dateOfPadding",
      disabled: ""
    },
    domProps: {
      value: _vm.cabecera.fech_reg
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.$set(_vm.cabecera, "fech_reg", $event.target.value);
      }
    }
  })])]), _vm._v(" "), _c("v-col", {
    staticClass: "pt-0 pb-1 px-1",
    attrs: {
      cols: "2"
    }
  }, [_c("div", {
    staticClass: "input-group"
  }, [_c("span", {
    staticClass: "input-group-text input-x-small",
    staticStyle: {
      width: "7rem !important"
    }
  }, [_vm._v("EG:\n              ")]), _vm._v(" "), _c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.cabecera.estado,
      expression: "cabecera.estado"
    }],
    staticClass: "form-control input-x-small",
    attrs: {
      type: "text"
    },
    domProps: {
      value: _vm.cabecera.estado
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.$set(_vm.cabecera, "estado", $event.target.value);
      }
    }
  })])])], 1), _vm._v(" "), _c("v-row", [_c("v-col", {
    staticClass: "pt-0 px-1"
  }, [_c("fieldset", [_c("legend", [_vm._v("Registro de Pruebas")]), _vm._v(" "), _c("v-row", [_c("v-col", {
    staticClass: "pt-0 px-1",
    attrs: {
      cols: "3"
    }
  }, [_c("div", {
    staticClass: "input-group"
  }, [_c("v-autocomplete", {
=======
  return _c("v-dialog", {
    attrs: {
      "max-width": "45rem"
    },
    model: {
      value: _vm.dialogState,
      callback: function callback($$v) {
        _vm.dialogState = $$v;
      },
      expression: "dialogState"
    }
  }, [_c("v-card", [_c("v-card-title", [_c("span", {
    staticClass: "headline"
  }, [_vm._v(_vm._s(_vm.formTitle))])]), _vm._v(" "), _c("v-card-text", [_c("v-row", [_c("v-col", {
    staticClass: "py-1 px-1",
    attrs: {
      cols: "12"
    }
  }, [_c("v-select", {
    staticClass: "mt-0 pt-0",
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
    attrs: {
      dense: "",
      solo: "",
      "hide-details": "",
<<<<<<< HEAD
      "single-line": "",
      label: "Seleccione prueba",
      id: "autocomplete",
      items: _vm.pruebasItems,
      "item-value": "IdProducto",
      "item-text": "Nombre",
      "return-object": "",
      clearable: ""
    },
    model: {
      value: _vm.pruebaSelected,
      callback: function callback($$v) {
        _vm.pruebaSelected = $$v;
      },
      expression: "pruebaSelected"
    }
  })], 1)]), _vm._v(" "), _c("v-col", {
    staticClass: "pt-0 px-1",
    attrs: {
      cols: "2"
    }
  }, [_c("div", {
    staticClass: "input-group"
  }, [_c("span", {
    staticClass: "input-group-text",
    staticStyle: {
      width: "7rem !important"
    }
  }, [_vm._v("Cantidad:\n                    ")]), _vm._v(" "), _c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.pruebaSelected.Cantidad,
      expression: "pruebaSelected.Cantidad"
    }],
    staticClass: "form-control",
    attrs: {
      type: "number",
      min: "1"
    },
    domProps: {
      value: _vm.pruebaSelected.Cantidad
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.$set(_vm.pruebaSelected, "Cantidad", $event.target.value);
      }
    }
  })])]), _vm._v(" "), _c("v-col", {
    staticClass: "pt-0 px-1",
    attrs: {
      cols: "2"
    }
  }, [_c("div", {
    staticClass: "input-group"
  }, [_c("span", {
    staticClass: "input-group-text",
    staticStyle: {
      width: "7rem !important"
    }
  }, [_vm._v("Precio UNI.:\n                    ")]), _vm._v(" "), _c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.pruebaSelected.PrecioUnitario,
      expression: "pruebaSelected.PrecioUnitario"
    }],
    staticClass: "form-control",
    attrs: {
      type: "number",
      disabled: ""
    },
    domProps: {
      value: _vm.pruebaSelected.PrecioUnitario
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.$set(_vm.pruebaSelected, "PrecioUnitario", $event.target.value);
      }
    }
  })])]), _vm._v(" "), _c("v-col", {
    staticClass: "pt-0 px-1",
    attrs: {
      cols: "2"
    }
  }, [_c("div", {
    staticClass: "input-group"
  }, [_c("span", {
    staticClass: "input-group-text",
    staticStyle: {
      width: "7rem !important"
    }
  }, [_vm._v("Sub-Total:\n                    ")]), _vm._v(" "), _c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.subTotalPrueba,
      expression: "subTotalPrueba"
    }],
    staticClass: "form-control",
    attrs: {
      type: "number",
      disabled: ""
    },
    domProps: {
      value: _vm.subTotalPrueba
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.subTotalPrueba = $event.target.value;
      }
    }
  })])]), _vm._v(" "), _c("v-col", {
    staticClass: "pt-0 px-1",
    attrs: {
      cols: "3"
    }
  }, [_c("div", {
    staticClass: "input-group"
  }, [_c("span", {
    staticClass: "input-group-text",
    staticStyle: {
      width: "7rem !important"
    }
  }, [_vm._v("Observación:\n                    ")]), _vm._v(" "), _c("textarea", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.pruebaSelected.Observacion,
      expression: "pruebaSelected.Observacion"
    }],
    staticClass: "form-control",
    attrs: {
      rows: "1"
    },
    domProps: {
      value: _vm.pruebaSelected.Observacion
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;
        _vm.$set(_vm.pruebaSelected, "Observacion", $event.target.value);
      }
    }
  }), _vm._v(" "), _c("v-btn", {
    staticClass: "ml-2",
    attrs: {
      "x-small": "",
      fab: "",
      color: "primary",
      disabled: !_vm.pruebaSelected.IdProducto
    },
    on: {
      click: _vm.addDetalleFacOrden
    }
  }, [_c("v-icon", [_vm._v("mdi-plus")])], 1)], 1)])], 1)], 1)])], 1), _vm._v(" "), _c("v-row", [_c("v-col", {
    staticClass: "pt-0 mt-0"
  }, [_c("div", {
    staticClass: "scroll"
  }, [_c("table", {
    staticClass: "table"
  }, [_c("thead", [_c("tr", [_c("th", {
    attrs: {
      width: "5%"
    }
  }, [_vm._v("Código")]), _vm._v(" "), _c("th", [_vm._v("Descripción")]), _vm._v(" "), _c("th", {
    attrs: {
      width: "5%"
    }
  }, [_vm._v("Cantidad")]), _vm._v(" "), _c("th", {
    attrs: {
      width: "5%"
    }
  }, [_vm._v("P.U.(S/.)")]), _vm._v(" "), _c("th", {
    attrs: {
      width: "5%"
    }
  }, [_vm._v("Sub Total")]), _vm._v(" "), _c("th", {
    attrs: {
      width: "10%"
    }
  }, [_vm._v("Resultado Automático")]), _vm._v(" "), _c("th", {
    attrs: {
      width: "25%"
    }
  }, [_vm._v("Obs. Receta")]), _vm._v(" "), _c("th", {
    attrs: {
      width: "3%"
    }
  })])]), _vm._v(" "), _c("tbody", _vm._l(_vm.detalleFacOrden, function (detFactOrden, i_dfo) {
    return _c("tr", {
      key: i_dfo
    }, [_c("td", [_vm._v(_vm._s(detFactOrden.Codigo))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(detFactOrden.Nombre))]), _vm._v(" "), _c("td", [_vm._v(_vm._s(detFactOrden.Cantidad))]), _vm._v(" "), _c("td", [_vm._v("S/." + _vm._s(parseFloat(detFactOrden.PrecioUnitario)))]), _vm._v(" "), _c("td", [_vm._v("S/." + _vm._s(detFactOrden.SubTotal))]), _vm._v(" "), _c("td", [_c("input", {
      staticClass: "blue--color",
      attrs: {
        type: "checkbox",
        disabled: ""
      },
      domProps: {
        checked: detFactOrden.ResultadoAutomatico == 0 ? false : true
      }
    })]), _vm._v(" "), _c("td", [_vm._v(_vm._s(detFactOrden.Observacion))]), _vm._v(" "), _c("td", [_c("v-btn", {
      staticClass: "error",
      attrs: {
        "x-small": "",
        fab: "",
        id: "btn-x-small"
      },
      on: {
        click: function click($event) {
          return _vm.removeDetalleFacOrden(detFactOrden);
        }
      }
    }, [_c("v-icon", [_vm._v("mdi-minus")])], 1)], 1)]);
  }), 0)])])])], 1)], 1), _vm._v(" "), _c("v-card-actions", {
    staticClass: "justify-center"
  }, [_c("v-btn", {
    attrs: {
      color: "primary"
    },
    on: {
      click: function click($event) {
        return _vm.saveOrden();
      }
    }
  }, [_vm._v(" ACEPTAR ")]), _vm._v(" "), _c("v-btn", {
=======
      disabled: "",
      "error-messages": _vm.errors.id_contenedor,
      "item-text": "descripcion",
      "item-value": "id",
      items: _vm.entriesPlantas,
      label: "Seleccione planta productora"
    },
    model: {
      value: _vm.editedItem.produccion.id_contenedor,
      callback: function callback($$v) {
        _vm.$set(_vm.editedItem.produccion, "id_contenedor", $$v);
      },
      expression: "editedItem.produccion.id_contenedor"
    }
  })], 1)], 1), _vm._v(" "), _c("v-row", [_c("v-col", {
    staticClass: "py-1 px-1",
    attrs: {
      cols: "12"
    }
  }, [_c("v-select", {
    staticClass: "mt-0 pt-0",
    attrs: {
      dense: "",
      solo: "",
      "hide-details": "",
      disabled: "",
      "item-text": "descripcion",
      "item-value": "id",
      items: _vm.entriesContenedores,
      label: "Seleccione cilindro/red a re-abastecer:"
    },
    model: {
      value: _vm.editedItem.id_contenedor_red,
      callback: function callback($$v) {
        _vm.$set(_vm.editedItem, "id_contenedor_red", $$v);
      },
      expression: "editedItem.id_contenedor_red"
    }
  })], 1)], 1), _vm._v(" "), _c("v-row", [_c("v-col", {
    staticClass: "py-1 pl-1",
    attrs: {
      cols: "6"
    }
  }, [_c("v-autocomplete", {
    attrs: {
      solo: "",
      label: "Responsable de planta",
      items: _vm.entriesPersonal,
      "error-messages": _vm.errors.responsable_planta,
      "item-value": "ApellidosNombres",
      "item-text": "ApellidosNombres",
      clearable: ""
    },
    model: {
      value: _vm.editedItem.produccion.responsable_planta,
      callback: function callback($$v) {
        _vm.$set(_vm.editedItem.produccion, "responsable_planta", $$v);
      },
      expression: "editedItem.produccion.responsable_planta"
    }
  })], 1), _vm._v(" "), _c("v-col", {
    staticClass: "py-1 pr-1",
    attrs: {
      cols: "6"
    }
  }, [_c("v-autocomplete", {
    attrs: {
      solo: "",
      label: "Químico responsable",
      items: _vm.entriesPersonal,
      "error-messages": _vm.errors.quimico_responsable,
      "item-value": "ApellidosNombres",
      "item-text": "ApellidosNombres",
      clearable: ""
    },
    model: {
      value: _vm.editedItem.produccion.quimico_responsable,
      callback: function callback($$v) {
        _vm.$set(_vm.editedItem.produccion, "quimico_responsable", $$v);
      },
      expression: "editedItem.produccion.quimico_responsable"
    }
  })], 1)], 1), _vm._v(" "), _c("v-row", [_c("v-col", {
    staticClass: "py-2 pr-1",
    attrs: {
      cols: "auto"
    }
  }, [_c("v-text-field", {
    staticClass: "my-0 py-0",
    attrs: {
      "error-messages": _vm.errors.registro_sanitario,
      label: "Registro sanitario (Opcional)"
    },
    model: {
      value: _vm.editedItem.produccion.registro_sanitario,
      callback: function callback($$v) {
        _vm.$set(_vm.editedItem.produccion, "registro_sanitario", $$v);
      },
      expression: "editedItem.produccion.registro_sanitario"
    }
  })], 1)], 1)], 1), _vm._v(" "), _c("v-card-actions", [_c("v-spacer"), _vm._v(" "), _c("v-btn", {
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
    attrs: {
      color: "error"
    },
    on: {
      click: function click($event) {
<<<<<<< HEAD
        return _vm.close();
      }
    }
  }, [_vm._v(" CANCELAR ")])], 1)], 1)], 1)], 1);
=======
        _vm.dialogState = false;
      }
    }
  }, [_vm._v("CANCELAR")]), _vm._v(" "), _c("v-btn", {
    attrs: {
      color: "primary"
    },
    on: {
      click: function click($event) {
        return _vm.closeLote();
      }
    }
  }, [_vm._v("GUARDAR")])], 1)], 1)], 1);
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
};
var staticRenderFns = [];
render._withStripped = true;


/***/ }),

<<<<<<< HEAD
/***/ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=style&index=0&id=0009de4e&scoped=true&lang=css&":
/*!***********************************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/css-loader??ref--6-1!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src??ref--6-2!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=style&index=0&id=0009de4e&scoped=true&lang=css& ***!
  \***********************************************************************************************************************************************************************************************************************************************************************************************************************************/
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {

exports = module.exports = __webpack_require__(/*! ../../../../../../node_modules/css-loader/lib/css-base.js */ "./node_modules/css-loader/lib/css-base.js")(false);
=======
/***/ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=style&index=0&id=1d44bc4e&scoped=true&lang=css&":
/*!****************************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/css-loader??ref--6-1!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src??ref--6-2!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=style&index=0&id=1d44bc4e&scoped=true&lang=css& ***!
  \****************************************************************************************************************************************************************************************************************************************************************************************************************************/
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {

exports = module.exports = __webpack_require__(/*! ../../../../../node_modules/css-loader/lib/css-base.js */ "./node_modules/css-loader/lib/css-base.js")(false);
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
// imports


// module
<<<<<<< HEAD
exports.push([module.i, "\nfieldset[data-v-0009de4e] {\r\n  display: block;\r\n  margin-inline-start: 2px !important;\r\n  margin-inline-end: 2px !important;\r\n  padding-block-start: 0.35em !important;\r\n  padding-inline-start: 0.75em !important;\r\n  padding-inline-end: 0.75em !important;\r\n  padding-block-end: 0.625em !important;\r\n  min-inline-size: -moz-min-content !important;\r\n  min-inline-size: min-content !important;\r\n  border-width: 1px !important;\r\n  border-style: groove !important;\r\n  border-color: threedface !important;\r\n  -o-border-image: initial !important;\r\n     border-image: initial !important;\r\n  width: 100%;\r\n  height: 100%;\n}\nlegend[data-v-0009de4e] {\r\n  font-size: 14px;\r\n  display: block !important;\r\n  padding-inline-start: 2px !important;\r\n  padding-inline-end: 2px !important;\r\n  border-width: initial !important;\r\n  border-style: none !important;\r\n  border-color: initial !important;\r\n  -o-border-image: initial !important;\r\n     border-image: initial !important;\n}\ntr > td[data-v-0009de4e] {\r\n  font-size: 0.7rem !important;\n}\ntr > th[data-v-0009de4e] {\r\n  font-size: 0.7rem !important;\n}\ndiv.scroll[data-v-0009de4e] {\r\n  margin: 4px, 4px;\r\n  padding: 4px;\r\n  height: 20vh;\r\n  overflow-x: hidden;\r\n  overflow-y: auto;\r\n  text-align: justify;\n}\n.input-x-small[data-v-0009de4e] {\r\n  height: 1.5rem !important;\r\n  font-size: 0.8rem !important;\n}\n.table th[data-v-0009de4e],\r\n.table td[data-v-0009de4e] {\r\n  padding: 0rem;\n}\n#inputGroupSelectPac[data-v-0009de4e] {\r\n  padding: 0;\n}\n#dateOfPadding[data-v-0009de4e] {\r\n  padding: 0px 1px 0px 1px;\n}\n#timeOfPadding[data-v-0009de4e] {\r\n  padding: 0px 1px 0px 1px;\n}\n#btn-x-small[data-v-0009de4e] {\r\n  width: 1.5rem;\r\n  height: 1.5rem;\n}\n#autocomplete[data-v-0009de4e] {\r\n  height: 1.5rem;\n}\r\n", ""]);
=======
exports.push([module.i, "\n.input-x-small[data-v-1d44bc4e] {\r\n  height: 1.5rem !important;\r\n  width: 10rem !important;\r\n  font-size: 0.8rem !important;\n}\n.span-x-small[data-v-1d44bc4e] {\r\n  height: 1.5rem !important;\r\n  width: 7rem !important;\r\n  font-size: 0.8rem !important;\n}\n.width-input-x-small[data-v-1d44bc4e] {\r\n  width: 10rem !important;\r\n  font-size: 0.8rem !important;\n}\n.height-input-x-small[data-v-1d44bc4e] {\r\n  height: 1.5rem !important;\r\n  font-size: 0.8rem !important;\n}\n#btn-x-small[data-v-1d44bc4e] {\r\n  width: 1.5rem;\r\n  height: 1.5rem;\n}\r\n", ""]);
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594

// exports


/***/ }),

<<<<<<< HEAD
/***/ "./node_modules/style-loader/index.js!./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=style&index=0&id=0009de4e&scoped=true&lang=css&":
/*!***************************************************************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/style-loader!./node_modules/css-loader??ref--6-1!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src??ref--6-2!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=style&index=0&id=0009de4e&scoped=true&lang=css& ***!
  \***************************************************************************************************************************************************************************************************************************************************************************************************************************************************************/
=======
/***/ "./node_modules/style-loader/index.js!./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=style&index=0&id=1d44bc4e&scoped=true&lang=css&":
/*!********************************************************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/style-loader!./node_modules/css-loader??ref--6-1!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src??ref--6-2!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=style&index=0&id=1d44bc4e&scoped=true&lang=css& ***!
  \********************************************************************************************************************************************************************************************************************************************************************************************************************************************************/
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {


<<<<<<< HEAD
var content = __webpack_require__(/*! !../../../../../../node_modules/css-loader??ref--6-1!../../../../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../../../../node_modules/postcss-loader/src??ref--6-2!../../../../../../node_modules/vue-loader/lib??vue-loader-options!./FormOrden.vue?vue&type=style&index=0&id=0009de4e&scoped=true&lang=css& */ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=style&index=0&id=0009de4e&scoped=true&lang=css&");
=======
var content = __webpack_require__(/*! !../../../../../node_modules/css-loader??ref--6-1!../../../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../../../node_modules/postcss-loader/src??ref--6-2!../../../../../node_modules/vue-loader/lib??vue-loader-options!./ContabilizarProdForm.vue?vue&type=style&index=0&id=1d44bc4e&scoped=true&lang=css& */ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=style&index=0&id=1d44bc4e&scoped=true&lang=css&");
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594

if(typeof content === 'string') content = [[module.i, content, '']];

var transform;
var insertInto;



var options = {"hmr":true}

options.transform = transform
options.insertInto = undefined;

<<<<<<< HEAD
var update = __webpack_require__(/*! ../../../../../../node_modules/style-loader/lib/addStyles.js */ "./node_modules/style-loader/lib/addStyles.js")(content, options);
=======
var update = __webpack_require__(/*! ../../../../../node_modules/style-loader/lib/addStyles.js */ "./node_modules/style-loader/lib/addStyles.js")(content, options);
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594

if(content.locals) module.exports = content.locals;

if(false) {}

/***/ }),

<<<<<<< HEAD
/***/ "./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue":
/*!*******************************************************************************!*\
  !*** ./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue ***!
  \*******************************************************************************/
=======
/***/ "./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue":
/*!************************************************************************!*\
  !*** ./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue ***!
  \************************************************************************/
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
<<<<<<< HEAD
/* harmony import */ var _FormOrden_vue_vue_type_template_id_0009de4e_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./FormOrden.vue?vue&type=template&id=0009de4e&scoped=true& */ "./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=template&id=0009de4e&scoped=true&");
/* harmony import */ var _FormOrden_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./FormOrden.vue?vue&type=script&lang=js& */ "./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _FormOrden_vue_vue_type_style_index_0_id_0009de4e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ./FormOrden.vue?vue&type=style&index=0&id=0009de4e&scoped=true&lang=css& */ "./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=style&index=0&id=0009de4e&scoped=true&lang=css&");
/* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! ../../../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");
=======
/* harmony import */ var _ContabilizarProdForm_vue_vue_type_template_id_1d44bc4e_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./ContabilizarProdForm.vue?vue&type=template&id=1d44bc4e&scoped=true& */ "./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=template&id=1d44bc4e&scoped=true&");
/* harmony import */ var _ContabilizarProdForm_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./ContabilizarProdForm.vue?vue&type=script&lang=js& */ "./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _ContabilizarProdForm_vue_vue_type_style_index_0_id_1d44bc4e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ./ContabilizarProdForm.vue?vue&type=style&index=0&id=1d44bc4e&scoped=true&lang=css& */ "./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=style&index=0&id=1d44bc4e&scoped=true&lang=css&");
/* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! ../../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594






/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_3__["default"])(
<<<<<<< HEAD
  _FormOrden_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _FormOrden_vue_vue_type_template_id_0009de4e_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"],
  _FormOrden_vue_vue_type_template_id_0009de4e_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  "0009de4e",
=======
  _ContabilizarProdForm_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _ContabilizarProdForm_vue_vue_type_template_id_1d44bc4e_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"],
  _ContabilizarProdForm_vue_vue_type_template_id_1d44bc4e_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  "1d44bc4e",
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
  null
  
)

/* hot reload */
if (false) { var api; }
<<<<<<< HEAD
component.options.__file = "resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue"
=======
component.options.__file = "resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue"
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

<<<<<<< HEAD
/***/ "./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=script&lang=js&":
/*!********************************************************************************************************!*\
  !*** ./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=script&lang=js& ***!
  \********************************************************************************************************/
=======
/***/ "./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=script&lang=js&":
/*!*************************************************************************************************!*\
  !*** ./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=script&lang=js& ***!
  \*************************************************************************************************/
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
<<<<<<< HEAD
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_FormOrden_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../../node_modules/babel-loader/lib??ref--4-0!../../../../../../node_modules/vue-loader/lib??vue-loader-options!./FormOrden.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_FormOrden_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=style&index=0&id=0009de4e&scoped=true&lang=css&":
/*!****************************************************************************************************************************************!*\
  !*** ./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=style&index=0&id=0009de4e&scoped=true&lang=css& ***!
  \****************************************************************************************************************************************/
=======
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_ContabilizarProdForm_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/babel-loader/lib??ref--4-0!../../../../../node_modules/vue-loader/lib??vue-loader-options!./ContabilizarProdForm.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_ContabilizarProdForm_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=style&index=0&id=1d44bc4e&scoped=true&lang=css&":
/*!*********************************************************************************************************************************!*\
  !*** ./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=style&index=0&id=1d44bc4e&scoped=true&lang=css& ***!
  \*********************************************************************************************************************************/
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
/*! no static exports found */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
<<<<<<< HEAD
/* harmony import */ var _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_FormOrden_vue_vue_type_style_index_0_id_0009de4e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../../node_modules/style-loader!../../../../../../node_modules/css-loader??ref--6-1!../../../../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../../../../node_modules/postcss-loader/src??ref--6-2!../../../../../../node_modules/vue-loader/lib??vue-loader-options!./FormOrden.vue?vue&type=style&index=0&id=0009de4e&scoped=true&lang=css& */ "./node_modules/style-loader/index.js!./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=style&index=0&id=0009de4e&scoped=true&lang=css&");
/* harmony import */ var _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_FormOrden_vue_vue_type_style_index_0_id_0009de4e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_FormOrden_vue_vue_type_style_index_0_id_0009de4e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__);
/* harmony reexport (unknown) */ for(var __WEBPACK_IMPORT_KEY__ in _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_FormOrden_vue_vue_type_style_index_0_id_0009de4e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__) if(["default"].indexOf(__WEBPACK_IMPORT_KEY__) < 0) (function(key) { __webpack_require__.d(__webpack_exports__, key, function() { return _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_FormOrden_vue_vue_type_style_index_0_id_0009de4e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__[key]; }) }(__WEBPACK_IMPORT_KEY__));
=======
/* harmony import */ var _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_ContabilizarProdForm_vue_vue_type_style_index_0_id_1d44bc4e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/style-loader!../../../../../node_modules/css-loader??ref--6-1!../../../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../../../node_modules/postcss-loader/src??ref--6-2!../../../../../node_modules/vue-loader/lib??vue-loader-options!./ContabilizarProdForm.vue?vue&type=style&index=0&id=1d44bc4e&scoped=true&lang=css& */ "./node_modules/style-loader/index.js!./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=style&index=0&id=1d44bc4e&scoped=true&lang=css&");
/* harmony import */ var _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_ContabilizarProdForm_vue_vue_type_style_index_0_id_1d44bc4e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_ContabilizarProdForm_vue_vue_type_style_index_0_id_1d44bc4e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__);
/* harmony reexport (unknown) */ for(var __WEBPACK_IMPORT_KEY__ in _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_ContabilizarProdForm_vue_vue_type_style_index_0_id_1d44bc4e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__) if(["default"].indexOf(__WEBPACK_IMPORT_KEY__) < 0) (function(key) { __webpack_require__.d(__webpack_exports__, key, function() { return _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_ContabilizarProdForm_vue_vue_type_style_index_0_id_1d44bc4e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__[key]; }) }(__WEBPACK_IMPORT_KEY__));
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594


/***/ }),

<<<<<<< HEAD
/***/ "./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=template&id=0009de4e&scoped=true&":
/*!**************************************************************************************************************************!*\
  !*** ./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=template&id=0009de4e&scoped=true& ***!
  \**************************************************************************************************************************/
=======
/***/ "./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=template&id=1d44bc4e&scoped=true&":
/*!*******************************************************************************************************************!*\
  !*** ./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=template&id=1d44bc4e&scoped=true& ***!
  \*******************************************************************************************************************/
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
<<<<<<< HEAD
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_FormOrden_vue_vue_type_template_id_0009de4e_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../../node_modules/babel-loader/lib??ref--4-0!../../../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../../../../node_modules/vue-loader/lib??vue-loader-options!./FormOrden.vue?vue&type=template&id=0009de4e&scoped=true& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=template&id=0009de4e&scoped=true&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_FormOrden_vue_vue_type_template_id_0009de4e_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_FormOrden_vue_vue_type_template_id_0009de4e_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });
=======
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_ContabilizarProdForm_vue_vue_type_template_id_1d44bc4e_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/babel-loader/lib??ref--4-0!../../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../../../node_modules/vue-loader/lib??vue-loader-options!./ContabilizarProdForm.vue?vue&type=template&id=1d44bc4e&scoped=true& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=template&id=1d44bc4e&scoped=true&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_ContabilizarProdForm_vue_vue_type_template_id_1d44bc4e_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_ContabilizarProdForm_vue_vue_type_template_id_1d44bc4e_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594



/***/ })

<<<<<<< HEAD
}]);
=======
(window.webpackJsonp=window.webpackJsonp||[]).push([[6],{"4uYx":function(e,t,o){(e.exports=o("I1BE")(!1)).push([e.i,".input-x-small[data-v-4acbbb22]{width:10rem!important}.input-x-small[data-v-4acbbb22],.span-x-small[data-v-4acbbb22]{height:1.5rem!important;font-size:.8rem!important}.span-x-small[data-v-4acbbb22]{width:7rem!important}.width-input-x-small[data-v-4acbbb22]{width:10rem!important;font-size:.8rem!important}.height-input-x-small[data-v-4acbbb22]{height:1.5rem!important;font-size:.8rem!important}#btn-x-small[data-v-4acbbb22]{width:1.5rem;height:1.5rem}",""])},"8ktH":function(e,t,o){var a=o("4uYx");"string"==typeof a&&(a=[[e.i,a,""]]);var i={hmr:!0,transform:void 0,insertInto:void 0};o("aET+")(a,i);a.locals&&(e.exports=a.locals)},"8yWk":function(e,t,o){"use strict";o.r(t);var a={props:{dialog:{type:Boolean,default:!1},actions:{type:String,required:!1,default:"CREATE"}},components:{},data:function(){return{loading:!1,dialogoBusquedaPac:!1,editedItem:{id_empleado:null,contenedores:[],id_contenedor_red:1,cantidad:null,produccion:{id:null,id_contenedor:1067,lote:null,fecha:null,hora:null,responsable_planta:null,quimico_responsable:null,cantidad_llenado:null,estado:null},fecha_apertura:"",hora_apertura:"",receta:null},rules:{counter:function(e){return 1<=e<=15||"Min 1 - Max 15"}},entriesContenedores:[],entriesPlantas:[],entriesPersonal:[],items_detail:[],errors:[]}},computed:{formTitle:function(){return"CREATE"===this.actions?"Formulario Contabilizar Producción":"Formulario Actualizar Consumo"},dateLabel:function(){return"UPDATE"===this.actions?"Fecha actualización":"Fecha apertura"},timeLabel:function(){return"UPDATE"===this.actions?"Hora actualización":"Hora apertura"},dialogState:{get:function(){return this.dialog&&this.initState(),this.dialog},set:function(e){!1===e&&(this.editedItem={id_empleado:null,contenedores:[],id_contenedor_red:1,cantidad:null,produccion:{id:null,id_contenedor:1067,lote:null,fecha:null,hora:null,responsable_planta:null,quimico_responsable:null,cantidad_llenado:null,estado:null},fecha_apertura:"",hora_apertura:"",receta:null},this.errors=[]),this.$emit("update:actions","SUCCESS"),this.$emit("update:dialog",e)}}},watch:{},created:function(){this.editedItem.id_empleado=this.$store.getters.GET_USER_ID},mounted:function(){this.getPrescriptores(),this.getPersonal(),this.getFlujoConsumo(),this.getPlantas(),this.getContenedores()},methods:{initState:function(){var e=Moment(new Date).format("YYYY-MM-DD HH:mm");this.editedItem.fecha_apertura=e.substr(0,10),this.editedItem.hora_apertura=e.substr(11,17)},getPersonal:function(){var e=this;axios.post("/api/oxigeno/personal-select").then((function(t){var o=t.data;e.entriesPersonal=o.resultados})).catch((function(e){Toast.fire({icon:"error",title:e.response.data.message})}))},getPrescriptores:function(){var e=this;axios.post("/api/oxigeno/prescriptores-select").then((function(t){var o=t.data;e.entriesPrescriptores=o.resultados})).catch((function(e){Toast.fire({icon:"error",title:e.response.data.message})}))},getFlujoConsumo:function(){var e=this;axios.post("/api/oxigeno/flujo-consumo-select").then((function(t){var o=t.data;e.entriesFlujoConsumo=o.resultados})).catch((function(e){Toast.fire({icon:"error",title:e.response.data.message})}))},getPlantas:function(){var e=this;axios.post("/api/oxigeno/contenedor/select",{consulta:"IP"}).then((function(t){var o=t.data;e.entriesPlantas=o}))},getContenedores:function(){var e=this;axios.post("/api/oxigeno/contenedor/select",{consulta:"IPR"}).then((function(t){var o=t.data;e.entriesContenedores=o}))},closeLote:function(){var e=this;this.loading=!0,this.editedItem.id_empleado=this.$store.getters.GET_USER_ID,axios.post("/api/oxigeno/prescripciones/lote/cerrar",this.editedItem).then((function(t){var o=t.data;"200"==o.status?(Toast.fire({icon:"success",title:o.message}),e.dialogState=!1):Toast.fire({icon:"error",title:o.message})})).finally((function(){e.loading=!1}))}}},i=(o("Agw6"),o("KHd+")),s=Object(i.a)(a,(function(){var e=this,t=e._self._c;return t("v-dialog",{attrs:{"max-width":"45rem"},model:{value:e.dialogState,callback:function(t){e.dialogState=t},expression:"dialogState"}},[t("v-card",[t("v-card-title",[t("span",{staticClass:"headline"},[e._v(e._s(e.formTitle))])]),e._v(" "),t("v-card-text",[t("v-row",[t("v-col",{staticClass:"py-1 px-1",attrs:{cols:"12"}},[t("v-select",{staticClass:"mt-0 pt-0",attrs:{dense:"",solo:"","hide-details":"",disabled:"","error-messages":e.errors.id_contenedor,"item-text":"descripcion","item-value":"id",items:e.entriesPlantas,label:"Seleccione planta productora"},model:{value:e.editedItem.produccion.id_contenedor,callback:function(t){e.$set(e.editedItem.produccion,"id_contenedor",t)},expression:"editedItem.produccion.id_contenedor"}})],1)],1),e._v(" "),t("v-row",[t("v-col",{staticClass:"py-1 px-1",attrs:{cols:"12"}},[t("v-select",{staticClass:"mt-0 pt-0",attrs:{dense:"",solo:"","hide-details":"",disabled:"","item-text":"descripcion","item-value":"id",items:e.entriesContenedores,label:"Seleccione cilindro/red a re-abastecer:"},model:{value:e.editedItem.id_contenedor_red,callback:function(t){e.$set(e.editedItem,"id_contenedor_red",t)},expression:"editedItem.id_contenedor_red"}})],1)],1),e._v(" "),t("v-row",[t("v-col",{staticClass:"py-1 pl-1",attrs:{cols:"6"}},[t("v-autocomplete",{attrs:{solo:"",label:"Responsable de planta",items:e.entriesPersonal,"error-messages":e.errors.responsable_planta,"item-value":"ApellidosNombres","item-text":"ApellidosNombres",clearable:""},model:{value:e.editedItem.produccion.responsable_planta,callback:function(t){e.$set(e.editedItem.produccion,"responsable_planta",t)},expression:"editedItem.produccion.responsable_planta"}})],1),e._v(" "),t("v-col",{staticClass:"py-1 pr-1",attrs:{cols:"6"}},[t("v-autocomplete",{attrs:{solo:"",label:"Químico responsable",items:e.entriesPersonal,"error-messages":e.errors.quimico_responsable,"item-value":"ApellidosNombres","item-text":"ApellidosNombres",clearable:""},model:{value:e.editedItem.produccion.quimico_responsable,callback:function(t){e.$set(e.editedItem.produccion,"quimico_responsable",t)},expression:"editedItem.produccion.quimico_responsable"}})],1)],1),e._v(" "),t("v-row",[t("v-col",{staticClass:"py-2 pr-1",attrs:{cols:"auto"}},[t("v-text-field",{staticClass:"my-0 py-0",attrs:{"error-messages":e.errors.registro_sanitario,label:"Registro sanitario (Opcional)"},model:{value:e.editedItem.produccion.registro_sanitario,callback:function(t){e.$set(e.editedItem.produccion,"registro_sanitario",t)},expression:"editedItem.produccion.registro_sanitario"}})],1)],1)],1),e._v(" "),t("v-card-actions",[t("v-spacer"),e._v(" "),t("v-btn",{attrs:{color:"error"},on:{click:function(t){e.dialogState=!1}}},[e._v("CANCELAR")]),e._v(" "),t("v-btn",{attrs:{color:"primary"},on:{click:function(t){return e.closeLote()}}},[e._v("GUARDAR")])],1)],1)],1)}),[],!1,null,"4acbbb22",null);t.default=s.exports},Agw6:function(e,t,o){"use strict";o("8ktH")}}]);
>>>>>>> 0b8ac9b8c1b9cb6a306437ae4d88ed14dcd03bd5
=======
}]);
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
=======
(window.webpackJsonp=window.webpackJsonp||[]).push([[6],{"4uYx":function(e,t,o){(e.exports=o("I1BE")(!1)).push([e.i,".input-x-small[data-v-4acbbb22]{width:10rem!important}.input-x-small[data-v-4acbbb22],.span-x-small[data-v-4acbbb22]{height:1.5rem!important;font-size:.8rem!important}.span-x-small[data-v-4acbbb22]{width:7rem!important}.width-input-x-small[data-v-4acbbb22]{width:10rem!important;font-size:.8rem!important}.height-input-x-small[data-v-4acbbb22]{height:1.5rem!important;font-size:.8rem!important}#btn-x-small[data-v-4acbbb22]{width:1.5rem;height:1.5rem}",""])},"8ktH":function(e,t,o){var a=o("4uYx");"string"==typeof a&&(a=[[e.i,a,""]]);var i={hmr:!0,transform:void 0,insertInto:void 0};o("aET+")(a,i);a.locals&&(e.exports=a.locals)},"8yWk":function(e,t,o){"use strict";o.r(t);var a={props:{dialog:{type:Boolean,default:!1},actions:{type:String,required:!1,default:"CREATE"}},components:{},data:function(){return{loading:!1,dialogoBusquedaPac:!1,editedItem:{id_empleado:null,contenedores:[],id_contenedor_red:1,cantidad:null,produccion:{id:null,id_contenedor:1067,lote:null,fecha:null,hora:null,responsable_planta:null,quimico_responsable:null,cantidad_llenado:null,estado:null},fecha_apertura:"",hora_apertura:"",receta:null},rules:{counter:function(e){return 1<=e<=15||"Min 1 - Max 15"}},entriesContenedores:[],entriesPlantas:[],entriesPersonal:[],items_detail:[],errors:[]}},computed:{formTitle:function(){return"CREATE"===this.actions?"Formulario Contabilizar Producción":"Formulario Actualizar Consumo"},dateLabel:function(){return"UPDATE"===this.actions?"Fecha actualización":"Fecha apertura"},timeLabel:function(){return"UPDATE"===this.actions?"Hora actualización":"Hora apertura"},dialogState:{get:function(){return this.dialog&&this.initState(),this.dialog},set:function(e){!1===e&&(this.editedItem={id_empleado:null,contenedores:[],id_contenedor_red:1,cantidad:null,produccion:{id:null,id_contenedor:1067,lote:null,fecha:null,hora:null,responsable_planta:null,quimico_responsable:null,cantidad_llenado:null,estado:null},fecha_apertura:"",hora_apertura:"",receta:null},this.errors=[]),this.$emit("update:actions","SUCCESS"),this.$emit("update:dialog",e)}}},watch:{},created:function(){this.editedItem.id_empleado=this.$store.getters.GET_USER_ID},mounted:function(){this.getPrescriptores(),this.getPersonal(),this.getFlujoConsumo(),this.getPlantas(),this.getContenedores()},methods:{initState:function(){var e=Moment(new Date).format("YYYY-MM-DD HH:mm");this.editedItem.fecha_apertura=e.substr(0,10),this.editedItem.hora_apertura=e.substr(11,17)},getPersonal:function(){var e=this;axios.post("/api/oxigeno/personal-select").then((function(t){var o=t.data;e.entriesPersonal=o.resultados})).catch((function(e){Toast.fire({icon:"error",title:e.response.data.message})}))},getPrescriptores:function(){var e=this;axios.post("/api/oxigeno/prescriptores-select").then((function(t){var o=t.data;e.entriesPrescriptores=o.resultados})).catch((function(e){Toast.fire({icon:"error",title:e.response.data.message})}))},getFlujoConsumo:function(){var e=this;axios.post("/api/oxigeno/flujo-consumo-select").then((function(t){var o=t.data;e.entriesFlujoConsumo=o.resultados})).catch((function(e){Toast.fire({icon:"error",title:e.response.data.message})}))},getPlantas:function(){var e=this;axios.post("/api/oxigeno/contenedor/select",{consulta:"IP"}).then((function(t){var o=t.data;e.entriesPlantas=o}))},getContenedores:function(){var e=this;axios.post("/api/oxigeno/contenedor/select",{consulta:"IPR"}).then((function(t){var o=t.data;e.entriesContenedores=o}))},closeLote:function(){var e=this;this.loading=!0,this.editedItem.id_empleado=this.$store.getters.GET_USER_ID,axios.post("/api/oxigeno/prescripciones/lote/cerrar",this.editedItem).then((function(t){var o=t.data;"200"==o.status?(Toast.fire({icon:"success",title:o.message}),e.dialogState=!1):Toast.fire({icon:"error",title:o.message})})).finally((function(){e.loading=!1}))}}},i=(o("Agw6"),o("KHd+")),s=Object(i.a)(a,(function(){var e=this,t=e._self._c;return t("v-dialog",{attrs:{"max-width":"45rem"},model:{value:e.dialogState,callback:function(t){e.dialogState=t},expression:"dialogState"}},[t("v-card",[t("v-card-title",[t("span",{staticClass:"headline"},[e._v(e._s(e.formTitle))])]),e._v(" "),t("v-card-text",[t("v-row",[t("v-col",{staticClass:"py-1 px-1",attrs:{cols:"12"}},[t("v-select",{staticClass:"mt-0 pt-0",attrs:{dense:"",solo:"","hide-details":"",disabled:"","error-messages":e.errors.id_contenedor,"item-text":"descripcion","item-value":"id",items:e.entriesPlantas,label:"Seleccione planta productora"},model:{value:e.editedItem.produccion.id_contenedor,callback:function(t){e.$set(e.editedItem.produccion,"id_contenedor",t)},expression:"editedItem.produccion.id_contenedor"}})],1)],1),e._v(" "),t("v-row",[t("v-col",{staticClass:"py-1 px-1",attrs:{cols:"12"}},[t("v-select",{staticClass:"mt-0 pt-0",attrs:{dense:"",solo:"","hide-details":"",disabled:"","item-text":"descripcion","item-value":"id",items:e.entriesContenedores,label:"Seleccione cilindro/red a re-abastecer:"},model:{value:e.editedItem.id_contenedor_red,callback:function(t){e.$set(e.editedItem,"id_contenedor_red",t)},expression:"editedItem.id_contenedor_red"}})],1)],1),e._v(" "),t("v-row",[t("v-col",{staticClass:"py-1 pl-1",attrs:{cols:"6"}},[t("v-autocomplete",{attrs:{solo:"",label:"Responsable de planta",items:e.entriesPersonal,"error-messages":e.errors.responsable_planta,"item-value":"ApellidosNombres","item-text":"ApellidosNombres",clearable:""},model:{value:e.editedItem.produccion.responsable_planta,callback:function(t){e.$set(e.editedItem.produccion,"responsable_planta",t)},expression:"editedItem.produccion.responsable_planta"}})],1),e._v(" "),t("v-col",{staticClass:"py-1 pr-1",attrs:{cols:"6"}},[t("v-autocomplete",{attrs:{solo:"",label:"Químico responsable",items:e.entriesPersonal,"error-messages":e.errors.quimico_responsable,"item-value":"ApellidosNombres","item-text":"ApellidosNombres",clearable:""},model:{value:e.editedItem.produccion.quimico_responsable,callback:function(t){e.$set(e.editedItem.produccion,"quimico_responsable",t)},expression:"editedItem.produccion.quimico_responsable"}})],1)],1),e._v(" "),t("v-row",[t("v-col",{staticClass:"py-2 pr-1",attrs:{cols:"auto"}},[t("v-text-field",{staticClass:"my-0 py-0",attrs:{"error-messages":e.errors.registro_sanitario,label:"Registro sanitario (Opcional)"},model:{value:e.editedItem.produccion.registro_sanitario,callback:function(t){e.$set(e.editedItem.produccion,"registro_sanitario",t)},expression:"editedItem.produccion.registro_sanitario"}})],1)],1)],1),e._v(" "),t("v-card-actions",[t("v-spacer"),e._v(" "),t("v-btn",{attrs:{color:"error"},on:{click:function(t){e.dialogState=!1}}},[e._v("CANCELAR")]),e._v(" "),t("v-btn",{attrs:{color:"primary"},on:{click:function(t){return e.closeLote()}}},[e._v("GUARDAR")])],1)],1)],1)}),[],!1,null,"4acbbb22",null);t.default=s.exports},Agw6:function(e,t,o){"use strict";o("8ktH")}}]);
>>>>>>> 5d152d22012246db08ce744145c08cabc69ace55
