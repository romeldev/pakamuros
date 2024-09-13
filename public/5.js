<<<<<<< HEAD
(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[5],{

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=script&lang=js&":
/*!****************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=script&lang=js& ***!
  \****************************************************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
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
    }
  }
});

/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=template&id=0009de4e&scoped=true&":
/*!**************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=template&id=0009de4e&scoped=true& ***!
  \**************************************************************************************************************************************************************************************************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "render", function() { return render; });
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return staticRenderFns; });
var render = function render() {
  var _vm = this,
    _c = _vm._self._c;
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
    attrs: {
      dense: "",
      solo: "",
      "hide-details": "",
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
    attrs: {
      color: "error"
    },
    on: {
      click: function click($event) {
        return _vm.close();
      }
    }
  }, [_vm._v(" CANCELAR ")])], 1)], 1)], 1)], 1);
};
var staticRenderFns = [];
render._withStripped = true;


/***/ }),

/***/ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=style&index=0&id=0009de4e&scoped=true&lang=css&":
/*!***********************************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/css-loader??ref--6-1!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src??ref--6-2!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=style&index=0&id=0009de4e&scoped=true&lang=css& ***!
  \***********************************************************************************************************************************************************************************************************************************************************************************************************************************/
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {

exports = module.exports = __webpack_require__(/*! ../../../../../../node_modules/css-loader/lib/css-base.js */ "./node_modules/css-loader/lib/css-base.js")(false);
// imports


// module
exports.push([module.i, "\nfieldset[data-v-0009de4e] {\r\n  display: block;\r\n  margin-inline-start: 2px !important;\r\n  margin-inline-end: 2px !important;\r\n  padding-block-start: 0.35em !important;\r\n  padding-inline-start: 0.75em !important;\r\n  padding-inline-end: 0.75em !important;\r\n  padding-block-end: 0.625em !important;\r\n  min-inline-size: -moz-min-content !important;\r\n  min-inline-size: min-content !important;\r\n  border-width: 1px !important;\r\n  border-style: groove !important;\r\n  border-color: threedface !important;\r\n  -o-border-image: initial !important;\r\n     border-image: initial !important;\r\n  width: 100%;\r\n  height: 100%;\n}\nlegend[data-v-0009de4e] {\r\n  font-size: 14px;\r\n  display: block !important;\r\n  padding-inline-start: 2px !important;\r\n  padding-inline-end: 2px !important;\r\n  border-width: initial !important;\r\n  border-style: none !important;\r\n  border-color: initial !important;\r\n  -o-border-image: initial !important;\r\n     border-image: initial !important;\n}\ntr > td[data-v-0009de4e] {\r\n  font-size: 0.7rem !important;\n}\ntr > th[data-v-0009de4e] {\r\n  font-size: 0.7rem !important;\n}\ndiv.scroll[data-v-0009de4e] {\r\n  margin: 4px, 4px;\r\n  padding: 4px;\r\n  height: 20vh;\r\n  overflow-x: hidden;\r\n  overflow-y: auto;\r\n  text-align: justify;\n}\n.input-x-small[data-v-0009de4e] {\r\n  height: 1.5rem !important;\r\n  font-size: 0.8rem !important;\n}\n.table th[data-v-0009de4e],\r\n.table td[data-v-0009de4e] {\r\n  padding: 0rem;\n}\n#inputGroupSelectPac[data-v-0009de4e] {\r\n  padding: 0;\n}\n#dateOfPadding[data-v-0009de4e] {\r\n  padding: 0px 1px 0px 1px;\n}\n#timeOfPadding[data-v-0009de4e] {\r\n  padding: 0px 1px 0px 1px;\n}\n#btn-x-small[data-v-0009de4e] {\r\n  width: 1.5rem;\r\n  height: 1.5rem;\n}\n#autocomplete[data-v-0009de4e] {\r\n  height: 1.5rem;\n}\r\n", ""]);

// exports


/***/ }),

