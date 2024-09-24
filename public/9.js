<<<<<<< HEAD
<<<<<<< HEAD
<<<<<<< HEAD
(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[9],{

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=script&lang=js&":
/*!*****************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=script&lang=js& ***!
  \*****************************************************************************************************************************************************************************************************/
=======
(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[9],{

/***/ "./Modules/BancoSangre/Resources/assets/js/components/seleccion/form/ExamenFisicoForm.vue":
/*!************************************************************************************************!*\
  !*** ./Modules/BancoSangre/Resources/assets/js/components/seleccion/form/ExamenFisicoForm.vue ***!
  \************************************************************************************************/
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
<<<<<<< HEAD
/* harmony default export */ __webpack_exports__["default"] = ({
  props: {
    dialog: {
      type: Boolean,
      "default": false
    },
    actions: {
      type: String,
      "default": "CREATE"
    }
  },
  components: {},
  data: function data() {
    return {
      loading: false,
      dialogoBusquedaPac: false,
      editedItem: {
        withDetails: true,
        fecha: null,
        tipo_flujo: 0
      },
      tipos_contenedores: [{
        value: 0,
        text: "TODOS"
      }, {
        value: 1,
        text: "RED"
      }, {
        value: 2,
        text: "CILINDRO"
      }],
      errors: []
    };
  },
  computed: {
    formTitle: function formTitle() {
      return this.actions === "CREATE" ? "Reporte Producción Diaria" : "Formulario actualizar ubicación";
    },
    max_day: function max_day() {
      /*let d = new Date();
      d.setDate(d.getDate() - 1);*/
      return Moment(new Date()).format("YYYY-MM-DD");
    },
    dialogState: {
      get: function get() {
        if (this.dialog) {
          this.$emit("update:actions", "CREATE");
          this.initState();
        }
        return this.dialog;
      },
      set: function set(val) {
        if (val === false) {
          this.$emit("update:actions", "SUCCESS");
          this.errors = [];
        }
        this.$emit("update:dialog", val);
      }
    }
  },
  watch: {},
  mounted: function mounted() {
    this.initState();
  },
  methods: {
    initState: function initState() {
      var date = Moment(new Date()).format("YYYY-MM-DD HH:mm");
      this.editedItem.fecha = date.substr(0, 10);
    },
    save: function save() {
      this.loading = true;
      var url = this.editedItem.withDetails ? "/oxigeno/prescripcion/reporte/fecha-detallado" : "/oxigeno/prescripcion/reporte/fecha";
      window.open("".concat(url, "?tipo_flujo=").concat(this.editedItem.tipo_flujo, "&fecha=").concat(this.editedItem.fecha), "_blank");
      this.dialogState = false;
=======
/* harmony import */ var _ExamenFisicoForm_vue_vue_type_template_id_00ba62b6___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./ExamenFisicoForm.vue?vue&type=template&id=00ba62b6& */ "./Modules/BancoSangre/Resources/assets/js/components/seleccion/form/ExamenFisicoForm.vue?vue&type=template&id=00ba62b6&");
/* harmony import */ var _ExamenFisicoForm_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./ExamenFisicoForm.vue?vue&type=script&lang=js& */ "./Modules/BancoSangre/Resources/assets/js/components/seleccion/form/ExamenFisicoForm.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ../../../../../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");





/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__["default"])(
  _ExamenFisicoForm_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _ExamenFisicoForm_vue_vue_type_template_id_00ba62b6___WEBPACK_IMPORTED_MODULE_0__["render"],
  _ExamenFisicoForm_vue_vue_type_template_id_00ba62b6___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  null,
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "Modules/BancoSangre/Resources/assets/js/components/seleccion/form/ExamenFisicoForm.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./Modules/BancoSangre/Resources/assets/js/components/seleccion/form/ExamenFisicoForm.vue?vue&type=script&lang=js&":
/*!*************************************************************************************************************************!*\
  !*** ./Modules/BancoSangre/Resources/assets/js/components/seleccion/form/ExamenFisicoForm.vue?vue&type=script&lang=js& ***!
  \*************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_ExamenFisicoForm_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../../../../node_modules/babel-loader/lib??ref--4-0!../../../../../../../../node_modules/vue-loader/lib??vue-loader-options!./ExamenFisicoForm.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./Modules/BancoSangre/Resources/assets/js/components/seleccion/form/ExamenFisicoForm.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_ExamenFisicoForm_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./Modules/BancoSangre/Resources/assets/js/components/seleccion/form/ExamenFisicoForm.vue?vue&type=template&id=00ba62b6&":
/*!*******************************************************************************************************************************!*\
  !*** ./Modules/BancoSangre/Resources/assets/js/components/seleccion/form/ExamenFisicoForm.vue?vue&type=template&id=00ba62b6& ***!
  \*******************************************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_ExamenFisicoForm_vue_vue_type_template_id_00ba62b6___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../../../../node_modules/babel-loader/lib??ref--4-0!../../../../../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../../../../../../node_modules/vue-loader/lib??vue-loader-options!./ExamenFisicoForm.vue?vue&type=template&id=00ba62b6& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./Modules/BancoSangre/Resources/assets/js/components/seleccion/form/ExamenFisicoForm.vue?vue&type=template&id=00ba62b6&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_ExamenFisicoForm_vue_vue_type_template_id_00ba62b6___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_ExamenFisicoForm_vue_vue_type_template_id_00ba62b6___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./Modules/BancoSangre/Resources/assets/js/components/seleccion/form/ExamenFisicoForm.vue?vue&type=script&lang=js&":
/*!*********************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./Modules/BancoSangre/Resources/assets/js/components/seleccion/form/ExamenFisicoForm.vue?vue&type=script&lang=js& ***!
  \*********************************************************************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
function _typeof(o) { "@babel/helpers - typeof"; return _typeof = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function (o) { return typeof o; } : function (o) { return o && "function" == typeof Symbol && o.constructor === Symbol && o !== Symbol.prototype ? "symbol" : typeof o; }, _typeof(o); }
function _regeneratorRuntime() { "use strict"; /*! regenerator-runtime -- Copyright (c) 2014-present, Facebook, Inc. -- license (MIT): https://github.com/facebook/regenerator/blob/main/LICENSE */ _regeneratorRuntime = function _regeneratorRuntime() { return e; }; var t, e = {}, r = Object.prototype, n = r.hasOwnProperty, o = Object.defineProperty || function (t, e, r) { t[e] = r.value; }, i = "function" == typeof Symbol ? Symbol : {}, a = i.iterator || "@@iterator", c = i.asyncIterator || "@@asyncIterator", u = i.toStringTag || "@@toStringTag"; function define(t, e, r) { return Object.defineProperty(t, e, { value: r, enumerable: !0, configurable: !0, writable: !0 }), t[e]; } try { define({}, ""); } catch (t) { define = function define(t, e, r) { return t[e] = r; }; } function wrap(t, e, r, n) { var i = e && e.prototype instanceof Generator ? e : Generator, a = Object.create(i.prototype), c = new Context(n || []); return o(a, "_invoke", { value: makeInvokeMethod(t, r, c) }), a; } function tryCatch(t, e, r) { try { return { type: "normal", arg: t.call(e, r) }; } catch (t) { return { type: "throw", arg: t }; } } e.wrap = wrap; var h = "suspendedStart", l = "suspendedYield", f = "executing", s = "completed", y = {}; function Generator() {} function GeneratorFunction() {} function GeneratorFunctionPrototype() {} var p = {}; define(p, a, function () { return this; }); var d = Object.getPrototypeOf, v = d && d(d(values([]))); v && v !== r && n.call(v, a) && (p = v); var g = GeneratorFunctionPrototype.prototype = Generator.prototype = Object.create(p); function defineIteratorMethods(t) { ["next", "throw", "return"].forEach(function (e) { define(t, e, function (t) { return this._invoke(e, t); }); }); } function AsyncIterator(t, e) { function invoke(r, o, i, a) { var c = tryCatch(t[r], t, o); if ("throw" !== c.type) { var u = c.arg, h = u.value; return h && "object" == _typeof(h) && n.call(h, "__await") ? e.resolve(h.__await).then(function (t) { invoke("next", t, i, a); }, function (t) { invoke("throw", t, i, a); }) : e.resolve(h).then(function (t) { u.value = t, i(u); }, function (t) { return invoke("throw", t, i, a); }); } a(c.arg); } var r; o(this, "_invoke", { value: function value(t, n) { function callInvokeWithMethodAndArg() { return new e(function (e, r) { invoke(t, n, e, r); }); } return r = r ? r.then(callInvokeWithMethodAndArg, callInvokeWithMethodAndArg) : callInvokeWithMethodAndArg(); } }); } function makeInvokeMethod(e, r, n) { var o = h; return function (i, a) { if (o === f) throw new Error("Generator is already running"); if (o === s) { if ("throw" === i) throw a; return { value: t, done: !0 }; } for (n.method = i, n.arg = a;;) { var c = n.delegate; if (c) { var u = maybeInvokeDelegate(c, n); if (u) { if (u === y) continue; return u; } } if ("next" === n.method) n.sent = n._sent = n.arg;else if ("throw" === n.method) { if (o === h) throw o = s, n.arg; n.dispatchException(n.arg); } else "return" === n.method && n.abrupt("return", n.arg); o = f; var p = tryCatch(e, r, n); if ("normal" === p.type) { if (o = n.done ? s : l, p.arg === y) continue; return { value: p.arg, done: n.done }; } "throw" === p.type && (o = s, n.method = "throw", n.arg = p.arg); } }; } function maybeInvokeDelegate(e, r) { var n = r.method, o = e.iterator[n]; if (o === t) return r.delegate = null, "throw" === n && e.iterator["return"] && (r.method = "return", r.arg = t, maybeInvokeDelegate(e, r), "throw" === r.method) || "return" !== n && (r.method = "throw", r.arg = new TypeError("The iterator does not provide a '" + n + "' method")), y; var i = tryCatch(o, e.iterator, r.arg); if ("throw" === i.type) return r.method = "throw", r.arg = i.arg, r.delegate = null, y; var a = i.arg; return a ? a.done ? (r[e.resultName] = a.value, r.next = e.nextLoc, "return" !== r.method && (r.method = "next", r.arg = t), r.delegate = null, y) : a : (r.method = "throw", r.arg = new TypeError("iterator result is not an object"), r.delegate = null, y); } function pushTryEntry(t) { var e = { tryLoc: t[0] }; 1 in t && (e.catchLoc = t[1]), 2 in t && (e.finallyLoc = t[2], e.afterLoc = t[3]), this.tryEntries.push(e); } function resetTryEntry(t) { var e = t.completion || {}; e.type = "normal", delete e.arg, t.completion = e; } function Context(t) { this.tryEntries = [{ tryLoc: "root" }], t.forEach(pushTryEntry, this), this.reset(!0); } function values(e) { if (e || "" === e) { var r = e[a]; if (r) return r.call(e); if ("function" == typeof e.next) return e; if (!isNaN(e.length)) { var o = -1, i = function next() { for (; ++o < e.length;) if (n.call(e, o)) return next.value = e[o], next.done = !1, next; return next.value = t, next.done = !0, next; }; return i.next = i; } } throw new TypeError(_typeof(e) + " is not iterable"); } return GeneratorFunction.prototype = GeneratorFunctionPrototype, o(g, "constructor", { value: GeneratorFunctionPrototype, configurable: !0 }), o(GeneratorFunctionPrototype, "constructor", { value: GeneratorFunction, configurable: !0 }), GeneratorFunction.displayName = define(GeneratorFunctionPrototype, u, "GeneratorFunction"), e.isGeneratorFunction = function (t) { var e = "function" == typeof t && t.constructor; return !!e && (e === GeneratorFunction || "GeneratorFunction" === (e.displayName || e.name)); }, e.mark = function (t) { return Object.setPrototypeOf ? Object.setPrototypeOf(t, GeneratorFunctionPrototype) : (t.__proto__ = GeneratorFunctionPrototype, define(t, u, "GeneratorFunction")), t.prototype = Object.create(g), t; }, e.awrap = function (t) { return { __await: t }; }, defineIteratorMethods(AsyncIterator.prototype), define(AsyncIterator.prototype, c, function () { return this; }), e.AsyncIterator = AsyncIterator, e.async = function (t, r, n, o, i) { void 0 === i && (i = Promise); var a = new AsyncIterator(wrap(t, r, n, o), i); return e.isGeneratorFunction(r) ? a : a.next().then(function (t) { return t.done ? t.value : a.next(); }); }, defineIteratorMethods(g), define(g, u, "Generator"), define(g, a, function () { return this; }), define(g, "toString", function () { return "[object Generator]"; }), e.keys = function (t) { var e = Object(t), r = []; for (var n in e) r.push(n); return r.reverse(), function next() { for (; r.length;) { var t = r.pop(); if (t in e) return next.value = t, next.done = !1, next; } return next.done = !0, next; }; }, e.values = values, Context.prototype = { constructor: Context, reset: function reset(e) { if (this.prev = 0, this.next = 0, this.sent = this._sent = t, this.done = !1, this.delegate = null, this.method = "next", this.arg = t, this.tryEntries.forEach(resetTryEntry), !e) for (var r in this) "t" === r.charAt(0) && n.call(this, r) && !isNaN(+r.slice(1)) && (this[r] = t); }, stop: function stop() { this.done = !0; var t = this.tryEntries[0].completion; if ("throw" === t.type) throw t.arg; return this.rval; }, dispatchException: function dispatchException(e) { if (this.done) throw e; var r = this; function handle(n, o) { return a.type = "throw", a.arg = e, r.next = n, o && (r.method = "next", r.arg = t), !!o; } for (var o = this.tryEntries.length - 1; o >= 0; --o) { var i = this.tryEntries[o], a = i.completion; if ("root" === i.tryLoc) return handle("end"); if (i.tryLoc <= this.prev) { var c = n.call(i, "catchLoc"), u = n.call(i, "finallyLoc"); if (c && u) { if (this.prev < i.catchLoc) return handle(i.catchLoc, !0); if (this.prev < i.finallyLoc) return handle(i.finallyLoc); } else if (c) { if (this.prev < i.catchLoc) return handle(i.catchLoc, !0); } else { if (!u) throw new Error("try statement without catch or finally"); if (this.prev < i.finallyLoc) return handle(i.finallyLoc); } } } }, abrupt: function abrupt(t, e) { for (var r = this.tryEntries.length - 1; r >= 0; --r) { var o = this.tryEntries[r]; if (o.tryLoc <= this.prev && n.call(o, "finallyLoc") && this.prev < o.finallyLoc) { var i = o; break; } } i && ("break" === t || "continue" === t) && i.tryLoc <= e && e <= i.finallyLoc && (i = null); var a = i ? i.completion : {}; return a.type = t, a.arg = e, i ? (this.method = "next", this.next = i.finallyLoc, y) : this.complete(a); }, complete: function complete(t, e) { if ("throw" === t.type) throw t.arg; return "break" === t.type || "continue" === t.type ? this.next = t.arg : "return" === t.type ? (this.rval = this.arg = t.arg, this.method = "return", this.next = "end") : "normal" === t.type && e && (this.next = e), y; }, finish: function finish(t) { for (var e = this.tryEntries.length - 1; e >= 0; --e) { var r = this.tryEntries[e]; if (r.finallyLoc === t) return this.complete(r.completion, r.afterLoc), resetTryEntry(r), y; } }, "catch": function _catch(t) { for (var e = this.tryEntries.length - 1; e >= 0; --e) { var r = this.tryEntries[e]; if (r.tryLoc === t) { var n = r.completion; if ("throw" === n.type) { var o = n.arg; resetTryEntry(r); } return o; } } throw new Error("illegal catch attempt"); }, delegateYield: function delegateYield(e, r, n) { return this.delegate = { iterator: values(e), resultName: r, nextLoc: n }, "next" === this.method && (this.arg = t), y; } }, e; }
function asyncGeneratorStep(gen, resolve, reject, _next, _throw, key, arg) { try { var info = gen[key](arg); var value = info.value; } catch (error) { reject(error); return; } if (info.done) { resolve(value); } else { Promise.resolve(value).then(_next, _throw); } }
function _asyncToGenerator(fn) { return function () { var self = this, args = arguments; return new Promise(function (resolve, reject) { var gen = fn.apply(self, args); function _next(value) { asyncGeneratorStep(gen, resolve, reject, _next, _throw, "next", value); } function _throw(err) { asyncGeneratorStep(gen, resolve, reject, _next, _throw, "throw", err); } _next(undefined); }); }; }
/* harmony default export */ __webpack_exports__["default"] = ({
  props: {
    idSolicitud: {
      type: Number / String,
      require: true
    },
    value: {
      type: Number / String,
      "default": null
    },
    action: {
      type: String,
      "default": "create"
    },
    readonly: {
      type: Boolean,
      "default": false
    }
  },
  data: function data() {
    return {
      name: "ExamenFisicoForm",
      url: "/bancosangre/donacion/examen-fisico",
      original: null,
      meta: [],
      form: new Form({
        id: null,
        SolicitudId: null,
        EspecialistaId: null,
        Peso: null,
        Talla: null,
        PresionSistolica: null,
        PresionDiastolica: null,
        FrecCardiaca: null,
        Temperatura: null,
        AccesVenosoId: null,
        //
        EstadoExamenFisicoId: null,
        Observacion: null
      })
    };
  },
  computed: {
    valueCmp: {
      get: function get() {
        return this.value;
      },
      set: function set(val) {
        this.$emit('input', val);
      }
    },
    altered: function altered() {
      return this.original != JSON.stringify(this.form.data());
    }
  },
  watch: {
    "form.id": {
      handler: function handler(val) {
        this.valueCmp = val;
      },
      deep: true
    },
    value: function value(val) {
      this.form.id = val;
      // this.$nextTick(() => {
      //     this.find();
      // });
    }
  },
  mounted: function mounted() {
    this.getMeta();
    this.form.SolicitudId = this.idSolicitud;
    this.original = JSON.stringify(this.form.data());
    this.find();
  },
  methods: {
    resetAltered: function resetAltered() {
      this.original = JSON.stringify(this.form.data());
    },
    cleanForm: function cleanForm() {
      this.form.clear();
      this.form.reset();
      this.resetAltered();
    },
    find: function find() {
      var _this = this;
      return _asyncToGenerator( /*#__PURE__*/_regeneratorRuntime().mark(function _callee() {
        var _yield$_this$form$get, data;
        return _regeneratorRuntime().wrap(function _callee$(_context) {
          while (1) switch (_context.prev = _context.next) {
            case 0:
              console.log('find examen fisico', _this.value);
              if (!_this.isNull(_this.value)) {
                _context.next = 3;
                break;
              }
              return _context.abrupt("return");
            case 3:
              _context.prev = 3;
              _context.next = 6;
              return _this.form.get("".concat(_this.url, "/").concat(_this.value));
            case 6:
              _yield$_this$form$get = _context.sent;
              data = _yield$_this$form$get.data;
              _this.form.fill(data);
              _this.resetAltered();
              _context.next = 15;
              break;
            case 12:
              _context.prev = 12;
              _context.t0 = _context["catch"](3);
              _this.$toast2("error", _context.t0);
            case 15:
            case "end":
              return _context.stop();
          }
        }, _callee, null, [[3, 12]]);
      }))();
    },
    getMeta: function getMeta() {
      var _this2 = this;
      return _asyncToGenerator( /*#__PURE__*/_regeneratorRuntime().mark(function _callee2() {
        var params, _yield$_this2$form$ge, data;
        return _regeneratorRuntime().wrap(function _callee2$(_context2) {
          while (1) switch (_context2.prev = _context2.next) {
            case 0:
              if (!(_this2.meta.length != 0)) {
                _context2.next = 2;
                break;
              }
              return _context2.abrupt("return");
            case 2:
              _context2.prev = 2;
              _this2.form.busy = true;
              params = {
                service: 'getMetaCRUDExamenFisico'
              };
              _context2.next = 7;
              return _this2.form.get("/bancosangre/common", {
                params: params
              });
            case 7:
              _yield$_this2$form$ge = _context2.sent;
              data = _yield$_this2$form$ge.data;
              _this2.meta = data;
              _context2.next = 15;
              break;
            case 12:
              _context2.prev = 12;
              _context2.t0 = _context2["catch"](2);
              _this2.$toast2("error", _context2.t0);
            case 15:
              _context2.prev = 15;
              _this2.form.busy = false;
              return _context2.finish(15);
            case 18:
            case "end":
              return _context2.stop();
          }
        }, _callee2, null, [[2, 12, 15, 18]]);
      }))();
    },
    save: function save() {
      var _this3 = this;
      return _asyncToGenerator( /*#__PURE__*/_regeneratorRuntime().mark(function _callee3() {
        var url, method, _yield$_this3$form$su, data;
        return _regeneratorRuntime().wrap(function _callee3$(_context3) {
          while (1) switch (_context3.prev = _context3.next) {
            case 0:
              _context3.prev = 0;
              _this3.form.busy = true;
              url = _this3.url;
              method = _this3.form.id ? 'put' : 'post';
              if (method == 'put') {
                url += "/".concat(_this3.form.id);
              }
              _this3.form.SolicitudId = _this3.idSolicitud;
              _context3.next = 8;
              return _this3.form.submit(method, url);
            case 8:
              _yield$_this3$form$su = _context3.sent;
              data = _yield$_this3$form$su.data;
              _this3.$emit('submit', data);
              _this3.form.fill(data);
              _this3.resetAltered();
              _this3.$toast2('success', 'Examen Fisico Guardado');
              _context3.next = 19;
              break;
            case 16:
              _context3.prev = 16;
              _context3.t0 = _context3["catch"](0);
              _this3.$toast2("error", _context3.t0);
            case 19:
              _context3.prev = 19;
              _this3.form.busy = false;
              return _context3.finish(19);
            case 22:
            case "end":
              return _context3.stop();
          }
        }, _callee3, null, [[0, 16, 19, 22]]);
      }))();
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
    }
  }
});

/***/ }),

<<<<<<< HEAD
/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=template&id=2078d65e&scoped=true&":
/*!***************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=template&id=2078d65e&scoped=true& ***!
  \***************************************************************************************************************************************************************************************************************************************************************************************/
=======
/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./Modules/BancoSangre/Resources/assets/js/components/seleccion/form/ExamenFisicoForm.vue?vue&type=template&id=00ba62b6&":
/*!*******************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./Modules/BancoSangre/Resources/assets/js/components/seleccion/form/ExamenFisicoForm.vue?vue&type=template&id=00ba62b6& ***!
  \*******************************************************************************************************************************************************************************************************************************************************************************************/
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
  return _c("v-dialog", {
    attrs: {
      "max-width": "350px"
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
    staticClass: "pt-2 pb-0 pr-1",
    attrs: {
      cols: "12"
    }
  }, [_c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.editedItem.withDetails,
      expression: "editedItem.withDetails"
    }],
    attrs: {
      type: "checkbox"
    },
    domProps: {
      checked: Array.isArray(_vm.editedItem.withDetails) ? _vm._i(_vm.editedItem.withDetails, null) > -1 : _vm.editedItem.withDetails
    },
    on: {
      change: function change($event) {
        var $$a = _vm.editedItem.withDetails,
          $$el = $event.target,
          $$c = $$el.checked ? true : false;
        if (Array.isArray($$a)) {
          var $$v = null,
            $$i = _vm._i($$a, $$v);
          if ($$el.checked) {
            $$i < 0 && _vm.$set(_vm.editedItem, "withDetails", $$a.concat([$$v]));
          } else {
            $$i > -1 && _vm.$set(_vm.editedItem, "withDetails", $$a.slice(0, $$i).concat($$a.slice($$i + 1)));
          }
        } else {
          _vm.$set(_vm.editedItem, "withDetails", $$c);
        }
      }
    }
  }), _vm._v(" "), _c("label", {
    attrs: {
      "for": "vehicle3"
    }
  }, [_vm._v(" DETALLADO")])]), _vm._v(" "), _c("v-col", {
    staticClass: "pt-2 pb-0 pr-1",
=======
  return _c("v-card", [_c("v-card-text", [_c("v-row", {
    attrs: {
      dense: ""
    }
  }, [_c("v-col", {
    attrs: {
      cols: "12"
    }
  }, [_c("v-autocomplete", {
    attrs: {
      loading: _vm.form.busy,
      dense: "",
      outlined: "",
      items: _vm.meta.especialistas,
      label: "Especialista",
      "hide-details": "auto",
      readonly: _vm.readonly,
      "error-messages": _vm.form.errors.get("EspecialistaId")
    },
    model: {
      value: _vm.form.EspecialistaId,
      callback: function callback($$v) {
        _vm.$set(_vm.form, "EspecialistaId", $$v);
      },
      expression: "form.EspecialistaId"
    }
  })], 1), _vm._v(" "), _c("v-col", {
    attrs: {
      cols: "2"
    }
  }, [_c("v-text-field", {
    attrs: {
      dense: "",
      outlined: "",
      loading: _vm.form.busy,
      label: "Peso (Kgrs)",
      clearable: "",
      "hide-details": "auto",
      "error-messages": _vm.form.errors.get("Peso"),
      readonly: _vm.readonly
    },
    model: {
      value: _vm.form.Peso,
      callback: function callback($$v) {
        _vm.$set(_vm.form, "Peso", $$v);
      },
      expression: "form.Peso"
    }
  })], 1), _vm._v(" "), _c("v-col", {
    attrs: {
      cols: "2"
    }
  }, [_c("v-text-field", {
    attrs: {
      dense: "",
      outlined: "",
      loading: _vm.form.busy,
      label: "Talla (Mt.)",
      clearable: "",
      "hide-details": "auto",
      "error-messages": _vm.form.errors.get("Talla"),
      readonly: _vm.readonly
    },
    model: {
      value: _vm.form.Talla,
      callback: function callback($$v) {
        _vm.$set(_vm.form, "Talla", $$v);
      },
      expression: "form.Talla"
    }
  })], 1), _vm._v(" "), _c("v-col", {
    attrs: {
      cols: "2"
    }
  }, [_c("v-text-field", {
    attrs: {
      dense: "",
      outlined: "",
      loading: _vm.form.busy,
      label: "Pres. Art. Sisto.(mmHg)",
      clearable: "",
      "hide-details": "auto",
      "error-messages": _vm.form.errors.get("PresionSistolica"),
      readonly: _vm.readonly
    },
    model: {
      value: _vm.form.PresionSistolica,
      callback: function callback($$v) {
        _vm.$set(_vm.form, "PresionSistolica", $$v);
      },
      expression: "form.PresionSistolica"
    }
  })], 1), _vm._v(" "), _c("v-col", {
    attrs: {
      cols: "2"
    }
  }, [_c("v-text-field", {
    attrs: {
      dense: "",
      outlined: "",
      loading: _vm.form.busy,
      label: "Pres. Art. Diasto.(mmHg)",
      clearable: "",
      "hide-details": "auto",
      "error-messages": _vm.form.errors.get("PresionDiastolica"),
      readonly: _vm.readonly
    },
    model: {
      value: _vm.form.PresionDiastolica,
      callback: function callback($$v) {
        _vm.$set(_vm.form, "PresionDiastolica", $$v);
      },
      expression: "form.PresionDiastolica"
    }
  })], 1), _vm._v(" "), _c("v-col", {
    attrs: {
      cols: "2"
    }
  }, [_c("v-text-field", {
    attrs: {
      dense: "",
      outlined: "",
      loading: _vm.form.busy,
      label: "Temperatura",
      clearable: "",
      "hide-details": "auto",
      "error-messages": _vm.form.errors.get("Temperatura"),
      readonly: _vm.readonly
    },
    model: {
      value: _vm.form.Temperatura,
      callback: function callback($$v) {
        _vm.$set(_vm.form, "Temperatura", $$v);
      },
      expression: "form.Temperatura"
    }
  })], 1), _vm._v(" "), _c("v-col", {
    attrs: {
      cols: "2"
    }
  }, [_c("v-text-field", {
    attrs: {
      dense: "",
      outlined: "",
      loading: _vm.form.busy,
      label: "Frec. Card. (I/min)",
      clearable: "",
      "hide-details": "auto",
      "error-messages": _vm.form.errors.get("FrecCardiaca"),
      readonly: _vm.readonly
    },
    model: {
      value: _vm.form.FrecCardiaca,
      callback: function callback($$v) {
        _vm.$set(_vm.form, "FrecCardiaca", $$v);
      },
      expression: "form.FrecCardiaca"
    }
  })], 1), _vm._v(" "), _c("v-col", {
    attrs: {
      cols: "3"
    }
  }, [_c("v-select", {
    attrs: {
      dense: "",
      outlined: "",
      loading: _vm.form.busy,
      items: _vm.meta.accesos_venosos,
      label: "Acceso Venoso",
      "hide-details": "auto",
      "error-messages": _vm.form.errors.get("AccesVenosoId"),
      readonly: _vm.readonly
    },
    model: {
      value: _vm.form.AccesVenosoId,
      callback: function callback($$v) {
        _vm.$set(_vm.form, "AccesVenosoId", $$v);
      },
      expression: "form.AccesVenosoId"
    }
  })], 1), _vm._v(" "), _c("v-col", {
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
    attrs: {
      cols: "12"
    }
  }, [_c("v-select", {
    attrs: {
      dense: "",
      outlined: "",
<<<<<<< HEAD
      "hide-details": "",
      "auto-select-first": "",
      label: "Tipo de contenedor",
      items: _vm.tipos_contenedores,
      "item-value": "value",
      "item-text": "text"
    },
    model: {
      value: _vm.editedItem.tipo_flujo,
      callback: function callback($$v) {
        _vm.$set(_vm.editedItem, "tipo_flujo", $$v);
      },
      expression: "editedItem.tipo_flujo"
    }
  })], 1), _vm._v(" "), _c("v-col", {
    staticClass: "py-1 pr-1",
    attrs: {
      cols: "12"
    }
  }, [_c("v-text-field", {
    attrs: {
      type: "date",
      max: _vm.max_day,
      "error-messages": _vm.errors.fecha,
      placeholder: "día/mes/año",
      label: "Fecha producción"
    },
    model: {
      value: _vm.editedItem.fecha,
      callback: function callback($$v) {
        _vm.$set(_vm.editedItem, "fecha", $$v);
      },
      expression: "editedItem.fecha"
    }
  })], 1)], 1)], 1), _vm._v(" "), _c("v-card-actions", [_c("v-spacer"), _vm._v(" "), _c("v-btn", {
    attrs: {
      color: "error"
    },
    on: {
      click: function click($event) {
        _vm.dialogState = false;
      }
    }
  }, [_vm._v("CANCELAR")]), _vm._v(" "), _c("v-btn", {
    attrs: {
      color: "primary"
    },
    on: {
      click: function click($event) {
        return _vm.save();
      }
    }
  }, [_vm._v("GENERAR REPORTE")])], 1)], 1)], 1);
