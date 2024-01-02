(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[9],{

<<<<<<< HEAD
/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=script&lang=js&":
/*!*****************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=script&lang=js& ***!
  \*****************************************************************************************************************************************************************************************************/
=======
/***/ "./Modules/BancoSangre/Resources/assets/js/views/seleccion/components/SeleccionFilters.vue":
/*!*************************************************************************************************!*\
  !*** ./Modules/BancoSangre/Resources/assets/js/views/seleccion/components/SeleccionFilters.vue ***!
  \*************************************************************************************************/
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1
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
/* harmony import */ var _SeleccionFilters_vue_vue_type_template_id_b513dec0___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./SeleccionFilters.vue?vue&type=template&id=b513dec0& */ "./Modules/BancoSangre/Resources/assets/js/views/seleccion/components/SeleccionFilters.vue?vue&type=template&id=b513dec0&");
/* harmony import */ var _SeleccionFilters_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./SeleccionFilters.vue?vue&type=script&lang=js& */ "./Modules/BancoSangre/Resources/assets/js/views/seleccion/components/SeleccionFilters.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ../../../../../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");





/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__["default"])(
  _SeleccionFilters_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _SeleccionFilters_vue_vue_type_template_id_b513dec0___WEBPACK_IMPORTED_MODULE_0__["render"],
  _SeleccionFilters_vue_vue_type_template_id_b513dec0___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  null,
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "Modules/BancoSangre/Resources/assets/js/views/seleccion/components/SeleccionFilters.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./Modules/BancoSangre/Resources/assets/js/views/seleccion/components/SeleccionFilters.vue?vue&type=script&lang=js&":
/*!**************************************************************************************************************************!*\
  !*** ./Modules/BancoSangre/Resources/assets/js/views/seleccion/components/SeleccionFilters.vue?vue&type=script&lang=js& ***!
  \**************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_SeleccionFilters_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../../../../node_modules/babel-loader/lib??ref--4-0!../../../../../../../../node_modules/vue-loader/lib??vue-loader-options!./SeleccionFilters.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./Modules/BancoSangre/Resources/assets/js/views/seleccion/components/SeleccionFilters.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_SeleccionFilters_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./Modules/BancoSangre/Resources/assets/js/views/seleccion/components/SeleccionFilters.vue?vue&type=template&id=b513dec0&":
/*!********************************************************************************************************************************!*\
  !*** ./Modules/BancoSangre/Resources/assets/js/views/seleccion/components/SeleccionFilters.vue?vue&type=template&id=b513dec0& ***!
  \********************************************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_SeleccionFilters_vue_vue_type_template_id_b513dec0___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../../../../node_modules/babel-loader/lib??ref--4-0!../../../../../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../../../../../../node_modules/vue-loader/lib??vue-loader-options!./SeleccionFilters.vue?vue&type=template&id=b513dec0& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./Modules/BancoSangre/Resources/assets/js/views/seleccion/components/SeleccionFilters.vue?vue&type=template&id=b513dec0&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_SeleccionFilters_vue_vue_type_template_id_b513dec0___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_SeleccionFilters_vue_vue_type_template_id_b513dec0___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./Modules/BancoSangre/Resources/assets/js/views/seleccion/components/SeleccionFilters.vue?vue&type=script&lang=js&":
/*!**********************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./Modules/BancoSangre/Resources/assets/js/views/seleccion/components/SeleccionFilters.vue?vue&type=script&lang=js& ***!
  \**********************************************************************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
function _typeof(o) { "@babel/helpers - typeof"; return _typeof = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function (o) { return typeof o; } : function (o) { return o && "function" == typeof Symbol && o.constructor === Symbol && o !== Symbol.prototype ? "symbol" : typeof o; }, _typeof(o); }
var _this = undefined;
function ownKeys(e, r) { var t = Object.keys(e); if (Object.getOwnPropertySymbols) { var o = Object.getOwnPropertySymbols(e); r && (o = o.filter(function (r) { return Object.getOwnPropertyDescriptor(e, r).enumerable; })), t.push.apply(t, o); } return t; }
function _objectSpread(e) { for (var r = 1; r < arguments.length; r++) { var t = null != arguments[r] ? arguments[r] : {}; r % 2 ? ownKeys(Object(t), !0).forEach(function (r) { _defineProperty(e, r, t[r]); }) : Object.getOwnPropertyDescriptors ? Object.defineProperties(e, Object.getOwnPropertyDescriptors(t)) : ownKeys(Object(t)).forEach(function (r) { Object.defineProperty(e, r, Object.getOwnPropertyDescriptor(t, r)); }); } return e; }
function _defineProperty(obj, key, value) { key = _toPropertyKey(key); if (key in obj) { Object.defineProperty(obj, key, { value: value, enumerable: true, configurable: true, writable: true }); } else { obj[key] = value; } return obj; }
function _toPropertyKey(arg) { var key = _toPrimitive(arg, "string"); return _typeof(key) === "symbol" ? key : String(key); }
function _toPrimitive(input, hint) { if (_typeof(input) !== "object" || input === null) return input; var prim = input[Symbol.toPrimitive]; if (prim !== undefined) { var res = prim.call(input, hint || "default"); if (_typeof(res) !== "object") return res; throw new TypeError("@@toPrimitive must return a primitive value."); } return (hint === "string" ? String : Number)(input); }
function _regeneratorRuntime() { "use strict"; /*! regenerator-runtime -- Copyright (c) 2014-present, Facebook, Inc. -- license (MIT): https://github.com/facebook/regenerator/blob/main/LICENSE */ _regeneratorRuntime = function _regeneratorRuntime() { return e; }; var t, e = {}, r = Object.prototype, n = r.hasOwnProperty, o = Object.defineProperty || function (t, e, r) { t[e] = r.value; }, i = "function" == typeof Symbol ? Symbol : {}, a = i.iterator || "@@iterator", c = i.asyncIterator || "@@asyncIterator", u = i.toStringTag || "@@toStringTag"; function define(t, e, r) { return Object.defineProperty(t, e, { value: r, enumerable: !0, configurable: !0, writable: !0 }), t[e]; } try { define({}, ""); } catch (t) { define = function define(t, e, r) { return t[e] = r; }; } function wrap(t, e, r, n) { var i = e && e.prototype instanceof Generator ? e : Generator, a = Object.create(i.prototype), c = new Context(n || []); return o(a, "_invoke", { value: makeInvokeMethod(t, r, c) }), a; } function tryCatch(t, e, r) { try { return { type: "normal", arg: t.call(e, r) }; } catch (t) { return { type: "throw", arg: t }; } } e.wrap = wrap; var h = "suspendedStart", l = "suspendedYield", f = "executing", s = "completed", y = {}; function Generator() {} function GeneratorFunction() {} function GeneratorFunctionPrototype() {} var p = {}; define(p, a, function () { return this; }); var d = Object.getPrototypeOf, v = d && d(d(values([]))); v && v !== r && n.call(v, a) && (p = v); var g = GeneratorFunctionPrototype.prototype = Generator.prototype = Object.create(p); function defineIteratorMethods(t) { ["next", "throw", "return"].forEach(function (e) { define(t, e, function (t) { return this._invoke(e, t); }); }); } function AsyncIterator(t, e) { function invoke(r, o, i, a) { var c = tryCatch(t[r], t, o); if ("throw" !== c.type) { var u = c.arg, h = u.value; return h && "object" == _typeof(h) && n.call(h, "__await") ? e.resolve(h.__await).then(function (t) { invoke("next", t, i, a); }, function (t) { invoke("throw", t, i, a); }) : e.resolve(h).then(function (t) { u.value = t, i(u); }, function (t) { return invoke("throw", t, i, a); }); } a(c.arg); } var r; o(this, "_invoke", { value: function value(t, n) { function callInvokeWithMethodAndArg() { return new e(function (e, r) { invoke(t, n, e, r); }); } return r = r ? r.then(callInvokeWithMethodAndArg, callInvokeWithMethodAndArg) : callInvokeWithMethodAndArg(); } }); } function makeInvokeMethod(e, r, n) { var o = h; return function (i, a) { if (o === f) throw new Error("Generator is already running"); if (o === s) { if ("throw" === i) throw a; return { value: t, done: !0 }; } for (n.method = i, n.arg = a;;) { var c = n.delegate; if (c) { var u = maybeInvokeDelegate(c, n); if (u) { if (u === y) continue; return u; } } if ("next" === n.method) n.sent = n._sent = n.arg;else if ("throw" === n.method) { if (o === h) throw o = s, n.arg; n.dispatchException(n.arg); } else "return" === n.method && n.abrupt("return", n.arg); o = f; var p = tryCatch(e, r, n); if ("normal" === p.type) { if (o = n.done ? s : l, p.arg === y) continue; return { value: p.arg, done: n.done }; } "throw" === p.type && (o = s, n.method = "throw", n.arg = p.arg); } }; } function maybeInvokeDelegate(e, r) { var n = r.method, o = e.iterator[n]; if (o === t) return r.delegate = null, "throw" === n && e.iterator["return"] && (r.method = "return", r.arg = t, maybeInvokeDelegate(e, r), "throw" === r.method) || "return" !== n && (r.method = "throw", r.arg = new TypeError("The iterator does not provide a '" + n + "' method")), y; var i = tryCatch(o, e.iterator, r.arg); if ("throw" === i.type) return r.method = "throw", r.arg = i.arg, r.delegate = null, y; var a = i.arg; return a ? a.done ? (r[e.resultName] = a.value, r.next = e.nextLoc, "return" !== r.method && (r.method = "next", r.arg = t), r.delegate = null, y) : a : (r.method = "throw", r.arg = new TypeError("iterator result is not an object"), r.delegate = null, y); } function pushTryEntry(t) { var e = { tryLoc: t[0] }; 1 in t && (e.catchLoc = t[1]), 2 in t && (e.finallyLoc = t[2], e.afterLoc = t[3]), this.tryEntries.push(e); } function resetTryEntry(t) { var e = t.completion || {}; e.type = "normal", delete e.arg, t.completion = e; } function Context(t) { this.tryEntries = [{ tryLoc: "root" }], t.forEach(pushTryEntry, this), this.reset(!0); } function values(e) { if (e || "" === e) { var r = e[a]; if (r) return r.call(e); if ("function" == typeof e.next) return e; if (!isNaN(e.length)) { var o = -1, i = function next() { for (; ++o < e.length;) if (n.call(e, o)) return next.value = e[o], next.done = !1, next; return next.value = t, next.done = !0, next; }; return i.next = i; } } throw new TypeError(_typeof(e) + " is not iterable"); } return GeneratorFunction.prototype = GeneratorFunctionPrototype, o(g, "constructor", { value: GeneratorFunctionPrototype, configurable: !0 }), o(GeneratorFunctionPrototype, "constructor", { value: GeneratorFunction, configurable: !0 }), GeneratorFunction.displayName = define(GeneratorFunctionPrototype, u, "GeneratorFunction"), e.isGeneratorFunction = function (t) { var e = "function" == typeof t && t.constructor; return !!e && (e === GeneratorFunction || "GeneratorFunction" === (e.displayName || e.name)); }, e.mark = function (t) { return Object.setPrototypeOf ? Object.setPrototypeOf(t, GeneratorFunctionPrototype) : (t.__proto__ = GeneratorFunctionPrototype, define(t, u, "GeneratorFunction")), t.prototype = Object.create(g), t; }, e.awrap = function (t) { return { __await: t }; }, defineIteratorMethods(AsyncIterator.prototype), define(AsyncIterator.prototype, c, function () { return this; }), e.AsyncIterator = AsyncIterator, e.async = function (t, r, n, o, i) { void 0 === i && (i = Promise); var a = new AsyncIterator(wrap(t, r, n, o), i); return e.isGeneratorFunction(r) ? a : a.next().then(function (t) { return t.done ? t.value : a.next(); }); }, defineIteratorMethods(g), define(g, u, "Generator"), define(g, a, function () { return this; }), define(g, "toString", function () { return "[object Generator]"; }), e.keys = function (t) { var e = Object(t), r = []; for (var n in e) r.push(n); return r.reverse(), function next() { for (; r.length;) { var t = r.pop(); if (t in e) return next.value = t, next.done = !1, next; } return next.done = !0, next; }; }, e.values = values, Context.prototype = { constructor: Context, reset: function reset(e) { if (this.prev = 0, this.next = 0, this.sent = this._sent = t, this.done = !1, this.delegate = null, this.method = "next", this.arg = t, this.tryEntries.forEach(resetTryEntry), !e) for (var r in this) "t" === r.charAt(0) && n.call(this, r) && !isNaN(+r.slice(1)) && (this[r] = t); }, stop: function stop() { this.done = !0; var t = this.tryEntries[0].completion; if ("throw" === t.type) throw t.arg; return this.rval; }, dispatchException: function dispatchException(e) { if (this.done) throw e; var r = this; function handle(n, o) { return a.type = "throw", a.arg = e, r.next = n, o && (r.method = "next", r.arg = t), !!o; } for (var o = this.tryEntries.length - 1; o >= 0; --o) { var i = this.tryEntries[o], a = i.completion; if ("root" === i.tryLoc) return handle("end"); if (i.tryLoc <= this.prev) { var c = n.call(i, "catchLoc"), u = n.call(i, "finallyLoc"); if (c && u) { if (this.prev < i.catchLoc) return handle(i.catchLoc, !0); if (this.prev < i.finallyLoc) return handle(i.finallyLoc); } else if (c) { if (this.prev < i.catchLoc) return handle(i.catchLoc, !0); } else { if (!u) throw new Error("try statement without catch or finally"); if (this.prev < i.finallyLoc) return handle(i.finallyLoc); } } } }, abrupt: function abrupt(t, e) { for (var r = this.tryEntries.length - 1; r >= 0; --r) { var o = this.tryEntries[r]; if (o.tryLoc <= this.prev && n.call(o, "finallyLoc") && this.prev < o.finallyLoc) { var i = o; break; } } i && ("break" === t || "continue" === t) && i.tryLoc <= e && e <= i.finallyLoc && (i = null); var a = i ? i.completion : {}; return a.type = t, a.arg = e, i ? (this.method = "next", this.next = i.finallyLoc, y) : this.complete(a); }, complete: function complete(t, e) { if ("throw" === t.type) throw t.arg; return "break" === t.type || "continue" === t.type ? this.next = t.arg : "return" === t.type ? (this.rval = this.arg = t.arg, this.method = "return", this.next = "end") : "normal" === t.type && e && (this.next = e), y; }, finish: function finish(t) { for (var e = this.tryEntries.length - 1; e >= 0; --e) { var r = this.tryEntries[e]; if (r.finallyLoc === t) return this.complete(r.completion, r.afterLoc), resetTryEntry(r), y; } }, "catch": function _catch(t) { for (var e = this.tryEntries.length - 1; e >= 0; --e) { var r = this.tryEntries[e]; if (r.tryLoc === t) { var n = r.completion; if ("throw" === n.type) { var o = n.arg; resetTryEntry(r); } return o; } } throw new Error("illegal catch attempt"); }, delegateYield: function delegateYield(e, r, n) { return this.delegate = { iterator: values(e), resultName: r, nextLoc: n }, "next" === this.method && (this.arg = t), y; } }, e; }
function asyncGeneratorStep(gen, resolve, reject, _next, _throw, key, arg) { try { var info = gen[key](arg); var value = info.value; } catch (error) { reject(error); return; } if (info.done) { resolve(value); } else { Promise.resolve(value).then(_next, _throw); } }
function _asyncToGenerator(fn) { return function () { var self = this, args = arguments; return new Promise(function (resolve, reject) { var gen = fn.apply(self, args); function _next(value) { asyncGeneratorStep(gen, resolve, reject, _next, _throw, "next", value); } function _throw(err) { asyncGeneratorStep(gen, resolve, reject, _next, _throw, "throw", err); } _next(undefined); }); }; }
/* harmony default export */ __webpack_exports__["default"] = ({
  props: {
    form: {
      type: Object,
      required: true
    },
    donwload: {
      type: Boolean,
      "default": false
    },
    resource: {
      type: String,
      required: true
    }
  },
  data: function data() {
    return {
      see_more: true,
      loading_submit: false,
      almacenes: new Array(),
      records: new Array(),
      periods: [{
        value: "month",
        text: "Por mes"
      }, {
        value: "between_months",
        text: "Entre meses"
      }, {
        value: "date",
        text: "Por fecha"
      }, {
        value: "between_dates",
        text: "Entre fechas"
      }],
      pickerOptionsDates: {
        disabledDate: function disabledDate(time) {
          time = Moment(time).format("YYYY-MM-DD");
          return _this.form.date_start > time;
        }
      }
    };
  },
  mounted: function mounted() {
    var _this2 = this;
    return _asyncToGenerator( /*#__PURE__*/_regeneratorRuntime().mark(function _callee() {
      return _regeneratorRuntime().wrap(function _callee$(_context) {
        while (1) switch (_context.prev = _context.next) {
          case 0:
            _context.next = 2;
            return axios.get("/".concat(_this2.resource, "/filter")).then(function (response) {
              _this2.almacenes = response.data.almacenes;
            });
          case 2:
          case "end":
            return _context.stop();
        }
      }, _callee);
    }))();
  },
  methods: {
    clickSeeMore: function clickSeeMore() {
      this.see_more = this.see_more ? false : true;
    },
    clickDownload: function clickDownload(type) {
      var query = QueryString.stringify(_objectSpread({}, this.form));
      window.open("/".concat(this.resource, "/").concat(type, "/?").concat(query), "_blank");
    },
    changeDisabledDates: function changeDisabledDates() {
      if (this.form.date_end < this.form.date_start) {
        this.form.date_end = this.form.date_start;
      }
      // this.loadAll();
    },
    changeDisabledMonths: function changeDisabledMonths() {
      if (this.form.month_end < this.form.month_start) {
        this.form.month_end = this.form.month_start;
      }
      // this.loadAll();
    },
    changePeriod: function changePeriod() {
      if (this.form.period === "month") {
        this.form.month_start = Moment().format("YYYY-MM");
        this.form.month_end = Moment().format("YYYY-MM");
      }
      if (this.form.period === "between_months") {
        this.form.month_start = Moment().startOf("year").format("YYYY-MM"); //'2019-01';
        this.form.month_end = Moment().endOf("year").format("YYYY-MM");
      }
      if (this.form.period === "date") {
        this.form.date_start = Moment().format("YYYY-MM-DD");
        this.form.date_end = Moment().format("YYYY-MM-DD");
      }
      if (this.form.period === "between_dates") {
        this.form.date_start = Moment().startOf("month").format("YYYY-MM-DD");
        this.form.date_end = Moment().endOf("month").format("YYYY-MM-DD");
      }
      // this.loadAll();
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1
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
/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./Modules/BancoSangre/Resources/assets/js/views/seleccion/components/SeleccionFilters.vue?vue&type=template&id=b513dec0&":
/*!********************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./Modules/BancoSangre/Resources/assets/js/views/seleccion/components/SeleccionFilters.vue?vue&type=template&id=b513dec0& ***!
  \********************************************************************************************************************************************************************************************************************************************************************************************/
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
    attrs: {
      cols: "12"
    }
  }, [_c("v-select", {
    attrs: {
      dense: "",
      outlined: "",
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
=======
  return _c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-md-12 col-lg-12 col-xl-12"
  }, [_c("div", {
    staticClass: "row justify-content-between"
  }, [_c("div", {
    staticClass: "col-lg-8 col-md-8 py-1"
  }, [_c("div", {
    staticClass: "form-group my-0"
  }, [_c("v-chip", {
    attrs: {
      label: "",
      outlined: ""
    }
  }, [_c("v-icon", {
    attrs: {
      left: ""
    }
  }, [_vm._v(" mdi-label ")]), _vm._v(" "), _vm._t("title")], 2), _vm._v(" "), _vm._m(0), _vm._v(" "), !_vm.see_more ? [_c("a", {
    staticClass: "control-label font-weight-bold text-info font-custom",
    on: {
      click: _vm.clickSeeMore
    }
  }, [_c("strong", [_vm._v(" [+ Ver más]")])])] : [_c("a", {
    staticClass: "control-label font-weight-bold text-info font-custom",
    on: {
      click: _vm.clickSeeMore
    }
  }, [_c("strong", [_vm._v(" [- Ver menos]")])])]], 2)]), _vm._v(" "), _c("div", {
    staticClass: "col-2 py-1"
  }, [_c("div", {
    staticClass: "form-group my-0"
  }, [_c("v-btn", {
    attrs: {
      small: "",
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1
      color: "primary"
    },
    on: {
      click: function click($event) {
<<<<<<< HEAD
        return _vm.save();
      }
    }
  }, [_vm._v("GENERAR REPORTE")])], 1)], 1)], 1);
};
var staticRenderFns = [];
render._withStripped = true;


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



=======
        return _vm.$emit("crudClicked", {
          action: "create"
        });
      }
    }
  }, [_c("v-icon", {
    attrs: {
      left: ""
    }
  }, [_vm._v(" mdi-file-outline ")]), _vm._v("\n            AGREGAR\n          ")], 1)], 1)])]), _vm._v(" "), _vm.see_more ? _c("div", {
    staticClass: "row mt-2"
  }, [[_c("div", {
    staticClass: "col-md-4 col-lg-3"
  }, [_c("v-autocomplete", {
    attrs: {
      items: _vm.almacenes,
      label: "Farmacia",
      "hide-details": "",
      dense: "",
      outlined: "",
      clearable: "",
      "item-value": "idAlmacen",
      "item-text": "descripcion"
    },
    model: {
      value: _vm.form.almacen_id,
      callback: function callback($$v) {
        _vm.$set(_vm.form, "almacen_id", $$v);
      },
      expression: "form.almacen_id"
    }
  })], 1)], _vm._v(" "), _c("div", {
    staticClass: "col-md-3 col-lg-2"
  }, [_c("v-select", {
    attrs: {
      items: _vm.periods,
      label: "Periodo",
      "hide-details": "",
      dense: "",
      outlined: ""
    },
    on: {
      change: _vm.changePeriod
    },
    model: {
      value: _vm.form.period,
      callback: function callback($$v) {
        _vm.$set(_vm.form, "period", $$v);
      },
      expression: "form.period"
    }
  })], 1), _vm._v(" "), _vm.form.period === "month" || _vm.form.period === "between_months" ? [_c("div", {
    staticClass: "col-md-4 col-lg-2"
  }, [_c("v-text-field", {
    attrs: {
      type: "month",
      "value-format": "yyyy-MM",
      format: "MM/yyyy",
      label: "Mes de",
      "hide-details": "",
      dense: "",
      outlined: ""
    },
    on: {
      change: _vm.changeDisabledMonths
    },
    model: {
      value: _vm.form.month_start,
      callback: function callback($$v) {
        _vm.$set(_vm.form, "month_start", $$v);
      },
      expression: "form.month_start"
    }
  })], 1)] : _vm._e(), _vm._v(" "), _vm.form.period === "between_months" ? [_c("div", {
    staticClass: "col-md-4 col-lg-2"
  }, [_c("v-text-field", {
    attrs: {
      type: "month",
      "picker-options": _vm.pickerOptionsMonths,
      "value-format": "yyyy-MM",
      format: "MM/yyyy",
      label: "Mes al",
      "hide-details": "",
      dense: "",
      outlined: ""
    },
    model: {
      value: _vm.form.month_end,
      callback: function callback($$v) {
        _vm.$set(_vm.form, "month_end", $$v);
      },
      expression: "form.month_end"
    }
  })], 1)] : _vm._e(), _vm._v(" "), _vm.form.period === "date" || _vm.form.period === "between_dates" ? [_c("div", {
    staticClass: "col-md-4 col-lg-2"
  }, [_c("v-text-field", {
    attrs: {
      type: "date",
      "value-format": "yyyy-MM-dd",
      format: "dd/MM/yyyy",
      label: "Fecha del",
      "hide-details": "",
      dense: "",
      outlined: ""
    },
    on: {
      change: _vm.changeDisabledDates
    },
    model: {
      value: _vm.form.date_start,
      callback: function callback($$v) {
        _vm.$set(_vm.form, "date_start", $$v);
      },
      expression: "form.date_start"
    }
  })], 1)] : _vm._e(), _vm._v(" "), _vm.form.period === "between_dates" ? [_c("div", {
    staticClass: "col-md-4 col-lg-2"
  }, [_c("v-text-field", {
    attrs: {
      type: "date",
      "picker-options": _vm.pickerOptionsDates,
      "value-format": "yyyy-MM-dd",
      format: "dd/MM/yyyy",
      label: "Fecha al",
      "hide-details": "",
      dense: "",
      outlined: ""
    },
    model: {
      value: _vm.form.date_end,
      callback: function callback($$v) {
        _vm.$set(_vm.form, "date_end", $$v);
      },
      expression: "form.date_end"
    }
  })], 1)] : _vm._e(), _vm._v(" "), _c("div", {
    staticClass: "col-md-4 col-lg-2"
  }, [_c("v-btn", {
    attrs: {
      color: "primary",
      loading: _vm.loading_submit,
      outlined: ""
    },
    on: {
      click: function click($event) {
        $event.preventDefault();
        return _vm.$emit("clicked");
      }
    }
  }, [_c("v-icon", {
    attrs: {
      left: ""
    }
  }, [_vm._v(" mdi-magnify ")]), _vm._v("\n          Buscar\n        ")], 1)], 1)], 2) : _vm._e()]), _vm._v(" "), _vm.donwload ? _c("div", {
    staticClass: "col-12"
  }, [[_c("v-btn", {
    attrs: {
      color: "error",
      disabled: "",
      loading: _vm.loading_submit
    },
    on: {
      click: function click($event) {
        $event.preventDefault();
        return _vm.clickDownload("pdf");
      }
    }
  }, [_c("v-icon", {
    attrs: {
      left: ""
    }
  }, [_vm._v(" mdi-file-document ")]), _vm._v("Exportar PDF")], 1), _vm._v(" "), _c("v-btn", {
    attrs: {
      color: "success",
      loading: _vm.loading_submit
    },
    on: {
      click: function click($event) {
        $event.preventDefault();
        return _vm.clickDownload("excel");
      }
    }
  }, [_c("v-icon", {
    attrs: {
      left: ""
    }
  }, [_vm._v(" mdi-microsoft-excel ")]), _vm._v("Exportar Excel")], 1)]], 2) : _vm._e()]);
};
var staticRenderFns = [function () {
  var _vm = this,
    _c = _vm._self._c;
  return _c("label", {
    staticClass: "control-label font-custom"
  }, [_c("strong", [_vm._v("Filtros de busqueda ")])]);
}];
render._withStripped = true;


>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1
/***/ })

}]);