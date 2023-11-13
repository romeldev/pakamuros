<<<<<<< HEAD
(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[4],{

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
/*! For license information please see 4.js.LICENSE.txt */
(window.webpackJsonp=window.webpackJsonp||[]).push([[4],{YVzx:function(t,e,r){"use strict";r("dWW6")},dWW6:function(t,e,r){var o=r("w9KK");"string"==typeof o&&(o=[[t.i,o,""]]);var n={hmr:!0,transform:void 0,insertInto:void 0};r("aET+")(o,n);o.locals&&(t.exports=o.locals)},h652:function(t,e,r){"use strict";r.r(e);function o(t){return(o="function"==typeof Symbol&&"symbol"==typeof Symbol.iterator?function(t){return typeof t}:function(t){return t&&"function"==typeof Symbol&&t.constructor===Symbol&&t!==Symbol.prototype?"symbol":typeof t})(t)}function n(){n=function(){return t};var t={},e=Object.prototype,r=e.hasOwnProperty,a=Object.defineProperty||function(t,e,r){t[e]=r.value},i="function"==typeof Symbol?Symbol:{},s=i.iterator||"@@iterator",c=i.asyncIterator||"@@asyncIterator",l=i.toStringTag||"@@toStringTag";function u(t,e,r){return Object.defineProperty(t,e,{value:r,enumerable:!0,configurable:!0,writable:!0}),t[e]}try{u({},"")}catch(t){u=function(t,e,r){return t[e]=r}}function f(t,e,r,o){var n=e&&e.prototype instanceof m?e:m,i=Object.create(n.prototype),s=new S(o||[]);return a(i,"_invoke",{value:E(t,r,s)}),i}function d(t,e,r){try{return{type:"normal",arg:t.call(e,r)}}catch(t){return{type:"throw",arg:t}}}t.wrap=f;var p={};function m(){}function h(){}function v(){}var y={};u(y,s,(function(){return this}));var g=Object.getPrototypeOf,b=g&&g(g(P([])));b&&b!==e&&r.call(b,s)&&(y=b);var x=v.prototype=m.prototype=Object.create(y);function w(t){["next","throw","return"].forEach((function(e){u(t,e,(function(t){return this._invoke(e,t)}))}))}function _(t,e){var n;a(this,"_invoke",{value:function(a,i){function s(){return new e((function(n,s){!function n(a,i,s,c){var l=d(t[a],t,i);if("throw"!==l.type){var u=l.arg,f=u.value;return f&&"object"==o(f)&&r.call(f,"__await")?e.resolve(f.__await).then((function(t){n("next",t,s,c)}),(function(t){n("throw",t,s,c)})):e.resolve(f).then((function(t){u.value=t,s(u)}),(function(t){return n("throw",t,s,c)}))}c(l.arg)}(a,i,n,s)}))}return n=n?n.then(s,s):s()}})}function E(t,e,r){var o="suspendedStart";return function(n,a){if("executing"===o)throw new Error("Generator is already running");if("completed"===o){if("throw"===n)throw a;return I()}for(r.method=n,r.arg=a;;){var i=r.delegate;if(i){var s=k(i,r);if(s){if(s===p)continue;return s}}if("next"===r.method)r.sent=r._sent=r.arg;else if("throw"===r.method){if("suspendedStart"===o)throw o="completed",r.arg;r.dispatchException(r.arg)}else"return"===r.method&&r.abrupt("return",r.arg);o="executing";var c=d(t,e,r);if("normal"===c.type){if(o=r.done?"completed":"suspendedYield",c.arg===p)continue;return{value:c.arg,done:r.done}}"throw"===c.type&&(o="completed",r.method="throw",r.arg=c.arg)}}}function k(t,e){var r=e.method,o=t.iterator[r];if(void 0===o)return e.delegate=null,"throw"===r&&t.iterator.return&&(e.method="return",e.arg=void 0,k(t,e),"throw"===e.method)||"return"!==r&&(e.method="throw",e.arg=new TypeError("The iterator does not provide a '"+r+"' method")),p;var n=d(o,t.iterator,e.arg);if("throw"===n.type)return e.method="throw",e.arg=n.arg,e.delegate=null,p;var a=n.arg;return a?a.done?(e[t.resultName]=a.value,e.next=t.nextLoc,"return"!==e.method&&(e.method="next",e.arg=void 0),e.delegate=null,p):a:(e.method="throw",e.arg=new TypeError("iterator result is not an object"),e.delegate=null,p)}function L(t){var e={tryLoc:t[0]};1 in t&&(e.catchLoc=t[1]),2 in t&&(e.finallyLoc=t[2],e.afterLoc=t[3]),this.tryEntries.push(e)}function O(t){var e=t.completion||{};e.type="normal",delete e.arg,t.completion=e}function S(t){this.tryEntries=[{tryLoc:"root"}],t.forEach(L,this),this.reset(!0)}function P(t){if(t){var e=t[s];if(e)return e.call(t);if("function"==typeof t.next)return t;if(!isNaN(t.length)){var o=-1,n=function e(){for(;++o<t.length;)if(r.call(t,o))return e.value=t[o],e.done=!1,e;return e.value=void 0,e.done=!0,e};return n.next=n}}return{next:I}}function I(){return{value:void 0,done:!0}}return h.prototype=v,a(x,"constructor",{value:v,configurable:!0}),a(v,"constructor",{value:h,configurable:!0}),h.displayName=u(v,l,"GeneratorFunction"),t.isGeneratorFunction=function(t){var e="function"==typeof t&&t.constructor;return!!e&&(e===h||"GeneratorFunction"===(e.displayName||e.name))},t.mark=function(t){return Object.setPrototypeOf?Object.setPrototypeOf(t,v):(t.__proto__=v,u(t,l,"GeneratorFunction")),t.prototype=Object.create(x),t},t.awrap=function(t){return{__await:t}},w(_.prototype),u(_.prototype,c,(function(){return this})),t.AsyncIterator=_,t.async=function(e,r,o,n,a){void 0===a&&(a=Promise);var i=new _(f(e,r,o,n),a);return t.isGeneratorFunction(r)?i:i.next().then((function(t){return t.done?t.value:i.next()}))},w(x),u(x,l,"Generator"),u(x,s,(function(){return this})),u(x,"toString",(function(){return"[object Generator]"})),t.keys=function(t){var e=Object(t),r=[];for(var o in e)r.push(o);return r.reverse(),function t(){for(;r.length;){var o=r.pop();if(o in e)return t.value=o,t.done=!1,t}return t.done=!0,t}},t.values=P,S.prototype={constructor:S,reset:function(t){if(this.prev=0,this.next=0,this.sent=this._sent=void 0,this.done=!1,this.delegate=null,this.method="next",this.arg=void 0,this.tryEntries.forEach(O),!t)for(var e in this)"t"===e.charAt(0)&&r.call(this,e)&&!isNaN(+e.slice(1))&&(this[e]=void 0)},stop:function(){this.done=!0;var t=this.tryEntries[0].completion;if("throw"===t.type)throw t.arg;return this.rval},dispatchException:function(t){if(this.done)throw t;var e=this;function o(r,o){return i.type="throw",i.arg=t,e.next=r,o&&(e.method="next",e.arg=void 0),!!o}for(var n=this.tryEntries.length-1;n>=0;--n){var a=this.tryEntries[n],i=a.completion;if("root"===a.tryLoc)return o("end");if(a.tryLoc<=this.prev){var s=r.call(a,"catchLoc"),c=r.call(a,"finallyLoc");if(s&&c){if(this.prev<a.catchLoc)return o(a.catchLoc,!0);if(this.prev<a.finallyLoc)return o(a.finallyLoc)}else if(s){if(this.prev<a.catchLoc)return o(a.catchLoc,!0)}else{if(!c)throw new Error("try statement without catch or finally");if(this.prev<a.finallyLoc)return o(a.finallyLoc)}}}},abrupt:function(t,e){for(var o=this.tryEntries.length-1;o>=0;--o){var n=this.tryEntries[o];if(n.tryLoc<=this.prev&&r.call(n,"finallyLoc")&&this.prev<n.finallyLoc){var a=n;break}}a&&("break"===t||"continue"===t)&&a.tryLoc<=e&&e<=a.finallyLoc&&(a=null);var i=a?a.completion:{};return i.type=t,i.arg=e,a?(this.method="next",this.next=a.finallyLoc,p):this.complete(i)},complete:function(t,e){if("throw"===t.type)throw t.arg;return"break"===t.type||"continue"===t.type?this.next=t.arg:"return"===t.type?(this.rval=this.arg=t.arg,this.method="return",this.next="end"):"normal"===t.type&&e&&(this.next=e),p},finish:function(t){for(var e=this.tryEntries.length-1;e>=0;--e){var r=this.tryEntries[e];if(r.finallyLoc===t)return this.complete(r.completion,r.afterLoc),O(r),p}},catch:function(t){for(var e=this.tryEntries.length-1;e>=0;--e){var r=this.tryEntries[e];if(r.tryLoc===t){var o=r.completion;if("throw"===o.type){var n=o.arg;O(r)}return n}}throw new Error("illegal catch attempt")},delegateYield:function(t,e,r){return this.delegate={iterator:P(t),resultName:e,nextLoc:r},"next"===this.method&&(this.arg=void 0),p}},t}function a(t,e,r,o,n,a,i){try{var s=t[a](i),c=s.value}catch(t){return void r(t)}s.done?e(c):Promise.resolve(c).then(o,n)}var i={props:{dialogWidth:{type:String,default:"40rem"}},data:function(){return{dialog:!1,dateMax:Moment().format("YYYY-MM-DD"),meta:[],rules:{required:function(t){return!!t||"Requerido."}},form:new Form({id:null,lugar:null,valorPermanencia:null,permanencia_id:null,permanencia:null,fechaViaje:null,id_postulante:null,edit:!0})}},computed:{permanencia:{get:function(){return this.form.permanencia_id},set:function(t){if(t){var e=this.meta.permanencias.find((function(e){return e.value==t}));this.form.permanencia_id=e.value,this.form.permanencia=e.text}}}},created:function(){this.getMeta()},methods:{close:function(){this.dialog=!1},getMeta:function(){var t,e=this;return(t=n().mark((function t(){var r,o,a;return n().wrap((function(t){for(;;)switch(t.prev=t.next){case 0:return t.prev=0,r={service:"getPermanencias"},t.next=4,e.form.get("/bancosangre/common",{params:r});case 4:o=t.sent,a=o.data,e.meta=a,t.next=12;break;case 9:t.prev=9,t.t0=t.catch(0),Toastr.error(params.service);case 12:case"end":return t.stop()}}),t,null,[[0,9]])})),function(){var e=this,r=arguments;return new Promise((function(o,n){var i=t.apply(e,r);function s(t){a(i,o,n,s,c,"next",t)}function c(t){a(i,o,n,s,c,"throw",t)}s(void 0)}))})()},add:function(){this.validateForm()&&(this.$emit("add",this.form.data()),this.form.clear(),this.form.reset(),this.$refs.form.reset(),Toast.fire({icon:"success",title:"VIAJE CARGADO SATISFACTORIAMENTE"}))},validateForm:function(){return!!this.form.lugar&&(!!this.form.valorPermanencia&&(!!this.form.permanencia_id&&!!this.form.fechaViaje))}}},s=r("KHd+"),c=Object(s.a)(i,(function(){var t=this,e=t._self._c;return e("div",{staticClass:"text-center"},[e("v-dialog",{attrs:{persistent:"","max-width":t.dialogWidth},scopedSlots:t._u([{key:"activator",fn:function(r){var o=r.on,n=r.attrs;return[e("v-btn",t._g(t._b({attrs:{block:"",color:"primary"}},"v-btn",n,!1),o),[t._v("REGISTRAR VIAJE")])]}}]),model:{value:t.dialog,callback:function(e){t.dialog=e},expression:"dialog"}},[t._v(" "),e("v-card",[e("v-card-title",[e("h6",[t._v("REGISTRO DE VIAJE")])]),t._v(" "),e("v-card-text",{staticClass:"pb-0"},[e("v-form",{ref:"form"},[e("div",{staticClass:"row"},[e("div",{staticClass:"col-sm-6"},[e("v-text-field",{attrs:{max:t.dateMax,rules:[t.rules.required],hideDetails:"auto",outlined:"",type:"date",dense:"",label:"Fecha Viaje"},model:{value:t.form.fechaViaje,callback:function(e){t.$set(t.form,"fechaViaje",e)},expression:"form.fechaViaje"}})],1),t._v(" "),e("div",{staticClass:"col-sm-6"},[e("v-text-field",{attrs:{rules:[t.rules.required],hideDetails:"auto",outlined:"",dense:"",label:"Lugar"},model:{value:t.form.lugar,callback:function(e){t.$set(t.form,"lugar",e)},expression:"form.lugar"}})],1),t._v(" "),e("div",{staticClass:"col-sm-6"},[e("v-select",{attrs:{items:t.meta.permanencias,rules:[t.rules.required],hideDetails:"auto",outlined:"",dense:"",label:"Duracion"},model:{value:t.permanencia,callback:function(e){t.permanencia=e},expression:"permanencia"}})],1),t._v(" "),e("div",{staticClass:"col-sm-6"},[e("v-text-field",{attrs:{rules:[t.rules.required],hideDetails:"auto",outlined:"",dense:"",label:"Permanencia"},model:{value:t.form.valorPermanencia,callback:function(e){t.$set(t.form,"valorPermanencia",e)},expression:"form.valorPermanencia"}})],1)])])],1),t._v(" "),e("v-card-actions",[e("v-spacer"),t._v(" "),e("v-btn",{attrs:{color:"danger",text:""},on:{click:function(e){return t.close()}}},[t._v(" Cerrar")]),t._v(" "),e("v-btn",{attrs:{color:"primary",text:""},on:{click:function(e){return t.add()}}},[t._v(" Agregar")])],1)],1)],1)],1)}),[],!1,null,null,null).exports,l=r("L2JU");function u(t){return(u="function"==typeof Symbol&&"symbol"==typeof Symbol.iterator?function(t){return typeof t}:function(t){return t&&"function"==typeof Symbol&&t.constructor===Symbol&&t!==Symbol.prototype?"symbol":typeof t})(t)}function f(){f=function(){return t};var t={},e=Object.prototype,r=e.hasOwnProperty,o=Object.defineProperty||function(t,e,r){t[e]=r.value},n="function"==typeof Symbol?Symbol:{},a=n.iterator||"@@iterator",i=n.asyncIterator||"@@asyncIterator",s=n.toStringTag||"@@toStringTag";function c(t,e,r){return Object.defineProperty(t,e,{value:r,enumerable:!0,configurable:!0,writable:!0}),t[e]}try{c({},"")}catch(t){c=function(t,e,r){return t[e]=r}}function l(t,e,r,n){var a=e&&e.prototype instanceof m?e:m,i=Object.create(a.prototype),s=new S(n||[]);return o(i,"_invoke",{value:E(t,r,s)}),i}function d(t,e,r){try{return{type:"normal",arg:t.call(e,r)}}catch(t){return{type:"throw",arg:t}}}t.wrap=l;var p={};function m(){}function h(){}function v(){}var y={};c(y,a,(function(){return this}));var g=Object.getPrototypeOf,b=g&&g(g(P([])));b&&b!==e&&r.call(b,a)&&(y=b);var x=v.prototype=m.prototype=Object.create(y);function w(t){["next","throw","return"].forEach((function(e){c(t,e,(function(t){return this._invoke(e,t)}))}))}function _(t,e){var n;o(this,"_invoke",{value:function(o,a){function i(){return new e((function(n,i){!function o(n,a,i,s){var c=d(t[n],t,a);if("throw"!==c.type){var l=c.arg,f=l.value;return f&&"object"==u(f)&&r.call(f,"__await")?e.resolve(f.__await).then((function(t){o("next",t,i,s)}),(function(t){o("throw",t,i,s)})):e.resolve(f).then((function(t){l.value=t,i(l)}),(function(t){return o("throw",t,i,s)}))}s(c.arg)}(o,a,n,i)}))}return n=n?n.then(i,i):i()}})}function E(t,e,r){var o="suspendedStart";return function(n,a){if("executing"===o)throw new Error("Generator is already running");if("completed"===o){if("throw"===n)throw a;return I()}for(r.method=n,r.arg=a;;){var i=r.delegate;if(i){var s=k(i,r);if(s){if(s===p)continue;return s}}if("next"===r.method)r.sent=r._sent=r.arg;else if("throw"===r.method){if("suspendedStart"===o)throw o="completed",r.arg;r.dispatchException(r.arg)}else"return"===r.method&&r.abrupt("return",r.arg);o="executing";var c=d(t,e,r);if("normal"===c.type){if(o=r.done?"completed":"suspendedYield",c.arg===p)continue;return{value:c.arg,done:r.done}}"throw"===c.type&&(o="completed",r.method="throw",r.arg=c.arg)}}}function k(t,e){var r=e.method,o=t.iterator[r];if(void 0===o)return e.delegate=null,"throw"===r&&t.iterator.return&&(e.method="return",e.arg=void 0,k(t,e),"throw"===e.method)||"return"!==r&&(e.method="throw",e.arg=new TypeError("The iterator does not provide a '"+r+"' method")),p;var n=d(o,t.iterator,e.arg);if("throw"===n.type)return e.method="throw",e.arg=n.arg,e.delegate=null,p;var a=n.arg;return a?a.done?(e[t.resultName]=a.value,e.next=t.nextLoc,"return"!==e.method&&(e.method="next",e.arg=void 0),e.delegate=null,p):a:(e.method="throw",e.arg=new TypeError("iterator result is not an object"),e.delegate=null,p)}function L(t){var e={tryLoc:t[0]};1 in t&&(e.catchLoc=t[1]),2 in t&&(e.finallyLoc=t[2],e.afterLoc=t[3]),this.tryEntries.push(e)}function O(t){var e=t.completion||{};e.type="normal",delete e.arg,t.completion=e}function S(t){this.tryEntries=[{tryLoc:"root"}],t.forEach(L,this),this.reset(!0)}function P(t){if(t){var e=t[a];if(e)return e.call(t);if("function"==typeof t.next)return t;if(!isNaN(t.length)){var o=-1,n=function e(){for(;++o<t.length;)if(r.call(t,o))return e.value=t[o],e.done=!1,e;return e.value=void 0,e.done=!0,e};return n.next=n}}return{next:I}}function I(){return{value:void 0,done:!0}}return h.prototype=v,o(x,"constructor",{value:v,configurable:!0}),o(v,"constructor",{value:h,configurable:!0}),h.displayName=c(v,s,"GeneratorFunction"),t.isGeneratorFunction=function(t){var e="function"==typeof t&&t.constructor;return!!e&&(e===h||"GeneratorFunction"===(e.displayName||e.name))},t.mark=function(t){return Object.setPrototypeOf?Object.setPrototypeOf(t,v):(t.__proto__=v,c(t,s,"GeneratorFunction")),t.prototype=Object.create(x),t},t.awrap=function(t){return{__await:t}},w(_.prototype),c(_.prototype,i,(function(){return this})),t.AsyncIterator=_,t.async=function(e,r,o,n,a){void 0===a&&(a=Promise);var i=new _(l(e,r,o,n),a);return t.isGeneratorFunction(r)?i:i.next().then((function(t){return t.done?t.value:i.next()}))},w(x),c(x,s,"Generator"),c(x,a,(function(){return this})),c(x,"toString",(function(){return"[object Generator]"})),t.keys=function(t){var e=Object(t),r=[];for(var o in e)r.push(o);return r.reverse(),function t(){for(;r.length;){var o=r.pop();if(o in e)return t.value=o,t.done=!1,t}return t.done=!0,t}},t.values=P,S.prototype={constructor:S,reset:function(t){if(this.prev=0,this.next=0,this.sent=this._sent=void 0,this.done=!1,this.delegate=null,this.method="next",this.arg=void 0,this.tryEntries.forEach(O),!t)for(var e in this)"t"===e.charAt(0)&&r.call(this,e)&&!isNaN(+e.slice(1))&&(this[e]=void 0)},stop:function(){this.done=!0;var t=this.tryEntries[0].completion;if("throw"===t.type)throw t.arg;return this.rval},dispatchException:function(t){if(this.done)throw t;var e=this;function o(r,o){return i.type="throw",i.arg=t,e.next=r,o&&(e.method="next",e.arg=void 0),!!o}for(var n=this.tryEntries.length-1;n>=0;--n){var a=this.tryEntries[n],i=a.completion;if("root"===a.tryLoc)return o("end");if(a.tryLoc<=this.prev){var s=r.call(a,"catchLoc"),c=r.call(a,"finallyLoc");if(s&&c){if(this.prev<a.catchLoc)return o(a.catchLoc,!0);if(this.prev<a.finallyLoc)return o(a.finallyLoc)}else if(s){if(this.prev<a.catchLoc)return o(a.catchLoc,!0)}else{if(!c)throw new Error("try statement without catch or finally");if(this.prev<a.finallyLoc)return o(a.finallyLoc)}}}},abrupt:function(t,e){for(var o=this.tryEntries.length-1;o>=0;--o){var n=this.tryEntries[o];if(n.tryLoc<=this.prev&&r.call(n,"finallyLoc")&&this.prev<n.finallyLoc){var a=n;break}}a&&("break"===t||"continue"===t)&&a.tryLoc<=e&&e<=a.finallyLoc&&(a=null);var i=a?a.completion:{};return i.type=t,i.arg=e,a?(this.method="next",this.next=a.finallyLoc,p):this.complete(i)},complete:function(t,e){if("throw"===t.type)throw t.arg;return"break"===t.type||"continue"===t.type?this.next=t.arg:"return"===t.type?(this.rval=this.arg=t.arg,this.method="return",this.next="end"):"normal"===t.type&&e&&(this.next=e),p},finish:function(t){for(var e=this.tryEntries.length-1;e>=0;--e){var r=this.tryEntries[e];if(r.finallyLoc===t)return this.complete(r.completion,r.afterLoc),O(r),p}},catch:function(t){for(var e=this.tryEntries.length-1;e>=0;--e){var r=this.tryEntries[e];if(r.tryLoc===t){var o=r.completion;if("throw"===o.type){var n=o.arg;O(r)}return n}}throw new Error("illegal catch attempt")},delegateYield:function(t,e,r){return this.delegate={iterator:P(t),resultName:e,nextLoc:r},"next"===this.method&&(this.arg=void 0),p}},t}function d(t,e,r,o,n,a,i){try{var s=t[a](i),c=s.value}catch(t){return void r(t)}s.done?e(c):Promise.resolve(c).then(o,n)}function p(t){return function(){var e=this,r=arguments;return new Promise((function(o,n){var a=t.apply(e,r);function i(t){d(a,o,n,i,s,"next",t)}function s(t){d(a,o,n,i,s,"throw",t)}i(void 0)}))}}function m(t,e){var r=Object.keys(t);if(Object.getOwnPropertySymbols){var o=Object.getOwnPropertySymbols(t);e&&(o=o.filter((function(e){return Object.getOwnPropertyDescriptor(t,e).enumerable}))),r.push.apply(r,o)}return r}function h(t){for(var e=1;e<arguments.length;e++){var r=null!=arguments[e]?arguments[e]:{};e%2?m(Object(r),!0).forEach((function(e){v(t,e,r[e])})):Object.getOwnPropertyDescriptors?Object.defineProperties(t,Object.getOwnPropertyDescriptors(r)):m(Object(r)).forEach((function(e){Object.defineProperty(t,e,Object.getOwnPropertyDescriptor(r,e))}))}return t}function v(t,e,r){return(e=function(t){var e=function(t,e){if("object"!==u(t)||null===t)return t;var r=t[Symbol.toPrimitive];if(void 0!==r){var o=r.call(t,e||"default");if("object"!==u(o))return o;throw new TypeError("@@toPrimitive must return a primitive value.")}return("string"===e?String:Number)(t)}(t,"string");return"symbol"===u(e)?e:String(e)}(e))in t?Object.defineProperty(t,e,{value:r,enumerable:!0,configurable:!0,writable:!0}):t[e]=r,t}var y={props:{apiResource:{type:String}},components:{viajesform:c},data:function(){return{tabId:0,metaService:"getMetaCRUDDonacion",meta:[],saving:!1,item:null,action:"create",form:new Form({id:null,postulante_id:null,edad_postulante_anos:null,postulante:{},fechaSolicitud:Moment().format("YYYY-MM-DD"),horaSolicitud:Moment().format("HH:mm"),codigoPostulante:null,estadoexamenfisico_id:null,obser_examenFisico:null,precalificacion_id:null,tipodonante_id:null,calificadonante_id:null,id_pacienteGalenhos:null,pacienteGalenhos:null,viajes:[],otros:null}),postulante:new Form({id:null,Email:null,ApellidoPaterno:null,ApellidoMaterno:null,Nombres:null,FechaNacimiento:null,IdDocIdentidad:1,NroDocumento:null,Telefono:null,IdTipoSexo:null,IdProcedencia:null,IdGradoInstruccion:null,IdEstadoCivil:null,IdTipoOcupacion:null,IdPaisDomicilio:null,IdDepartamentoDomicilio:null,IdProvinciaDomicilio:null,IdDistritoDomicilio:null,IdCentroPobladoDomicilio:null,DireccionDomicilio:null,IdEtnia:null,isUpdated:!1}),tableHeaders:[{value:"lugar",text:"Lugar"},{value:"valorPermanencia",text:"Duracion",width:"2rem"},{value:"permanencia",text:"permanencia"},{value:"fechaViaje",text:"Fecha"},{value:"action",text:"",width:"2rem"}]}},computed:{readonly:function(){return"delete"===this.action||"show"===this.action},req_paciente:function(){var t=this;return!(!this.meta.tipos_donante||!this.form.tipodonante_id)&&this.meta.tipos_donante.find((function(e){return e.value==t.form.tipodonante_id})).req_paciente}},watch:{"postulante.IdPaisDomicilio":function(t){166!=t&&(this.postulante.IdDepartamentoDomicilio=null,this.postulante.IdProvinciaDomicilio=null,this.postulante.IdDistritoDomicilio=null)},"postulante.IdDepartamentoDomicilio":function(t){this.getProvincias(t)},"postulante.IdProvinciaDomicilio":function(t){this.getDistritos(t)},"postulante.IdDistritoDomicilio":function(t){this.getCentrosPoblados(t)}},mounted:function(){this.getMeta()},methods:h(h({},Object(l.b)({fetchBSCommon:"bs/config/FETCH_TO_COMMON"})),{},{cleanForm:function(){this.form.clear(),this.form.reset(),this.postulante.clear(),this.postulante.reset()},openForm:function(t){var e=this;return p(f().mark((function r(){return f().wrap((function(r){for(;;)switch(r.prev=r.next){case 0:if(e.form.clear(),e.form.reset(),e.dialog=!0,e.action=t.action,e.item=t.item,!e.item){r.next=16;break}if(!e.showRequest){r.next=12;break}return r.next=9,e.getItem(e.item.id);case 9:e.item=r.sent,r.next=13;break;case 12:e.item=JSON.parse(JSON.stringify(e.item));case 13:e.cargarDonante(e.item.postulante),e.item.paciente&&e.cargarPaciente(e.item.paciente),e.form.innerAssignForm(e.item);case 16:case"end":return r.stop()}}),r)})))()},getMeta:function(){var t=this;return p(f().mark((function e(){var r,o,n;return f().wrap((function(e){for(;;)switch(e.prev=e.next){case 0:if(t.metaService){e.next=2;break}return e.abrupt("return");case 2:return e.prev=2,r={service:t.metaService},e.next=6,t.form.get("/bancosangre/common",{params:r});case 6:o=e.sent,n=o.data,t.meta=n,e.next=14;break;case 11:e.prev=11,e.t0=e.catch(2),Toastr.error(params.service);case 14:case"end":return e.stop()}}),e,null,[[2,11]])})))()},submit:function(t){var e=this;return p(f().mark((function t(){var r,o,n;return f().wrap((function(t){for(;;)switch(t.prev=t.next){case 0:if(r=!1,t.prev=1,e.saving=!0,"delete"!==e.action||confirm("¿Realmente desea eliminar el registro?")){t.next=5;break}return t.abrupt("return");case 5:return e.form.postulante=e.postulante.data(),t.next=8,e.form.req("/".concat(e.apiResource),e.action);case 8:o=t.sent,n=o.data,"create"===e.action&&(Toastr.success("registro creado!"),e.form.clear()),"edit"===e.action&&Toastr.success("registro actualizado!"),"delete"===e.action&&(Toastr.success("registro eliminado!"),e.form.clear()),e.$emit("submited",n),r=!0,t.next=20;break;case 17:t.prev=17,t.t0=t.catch(1),e.$store.dispatch("SHOW_ERROR",t.t0);case 20:return t.prev=20,e.saving=!1,t.finish(20);case 23:return t.abrupt("return",r);case 24:case"end":return t.stop()}}),t,null,[[1,17,20,23]])})))()},cargarPaciente:function(t){this.form.id_pacienteGalenhos=t.IdPaciente,this.form.pacienteGalenhos=t.ApellidosNombres},cargarDonante:function(t){this.postulante.fillForce(t),this.form.edad_postulante_anos=t.Edad,this.postulante.isUpdated=!1},limpiarPostulante:function(){this.postulante.clear(),this.postulante.reset(),this.form.postulante_id=null,this.form.edad_postulante_anos=null,this.form.viajes=[]},limpiarPaciente:function(){this.form.id_pacienteGalenhos=null,this.form.pacienteGalenhos=null},getPostulante:function(t){var e=this;t&&axios.get("/bancosangre/donacion/postulante/by_postulante_id/".concat(t)).then((function(t){var r=t.data;r.id&&(e.form.viajes=r.viajes)}))},searchPostulante:function(t,e){var r=this;return p(f().mark((function o(){var n,a,i;return f().wrap((function(o){for(;;)switch(o.prev=o.next){case 0:if(t){o.next=2;break}return o.abrupt("return");case 2:return r.limpiarPostulante(),r.postulante.NroDocumento=t,r.postulante.IdDocIdentidad=e,n={service:"postulanteByNroDoc",params:{nroDoc:t,tipoDoc:e}},o.prev=6,o.next=9,r.fetchBSCommon(n);case 9:a=o.sent,i=a.data,r.cargarDonante(i),o.next=16;break;case 14:o.prev=14,o.t0=o.catch(6);case 16:case"end":return o.stop()}}),o,null,[[6,14]])})))()},getProvincias:function(t){var e=this;return p(f().mark((function r(){var o;return f().wrap((function(r){for(;;)switch(r.prev=r.next){case 0:if(t){r.next=2;break}return r.abrupt("return");case 2:o={service:"getProvincias",IdDepartamento:t},axios.get("/common",{params:o}).then((function(t){var r=t.data;e.meta.provincias=r}));case 4:case"end":return r.stop()}}),r)})))()},getDistritos:function(t){var e=this;return p(f().mark((function r(){var o;return f().wrap((function(r){for(;;)switch(r.prev=r.next){case 0:if(t){r.next=2;break}return r.abrupt("return");case 2:o={service:"getDistritos",IdProvincia:t},axios.get("/common",{params:o}).then((function(t){var r=t.data;e.meta.distritos=r}));case 4:case"end":return r.stop()}}),r)})))()},getCentrosPoblados:function(t){var e=this;return p(f().mark((function r(){var o;return f().wrap((function(r){for(;;)switch(r.prev=r.next){case 0:if(t){r.next=2;break}return r.abrupt("return");case 2:o={service:"getCentrosPoblados",IdDistrito:t},axios.get("/common",{params:o}).then((function(t){var r=t.data;e.meta.centrosPoblados=r}));case 4:case"end":return r.stop()}}),r)})))()}})},g=Object(s.a)(y,(function(){var t=this,e=t._self._c;return e("v-container",[e("div",{staticClass:"row"},[e("div",{staticClass:"p-1 col-12"},[e("div",{staticClass:"p-2 row"},[e("div",{staticClass:"p-1 col-sm-4 col-lg-3"},[e("v-text-field",{attrs:{dense:"",outlined:"",type:"date",max:t.form.fechaSolicitud,label:"Fecha","hide-details":"auto",error:t.form.errors.has("fechaSolicitud"),"error-messages":t.form.errors.get("fechaSolicitud"),readonly:t.readonly},model:{value:t.form.fechaSolicitud,callback:function(e){t.$set(t.form,"fechaSolicitud",e)},expression:"form.fechaSolicitud"}})],1),t._v(" "),e("div",{staticClass:"p-1 col-sm-4 col-lg-3"},[e("v-text-field",{attrs:{dense:"",outlined:"",type:"time",label:"Fecha","hide-details":"auto",error:t.form.errors.has("horaSolicitud"),"error-messages":t.form.errors.get("horaSolicitud"),readonly:t.readonly},model:{value:t.form.horaSolicitud,callback:function(e){t.$set(t.form,"horaSolicitud",e)},expression:"form.horaSolicitud"}})],1),t._v(" "),e("div",{staticClass:"p-1 col-sm-4 col-lg-3"},[e("v-select",{attrs:{items:t.meta.tipos_donante,dense:"",outlined:"",label:"Tipo Donante","hide-details":"auto",error:t.form.errors.has("tipodonante_id"),"error-messages":t.form.errors.get("tipodonante_id"),readonly:t.readonly},model:{value:t.form.tipodonante_id,callback:function(e){t.$set(t.form,"tipodonante_id",e)},expression:"form.tipodonante_id"}})],1)])]),t._v(" "),t.req_paciente?e("div",{staticClass:"p-1 col-12"},[e("v-text-field",{attrs:{dense:"",outlined:"","hide-details":"auto",label:"Paciente","append-icon":"mdi-account-search-outline",clearable:"","clear-icon":"mdi-close-circle",readonly:t.readonly},on:{"click:append":function(e){return t.$refs.don_mdl_pac.openModal()},"click:clear":t.limpiarPaciente,keyup:function(e){return!e.type.indexOf("key")&&t._k(e.keyCode,"enter",13,e.key,"Enter")?null:t.$refs.don_mdl_pac.openModal()}},model:{value:t.form.pacienteGalenhos,callback:function(e){t.$set(t.form,"pacienteGalenhos",e)},expression:"form.pacienteGalenhos"}})],1):t._e(),t._v(" "),e("div",{staticClass:"p-1 col-sm-6"},[e("div",{staticClass:"p-2 row"},[e("div",{staticClass:"p-1 col-sm-6"},[e("v-select",{attrs:{dense:"",outlined:"",items:t.meta.tipos_doc,"hide-details":"auto",label:"Tip. Doc"},model:{value:t.postulante.IdDocIdentidad,callback:function(e){t.$set(t.postulante,"IdDocIdentidad",e)},expression:"postulante.IdDocIdentidad"}})],1),t._v(" "),e("div",{staticClass:"p-1 col-sm-6"},[e("v-text-field",{attrs:{dense:"",outlined:"",label:"N° Documento",clearable:"","hide-details":"auto",error:t.form.errors.has("postulante.NroDocumento"),"error-messages":t.form.errors.get("postulante.NroDocumento")},on:{keyup:function(e){return!e.type.indexOf("key")&&t._k(e.keyCode,"enter",13,e.key,"Enter")?null:t.searchPostulante(t.postulante.NroDocumento,t.postulante.IdDocIdentidad)},"click:clear":t.limpiarPostulante},model:{value:t.postulante.NroDocumento,callback:function(e){t.$set(t.postulante,"NroDocumento",e)},expression:"postulante.NroDocumento"}})],1),t._v(" "),e("div",{staticClass:"p-1 col-sm-6"},[e("v-text-field",{attrs:{dense:"",outlined:"",label:"Apellido Paterno",clearable:"","hide-details":"auto",error:t.form.errors.has("postulante.ApellidoPaterno"),"error-messages":t.form.errors.get("postulante.ApellidoPaterno")},model:{value:t.postulante.ApellidoPaterno,callback:function(e){t.$set(t.postulante,"ApellidoPaterno",e)},expression:"postulante.ApellidoPaterno"}})],1),t._v(" "),e("div",{staticClass:"p-1 col-sm-6"},[e("v-text-field",{attrs:{dense:"",outlined:"",label:"Apellido Materno",clearable:"","hide-details":"auto",error:t.form.errors.has("postulante.ApellidoMaterno"),"error-messages":t.form.errors.get("postulante.ApellidoMaterno")},model:{value:t.postulante.ApellidoMaterno,callback:function(e){t.$set(t.postulante,"ApellidoMaterno",e)},expression:"postulante.ApellidoMaterno"}})],1),t._v(" "),e("div",{staticClass:"p-1 col-7"},[e("v-text-field",{attrs:{dense:"",outlined:"",label:"Nombres",clearable:"","hide-details":"auto",error:t.form.errors.has("postulante.Nombres"),"error-messages":t.form.errors.get("postulante.Nombres")},model:{value:t.postulante.Nombres,callback:function(e){t.$set(t.postulante,"Nombres",e)},expression:"postulante.Nombres"}})],1),t._v(" "),e("div",{staticClass:"p-1 col-5"},[e("v-select",{attrs:{dense:"",outlined:"",items:t.meta.sexos,label:"Sexo*","hide-details":"auto",error:t.form.errors.has("postulante.IdTipoSexo"),"error-messages":t.form.errors.get("postulante.IdTipoSexo")},model:{value:t.postulante.IdTipoSexo,callback:function(e){t.$set(t.postulante,"IdTipoSexo",e)},expression:"postulante.IdTipoSexo"}})],1),t._v(" "),e("div",{staticClass:"p-1 col-sm-4"},[e("v-text-field",{attrs:{dense:"",outlined:"",type:"date",label:"Fecha Nacimiento*","hide-details":"auto",error:t.form.errors.has("postulante.FechaNacimiento"),"error-messages":t.form.errors.get("postulante.FechaNacimiento"),readonly:""},model:{value:t.postulante.FechaNacimiento,callback:function(e){t.$set(t.postulante,"FechaNacimiento",e)},expression:"postulante.FechaNacimiento"}})],1),t._v(" "),e("div",{staticClass:"p-1 col-sm-3"},[e("v-text-field",{attrs:{dense:"",outlined:"",label:"Edad(Años)*","hide-details":"auto",error:t.form.errors.has("edad_postulante_anos"),"error-messages":t.form.errors.get("edad_postulante_anos"),readonly:""},model:{value:t.form.edad_postulante_anos,callback:function(e){t.$set(t.form,"edad_postulante_anos",e)},expression:"form.edad_postulante_anos"}})],1),t._v(" "),e("div",{staticClass:"p-1 col-sm-5"},[e("v-select",{attrs:{dense:"",outlined:"",items:t.meta.estados_civil,label:"Estado Civil","hide-details":"auto",error:t.form.errors.has("postulante.IdEstadoCivil"),"error-messages":t.form.errors.get("postulante.IdEstadoCivil"),readonly:t.readonly},on:{change:function(e){t.postulante.isUpdated=!0}},model:{value:t.postulante.IdEstadoCivil,callback:function(e){t.$set(t.postulante,"IdEstadoCivil",e)},expression:"postulante.IdEstadoCivil"}})],1),t._v(" "),e("div",{staticClass:"p-1 col-sm-6"},[e("v-autocomplete",{attrs:{dense:"",outlined:"",items:t.meta.ocupaciones,label:"Ocupación","hide-details":"auto",error:t.form.errors.has("postulante.IdTipoOcupacion"),"error-messages":t.form.errors.get("postulante.IdTipoOcupacion"),readonly:t.readonly},on:{change:function(e){t.postulante.isUpdated=!0}},model:{value:t.postulante.IdTipoOcupacion,callback:function(e){t.$set(t.postulante,"IdTipoOcupacion",e)},expression:"postulante.IdTipoOcupacion"}})],1),t._v(" "),e("div",{staticClass:"p-1 col-sm-6"},[e("v-text-field",{attrs:{dense:"",outlined:"",label:"Telefono*","hide-details":"auto",error:t.form.errors.has("postulante.Telefono"),"error-messages":t.form.errors.get("postulante.Telefono"),readonly:t.readonly},on:{change:function(e){t.postulante.isUpdated=!0}},model:{value:t.postulante.Telefono,callback:function(e){t.$set(t.postulante,"Telefono",e)},expression:"postulante.Telefono"}})],1),t._v(" "),e("div",{staticClass:"p-1 col-sm-4"},[e("v-autocomplete",{attrs:{dense:"",outlined:"",items:t.meta.etnias,label:"Etnia","hide-details":"auto",error:t.form.errors.has("postulante.IdEtnia"),"error-messages":t.form.errors.get("postulante.IdEtnia"),readonly:t.readonly},on:{change:function(e){t.postulante.isUpdated=!0}},model:{value:t.postulante.IdEtnia,callback:function(e){t.$set(t.postulante,"IdEtnia",e)},expression:"postulante.IdEtnia"}})],1),t._v(" "),e("div",{staticClass:"p-1 col-sm-12"},[e("v-text-field",{attrs:{dense:"",outlined:"",label:"Correo*","hide-details":"auto",error:t.form.errors.has("postulante.Email"),"error-messages":t.form.errors.get("postulante.Email"),readonly:t.readonly},on:{change:function(e){t.postulante.isUpdated=!0}},model:{value:t.postulante.Email,callback:function(e){t.$set(t.postulante,"Email",e)},expression:"postulante.Email"}})],1),t._v(" "),e("div",{staticClass:"p-1 col-sm-12"},[e("v-autocomplete",{attrs:{items:t.meta.paises,dense:"",outlined:"",label:"Pais Domicilio","hide-details":"auto",error:t.form.errors.has("postulante.IdPaisDomicilio"),"error-messages":t.form.errors.get("postulante.IdPaisDomicilio"),readonly:t.readonly},model:{value:t.postulante.IdPaisDomicilio,callback:function(e){t.$set(t.postulante,"IdPaisDomicilio",e)},expression:"postulante.IdPaisDomicilio"}})],1),t._v(" "),e("div",{staticClass:"p-1 col-sm-12"},[e("v-autocomplete",{attrs:{items:t.meta.departamentos,dense:"",outlined:"",label:"Departamento","hide-details":"auto",error:t.form.errors.has("postulante.IdDepartamento"),"error-messages":t.form.errors.get("postulante.IdDepartamento"),readonly:t.readonly},model:{value:t.postulante.IdDepartamentoDomicilio,callback:function(e){t.$set(t.postulante,"IdDepartamentoDomicilio",e)},expression:"postulante.IdDepartamentoDomicilio"}})],1),t._v(" "),e("div",{staticClass:"p-1 col-sm-12"},[e("v-autocomplete",{attrs:{items:t.meta.provincias,dense:"",outlined:"",label:"Provincia","hide-details":"auto",error:t.form.errors.has("postulante.IdProvincia"),"error-messages":t.form.errors.get("postulante.IdProvincia"),readonly:t.readonly},model:{value:t.postulante.IdProvinciaDomicilio,callback:function(e){t.$set(t.postulante,"IdProvinciaDomicilio",e)},expression:"postulante.IdProvinciaDomicilio"}})],1),t._v(" "),e("div",{staticClass:"p-1 col-sm-12"},[e("v-autocomplete",{attrs:{items:t.meta.distritos,dense:"",outlined:"",label:"Distrito","hide-details":"auto",error:t.form.errors.has("postulante.IdDistrito"),"error-messages":t.form.errors.get("postulante.IdDistrito"),readonly:t.readonly},model:{value:t.postulante.IdDistritoDomicilio,callback:function(e){t.$set(t.postulante,"IdDistritoDomicilio",e)},expression:"postulante.IdDistritoDomicilio"}})],1),t._v(" "),e("div",{staticClass:"p-1 col-sm-12"},[e("v-autocomplete",{attrs:{items:t.meta.centrosPoblados,dense:"",outlined:"",label:"Centro Poblado","hide-details":"auto",error:t.form.errors.has("postulante.IdCentroPobladoDomicilio"),"error-messages":t.form.errors.get("postulante.IdCentroPobladoDomicilio"),readonly:t.readonly},model:{value:t.postulante.IdCentroPobladoDomicilio,callback:function(e){t.$set(t.postulante,"IdCentroPobladoDomicilio",e)},expression:"postulante.IdCentroPobladoDomicilio"}})],1),t._v(" "),e("div",{staticClass:"p-1 col-sm-12"},[e("v-text-field",{attrs:{dense:"",outlined:"",label:"Dirección domicilio","hide-details":"auto",error:t.form.errors.has("postulante.DireccionDomicilio"),"error-messages":t.form.errors.get("postulante.DireccionDomicilio"),readonly:t.readonly},model:{value:t.postulante.DireccionDomicilio,callback:function(e){t.$set(t.postulante,"DireccionDomicilio",e)},expression:"postulante.DireccionDomicilio"}})],1)])]),t._v(" "),e("div",{staticClass:"p-1 col-sm-6"},[e("div",{staticClass:"p-2 row"},[e("div",{staticClass:"p-1 col-12"},[e("viajesform",{on:{add:function(e){return t.form.viajes.push(e)}}}),t._v(" "),e("v-data-table",{staticClass:"elevation-1",attrs:{dense:"",headers:t.tableHeaders,items:t.form.viajes,"disable-sort":"","disable-pagination":"","disable-filtering":"","hide-default-footer":""},scopedSlots:t._u([{key:"item.action",fn:function(r){var o=r.item,n=r.index;return[o.edit?e("v-btn",{attrs:{icon:"",small:"",title:"Eliminar"},on:{click:function(e){return t.removeTable(o,n)}}},[e("v-icon",{attrs:{small:""}},[t._v("mdi-close")])],1):t._e()]}}],null,!0)}),t._v(" "),t.form.errors.has("tables")?e("small",{staticClass:"error--text",domProps:{innerHTML:t._s(t.form.errors.get("tables"))}}):t._e()],1)])]),t._v(" "),e("div",{staticClass:"p-1 col-12"},[e("v-textarea",{attrs:{dense:"",rows:"2",outlined:"",label:"Otros","hide-details":"auto"},model:{value:t.form.otros,callback:function(e){t.$set(t.form,"otros",e)},expression:"form.otros"}})],1)]),t._v(" "),e("c-modal-paciente",{ref:"don_mdl_pac",on:{selected:function(e){return t.cargarPaciente(e)}}}),t._v(" "),e("c-modal-paciente",{ref:"don_mdl_don",on:{selected:function(e){return t.cargarDonante(e)}}})],1)}),[],!1,null,null,null).exports;function b(t){return(b="function"==typeof Symbol&&"symbol"==typeof Symbol.iterator?function(t){return typeof t}:function(t){return t&&"function"==typeof Symbol&&t.constructor===Symbol&&t!==Symbol.prototype?"symbol":typeof t})(t)}function x(){x=function(){return t};var t={},e=Object.prototype,r=e.hasOwnProperty,o=Object.defineProperty||function(t,e,r){t[e]=r.value},n="function"==typeof Symbol?Symbol:{},a=n.iterator||"@@iterator",i=n.asyncIterator||"@@asyncIterator",s=n.toStringTag||"@@toStringTag";function c(t,e,r){return Object.defineProperty(t,e,{value:r,enumerable:!0,configurable:!0,writable:!0}),t[e]}try{c({},"")}catch(t){c=function(t,e,r){return t[e]=r}}function l(t,e,r,n){var a=e&&e.prototype instanceof d?e:d,i=Object.create(a.prototype),s=new S(n||[]);return o(i,"_invoke",{value:E(t,r,s)}),i}function u(t,e,r){try{return{type:"normal",arg:t.call(e,r)}}catch(t){return{type:"throw",arg:t}}}t.wrap=l;var f={};function d(){}function p(){}function m(){}var h={};c(h,a,(function(){return this}));var v=Object.getPrototypeOf,y=v&&v(v(P([])));y&&y!==e&&r.call(y,a)&&(h=y);var g=m.prototype=d.prototype=Object.create(h);function w(t){["next","throw","return"].forEach((function(e){c(t,e,(function(t){return this._invoke(e,t)}))}))}function _(t,e){var n;o(this,"_invoke",{value:function(o,a){function i(){return new e((function(n,i){!function o(n,a,i,s){var c=u(t[n],t,a);if("throw"!==c.type){var l=c.arg,f=l.value;return f&&"object"==b(f)&&r.call(f,"__await")?e.resolve(f.__await).then((function(t){o("next",t,i,s)}),(function(t){o("throw",t,i,s)})):e.resolve(f).then((function(t){l.value=t,i(l)}),(function(t){return o("throw",t,i,s)}))}s(c.arg)}(o,a,n,i)}))}return n=n?n.then(i,i):i()}})}function E(t,e,r){var o="suspendedStart";return function(n,a){if("executing"===o)throw new Error("Generator is already running");if("completed"===o){if("throw"===n)throw a;return I()}for(r.method=n,r.arg=a;;){var i=r.delegate;if(i){var s=k(i,r);if(s){if(s===f)continue;return s}}if("next"===r.method)r.sent=r._sent=r.arg;else if("throw"===r.method){if("suspendedStart"===o)throw o="completed",r.arg;r.dispatchException(r.arg)}else"return"===r.method&&r.abrupt("return",r.arg);o="executing";var c=u(t,e,r);if("normal"===c.type){if(o=r.done?"completed":"suspendedYield",c.arg===f)continue;return{value:c.arg,done:r.done}}"throw"===c.type&&(o="completed",r.method="throw",r.arg=c.arg)}}}function k(t,e){var r=e.method,o=t.iterator[r];if(void 0===o)return e.delegate=null,"throw"===r&&t.iterator.return&&(e.method="return",e.arg=void 0,k(t,e),"throw"===e.method)||"return"!==r&&(e.method="throw",e.arg=new TypeError("The iterator does not provide a '"+r+"' method")),f;var n=u(o,t.iterator,e.arg);if("throw"===n.type)return e.method="throw",e.arg=n.arg,e.delegate=null,f;var a=n.arg;return a?a.done?(e[t.resultName]=a.value,e.next=t.nextLoc,"return"!==e.method&&(e.method="next",e.arg=void 0),e.delegate=null,f):a:(e.method="throw",e.arg=new TypeError("iterator result is not an object"),e.delegate=null,f)}function L(t){var e={tryLoc:t[0]};1 in t&&(e.catchLoc=t[1]),2 in t&&(e.finallyLoc=t[2],e.afterLoc=t[3]),this.tryEntries.push(e)}function O(t){var e=t.completion||{};e.type="normal",delete e.arg,t.completion=e}function S(t){this.tryEntries=[{tryLoc:"root"}],t.forEach(L,this),this.reset(!0)}function P(t){if(t){var e=t[a];if(e)return e.call(t);if("function"==typeof t.next)return t;if(!isNaN(t.length)){var o=-1,n=function e(){for(;++o<t.length;)if(r.call(t,o))return e.value=t[o],e.done=!1,e;return e.value=void 0,e.done=!0,e};return n.next=n}}return{next:I}}function I(){return{value:void 0,done:!0}}return p.prototype=m,o(g,"constructor",{value:m,configurable:!0}),o(m,"constructor",{value:p,configurable:!0}),p.displayName=c(m,s,"GeneratorFunction"),t.isGeneratorFunction=function(t){var e="function"==typeof t&&t.constructor;return!!e&&(e===p||"GeneratorFunction"===(e.displayName||e.name))},t.mark=function(t){return Object.setPrototypeOf?Object.setPrototypeOf(t,m):(t.__proto__=m,c(t,s,"GeneratorFunction")),t.prototype=Object.create(g),t},t.awrap=function(t){return{__await:t}},w(_.prototype),c(_.prototype,i,(function(){return this})),t.AsyncIterator=_,t.async=function(e,r,o,n,a){void 0===a&&(a=Promise);var i=new _(l(e,r,o,n),a);return t.isGeneratorFunction(r)?i:i.next().then((function(t){return t.done?t.value:i.next()}))},w(g),c(g,s,"Generator"),c(g,a,(function(){return this})),c(g,"toString",(function(){return"[object Generator]"})),t.keys=function(t){var e=Object(t),r=[];for(var o in e)r.push(o);return r.reverse(),function t(){for(;r.length;){var o=r.pop();if(o in e)return t.value=o,t.done=!1,t}return t.done=!0,t}},t.values=P,S.prototype={constructor:S,reset:function(t){if(this.prev=0,this.next=0,this.sent=this._sent=void 0,this.done=!1,this.delegate=null,this.method="next",this.arg=void 0,this.tryEntries.forEach(O),!t)for(var e in this)"t"===e.charAt(0)&&r.call(this,e)&&!isNaN(+e.slice(1))&&(this[e]=void 0)},stop:function(){this.done=!0;var t=this.tryEntries[0].completion;if("throw"===t.type)throw t.arg;return this.rval},dispatchException:function(t){if(this.done)throw t;var e=this;function o(r,o){return i.type="throw",i.arg=t,e.next=r,o&&(e.method="next",e.arg=void 0),!!o}for(var n=this.tryEntries.length-1;n>=0;--n){var a=this.tryEntries[n],i=a.completion;if("root"===a.tryLoc)return o("end");if(a.tryLoc<=this.prev){var s=r.call(a,"catchLoc"),c=r.call(a,"finallyLoc");if(s&&c){if(this.prev<a.catchLoc)return o(a.catchLoc,!0);if(this.prev<a.finallyLoc)return o(a.finallyLoc)}else if(s){if(this.prev<a.catchLoc)return o(a.catchLoc,!0)}else{if(!c)throw new Error("try statement without catch or finally");if(this.prev<a.finallyLoc)return o(a.finallyLoc)}}}},abrupt:function(t,e){for(var o=this.tryEntries.length-1;o>=0;--o){var n=this.tryEntries[o];if(n.tryLoc<=this.prev&&r.call(n,"finallyLoc")&&this.prev<n.finallyLoc){var a=n;break}}a&&("break"===t||"continue"===t)&&a.tryLoc<=e&&e<=a.finallyLoc&&(a=null);var i=a?a.completion:{};return i.type=t,i.arg=e,a?(this.method="next",this.next=a.finallyLoc,f):this.complete(i)},complete:function(t,e){if("throw"===t.type)throw t.arg;return"break"===t.type||"continue"===t.type?this.next=t.arg:"return"===t.type?(this.rval=this.arg=t.arg,this.method="return",this.next="end"):"normal"===t.type&&e&&(this.next=e),f},finish:function(t){for(var e=this.tryEntries.length-1;e>=0;--e){var r=this.tryEntries[e];if(r.finallyLoc===t)return this.complete(r.completion,r.afterLoc),O(r),f}},catch:function(t){for(var e=this.tryEntries.length-1;e>=0;--e){var r=this.tryEntries[e];if(r.tryLoc===t){var o=r.completion;if("throw"===o.type){var n=o.arg;O(r)}return n}}throw new Error("illegal catch attempt")},delegateYield:function(t,e,r){return this.delegate={iterator:P(t),resultName:e,nextLoc:r},"next"===this.method&&(this.arg=void 0),f}},t}function w(t,e,r,o,n,a,i){try{var s=t[a](i),c=s.value}catch(t){return void r(t)}s.done?e(c):Promise.resolve(c).then(o,n)}function _(t){return function(){var e=this,r=arguments;return new Promise((function(o,n){var a=t.apply(e,r);function i(t){w(a,o,n,i,s,"next",t)}function s(t){w(a,o,n,i,s,"throw",t)}i(void 0)}))}}var E={props:{apiResource:{type:String}},data:function(){return{tabId:1,metaService:"getMetaCRUDExamenPreDon",meta:[],saving:!1,item:null,action:"create",form:new Form({id:null,solicitud_id:null,tomo_prueba_id:null,valido_prueba_id:null,gruposanguineo_id:null,grupo_sanguineo:null,factor_rh:null,titulacion:null,score:null,hemoglobina:null,hematocrito:null,fenotipo_id:null,diferido:!1,motivo_diferido:null,acces_venoso_id:null})}},computed:{readonly:function(){return"delete"===this.action||"show"===this.action}},mounted:function(){this.getMeta()},methods:{cleanForm:function(){this.form.clear(),this.form.reset()},openForm:function(t){var e=this;return _(x().mark((function r(){return x().wrap((function(r){for(;;)switch(r.prev=r.next){case 0:return e.form.clear(),e.form.reset(),r.next=4,e.getMeta();case 4:e.action=t.action,e.loadData(t);case 6:case"end":return r.stop()}}),r)})))()},loadData:function(t){var e=t.item;e&&(this.item=e.examenPreDonacion,this.form.innerAssignForm(this.item)),this.form.solicitud_id=e.id},getMeta:function(){var t=this;return _(x().mark((function e(){var r,o,n;return x().wrap((function(e){for(;;)switch(e.prev=e.next){case 0:if(t.metaService){e.next=2;break}return e.abrupt("return");case 2:if(0==t.meta.length){e.next=4;break}return e.abrupt("return");case 4:return e.prev=4,t.form.busy=!0,r={service:t.metaService},e.next=9,t.form.get("/bancosangre/common",{params:r});case 9:o=e.sent,n=o.data,t.meta=n,e.next=17;break;case 14:e.prev=14,e.t0=e.catch(4),Toastr.error(params.service);case 17:return e.prev=17,t.form.busy=!1,e.finish(17);case 20:case"end":return e.stop()}}),e,null,[[4,14,17,20]])})))()},submit:function(t){var e=this;return _(x().mark((function t(){var r,o,n;return x().wrap((function(t){for(;;)switch(t.prev=t.next){case 0:if(r=!1,t.prev=1,e.saving=!0,"delete"!==e.action||confirm("¿Realmente desea eliminar el registro?")){t.next=5;break}return t.abrupt("return");case 5:return t.next=7,e.form.req("/".concat(e.apiResource),e.action);case 7:o=t.sent,n=o.data,e.loadData({item:n}),"create"===e.action&&(Toastr.success("registro creado!"),e.cleanForm()),"edit"===e.action&&Toastr.success("registro actualizado!"),"delete"===e.action&&(Toastr.success("registro eliminado!"),e.cleanForm()),e.$emit("submited",n),r=!0,t.next=20;break;case 17:t.prev=17,t.t0=t.catch(1),e.$store.dispatch("SHOW_ERROR",t.t0);case 20:return t.prev=20,e.saving=!1,t.finish(20);case 23:return t.abrupt("return",r);case 24:case"end":return t.stop()}}),t,null,[[1,17,20,23]])})))()}}},k=Object(s.a)(E,(function(){var t=this,e=t._self._c;return e("v-container",[e("div",{staticClass:"row"},[e("div",{staticClass:"col-12"},[e("v-autocomplete",{attrs:{dense:"",outlined:"","hide-details":"auto",label:"Especialista Toma Prueba",readonly:t.readonly,items:t.meta.especialistas,error:t.form.errors.has("tomo_prueba_id"),loading:t.form.busy,"error-messages":t.form.errors.get("tomo_prueba_id")},model:{value:t.form.tomo_prueba_id,callback:function(e){t.$set(t.form,"tomo_prueba_id",e)},expression:"form.tomo_prueba_id"}})],1),t._v(" "),e("div",{staticClass:"col-sm-2"},[e("v-text-field",{attrs:{dense:"",outlined:"",shaped:"",label:"Grupo Sanguineo","hide-details":"auto","error-messages":t.form.errors.get("grupo_sanguineo"),loading:t.form.busy,readonly:t.readonly},on:{change:function(e){t.form.isUpdated=!0}},model:{value:t.form.grupo_sanguineo,callback:function(e){t.$set(t.form,"grupo_sanguineo",e)},expression:"form.grupo_sanguineo"}})],1),t._v(" "),e("div",{staticClass:"col-sm-2"},[e("v-text-field",{attrs:{dense:"",outlined:"",shaped:"",label:"Factor RH","hide-details":"auto","error-messages":t.form.errors.get("factor_rh"),loading:t.form.busy,readonly:t.readonly},on:{change:function(e){t.form.isUpdated=!0}},model:{value:t.form.factor_rh,callback:function(e){t.$set(t.form,"factor_rh",e)},expression:"form.factor_rh"}})],1),t._v(" "),e("div",{staticClass:"col-sm-2"},[e("v-text-field",{attrs:{dense:"",outlined:"",shaped:"",label:"Titulación","hide-details":"auto",error:t.form.errors.has("titulacion"),"error-messages":t.form.errors.get("titulacion"),loading:t.form.busy,readonly:t.readonly},on:{change:function(e){t.form.isUpdated=!0}},model:{value:t.form.titulacion,callback:function(e){t.$set(t.form,"titulacion",e)},expression:"form.titulacion"}})],1),t._v(" "),e("div",{staticClass:"col-sm-2"},[e("v-text-field",{attrs:{dense:"",outlined:"",shaped:"",label:"Score","hide-details":"auto",error:t.form.errors.has("score"),"error-messages":t.form.errors.get("score"),readonly:t.readonly,loading:t.form.busy},on:{change:function(e){t.form.isUpdated=!0}},model:{value:t.form.score,callback:function(e){t.$set(t.form,"score",e)},expression:"form.score"}})],1),t._v(" "),e("div",{staticClass:"col-sm-4"},[e("v-autocomplete",{attrs:{dense:"",outlined:"",items:t.meta.fenotipos,label:"Fenotipo","hide-details":"auto",error:t.form.errors.has("fenotipo_id"),loading:t.form.busy,"error-messages":t.form.errors.get("fenotipo_id"),readonly:t.readonly},on:{change:function(e){t.form.isUpdated=!0}},model:{value:t.form.fenotipo_id,callback:function(e){t.$set(t.form,"fenotipo_id",e)},expression:"form.fenotipo_id"}})],1),t._v(" "),e("div",{staticClass:"col-sm-2"},[e("v-text-field",{attrs:{dense:"",outlined:"",shaped:"",label:"Hemoglobina","hide-details":"auto",error:t.form.errors.has("hemoglobina"),"error-messages":t.form.errors.get("hemoglobina"),loading:t.form.busy,readonly:t.readonly},on:{change:function(e){t.form.isUpdated=!0}},model:{value:t.form.hemoglobina,callback:function(e){t.$set(t.form,"hemoglobina",e)},expression:"form.hemoglobina"}})],1),t._v(" "),e("div",{staticClass:"col-sm-2"},[e("v-text-field",{attrs:{dense:"",outlined:"",shaped:"",label:"Hematocrito","hide-details":"auto",error:t.form.errors.has("hematocrito"),"error-messages":t.form.errors.get("hematocrito"),loading:t.form.busy,readonly:t.readonly},on:{change:function(e){t.form.isUpdated=!0}},model:{value:t.form.hematocrito,callback:function(e){t.$set(t.form,"hematocrito",e)},expression:"form.hematocrito"}})],1),t._v(" "),e("div",{staticClass:"col-lg-3 col-md-3"},[e("v-select",{attrs:{dense:"",outlined:"","hide-details":"auto",label:"Acceso Venoso",readonly:t.readonly,items:t.meta.accesos_venosos,error:t.form.errors.has("acces_venoso_id"),"error-messages":t.form.errors.get("acces_venoso_id"),loading:t.form.busy},model:{value:t.form.acces_venoso_id,callback:function(e){t.$set(t.form,"acces_venoso_id",e)},expression:"form.acces_venoso_id"}})],1),t._v(" "),e("div",{staticClass:"col-12"},[e("v-autocomplete",{attrs:{dense:"",outlined:"","hide-details":"auto",label:"Especialista Valida Prueba",readonly:t.readonly,items:t.meta.especialistas,error:t.form.errors.has("valido_prueba_id"),"error-messages":t.form.errors.get("valido_prueba_id"),loading:t.form.busy},model:{value:t.form.valido_prueba_id,callback:function(e){t.$set(t.form,"valido_prueba_id",e)},expression:"form.valido_prueba_id"}})],1),t._v(" "),e("div",{staticClass:"col-2"},[e("v-switch",{attrs:{"hide-details":"auto",inset:"",label:"DIFERIDO",readonly:t.readonly},model:{value:t.form.diferido,callback:function(e){t.$set(t.form,"diferido",e)},expression:"form.diferido"}})],1),t._v(" "),t.form.diferido?e("div",{staticClass:"col-10"},[e("v-textarea",{attrs:{dense:"",outlined:"","hide-details":"auto",rows:"3",label:"MOTIVOS DIFERIDO",error:t.form.errors.has("motivo_diferido"),"error-messages":t.form.errors.get("motivo_diferido")},model:{value:t.form.motivo_diferido,callback:function(e){t.$set(t.form,"motivo_diferido",e)},expression:"form.motivo_diferido"}})],1):t._e()])])}),[],!1,null,null,null).exports;function L(t){return(L="function"==typeof Symbol&&"symbol"==typeof Symbol.iterator?function(t){return typeof t}:function(t){return t&&"function"==typeof Symbol&&t.constructor===Symbol&&t!==Symbol.prototype?"symbol":typeof t})(t)}function O(){O=function(){return t};var t={},e=Object.prototype,r=e.hasOwnProperty,o=Object.defineProperty||function(t,e,r){t[e]=r.value},n="function"==typeof Symbol?Symbol:{},a=n.iterator||"@@iterator",i=n.asyncIterator||"@@asyncIterator",s=n.toStringTag||"@@toStringTag";function c(t,e,r){return Object.defineProperty(t,e,{value:r,enumerable:!0,configurable:!0,writable:!0}),t[e]}try{c({},"")}catch(t){c=function(t,e,r){return t[e]=r}}function l(t,e,r,n){var a=e&&e.prototype instanceof d?e:d,i=Object.create(a.prototype),s=new S(n||[]);return o(i,"_invoke",{value:w(t,r,s)}),i}function u(t,e,r){try{return{type:"normal",arg:t.call(e,r)}}catch(t){return{type:"throw",arg:t}}}t.wrap=l;var f={};function d(){}function p(){}function m(){}var h={};c(h,a,(function(){return this}));var v=Object.getPrototypeOf,y=v&&v(v(P([])));y&&y!==e&&r.call(y,a)&&(h=y);var g=m.prototype=d.prototype=Object.create(h);function b(t){["next","throw","return"].forEach((function(e){c(t,e,(function(t){return this._invoke(e,t)}))}))}function x(t,e){var n;o(this,"_invoke",{value:function(o,a){function i(){return new e((function(n,i){!function o(n,a,i,s){var c=u(t[n],t,a);if("throw"!==c.type){var l=c.arg,f=l.value;return f&&"object"==L(f)&&r.call(f,"__await")?e.resolve(f.__await).then((function(t){o("next",t,i,s)}),(function(t){o("throw",t,i,s)})):e.resolve(f).then((function(t){l.value=t,i(l)}),(function(t){return o("throw",t,i,s)}))}s(c.arg)}(o,a,n,i)}))}return n=n?n.then(i,i):i()}})}function w(t,e,r){var o="suspendedStart";return function(n,a){if("executing"===o)throw new Error("Generator is already running");if("completed"===o){if("throw"===n)throw a;return I()}for(r.method=n,r.arg=a;;){var i=r.delegate;if(i){var s=_(i,r);if(s){if(s===f)continue;return s}}if("next"===r.method)r.sent=r._sent=r.arg;else if("throw"===r.method){if("suspendedStart"===o)throw o="completed",r.arg;r.dispatchException(r.arg)}else"return"===r.method&&r.abrupt("return",r.arg);o="executing";var c=u(t,e,r);if("normal"===c.type){if(o=r.done?"completed":"suspendedYield",c.arg===f)continue;return{value:c.arg,done:r.done}}"throw"===c.type&&(o="completed",r.method="throw",r.arg=c.arg)}}}function _(t,e){var r=e.method,o=t.iterator[r];if(void 0===o)return e.delegate=null,"throw"===r&&t.iterator.return&&(e.method="return",e.arg=void 0,_(t,e),"throw"===e.method)||"return"!==r&&(e.method="throw",e.arg=new TypeError("The iterator does not provide a '"+r+"' method")),f;var n=u(o,t.iterator,e.arg);if("throw"===n.type)return e.method="throw",e.arg=n.arg,e.delegate=null,f;var a=n.arg;return a?a.done?(e[t.resultName]=a.value,e.next=t.nextLoc,"return"!==e.method&&(e.method="next",e.arg=void 0),e.delegate=null,f):a:(e.method="throw",e.arg=new TypeError("iterator result is not an object"),e.delegate=null,f)}function E(t){var e={tryLoc:t[0]};1 in t&&(e.catchLoc=t[1]),2 in t&&(e.finallyLoc=t[2],e.afterLoc=t[3]),this.tryEntries.push(e)}function k(t){var e=t.completion||{};e.type="normal",delete e.arg,t.completion=e}function S(t){this.tryEntries=[{tryLoc:"root"}],t.forEach(E,this),this.reset(!0)}function P(t){if(t){var e=t[a];if(e)return e.call(t);if("function"==typeof t.next)return t;if(!isNaN(t.length)){var o=-1,n=function e(){for(;++o<t.length;)if(r.call(t,o))return e.value=t[o],e.done=!1,e;return e.value=void 0,e.done=!0,e};return n.next=n}}return{next:I}}function I(){return{value:void 0,done:!0}}return p.prototype=m,o(g,"constructor",{value:m,configurable:!0}),o(m,"constructor",{value:p,configurable:!0}),p.displayName=c(m,s,"GeneratorFunction"),t.isGeneratorFunction=function(t){var e="function"==typeof t&&t.constructor;return!!e&&(e===p||"GeneratorFunction"===(e.displayName||e.name))},t.mark=function(t){return Object.setPrototypeOf?Object.setPrototypeOf(t,m):(t.__proto__=m,c(t,s,"GeneratorFunction")),t.prototype=Object.create(g),t},t.awrap=function(t){return{__await:t}},b(x.prototype),c(x.prototype,i,(function(){return this})),t.AsyncIterator=x,t.async=function(e,r,o,n,a){void 0===a&&(a=Promise);var i=new x(l(e,r,o,n),a);return t.isGeneratorFunction(r)?i:i.next().then((function(t){return t.done?t.value:i.next()}))},b(g),c(g,s,"Generator"),c(g,a,(function(){return this})),c(g,"toString",(function(){return"[object Generator]"})),t.keys=function(t){var e=Object(t),r=[];for(var o in e)r.push(o);return r.reverse(),function t(){for(;r.length;){var o=r.pop();if(o in e)return t.value=o,t.done=!1,t}return t.done=!0,t}},t.values=P,S.prototype={constructor:S,reset:function(t){if(this.prev=0,this.next=0,this.sent=this._sent=void 0,this.done=!1,this.delegate=null,this.method="next",this.arg=void 0,this.tryEntries.forEach(k),!t)for(var e in this)"t"===e.charAt(0)&&r.call(this,e)&&!isNaN(+e.slice(1))&&(this[e]=void 0)},stop:function(){this.done=!0;var t=this.tryEntries[0].completion;if("throw"===t.type)throw t.arg;return this.rval},dispatchException:function(t){if(this.done)throw t;var e=this;function o(r,o){return i.type="throw",i.arg=t,e.next=r,o&&(e.method="next",e.arg=void 0),!!o}for(var n=this.tryEntries.length-1;n>=0;--n){var a=this.tryEntries[n],i=a.completion;if("root"===a.tryLoc)return o("end");if(a.tryLoc<=this.prev){var s=r.call(a,"catchLoc"),c=r.call(a,"finallyLoc");if(s&&c){if(this.prev<a.catchLoc)return o(a.catchLoc,!0);if(this.prev<a.finallyLoc)return o(a.finallyLoc)}else if(s){if(this.prev<a.catchLoc)return o(a.catchLoc,!0)}else{if(!c)throw new Error("try statement without catch or finally");if(this.prev<a.finallyLoc)return o(a.finallyLoc)}}}},abrupt:function(t,e){for(var o=this.tryEntries.length-1;o>=0;--o){var n=this.tryEntries[o];if(n.tryLoc<=this.prev&&r.call(n,"finallyLoc")&&this.prev<n.finallyLoc){var a=n;break}}a&&("break"===t||"continue"===t)&&a.tryLoc<=e&&e<=a.finallyLoc&&(a=null);var i=a?a.completion:{};return i.type=t,i.arg=e,a?(this.method="next",this.next=a.finallyLoc,f):this.complete(i)},complete:function(t,e){if("throw"===t.type)throw t.arg;return"break"===t.type||"continue"===t.type?this.next=t.arg:"return"===t.type?(this.rval=this.arg=t.arg,this.method="return",this.next="end"):"normal"===t.type&&e&&(this.next=e),f},finish:function(t){for(var e=this.tryEntries.length-1;e>=0;--e){var r=this.tryEntries[e];if(r.finallyLoc===t)return this.complete(r.completion,r.afterLoc),k(r),f}},catch:function(t){for(var e=this.tryEntries.length-1;e>=0;--e){var r=this.tryEntries[e];if(r.tryLoc===t){var o=r.completion;if("throw"===o.type){var n=o.arg;k(r)}return n}}throw new Error("illegal catch attempt")},delegateYield:function(t,e,r){return this.delegate={iterator:P(t),resultName:e,nextLoc:r},"next"===this.method&&(this.arg=void 0),f}},t}function S(t,e,r,o,n,a,i){try{var s=t[a](i),c=s.value}catch(t){return void r(t)}s.done?e(c):Promise.resolve(c).then(o,n)}function P(t){return function(){var e=this,r=arguments;return new Promise((function(o,n){var a=t.apply(e,r);function i(t){S(a,o,n,i,s,"next",t)}function s(t){S(a,o,n,i,s,"throw",t)}i(void 0)}))}}var I={props:{apiResource:{type:String}},data:function(){return{tabId:1,metaService:"getMetaCRUDExamenFisico",meta:[],saving:!1,item:null,action:"create",form:new Form({id:null,solicitud_id:null,especialista_id:null,peso:null,talla:null,presion_sistolica:null,presion_diastolica:null,frec_cardiaca:null,temperatura:null,acces_venoso_id:null,estadoexamenfisico_id:null,observacion:null})}},computed:{readonly:function(){return"delete"===this.action||"show"===this.action}},mounted:function(){this.getMeta()},methods:{cleanForm:function(){this.form.clear(),this.form.reset()},openForm:function(t){var e=this;return P(O().mark((function r(){return O().wrap((function(r){for(;;)switch(r.prev=r.next){case 0:return e.form.clear(),e.form.reset(),r.next=4,e.getMeta();case 4:e.action=t.action,e.loadData(t);case 6:case"end":return r.stop()}}),r)})))()},loadData:function(t){var e=t.item;e&&(this.item=e.examenFisico,this.form.fill(this.item))},getMeta:function(){var t=this;return P(O().mark((function e(){var r,o,n;return O().wrap((function(e){for(;;)switch(e.prev=e.next){case 0:if(t.metaService){e.next=2;break}return e.abrupt("return");case 2:if(0==t.meta.length){e.next=4;break}return e.abrupt("return");case 4:return e.prev=4,t.form.busy=!0,r={service:t.metaService},e.next=9,t.form.get("/bancosangre/common",{params:r});case 9:o=e.sent,n=o.data,t.meta=n,e.next=17;break;case 14:e.prev=14,e.t0=e.catch(4),Toastr.error(params.service);case 17:return e.prev=17,t.form.busy=!1,e.finish(17);case 20:case"end":return e.stop()}}),e,null,[[4,14,17,20]])})))()},submit:function(t){var e=this;return P(O().mark((function t(){var r,o,n;return O().wrap((function(t){for(;;)switch(t.prev=t.next){case 0:if(r=!1,t.prev=1,e.saving=!0,"delete"!==e.action||confirm("¿Realmente desea eliminar el registro?")){t.next=5;break}return t.abrupt("return");case 5:return t.next=7,e.form.req("/".concat(e.apiResource),e.action);case 7:o=t.sent,n=o.data,e.loadData({item:n}),"create"===e.action&&(Toastr.success("registro creado!"),e.form.clear(),e.cleanForm()),"edit"===e.action&&Toastr.success("registro actualizado!"),"delete"===e.action&&(Toastr.success("registro eliminado!"),e.form.clear(),e.cleanForm()),e.$emit("submited",n),r=!0,t.next=20;break;case 17:t.prev=17,t.t0=t.catch(1),e.$store.dispatch("SHOW_ERROR",t.t0);case 20:return t.prev=20,e.saving=!1,t.finish(20);case 23:return t.abrupt("return",r);case 24:case"end":return t.stop()}}),t,null,[[1,17,20,23]])})))()}}},D=Object(s.a)(I,(function(){var t=this,e=t._self._c;return e("v-container",[e("div",{staticClass:"row"},[e("div",{staticClass:"col-12"},[e("v-autocomplete",{attrs:{dense:"",outlined:"","hide-details":"auto",label:"Especialista",readonly:t.readonly,items:t.meta.especialistas,error:t.form.errors.has("especialista_id"),"error-messages":t.form.errors.get("especialista_id"),loading:t.form.busy},model:{value:t.form.especialista_id,callback:function(e){t.$set(t.form,"especialista_id",e)},expression:"form.especialista_id"}})],1),t._v(" "),e("div",{staticClass:"col-lg-2 col-md-2"},[e("v-text-field",{attrs:{dense:"",outlined:"","hide-details":"auto",label:"Peso (Kgrs)",readonly:t.readonly,error:t.form.errors.has("peso"),"error-messages":t.form.errors.get("peso"),loading:t.form.busy},model:{value:t.form.peso,callback:function(e){t.$set(t.form,"peso",e)},expression:"form.peso"}})],1),t._v(" "),e("div",{staticClass:"col-lg-2 col-md-2"},[e("v-text-field",{attrs:{dense:"",outlined:"","hide-details":"auto",label:"Talla (Mt.)",readonly:t.readonly,error:t.form.errors.has("talla"),"error-messages":t.form.errors.get("talla"),loading:t.form.busy},model:{value:t.form.talla,callback:function(e){t.$set(t.form,"talla",e)},expression:"form.talla"}})],1),t._v(" "),e("div",{staticClass:"col-lg-3 col-md-3"},[e("v-text-field",{attrs:{dense:"",outlined:"",shaped:"","hide-details":"auto",label:"Pres. Art. Sisto.(mmHg)",readonly:t.readonly,error:t.form.errors.has("presion_sistolica"),"error-messages":t.form.errors.get("presion_sistolica"),loading:t.form.busy},model:{value:t.form.presion_sistolica,callback:function(e){t.$set(t.form,"presion_sistolica",e)},expression:"form.presion_sistolica"}})],1),t._v(" "),e("div",{staticClass:"col-lg-3 col-md-3"},[e("v-text-field",{attrs:{dense:"",outlined:"",shaped:"","hide-details":"auto",label:"Pres. Art. Diasto.(mmHg)",readonly:t.readonly,error:t.form.errors.has("presion_diastolica"),"error-messages":t.form.errors.get("presion_diastolica"),loading:t.form.busy},model:{value:t.form.presion_diastolica,callback:function(e){t.$set(t.form,"presion_diastolica",e)},expression:"form.presion_diastolica"}})],1),t._v(" "),e("div",{staticClass:"col-lg-2 col-md-2"},[e("v-text-field",{attrs:{dense:"",outlined:"","hide-details":"auto",label:"Temperatura",readonly:t.readonly,error:t.form.errors.has("temperatura"),"error-messages":t.form.errors.get("temperatura"),loading:t.form.busy},model:{value:t.form.temperatura,callback:function(e){t.$set(t.form,"temperatura",e)},expression:"form.temperatura"}})],1),t._v(" "),e("div",{staticClass:"col-lg-2 col-md-2"},[e("v-text-field",{attrs:{dense:"",outlined:"","hide-details":"auto",label:"Frec. Card. (I/min)",readonly:t.readonly,error:t.form.errors.has("frec_cardiaca"),"error-messages":t.form.errors.get("frec_cardiaca"),loading:t.form.busy},model:{value:t.form.frec_cardiaca,callback:function(e){t.$set(t.form,"frec_cardiaca",e)},expression:"form.frec_cardiaca"}})],1),t._v(" "),e("div",{staticClass:"col-lg-3 col-md-3"},[e("v-select",{attrs:{dense:"",outlined:"","hide-details":"auto",label:"Acceso Venoso",readonly:t.readonly,items:t.meta.accesos_venosos,error:t.form.errors.has("acces_venoso_id"),"error-messages":t.form.errors.get("acces_venoso_id"),loading:t.form.busy},model:{value:t.form.acces_venoso_id,callback:function(e){t.$set(t.form,"acces_venoso_id",e)},expression:"form.acces_venoso_id"}})],1),t._v(" "),e("div",{staticClass:"col-12"},[e("v-select",{attrs:{dense:"",outlined:"","hide-details":"auto",items:t.meta.estados_examen,label:"Estado Examen",error:t.form.errors.has("estadoexamenfisico_id"),"error-messages":t.form.errors.get("estadoexamenfisico_id"),loading:t.form.busy},model:{value:t.form.estadoexamenfisico_id,callback:function(e){t.$set(t.form,"estadoexamenfisico_id",e)},expression:"form.estadoexamenfisico_id"}})],1),t._v(" "),e("div",{staticClass:"col-12"},[e("v-textarea",{attrs:{dense:"",outlined:"","hide-details":"auto",rows:"2",label:"Observaciones",error:t.form.errors.has("observacion"),"error-messages":t.form.errors.get("observacion"),loading:t.form.busy},model:{value:t.form.observacion,callback:function(e){t.$set(t.form,"observacion",e)},expression:"form.observacion"}})],1)])])}),[],!1,null,null,null).exports,j={props:{pregunta:{type:String},repregunta:{type:String},respuestas:{type:Array}},data:function(){return{dialog:!1,loading:!1,newRespuesta:null,RespHeaders:[]}},mounted:function(){this.RespHeaders=[{value:"respuesta",text:"Descripcion"},{value:"actions",text:""}]},methods:{addRespuesta:function(){var t=this;if(null!=this.newRespuesta){-1===this.respuestas.findIndex((function(e){return e.respuesta===t.newRespuesta}))?(this.respuestas.push({respuesta:this.newRespuesta.toUpperCase()}),this.newRespuesta=null,this.$emit("updated")):window.alert("Respuesta ya registrada")}},removeRespuesta:function(t){var e;-1!=(e=this.respuestas.findIndex((function(e){return e.respuesta===t.respuesta})))&&(this.respuestas.splice(e,1),this.$emit("updated"))}}};function C(t){return(C="function"==typeof Symbol&&"symbol"==typeof Symbol.iterator?function(t){return typeof t}:function(t){return t&&"function"==typeof Symbol&&t.constructor===Symbol&&t!==Symbol.prototype?"symbol":typeof t})(t)}function F(){F=function(){return t};var t={},e=Object.prototype,r=e.hasOwnProperty,o=Object.defineProperty||function(t,e,r){t[e]=r.value},n="function"==typeof Symbol?Symbol:{},a=n.iterator||"@@iterator",i=n.asyncIterator||"@@asyncIterator",s=n.toStringTag||"@@toStringTag";function c(t,e,r){return Object.defineProperty(t,e,{value:r,enumerable:!0,configurable:!0,writable:!0}),t[e]}try{c({},"")}catch(t){c=function(t,e,r){return t[e]=r}}function l(t,e,r,n){var a=e&&e.prototype instanceof d?e:d,i=Object.create(a.prototype),s=new L(n||[]);return o(i,"_invoke",{value:w(t,r,s)}),i}function u(t,e,r){try{return{type:"normal",arg:t.call(e,r)}}catch(t){return{type:"throw",arg:t}}}t.wrap=l;var f={};function d(){}function p(){}function m(){}var h={};c(h,a,(function(){return this}));var v=Object.getPrototypeOf,y=v&&v(v(O([])));y&&y!==e&&r.call(y,a)&&(h=y);var g=m.prototype=d.prototype=Object.create(h);function b(t){["next","throw","return"].forEach((function(e){c(t,e,(function(t){return this._invoke(e,t)}))}))}function x(t,e){var n;o(this,"_invoke",{value:function(o,a){function i(){return new e((function(n,i){!function o(n,a,i,s){var c=u(t[n],t,a);if("throw"!==c.type){var l=c.arg,f=l.value;return f&&"object"==C(f)&&r.call(f,"__await")?e.resolve(f.__await).then((function(t){o("next",t,i,s)}),(function(t){o("throw",t,i,s)})):e.resolve(f).then((function(t){l.value=t,i(l)}),(function(t){return o("throw",t,i,s)}))}s(c.arg)}(o,a,n,i)}))}return n=n?n.then(i,i):i()}})}function w(t,e,r){var o="suspendedStart";return function(n,a){if("executing"===o)throw new Error("Generator is already running");if("completed"===o){if("throw"===n)throw a;return S()}for(r.method=n,r.arg=a;;){var i=r.delegate;if(i){var s=_(i,r);if(s){if(s===f)continue;return s}}if("next"===r.method)r.sent=r._sent=r.arg;else if("throw"===r.method){if("suspendedStart"===o)throw o="completed",r.arg;r.dispatchException(r.arg)}else"return"===r.method&&r.abrupt("return",r.arg);o="executing";var c=u(t,e,r);if("normal"===c.type){if(o=r.done?"completed":"suspendedYield",c.arg===f)continue;return{value:c.arg,done:r.done}}"throw"===c.type&&(o="completed",r.method="throw",r.arg=c.arg)}}}function _(t,e){var r=e.method,o=t.iterator[r];if(void 0===o)return e.delegate=null,"throw"===r&&t.iterator.return&&(e.method="return",e.arg=void 0,_(t,e),"throw"===e.method)||"return"!==r&&(e.method="throw",e.arg=new TypeError("The iterator does not provide a '"+r+"' method")),f;var n=u(o,t.iterator,e.arg);if("throw"===n.type)return e.method="throw",e.arg=n.arg,e.delegate=null,f;var a=n.arg;return a?a.done?(e[t.resultName]=a.value,e.next=t.nextLoc,"return"!==e.method&&(e.method="next",e.arg=void 0),e.delegate=null,f):a:(e.method="throw",e.arg=new TypeError("iterator result is not an object"),e.delegate=null,f)}function E(t){var e={tryLoc:t[0]};1 in t&&(e.catchLoc=t[1]),2 in t&&(e.finallyLoc=t[2],e.afterLoc=t[3]),this.tryEntries.push(e)}function k(t){var e=t.completion||{};e.type="normal",delete e.arg,t.completion=e}function L(t){this.tryEntries=[{tryLoc:"root"}],t.forEach(E,this),this.reset(!0)}function O(t){if(t){var e=t[a];if(e)return e.call(t);if("function"==typeof t.next)return t;if(!isNaN(t.length)){var o=-1,n=function e(){for(;++o<t.length;)if(r.call(t,o))return e.value=t[o],e.done=!1,e;return e.value=void 0,e.done=!0,e};return n.next=n}}return{next:S}}function S(){return{value:void 0,done:!0}}return p.prototype=m,o(g,"constructor",{value:m,configurable:!0}),o(m,"constructor",{value:p,configurable:!0}),p.displayName=c(m,s,"GeneratorFunction"),t.isGeneratorFunction=function(t){var e="function"==typeof t&&t.constructor;return!!e&&(e===p||"GeneratorFunction"===(e.displayName||e.name))},t.mark=function(t){return Object.setPrototypeOf?Object.setPrototypeOf(t,m):(t.__proto__=m,c(t,s,"GeneratorFunction")),t.prototype=Object.create(g),t},t.awrap=function(t){return{__await:t}},b(x.prototype),c(x.prototype,i,(function(){return this})),t.AsyncIterator=x,t.async=function(e,r,o,n,a){void 0===a&&(a=Promise);var i=new x(l(e,r,o,n),a);return t.isGeneratorFunction(r)?i:i.next().then((function(t){return t.done?t.value:i.next()}))},b(g),c(g,s,"Generator"),c(g,a,(function(){return this})),c(g,"toString",(function(){return"[object Generator]"})),t.keys=function(t){var e=Object(t),r=[];for(var o in e)r.push(o);return r.reverse(),function t(){for(;r.length;){var o=r.pop();if(o in e)return t.value=o,t.done=!1,t}return t.done=!0,t}},t.values=O,L.prototype={constructor:L,reset:function(t){if(this.prev=0,this.next=0,this.sent=this._sent=void 0,this.done=!1,this.delegate=null,this.method="next",this.arg=void 0,this.tryEntries.forEach(k),!t)for(var e in this)"t"===e.charAt(0)&&r.call(this,e)&&!isNaN(+e.slice(1))&&(this[e]=void 0)},stop:function(){this.done=!0;var t=this.tryEntries[0].completion;if("throw"===t.type)throw t.arg;return this.rval},dispatchException:function(t){if(this.done)throw t;var e=this;function o(r,o){return i.type="throw",i.arg=t,e.next=r,o&&(e.method="next",e.arg=void 0),!!o}for(var n=this.tryEntries.length-1;n>=0;--n){var a=this.tryEntries[n],i=a.completion;if("root"===a.tryLoc)return o("end");if(a.tryLoc<=this.prev){var s=r.call(a,"catchLoc"),c=r.call(a,"finallyLoc");if(s&&c){if(this.prev<a.catchLoc)return o(a.catchLoc,!0);if(this.prev<a.finallyLoc)return o(a.finallyLoc)}else if(s){if(this.prev<a.catchLoc)return o(a.catchLoc,!0)}else{if(!c)throw new Error("try statement without catch or finally");if(this.prev<a.finallyLoc)return o(a.finallyLoc)}}}},abrupt:function(t,e){for(var o=this.tryEntries.length-1;o>=0;--o){var n=this.tryEntries[o];if(n.tryLoc<=this.prev&&r.call(n,"finallyLoc")&&this.prev<n.finallyLoc){var a=n;break}}a&&("break"===t||"continue"===t)&&a.tryLoc<=e&&e<=a.finallyLoc&&(a=null);var i=a?a.completion:{};return i.type=t,i.arg=e,a?(this.method="next",this.next=a.finallyLoc,f):this.complete(i)},complete:function(t,e){if("throw"===t.type)throw t.arg;return"break"===t.type||"continue"===t.type?this.next=t.arg:"return"===t.type?(this.rval=this.arg=t.arg,this.method="return",this.next="end"):"normal"===t.type&&e&&(this.next=e),f},finish:function(t){for(var e=this.tryEntries.length-1;e>=0;--e){var r=this.tryEntries[e];if(r.finallyLoc===t)return this.complete(r.completion,r.afterLoc),k(r),f}},catch:function(t){for(var e=this.tryEntries.length-1;e>=0;--e){var r=this.tryEntries[e];if(r.tryLoc===t){var o=r.completion;if("throw"===o.type){var n=o.arg;k(r)}return n}}throw new Error("illegal catch attempt")},delegateYield:function(t,e,r){return this.delegate={iterator:O(t),resultName:e,nextLoc:r},"next"===this.method&&(this.arg=void 0),f}},t}function T(t,e,r,o,n,a,i){try{var s=t[a](i),c=s.value}catch(t){return void r(t)}s.done?e(c):Promise.resolve(c).then(o,n)}function N(t){return function(){var e=this,r=arguments;return new Promise((function(o,n){var a=t.apply(e,r);function i(t){T(a,o,n,i,s,"next",t)}function s(t){T(a,o,n,i,s,"throw",t)}i(void 0)}))}}var R={components:{FormRepregunta:Object(s.a)(j,(function(){var t=this,e=t._self._c;return e("div",[e("v-dialog",{attrs:{width:"50rem"},scopedSlots:t._u([{key:"activator",fn:function(r){var o=r.on,n=r.attrs;return[e("v-btn",t._g(t._b({attrs:{color:"primary",dark:"","x-small":""}},"v-btn",n,!1),o),[t._v("\n        RESPONDER\n      ")])]}}]),model:{value:t.dialog,callback:function(e){t.dialog=e},expression:"dialog"}},[t._v(" "),e("v-card",[e("v-card-title",[t._v("\n        "+t._s(t.pregunta)+"\n        "),e("b",[t._v(t._s(t.repregunta))])]),t._v(" "),e("v-card-title",[e("v-text-field",{attrs:{solo:"","single-line":"","hide-details":"",clearable:"",label:"Respuesta","append-outer-icon":"mdi-plus-circle-outline"},on:{"click:append-outer":function(e){return t.addRespuesta()},keyup:function(e){return!e.type.indexOf("key")&&t._k(e.keyCode,"enter",13,e.key,"Enter")?null:t.addRespuesta()}},model:{value:t.newRespuesta,callback:function(e){t.newRespuesta=e},expression:"newRespuesta"}})],1),t._v(" "),e("v-card-text",[e("div",{staticClass:"row"},[e("div",{staticClass:"col-12"},[e("v-data-table",{attrs:{dense:"",headers:t.RespHeaders,items:t.respuestas,loading:t.loading,"loading-text":"Cargando...","footer-props":{"items-per-page-options":[5]},"items-per-page":5},scopedSlots:t._u([{key:"item.actions",fn:function(r){var o=r.item;return[e("v-btn",{attrs:{icon:""},on:{click:function(e){return t.removeRespuesta(o)}}},[e("v-icon",{attrs:{color:"error"}},[t._v("mdi-minus-circle-outline")])],1)]}}])})],1)])]),t._v(" "),e("v-divider"),t._v(" "),e("v-card-actions",[e("v-spacer"),t._v(" "),e("v-btn",{attrs:{color:"error",text:""},on:{click:function(e){t.dialog=!1}}},[t._v(" Cerrar ")])],1)],1)],1)],1)}),[],!1,null,null,null).exports},props:{apiResource:{type:String}},data:function(){return{tabId:1,metaService:"getMetaCRUDProtocoloSeleccion",meta:[],saving:!1,item:{id:null,solicitud_id:null,respuestasExaminador:[]},paciente:{IdTipoSexo:null},action:"create",form:new Form({id:null,solicitud_id:null,respuestasExaminador:[]})}},computed:{readonly:function(){return"delete"===this.action||"show"===this.action}},methods:{updatedResp:function(t){this.form.respuestasExaminador[t].updated=!0},cleanForm:function(){this.form.clear(),this.form.reset(),this.item.respuestasExaminador=this.meta.preguntas},openForm:function(t){var e=this;return N(F().mark((function r(){return F().wrap((function(r){for(;;)switch(r.prev=r.next){case 0:return e.form.clear(),e.form.reset(),r.next=4,e.getMeta();case 4:e.action=t.action,e.loadData(t);case 6:case"end":return r.stop()}}),r)})))()},loadData:function(t){var e=t.item;e&&(this.paciente=e.postulante,0==e.respuestasExaminador.length?(this.item.solicitud_id=e.id,this.item.respuestasExaminador=this.meta.preguntas):(this.item.id=e.id,this.item.respuestasExaminador=e.respuestasExaminador),this.form.fill(this.item))},getMeta:function(){var t=this;return N(F().mark((function e(){var r,o,n;return F().wrap((function(e){for(;;)switch(e.prev=e.next){case 0:if(t.metaService){e.next=2;break}return e.abrupt("return");case 2:if(0==t.meta.length){e.next=4;break}return e.abrupt("return");case 4:return e.prev=4,r={service:t.metaService},e.next=8,t.form.get("/bancosangre/common",{params:r});case 8:o=e.sent,n=o.data,t.meta=n,t.item.respuestasExaminador=n.preguntas,e.next=17;break;case 14:e.prev=14,e.t0=e.catch(4),Toastr.error(params.service);case 17:case"end":return e.stop()}}),e,null,[[4,14]])})))()},submit:function(t){var e=this;return N(F().mark((function t(){var r,o,n;return F().wrap((function(t){for(;;)switch(t.prev=t.next){case 0:if(r=!1,t.prev=1,e.saving=!0,"delete"!==e.action||confirm("¿Realmente desea eliminar el registro?")){t.next=5;break}return t.abrupt("return");case 5:return t.next=7,e.form.req("/".concat(e.apiResource),e.action);case 7:o=t.sent,n=o.data,e.loadData({item:n}),"create"===e.action&&Toastr.success("registro creado!"),"edit"===e.action&&Toastr.success("registro actualizado!"),"delete"===e.action&&Toastr.success("registro eliminado!"),e.$emit("submited",n),r=!0,t.next=20;break;case 17:t.prev=17,t.t0=t.catch(1),e.$store.dispatch("SHOW_ERROR",t.t0);case 20:return t.prev=20,e.saving=!1,t.finish(20);case 23:return t.abrupt("return",r);case 24:case"end":return t.stop()}}),t,null,[[1,17,20,23]])})))()},showQuestionBySex:function(t){return!t||t==this.paciente.IdTipoSexo}}},$=(r("YVzx"),Object(s.a)(R,(function(){var t=this,e=t._self._c;return e("v-container",[e("table",{attrs:{width:"100%"}},[e("tbody",t._l(t.form.respuestasExaminador,(function(r,o){return t.showQuestionBySex(r.tipo_sexo_id)?e("tr",{key:o},[e("table",{attrs:{width:"100%"}},[r.title?e("tr",[e("td",{staticClass:"border-bottom border-top",attrs:{colspan:"2"}},[e("b",[t._v(" "+t._s(r.title)+" ")])])]):t._e(),t._v(" "),e("tr",[e("td",[t._v("\n                            "+t._s(r.pregunta)+"\n                            "),r.tiene_repregunta&&r.respuesta?[e("b",[t._v(t._s(r.repregunta))])]:t._e()],2),t._v(" "),"boolean"==r.type?[e("td",{attrs:{width:"10%"}},[e("v-switch",{staticClass:"custom-switch",attrs:{label:r.respuesta?"SI":"NO",dense:"","hide-details":"auto"},on:{change:function(e){return t.updatedResp(o)}},model:{value:r.respuesta,callback:function(e){t.$set(r,"respuesta",e)},expression:"row.respuesta"}})],1)]:t._e(),t._v(" "),"date"==r.type?[e("td",{attrs:{width:"10%"}},[e("input",{directives:[{name:"model",rawName:"v-model",value:r.respuesta,expression:"row.respuesta"}],attrs:{type:"date"},domProps:{value:r.respuesta},on:{change:function(e){return t.updatedResp(o)},input:function(e){e.target.composing||t.$set(r,"respuesta",e.target.value)}}})])]:t._e(),t._v(" "),"number"==r.type?[e("td",{attrs:{width:"10%"}},[e("v-text-field",{attrs:{dense:"","hide-details":"",type:"number"},on:{change:function(e){return t.updatedResp(o)}},model:{value:r.respuesta,callback:function(e){t.$set(r,"respuesta",e)},expression:"row.respuesta"}})],1)]:t._e()],2),t._v(" "),r.tiene_repregunta&&r.respuesta?[e("tr",[e("td",{attrs:{colspan:"2"}},[e("form-repregunta",{attrs:{pregunta:r.pregunta,repregunta:r.repregunta,respuestas:r.respuestasRePregunta},on:{"update:respuestas":function(e){return t.$set(r,"respuestasRePregunta",e)},updated:function(e){return t.updatedResp(o)}}}),t._v("\n                                "+t._s(r.respuestasRePregunta.map((function(t){return t.respuesta})).toString())+"\n                            ")],1)])]:t._e()],2)]):t._e()})),0)])])}),[],!1,null,"482987ed",null).exports);function G(t){return(G="function"==typeof Symbol&&"symbol"==typeof Symbol.iterator?function(t){return typeof t}:function(t){return t&&"function"==typeof Symbol&&t.constructor===Symbol&&t!==Symbol.prototype?"symbol":typeof t})(t)}function A(){A=function(){return t};var t={},e=Object.prototype,r=e.hasOwnProperty,o=Object.defineProperty||function(t,e,r){t[e]=r.value},n="function"==typeof Symbol?Symbol:{},a=n.iterator||"@@iterator",i=n.asyncIterator||"@@asyncIterator",s=n.toStringTag||"@@toStringTag";function c(t,e,r){return Object.defineProperty(t,e,{value:r,enumerable:!0,configurable:!0,writable:!0}),t[e]}try{c({},"")}catch(t){c=function(t,e,r){return t[e]=r}}function l(t,e,r,n){var a=e&&e.prototype instanceof d?e:d,i=Object.create(a.prototype),s=new L(n||[]);return o(i,"_invoke",{value:w(t,r,s)}),i}function u(t,e,r){try{return{type:"normal",arg:t.call(e,r)}}catch(t){return{type:"throw",arg:t}}}t.wrap=l;var f={};function d(){}function p(){}function m(){}var h={};c(h,a,(function(){return this}));var v=Object.getPrototypeOf,y=v&&v(v(O([])));y&&y!==e&&r.call(y,a)&&(h=y);var g=m.prototype=d.prototype=Object.create(h);function b(t){["next","throw","return"].forEach((function(e){c(t,e,(function(t){return this._invoke(e,t)}))}))}function x(t,e){var n;o(this,"_invoke",{value:function(o,a){function i(){return new e((function(n,i){!function o(n,a,i,s){var c=u(t[n],t,a);if("throw"!==c.type){var l=c.arg,f=l.value;return f&&"object"==G(f)&&r.call(f,"__await")?e.resolve(f.__await).then((function(t){o("next",t,i,s)}),(function(t){o("throw",t,i,s)})):e.resolve(f).then((function(t){l.value=t,i(l)}),(function(t){return o("throw",t,i,s)}))}s(c.arg)}(o,a,n,i)}))}return n=n?n.then(i,i):i()}})}function w(t,e,r){var o="suspendedStart";return function(n,a){if("executing"===o)throw new Error("Generator is already running");if("completed"===o){if("throw"===n)throw a;return S()}for(r.method=n,r.arg=a;;){var i=r.delegate;if(i){var s=_(i,r);if(s){if(s===f)continue;return s}}if("next"===r.method)r.sent=r._sent=r.arg;else if("throw"===r.method){if("suspendedStart"===o)throw o="completed",r.arg;r.dispatchException(r.arg)}else"return"===r.method&&r.abrupt("return",r.arg);o="executing";var c=u(t,e,r);if("normal"===c.type){if(o=r.done?"completed":"suspendedYield",c.arg===f)continue;return{value:c.arg,done:r.done}}"throw"===c.type&&(o="completed",r.method="throw",r.arg=c.arg)}}}function _(t,e){var r=e.method,o=t.iterator[r];if(void 0===o)return e.delegate=null,"throw"===r&&t.iterator.return&&(e.method="return",e.arg=void 0,_(t,e),"throw"===e.method)||"return"!==r&&(e.method="throw",e.arg=new TypeError("The iterator does not provide a '"+r+"' method")),f;var n=u(o,t.iterator,e.arg);if("throw"===n.type)return e.method="throw",e.arg=n.arg,e.delegate=null,f;var a=n.arg;return a?a.done?(e[t.resultName]=a.value,e.next=t.nextLoc,"return"!==e.method&&(e.method="next",e.arg=void 0),e.delegate=null,f):a:(e.method="throw",e.arg=new TypeError("iterator result is not an object"),e.delegate=null,f)}function E(t){var e={tryLoc:t[0]};1 in t&&(e.catchLoc=t[1]),2 in t&&(e.finallyLoc=t[2],e.afterLoc=t[3]),this.tryEntries.push(e)}function k(t){var e=t.completion||{};e.type="normal",delete e.arg,t.completion=e}function L(t){this.tryEntries=[{tryLoc:"root"}],t.forEach(E,this),this.reset(!0)}function O(t){if(t){var e=t[a];if(e)return e.call(t);if("function"==typeof t.next)return t;if(!isNaN(t.length)){var o=-1,n=function e(){for(;++o<t.length;)if(r.call(t,o))return e.value=t[o],e.done=!1,e;return e.value=void 0,e.done=!0,e};return n.next=n}}return{next:S}}function S(){return{value:void 0,done:!0}}return p.prototype=m,o(g,"constructor",{value:m,configurable:!0}),o(m,"constructor",{value:p,configurable:!0}),p.displayName=c(m,s,"GeneratorFunction"),t.isGeneratorFunction=function(t){var e="function"==typeof t&&t.constructor;return!!e&&(e===p||"GeneratorFunction"===(e.displayName||e.name))},t.mark=function(t){return Object.setPrototypeOf?Object.setPrototypeOf(t,m):(t.__proto__=m,c(t,s,"GeneratorFunction")),t.prototype=Object.create(g),t},t.awrap=function(t){return{__await:t}},b(x.prototype),c(x.prototype,i,(function(){return this})),t.AsyncIterator=x,t.async=function(e,r,o,n,a){void 0===a&&(a=Promise);var i=new x(l(e,r,o,n),a);return t.isGeneratorFunction(r)?i:i.next().then((function(t){return t.done?t.value:i.next()}))},b(g),c(g,s,"Generator"),c(g,a,(function(){return this})),c(g,"toString",(function(){return"[object Generator]"})),t.keys=function(t){var e=Object(t),r=[];for(var o in e)r.push(o);return r.reverse(),function t(){for(;r.length;){var o=r.pop();if(o in e)return t.value=o,t.done=!1,t}return t.done=!0,t}},t.values=O,L.prototype={constructor:L,reset:function(t){if(this.prev=0,this.next=0,this.sent=this._sent=void 0,this.done=!1,this.delegate=null,this.method="next",this.arg=void 0,this.tryEntries.forEach(k),!t)for(var e in this)"t"===e.charAt(0)&&r.call(this,e)&&!isNaN(+e.slice(1))&&(this[e]=void 0)},stop:function(){this.done=!0;var t=this.tryEntries[0].completion;if("throw"===t.type)throw t.arg;return this.rval},dispatchException:function(t){if(this.done)throw t;var e=this;function o(r,o){return i.type="throw",i.arg=t,e.next=r,o&&(e.method="next",e.arg=void 0),!!o}for(var n=this.tryEntries.length-1;n>=0;--n){var a=this.tryEntries[n],i=a.completion;if("root"===a.tryLoc)return o("end");if(a.tryLoc<=this.prev){var s=r.call(a,"catchLoc"),c=r.call(a,"finallyLoc");if(s&&c){if(this.prev<a.catchLoc)return o(a.catchLoc,!0);if(this.prev<a.finallyLoc)return o(a.finallyLoc)}else if(s){if(this.prev<a.catchLoc)return o(a.catchLoc,!0)}else{if(!c)throw new Error("try statement without catch or finally");if(this.prev<a.finallyLoc)return o(a.finallyLoc)}}}},abrupt:function(t,e){for(var o=this.tryEntries.length-1;o>=0;--o){var n=this.tryEntries[o];if(n.tryLoc<=this.prev&&r.call(n,"finallyLoc")&&this.prev<n.finallyLoc){var a=n;break}}a&&("break"===t||"continue"===t)&&a.tryLoc<=e&&e<=a.finallyLoc&&(a=null);var i=a?a.completion:{};return i.type=t,i.arg=e,a?(this.method="next",this.next=a.finallyLoc,f):this.complete(i)},complete:function(t,e){if("throw"===t.type)throw t.arg;return"break"===t.type||"continue"===t.type?this.next=t.arg:"return"===t.type?(this.rval=this.arg=t.arg,this.method="return",this.next="end"):"normal"===t.type&&e&&(this.next=e),f},finish:function(t){for(var e=this.tryEntries.length-1;e>=0;--e){var r=this.tryEntries[e];if(r.finallyLoc===t)return this.complete(r.completion,r.afterLoc),k(r),f}},catch:function(t){for(var e=this.tryEntries.length-1;e>=0;--e){var r=this.tryEntries[e];if(r.tryLoc===t){var o=r.completion;if("throw"===o.type){var n=o.arg;k(r)}return n}}throw new Error("illegal catch attempt")},delegateYield:function(t,e,r){return this.delegate={iterator:O(t),resultName:e,nextLoc:r},"next"===this.method&&(this.arg=void 0),f}},t}function M(t,e,r,o,n,a,i){try{var s=t[a](i),c=s.value}catch(t){return void r(t)}s.done?e(c):Promise.resolve(c).then(o,n)}function Y(t){return function(){var e=this,r=arguments;return new Promise((function(o,n){var a=t.apply(e,r);function i(t){M(a,o,n,i,s,"next",t)}function s(t){M(a,o,n,i,s,"throw",t)}i(void 0)}))}}var H={props:{apiResource:{type:String}},data:function(){return{tabId:1,metaService:"getMetaCRUDPrecalificacion",meta:[],saving:!1,item:null,action:"create",form:new Form({id:null,solicitud_id:null,tiempo:null,permanencia_id:3,fecha_habilitacion:null,motivo:null,precalificacion_id:1})}},computed:{readonly:function(){return"delete"===this.action||"show"===this.action}},mounted:function(){this.getMeta()},methods:{cleanForm:function(){this.form.clear(),this.form.reset()},openForm:function(t){var e=this;return Y(A().mark((function r(){return A().wrap((function(r){for(;;)switch(r.prev=r.next){case 0:e.form.clear(),e.form.reset(),e.action=t.action,e.loadData(t);case 4:case"end":return r.stop()}}),r)})))()},loadData:function(t){var e=t.item;e&&(this.form.solicitud_id=e.id,e.precalificacionDetalle&&(this.item=e.precalificacionDetalle,this.form.fill(this.item)))},getMeta:function(){var t=this;return Y(A().mark((function e(){var r,o,n;return A().wrap((function(e){for(;;)switch(e.prev=e.next){case 0:if(t.metaService){e.next=2;break}return e.abrupt("return");case 2:return e.prev=2,r={service:t.metaService},e.next=6,t.form.get("/bancosangre/common",{params:r});case 6:o=e.sent,n=o.data,t.meta=n,e.next=14;break;case 11:e.prev=11,e.t0=e.catch(2),Toastr.error(params.service);case 14:case"end":return e.stop()}}),e,null,[[2,11]])})))()},submit:function(t){var e=this;return Y(A().mark((function t(){var r,o,n;return A().wrap((function(t){for(;;)switch(t.prev=t.next){case 0:if(r=!1,t.prev=1,e.saving=!0,"delete"!==e.action||confirm("¿Realmente desea eliminar el registro?")){t.next=5;break}return t.abrupt("return");case 5:return t.next=7,e.form.req("/".concat(e.apiResource),e.action);case 7:o=t.sent,n=o.data,e.loadData({item:n}),"create"===e.action&&Toastr.success("registro creado!"),"edit"===e.action&&Toastr.success("registro actualizado!"),"delete"===e.action&&Toastr.success("registro eliminado!"),e.$emit("submited",n),r=!0,"edit"!==e.action&&e.cleanForm(),t.next=21;break;case 18:t.prev=18,t.t0=t.catch(1),e.$store.dispatch("SHOW_ERROR",t.t0);case 21:return t.prev=21,e.saving=!1,t.finish(21);case 24:return t.abrupt("return",r);case 25:case"end":return t.stop()}}),t,null,[[1,18,21,24]])})))()},clcFechaHabili:function(){var t="days";if(this.form.tiempo){switch(this.form.permanencia_id){case 1:t="years";break;case 2:t="months";break;default:t="days"}this.form.fecha_habilitacion=Moment().add(this.form.tiempo,t).format("YYYY-MM-DD")}}}},U=Object(s.a)(H,(function(){var t=this,e=t._self._c;return e("v-container",[e("div",{staticClass:"row"},[e("div",{staticClass:"col-12"},[e("v-select",{attrs:{"hide-details":"auto",outlined:"",dense:"",items:t.meta.precalificaciones,label:"PRECALIFICACIÓN",error:t.form.errors.has("precalificacion_id"),"error-messages":t.form.errors.get("precalificacion_id")},model:{value:t.form.precalificacion_id,callback:function(e){t.$set(t.form,"precalificacion_id",e)},expression:"form.precalificacion_id"}})],1),t._v(" "),3==t.form.precalificacion_id?[e("div",{staticClass:"col-lg-3 col-md-3"},[e("v-select",{attrs:{"hide-details":"auto",outlined:"",dense:"",items:t.meta.permanencias,label:"PERMANENCIA"},on:{change:function(e){return t.clcFechaHabili()}},model:{value:t.form.permanencia_id,callback:function(e){t.$set(t.form,"permanencia_id",e)},expression:"form.permanencia_id"}})],1),t._v(" "),e("div",{staticClass:"col-lg-3 col-md-3"},[e("v-text-field",{attrs:{dense:"",outlined:"","hide-details":"auto",label:"TIEMPO",error:t.form.errors.has("tiempo"),"error-messages":t.form.errors.get("tiempo")},on:{keyup:function(e){return t.clcFechaHabili()}},model:{value:t.form.tiempo,callback:function(e){t.$set(t.form,"tiempo",e)},expression:"form.tiempo"}})],1),t._v(" "),e("div",{staticClass:"col-lg-6 col-md-6"},[e("v-text-field",{attrs:{dense:"",outlined:"","hide-details":"auto",type:"date",label:"FECHA QUE PUEDE RETOMAR",readonly:"",error:t.form.errors.has("fecha_habilitacion"),"error-messages":t.form.errors.get("fecha_habilitacion")},model:{value:t.form.fecha_habilitacion,callback:function(e){t.$set(t.form,"fecha_habilitacion",e)},expression:"form.fecha_habilitacion"}})],1)]:t._e(),t._v(" "),[1,2].includes(t.form.precalificacion_id)?t._e():[e("div",{staticClass:"col-12"},[e("v-textarea",{attrs:{dense:"",outlined:"","hide-details":"auto",rows:"2",label:"MOTIVOS",error:t.form.errors.has("motivo"),"error-messages":t.form.errors.get("motivo")},model:{value:t.form.motivo,callback:function(e){t.$set(t.form,"motivo",e)},expression:"form.motivo"}})],1)]],2)])}),[],!1,null,null,null).exports;function V(t){return(V="function"==typeof Symbol&&"symbol"==typeof Symbol.iterator?function(t){return typeof t}:function(t){return t&&"function"==typeof Symbol&&t.constructor===Symbol&&t!==Symbol.prototype?"symbol":typeof t})(t)}function q(){q=function(){return t};var t={},e=Object.prototype,r=e.hasOwnProperty,o=Object.defineProperty||function(t,e,r){t[e]=r.value},n="function"==typeof Symbol?Symbol:{},a=n.iterator||"@@iterator",i=n.asyncIterator||"@@asyncIterator",s=n.toStringTag||"@@toStringTag";function c(t,e,r){return Object.defineProperty(t,e,{value:r,enumerable:!0,configurable:!0,writable:!0}),t[e]}try{c({},"")}catch(t){c=function(t,e,r){return t[e]=r}}function l(t,e,r,n){var a=e&&e.prototype instanceof d?e:d,i=Object.create(a.prototype),s=new L(n||[]);return o(i,"_invoke",{value:w(t,r,s)}),i}function u(t,e,r){try{return{type:"normal",arg:t.call(e,r)}}catch(t){return{type:"throw",arg:t}}}t.wrap=l;var f={};function d(){}function p(){}function m(){}var h={};c(h,a,(function(){return this}));var v=Object.getPrototypeOf,y=v&&v(v(O([])));y&&y!==e&&r.call(y,a)&&(h=y);var g=m.prototype=d.prototype=Object.create(h);function b(t){["next","throw","return"].forEach((function(e){c(t,e,(function(t){return this._invoke(e,t)}))}))}function x(t,e){var n;o(this,"_invoke",{value:function(o,a){function i(){return new e((function(n,i){!function o(n,a,i,s){var c=u(t[n],t,a);if("throw"!==c.type){var l=c.arg,f=l.value;return f&&"object"==V(f)&&r.call(f,"__await")?e.resolve(f.__await).then((function(t){o("next",t,i,s)}),(function(t){o("throw",t,i,s)})):e.resolve(f).then((function(t){l.value=t,i(l)}),(function(t){return o("throw",t,i,s)}))}s(c.arg)}(o,a,n,i)}))}return n=n?n.then(i,i):i()}})}function w(t,e,r){var o="suspendedStart";return function(n,a){if("executing"===o)throw new Error("Generator is already running");if("completed"===o){if("throw"===n)throw a;return S()}for(r.method=n,r.arg=a;;){var i=r.delegate;if(i){var s=_(i,r);if(s){if(s===f)continue;return s}}if("next"===r.method)r.sent=r._sent=r.arg;else if("throw"===r.method){if("suspendedStart"===o)throw o="completed",r.arg;r.dispatchException(r.arg)}else"return"===r.method&&r.abrupt("return",r.arg);o="executing";var c=u(t,e,r);if("normal"===c.type){if(o=r.done?"completed":"suspendedYield",c.arg===f)continue;return{value:c.arg,done:r.done}}"throw"===c.type&&(o="completed",r.method="throw",r.arg=c.arg)}}}function _(t,e){var r=e.method,o=t.iterator[r];if(void 0===o)return e.delegate=null,"throw"===r&&t.iterator.return&&(e.method="return",e.arg=void 0,_(t,e),"throw"===e.method)||"return"!==r&&(e.method="throw",e.arg=new TypeError("The iterator does not provide a '"+r+"' method")),f;var n=u(o,t.iterator,e.arg);if("throw"===n.type)return e.method="throw",e.arg=n.arg,e.delegate=null,f;var a=n.arg;return a?a.done?(e[t.resultName]=a.value,e.next=t.nextLoc,"return"!==e.method&&(e.method="next",e.arg=void 0),e.delegate=null,f):a:(e.method="throw",e.arg=new TypeError("iterator result is not an object"),e.delegate=null,f)}function E(t){var e={tryLoc:t[0]};1 in t&&(e.catchLoc=t[1]),2 in t&&(e.finallyLoc=t[2],e.afterLoc=t[3]),this.tryEntries.push(e)}function k(t){var e=t.completion||{};e.type="normal",delete e.arg,t.completion=e}function L(t){this.tryEntries=[{tryLoc:"root"}],t.forEach(E,this),this.reset(!0)}function O(t){if(t){var e=t[a];if(e)return e.call(t);if("function"==typeof t.next)return t;if(!isNaN(t.length)){var o=-1,n=function e(){for(;++o<t.length;)if(r.call(t,o))return e.value=t[o],e.done=!1,e;return e.value=void 0,e.done=!0,e};return n.next=n}}return{next:S}}function S(){return{value:void 0,done:!0}}return p.prototype=m,o(g,"constructor",{value:m,configurable:!0}),o(m,"constructor",{value:p,configurable:!0}),p.displayName=c(m,s,"GeneratorFunction"),t.isGeneratorFunction=function(t){var e="function"==typeof t&&t.constructor;return!!e&&(e===p||"GeneratorFunction"===(e.displayName||e.name))},t.mark=function(t){return Object.setPrototypeOf?Object.setPrototypeOf(t,m):(t.__proto__=m,c(t,s,"GeneratorFunction")),t.prototype=Object.create(g),t},t.awrap=function(t){return{__await:t}},b(x.prototype),c(x.prototype,i,(function(){return this})),t.AsyncIterator=x,t.async=function(e,r,o,n,a){void 0===a&&(a=Promise);var i=new x(l(e,r,o,n),a);return t.isGeneratorFunction(r)?i:i.next().then((function(t){return t.done?t.value:i.next()}))},b(g),c(g,s,"Generator"),c(g,a,(function(){return this})),c(g,"toString",(function(){return"[object Generator]"})),t.keys=function(t){var e=Object(t),r=[];for(var o in e)r.push(o);return r.reverse(),function t(){for(;r.length;){var o=r.pop();if(o in e)return t.value=o,t.done=!1,t}return t.done=!0,t}},t.values=O,L.prototype={constructor:L,reset:function(t){if(this.prev=0,this.next=0,this.sent=this._sent=void 0,this.done=!1,this.delegate=null,this.method="next",this.arg=void 0,this.tryEntries.forEach(k),!t)for(var e in this)"t"===e.charAt(0)&&r.call(this,e)&&!isNaN(+e.slice(1))&&(this[e]=void 0)},stop:function(){this.done=!0;var t=this.tryEntries[0].completion;if("throw"===t.type)throw t.arg;return this.rval},dispatchException:function(t){if(this.done)throw t;var e=this;function o(r,o){return i.type="throw",i.arg=t,e.next=r,o&&(e.method="next",e.arg=void 0),!!o}for(var n=this.tryEntries.length-1;n>=0;--n){var a=this.tryEntries[n],i=a.completion;if("root"===a.tryLoc)return o("end");if(a.tryLoc<=this.prev){var s=r.call(a,"catchLoc"),c=r.call(a,"finallyLoc");if(s&&c){if(this.prev<a.catchLoc)return o(a.catchLoc,!0);if(this.prev<a.finallyLoc)return o(a.finallyLoc)}else if(s){if(this.prev<a.catchLoc)return o(a.catchLoc,!0)}else{if(!c)throw new Error("try statement without catch or finally");if(this.prev<a.finallyLoc)return o(a.finallyLoc)}}}},abrupt:function(t,e){for(var o=this.tryEntries.length-1;o>=0;--o){var n=this.tryEntries[o];if(n.tryLoc<=this.prev&&r.call(n,"finallyLoc")&&this.prev<n.finallyLoc){var a=n;break}}a&&("break"===t||"continue"===t)&&a.tryLoc<=e&&e<=a.finallyLoc&&(a=null);var i=a?a.completion:{};return i.type=t,i.arg=e,a?(this.method="next",this.next=a.finallyLoc,f):this.complete(i)},complete:function(t,e){if("throw"===t.type)throw t.arg;return"break"===t.type||"continue"===t.type?this.next=t.arg:"return"===t.type?(this.rval=this.arg=t.arg,this.method="return",this.next="end"):"normal"===t.type&&e&&(this.next=e),f},finish:function(t){for(var e=this.tryEntries.length-1;e>=0;--e){var r=this.tryEntries[e];if(r.finallyLoc===t)return this.complete(r.completion,r.afterLoc),k(r),f}},catch:function(t){for(var e=this.tryEntries.length-1;e>=0;--e){var r=this.tryEntries[e];if(r.tryLoc===t){var o=r.completion;if("throw"===o.type){var n=o.arg;k(r)}return n}}throw new Error("illegal catch attempt")},delegateYield:function(t,e,r){return this.delegate={iterator:O(t),resultName:e,nextLoc:r},"next"===this.method&&(this.arg=void 0),f}},t}function W(t,e,r,o,n,a,i){try{var s=t[a](i),c=s.value}catch(t){return void r(t)}s.done?e(c):Promise.resolve(c).then(o,n)}function J(t){return function(){var e=this,r=arguments;return new Promise((function(o,n){var a=t.apply(e,r);function i(t){W(a,o,n,i,s,"next",t)}function s(t){W(a,o,n,i,s,"throw",t)}i(void 0)}))}}function z(t,e){var r=Object.keys(t);if(Object.getOwnPropertySymbols){var o=Object.getOwnPropertySymbols(t);e&&(o=o.filter((function(e){return Object.getOwnPropertyDescriptor(t,e).enumerable}))),r.push.apply(r,o)}return r}function B(t){for(var e=1;e<arguments.length;e++){var r=null!=arguments[e]?arguments[e]:{};e%2?z(Object(r),!0).forEach((function(e){K(t,e,r[e])})):Object.getOwnPropertyDescriptors?Object.defineProperties(t,Object.getOwnPropertyDescriptors(r)):z(Object(r)).forEach((function(e){Object.defineProperty(t,e,Object.getOwnPropertyDescriptor(r,e))}))}return t}function K(t,e,r){return(e=function(t){var e=function(t,e){if("object"!==V(t)||null===t)return t;var r=t[Symbol.toPrimitive];if(void 0!==r){var o=r.call(t,e||"default");if("object"!==V(o))return o;throw new TypeError("@@toPrimitive must return a primitive value.")}return("string"===e?String:Number)(t)}(t,"string");return"symbol"===V(e)?e:String(e)}(e))in t?Object.defineProperty(t,e,{value:r,enumerable:!0,configurable:!0,writable:!0}):t[e]=r,t}var Q={props:{apiResource:{type:String}},components:{FormItemPostulante:g,FormItemExamenFisico:D,FormItemCuestExam:$,FormItemPrecalificacion:U,FormItemExamenLab:k},data:function(){return{icon:"mdi-clipboard-list",title:"SELECCIÓN DEL DONANTE",dialog:!1,dialogWidth:"60rem",metaService:"getMetaCRUDDonacion",meta:[],loading:!1,saving:!1,item:null,action:"create",tab:0,references:["frmItemPost","frmItemExamPreDon","frmItemExamFis","frmItemCuestionario","frmItemPrecal"]}},computed:{disableExamenTab:function(){return!this.item},disableProtSelTab:function(){var t=!1;return this.item&&2==this.item.estadoexamenfisico_id&&(t=!0),"create"==this.action||!t}},watch:{tab:function(t,e){var r=this;this.$nextTick((function(){var t=r.$refs[r.references[r.tab]];t.openForm({action:r.action,item:r.item})}))}},methods:B(B({},Object(l.b)({SET_FORM:"bs/seleccion/FILL_DATA"})),{},{print:function(t){console.log(t)},closeForm:function(){this.dialog=!1,this.item=null,this.$refs.frmItemPost.cleanForm(),this.tab=0},openForm:function(t){var e=this;return J(q().mark((function r(){var o;return q().wrap((function(r){for(;;)switch(r.prev=r.next){case 0:return e.dialog=!0,e.action=t.action,r.next=4,e.find(null===(o=t.item)||void 0===o?void 0:o.id);case 4:return e.item=r.sent,t.tab&&(e.tab=t.tab),r.next=8,e.$nextTick();case 8:e.$refs[e.references[e.tab]].openForm(t);case 9:case"end":return r.stop()}}),r)})))()},submit:function(t){var e=this;return J(q().mark((function t(){return q().wrap((function(t){for(;;)switch(t.prev=t.next){case 0:return e.saving=!0,t.next=3,e.$refs[e.references[e.tab]].submit();case 3:t.sent,e.saving=!1;case 5:case"end":return t.stop()}}),t)})))()},preSubmit:function(t){this.item=t,this.action="edit",this.$emit("submited")},find:function(t){var e=this;return J(q().mark((function r(){var o,n;return q().wrap((function(r){for(;;)switch(r.prev=r.next){case 0:if(t){r.next=2;break}return r.abrupt("return");case 2:return r.prev=2,r.next=5,axios.get("/".concat(e.apiResource,"/seleccion/").concat(t));case 5:return o=r.sent,n=o.data,e.item=n,r.abrupt("return",n);case 11:r.prev=11,r.t0=r.catch(2),e.$store.dispatch("SHOW_ERROR",r.t0);case 14:case"end":return r.stop()}}),r,null,[[2,11]])})))()}})},X=Object(s.a)(Q,(function(){var t=this,e=t._self._c;return e("CResourceFormV2",{attrs:{icon:t.icon,title:t.title,dialogWidth:t.dialogWidth,loading:t.loading,saving:t.saving,dialog:t.dialog,action:t.action},on:{"click-close":function(e){return t.closeForm()},"click-submit":t.submit},scopedSlots:t._u([{key:"titleappend",fn:function(){return[e("v-card",{attrs:{elevation:"0"}},[e("v-tabs",{attrs:{dense:"","next-icon":"mdi-arrow-right-bold-box-outline","prev-icon":"mdi-arrow-left-bold-box-outline","show-arrows":""},model:{value:t.tab,callback:function(e){t.tab=e},expression:"tab"}},[e("v-tab",[t._v("DATOS PERSONALES")]),t._v(" "),e("v-tab",{attrs:{disabled:t.disableExamenTab}},[t._v("PRUEBAS PRE-DONACIÓN")]),t._v(" "),e("v-tab",{attrs:{disabled:t.disableExamenTab}},[t._v("EXAMEN FISICO")]),t._v(" "),e("v-tab",{attrs:{disabled:t.disableProtSelTab}},[t._v("CUESTIONARIO")]),t._v(" "),e("v-tab",{attrs:{disabled:t.disableProtSelTab}},[t._v("PRECALIFICACION")])],1)],1)]},proxy:!0},{key:"body",fn:function(){return[e("FormItemPostulante",{directives:[{name:"show",rawName:"v-show",value:0==t.tab,expression:"tab == 0"}],ref:"frmItemPost",attrs:{apiResource:"".concat(t.apiResource,"/seleccion"),item:t.item,action:t.action},on:{submited:t.preSubmit}}),t._v(" "),e("FormItemExamenLab",{directives:[{name:"show",rawName:"v-show",value:1==t.tab,expression:"tab == 1"}],ref:"frmItemExamPreDon",attrs:{apiResource:"".concat(t.apiResource,"/examen-pre-donacion")},on:{submited:t.preSubmit}}),t._v(" "),e("FormItemExamenFisico",{directives:[{name:"show",rawName:"v-show",value:2==t.tab,expression:"tab == 2"}],ref:"frmItemExamFis",attrs:{apiResource:"".concat(t.apiResource,"/examenfisico")},on:{submited:t.preSubmit}}),t._v(" "),e("FormItemCuestExam",{directives:[{name:"show",rawName:"v-show",value:3==t.tab,expression:"tab == 3"}],ref:"frmItemCuestionario",attrs:{apiResource:"".concat(t.apiResource,"/cuestionario")},on:{submited:t.preSubmit}}),t._v(" "),e("FormItemPrecalificacion",{directives:[{name:"show",rawName:"v-show",value:4==t.tab,expression:"tab == 4"}],ref:"frmItemPrecal",attrs:{apiResource:"".concat(t.apiResource,"/precalificacion")},on:{submited:t.preSubmit}})]},proxy:!0}])})}),[],!1,null,null,null);e.default=X.exports},w9KK:function(t,e,r){(t.exports=r("I1BE")(!1)).push([t.i,"td[data-v-482987ed]{color:#000;font-family:Helvetica,Arial,sans-serif}.custom-switch[data-v-482987ed] .v-input--selection-controls__ripple,.custom-switch[data-v-482987ed] .v-label{margin:0!important}",""])}}]);
>>>>>>> a464c5681211d6c10d9360fd4d1d6cb2e7bd957c