=======
      loading: _vm.form.busy,
      items: _vm.meta.estados_examen,
      label: "Estado Examen",
      "hide-details": "auto",
      "error-messages": _vm.form.errors.get("EstadoExamenFisicoId"),
      readonly: _vm.readonly
    },
    model: {
      value: _vm.form.EstadoExamenFisicoId,
      callback: function callback($$v) {
        _vm.$set(_vm.form, "EstadoExamenFisicoId", $$v);
      },
      expression: "form.EstadoExamenFisicoId"
    }
  })], 1), _vm._v(" "), _c("v-col", {
    attrs: {
      cols: "12"
    }
  }, [_c("v-textarea", {
    attrs: {
      dense: "",
      outlined: "",
      "hide-details": "auto",
      rows: "3",
      label: "Observaciones",
      "error-messages": _vm.form.errors.get("Observacion")
    },
    model: {
      value: _vm.form.Observacion,
      callback: function callback($$v) {
        _vm.$set(_vm.form, "Observacion", $$v);
      },
      expression: "form.Observacion"
    }
  })], 1)], 1)], 1)], 1);
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
};
var staticRenderFns = [];
render._withStripped = true;


<<<<<<< HEAD
/***/ }),

/***/ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=style&index=0&id=2078d65e&scoped=true&lang=css&":
/*!************************************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/css-loader??ref--6-1!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src??ref--6-2!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=style&index=0&id=2078d65e&scoped=true&lang=css& ***!
  \************************************************************************************************************************************************************************************************************************************************************************************************************************************/
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {

exports = module.exports = __webpack_require__(/*! ../../../../../node_modules/css-loader/lib/css-base.js */ "./node_modules/css-loader/lib/css-base.js")(false);
// imports


// module
exports.push([module.i, "\n.input-x-small[data-v-2078d65e] {\r\n  height: 1.5rem !important;\r\n  width: 10rem !important;\r\n  font-size: 0.8rem !important;\n}\n.span-x-small[data-v-2078d65e] {\r\n  height: 1.5rem !important;\r\n  width: 7rem !important;\r\n  font-size: 0.8rem !important;\n}\n.width-input-x-small[data-v-2078d65e] {\r\n  width: 10rem !important;\r\n  font-size: 0.8rem !important;\n}\n.height-input-x-small[data-v-2078d65e] {\r\n  height: 1.5rem !important;\r\n  font-size: 0.8rem !important;\n}\n#btn-x-small[data-v-2078d65e] {\r\n  width: 1.5rem;\r\n  height: 1.5rem;\n}\r\n", ""]);

// exports


/***/ }),

