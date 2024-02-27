<<<<<<< HEAD
(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[0],{

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/DialogPassChange.vue?vue&type=script&lang=js&":
/*!***************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/DialogPassChange.vue?vue&type=script&lang=js& ***!
  \***************************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  props: {
    showDialog: {
      type: Boolean,
      "default": false,
      required: true
    },
    "return": {
      type: Boolean,
      "default": false,
      required: true
    }
  },
  data: function data() {
    return {
      valid: false,
      password: "",
      btnLoading: false,
      lockState: true,
      btnDisable: false,
      passwordConfirm: "",
      errors: [],
      passRules: [function (v) {
        return !!v || "No se puede dejar este campo vacio";
      }, function (v) {
        return v.length >= 6 || "Debe de contener más de 6 caracteres";
      }]
    };
  },
  computed: {
    dialogState: {
      get: function get() {
        return this.showDialog;
      },
      set: function set(val) {
        this.password = "";
        this.passwordConfirm = "";
        this.$emit("update:showDialog", val);
      }
    }
  },
  watch: {
    password: function password(val) {
      if (val.length > 6) {
        this.errors = [];
      }
    }
  },
  methods: {
    checkPass: function checkPass(value) {
      if (value != this.password) {
        this.btnDisable = true;
        return "La confirmacion no coincide";
      } else {
        this.btnDisable = false;
        return true;
      }
    },
    save: function save() {
      var _this = this;
      var crsfToken = document.querySelector('meta[name="csrf-token"]').getAttribute("content");
      window.axios.defaults.headers.common["X-CSRF-TOKEN"] = crsfToken;
      this.btnLoading = true;
      axios.post("/acount/update", {
        pass: this.password,
        passConfirm: this.passwordConfirm
      }).then(function (_ref) {
        var data = _ref.data;
        if (data.status === 200) {
          Toast.fire({
            icon: "success",
            title: data.message
          });
          location.reload(true);
          _this.dialogState = false;
        } else {
          Toast.fire({
            icon: "error",
            title: data.message
          });
        }
      })["catch"](function (error) {
        if (error.response.status == 422) {
          Toast.fire({
            icon: "error",
            title: "Los datos ingresados no son validos"
          });
          _this.errors = error.response.data.errors;
        } else {
          Toast.fire({
            icon: "error",
            title: error.response.data.message
          });
        }
      })["finally"](function () {
        _this.btnLoading = false;
      });
    },
    close: function close() {
      this.$emit("update:return", false);
      this.dialogState = false;
    },
    changeIcon: function changeIcon() {
      this.lockState = !this.lockState;
    }
  }
});

/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Tools/ClearCache.vue?vue&type=script&lang=js&":
/*!***************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/Tools/ClearCache.vue?vue&type=script&lang=js& ***!
  \***************************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
function _typeof(o) { "@babel/helpers - typeof"; return _typeof = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function (o) { return typeof o; } : function (o) { return o && "function" == typeof Symbol && o.constructor === Symbol && o !== Symbol.prototype ? "symbol" : typeof o; }, _typeof(o); }
function _regeneratorRuntime() { "use strict"; /*! regenerator-runtime -- Copyright (c) 2014-present, Facebook, Inc. -- license (MIT): https://github.com/facebook/regenerator/blob/main/LICENSE */ _regeneratorRuntime = function _regeneratorRuntime() { return e; }; var t, e = {}, r = Object.prototype, n = r.hasOwnProperty, o = Object.defineProperty || function (t, e, r) { t[e] = r.value; }, i = "function" == typeof Symbol ? Symbol : {}, a = i.iterator || "@@iterator", c = i.asyncIterator || "@@asyncIterator", u = i.toStringTag || "@@toStringTag"; function define(t, e, r) { return Object.defineProperty(t, e, { value: r, enumerable: !0, configurable: !0, writable: !0 }), t[e]; } try { define({}, ""); } catch (t) { define = function define(t, e, r) { return t[e] = r; }; } function wrap(t, e, r, n) { var i = e && e.prototype instanceof Generator ? e : Generator, a = Object.create(i.prototype), c = new Context(n || []); return o(a, "_invoke", { value: makeInvokeMethod(t, r, c) }), a; } function tryCatch(t, e, r) { try { return { type: "normal", arg: t.call(e, r) }; } catch (t) { return { type: "throw", arg: t }; } } e.wrap = wrap; var h = "suspendedStart", l = "suspendedYield", f = "executing", s = "completed", y = {}; function Generator() {} function GeneratorFunction() {} function GeneratorFunctionPrototype() {} var p = {}; define(p, a, function () { return this; }); var d = Object.getPrototypeOf, v = d && d(d(values([]))); v && v !== r && n.call(v, a) && (p = v); var g = GeneratorFunctionPrototype.prototype = Generator.prototype = Object.create(p); function defineIteratorMethods(t) { ["next", "throw", "return"].forEach(function (e) { define(t, e, function (t) { return this._invoke(e, t); }); }); } function AsyncIterator(t, e) { function invoke(r, o, i, a) { var c = tryCatch(t[r], t, o); if ("throw" !== c.type) { var u = c.arg, h = u.value; return h && "object" == _typeof(h) && n.call(h, "__await") ? e.resolve(h.__await).then(function (t) { invoke("next", t, i, a); }, function (t) { invoke("throw", t, i, a); }) : e.resolve(h).then(function (t) { u.value = t, i(u); }, function (t) { return invoke("throw", t, i, a); }); } a(c.arg); } var r; o(this, "_invoke", { value: function value(t, n) { function callInvokeWithMethodAndArg() { return new e(function (e, r) { invoke(t, n, e, r); }); } return r = r ? r.then(callInvokeWithMethodAndArg, callInvokeWithMethodAndArg) : callInvokeWithMethodAndArg(); } }); } function makeInvokeMethod(e, r, n) { var o = h; return function (i, a) { if (o === f) throw new Error("Generator is already running"); if (o === s) { if ("throw" === i) throw a; return { value: t, done: !0 }; } for (n.method = i, n.arg = a;;) { var c = n.delegate; if (c) { var u = maybeInvokeDelegate(c, n); if (u) { if (u === y) continue; return u; } } if ("next" === n.method) n.sent = n._sent = n.arg;else if ("throw" === n.method) { if (o === h) throw o = s, n.arg; n.dispatchException(n.arg); } else "return" === n.method && n.abrupt("return", n.arg); o = f; var p = tryCatch(e, r, n); if ("normal" === p.type) { if (o = n.done ? s : l, p.arg === y) continue; return { value: p.arg, done: n.done }; } "throw" === p.type && (o = s, n.method = "throw", n.arg = p.arg); } }; } function maybeInvokeDelegate(e, r) { var n = r.method, o = e.iterator[n]; if (o === t) return r.delegate = null, "throw" === n && e.iterator["return"] && (r.method = "return", r.arg = t, maybeInvokeDelegate(e, r), "throw" === r.method) || "return" !== n && (r.method = "throw", r.arg = new TypeError("The iterator does not provide a '" + n + "' method")), y; var i = tryCatch(o, e.iterator, r.arg); if ("throw" === i.type) return r.method = "throw", r.arg = i.arg, r.delegate = null, y; var a = i.arg; return a ? a.done ? (r[e.resultName] = a.value, r.next = e.nextLoc, "return" !== r.method && (r.method = "next", r.arg = t), r.delegate = null, y) : a : (r.method = "throw", r.arg = new TypeError("iterator result is not an object"), r.delegate = null, y); } function pushTryEntry(t) { var e = { tryLoc: t[0] }; 1 in t && (e.catchLoc = t[1]), 2 in t && (e.finallyLoc = t[2], e.afterLoc = t[3]), this.tryEntries.push(e); } function resetTryEntry(t) { var e = t.completion || {}; e.type = "normal", delete e.arg, t.completion = e; } function Context(t) { this.tryEntries = [{ tryLoc: "root" }], t.forEach(pushTryEntry, this), this.reset(!0); } function values(e) { if (e || "" === e) { var r = e[a]; if (r) return r.call(e); if ("function" == typeof e.next) return e; if (!isNaN(e.length)) { var o = -1, i = function next() { for (; ++o < e.length;) if (n.call(e, o)) return next.value = e[o], next.done = !1, next; return next.value = t, next.done = !0, next; }; return i.next = i; } } throw new TypeError(_typeof(e) + " is not iterable"); } return GeneratorFunction.prototype = GeneratorFunctionPrototype, o(g, "constructor", { value: GeneratorFunctionPrototype, configurable: !0 }), o(GeneratorFunctionPrototype, "constructor", { value: GeneratorFunction, configurable: !0 }), GeneratorFunction.displayName = define(GeneratorFunctionPrototype, u, "GeneratorFunction"), e.isGeneratorFunction = function (t) { var e = "function" == typeof t && t.constructor; return !!e && (e === GeneratorFunction || "GeneratorFunction" === (e.displayName || e.name)); }, e.mark = function (t) { return Object.setPrototypeOf ? Object.setPrototypeOf(t, GeneratorFunctionPrototype) : (t.__proto__ = GeneratorFunctionPrototype, define(t, u, "GeneratorFunction")), t.prototype = Object.create(g), t; }, e.awrap = function (t) { return { __await: t }; }, defineIteratorMethods(AsyncIterator.prototype), define(AsyncIterator.prototype, c, function () { return this; }), e.AsyncIterator = AsyncIterator, e.async = function (t, r, n, o, i) { void 0 === i && (i = Promise); var a = new AsyncIterator(wrap(t, r, n, o), i); return e.isGeneratorFunction(r) ? a : a.next().then(function (t) { return t.done ? t.value : a.next(); }); }, defineIteratorMethods(g), define(g, u, "Generator"), define(g, a, function () { return this; }), define(g, "toString", function () { return "[object Generator]"; }), e.keys = function (t) { var e = Object(t), r = []; for (var n in e) r.push(n); return r.reverse(), function next() { for (; r.length;) { var t = r.pop(); if (t in e) return next.value = t, next.done = !1, next; } return next.done = !0, next; }; }, e.values = values, Context.prototype = { constructor: Context, reset: function reset(e) { if (this.prev = 0, this.next = 0, this.sent = this._sent = t, this.done = !1, this.delegate = null, this.method = "next", this.arg = t, this.tryEntries.forEach(resetTryEntry), !e) for (var r in this) "t" === r.charAt(0) && n.call(this, r) && !isNaN(+r.slice(1)) && (this[r] = t); }, stop: function stop() { this.done = !0; var t = this.tryEntries[0].completion; if ("throw" === t.type) throw t.arg; return this.rval; }, dispatchException: function dispatchException(e) { if (this.done) throw e; var r = this; function handle(n, o) { return a.type = "throw", a.arg = e, r.next = n, o && (r.method = "next", r.arg = t), !!o; } for (var o = this.tryEntries.length - 1; o >= 0; --o) { var i = this.tryEntries[o], a = i.completion; if ("root" === i.tryLoc) return handle("end"); if (i.tryLoc <= this.prev) { var c = n.call(i, "catchLoc"), u = n.call(i, "finallyLoc"); if (c && u) { if (this.prev < i.catchLoc) return handle(i.catchLoc, !0); if (this.prev < i.finallyLoc) return handle(i.finallyLoc); } else if (c) { if (this.prev < i.catchLoc) return handle(i.catchLoc, !0); } else { if (!u) throw new Error("try statement without catch or finally"); if (this.prev < i.finallyLoc) return handle(i.finallyLoc); } } } }, abrupt: function abrupt(t, e) { for (var r = this.tryEntries.length - 1; r >= 0; --r) { var o = this.tryEntries[r]; if (o.tryLoc <= this.prev && n.call(o, "finallyLoc") && this.prev < o.finallyLoc) { var i = o; break; } } i && ("break" === t || "continue" === t) && i.tryLoc <= e && e <= i.finallyLoc && (i = null); var a = i ? i.completion : {}; return a.type = t, a.arg = e, i ? (this.method = "next", this.next = i.finallyLoc, y) : this.complete(a); }, complete: function complete(t, e) { if ("throw" === t.type) throw t.arg; return "break" === t.type || "continue" === t.type ? this.next = t.arg : "return" === t.type ? (this.rval = this.arg = t.arg, this.method = "return", this.next = "end") : "normal" === t.type && e && (this.next = e), y; }, finish: function finish(t) { for (var e = this.tryEntries.length - 1; e >= 0; --e) { var r = this.tryEntries[e]; if (r.finallyLoc === t) return this.complete(r.completion, r.afterLoc), resetTryEntry(r), y; } }, "catch": function _catch(t) { for (var e = this.tryEntries.length - 1; e >= 0; --e) { var r = this.tryEntries[e]; if (r.tryLoc === t) { var n = r.completion; if ("throw" === n.type) { var o = n.arg; resetTryEntry(r); } return o; } } throw new Error("illegal catch attempt"); }, delegateYield: function delegateYield(e, r, n) { return this.delegate = { iterator: values(e), resultName: r, nextLoc: n }, "next" === this.method && (this.arg = t), y; } }, e; }
function asyncGeneratorStep(gen, resolve, reject, _next, _throw, key, arg) { try { var info = gen[key](arg); var value = info.value; } catch (error) { reject(error); return; } if (info.done) { resolve(value); } else { Promise.resolve(value).then(_next, _throw); } }
function _asyncToGenerator(fn) { return function () { var self = this, args = arguments; return new Promise(function (resolve, reject) { var gen = fn.apply(self, args); function _next(value) { asyncGeneratorStep(gen, resolve, reject, _next, _throw, "next", value); } function _throw(err) { asyncGeneratorStep(gen, resolve, reject, _next, _throw, "throw", err); } _next(undefined); }); }; }
/* harmony default export */ __webpack_exports__["default"] = ({
  data: function data() {
    return {
      saving: false
    };
  },
  methods: {
    onClear: function onClear() {
      var _this = this;
      return _asyncToGenerator( /*#__PURE__*/_regeneratorRuntime().mark(function _callee() {
        var data;
        return _regeneratorRuntime().wrap(function _callee$(_context) {
          while (1) switch (_context.prev = _context.next) {
            case 0:
              _context.prev = 0;
              _this.saving = true;
              _context.next = 4;
              return axios.get("/cache/clear");
            case 4:
              data = _context.sent;
              _this.$toast('info', 'Cache limpiado!');
              _context.next = 12;
              break;
            case 8:
              _context.prev = 8;
              _context.t0 = _context["catch"](0);
              console.error(_context.t0.message);
              _this.$toast('error', 'Error al limpiar cache');
            case 12:
              _context.prev = 12;
              _this.saving = false;
              _this.$router.replace({
                query: null
              });
              window.location.href = window.location.href;
              return _context.finish(12);
            case 17:
            case "end":
              return _context.stop();
          }
        }, _callee, null, [[0, 8, 12, 17]]);
      }))();
    }
  }
});

/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Tools/ModoTema.vue?vue&type=script&lang=js&":
/*!*************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/Tools/ModoTema.vue?vue&type=script&lang=js& ***!
  \*************************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var vuex__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! vuex */ "./node_modules/vuex/dist/vuex.esm.js");
function _typeof(o) { "@babel/helpers - typeof"; return _typeof = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function (o) { return typeof o; } : function (o) { return o && "function" == typeof Symbol && o.constructor === Symbol && o !== Symbol.prototype ? "symbol" : typeof o; }, _typeof(o); }
function ownKeys(e, r) { var t = Object.keys(e); if (Object.getOwnPropertySymbols) { var o = Object.getOwnPropertySymbols(e); r && (o = o.filter(function (r) { return Object.getOwnPropertyDescriptor(e, r).enumerable; })), t.push.apply(t, o); } return t; }
function _objectSpread(e) { for (var r = 1; r < arguments.length; r++) { var t = null != arguments[r] ? arguments[r] : {}; r % 2 ? ownKeys(Object(t), !0).forEach(function (r) { _defineProperty(e, r, t[r]); }) : Object.getOwnPropertyDescriptors ? Object.defineProperties(e, Object.getOwnPropertyDescriptors(t)) : ownKeys(Object(t)).forEach(function (r) { Object.defineProperty(e, r, Object.getOwnPropertyDescriptor(t, r)); }); } return e; }
function _defineProperty(obj, key, value) { key = _toPropertyKey(key); if (key in obj) { Object.defineProperty(obj, key, { value: value, enumerable: true, configurable: true, writable: true }); } else { obj[key] = value; } return obj; }
function _toPropertyKey(arg) { var key = _toPrimitive(arg, "string"); return _typeof(key) === "symbol" ? key : String(key); }
function _toPrimitive(input, hint) { if (_typeof(input) !== "object" || input === null) return input; var prim = input[Symbol.toPrimitive]; if (prim !== undefined) { var res = prim.call(input, hint || "default"); if (_typeof(res) !== "object") return res; throw new TypeError("@@toPrimitive must return a primitive value."); } return (hint === "string" ? String : Number)(input); }

/* harmony default export */ __webpack_exports__["default"] = ({
  data: function data() {
    return {};
  },
  mounted: function mounted() {
    this.$vuetify.theme.dark = this.darkTheme == 1;
  },
  computed: _objectSpread(_objectSpread({}, Object(vuex__WEBPACK_IMPORTED_MODULE_0__["mapState"])({
    _darkTheme: function _darkTheme(state) {
      return state.config.darkTheme;
    }
  })), {}, {
    darkTheme: {
      get: function get() {
        return this._darkTheme;
      },
      set: function set(val) {
        this.$vuetify.theme.dark = val == 1;
        this.$store.commit('SET_DARK_THEME', val);
      }
    }
  })
});

/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Tools/ZoomPicker.vue?vue&type=script&lang=js&":
/*!***************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/Tools/ZoomPicker.vue?vue&type=script&lang=js& ***!
  \***************************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var vuex__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! vuex */ "./node_modules/vuex/dist/vuex.esm.js");
function _typeof(o) { "@babel/helpers - typeof"; return _typeof = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function (o) { return typeof o; } : function (o) { return o && "function" == typeof Symbol && o.constructor === Symbol && o !== Symbol.prototype ? "symbol" : typeof o; }, _typeof(o); }
function ownKeys(e, r) { var t = Object.keys(e); if (Object.getOwnPropertySymbols) { var o = Object.getOwnPropertySymbols(e); r && (o = o.filter(function (r) { return Object.getOwnPropertyDescriptor(e, r).enumerable; })), t.push.apply(t, o); } return t; }
function _objectSpread(e) { for (var r = 1; r < arguments.length; r++) { var t = null != arguments[r] ? arguments[r] : {}; r % 2 ? ownKeys(Object(t), !0).forEach(function (r) { _defineProperty(e, r, t[r]); }) : Object.getOwnPropertyDescriptors ? Object.defineProperties(e, Object.getOwnPropertyDescriptors(t)) : ownKeys(Object(t)).forEach(function (r) { Object.defineProperty(e, r, Object.getOwnPropertyDescriptor(t, r)); }); } return e; }
function _defineProperty(obj, key, value) { key = _toPropertyKey(key); if (key in obj) { Object.defineProperty(obj, key, { value: value, enumerable: true, configurable: true, writable: true }); } else { obj[key] = value; } return obj; }
function _toPropertyKey(arg) { var key = _toPrimitive(arg, "string"); return _typeof(key) === "symbol" ? key : String(key); }
function _toPrimitive(input, hint) { if (_typeof(input) !== "object" || input === null) return input; var prim = input[Symbol.toPrimitive]; if (prim !== undefined) { var res = prim.call(input, hint || "default"); if (_typeof(res) !== "object") return res; throw new TypeError("@@toPrimitive must return a primitive value."); } return (hint === "string" ? String : Number)(input); }

/* harmony default export */ __webpack_exports__["default"] = ({
  data: function data() {
    return {
      options: [80, 90, 100, 110, 120]
    };
  },
  computed: _objectSpread(_objectSpread({}, Object(vuex__WEBPACK_IMPORTED_MODULE_0__["mapState"])({
    _zoom: function _zoom(state) {
      return state.config.zoom;
    }
  })), {}, {
    zoom: {
      get: function get() {
        return this._zoom;
      },
      set: function set(val) {
        this.$store.commit('SET_ZOOM', val);
      }
    }
  }),
  methods: {
    onClick: function onClick(value) {
      if (value === '-') {
        if (this.zoom - 10 >= 80) this.zoom -= 10;
      } else if (value === '+') {
        if (this.zoom + 10 <= 120) this.zoom += 10;
      } else {
        this.zoom = value;
      }
    }
  }
});

/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/layouts/Dashboard.vue?vue&type=script&lang=js&":
/*!*****************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/layouts/Dashboard.vue?vue&type=script&lang=js& ***!
  \*****************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _components_DialogPassChange__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../components/DialogPassChange */ "./resources/js/components/DialogPassChange.vue");
/* harmony import */ var _NavegationDraweLeft_vue__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./NavegationDraweLeft.vue */ "./resources/js/layouts/NavegationDraweLeft.vue");
/* harmony import */ var _NavegationDrawerRight_vue__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ./NavegationDrawerRight.vue */ "./resources/js/layouts/NavegationDrawerRight.vue");
/* harmony import */ var _Notifications_vue__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! ./Notifications.vue */ "./resources/js/layouts/Notifications.vue");
/* harmony import */ var _config_reports__WEBPACK_IMPORTED_MODULE_4__ = __webpack_require__(/*! ../config/reports */ "./resources/js/config/reports/index.js");
/* harmony import */ var vuex__WEBPACK_IMPORTED_MODULE_5__ = __webpack_require__(/*! vuex */ "./node_modules/vuex/dist/vuex.esm.js");
function _typeof(o) { "@babel/helpers - typeof"; return _typeof = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function (o) { return typeof o; } : function (o) { return o && "function" == typeof Symbol && o.constructor === Symbol && o !== Symbol.prototype ? "symbol" : typeof o; }, _typeof(o); }
function ownKeys(e, r) { var t = Object.keys(e); if (Object.getOwnPropertySymbols) { var o = Object.getOwnPropertySymbols(e); r && (o = o.filter(function (r) { return Object.getOwnPropertyDescriptor(e, r).enumerable; })), t.push.apply(t, o); } return t; }
function _objectSpread(e) { for (var r = 1; r < arguments.length; r++) { var t = null != arguments[r] ? arguments[r] : {}; r % 2 ? ownKeys(Object(t), !0).forEach(function (r) { _defineProperty(e, r, t[r]); }) : Object.getOwnPropertyDescriptors ? Object.defineProperties(e, Object.getOwnPropertyDescriptors(t)) : ownKeys(Object(t)).forEach(function (r) { Object.defineProperty(e, r, Object.getOwnPropertyDescriptor(t, r)); }); } return e; }
function _defineProperty(obj, key, value) { key = _toPropertyKey(key); if (key in obj) { Object.defineProperty(obj, key, { value: value, enumerable: true, configurable: true, writable: true }); } else { obj[key] = value; } return obj; }
function _toPropertyKey(arg) { var key = _toPrimitive(arg, "string"); return _typeof(key) === "symbol" ? key : String(key); }
function _toPrimitive(input, hint) { if (_typeof(input) !== "object" || input === null) return input; var prim = input[Symbol.toPrimitive]; if (prim !== undefined) { var res = prim.call(input, hint || "default"); if (_typeof(res) !== "object") return res; throw new TypeError("@@toPrimitive must return a primitive value."); } return (hint === "string" ? String : Number)(input); }






/* harmony default export */ __webpack_exports__["default"] = ({
  components: {
    passwordForm: _components_DialogPassChange__WEBPACK_IMPORTED_MODULE_0__["default"],
    navegationDrawerLeft: _NavegationDraweLeft_vue__WEBPACK_IMPORTED_MODULE_1__["default"],
    notifications: _Notifications_vue__WEBPACK_IMPORTED_MODULE_3__["default"],
    NavegationDrawerRight: _NavegationDrawerRight_vue__WEBPACK_IMPORTED_MODULE_2__["default"]
  },
  props: ["user"],
  data: function data() {
    return {
      darkTheme: false,
      clipped: false,
      returnPassForm: false,
      showReports: false,
      showPassForm: false,
      VueEnv: "development",
      LaravelEnv: "local",
      drawer: false,
      fixed: false,
      noAction: false,
      miniVariant: false,
      right: true,
      rightDrawer: false,
      title: "JOEL TORRES FARRO",
      idUser: null,
      ReportGroups: []
    };
  },
  mounted: function mounted() {
    var userEx = this.$store.getters.GET_USER;
    this.title = "".concat(userEx.Nombres, " ").concat(userEx.ApellidoPaterno, " ").concat(userEx.ApellidoMaterno);
    //SET USER AGENT
    var userAgent = this.$store.getters.GET_USER_ID + '|' + this.$store.getters.GET_USER_FULLNAME;
    window.axios.defaults.headers.common['X-User-Agent'] = userAgent;
    //SET USER AGENT
    this.idUser = userEx.IdEmpleado;
    this.title = this.title.toUpperCase();
    this.VueEnv = this.$store.getters.GET_ENV_VUE;
    this.LaravelEnv = this.$store.getters.GET_ENV_LARAVEL;
    this.ReportGroups = _config_reports__WEBPACK_IMPORTED_MODULE_4__["reportOptions"];
    this.$store.commit('SET_ZOOM', this.zoom);
    this.startSocket();

    // let pulling = this.$store.state.system?.config?.PrinterPulling || 600000
    // this.$store.dispatch('printer/fetchConnections')
    // setInterval(() => {
    //     this.$store.dispatch('printer/fetchConnections')
    // }, pulling)
  },

  computed: _objectSpread({
    themeMessage: function themeMessage() {
      return this.darkTheme === true ? "MODO DIA" : "MODO NOCHE";
    }
  }, Object(vuex__WEBPACK_IMPORTED_MODULE_5__["mapState"])({
    zoom: function zoom(state) {
      return state.config.zoom;
    }
  })),
  beforeDestroy: function beforeDestroy() {
    this.finishSocket();
  },
  methods: {
    startSocket: function startSocket() {
      var _this = this;
      Echo["private"]('auth').listen('.watch-printers', function (e) {
        var data = e.payload;
        _this.$store.commit('printer/SET_CONNECTIONS', data);
      });
    },
    finishSocket: function finishSocket() {
      Echo.leave("auth");
    },
    changeTheme: function changeTheme() {
      this.$vuetify.theme.dark = !this.darkTheme;
      this.darkTheme = !this.darkTheme;
    },
    update: function update() {
      var _this2 = this;
      axios.get("/cache/clear").then(function (response) {})["finally"](function () {
        _this2.$router.replace({
          query: null
        });
        window.location.reload(true);
        // window.location.href = window.location.href;
      });
    },
    logout: function logout() {
      var crsfToken = document.querySelector('meta[name="csrf-token"]').getAttribute("content");
      window.axios.defaults.headers.common["X-CSRF-TOKEN"] = crsfToken;
      axios.post("/logout").then(function (response) {
        window.location.reload(true);
      })["catch"](function (error) {
        console.log(error.config);
      });
    }
  }
});

/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/layouts/NavegationDraweLeft.vue?vue&type=script&lang=js&":
/*!***************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/layouts/NavegationDraweLeft.vue?vue&type=script&lang=js& ***!
  \***************************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _config_groups__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../config/groups */ "./resources/js/config/groups/index.js");

/* harmony default export */ __webpack_exports__["default"] = ({
  props: ["drawer", "miniVariant", "clipped", "noAction"],
  computed: {
    drawerLeft: {
      get: function get() {
        return this.drawer;
      },
      set: function set(val) {
        this.$emit("update:drawer", val);
      }
    },
    _grupos: function _grupos() {
      var _this = this;
      return (_config_groups__WEBPACK_IMPORTED_MODULE_0__["groupsLeft"] || []).map(function (grupo) {
        grupo.items = grupo.items.filter(function (item) {
          return _this.barItem(item.clave);
        });
        return grupo;
      });
    }
  }
});

/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/layouts/NavegationDrawerRight.vue?vue&type=script&lang=js&":
/*!*****************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/layouts/NavegationDrawerRight.vue?vue&type=script&lang=js& ***!
  \*****************************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var vuex__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! vuex */ "./node_modules/vuex/dist/vuex.esm.js");
/* harmony import */ var _components_Tools_ZoomPicker_vue__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ../components/Tools/ZoomPicker.vue */ "./resources/js/components/Tools/ZoomPicker.vue");
/* harmony import */ var _components_Tools_ClearCache_vue__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ../components/Tools/ClearCache.vue */ "./resources/js/components/Tools/ClearCache.vue");
/* harmony import */ var _components_Tools_ModoTema_vue__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! ../components/Tools/ModoTema.vue */ "./resources/js/components/Tools/ModoTema.vue");
function _typeof(o) { "@babel/helpers - typeof"; return _typeof = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function (o) { return typeof o; } : function (o) { return o && "function" == typeof Symbol && o.constructor === Symbol && o !== Symbol.prototype ? "symbol" : typeof o; }, _typeof(o); }
function ownKeys(e, r) { var t = Object.keys(e); if (Object.getOwnPropertySymbols) { var o = Object.getOwnPropertySymbols(e); r && (o = o.filter(function (r) { return Object.getOwnPropertyDescriptor(e, r).enumerable; })), t.push.apply(t, o); } return t; }
function _objectSpread(e) { for (var r = 1; r < arguments.length; r++) { var t = null != arguments[r] ? arguments[r] : {}; r % 2 ? ownKeys(Object(t), !0).forEach(function (r) { _defineProperty(e, r, t[r]); }) : Object.getOwnPropertyDescriptors ? Object.defineProperties(e, Object.getOwnPropertyDescriptors(t)) : ownKeys(Object(t)).forEach(function (r) { Object.defineProperty(e, r, Object.getOwnPropertyDescriptor(t, r)); }); } return e; }
function _defineProperty(obj, key, value) { key = _toPropertyKey(key); if (key in obj) { Object.defineProperty(obj, key, { value: value, enumerable: true, configurable: true, writable: true }); } else { obj[key] = value; } return obj; }
function _toPropertyKey(arg) { var key = _toPrimitive(arg, "string"); return _typeof(key) === "symbol" ? key : String(key); }
function _toPrimitive(input, hint) { if (_typeof(input) !== "object" || input === null) return input; var prim = input[Symbol.toPrimitive]; if (prim !== undefined) { var res = prim.call(input, hint || "default"); if (_typeof(res) !== "object") return res; throw new TypeError("@@toPrimitive must return a primitive value."); } return (hint === "string" ? String : Number)(input); }




/* harmony default export */ __webpack_exports__["default"] = ({
  props: ["rightDrawer", "right"],
  components: {
    ZoomPicker: _components_Tools_ZoomPicker_vue__WEBPACK_IMPORTED_MODULE_1__["default"],
    ClearCache: _components_Tools_ClearCache_vue__WEBPACK_IMPORTED_MODULE_2__["default"],
    ModoTema: _components_Tools_ModoTema_vue__WEBPACK_IMPORTED_MODULE_3__["default"]
  },
  data: function data() {
    return {
      // zoom: localStorage.getItem("zoom") || 100,

      items: [{
        value: 80,
        text: '80%'
      }, {
        value: 90,
        text: '90%'
      }, {
        value: 100,
        text: '100%'
      }, {
        value: 110,
        text: '110%'
      }, {
        value: 120,
        text: '120%'
      }]
    };
  },
  watch: {
    zoom: function zoom(val) {
      localStorage.setItem("zoom", val);
    }
  },
  computed: _objectSpread(_objectSpread({}, Object(vuex__WEBPACK_IMPORTED_MODULE_0__["mapState"])({
    zoom: function zoom(state) {
      return state.config.zoom;
    }
  })), {}, {
    _zoom: {
      get: function get() {
        return this.zoom;
      },
      set: function set(val) {
        this.$store.commit('SET_ZOOM', val);
      }
    },
    _rightDrawer: {
      get: function get() {
        return this.rightDrawer;
      },
      set: function set(val) {
        this.$emit("update:rightDrawer", val);
      }
    },
    _right: {
      get: function get() {
        return this.right;
      },
      set: function set(val) {
        this.$emit("update:right", val);
      }
    }
  })
});

