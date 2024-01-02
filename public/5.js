(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[5],{

<<<<<<< HEAD
/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=script&lang=js&":
/*!****************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=script&lang=js& ***!
  \****************************************************************************************************************************************************************************************************/
=======
/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=script&lang=js&":
/*!************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=script&lang=js& ***!
  \************************************************************************************************************************************************************************************************************/
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
<<<<<<< HEAD
/* harmony default export */ __webpack_exports__["default"] = ({
  name: "FormPatologiaClinica",
  props: {
    showModal: {
      type: Boolean,
      "default": false
=======
function _typeof(o) { "@babel/helpers - typeof"; return _typeof = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function (o) { return typeof o; } : function (o) { return o && "function" == typeof Symbol && o.constructor === Symbol && o !== Symbol.prototype ? "symbol" : typeof o; }, _typeof(o); }
function _regeneratorRuntime() { "use strict"; /*! regenerator-runtime -- Copyright (c) 2014-present, Facebook, Inc. -- license (MIT): https://github.com/facebook/regenerator/blob/main/LICENSE */ _regeneratorRuntime = function _regeneratorRuntime() { return e; }; var t, e = {}, r = Object.prototype, n = r.hasOwnProperty, o = Object.defineProperty || function (t, e, r) { t[e] = r.value; }, i = "function" == typeof Symbol ? Symbol : {}, a = i.iterator || "@@iterator", c = i.asyncIterator || "@@asyncIterator", u = i.toStringTag || "@@toStringTag"; function define(t, e, r) { return Object.defineProperty(t, e, { value: r, enumerable: !0, configurable: !0, writable: !0 }), t[e]; } try { define({}, ""); } catch (t) { define = function define(t, e, r) { return t[e] = r; }; } function wrap(t, e, r, n) { var i = e && e.prototype instanceof Generator ? e : Generator, a = Object.create(i.prototype), c = new Context(n || []); return o(a, "_invoke", { value: makeInvokeMethod(t, r, c) }), a; } function tryCatch(t, e, r) { try { return { type: "normal", arg: t.call(e, r) }; } catch (t) { return { type: "throw", arg: t }; } } e.wrap = wrap; var h = "suspendedStart", l = "suspendedYield", f = "executing", s = "completed", y = {}; function Generator() {} function GeneratorFunction() {} function GeneratorFunctionPrototype() {} var p = {}; define(p, a, function () { return this; }); var d = Object.getPrototypeOf, v = d && d(d(values([]))); v && v !== r && n.call(v, a) && (p = v); var g = GeneratorFunctionPrototype.prototype = Generator.prototype = Object.create(p); function defineIteratorMethods(t) { ["next", "throw", "return"].forEach(function (e) { define(t, e, function (t) { return this._invoke(e, t); }); }); } function AsyncIterator(t, e) { function invoke(r, o, i, a) { var c = tryCatch(t[r], t, o); if ("throw" !== c.type) { var u = c.arg, h = u.value; return h && "object" == _typeof(h) && n.call(h, "__await") ? e.resolve(h.__await).then(function (t) { invoke("next", t, i, a); }, function (t) { invoke("throw", t, i, a); }) : e.resolve(h).then(function (t) { u.value = t, i(u); }, function (t) { return invoke("throw", t, i, a); }); } a(c.arg); } var r; o(this, "_invoke", { value: function value(t, n) { function callInvokeWithMethodAndArg() { return new e(function (e, r) { invoke(t, n, e, r); }); } return r = r ? r.then(callInvokeWithMethodAndArg, callInvokeWithMethodAndArg) : callInvokeWithMethodAndArg(); } }); } function makeInvokeMethod(e, r, n) { var o = h; return function (i, a) { if (o === f) throw new Error("Generator is already running"); if (o === s) { if ("throw" === i) throw a; return { value: t, done: !0 }; } for (n.method = i, n.arg = a;;) { var c = n.delegate; if (c) { var u = maybeInvokeDelegate(c, n); if (u) { if (u === y) continue; return u; } } if ("next" === n.method) n.sent = n._sent = n.arg;else if ("throw" === n.method) { if (o === h) throw o = s, n.arg; n.dispatchException(n.arg); } else "return" === n.method && n.abrupt("return", n.arg); o = f; var p = tryCatch(e, r, n); if ("normal" === p.type) { if (o = n.done ? s : l, p.arg === y) continue; return { value: p.arg, done: n.done }; } "throw" === p.type && (o = s, n.method = "throw", n.arg = p.arg); } }; } function maybeInvokeDelegate(e, r) { var n = r.method, o = e.iterator[n]; if (o === t) return r.delegate = null, "throw" === n && e.iterator["return"] && (r.method = "return", r.arg = t, maybeInvokeDelegate(e, r), "throw" === r.method) || "return" !== n && (r.method = "throw", r.arg = new TypeError("The iterator does not provide a '" + n + "' method")), y; var i = tryCatch(o, e.iterator, r.arg); if ("throw" === i.type) return r.method = "throw", r.arg = i.arg, r.delegate = null, y; var a = i.arg; return a ? a.done ? (r[e.resultName] = a.value, r.next = e.nextLoc, "return" !== r.method && (r.method = "next", r.arg = t), r.delegate = null, y) : a : (r.method = "throw", r.arg = new TypeError("iterator result is not an object"), r.delegate = null, y); } function pushTryEntry(t) { var e = { tryLoc: t[0] }; 1 in t && (e.catchLoc = t[1]), 2 in t && (e.finallyLoc = t[2], e.afterLoc = t[3]), this.tryEntries.push(e); } function resetTryEntry(t) { var e = t.completion || {}; e.type = "normal", delete e.arg, t.completion = e; } function Context(t) { this.tryEntries = [{ tryLoc: "root" }], t.forEach(pushTryEntry, this), this.reset(!0); } function values(e) { if (e || "" === e) { var r = e[a]; if (r) return r.call(e); if ("function" == typeof e.next) return e; if (!isNaN(e.length)) { var o = -1, i = function next() { for (; ++o < e.length;) if (n.call(e, o)) return next.value = e[o], next.done = !1, next; return next.value = t, next.done = !0, next; }; return i.next = i; } } throw new TypeError(_typeof(e) + " is not iterable"); } return GeneratorFunction.prototype = GeneratorFunctionPrototype, o(g, "constructor", { value: GeneratorFunctionPrototype, configurable: !0 }), o(GeneratorFunctionPrototype, "constructor", { value: GeneratorFunction, configurable: !0 }), GeneratorFunction.displayName = define(GeneratorFunctionPrototype, u, "GeneratorFunction"), e.isGeneratorFunction = function (t) { var e = "function" == typeof t && t.constructor; return !!e && (e === GeneratorFunction || "GeneratorFunction" === (e.displayName || e.name)); }, e.mark = function (t) { return Object.setPrototypeOf ? Object.setPrototypeOf(t, GeneratorFunctionPrototype) : (t.__proto__ = GeneratorFunctionPrototype, define(t, u, "GeneratorFunction")), t.prototype = Object.create(g), t; }, e.awrap = function (t) { return { __await: t }; }, defineIteratorMethods(AsyncIterator.prototype), define(AsyncIterator.prototype, c, function () { return this; }), e.AsyncIterator = AsyncIterator, e.async = function (t, r, n, o, i) { void 0 === i && (i = Promise); var a = new AsyncIterator(wrap(t, r, n, o), i); return e.isGeneratorFunction(r) ? a : a.next().then(function (t) { return t.done ? t.value : a.next(); }); }, defineIteratorMethods(g), define(g, u, "Generator"), define(g, a, function () { return this; }), define(g, "toString", function () { return "[object Generator]"; }), e.keys = function (t) { var e = Object(t), r = []; for (var n in e) r.push(n); return r.reverse(), function next() { for (; r.length;) { var t = r.pop(); if (t in e) return next.value = t, next.done = !1, next; } return next.done = !0, next; }; }, e.values = values, Context.prototype = { constructor: Context, reset: function reset(e) { if (this.prev = 0, this.next = 0, this.sent = this._sent = t, this.done = !1, this.delegate = null, this.method = "next", this.arg = t, this.tryEntries.forEach(resetTryEntry), !e) for (var r in this) "t" === r.charAt(0) && n.call(this, r) && !isNaN(+r.slice(1)) && (this[r] = t); }, stop: function stop() { this.done = !0; var t = this.tryEntries[0].completion; if ("throw" === t.type) throw t.arg; return this.rval; }, dispatchException: function dispatchException(e) { if (this.done) throw e; var r = this; function handle(n, o) { return a.type = "throw", a.arg = e, r.next = n, o && (r.method = "next", r.arg = t), !!o; } for (var o = this.tryEntries.length - 1; o >= 0; --o) { var i = this.tryEntries[o], a = i.completion; if ("root" === i.tryLoc) return handle("end"); if (i.tryLoc <= this.prev) { var c = n.call(i, "catchLoc"), u = n.call(i, "finallyLoc"); if (c && u) { if (this.prev < i.catchLoc) return handle(i.catchLoc, !0); if (this.prev < i.finallyLoc) return handle(i.finallyLoc); } else if (c) { if (this.prev < i.catchLoc) return handle(i.catchLoc, !0); } else { if (!u) throw new Error("try statement without catch or finally"); if (this.prev < i.finallyLoc) return handle(i.finallyLoc); } } } }, abrupt: function abrupt(t, e) { for (var r = this.tryEntries.length - 1; r >= 0; --r) { var o = this.tryEntries[r]; if (o.tryLoc <= this.prev && n.call(o, "finallyLoc") && this.prev < o.finallyLoc) { var i = o; break; } } i && ("break" === t || "continue" === t) && i.tryLoc <= e && e <= i.finallyLoc && (i = null); var a = i ? i.completion : {}; return a.type = t, a.arg = e, i ? (this.method = "next", this.next = i.finallyLoc, y) : this.complete(a); }, complete: function complete(t, e) { if ("throw" === t.type) throw t.arg; return "break" === t.type || "continue" === t.type ? this.next = t.arg : "return" === t.type ? (this.rval = this.arg = t.arg, this.method = "return", this.next = "end") : "normal" === t.type && e && (this.next = e), y; }, finish: function finish(t) { for (var e = this.tryEntries.length - 1; e >= 0; --e) { var r = this.tryEntries[e]; if (r.finallyLoc === t) return this.complete(r.completion, r.afterLoc), resetTryEntry(r), y; } }, "catch": function _catch(t) { for (var e = this.tryEntries.length - 1; e >= 0; --e) { var r = this.tryEntries[e]; if (r.tryLoc === t) { var n = r.completion; if ("throw" === n.type) { var o = n.arg; resetTryEntry(r); } return o; } } throw new Error("illegal catch attempt"); }, delegateYield: function delegateYield(e, r, n) { return this.delegate = { iterator: values(e), resultName: r, nextLoc: n }, "next" === this.method && (this.arg = t), y; } }, e; }
function asyncGeneratorStep(gen, resolve, reject, _next, _throw, key, arg) { try { var info = gen[key](arg); var value = info.value; } catch (error) { reject(error); return; } if (info.done) { resolve(value); } else { Promise.resolve(value).then(_next, _throw); } }
function _asyncToGenerator(fn) { return function () { var self = this, args = arguments; return new Promise(function (resolve, reject) { var gen = fn.apply(self, args); function _next(value) { asyncGeneratorStep(gen, resolve, reject, _next, _throw, "next", value); } function _throw(err) { asyncGeneratorStep(gen, resolve, reject, _next, _throw, "throw", err); } _next(undefined); }); }; }
/* harmony default export */ __webpack_exports__["default"] = ({
  props: {
    examenes: {
      type: Object / Array
    },
    Paciente: {
      type: Object / Array
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1
    },
    action: {
      type: String
    },
<<<<<<< HEAD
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
=======
    createdAt: {
      type: String
    },
    streamVal: {
      type: Object,
      required: true
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1
    }
  },
  data: function data() {
    return {
<<<<<<< HEAD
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
      loading: true,
      tiposMuestras: ["SUERO", "PLASMA", "SANGRE TOTAL", "ORINA", "LCR", "LIQUIDO PLEURAL", "LIQUIDO ASCITICO", "HECES", "SECRECION", "ESPUTO", "SEMEN", "RASPADO DE PIEL", "SECRECION FARINGEA", "SECRECION VAGINAL", "SECRECION DE HERIDA"],
      loadingValidar: false,
      loadingGuardar: false
    };
  },
  methods: {
    addDateNow: function addDateNow() {
      return Moment(new Date(this.createdAt)).format("YYYY-MM-DD");
    },
    addTimeNow: function addTimeNow(temp) {
      return Moment(new Date(this.createdAt)).format("HH:mm");
    },
    searchPreviousResul: function searchPreviousResul(input) {
      var _this = this;
      return _asyncToGenerator( /*#__PURE__*/_regeneratorRuntime().mark(function _callee() {
        var idPrueba;
        return _regeneratorRuntime().wrap(function _callee$(_context) {
          while (1) switch (_context.prev = _context.next) {
            case 0:
              idPrueba = input.IdPrueba;
              if (!(input.clave_p == null)) {
                _context.next = 3;
                break;
              }
              return _context.abrupt("return", true);
            case 3:
              if (!(input.previos_res != null)) {
                _context.next = 5;
                break;
              }
              return _context.abrupt("return", true);
            case 5:
              if (!input.in_sync) {
                _context.next = 7;
                break;
              }
              return _context.abrupt("return", true);
            case 7:
              _this.streamVal.total += 1;
              axios.get("/laboratorio/pruebas/resultados-previos?IdPrueba=".concat(idPrueba, "&clave_p=").concat(input.clave_p), {
                cancelToken: _this.streamVal.cancelToken.token
              }).then(function (_ref) {
                var data = _ref.data;
                input.in_sync = true;
                input.previos_res = data.respuesta;
                _this.streamVal.loaded += 1;
              });
            case 9:
            case "end":
              return _context.stop();
          }
        }, _callee);
      }))();
    },
    saveExamen: function saveExamen(examen) {
      var _this2 = this;
      this.loadingGuardar = true;
      //Empleado
      var id = this.$store.getters.GET_USER_ID;
      axios.post("/api/laboratorio/examen/completar", {
        examen: examen,
        IdEmpleado: id
      }).then(function (_ref2) {
        var data = _ref2.data;
        if (data.status == "200") {
          Toast.fire({
            icon: "success",
            title: data.message
          });
          /*
          window.history.length > 1
            ? this.$router.go(-1)
            : this.$router.push({ name: "laboratorio.orden.index" });*/
        } else {
          _this2.swalMessage(data.message);
        }
      })["catch"](function (error) {
        if (error.response) {
          Toast.fire({
            icon: "error",
            title: error.response.data.message
          });
          if (error.response.status == 422) {
            //console.log(errors);
            _this2.errors = error.response.data.errors;
          } else {
            _this2.close();
          }
        } else {
          _this2.verificarConexion(error);
        }
        // console.log(error.config);
      })["finally"](function () {
        _this2.loadingGuardar = false;
      });
    },
    validar: function validar(examen) {
      var _this3 = this;
      //Empleado
      var id = this.$store.getters.GET_USER_ID;
      Swal.fire({
        title: "Estas seguro?",
        text: "Una vez validado no se podrán modificar los resultados de este examen!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Si, validar examen!",
        cancelButtonText: "Cancelar"
      }).then(function (result) {
        if (result.isConfirmed) {
          _this3.loadingValidar = true;
          _this3.loadingGuardar = true;
          axios.post("/api/laboratorio/examen/completar", {
            examen: examen,
            IdEmpleado: id
          }).then(function (_ref3) {
            var data = _ref3.data;
            if (data.status == "200") {
              axios.post("/api/laboratorio/orden/examen/validar/".concat(examen.IdExamen), {
                IdEmpleado: id
              }).then(function (_ref4) {
                var data = _ref4.data;
                if (data.status == "200") {
                  Toast.fire({
                    icon: "success",
                    title: data.message
                  });
                  _this3.$emit("update:action", "valido");
                } else {
                  _this3.swalMessage(data.message);
                }
              })["catch"](function (error) {
                if (error.response) {
                  Toast.fire({
                    icon: "error",
                    title: error.response.data.message
                  });
                  if (error.response.status == 422) {
                    //console.log(errors);
                    _this3.errors = error.response.data.errors;
                  } else {
                    _this3.close();
                  }
                } else {
                  _this3.verificarConexion(error);
                }

                // console.log(error.config);
              })["finally"](function () {
                _this3.loadingValidar = false;
              });
            } else {
              _this3.swalMessage(data.message);
            }
          })["catch"](function (error) {
            if (error.response) {
              Toast.fire({
                icon: "error",
                title: error.response.data.message
              });
              if (error.response.status == 422) {
                //console.log(errors);
                _this3.errors = error.response.data.errors;
              } else {
                _this3.close();
              }
            } else {
              _this3.verificarConexion(error);
            }
            // console.log(error.config);
          })["finally"](function () {
            _this3.loadingGuardar = false;
          });
        }
      });
    },
    saveExamenAsync: function saveExamenAsync(examen) {
      var _this4 = this;
      return _asyncToGenerator( /*#__PURE__*/_regeneratorRuntime().mark(function _callee2() {
        var _state, id;
        return _regeneratorRuntime().wrap(function _callee2$(_context2) {
          while (1) switch (_context2.prev = _context2.next) {
            case 0:
              _state = false;
              _this4.loadingGuardar = true;
              //Empleado
              id = _this4.$store.getters.GET_USER_ID;
              axios.post("/api/laboratorio/examen/completar", {
                examen: examen,
                IdEmpleado: id,
                IdOrdenLaboratorio: _this4.IdOrdenLaboratorio
              }).then(function (_ref5) {
                var data = _ref5.data;
                if (data.status == "200") {
                  _state = true;
                } else {
                  _this4.swalMessage(data.message);
                }
              })["catch"](function (error) {
                if (error.response) {
                  Toast.fire({
                    icon: "error",
                    title: error.response.data.message
                  });
                  if (error.response.status == 422) {
                    //console.log(errors);
                    _this4.errors = error.response.data.errors;
                  } else {
                    _this4.close();
                  }
                } else {
                  _this4.verificarConexion(error);
                }
                // console.log(error.config);
              })["finally"](function () {
                _this4.loadingGuardar = false;
                return _state;
              });
            case 4:
            case "end":
              return _context2.stop();
          }
        }, _callee2);
      }))();
    },
    verificar: function verificar(examen) {
      var _this5 = this;
      return _asyncToGenerator( /*#__PURE__*/_regeneratorRuntime().mark(function _callee3() {
        var id;
        return _regeneratorRuntime().wrap(function _callee3$(_context3) {
          while (1) switch (_context3.prev = _context3.next) {
            case 0:
              //Empleado
              id = _this5.$store.getters.GET_USER_ID;
              _context3.next = 3;
              return _this5.saveExamenAsync(examen);
            case 3:
              _this5.loadingGuardar = true;
              axios.post("/api/laboratorio/orden/examen/verificar/".concat(examen.IdExamen), {
                IdEmpleado: id
              }).then(function (_ref6) {
                var data = _ref6.data;
                if (data.status == "200") {
                  Toast.fire({
                    icon: "success",
                    title: data.message
                  });
                  _this5.$emit("update:action", "valido");
                } else {
                  _this5.swalMessage(data.message);
                }
              })["catch"](function (error) {
                if (error.response) {
                  Toast.fire({
                    icon: "error",
                    title: error.response.data.message
                  });
                  if (error.response.status == 422) {
                    //console.log(errors);
                    _this5.errors = error.response.data.errors;
                  } else {
                    _this5.close();
                  }
                } else {
                  _this5.verificarConexion(error);
                }

                // console.log(error.config);
              })["finally"](function () {
                _this5.loadingValidar = false;
              });
            case 5:
            case "end":
              return _context3.stop();
          }
        }, _callee3);
      }))();
    },
    getValorReferencial: function getValorReferencial(item) {
      var tipoValorReferencial = item.TipoValorReferencial;
      var valorRef;
      switch (tipoValorReferencial) {
        case "rango":
          valorRef = "".concat(item.MinimoValorReferencial, " A ").concat(item.MaximoValorReferencial);
          return valorRef;
          break;
        case "menorQue":
          valorRef = "< ".concat(item.MaximoValorReferencial);
          return valorRef;
          break;
        case "mayorQue":
          valorRef = "".concat(item.MinimoValorReferencial, " <");
          return valorRef;
          break;
        default:
          return "";
          break;
      }
    },
    checkInput: function checkInput(item) {
      var _this6 = this;
      var color = "";
      var tieneValRef = item.TieneValorReferencial;
      var tipValRef = item.TipoValorReferencial;
      var tipCampo = item.TipoCampo;
      var result = item.Resultado;
      var min = item.MinimoValorReferencial;
      var max = item.MaximoValorReferencial;
      var tienevalRefDet = item.tiene_val_ref_det;
      var valRefDet = null;
      if (item.parentvalrefdet) {
        valRefDet = item.parentvalrefdet.val_ref_det;
      }
      if (tieneValRef) {
        if (result) {
          if (tipCampo === "number" && result.length > 0) {
            color = this.switchInput(tipValRef, result, min, max);
          }
        }
      }
      if (tienevalRefDet) {
        if (this.checkParentRef(item)) {
          if (result) {
            if (tipCampo === "number" && result.length > 0) {
              if (this.Paciente.categoria) {
                valRefDet.every(function (element) {
                  if (element.id === _this6.Paciente.categoria) {
                    color = _this6.switchInput(element.tipo, result, element.min, element.max);
                    return false;
                  }
                  if (element.id === _this6.Paciente.sexo) {
                    color = _this6.switchInput(element.tipo, result, element.min, element.max);
                    return false;
                  }
                  return true;
                });
              }
            }
          }
        }
      }
      return color;
    },
    switchInput: function switchInput(tipValRef, result, min, max) {
      var _cls = "";
      switch (tipValRef) {
        case "rango":
          if (parseFloat(result) < parseFloat(min)) {
            _cls = "indigo--text";
          }
          if (parseFloat(result) > parseFloat(max)) {
            _cls = "red--text";
          }
          break;
        case "menorQue":
          if (parseFloat(result) >= parseFloat(max)) {
            _cls = "red--text";
          }
          break;
        case "mayorQue":
          if (parseFloat(result) <= parseFloat(min)) {
            _cls = "indigo--text";
          }
          break;
        default:
          _cls = "";
          break;
      }
      return _cls;
    },
    checkParentRef: function checkParentRef(item) {
      var _state = false;
      if (item.parentvalrefdet) {
        if (item.parentvalrefdet.val_ref_det) {
          _state = true;
        }
      }
      return _state;
    },
    swalMessage: function swalMessage(message) {
      var title = arguments.length > 1 && arguments[1] !== undefined ? arguments[1] : "Advertencia!";
      var icon = arguments.length > 2 && arguments[2] !== undefined ? arguments[2] : "warning";
      Swal.fire({
        title: title,
        text: message,
        icon: icon,
        confirmButtonText: "Ok"
      });
    },
    deshabilitarInput: function deshabilitarInput(input, examen) {
      var _state = false;
      if (examen.empleado_valido != null) {
        _state = true;
      } else {
        _state = false;
      }
      if (this.cargos("Respons.Laboratorio")) {
        _state = false;
      }
      return _state;
    },
    formatearFechaHora: function formatearFechaHora(_ref7) {
      var FechaValidacion = _ref7.FechaValidacion,
        HoraValidacion = _ref7.HoraValidacion;
      return "".concat(FechaValidacion, " ").concat(HoraValidacion.slice(0, 8));
    },
    verificarConexion: function verificarConexion(error) {
      var id = this.$store.getters.GET_USER_ID;
      var _texerror = JSON.stringify(error);
      var _index = _texerror.indexOf("Network Error");
      if (_index !== -1) {
        this.swalMessage("El sistema no pudo comunicarse con el servidor", "Error de conexion", "error");
        this.$store.dispatch("STORE_LOG", {
          accion: "error-conexion",
          tabla: null,
          id_referencia: null,
          detalle: {
            FechaHoraEvento: Moment().format("Y-M-D HH:mm:ss"),
            detalles: error
          },
          id_empleado: id
        });
      }
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1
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
/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=template&id=18c96816&scoped=true&":
/*!**********************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=template&id=18c96816&scoped=true& ***!
  \**********************************************************************************************************************************************************************************************************************************************************************************************/
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1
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
=======
  return _c("div", {
    staticClass: "row"
  }, _vm._l(_vm.examenes, function (subexamen, index_s) {
    return _c("div", {
      key: index_s,
      "class": subexamen.pruebas.divide().length > 1 ? "col-12" : "col-6"
    }, [_c("v-card", {
      key: index_s,
      staticClass: "mb-4",
      attrs: {
        elevation: "0",
        outlined: ""
      }
    }, [_c("v-card-title", [_vm._v(_vm._s(subexamen.Descripcion) + " ")]), _vm._v(" "), _c("v-card-title", [_c("v-row", [_c("v-col", {
      attrs: {
        cols: "auto"
      }
    }, [_c("v-text-field", {
      attrs: {
        disabled: _vm.deshabilitarInput(subexamen.HoraTomaPrueba, subexamen),
        name: "txtFecha",
        label: "FECHA DE TOMA DE MUESTRA",
        "hide-details": "",
        dense: "",
        outlined: "",
        type: "date",
        "append-outer-icon": "mdi-google-downasaur"
      },
      on: {
        "click:append-outer": function clickAppendOuter() {
          subexamen.FechaTomaPrueba = _vm.addDateNow();
        }
      },
      model: {
        value: subexamen.FechaTomaPrueba,
        callback: function callback($$v) {
          _vm.$set(subexamen, "FechaTomaPrueba", $$v);
        },
        expression: "subexamen.FechaTomaPrueba"
      }
    })], 1), _vm._v(" "), _c("v-col", {
      attrs: {
        cols: "auto"
      }
    }, [_c("div", {
      staticStyle: {
        width: "15rem"
      }
    }, [_c("v-text-field", {
      attrs: {
        type: "time",
        outlined: "",
        "hide-details": "",
        dense: "",
        disabled: _vm.deshabilitarInput(subexamen.HoraTomaPrueba, subexamen),
        label: "HORA DE TOMA DE MUESTRA",
        "append-outer-icon": "mdi-google-downasaur"
      },
      on: {
        "click:append-outer": function clickAppendOuter($event) {
          subexamen.HoraTomaPrueba = _vm.addTimeNow();
        }
      },
      model: {
        value: subexamen.HoraTomaPrueba,
        callback: function callback($$v) {
          _vm.$set(subexamen, "HoraTomaPrueba", $$v);
        },
        expression: "subexamen.HoraTomaPrueba"
      }
    })], 1)]), _vm._v(" "), _c("v-col", {
      attrs: {
        cols: "auto"
      }
    }, [_c("v-autocomplete", {
      attrs: {
        dense: "",
        "hide-details": "",
        outlined: "",
        disabled: _vm.deshabilitarInput(subexamen.TipoMuestra, subexamen),
        label: "TIPO DE MUESTRA",
        items: _vm.tiposMuestras,
        "auto-select-first": ""
      },
      model: {
        value: subexamen.TipoMuestra,
        callback: function callback($$v) {
          _vm.$set(subexamen, "TipoMuestra", $$v);
        },
        expression: "subexamen.TipoMuestra"
      }
    })], 1)], 1)], 1), _vm._v(" "), _c("v-card-text", [_c("table", {
      attrs: {
        width: "100%"
      }
    }, [_c("tr", _vm._l(subexamen.pruebas.divide(), function (col, index_col) {
      return _c("td", {
        key: index_col
      }, [_c("table", {
        attrs: {
          width: "100%"
        }
      }, [_c("thead", [_c("tr", [_c("th", {
        staticClass: "text-left"
      }, [_vm._v("Descripción")]), _vm._v(" "), _c("th", {
        staticClass: "text-left"
      }, [_vm._v("Resultado")]), _vm._v(" "), subexamen.clave_e == 10124 ? _c("th", {
        staticClass: "text-left",
        attrs: {
          width: "15%"
        }
      }, [_vm._v("\n                      MIC\n                    ")]) : _vm._e(), _vm._v(" "), _c("th", {
        staticClass: "text-left"
      }, [_vm._v("Resul. Previos")]), _vm._v(" "), _c("th", {
        staticClass: "text-left"
      }, [_vm._v("Val. Refer.")])])]), _vm._v(" "), _c("tbody", _vm._l(col, function (_input, index_in) {
        return _c("tr", {
          key: index_in,
          "class": _vm.checkInput(_input)
        }, [_c("td", [_c("div", {
          staticClass: "text-wrap",
          staticStyle: {
            width: "6rem",
            "font-size": "0.7rem"
          }
        }, [_vm._v("\n                        " + _vm._s(_input.Descripcion) + "\n                      ")])]), _vm._v(" "), _c("td", [_input.TipoCampo == "number" ? _c("v-text-field", {
          attrs: {
            type: "number",
            disabled: _vm.deshabilitarInput(_input.Resultado, subexamen),
            rules: [function (value) {
              return !!value || "requerido.";
            }]
          },
          model: {
            value: _input.Resultado,
            callback: function callback($$v) {
              _vm.$set(_input, "Resultado", $$v);
            },
            expression: "input.Resultado"
          }
        }) : _vm._e(), _vm._v(" "), _input.TipoCampo == "string" ? _c("v-text-field", {
          attrs: {
            type: "text",
            disabled: _vm.deshabilitarInput(_input.Resultado, subexamen),
            rules: [function (value) {
              return !!value || "requerido.";
            }]
          },
          model: {
            value: _input.Resultado,
            callback: function callback($$v) {
              _vm.$set(_input, "Resultado", $$v);
            },
            expression: "input.Resultado"
          }
        }) : _vm._e(), _vm._v(" "), _input.TipoCampo == "combo" ? _c("select", {
          directives: [{
            name: "model",
            rawName: "v-model",
            value: _input.Resultado,
            expression: "input.Resultado"
          }],
          staticClass: "custom-select",
          attrs: {
            disabled: _vm.deshabilitarInput(_input.Resultado, subexamen)
          },
          on: {
            change: function change($event) {
              var $$selectedVal = Array.prototype.filter.call($event.target.options, function (o) {
                return o.selected;
              }).map(function (o) {
                var val = "_value" in o ? o._value : o.value;
                return val;
              });
              _vm.$set(_input, "Resultado", $event.target.multiple ? $$selectedVal : $$selectedVal[0]);
            }
          }
        }, [_c("option", {
          attrs: {
            selected: "",
            value: ""
          }
        }, [_vm._v("\n                          Seleccione resultado...\n                        ")]), _vm._v(" "), _vm._l(_input.DatosCombo, function (value, index_val) {
          return _c("option", {
            key: index_val
          }, [_vm._v("\n                          " + _vm._s(value) + "\n                        ")]);
        })], 2) : _vm._e(), _vm._v(" "), _input.TipoCampo == "text" ? _c("textarea", {
          directives: [{
            name: "model",
            rawName: "v-model",
            value: _input.Resultado,
            expression: "input.Resultado"
          }],
          staticClass: "form-control",
          attrs: {
            rows: "6",
            disabled: _vm.deshabilitarInput(_input.Resultado, subexamen),
            placeholder: "Ingrese resultado",
            required: ""
          },
          domProps: {
            value: _input.Resultado
          },
          on: {
            input: function input($event) {
              if ($event.target.composing) return;
              _vm.$set(_input, "Resultado", $event.target.value);
            }
          }
        }) : _vm._e()], 1), _vm._v(" "), subexamen.clave_e == 10124 ? _c("td", [_c("input", {
          directives: [{
            name: "model",
            rawName: "v-model",
            value: _input.adicional,
            expression: "input.adicional"
          }],
          staticClass: "form-control",
          attrs: {
            disabled: _vm.deshabilitarInput(_input.Resultado, subexamen),
            type: "text"
          },
          domProps: {
            value: _input.adicional
          },
          on: {
            input: function input($event) {
              if ($event.target.composing) return;
              _vm.$set(_input, "adicional", $event.target.value);
            }
          }
        })]) : _vm._e(), _vm._v(" "), _input.in_sync ? _c("td", [_vm._v("\n                      " + _vm._s(_input.previos_res) + "\n                    ")]) : _c("td", [_c("v-btn", {
          attrs: {
            tabindex: "-100",
            icon: ""
          },
          on: {
            click: function click($event) {
              return _vm.searchPreviousResul(_input);
            }
          }
        }, [_c("v-icon", [_vm._v("mdi-eye-off")])], 1)], 1), _vm._v(" "), _c("td", [_c("div", {
          staticStyle: {
            "font-size": "0.7rem"
          }
        }, [_input.TieneValorReferencial ? _c("div", [_vm._v("\n                          " + _vm._s(_vm.getValorReferencial(_input)) + "\n                        ")]) : _vm._e(), _vm._v(" "), _vm.checkParentRef(_input) ? _c("ul", {
          attrs: {
            type: "”A”"
          }
        }, _vm._l(_input.parentvalrefdet.val_ref_det, function (vrd, ivr) {
          return _c("li", {
            key: ivr,
            domProps: {
              textContent: _vm._s(_vm.formatRefDet(vrd))
            }
          });
        }), 0) : _vm._e()])])]);
      }), 0)])]);
    }), 0)])]), _vm._v(" "), _c("v-card-actions", [_c("textarea", {
      directives: [{
        name: "model",
        rawName: "v-model",
        value: subexamen.Comentarios,
        expression: "subexamen.Comentarios"
      }],
      staticClass: "form-control",
      attrs: {
        rows: "4",
        disabled: _vm.deshabilitarInput(subexamen.Comentarios, subexamen),
        placeholder: "Comentario"
      },
      domProps: {
        value: subexamen.Comentarios
      },
      on: {
        input: function input($event) {
          if ($event.target.composing) return;
          _vm.$set(subexamen, "Comentarios", $event.target.value);
        }
      }
    })]), _vm._v(" "), _c("v-card-actions", {
      staticClass: "my-0 py-0"
    }, [_c("v-chip", {
      staticClass: "ma-2",
      attrs: {
        color: subexamen.empleado_valido === null ? "error" : "green darken-3",
        outlined: "",
        label: ""
      }
    }, [_c("v-icon", {
      attrs: {
        left: ""
      }
    }, [_vm._v("\n            " + _vm._s(subexamen.empleado_valido === null ? "mdi-close-octagon-outline" : "mdi-book-check-outline") + "\n          ")]), _vm._v("\n          " + _vm._s(subexamen.empleado_valido === null ? "Validación pendiente" : "Validado por: ".concat(subexamen.empleado_valido.ApellidoPaterno, " ").concat(subexamen.empleado_valido.ApellidoMaterno, " ").concat(subexamen.empleado_valido.Nombres, " ")) + "\n        ")], 1), _vm._v(" "), _c("v-spacer"), _vm._v(" "), subexamen.empleado_valido === null && _vm.verificarInputsExamen(subexamen) ? _c("v-btn", {
      staticClass: "mr-2",
      attrs: {
        color: "primary",
        disabled: _vm.loadingGuardar,
        loading: _vm.loadingGuardar
      },
      on: {
        click: function click($event) {
          return _vm.saveExamen(subexamen);
        }
      }
    }, [_vm._v("\n          Guardar\n        ")]) : _vm._e(), _vm._v(" "), _vm.cargos("Validar resultados (Laboratorio)") && subexamen.empleado_valido === null && _vm.verificarInputsExamen(subexamen) ? _c("v-btn", {
      staticClass: "white--text mr-2",
      attrs: {
        color: "success",
        outlined: "",
        loading: _vm.loadingValidar,
        title: "Verifica que el resultado es correcto"
      },
      on: {
        click: function click($event) {
          return _vm.validar(subexamen);
        }
      }
    }, [_vm._v("Validar")]) : _vm._e(), _vm._v(" "), _vm.cargos("Verificar resultados (Laboratorio)") && _vm.verificarInputsExamen(subexamen) && subexamen.empleado_verifico === null ? _c("v-btn", {
      staticClass: "white--text mr-2",
      attrs: {
        color: "primary",
        outlined: "",
        loading: _vm.loadingValidar,
        title: "Verifica que el resultado es correcto"
      },
      on: {
        click: function click($event) {
          return _vm.verificar(subexamen);
        }
      }
    }, [_vm._v("Verificar")]) : _vm._e()], 1), _vm._v(" "), subexamen.FechaValidacion != null || subexamen.FechaVerificacion != null ? _c("v-card-actions", {
      staticClass: "my-0 py-0"
    }, [subexamen.FechaValidacion != null ? _c("v-chip", {
      staticClass: "ma-2",
      attrs: {
        color: "green darken-3",
        outlined: "",
        label: ""
      }
    }, [_vm._v("\n          " + _vm._s("Fecha y hora de validaci\xF3n: ".concat(_vm.formatearFechaHora(subexamen))) + "\n        ")]) : _vm._e()], 1) : _vm._e(), _vm._v(" "), subexamen.FechaVerificacion ? _c("v-card-actions", {
      staticClass: "my-0 py-0"
    }, [_c("v-chip", {
      staticClass: "ma-2",
      attrs: {
        color: subexamen.empleado_verifico === null ? "error" : "indigo darken-3",
        outlined: "",
        label: ""
      }
    }, [_c("v-icon", {
      attrs: {
        left: ""
      }
    }, [_vm._v("\n            " + _vm._s(subexamen.empleado_verifico === null ? "mdi-close-octagon-outline" : "mdi-book-check-outline") + "\n          ")]), _vm._v("\n          " + _vm._s(subexamen.empleado_verifico === null ? "Verificación pendiente" : "Verificado por: ".concat(subexamen.empleado_verifico.ApellidoPaterno, " ").concat(subexamen.empleado_verifico.ApellidoMaterno, " ").concat(subexamen.empleado_verifico.Nombres, " ")) + "\n        ")], 1)], 1) : _vm._e(), _vm._v(" "), subexamen.FechaVerificacion ? _c("v-card-actions", {
      staticClass: "my-0 py-0"
    }, [subexamen.FechaVerificacion ? _c("v-chip", {
      staticClass: "ma-2",
      attrs: {
        color: "indigo darken-3",
        outlined: "",
        label: ""
      }
    }, [_vm._v("\n          " + _vm._s("Fecha y hora de verificaci\xF3n: ".concat(subexamen.FechaVerificacion)) + "\n        ")]) : _vm._e()], 1) : _vm._e()], 1)], 1);
  }), 0);
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1
};
var staticRenderFns = [];
render._withStripped = true;


/***/ }),

<<<<<<< HEAD
/***/ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=style&index=0&id=0009de4e&scoped=true&lang=css&":
/*!***********************************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/css-loader??ref--6-1!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src??ref--6-2!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=style&index=0&id=0009de4e&scoped=true&lang=css& ***!
  \***********************************************************************************************************************************************************************************************************************************************************************************************************************************/
=======
/***/ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=style&index=0&id=18c96816&scoped=true&lang=css&":
/*!*******************************************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/css-loader??ref--6-1!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src??ref--6-2!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=style&index=0&id=18c96816&scoped=true&lang=css& ***!
  \*******************************************************************************************************************************************************************************************************************************************************************************************************************************************/
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {

exports = module.exports = __webpack_require__(/*! ../../../../../../node_modules/css-loader/lib/css-base.js */ "./node_modules/css-loader/lib/css-base.js")(false);
// imports


// module
<<<<<<< HEAD
exports.push([module.i, "\nfieldset[data-v-0009de4e] {\r\n  display: block;\r\n  margin-inline-start: 2px !important;\r\n  margin-inline-end: 2px !important;\r\n  padding-block-start: 0.35em !important;\r\n  padding-inline-start: 0.75em !important;\r\n  padding-inline-end: 0.75em !important;\r\n  padding-block-end: 0.625em !important;\r\n  min-inline-size: -moz-min-content !important;\r\n  min-inline-size: min-content !important;\r\n  border-width: 1px !important;\r\n  border-style: groove !important;\r\n  border-color: threedface !important;\r\n  -o-border-image: initial !important;\r\n     border-image: initial !important;\r\n  width: 100%;\r\n  height: 100%;\n}\nlegend[data-v-0009de4e] {\r\n  font-size: 14px;\r\n  display: block !important;\r\n  padding-inline-start: 2px !important;\r\n  padding-inline-end: 2px !important;\r\n  border-width: initial !important;\r\n  border-style: none !important;\r\n  border-color: initial !important;\r\n  -o-border-image: initial !important;\r\n     border-image: initial !important;\n}\ntr > td[data-v-0009de4e] {\r\n  font-size: 0.7rem !important;\n}\ntr > th[data-v-0009de4e] {\r\n  font-size: 0.7rem !important;\n}\ndiv.scroll[data-v-0009de4e] {\r\n  margin: 4px, 4px;\r\n  padding: 4px;\r\n  height: 20vh;\r\n  overflow-x: hidden;\r\n  overflow-y: auto;\r\n  text-align: justify;\n}\n.input-x-small[data-v-0009de4e] {\r\n  height: 1.5rem !important;\r\n  font-size: 0.8rem !important;\n}\n.table th[data-v-0009de4e],\r\n.table td[data-v-0009de4e] {\r\n  padding: 0rem;\n}\n#inputGroupSelectPac[data-v-0009de4e] {\r\n  padding: 0;\n}\n#dateOfPadding[data-v-0009de4e] {\r\n  padding: 0px 1px 0px 1px;\n}\n#timeOfPadding[data-v-0009de4e] {\r\n  padding: 0px 1px 0px 1px;\n}\n#btn-x-small[data-v-0009de4e] {\r\n  width: 1.5rem;\r\n  height: 1.5rem;\n}\n#autocomplete[data-v-0009de4e] {\r\n  height: 1.5rem;\n}\r\n", ""]);
=======
exports.push([module.i, "\ntable > tr > td[data-v-18c96816] {\r\n  display: table-cell;\r\n  vertical-align: top;\n}\r\n", ""]);
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1

// exports


/***/ }),

<<<<<<< HEAD
/***/ "./node_modules/style-loader/index.js!./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=style&index=0&id=0009de4e&scoped=true&lang=css&":
/*!***************************************************************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/style-loader!./node_modules/css-loader??ref--6-1!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src??ref--6-2!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=style&index=0&id=0009de4e&scoped=true&lang=css& ***!
  \***************************************************************************************************************************************************************************************************************************************************************************************************************************************************************/
=======
/***/ "./node_modules/style-loader/index.js!./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=style&index=0&id=18c96816&scoped=true&lang=css&":
/*!***********************************************************************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/style-loader!./node_modules/css-loader??ref--6-1!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src??ref--6-2!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=style&index=0&id=18c96816&scoped=true&lang=css& ***!
  \***********************************************************************************************************************************************************************************************************************************************************************************************************************************************************************/
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {


<<<<<<< HEAD
var content = __webpack_require__(/*! !../../../../../../node_modules/css-loader??ref--6-1!../../../../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../../../../node_modules/postcss-loader/src??ref--6-2!../../../../../../node_modules/vue-loader/lib??vue-loader-options!./FormOrden.vue?vue&type=style&index=0&id=0009de4e&scoped=true&lang=css& */ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=style&index=0&id=0009de4e&scoped=true&lang=css&");
=======
var content = __webpack_require__(/*! !../../../../../../node_modules/css-loader??ref--6-1!../../../../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../../../../node_modules/postcss-loader/src??ref--6-2!../../../../../../node_modules/vue-loader/lib??vue-loader-options!./componente-examenes.vue?vue&type=style&index=0&id=18c96816&scoped=true&lang=css& */ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=style&index=0&id=18c96816&scoped=true&lang=css&");
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1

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

<<<<<<< HEAD
/***/ "./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue":
/*!*******************************************************************************!*\
  !*** ./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue ***!
  \*******************************************************************************/
=======
/***/ "./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue":
/*!***************************************************************************************!*\
  !*** ./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue ***!
  \***************************************************************************************/
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
<<<<<<< HEAD
/* harmony import */ var _FormOrden_vue_vue_type_template_id_0009de4e_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./FormOrden.vue?vue&type=template&id=0009de4e&scoped=true& */ "./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=template&id=0009de4e&scoped=true&");
/* harmony import */ var _FormOrden_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./FormOrden.vue?vue&type=script&lang=js& */ "./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _FormOrden_vue_vue_type_style_index_0_id_0009de4e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ./FormOrden.vue?vue&type=style&index=0&id=0009de4e&scoped=true&lang=css& */ "./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=style&index=0&id=0009de4e&scoped=true&lang=css&");
=======
/* harmony import */ var _componente_examenes_vue_vue_type_template_id_18c96816_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./componente-examenes.vue?vue&type=template&id=18c96816&scoped=true& */ "./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=template&id=18c96816&scoped=true&");
/* harmony import */ var _componente_examenes_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./componente-examenes.vue?vue&type=script&lang=js& */ "./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _componente_examenes_vue_vue_type_style_index_0_id_18c96816_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ./componente-examenes.vue?vue&type=style&index=0&id=18c96816&scoped=true&lang=css& */ "./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=style&index=0&id=18c96816&scoped=true&lang=css&");
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1
/* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! ../../../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");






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
  _componente_examenes_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _componente_examenes_vue_vue_type_template_id_18c96816_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"],
  _componente_examenes_vue_vue_type_template_id_18c96816_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  "18c96816",
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1
  null
  
)

/* hot reload */
if (false) { var api; }
<<<<<<< HEAD
component.options.__file = "resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue"
=======
component.options.__file = "resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue"
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

<<<<<<< HEAD
/***/ "./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=script&lang=js&":
/*!********************************************************************************************************!*\
  !*** ./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=script&lang=js& ***!
  \********************************************************************************************************/
=======
/***/ "./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=script&lang=js&":
/*!****************************************************************************************************************!*\
  !*** ./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=script&lang=js& ***!
  \****************************************************************************************************************/
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1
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
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_componente_examenes_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../../node_modules/babel-loader/lib??ref--4-0!../../../../../../node_modules/vue-loader/lib??vue-loader-options!./componente-examenes.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_componente_examenes_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=style&index=0&id=18c96816&scoped=true&lang=css&":
/*!************************************************************************************************************************************************!*\
  !*** ./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=style&index=0&id=18c96816&scoped=true&lang=css& ***!
  \************************************************************************************************************************************************/
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1
/*! no static exports found */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
<<<<<<< HEAD
/* harmony import */ var _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_FormOrden_vue_vue_type_style_index_0_id_0009de4e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../../node_modules/style-loader!../../../../../../node_modules/css-loader??ref--6-1!../../../../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../../../../node_modules/postcss-loader/src??ref--6-2!../../../../../../node_modules/vue-loader/lib??vue-loader-options!./FormOrden.vue?vue&type=style&index=0&id=0009de4e&scoped=true&lang=css& */ "./node_modules/style-loader/index.js!./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=style&index=0&id=0009de4e&scoped=true&lang=css&");
/* harmony import */ var _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_FormOrden_vue_vue_type_style_index_0_id_0009de4e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_FormOrden_vue_vue_type_style_index_0_id_0009de4e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__);
/* harmony reexport (unknown) */ for(var __WEBPACK_IMPORT_KEY__ in _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_FormOrden_vue_vue_type_style_index_0_id_0009de4e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__) if(["default"].indexOf(__WEBPACK_IMPORT_KEY__) < 0) (function(key) { __webpack_require__.d(__webpack_exports__, key, function() { return _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_FormOrden_vue_vue_type_style_index_0_id_0009de4e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__[key]; }) }(__WEBPACK_IMPORT_KEY__));
=======
/* harmony import */ var _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_componente_examenes_vue_vue_type_style_index_0_id_18c96816_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../../node_modules/style-loader!../../../../../../node_modules/css-loader??ref--6-1!../../../../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../../../../node_modules/postcss-loader/src??ref--6-2!../../../../../../node_modules/vue-loader/lib??vue-loader-options!./componente-examenes.vue?vue&type=style&index=0&id=18c96816&scoped=true&lang=css& */ "./node_modules/style-loader/index.js!./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=style&index=0&id=18c96816&scoped=true&lang=css&");
/* harmony import */ var _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_componente_examenes_vue_vue_type_style_index_0_id_18c96816_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_componente_examenes_vue_vue_type_style_index_0_id_18c96816_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__);
/* harmony reexport (unknown) */ for(var __WEBPACK_IMPORT_KEY__ in _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_componente_examenes_vue_vue_type_style_index_0_id_18c96816_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__) if(["default"].indexOf(__WEBPACK_IMPORT_KEY__) < 0) (function(key) { __webpack_require__.d(__webpack_exports__, key, function() { return _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_componente_examenes_vue_vue_type_style_index_0_id_18c96816_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__[key]; }) }(__WEBPACK_IMPORT_KEY__));
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1


/***/ }),

<<<<<<< HEAD
/***/ "./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=template&id=0009de4e&scoped=true&":
/*!**************************************************************************************************************************!*\
  !*** ./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=template&id=0009de4e&scoped=true& ***!
  \**************************************************************************************************************************/
=======
/***/ "./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=template&id=18c96816&scoped=true&":
/*!**********************************************************************************************************************************!*\
  !*** ./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=template&id=18c96816&scoped=true& ***!
  \**********************************************************************************************************************************/
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
<<<<<<< HEAD
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_FormOrden_vue_vue_type_template_id_0009de4e_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../../node_modules/babel-loader/lib??ref--4-0!../../../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../../../../node_modules/vue-loader/lib??vue-loader-options!./FormOrden.vue?vue&type=template&id=0009de4e&scoped=true& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/laboratorio/anatomiaPatologica/orden/FormOrden.vue?vue&type=template&id=0009de4e&scoped=true&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_FormOrden_vue_vue_type_template_id_0009de4e_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_FormOrden_vue_vue_type_template_id_0009de4e_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });
=======
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_componente_examenes_vue_vue_type_template_id_18c96816_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../../node_modules/babel-loader/lib??ref--4-0!../../../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../../../../node_modules/vue-loader/lib??vue-loader-options!./componente-examenes.vue?vue&type=template&id=18c96816&scoped=true& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=template&id=18c96816&scoped=true&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_componente_examenes_vue_vue_type_template_id_18c96816_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_componente_examenes_vue_vue_type_template_id_18c96816_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1



/***/ })

}]);