/***/ "./node_modules/style-loader/index.js!./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=style&index=0&id=2078d65e&scoped=true&lang=css&":
/*!****************************************************************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/style-loader!./node_modules/css-loader??ref--6-1!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src??ref--6-2!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=style&index=0&id=2078d65e&scoped=true&lang=css& ***!
  \****************************************************************************************************************************************************************************************************************************************************************************************************************************************************************/
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {


var content = __webpack_require__(/*! !../../../../../node_modules/css-loader??ref--6-1!../../../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../../../node_modules/postcss-loader/src??ref--6-2!../../../../../node_modules/vue-loader/lib??vue-loader-options!./PrescripcionProductionReport.vue?vue&type=style&index=0&id=2078d65e&scoped=true&lang=css& */ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=style&index=0&id=2078d65e&scoped=true&lang=css&");

if(typeof content === 'string') content = [[module.i, content, '']];

var transform;
var insertInto;



var options = {"hmr":true}

options.transform = transform
options.insertInto = undefined;

var update = __webpack_require__(/*! ../../../../../node_modules/style-loader/lib/addStyles.js */ "./node_modules/style-loader/lib/addStyles.js")(content, options);

if(content.locals) module.exports = content.locals;

if(false) {}

/***/ }),

/***/ "./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue":
/*!********************************************************************************!*\
  !*** ./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue ***!
  \********************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _PrescripcionProductionReport_vue_vue_type_template_id_2078d65e_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./PrescripcionProductionReport.vue?vue&type=template&id=2078d65e&scoped=true& */ "./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=template&id=2078d65e&scoped=true&");