/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/layouts/Notifications.vue?vue&type=script&lang=js&":
/*!*********************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/layouts/Notifications.vue?vue&type=script&lang=js& ***!
  \*********************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  computed: {
    notifications: {
      get: function get() {
        return this.$store.getters.GET_NOTIFICATIONS;
      }
    },
    numberNotifications: {
      get: function get() {
        var _items = this.$store.getters.GET_NOTIFICATIONS;
        return _items.length;
      }
    },
    tieneNotificaciones: {
      get: function get() {
        var _items = this.$store.getters.GET_NOTIFICATIONS;
        if (_items.length === 0) {
          return false;
        } else {
          return true;
        }
      }
    }
  },
  created: function created() {},
  methods: {
    clearNotifications: function clearNotifications() {
      this.$store.dispatch("CLEAR_NOTIFICATIONS");
    },
    dispachEvent: function dispachEvent(notification) {
      this.$store.dispatch("DISPATCH_EVENT", notification);
    }
  }
});

/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/DialogPassChange.vue?vue&type=template&id=58394f18&":
/*!*************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/DialogPassChange.vue?vue&type=template&id=58394f18& ***!
  \*************************************************************************************************************************************************************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "render", function() { return render; });
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return staticRenderFns; });
var render = function render() {
  var _vm = this,
    _c = _vm._self._c;
  return _c("div", {
    staticClass: "text-center"
  }, [_c("v-dialog", {
    attrs: {
      width: "500"
    },
    model: {
      value: _vm.dialogState,
      callback: function callback($$v) {
        _vm.dialogState = $$v;
      },
      expression: "dialogState"
    }
  }, [_c("v-card", [_c("v-card-title", [_vm._v(" Cambiar contraseña ")]), _vm._v(" "), _c("v-card-text", [_c("v-form", {
    model: {
      value: _vm.valid,
      callback: function callback($$v) {
        _vm.valid = $$v;
      },
      expression: "valid"
    }
  }, [_c("v-container", [_c("v-row", [_c("v-col", {
    attrs: {
      cols: "12"
    }
  }, [_c("v-text-field", {
    attrs: {
      rules: _vm.passRules,
      "error-messages": _vm.errors.pass,
      "append-outer-icon": _vm.lockState ? "mdi-eye-off" : "mdi-eye",
      type: _vm.lockState ? "password" : "text",
      label: "Nueva contraseña",
      required: ""
    },
    on: {
      "click:append-outer": _vm.changeIcon
    },
    model: {
      value: _vm.password,
      callback: function callback($$v) {
        _vm.password = $$v;
      },
      expression: "password"
    }
  })], 1), _vm._v(" "), _c("v-col", {
    attrs: {
      cols: "12"
    }
  }, [_c("v-text-field", {
    attrs: {
      "error-messages": _vm.errors.passConfirm,
      "append-outer-icon": _vm.lockState ? "mdi-eye-off" : "mdi-eye",
      rules: [_vm.checkPass],
      type: _vm.lockState ? "password" : "text",
      label: "Repetir contraseña",
      required: ""
    },
    on: {
      "click:append-outer": _vm.changeIcon
    },
    model: {
      value: _vm.passwordConfirm,
      callback: function callback($$v) {
        _vm.passwordConfirm = $$v;
      },
      expression: "passwordConfirm"
    }
  })], 1)], 1)], 1)], 1)], 1), _vm._v(" "), _c("v-card-actions", {
    staticClass: "d-flex justify-space-between"
  }, [_c("v-btn", {
    staticClass: "m-2",
    attrs: {
      outlined: "",
      color: "red"
    },
    on: {
      click: _vm.close
    }
  }, [_vm._v(" Cancelar ")]), _vm._v(" "), _c("v-btn", {
    staticClass: "m-2",
    attrs: {
      color: "primary",
      disabled: _vm.btnDisable,
      loading: _vm.btnLoading
    },
    on: {
      click: _vm.save
    }
  }, [_vm._v("\n          Guardar cambios\n        ")])], 1)], 1)], 1)], 1);
};
var staticRenderFns = [];
render._withStripped = true;


/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Tools/ClearCache.vue?vue&type=template&id=6d87d818&":
/*!*************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/Tools/ClearCache.vue?vue&type=template&id=6d87d818& ***!
  \*************************************************************************************************************************************************************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "render", function() { return render; });
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return staticRenderFns; });
var render = function render() {
  var _vm = this,
    _c = _vm._self._c;
  return _c("v-list-item", {
    attrs: {
      disabled: _vm.saving
    },
    on: {
      click: function click($event) {
        $event.preventDefault();
        return _vm.onClear();
      }
    }
  }, [_c("v-list-item-title", [_c("v-icon", [_vm._v("mdi-broom")]), _vm._v("\n            Limpiar cache\n        ")], 1)], 1);
};
var staticRenderFns = [];
render._withStripped = true;


/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Tools/ModoTema.vue?vue&type=template&id=740dbd11&":
/*!***********************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/Tools/ModoTema.vue?vue&type=template&id=740dbd11& ***!
  \***********************************************************************************************************************************************************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "render", function() { return render; });
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return staticRenderFns; });
var render = function render() {
  var _vm = this,
    _c = _vm._self._c;
  return _c("v-card", {
    attrs: {
      flat: "",
      tile: ""
    }
  }, [_c("v-card-text", [_c("v-switch", {
    attrs: {
      dense: "",
      "hide-details": "auto",
      inset: "",
      label: "Tema oscuro",
      "true-value": "1",
      "false-value": "0"
    },
    model: {
      value: _vm.darkTheme,
      callback: function callback($$v) {
        _vm.darkTheme = $$v;
      },
      expression: "darkTheme"
    }
  })], 1)], 1);
};
var staticRenderFns = [];
render._withStripped = true;


/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Tools/ZoomPicker.vue?vue&type=template&id=2a4f6b00&":
/*!*************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/Tools/ZoomPicker.vue?vue&type=template&id=2a4f6b00& ***!
  \*************************************************************************************************************************************************************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "render", function() { return render; });
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return staticRenderFns; });
var render = function render() {
  var _vm = this,
    _c = _vm._self._c;
  return _c("v-card", {
    attrs: {
      flat: "",
      tile: ""
    }
  }, [_c("v-card-text", [_vm._v("\n        ZOOM: " + _vm._s(_vm.zoom) + "%\n        "), _c("v-card", {
    staticClass: "text-center",
    attrs: {
      tile: "",
      flat: "",
      cols: "12"
    }
  }, [_c("v-icon", {
    attrs: {
      color: "info"
    },
    on: {
      click: function click($event) {
        return _vm.onClick("-");
      }
    }
  }, [_vm._v("mdi-minus")]), _vm._v(" "), _vm._l(_vm.options, function (option) {
    return _c("v-icon", {
      key: option,
      attrs: {
        color: option == _vm.zoom ? "blue" : "grey lighten-2"
      },
      on: {
        click: function click($event) {
          return _vm.onClick(option);
        }
      }
    }, [_vm._v("mdi-circle")]);
  }), _vm._v(" "), _c("v-icon", {
    attrs: {
      color: "info"
    },
    on: {
      click: function click($event) {
        return _vm.onClick("+");
      }
    }
  }, [_vm._v("mdi-plus")])], 2)], 1)], 1);
};
var staticRenderFns = [];
render._withStripped = true;


/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/layouts/Dashboard.vue?vue&type=template&id=533aa8e0&scoped=true&":
/*!***************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/layouts/Dashboard.vue?vue&type=template&id=533aa8e0&scoped=true& ***!
  \***************************************************************************************************************************************************************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "render", function() { return render; });
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return staticRenderFns; });
var render = function render() {
  var _vm = this,
    _c = _vm._self._c;
  return _c("v-app", {
    attrs: {
      dark: ""
    }
  }, [_c("navegation-drawer-left", {
    attrs: {
      drawer: _vm.drawer,
      clipped: _vm.clipped,
      miniVariant: _vm.miniVariant,
      noAction: _vm.noAction
    },
    on: {
      "update:drawer": function updateDrawer($event) {
        _vm.drawer = $event;
      },
      "update:clipped": function updateClipped($event) {
        _vm.clipped = $event;
      },
      "update:miniVariant": function updateMiniVariant($event) {
        _vm.miniVariant = $event;
      },
      "update:mini-variant": function updateMiniVariant($event) {
        _vm.miniVariant = $event;
      },
      "update:noAction": function updateNoAction($event) {
        _vm.noAction = $event;
      },
      "update:no-action": function updateNoAction($event) {
        _vm.noAction = $event;
      }
    }
  }), _vm._v(" "), _c("v-app-bar", {
    attrs: {
      "clipped-left": _vm.clipped,
      fixed: "",
      app: ""
    }
  }, [_c("v-app-bar-nav-icon", {
    on: {
      click: function click($event) {
        $event.stopPropagation();
        _vm.drawer = !_vm.drawer;
      }
    }
  }), _vm._v(" "), _c("v-btn", {
    attrs: {
      icon: ""
    },
    on: {
      click: function click($event) {
        return _vm.$router.push({
          name: "home.logs"
        });
      }
    }
  }, [_c("v-icon", [_vm._v("mdi-home")])], 1), _vm._v(" "), _c("v-toolbar-title", [_c("v-menu", {
    attrs: {
      bottom: "",
      "offset-y": ""
    },
    scopedSlots: _vm._u([{
      key: "activator",
      fn: function fn(_ref) {
        var on = _ref.on,
          attrs = _ref.attrs;
        return [_c("v-btn", _vm._g(_vm._b({
          staticClass: "ma-2",
          attrs: {
            text: ""
          }
        }, "v-btn", attrs, false), on), [_c("v-icon", {
          attrs: {
            left: "",
            dark: ""
          }
        }, [_vm._v("mdi-account-circle-outline\n                        ")]), _vm._v("\n                        " + _vm._s(_vm.title) + "\n                        "), _c("v-icon", {
          attrs: {
            right: "",
            dark: ""
          }
        }, [_vm._v(" mdi-arrow-down-drop-circle-outline ")])], 1)];
      }
    }])
  }, [_vm._v(" "), _c("v-list", [_c("v-list-item", {
    on: {
      click: function click($event) {
        _vm.showPassForm = true;
      }
    }
  }, [_c("v-list-item-action", [_c("v-icon", {
    attrs: {
      light: ""
    }
  }, [_vm._v("mdi-shield-lock-outline")])], 1), _vm._v(" "), _c("v-list-item-title", [_vm._v("Cambiar clave web")])], 1), _vm._v(" "), _c("v-list-item", {
    on: {
      click: function click($event) {
        return _vm.$router.push({
          name: "home.logs"
        });
      }
    }
  }, [_c("v-list-item-action", [_c("v-icon", {
    attrs: {
      light: ""
    }
  }, [_vm._v("mdi-fingerprint")])], 1), _vm._v(" "), _c("v-list-item-title", [_vm._v("Registro de actividades")])], 1), _vm._v(" "), _c("v-list-item", {
    on: {
      click: _vm.logout
    }
  }, [_c("v-list-item-action", [_c("v-icon", {
    attrs: {
      light: ""
    }
  }, [_vm._v("mdi-power-standby")])], 1), _vm._v(" "), _c("v-list-item-title", [_vm._v("Cerrar sesión")])], 1)], 1)], 1), _vm._v(" "), _c("v-menu", {
    attrs: {
      bottom: "",
      "offset-y": "",
      value: _vm.showReports
    },
    scopedSlots: _vm._u([{
      key: "activator",
      fn: function fn(_ref2) {
        var on = _ref2.on,
          attrs = _ref2.attrs;
        return [_c("v-btn", _vm._g(_vm._b({
          staticClass: "ma-2",
          attrs: {
            text: ""
          },
          on: {
            click: function click($event) {
              _vm.showReports = true;
            }
          }
        }, "v-btn", attrs, false), on), [_c("v-icon", {
          attrs: {
            left: "",
            dark: ""
          }
        }, [_vm._v("mdi-file-document")]), _vm._v("\n                        REPORTES\n                        "), _c("v-icon", {
          attrs: {
            right: "",
            dark: ""
          }
        }, [_vm._v(" mdi-arrow-down-drop-circle-outline ")])], 1)];
      }
    }])
  }, [_vm._v(" "), _c("v-list", {
    staticClass: "py-0"
  }, _vm._l(_vm.ReportGroups, function (grupo, i) {
    return _vm.$canReportGroup(grupo.clave) ? _c("v-menu", {
      key: i,
      attrs: {
        top: "",
        "offset-x": "",
        "open-on-hover": ""
      },
      scopedSlots: _vm._u([{
        key: "activator",
        fn: function fn(_ref3) {
          var on = _ref3.on,
            attrs = _ref3.attrs;
          return [_c("v-list-item", _vm._g(_vm._b({
            attrs: {
              link: ""
            }
          }, "v-list-item", attrs, false), on), [_c("v-list-item-title", [_c("v-icon", {
            attrs: {
              light: "",
              color: grupo.color
            }
          }, [_vm._v(_vm._s(grupo.icon))]), _vm._v("\n                                    " + _vm._s(grupo.title) + "\n                                ")], 1)], 1)];
        }
      }], null, true)
    }, [_vm._v(" "), _c("v-list", {
      staticClass: "py-0",
      attrs: {
        dense: ""
      }
    }, _vm._l(grupo.items, function (item, j) {
      return _vm.canReportItem(item.clave) ? _c("v-list-item", {
        key: j,
        attrs: {
          to: item.to,
          link: "",
          router: "",
          exact: ""
        },
        on: {
          click: function click($event) {
            _vm.showReports = false;
          }
        }
      }, [_c("v-list-item-action", [_c("v-icon", [_vm._v(_vm._s(item.icon))])], 1), _vm._v(" "), _c("v-list-item-content", [_c("v-list-item-title", [_c("div", {
        staticClass: "text-wrap",
        staticStyle: {
          width: "6rem"
        }
      }, [_vm._v("\n                                            " + _vm._s(item.title) + "\n                                        ")])])], 1)], 1) : _vm._e();
    }), 1)], 1) : _vm._e();
  }), 1)], 1)], 1), _vm._v(" "), _c("v-spacer"), _vm._v(" "), (_vm.VueEnv === "development" ? true : false) ? _c("v-chip", {
    staticClass: "ma-2",
    attrs: {
      color: "#3FB27F",
      outlined: ""
    }
  }, [_c("v-icon", [_vm._v(" mdi-vuejs")])], 1) : _vm._e(), _vm._v(" "), (_vm.LaravelEnv === "local" ? true : false) ? _c("v-chip", {
    staticClass: "ma-2",
    attrs: {
      color: "#FF2D20",
      outlined: ""
    }
  }, [_c("v-icon", [_vm._v(" mdi-laravel")])], 1) : _vm._e(), _vm._v(" "), _c("ConsultaFiliacionSis", {
    ref: "ConsultaFiliacion",
    attrs: {
      "show-open-btn": false,
      "hide-button-accept": ""
    }
  }), _vm._v(" "), _c("v-btn", {
    attrs: {
      icon: ""
    }
  }, [_c("v-avatar", {
    attrs: {
      color: "#00609A",
      size: "38",
      title: "Buscar Filiación"
    },
    on: {
      click: function click($event) {
        return _vm.$refs.ConsultaFiliacion.open();
      }
    }
  }, [_c("span", {
    staticClass: "white--text"
  }, [_c("b", [_vm._v("SIS")])])])], 1), _vm._v(" "), _c("ConsultaReferencia", {
    ref: "ConsultaReferencia"
  }), _vm._v(" "), _c("v-btn", {
    attrs: {
      icon: ""
    }
  }, [_c("v-avatar", {
    attrs: {
      color: "#339DBF",
      size: "38",
      title: "Buscar Referencia"
    },
    on: {
      click: function click($event) {
        return _vm.$refs.ConsultaReferencia.open();
      }
    }
  }, [_c("span", {
    staticClass: "white--text"
  }, [_c("b", [_vm._v("RC")])])])], 1), _vm._v(" "), _c("v-btn", {
    attrs: {
      fab: "",
      dark: "",
      outlined: "",
      title: "Actualizar",
      small: "",
      color: "primary"
    },
    on: {
      click: _vm.update
    }
  }, [_c("v-icon", [_vm._v("mdi-refresh")])], 1), _vm._v(" "), _c("v-btn", {
    attrs: {
      icon: ""
    },
    on: {
      click: function click($event) {
        $event.stopPropagation();
        _vm.rightDrawer = !_vm.rightDrawer;
      }
    }
  }, [_c("v-icon", [_vm._v("mdi-cog")])], 1)], 1), _vm._v(" "), _c("v-main", [_c("div", [_c("transition", {
    attrs: {
      mode: "out-in"
    }
  }, [_c("router-view")], 1)], 1)]), _vm._v(" "), _c("navegation-drawer-right", {
    attrs: {
      id: "custom-nav-right",
      right: _vm.right,
      rightDrawer: _vm.rightDrawer
    },
    on: {
      "update:right": function updateRight($event) {
        _vm.right = $event;
      },
      "update:rightDrawer": function updateRightDrawer($event) {
        _vm.rightDrawer = $event;
      },
      "update:right-drawer": function updateRightDrawer($event) {
        _vm.rightDrawer = $event;
      }
    }
  }), _vm._v(" "), _c("password-form", {
    attrs: {
      showDialog: _vm.showPassForm,
      "return": _vm.returnPassForm
    },
    on: {
      "update:showDialog": function updateShowDialog($event) {
        _vm.showPassForm = $event;
      },
      "update:show-dialog": function updateShowDialog($event) {
        _vm.showPassForm = $event;
      },
      "update:return": function updateReturn($event) {
        _vm.returnPassForm = $event;
      }
    }
  }), _vm._v(" "), _c("v-footer", {
    attrs: {
      fixed: "",
      app: ""
    }
  }, [_vm._v("\n        " + _vm._s(new Date().getFullYear()) + " — "), _c("strong", [_vm._v("Pakamuros Soft")]), _vm._v(" "), _c("v-spacer"), _vm._v(" "), _c("v-img", {
    attrs: {
      src: "/img/BuenasPracticasServir.png",
      "max-width": "11rem",
      "max-height": "2rem"
    }
  }), _vm._v(" "), _c("v-img", {
    attrs: {
      src: "/img/PcmLogo.png",
      "max-width": "11rem",
      "max-height": "2rem"
    }
  })], 1)], 1);
};
var staticRenderFns = [];
render._withStripped = true;


/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/layouts/NavegationDraweLeft.vue?vue&type=template&id=3a6d5138&scoped=true&":
/*!*************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/layouts/NavegationDraweLeft.vue?vue&type=template&id=3a6d5138&scoped=true& ***!
  \*************************************************************************************************************************************************************************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "render", function() { return render; });
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return staticRenderFns; });
var render = function render() {
  var _vm = this,
    _c = _vm._self._c;
  return _c("v-navigation-drawer", {
    staticStyle: {
      height: "calc(100%) !important"
    },
    attrs: {
      "mini-variant": _vm.miniVariant,
      clipped: _vm.clipped,
      fixed: "",
      app: ""
    },
    model: {
      value: _vm.drawerLeft,
      callback: function callback($$v) {
        _vm.drawerLeft = $$v;
      },
      expression: "drawerLeft"
    }
  }, [_c("v-list", _vm._l(_vm._grupos, function (grupo, i) {
    return grupo.items.length > 0 && _vm.barGroup(grupo.clave) ? _c("v-list-group", {
      key: i,
      attrs: {
        value: false,
        "no-action": _vm.noAction
      },
      scopedSlots: _vm._u([{
        key: "prependIcon",
        fn: function fn() {
          return [_c("VueIcon", {
            attrs: {
              icon: grupo.icon
            }
          })];
        },
        proxy: true
      }, {
        key: "activator",
        fn: function fn() {
          return [_c("v-list-item-content", [_c("v-list-item-title", [_c("div", {
            staticClass: "text-wrap"
          }, [_vm._v("\n                            " + _vm._s(grupo.title) + "\n                        ")])])], 1)];
        },
        proxy: true
      }], null, true)
    }, [_vm._v(" "), _vm._v(" "), _vm._l(grupo.items, function (item, j) {
      return _vm.barItem(item.clave) ? _c("v-list-item", {
        key: j,
        staticClass: "ml-3",
        attrs: {
          to: item.to,
          router: "",
          exact: ""
        }
      }, [_c("v-list-item-action", [_c("VueIcon", {
        attrs: {
          icon: item.icon
        }
      })], 1), _vm._v(" "), _c("v-list-item-content", [_c("v-list-item-title", [_c("div", {
        staticClass: "text-wrap",
        staticStyle: {
          width: "6rem"
        }
      }, [_vm._v("\n                            " + _vm._s(item.title) + "\n                        ")])])], 1)], 1) : _vm._e();
    })], 2) : _vm._e();
  }), 1)], 1);
};
var staticRenderFns = [];
render._withStripped = true;


/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/layouts/NavegationDrawerRight.vue?vue&type=template&id=fb59e572&":
/*!***************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/layouts/NavegationDrawerRight.vue?vue&type=template&id=fb59e572& ***!
  \***************************************************************************************************************************************************************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "render", function() { return render; });
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return staticRenderFns; });
var render = function render() {
  var _vm = this,
    _c = _vm._self._c;
  return _c("v-navigation-drawer", {
    attrs: {
      right: _vm._right,
      temporary: "",
      fixed: ""
    },
    model: {
      value: _vm._rightDrawer,
      callback: function callback($$v) {
        _vm._rightDrawer = $$v;
      },
      expression: "_rightDrawer"
    }
  }, [_c("v-list", [_c("v-list-item", [_c("v-list-item-title", [_vm._v("CONFIGURACION")])], 1), _vm._v(" "), _c("v-divider", {
    staticClass: "ma-0"
  }), _vm._v(" "), _c("ZoomPicker"), _vm._v(" "), _c("v-divider", {
    staticClass: "ma-0"
  }), _vm._v(" "), _c("ClearCache"), _vm._v(" "), _c("v-divider", {
    staticClass: "ma-0"
  }), _vm._v(" "), _c("ModoTema"), _vm._v(" "), _c("v-divider", {
    staticClass: "ma-0"
  })], 1)], 1);
};
var staticRenderFns = [];
render._withStripped = true;


/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/layouts/Notifications.vue?vue&type=template&id=5ee70f34&scoped=true&":
/*!*******************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/layouts/Notifications.vue?vue&type=template&id=5ee70f34&scoped=true& ***!
  \*******************************************************************************************************************************************************************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "render", function() { return render; });
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return staticRenderFns; });
var render = function render() {
  var _vm = this,
    _c = _vm._self._c;
  return _c("v-menu", {
    attrs: {
      bottom: "",
      left: "",
      "open-on-hover": ""
    },
    scopedSlots: _vm._u([{
      key: "activator",
      fn: function fn(_ref) {
        var on = _ref.on,
          attrs = _ref.attrs;
        return [_c("v-badge", {
          staticClass: "mx-3",
          attrs: {
            color: _vm.numberNotifications === 0 ? "primary" : "error",
            content: _vm.numberNotifications,
            value: _vm.numberNotifications,
            left: ""
          }
        }, [_c("v-icon", _vm._g(_vm._b({
          attrs: {
            color: _vm.numberNotifications === 0 ? "primary" : "error"
          }
        }, "v-icon", attrs, false), on), [_vm._v("\n        mdi-bell-outline\n      ")])], 1)];
      }
    }])
  }, [_vm._v(" "), _c("v-list", {
    staticClass: "overflow-y-auto my-0 py-0",
    attrs: {
      "max-height": "400"
    }
  }, [!_vm.tieneNotificaciones ? _c("v-list-item", {
    staticClass: "sin-notificaciones"
  }, [_c("v-list-item-title", [_vm._v("No tiene notificaciónes")])], 1) : _vm._e(), _vm._v(" "), _vm._l(_vm.notifications, function (notification, i) {
    return _c("v-list-item", {
      key: i,
      "class": notification["class"],
      on: {
        click: function click($event) {
          return _vm.dispachEvent(notification);
        }
      }
    }, [_c("v-list-item-subtitle", [_vm._v(_vm._s(notification.message))])], 1);
  }), _vm._v(" "), _vm.tieneNotificaciones ? _c("v-divider", {
    staticClass: "my-0 py-0"
  }) : _vm._e(), _vm._v(" "), _vm.tieneNotificaciones ? _c("v-list-item", {
    on: {
      click: function click($event) {
        return _vm.clearNotifications();
      }
    }
  }, [_c("v-list-item-subtitle", [_vm._v("Limpiar Notificaciones")])], 1) : _vm._e()], 2)], 1);
};
var staticRenderFns = [];
render._withStripped = true;


/***/ }),

/***/ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/layouts/Dashboard.vue?vue&type=style&index=0&id=533aa8e0&scoped=true&lang=css&":
/*!************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/css-loader??ref--6-1!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src??ref--6-2!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/layouts/Dashboard.vue?vue&type=style&index=0&id=533aa8e0&scoped=true&lang=css& ***!
  \************************************************************************************************************************************************************************************************************************************************************************************************/
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {

exports = module.exports = __webpack_require__(/*! ../../../node_modules/css-loader/lib/css-base.js */ "./node_modules/css-loader/lib/css-base.js")(false);
// imports


// module
exports.push([module.i, "\n.v-enter-active[data-v-533aa8e0],\r\n.v-leave-active[data-v-533aa8e0] {\r\n    transition: opacity 0.3s;\n}\n.v-enter[data-v-533aa8e0],\r\n.v-leave-to[data-v-533aa8e0]\r\n\r\n/* .fade-leave-active below version 2.1.8 */\r\n    {\r\n    opacity: 0;\n}\r\n", ""]);

// exports


/***/ }),

/***/ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/layouts/NavegationDraweLeft.vue?vue&type=style&index=0&id=3a6d5138&scoped=true&lang=css&":
/*!**********************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/css-loader??ref--6-1!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src??ref--6-2!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/layouts/NavegationDraweLeft.vue?vue&type=style&index=0&id=3a6d5138&scoped=true&lang=css& ***!
  \**********************************************************************************************************************************************************************************************************************************************************************************************************/
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {

exports = module.exports = __webpack_require__(/*! ../../../node_modules/css-loader/lib/css-base.js */ "./node_modules/css-loader/lib/css-base.js")(false);
// imports


// module
exports.push([module.i, "\r\n/* .v-list-item {\r\n    padding: 0px 0px 0px 16px;\r\n}\r\n\r\n.v-application--is-ltr .v-list-item__action:first-child,\r\n.v-application--is-ltr .v-list-item__icon:first-child {\r\n    margin-right: 24px;\r\n}\r\n\r\n.v-application--is-ltr .v-list-item__icon:last-of-type:not(:only-child) {\r\n    margin-left: 0px;\r\n} */\r\n", ""]);

// exports


/***/ }),

/***/ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/layouts/Notifications.vue?vue&type=style&index=0&id=5ee70f34&scoped=true&lang=css&":
/*!****************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/css-loader??ref--6-1!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src??ref--6-2!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/layouts/Notifications.vue?vue&type=style&index=0&id=5ee70f34&scoped=true&lang=css& ***!
  \****************************************************************************************************************************************************************************************************************************************************************************************************/
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {

exports = module.exports = __webpack_require__(/*! ../../../node_modules/css-loader/lib/css-base.js */ "./node_modules/css-loader/lib/css-base.js")(false);
// imports


// module
exports.push([module.i, "\n.sin-notificaciones[data-v-5ee70f34]{\r\n   background-image: linear-gradient(to right, #00b09b, #96c93d)!important;\n}\n.ordenes-pendientes[data-v-5ee70f34]{\r\n   background-image: radial-gradient(circle, rgba(251,173,63,1) 0%, rgba(252,70,70,1) 100%)!important;\r\n   color: white!important;\r\n   font-weight: bold;\n}\r\n", ""]);

// exports


/***/ }),

/***/ "./node_modules/style-loader/index.js!./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/layouts/Dashboard.vue?vue&type=style&index=0&id=533aa8e0&scoped=true&lang=css&":
/*!****************************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/style-loader!./node_modules/css-loader??ref--6-1!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src??ref--6-2!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/layouts/Dashboard.vue?vue&type=style&index=0&id=533aa8e0&scoped=true&lang=css& ***!
  \****************************************************************************************************************************************************************************************************************************************************************************************************************************/
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {


var content = __webpack_require__(/*! !../../../node_modules/css-loader??ref--6-1!../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../node_modules/postcss-loader/src??ref--6-2!../../../node_modules/vue-loader/lib??vue-loader-options!./Dashboard.vue?vue&type=style&index=0&id=533aa8e0&scoped=true&lang=css& */ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/layouts/Dashboard.vue?vue&type=style&index=0&id=533aa8e0&scoped=true&lang=css&");

if(typeof content === 'string') content = [[module.i, content, '']];

var transform;
var insertInto;



var options = {"hmr":true}

options.transform = transform
options.insertInto = undefined;

var update = __webpack_require__(/*! ../../../node_modules/style-loader/lib/addStyles.js */ "./node_modules/style-loader/lib/addStyles.js")(content, options);

if(content.locals) module.exports = content.locals;

if(false) {}

/***/ }),

/***/ "./node_modules/style-loader/index.js!./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/layouts/NavegationDraweLeft.vue?vue&type=style&index=0&id=3a6d5138&scoped=true&lang=css&":
/*!**************************************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/style-loader!./node_modules/css-loader??ref--6-1!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src??ref--6-2!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/layouts/NavegationDraweLeft.vue?vue&type=style&index=0&id=3a6d5138&scoped=true&lang=css& ***!
  \**************************************************************************************************************************************************************************************************************************************************************************************************************************************/
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {


var content = __webpack_require__(/*! !../../../node_modules/css-loader??ref--6-1!../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../node_modules/postcss-loader/src??ref--6-2!../../../node_modules/vue-loader/lib??vue-loader-options!./NavegationDraweLeft.vue?vue&type=style&index=0&id=3a6d5138&scoped=true&lang=css& */ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/layouts/NavegationDraweLeft.vue?vue&type=style&index=0&id=3a6d5138&scoped=true&lang=css&");

if(typeof content === 'string') content = [[module.i, content, '']];

var transform;
var insertInto;



var options = {"hmr":true}

options.transform = transform
options.insertInto = undefined;

var update = __webpack_require__(/*! ../../../node_modules/style-loader/lib/addStyles.js */ "./node_modules/style-loader/lib/addStyles.js")(content, options);

if(content.locals) module.exports = content.locals;

if(false) {}

/***/ }),

/***/ "./node_modules/style-loader/index.js!./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/layouts/Notifications.vue?vue&type=style&index=0&id=5ee70f34&scoped=true&lang=css&":
/*!********************************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/style-loader!./node_modules/css-loader??ref--6-1!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src??ref--6-2!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/layouts/Notifications.vue?vue&type=style&index=0&id=5ee70f34&scoped=true&lang=css& ***!
  \********************************************************************************************************************************************************************************************************************************************************************************************************************************/
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {


var content = __webpack_require__(/*! !../../../node_modules/css-loader??ref--6-1!../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../node_modules/postcss-loader/src??ref--6-2!../../../node_modules/vue-loader/lib??vue-loader-options!./Notifications.vue?vue&type=style&index=0&id=5ee70f34&scoped=true&lang=css& */ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/layouts/Notifications.vue?vue&type=style&index=0&id=5ee70f34&scoped=true&lang=css&");

if(typeof content === 'string') content = [[module.i, content, '']];

var transform;
var insertInto;



var options = {"hmr":true}

options.transform = transform
options.insertInto = undefined;

var update = __webpack_require__(/*! ../../../node_modules/style-loader/lib/addStyles.js */ "./node_modules/style-loader/lib/addStyles.js")(content, options);

if(content.locals) module.exports = content.locals;

if(false) {}

/***/ }),

/***/ "./resources/js/components/DialogPassChange.vue":
/*!******************************************************!*\
  !*** ./resources/js/components/DialogPassChange.vue ***!
  \******************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _DialogPassChange_vue_vue_type_template_id_58394f18___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./DialogPassChange.vue?vue&type=template&id=58394f18& */ "./resources/js/components/DialogPassChange.vue?vue&type=template&id=58394f18&");
/* harmony import */ var _DialogPassChange_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./DialogPassChange.vue?vue&type=script&lang=js& */ "./resources/js/components/DialogPassChange.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");





/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__["default"])(
  _DialogPassChange_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _DialogPassChange_vue_vue_type_template_id_58394f18___WEBPACK_IMPORTED_MODULE_0__["render"],
  _DialogPassChange_vue_vue_type_template_id_58394f18___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  null,
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/components/DialogPassChange.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/components/DialogPassChange.vue?vue&type=script&lang=js&":
/*!*******************************************************************************!*\
  !*** ./resources/js/components/DialogPassChange.vue?vue&type=script&lang=js& ***!
  \*******************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_DialogPassChange_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../node_modules/babel-loader/lib??ref--4-0!../../../node_modules/vue-loader/lib??vue-loader-options!./DialogPassChange.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/DialogPassChange.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_DialogPassChange_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/components/DialogPassChange.vue?vue&type=template&id=58394f18&":
/*!*************************************************************************************!*\
  !*** ./resources/js/components/DialogPassChange.vue?vue&type=template&id=58394f18& ***!
  \*************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_DialogPassChange_vue_vue_type_template_id_58394f18___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../node_modules/babel-loader/lib??ref--4-0!../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../node_modules/vue-loader/lib??vue-loader-options!./DialogPassChange.vue?vue&type=template&id=58394f18& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/DialogPassChange.vue?vue&type=template&id=58394f18&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_DialogPassChange_vue_vue_type_template_id_58394f18___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_DialogPassChange_vue_vue_type_template_id_58394f18___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ }),

/***/ "./resources/js/components/Tools/ClearCache.vue":
/*!******************************************************!*\
  !*** ./resources/js/components/Tools/ClearCache.vue ***!
  \******************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _ClearCache_vue_vue_type_template_id_6d87d818___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./ClearCache.vue?vue&type=template&id=6d87d818& */ "./resources/js/components/Tools/ClearCache.vue?vue&type=template&id=6d87d818&");
/* harmony import */ var _ClearCache_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./ClearCache.vue?vue&type=script&lang=js& */ "./resources/js/components/Tools/ClearCache.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");





/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__["default"])(
  _ClearCache_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _ClearCache_vue_vue_type_template_id_6d87d818___WEBPACK_IMPORTED_MODULE_0__["render"],
  _ClearCache_vue_vue_type_template_id_6d87d818___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  null,
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/components/Tools/ClearCache.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/components/Tools/ClearCache.vue?vue&type=script&lang=js&":
/*!*******************************************************************************!*\
  !*** ./resources/js/components/Tools/ClearCache.vue?vue&type=script&lang=js& ***!
  \*******************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_ClearCache_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/babel-loader/lib??ref--4-0!../../../../node_modules/vue-loader/lib??vue-loader-options!./ClearCache.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Tools/ClearCache.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_ClearCache_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/components/Tools/ClearCache.vue?vue&type=template&id=6d87d818&":
/*!*************************************************************************************!*\
  !*** ./resources/js/components/Tools/ClearCache.vue?vue&type=template&id=6d87d818& ***!
  \*************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_ClearCache_vue_vue_type_template_id_6d87d818___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/babel-loader/lib??ref--4-0!../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../../node_modules/vue-loader/lib??vue-loader-options!./ClearCache.vue?vue&type=template&id=6d87d818& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Tools/ClearCache.vue?vue&type=template&id=6d87d818&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_ClearCache_vue_vue_type_template_id_6d87d818___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_ClearCache_vue_vue_type_template_id_6d87d818___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ }),

/***/ "./resources/js/components/Tools/ModoTema.vue":
/*!****************************************************!*\
  !*** ./resources/js/components/Tools/ModoTema.vue ***!
  \****************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _ModoTema_vue_vue_type_template_id_740dbd11___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./ModoTema.vue?vue&type=template&id=740dbd11& */ "./resources/js/components/Tools/ModoTema.vue?vue&type=template&id=740dbd11&");
/* harmony import */ var _ModoTema_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./ModoTema.vue?vue&type=script&lang=js& */ "./resources/js/components/Tools/ModoTema.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");





/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__["default"])(
  _ModoTema_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _ModoTema_vue_vue_type_template_id_740dbd11___WEBPACK_IMPORTED_MODULE_0__["render"],
  _ModoTema_vue_vue_type_template_id_740dbd11___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  null,
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/components/Tools/ModoTema.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/components/Tools/ModoTema.vue?vue&type=script&lang=js&":
/*!*****************************************************************************!*\
  !*** ./resources/js/components/Tools/ModoTema.vue?vue&type=script&lang=js& ***!
  \*****************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_ModoTema_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/babel-loader/lib??ref--4-0!../../../../node_modules/vue-loader/lib??vue-loader-options!./ModoTema.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Tools/ModoTema.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_ModoTema_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/components/Tools/ModoTema.vue?vue&type=template&id=740dbd11&":
/*!***********************************************************************************!*\
  !*** ./resources/js/components/Tools/ModoTema.vue?vue&type=template&id=740dbd11& ***!
  \***********************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_ModoTema_vue_vue_type_template_id_740dbd11___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/babel-loader/lib??ref--4-0!../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../../node_modules/vue-loader/lib??vue-loader-options!./ModoTema.vue?vue&type=template&id=740dbd11& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Tools/ModoTema.vue?vue&type=template&id=740dbd11&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_ModoTema_vue_vue_type_template_id_740dbd11___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_ModoTema_vue_vue_type_template_id_740dbd11___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ }),

/***/ "./resources/js/components/Tools/ZoomPicker.vue":
/*!******************************************************!*\
  !*** ./resources/js/components/Tools/ZoomPicker.vue ***!
  \******************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _ZoomPicker_vue_vue_type_template_id_2a4f6b00___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./ZoomPicker.vue?vue&type=template&id=2a4f6b00& */ "./resources/js/components/Tools/ZoomPicker.vue?vue&type=template&id=2a4f6b00&");
/* harmony import */ var _ZoomPicker_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./ZoomPicker.vue?vue&type=script&lang=js& */ "./resources/js/components/Tools/ZoomPicker.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");





/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__["default"])(
  _ZoomPicker_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _ZoomPicker_vue_vue_type_template_id_2a4f6b00___WEBPACK_IMPORTED_MODULE_0__["render"],
  _ZoomPicker_vue_vue_type_template_id_2a4f6b00___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  null,
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/components/Tools/ZoomPicker.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/components/Tools/ZoomPicker.vue?vue&type=script&lang=js&":
/*!*******************************************************************************!*\
  !*** ./resources/js/components/Tools/ZoomPicker.vue?vue&type=script&lang=js& ***!
  \*******************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_ZoomPicker_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/babel-loader/lib??ref--4-0!../../../../node_modules/vue-loader/lib??vue-loader-options!./ZoomPicker.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Tools/ZoomPicker.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_ZoomPicker_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/components/Tools/ZoomPicker.vue?vue&type=template&id=2a4f6b00&":
/*!*************************************************************************************!*\
  !*** ./resources/js/components/Tools/ZoomPicker.vue?vue&type=template&id=2a4f6b00& ***!
  \*************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_ZoomPicker_vue_vue_type_template_id_2a4f6b00___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/babel-loader/lib??ref--4-0!../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../../node_modules/vue-loader/lib??vue-loader-options!./ZoomPicker.vue?vue&type=template&id=2a4f6b00& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/Tools/ZoomPicker.vue?vue&type=template&id=2a4f6b00&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_ZoomPicker_vue_vue_type_template_id_2a4f6b00___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_ZoomPicker_vue_vue_type_template_id_2a4f6b00___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ }),

/***/ "./resources/js/config/groups/index.js":
/*!*********************************************!*\
  !*** ./resources/js/config/groups/index.js ***!
  \*********************************************/
/*! exports provided: groupsLeft */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "groupsLeft", function() { return groupsLeft; });
var files = __webpack_require__("./resources/js/config/groups/modules sync recursive \\.js$/");
var dataset = new Array();
files.keys().forEach(function (e) {
  dataset.push(files(e)["default"]);
});
var groupsLeft = dataset;

/***/ }),

/***/ "./resources/js/config/groups/modules sync recursive \\.js$/":
/*!********************************************************!*\
  !*** ./resources/js/config/groups/modules sync \.js$/ ***!
  \********************************************************/
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {

var map = {
	"./01consultaExterna.js": "./resources/js/config/groups/modules/01consultaExterna.js",
	"./02emergencia.js": "./resources/js/config/groups/modules/02emergencia.js",
	"./031Refcon.js": "./resources/js/config/groups/modules/031Refcon.js",
	"./03hospitalizacion.js": "./resources/js/config/groups/modules/03hospitalizacion.js",
	"./04centroQuirurgico.js": "./resources/js/config/groups/modules/04centroQuirurgico.js",
	"./05laboratorio.js": "./resources/js/config/groups/modules/05laboratorio.js",
	"./06farmacia.js": "./resources/js/config/groups/modules/06farmacia.js",
	"./07bancoSangre.js": "./resources/js/config/groups/modules/07bancoSangre.js",
	"./07caja.js": "./resources/js/config/groups/modules/07caja.js",
	"./07enfermeria.js": "./resources/js/config/groups/modules/07enfermeria.js",
	"./08rehabilitacion.js": "./resources/js/config/groups/modules/08rehabilitacion.js",
	"./09programacion.js": "./resources/js/config/groups/modules/09programacion.js",
	"./10archivoClinico.js": "./resources/js/config/groups/modules/10archivoClinico.js",
	"./10interconsulta.js": "./resources/js/config/groups/modules/10interconsulta.js",
	"./11sis.js": "./resources/js/config/groups/modules/11sis.js",
	"./12general.js": "./resources/js/config/groups/modules/12general.js",
	"./common.js": "./resources/js/config/groups/modules/common.js",
	"./inventario.js": "./resources/js/config/groups/modules/inventario.js",
	"./oxigeno.js": "./resources/js/config/groups/modules/oxigeno.js",
	"./soporte.js": "./resources/js/config/groups/modules/soporte.js",
	"./supervisor.js": "./resources/js/config/groups/modules/supervisor.js",
	"./z_almacen.js": "./resources/js/config/groups/modules/z_almacen.js",
	"./z_configuracion.js": "./resources/js/config/groups/modules/z_configuracion.js"
};


function webpackContext(req) {
	var id = webpackContextResolve(req);
	return __webpack_require__(id);
}
function webpackContextResolve(req) {
	if(!__webpack_require__.o(map, req)) {
		var e = new Error("Cannot find module '" + req + "'");
		e.code = 'MODULE_NOT_FOUND';
		throw e;
	}
	return map[req];
}
webpackContext.keys = function webpackContextKeys() {
	return Object.keys(map);
};
webpackContext.resolve = webpackContextResolve;
module.exports = webpackContext;
webpackContext.id = "./resources/js/config/groups/modules sync recursive \\.js$/";

/***/ }),

/***/ "./resources/js/config/groups/modules/01consultaExterna.js":
/*!*****************************************************************!*\
  !*** ./resources/js/config/groups/modules/01consultaExterna.js ***!
  \*****************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "img-doctor-paciente",
  clave: "KX",
  title: "Consulta Externa",
  items: [{
    icon: "mdi-calendar",
    title: "Citas",
    to: {
      name: "externa.citas"
    },
    clave: "AdmisionCE"
  }, {
    icon: "mdi-clipboard-account-outline",
    title: "Atenciones",
    to: {
      name: "externa.atenciones"
    },
    clave: "AtencionesCE"
  },
  // {
  //     icon: "mdi-tooth-outline",
  //     title: "Odontología",
  //     to: {name: "ce.odonto"},
  //     clave: "AtencionesCE",
  // },
  {
    icon: "mdi-heart-pulse",
    title: "Triajes",
    to: {
      name: "ce.triajes"
    },
    clave: "AtencionesTriaje"
  }]
});

/***/ }),

/***/ "./resources/js/config/groups/modules/02emergencia.js":
/*!************************************************************!*\
  !*** ./resources/js/config/groups/modules/02emergencia.js ***!
  \************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  // icon: "mdi-ambulance",
  icon: "img-ambulancia",
  clave: "KE",
  title: "Emergencia",
  items: [{
    // icon: "mdi-stethoscope",
    icon: "img-hospital-ingreso",
    title: "Ingresos",
    // title: "Ingreso Triaje",
    to: {
      name: "emer.ingresos"
    },
    clave: "IngresoTriajeE"
  }, {
    // icon: "mdi-file-document-outline",
    icon: "img-recepcion",
    title: "Admisión",
    to: {
      name: "emer.admisiones"
    },
    clave: "AdmisionConsultorioEmerg"
  }, {
    // icon: "mdi-clipboard-file-outline ",
    icon: "img-registro-medico",
    title: "Atenciones",
    to: {
      name: "emer.atenciones"
    },
    clave: "AtencionesE"
  }, {
    // icon: "mdi-folder-account-outline",
    icon: "img-folder-paciente",
    title: "Pacientes",
    to: {
      name: "emer.pacientes"
    },
    clave: "PacienteEmerg"
  }
  // {
  //     icon: "mdi-file-document-outline",
  //     title: "Órdenes médicas",
  //     to: { name: "orden_medica" },
  //     clave: "RecetasE",
  // },
  ]
});

/***/ }),