/***/ "./node_modules/style-loader/index.js!./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=style&index=0&id=0009de4e&scoped=true&lang=css&":
/*!***************************************************************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/style-loader!./node_modules/css-loader??ref--6-1!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src??ref--6-2!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=style&index=0&id=0009de4e&scoped=true&lang=css& ***!
  \***************************************************************************************************************************************************************************************************************************************************************************************************************************************************************/
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {


var content = __webpack_require__(/*! !../../../../../../node_modules/css-loader??ref--6-1!../../../../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../../../../node_modules/postcss-loader/src??ref--6-2!../../../../../../node_modules/vue-loader/lib??vue-loader-options!./FormOrden.vue?vue&type=style&index=0&id=0009de4e&scoped=true&lang=css& */ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=style&index=0&id=0009de4e&scoped=true&lang=css&");

if(typeof content === 'string') content = [[module.i, content, '']];

var transform;
var insertInto;



var options = {"hmr":true}

options.transform = transform
options.insertInto = undefined;

var update = __webpack_require__(/*! ../../../../../../node_modules/style-loader/lib/addStyles.js */ "./node_modules/style-loader/lib/addStyles.js")(content, options);

if(content.locals) module.exports = content.locals;

if(false) {}

/***/ }),

/***/ "./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue":
/*!*******************************************************************************!*\
  !*** ./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue ***!
  \*******************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _FormOrden_vue_vue_type_template_id_0009de4e_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./FormOrden.vue?vue&type=template&id=0009de4e&scoped=true& */ "./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=template&id=0009de4e&scoped=true&");
/* harmony import */ var _FormOrden_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./FormOrden.vue?vue&type=script&lang=js& */ "./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _FormOrden_vue_vue_type_style_index_0_id_0009de4e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ./FormOrden.vue?vue&type=style&index=0&id=0009de4e&scoped=true&lang=css& */ "./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=style&index=0&id=0009de4e&scoped=true&lang=css&");
/* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! ../../../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");






/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_3__["default"])(
  _FormOrden_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _FormOrden_vue_vue_type_template_id_0009de4e_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"],
  _FormOrden_vue_vue_type_template_id_0009de4e_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  "0009de4e",
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=script&lang=js&":
/*!********************************************************************************************************!*\
  !*** ./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=script&lang=js& ***!
  \********************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_FormOrden_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../../node_modules/babel-loader/lib??ref--4-0!../../../../../../node_modules/vue-loader/lib??vue-loader-options!./FormOrden.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_FormOrden_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=style&index=0&id=0009de4e&scoped=true&lang=css&":
/*!****************************************************************************************************************************************!*\
  !*** ./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=style&index=0&id=0009de4e&scoped=true&lang=css& ***!
  \****************************************************************************************************************************************/
/*! no static exports found */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_FormOrden_vue_vue_type_style_index_0_id_0009de4e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../../node_modules/style-loader!../../../../../../node_modules/css-loader??ref--6-1!../../../../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../../../../node_modules/postcss-loader/src??ref--6-2!../../../../../../node_modules/vue-loader/lib??vue-loader-options!./FormOrden.vue?vue&type=style&index=0&id=0009de4e&scoped=true&lang=css& */ "./node_modules/style-loader/index.js!./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=style&index=0&id=0009de4e&scoped=true&lang=css&");
/* harmony import */ var _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_FormOrden_vue_vue_type_style_index_0_id_0009de4e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_FormOrden_vue_vue_type_style_index_0_id_0009de4e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__);
/* harmony reexport (unknown) */ for(var __WEBPACK_IMPORT_KEY__ in _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_FormOrden_vue_vue_type_style_index_0_id_0009de4e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__) if(["default"].indexOf(__WEBPACK_IMPORT_KEY__) < 0) (function(key) { __webpack_require__.d(__webpack_exports__, key, function() { return _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_FormOrden_vue_vue_type_style_index_0_id_0009de4e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__[key]; }) }(__WEBPACK_IMPORT_KEY__));


/***/ }),