/* harmony import */ var _PrescripcionProductionReport_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./PrescripcionProductionReport.vue?vue&type=script&lang=js& */ "./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _PrescripcionProductionReport_vue_vue_type_style_index_0_id_2078d65e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ./PrescripcionProductionReport.vue?vue&type=style&index=0&id=2078d65e&scoped=true&lang=css& */ "./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=style&index=0&id=2078d65e&scoped=true&lang=css&");
/* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! ../../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");






/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_3__["default"])(
  _PrescripcionProductionReport_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _PrescripcionProductionReport_vue_vue_type_template_id_2078d65e_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"],
  _PrescripcionProductionReport_vue_vue_type_template_id_2078d65e_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  "2078d65e",
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=script&lang=js&":
/*!*********************************************************************************************************!*\
  !*** ./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=script&lang=js& ***!
  \*********************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionProductionReport_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/babel-loader/lib??ref--4-0!../../../../../node_modules/vue-loader/lib??vue-loader-options!./PrescripcionProductionReport.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionProductionReport_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=style&index=0&id=2078d65e&scoped=true&lang=css&":
/*!*****************************************************************************************************************************************!*\
  !*** ./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=style&index=0&id=2078d65e&scoped=true&lang=css& ***!
  \*****************************************************************************************************************************************/