/***/ "./resources/js/config/groups/modules/031Refcon.js":
/*!*********************************************************!*\
  !*** ./resources/js/config/groups/modules/031Refcon.js ***!
  \*********************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "mdi-alpha-r-circle",
  clave: "RC",
  title: "Refcon",
  items: [{
    icon: "mdi-cloud-arrow-up",
    title: "Referencias",
    to: {
      name: "refcon.referencias"
    },
    clave: "Referencias"
  }, {
    icon: "mdi-cloud-arrow-down",
    title: "Contrareferencias",
    to: {
      name: "refcon.contrareferencias"
    },
    clave: "Contrareferencias"
  }]
});

/***/ }),

/***/ "./resources/js/config/groups/modules/03hospitalizacion.js":
/*!*****************************************************************!*\
  !*** ./resources/js/config/groups/modules/03hospitalizacion.js ***!
  \*****************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "mdi-hospital-box",
  clave: "KH",
  title: "Hospitalización",
  items: [{
    icon: "img-solicitud-hosp",
    title: "Solicitudes Hosp.",
    to: {
      name: "hospitalizacion.orden"
    },
    clave: "KH.OH"
  }, {
    icon: "mdi-file-document-outline",
    title: "Admisión",
    to: {
      name: "hospitalizacion.admision"
    },
    clave: "AdmisionHospitalizacion"
  }, {
    icon: "mdi-doctor",
    title: "Enfermería",
    to: {
      name: "hospitalizacion.enfermeria"
    },
    clave: "EnfermeriaHospitalizacion"
  }, {
    icon: "mdi-bed",
    title: "Camas",
    to: {
      name: "hospitalizacion.camas"
    },
    clave: "CamasHospitalizacion"
  }]
});

/***/ }),

/***/ "./resources/js/config/groups/modules/04centroQuirurgico.js":
/*!******************************************************************!*\
  !*** ./resources/js/config/groups/modules/04centroQuirurgico.js ***!
  \******************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "img-cirugia",
  clave: "CQ",
  title: "Centro Quirúrgico",
  items: [{
    icon: "img-sala-de-operaciones",
    title: "Solicitud SOP",
    to: {
      name: "CQ.solicitudSOP"
    },
    clave: "SalaOp"
  }, {
    icon: "img-programacion",
    title: "Programación SOP",
    to: {
      name: "CQ.programacionSOP"
    },
    clave: "PCMX"
  }]
});

/***/ }),

/***/ "./resources/js/config/groups/modules/05laboratorio.js":
/*!*************************************************************!*\
  !*** ./resources/js/config/groups/modules/05laboratorio.js ***!
  \*************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "mdi-flask",
  clave: "LA",
  title: "Laboratorio",
  items: [{
    icon: "mdi-clipboard-edit-outline",
    title: "Ordenes",
    to: {
      name: "laboratorio.orden.index"
    },
    clave: "OrdenesPatologia"
  },
  /* {
      icon: "mdi-xamarin-outline",
      title: "Anatomía Patológica",
      to: { name: "anatomiaPatologica.orden.index" },
      clave: "OrdenesPatologia",
  }, 
  {
      icon: "mdi-clipboard-edit-outline",
      title: "Reportes",
      to: { name: "laboratorio.orden.reportes" },
      clave: "specialItem",
  }, */
  {
    icon: "mdi-account-outline",
    title: "Personal",
    to: {
      name: "personal-index"
    },
    clave: "restringido"
  }, {
    icon: "mdi-notebook-outline",
    title: "Plantillas",
    to: {
      name: "examen-plantillas"
    },
    clave: "LabPlantillas"
  }, {
    icon: "mdi-test-tube",
    title: "Pruebas",
    to: {
      name: "items-plantilla"
    },
    clave: "LabPlantillas"
  }]
});

/***/ }),

/***/ "./resources/js/config/groups/modules/06farmacia.js":
/*!**********************************************************!*\
  !*** ./resources/js/config/groups/modules/06farmacia.js ***!
  \**********************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "img-farmacia",
  clave: "SG",
  title: "Farmacia",
  items: [{
    icon: "img-ventas",
    title: "Ventas",
    to: {
      name: "farmacia.ventas"
    },
    clave: "Ventas"
  }, {
    icon: "mdi-clipboard-arrow-down-outline",
    title: "Nota Ingreso Farmacia",
    to: {
      name: "farmacia.nota.ingreso"
    },
    clave: "NIF"
  }]
});

/***/ }),

/***/ "./resources/js/config/groups/modules/07bancoSangre.js":
/*!*************************************************************!*\
  !*** ./resources/js/config/groups/modules/07bancoSangre.js ***!
  \*************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "img-banco-de-sangre",
  clave: "bs",
  title: "Banco Sangre",
  items: [{
    icon: "img-consentimiento",
    title: "Selección de Donante",
    to: {
      name: "bs.seleccion"
    },
    clave: "bs.seleccion"
  }, {
    icon: "img-gota-de-sangre",
    title: "Banco Sangre",
    to: {
      name: "bs.ordenes"
    },
    clave: "BS"
  }]
});

/***/ }),

/***/ "./resources/js/config/groups/modules/07caja.js":
/*!******************************************************!*\
  !*** ./resources/js/config/groups/modules/07caja.js ***!
  \******************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "mdi-cash-register",
  clave: "CA",
  title: "Caja",
  items: [{
    icon: "mdi-account-cash-outline",
    title: "Gestión",
    to: {
      name: "caja.gestion"
    },
    clave: "GestionCaja"
  }, {
    icon: "mdi-cash",
    title: "Nota de crédito",
    to: {
      name: "caja-notacredito"
    },
    clave: "NotaCredito"
  }, {
    icon: "mdi-file-document",
    title: "Reporte caja diario",
    to: {
      name: "caja-reporte"
    },
    clave: "GestionCaja"
  }, {
    icon: "mdi-file-document",
    title: "Reporte detallado",
    to: {
      name: "caja.comprobante.detalle"
    },
    clave: "GestionCaja"
  }, {
    icon: "gif-recibo",
    title: "Fact control",
    to: {
      name: "caja.fact.control"
    },
    clave: "FactControl"
  }]
});

/***/ }),

/***/ "./resources/js/config/groups/modules/07enfermeria.js":
/*!************************************************************!*\
  !*** ./resources/js/config/groups/modules/07enfermeria.js ***!
  \************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "img-nurse",
  clave: "EN",
  title: "Enfermería",
  items: [{
    icon: "mdi-bed",
    title: "Recepcion Camas",
    to: {
      name: "enfermeria.camas"
    },
    clave: "GestionCama"
  }, {
    icon: "mdi-clipboard-account-outline",
    title: "Atenciones",
    to: {
      name: "enfermeria.atenciones"
    },
    clave: "GestionCama"
  }]
});

/***/ }),

/***/ "./resources/js/config/groups/modules/08rehabilitacion.js":
/*!****************************************************************!*\
  !*** ./resources/js/config/groups/modules/08rehabilitacion.js ***!
  \****************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "img-rehabilitacion",
  clave: "RE",
  title: "Rehabilitación",
  items: [{
    icon: "mdi-file",
    title: "Ordenes Terapia",
    to: {
      name: "rehabilitacion.ordenes-terapias"
    },
    clave: "OrdenTerapia"
  }]
});

/***/ }),

/***/ "./resources/js/config/groups/modules/09programacion.js":
/*!**************************************************************!*\
  !*** ./resources/js/config/groups/modules/09programacion.js ***!
  \**************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "mdi-calendar-clock",
  clave: "KP",
  title: "Programación",
  items: [{
    icon: "mdi-clipboard-check",
    title: "Gestión de Turnos",
    to: {
      name: "prog.turnos"
    }
  }, {
    icon: "mdi-calendar-plus-outline",
    title: "Calendarizar",
    to: {
      name: "prog.programacion"
    }
  }, {
    icon: "mdi-calendar",
    title: "Periodos",
    to: {
      name: "prog.periodos"
    }
  }]
});

/***/ }),

/***/ "./resources/js/config/groups/modules/10archivoClinico.js":
/*!****************************************************************!*\
  !*** ./resources/js/config/groups/modules/10archivoClinico.js ***!
  \****************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "img-archivador",
  clave: "KA",
  title: "Archivo Clínico",
  items: [{
    icon: "img-folder-paciente",
    title: "Pacientes",
    to: {
      name: "archivo.pacientes"
    },
    clave: "PacienteCE"
  }, {
    icon: "mdi-text-box-check-outline",
    title: "Asignación de HC",
    to: {
      name: "archivo.archivero"
    },
    clave: "Archivero"
  }, {
    icon: "mdi-text-box-check-outline",
    title: "Citas Asignadas",
    to: {
      name: "archivo.cita-asignada"
    },
    clave: "MovimientoHistoria"
  }, {
    icon: "mdi-text-box-check-outline",
    title: "Movimiento HC",
    to: {
      name: "archivo.movimientohc"
    },
    clave: "MovimientoHistoria"
  }, {
    icon: "mdi-account",
    title: "Archivero",
    to: {
      name: "archivo.archiverohc"
    },
    clave: "MovimientoHistoria"
  }, {
    icon: "img-pergamino",
    title: "Repositorio S/Cuenta",
    to: {
      name: "archivo.antiguas"
    },
    clave: "KA.RISC"
  }, {
    icon: "img-tableta",
    title: "Repositorio Informatizado",
    to: {
      name: "archivo.informatizado"
    },
    clave: "KA.RI"
  }]
});

/***/ }),

/***/ "./resources/js/config/groups/modules/10interconsulta.js":
/*!***************************************************************!*\
  !*** ./resources/js/config/groups/modules/10interconsulta.js ***!
  \***************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "mdi-handshake",
  clave: "IN",
  title: "Interconsulta",
  items: [{
    icon: "mdi-folder-arrow-left-outline",
    title: "Solicitudes",
    to: {
      name: "interconsultas"
    },
    clave: "Empleado"
  }]
});

/***/ }),

/***/ "./resources/js/config/groups/modules/11sis.js":
/*!*****************************************************!*\
  !*** ./resources/js/config/groups/modules/11sis.js ***!
  \*****************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "mdi-alpha-s-circle",
  clave: "SI",
  title: "SIS",
  items: [{
    icon: "mdi-file-document-edit-outline",
    title: "Registro",
    to: {
      name: "sis.fua.registros"
    },
    clave: "Fuas"
  }, {
    icon: "mdi-package",
    title: "Paquetes",
    to: {
      name: "sis.fua.paquetes"
    },
    clave: "SisPaquetes"
  }, {
    icon: "mdi-file-check-outline",
    title: "Fuas Enviados",
    to: {
      name: "sis.fua.enviados"
    },
    clave: "SisEnviados"
  }, {
    icon: "mdi-file-cancel-outline",
    title: "Fuas Observados",
    to: {
      name: "sis.fua.observados"
    },
    clave: "SisObservados"
  }, {
    icon: "mdi-calendar",
    title: "Periodos",
    to: {
      name: "sis.periodos"
    },
    clave: "SisPeriodos"
  }, {
    icon: "mdi-database",
    title: "Sincronizar Catalogo",
    to: {
      name: "sis.sync-catalogo"
    },
    clave: "SyncCatalogos"
  }]
});

/***/ }),

/***/ "./resources/js/config/groups/modules/12general.js":
/*!*********************************************************!*\
  !*** ./resources/js/config/groups/modules/12general.js ***!
  \*********************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "img-config",
  clave: "KG",
  title: "General",
  items: [{
    icon: "mdi-loupe",
    title: "Diagnosticos",
    to: {
      name: "general.diagnosticos"
    },
    clave: "Diagnosticos"
  },
  // Fact - Config
  {
    icon: "mdi-table",
    title: "Bienes e Insumos",
    to: {
      name: "general.bienes-insumos"
    },
    clave: "CatalogoBienes"
  }, {
    icon: "mdi-table",
    title: "Catalogo de Servicios",
    to: {
      name: "general.catalogo-servicios"
    },
    clave: "Servicios"
  },
  // General
  {
    icon: "mdi-table",
    title: "Parametros",
    to: {
      name: "general.parametros"
    },
    clave: "Parametros"
  }, {
    icon: "mdi-shopping",
    title: "Ups Hospital",
    to: {
      name: "common.ups"
    },
    clave: "Especialidades"
  }, {
    icon: "mdi-store-cog-outline",
    title: "Servicios Hospital",
    to: {
      name: "common.servicio"
    },
    clave: "Especialidades"
  }, {
    icon: "mdi-package-up",
    title: "Punto Carga",
    to: {
      name: "common.puntoCarga"
    },
    clave: "Especialidades"
  }, {
    icon: "mdi-package",
    title: "Producto / Plan",
    to: {
      name: "common.productoPlan"
    },
    clave: "Especialidades"
  }, {
    icon: "mdi-clipboard-account",
    title: "Fuente Financiamiento",
    to: {
      name: "common.fuenteFinanciamiento"
    },
    clave: "Especialidades"
  }, {
    icon: "mdi-store-cog-outline",
    title: "Consultorios",
    to: {
      name: "general.consultorios"
    },
    clave: "Especialidades"
  }, {
    icon: "mdi-monitor",
    title: "Sistema",
    to: {
      name: "general.sistema"
    },
    clave: "Sistema"
  }, {
    icon: "img-comando",
    title: "Tareas Programadas",
    to: {
      name: "general.tareas-programadas"
    },
    clave: "Sistema"
  }, {
    icon: "mdi-table",
    title: "Catalogo de Profesiones",
    to: {
      name: "general.catalogo-profesiones"
    },
    clave: "CatalogoProfesiones"
  }, {
    icon: "mdi-table",
    title: "Catalogo de Especialidades",
    to: {
      name: "general.catalogo-especialidades"
    },
    clave: "CatalogoEspecialidades"
  }, {
    icon: "mdi-table",
    title: "Tipos de Empleados",
    to: {
      name: "general.tipos-empleados"
    },
    clave: "TiposEmpleado"
  }, {
    icon: "mdi-monitor",
    title: "Transacciones DB",
    to: {
      name: "general.transacciones"
    },
    clave: "Sistema"
  }]
});

/***/ }),

/***/ "./resources/js/config/groups/modules/common.js":
/*!******************************************************!*\
  !*** ./resources/js/config/groups/modules/common.js ***!
  \******************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "mdi-shield-lock",
  clave: "SG",
  title: "Seguridad",
  items: [{
    icon: "mdi-account-group",
    title: "Empleados",
    to: {
      name: "common.seguridad.empleados"
    },
    clave: "Empleado"
  }, {
    icon: "mdi-tag-multiple",
    title: "Roles",
    to: {
      name: "common.seguridad.roles"
    },
    clave: "Roles"
  }]
});

/***/ }),

/***/ "./resources/js/config/groups/modules/inventario.js":
/*!**********************************************************!*\
  !*** ./resources/js/config/groups/modules/inventario.js ***!
  \**********************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "mdi-clipboard-edit-outline",
  clave: "INVGEN",
  title: "Inventario",
  items: [{
    icon: "mdi-warehouse",
    title: "Almacenes",
    to: {
      name: "invent.almacen"
    },
    clave: "INVGENALM"
  }, {
    icon: "mdi-database-import",
    title: "Migración SIGA",
    to: {
      name: "invent.migracion"
    },
    clave: "INVGENALM"
  }]
});

/***/ }),

/***/ "./resources/js/config/groups/modules/oxigeno.js":
/*!*******************************************************!*\
  !*** ./resources/js/config/groups/modules/oxigeno.js ***!
  \*******************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "mdi-hospital-box-outline",
  clave: "OX",
  title: "Oxígeno",
  items: [{
    icon: "mdi-file-document-edit-outline",
    title: "Prescripción",
    to: {
      name: "prescripcion"
    },
    clave: "OXPRESC"
  }, {
    icon: "mdi-swap-horizontal",
    title: "Movimiento contenedores",
    to: {
      name: "ox-movimiento-contenedor"
    },
    clave: "OXMC"
  }, {
    icon: "mdi-clipboard-edit-outline",
    title: "Bienes contenedores",
    to: {
      name: "gestion-contenedor"
    },
    clave: "OXBC"
  }, {
    icon: "mdi-transfer",
    title: "Trasiego",
    to: {
      name: "trasiego"
    },
    clave: "OXTR"
  }, {
    icon: "mdi-water-minus",
    title: "Registro de consumo",
    to: {
      name: "registro-consumo"
    },
    clave: "OXCO"
  }, {
    icon: "mdi-water-plus",
    title: "Registro de ingresos",
    to: {
      name: "registro-ingreso"
    },
    clave: "OXIN"
  }, {
    icon: "mdi-shape-circle-plus",
    title: "Producción",
    to: {
      name: "produccion"
    },
    clave: "OXPR"
  }, {
    icon: "mdi-file-document",
    title: "Reportes",
    to: {
      name: "reportes"
    },
    clave: "OXRE"
  }]
});

/***/ }),

/***/ "./resources/js/config/groups/modules/soporte.js":
/*!*******************************************************!*\
  !*** ./resources/js/config/groups/modules/soporte.js ***!
  \*******************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "mdi-shield-account-outline",
  clave: "SOP",
  title: "Soporte",
  items: [{
    icon: "mdi-calendar",
    title: "Reprog. citas",
    to: {
      name: "soporte.reprogramacion"
    },
    clave: "SORC"
  }, {
    icon: "mdi-file-document",
    title: "Corregir SIS",
    to: {
      name: "mantenimiento-asegurado"
    },
    clave: "SOSIS"
  }, {
    icon: "mdi-account-voice",
    title: "Solicitudes",
    to: {
      name: "soporte.solicitud"
    },
    clave: "SOSOL"
  }, {
    icon: "mdi-printer-wireless",
    title: "Printers",
    to: {
      name: "soporte.impresoras"
    }
  }, {
    icon: "mdi-progress-wrench",
    title: "Fix Atención SIS",
    to: {
      name: "soporte.sis_atencion_fix"
    }
  }, {
    icon: "mdi-pill",
    title: "Discriminar Med/Ins",
    to: {
      name: "soporte.discriminar_med_ins"
    }
  }]
});

/***/ }),

/***/ "./resources/js/config/groups/modules/supervisor.js":
/*!**********************************************************!*\
  !*** ./resources/js/config/groups/modules/supervisor.js ***!
  \**********************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "mdi-eye-outline",
  clave: "SG",
  title: "Supervisor",
  items: [{
    icon: "mdi-shield-key-outline",
    title: "Tokens",
    to: {
      name: "supervisor.tokens"
    },
    clave: "EmpleadoX"
  }]
});

/***/ }),

/***/ "./resources/js/config/groups/modules/z_almacen.js":
/*!*********************************************************!*\
  !*** ./resources/js/config/groups/modules/z_almacen.js ***!
  \*********************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "mdi-floor-plan",
  clave: "ALM",
  title: "Almacén",
  items: [{
    icon: "mdi-warehouse",
    title: "Almacenes",
    to: {
      name: "alm.almacen"
    },
    clave: "ALMALM"
  }, {
    icon: "mdi-clipboard-edit-outline",
    title: "Inventario",
    to: {
      name: "alm.inventario"
    },
    clave: "ALMINV"
  }, {
    icon: "mdi-home-import-outline",
    title: "Ingresos",
    to: {
      name: "alm.ingresos"
    },
    clave: "ALMING"
  }, {
    icon: "mdi-file-document-outline",
    title: "Solicitudes",
    to: {
      name: "alm.solicitudes"
    },
    clave: "ALMSOL"
  }, {
    icon: "mdi-swap-horizontal",
    title: "Movimientos",
    to: {
      name: "alm.movimientos"
    },
    clave: "ALMMOV"
  }, {
    icon: "mdi-merge",
    title: "Saldos",
    to: {
      name: "alm.saldos"
    },
    clave: "ALMSAL"
  }]
});

/***/ }),

/***/ "./resources/js/config/groups/modules/z_configuracion.js":
/*!***************************************************************!*\
  !*** ./resources/js/config/groups/modules/z_configuracion.js ***!
  \***************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "mdi-tools",
  clave: "SO",
  title: "Ajustes SGP",
  items: [{
    icon: "mdi-database-import",
    title: "Migración tarifario",
    to: {
      name: "migracion-tarifario"
    },
    clave: "FacturacionCatalogoServicios"
  }]
});

/***/ }),

/***/ "./resources/js/config/reports/index.js":
/*!**********************************************!*\
  !*** ./resources/js/config/reports/index.js ***!
  \**********************************************/
/*! exports provided: reportOptions */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "reportOptions", function() { return reportOptions; });
var files = __webpack_require__("./resources/js/config/reports/modules sync recursive \\.js$/");
var dataset = new Array();
files.keys().forEach(function (e) {
  dataset.push(files(e)["default"]);
});
var reportOptions = dataset;

/***/ }),

/***/ "./resources/js/config/reports/modules sync recursive \\.js$/":
/*!*********************************************************!*\
  !*** ./resources/js/config/reports/modules sync \.js$/ ***!
  \*********************************************************/
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {

var map = {
	"./archivoclinico.js": "./resources/js/config/reports/modules/archivoclinico.js",
	"./ce.js": "./resources/js/config/reports/modules/ce.js",
	"./emergencia.js": "./resources/js/config/reports/modules/emergencia.js",
	"./estadistica.js": "./resources/js/config/reports/modules/estadistica.js",
	"./farmacia.js": "./resources/js/config/reports/modules/farmacia.js",
	"./hospitalizacion.js": "./resources/js/config/reports/modules/hospitalizacion.js",
	"./laboratorio.js": "./resources/js/config/reports/modules/laboratorio.js"
};


function webpackContext(req) {
	var id = webpackContextResolve(req);
	return __webpack_require__(id);
}
function webpackContextResolve(req) {
	if(!__webpack_require__.o(map, req)) {
		var e = new Error("Cannot find module '" + req + "'");
		e.code = 'MODULE_NOT_FOUND';
		throw e;
	}
	return map[req];
}
webpackContext.keys = function webpackContextKeys() {
	return Object.keys(map);
};
webpackContext.resolve = webpackContextResolve;
module.exports = webpackContext;
webpackContext.id = "./resources/js/config/reports/modules sync recursive \\.js$/";

/***/ }),

/***/ "./resources/js/config/reports/modules/archivoclinico.js":
/*!***************************************************************!*\
  !*** ./resources/js/config/reports/modules/archivoclinico.js ***!
  \***************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "mdi-file-document",
  clave: "ARCHIVO CLINICO",
  title: "Archivo clínico",
  color: "",
  items: [{
    icon: "mdi-file-document",
    title: "Citas Solicitadas",
    to: {
      name: "report-hc-solicitudes"
    },
    clave: "ID_HCSOLICPORSERV",
    color: ""
  }, {
    icon: "mdi-file-document",
    title: "Movimientos",
    to: {
      name: "hc.movimientos"
    },
    clave: "ID_HCSOLICPORSERV",
    color: ""
  }]
});

/***/ }),

/***/ "./resources/js/config/reports/modules/ce.js":
/*!***************************************************!*\
  !*** ./resources/js/config/reports/modules/ce.js ***!
  \***************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "mdi-file-document",
  clave: "CONSULTA EXTERNA",
  title: "Consulta Externa",
  color: "",
  items: [{
    icon: "mdi-file-document",
    title: "Ordenes Medicas",
    to: {
      name: "ce.ordenes"
    },
    clave: "ID_EgresosConsultaExterna(Epicrisis)",
    color: ""
  }, {
    icon: "mdi-file-document",
    title: "Imprime Formato HIS",
    to: {
      name: "externa.reportes.his"
    },
    clave: "ID_ImprimeFormatoHIS",
    color: ""
  }, {
    icon: "mdi-file-document-multiple",
    title: "Disponibilidad de Citas",
    to: {
      name: "prog.reporte.progMedica"
    },
    clave: "ID_ImprimeFormatoHIS",
    color: ""
  }]
});

/***/ }),

/***/ "./resources/js/config/reports/modules/emergencia.js":
/*!***********************************************************!*\
  !*** ./resources/js/config/reports/modules/emergencia.js ***!
  \***********************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "mdi-file-document",
  clave: "EMERGENCIA",
  title: "Emergencia",
  color: "",
  items: [{
    icon: "mdi-file-document",
    title: "Ingresos diarios",
    to: {
      name: "hospitalizacion.reporte.emergencia_hospitalizacion_diaria"
    },
    clave: "ID_IngresosEmergencia",
    color: ""
  }, {
    icon: "mdi-file-document-multiple",
    title: "Ocupación Camas",
    to: {
      name: "emer.reporte.ocupacion-camas"
    },
    clave: "ID_Emergencia",
    color: ""
  }, {
    icon: "mdi-file-document-multiple",
    title: "Diagnóstico Ingreso / Egreso",
    to: {
      name: "emer.reportes.diagnostico-emergencia"
    },
    clave: "ID_Emergencia",
    color: ""
  }]
});

/***/ }),

/***/ "./resources/js/config/reports/modules/estadistica.js":
/*!************************************************************!*\
  !*** ./resources/js/config/reports/modules/estadistica.js ***!
  \************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "mdi-file-document",
  clave: "Estadistica",
  title: "Estadística",
  color: "",
  items: [{
    icon: "mdi-file-document",
    title: "Egresos Hospitalarios",
    to: {
      name: "report.estadistica.egresosHosp"
    },
    clave: "ID_EgresosHospitalarios",
    color: ""
  }]
});

/***/ }),

/***/ "./resources/js/config/reports/modules/farmacia.js":
/*!*********************************************************!*\
  !*** ./resources/js/config/reports/modules/farmacia.js ***!
  \*********************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "mdi-file-document",
  clave: "FARMACIA",
  title: "Farmacia",
  color: "",
  items: [{
    icon: "mdi-file-document",
    title: "ICI Diario",
    to: {
      name: "farmacia.reporte.ici_diario"
    },
    clave: "ID_FormatoICI",
    color: ""
  }, {
    icon: "mdi-file-document",
    title: "ICI/IDI Mensual",
    to: {
      name: "farmacia.reporte.ici_mensual"
    },
    clave: "ID_FormatoICI",
    color: ""
  }, {
    icon: "mdi-file-document",
    title: "Saldos por almacén",
    to: {
      name: "farmacia.reporte.saldo_almacen"
    },
    clave: "id_saldos",
    color: ""
  }, {
    icon: "mdi-file-document",
    title: "Consumo por pac/diag",
    to: {
      name: "farmacia.reporte.consumo_diagnostico"
    },
    clave: "ID_ConsumoporNCuenta",
    color: ""
  }, {
    icon: "mdi-file-document",
    title: "Consumo por cuenta",
    to: {
      name: "farmacia.reporte.consumo_cuenta"
    },
    clave: "ID_ConsumoporNCuenta",
    color: ""
  }, {
    icon: "mdi-file-document",
    title: "Consumo de farmacias",
    to: {
      name: "farmacia.reporte.consumo_total_mensualizado"
    },
    clave: "id_saldos",
    color: ""
  }, {
    icon: "mdi-file-document",
    title: "Notas Salida",
    to: {
      name: "farmacia.reporte.nota_salida"
    },
    clave: "id_saldos",
    color: ""
  }, {
    icon: "mdi-file-document",
    title: "Movimientos detallados",
    to: {
      name: "farmacia.reporte.movimiento.detallado"
    },
    clave: "ID_MovimientodeDocumentosdeEntradaySalida",
    color: ""
  }, {
    icon: "mdi-file-document",
    title: "Recetas diarias",
    to: {
      name: "farmacia.reporte.recetas.diarias"
    },
    clave: "ID_MovimientodeDocumentosdeEntradaySalida",
    color: ""
  }
  /*{
      icon: "mdi-file-document",
      title: "Saldos Detallado",
      to: { name: "farmacia.reporte.saldos.detallado" },
      clave: "id_saldos",
      color: "",
  },*/]
});

/***/ }),

/***/ "./resources/js/config/reports/modules/hospitalizacion.js":
/*!****************************************************************!*\
  !*** ./resources/js/config/reports/modules/hospitalizacion.js ***!
  \****************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "mdi-file-document",
  clave: "HOSPITALIZACION",
  title: "Hospitalización",
  color: "",
  items: [{
    icon: "mdi-file-document",
    title: "Relación de camas",
    to: {
      name: "hospitalizacion.reporte.relacion_camas"
    },
    clave: "ID_HCamasH",
    color: ""
  }, {
    icon: "mdi-file-document",
    title: "Cuentas sin Cod. Prestación",
    to: {
      name: "hospitalizacion.reporte.cuentas_sin_codigo_prestacion"
    },
    clave: "ID_IngresosHospitalarios",
    color: ""
  }, {
    icon: "mdi-file-document",
    title: "Ingresos diarios detallado",
    to: {
      name: "hospitalizacion.reporte.emergencia_hospitalizacion_diaria"
    },
    clave: "ID_IngresosHospitalarios",
    color: ""
  }, {
    icon: "mdi-file-document",
    title: "Ingresos diarios",
    to: {
      name: "hospitalizacion.reporte.emergencia_hospitalizacion_diaria_jasper"
    },
    clave: "ID_IngresosHospitalarios",
    color: ""
  }, {
    icon: "mdi-file-document",
    title: "Diagnóstico Ingreso/Egreso",
    to: {
      name: "hospitalizacion.reporte.hospitalizacion_diagnostico"
    },
    clave: "ID_IngresosHospitalarios",
    color: ""
  }]
});

/***/ }),

/***/ "./resources/js/config/reports/modules/laboratorio.js":
/*!************************************************************!*\
  !*** ./resources/js/config/reports/modules/laboratorio.js ***!
  \************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "mdi-file-document",
  clave: "LABORATORIO",
  title: "Laboratorio",
  color: "",
  items: [{
    icon: "mdi-file-document",
    title: "Resultados por Servicios",
    to: {
      name: "laboratorio.reportes.resultados.servicio"
    },
    clave: "ID_LabTipoAnalisisResultados",
    color: ""
  }, {
    icon: "mdi-file-document",
    title: "Producion por Área",
    to: {
      name: "laboratorio.reportes.produccion.area"
    },
    clave: "ID_LabProduccion",
    color: ""
  }, {
    icon: "mdi-file-document",
    title: "Producion Diaria",
    to: {
      name: "laboratorio.reportes.produccion.diaria"
    },
    clave: "ID_LabProduccion",
    color: ""
  }, {
    icon: "mdi-file-document",
    title: "Producion por Servicio",
    to: {
      name: "laboratorio.reportes.produccion.servicio"
    },
    clave: "ID_LabProduccion",
    color: ""
  }, {
    icon: "mdi-file-document",
    title: "Examenes por Paciente",
    to: {
      name: "laboratorio.reportes.examen.paciente"
    },
    clave: "ID_LabProduccion",
    color: ""
  }, {
    icon: "mdi-file-document",
    title: "Consolidado por Paciente",
    to: {
      name: "laboratorio.reportes.consolidado.mensual.paciente"
    },
    clave: "ID_LabProduccion",
    color: ""
  }, {
    icon: "mdi-file-document",
    title: "Atenciones Diarias",
    to: {
      name: "lb.reportes.atencion.diaria"
    },
    clave: "ID_LabProduccion",
    color: ""
  }]
});

/***/ }),

/***/ "./resources/js/layouts/Dashboard.vue":
/*!********************************************!*\
  !*** ./resources/js/layouts/Dashboard.vue ***!
  \********************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _Dashboard_vue_vue_type_template_id_533aa8e0_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./Dashboard.vue?vue&type=template&id=533aa8e0&scoped=true& */ "./resources/js/layouts/Dashboard.vue?vue&type=template&id=533aa8e0&scoped=true&");
/* harmony import */ var _Dashboard_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./Dashboard.vue?vue&type=script&lang=js& */ "./resources/js/layouts/Dashboard.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _Dashboard_vue_vue_type_style_index_0_id_533aa8e0_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ./Dashboard.vue?vue&type=style&index=0&id=533aa8e0&scoped=true&lang=css& */ "./resources/js/layouts/Dashboard.vue?vue&type=style&index=0&id=533aa8e0&scoped=true&lang=css&");
/* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! ../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");






/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_3__["default"])(
  _Dashboard_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _Dashboard_vue_vue_type_template_id_533aa8e0_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"],
  _Dashboard_vue_vue_type_template_id_533aa8e0_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  "533aa8e0",
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/layouts/Dashboard.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/layouts/Dashboard.vue?vue&type=script&lang=js&":
/*!*********************************************************************!*\
  !*** ./resources/js/layouts/Dashboard.vue?vue&type=script&lang=js& ***!
  \*********************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Dashboard_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../node_modules/babel-loader/lib??ref--4-0!../../../node_modules/vue-loader/lib??vue-loader-options!./Dashboard.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/layouts/Dashboard.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Dashboard_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/layouts/Dashboard.vue?vue&type=style&index=0&id=533aa8e0&scoped=true&lang=css&":
/*!*****************************************************************************************************!*\
  !*** ./resources/js/layouts/Dashboard.vue?vue&type=style&index=0&id=533aa8e0&scoped=true&lang=css& ***!
  \*****************************************************************************************************/
/*! no static exports found */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_Dashboard_vue_vue_type_style_index_0_id_533aa8e0_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../node_modules/style-loader!../../../node_modules/css-loader??ref--6-1!../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../node_modules/postcss-loader/src??ref--6-2!../../../node_modules/vue-loader/lib??vue-loader-options!./Dashboard.vue?vue&type=style&index=0&id=533aa8e0&scoped=true&lang=css& */ "./node_modules/style-loader/index.js!./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/layouts/Dashboard.vue?vue&type=style&index=0&id=533aa8e0&scoped=true&lang=css&");
/* harmony import */ var _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_Dashboard_vue_vue_type_style_index_0_id_533aa8e0_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_Dashboard_vue_vue_type_style_index_0_id_533aa8e0_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__);
/* harmony reexport (unknown) */ for(var __WEBPACK_IMPORT_KEY__ in _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_Dashboard_vue_vue_type_style_index_0_id_533aa8e0_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__) if(["default"].indexOf(__WEBPACK_IMPORT_KEY__) < 0) (function(key) { __webpack_require__.d(__webpack_exports__, key, function() { return _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_Dashboard_vue_vue_type_style_index_0_id_533aa8e0_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__[key]; }) }(__WEBPACK_IMPORT_KEY__));


/***/ }),

/***/ "./resources/js/layouts/Dashboard.vue?vue&type=template&id=533aa8e0&scoped=true&":
/*!***************************************************************************************!*\
  !*** ./resources/js/layouts/Dashboard.vue?vue&type=template&id=533aa8e0&scoped=true& ***!
  \***************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_Dashboard_vue_vue_type_template_id_533aa8e0_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../node_modules/babel-loader/lib??ref--4-0!../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../node_modules/vue-loader/lib??vue-loader-options!./Dashboard.vue?vue&type=template&id=533aa8e0&scoped=true& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/layouts/Dashboard.vue?vue&type=template&id=533aa8e0&scoped=true&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_Dashboard_vue_vue_type_template_id_533aa8e0_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_Dashboard_vue_vue_type_template_id_533aa8e0_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ }),

/***/ "./resources/js/layouts/NavegationDraweLeft.vue":
/*!******************************************************!*\
  !*** ./resources/js/layouts/NavegationDraweLeft.vue ***!
  \******************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _NavegationDraweLeft_vue_vue_type_template_id_3a6d5138_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./NavegationDraweLeft.vue?vue&type=template&id=3a6d5138&scoped=true& */ "./resources/js/layouts/NavegationDraweLeft.vue?vue&type=template&id=3a6d5138&scoped=true&");
/* harmony import */ var _NavegationDraweLeft_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./NavegationDraweLeft.vue?vue&type=script&lang=js& */ "./resources/js/layouts/NavegationDraweLeft.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _NavegationDraweLeft_vue_vue_type_style_index_0_id_3a6d5138_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ./NavegationDraweLeft.vue?vue&type=style&index=0&id=3a6d5138&scoped=true&lang=css& */ "./resources/js/layouts/NavegationDraweLeft.vue?vue&type=style&index=0&id=3a6d5138&scoped=true&lang=css&");
/* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! ../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");






/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_3__["default"])(
  _NavegationDraweLeft_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _NavegationDraweLeft_vue_vue_type_template_id_3a6d5138_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"],
  _NavegationDraweLeft_vue_vue_type_template_id_3a6d5138_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  "3a6d5138",
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/layouts/NavegationDraweLeft.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/layouts/NavegationDraweLeft.vue?vue&type=script&lang=js&":
/*!*******************************************************************************!*\
  !*** ./resources/js/layouts/NavegationDraweLeft.vue?vue&type=script&lang=js& ***!
  \*******************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_NavegationDraweLeft_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../node_modules/babel-loader/lib??ref--4-0!../../../node_modules/vue-loader/lib??vue-loader-options!./NavegationDraweLeft.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/layouts/NavegationDraweLeft.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_NavegationDraweLeft_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/layouts/NavegationDraweLeft.vue?vue&type=style&index=0&id=3a6d5138&scoped=true&lang=css&":
/*!***************************************************************************************************************!*\
  !*** ./resources/js/layouts/NavegationDraweLeft.vue?vue&type=style&index=0&id=3a6d5138&scoped=true&lang=css& ***!
  \***************************************************************************************************************/
/*! no static exports found */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_NavegationDraweLeft_vue_vue_type_style_index_0_id_3a6d5138_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../node_modules/style-loader!../../../node_modules/css-loader??ref--6-1!../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../node_modules/postcss-loader/src??ref--6-2!../../../node_modules/vue-loader/lib??vue-loader-options!./NavegationDraweLeft.vue?vue&type=style&index=0&id=3a6d5138&scoped=true&lang=css& */ "./node_modules/style-loader/index.js!./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/layouts/NavegationDraweLeft.vue?vue&type=style&index=0&id=3a6d5138&scoped=true&lang=css&");
/* harmony import */ var _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_NavegationDraweLeft_vue_vue_type_style_index_0_id_3a6d5138_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_NavegationDraweLeft_vue_vue_type_style_index_0_id_3a6d5138_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__);
/* harmony reexport (unknown) */ for(var __WEBPACK_IMPORT_KEY__ in _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_NavegationDraweLeft_vue_vue_type_style_index_0_id_3a6d5138_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__) if(["default"].indexOf(__WEBPACK_IMPORT_KEY__) < 0) (function(key) { __webpack_require__.d(__webpack_exports__, key, function() { return _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_NavegationDraweLeft_vue_vue_type_style_index_0_id_3a6d5138_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__[key]; }) }(__WEBPACK_IMPORT_KEY__));


/***/ }),