/***/ "./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=template&id=0009de4e&scoped=true&":
/*!**************************************************************************************************************************!*\
  !*** ./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=template&id=0009de4e&scoped=true& ***!
  \**************************************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_FormOrden_vue_vue_type_template_id_0009de4e_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../../node_modules/babel-loader/lib??ref--4-0!../../../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../../../../node_modules/vue-loader/lib??vue-loader-options!./FormOrden.vue?vue&type=template&id=0009de4e&scoped=true& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=template&id=0009de4e&scoped=true&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_FormOrden_vue_vue_type_template_id_0009de4e_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_FormOrden_vue_vue_type_template_id_0009de4e_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ })

}]);
=======
/*! For license information please see 5.js.LICENSE.txt */
(window.webpackJsonp=window.webpackJsonp||[]).push([[5],{"0mG6":function(t,e,n){(t.exports=n("I1BE")(!1)).push([t.i,".custom-input[data-v-49467723] .v-input__append-outer{margin-top:2px!important}.messages-container[data-v-49467723]{max-height:200px;overflow-y:auto}",""])},JcUF:function(t,e,n){var r=n("0mG6");"string"==typeof r&&(r=[[t.i,r,""]]);var o={hmr:!0,transform:void 0,insertInto:void 0};n("aET+")(r,o);r.locals&&(t.exports=r.locals)},mnRW:function(t,e,n){"use strict";n.r(e);function r(t){return(r="function"==typeof Symbol&&"symbol"==typeof Symbol.iterator?function(t){return typeof t}:function(t){return t&&"function"==typeof Symbol&&t.constructor===Symbol&&t!==Symbol.prototype?"symbol":typeof t})(t)}function o(){o=function(){return e};var t,e={},n=Object.prototype,i=n.hasOwnProperty,a=Object.defineProperty||function(t,e,n){t[e]=n.value},s="function"==typeof Symbol?Symbol:{},c=s.iterator||"@@iterator",u=s.asyncIterator||"@@asyncIterator",l=s.toStringTag||"@@toStringTag";function h(t,e,n){return Object.defineProperty(t,e,{value:n,enumerable:!0,configurable:!0,writable:!0}),t[e]}try{h({},"")}catch(t){h=function(t,e,n){return t[e]=n}}function f(t,e,n,r){var o=e&&e.prototype instanceof g?e:g,i=Object.create(o.prototype),s=new P(r||[]);return a(i,"_invoke",{value:C(t,n,s)}),i}function p(t,e,n){try{return{type:"normal",arg:t.call(e,n)}}catch(t){return{type:"throw",arg:t}}}e.wrap=f;var v="suspendedStart",d="executing",y="completed",m={};function g(){}function w(){}function x(){}var b={};h(b,c,(function(){return this}));var _=Object.getPrototypeOf,L=_&&_(_(G([])));L&&L!==n&&i.call(L,c)&&(b=L);var E=x.prototype=g.prototype=Object.create(b);function k(t){["next","throw","return"].forEach((function(e){h(t,e,(function(t){return this._invoke(e,t)}))}))}function S(t,e){function n(o,a,s,c){var u=p(t[o],t,a);if("throw"!==u.type){var l=u.arg,h=l.value;return h&&"object"==r(h)&&i.call(h,"__await")?e.resolve(h.__await).then((function(t){n("next",t,s,c)}),(function(t){n("throw",t,s,c)})):e.resolve(h).then((function(t){l.value=t,s(l)}),(function(t){return n("throw",t,s,c)}))}c(u.arg)}var o;a(this,"_invoke",{value:function(t,r){function i(){return new e((function(e,o){n(t,r,e,o)}))}return o=o?o.then(i,i):i()}})}function C(e,n,r){var o=v;return function(i,a){if(o===d)throw new Error("Generator is already running");if(o===y){if("throw"===i)throw a;return{value:t,done:!0}}for(r.method=i,r.arg=a;;){var s=r.delegate;if(s){var c=T(s,r);if(c){if(c===m)continue;return c}}if("next"===r.method)r.sent=r._sent=r.arg;else if("throw"===r.method){if(o===v)throw o=y,r.arg;r.dispatchException(r.arg)}else"return"===r.method&&r.abrupt("return",r.arg);o=d;var u=p(e,n,r);if("normal"===u.type){if(o=r.done?y:"suspendedYield",u.arg===m)continue;return{value:u.arg,done:r.done}}"throw"===u.type&&(o=y,r.method="throw",r.arg=u.arg)}}}function T(e,n){var r=n.method,o=e.iterator[r];if(o===t)return n.delegate=null,"throw"===r&&e.iterator.return&&(n.method="return",n.arg=t,T(e,n),"throw"===n.method)||"return"!==r&&(n.method="throw",n.arg=new TypeError("The iterator does not provide a '"+r+"' method")),m;var i=p(o,e.iterator,n.arg);if("throw"===i.type)return n.method="throw",n.arg=i.arg,n.delegate=null,m;var a=i.arg;return a?a.done?(n[e.resultName]=a.value,n.next=e.nextLoc,"return"!==n.method&&(n.method="next",n.arg=t),n.delegate=null,m):a:(n.method="throw",n.arg=new TypeError("iterator result is not an object"),n.delegate=null,m)}function O(t){var e={tryLoc:t[0]};1 in t&&(e.catchLoc=t[1]),2 in t&&(e.finallyLoc=t[2],e.afterLoc=t[3]),this.tryEntries.push(e)}function j(t){var e=t.completion||{};e.type="normal",delete e.arg,t.completion=e}function P(t){this.tryEntries=[{tryLoc:"root"}],t.forEach(O,this),this.reset(!0)}function G(e){if(e||""===e){var n=e[c];if(n)return n.call(e);if("function"==typeof e.next)return e;if(!isNaN(e.length)){var o=-1,a=function n(){for(;++o<e.length;)if(i.call(e,o))return n.value=e[o],n.done=!1,n;return n.value=t,n.done=!0,n};return a.next=a}}throw new TypeError(r(e)+" is not iterable")}return w.prototype=x,a(E,"constructor",{value:x,configurable:!0}),a(x,"constructor",{value:w,configurable:!0}),w.displayName=h(x,l,"GeneratorFunction"),e.isGeneratorFunction=function(t){var e="function"==typeof t&&t.constructor;return!!e&&(e===w||"GeneratorFunction"===(e.displayName||e.name))},e.mark=function(t){return Object.setPrototypeOf?Object.setPrototypeOf(t,x):(t.__proto__=x,h(t,l,"GeneratorFunction")),t.prototype=Object.create(E),t},e.awrap=function(t){return{__await:t}},k(S.prototype),h(S.prototype,u,(function(){return this})),e.AsyncIterator=S,e.async=function(t,n,r,o,i){void 0===i&&(i=Promise);var a=new S(f(t,n,r,o),i);return e.isGeneratorFunction(n)?a:a.next().then((function(t){return t.done?t.value:a.next()}))},k(E),h(E,l,"Generator"),h(E,c,(function(){return this})),h(E,"toString",(function(){return"[object Generator]"})),e.keys=function(t){var e=Object(t),n=[];for(var r in e)n.push(r);return n.reverse(),function t(){for(;n.length;){var r=n.pop();if(r in e)return t.value=r,t.done=!1,t}return t.done=!0,t}},e.values=G,P.prototype={constructor:P,reset:function(e){if(this.prev=0,this.next=0,this.sent=this._sent=t,this.done=!1,this.delegate=null,this.method="next",this.arg=t,this.tryEntries.forEach(j),!e)for(var n in this)"t"===n.charAt(0)&&i.call(this,n)&&!isNaN(+n.slice(1))&&(this[n]=t)},stop:function(){this.done=!0;var t=this.tryEntries[0].completion;if("throw"===t.type)throw t.arg;return this.rval},dispatchException:function(e){if(this.done)throw e;var n=this;function r(r,o){return s.type="throw",s.arg=e,n.next=r,o&&(n.method="next",n.arg=t),!!o}for(var o=this.tryEntries.length-1;o>=0;--o){var a=this.tryEntries[o],s=a.completion;if("root"===a.tryLoc)return r("end");if(a.tryLoc<=this.prev){var c=i.call(a,"catchLoc"),u=i.call(a,"finallyLoc");if(c&&u){if(this.prev<a.catchLoc)return r(a.catchLoc,!0);if(this.prev<a.finallyLoc)return r(a.finallyLoc)}else if(c){if(this.prev<a.catchLoc)return r(a.catchLoc,!0)}else{if(!u)throw new Error("try statement without catch or finally");if(this.prev<a.finallyLoc)return r(a.finallyLoc)}}}},abrupt:function(t,e){for(var n=this.tryEntries.length-1;n>=0;--n){var r=this.tryEntries[n];if(r.tryLoc<=this.prev&&i.call(r,"finallyLoc")&&this.prev<r.finallyLoc){var o=r;break}}o&&("break"===t||"continue"===t)&&o.tryLoc<=e&&e<=o.finallyLoc&&(o=null);var a=o?o.completion:{};return a.type=t,a.arg=e,o?(this.method="next",this.next=o.finallyLoc,m):this.complete(a)},complete:function(t,e){if("throw"===t.type)throw t.arg;return"break"===t.type||"continue"===t.type?this.next=t.arg:"return"===t.type?(this.rval=this.arg=t.arg,this.method="return",this.next="end"):"normal"===t.type&&e&&(this.next=e),m},finish:function(t){for(var e=this.tryEntries.length-1;e>=0;--e){var n=this.tryEntries[e];if(n.finallyLoc===t)return this.complete(n.completion,n.afterLoc),j(n),m}},catch:function(t){for(var e=this.tryEntries.length-1;e>=0;--e){var n=this.tryEntries[e];if(n.tryLoc===t){var r=n.completion;if("throw"===r.type){var o=r.arg;j(n)}return o}}throw new Error("illegal catch attempt")},delegateYield:function(e,n,r){return this.delegate={iterator:G(e),resultName:n,nextLoc:r},"next"===this.method&&(this.arg=t),m}},e}function i(t,e,n,r,o,i,a){try{var s=t[i](a),c=s.value}catch(t){return void n(t)}s.done?e(c):Promise.resolve(c).then(r,o)}var a={data:function(){return{title:"Chat on Real Time",sending:!1,messages:[],message:null,authChannel:null}},mounted:function(){this.startSocket(),this.scrollToBottom()},updated:function(){this.scrollToBottom()},beforeDestroy:function(){this.stopListeningToChat()},computed:{userId:function(){return this.$user().IdEmpleado}},methods:{handleKeyPress:function(t){"Enter"===t.key&&(t.shiftKey?(this.message+="\n",t.preventDefault()):(this.onSend(),t.preventDefault()))},scrollToBottom:function(){var t=this;this.$nextTick((function(){var e=t.$refs.messagesContainer;e.scrollTop=e.scrollHeight}))},startSocket:function(){var t=this;this.authChannel=Echo.private("auth").listen(".chat-new-message",(function(e){var n=e.payload;t.messages.push(n)}))},stopListeningToChat:function(){this.authChannel&&this.authChannel.stopListening(".chat-new-message"),this.finishSocket()},finishSocket:function(){Echo.leave("private-channel")},hasMessage:function(){return this.message&&this.message.length>0},onSend:function(){var t,e=this;return(t=o().mark((function t(){return o().wrap((function(t){for(;;)switch(t.prev=t.next){case 0:if(e.hasMessage()){t.next=2;break}return t.abrupt("return");case 2:return t.prev=2,e.sending=!0,t.next=6,axios.post("/common/ws/chat",{message:e.message});case 6:t.sent.data,e.message=null,e.$nextTick((function(){e.$refs.inputMessage.focus()})),t.next=15;break;case 12:t.prev=12,t.t0=t.catch(2),e.$toast("error",t.t0.message);case 15:return t.prev=15,e.sending=!1,t.finish(15);case 18:case"end":return t.stop()}}),t,null,[[2,12,15,18]])})),function(){var e=this,n=arguments;return new Promise((function(r,o){var a=t.apply(e,n);function s(t){i(a,r,o,s,c,"next",t)}function c(t){i(a,r,o,s,c,"throw",t)}s(void 0)}))})()}}},s=(n("uYZp"),n("KHd+")),c={components:{ChatExample:Object(s.a)(a,(function(){var t=this,e=t._self._c;return e("v-card",{attrs:{outlined:""}},[e("v-card-title",{staticClass:"text-center"},[e("v-icon",{attrs:{left:""}},[t._v("mdi-chat")]),t._v("\n        "+t._s(t.title)+"\n    ")],1),t._v(" "),e("v-divider",{staticClass:"my-0"}),t._v(" "),e("v-card-text",{ref:"messagesContainer",staticClass:"messages-container"},[e("v-row",{attrs:{"no-gutters":""}},t._l(t.messages,(function(n,r){return e("v-col",{key:r,attrs:{cols:"12"}},[e("b",{class:n.user_id==t.userId?"green--text":"blue--text"},[t._v(t._s(n.user_name)+":")]),t._v(" "),e("span",{staticStyle:{"white-space":"pre-line"},domProps:{innerHTML:t._s(n.message)}})])})),1)],1),t._v(" "),e("v-divider",{staticClass:"my-0"}),t._v(" "),e("v-card-actions",[e("v-textarea",{ref:"inputMessage",staticClass:"custom-input",attrs:{dense:"",outlined:"",rows:"1","auto-grow":"","hide-details":"auto",disabled:t.sending},on:{keydown:t.handleKeyPress},scopedSlots:t._u([{key:"append-outer",fn:function(){return[e("v-btn",{attrs:{icon:"",loading:t.sending,disabled:!t.hasMessage()},on:{click:t.onSend}},[e("v-icon",[t._v("mdi-send")])],1)]},proxy:!0}]),model:{value:t.message,callback:function(e){t.message=e},expression:"message"}})],1)],1)}),[],!1,null,"49467723",null).exports}},u=Object(s.a)(c,(function(){var t=this._self._c;return t("div",{staticClass:"ma-3"},[t("ChatExample")],1)}),[],!1,null,null,null);e.default=u.exports},uYZp:function(t,e,n){"use strict";n("JcUF")}}]);
>>>>>>> e1abcd1db954a3c05d797102808f5d8b656a4fa3