/*! no static exports found */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionProductionReport_vue_vue_type_style_index_0_id_2078d65e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/style-loader!../../../../../node_modules/css-loader??ref--6-1!../../../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../../../node_modules/postcss-loader/src??ref--6-2!../../../../../node_modules/vue-loader/lib??vue-loader-options!./PrescripcionProductionReport.vue?vue&type=style&index=0&id=2078d65e&scoped=true&lang=css& */ "./node_modules/style-loader/index.js!./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=style&index=0&id=2078d65e&scoped=true&lang=css&");
/* harmony import */ var _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionProductionReport_vue_vue_type_style_index_0_id_2078d65e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionProductionReport_vue_vue_type_style_index_0_id_2078d65e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__);
/* harmony reexport (unknown) */ for(var __WEBPACK_IMPORT_KEY__ in _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionProductionReport_vue_vue_type_style_index_0_id_2078d65e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__) if(["default"].indexOf(__WEBPACK_IMPORT_KEY__) < 0) (function(key) { __webpack_require__.d(__webpack_exports__, key, function() { return _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionProductionReport_vue_vue_type_style_index_0_id_2078d65e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__[key]; }) }(__WEBPACK_IMPORT_KEY__));


/***/ }),

/***/ "./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=template&id=2078d65e&scoped=true&":
/*!***************************************************************************************************************************!*\
  !*** ./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=template&id=2078d65e&scoped=true& ***!
  \***************************************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionProductionReport_vue_vue_type_template_id_2078d65e_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/babel-loader/lib??ref--4-0!../../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../../../node_modules/vue-loader/lib??vue-loader-options!./PrescripcionProductionReport.vue?vue&type=template&id=2078d65e&scoped=true& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=template&id=2078d65e&scoped=true&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionProductionReport_vue_vue_type_template_id_2078d65e_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionProductionReport_vue_vue_type_template_id_2078d65e_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ })

}]);
=======
/*! For license information please see 9.js.LICENSE.txt */
(window.webpackJsonp=window.webpackJsonp||[]).push([[9],{cGIy:function(e,t,r){"use strict";r.r(t);function o(e){return(o="function"==typeof Symbol&&"symbol"==typeof Symbol.iterator?function(e){return typeof e}:function(e){return e&&"function"==typeof Symbol&&e.constructor===Symbol&&e!==Symbol.prototype?"symbol":typeof e})(e)}function n(){n=function(){return t};var e,t={},r=Object.prototype,a=r.hasOwnProperty,i=Object.defineProperty||function(e,t,r){e[t]=r.value},s="function"==typeof Symbol?Symbol:{},l=s.iterator||"@@iterator",c=s.asyncIterator||"@@asyncIterator",u=s.toStringTag||"@@toStringTag";function f(e,t,r){return Object.defineProperty(e,t,{value:r,enumerable:!0,configurable:!0,writable:!0}),e[t]}try{f({},"")}catch(e){f=function(e,t,r){return e[t]=r}}function d(e,t,r,o){var n=t&&t.prototype instanceof g?t:g,a=Object.create(n.prototype),s=new T(o||[]);return i(a,"_invoke",{value:P(e,r,s)}),a}function m(e,t,r){try{return{type:"normal",arg:e.call(t,r)}}catch(e){return{type:"throw",arg:e}}}t.wrap=d;var h="suspendedStart",p="executing",v="completed",y={};function g(){}function b(){}function x(){}var w={};f(w,l,(function(){return this}));var E=Object.getPrototypeOf,S=E&&E(E($([])));S&&S!==r&&a.call(S,l)&&(w=S);var k=x.prototype=g.prototype=Object.create(w);function L(e){["next","throw","return"].forEach((function(t){f(e,t,(function(e){return this._invoke(t,e)}))}))}function _(e,t){function r(n,i,s,l){var c=m(e[n],e,i);if("throw"!==c.type){var u=c.arg,f=u.value;return f&&"object"==o(f)&&a.call(f,"__await")?t.resolve(f.__await).then((function(e){r("next",e,s,l)}),(function(e){r("throw",e,s,l)})):t.resolve(f).then((function(e){u.value=e,s(u)}),(function(e){return r("throw",e,s,l)}))}l(c.arg)}var n;i(this,"_invoke",{value:function(e,o){function a(){return new t((function(t,n){r(e,o,t,n)}))}return n=n?n.then(a,a):a()}})}function P(t,r,o){var n=h;return function(a,i){if(n===p)throw new Error("Generator is already running");if(n===v){if("throw"===a)throw i;return{value:e,done:!0}}for(o.method=a,o.arg=i;;){var s=o.delegate;if(s){var l=O(s,o);if(l){if(l===y)continue;return l}}if("next"===o.method)o.sent=o._sent=o.arg;else if("throw"===o.method){if(n===h)throw n=v,o.arg;o.dispatchException(o.arg)}else"return"===o.method&&o.abrupt("return",o.arg);n=p;var c=m(t,r,o);if("normal"===c.type){if(n=o.done?v:"suspendedYield",c.arg===y)continue;return{value:c.arg,done:o.done}}"throw"===c.type&&(n=v,o.method="throw",o.arg=c.arg)}}}function O(t,r){var o=r.method,n=t.iterator[o];if(n===e)return r.delegate=null,"throw"===o&&t.iterator.return&&(r.method="return",r.arg=e,O(t,r),"throw"===r.method)||"return"!==o&&(r.method="throw",r.arg=new TypeError("The iterator does not provide a '"+o+"' method")),y;var a=m(n,t.iterator,r.arg);if("throw"===a.type)return r.method="throw",r.arg=a.arg,r.delegate=null,y;var i=a.arg;return i?i.done?(r[t.resultName]=i.value,r.next=t.nextLoc,"return"!==r.method&&(r.method="next",r.arg=e),r.delegate=null,y):i:(r.method="throw",r.arg=new TypeError("iterator result is not an object"),r.delegate=null,y)}function I(e){var t={tryLoc:e[0]};1 in e&&(t.catchLoc=e[1]),2 in e&&(t.finallyLoc=e[2],t.afterLoc=e[3]),this.tryEntries.push(t)}function F(e){var t=e.completion||{};t.type="normal",delete t.arg,e.completion=t}function T(e){this.tryEntries=[{tryLoc:"root"}],e.forEach(I,this),this.reset(!0)}function $(t){if(t||""===t){var r=t[l];if(r)return r.call(t);if("function"==typeof t.next)return t;if(!isNaN(t.length)){var n=-1,i=function r(){for(;++n<t.length;)if(a.call(t,n))return r.value=t[n],r.done=!1,r;return r.value=e,r.done=!0,r};return i.next=i}}throw new TypeError(o(t)+" is not iterable")}return b.prototype=x,i(k,"constructor",{value:x,configurable:!0}),i(x,"constructor",{value:b,configurable:!0}),b.displayName=f(x,u,"GeneratorFunction"),t.isGeneratorFunction=function(e){var t="function"==typeof e&&e.constructor;return!!t&&(t===b||"GeneratorFunction"===(t.displayName||t.name))},t.mark=function(e){return Object.setPrototypeOf?Object.setPrototypeOf(e,x):(e.__proto__=x,f(e,u,"GeneratorFunction")),e.prototype=Object.create(k),e},t.awrap=function(e){return{__await:e}},L(_.prototype),f(_.prototype,c,(function(){return this})),t.AsyncIterator=_,t.async=function(e,r,o,n,a){void 0===a&&(a=Promise);var i=new _(d(e,r,o,n),a);return t.isGeneratorFunction(r)?i:i.next().then((function(e){return e.done?e.value:i.next()}))},L(k),f(k,u,"Generator"),f(k,l,(function(){return this})),f(k,"toString",(function(){return"[object Generator]"})),t.keys=function(e){var t=Object(e),r=[];for(var o in t)r.push(o);return r.reverse(),function e(){for(;r.length;){var o=r.pop();if(o in t)return e.value=o,e.done=!1,e}return e.done=!0,e}},t.values=$,T.prototype={constructor:T,reset:function(t){if(this.prev=0,this.next=0,this.sent=this._sent=e,this.done=!1,this.delegate=null,this.method="next",this.arg=e,this.tryEntries.forEach(F),!t)for(var r in this)"t"===r.charAt(0)&&a.call(this,r)&&!isNaN(+r.slice(1))&&(this[r]=e)},stop:function(){this.done=!0;var e=this.tryEntries[0].completion;if("throw"===e.type)throw e.arg;return this.rval},dispatchException:function(t){if(this.done)throw t;var r=this;function o(o,n){return s.type="throw",s.arg=t,r.next=o,n&&(r.method="next",r.arg=e),!!n}for(var n=this.tryEntries.length-1;n>=0;--n){var i=this.tryEntries[n],s=i.completion;if("root"===i.tryLoc)return o("end");if(i.tryLoc<=this.prev){var l=a.call(i,"catchLoc"),c=a.call(i,"finallyLoc");if(l&&c){if(this.prev<i.catchLoc)return o(i.catchLoc,!0);if(this.prev<i.finallyLoc)return o(i.finallyLoc)}else if(l){if(this.prev<i.catchLoc)return o(i.catchLoc,!0)}else{if(!c)throw new Error("try statement without catch or finally");if(this.prev<i.finallyLoc)return o(i.finallyLoc)}}}},abrupt:function(e,t){for(var r=this.tryEntries.length-1;r>=0;--r){var o=this.tryEntries[r];if(o.tryLoc<=this.prev&&a.call(o,"finallyLoc")&&this.prev<o.finallyLoc){var n=o;break}}n&&("break"===e||"continue"===e)&&n.tryLoc<=t&&t<=n.finallyLoc&&(n=null);var i=n?n.completion:{};return i.type=e,i.arg=t,n?(this.method="next",this.next=n.finallyLoc,y):this.complete(i)},complete:function(e,t){if("throw"===e.type)throw e.arg;return"break"===e.type||"continue"===e.type?this.next=e.arg:"return"===e.type?(this.rval=this.arg=e.arg,this.method="return",this.next="end"):"normal"===e.type&&t&&(this.next=t),y},finish:function(e){for(var t=this.tryEntries.length-1;t>=0;--t){var r=this.tryEntries[t];if(r.finallyLoc===e)return this.complete(r.completion,r.afterLoc),F(r),y}},catch:function(e){for(var t=this.tryEntries.length-1;t>=0;--t){var r=this.tryEntries[t];if(r.tryLoc===e){var o=r.completion;if("throw"===o.type){var n=o.arg;F(r)}return n}}throw new Error("illegal catch attempt")},delegateYield:function(t,r,o){return this.delegate={iterator:$(t),resultName:r,nextLoc:o},"next"===this.method&&(this.arg=e),y}},t}function a(e,t,r,o,n,a,i){try{var s=e[a](i),l=s.value}catch(e){return void r(e)}s.done?t(l):Promise.resolve(l).then(o,n)}function i(e){return function(){var t=this,r=arguments;return new Promise((function(o,n){var i=e.apply(t,r);function s(e){a(i,o,n,s,l,"next",e)}function l(e){a(i,o,n,s,l,"throw",e)}s(void 0)}))}}var s={props:{idSolicitud:{type:Number/String,require:!0},value:{type:Number/String,default:null},action:{type:String,default:"create"},readonly:{type:Boolean,default:!1}},data:function(){return{name:"ExamenFisicoForm",url:"/bancosangre/donacion/examen-fisico",original:null,meta:[],form:new Form({id:null,SolicitudId:null,EspecialistaId:null,Peso:null,Talla:null,PresionSistolica:null,PresionDiastolica:null,FrecCardiaca:null,Temperatura:null,AccesVenosoId:null,EstadoExamenFisicoId:null,Observacion:null})}},computed:{valueCmp:{get:function(){return this.value},set:function(e){this.$emit("input",e)}},altered:function(){return this.original!=JSON.stringify(this.form.data())}},watch:{"form.id":{handler:function(e){this.valueCmp=e},deep:!0},value:function(e){this.form.id=e}},mounted:function(){this.getMeta(),this.form.SolicitudId=this.idSolicitud,this.original=JSON.stringify(this.form.data()),this.find()},methods:{resetAltered:function(){this.original=JSON.stringify(this.form.data())},cleanForm:function(){this.form.clear(),this.form.reset(),this.resetAltered()},find:function(){var e=this;return i(n().mark((function t(){var r,o;return n().wrap((function(t){for(;;)switch(t.prev=t.next){case 0:if(console.log("find examen fisico",e.value),!e.isNull(e.value)){t.next=3;break}return t.abrupt("return");case 3:return t.prev=3,t.next=6,e.form.get("".concat(e.url,"/").concat(e.value));case 6:r=t.sent,o=r.data,e.form.fill(o),e.resetAltered(),t.next=15;break;case 12:t.prev=12,t.t0=t.catch(3),e.$toast2("error",t.t0);case 15:case"end":return t.stop()}}),t,null,[[3,12]])})))()},getMeta:function(){var e=this;return i(n().mark((function t(){var r,o,a;return n().wrap((function(t){for(;;)switch(t.prev=t.next){case 0:if(0==e.meta.length){t.next=2;break}return t.abrupt("return");case 2:return t.prev=2,e.form.busy=!0,r={service:"getMetaCRUDExamenFisico"},t.next=7,e.form.get("/bancosangre/common",{params:r});case 7:o=t.sent,a=o.data,e.meta=a,t.next=15;break;case 12:t.prev=12,t.t0=t.catch(2),e.$toast2("error",t.t0);case 15:return t.prev=15,e.form.busy=!1,t.finish(15);case 18:case"end":return t.stop()}}),t,null,[[2,12,15,18]])})))()},save:function(){var e=this;return i(n().mark((function t(){var r,o,a,i;return n().wrap((function(t){for(;;)switch(t.prev=t.next){case 0:return t.prev=0,e.form.busy=!0,r=e.url,"put"==(o=e.form.id?"put":"post")&&(r+="/".concat(e.form.id)),e.form.SolicitudId=e.idSolicitud,t.next=8,e.form.submit(o,r);case 8:a=t.sent,i=a.data,e.$emit("submit",i),e.form.fill(i),e.resetAltered(),e.$toast2("success","Examen Fisico Guardado"),t.next=19;break;case 16:t.prev=16,t.t0=t.catch(0),e.$toast2("error",t.t0);case 19:return t.prev=19,e.form.busy=!1,t.finish(19);case 22:case"end":return t.stop()}}),t,null,[[0,16,19,22]])})))()}}},l=r("KHd+"),c=Object(l.a)(s,(function(){var e=this,t=e._self._c;return t("v-card",[t("v-card-text",[t("v-row",{attrs:{dense:""}},[t("v-col",{attrs:{cols:"12"}},[t("v-autocomplete",{attrs:{loading:e.form.busy,dense:"",outlined:"",items:e.meta.especialistas,label:"Especialista","hide-details":"auto",readonly:e.readonly,"error-messages":e.form.errors.get("EspecialistaId")},model:{value:e.form.EspecialistaId,callback:function(t){e.$set(e.form,"EspecialistaId",t)},expression:"form.EspecialistaId"}})],1),e._v(" "),t("v-col",{attrs:{cols:"2"}},[t("v-text-field",{attrs:{dense:"",outlined:"",loading:e.form.busy,label:"Peso (Kgrs)",clearable:"","hide-details":"auto","error-messages":e.form.errors.get("Peso"),readonly:e.readonly},model:{value:e.form.Peso,callback:function(t){e.$set(e.form,"Peso",t)},expression:"form.Peso"}})],1),e._v(" "),t("v-col",{attrs:{cols:"2"}},[t("v-text-field",{attrs:{dense:"",outlined:"",loading:e.form.busy,label:"Talla (Mt.)",clearable:"","hide-details":"auto","error-messages":e.form.errors.get("Talla"),readonly:e.readonly},model:{value:e.form.Talla,callback:function(t){e.$set(e.form,"Talla",t)},expression:"form.Talla"}})],1),e._v(" "),t("v-col",{attrs:{cols:"2"}},[t("v-text-field",{attrs:{dense:"",outlined:"",loading:e.form.busy,label:"Pres. Art. Sisto.(mmHg)",clearable:"","hide-details":"auto","error-messages":e.form.errors.get("PresionSistolica"),readonly:e.readonly},model:{value:e.form.PresionSistolica,callback:function(t){e.$set(e.form,"PresionSistolica",t)},expression:"form.PresionSistolica"}})],1),e._v(" "),t("v-col",{attrs:{cols:"2"}},[t("v-text-field",{attrs:{dense:"",outlined:"",loading:e.form.busy,label:"Pres. Art. Diasto.(mmHg)",clearable:"","hide-details":"auto","error-messages":e.form.errors.get("PresionDiastolica"),readonly:e.readonly},model:{value:e.form.PresionDiastolica,callback:function(t){e.$set(e.form,"PresionDiastolica",t)},expression:"form.PresionDiastolica"}})],1),e._v(" "),t("v-col",{attrs:{cols:"2"}},[t("v-text-field",{attrs:{dense:"",outlined:"",loading:e.form.busy,label:"Temperatura",clearable:"","hide-details":"auto","error-messages":e.form.errors.get("Temperatura"),readonly:e.readonly},model:{value:e.form.Temperatura,callback:function(t){e.$set(e.form,"Temperatura",t)},expression:"form.Temperatura"}})],1),e._v(" "),t("v-col",{attrs:{cols:"2"}},[t("v-text-field",{attrs:{dense:"",outlined:"",loading:e.form.busy,label:"Frec. Card. (I/min)",clearable:"","hide-details":"auto","error-messages":e.form.errors.get("FrecCardiaca"),readonly:e.readonly},model:{value:e.form.FrecCardiaca,callback:function(t){e.$set(e.form,"FrecCardiaca",t)},expression:"form.FrecCardiaca"}})],1),e._v(" "),t("v-col",{attrs:{cols:"3"}},[t("v-select",{attrs:{dense:"",outlined:"",loading:e.form.busy,items:e.meta.accesos_venosos,label:"Acceso Venoso","hide-details":"auto","error-messages":e.form.errors.get("AccesVenosoId"),readonly:e.readonly},model:{value:e.form.AccesVenosoId,callback:function(t){e.$set(e.form,"AccesVenosoId",t)},expression:"form.AccesVenosoId"}})],1),e._v(" "),t("v-col",{attrs:{cols:"12"}},[t("v-select",{attrs:{dense:"",outlined:"",loading:e.form.busy,items:e.meta.estados_examen,label:"Estado Examen","hide-details":"auto","error-messages":e.form.errors.get("EstadoExamenFisicoId"),readonly:e.readonly},model:{value:e.form.EstadoExamenFisicoId,callback:function(t){e.$set(e.form,"EstadoExamenFisicoId",t)},expression:"form.EstadoExamenFisicoId"}})],1),e._v(" "),t("v-col",{attrs:{cols:"12"}},[t("v-textarea",{attrs:{dense:"",outlined:"","hide-details":"auto",rows:"3",label:"Observaciones","error-messages":e.form.errors.get("Observacion")},model:{value:e.form.Observacion,callback:function(t){e.$set(e.form,"Observacion",t)},expression:"form.Observacion"}})],1)],1)],1)],1)}),[],!1,null,null,null);t.default=c.exports}}]);
>>>>>>> 0b8ac9b8c1b9cb6a306437ae4d88ed14dcd03bd5
=======
/***/ })

}]);
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
=======
/*! For license information please see 9.js.LICENSE.txt */
(window.webpackJsonp=window.webpackJsonp||[]).push([[9],{cGIy:function(e,t,r){"use strict";r.r(t);function o(e){return(o="function"==typeof Symbol&&"symbol"==typeof Symbol.iterator?function(e){return typeof e}:function(e){return e&&"function"==typeof Symbol&&e.constructor===Symbol&&e!==Symbol.prototype?"symbol":typeof e})(e)}function n(){n=function(){return t};var e,t={},r=Object.prototype,a=r.hasOwnProperty,i=Object.defineProperty||function(e,t,r){e[t]=r.value},s="function"==typeof Symbol?Symbol:{},l=s.iterator||"@@iterator",c=s.asyncIterator||"@@asyncIterator",u=s.toStringTag||"@@toStringTag";function f(e,t,r){return Object.defineProperty(e,t,{value:r,enumerable:!0,configurable:!0,writable:!0}),e[t]}try{f({},"")}catch(e){f=function(e,t,r){return e[t]=r}}function d(e,t,r,o){var n=t&&t.prototype instanceof g?t:g,a=Object.create(n.prototype),s=new T(o||[]);return i(a,"_invoke",{value:P(e,r,s)}),a}function m(e,t,r){try{return{type:"normal",arg:e.call(t,r)}}catch(e){return{type:"throw",arg:e}}}t.wrap=d;var h="suspendedStart",p="executing",v="completed",y={};function g(){}function b(){}function x(){}var w={};f(w,l,(function(){return this}));var E=Object.getPrototypeOf,S=E&&E(E($([])));S&&S!==r&&a.call(S,l)&&(w=S);var k=x.prototype=g.prototype=Object.create(w);function L(e){["next","throw","return"].forEach((function(t){f(e,t,(function(e){return this._invoke(t,e)}))}))}function _(e,t){function r(n,i,s,l){var c=m(e[n],e,i);if("throw"!==c.type){var u=c.arg,f=u.value;return f&&"object"==o(f)&&a.call(f,"__await")?t.resolve(f.__await).then((function(e){r("next",e,s,l)}),(function(e){r("throw",e,s,l)})):t.resolve(f).then((function(e){u.value=e,s(u)}),(function(e){return r("throw",e,s,l)}))}l(c.arg)}var n;i(this,"_invoke",{value:function(e,o){function a(){return new t((function(t,n){r(e,o,t,n)}))}return n=n?n.then(a,a):a()}})}function P(t,r,o){var n=h;return function(a,i){if(n===p)throw new Error("Generator is already running");if(n===v){if("throw"===a)throw i;return{value:e,done:!0}}for(o.method=a,o.arg=i;;){var s=o.delegate;if(s){var l=O(s,o);if(l){if(l===y)continue;return l}}if("next"===o.method)o.sent=o._sent=o.arg;else if("throw"===o.method){if(n===h)throw n=v,o.arg;o.dispatchException(o.arg)}else"return"===o.method&&o.abrupt("return",o.arg);n=p;var c=m(t,r,o);if("normal"===c.type){if(n=o.done?v:"suspendedYield",c.arg===y)continue;return{value:c.arg,done:o.done}}"throw"===c.type&&(n=v,o.method="throw",o.arg=c.arg)}}}function O(t,r){var o=r.method,n=t.iterator[o];if(n===e)return r.delegate=null,"throw"===o&&t.iterator.return&&(r.method="return",r.arg=e,O(t,r),"throw"===r.method)||"return"!==o&&(r.method="throw",r.arg=new TypeError("The iterator does not provide a '"+o+"' method")),y;var a=m(n,t.iterator,r.arg);if("throw"===a.type)return r.method="throw",r.arg=a.arg,r.delegate=null,y;var i=a.arg;return i?i.done?(r[t.resultName]=i.value,r.next=t.nextLoc,"return"!==r.method&&(r.method="next",r.arg=e),r.delegate=null,y):i:(r.method="throw",r.arg=new TypeError("iterator result is not an object"),r.delegate=null,y)}function I(e){var t={tryLoc:e[0]};1 in e&&(t.catchLoc=e[1]),2 in e&&(t.finallyLoc=e[2],t.afterLoc=e[3]),this.tryEntries.push(t)}function F(e){var t=e.completion||{};t.type="normal",delete t.arg,e.completion=t}function T(e){this.tryEntries=[{tryLoc:"root"}],e.forEach(I,this),this.reset(!0)}function $(t){if(t||""===t){var r=t[l];if(r)return r.call(t);if("function"==typeof t.next)return t;if(!isNaN(t.length)){var n=-1,i=function r(){for(;++n<t.length;)if(a.call(t,n))return r.value=t[n],r.done=!1,r;return r.value=e,r.done=!0,r};return i.next=i}}throw new TypeError(o(t)+" is not iterable")}return b.prototype=x,i(k,"constructor",{value:x,configurable:!0}),i(x,"constructor",{value:b,configurable:!0}),b.displayName=f(x,u,"GeneratorFunction"),t.isGeneratorFunction=function(e){var t="function"==typeof e&&e.constructor;return!!t&&(t===b||"GeneratorFunction"===(t.displayName||t.name))},t.mark=function(e){return Object.setPrototypeOf?Object.setPrototypeOf(e,x):(e.__proto__=x,f(e,u,"GeneratorFunction")),e.prototype=Object.create(k),e},t.awrap=function(e){return{__await:e}},L(_.prototype),f(_.prototype,c,(function(){return this})),t.AsyncIterator=_,t.async=function(e,r,o,n,a){void 0===a&&(a=Promise);var i=new _(d(e,r,o,n),a);return t.isGeneratorFunction(r)?i:i.next().then((function(e){return e.done?e.value:i.next()}))},L(k),f(k,u,"Generator"),f(k,l,(function(){return this})),f(k,"toString",(function(){return"[object Generator]"})),t.keys=function(e){var t=Object(e),r=[];for(var o in t)r.push(o);return r.reverse(),function e(){for(;r.length;){var o=r.pop();if(o in t)return e.value=o,e.done=!1,e}return e.done=!0,e}},t.values=$,T.prototype={constructor:T,reset:function(t){if(this.prev=0,this.next=0,this.sent=this._sent=e,this.done=!1,this.delegate=null,this.method="next",this.arg=e,this.tryEntries.forEach(F),!t)for(var r in this)"t"===r.charAt(0)&&a.call(this,r)&&!isNaN(+r.slice(1))&&(this[r]=e)},stop:function(){this.done=!0;var e=this.tryEntries[0].completion;if("throw"===e.type)throw e.arg;return this.rval},dispatchException:function(t){if(this.done)throw t;var r=this;function o(o,n){return s.type="throw",s.arg=t,r.next=o,n&&(r.method="next",r.arg=e),!!n}for(var n=this.tryEntries.length-1;n>=0;--n){var i=this.tryEntries[n],s=i.completion;if("root"===i.tryLoc)return o("end");if(i.tryLoc<=this.prev){var l=a.call(i,"catchLoc"),c=a.call(i,"finallyLoc");if(l&&c){if(this.prev<i.catchLoc)return o(i.catchLoc,!0);if(this.prev<i.finallyLoc)return o(i.finallyLoc)}else if(l){if(this.prev<i.catchLoc)return o(i.catchLoc,!0)}else{if(!c)throw new Error("try statement without catch or finally");if(this.prev<i.finallyLoc)return o(i.finallyLoc)}}}},abrupt:function(e,t){for(var r=this.tryEntries.length-1;r>=0;--r){var o=this.tryEntries[r];if(o.tryLoc<=this.prev&&a.call(o,"finallyLoc")&&this.prev<o.finallyLoc){var n=o;break}}n&&("break"===e||"continue"===e)&&n.tryLoc<=t&&t<=n.finallyLoc&&(n=null);var i=n?n.completion:{};return i.type=e,i.arg=t,n?(this.method="next",this.next=n.finallyLoc,y):this.complete(i)},complete:function(e,t){if("throw"===e.type)throw e.arg;return"break"===e.type||"continue"===e.type?this.next=e.arg:"return"===e.type?(this.rval=this.arg=e.arg,this.method="return",this.next="end"):"normal"===e.type&&t&&(this.next=t),y},finish:function(e){for(var t=this.tryEntries.length-1;t>=0;--t){var r=this.tryEntries[t];if(r.finallyLoc===e)return this.complete(r.completion,r.afterLoc),F(r),y}},catch:function(e){for(var t=this.tryEntries.length-1;t>=0;--t){var r=this.tryEntries[t];if(r.tryLoc===e){var o=r.completion;if("throw"===o.type){var n=o.arg;F(r)}return n}}throw new Error("illegal catch attempt")},delegateYield:function(t,r,o){return this.delegate={iterator:$(t),resultName:r,nextLoc:o},"next"===this.method&&(this.arg=e),y}},t}function a(e,t,r,o,n,a,i){try{var s=e[a](i),l=s.value}catch(e){return void r(e)}s.done?t(l):Promise.resolve(l).then(o,n)}function i(e){return function(){var t=this,r=arguments;return new Promise((function(o,n){var i=e.apply(t,r);function s(e){a(i,o,n,s,l,"next",e)}function l(e){a(i,o,n,s,l,"throw",e)}s(void 0)}))}}var s={props:{idSolicitud:{type:Number/String,require:!0},value:{type:Number/String,default:null},action:{type:String,default:"create"},readonly:{type:Boolean,default:!1}},data:function(){return{name:"ExamenFisicoForm",url:"/bancosangre/donacion/examen-fisico",original:null,meta:[],form:new Form({id:null,SolicitudId:null,EspecialistaId:null,Peso:null,Talla:null,PresionSistolica:null,PresionDiastolica:null,FrecCardiaca:null,Temperatura:null,AccesVenosoId:null,EstadoExamenFisicoId:null,Observacion:null})}},computed:{valueCmp:{get:function(){return this.value},set:function(e){this.$emit("input",e)}},altered:function(){return this.original!=JSON.stringify(this.form.data())}},watch:{"form.id":{handler:function(e){this.valueCmp=e},deep:!0},value:function(e){this.form.id=e}},mounted:function(){this.getMeta(),this.form.SolicitudId=this.idSolicitud,this.original=JSON.stringify(this.form.data()),this.find()},methods:{resetAltered:function(){this.original=JSON.stringify(this.form.data())},cleanForm:function(){this.form.clear(),this.form.reset(),this.resetAltered()},find:function(){var e=this;return i(n().mark((function t(){var r,o;return n().wrap((function(t){for(;;)switch(t.prev=t.next){case 0:if(console.log("find examen fisico",e.value),!e.isNull(e.value)){t.next=3;break}return t.abrupt("return");case 3:return t.prev=3,t.next=6,e.form.get("".concat(e.url,"/").concat(e.value));case 6:r=t.sent,o=r.data,e.form.fill(o),e.resetAltered(),t.next=15;break;case 12:t.prev=12,t.t0=t.catch(3),e.$toast2("error",t.t0);case 15:case"end":return t.stop()}}),t,null,[[3,12]])})))()},getMeta:function(){var e=this;return i(n().mark((function t(){var r,o,a;return n().wrap((function(t){for(;;)switch(t.prev=t.next){case 0:if(0==e.meta.length){t.next=2;break}return t.abrupt("return");case 2:return t.prev=2,e.form.busy=!0,r={service:"getMetaCRUDExamenFisico"},t.next=7,e.form.get("/bancosangre/common",{params:r});case 7:o=t.sent,a=o.data,e.meta=a,t.next=15;break;case 12:t.prev=12,t.t0=t.catch(2),e.$toast2("error",t.t0);case 15:return t.prev=15,e.form.busy=!1,t.finish(15);case 18:case"end":return t.stop()}}),t,null,[[2,12,15,18]])})))()},save:function(){var e=this;return i(n().mark((function t(){var r,o,a,i;return n().wrap((function(t){for(;;)switch(t.prev=t.next){case 0:return t.prev=0,e.form.busy=!0,r=e.url,"put"==(o=e.form.id?"put":"post")&&(r+="/".concat(e.form.id)),e.form.SolicitudId=e.idSolicitud,t.next=8,e.form.submit(o,r);case 8:a=t.sent,i=a.data,e.$emit("submit",i),e.form.fill(i),e.resetAltered(),e.$toast2("success","Examen Fisico Guardado"),t.next=19;break;case 16:t.prev=16,t.t0=t.catch(0),e.$toast2("error",t.t0);case 19:return t.prev=19,e.form.busy=!1,t.finish(19);case 22:case"end":return t.stop()}}),t,null,[[0,16,19,22]])})))()}}},l=r("KHd+"),c=Object(l.a)(s,(function(){var e=this,t=e._self._c;return t("v-card",[t("v-card-text",[t("v-row",{attrs:{dense:""}},[t("v-col",{attrs:{cols:"12"}},[t("v-autocomplete",{attrs:{loading:e.form.busy,dense:"",outlined:"",items:e.meta.especialistas,label:"Especialista","hide-details":"auto",readonly:e.readonly,"error-messages":e.form.errors.get("EspecialistaId")},model:{value:e.form.EspecialistaId,callback:function(t){e.$set(e.form,"EspecialistaId",t)},expression:"form.EspecialistaId"}})],1),e._v(" "),t("v-col",{attrs:{cols:"2"}},[t("v-text-field",{attrs:{dense:"",outlined:"",loading:e.form.busy,label:"Peso (Kgrs)",clearable:"","hide-details":"auto","error-messages":e.form.errors.get("Peso"),readonly:e.readonly},model:{value:e.form.Peso,callback:function(t){e.$set(e.form,"Peso",t)},expression:"form.Peso"}})],1),e._v(" "),t("v-col",{attrs:{cols:"2"}},[t("v-text-field",{attrs:{dense:"",outlined:"",loading:e.form.busy,label:"Talla (Mt.)",clearable:"","hide-details":"auto","error-messages":e.form.errors.get("Talla"),readonly:e.readonly},model:{value:e.form.Talla,callback:function(t){e.$set(e.form,"Talla",t)},expression:"form.Talla"}})],1),e._v(" "),t("v-col",{attrs:{cols:"2"}},[t("v-text-field",{attrs:{dense:"",outlined:"",loading:e.form.busy,label:"Pres. Art. Sisto.(mmHg)",clearable:"","hide-details":"auto","error-messages":e.form.errors.get("PresionSistolica"),readonly:e.readonly},model:{value:e.form.PresionSistolica,callback:function(t){e.$set(e.form,"PresionSistolica",t)},expression:"form.PresionSistolica"}})],1),e._v(" "),t("v-col",{attrs:{cols:"2"}},[t("v-text-field",{attrs:{dense:"",outlined:"",loading:e.form.busy,label:"Pres. Art. Diasto.(mmHg)",clearable:"","hide-details":"auto","error-messages":e.form.errors.get("PresionDiastolica"),readonly:e.readonly},model:{value:e.form.PresionDiastolica,callback:function(t){e.$set(e.form,"PresionDiastolica",t)},expression:"form.PresionDiastolica"}})],1),e._v(" "),t("v-col",{attrs:{cols:"2"}},[t("v-text-field",{attrs:{dense:"",outlined:"",loading:e.form.busy,label:"Temperatura",clearable:"","hide-details":"auto","error-messages":e.form.errors.get("Temperatura"),readonly:e.readonly},model:{value:e.form.Temperatura,callback:function(t){e.$set(e.form,"Temperatura",t)},expression:"form.Temperatura"}})],1),e._v(" "),t("v-col",{attrs:{cols:"2"}},[t("v-text-field",{attrs:{dense:"",outlined:"",loading:e.form.busy,label:"Frec. Card. (I/min)",clearable:"","hide-details":"auto","error-messages":e.form.errors.get("FrecCardiaca"),readonly:e.readonly},model:{value:e.form.FrecCardiaca,callback:function(t){e.$set(e.form,"FrecCardiaca",t)},expression:"form.FrecCardiaca"}})],1),e._v(" "),t("v-col",{attrs:{cols:"3"}},[t("v-select",{attrs:{dense:"",outlined:"",loading:e.form.busy,items:e.meta.accesos_venosos,label:"Acceso Venoso","hide-details":"auto","error-messages":e.form.errors.get("AccesVenosoId"),readonly:e.readonly},model:{value:e.form.AccesVenosoId,callback:function(t){e.$set(e.form,"AccesVenosoId",t)},expression:"form.AccesVenosoId"}})],1),e._v(" "),t("v-col",{attrs:{cols:"12"}},[t("v-select",{attrs:{dense:"",outlined:"",loading:e.form.busy,items:e.meta.estados_examen,label:"Estado Examen","hide-details":"auto","error-messages":e.form.errors.get("EstadoExamenFisicoId"),readonly:e.readonly},model:{value:e.form.EstadoExamenFisicoId,callback:function(t){e.$set(e.form,"EstadoExamenFisicoId",t)},expression:"form.EstadoExamenFisicoId"}})],1),e._v(" "),t("v-col",{attrs:{cols:"12"}},[t("v-textarea",{attrs:{dense:"",outlined:"","hide-details":"auto",rows:"3",label:"Observaciones","error-messages":e.form.errors.get("Observacion")},model:{value:e.form.Observacion,callback:function(t){e.$set(e.form,"Observacion",t)},expression:"form.Observacion"}})],1)],1)],1)],1)}),[],!1,null,null,null);t.default=c.exports}}]);
>>>>>>> 5d152d22012246db08ce744145c08cabc69ace55