/***/ "./resources/js/layouts/NavegationDraweLeft.vue?vue&type=template&id=3a6d5138&scoped=true&":
/*!*************************************************************************************************!*\
  !*** ./resources/js/layouts/NavegationDraweLeft.vue?vue&type=template&id=3a6d5138&scoped=true& ***!
  \*************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_NavegationDraweLeft_vue_vue_type_template_id_3a6d5138_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../node_modules/babel-loader/lib??ref--4-0!../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../node_modules/vue-loader/lib??vue-loader-options!./NavegationDraweLeft.vue?vue&type=template&id=3a6d5138&scoped=true& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/layouts/NavegationDraweLeft.vue?vue&type=template&id=3a6d5138&scoped=true&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_NavegationDraweLeft_vue_vue_type_template_id_3a6d5138_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_NavegationDraweLeft_vue_vue_type_template_id_3a6d5138_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ }),

/***/ "./resources/js/layouts/NavegationDrawerRight.vue":
/*!********************************************************!*\
  !*** ./resources/js/layouts/NavegationDrawerRight.vue ***!
  \********************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _NavegationDrawerRight_vue_vue_type_template_id_fb59e572___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./NavegationDrawerRight.vue?vue&type=template&id=fb59e572& */ "./resources/js/layouts/NavegationDrawerRight.vue?vue&type=template&id=fb59e572&");
/* harmony import */ var _NavegationDrawerRight_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./NavegationDrawerRight.vue?vue&type=script&lang=js& */ "./resources/js/layouts/NavegationDrawerRight.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");





/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__["default"])(
  _NavegationDrawerRight_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _NavegationDrawerRight_vue_vue_type_template_id_fb59e572___WEBPACK_IMPORTED_MODULE_0__["render"],
  _NavegationDrawerRight_vue_vue_type_template_id_fb59e572___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  null,
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/layouts/NavegationDrawerRight.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/layouts/NavegationDrawerRight.vue?vue&type=script&lang=js&":
/*!*********************************************************************************!*\
  !*** ./resources/js/layouts/NavegationDrawerRight.vue?vue&type=script&lang=js& ***!
  \*********************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_NavegationDrawerRight_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../node_modules/babel-loader/lib??ref--4-0!../../../node_modules/vue-loader/lib??vue-loader-options!./NavegationDrawerRight.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/layouts/NavegationDrawerRight.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_NavegationDrawerRight_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/layouts/NavegationDrawerRight.vue?vue&type=template&id=fb59e572&":
/*!***************************************************************************************!*\
  !*** ./resources/js/layouts/NavegationDrawerRight.vue?vue&type=template&id=fb59e572& ***!
  \***************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_NavegationDrawerRight_vue_vue_type_template_id_fb59e572___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../node_modules/babel-loader/lib??ref--4-0!../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../node_modules/vue-loader/lib??vue-loader-options!./NavegationDrawerRight.vue?vue&type=template&id=fb59e572& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/layouts/NavegationDrawerRight.vue?vue&type=template&id=fb59e572&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_NavegationDrawerRight_vue_vue_type_template_id_fb59e572___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_NavegationDrawerRight_vue_vue_type_template_id_fb59e572___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ }),

/***/ "./resources/js/layouts/Notifications.vue":
/*!************************************************!*\
  !*** ./resources/js/layouts/Notifications.vue ***!
  \************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _Notifications_vue_vue_type_template_id_5ee70f34_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./Notifications.vue?vue&type=template&id=5ee70f34&scoped=true& */ "./resources/js/layouts/Notifications.vue?vue&type=template&id=5ee70f34&scoped=true&");
/* harmony import */ var _Notifications_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./Notifications.vue?vue&type=script&lang=js& */ "./resources/js/layouts/Notifications.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _Notifications_vue_vue_type_style_index_0_id_5ee70f34_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ./Notifications.vue?vue&type=style&index=0&id=5ee70f34&scoped=true&lang=css& */ "./resources/js/layouts/Notifications.vue?vue&type=style&index=0&id=5ee70f34&scoped=true&lang=css&");
/* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! ../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");






/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_3__["default"])(
  _Notifications_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _Notifications_vue_vue_type_template_id_5ee70f34_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"],
  _Notifications_vue_vue_type_template_id_5ee70f34_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  "5ee70f34",
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/layouts/Notifications.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/layouts/Notifications.vue?vue&type=script&lang=js&":
/*!*************************************************************************!*\
  !*** ./resources/js/layouts/Notifications.vue?vue&type=script&lang=js& ***!
  \*************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Notifications_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../node_modules/babel-loader/lib??ref--4-0!../../../node_modules/vue-loader/lib??vue-loader-options!./Notifications.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/layouts/Notifications.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Notifications_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/layouts/Notifications.vue?vue&type=style&index=0&id=5ee70f34&scoped=true&lang=css&":
/*!*********************************************************************************************************!*\
  !*** ./resources/js/layouts/Notifications.vue?vue&type=style&index=0&id=5ee70f34&scoped=true&lang=css& ***!
  \*********************************************************************************************************/
/*! no static exports found */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_Notifications_vue_vue_type_style_index_0_id_5ee70f34_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../node_modules/style-loader!../../../node_modules/css-loader??ref--6-1!../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../node_modules/postcss-loader/src??ref--6-2!../../../node_modules/vue-loader/lib??vue-loader-options!./Notifications.vue?vue&type=style&index=0&id=5ee70f34&scoped=true&lang=css& */ "./node_modules/style-loader/index.js!./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/layouts/Notifications.vue?vue&type=style&index=0&id=5ee70f34&scoped=true&lang=css&");
/* harmony import */ var _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_Notifications_vue_vue_type_style_index_0_id_5ee70f34_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_Notifications_vue_vue_type_style_index_0_id_5ee70f34_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__);
/* harmony reexport (unknown) */ for(var __WEBPACK_IMPORT_KEY__ in _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_Notifications_vue_vue_type_style_index_0_id_5ee70f34_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__) if(["default"].indexOf(__WEBPACK_IMPORT_KEY__) < 0) (function(key) { __webpack_require__.d(__webpack_exports__, key, function() { return _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_Notifications_vue_vue_type_style_index_0_id_5ee70f34_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__[key]; }) }(__WEBPACK_IMPORT_KEY__));


/***/ }),

/***/ "./resources/js/layouts/Notifications.vue?vue&type=template&id=5ee70f34&scoped=true&":
/*!*******************************************************************************************!*\
  !*** ./resources/js/layouts/Notifications.vue?vue&type=template&id=5ee70f34&scoped=true& ***!
  \*******************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_Notifications_vue_vue_type_template_id_5ee70f34_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../node_modules/babel-loader/lib??ref--4-0!../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../node_modules/vue-loader/lib??vue-loader-options!./Notifications.vue?vue&type=template&id=5ee70f34&scoped=true& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/layouts/Notifications.vue?vue&type=template&id=5ee70f34&scoped=true&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_Notifications_vue_vue_type_template_id_5ee70f34_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_Notifications_vue_vue_type_template_id_5ee70f34_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ })

}]);
=======
/*! For license information please see 0.js.LICENSE.txt */
<<<<<<< HEAD
<<<<<<< HEAD
(window.webpackJsonp=window.webpackJsonp||[]).push([[0],{"/qTW":function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-file-document",clave:"HOSPITALIZACION",title:"Hospitalización",color:"",items:[{icon:"mdi-file-document",title:"Relación de camas",to:{name:"hospitalizacion.reporte.relacion_camas"},clave:"ID_HCamasH",color:""},{icon:"mdi-file-document",title:"Cuentas sin Cod. Prestación",to:{name:"hospitalizacion.reporte.cuentas_sin_codigo_prestacion"},clave:"ID_IngresosHospitalarios",color:""},{icon:"mdi-file-document",title:"Ingresos diarios detallado",to:{name:"hospitalizacion.reporte.emergencia_hospitalizacion_diaria"},clave:"ID_IngresosHospitalarios",color:""},{icon:"mdi-file-document",title:"Ingresos diarios",to:{name:"hospitalizacion.reporte.emergencia_hospitalizacion_diaria_jasper"},clave:"ID_IngresosHospitalarios",color:""},{icon:"mdi-file-document",title:"Diagnóstico Ingreso/Egreso",to:{name:"hospitalizacion.reporte.hospitalizacion_diagnostico"},clave:"ID_IngresosHospitalarios",color:""}]}},"0Kkr":function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-hospital-box-outline",clave:"OX",title:"Oxígeno",items:[{icon:"mdi-file-document-edit-outline",title:"Prescripción",to:{name:"prescripcion"},clave:"OXPRESC"},{icon:"mdi-swap-horizontal",title:"Movimiento contenedores",to:{name:"ox-movimiento-contenedor"},clave:"OXMC"},{icon:"mdi-clipboard-edit-outline",title:"Bienes contenedores",to:{name:"gestion-contenedor"},clave:"OXBC"},{icon:"mdi-transfer",title:"Trasiego",to:{name:"trasiego"},clave:"OXTR"},{icon:"mdi-water-minus",title:"Registro de consumo",to:{name:"registro-consumo"},clave:"OXCO"},{icon:"mdi-water-plus",title:"Registro de ingresos",to:{name:"registro-ingreso"},clave:"OXIN"},{icon:"mdi-shape-circle-plus",title:"Producción",to:{name:"produccion"},clave:"OXPR"},{icon:"mdi-file-document",title:"Reportes",to:{name:"reportes"},clave:"OXRE"}]}},"1+tC":function(t,e,i){var o=i("SNHu");"string"==typeof o&&(o=[[t.i,o,""]]);var n={hmr:!0,transform:void 0,insertInto:void 0};i("aET+")(o,n);o.locals&&(t.exports=o.locals)},"1POu":function(t,e,i){"use strict";i.r(e),e.default={icon:"img-farmacia",clave:"SG",title:"Farmacia",items:[{icon:"img-ventas",title:"Ventas",to:{name:"farmacia.ventas"},clave:"Ventas"},{icon:"mdi-clipboard-arrow-down-outline",title:"Nota Ingreso Farmacia",to:{name:"farmacia.nota.ingreso"},clave:"NIF"}]}},"24gD":function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-tools",clave:"SO",title:"Ajustes SGP",items:[{icon:"mdi-database-import",title:"Migración tarifario",to:{name:"migracion-tarifario"},clave:"FacturacionCatalogoServicios"}]}},"2Gm9":function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-shield-account-outline",clave:"SOP",title:"Soporte",items:[{icon:"mdi-calendar",title:"Reprog. citas",to:{name:"soporte.reprogramacion"},clave:"SORC"},{icon:"mdi-file-document",title:"Corregir SIS",to:{name:"mantenimiento-asegurado"},clave:"SOSIS"},{icon:"mdi-account-voice",title:"Solicitudes",to:{name:"soporte.solicitud"},clave:"SOSOL"},{icon:"mdi-printer-wireless",title:"Printers",to:{name:"soporte.impresoras"}},{icon:"mdi-progress-wrench",title:"Fix Atención SIS",to:{name:"soporte.sis_atencion_fix"}},{icon:"mdi-pill",title:"Discriminar Med/Ins",to:{name:"soporte.discriminar_med_ins"}}]}},"2wj7":function(t,e,i){var o=i("tIt9");"string"==typeof o&&(o=[[t.i,o,""]]);var n={hmr:!0,transform:void 0,insertInto:void 0};i("aET+")(o,n);o.locals&&(t.exports=o.locals)},"3aY+":function(t,e,i){"use strict";i.r(e),e.default={icon:"img-archivador",clave:"KA",title:"Archivo Clínico",items:[{icon:"img-folder-paciente",title:"Pacientes",to:{name:"archivo.pacientes"},clave:"PacienteCE"},{icon:"mdi-text-box-check-outline",title:"Asignación de HC",to:{name:"archivo.archivero"},clave:"Archivero"},{icon:"mdi-text-box-check-outline",title:"Citas Asignadas",to:{name:"archivo.cita-asignada"},clave:"MovimientoHistoria"},{icon:"mdi-text-box-check-outline",title:"Movimiento HC",to:{name:"archivo.movimientohc"},clave:"MovimientoHistoria"},{icon:"mdi-account",title:"Archivero",to:{name:"archivo.archiverohc"},clave:"MovimientoHistoria"},{icon:"img-pergamino",title:"Repositorio S/Cuenta",to:{name:"archivo.antiguas"},clave:"KA.RISC"},{icon:"img-tableta",title:"Repositorio Informatizado",to:{name:"archivo.informatizado"},clave:"KA.RI"}]}},"4Cfa":function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-eye-outline",clave:"SG",title:"Supervisor",items:[{icon:"mdi-shield-key-outline",title:"Tokens",to:{name:"supervisor.tokens"},clave:"EmpleadoX"}]}},"6kN1":function(t,e,i){"use strict";i.r(e),e.default={icon:"img-ambulancia",clave:"KE",title:"Emergencia",items:[{icon:"img-hospital-ingreso",title:"Ingresos",to:{name:"emer.ingresos"},clave:"IngresoTriajeE"},{icon:"img-recepcion",title:"Admisión",to:{name:"emer.admisiones"},clave:"AdmisionConsultorioEmerg"},{icon:"img-registro-medico",title:"Atenciones",to:{name:"emer.atenciones"},clave:"AtencionesE"},{icon:"img-folder-paciente",title:"Pacientes",to:{name:"emer.pacientes"},clave:"PacienteEmerg"}]}},"9P8c":function(t,e,i){"use strict";i.r(e),e.default={icon:"img-nurse",clave:"EN",title:"Enfermería",items:[{icon:"mdi-bed",title:"Recepcion Camas",to:{name:"enfermeria.camas"},clave:"GestionCama"},{icon:"mdi-clipboard-account-outline",title:"Atenciones",to:{name:"enfermeria.atenciones"},clave:"GestionCama"}]}},"BGK+":function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-cash-register",clave:"CA",title:"Caja",items:[{icon:"mdi-account-cash-outline",title:"Gestión",to:{name:"caja.gestion"},clave:"GestionCaja"},{icon:"mdi-cash",title:"Nota de crédito",to:{name:"caja-notacredito"},clave:"NotaCredito"},{icon:"mdi-file-document",title:"Reporte caja diario",to:{name:"caja-reporte"},clave:"GestionCaja"},{icon:"mdi-file-document",title:"Reporte detallado",to:{name:"caja.comprobante.detalle"},clave:"GestionCaja"},{icon:"gif-recibo",title:"Fact control",to:{name:"caja.fact.control"},clave:"FactControl"}]}},CjEL:function(t,e,i){"use strict";i.r(e),e.default={icon:"img-rehabilitacion",clave:"RE",title:"Rehabilitación",items:[{icon:"mdi-file",title:"Ordenes Terapia",to:{name:"rehabilitacion.ordenes-terapias"},clave:"OrdenTerapia"}]}},"D+HP":function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-file-document",clave:"Estadistica",title:"Estadística",color:"",items:[{icon:"mdi-file-document",title:"Egresos Hospitalarios",to:{name:"report.estadistica.egresosHosp"},clave:"ID_EgresosHospitalarios",color:""}]}},DAP0:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-file-document",clave:"CONSULTA EXTERNA",title:"Consulta Externa",color:"",items:[{icon:"mdi-file-document",title:"Ordenes Medicas",to:{name:"ce.ordenes"},clave:"ID_EgresosConsultaExterna(Epicrisis)",color:""},{icon:"mdi-file-document",title:"Imprime Formato HIS",to:{name:"externa.reportes.his"},clave:"ID_ImprimeFormatoHIS",color:""},{icon:"mdi-file-document-multiple",title:"Disponibilidad de Citas",to:{name:"prog.reporte.progMedica"},clave:"ID_ImprimeFormatoHIS",color:""}]}},Dkdq:function(t,e,i){var o={"./archivoclinico.js":"KAGg","./ce.js":"DAP0","./emergencia.js":"tg1b","./estadistica.js":"D+HP","./farmacia.js":"wMHp","./hospitalizacion.js":"/qTW","./laboratorio.js":"plz4"};function n(t){var e=r(t);return i(e)}function r(t){if(!i.o(o,t)){var e=new Error("Cannot find module '"+t+"'");throw e.code="MODULE_NOT_FOUND",e}return o[t]}n.keys=function(){return Object.keys(o)},n.resolve=r,t.exports=n,n.id="Dkdq"},KAGg:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-file-document",clave:"ARCHIVO CLINICO",title:"Archivo clínico",color:"",items:[{icon:"mdi-file-document",title:"Citas Solicitadas",to:{name:"report-hc-solicitudes"},clave:"ID_HCSOLICPORSERV",color:""},{icon:"mdi-file-document",title:"Movimientos",to:{name:"hc.movimientos"},clave:"ID_HCSOLICPORSERV",color:""}]}},P86Z:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-alpha-r-circle",clave:"RC",title:"Refcon",items:[{icon:"mdi-cloud-arrow-up",title:"Referencias",to:{name:"refcon.referencias"},clave:"Referencias"},{icon:"mdi-cloud-arrow-down",title:"Contrareferencias",to:{name:"refcon.contrareferencias"},clave:"Contrareferencias"}]}},Pgpo:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-clipboard-edit-outline",clave:"INVGEN",title:"Inventario",items:[{icon:"mdi-warehouse",title:"Almacenes",to:{name:"invent.almacen"},clave:"INVGENALM"},{icon:"mdi-database-import",title:"Migración SIGA",to:{name:"invent.migracion"},clave:"INVGENALM"}]}},Q0Ew:function(t,e,i){"use strict";i.r(e),e.default={icon:"img-banco-de-sangre",clave:"bs",title:"Banco Sangre",items:[{icon:"img-consentimiento",title:"Selección de Donante",to:{name:"bs.seleccion"},clave:"bs.seleccion"},{icon:"img-gota-de-sangre",title:"Banco Sangre",to:{name:"bs.ordenes"},clave:"BS"}]}},SNHu:function(t,e,i){(t.exports=i("I1BE")(!1)).push([t.i,".sin-notificaciones[data-v-0e25be44]{background-image:linear-gradient(90deg,#00b09b,#96c93d)!important}.ordenes-pendientes[data-v-0e25be44]{background-image:radial-gradient(circle,#fbad3f 0,#fc4646 100%)!important;color:#fff!important;font-weight:700}",""])},W9hi:function(t,e,i){"use strict";i("2wj7")},XW1u:function(t,e,i){var o=i("tUOa");"string"==typeof o&&(o=[[t.i,o,""]]);var n={hmr:!0,transform:void 0,insertInto:void 0};i("aET+")(o,n);o.locals&&(t.exports=o.locals)},Y2Qu:function(t,e,i){"use strict";i("1+tC")},YF1P:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-calendar-clock",clave:"KP",title:"Programación",items:[{icon:"mdi-clipboard-check",title:"Gestión de Turnos",to:{name:"prog.turnos"}},{icon:"mdi-calendar-plus-outline",title:"Calendarizar",to:{name:"prog.programacion"}},{icon:"mdi-calendar",title:"Periodos",to:{name:"prog.periodos"}}]}},cGtd:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-handshake",clave:"IN",title:"Interconsulta",items:[{icon:"mdi-folder-arrow-left-outline",title:"Solicitudes",to:{name:"interconsultas"},clave:"Empleado"}]}},"d+VR":function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-hospital-box",clave:"KH",title:"Hospitalización",items:[{icon:"img-solicitud-hosp",title:"Solicitudes Hosp.",to:{name:"hospitalizacion.orden"},clave:"KH.OH"},{icon:"mdi-file-document-outline",title:"Admisión",to:{name:"hospitalizacion.admision"},clave:"AdmisionHospitalizacion"},{icon:"mdi-doctor",title:"Enfermería",to:{name:"hospitalizacion.enfermeria"},clave:"EnfermeriaHospitalizacion"},{icon:"mdi-bed",title:"Camas",to:{name:"hospitalizacion.camas"},clave:"CamasHospitalizacion"}]}},d4xD:function(t,e,i){"use strict";i.r(e),e.default={icon:"img-config",clave:"KG",title:"General",items:[{icon:"mdi-loupe",title:"Diagnosticos",to:{name:"general.diagnosticos"},clave:"Diagnosticos"},{icon:"mdi-table",title:"Bienes e Insumos",to:{name:"general.bienes-insumos"},clave:"CatalogoBienes"},{icon:"mdi-table",title:"Catalogo de Servicios",to:{name:"general.catalogo-servicios"},clave:"Servicios"},{icon:"mdi-table",title:"Parametros",to:{name:"general.parametros"},clave:"Parametros"},{icon:"mdi-shopping",title:"Ups Hospital",to:{name:"common.ups"},clave:"Especialidades"},{icon:"mdi-store-cog-outline",title:"Servicios Hospital",to:{name:"common.servicio"},clave:"Especialidades"},{icon:"mdi-package-up",title:"Punto Carga",to:{name:"common.puntoCarga"},clave:"Especialidades"},{icon:"mdi-package",title:"Producto / Plan",to:{name:"common.productoPlan"},clave:"Especialidades"},{icon:"mdi-clipboard-account",title:"Fuente Financiamiento",to:{name:"common.fuenteFinanciamiento"},clave:"Especialidades"},{icon:"mdi-store-cog-outline",title:"Consultorios",to:{name:"general.consultorios"},clave:"Especialidades"},{icon:"mdi-monitor",title:"Sistema",to:{name:"general.sistema"},clave:"Sistema"},{icon:"img-comando",title:"Tareas Programadas",to:{name:"general.tareas-programadas"},clave:"Sistema"},{icon:"mdi-table",title:"Catalogo de Profesiones",to:{name:"general.catalogo-profesiones"},clave:"CatalogoProfesiones"},{icon:"mdi-table",title:"Catalogo de Especialidades",to:{name:"general.catalogo-especialidades"},clave:"CatalogoEspecialidades"},{icon:"mdi-table",title:"Tipos de Empleados",to:{name:"general.tipos-empleados"},clave:"TiposEmpleado"},{icon:"mdi-monitor",title:"Transacciones DB",to:{name:"general.transacciones"},clave:"Sistema"}]}},eDit:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-floor-plan",clave:"ALM",title:"Almacén",items:[{icon:"mdi-warehouse",title:"Almacenes",to:{name:"alm.almacen"},clave:"ALMALM"},{icon:"mdi-clipboard-edit-outline",title:"Inventario",to:{name:"alm.inventario"},clave:"ALMINV"},{icon:"mdi-home-import-outline",title:"Ingresos",to:{name:"alm.ingresos"},clave:"ALMING"},{icon:"mdi-file-document-outline",title:"Solicitudes",to:{name:"alm.solicitudes"},clave:"ALMSOL"},{icon:"mdi-swap-horizontal",title:"Movimientos",to:{name:"alm.movimientos"},clave:"ALMMOV"},{icon:"mdi-merge",title:"Saldos",to:{name:"alm.saldos"},clave:"ALMSAL"}]}},exLD:function(t,e,i){var o={"./01consultaExterna.js":"yG+c","./02emergencia.js":"6kN1","./031Refcon.js":"P86Z","./03hospitalizacion.js":"d+VR","./04centroQuirurgico.js":"xOMF","./05laboratorio.js":"t5Ft","./06farmacia.js":"1POu","./07bancoSangre.js":"Q0Ew","./07caja.js":"BGK+","./07enfermeria.js":"9P8c","./08rehabilitacion.js":"CjEL","./09programacion.js":"YF1P","./10archivoClinico.js":"3aY+","./10interconsulta.js":"cGtd","./11sis.js":"pAMy","./12general.js":"d4xD","./common.js":"oiHO","./inventario.js":"Pgpo","./oxigeno.js":"0Kkr","./soporte.js":"2Gm9","./supervisor.js":"4Cfa","./z_almacen.js":"eDit","./z_configuracion.js":"24gD"};function n(t){var e=r(t);return i(e)}function r(t){if(!i.o(o,t)){var e=new Error("Cannot find module '"+t+"'");throw e.code="MODULE_NOT_FOUND",e}return o[t]}n.keys=function(){return Object.keys(o)},n.resolve=r,t.exports=n,n.id="exLD"},l7YP:function(t,e,i){"use strict";i.r(e);var o={props:{showDialog:{type:Boolean,default:!1,required:!0},return:{type:Boolean,default:!1,required:!0}},data:function(){return{valid:!1,password:"",btnLoading:!1,lockState:!0,btnDisable:!1,passwordConfirm:"",errors:[],passRules:[function(t){return!!t||"No se puede dejar este campo vacio"},function(t){return t.length>=6||"Debe de contener más de 6 caracteres"}]}},computed:{dialogState:{get:function(){return this.showDialog},set:function(t){this.password="",this.passwordConfirm="",this.$emit("update:showDialog",t)}}},watch:{password:function(t){t.length>6&&(this.errors=[])}},methods:{checkPass:function(t){return t!=this.password?(this.btnDisable=!0,"La confirmacion no coincide"):(this.btnDisable=!1,!0)},save:function(){var t=this,e=document.querySelector('meta[name="csrf-token"]').getAttribute("content");window.axios.defaults.headers.common["X-CSRF-TOKEN"]=e,this.btnLoading=!0,axios.post("/acount/update",{pass:this.password,passConfirm:this.passwordConfirm}).then((function(e){var i=e.data;200===i.status?(Toast.fire({icon:"success",title:i.message}),location.reload(!0),t.dialogState=!1):Toast.fire({icon:"error",title:i.message})})).catch((function(e){422==e.response.status?(Toast.fire({icon:"error",title:"Los datos ingresados no son validos"}),t.errors=e.response.data.errors):Toast.fire({icon:"error",title:e.response.data.message})})).finally((function(){t.btnLoading=!1}))},close:function(){this.$emit("update:return",!1),this.dialogState=!1},changeIcon:function(){this.lockState=!this.lockState}}},n=i("KHd+"),r=Object(n.a)(o,(function(){var t=this,e=t._self._c;return e("div",{staticClass:"text-center"},[e("v-dialog",{attrs:{width:"500"},model:{value:t.dialogState,callback:function(e){t.dialogState=e},expression:"dialogState"}},[e("v-card",[e("v-card-title",[t._v(" Cambiar contraseña ")]),t._v(" "),e("v-card-text",[e("v-form",{model:{value:t.valid,callback:function(e){t.valid=e},expression:"valid"}},[e("v-container",[e("v-row",[e("v-col",{attrs:{cols:"12"}},[e("v-text-field",{attrs:{rules:t.passRules,"error-messages":t.errors.pass,"append-outer-icon":t.lockState?"mdi-eye-off":"mdi-eye",type:t.lockState?"password":"text",label:"Nueva contraseña",required:""},on:{"click:append-outer":t.changeIcon},model:{value:t.password,callback:function(e){t.password=e},expression:"password"}})],1),t._v(" "),e("v-col",{attrs:{cols:"12"}},[e("v-text-field",{attrs:{"error-messages":t.errors.passConfirm,"append-outer-icon":t.lockState?"mdi-eye-off":"mdi-eye",rules:[t.checkPass],type:t.lockState?"password":"text",label:"Repetir contraseña",required:""},on:{"click:append-outer":t.changeIcon},model:{value:t.passwordConfirm,callback:function(e){t.passwordConfirm=e},expression:"passwordConfirm"}})],1)],1)],1)],1)],1),t._v(" "),e("v-card-actions",{staticClass:"d-flex justify-space-between"},[e("v-btn",{staticClass:"m-2",attrs:{outlined:"",color:"red"},on:{click:t.close}},[t._v(" Cancelar ")]),t._v(" "),e("v-btn",{staticClass:"m-2",attrs:{color:"primary",disabled:t.btnDisable,loading:t.btnLoading},on:{click:t.save}},[t._v("\n          Guardar cambios\n        ")])],1)],1)],1)],1)}),[],!1,null,null,null).exports,a=i("exLD"),c=new Array;a.keys().forEach((function(t){c.push(a(t).default)}));var s=c,l={props:["drawer","miniVariant","clipped","noAction"],computed:{drawerLeft:{get:function(){return this.drawer},set:function(t){this.$emit("update:drawer",t)}},_grupos:function(){var t=this;return(s||[]).map((function(e){return e.items=e.items.filter((function(e){return t.barItem(e.clave)})),e}))}}},u=(i("W9hi"),Object(n.a)(l,(function(){var t=this,e=t._self._c;return e("v-navigation-drawer",{staticStyle:{height:"calc(100%) !important"},attrs:{"mini-variant":t.miniVariant,clipped:t.clipped,fixed:"",app:""},model:{value:t.drawerLeft,callback:function(e){t.drawerLeft=e},expression:"drawerLeft"}},[e("v-list",t._l(t._grupos,(function(i,o){return i.items.length>0&&t.barGroup(i.clave)?e("v-list-group",{key:o,attrs:{value:!1,"no-action":t.noAction},scopedSlots:t._u([{key:"prependIcon",fn:function(){return[e("VueIcon",{attrs:{icon:i.icon}})]},proxy:!0},{key:"activator",fn:function(){return[e("v-list-item-content",[e("v-list-item-title",[e("div",{staticClass:"text-wrap"},[t._v("\n                            "+t._s(i.title)+"\n                        ")])])],1)]},proxy:!0}],null,!0)},[t._v(" "),t._v(" "),t._l(i.items,(function(i,o){return t.barItem(i.clave)?e("v-list-item",{key:o,staticClass:"ml-3",attrs:{to:i.to,router:"",exact:""}},[e("v-list-item-action",[e("VueIcon",{attrs:{icon:i.icon}})],1),t._v(" "),e("v-list-item-content",[e("v-list-item-title",[e("div",{staticClass:"text-wrap",staticStyle:{width:"6rem"}},[t._v("\n                            "+t._s(i.title)+"\n                        ")])])],1)],1):t._e()}))],2):t._e()})),1)],1)}),[],!1,null,"4391311c",null).exports),m=i("L2JU");function d(t){return(d="function"==typeof Symbol&&"symbol"==typeof Symbol.iterator?function(t){return typeof t}:function(t){return t&&"function"==typeof Symbol&&t.constructor===Symbol&&t!==Symbol.prototype?"symbol":typeof t})(t)}function f(t,e){var i=Object.keys(t);if(Object.getOwnPropertySymbols){var o=Object.getOwnPropertySymbols(t);e&&(o=o.filter((function(e){return Object.getOwnPropertyDescriptor(t,e).enumerable}))),i.push.apply(i,o)}return i}function v(t){for(var e=1;e<arguments.length;e++){var i=null!=arguments[e]?arguments[e]:{};e%2?f(Object(i),!0).forEach((function(e){p(t,e,i[e])})):Object.getOwnPropertyDescriptors?Object.defineProperties(t,Object.getOwnPropertyDescriptors(i)):f(Object(i)).forEach((function(e){Object.defineProperty(t,e,Object.getOwnPropertyDescriptor(i,e))}))}return t}function p(t,e,i){return(e=function(t){var e=function(t,e){if("object"!==d(t)||null===t)return t;var i=t[Symbol.toPrimitive];if(void 0!==i){var o=i.call(t,e||"default");if("object"!==d(o))return o;throw new TypeError("@@toPrimitive must return a primitive value.")}return("string"===e?String:Number)(t)}(t,"string");return"symbol"===d(e)?e:String(e)}(e))in t?Object.defineProperty(t,e,{value:i,enumerable:!0,configurable:!0,writable:!0}):t[e]=i,t}var h={data:function(){return{options:[80,90,100,110,120]}},computed:v(v({},Object(m.e)({_zoom:function(t){return t.config.zoom}})),{},{zoom:{get:function(){return this._zoom},set:function(t){this.$store.commit("SET_ZOOM",t)}}}),methods:{onClick:function(t){"-"===t?this.zoom-10>=80&&(this.zoom-=10):"+"===t?this.zoom+10<=120&&(this.zoom+=10):this.zoom=t}}},g=Object(n.a)(h,(function(){var t=this,e=t._self._c;return e("v-card",{attrs:{flat:"",tile:""}},[e("v-card-text",[t._v("\n        ZOOM: "+t._s(t.zoom)+"%\n        "),e("v-card",{staticClass:"text-center",attrs:{tile:"",flat:"",cols:"12"}},[e("v-icon",{attrs:{color:"info"},on:{click:function(e){return t.onClick("-")}}},[t._v("mdi-minus")]),t._v(" "),t._l(t.options,(function(i){return e("v-icon",{key:i,attrs:{color:i==t.zoom?"blue":"grey lighten-2"},on:{click:function(e){return t.onClick(i)}}},[t._v("mdi-circle")])})),t._v(" "),e("v-icon",{attrs:{color:"info"},on:{click:function(e){return t.onClick("+")}}},[t._v("mdi-plus")])],2)],1)],1)}),[],!1,null,null,null).exports;function b(t){return(b="function"==typeof Symbol&&"symbol"==typeof Symbol.iterator?function(t){return typeof t}:function(t){return t&&"function"==typeof Symbol&&t.constructor===Symbol&&t!==Symbol.prototype?"symbol":typeof t})(t)}function y(){y=function(){return e};var t,e={},i=Object.prototype,o=i.hasOwnProperty,n=Object.defineProperty||function(t,e,i){t[e]=i.value},r="function"==typeof Symbol?Symbol:{},a=r.iterator||"@@iterator",c=r.asyncIterator||"@@asyncIterator",s=r.toStringTag||"@@toStringTag";function l(t,e,i){return Object.defineProperty(t,e,{value:i,enumerable:!0,configurable:!0,writable:!0}),t[e]}try{l({},"")}catch(t){l=function(t,e,i){return t[e]=i}}function u(t,e,i,o){var r=e&&e.prototype instanceof h?e:h,a=Object.create(r.prototype),c=new D(o||[]);return n(a,"_invoke",{value:j(t,i,c)}),a}function m(t,e,i){try{return{type:"normal",arg:t.call(e,i)}}catch(t){return{type:"throw",arg:t}}}e.wrap=u;var d="suspendedStart",f="executing",v="completed",p={};function h(){}function g(){}function _(){}var w={};l(w,a,(function(){return this}));var O=Object.getPrototypeOf,S=O&&O(O(A([])));S&&S!==i&&o.call(S,a)&&(w=S);var C=_.prototype=h.prototype=Object.create(w);function E(t){["next","throw","return"].forEach((function(e){l(t,e,(function(t){return this._invoke(e,t)}))}))}function P(t,e){function i(n,r,a,c){var s=m(t[n],t,r);if("throw"!==s.type){var l=s.arg,u=l.value;return u&&"object"==b(u)&&o.call(u,"__await")?e.resolve(u.__await).then((function(t){i("next",t,a,c)}),(function(t){i("throw",t,a,c)})):e.resolve(u).then((function(t){l.value=t,a(l)}),(function(t){return i("throw",t,a,c)}))}c(s.arg)}var r;n(this,"_invoke",{value:function(t,o){function n(){return new e((function(e,n){i(t,o,e,n)}))}return r=r?r.then(n,n):n()}})}function j(e,i,o){var n=d;return function(r,a){if(n===f)throw new Error("Generator is already running");if(n===v){if("throw"===r)throw a;return{value:t,done:!0}}for(o.method=r,o.arg=a;;){var c=o.delegate;if(c){var s=k(c,o);if(s){if(s===p)continue;return s}}if("next"===o.method)o.sent=o._sent=o.arg;else if("throw"===o.method){if(n===d)throw n=v,o.arg;o.dispatchException(o.arg)}else"return"===o.method&&o.abrupt("return",o.arg);n=f;var l=m(e,i,o);if("normal"===l.type){if(n=o.done?v:"suspendedYield",l.arg===p)continue;return{value:l.arg,done:o.done}}"throw"===l.type&&(n=v,o.method="throw",o.arg=l.arg)}}}function k(e,i){var o=i.method,n=e.iterator[o];if(n===t)return i.delegate=null,"throw"===o&&e.iterator.return&&(i.method="return",i.arg=t,k(e,i),"throw"===i.method)||"return"!==o&&(i.method="throw",i.arg=new TypeError("The iterator does not provide a '"+o+"' method")),p;var r=m(n,e.iterator,i.arg);if("throw"===r.type)return i.method="throw",i.arg=r.arg,i.delegate=null,p;var a=r.arg;return a?a.done?(i[e.resultName]=a.value,i.next=e.nextLoc,"return"!==i.method&&(i.method="next",i.arg=t),i.delegate=null,p):a:(i.method="throw",i.arg=new TypeError("iterator result is not an object"),i.delegate=null,p)}function I(t){var e={tryLoc:t[0]};1 in t&&(e.catchLoc=t[1]),2 in t&&(e.finallyLoc=t[2],e.afterLoc=t[3]),this.tryEntries.push(e)}function x(t){var e=t.completion||{};e.type="normal",delete e.arg,t.completion=e}function D(t){this.tryEntries=[{tryLoc:"root"}],t.forEach(I,this),this.reset(!0)}function A(e){if(e||""===e){var i=e[a];if(i)return i.call(e);if("function"==typeof e.next)return e;if(!isNaN(e.length)){var n=-1,r=function i(){for(;++n<e.length;)if(o.call(e,n))return i.value=e[n],i.done=!1,i;return i.value=t,i.done=!0,i};return r.next=r}}throw new TypeError(b(e)+" is not iterable")}return g.prototype=_,n(C,"constructor",{value:_,configurable:!0}),n(_,"constructor",{value:g,configurable:!0}),g.displayName=l(_,s,"GeneratorFunction"),e.isGeneratorFunction=function(t){var e="function"==typeof t&&t.constructor;return!!e&&(e===g||"GeneratorFunction"===(e.displayName||e.name))},e.mark=function(t){return Object.setPrototypeOf?Object.setPrototypeOf(t,_):(t.__proto__=_,l(t,s,"GeneratorFunction")),t.prototype=Object.create(C),t},e.awrap=function(t){return{__await:t}},E(P.prototype),l(P.prototype,c,(function(){return this})),e.AsyncIterator=P,e.async=function(t,i,o,n,r){void 0===r&&(r=Promise);var a=new P(u(t,i,o,n),r);return e.isGeneratorFunction(i)?a:a.next().then((function(t){return t.done?t.value:a.next()}))},E(C),l(C,s,"Generator"),l(C,a,(function(){return this})),l(C,"toString",(function(){return"[object Generator]"})),e.keys=function(t){var e=Object(t),i=[];for(var o in e)i.push(o);return i.reverse(),function t(){for(;i.length;){var o=i.pop();if(o in e)return t.value=o,t.done=!1,t}return t.done=!0,t}},e.values=A,D.prototype={constructor:D,reset:function(e){if(this.prev=0,this.next=0,this.sent=this._sent=t,this.done=!1,this.delegate=null,this.method="next",this.arg=t,this.tryEntries.forEach(x),!e)for(var i in this)"t"===i.charAt(0)&&o.call(this,i)&&!isNaN(+i.slice(1))&&(this[i]=t)},stop:function(){this.done=!0;var t=this.tryEntries[0].completion;if("throw"===t.type)throw t.arg;return this.rval},dispatchException:function(e){if(this.done)throw e;var i=this;function n(o,n){return c.type="throw",c.arg=e,i.next=o,n&&(i.method="next",i.arg=t),!!n}for(var r=this.tryEntries.length-1;r>=0;--r){var a=this.tryEntries[r],c=a.completion;if("root"===a.tryLoc)return n("end");if(a.tryLoc<=this.prev){var s=o.call(a,"catchLoc"),l=o.call(a,"finallyLoc");if(s&&l){if(this.prev<a.catchLoc)return n(a.catchLoc,!0);if(this.prev<a.finallyLoc)return n(a.finallyLoc)}else if(s){if(this.prev<a.catchLoc)return n(a.catchLoc,!0)}else{if(!l)throw new Error("try statement without catch or finally");if(this.prev<a.finallyLoc)return n(a.finallyLoc)}}}},abrupt:function(t,e){for(var i=this.tryEntries.length-1;i>=0;--i){var n=this.tryEntries[i];if(n.tryLoc<=this.prev&&o.call(n,"finallyLoc")&&this.prev<n.finallyLoc){var r=n;break}}r&&("break"===t||"continue"===t)&&r.tryLoc<=e&&e<=r.finallyLoc&&(r=null);var a=r?r.completion:{};return a.type=t,a.arg=e,r?(this.method="next",this.next=r.finallyLoc,p):this.complete(a)},complete:function(t,e){if("throw"===t.type)throw t.arg;return"break"===t.type||"continue"===t.type?this.next=t.arg:"return"===t.type?(this.rval=this.arg=t.arg,this.method="return",this.next="end"):"normal"===t.type&&e&&(this.next=e),p},finish:function(t){for(var e=this.tryEntries.length-1;e>=0;--e){var i=this.tryEntries[e];if(i.finallyLoc===t)return this.complete(i.completion,i.afterLoc),x(i),p}},catch:function(t){for(var e=this.tryEntries.length-1;e>=0;--e){var i=this.tryEntries[e];if(i.tryLoc===t){var o=i.completion;if("throw"===o.type){var n=o.arg;x(i)}return n}}throw new Error("illegal catch attempt")},delegateYield:function(e,i,o){return this.delegate={iterator:A(e),resultName:i,nextLoc:o},"next"===this.method&&(this.arg=t),p}},e}function _(t,e,i,o,n,r,a){try{var c=t[r](a),s=c.value}catch(t){return void i(t)}c.done?e(s):Promise.resolve(s).then(o,n)}var w={data:function(){return{saving:!1}},methods:{onClear:function(){var t,e=this;return(t=y().mark((function t(){return y().wrap((function(t){for(;;)switch(t.prev=t.next){case 0:return t.prev=0,e.saving=!0,t.next=4,axios.get("/cache/clear");case 4:t.sent,e.$toast("info","Cache limpiado!"),t.next=12;break;case 8:t.prev=8,t.t0=t.catch(0),console.error(t.t0.message),e.$toast("error","Error al limpiar cache");case 12:return t.prev=12,e.saving=!1,e.$router.replace({query:null}),window.location.href=window.location.href,t.finish(12);case 17:case"end":return t.stop()}}),t,null,[[0,8,12,17]])})),function(){var e=this,i=arguments;return new Promise((function(o,n){var r=t.apply(e,i);function a(t){_(r,o,n,a,c,"next",t)}function c(t){_(r,o,n,a,c,"throw",t)}a(void 0)}))})()}}},O=Object(n.a)(w,(function(){var t=this,e=t._self._c;return e("v-list-item",{attrs:{disabled:t.saving},on:{click:function(e){return e.preventDefault(),t.onClear()}}},[e("v-list-item-title",[e("v-icon",[t._v("mdi-broom")]),t._v("\n            Limpiar cache\n        ")],1)],1)}),[],!1,null,null,null).exports;function S(t){return(S="function"==typeof Symbol&&"symbol"==typeof Symbol.iterator?function(t){return typeof t}:function(t){return t&&"function"==typeof Symbol&&t.constructor===Symbol&&t!==Symbol.prototype?"symbol":typeof t})(t)}function C(t,e){var i=Object.keys(t);if(Object.getOwnPropertySymbols){var o=Object.getOwnPropertySymbols(t);e&&(o=o.filter((function(e){return Object.getOwnPropertyDescriptor(t,e).enumerable}))),i.push.apply(i,o)}return i}function E(t){for(var e=1;e<arguments.length;e++){var i=null!=arguments[e]?arguments[e]:{};e%2?C(Object(i),!0).forEach((function(e){P(t,e,i[e])})):Object.getOwnPropertyDescriptors?Object.defineProperties(t,Object.getOwnPropertyDescriptors(i)):C(Object(i)).forEach((function(e){Object.defineProperty(t,e,Object.getOwnPropertyDescriptor(i,e))}))}return t}function P(t,e,i){return(e=function(t){var e=function(t,e){if("object"!==S(t)||null===t)return t;var i=t[Symbol.toPrimitive];if(void 0!==i){var o=i.call(t,e||"default");if("object"!==S(o))return o;throw new TypeError("@@toPrimitive must return a primitive value.")}return("string"===e?String:Number)(t)}(t,"string");return"symbol"===S(e)?e:String(e)}(e))in t?Object.defineProperty(t,e,{value:i,enumerable:!0,configurable:!0,writable:!0}):t[e]=i,t}var j={data:function(){return{}},mounted:function(){this.$vuetify.theme.dark=1==this.darkTheme},computed:E(E({},Object(m.e)({_darkTheme:function(t){return t.config.darkTheme}})),{},{darkTheme:{get:function(){return this._darkTheme},set:function(t){this.$vuetify.theme.dark=1==t,this.$store.commit("SET_DARK_THEME",t)}}})};function k(t){return(k="function"==typeof Symbol&&"symbol"==typeof Symbol.iterator?function(t){return typeof t}:function(t){return t&&"function"==typeof Symbol&&t.constructor===Symbol&&t!==Symbol.prototype?"symbol":typeof t})(t)}function I(t,e){var i=Object.keys(t);if(Object.getOwnPropertySymbols){var o=Object.getOwnPropertySymbols(t);e&&(o=o.filter((function(e){return Object.getOwnPropertyDescriptor(t,e).enumerable}))),i.push.apply(i,o)}return i}function x(t){for(var e=1;e<arguments.length;e++){var i=null!=arguments[e]?arguments[e]:{};e%2?I(Object(i),!0).forEach((function(e){D(t,e,i[e])})):Object.getOwnPropertyDescriptors?Object.defineProperties(t,Object.getOwnPropertyDescriptors(i)):I(Object(i)).forEach((function(e){Object.defineProperty(t,e,Object.getOwnPropertyDescriptor(i,e))}))}return t}function D(t,e,i){return(e=function(t){var e=function(t,e){if("object"!==k(t)||null===t)return t;var i=t[Symbol.toPrimitive];if(void 0!==i){var o=i.call(t,e||"default");if("object"!==k(o))return o;throw new TypeError("@@toPrimitive must return a primitive value.")}return("string"===e?String:Number)(t)}(t,"string");return"symbol"===k(e)?e:String(e)}(e))in t?Object.defineProperty(t,e,{value:i,enumerable:!0,configurable:!0,writable:!0}):t[e]=i,t}var A={props:["rightDrawer","right"],components:{ZoomPicker:g,ClearCache:O,ModoTema:Object(n.a)(j,(function(){var t=this,e=t._self._c;return e("v-card",{attrs:{flat:"",tile:""}},[e("v-card-text",[e("v-switch",{attrs:{dense:"","hide-details":"auto",inset:"",label:"Tema oscuro","true-value":"1","false-value":"0"},model:{value:t.darkTheme,callback:function(e){t.darkTheme=e},expression:"darkTheme"}})],1)],1)}),[],!1,null,null,null).exports},data:function(){return{items:[{value:80,text:"80%"},{value:90,text:"90%"},{value:100,text:"100%"},{value:110,text:"110%"},{value:120,text:"120%"}]}},watch:{zoom:function(t){localStorage.setItem("zoom",t)}},computed:x(x({},Object(m.e)({zoom:function(t){return t.config.zoom}})),{},{_zoom:{get:function(){return this.zoom},set:function(t){this.$store.commit("SET_ZOOM",t)}},_rightDrawer:{get:function(){return this.rightDrawer},set:function(t){this.$emit("update:rightDrawer",t)}},_right:{get:function(){return this.right},set:function(t){this.$emit("update:right",t)}}})},L=Object(n.a)(A,(function(){var t=this,e=t._self._c;return e("v-navigation-drawer",{attrs:{right:t._right,temporary:"",fixed:""},model:{value:t._rightDrawer,callback:function(e){t._rightDrawer=e},expression:"_rightDrawer"}},[e("v-list",[e("v-list-item",[e("v-list-item-title",[t._v("CONFIGURACION")])],1),t._v(" "),e("v-divider",{staticClass:"ma-0"}),t._v(" "),e("ZoomPicker"),t._v(" "),e("v-divider",{staticClass:"ma-0"}),t._v(" "),e("ClearCache"),t._v(" "),e("v-divider",{staticClass:"ma-0"}),t._v(" "),e("ModoTema"),t._v(" "),e("v-divider",{staticClass:"ma-0"})],1)],1)}),[],!1,null,null,null).exports,T={computed:{notifications:{get:function(){return this.$store.getters.GET_NOTIFICATIONS}},numberNotifications:{get:function(){return this.$store.getters.GET_NOTIFICATIONS.length}},tieneNotificaciones:{get:function(){return 0!==this.$store.getters.GET_NOTIFICATIONS.length}}},created:function(){},methods:{clearNotifications:function(){this.$store.dispatch("CLEAR_NOTIFICATIONS")},dispachEvent:function(t){this.$store.dispatch("DISPATCH_EVENT",t)}}},R=(i("Y2Qu"),Object(n.a)(T,(function(){var t=this,e=t._self._c;return e("v-menu",{attrs:{bottom:"",left:"","open-on-hover":""},scopedSlots:t._u([{key:"activator",fn:function(i){var o=i.on,n=i.attrs;return[e("v-badge",{staticClass:"mx-3",attrs:{color:0===t.numberNotifications?"primary":"error",content:t.numberNotifications,value:t.numberNotifications,left:""}},[e("v-icon",t._g(t._b({attrs:{color:0===t.numberNotifications?"primary":"error"}},"v-icon",n,!1),o),[t._v("\n        mdi-bell-outline\n      ")])],1)]}}])},[t._v(" "),e("v-list",{staticClass:"overflow-y-auto my-0 py-0",attrs:{"max-height":"400"}},[t.tieneNotificaciones?t._e():e("v-list-item",{staticClass:"sin-notificaciones"},[e("v-list-item-title",[t._v("No tiene notificaciónes")])],1),t._v(" "),t._l(t.notifications,(function(i,o){return e("v-list-item",{key:o,class:i.class,on:{click:function(e){return t.dispachEvent(i)}}},[e("v-list-item-subtitle",[t._v(t._s(i.message))])],1)})),t._v(" "),t.tieneNotificaciones?e("v-divider",{staticClass:"my-0 py-0"}):t._e(),t._v(" "),t.tieneNotificaciones?e("v-list-item",{on:{click:function(e){return t.clearNotifications()}}},[e("v-list-item-subtitle",[t._v("Limpiar Notificaciones")])],1):t._e()],2)],1)}),[],!1,null,"0e25be44",null).exports),N=i("Dkdq"),F=new Array;N.keys().forEach((function(t){F.push(N(t).default)}));var z=F;function G(t){return(G="function"==typeof Symbol&&"symbol"==typeof Symbol.iterator?function(t){return typeof t}:function(t){return t&&"function"==typeof Symbol&&t.constructor===Symbol&&t!==Symbol.prototype?"symbol":typeof t})(t)}function M(t,e){var i=Object.keys(t);if(Object.getOwnPropertySymbols){var o=Object.getOwnPropertySymbols(t);e&&(o=o.filter((function(e){return Object.getOwnPropertyDescriptor(t,e).enumerable}))),i.push.apply(i,o)}return i}function H(t,e,i){return(e=function(t){var e=function(t,e){if("object"!==G(t)||null===t)return t;var i=t[Symbol.toPrimitive];if(void 0!==i){var o=i.call(t,e||"default");if("object"!==G(o))return o;throw new TypeError("@@toPrimitive must return a primitive value.")}return("string"===e?String:Number)(t)}(t,"string");return"symbol"===G(e)?e:String(e)}(e))in t?Object.defineProperty(t,e,{value:i,enumerable:!0,configurable:!0,writable:!0}):t[e]=i,t}var $={components:{passwordForm:r,navegationDrawerLeft:u,notifications:R,NavegationDrawerRight:L},props:["user"],data:function(){return{darkTheme:!1,clipped:!1,returnPassForm:!1,showReports:!1,showPassForm:!1,VueEnv:"development",LaravelEnv:"local",drawer:!1,fixed:!1,noAction:!1,miniVariant:!1,right:!0,rightDrawer:!1,title:"JOEL TORRES FARRO",idUser:null,ReportGroups:[]}},mounted:function(){var t=this.$store.getters.GET_USER;this.title="".concat(t.Nombres," ").concat(t.ApellidoPaterno," ").concat(t.ApellidoMaterno);var e=this.$store.getters.GET_USER_ID+"|"+this.$store.getters.GET_USER_FULLNAME;window.axios.defaults.headers.common["X-User-Agent"]=e,this.idUser=t.IdEmpleado,this.title=this.title.toUpperCase(),this.VueEnv=this.$store.getters.GET_ENV_VUE,this.LaravelEnv=this.$store.getters.GET_ENV_LARAVEL,this.ReportGroups=z,this.$store.commit("SET_ZOOM",this.zoom),this.startSocket()},computed:function(t){for(var e=1;e<arguments.length;e++){var i=null!=arguments[e]?arguments[e]:{};e%2?M(Object(i),!0).forEach((function(e){H(t,e,i[e])})):Object.getOwnPropertyDescriptors?Object.defineProperties(t,Object.getOwnPropertyDescriptors(i)):M(Object(i)).forEach((function(e){Object.defineProperty(t,e,Object.getOwnPropertyDescriptor(i,e))}))}return t}({themeMessage:function(){return!0===this.darkTheme?"MODO DIA":"MODO NOCHE"}},Object(m.e)({zoom:function(t){return t.config.zoom}})),beforeDestroy:function(){this.finishSocket()},methods:{startSocket:function(){var t=this;Echo.private("auth").listen(".watch-printers",(function(e){var i=e.payload;t.$store.commit("printer/SET_CONNECTIONS",i)}))},finishSocket:function(){Echo.leave("auth")},changeTheme:function(){this.$vuetify.theme.dark=!this.darkTheme,this.darkTheme=!this.darkTheme},update:function(){var t=this;axios.get("/cache/clear").then((function(t){})).finally((function(){t.$router.replace({query:null}),window.location.reload(!0)}))},logout:function(){var t=document.querySelector('meta[name="csrf-token"]').getAttribute("content");window.axios.defaults.headers.common["X-CSRF-TOKEN"]=t,axios.post("/logout").then((function(t){window.location.reload(!0)})).catch((function(t){console.log(t.config)}))}}},V=(i("y0JV"),Object(n.a)($,(function(){var t=this,e=t._self._c;return e("v-app",{attrs:{dark:""}},[e("navegation-drawer-left",{attrs:{drawer:t.drawer,clipped:t.clipped,miniVariant:t.miniVariant,noAction:t.noAction},on:{"update:drawer":function(e){t.drawer=e},"update:clipped":function(e){t.clipped=e},"update:miniVariant":function(e){t.miniVariant=e},"update:mini-variant":function(e){t.miniVariant=e},"update:noAction":function(e){t.noAction=e},"update:no-action":function(e){t.noAction=e}}}),t._v(" "),e("v-app-bar",{attrs:{"clipped-left":t.clipped,fixed:"",app:""}},[e("v-app-bar-nav-icon",{on:{click:function(e){e.stopPropagation(),t.drawer=!t.drawer}}}),t._v(" "),e("v-btn",{attrs:{icon:""},on:{click:function(e){return t.$router.push({name:"home.logs"})}}},[e("v-icon",[t._v("mdi-home")])],1),t._v(" "),e("v-toolbar-title",[e("v-menu",{attrs:{bottom:"","offset-y":""},scopedSlots:t._u([{key:"activator",fn:function(i){var o=i.on,n=i.attrs;return[e("v-btn",t._g(t._b({staticClass:"ma-2",attrs:{text:""}},"v-btn",n,!1),o),[e("v-icon",{attrs:{left:"",dark:""}},[t._v("mdi-account-circle-outline\n                        ")]),t._v("\n                        "+t._s(t.title)+"\n                        "),e("v-icon",{attrs:{right:"",dark:""}},[t._v(" mdi-arrow-down-drop-circle-outline ")])],1)]}}])},[t._v(" "),e("v-list",[e("v-list-item",{on:{click:function(e){t.showPassForm=!0}}},[e("v-list-item-action",[e("v-icon",{attrs:{light:""}},[t._v("mdi-shield-lock-outline")])],1),t._v(" "),e("v-list-item-title",[t._v("Cambiar clave web")])],1),t._v(" "),e("v-list-item",{on:{click:function(e){return t.$router.push({name:"home.logs"})}}},[e("v-list-item-action",[e("v-icon",{attrs:{light:""}},[t._v("mdi-fingerprint")])],1),t._v(" "),e("v-list-item-title",[t._v("Registro de actividades")])],1),t._v(" "),e("v-list-item",{on:{click:t.logout}},[e("v-list-item-action",[e("v-icon",{attrs:{light:""}},[t._v("mdi-power-standby")])],1),t._v(" "),e("v-list-item-title",[t._v("Cerrar sesión")])],1)],1)],1),t._v(" "),e("v-menu",{attrs:{bottom:"","offset-y":"",value:t.showReports},scopedSlots:t._u([{key:"activator",fn:function(i){var o=i.on,n=i.attrs;return[e("v-btn",t._g(t._b({staticClass:"ma-2",attrs:{text:""},on:{click:function(e){t.showReports=!0}}},"v-btn",n,!1),o),[e("v-icon",{attrs:{left:"",dark:""}},[t._v("mdi-file-document")]),t._v("\n                        REPORTES\n                        "),e("v-icon",{attrs:{right:"",dark:""}},[t._v(" mdi-arrow-down-drop-circle-outline ")])],1)]}}])},[t._v(" "),e("v-list",{staticClass:"py-0"},t._l(t.ReportGroups,(function(i,o){return t.$canReportGroup(i.clave)?e("v-menu",{key:o,attrs:{top:"","offset-x":"","open-on-hover":""},scopedSlots:t._u([{key:"activator",fn:function(o){var n=o.on,r=o.attrs;return[e("v-list-item",t._g(t._b({attrs:{link:""}},"v-list-item",r,!1),n),[e("v-list-item-title",[e("v-icon",{attrs:{light:"",color:i.color}},[t._v(t._s(i.icon))]),t._v("\n                                    "+t._s(i.title)+"\n                                ")],1)],1)]}}],null,!0)},[t._v(" "),e("v-list",{staticClass:"py-0",attrs:{dense:""}},t._l(i.items,(function(i,o){return t.canReportItem(i.clave)?e("v-list-item",{key:o,attrs:{to:i.to,link:"",router:"",exact:""},on:{click:function(e){t.showReports=!1}}},[e("v-list-item-action",[e("v-icon",[t._v(t._s(i.icon))])],1),t._v(" "),e("v-list-item-content",[e("v-list-item-title",[e("div",{staticClass:"text-wrap",staticStyle:{width:"6rem"}},[t._v("\n                                            "+t._s(i.title)+"\n                                        ")])])],1)],1):t._e()})),1)],1):t._e()})),1)],1)],1),t._v(" "),e("v-spacer"),t._v(" "),"development"===t.VueEnv?e("v-chip",{staticClass:"ma-2",attrs:{color:"#3FB27F",outlined:""}},[e("v-icon",[t._v(" mdi-vuejs")])],1):t._e(),t._v(" "),"local"===t.LaravelEnv?e("v-chip",{staticClass:"ma-2",attrs:{color:"#FF2D20",outlined:""}},[e("v-icon",[t._v(" mdi-laravel")])],1):t._e(),t._v(" "),e("ConsultaReniec",{ref:"ConsultaReniec",attrs:{"show-open-btn":!1,"hide-button-accept":""}}),t._v(" "),e("v-btn",{attrs:{icon:""}},[e("v-avatar",{attrs:{color:"#7e0047",size:"38",title:"Buscar Reniec"},on:{click:function(e){return t.$refs.ConsultaReniec.open()}}},[e("span",{staticClass:"white--text"},[e("b",[t._v("RE")])])])],1),t._v(" "),e("ConsultaFiliacionSis",{ref:"ConsultaFiliacion",attrs:{"show-open-btn":!1,"hide-button-accept":""}}),t._v(" "),e("v-btn",{attrs:{icon:""}},[e("v-avatar",{attrs:{color:"#00609A",size:"38",title:"Buscar Filiación"},on:{click:function(e){return t.$refs.ConsultaFiliacion.open()}}},[e("span",{staticClass:"white--text"},[e("b",[t._v("SIS")])])])],1),t._v(" "),e("ConsultaReferencia",{ref:"ConsultaReferencia"}),t._v(" "),e("v-btn",{attrs:{icon:""}},[e("v-avatar",{attrs:{color:"#339DBF",size:"38",title:"Buscar Referencia"},on:{click:function(e){return t.$refs.ConsultaReferencia.open()}}},[e("span",{staticClass:"white--text"},[e("b",[t._v("RC")])])])],1),t._v(" "),e("v-btn",{attrs:{fab:"",dark:"",outlined:"",title:"Actualizar",small:"",color:"primary"},on:{click:t.update}},[e("v-icon",[t._v("mdi-refresh")])],1),t._v(" "),e("v-btn",{attrs:{icon:""},on:{click:function(e){e.stopPropagation(),t.rightDrawer=!t.rightDrawer}}},[e("v-icon",[t._v("mdi-cog")])],1)],1),t._v(" "),e("v-main",[e("div",[e("transition",{attrs:{mode:"out-in"}},[e("router-view")],1)],1)]),t._v(" "),e("navegation-drawer-right",{attrs:{id:"custom-nav-right",right:t.right,rightDrawer:t.rightDrawer},on:{"update:right":function(e){t.right=e},"update:rightDrawer":function(e){t.rightDrawer=e},"update:right-drawer":function(e){t.rightDrawer=e}}}),t._v(" "),e("password-form",{attrs:{showDialog:t.showPassForm,return:t.returnPassForm},on:{"update:showDialog":function(e){t.showPassForm=e},"update:show-dialog":function(e){t.showPassForm=e},"update:return":function(e){t.returnPassForm=e}}}),t._v(" "),e("v-footer",{attrs:{fixed:"",app:"",inset:"",id:"footer-wrapper"}},[e("strong",[t._v(t._s((new Date).getFullYear())+" - Pakamuros Soft")]),t._v(" "),e("v-spacer"),t._v(" "),e("v-img",{attrs:{src:"/img/BuenasPracticasServir.png","max-width":"11rem","max-height":"2rem"}}),t._v(" "),e("v-img",{attrs:{src:"/img/PcmLogo.png","max-width":"11rem","max-height":"2rem"}})],1)],1)}),[],!1,null,"807f83b6",null));e.default=V.exports},oiHO:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-shield-lock",clave:"SG",title:"Seguridad",items:[{icon:"mdi-account-group",title:"Empleados",to:{name:"common.seguridad.empleados"},clave:"Empleado"},{icon:"mdi-tag-multiple",title:"Roles",to:{name:"common.seguridad.roles"},clave:"Roles"}]}},pAMy:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-alpha-s-circle",clave:"SI",title:"SIS",items:[{icon:"mdi-file-document-edit-outline",title:"Registro",to:{name:"sis.fua.registros"},clave:"Fuas"},{icon:"mdi-package",title:"Paquetes",to:{name:"sis.fua.paquetes"},clave:"SisPaquetes"},{icon:"mdi-file-check-outline",title:"Fuas Enviados",to:{name:"sis.fua.enviados"},clave:"SisEnviados"},{icon:"mdi-file-cancel-outline",title:"Fuas Observados",to:{name:"sis.fua.observados"},clave:"SisObservados"},{icon:"mdi-calendar",title:"Periodos",to:{name:"sis.periodos"},clave:"SisPeriodos"},{icon:"mdi-database",title:"Sincronizar Catalogo",to:{name:"sis.sync-catalogo"},clave:"SyncCatalogos"}]}},plz4:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-file-document",clave:"LABORATORIO",title:"Laboratorio",color:"",items:[{icon:"mdi-file-document",title:"Resultados por Servicios",to:{name:"laboratorio.reportes.resultados.servicio"},clave:"ID_LabTipoAnalisisResultados",color:""},{icon:"mdi-file-document",title:"Producion por Área",to:{name:"laboratorio.reportes.produccion.area"},clave:"ID_LabProduccion",color:""},{icon:"mdi-file-document",title:"Producion Diaria",to:{name:"laboratorio.reportes.produccion.diaria"},clave:"ID_LabProduccion",color:""},{icon:"mdi-file-document",title:"Producion por Servicio",to:{name:"laboratorio.reportes.produccion.servicio"},clave:"ID_LabProduccion",color:""},{icon:"mdi-file-document",title:"Examenes por Paciente",to:{name:"laboratorio.reportes.examen.paciente"},clave:"ID_LabProduccion",color:""},{icon:"mdi-file-document",title:"Consolidado por Paciente",to:{name:"laboratorio.reportes.consolidado.mensual.paciente"},clave:"ID_LabProduccion",color:""},{icon:"mdi-file-document",title:"Atenciones Diarias",to:{name:"lb.reportes.atencion.diaria"},clave:"ID_LabProduccion",color:""}]}},t5Ft:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-flask",clave:"LA",title:"Laboratorio",items:[{icon:"mdi-clipboard-edit-outline",title:"Ordenes",to:{name:"laboratorio.orden.index"},clave:"OrdenesPatologia"},{icon:"mdi-account-outline",title:"Personal",to:{name:"personal-index"},clave:"restringido"},{icon:"mdi-notebook-outline",title:"Plantillas",to:{name:"examen-plantillas"},clave:"LabPlantillas"},{icon:"mdi-test-tube",title:"Pruebas",to:{name:"items-plantilla"},clave:"LabPlantillas"}]}},tIt9:function(t,e,i){(t.exports=i("I1BE")(!1)).push([t.i,"",""])},tUOa:function(t,e,i){(t.exports=i("I1BE")(!1)).push([t.i,".v-enter-active[data-v-807f83b6],.v-leave-active[data-v-807f83b6]{transition:opacity .3s}.v-enter[data-v-807f83b6],.v-leave-to[data-v-807f83b6]{opacity:0}#footer-wrapper *[data-v-807f83b6]{display:none}#footer-wrapper:hover *[data-v-807f83b6]{display:block}",""])},tg1b:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-file-document",clave:"EMERGENCIA",title:"Emergencia",color:"",items:[{icon:"mdi-file-document",title:"Ingresos diarios",to:{name:"hospitalizacion.reporte.emergencia_hospitalizacion_diaria"},clave:"ID_IngresosEmergencia",color:""},{icon:"mdi-file-document-multiple",title:"Ocupación Camas",to:{name:"emer.reporte.ocupacion-camas"},clave:"ID_Emergencia",color:""},{icon:"mdi-file-document-multiple",title:"Diagnóstico Ingreso / Egreso",to:{name:"emer.reportes.diagnostico-emergencia"},clave:"ID_Emergencia",color:""}]}},wMHp:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-file-document",clave:"FARMACIA",title:"Farmacia",color:"",items:[{icon:"mdi-file-document",title:"ICI Diario",to:{name:"farmacia.reporte.ici_diario"},clave:"ID_FormatoICI",color:""},{icon:"mdi-file-document",title:"ICI/IDI Mensual",to:{name:"farmacia.reporte.ici_mensual"},clave:"ID_FormatoICI",color:""},{icon:"mdi-file-document",title:"Saldos por almacén",to:{name:"farmacia.reporte.saldo_almacen"},clave:"id_saldos",color:""},{icon:"mdi-file-document",title:"Consumo por pac/diag",to:{name:"farmacia.reporte.consumo_diagnostico"},clave:"ID_ConsumoporNCuenta",color:""},{icon:"mdi-file-document",title:"Consumo por cuenta",to:{name:"farmacia.reporte.consumo_cuenta"},clave:"ID_ConsumoporNCuenta",color:""},{icon:"mdi-file-document",title:"Consumo de farmacias",to:{name:"farmacia.reporte.consumo_total_mensualizado"},clave:"id_saldos",color:""},{icon:"mdi-file-document",title:"Notas Salida",to:{name:"farmacia.reporte.nota_salida"},clave:"id_saldos",color:""},{icon:"mdi-file-document",title:"Movimientos detallados",to:{name:"farmacia.reporte.movimiento.detallado"},clave:"ID_MovimientodeDocumentosdeEntradaySalida",color:""},{icon:"mdi-file-document",title:"Recetas diarias",to:{name:"farmacia.reporte.recetas.diarias"},clave:"ID_MovimientodeDocumentosdeEntradaySalida",color:""},{icon:"mdi-file-document",title:"Saldos por Almacen Detallado",to:{name:"farmacia.reporte.saldos.detallado"},clave:"id_saldos",color:""}]}},xOMF:function(t,e,i){"use strict";i.r(e),e.default={icon:"img-cirugia",clave:"CQ",title:"Centro Quirúrgico",items:[{icon:"img-sala-de-operaciones",title:"Solicitud SOP",to:{name:"CQ.solicitudSOP"},clave:"SalaOp"},{icon:"img-programacion",title:"Programación SOP",to:{name:"CQ.programacionSOP"},clave:"PCMX"}]}},y0JV:function(t,e,i){"use strict";i("XW1u")},"yG+c":function(t,e,i){"use strict";i.r(e),e.default={icon:"img-doctor-paciente",clave:"KX",title:"Consulta Externa",items:[{icon:"mdi-calendar",title:"Citas",to:{name:"externa.citas"},clave:"AdmisionCE"},{icon:"mdi-clipboard-account-outline",title:"Atenciones",to:{name:"externa.atenciones"},clave:"AtencionesCE"},{icon:"mdi-heart-pulse",title:"Triajes",to:{name:"ce.triajes"},clave:"AtencionesTriaje"}]}}}]);
=======
(window.webpackJsonp=window.webpackJsonp||[]).push([[0],{"/qTW":function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-file-document",clave:"HOSPITALIZACION",title:"Hospitalización",color:"",items:[{icon:"mdi-file-document",title:"Relación de camas",to:{name:"hospitalizacion.reporte.relacion_camas"},clave:"ID_HCamasH",color:""},{icon:"mdi-file-document",title:"Cuentas sin Cod. Prestación",to:{name:"hospitalizacion.reporte.cuentas_sin_codigo_prestacion"},clave:"ID_IngresosHospitalarios",color:""},{icon:"mdi-file-document",title:"Ingresos diarios detallado",to:{name:"hospitalizacion.reporte.emergencia_hospitalizacion_diaria"},clave:"ID_IngresosHospitalarios",color:""},{icon:"mdi-file-document",title:"Ingresos diarios",to:{name:"hospitalizacion.reporte.emergencia_hospitalizacion_diaria_jasper"},clave:"ID_IngresosHospitalarios",color:""},{icon:"mdi-file-document",title:"Diagnóstico Ingreso/Egreso",to:{name:"hospitalizacion.reporte.hospitalizacion_diagnostico"},clave:"ID_IngresosHospitalarios",color:""}]}},"0Kkr":function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-hospital-box-outline",clave:"OX",title:"Oxígeno",items:[{icon:"mdi-file-document-edit-outline",title:"Prescripción",to:{name:"prescripcion"},clave:"OXPRESC"},{icon:"mdi-swap-horizontal",title:"Movimiento contenedores",to:{name:"ox-movimiento-contenedor"},clave:"OXMC"},{icon:"mdi-clipboard-edit-outline",title:"Bienes contenedores",to:{name:"gestion-contenedor"},clave:"OXBC"},{icon:"mdi-transfer",title:"Trasiego",to:{name:"trasiego"},clave:"OXTR"},{icon:"mdi-water-minus",title:"Registro de consumo",to:{name:"registro-consumo"},clave:"OXCO"},{icon:"mdi-water-plus",title:"Registro de ingresos",to:{name:"registro-ingreso"},clave:"OXIN"},{icon:"mdi-shape-circle-plus",title:"Producción",to:{name:"produccion"},clave:"OXPR"},{icon:"mdi-file-document",title:"Reportes",to:{name:"reportes"},clave:"OXRE"}]}},"1+tC":function(t,e,i){var o=i("SNHu");"string"==typeof o&&(o=[[t.i,o,""]]);var n={hmr:!0,transform:void 0,insertInto:void 0};i("aET+")(o,n);o.locals&&(t.exports=o.locals)},"1POu":function(t,e,i){"use strict";i.r(e),e.default={icon:"img-farmacia",clave:"SG",title:"Farmacia",items:[{icon:"img-ventas",title:"Ventas",to:{name:"farmacia.ventas"},clave:"Ventas"},{icon:"mdi-clipboard-arrow-down-outline",title:"Nota Ingreso Farmacia",to:{name:"farmacia.nota.ingreso"},clave:"NIF"}]}},"24gD":function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-tools",clave:"SO",title:"Ajustes SGP",items:[{icon:"mdi-database-import",title:"Migración tarifario",to:{name:"migracion-tarifario"},clave:"FacturacionCatalogoServicios"}]}},"2Gm9":function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-shield-account-outline",clave:"SOP",title:"Soporte",items:[{icon:"mdi-calendar",title:"Reprog. citas",to:{name:"soporte.reprogramacion"},clave:"SORC"},{icon:"mdi-file-document",title:"Corregir SIS",to:{name:"mantenimiento-asegurado"},clave:"SOSIS"},{icon:"mdi-account-voice",title:"Solicitudes",to:{name:"soporte.solicitud"},clave:"SOSOL"},{icon:"mdi-printer-wireless",title:"Printers",to:{name:"soporte.impresoras"}},{icon:"mdi-progress-wrench",title:"Fix Atención SIS",to:{name:"soporte.sis_atencion_fix"}},{icon:"mdi-pill",title:"Discriminar Med/Ins",to:{name:"soporte.discriminar_med_ins"}}]}},"2wj7":function(t,e,i){var o=i("tIt9");"string"==typeof o&&(o=[[t.i,o,""]]);var n={hmr:!0,transform:void 0,insertInto:void 0};i("aET+")(o,n);o.locals&&(t.exports=o.locals)},"3aY+":function(t,e,i){"use strict";i.r(e),e.default={icon:"img-archivador",clave:"KA",title:"Archivo Clínico",items:[{icon:"img-folder-paciente",title:"Pacientes",to:{name:"archivo.pacientes"},clave:"PacienteCE"},{icon:"mdi-text-box-check-outline",title:"Asignación de HC",to:{name:"archivo.archivero"},clave:"Archivero"},{icon:"mdi-text-box-check-outline",title:"Citas Asignadas",to:{name:"archivo.cita-asignada"},clave:"MovimientoHistoria"},{icon:"mdi-text-box-check-outline",title:"Movimiento HC",to:{name:"archivo.movimientohc"},clave:"MovimientoHistoria"},{icon:"mdi-account",title:"Archivero",to:{name:"archivo.archiverohc"},clave:"MovimientoHistoria"},{icon:"img-pergamino",title:"Repositorio S/Cuenta",to:{name:"archivo.antiguas"},clave:"KA.RISC"},{icon:"img-tableta",title:"Repositorio Informatizado",to:{name:"archivo.informatizado"},clave:"KA.RI"}]}},"4Cfa":function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-eye-outline",clave:"SG",title:"Supervisor",items:[{icon:"mdi-shield-key-outline",title:"Tokens",to:{name:"supervisor.tokens"},clave:"EmpleadoX"}]}},"6kN1":function(t,e,i){"use strict";i.r(e),e.default={icon:"img-ambulancia",clave:"KE",title:"Emergencia",items:[{icon:"img-hospital-ingreso",title:"Ingresos",to:{name:"emer.ingresos"},clave:"IngresoTriajeE"},{icon:"img-recepcion",title:"Admisión",to:{name:"emer.admisiones"},clave:"AdmisionConsultorioEmerg"},{icon:"img-registro-medico",title:"Atenciones",to:{name:"emer.atenciones"},clave:"AtencionesE"},{icon:"img-folder-paciente",title:"Pacientes",to:{name:"emer.pacientes"},clave:"PacienteEmerg"}]}},"9P8c":function(t,e,i){"use strict";i.r(e),e.default={icon:"img-nurse",clave:"EN",title:"Enfermería",items:[{icon:"mdi-bed",title:"Recepcion Camas",to:{name:"enfermeria.camas"},clave:"GestionCama"},{icon:"mdi-clipboard-account-outline",title:"Atenciones",to:{name:"enfermeria.atenciones"},clave:"GestionCama"}]}},"BGK+":function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-cash-register",clave:"CA",title:"Caja",items:[{icon:"mdi-account-cash-outline",title:"Gestión",to:{name:"caja.gestion"},clave:"GestionCaja"},{icon:"mdi-cash",title:"Nota de crédito",to:{name:"caja-notacredito"},clave:"NotaCredito"},{icon:"mdi-file-document",title:"Reporte caja diario",to:{name:"caja-reporte"},clave:"GestionCaja"},{icon:"mdi-file-document",title:"Reporte detallado",to:{name:"caja.comprobante.detalle"},clave:"GestionCaja"},{icon:"gif-recibo",title:"Fact control",to:{name:"caja.fact.control"},clave:"FactControl"}]}},CjEL:function(t,e,i){"use strict";i.r(e),e.default={icon:"img-rehabilitacion",clave:"RE",title:"Rehabilitación",items:[{icon:"mdi-file",title:"Ordenes Terapia",to:{name:"rehabilitacion.ordenes-terapias"},clave:"OrdenTerapia"}]}},"D+HP":function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-file-document",clave:"Estadistica",title:"Estadística",color:"",items:[{icon:"mdi-file-document",title:"Egresos Hospitalarios",to:{name:"report.estadistica.egresosHosp"},clave:"ID_EgresosHospitalarios",color:""}]}},DAP0:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-file-document",clave:"CONSULTA EXTERNA",title:"Consulta Externa",color:"",items:[{icon:"mdi-file-document",title:"Ordenes Medicas",to:{name:"ce.ordenes"},clave:"ID_EgresosConsultaExterna(Epicrisis)",color:""},{icon:"mdi-file-document",title:"Imprime Formato HIS",to:{name:"externa.reportes.his"},clave:"ID_ImprimeFormatoHIS",color:""},{icon:"mdi-file-document-multiple",title:"Disponibilidad de Citas",to:{name:"prog.reporte.progMedica"},clave:"ID_ImprimeFormatoHIS",color:""}]}},Dkdq:function(t,e,i){var o={"./archivoclinico.js":"KAGg","./ce.js":"DAP0","./emergencia.js":"tg1b","./estadistica.js":"D+HP","./farmacia.js":"wMHp","./hospitalizacion.js":"/qTW","./laboratorio.js":"plz4"};function n(t){var e=r(t);return i(e)}function r(t){if(!i.o(o,t)){var e=new Error("Cannot find module '"+t+"'");throw e.code="MODULE_NOT_FOUND",e}return o[t]}n.keys=function(){return Object.keys(o)},n.resolve=r,t.exports=n,n.id="Dkdq"},Gbtj:function(t,e,i){"use strict";i("lFwp")},KAGg:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-file-document",clave:"ARCHIVO CLINICO",title:"Archivo clínico",color:"",items:[{icon:"mdi-file-document",title:"Citas Solicitadas",to:{name:"report-hc-solicitudes"},clave:"ID_HCSOLICPORSERV",color:""},{icon:"mdi-file-document",title:"Movimientos",to:{name:"hc.movimientos"},clave:"ID_HCSOLICPORSERV",color:""}]}},P86Z:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-alpha-r-circle",clave:"RC",title:"Refcon",items:[{icon:"mdi-cloud-arrow-up",title:"Referencias",to:{name:"refcon.referencias"},clave:"Referencias"},{icon:"mdi-cloud-arrow-down",title:"Contrareferencias",to:{name:"refcon.contrareferencias"},clave:"Contrareferencias"}]}},Pgpo:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-clipboard-edit-outline",clave:"INVGEN",title:"Inventario",items:[{icon:"mdi-warehouse",title:"Almacenes",to:{name:"invent.almacen"},clave:"INVGENALM"},{icon:"mdi-database-import",title:"Migración SIGA",to:{name:"invent.migracion"},clave:"INVGENALM"}]}},Q0Ew:function(t,e,i){"use strict";i.r(e),e.default={icon:"img-banco-de-sangre",clave:"bs",title:"Banco Sangre",items:[{icon:"img-consentimiento",title:"Selección de Donante",to:{name:"bs.seleccion"},clave:"bs.seleccion"},{icon:"img-gota-de-sangre",title:"Banco Sangre",to:{name:"bs.ordenes"},clave:"BS"}]}},SNHu:function(t,e,i){(t.exports=i("I1BE")(!1)).push([t.i,".sin-notificaciones[data-v-0e25be44]{background-image:linear-gradient(90deg,#00b09b,#96c93d)!important}.ordenes-pendientes[data-v-0e25be44]{background-image:radial-gradient(circle,#fbad3f 0,#fc4646 100%)!important;color:#fff!important;font-weight:700}",""])},W9hi:function(t,e,i){"use strict";i("2wj7")},Y2Qu:function(t,e,i){"use strict";i("1+tC")},YF1P:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-calendar-clock",clave:"KP",title:"Programación",items:[{icon:"mdi-clipboard-check",title:"Gestión de Turnos",to:{name:"prog.turnos"}},{icon:"mdi-calendar-plus-outline",title:"Calendarizar",to:{name:"prog.programacion"}},{icon:"mdi-calendar",title:"Periodos",to:{name:"prog.periodos"}}]}},cGtd:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-handshake",clave:"IN",title:"Interconsulta",items:[{icon:"mdi-folder-arrow-left-outline",title:"Solicitudes",to:{name:"interconsultas"},clave:"Empleado"}]}},"d+VR":function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-hospital-box",clave:"KH",title:"Hospitalización",items:[{icon:"img-solicitud-hosp",title:"Solicitudes Hosp.",to:{name:"hospitalizacion.orden"},clave:"KH.OH"},{icon:"mdi-file-document-outline",title:"Admisión",to:{name:"hospitalizacion.admision"},clave:"AdmisionHospitalizacion"},{icon:"mdi-doctor",title:"Enfermería",to:{name:"hospitalizacion.enfermeria"},clave:"EnfermeriaHospitalizacion"},{icon:"mdi-bed",title:"Camas",to:{name:"hospitalizacion.camas"},clave:"CamasHospitalizacion"}]}},d4xD:function(t,e,i){"use strict";i.r(e),e.default={icon:"img-config",clave:"KG",title:"General",items:[{icon:"mdi-loupe",title:"Diagnosticos",to:{name:"general.diagnosticos"},clave:"Diagnosticos"},{icon:"mdi-table",title:"Bienes e Insumos",to:{name:"general.bienes-insumos"},clave:"CatalogoBienes"},{icon:"mdi-table",title:"Catalogo de Servicios",to:{name:"general.catalogo-servicios"},clave:"Servicios"},{icon:"mdi-table",title:"Parametros",to:{name:"general.parametros"},clave:"Parametros"},{icon:"mdi-shopping",title:"Ups Hospital",to:{name:"common.ups"},clave:"Especialidades"},{icon:"mdi-store-cog-outline",title:"Servicios Hospital",to:{name:"common.servicio"},clave:"Especialidades"},{icon:"mdi-package-up",title:"Punto Carga",to:{name:"common.puntoCarga"},clave:"Especialidades"},{icon:"mdi-package",title:"Producto / Plan",to:{name:"common.productoPlan"},clave:"Especialidades"},{icon:"mdi-clipboard-account",title:"Fuente Financiamiento",to:{name:"common.fuenteFinanciamiento"},clave:"Especialidades"},{icon:"mdi-store-cog-outline",title:"Consultorios",to:{name:"general.consultorios"},clave:"Especialidades"},{icon:"mdi-monitor",title:"Sistema",to:{name:"general.sistema"},clave:"Sistema"},{icon:"img-comando",title:"Tareas Programadas",to:{name:"general.tareas-programadas"},clave:"Sistema"},{icon:"mdi-table",title:"Catalogo de Profesiones",to:{name:"general.catalogo-profesiones"},clave:"CatalogoProfesiones"},{icon:"mdi-table",title:"Catalogo de Especialidades",to:{name:"general.catalogo-especialidades"},clave:"CatalogoEspecialidades"},{icon:"mdi-table",title:"Tipos de Empleados",to:{name:"general.tipos-empleados"},clave:"TiposEmpleado"},{icon:"mdi-monitor",title:"Transacciones DB",to:{name:"general.transacciones"},clave:"Sistema"}]}},eDit:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-floor-plan",clave:"ALM",title:"Almacén",items:[{icon:"mdi-warehouse",title:"Almacenes",to:{name:"alm.almacen"},clave:"ALMALM"},{icon:"mdi-clipboard-edit-outline",title:"Inventario",to:{name:"alm.inventario"},clave:"ALMINV"},{icon:"mdi-home-import-outline",title:"Ingresos",to:{name:"alm.ingresos"},clave:"ALMING"},{icon:"mdi-file-document-outline",title:"Solicitudes",to:{name:"alm.solicitudes"},clave:"ALMSOL"},{icon:"mdi-swap-horizontal",title:"Movimientos",to:{name:"alm.movimientos"},clave:"ALMMOV"},{icon:"mdi-merge",title:"Saldos",to:{name:"alm.saldos"},clave:"ALMSAL"}]}},exLD:function(t,e,i){var o={"./01consultaExterna.js":"yG+c","./02emergencia.js":"6kN1","./031Refcon.js":"P86Z","./03hospitalizacion.js":"d+VR","./04centroQuirurgico.js":"xOMF","./05laboratorio.js":"t5Ft","./06farmacia.js":"1POu","./07bancoSangre.js":"Q0Ew","./07caja.js":"BGK+","./07enfermeria.js":"9P8c","./08rehabilitacion.js":"CjEL","./09programacion.js":"YF1P","./10archivoClinico.js":"3aY+","./10interconsulta.js":"cGtd","./11sis.js":"pAMy","./12general.js":"d4xD","./common.js":"oiHO","./inventario.js":"Pgpo","./oxigeno.js":"0Kkr","./soporte.js":"2Gm9","./supervisor.js":"4Cfa","./z_almacen.js":"eDit","./z_configuracion.js":"24gD"};function n(t){var e=r(t);return i(e)}function r(t){if(!i.o(o,t)){var e=new Error("Cannot find module '"+t+"'");throw e.code="MODULE_NOT_FOUND",e}return o[t]}n.keys=function(){return Object.keys(o)},n.resolve=r,t.exports=n,n.id="exLD"},hpAo:function(t,e,i){(t.exports=i("I1BE")(!1)).push([t.i,".v-enter-active[data-v-0b00d052],.v-leave-active[data-v-0b00d052]{transition:opacity .3s}.v-enter[data-v-0b00d052],.v-leave-to[data-v-0b00d052]{opacity:0}#footer-wrapper *[data-v-0b00d052]{display:none}#footer-wrapper:hover *[data-v-0b00d052]{display:block}",""])},l7YP:function(t,e,i){"use strict";i.r(e);var o={props:{showDialog:{type:Boolean,default:!1,required:!0},return:{type:Boolean,default:!1,required:!0}},data:function(){return{valid:!1,password:"",btnLoading:!1,lockState:!0,btnDisable:!1,passwordConfirm:"",errors:[],passRules:[function(t){return!!t||"No se puede dejar este campo vacio"},function(t){return t.length>=6||"Debe de contener más de 6 caracteres"}]}},computed:{dialogState:{get:function(){return this.showDialog},set:function(t){this.password="",this.passwordConfirm="",this.$emit("update:showDialog",t)}}},watch:{password:function(t){t.length>6&&(this.errors=[])}},methods:{checkPass:function(t){return t!=this.password?(this.btnDisable=!0,"La confirmacion no coincide"):(this.btnDisable=!1,!0)},save:function(){var t=this,e=document.querySelector('meta[name="csrf-token"]').getAttribute("content");window.axios.defaults.headers.common["X-CSRF-TOKEN"]=e,this.btnLoading=!0,axios.post("/acount/update",{pass:this.password,passConfirm:this.passwordConfirm}).then((function(e){var i=e.data;200===i.status?(Toast.fire({icon:"success",title:i.message}),location.reload(!0),t.dialogState=!1):Toast.fire({icon:"error",title:i.message})})).catch((function(e){422==e.response.status?(Toast.fire({icon:"error",title:"Los datos ingresados no son validos"}),t.errors=e.response.data.errors):Toast.fire({icon:"error",title:e.response.data.message})})).finally((function(){t.btnLoading=!1}))},close:function(){this.$emit("update:return",!1),this.dialogState=!1},changeIcon:function(){this.lockState=!this.lockState}}},n=i("KHd+"),r=Object(n.a)(o,(function(){var t=this,e=t._self._c;return e("div",{staticClass:"text-center"},[e("v-dialog",{attrs:{width:"500"},model:{value:t.dialogState,callback:function(e){t.dialogState=e},expression:"dialogState"}},[e("v-card",[e("v-card-title",[t._v(" Cambiar contraseña ")]),t._v(" "),e("v-card-text",[e("v-form",{model:{value:t.valid,callback:function(e){t.valid=e},expression:"valid"}},[e("v-container",[e("v-row",[e("v-col",{attrs:{cols:"12"}},[e("v-text-field",{attrs:{rules:t.passRules,"error-messages":t.errors.pass,"append-outer-icon":t.lockState?"mdi-eye-off":"mdi-eye",type:t.lockState?"password":"text",label:"Nueva contraseña",required:""},on:{"click:append-outer":t.changeIcon},model:{value:t.password,callback:function(e){t.password=e},expression:"password"}})],1),t._v(" "),e("v-col",{attrs:{cols:"12"}},[e("v-text-field",{attrs:{"error-messages":t.errors.passConfirm,"append-outer-icon":t.lockState?"mdi-eye-off":"mdi-eye",rules:[t.checkPass],type:t.lockState?"password":"text",label:"Repetir contraseña",required:""},on:{"click:append-outer":t.changeIcon},model:{value:t.passwordConfirm,callback:function(e){t.passwordConfirm=e},expression:"passwordConfirm"}})],1)],1)],1)],1)],1),t._v(" "),e("v-card-actions",{staticClass:"d-flex justify-space-between"},[e("v-btn",{staticClass:"m-2",attrs:{outlined:"",color:"red"},on:{click:t.close}},[t._v(" Cancelar ")]),t._v(" "),e("v-btn",{staticClass:"m-2",attrs:{color:"primary",disabled:t.btnDisable,loading:t.btnLoading},on:{click:t.save}},[t._v("\n          Guardar cambios\n        ")])],1)],1)],1)],1)}),[],!1,null,null,null).exports,a=i("exLD"),c=new Array;a.keys().forEach((function(t){c.push(a(t).default)}));var s=c,l={props:["drawer","miniVariant","clipped","noAction"],computed:{drawerLeft:{get:function(){return this.drawer},set:function(t){this.$emit("update:drawer",t)}},_grupos:function(){var t=this;return(s||[]).map((function(e){return e.items=e.items.filter((function(e){return t.barItem(e.clave)})),e}))}}},u=(i("W9hi"),Object(n.a)(l,(function(){var t=this,e=t._self._c;return e("v-navigation-drawer",{staticStyle:{height:"calc(100%) !important"},attrs:{"mini-variant":t.miniVariant,clipped:t.clipped,fixed:"",app:""},model:{value:t.drawerLeft,callback:function(e){t.drawerLeft=e},expression:"drawerLeft"}},[e("v-list",t._l(t._grupos,(function(i,o){return i.items.length>0&&t.barGroup(i.clave)?e("v-list-group",{key:o,attrs:{value:!1,"no-action":t.noAction},scopedSlots:t._u([{key:"prependIcon",fn:function(){return[e("VueIcon",{attrs:{icon:i.icon}})]},proxy:!0},{key:"activator",fn:function(){return[e("v-list-item-content",[e("v-list-item-title",[e("div",{staticClass:"text-wrap"},[t._v("\n                            "+t._s(i.title)+"\n                        ")])])],1)]},proxy:!0}],null,!0)},[t._v(" "),t._v(" "),t._l(i.items,(function(i,o){return t.barItem(i.clave)?e("v-list-item",{key:o,staticClass:"ml-3",attrs:{to:i.to,router:"",exact:""}},[e("v-list-item-action",[e("VueIcon",{attrs:{icon:i.icon}})],1),t._v(" "),e("v-list-item-content",[e("v-list-item-title",[e("div",{staticClass:"text-wrap",staticStyle:{width:"6rem"}},[t._v("\n                            "+t._s(i.title)+"\n                        ")])])],1)],1):t._e()}))],2):t._e()})),1)],1)}),[],!1,null,"4391311c",null).exports),m=i("L2JU");function d(t){return(d="function"==typeof Symbol&&"symbol"==typeof Symbol.iterator?function(t){return typeof t}:function(t){return t&&"function"==typeof Symbol&&t.constructor===Symbol&&t!==Symbol.prototype?"symbol":typeof t})(t)}function f(t,e){var i=Object.keys(t);if(Object.getOwnPropertySymbols){var o=Object.getOwnPropertySymbols(t);e&&(o=o.filter((function(e){return Object.getOwnPropertyDescriptor(t,e).enumerable}))),i.push.apply(i,o)}return i}function v(t){for(var e=1;e<arguments.length;e++){var i=null!=arguments[e]?arguments[e]:{};e%2?f(Object(i),!0).forEach((function(e){p(t,e,i[e])})):Object.getOwnPropertyDescriptors?Object.defineProperties(t,Object.getOwnPropertyDescriptors(i)):f(Object(i)).forEach((function(e){Object.defineProperty(t,e,Object.getOwnPropertyDescriptor(i,e))}))}return t}function p(t,e,i){return(e=function(t){var e=function(t,e){if("object"!==d(t)||null===t)return t;var i=t[Symbol.toPrimitive];if(void 0!==i){var o=i.call(t,e||"default");if("object"!==d(o))return o;throw new TypeError("@@toPrimitive must return a primitive value.")}return("string"===e?String:Number)(t)}(t,"string");return"symbol"===d(e)?e:String(e)}(e))in t?Object.defineProperty(t,e,{value:i,enumerable:!0,configurable:!0,writable:!0}):t[e]=i,t}var h={data:function(){return{options:[80,90,100,110,120]}},computed:v(v({},Object(m.e)({_zoom:function(t){return t.config.zoom}})),{},{zoom:{get:function(){return this._zoom},set:function(t){this.$store.commit("SET_ZOOM",t)}}}),methods:{onClick:function(t){"-"===t?this.zoom-10>=80&&(this.zoom-=10):"+"===t?this.zoom+10<=120&&(this.zoom+=10):this.zoom=t}}},g=Object(n.a)(h,(function(){var t=this,e=t._self._c;return e("v-card",{attrs:{flat:"",tile:""}},[e("v-card-text",[t._v("\n        ZOOM: "+t._s(t.zoom)+"%\n        "),e("v-card",{staticClass:"text-center",attrs:{tile:"",flat:"",cols:"12"}},[e("v-icon",{attrs:{color:"info"},on:{click:function(e){return t.onClick("-")}}},[t._v("mdi-minus")]),t._v(" "),t._l(t.options,(function(i){return e("v-icon",{key:i,attrs:{color:i==t.zoom?"blue":"grey lighten-2"},on:{click:function(e){return t.onClick(i)}}},[t._v("mdi-circle")])})),t._v(" "),e("v-icon",{attrs:{color:"info"},on:{click:function(e){return t.onClick("+")}}},[t._v("mdi-plus")])],2)],1)],1)}),[],!1,null,null,null).exports;function b(t){return(b="function"==typeof Symbol&&"symbol"==typeof Symbol.iterator?function(t){return typeof t}:function(t){return t&&"function"==typeof Symbol&&t.constructor===Symbol&&t!==Symbol.prototype?"symbol":typeof t})(t)}function y(){y=function(){return e};var t,e={},i=Object.prototype,o=i.hasOwnProperty,n=Object.defineProperty||function(t,e,i){t[e]=i.value},r="function"==typeof Symbol?Symbol:{},a=r.iterator||"@@iterator",c=r.asyncIterator||"@@asyncIterator",s=r.toStringTag||"@@toStringTag";function l(t,e,i){return Object.defineProperty(t,e,{value:i,enumerable:!0,configurable:!0,writable:!0}),t[e]}try{l({},"")}catch(t){l=function(t,e,i){return t[e]=i}}function u(t,e,i,o){var r=e&&e.prototype instanceof h?e:h,a=Object.create(r.prototype),c=new D(o||[]);return n(a,"_invoke",{value:j(t,i,c)}),a}function m(t,e,i){try{return{type:"normal",arg:t.call(e,i)}}catch(t){return{type:"throw",arg:t}}}e.wrap=u;var d="suspendedStart",f="executing",v="completed",p={};function h(){}function g(){}function _(){}var w={};l(w,a,(function(){return this}));var O=Object.getPrototypeOf,S=O&&O(O(A([])));S&&S!==i&&o.call(S,a)&&(w=S);var C=_.prototype=h.prototype=Object.create(w);function E(t){["next","throw","return"].forEach((function(e){l(t,e,(function(t){return this._invoke(e,t)}))}))}function P(t,e){function i(n,r,a,c){var s=m(t[n],t,r);if("throw"!==s.type){var l=s.arg,u=l.value;return u&&"object"==b(u)&&o.call(u,"__await")?e.resolve(u.__await).then((function(t){i("next",t,a,c)}),(function(t){i("throw",t,a,c)})):e.resolve(u).then((function(t){l.value=t,a(l)}),(function(t){return i("throw",t,a,c)}))}c(s.arg)}var r;n(this,"_invoke",{value:function(t,o){function n(){return new e((function(e,n){i(t,o,e,n)}))}return r=r?r.then(n,n):n()}})}function j(e,i,o){var n=d;return function(r,a){if(n===f)throw new Error("Generator is already running");if(n===v){if("throw"===r)throw a;return{value:t,done:!0}}for(o.method=r,o.arg=a;;){var c=o.delegate;if(c){var s=k(c,o);if(s){if(s===p)continue;return s}}if("next"===o.method)o.sent=o._sent=o.arg;else if("throw"===o.method){if(n===d)throw n=v,o.arg;o.dispatchException(o.arg)}else"return"===o.method&&o.abrupt("return",o.arg);n=f;var l=m(e,i,o);if("normal"===l.type){if(n=o.done?v:"suspendedYield",l.arg===p)continue;return{value:l.arg,done:o.done}}"throw"===l.type&&(n=v,o.method="throw",o.arg=l.arg)}}}function k(e,i){var o=i.method,n=e.iterator[o];if(n===t)return i.delegate=null,"throw"===o&&e.iterator.return&&(i.method="return",i.arg=t,k(e,i),"throw"===i.method)||"return"!==o&&(i.method="throw",i.arg=new TypeError("The iterator does not provide a '"+o+"' method")),p;var r=m(n,e.iterator,i.arg);if("throw"===r.type)return i.method="throw",i.arg=r.arg,i.delegate=null,p;var a=r.arg;return a?a.done?(i[e.resultName]=a.value,i.next=e.nextLoc,"return"!==i.method&&(i.method="next",i.arg=t),i.delegate=null,p):a:(i.method="throw",i.arg=new TypeError("iterator result is not an object"),i.delegate=null,p)}function I(t){var e={tryLoc:t[0]};1 in t&&(e.catchLoc=t[1]),2 in t&&(e.finallyLoc=t[2],e.afterLoc=t[3]),this.tryEntries.push(e)}function x(t){var e=t.completion||{};e.type="normal",delete e.arg,t.completion=e}function D(t){this.tryEntries=[{tryLoc:"root"}],t.forEach(I,this),this.reset(!0)}function A(e){if(e||""===e){var i=e[a];if(i)return i.call(e);if("function"==typeof e.next)return e;if(!isNaN(e.length)){var n=-1,r=function i(){for(;++n<e.length;)if(o.call(e,n))return i.value=e[n],i.done=!1,i;return i.value=t,i.done=!0,i};return r.next=r}}throw new TypeError(b(e)+" is not iterable")}return g.prototype=_,n(C,"constructor",{value:_,configurable:!0}),n(_,"constructor",{value:g,configurable:!0}),g.displayName=l(_,s,"GeneratorFunction"),e.isGeneratorFunction=function(t){var e="function"==typeof t&&t.constructor;return!!e&&(e===g||"GeneratorFunction"===(e.displayName||e.name))},e.mark=function(t){return Object.setPrototypeOf?Object.setPrototypeOf(t,_):(t.__proto__=_,l(t,s,"GeneratorFunction")),t.prototype=Object.create(C),t},e.awrap=function(t){return{__await:t}},E(P.prototype),l(P.prototype,c,(function(){return this})),e.AsyncIterator=P,e.async=function(t,i,o,n,r){void 0===r&&(r=Promise);var a=new P(u(t,i,o,n),r);return e.isGeneratorFunction(i)?a:a.next().then((function(t){return t.done?t.value:a.next()}))},E(C),l(C,s,"Generator"),l(C,a,(function(){return this})),l(C,"toString",(function(){return"[object Generator]"})),e.keys=function(t){var e=Object(t),i=[];for(var o in e)i.push(o);return i.reverse(),function t(){for(;i.length;){var o=i.pop();if(o in e)return t.value=o,t.done=!1,t}return t.done=!0,t}},e.values=A,D.prototype={constructor:D,reset:function(e){if(this.prev=0,this.next=0,this.sent=this._sent=t,this.done=!1,this.delegate=null,this.method="next",this.arg=t,this.tryEntries.forEach(x),!e)for(var i in this)"t"===i.charAt(0)&&o.call(this,i)&&!isNaN(+i.slice(1))&&(this[i]=t)},stop:function(){this.done=!0;var t=this.tryEntries[0].completion;if("throw"===t.type)throw t.arg;return this.rval},dispatchException:function(e){if(this.done)throw e;var i=this;function n(o,n){return c.type="throw",c.arg=e,i.next=o,n&&(i.method="next",i.arg=t),!!n}for(var r=this.tryEntries.length-1;r>=0;--r){var a=this.tryEntries[r],c=a.completion;if("root"===a.tryLoc)return n("end");if(a.tryLoc<=this.prev){var s=o.call(a,"catchLoc"),l=o.call(a,"finallyLoc");if(s&&l){if(this.prev<a.catchLoc)return n(a.catchLoc,!0);if(this.prev<a.finallyLoc)return n(a.finallyLoc)}else if(s){if(this.prev<a.catchLoc)return n(a.catchLoc,!0)}else{if(!l)throw new Error("try statement without catch or finally");if(this.prev<a.finallyLoc)return n(a.finallyLoc)}}}},abrupt:function(t,e){for(var i=this.tryEntries.length-1;i>=0;--i){var n=this.tryEntries[i];if(n.tryLoc<=this.prev&&o.call(n,"finallyLoc")&&this.prev<n.finallyLoc){var r=n;break}}r&&("break"===t||"continue"===t)&&r.tryLoc<=e&&e<=r.finallyLoc&&(r=null);var a=r?r.completion:{};return a.type=t,a.arg=e,r?(this.method="next",this.next=r.finallyLoc,p):this.complete(a)},complete:function(t,e){if("throw"===t.type)throw t.arg;return"break"===t.type||"continue"===t.type?this.next=t.arg:"return"===t.type?(this.rval=this.arg=t.arg,this.method="return",this.next="end"):"normal"===t.type&&e&&(this.next=e),p},finish:function(t){for(var e=this.tryEntries.length-1;e>=0;--e){var i=this.tryEntries[e];if(i.finallyLoc===t)return this.complete(i.completion,i.afterLoc),x(i),p}},catch:function(t){for(var e=this.tryEntries.length-1;e>=0;--e){var i=this.tryEntries[e];if(i.tryLoc===t){var o=i.completion;if("throw"===o.type){var n=o.arg;x(i)}return n}}throw new Error("illegal catch attempt")},delegateYield:function(e,i,o){return this.delegate={iterator:A(e),resultName:i,nextLoc:o},"next"===this.method&&(this.arg=t),p}},e}function _(t,e,i,o,n,r,a){try{var c=t[r](a),s=c.value}catch(t){return void i(t)}c.done?e(s):Promise.resolve(s).then(o,n)}var w={data:function(){return{saving:!1}},methods:{onClear:function(){var t,e=this;return(t=y().mark((function t(){return y().wrap((function(t){for(;;)switch(t.prev=t.next){case 0:return t.prev=0,e.saving=!0,t.next=4,axios.get("/cache/clear");case 4:t.sent,e.$toast("info","Cache limpiado!"),t.next=12;break;case 8:t.prev=8,t.t0=t.catch(0),console.error(t.t0.message),e.$toast("error","Error al limpiar cache");case 12:return t.prev=12,e.saving=!1,e.$router.replace({query:null}),window.location.href=window.location.href,t.finish(12);case 17:case"end":return t.stop()}}),t,null,[[0,8,12,17]])})),function(){var e=this,i=arguments;return new Promise((function(o,n){var r=t.apply(e,i);function a(t){_(r,o,n,a,c,"next",t)}function c(t){_(r,o,n,a,c,"throw",t)}a(void 0)}))})()}}},O=Object(n.a)(w,(function(){var t=this,e=t._self._c;return e("v-list-item",{attrs:{disabled:t.saving},on:{click:function(e){return e.preventDefault(),t.onClear()}}},[e("v-list-item-title",[e("v-icon",[t._v("mdi-broom")]),t._v("\n            Limpiar cache\n        ")],1)],1)}),[],!1,null,null,null).exports;function S(t){return(S="function"==typeof Symbol&&"symbol"==typeof Symbol.iterator?function(t){return typeof t}:function(t){return t&&"function"==typeof Symbol&&t.constructor===Symbol&&t!==Symbol.prototype?"symbol":typeof t})(t)}function C(t,e){var i=Object.keys(t);if(Object.getOwnPropertySymbols){var o=Object.getOwnPropertySymbols(t);e&&(o=o.filter((function(e){return Object.getOwnPropertyDescriptor(t,e).enumerable}))),i.push.apply(i,o)}return i}function E(t){for(var e=1;e<arguments.length;e++){var i=null!=arguments[e]?arguments[e]:{};e%2?C(Object(i),!0).forEach((function(e){P(t,e,i[e])})):Object.getOwnPropertyDescriptors?Object.defineProperties(t,Object.getOwnPropertyDescriptors(i)):C(Object(i)).forEach((function(e){Object.defineProperty(t,e,Object.getOwnPropertyDescriptor(i,e))}))}return t}function P(t,e,i){return(e=function(t){var e=function(t,e){if("object"!==S(t)||null===t)return t;var i=t[Symbol.toPrimitive];if(void 0!==i){var o=i.call(t,e||"default");if("object"!==S(o))return o;throw new TypeError("@@toPrimitive must return a primitive value.")}return("string"===e?String:Number)(t)}(t,"string");return"symbol"===S(e)?e:String(e)}(e))in t?Object.defineProperty(t,e,{value:i,enumerable:!0,configurable:!0,writable:!0}):t[e]=i,t}var j={data:function(){return{}},mounted:function(){this.$vuetify.theme.dark=1==this.darkTheme},computed:E(E({},Object(m.e)({_darkTheme:function(t){return t.config.darkTheme}})),{},{darkTheme:{get:function(){return this._darkTheme},set:function(t){this.$vuetify.theme.dark=1==t,this.$store.commit("SET_DARK_THEME",t)}}})};function k(t){return(k="function"==typeof Symbol&&"symbol"==typeof Symbol.iterator?function(t){return typeof t}:function(t){return t&&"function"==typeof Symbol&&t.constructor===Symbol&&t!==Symbol.prototype?"symbol":typeof t})(t)}function I(t,e){var i=Object.keys(t);if(Object.getOwnPropertySymbols){var o=Object.getOwnPropertySymbols(t);e&&(o=o.filter((function(e){return Object.getOwnPropertyDescriptor(t,e).enumerable}))),i.push.apply(i,o)}return i}function x(t){for(var e=1;e<arguments.length;e++){var i=null!=arguments[e]?arguments[e]:{};e%2?I(Object(i),!0).forEach((function(e){D(t,e,i[e])})):Object.getOwnPropertyDescriptors?Object.defineProperties(t,Object.getOwnPropertyDescriptors(i)):I(Object(i)).forEach((function(e){Object.defineProperty(t,e,Object.getOwnPropertyDescriptor(i,e))}))}return t}function D(t,e,i){return(e=function(t){var e=function(t,e){if("object"!==k(t)||null===t)return t;var i=t[Symbol.toPrimitive];if(void 0!==i){var o=i.call(t,e||"default");if("object"!==k(o))return o;throw new TypeError("@@toPrimitive must return a primitive value.")}return("string"===e?String:Number)(t)}(t,"string");return"symbol"===k(e)?e:String(e)}(e))in t?Object.defineProperty(t,e,{value:i,enumerable:!0,configurable:!0,writable:!0}):t[e]=i,t}var A={props:["rightDrawer","right"],components:{ZoomPicker:g,ClearCache:O,ModoTema:Object(n.a)(j,(function(){var t=this,e=t._self._c;return e("v-card",{attrs:{flat:"",tile:""}},[e("v-card-text",[e("v-switch",{attrs:{dense:"","hide-details":"auto",inset:"",label:"Tema oscuro","true-value":"1","false-value":"0"},model:{value:t.darkTheme,callback:function(e){t.darkTheme=e},expression:"darkTheme"}})],1)],1)}),[],!1,null,null,null).exports},data:function(){return{items:[{value:80,text:"80%"},{value:90,text:"90%"},{value:100,text:"100%"},{value:110,text:"110%"},{value:120,text:"120%"}]}},watch:{zoom:function(t){localStorage.setItem("zoom",t)}},computed:x(x({},Object(m.e)({zoom:function(t){return t.config.zoom}})),{},{_zoom:{get:function(){return this.zoom},set:function(t){this.$store.commit("SET_ZOOM",t)}},_rightDrawer:{get:function(){return this.rightDrawer},set:function(t){this.$emit("update:rightDrawer",t)}},_right:{get:function(){return this.right},set:function(t){this.$emit("update:right",t)}}})},L=Object(n.a)(A,(function(){var t=this,e=t._self._c;return e("v-navigation-drawer",{attrs:{right:t._right,temporary:"",fixed:""},model:{value:t._rightDrawer,callback:function(e){t._rightDrawer=e},expression:"_rightDrawer"}},[e("v-list",[e("v-list-item",[e("v-list-item-title",[t._v("CONFIGURACION")])],1),t._v(" "),e("v-divider",{staticClass:"ma-0"}),t._v(" "),e("ZoomPicker"),t._v(" "),e("v-divider",{staticClass:"ma-0"}),t._v(" "),e("ClearCache"),t._v(" "),e("v-divider",{staticClass:"ma-0"}),t._v(" "),e("ModoTema"),t._v(" "),e("v-divider",{staticClass:"ma-0"})],1)],1)}),[],!1,null,null,null).exports,T={computed:{notifications:{get:function(){return this.$store.getters.GET_NOTIFICATIONS}},numberNotifications:{get:function(){return this.$store.getters.GET_NOTIFICATIONS.length}},tieneNotificaciones:{get:function(){return 0!==this.$store.getters.GET_NOTIFICATIONS.length}}},created:function(){},methods:{clearNotifications:function(){this.$store.dispatch("CLEAR_NOTIFICATIONS")},dispachEvent:function(t){this.$store.dispatch("DISPATCH_EVENT",t)}}},N=(i("Y2Qu"),Object(n.a)(T,(function(){var t=this,e=t._self._c;return e("v-menu",{attrs:{bottom:"",left:"","open-on-hover":""},scopedSlots:t._u([{key:"activator",fn:function(i){var o=i.on,n=i.attrs;return[e("v-badge",{staticClass:"mx-3",attrs:{color:0===t.numberNotifications?"primary":"error",content:t.numberNotifications,value:t.numberNotifications,left:""}},[e("v-icon",t._g(t._b({attrs:{color:0===t.numberNotifications?"primary":"error"}},"v-icon",n,!1),o),[t._v("\n        mdi-bell-outline\n      ")])],1)]}}])},[t._v(" "),e("v-list",{staticClass:"overflow-y-auto my-0 py-0",attrs:{"max-height":"400"}},[t.tieneNotificaciones?t._e():e("v-list-item",{staticClass:"sin-notificaciones"},[e("v-list-item-title",[t._v("No tiene notificaciónes")])],1),t._v(" "),t._l(t.notifications,(function(i,o){return e("v-list-item",{key:o,class:i.class,on:{click:function(e){return t.dispachEvent(i)}}},[e("v-list-item-subtitle",[t._v(t._s(i.message))])],1)})),t._v(" "),t.tieneNotificaciones?e("v-divider",{staticClass:"my-0 py-0"}):t._e(),t._v(" "),t.tieneNotificaciones?e("v-list-item",{on:{click:function(e){return t.clearNotifications()}}},[e("v-list-item-subtitle",[t._v("Limpiar Notificaciones")])],1):t._e()],2)],1)}),[],!1,null,"0e25be44",null).exports),R=i("Dkdq"),F=new Array;R.keys().forEach((function(t){F.push(R(t).default)}));var z=F;function G(t){return(G="function"==typeof Symbol&&"symbol"==typeof Symbol.iterator?function(t){return typeof t}:function(t){return t&&"function"==typeof Symbol&&t.constructor===Symbol&&t!==Symbol.prototype?"symbol":typeof t})(t)}function M(t,e){var i=Object.keys(t);if(Object.getOwnPropertySymbols){var o=Object.getOwnPropertySymbols(t);e&&(o=o.filter((function(e){return Object.getOwnPropertyDescriptor(t,e).enumerable}))),i.push.apply(i,o)}return i}function H(t,e,i){return(e=function(t){var e=function(t,e){if("object"!==G(t)||null===t)return t;var i=t[Symbol.toPrimitive];if(void 0!==i){var o=i.call(t,e||"default");if("object"!==G(o))return o;throw new TypeError("@@toPrimitive must return a primitive value.")}return("string"===e?String:Number)(t)}(t,"string");return"symbol"===G(e)?e:String(e)}(e))in t?Object.defineProperty(t,e,{value:i,enumerable:!0,configurable:!0,writable:!0}):t[e]=i,t}var $={components:{passwordForm:r,navegationDrawerLeft:u,notifications:N,NavegationDrawerRight:L},props:["user"],data:function(){return{darkTheme:!1,clipped:!1,returnPassForm:!1,showReports:!1,showPassForm:!1,VueEnv:"development",LaravelEnv:"local",drawer:!1,fixed:!1,noAction:!1,miniVariant:!1,right:!0,rightDrawer:!1,title:"JOEL TORRES FARRO",idUser:null,ReportGroups:[]}},mounted:function(){var t=this.$store.getters.GET_USER;this.title="".concat(t.Nombres," ").concat(t.ApellidoPaterno," ").concat(t.ApellidoMaterno);var e=this.$store.getters.GET_USER_ID+"|"+this.$store.getters.GET_USER_FULLNAME;window.axios.defaults.headers.common["X-User-Agent"]=e,this.idUser=t.IdEmpleado,this.title=this.title.toUpperCase(),this.VueEnv=this.$store.getters.GET_ENV_VUE,this.LaravelEnv=this.$store.getters.GET_ENV_LARAVEL,this.ReportGroups=z,this.$store.commit("SET_ZOOM",this.zoom),this.startSocket()},computed:function(t){for(var e=1;e<arguments.length;e++){var i=null!=arguments[e]?arguments[e]:{};e%2?M(Object(i),!0).forEach((function(e){H(t,e,i[e])})):Object.getOwnPropertyDescriptors?Object.defineProperties(t,Object.getOwnPropertyDescriptors(i)):M(Object(i)).forEach((function(e){Object.defineProperty(t,e,Object.getOwnPropertyDescriptor(i,e))}))}return t}({themeMessage:function(){return!0===this.darkTheme?"MODO DIA":"MODO NOCHE"}},Object(m.e)({zoom:function(t){return t.config.zoom}})),beforeDestroy:function(){this.finishSocket()},methods:{startSocket:function(){var t=this;Echo.private("auth").listen(".watch-printers",(function(e){var i=e.payload;t.$store.commit("printer/SET_CONNECTIONS",i)}))},finishSocket:function(){Echo.leave("auth")},changeTheme:function(){this.$vuetify.theme.dark=!this.darkTheme,this.darkTheme=!this.darkTheme},update:function(){var t=this;axios.get("/cache/clear").then((function(t){})).finally((function(){t.$router.replace({query:null}),window.location.reload(!0)}))},logout:function(){var t=document.querySelector('meta[name="csrf-token"]').getAttribute("content");window.axios.defaults.headers.common["X-CSRF-TOKEN"]=t,axios.post("/logout").then((function(t){window.location.reload(!0)})).catch((function(t){console.log(t.config)}))}}},V=(i("Gbtj"),Object(n.a)($,(function(){var t=this,e=t._self._c;return e("v-app",{attrs:{dark:""}},[e("navegation-drawer-left",{attrs:{drawer:t.drawer,clipped:t.clipped,miniVariant:t.miniVariant,noAction:t.noAction},on:{"update:drawer":function(e){t.drawer=e},"update:clipped":function(e){t.clipped=e},"update:miniVariant":function(e){t.miniVariant=e},"update:mini-variant":function(e){t.miniVariant=e},"update:noAction":function(e){t.noAction=e},"update:no-action":function(e){t.noAction=e}}}),t._v(" "),e("v-app-bar",{attrs:{"clipped-left":t.clipped,fixed:"",app:""}},[e("v-app-bar-nav-icon",{on:{click:function(e){e.stopPropagation(),t.drawer=!t.drawer}}}),t._v(" "),e("v-btn",{attrs:{icon:""},on:{click:function(e){return t.$router.push({name:"home.logs"})}}},[e("v-icon",[t._v("mdi-home")])],1),t._v(" "),e("v-toolbar-title",[e("v-menu",{attrs:{bottom:"","offset-y":""},scopedSlots:t._u([{key:"activator",fn:function(i){var o=i.on,n=i.attrs;return[e("v-btn",t._g(t._b({staticClass:"ma-2",attrs:{text:""}},"v-btn",n,!1),o),[e("v-icon",{attrs:{left:"",dark:""}},[t._v("mdi-account-circle-outline\n                        ")]),t._v("\n                        "+t._s(t.title)+"\n                        "),e("v-icon",{attrs:{right:"",dark:""}},[t._v(" mdi-arrow-down-drop-circle-outline ")])],1)]}}])},[t._v(" "),e("v-list",[e("v-list-item",{on:{click:function(e){t.showPassForm=!0}}},[e("v-list-item-action",[e("v-icon",{attrs:{light:""}},[t._v("mdi-shield-lock-outline")])],1),t._v(" "),e("v-list-item-title",[t._v("Cambiar clave web")])],1),t._v(" "),e("v-list-item",{on:{click:function(e){return t.$router.push({name:"home.logs"})}}},[e("v-list-item-action",[e("v-icon",{attrs:{light:""}},[t._v("mdi-fingerprint")])],1),t._v(" "),e("v-list-item-title",[t._v("Registro de actividades")])],1),t._v(" "),e("v-list-item",{on:{click:t.logout}},[e("v-list-item-action",[e("v-icon",{attrs:{light:""}},[t._v("mdi-power-standby")])],1),t._v(" "),e("v-list-item-title",[t._v("Cerrar sesión")])],1)],1)],1),t._v(" "),e("v-menu",{attrs:{bottom:"","offset-y":"",value:t.showReports},scopedSlots:t._u([{key:"activator",fn:function(i){var o=i.on,n=i.attrs;return[e("v-btn",t._g(t._b({staticClass:"ma-2",attrs:{text:""},on:{click:function(e){t.showReports=!0}}},"v-btn",n,!1),o),[e("v-icon",{attrs:{left:"",dark:""}},[t._v("mdi-file-document")]),t._v("\n                        REPORTES\n                        "),e("v-icon",{attrs:{right:"",dark:""}},[t._v(" mdi-arrow-down-drop-circle-outline ")])],1)]}}])},[t._v(" "),e("v-list",{staticClass:"py-0"},t._l(t.ReportGroups,(function(i,o){return t.$canReportGroup(i.clave)?e("v-menu",{key:o,attrs:{top:"","offset-x":"","open-on-hover":""},scopedSlots:t._u([{key:"activator",fn:function(o){var n=o.on,r=o.attrs;return[e("v-list-item",t._g(t._b({attrs:{link:""}},"v-list-item",r,!1),n),[e("v-list-item-title",[e("v-icon",{attrs:{light:"",color:i.color}},[t._v(t._s(i.icon))]),t._v("\n                                    "+t._s(i.title)+"\n                                ")],1)],1)]}}],null,!0)},[t._v(" "),e("v-list",{staticClass:"py-0",attrs:{dense:""}},t._l(i.items,(function(i,o){return t.canReportItem(i.clave)?e("v-list-item",{key:o,attrs:{to:i.to,link:"",router:"",exact:""},on:{click:function(e){t.showReports=!1}}},[e("v-list-item-action",[e("v-icon",[t._v(t._s(i.icon))])],1),t._v(" "),e("v-list-item-content",[e("v-list-item-title",[e("div",{staticClass:"text-wrap",staticStyle:{width:"6rem"}},[t._v("\n                                            "+t._s(i.title)+"\n                                        ")])])],1)],1):t._e()})),1)],1):t._e()})),1)],1)],1),t._v(" "),e("v-spacer"),t._v(" "),"development"===t.VueEnv?e("v-chip",{staticClass:"ma-2",attrs:{color:"#3FB27F",outlined:""}},[e("v-icon",[t._v(" mdi-vuejs")])],1):t._e(),t._v(" "),"local"===t.LaravelEnv?e("v-chip",{staticClass:"ma-2",attrs:{color:"#FF2D20",outlined:""}},[e("v-icon",[t._v(" mdi-laravel")])],1):t._e(),t._v(" "),e("ConsultaFiliacionSis",{ref:"ConsultaFiliacion",attrs:{"show-open-btn":!1,"hide-button-accept":""}}),t._v(" "),e("v-btn",{attrs:{icon:""}},[e("v-avatar",{attrs:{color:"#00609A",size:"38",title:"Buscar Filiación"},on:{click:function(e){return t.$refs.ConsultaFiliacion.open()}}},[e("span",{staticClass:"white--text"},[e("b",[t._v("SIS")])])])],1),t._v(" "),e("ConsultaReferencia",{ref:"ConsultaReferencia"}),t._v(" "),e("v-btn",{attrs:{icon:""}},[e("v-avatar",{attrs:{color:"#339DBF",size:"38",title:"Buscar Referencia"},on:{click:function(e){return t.$refs.ConsultaReferencia.open()}}},[e("span",{staticClass:"white--text"},[e("b",[t._v("RC")])])])],1),t._v(" "),e("v-btn",{attrs:{fab:"",dark:"",outlined:"",title:"Actualizar",small:"",color:"primary"},on:{click:t.update}},[e("v-icon",[t._v("mdi-refresh")])],1),t._v(" "),e("v-btn",{attrs:{icon:""},on:{click:function(e){e.stopPropagation(),t.rightDrawer=!t.rightDrawer}}},[e("v-icon",[t._v("mdi-cog")])],1)],1),t._v(" "),e("v-main",[e("div",[e("transition",{attrs:{mode:"out-in"}},[e("router-view")],1)],1)]),t._v(" "),e("navegation-drawer-right",{attrs:{id:"custom-nav-right",right:t.right,rightDrawer:t.rightDrawer},on:{"update:right":function(e){t.right=e},"update:rightDrawer":function(e){t.rightDrawer=e},"update:right-drawer":function(e){t.rightDrawer=e}}}),t._v(" "),e("password-form",{attrs:{showDialog:t.showPassForm,return:t.returnPassForm},on:{"update:showDialog":function(e){t.showPassForm=e},"update:show-dialog":function(e){t.showPassForm=e},"update:return":function(e){t.returnPassForm=e}}}),t._v(" "),e("v-footer",{attrs:{fixed:"",app:"",inset:"",id:"footer-wrapper"}},[e("strong",[t._v(t._s((new Date).getFullYear())+" - Pakamuros Soft")]),t._v(" "),e("v-spacer"),t._v(" "),e("v-img",{attrs:{src:"/img/BuenasPracticasServir.png","max-width":"11rem","max-height":"2rem"}}),t._v(" "),e("v-img",{attrs:{src:"/img/PcmLogo.png","max-width":"11rem","max-height":"2rem"}})],1)],1)}),[],!1,null,"0b00d052",null));e.default=V.exports},lFwp:function(t,e,i){var o=i("hpAo");"string"==typeof o&&(o=[[t.i,o,""]]);var n={hmr:!0,transform:void 0,insertInto:void 0};i("aET+")(o,n);o.locals&&(t.exports=o.locals)},oiHO:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-shield-lock",clave:"SG",title:"Seguridad",items:[{icon:"mdi-account-group",title:"Empleados",to:{name:"common.seguridad.empleados"},clave:"Empleado"},{icon:"mdi-tag-multiple",title:"Roles",to:{name:"common.seguridad.roles"},clave:"Roles"}]}},pAMy:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-alpha-s-circle",clave:"SI",title:"SIS",items:[{icon:"mdi-file-document-edit-outline",title:"Registro",to:{name:"sis.fua.registros"},clave:"Fuas"},{icon:"mdi-package",title:"Paquetes",to:{name:"sis.fua.paquetes"},clave:"SisPaquetes"},{icon:"mdi-file-check-outline",title:"Fuas Enviados",to:{name:"sis.fua.enviados"},clave:"SisEnviados"},{icon:"mdi-file-cancel-outline",title:"Fuas Observados",to:{name:"sis.fua.observados"},clave:"SisObservados"},{icon:"mdi-calendar",title:"Periodos",to:{name:"sis.periodos"},clave:"SisPeriodos"},{icon:"mdi-database",title:"Sincronizar Catalogo",to:{name:"sis.sync-catalogo"},clave:"SyncCatalogos"}]}},plz4:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-file-document",clave:"LABORATORIO",title:"Laboratorio",color:"",items:[{icon:"mdi-file-document",title:"Resultados por Servicios",to:{name:"laboratorio.reportes.resultados.servicio"},clave:"ID_LabTipoAnalisisResultados",color:""},{icon:"mdi-file-document",title:"Producion por Área",to:{name:"laboratorio.reportes.produccion.area"},clave:"ID_LabProduccion",color:""},{icon:"mdi-file-document",title:"Producion Diaria",to:{name:"laboratorio.reportes.produccion.diaria"},clave:"ID_LabProduccion",color:""},{icon:"mdi-file-document",title:"Producion por Servicio",to:{name:"laboratorio.reportes.produccion.servicio"},clave:"ID_LabProduccion",color:""},{icon:"mdi-file-document",title:"Examenes por Paciente",to:{name:"laboratorio.reportes.examen.paciente"},clave:"ID_LabProduccion",color:""},{icon:"mdi-file-document",title:"Consolidado por Paciente",to:{name:"laboratorio.reportes.consolidado.mensual.paciente"},clave:"ID_LabProduccion",color:""},{icon:"mdi-file-document",title:"Atenciones Diarias",to:{name:"lb.reportes.atencion.diaria"},clave:"ID_LabProduccion",color:""}]}},t5Ft:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-flask",clave:"LA",title:"Laboratorio",items:[{icon:"mdi-clipboard-edit-outline",title:"Ordenes",to:{name:"laboratorio.orden.index"},clave:"OrdenesPatologia"},{icon:"mdi-account-outline",title:"Personal",to:{name:"personal-index"},clave:"restringido"},{icon:"mdi-notebook-outline",title:"Plantillas",to:{name:"examen-plantillas"},clave:"LabPlantillas"},{icon:"mdi-test-tube",title:"Pruebas",to:{name:"items-plantilla"},clave:"LabPlantillas"}]}},tIt9:function(t,e,i){(t.exports=i("I1BE")(!1)).push([t.i,"",""])},tg1b:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-file-document",clave:"EMERGENCIA",title:"Emergencia",color:"",items:[{icon:"mdi-file-document",title:"Ingresos diarios",to:{name:"hospitalizacion.reporte.emergencia_hospitalizacion_diaria"},clave:"ID_IngresosEmergencia",color:""},{icon:"mdi-file-document-multiple",title:"Ocupación Camas",to:{name:"emer.reporte.ocupacion-camas"},clave:"ID_Emergencia",color:""},{icon:"mdi-file-document-multiple",title:"Diagnóstico Ingreso / Egreso",to:{name:"emer.reportes.diagnostico-emergencia"},clave:"ID_Emergencia",color:""}]}},wMHp:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-file-document",clave:"FARMACIA",title:"Farmacia",color:"",items:[{icon:"mdi-file-document",title:"ICI Diario",to:{name:"farmacia.reporte.ici_diario"},clave:"ID_FormatoICI",color:""},{icon:"mdi-file-document",title:"ICI/IDI Mensual",to:{name:"farmacia.reporte.ici_mensual"},clave:"ID_FormatoICI",color:""},{icon:"mdi-file-document",title:"Saldos por almacén",to:{name:"farmacia.reporte.saldo_almacen"},clave:"id_saldos",color:""},{icon:"mdi-file-document",title:"Consumo por pac/diag",to:{name:"farmacia.reporte.consumo_diagnostico"},clave:"ID_ConsumoporNCuenta",color:""},{icon:"mdi-file-document",title:"Consumo por cuenta",to:{name:"farmacia.reporte.consumo_cuenta"},clave:"ID_ConsumoporNCuenta",color:""},{icon:"mdi-file-document",title:"Consumo de farmacias",to:{name:"farmacia.reporte.consumo_total_mensualizado"},clave:"id_saldos",color:""},{icon:"mdi-file-document",title:"Notas Salida",to:{name:"farmacia.reporte.nota_salida"},clave:"id_saldos",color:""},{icon:"mdi-file-document",title:"Movimientos detallados",to:{name:"farmacia.reporte.movimiento.detallado"},clave:"ID_MovimientodeDocumentosdeEntradaySalida",color:""},{icon:"mdi-file-document",title:"Recetas diarias",to:{name:"farmacia.reporte.recetas.diarias"},clave:"ID_MovimientodeDocumentosdeEntradaySalida",color:""},{icon:"mdi-file-document",title:"Saldos por Almacen Detallado",to:{name:"farmacia.reporte.saldos.detallado"},clave:"id_saldos",color:""}]}},xOMF:function(t,e,i){"use strict";i.r(e),e.default={icon:"img-cirugia",clave:"CQ",title:"Centro Quirúrgico",items:[{icon:"img-sala-de-operaciones",title:"Solicitud SOP",to:{name:"CQ.solicitudSOP"},clave:"SalaOp"},{icon:"img-programacion",title:"Programación SOP",to:{name:"CQ.programacionSOP"},clave:"PCMX"}]}},"yG+c":function(t,e,i){"use strict";i.r(e),e.default={icon:"img-doctor-paciente",clave:"KX",title:"Consulta Externa",items:[{icon:"mdi-calendar",title:"Citas",to:{name:"externa.citas"},clave:"AdmisionCE"},{icon:"mdi-clipboard-account-outline",title:"Atenciones",to:{name:"externa.atenciones"},clave:"AtencionesCE"},{icon:"mdi-heart-pulse",title:"Triajes",to:{name:"ce.triajes"},clave:"AtencionesTriaje"}]}}}]);
>>>>>>> e796d678ec9f5e3a4a4ee6676cf2403fb2fe7cd4
>>>>>>> b0037cdfb31e8b058cf320631f4698802a566277
=======
(window.webpackJsonp=window.webpackJsonp||[]).push([[0],{"/qTW":function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-file-document",clave:"HOSPITALIZACION",title:"Hospitalización",color:"",items:[{icon:"mdi-file-document",title:"Relación de camas",to:{name:"hospitalizacion.reporte.relacion_camas"},clave:"ID_HCamasH",color:""},{icon:"mdi-file-document",title:"Cuentas sin Cod. Prestación",to:{name:"hospitalizacion.reporte.cuentas_sin_codigo_prestacion"},clave:"ID_IngresosHospitalarios",color:""},{icon:"mdi-file-document",title:"Ingresos diarios detallado",to:{name:"hospitalizacion.reporte.emergencia_hospitalizacion_diaria"},clave:"ID_IngresosHospitalarios",color:""},{icon:"mdi-file-document",title:"Ingresos diarios",to:{name:"hospitalizacion.reporte.emergencia_hospitalizacion_diaria_jasper"},clave:"ID_IngresosHospitalarios",color:""},{icon:"mdi-file-document",title:"Diagnóstico Ingreso/Egreso",to:{name:"hospitalizacion.reporte.hospitalizacion_diagnostico"},clave:"ID_IngresosHospitalarios",color:""}]}},"0Kkr":function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-hospital-box-outline",clave:"OX",title:"Oxígeno",items:[{icon:"mdi-file-document-edit-outline",title:"Prescripción",to:{name:"prescripcion"},clave:"OXPRESC"},{icon:"mdi-swap-horizontal",title:"Movimiento contenedores",to:{name:"ox-movimiento-contenedor"},clave:"OXMC"},{icon:"mdi-clipboard-edit-outline",title:"Bienes contenedores",to:{name:"gestion-contenedor"},clave:"OXBC"},{icon:"mdi-transfer",title:"Trasiego",to:{name:"trasiego"},clave:"OXTR"},{icon:"mdi-water-minus",title:"Registro de consumo",to:{name:"registro-consumo"},clave:"OXCO"},{icon:"mdi-water-plus",title:"Registro de ingresos",to:{name:"registro-ingreso"},clave:"OXIN"},{icon:"mdi-shape-circle-plus",title:"Producción",to:{name:"produccion"},clave:"OXPR"},{icon:"mdi-file-document",title:"Reportes",to:{name:"reportes"},clave:"OXRE"}]}},"1+tC":function(t,e,i){var o=i("SNHu");"string"==typeof o&&(o=[[t.i,o,""]]);var n={hmr:!0,transform:void 0,insertInto:void 0};i("aET+")(o,n);o.locals&&(t.exports=o.locals)},"1POu":function(t,e,i){"use strict";i.r(e),e.default={icon:"img-farmacia",clave:"SG",title:"Farmacia",items:[{icon:"img-ventas",title:"Ventas",to:{name:"farmacia.ventas"},clave:"Ventas"},{icon:"mdi-clipboard-arrow-down-outline",title:"Nota Ingreso Farmacia",to:{name:"farmacia.nota.ingreso"},clave:"NIF"}]}},"24gD":function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-tools",clave:"SO",title:"Ajustes SGP",items:[{icon:"mdi-database-import",title:"Migración tarifario",to:{name:"migracion-tarifario"},clave:"FacturacionCatalogoServicios"}]}},"2Gm9":function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-shield-account-outline",clave:"SOP",title:"Soporte",items:[{icon:"mdi-calendar",title:"Reprog. citas",to:{name:"soporte.reprogramacion"},clave:"SORC"},{icon:"mdi-file-document",title:"Corregir SIS",to:{name:"mantenimiento-asegurado"},clave:"SOSIS"},{icon:"mdi-account-voice",title:"Solicitudes",to:{name:"soporte.solicitud"},clave:"SOSOL"},{icon:"mdi-printer-wireless",title:"Printers",to:{name:"soporte.impresoras"}},{icon:"mdi-progress-wrench",title:"Fix Atención SIS",to:{name:"soporte.sis_atencion_fix"}},{icon:"mdi-pill",title:"Discriminar Med/Ins",to:{name:"soporte.discriminar_med_ins"}}]}},"2wj7":function(t,e,i){var o=i("tIt9");"string"==typeof o&&(o=[[t.i,o,""]]);var n={hmr:!0,transform:void 0,insertInto:void 0};i("aET+")(o,n);o.locals&&(t.exports=o.locals)},"3aY+":function(t,e,i){"use strict";i.r(e),e.default={icon:"img-archivador",clave:"KA",title:"Archivo Clínico",items:[{icon:"img-folder-paciente",title:"Pacientes",to:{name:"archivo.pacientes"},clave:"PacienteCE"},{icon:"mdi-text-box-check-outline",title:"Asignación de HC",to:{name:"archivo.archivero"},clave:"Archivero"},{icon:"mdi-text-box-check-outline",title:"Citas Asignadas",to:{name:"archivo.cita-asignada"},clave:"MovimientoHistoria"},{icon:"mdi-text-box-check-outline",title:"Movimiento HC",to:{name:"archivo.movimientohc"},clave:"MovimientoHistoria"},{icon:"mdi-account",title:"Archivero",to:{name:"archivo.archiverohc"},clave:"MovimientoHistoria"},{icon:"img-pergamino",title:"Repositorio S/Cuenta",to:{name:"archivo.antiguas"},clave:"KA.RISC"},{icon:"img-tableta",title:"Repositorio Informatizado",to:{name:"archivo.informatizado"},clave:"KA.RI"}]}},"4Cfa":function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-eye-outline",clave:"SG",title:"Supervisor",items:[{icon:"mdi-shield-key-outline",title:"Tokens",to:{name:"supervisor.tokens"},clave:"EmpleadoX"}]}},"6kN1":function(t,e,i){"use strict";i.r(e),e.default={icon:"img-ambulancia",clave:"KE",title:"Emergencia",items:[{icon:"img-hospital-ingreso",title:"Ingresos",to:{name:"emer.ingresos"},clave:"IngresoTriajeE"},{icon:"img-recepcion",title:"Admisión",to:{name:"emer.admisiones"},clave:"AdmisionConsultorioEmerg"},{icon:"img-registro-medico",title:"Atenciones",to:{name:"emer.atenciones"},clave:"AtencionesE"},{icon:"img-folder-paciente",title:"Pacientes",to:{name:"emer.pacientes"},clave:"PacienteEmerg"}]}},"9P8c":function(t,e,i){"use strict";i.r(e),e.default={icon:"img-nurse",clave:"EN",title:"Enfermería",items:[{icon:"mdi-bed",title:"Recepcion Camas",to:{name:"enfermeria.camas"},clave:"GestionCama"},{icon:"mdi-clipboard-account-outline",title:"Atenciones",to:{name:"enfermeria.atenciones"},clave:"GestionCama"}]}},"BGK+":function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-cash-register",clave:"CA",title:"Caja",items:[{icon:"mdi-account-cash-outline",title:"Gestión",to:{name:"caja.gestion"},clave:"GestionCaja"},{icon:"mdi-cash",title:"Nota de crédito",to:{name:"caja-notacredito"},clave:"NotaCredito"},{icon:"mdi-file-document",title:"Reporte caja diario",to:{name:"caja-reporte"},clave:"GestionCaja"},{icon:"mdi-file-document",title:"Reporte detallado",to:{name:"caja.comprobante.detalle"},clave:"GestionCaja"},{icon:"gif-recibo",title:"Fact control",to:{name:"caja.fact.control"},clave:"FactControl"}]}},CjEL:function(t,e,i){"use strict";i.r(e),e.default={icon:"img-rehabilitacion",clave:"RE",title:"Rehabilitación",items:[{icon:"mdi-file",title:"Ordenes Terapia",to:{name:"rehabilitacion.ordenes-terapias"},clave:"OrdenTerapia"}]}},"D+HP":function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-file-document",clave:"Estadistica",title:"Estadística",color:"",items:[{icon:"mdi-file-document",title:"Egresos Hospitalarios",to:{name:"report.estadistica.egresosHosp"},clave:"ID_EgresosHospitalarios",color:""}]}},DAP0:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-file-document",clave:"CONSULTA EXTERNA",title:"Consulta Externa",color:"",items:[{icon:"mdi-file-document",title:"Ordenes Medicas",to:{name:"ce.ordenes"},clave:"ID_EgresosConsultaExterna(Epicrisis)",color:""},{icon:"mdi-file-document",title:"Imprime Formato HIS",to:{name:"externa.reportes.his"},clave:"ID_ImprimeFormatoHIS",color:""},{icon:"mdi-file-document-multiple",title:"Disponibilidad de Citas",to:{name:"prog.reporte.progMedica"},clave:"ID_ImprimeFormatoHIS",color:""}]}},Dkdq:function(t,e,i){var o={"./archivoclinico.js":"KAGg","./ce.js":"DAP0","./emergencia.js":"tg1b","./estadistica.js":"D+HP","./farmacia.js":"wMHp","./hospitalizacion.js":"/qTW","./laboratorio.js":"plz4"};function n(t){var e=r(t);return i(e)}function r(t){if(!i.o(o,t)){var e=new Error("Cannot find module '"+t+"'");throw e.code="MODULE_NOT_FOUND",e}return o[t]}n.keys=function(){return Object.keys(o)},n.resolve=r,t.exports=n,n.id="Dkdq"},KAGg:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-file-document",clave:"ARCHIVO CLINICO",title:"Archivo clínico",color:"",items:[{icon:"mdi-file-document",title:"Citas Solicitadas",to:{name:"report-hc-solicitudes"},clave:"ID_HCSOLICPORSERV",color:""},{icon:"mdi-file-document",title:"Movimientos",to:{name:"hc.movimientos"},clave:"ID_HCSOLICPORSERV",color:""}]}},P86Z:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-alpha-r-circle",clave:"RC",title:"Refcon",items:[{icon:"mdi-cloud-arrow-up",title:"Referencias",to:{name:"refcon.referencias"},clave:"Referencias"},{icon:"mdi-cloud-arrow-down",title:"Contrareferencias",to:{name:"refcon.contrareferencias"},clave:"Contrareferencias"}]}},Pgpo:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-clipboard-edit-outline",clave:"INVGEN",title:"Inventario",items:[{icon:"mdi-warehouse",title:"Almacenes",to:{name:"invent.almacen"},clave:"INVGENALM"},{icon:"mdi-database-import",title:"Migración SIGA",to:{name:"invent.migracion"},clave:"INVGENALM"}]}},Q0Ew:function(t,e,i){"use strict";i.r(e),e.default={icon:"img-banco-de-sangre",clave:"bs",title:"Banco Sangre",items:[{icon:"img-consentimiento",title:"Selección de Donante",to:{name:"bs.seleccion"},clave:"bs.seleccion"},{icon:"img-gota-de-sangre",title:"Banco Sangre",to:{name:"bs.ordenes"},clave:"BS"}]}},SNHu:function(t,e,i){(t.exports=i("I1BE")(!1)).push([t.i,".sin-notificaciones[data-v-0e25be44]{background-image:linear-gradient(90deg,#00b09b,#96c93d)!important}.ordenes-pendientes[data-v-0e25be44]{background-image:radial-gradient(circle,#fbad3f 0,#fc4646 100%)!important;color:#fff!important;font-weight:700}",""])},W9hi:function(t,e,i){"use strict";i("2wj7")},XW1u:function(t,e,i){var o=i("tUOa");"string"==typeof o&&(o=[[t.i,o,""]]);var n={hmr:!0,transform:void 0,insertInto:void 0};i("aET+")(o,n);o.locals&&(t.exports=o.locals)},Y2Qu:function(t,e,i){"use strict";i("1+tC")},YF1P:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-calendar-clock",clave:"KP",title:"Programación",items:[{icon:"mdi-clipboard-check",title:"Gestión de Turnos",to:{name:"prog.turnos"}},{icon:"mdi-calendar-plus-outline",title:"Calendarizar",to:{name:"prog.programacion"}},{icon:"mdi-calendar",title:"Periodos",to:{name:"prog.periodos"}}]}},cGtd:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-handshake",clave:"IN",title:"Interconsulta",items:[{icon:"mdi-folder-arrow-left-outline",title:"Solicitudes",to:{name:"interconsultas"},clave:"Empleado"}]}},"d+VR":function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-hospital-box",clave:"KH",title:"Hospitalización",items:[{icon:"img-solicitud-hosp",title:"Solicitudes Hosp.",to:{name:"hospitalizacion.orden"},clave:"KH.OH"},{icon:"mdi-file-document-outline",title:"Admisión",to:{name:"hospitalizacion.admision"},clave:"AdmisionHospitalizacion"},{icon:"mdi-doctor",title:"Enfermería",to:{name:"hospitalizacion.enfermeria"},clave:"EnfermeriaHospitalizacion"},{icon:"mdi-bed",title:"Camas",to:{name:"hospitalizacion.camas"},clave:"CamasHospitalizacion"}]}},d4xD:function(t,e,i){"use strict";i.r(e),e.default={icon:"img-config",clave:"KG",title:"General",items:[{icon:"mdi-loupe",title:"Diagnosticos",to:{name:"general.diagnosticos"},clave:"Diagnosticos"},{icon:"mdi-table",title:"Bienes e Insumos",to:{name:"general.bienes-insumos"},clave:"CatalogoBienes"},{icon:"mdi-table",title:"Catalogo de Servicios",to:{name:"general.catalogo-servicios"},clave:"Servicios"},{icon:"mdi-table",title:"Parametros",to:{name:"general.parametros"},clave:"Parametros"},{icon:"mdi-shopping",title:"Ups Hospital",to:{name:"common.ups"},clave:"Especialidades"},{icon:"mdi-store-cog-outline",title:"Servicios Hospital",to:{name:"common.servicio"},clave:"Especialidades"},{icon:"mdi-package-up",title:"Punto Carga",to:{name:"common.puntoCarga"},clave:"Especialidades"},{icon:"mdi-package",title:"Producto / Plan",to:{name:"common.productoPlan"},clave:"Especialidades"},{icon:"mdi-clipboard-account",title:"Fuente Financiamiento",to:{name:"common.fuenteFinanciamiento"},clave:"Especialidades"},{icon:"mdi-store-cog-outline",title:"Consultorios",to:{name:"general.consultorios"},clave:"Especialidades"},{icon:"mdi-monitor",title:"Sistema",to:{name:"general.sistema"},clave:"Sistema"},{icon:"img-comando",title:"Tareas Programadas",to:{name:"general.tareas-programadas"},clave:"Sistema"},{icon:"mdi-table",title:"Catalogo de Profesiones",to:{name:"general.catalogo-profesiones"},clave:"CatalogoProfesiones"},{icon:"mdi-table",title:"Catalogo de Especialidades",to:{name:"general.catalogo-especialidades"},clave:"CatalogoEspecialidades"},{icon:"mdi-table",title:"Tipos de Empleados",to:{name:"general.tipos-empleados"},clave:"TiposEmpleado"},{icon:"mdi-monitor",title:"Transacciones DB",to:{name:"general.transacciones"},clave:"Sistema"}]}},eDit:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-floor-plan",clave:"ALM",title:"Almacén",items:[{icon:"mdi-warehouse",title:"Almacenes",to:{name:"alm.almacen"},clave:"ALMALM"},{icon:"mdi-clipboard-edit-outline",title:"Inventario",to:{name:"alm.inventario"},clave:"ALMINV"},{icon:"mdi-home-import-outline",title:"Ingresos",to:{name:"alm.ingresos"},clave:"ALMING"},{icon:"mdi-file-document-outline",title:"Solicitudes",to:{name:"alm.solicitudes"},clave:"ALMSOL"},{icon:"mdi-swap-horizontal",title:"Movimientos",to:{name:"alm.movimientos"},clave:"ALMMOV"},{icon:"mdi-merge",title:"Saldos",to:{name:"alm.saldos"},clave:"ALMSAL"}]}},exLD:function(t,e,i){var o={"./01consultaExterna.js":"yG+c","./02emergencia.js":"6kN1","./031Refcon.js":"P86Z","./03hospitalizacion.js":"d+VR","./04centroQuirurgico.js":"xOMF","./05laboratorio.js":"t5Ft","./06farmacia.js":"1POu","./07bancoSangre.js":"Q0Ew","./07caja.js":"BGK+","./07enfermeria.js":"9P8c","./08rehabilitacion.js":"CjEL","./09programacion.js":"YF1P","./10archivoClinico.js":"3aY+","./10interconsulta.js":"cGtd","./11sis.js":"pAMy","./12general.js":"d4xD","./common.js":"oiHO","./inventario.js":"Pgpo","./oxigeno.js":"0Kkr","./soporte.js":"2Gm9","./supervisor.js":"4Cfa","./z_almacen.js":"eDit","./z_configuracion.js":"24gD"};function n(t){var e=r(t);return i(e)}function r(t){if(!i.o(o,t)){var e=new Error("Cannot find module '"+t+"'");throw e.code="MODULE_NOT_FOUND",e}return o[t]}n.keys=function(){return Object.keys(o)},n.resolve=r,t.exports=n,n.id="exLD"},l7YP:function(t,e,i){"use strict";i.r(e);var o={props:{showDialog:{type:Boolean,default:!1,required:!0},return:{type:Boolean,default:!1,required:!0}},data:function(){return{valid:!1,password:"",btnLoading:!1,lockState:!0,btnDisable:!1,passwordConfirm:"",errors:[],passRules:[function(t){return!!t||"No se puede dejar este campo vacio"},function(t){return t.length>=6||"Debe de contener más de 6 caracteres"}]}},computed:{dialogState:{get:function(){return this.showDialog},set:function(t){this.password="",this.passwordConfirm="",this.$emit("update:showDialog",t)}}},watch:{password:function(t){t.length>6&&(this.errors=[])}},methods:{checkPass:function(t){return t!=this.password?(this.btnDisable=!0,"La confirmacion no coincide"):(this.btnDisable=!1,!0)},save:function(){var t=this,e=document.querySelector('meta[name="csrf-token"]').getAttribute("content");window.axios.defaults.headers.common["X-CSRF-TOKEN"]=e,this.btnLoading=!0,axios.post("/acount/update",{pass:this.password,passConfirm:this.passwordConfirm}).then((function(e){var i=e.data;200===i.status?(Toast.fire({icon:"success",title:i.message}),location.reload(!0),t.dialogState=!1):Toast.fire({icon:"error",title:i.message})})).catch((function(e){422==e.response.status?(Toast.fire({icon:"error",title:"Los datos ingresados no son validos"}),t.errors=e.response.data.errors):Toast.fire({icon:"error",title:e.response.data.message})})).finally((function(){t.btnLoading=!1}))},close:function(){this.$emit("update:return",!1),this.dialogState=!1},changeIcon:function(){this.lockState=!this.lockState}}},n=i("KHd+"),r=Object(n.a)(o,(function(){var t=this,e=t._self._c;return e("div",{staticClass:"text-center"},[e("v-dialog",{attrs:{width:"500"},model:{value:t.dialogState,callback:function(e){t.dialogState=e},expression:"dialogState"}},[e("v-card",[e("v-card-title",[t._v(" Cambiar contraseña ")]),t._v(" "),e("v-card-text",[e("v-form",{model:{value:t.valid,callback:function(e){t.valid=e},expression:"valid"}},[e("v-container",[e("v-row",[e("v-col",{attrs:{cols:"12"}},[e("v-text-field",{attrs:{rules:t.passRules,"error-messages":t.errors.pass,"append-outer-icon":t.lockState?"mdi-eye-off":"mdi-eye",type:t.lockState?"password":"text",label:"Nueva contraseña",required:""},on:{"click:append-outer":t.changeIcon},model:{value:t.password,callback:function(e){t.password=e},expression:"password"}})],1),t._v(" "),e("v-col",{attrs:{cols:"12"}},[e("v-text-field",{attrs:{"error-messages":t.errors.passConfirm,"append-outer-icon":t.lockState?"mdi-eye-off":"mdi-eye",rules:[t.checkPass],type:t.lockState?"password":"text",label:"Repetir contraseña",required:""},on:{"click:append-outer":t.changeIcon},model:{value:t.passwordConfirm,callback:function(e){t.passwordConfirm=e},expression:"passwordConfirm"}})],1)],1)],1)],1)],1),t._v(" "),e("v-card-actions",{staticClass:"d-flex justify-space-between"},[e("v-btn",{staticClass:"m-2",attrs:{outlined:"",color:"red"},on:{click:t.close}},[t._v(" Cancelar ")]),t._v(" "),e("v-btn",{staticClass:"m-2",attrs:{color:"primary",disabled:t.btnDisable,loading:t.btnLoading},on:{click:t.save}},[t._v("\n          Guardar cambios\n        ")])],1)],1)],1)],1)}),[],!1,null,null,null).exports,a=i("exLD"),c=new Array;a.keys().forEach((function(t){c.push(a(t).default)}));var s=c,l={props:["drawer","miniVariant","clipped","noAction"],computed:{drawerLeft:{get:function(){return this.drawer},set:function(t){this.$emit("update:drawer",t)}},_grupos:function(){var t=this;return(s||[]).map((function(e){return e.items=e.items.filter((function(e){return t.barItem(e.clave)})),e}))}}},u=(i("W9hi"),Object(n.a)(l,(function(){var t=this,e=t._self._c;return e("v-navigation-drawer",{staticStyle:{height:"calc(100%) !important"},attrs:{"mini-variant":t.miniVariant,clipped:t.clipped,fixed:"",app:""},model:{value:t.drawerLeft,callback:function(e){t.drawerLeft=e},expression:"drawerLeft"}},[e("v-list",t._l(t._grupos,(function(i,o){return i.items.length>0&&t.barGroup(i.clave)?e("v-list-group",{key:o,attrs:{value:!1,"no-action":t.noAction},scopedSlots:t._u([{key:"prependIcon",fn:function(){return[e("VueIcon",{attrs:{icon:i.icon}})]},proxy:!0},{key:"activator",fn:function(){return[e("v-list-item-content",[e("v-list-item-title",[e("div",{staticClass:"text-wrap"},[t._v("\n                            "+t._s(i.title)+"\n                        ")])])],1)]},proxy:!0}],null,!0)},[t._v(" "),t._v(" "),t._l(i.items,(function(i,o){return t.barItem(i.clave)?e("v-list-item",{key:o,staticClass:"ml-3",attrs:{to:i.to,router:"",exact:""}},[e("v-list-item-action",[e("VueIcon",{attrs:{icon:i.icon}})],1),t._v(" "),e("v-list-item-content",[e("v-list-item-title",[e("div",{staticClass:"text-wrap",staticStyle:{width:"6rem"}},[t._v("\n                            "+t._s(i.title)+"\n                        ")])])],1)],1):t._e()}))],2):t._e()})),1)],1)}),[],!1,null,"4391311c",null).exports),m=i("L2JU");function d(t){return(d="function"==typeof Symbol&&"symbol"==typeof Symbol.iterator?function(t){return typeof t}:function(t){return t&&"function"==typeof Symbol&&t.constructor===Symbol&&t!==Symbol.prototype?"symbol":typeof t})(t)}function f(t,e){var i=Object.keys(t);if(Object.getOwnPropertySymbols){var o=Object.getOwnPropertySymbols(t);e&&(o=o.filter((function(e){return Object.getOwnPropertyDescriptor(t,e).enumerable}))),i.push.apply(i,o)}return i}function v(t){for(var e=1;e<arguments.length;e++){var i=null!=arguments[e]?arguments[e]:{};e%2?f(Object(i),!0).forEach((function(e){p(t,e,i[e])})):Object.getOwnPropertyDescriptors?Object.defineProperties(t,Object.getOwnPropertyDescriptors(i)):f(Object(i)).forEach((function(e){Object.defineProperty(t,e,Object.getOwnPropertyDescriptor(i,e))}))}return t}function p(t,e,i){return(e=function(t){var e=function(t,e){if("object"!==d(t)||null===t)return t;var i=t[Symbol.toPrimitive];if(void 0!==i){var o=i.call(t,e||"default");if("object"!==d(o))return o;throw new TypeError("@@toPrimitive must return a primitive value.")}return("string"===e?String:Number)(t)}(t,"string");return"symbol"===d(e)?e:String(e)}(e))in t?Object.defineProperty(t,e,{value:i,enumerable:!0,configurable:!0,writable:!0}):t[e]=i,t}var h={data:function(){return{options:[80,90,100,110,120]}},computed:v(v({},Object(m.e)({_zoom:function(t){return t.config.zoom}})),{},{zoom:{get:function(){return this._zoom},set:function(t){this.$store.commit("SET_ZOOM",t)}}}),methods:{onClick:function(t){"-"===t?this.zoom-10>=80&&(this.zoom-=10):"+"===t?this.zoom+10<=120&&(this.zoom+=10):this.zoom=t}}},g=Object(n.a)(h,(function(){var t=this,e=t._self._c;return e("v-card",{attrs:{flat:"",tile:""}},[e("v-card-text",[t._v("\n        ZOOM: "+t._s(t.zoom)+"%\n        "),e("v-card",{staticClass:"text-center",attrs:{tile:"",flat:"",cols:"12"}},[e("v-icon",{attrs:{color:"info"},on:{click:function(e){return t.onClick("-")}}},[t._v("mdi-minus")]),t._v(" "),t._l(t.options,(function(i){return e("v-icon",{key:i,attrs:{color:i==t.zoom?"blue":"grey lighten-2"},on:{click:function(e){return t.onClick(i)}}},[t._v("mdi-circle")])})),t._v(" "),e("v-icon",{attrs:{color:"info"},on:{click:function(e){return t.onClick("+")}}},[t._v("mdi-plus")])],2)],1)],1)}),[],!1,null,null,null).exports;function b(t){return(b="function"==typeof Symbol&&"symbol"==typeof Symbol.iterator?function(t){return typeof t}:function(t){return t&&"function"==typeof Symbol&&t.constructor===Symbol&&t!==Symbol.prototype?"symbol":typeof t})(t)}function y(){y=function(){return e};var t,e={},i=Object.prototype,o=i.hasOwnProperty,n=Object.defineProperty||function(t,e,i){t[e]=i.value},r="function"==typeof Symbol?Symbol:{},a=r.iterator||"@@iterator",c=r.asyncIterator||"@@asyncIterator",s=r.toStringTag||"@@toStringTag";function l(t,e,i){return Object.defineProperty(t,e,{value:i,enumerable:!0,configurable:!0,writable:!0}),t[e]}try{l({},"")}catch(t){l=function(t,e,i){return t[e]=i}}function u(t,e,i,o){var r=e&&e.prototype instanceof h?e:h,a=Object.create(r.prototype),c=new D(o||[]);return n(a,"_invoke",{value:j(t,i,c)}),a}function m(t,e,i){try{return{type:"normal",arg:t.call(e,i)}}catch(t){return{type:"throw",arg:t}}}e.wrap=u;var d="suspendedStart",f="executing",v="completed",p={};function h(){}function g(){}function _(){}var w={};l(w,a,(function(){return this}));var O=Object.getPrototypeOf,S=O&&O(O(A([])));S&&S!==i&&o.call(S,a)&&(w=S);var C=_.prototype=h.prototype=Object.create(w);function E(t){["next","throw","return"].forEach((function(e){l(t,e,(function(t){return this._invoke(e,t)}))}))}function P(t,e){function i(n,r,a,c){var s=m(t[n],t,r);if("throw"!==s.type){var l=s.arg,u=l.value;return u&&"object"==b(u)&&o.call(u,"__await")?e.resolve(u.__await).then((function(t){i("next",t,a,c)}),(function(t){i("throw",t,a,c)})):e.resolve(u).then((function(t){l.value=t,a(l)}),(function(t){return i("throw",t,a,c)}))}c(s.arg)}var r;n(this,"_invoke",{value:function(t,o){function n(){return new e((function(e,n){i(t,o,e,n)}))}return r=r?r.then(n,n):n()}})}function j(e,i,o){var n=d;return function(r,a){if(n===f)throw new Error("Generator is already running");if(n===v){if("throw"===r)throw a;return{value:t,done:!0}}for(o.method=r,o.arg=a;;){var c=o.delegate;if(c){var s=k(c,o);if(s){if(s===p)continue;return s}}if("next"===o.method)o.sent=o._sent=o.arg;else if("throw"===o.method){if(n===d)throw n=v,o.arg;o.dispatchException(o.arg)}else"return"===o.method&&o.abrupt("return",o.arg);n=f;var l=m(e,i,o);if("normal"===l.type){if(n=o.done?v:"suspendedYield",l.arg===p)continue;return{value:l.arg,done:o.done}}"throw"===l.type&&(n=v,o.method="throw",o.arg=l.arg)}}}function k(e,i){var o=i.method,n=e.iterator[o];if(n===t)return i.delegate=null,"throw"===o&&e.iterator.return&&(i.method="return",i.arg=t,k(e,i),"throw"===i.method)||"return"!==o&&(i.method="throw",i.arg=new TypeError("The iterator does not provide a '"+o+"' method")),p;var r=m(n,e.iterator,i.arg);if("throw"===r.type)return i.method="throw",i.arg=r.arg,i.delegate=null,p;var a=r.arg;return a?a.done?(i[e.resultName]=a.value,i.next=e.nextLoc,"return"!==i.method&&(i.method="next",i.arg=t),i.delegate=null,p):a:(i.method="throw",i.arg=new TypeError("iterator result is not an object"),i.delegate=null,p)}function I(t){var e={tryLoc:t[0]};1 in t&&(e.catchLoc=t[1]),2 in t&&(e.finallyLoc=t[2],e.afterLoc=t[3]),this.tryEntries.push(e)}function x(t){var e=t.completion||{};e.type="normal",delete e.arg,t.completion=e}function D(t){this.tryEntries=[{tryLoc:"root"}],t.forEach(I,this),this.reset(!0)}function A(e){if(e||""===e){var i=e[a];if(i)return i.call(e);if("function"==typeof e.next)return e;if(!isNaN(e.length)){var n=-1,r=function i(){for(;++n<e.length;)if(o.call(e,n))return i.value=e[n],i.done=!1,i;return i.value=t,i.done=!0,i};return r.next=r}}throw new TypeError(b(e)+" is not iterable")}return g.prototype=_,n(C,"constructor",{value:_,configurable:!0}),n(_,"constructor",{value:g,configurable:!0}),g.displayName=l(_,s,"GeneratorFunction"),e.isGeneratorFunction=function(t){var e="function"==typeof t&&t.constructor;return!!e&&(e===g||"GeneratorFunction"===(e.displayName||e.name))},e.mark=function(t){return Object.setPrototypeOf?Object.setPrototypeOf(t,_):(t.__proto__=_,l(t,s,"GeneratorFunction")),t.prototype=Object.create(C),t},e.awrap=function(t){return{__await:t}},E(P.prototype),l(P.prototype,c,(function(){return this})),e.AsyncIterator=P,e.async=function(t,i,o,n,r){void 0===r&&(r=Promise);var a=new P(u(t,i,o,n),r);return e.isGeneratorFunction(i)?a:a.next().then((function(t){return t.done?t.value:a.next()}))},E(C),l(C,s,"Generator"),l(C,a,(function(){return this})),l(C,"toString",(function(){return"[object Generator]"})),e.keys=function(t){var e=Object(t),i=[];for(var o in e)i.push(o);return i.reverse(),function t(){for(;i.length;){var o=i.pop();if(o in e)return t.value=o,t.done=!1,t}return t.done=!0,t}},e.values=A,D.prototype={constructor:D,reset:function(e){if(this.prev=0,this.next=0,this.sent=this._sent=t,this.done=!1,this.delegate=null,this.method="next",this.arg=t,this.tryEntries.forEach(x),!e)for(var i in this)"t"===i.charAt(0)&&o.call(this,i)&&!isNaN(+i.slice(1))&&(this[i]=t)},stop:function(){this.done=!0;var t=this.tryEntries[0].completion;if("throw"===t.type)throw t.arg;return this.rval},dispatchException:function(e){if(this.done)throw e;var i=this;function n(o,n){return c.type="throw",c.arg=e,i.next=o,n&&(i.method="next",i.arg=t),!!n}for(var r=this.tryEntries.length-1;r>=0;--r){var a=this.tryEntries[r],c=a.completion;if("root"===a.tryLoc)return n("end");if(a.tryLoc<=this.prev){var s=o.call(a,"catchLoc"),l=o.call(a,"finallyLoc");if(s&&l){if(this.prev<a.catchLoc)return n(a.catchLoc,!0);if(this.prev<a.finallyLoc)return n(a.finallyLoc)}else if(s){if(this.prev<a.catchLoc)return n(a.catchLoc,!0)}else{if(!l)throw new Error("try statement without catch or finally");if(this.prev<a.finallyLoc)return n(a.finallyLoc)}}}},abrupt:function(t,e){for(var i=this.tryEntries.length-1;i>=0;--i){var n=this.tryEntries[i];if(n.tryLoc<=this.prev&&o.call(n,"finallyLoc")&&this.prev<n.finallyLoc){var r=n;break}}r&&("break"===t||"continue"===t)&&r.tryLoc<=e&&e<=r.finallyLoc&&(r=null);var a=r?r.completion:{};return a.type=t,a.arg=e,r?(this.method="next",this.next=r.finallyLoc,p):this.complete(a)},complete:function(t,e){if("throw"===t.type)throw t.arg;return"break"===t.type||"continue"===t.type?this.next=t.arg:"return"===t.type?(this.rval=this.arg=t.arg,this.method="return",this.next="end"):"normal"===t.type&&e&&(this.next=e),p},finish:function(t){for(var e=this.tryEntries.length-1;e>=0;--e){var i=this.tryEntries[e];if(i.finallyLoc===t)return this.complete(i.completion,i.afterLoc),x(i),p}},catch:function(t){for(var e=this.tryEntries.length-1;e>=0;--e){var i=this.tryEntries[e];if(i.tryLoc===t){var o=i.completion;if("throw"===o.type){var n=o.arg;x(i)}return n}}throw new Error("illegal catch attempt")},delegateYield:function(e,i,o){return this.delegate={iterator:A(e),resultName:i,nextLoc:o},"next"===this.method&&(this.arg=t),p}},e}function _(t,e,i,o,n,r,a){try{var c=t[r](a),s=c.value}catch(t){return void i(t)}c.done?e(s):Promise.resolve(s).then(o,n)}var w={data:function(){return{saving:!1}},methods:{onClear:function(){var t,e=this;return(t=y().mark((function t(){return y().wrap((function(t){for(;;)switch(t.prev=t.next){case 0:return t.prev=0,e.saving=!0,t.next=4,axios.get("/cache/clear");case 4:t.sent,e.$toast("info","Cache limpiado!"),t.next=12;break;case 8:t.prev=8,t.t0=t.catch(0),console.error(t.t0.message),e.$toast("error","Error al limpiar cache");case 12:return t.prev=12,e.saving=!1,e.$router.replace({query:null}),window.location.href=window.location.href,t.finish(12);case 17:case"end":return t.stop()}}),t,null,[[0,8,12,17]])})),function(){var e=this,i=arguments;return new Promise((function(o,n){var r=t.apply(e,i);function a(t){_(r,o,n,a,c,"next",t)}function c(t){_(r,o,n,a,c,"throw",t)}a(void 0)}))})()}}},O=Object(n.a)(w,(function(){var t=this,e=t._self._c;return e("v-list-item",{attrs:{disabled:t.saving},on:{click:function(e){return e.preventDefault(),t.onClear()}}},[e("v-list-item-title",[e("v-icon",[t._v("mdi-broom")]),t._v("\n        Limpiar cache\n    ")],1)],1)}),[],!1,null,null,null).exports;function S(t){return(S="function"==typeof Symbol&&"symbol"==typeof Symbol.iterator?function(t){return typeof t}:function(t){return t&&"function"==typeof Symbol&&t.constructor===Symbol&&t!==Symbol.prototype?"symbol":typeof t})(t)}function C(t,e){var i=Object.keys(t);if(Object.getOwnPropertySymbols){var o=Object.getOwnPropertySymbols(t);e&&(o=o.filter((function(e){return Object.getOwnPropertyDescriptor(t,e).enumerable}))),i.push.apply(i,o)}return i}function E(t){for(var e=1;e<arguments.length;e++){var i=null!=arguments[e]?arguments[e]:{};e%2?C(Object(i),!0).forEach((function(e){P(t,e,i[e])})):Object.getOwnPropertyDescriptors?Object.defineProperties(t,Object.getOwnPropertyDescriptors(i)):C(Object(i)).forEach((function(e){Object.defineProperty(t,e,Object.getOwnPropertyDescriptor(i,e))}))}return t}function P(t,e,i){return(e=function(t){var e=function(t,e){if("object"!==S(t)||null===t)return t;var i=t[Symbol.toPrimitive];if(void 0!==i){var o=i.call(t,e||"default");if("object"!==S(o))return o;throw new TypeError("@@toPrimitive must return a primitive value.")}return("string"===e?String:Number)(t)}(t,"string");return"symbol"===S(e)?e:String(e)}(e))in t?Object.defineProperty(t,e,{value:i,enumerable:!0,configurable:!0,writable:!0}):t[e]=i,t}var j={data:function(){return{}},mounted:function(){this.$vuetify.theme.dark=1==this.darkTheme},computed:E(E({},Object(m.e)({_darkTheme:function(t){return t.config.darkTheme}})),{},{darkTheme:{get:function(){return this._darkTheme},set:function(t){this.$vuetify.theme.dark=1==t,this.$store.commit("SET_DARK_THEME",t)}}})};function k(t){return(k="function"==typeof Symbol&&"symbol"==typeof Symbol.iterator?function(t){return typeof t}:function(t){return t&&"function"==typeof Symbol&&t.constructor===Symbol&&t!==Symbol.prototype?"symbol":typeof t})(t)}function I(t,e){var i=Object.keys(t);if(Object.getOwnPropertySymbols){var o=Object.getOwnPropertySymbols(t);e&&(o=o.filter((function(e){return Object.getOwnPropertyDescriptor(t,e).enumerable}))),i.push.apply(i,o)}return i}function x(t){for(var e=1;e<arguments.length;e++){var i=null!=arguments[e]?arguments[e]:{};e%2?I(Object(i),!0).forEach((function(e){D(t,e,i[e])})):Object.getOwnPropertyDescriptors?Object.defineProperties(t,Object.getOwnPropertyDescriptors(i)):I(Object(i)).forEach((function(e){Object.defineProperty(t,e,Object.getOwnPropertyDescriptor(i,e))}))}return t}function D(t,e,i){return(e=function(t){var e=function(t,e){if("object"!==k(t)||null===t)return t;var i=t[Symbol.toPrimitive];if(void 0!==i){var o=i.call(t,e||"default");if("object"!==k(o))return o;throw new TypeError("@@toPrimitive must return a primitive value.")}return("string"===e?String:Number)(t)}(t,"string");return"symbol"===k(e)?e:String(e)}(e))in t?Object.defineProperty(t,e,{value:i,enumerable:!0,configurable:!0,writable:!0}):t[e]=i,t}var A={props:["rightDrawer","right"],components:{ZoomPicker:g,ClearCache:O,ModoTema:Object(n.a)(j,(function(){var t=this,e=t._self._c;return e("v-card",{attrs:{flat:"",tile:""}},[e("v-card-text",[e("v-switch",{attrs:{dense:"","hide-details":"auto",inset:"",label:"Tema oscuro","true-value":"1","false-value":"0"},model:{value:t.darkTheme,callback:function(e){t.darkTheme=e},expression:"darkTheme"}})],1)],1)}),[],!1,null,null,null).exports},data:function(){return{items:[{value:80,text:"80%"},{value:90,text:"90%"},{value:100,text:"100%"},{value:110,text:"110%"},{value:120,text:"120%"}]}},watch:{zoom:function(t){localStorage.setItem("zoom",t)}},computed:x(x({},Object(m.e)({zoom:function(t){return t.config.zoom}})),{},{_zoom:{get:function(){return this.zoom},set:function(t){this.$store.commit("SET_ZOOM",t)}},_rightDrawer:{get:function(){return this.rightDrawer},set:function(t){this.$emit("update:rightDrawer",t)}},_right:{get:function(){return this.right},set:function(t){this.$emit("update:right",t)}}}),methods:{openConsultaColegioMedico:function(){this.$refs.ConsultaColegioMedico.open()}}},L=Object(n.a)(A,(function(){var t=this,e=t._self._c;return e("v-navigation-drawer",{attrs:{right:t._right,temporary:"",fixed:""},model:{value:t._rightDrawer,callback:function(e){t._rightDrawer=e},expression:"_rightDrawer"}},[e("v-list",[e("v-list-item",[e("v-list-item-title",[t._v("CONFIGURACION")])],1),t._v(" "),e("v-divider",{staticClass:"ma-0"}),t._v(" "),e("ZoomPicker"),t._v(" "),e("v-divider",{staticClass:"ma-0"}),t._v(" "),e("ClearCache"),t._v(" "),e("v-divider",{staticClass:"ma-0"}),t._v(" "),e("ModoTema"),t._v(" "),e("v-divider",{staticClass:"ma-0"}),t._v(" "),e("v-list-item",{on:{click:function(e){return e.preventDefault(),t.openConsultaColegioMedico.apply(null,arguments)}}},[e("v-list-item-title",[e("v-icon",[t._v("mdi-magnify")]),t._v("\n                Colegio Médico\n            ")],1),t._v(" "),e("ConsultaColegioMedico",{ref:"ConsultaColegioMedico"})],1)],1)],1)}),[],!1,null,null,null).exports,T={computed:{notifications:{get:function(){return this.$store.getters.GET_NOTIFICATIONS}},numberNotifications:{get:function(){return this.$store.getters.GET_NOTIFICATIONS.length}},tieneNotificaciones:{get:function(){return 0!==this.$store.getters.GET_NOTIFICATIONS.length}}},created:function(){},methods:{clearNotifications:function(){this.$store.dispatch("CLEAR_NOTIFICATIONS")},dispachEvent:function(t){this.$store.dispatch("DISPATCH_EVENT",t)}}},R=(i("Y2Qu"),Object(n.a)(T,(function(){var t=this,e=t._self._c;return e("v-menu",{attrs:{bottom:"",left:"","open-on-hover":""},scopedSlots:t._u([{key:"activator",fn:function(i){var o=i.on,n=i.attrs;return[e("v-badge",{staticClass:"mx-3",attrs:{color:0===t.numberNotifications?"primary":"error",content:t.numberNotifications,value:t.numberNotifications,left:""}},[e("v-icon",t._g(t._b({attrs:{color:0===t.numberNotifications?"primary":"error"}},"v-icon",n,!1),o),[t._v("\n        mdi-bell-outline\n      ")])],1)]}}])},[t._v(" "),e("v-list",{staticClass:"overflow-y-auto my-0 py-0",attrs:{"max-height":"400"}},[t.tieneNotificaciones?t._e():e("v-list-item",{staticClass:"sin-notificaciones"},[e("v-list-item-title",[t._v("No tiene notificaciónes")])],1),t._v(" "),t._l(t.notifications,(function(i,o){return e("v-list-item",{key:o,class:i.class,on:{click:function(e){return t.dispachEvent(i)}}},[e("v-list-item-subtitle",[t._v(t._s(i.message))])],1)})),t._v(" "),t.tieneNotificaciones?e("v-divider",{staticClass:"my-0 py-0"}):t._e(),t._v(" "),t.tieneNotificaciones?e("v-list-item",{on:{click:function(e){return t.clearNotifications()}}},[e("v-list-item-subtitle",[t._v("Limpiar Notificaciones")])],1):t._e()],2)],1)}),[],!1,null,"0e25be44",null).exports),N=i("Dkdq"),F=new Array;N.keys().forEach((function(t){F.push(N(t).default)}));var M=F;function z(t){return(z="function"==typeof Symbol&&"symbol"==typeof Symbol.iterator?function(t){return typeof t}:function(t){return t&&"function"==typeof Symbol&&t.constructor===Symbol&&t!==Symbol.prototype?"symbol":typeof t})(t)}function G(t,e){var i=Object.keys(t);if(Object.getOwnPropertySymbols){var o=Object.getOwnPropertySymbols(t);e&&(o=o.filter((function(e){return Object.getOwnPropertyDescriptor(t,e).enumerable}))),i.push.apply(i,o)}return i}function H(t,e,i){return(e=function(t){var e=function(t,e){if("object"!==z(t)||null===t)return t;var i=t[Symbol.toPrimitive];if(void 0!==i){var o=i.call(t,e||"default");if("object"!==z(o))return o;throw new TypeError("@@toPrimitive must return a primitive value.")}return("string"===e?String:Number)(t)}(t,"string");return"symbol"===z(e)?e:String(e)}(e))in t?Object.defineProperty(t,e,{value:i,enumerable:!0,configurable:!0,writable:!0}):t[e]=i,t}var $={components:{passwordForm:r,navegationDrawerLeft:u,notifications:R,NavegationDrawerRight:L},props:["user"],data:function(){return{darkTheme:!1,clipped:!1,returnPassForm:!1,showReports:!1,showPassForm:!1,VueEnv:"development",LaravelEnv:"local",drawer:!1,fixed:!1,noAction:!1,miniVariant:!1,right:!0,rightDrawer:!1,title:"JOEL TORRES FARRO",idUser:null,ReportGroups:[]}},mounted:function(){var t=this.$store.getters.GET_USER;this.title="".concat(t.Nombres," ").concat(t.ApellidoPaterno," ").concat(t.ApellidoMaterno);var e=this.$store.getters.GET_USER_ID+"|"+this.$store.getters.GET_USER_FULLNAME;window.axios.defaults.headers.common["X-User-Agent"]=e,this.idUser=t.IdEmpleado,this.title=this.title.toUpperCase(),this.VueEnv=this.$store.getters.GET_ENV_VUE,this.LaravelEnv=this.$store.getters.GET_ENV_LARAVEL,this.ReportGroups=M,this.$store.commit("SET_ZOOM",this.zoom),this.startSocket()},computed:function(t){for(var e=1;e<arguments.length;e++){var i=null!=arguments[e]?arguments[e]:{};e%2?G(Object(i),!0).forEach((function(e){H(t,e,i[e])})):Object.getOwnPropertyDescriptors?Object.defineProperties(t,Object.getOwnPropertyDescriptors(i)):G(Object(i)).forEach((function(e){Object.defineProperty(t,e,Object.getOwnPropertyDescriptor(i,e))}))}return t}({themeMessage:function(){return!0===this.darkTheme?"MODO DIA":"MODO NOCHE"}},Object(m.e)({zoom:function(t){return t.config.zoom}})),beforeDestroy:function(){this.finishSocket()},methods:{startSocket:function(){var t=this;Echo.private("auth").listen(".watch-printers",(function(e){var i=e.payload;t.$store.commit("printer/SET_CONNECTIONS",i)}))},finishSocket:function(){Echo.leave("auth")},changeTheme:function(){this.$vuetify.theme.dark=!this.darkTheme,this.darkTheme=!this.darkTheme},update:function(){var t=this;axios.get("/cache/clear").then((function(t){})).finally((function(){t.$router.replace({query:null}),window.location.reload(!0)}))},logout:function(){var t=document.querySelector('meta[name="csrf-token"]').getAttribute("content");window.axios.defaults.headers.common["X-CSRF-TOKEN"]=t,axios.post("/logout").then((function(t){window.location.reload(!0)})).catch((function(t){console.log(t.config)}))}}},V=(i("y0JV"),Object(n.a)($,(function(){var t=this,e=t._self._c;return e("v-app",{attrs:{dark:""}},[e("navegation-drawer-left",{attrs:{drawer:t.drawer,clipped:t.clipped,miniVariant:t.miniVariant,noAction:t.noAction},on:{"update:drawer":function(e){t.drawer=e},"update:clipped":function(e){t.clipped=e},"update:miniVariant":function(e){t.miniVariant=e},"update:mini-variant":function(e){t.miniVariant=e},"update:noAction":function(e){t.noAction=e},"update:no-action":function(e){t.noAction=e}}}),t._v(" "),e("v-app-bar",{attrs:{"clipped-left":t.clipped,fixed:"",app:""}},[e("v-app-bar-nav-icon",{on:{click:function(e){e.stopPropagation(),t.drawer=!t.drawer}}}),t._v(" "),e("v-btn",{attrs:{icon:""},on:{click:function(e){return t.$router.push({name:"home.logs"})}}},[e("v-icon",[t._v("mdi-home")])],1),t._v(" "),e("v-toolbar-title",[e("v-menu",{attrs:{bottom:"","offset-y":""},scopedSlots:t._u([{key:"activator",fn:function(i){var o=i.on,n=i.attrs;return[e("v-btn",t._g(t._b({staticClass:"ma-2",attrs:{text:""}},"v-btn",n,!1),o),[e("v-icon",{attrs:{left:"",dark:""}},[t._v("mdi-account-circle-outline\n                        ")]),t._v("\n                        "+t._s(t.title)+"\n                        "),e("v-icon",{attrs:{right:"",dark:""}},[t._v(" mdi-arrow-down-drop-circle-outline ")])],1)]}}])},[t._v(" "),e("v-list",[e("v-list-item",{on:{click:function(e){t.showPassForm=!0}}},[e("v-list-item-action",[e("v-icon",{attrs:{light:""}},[t._v("mdi-shield-lock-outline")])],1),t._v(" "),e("v-list-item-title",[t._v("Cambiar clave web")])],1),t._v(" "),e("v-list-item",{on:{click:function(e){return t.$router.push({name:"home.logs"})}}},[e("v-list-item-action",[e("v-icon",{attrs:{light:""}},[t._v("mdi-fingerprint")])],1),t._v(" "),e("v-list-item-title",[t._v("Registro de actividades")])],1),t._v(" "),e("v-list-item",{on:{click:t.logout}},[e("v-list-item-action",[e("v-icon",{attrs:{light:""}},[t._v("mdi-power-standby")])],1),t._v(" "),e("v-list-item-title",[t._v("Cerrar sesión")])],1)],1)],1),t._v(" "),e("v-menu",{attrs:{bottom:"","offset-y":"",value:t.showReports},scopedSlots:t._u([{key:"activator",fn:function(i){var o=i.on,n=i.attrs;return[e("v-btn",t._g(t._b({staticClass:"ma-2",attrs:{text:""},on:{click:function(e){t.showReports=!0}}},"v-btn",n,!1),o),[e("v-icon",{attrs:{left:"",dark:""}},[t._v("mdi-file-document")]),t._v("\n                        REPORTES\n                        "),e("v-icon",{attrs:{right:"",dark:""}},[t._v(" mdi-arrow-down-drop-circle-outline ")])],1)]}}])},[t._v(" "),e("v-list",{staticClass:"py-0"},t._l(t.ReportGroups,(function(i,o){return t.$canReportGroup(i.clave)?e("v-menu",{key:o,attrs:{top:"","offset-x":"","open-on-hover":""},scopedSlots:t._u([{key:"activator",fn:function(o){var n=o.on,r=o.attrs;return[e("v-list-item",t._g(t._b({attrs:{link:""}},"v-list-item",r,!1),n),[e("v-list-item-title",[e("v-icon",{attrs:{light:"",color:i.color}},[t._v(t._s(i.icon))]),t._v("\n                                    "+t._s(i.title)+"\n                                ")],1)],1)]}}],null,!0)},[t._v(" "),e("v-list",{staticClass:"py-0",attrs:{dense:""}},t._l(i.items,(function(i,o){return t.canReportItem(i.clave)?e("v-list-item",{key:o,attrs:{to:i.to,link:"",router:"",exact:""},on:{click:function(e){t.showReports=!1}}},[e("v-list-item-action",[e("v-icon",[t._v(t._s(i.icon))])],1),t._v(" "),e("v-list-item-content",[e("v-list-item-title",[e("div",{staticClass:"text-wrap",staticStyle:{width:"6rem"}},[t._v("\n                                            "+t._s(i.title)+"\n                                        ")])])],1)],1):t._e()})),1)],1):t._e()})),1)],1)],1),t._v(" "),e("v-spacer"),t._v(" "),"development"===t.VueEnv?e("v-chip",{staticClass:"ma-2",attrs:{color:"#3FB27F",outlined:""}},[e("v-icon",[t._v(" mdi-vuejs")])],1):t._e(),t._v(" "),"local"===t.LaravelEnv?e("v-chip",{staticClass:"ma-2",attrs:{color:"#FF2D20",outlined:""}},[e("v-icon",[t._v(" mdi-laravel")])],1):t._e(),t._v(" "),e("ConsultaReniec",{ref:"ConsultaReniec",attrs:{"show-open-btn":!1,"hide-button-accept":""}}),t._v(" "),e("v-btn",{attrs:{icon:""}},[e("v-avatar",{attrs:{color:"#7e0047",size:"38",title:"Buscar Reniec"},on:{click:function(e){return t.$refs.ConsultaReniec.open()}}},[e("span",{staticClass:"white--text"},[e("b",[t._v("RE")])])])],1),t._v(" "),e("ConsultaFiliacionSis",{ref:"ConsultaFiliacion",attrs:{"show-open-btn":!1,"hide-button-accept":""}}),t._v(" "),e("v-btn",{attrs:{icon:""}},[e("v-avatar",{attrs:{color:"#00609A",size:"38",title:"Buscar Filiación"},on:{click:function(e){return t.$refs.ConsultaFiliacion.open()}}},[e("span",{staticClass:"white--text"},[e("b",[t._v("SIS")])])])],1),t._v(" "),e("ConsultaReferencia",{ref:"ConsultaReferencia"}),t._v(" "),e("v-btn",{attrs:{icon:""}},[e("v-avatar",{attrs:{color:"#339DBF",size:"38",title:"Buscar Referencia"},on:{click:function(e){return t.$refs.ConsultaReferencia.open()}}},[e("span",{staticClass:"white--text"},[e("b",[t._v("RC")])])])],1),t._v(" "),e("v-btn",{attrs:{fab:"",dark:"",outlined:"",title:"Actualizar",small:"",color:"primary"},on:{click:t.update}},[e("v-icon",[t._v("mdi-refresh")])],1),t._v(" "),e("v-btn",{attrs:{icon:""},on:{click:function(e){e.stopPropagation(),t.rightDrawer=!t.rightDrawer}}},[e("v-icon",[t._v("mdi-cog")])],1)],1),t._v(" "),e("v-main",[e("div",[e("transition",{attrs:{mode:"out-in"}},[e("router-view")],1)],1)]),t._v(" "),e("navegation-drawer-right",{attrs:{id:"custom-nav-right",right:t.right,rightDrawer:t.rightDrawer},on:{"update:right":function(e){t.right=e},"update:rightDrawer":function(e){t.rightDrawer=e},"update:right-drawer":function(e){t.rightDrawer=e}}}),t._v(" "),e("password-form",{attrs:{showDialog:t.showPassForm,return:t.returnPassForm},on:{"update:showDialog":function(e){t.showPassForm=e},"update:show-dialog":function(e){t.showPassForm=e},"update:return":function(e){t.returnPassForm=e}}}),t._v(" "),e("v-footer",{attrs:{fixed:"",app:"",inset:"",id:"footer-wrapper"}},[e("strong",[t._v(t._s((new Date).getFullYear())+" - Pakamuros Soft")]),t._v(" "),e("v-spacer"),t._v(" "),e("v-img",{attrs:{src:"/img/BuenasPracticasServir.png","max-width":"11rem","max-height":"2rem"}}),t._v(" "),e("v-img",{attrs:{src:"/img/PcmLogo.png","max-width":"11rem","max-height":"2rem"}})],1)],1)}),[],!1,null,"807f83b6",null));e.default=V.exports},oiHO:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-shield-lock",clave:"SG",title:"Seguridad",items:[{icon:"mdi-account-group",title:"Empleados",to:{name:"common.seguridad.empleados"},clave:"Empleado"},{icon:"mdi-tag-multiple",title:"Roles",to:{name:"common.seguridad.roles"},clave:"Roles"}]}},pAMy:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-alpha-s-circle",clave:"SI",title:"SIS",items:[{icon:"mdi-file-document-edit-outline",title:"Registro",to:{name:"sis.fua.registros"},clave:"Fuas"},{icon:"mdi-package",title:"Paquetes",to:{name:"sis.fua.paquetes"},clave:"SisPaquetes"},{icon:"mdi-file-check-outline",title:"Fuas Enviados",to:{name:"sis.fua.enviados"},clave:"SisEnviados"},{icon:"mdi-file-cancel-outline",title:"Fuas Observados",to:{name:"sis.fua.observados"},clave:"SisObservados"},{icon:"mdi-calendar",title:"Periodos",to:{name:"sis.periodos"},clave:"SisPeriodos"},{icon:"mdi-database",title:"Sincronizar Catalogo",to:{name:"sis.sync-catalogo"},clave:"SyncCatalogos"}]}},plz4:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-file-document",clave:"LABORATORIO",title:"Laboratorio",color:"",items:[{icon:"mdi-file-document",title:"Resultados por Servicios",to:{name:"laboratorio.reportes.resultados.servicio"},clave:"ID_LabTipoAnalisisResultados",color:""},{icon:"mdi-file-document",title:"Producion por Área",to:{name:"laboratorio.reportes.produccion.area"},clave:"ID_LabProduccion",color:""},{icon:"mdi-file-document",title:"Producion Diaria",to:{name:"laboratorio.reportes.produccion.diaria"},clave:"ID_LabProduccion",color:""},{icon:"mdi-file-document",title:"Producion por Servicio",to:{name:"laboratorio.reportes.produccion.servicio"},clave:"ID_LabProduccion",color:""},{icon:"mdi-file-document",title:"Examenes por Paciente",to:{name:"laboratorio.reportes.examen.paciente"},clave:"ID_LabProduccion",color:""},{icon:"mdi-file-document",title:"Consolidado por Paciente",to:{name:"laboratorio.reportes.consolidado.mensual.paciente"},clave:"ID_LabProduccion",color:""},{icon:"mdi-file-document",title:"Atenciones Diarias",to:{name:"lb.reportes.atencion.diaria"},clave:"ID_LabProduccion",color:""}]}},t5Ft:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-flask",clave:"LA",title:"Laboratorio",items:[{icon:"mdi-clipboard-edit-outline",title:"Ordenes",to:{name:"laboratorio.orden.index"},clave:"OrdenesPatologia"},{icon:"mdi-account-outline",title:"Personal",to:{name:"personal-index"},clave:"restringido"},{icon:"mdi-notebook-outline",title:"Plantillas",to:{name:"examen-plantillas"},clave:"LabPlantillas"},{icon:"mdi-test-tube",title:"Pruebas",to:{name:"items-plantilla"},clave:"LabPlantillas"}]}},tIt9:function(t,e,i){(t.exports=i("I1BE")(!1)).push([t.i,"",""])},tUOa:function(t,e,i){(t.exports=i("I1BE")(!1)).push([t.i,".v-enter-active[data-v-807f83b6],.v-leave-active[data-v-807f83b6]{transition:opacity .3s}.v-enter[data-v-807f83b6],.v-leave-to[data-v-807f83b6]{opacity:0}#footer-wrapper *[data-v-807f83b6]{display:none}#footer-wrapper:hover *[data-v-807f83b6]{display:block}",""])},tg1b:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-file-document",clave:"EMERGENCIA",title:"Emergencia",color:"",items:[{icon:"mdi-file-document",title:"Ingresos diarios",to:{name:"hospitalizacion.reporte.emergencia_hospitalizacion_diaria"},clave:"ID_IngresosEmergencia",color:""},{icon:"mdi-file-document-multiple",title:"Ocupación Camas",to:{name:"emer.reporte.ocupacion-camas"},clave:"ID_Emergencia",color:""},{icon:"mdi-file-document-multiple",title:"Diagnóstico Ingreso / Egreso",to:{name:"emer.reportes.diagnostico-emergencia"},clave:"ID_Emergencia",color:""}]}},wMHp:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-file-document",clave:"FARMACIA",title:"Farmacia",color:"",items:[{icon:"mdi-file-document",title:"ICI Diario",to:{name:"farmacia.reporte.ici_diario"},clave:"ID_FormatoICI",color:""},{icon:"mdi-file-document",title:"ICI/IDI Mensual",to:{name:"farmacia.reporte.ici_mensual"},clave:"ID_FormatoICI",color:""},{icon:"mdi-file-document",title:"Saldos por almacén",to:{name:"farmacia.reporte.saldo_almacen"},clave:"id_saldos",color:""},{icon:"mdi-file-document",title:"Consumo por pac/diag",to:{name:"farmacia.reporte.consumo_diagnostico"},clave:"ID_ConsumoporNCuenta",color:""},{icon:"mdi-file-document",title:"Consumo por cuenta",to:{name:"farmacia.reporte.consumo_cuenta"},clave:"ID_ConsumoporNCuenta",color:""},{icon:"mdi-file-document",title:"Consumo de farmacias",to:{name:"farmacia.reporte.consumo_total_mensualizado"},clave:"id_saldos",color:""},{icon:"mdi-file-document",title:"Notas Salida",to:{name:"farmacia.reporte.nota_salida"},clave:"id_saldos",color:""},{icon:"mdi-file-document",title:"Movimientos detallados",to:{name:"farmacia.reporte.movimiento.detallado"},clave:"ID_MovimientodeDocumentosdeEntradaySalida",color:""},{icon:"mdi-file-document",title:"Recetas diarias",to:{name:"farmacia.reporte.recetas.diarias"},clave:"ID_MovimientodeDocumentosdeEntradaySalida",color:""},{icon:"mdi-file-document",title:"Saldos por Almacen Detallado",to:{name:"farmacia.reporte.saldos.detallado"},clave:"id_saldos",color:""}]}},xOMF:function(t,e,i){"use strict";i.r(e),e.default={icon:"img-cirugia",clave:"CQ",title:"Centro Quirúrgico",items:[{icon:"img-sala-de-operaciones",title:"Solicitud SOP",to:{name:"CQ.solicitudSOP"},clave:"SalaOp"},{icon:"img-programacion",title:"Programación SOP",to:{name:"CQ.programacionSOP"},clave:"PCMX"}]}},y0JV:function(t,e,i){"use strict";i("XW1u")},"yG+c":function(t,e,i){"use strict";i.r(e),e.default={icon:"img-doctor-paciente",clave:"KX",title:"Consulta Externa",items:[{icon:"mdi-calendar",title:"Citas",to:{name:"externa.citas"},clave:"AdmisionCE"},{icon:"mdi-clipboard-account-outline",title:"Atenciones",to:{name:"externa.atenciones"},clave:"AtencionesCE"},{icon:"mdi-heart-pulse",title:"Triajes",to:{name:"ce.triajes"},clave:"AtencionesTriaje"}]}}}]);
>>>>>>> 3ee94b7df3c4dbd75db5c5f7d5a03cf121b334ce
