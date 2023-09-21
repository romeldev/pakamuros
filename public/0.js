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
function _typeof(obj) { "@babel/helpers - typeof"; return _typeof = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function (obj) { return typeof obj; } : function (obj) { return obj && "function" == typeof Symbol && obj.constructor === Symbol && obj !== Symbol.prototype ? "symbol" : typeof obj; }, _typeof(obj); }
function _regeneratorRuntime() { "use strict"; /*! regenerator-runtime -- Copyright (c) 2014-present, Facebook, Inc. -- license (MIT): https://github.com/facebook/regenerator/blob/main/LICENSE */ _regeneratorRuntime = function _regeneratorRuntime() { return exports; }; var exports = {}, Op = Object.prototype, hasOwn = Op.hasOwnProperty, defineProperty = Object.defineProperty || function (obj, key, desc) { obj[key] = desc.value; }, $Symbol = "function" == typeof Symbol ? Symbol : {}, iteratorSymbol = $Symbol.iterator || "@@iterator", asyncIteratorSymbol = $Symbol.asyncIterator || "@@asyncIterator", toStringTagSymbol = $Symbol.toStringTag || "@@toStringTag"; function define(obj, key, value) { return Object.defineProperty(obj, key, { value: value, enumerable: !0, configurable: !0, writable: !0 }), obj[key]; } try { define({}, ""); } catch (err) { define = function define(obj, key, value) { return obj[key] = value; }; } function wrap(innerFn, outerFn, self, tryLocsList) { var protoGenerator = outerFn && outerFn.prototype instanceof Generator ? outerFn : Generator, generator = Object.create(protoGenerator.prototype), context = new Context(tryLocsList || []); return defineProperty(generator, "_invoke", { value: makeInvokeMethod(innerFn, self, context) }), generator; } function tryCatch(fn, obj, arg) { try { return { type: "normal", arg: fn.call(obj, arg) }; } catch (err) { return { type: "throw", arg: err }; } } exports.wrap = wrap; var ContinueSentinel = {}; function Generator() {} function GeneratorFunction() {} function GeneratorFunctionPrototype() {} var IteratorPrototype = {}; define(IteratorPrototype, iteratorSymbol, function () { return this; }); var getProto = Object.getPrototypeOf, NativeIteratorPrototype = getProto && getProto(getProto(values([]))); NativeIteratorPrototype && NativeIteratorPrototype !== Op && hasOwn.call(NativeIteratorPrototype, iteratorSymbol) && (IteratorPrototype = NativeIteratorPrototype); var Gp = GeneratorFunctionPrototype.prototype = Generator.prototype = Object.create(IteratorPrototype); function defineIteratorMethods(prototype) { ["next", "throw", "return"].forEach(function (method) { define(prototype, method, function (arg) { return this._invoke(method, arg); }); }); } function AsyncIterator(generator, PromiseImpl) { function invoke(method, arg, resolve, reject) { var record = tryCatch(generator[method], generator, arg); if ("throw" !== record.type) { var result = record.arg, value = result.value; return value && "object" == _typeof(value) && hasOwn.call(value, "__await") ? PromiseImpl.resolve(value.__await).then(function (value) { invoke("next", value, resolve, reject); }, function (err) { invoke("throw", err, resolve, reject); }) : PromiseImpl.resolve(value).then(function (unwrapped) { result.value = unwrapped, resolve(result); }, function (error) { return invoke("throw", error, resolve, reject); }); } reject(record.arg); } var previousPromise; defineProperty(this, "_invoke", { value: function value(method, arg) { function callInvokeWithMethodAndArg() { return new PromiseImpl(function (resolve, reject) { invoke(method, arg, resolve, reject); }); } return previousPromise = previousPromise ? previousPromise.then(callInvokeWithMethodAndArg, callInvokeWithMethodAndArg) : callInvokeWithMethodAndArg(); } }); } function makeInvokeMethod(innerFn, self, context) { var state = "suspendedStart"; return function (method, arg) { if ("executing" === state) throw new Error("Generator is already running"); if ("completed" === state) { if ("throw" === method) throw arg; return doneResult(); } for (context.method = method, context.arg = arg;;) { var delegate = context.delegate; if (delegate) { var delegateResult = maybeInvokeDelegate(delegate, context); if (delegateResult) { if (delegateResult === ContinueSentinel) continue; return delegateResult; } } if ("next" === context.method) context.sent = context._sent = context.arg;else if ("throw" === context.method) { if ("suspendedStart" === state) throw state = "completed", context.arg; context.dispatchException(context.arg); } else "return" === context.method && context.abrupt("return", context.arg); state = "executing"; var record = tryCatch(innerFn, self, context); if ("normal" === record.type) { if (state = context.done ? "completed" : "suspendedYield", record.arg === ContinueSentinel) continue; return { value: record.arg, done: context.done }; } "throw" === record.type && (state = "completed", context.method = "throw", context.arg = record.arg); } }; } function maybeInvokeDelegate(delegate, context) { var methodName = context.method, method = delegate.iterator[methodName]; if (undefined === method) return context.delegate = null, "throw" === methodName && delegate.iterator["return"] && (context.method = "return", context.arg = undefined, maybeInvokeDelegate(delegate, context), "throw" === context.method) || "return" !== methodName && (context.method = "throw", context.arg = new TypeError("The iterator does not provide a '" + methodName + "' method")), ContinueSentinel; var record = tryCatch(method, delegate.iterator, context.arg); if ("throw" === record.type) return context.method = "throw", context.arg = record.arg, context.delegate = null, ContinueSentinel; var info = record.arg; return info ? info.done ? (context[delegate.resultName] = info.value, context.next = delegate.nextLoc, "return" !== context.method && (context.method = "next", context.arg = undefined), context.delegate = null, ContinueSentinel) : info : (context.method = "throw", context.arg = new TypeError("iterator result is not an object"), context.delegate = null, ContinueSentinel); } function pushTryEntry(locs) { var entry = { tryLoc: locs[0] }; 1 in locs && (entry.catchLoc = locs[1]), 2 in locs && (entry.finallyLoc = locs[2], entry.afterLoc = locs[3]), this.tryEntries.push(entry); } function resetTryEntry(entry) { var record = entry.completion || {}; record.type = "normal", delete record.arg, entry.completion = record; } function Context(tryLocsList) { this.tryEntries = [{ tryLoc: "root" }], tryLocsList.forEach(pushTryEntry, this), this.reset(!0); } function values(iterable) { if (iterable) { var iteratorMethod = iterable[iteratorSymbol]; if (iteratorMethod) return iteratorMethod.call(iterable); if ("function" == typeof iterable.next) return iterable; if (!isNaN(iterable.length)) { var i = -1, next = function next() { for (; ++i < iterable.length;) if (hasOwn.call(iterable, i)) return next.value = iterable[i], next.done = !1, next; return next.value = undefined, next.done = !0, next; }; return next.next = next; } } return { next: doneResult }; } function doneResult() { return { value: undefined, done: !0 }; } return GeneratorFunction.prototype = GeneratorFunctionPrototype, defineProperty(Gp, "constructor", { value: GeneratorFunctionPrototype, configurable: !0 }), defineProperty(GeneratorFunctionPrototype, "constructor", { value: GeneratorFunction, configurable: !0 }), GeneratorFunction.displayName = define(GeneratorFunctionPrototype, toStringTagSymbol, "GeneratorFunction"), exports.isGeneratorFunction = function (genFun) { var ctor = "function" == typeof genFun && genFun.constructor; return !!ctor && (ctor === GeneratorFunction || "GeneratorFunction" === (ctor.displayName || ctor.name)); }, exports.mark = function (genFun) { return Object.setPrototypeOf ? Object.setPrototypeOf(genFun, GeneratorFunctionPrototype) : (genFun.__proto__ = GeneratorFunctionPrototype, define(genFun, toStringTagSymbol, "GeneratorFunction")), genFun.prototype = Object.create(Gp), genFun; }, exports.awrap = function (arg) { return { __await: arg }; }, defineIteratorMethods(AsyncIterator.prototype), define(AsyncIterator.prototype, asyncIteratorSymbol, function () { return this; }), exports.AsyncIterator = AsyncIterator, exports.async = function (innerFn, outerFn, self, tryLocsList, PromiseImpl) { void 0 === PromiseImpl && (PromiseImpl = Promise); var iter = new AsyncIterator(wrap(innerFn, outerFn, self, tryLocsList), PromiseImpl); return exports.isGeneratorFunction(outerFn) ? iter : iter.next().then(function (result) { return result.done ? result.value : iter.next(); }); }, defineIteratorMethods(Gp), define(Gp, toStringTagSymbol, "Generator"), define(Gp, iteratorSymbol, function () { return this; }), define(Gp, "toString", function () { return "[object Generator]"; }), exports.keys = function (val) { var object = Object(val), keys = []; for (var key in object) keys.push(key); return keys.reverse(), function next() { for (; keys.length;) { var key = keys.pop(); if (key in object) return next.value = key, next.done = !1, next; } return next.done = !0, next; }; }, exports.values = values, Context.prototype = { constructor: Context, reset: function reset(skipTempReset) { if (this.prev = 0, this.next = 0, this.sent = this._sent = undefined, this.done = !1, this.delegate = null, this.method = "next", this.arg = undefined, this.tryEntries.forEach(resetTryEntry), !skipTempReset) for (var name in this) "t" === name.charAt(0) && hasOwn.call(this, name) && !isNaN(+name.slice(1)) && (this[name] = undefined); }, stop: function stop() { this.done = !0; var rootRecord = this.tryEntries[0].completion; if ("throw" === rootRecord.type) throw rootRecord.arg; return this.rval; }, dispatchException: function dispatchException(exception) { if (this.done) throw exception; var context = this; function handle(loc, caught) { return record.type = "throw", record.arg = exception, context.next = loc, caught && (context.method = "next", context.arg = undefined), !!caught; } for (var i = this.tryEntries.length - 1; i >= 0; --i) { var entry = this.tryEntries[i], record = entry.completion; if ("root" === entry.tryLoc) return handle("end"); if (entry.tryLoc <= this.prev) { var hasCatch = hasOwn.call(entry, "catchLoc"), hasFinally = hasOwn.call(entry, "finallyLoc"); if (hasCatch && hasFinally) { if (this.prev < entry.catchLoc) return handle(entry.catchLoc, !0); if (this.prev < entry.finallyLoc) return handle(entry.finallyLoc); } else if (hasCatch) { if (this.prev < entry.catchLoc) return handle(entry.catchLoc, !0); } else { if (!hasFinally) throw new Error("try statement without catch or finally"); if (this.prev < entry.finallyLoc) return handle(entry.finallyLoc); } } } }, abrupt: function abrupt(type, arg) { for (var i = this.tryEntries.length - 1; i >= 0; --i) { var entry = this.tryEntries[i]; if (entry.tryLoc <= this.prev && hasOwn.call(entry, "finallyLoc") && this.prev < entry.finallyLoc) { var finallyEntry = entry; break; } } finallyEntry && ("break" === type || "continue" === type) && finallyEntry.tryLoc <= arg && arg <= finallyEntry.finallyLoc && (finallyEntry = null); var record = finallyEntry ? finallyEntry.completion : {}; return record.type = type, record.arg = arg, finallyEntry ? (this.method = "next", this.next = finallyEntry.finallyLoc, ContinueSentinel) : this.complete(record); }, complete: function complete(record, afterLoc) { if ("throw" === record.type) throw record.arg; return "break" === record.type || "continue" === record.type ? this.next = record.arg : "return" === record.type ? (this.rval = this.arg = record.arg, this.method = "return", this.next = "end") : "normal" === record.type && afterLoc && (this.next = afterLoc), ContinueSentinel; }, finish: function finish(finallyLoc) { for (var i = this.tryEntries.length - 1; i >= 0; --i) { var entry = this.tryEntries[i]; if (entry.finallyLoc === finallyLoc) return this.complete(entry.completion, entry.afterLoc), resetTryEntry(entry), ContinueSentinel; } }, "catch": function _catch(tryLoc) { for (var i = this.tryEntries.length - 1; i >= 0; --i) { var entry = this.tryEntries[i]; if (entry.tryLoc === tryLoc) { var record = entry.completion; if ("throw" === record.type) { var thrown = record.arg; resetTryEntry(entry); } return thrown; } } throw new Error("illegal catch attempt"); }, delegateYield: function delegateYield(iterable, resultName, nextLoc) { return this.delegate = { iterator: values(iterable), resultName: resultName, nextLoc: nextLoc }, "next" === this.method && (this.arg = undefined), ContinueSentinel; } }, exports; }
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
function _typeof(obj) { "@babel/helpers - typeof"; return _typeof = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function (obj) { return typeof obj; } : function (obj) { return obj && "function" == typeof Symbol && obj.constructor === Symbol && obj !== Symbol.prototype ? "symbol" : typeof obj; }, _typeof(obj); }
function ownKeys(object, enumerableOnly) { var keys = Object.keys(object); if (Object.getOwnPropertySymbols) { var symbols = Object.getOwnPropertySymbols(object); enumerableOnly && (symbols = symbols.filter(function (sym) { return Object.getOwnPropertyDescriptor(object, sym).enumerable; })), keys.push.apply(keys, symbols); } return keys; }
function _objectSpread(target) { for (var i = 1; i < arguments.length; i++) { var source = null != arguments[i] ? arguments[i] : {}; i % 2 ? ownKeys(Object(source), !0).forEach(function (key) { _defineProperty(target, key, source[key]); }) : Object.getOwnPropertyDescriptors ? Object.defineProperties(target, Object.getOwnPropertyDescriptors(source)) : ownKeys(Object(source)).forEach(function (key) { Object.defineProperty(target, key, Object.getOwnPropertyDescriptor(source, key)); }); } return target; }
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
function _typeof(obj) { "@babel/helpers - typeof"; return _typeof = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function (obj) { return typeof obj; } : function (obj) { return obj && "function" == typeof Symbol && obj.constructor === Symbol && obj !== Symbol.prototype ? "symbol" : typeof obj; }, _typeof(obj); }
function ownKeys(object, enumerableOnly) { var keys = Object.keys(object); if (Object.getOwnPropertySymbols) { var symbols = Object.getOwnPropertySymbols(object); enumerableOnly && (symbols = symbols.filter(function (sym) { return Object.getOwnPropertyDescriptor(object, sym).enumerable; })), keys.push.apply(keys, symbols); } return keys; }
function _objectSpread(target) { for (var i = 1; i < arguments.length; i++) { var source = null != arguments[i] ? arguments[i] : {}; i % 2 ? ownKeys(Object(source), !0).forEach(function (key) { _defineProperty(target, key, source[key]); }) : Object.getOwnPropertyDescriptors ? Object.defineProperties(target, Object.getOwnPropertyDescriptors(source)) : ownKeys(Object(source)).forEach(function (key) { Object.defineProperty(target, key, Object.getOwnPropertyDescriptor(source, key)); }); } return target; }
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
function _typeof(obj) { "@babel/helpers - typeof"; return _typeof = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function (obj) { return typeof obj; } : function (obj) { return obj && "function" == typeof Symbol && obj.constructor === Symbol && obj !== Symbol.prototype ? "symbol" : typeof obj; }, _typeof(obj); }
function ownKeys(object, enumerableOnly) { var keys = Object.keys(object); if (Object.getOwnPropertySymbols) { var symbols = Object.getOwnPropertySymbols(object); enumerableOnly && (symbols = symbols.filter(function (sym) { return Object.getOwnPropertyDescriptor(object, sym).enumerable; })), keys.push.apply(keys, symbols); } return keys; }
function _objectSpread(target) { for (var i = 1; i < arguments.length; i++) { var source = null != arguments[i] ? arguments[i] : {}; i % 2 ? ownKeys(Object(source), !0).forEach(function (key) { _defineProperty(target, key, source[key]); }) : Object.getOwnPropertyDescriptors ? Object.defineProperties(target, Object.getOwnPropertyDescriptors(source)) : ownKeys(Object(source)).forEach(function (key) { Object.defineProperty(target, key, Object.getOwnPropertyDescriptor(source, key)); }); } return target; }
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
    /*this.$store.commit("SET_ADD_NOTIFICATION", {
              cant: 8,
              message: "Tienes ordenes pendientes",
            });*/
    var userEx = this.$store.getters.GET_USER;
    this.title = "".concat(userEx.Nombres, " ").concat(userEx.ApellidoPaterno, " ").concat(userEx.ApellidoMaterno);
    this.idUser = userEx.IdEmpleado;
    this.title = this.title.toUpperCase();
    this.VueEnv = this.$store.getters.GET_ENV_VUE;
    this.LaravelEnv = this.$store.getters.GET_ENV_LARAVEL;
    this.ReportGroups = _config_reports__WEBPACK_IMPORTED_MODULE_4__["reportOptions"];
    this.$store.commit('SET_ZOOM', this.zoom);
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
  methods: {
    changeTheme: function changeTheme() {
      this.$vuetify.theme.dark = !this.darkTheme;
      this.darkTheme = !this.darkTheme;
    },
    update: function update() {
      var _this = this;
      axios.get("/cache/clear").then(function (response) {})["catch"](function (error) {
        //console.log(error.config);
      })["finally"](function () {
        _this.$router.replace({
          query: null
        });
        window.location.href = window.location.href;
        //window.history.forward(1);
        // window.location.reload(true);
      });
    },
    logout: function logout() {
      var crsfToken = document.querySelector('meta[name="csrf-token"]').getAttribute("content");
      window.axios.defaults.headers.common["X-CSRF-TOKEN"] = crsfToken;
      axios.post("/logout").then(function (response) {
        window.location.href = window.location.href;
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
  data: function data() {
    return {
      grupos: []
    };
  },
  computed: {
    drawerLeft: {
      get: function get() {
        return this.drawer;
      },
      set: function set(val) {
        this.$emit("update:drawer", val);
      }
    }
  },
  created: function created() {
    this.grupos = _config_groups__WEBPACK_IMPORTED_MODULE_0__["groupsLeft"];
  },
  methods: {}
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
function _typeof(obj) { "@babel/helpers - typeof"; return _typeof = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function (obj) { return typeof obj; } : function (obj) { return obj && "function" == typeof Symbol && obj.constructor === Symbol && obj !== Symbol.prototype ? "symbol" : typeof obj; }, _typeof(obj); }
function ownKeys(object, enumerableOnly) { var keys = Object.keys(object); if (Object.getOwnPropertySymbols) { var symbols = Object.getOwnPropertySymbols(object); enumerableOnly && (symbols = symbols.filter(function (sym) { return Object.getOwnPropertyDescriptor(object, sym).enumerable; })), keys.push.apply(keys, symbols); } return keys; }
function _objectSpread(target) { for (var i = 1; i < arguments.length; i++) { var source = null != arguments[i] ? arguments[i] : {}; i % 2 ? ownKeys(Object(source), !0).forEach(function (key) { _defineProperty(target, key, source[key]); }) : Object.getOwnPropertyDescriptors ? Object.defineProperties(target, Object.getOwnPropertyDescriptors(source)) : ownKeys(Object(source)).forEach(function (key) { Object.defineProperty(target, key, Object.getOwnPropertyDescriptor(source, key)); }); } return target; }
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
        }, [_vm._v(_vm._s(_vm.idUser == 4076 ? "mdi-heart-circle-outline" : "mdi-account-circle-outline") + "\n            ")]), _vm._v("\n            " + _vm._s(_vm.title) + "\n            "), _c("v-icon", {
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
        }, [_vm._v("mdi-file-document")]), _vm._v("\n            REPORTES\n            "), _c("v-icon", {
          attrs: {
            right: "",
            dark: ""
          }
        }, [_vm._v(" mdi-arrow-down-drop-circle-outline ")])], 1)];
      }
    }])
  }, [_vm._v(" "), _c("v-list", _vm._l(_vm.ReportGroups, function (grupo, i) {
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
          return [_c("v-list-item", _vm._g(_vm._b({}, "v-list-item", attrs, false), on), [_c("v-list-item-title", [_c("v-icon", {
            attrs: {
              light: "",
              color: grupo.color
            }
          }, [_vm._v(_vm._s(grupo.icon))]), _vm._v("\n                  " + _vm._s(grupo.title) + "\n                ")], 1)], 1)];
        }
      }], null, true)
    }, [_vm._v(" "), _c("v-list", {
      attrs: {
        dense: ""
      }
    }, _vm._l(grupo.items, function (item, j) {
      return _vm.canReportItem(item.clave) ? _c("v-list-item", {
        key: j,
        staticClass: "ml-3",
        attrs: {
          to: item.to,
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
      }, [_vm._v("\n                      " + _vm._s(item.title) + "\n                    ")])])], 1)], 1) : _vm._e();
    }), 1)], 1) : _vm._e();
  }), 1)], 1)], 1), _vm._v(" "), _c("v-spacer"), _vm._v(" "), (_vm.VueEnv === "development" ? true : false) ? _c("v-chip", {
    staticClass: "ma-2",
    attrs: {
      color: "#3FB27F",
      outlined: ""
    }
  }, [_c("v-icon", {
    attrs: {
      left: ""
    }
  }, [_vm._v(" mdi-vuejs")]), _vm._v("\n      Dev\n    ")], 1) : _vm._e(), _vm._v(" "), (_vm.LaravelEnv === "local" ? true : false) ? _c("v-chip", {
    staticClass: "ma-2",
    attrs: {
      color: "#FF2D20",
      outlined: ""
    }
  }, [_c("v-icon", {
    attrs: {
      left: ""
    }
  }, [_vm._v(" mdi-laravel")]), _vm._v("\n      Dev\n    ")], 1) : _vm._e(), _vm._v(" "), _c("ConsultaFiliacionSis", {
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
      size: "38"
    },
    on: {
      click: function click($event) {
        return _vm.$refs.ConsultaFiliacion.open();
      }
    }
  }, [_c("span", {
    staticClass: "white--text"
  }, [_c("b", [_vm._v("SIS")])])])], 1), _vm._v(" "), _c("notifications"), _vm._v(" "), _c("v-btn", {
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
  })], 1);
};
var staticRenderFns = [];
render._withStripped = true;


/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/layouts/NavegationDraweLeft.vue?vue&type=template&id=3a6d5138&":
/*!*************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/layouts/NavegationDraweLeft.vue?vue&type=template&id=3a6d5138& ***!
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
  }, [_c("v-list", _vm._l(_vm.grupos, function (grupo, i) {
    return _vm.barGroup(grupo.clave) ? _c("v-list-group", {
      key: i,
      attrs: {
        value: false,
        "no-action": _vm.noAction
      },
      scopedSlots: _vm._u([{
        key: "prependIcon",
        fn: function fn() {
          return [_vm.$isIcon(grupo.icon) ? _c("v-icon", [_vm._v(_vm._s(grupo.icon))]) : _c("img", {
            attrs: {
              src: _vm.$imgIcon(grupo.icon),
              width: "24",
              height: "24"
            }
          })];
        },
        proxy: true
      }, {
        key: "activator",
        fn: function fn() {
          return [_c("v-list-item-content", [_c("v-list-item-title", [_c("div", {
            staticClass: "text-wrap",
            staticStyle: {
              width: "6rem"
            }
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
      }, [_c("v-list-item-action", [_vm.$isIcon(item.icon) ? _c("v-icon", [_vm._v(_vm._s(item.icon))]) : _c("img", {
        attrs: {
          src: _vm.$imgIcon(item.icon),
          width: "24",
          height: "24"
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
exports.push([module.i, "\n.v-enter-active[data-v-533aa8e0],\r\n.v-leave-active[data-v-533aa8e0] {\r\n  transition: opacity 0.3s;\n}\n.v-enter[data-v-533aa8e0], .v-leave-to[data-v-533aa8e0] /* .fade-leave-active below version 2.1.8 */ {\r\n  opacity: 0;\n}\r\n", ""]);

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
	"./1laboratorio.js": "./resources/js/config/groups/modules/1laboratorio.js",
	"./almacen.js": "./resources/js/config/groups/modules/almacen.js",
	"./archivoClinico.js": "./resources/js/config/groups/modules/archivoClinico.js",
	"./bancoSangre.js": "./resources/js/config/groups/modules/bancoSangre.js",
	"./caja.js": "./resources/js/config/groups/modules/caja.js",
	"./centroQuirurgico.js": "./resources/js/config/groups/modules/centroQuirurgico.js",
	"./configuracion.js": "./resources/js/config/groups/modules/configuracion.js",
	"./consultaExterna.js": "./resources/js/config/groups/modules/consultaExterna.js",
	"./emergencia.js": "./resources/js/config/groups/modules/emergencia.js",
	"./enfermeria.js": "./resources/js/config/groups/modules/enfermeria.js",
	"./hospitalizacion.js": "./resources/js/config/groups/modules/hospitalizacion.js",
	"./interconsulta.js": "./resources/js/config/groups/modules/interconsulta.js",
	"./inventario.js": "./resources/js/config/groups/modules/inventario.js",
	"./mantenimiento.js": "./resources/js/config/groups/modules/mantenimiento.js",
	"./oxigeno.js": "./resources/js/config/groups/modules/oxigeno.js",
	"./rehabilitacion.js": "./resources/js/config/groups/modules/rehabilitacion.js",
	"./sis.js": "./resources/js/config/groups/modules/sis.js",
	"./soporte.js": "./resources/js/config/groups/modules/soporte.js",
	"./supervisor.js": "./resources/js/config/groups/modules/supervisor.js"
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

/***/ "./resources/js/config/groups/modules/1laboratorio.js":
/*!************************************************************!*\
  !*** ./resources/js/config/groups/modules/1laboratorio.js ***!
  \************************************************************/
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
  // {
  //     icon: "mdi-xamarin-outline",
  //     title: "Anatomia Patológica",
  //     to: { name: "anatomiaPatologica.orden.index" },
  //     clave: "OrdenesPatologia",
  // },
  /* {
                  icon: "mdi-clipboard-edit-outline",
                  title: "Reportes",
                  to: { name: "laboratorio.orden.reportes" },
                  clave: "specialItem",
                },*/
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

/***/ "./resources/js/config/groups/modules/almacen.js":
/*!*******************************************************!*\
  !*** ./resources/js/config/groups/modules/almacen.js ***!
  \*******************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "mdi-floor-plan",
  clave: "ALM",
  title: "Almacen",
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

/***/ "./resources/js/config/groups/modules/archivoClinico.js":
/*!**************************************************************!*\
  !*** ./resources/js/config/groups/modules/archivoClinico.js ***!
  \**************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "img-archivador",
  clave: "KA",
  title: "Archivo Clínico",
  items: [{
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
    icon: "img-pergamino",
    title: "Repositorio S/Cuenta",
    to: {
      name: "archivo.antiguas"
    },
    clave: "MovimientoHistoria"
  }, {
    icon: "img-tableta",
    title: "Repositorio Informatizado",
    to: {
      name: "archivo.informatizado"
    },
    clave: "MovimientoHistoria"
  }]
});

/***/ }),

/***/ "./resources/js/config/groups/modules/bancoSangre.js":
/*!***********************************************************!*\
  !*** ./resources/js/config/groups/modules/bancoSangre.js ***!
  \***********************************************************/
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

/***/ "./resources/js/config/groups/modules/caja.js":
/*!****************************************************!*\
  !*** ./resources/js/config/groups/modules/caja.js ***!
  \****************************************************/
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
  }]
});

/***/ }),

/***/ "./resources/js/config/groups/modules/centroQuirurgico.js":
/*!****************************************************************!*\
  !*** ./resources/js/config/groups/modules/centroQuirurgico.js ***!
  \****************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "img-cirugia",
  clave: "CQ",
  title: "Centro Quirurgico",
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
    clave: "PCM"
  }]
});

/***/ }),

/***/ "./resources/js/config/groups/modules/configuracion.js":
/*!*************************************************************!*\
  !*** ./resources/js/config/groups/modules/configuracion.js ***!
  \*************************************************************/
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

/***/ "./resources/js/config/groups/modules/consultaExterna.js":
/*!***************************************************************!*\
  !*** ./resources/js/config/groups/modules/consultaExterna.js ***!
  \***************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "img-doctor-paciente",
  clave: "KX",
  title: "Consulta Externa",
  items: [{
    icon: "mdi-clipboard-account-outline",
    title: "Atenciones",
    to: {
      name: "externa.atenciones"
    },
    clave: "AtencionesCE"
  }, {
    icon: "mdi-tooth-outline",
    title: "Odontología",
    to: {
      name: "ce.odonto"
    },
    clave: "AdmisionCE"
  }, {
    icon: "mdi-heart-pulse",
    title: "Triajes",
    to: {
      name: "ce.triajes"
    },
    clave: "AtencionesTriaje"
  }]
});

/***/ }),

/***/ "./resources/js/config/groups/modules/emergencia.js":
/*!**********************************************************!*\
  !*** ./resources/js/config/groups/modules/emergencia.js ***!
  \**********************************************************/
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

/***/ "./resources/js/config/groups/modules/enfermeria.js":
/*!**********************************************************!*\
  !*** ./resources/js/config/groups/modules/enfermeria.js ***!
  \**********************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "img-nurse",
  clave: "EN",
  title: "Enfermeria",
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

/***/ "./resources/js/config/groups/modules/hospitalizacion.js":
/*!***************************************************************!*\
  !*** ./resources/js/config/groups/modules/hospitalizacion.js ***!
  \***************************************************************/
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
    title: "Admision",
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

/***/ "./resources/js/config/groups/modules/interconsulta.js":
/*!*************************************************************!*\
  !*** ./resources/js/config/groups/modules/interconsulta.js ***!
  \*************************************************************/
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
    title: "Migracion SIGA",
    to: {
      name: "invent.migracion"
    },
    clave: "INVGENALM"
  }]
});

/***/ }),

/***/ "./resources/js/config/groups/modules/mantenimiento.js":
/*!*************************************************************!*\
  !*** ./resources/js/config/groups/modules/mantenimiento.js ***!
  \*************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "mdi-progress-wrench",
  clave: "SG",
  title: "Mantenimiento",
  items: [{
    icon: "mdi-account-settings",
    title: "Usuarios y Roles",
    to: {
      name: "mantenimiento-usuarios"
    },
    clave: "Empleado"
  }, {
    icon: "mdi-file-table-outline",
    title: "Catalogo Servicios",
    to: {
      name: "mantenimiento-facturacion-catalogo-servicios"
    },
    clave: "FacturacionCatalogoServicios"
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

/***/ "./resources/js/config/groups/modules/rehabilitacion.js":
/*!**************************************************************!*\
  !*** ./resources/js/config/groups/modules/rehabilitacion.js ***!
  \**************************************************************/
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

/***/ "./resources/js/config/groups/modules/sis.js":
/*!***************************************************!*\
  !*** ./resources/js/config/groups/modules/sis.js ***!
  \***************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "mdi-alpha-s-circle",
  clave: "SI",
  title: "SIS",
  items: [{
    icon: "mdi-table",
    title: "FORMATO FUA",
    to: {
      name: "sis.fua"
    },
    clave: "Fua"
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
    title: "Fix Atencion SIS",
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
    clave: "Empleado"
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
    title: "Ocupacion Camas",
    to: {
      name: "emer.reporte.ocupacion-camas"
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
  title: "Estadistica",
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
  }]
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
/* harmony import */ var _NavegationDraweLeft_vue_vue_type_template_id_3a6d5138___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./NavegationDraweLeft.vue?vue&type=template&id=3a6d5138& */ "./resources/js/layouts/NavegationDraweLeft.vue?vue&type=template&id=3a6d5138&");
/* harmony import */ var _NavegationDraweLeft_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./NavegationDraweLeft.vue?vue&type=script&lang=js& */ "./resources/js/layouts/NavegationDraweLeft.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");





/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__["default"])(
  _NavegationDraweLeft_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _NavegationDraweLeft_vue_vue_type_template_id_3a6d5138___WEBPACK_IMPORTED_MODULE_0__["render"],
  _NavegationDraweLeft_vue_vue_type_template_id_3a6d5138___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  null,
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

/***/ "./resources/js/layouts/NavegationDraweLeft.vue?vue&type=template&id=3a6d5138&":
/*!*************************************************************************************!*\
  !*** ./resources/js/layouts/NavegationDraweLeft.vue?vue&type=template&id=3a6d5138& ***!
  \*************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_NavegationDraweLeft_vue_vue_type_template_id_3a6d5138___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../node_modules/babel-loader/lib??ref--4-0!../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../node_modules/vue-loader/lib??vue-loader-options!./NavegationDraweLeft.vue?vue&type=template&id=3a6d5138& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/layouts/NavegationDraweLeft.vue?vue&type=template&id=3a6d5138&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_NavegationDraweLeft_vue_vue_type_template_id_3a6d5138___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_NavegationDraweLeft_vue_vue_type_template_id_3a6d5138___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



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
(window.webpackJsonp=window.webpackJsonp||[]).push([[0],{"/qTW":function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-file-document",clave:"HOSPITALIZACION",title:"Hospitalización",color:"",items:[{icon:"mdi-file-document",title:"Relación de camas",to:{name:"hospitalizacion.reporte.relacion_camas"},clave:"ID_HCamasH",color:""},{icon:"mdi-file-document",title:"Cuentas sin Cod. Prestación",to:{name:"hospitalizacion.reporte.cuentas_sin_codigo_prestacion"},clave:"ID_IngresosHospitalarios",color:""},{icon:"mdi-file-document",title:"Ingresos diarios detallado",to:{name:"hospitalizacion.reporte.emergencia_hospitalizacion_diaria"},clave:"ID_IngresosHospitalarios",color:""},{icon:"mdi-file-document",title:"Ingresos diarios",to:{name:"hospitalizacion.reporte.emergencia_hospitalizacion_diaria_jasper"},clave:"ID_IngresosHospitalarios",color:""}]}},"0Kkr":function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-hospital-box-outline",clave:"OX",title:"Oxígeno",items:[{icon:"mdi-file-document-edit-outline",title:"Prescripción",to:{name:"prescripcion"},clave:"OXPRESC"},{icon:"mdi-swap-horizontal",title:"Movimiento contenedores",to:{name:"ox-movimiento-contenedor"},clave:"OXMC"},{icon:"mdi-clipboard-edit-outline",title:"Bienes contenedores",to:{name:"gestion-contenedor"},clave:"OXBC"},{icon:"mdi-transfer",title:"Trasiego",to:{name:"trasiego"},clave:"OXTR"},{icon:"mdi-water-minus",title:"Registro de consumo",to:{name:"registro-consumo"},clave:"OXCO"},{icon:"mdi-water-plus",title:"Registro de ingresos",to:{name:"registro-ingreso"},clave:"OXIN"},{icon:"mdi-shape-circle-plus",title:"Producción",to:{name:"produccion"},clave:"OXPR"},{icon:"mdi-file-document",title:"Reportes",to:{name:"reportes"},clave:"OXRE"}]}},"1+tC":function(t,e,i){var o=i("SNHu");"string"==typeof o&&(o=[[t.i,o,""]]);var n={hmr:!0,transform:void 0,insertInto:void 0};i("aET+")(o,n);o.locals&&(t.exports=o.locals)},"2Gm9":function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-shield-account-outline",clave:"SOP",title:"Soporte",items:[{icon:"mdi-calendar",title:"Reprog. citas",to:{name:"soporte.reprogramacion"},clave:"SORC"},{icon:"mdi-file-document",title:"Corregir SIS",to:{name:"mantenimiento-asegurado"},clave:"SOSIS"},{icon:"mdi-account-voice",title:"Solicitudes",to:{name:"soporte.solicitud"},clave:"SOSOL"},{icon:"mdi-printer-wireless",title:"Printers",to:{name:"soporte.impresoras"}},{icon:"mdi-progress-wrench",title:"Fix Atención SIS",to:{name:"soporte.sis_atencion_fix"}},{icon:"mdi-pill",title:"Discriminar Med/Ins",to:{name:"soporte.discriminar_med_ins"}}]}},"2Tje":function(t,e,i){"use strict";i.r(e),e.default={icon:"img-nurse",clave:"EN",title:"Enfermería",items:[{icon:"mdi-bed",title:"Recepcion Camas",to:{name:"enfermeria.camas"},clave:"GestionCama"},{icon:"mdi-clipboard-account-outline",title:"Atenciones",to:{name:"enfermeria.atenciones"},clave:"GestionCama"}]}},"3EmC":function(t,e,i){"use strict";i("gYKV")},"4Cfa":function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-eye-outline",clave:"SG",title:"Supervisor",items:[{icon:"mdi-shield-key-outline",title:"Tokens",to:{name:"supervisor.tokens"},clave:"Empleado"}]}},C8hl:function(t,e,i){"use strict";i.r(e),e.default={icon:"img-cirugia",clave:"CQ",title:"Centro Quirúrgico",items:[{icon:"img-sala-de-operaciones",title:"Solicitud SOP",to:{name:"CQ.solicitudSOP"},clave:"SalaOp"},{icon:"img-programacion",title:"Programación SOP",to:{name:"CQ.programacionSOP"},clave:"PCM"}]}},"D+HP":function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-file-document",clave:"Estadistica",title:"Estadística",color:"",items:[{icon:"mdi-file-document",title:"Egresos Hospitalarios",to:{name:"report.estadistica.egresosHosp"},clave:"ID_EgresosHospitalarios",color:""}]}},DAP0:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-file-document",clave:"CONSULTA EXTERNA",title:"Consulta Externa",color:"",items:[{icon:"mdi-file-document",title:"Ordenes Medicas",to:{name:"ce.ordenes"},clave:"ID_EgresosConsultaExterna(Epicrisis)",color:""}]}},Dkdq:function(t,e,i){var o={"./archivoclinico.js":"KAGg","./ce.js":"DAP0","./emergencia.js":"tg1b","./estadistica.js":"D+HP","./farmacia.js":"wMHp","./hospitalizacion.js":"/qTW","./laboratorio.js":"plz4"};function n(t){var e=r(t);return i(e)}function r(t){if(!i.o(o,t)){var e=new Error("Cannot find module '"+t+"'");throw e.code="MODULE_NOT_FOUND",e}return o[t]}n.keys=function(){return Object.keys(o)},n.resolve=r,t.exports=n,n.id="Dkdq"},KAGg:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-file-document",clave:"ARCHIVO CLINICO",title:"Archivo clínico",color:"",items:[{icon:"mdi-file-document",title:"Citas Solicitadas",to:{name:"report-hc-solicitudes"},clave:"ID_HCSOLICPORSERV",color:""},{icon:"mdi-file-document",title:"Movimientos",to:{name:"hc.movimientos"},clave:"ID_HCSOLICPORSERV",color:""}]}},KdYk:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-tools",clave:"SO",title:"Ajustes SGP",items:[{icon:"mdi-database-import",title:"Migración tarifario",to:{name:"migracion-tarifario"},clave:"FacturacionCatalogoServicios"}]}},Pgpo:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-clipboard-edit-outline",clave:"INVGEN",title:"Inventario",items:[{icon:"mdi-warehouse",title:"Almacenes",to:{name:"invent.almacen"},clave:"INVGENALM"},{icon:"mdi-database-import",title:"Migración SIGA",to:{name:"invent.migracion"},clave:"INVGENALM"}]}},RSE5:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-alpha-s-circle",clave:"SI",title:"SIS",items:[{icon:"mdi-table",title:"FORMATO FUA",to:{name:"sis.fua"},clave:"Fua"}]}},SH6D:function(t,e,i){"use strict";i.r(e),e.default={icon:"img-archivador",clave:"KA",title:"Archivo Clínico",items:[{icon:"mdi-text-box-check-outline",title:"Asignación de HC",to:{name:"archivo.archivero"},clave:"Archivero"},{icon:"mdi-text-box-check-outline",title:"Citas Asignadas",to:{name:"archivo.cita-asignada"},clave:"MovimientoHistoria"}]}},SNHu:function(t,e,i){(t.exports=i("I1BE")(!1)).push([t.i,".sin-notificaciones[data-v-0e25be44]{background-image:linear-gradient(90deg,#00b09b,#96c93d)!important}.ordenes-pendientes[data-v-0e25be44]{background-image:radial-gradient(circle,#fbad3f 0,#fc4646 100%)!important;color:#fff!important;font-weight:700}",""])},SeeJ:function(t,e,i){var o=i("c8Hz");"string"==typeof o&&(o=[[t.i,o,""]]);var n={hmr:!0,transform:void 0,insertInto:void 0};i("aET+")(o,n);o.locals&&(t.exports=o.locals)},UTta:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-hospital-box",clave:"KH",title:"Hospitalización",items:[{icon:"img-solicitud-hosp",title:"Solicitudes Hosp.",to:{name:"hospitalizacion.orden"},clave:"KH.OH"},{icon:"mdi-file-document-outline",title:"Admisión",to:{name:"hospitalizacion.admision"},clave:"AdmisionHospitalizacion"},{icon:"mdi-doctor",title:"Enfermería",to:{name:"hospitalizacion.enfermeria"},clave:"EnfermeriaHospitalizacion"},{icon:"mdi-bed",title:"Camas",to:{name:"hospitalizacion.camas"},clave:"CamasHospitalizacion"}]}},UiYy:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-handshake",clave:"IN",title:"Interconsulta",items:[{icon:"mdi-folder-arrow-left-outline",title:"Solicitudes",to:{name:"interconsultas"},clave:"Empleado"}]}},"Vx+l":function(t,e,i){"use strict";i.r(e),e.default={icon:"img-banco-de-sangre",clave:"bs",title:"Banco Sangre",items:[{icon:"img-consentimiento",title:"Selección de Donante",to:{name:"bs.seleccion"},clave:"bs.seleccion"},{icon:"img-gota-de-sangre",title:"Banco Sangre",to:{name:"bs.ordenes"},clave:"BS"}]}},X34C:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-cash-register",clave:"CA",title:"Caja",items:[{icon:"mdi-account-cash-outline",title:"Gestión",to:{name:"caja.gestion"},clave:"GestionCaja"},{icon:"mdi-cash",title:"Nota de crédito",to:{name:"caja-notacredito"},clave:"NotaCredito"},{icon:"mdi-file-document",title:"Reporte caja diario",to:{name:"caja-reporte"},clave:"GestionCaja"},{icon:"mdi-file-document",title:"Reporte detallado",to:{name:"caja.comprobante.detalle"},clave:"GestionCaja"}]}},Y2Qu:function(t,e,i){"use strict";i("1+tC")},"c6T/":function(t,e,i){"use strict";i.r(e),e.default={icon:"img-rehabilitacion",clave:"RE",title:"Rehabilitación",items:[{icon:"mdi-file",title:"Ordenes Terapia",to:{name:"rehabilitacion.ordenes-terapias"},clave:"OrdenTerapia"}]}},c8Hz:function(t,e,i){(t.exports=i("I1BE")(!1)).push([t.i,".v-enter-active[data-v-a0df4f52],.v-leave-active[data-v-a0df4f52]{transition:opacity .3s}.v-enter[data-v-a0df4f52],.v-leave-to[data-v-a0df4f52]{opacity:0}",""])},exLD:function(t,e,i){var o={"./1laboratorio.js":"tXCe","./almacen.js":"pFP9","./archivoClinico.js":"SH6D","./bancoSangre.js":"Vx+l","./caja.js":"X34C","./centroQuirurgico.js":"C8hl","./common.js":"oiHO","./configuracion.js":"KdYk","./consultaExterna.js":"naYa","./emergencia.js":"x7sr","./enfermeria.js":"2Tje","./hospitalizacion.js":"UTta","./interconsulta.js":"UiYy","./inventario.js":"Pgpo","./mantenimiento.js":"xRWy","./oxigeno.js":"0Kkr","./rehabilitacion.js":"c6T/","./sis.js":"RSE5","./soporte.js":"2Gm9","./supervisor.js":"4Cfa"};function n(t){var e=r(t);return i(e)}function r(t){if(!i.o(o,t)){var e=new Error("Cannot find module '"+t+"'");throw e.code="MODULE_NOT_FOUND",e}return o[t]}n.keys=function(){return Object.keys(o)},n.resolve=r,t.exports=n,n.id="exLD"},gHbR:function(t,e,i){(t.exports=i("I1BE")(!1)).push([t.i,".v-list-item{padding:0 0 0 16px}.v-application--is-ltr .v-list-item__action:first-child,.v-application--is-ltr .v-list-item__icon:first-child{margin-right:24px}.v-application--is-ltr .v-list-item__icon:last-of-type:not(:only-child){margin-left:0}",""])},gYKV:function(t,e,i){var o=i("gHbR");"string"==typeof o&&(o=[[t.i,o,""]]);var n={hmr:!0,transform:void 0,insertInto:void 0};i("aET+")(o,n);o.locals&&(t.exports=o.locals)},hjD6:function(t,e,i){"use strict";i("SeeJ")},l7YP:function(t,e,i){"use strict";i.r(e);var o={props:{showDialog:{type:Boolean,default:!1,required:!0},return:{type:Boolean,default:!1,required:!0}},data:function(){return{valid:!1,password:"",btnLoading:!1,lockState:!0,btnDisable:!1,passwordConfirm:"",errors:[],passRules:[function(t){return!!t||"No se puede dejar este campo vacio"},function(t){return t.length>=6||"Debe de contener más de 6 caracteres"}]}},computed:{dialogState:{get:function(){return this.showDialog},set:function(t){this.password="",this.passwordConfirm="",this.$emit("update:showDialog",t)}}},watch:{password:function(t){t.length>6&&(this.errors=[])}},methods:{checkPass:function(t){return t!=this.password?(this.btnDisable=!0,"La confirmacion no coincide"):(this.btnDisable=!1,!0)},save:function(){var t=this,e=document.querySelector('meta[name="csrf-token"]').getAttribute("content");window.axios.defaults.headers.common["X-CSRF-TOKEN"]=e,this.btnLoading=!0,axios.post("/acount/update",{pass:this.password,passConfirm:this.passwordConfirm}).then((function(e){var i=e.data;200===i.status?(Toast.fire({icon:"success",title:i.message}),location.reload(!0),t.dialogState=!1):Toast.fire({icon:"error",title:i.message})})).catch((function(e){422==e.response.status?(Toast.fire({icon:"error",title:"Los datos ingresados no son validos"}),t.errors=e.response.data.errors):Toast.fire({icon:"error",title:e.response.data.message})})).finally((function(){t.btnLoading=!1}))},close:function(){this.$emit("update:return",!1),this.dialogState=!1},changeIcon:function(){this.lockState=!this.lockState}}},n=i("KHd+"),r=Object(n.a)(o,(function(){var t=this,e=t._self._c;return e("div",{staticClass:"text-center"},[e("v-dialog",{attrs:{width:"500"},model:{value:t.dialogState,callback:function(e){t.dialogState=e},expression:"dialogState"}},[e("v-card",[e("v-card-title",[t._v(" Cambiar contraseña ")]),t._v(" "),e("v-card-text",[e("v-form",{model:{value:t.valid,callback:function(e){t.valid=e},expression:"valid"}},[e("v-container",[e("v-row",[e("v-col",{attrs:{cols:"12"}},[e("v-text-field",{attrs:{rules:t.passRules,"error-messages":t.errors.pass,"append-outer-icon":t.lockState?"mdi-eye-off":"mdi-eye",type:t.lockState?"password":"text",label:"Nueva contraseña",required:""},on:{"click:append-outer":t.changeIcon},model:{value:t.password,callback:function(e){t.password=e},expression:"password"}})],1),t._v(" "),e("v-col",{attrs:{cols:"12"}},[e("v-text-field",{attrs:{"error-messages":t.errors.passConfirm,"append-outer-icon":t.lockState?"mdi-eye-off":"mdi-eye",rules:[t.checkPass],type:t.lockState?"password":"text",label:"Repetir contraseña",required:""},on:{"click:append-outer":t.changeIcon},model:{value:t.passwordConfirm,callback:function(e){t.passwordConfirm=e},expression:"passwordConfirm"}})],1)],1)],1)],1)],1),t._v(" "),e("v-card-actions",{staticClass:"d-flex justify-space-between"},[e("v-btn",{staticClass:"m-2",attrs:{outlined:"",color:"red"},on:{click:t.close}},[t._v(" Cancelar ")]),t._v(" "),e("v-btn",{staticClass:"m-2",attrs:{color:"primary",disabled:t.btnDisable,loading:t.btnLoading},on:{click:t.save}},[t._v("\n          Guardar cambios\n        ")])],1)],1)],1)],1)}),[],!1,null,null,null).exports,a=i("exLD"),c=new Array;a.keys().forEach((function(t){c.push(a(t).default)}));var s=c,l={props:["drawer","miniVariant","clipped","noAction"],data:function(){return{grupos:[]}},computed:{drawerLeft:{get:function(){return this.drawer},set:function(t){this.$emit("update:drawer",t)}}},created:function(){this.grupos=s},methods:{}},u=(i("3EmC"),Object(n.a)(l,(function(){var t=this,e=t._self._c;return e("v-navigation-drawer",{staticStyle:{height:"calc(100%) !important"},attrs:{"mini-variant":t.miniVariant,clipped:t.clipped,fixed:"",app:""},model:{value:t.drawerLeft,callback:function(e){t.drawerLeft=e},expression:"drawerLeft"}},[e("v-list",t._l(t.grupos,(function(i,o){return t.barGroup(i.clave)?e("v-list-group",{key:o,attrs:{value:!1,"no-action":t.noAction},scopedSlots:t._u([{key:"prependIcon",fn:function(){return[t.$isIcon(i.icon)?e("v-icon",[t._v(t._s(i.icon))]):e("img",{attrs:{src:t.$imgIcon(i.icon),width:"24",height:"24"}})]},proxy:!0},{key:"activator",fn:function(){return[e("v-list-item-content",[e("v-list-item-title",[e("div",{staticClass:"text-wrap"},[t._v("\n                            "+t._s(i.title)+"\n                        ")])])],1)]},proxy:!0}],null,!0)},[t._v(" "),t._v(" "),t._l(i.items,(function(i,o){return t.barItem(i.clave)?e("v-list-item",{key:o,staticClass:"ml-3",attrs:{to:i.to,router:"",exact:""}},[e("v-list-item-action",[t.$isIcon(i.icon)?e("v-icon",[t._v(t._s(i.icon))]):e("img",{attrs:{src:t.$imgIcon(i.icon),width:"24",height:"24"}})],1),t._v(" "),e("v-list-item-content",[e("v-list-item-title",[e("div",{staticClass:"text-wrap",staticStyle:{width:"6rem"}},[t._v("\n                            "+t._s(i.title)+"\n                        ")])])],1)],1):t._e()}))],2):t._e()})),1)],1)}),[],!1,null,null,null).exports),m=i("L2JU");function d(t){return(d="function"==typeof Symbol&&"symbol"==typeof Symbol.iterator?function(t){return typeof t}:function(t){return t&&"function"==typeof Symbol&&t.constructor===Symbol&&t!==Symbol.prototype?"symbol":typeof t})(t)}function f(t,e){var i=Object.keys(t);if(Object.getOwnPropertySymbols){var o=Object.getOwnPropertySymbols(t);e&&(o=o.filter((function(e){return Object.getOwnPropertyDescriptor(t,e).enumerable}))),i.push.apply(i,o)}return i}function v(t){for(var e=1;e<arguments.length;e++){var i=null!=arguments[e]?arguments[e]:{};e%2?f(Object(i),!0).forEach((function(e){p(t,e,i[e])})):Object.getOwnPropertyDescriptors?Object.defineProperties(t,Object.getOwnPropertyDescriptors(i)):f(Object(i)).forEach((function(e){Object.defineProperty(t,e,Object.getOwnPropertyDescriptor(i,e))}))}return t}function p(t,e,i){return(e=function(t){var e=function(t,e){if("object"!==d(t)||null===t)return t;var i=t[Symbol.toPrimitive];if(void 0!==i){var o=i.call(t,e||"default");if("object"!==d(o))return o;throw new TypeError("@@toPrimitive must return a primitive value.")}return("string"===e?String:Number)(t)}(t,"string");return"symbol"===d(e)?e:String(e)}(e))in t?Object.defineProperty(t,e,{value:i,enumerable:!0,configurable:!0,writable:!0}):t[e]=i,t}var h={data:function(){return{options:[80,90,100,110,120]}},computed:v(v({},Object(m.e)({_zoom:function(t){return t.config.zoom}})),{},{zoom:{get:function(){return this._zoom},set:function(t){this.$store.commit("SET_ZOOM",t)}}}),methods:{onClick:function(t){"-"===t?this.zoom-10>=80&&(this.zoom-=10):"+"===t?this.zoom+10<=120&&(this.zoom+=10):this.zoom=t}}},g=Object(n.a)(h,(function(){var t=this,e=t._self._c;return e("v-card",{attrs:{flat:"",tile:""}},[e("v-card-text",[t._v("\n        ZOOM: "+t._s(t.zoom)+"%\n        "),e("v-card",{staticClass:"text-center",attrs:{tile:"",flat:"",cols:"12"}},[e("v-icon",{attrs:{color:"info"},on:{click:function(e){return t.onClick("-")}}},[t._v("mdi-minus")]),t._v(" "),t._l(t.options,(function(i){return e("v-icon",{key:i,attrs:{color:i==t.zoom?"blue":"grey lighten-2"},on:{click:function(e){return t.onClick(i)}}},[t._v("mdi-circle")])})),t._v(" "),e("v-icon",{attrs:{color:"info"},on:{click:function(e){return t.onClick("+")}}},[t._v("mdi-plus")])],2)],1)],1)}),[],!1,null,null,null).exports;function b(t){return(b="function"==typeof Symbol&&"symbol"==typeof Symbol.iterator?function(t){return typeof t}:function(t){return t&&"function"==typeof Symbol&&t.constructor===Symbol&&t!==Symbol.prototype?"symbol":typeof t})(t)}function y(){y=function(){return t};var t={},e=Object.prototype,i=e.hasOwnProperty,o=Object.defineProperty||function(t,e,i){t[e]=i.value},n="function"==typeof Symbol?Symbol:{},r=n.iterator||"@@iterator",a=n.asyncIterator||"@@asyncIterator",c=n.toStringTag||"@@toStringTag";function s(t,e,i){return Object.defineProperty(t,e,{value:i,enumerable:!0,configurable:!0,writable:!0}),t[e]}try{s({},"")}catch(t){s=function(t,e,i){return t[e]=i}}function l(t,e,i,n){var r=e&&e.prototype instanceof d?e:d,a=Object.create(r.prototype),c=new x(n||[]);return o(a,"_invoke",{value:S(t,i,c)}),a}function u(t,e,i){try{return{type:"normal",arg:t.call(e,i)}}catch(t){return{type:"throw",arg:t}}}t.wrap=l;var m={};function d(){}function f(){}function v(){}var p={};s(p,r,(function(){return this}));var h=Object.getPrototypeOf,g=h&&h(h(k([])));g&&g!==e&&i.call(g,r)&&(p=g);var _=v.prototype=d.prototype=Object.create(p);function w(t){["next","throw","return"].forEach((function(e){s(t,e,(function(t){return this._invoke(e,t)}))}))}function O(t,e){var n;o(this,"_invoke",{value:function(o,r){function a(){return new e((function(n,a){!function o(n,r,a,c){var s=u(t[n],t,r);if("throw"!==s.type){var l=s.arg,m=l.value;return m&&"object"==b(m)&&i.call(m,"__await")?e.resolve(m.__await).then((function(t){o("next",t,a,c)}),(function(t){o("throw",t,a,c)})):e.resolve(m).then((function(t){l.value=t,a(l)}),(function(t){return o("throw",t,a,c)}))}c(s.arg)}(o,r,n,a)}))}return n=n?n.then(a,a):a()}})}function S(t,e,i){var o="suspendedStart";return function(n,r){if("executing"===o)throw new Error("Generator is already running");if("completed"===o){if("throw"===n)throw r;return P()}for(i.method=n,i.arg=r;;){var a=i.delegate;if(a){var c=C(a,i);if(c){if(c===m)continue;return c}}if("next"===i.method)i.sent=i._sent=i.arg;else if("throw"===i.method){if("suspendedStart"===o)throw o="completed",i.arg;i.dispatchException(i.arg)}else"return"===i.method&&i.abrupt("return",i.arg);o="executing";var s=u(t,e,i);if("normal"===s.type){if(o=i.done?"completed":"suspendedYield",s.arg===m)continue;return{value:s.arg,done:i.done}}"throw"===s.type&&(o="completed",i.method="throw",i.arg=s.arg)}}}function C(t,e){var i=e.method,o=t.iterator[i];if(void 0===o)return e.delegate=null,"throw"===i&&t.iterator.return&&(e.method="return",e.arg=void 0,C(t,e),"throw"===e.method)||"return"!==i&&(e.method="throw",e.arg=new TypeError("The iterator does not provide a '"+i+"' method")),m;var n=u(o,t.iterator,e.arg);if("throw"===n.type)return e.method="throw",e.arg=n.arg,e.delegate=null,m;var r=n.arg;return r?r.done?(e[t.resultName]=r.value,e.next=t.nextLoc,"return"!==e.method&&(e.method="next",e.arg=void 0),e.delegate=null,m):r:(e.method="throw",e.arg=new TypeError("iterator result is not an object"),e.delegate=null,m)}function j(t){var e={tryLoc:t[0]};1 in t&&(e.catchLoc=t[1]),2 in t&&(e.finallyLoc=t[2],e.afterLoc=t[3]),this.tryEntries.push(e)}function E(t){var e=t.completion||{};e.type="normal",delete e.arg,t.completion=e}function x(t){this.tryEntries=[{tryLoc:"root"}],t.forEach(j,this),this.reset(!0)}function k(t){if(t){var e=t[r];if(e)return e.call(t);if("function"==typeof t.next)return t;if(!isNaN(t.length)){var o=-1,n=function e(){for(;++o<t.length;)if(i.call(t,o))return e.value=t[o],e.done=!1,e;return e.value=void 0,e.done=!0,e};return n.next=n}}return{next:P}}function P(){return{value:void 0,done:!0}}return f.prototype=v,o(_,"constructor",{value:v,configurable:!0}),o(v,"constructor",{value:f,configurable:!0}),f.displayName=s(v,c,"GeneratorFunction"),t.isGeneratorFunction=function(t){var e="function"==typeof t&&t.constructor;return!!e&&(e===f||"GeneratorFunction"===(e.displayName||e.name))},t.mark=function(t){return Object.setPrototypeOf?Object.setPrototypeOf(t,v):(t.__proto__=v,s(t,c,"GeneratorFunction")),t.prototype=Object.create(_),t},t.awrap=function(t){return{__await:t}},w(O.prototype),s(O.prototype,a,(function(){return this})),t.AsyncIterator=O,t.async=function(e,i,o,n,r){void 0===r&&(r=Promise);var a=new O(l(e,i,o,n),r);return t.isGeneratorFunction(i)?a:a.next().then((function(t){return t.done?t.value:a.next()}))},w(_),s(_,c,"Generator"),s(_,r,(function(){return this})),s(_,"toString",(function(){return"[object Generator]"})),t.keys=function(t){var e=Object(t),i=[];for(var o in e)i.push(o);return i.reverse(),function t(){for(;i.length;){var o=i.pop();if(o in e)return t.value=o,t.done=!1,t}return t.done=!0,t}},t.values=k,x.prototype={constructor:x,reset:function(t){if(this.prev=0,this.next=0,this.sent=this._sent=void 0,this.done=!1,this.delegate=null,this.method="next",this.arg=void 0,this.tryEntries.forEach(E),!t)for(var e in this)"t"===e.charAt(0)&&i.call(this,e)&&!isNaN(+e.slice(1))&&(this[e]=void 0)},stop:function(){this.done=!0;var t=this.tryEntries[0].completion;if("throw"===t.type)throw t.arg;return this.rval},dispatchException:function(t){if(this.done)throw t;var e=this;function o(i,o){return a.type="throw",a.arg=t,e.next=i,o&&(e.method="next",e.arg=void 0),!!o}for(var n=this.tryEntries.length-1;n>=0;--n){var r=this.tryEntries[n],a=r.completion;if("root"===r.tryLoc)return o("end");if(r.tryLoc<=this.prev){var c=i.call(r,"catchLoc"),s=i.call(r,"finallyLoc");if(c&&s){if(this.prev<r.catchLoc)return o(r.catchLoc,!0);if(this.prev<r.finallyLoc)return o(r.finallyLoc)}else if(c){if(this.prev<r.catchLoc)return o(r.catchLoc,!0)}else{if(!s)throw new Error("try statement without catch or finally");if(this.prev<r.finallyLoc)return o(r.finallyLoc)}}}},abrupt:function(t,e){for(var o=this.tryEntries.length-1;o>=0;--o){var n=this.tryEntries[o];if(n.tryLoc<=this.prev&&i.call(n,"finallyLoc")&&this.prev<n.finallyLoc){var r=n;break}}r&&("break"===t||"continue"===t)&&r.tryLoc<=e&&e<=r.finallyLoc&&(r=null);var a=r?r.completion:{};return a.type=t,a.arg=e,r?(this.method="next",this.next=r.finallyLoc,m):this.complete(a)},complete:function(t,e){if("throw"===t.type)throw t.arg;return"break"===t.type||"continue"===t.type?this.next=t.arg:"return"===t.type?(this.rval=this.arg=t.arg,this.method="return",this.next="end"):"normal"===t.type&&e&&(this.next=e),m},finish:function(t){for(var e=this.tryEntries.length-1;e>=0;--e){var i=this.tryEntries[e];if(i.finallyLoc===t)return this.complete(i.completion,i.afterLoc),E(i),m}},catch:function(t){for(var e=this.tryEntries.length-1;e>=0;--e){var i=this.tryEntries[e];if(i.tryLoc===t){var o=i.completion;if("throw"===o.type){var n=o.arg;E(i)}return n}}throw new Error("illegal catch attempt")},delegateYield:function(t,e,i){return this.delegate={iterator:k(t),resultName:e,nextLoc:i},"next"===this.method&&(this.arg=void 0),m}},t}function _(t,e,i,o,n,r,a){try{var c=t[r](a),s=c.value}catch(t){return void i(t)}c.done?e(s):Promise.resolve(s).then(o,n)}var w={data:function(){return{saving:!1}},methods:{onClear:function(){var t,e=this;return(t=y().mark((function t(){return y().wrap((function(t){for(;;)switch(t.prev=t.next){case 0:return t.prev=0,e.saving=!0,t.next=4,axios.get("/cache/clear");case 4:t.sent,e.$toast("info","Cache limpiado!"),t.next=12;break;case 8:t.prev=8,t.t0=t.catch(0),console.error(t.t0.message),e.$toast("error","Error al limpiar cache");case 12:return t.prev=12,e.saving=!1,e.$router.replace({query:null}),window.location.href=window.location.href,t.finish(12);case 17:case"end":return t.stop()}}),t,null,[[0,8,12,17]])})),function(){var e=this,i=arguments;return new Promise((function(o,n){var r=t.apply(e,i);function a(t){_(r,o,n,a,c,"next",t)}function c(t){_(r,o,n,a,c,"throw",t)}a(void 0)}))})()}}},O=Object(n.a)(w,(function(){var t=this,e=t._self._c;return e("v-list-item",{attrs:{disabled:t.saving},on:{click:function(e){return e.preventDefault(),t.onClear()}}},[e("v-list-item-title",[e("v-icon",[t._v("mdi-broom")]),t._v("\n            Limpiar cache\n        ")],1)],1)}),[],!1,null,null,null).exports;function S(t){return(S="function"==typeof Symbol&&"symbol"==typeof Symbol.iterator?function(t){return typeof t}:function(t){return t&&"function"==typeof Symbol&&t.constructor===Symbol&&t!==Symbol.prototype?"symbol":typeof t})(t)}function C(t,e){var i=Object.keys(t);if(Object.getOwnPropertySymbols){var o=Object.getOwnPropertySymbols(t);e&&(o=o.filter((function(e){return Object.getOwnPropertyDescriptor(t,e).enumerable}))),i.push.apply(i,o)}return i}function j(t){for(var e=1;e<arguments.length;e++){var i=null!=arguments[e]?arguments[e]:{};e%2?C(Object(i),!0).forEach((function(e){E(t,e,i[e])})):Object.getOwnPropertyDescriptors?Object.defineProperties(t,Object.getOwnPropertyDescriptors(i)):C(Object(i)).forEach((function(e){Object.defineProperty(t,e,Object.getOwnPropertyDescriptor(i,e))}))}return t}function E(t,e,i){return(e=function(t){var e=function(t,e){if("object"!==S(t)||null===t)return t;var i=t[Symbol.toPrimitive];if(void 0!==i){var o=i.call(t,e||"default");if("object"!==S(o))return o;throw new TypeError("@@toPrimitive must return a primitive value.")}return("string"===e?String:Number)(t)}(t,"string");return"symbol"===S(e)?e:String(e)}(e))in t?Object.defineProperty(t,e,{value:i,enumerable:!0,configurable:!0,writable:!0}):t[e]=i,t}var x={data:function(){return{}},mounted:function(){this.$vuetify.theme.dark=1==this.darkTheme},computed:j(j({},Object(m.e)({_darkTheme:function(t){return t.config.darkTheme}})),{},{darkTheme:{get:function(){return this._darkTheme},set:function(t){this.$vuetify.theme.dark=1==t,this.$store.commit("SET_DARK_THEME",t)}}})};function k(t){return(k="function"==typeof Symbol&&"symbol"==typeof Symbol.iterator?function(t){return typeof t}:function(t){return t&&"function"==typeof Symbol&&t.constructor===Symbol&&t!==Symbol.prototype?"symbol":typeof t})(t)}function P(t,e){var i=Object.keys(t);if(Object.getOwnPropertySymbols){var o=Object.getOwnPropertySymbols(t);e&&(o=o.filter((function(e){return Object.getOwnPropertyDescriptor(t,e).enumerable}))),i.push.apply(i,o)}return i}function I(t){for(var e=1;e<arguments.length;e++){var i=null!=arguments[e]?arguments[e]:{};e%2?P(Object(i),!0).forEach((function(e){D(t,e,i[e])})):Object.getOwnPropertyDescriptors?Object.defineProperties(t,Object.getOwnPropertyDescriptors(i)):P(Object(i)).forEach((function(e){Object.defineProperty(t,e,Object.getOwnPropertyDescriptor(i,e))}))}return t}function D(t,e,i){return(e=function(t){var e=function(t,e){if("object"!==k(t)||null===t)return t;var i=t[Symbol.toPrimitive];if(void 0!==i){var o=i.call(t,e||"default");if("object"!==k(o))return o;throw new TypeError("@@toPrimitive must return a primitive value.")}return("string"===e?String:Number)(t)}(t,"string");return"symbol"===k(e)?e:String(e)}(e))in t?Object.defineProperty(t,e,{value:i,enumerable:!0,configurable:!0,writable:!0}):t[e]=i,t}var A={props:["rightDrawer","right"],components:{ZoomPicker:g,ClearCache:O,ModoTema:Object(n.a)(x,(function(){var t=this,e=t._self._c;return e("v-card",{attrs:{flat:"",tile:""}},[e("v-card-text",[e("v-switch",{attrs:{dense:"","hide-details":"auto",inset:"",label:"Tema oscuro","true-value":"1","false-value":"0"},model:{value:t.darkTheme,callback:function(e){t.darkTheme=e},expression:"darkTheme"}})],1)],1)}),[],!1,null,null,null).exports},data:function(){return{items:[{value:80,text:"80%"},{value:90,text:"90%"},{value:100,text:"100%"},{value:110,text:"110%"},{value:120,text:"120%"}]}},watch:{zoom:function(t){localStorage.setItem("zoom",t)}},computed:I(I({},Object(m.e)({zoom:function(t){return t.config.zoom}})),{},{_zoom:{get:function(){return this.zoom},set:function(t){this.$store.commit("SET_ZOOM",t)}},_rightDrawer:{get:function(){return this.rightDrawer},set:function(t){this.$emit("update:rightDrawer",t)}},_right:{get:function(){return this.right},set:function(t){this.$emit("update:right",t)}}})},L=Object(n.a)(A,(function(){var t=this,e=t._self._c;return e("v-navigation-drawer",{attrs:{right:t._right,temporary:"",fixed:""},model:{value:t._rightDrawer,callback:function(e){t._rightDrawer=e},expression:"_rightDrawer"}},[e("v-list",[e("v-list-item",[e("v-list-item-title",[t._v("CONFIGURACION")])],1),t._v(" "),e("v-divider",{staticClass:"ma-0"}),t._v(" "),e("ZoomPicker"),t._v(" "),e("v-divider",{staticClass:"ma-0"}),t._v(" "),e("ClearCache"),t._v(" "),e("v-divider",{staticClass:"ma-0"}),t._v(" "),e("ModoTema"),t._v(" "),e("v-divider",{staticClass:"ma-0"})],1)],1)}),[],!1,null,null,null).exports,T={computed:{notifications:{get:function(){return this.$store.getters.GET_NOTIFICATIONS}},numberNotifications:{get:function(){return this.$store.getters.GET_NOTIFICATIONS.length}},tieneNotificaciones:{get:function(){return 0!==this.$store.getters.GET_NOTIFICATIONS.length}}},created:function(){},methods:{clearNotifications:function(){this.$store.dispatch("CLEAR_NOTIFICATIONS")},dispachEvent:function(t){this.$store.dispatch("DISPATCH_EVENT",t)}}},N=(i("Y2Qu"),Object(n.a)(T,(function(){var t=this,e=t._self._c;return e("v-menu",{attrs:{bottom:"",left:"","open-on-hover":""},scopedSlots:t._u([{key:"activator",fn:function(i){var o=i.on,n=i.attrs;return[e("v-badge",{staticClass:"mx-3",attrs:{color:0===t.numberNotifications?"primary":"error",content:t.numberNotifications,value:t.numberNotifications,left:""}},[e("v-icon",t._g(t._b({attrs:{color:0===t.numberNotifications?"primary":"error"}},"v-icon",n,!1),o),[t._v("\n        mdi-bell-outline\n      ")])],1)]}}])},[t._v(" "),e("v-list",{staticClass:"overflow-y-auto my-0 py-0",attrs:{"max-height":"400"}},[t.tieneNotificaciones?t._e():e("v-list-item",{staticClass:"sin-notificaciones"},[e("v-list-item-title",[t._v("No tiene notificaciónes")])],1),t._v(" "),t._l(t.notifications,(function(i,o){return e("v-list-item",{key:o,class:i.class,on:{click:function(e){return t.dispachEvent(i)}}},[e("v-list-item-subtitle",[t._v(t._s(i.message))])],1)})),t._v(" "),t.tieneNotificaciones?e("v-divider",{staticClass:"my-0 py-0"}):t._e(),t._v(" "),t.tieneNotificaciones?e("v-list-item",{on:{click:function(e){return t.clearNotifications()}}},[e("v-list-item-subtitle",[t._v("Limpiar Notificaciones")])],1):t._e()],2)],1)}),[],!1,null,"0e25be44",null).exports),R=i("Dkdq"),z=new Array;R.keys().forEach((function(t){z.push(R(t).default)}));var M=z;function F(t){return(F="function"==typeof Symbol&&"symbol"==typeof Symbol.iterator?function(t){return typeof t}:function(t){return t&&"function"==typeof Symbol&&t.constructor===Symbol&&t!==Symbol.prototype?"symbol":typeof t})(t)}function G(t,e){var i=Object.keys(t);if(Object.getOwnPropertySymbols){var o=Object.getOwnPropertySymbols(t);e&&(o=o.filter((function(e){return Object.getOwnPropertyDescriptor(t,e).enumerable}))),i.push.apply(i,o)}return i}function H(t,e,i){return(e=function(t){var e=function(t,e){if("object"!==F(t)||null===t)return t;var i=t[Symbol.toPrimitive];if(void 0!==i){var o=i.call(t,e||"default");if("object"!==F(o))return o;throw new TypeError("@@toPrimitive must return a primitive value.")}return("string"===e?String:Number)(t)}(t,"string");return"symbol"===F(e)?e:String(e)}(e))in t?Object.defineProperty(t,e,{value:i,enumerable:!0,configurable:!0,writable:!0}):t[e]=i,t}var $={components:{passwordForm:r,navegationDrawerLeft:u,notifications:N,NavegationDrawerRight:L},props:["user"],data:function(){return{darkTheme:!1,clipped:!1,returnPassForm:!1,showReports:!1,showPassForm:!1,VueEnv:"development",LaravelEnv:"local",drawer:!1,fixed:!1,noAction:!1,miniVariant:!1,right:!0,rightDrawer:!1,title:"JOEL TORRES FARRO",idUser:null,ReportGroups:[]}},mounted:function(){var t=this.$store.getters.GET_USER;this.title="".concat(t.Nombres," ").concat(t.ApellidoPaterno," ").concat(t.ApellidoMaterno),this.idUser=t.IdEmpleado,this.title=this.title.toUpperCase(),this.VueEnv=this.$store.getters.GET_ENV_VUE,this.LaravelEnv=this.$store.getters.GET_ENV_LARAVEL,this.ReportGroups=M,this.$store.commit("SET_ZOOM",this.zoom)},computed:function(t){for(var e=1;e<arguments.length;e++){var i=null!=arguments[e]?arguments[e]:{};e%2?G(Object(i),!0).forEach((function(e){H(t,e,i[e])})):Object.getOwnPropertyDescriptors?Object.defineProperties(t,Object.getOwnPropertyDescriptors(i)):G(Object(i)).forEach((function(e){Object.defineProperty(t,e,Object.getOwnPropertyDescriptor(i,e))}))}return t}({themeMessage:function(){return!0===this.darkTheme?"MODO DIA":"MODO NOCHE"}},Object(m.e)({zoom:function(t){return t.config.zoom}})),methods:{changeTheme:function(){this.$vuetify.theme.dark=!this.darkTheme,this.darkTheme=!this.darkTheme},update:function(){var t=this;axios.get("/cache/clear").then((function(t){})).catch((function(t){})).finally((function(){t.$router.replace({query:null}),window.location.href=window.location.href}))},logout:function(){var t=document.querySelector('meta[name="csrf-token"]').getAttribute("content");window.axios.defaults.headers.common["X-CSRF-TOKEN"]=t,axios.post("/logout").then((function(t){window.location.href=window.location.href})).catch((function(t){console.log(t.config)}))}}},V=(i("hjD6"),Object(n.a)($,(function(){var t=this,e=t._self._c;return e("v-app",{attrs:{dark:""}},[e("navegation-drawer-left",{attrs:{drawer:t.drawer,clipped:t.clipped,miniVariant:t.miniVariant,noAction:t.noAction},on:{"update:drawer":function(e){t.drawer=e},"update:clipped":function(e){t.clipped=e},"update:miniVariant":function(e){t.miniVariant=e},"update:mini-variant":function(e){t.miniVariant=e},"update:noAction":function(e){t.noAction=e},"update:no-action":function(e){t.noAction=e}}}),t._v(" "),e("v-app-bar",{attrs:{"clipped-left":t.clipped,fixed:"",app:""}},[e("v-app-bar-nav-icon",{on:{click:function(e){e.stopPropagation(),t.drawer=!t.drawer}}}),t._v(" "),e("v-btn",{attrs:{icon:""},on:{click:function(e){return t.$router.push({name:"home.logs"})}}},[e("v-icon",[t._v("mdi-home")])],1),t._v(" "),e("v-toolbar-title",[e("v-menu",{attrs:{bottom:"","offset-y":""},scopedSlots:t._u([{key:"activator",fn:function(i){var o=i.on,n=i.attrs;return[e("v-btn",t._g(t._b({staticClass:"ma-2",attrs:{text:""}},"v-btn",n,!1),o),[e("v-icon",{attrs:{left:"",dark:""}},[t._v("\n                "+t._s(4076==t.idUser?"mdi-heart-circle-outline":"mdi-account-circle-outline")+"\n              ")]),t._v(" "),e("span",{staticClass:"d-none d-sm-inline-flex"},[t._v(t._s(t.title))]),t._v(" "),e("v-icon",{staticClass:"d-none d-sm-block",attrs:{right:"",dark:""}},[t._v("mdi-arrow-down-drop-circle-outline")])],1)]}}])},[t._v(" "),e("v-list",[e("v-list-item",{staticClass:"pr-4",on:{click:function(e){t.showPassForm=!0}}},[e("v-icon",{attrs:{light:""}},[t._v("mdi-shield-lock-outline")]),t._v(" "),e("v-list-item-title",[t._v("Cambiar clave web")])],1),t._v(" "),e("v-list-item",{staticClass:"pr-4",on:{click:function(e){return t.$router.push({name:"home.logs"})}}},[e("v-icon",{attrs:{light:""}},[t._v("mdi-fingerprint")]),t._v(" "),e("v-list-item-title",[t._v("Registro de actividades")])],1),t._v(" "),e("v-list-item",{staticClass:"pr-4",on:{click:t.logout}},[e("v-icon",{attrs:{light:""}},[t._v("mdi-power-standby")]),t._v(" "),e("v-list-item-title",[t._v("Cerrar sesión")])],1)],1)],1),t._v(" "),e("v-menu",{attrs:{bottom:"","offset-y":"",value:t.showReports},scopedSlots:t._u([{key:"activator",fn:function(i){var o=i.on,n=i.attrs;return[e("v-btn",t._g(t._b({staticClass:"ma-2",attrs:{text:""},on:{click:function(e){t.showReports=!0}}},"v-btn",n,!1),o),[e("v-icon",{attrs:{left:"",dark:""}},[t._v("mdi-file-document")]),t._v(" "),e("span",{staticClass:"d-none d-sm-inline-flex"},[t._v("REPORTES")]),t._v(" "),e("v-icon",{staticClass:"d-none d-sm-block",attrs:{right:"",dark:""}},[t._v(" mdi-arrow-down-drop-circle-outline ")])],1)]}}])},[t._v(" "),e("v-list",t._l(t.ReportGroups,(function(i,o){return t.$canReportGroup(i.clave)?e("v-menu",{key:o,attrs:{top:"","offset-x":"","open-on-hover":""},scopedSlots:t._u([{key:"activator",fn:function(o){var n=o.on,r=o.attrs;return[e("v-list-item",t._g(t._b({},"v-list-item",r,!1),n),[e("v-list-item-title",{staticClass:"pr-4"},[e("v-icon",{attrs:{light:"",color:i.color}},[t._v("\n                    "+t._s(i.icon)+"\n                  ")]),t._v("\n                  "+t._s(i.title)+"\n                ")],1)],1)]}}],null,!0)},[t._v(" "),e("v-list",{attrs:{dense:""}},t._l(i.items,(function(i,o){return t.canReportItem(i.clave)?e("v-list-item",{key:o,attrs:{to:i.to,router:"",exact:""},on:{click:function(e){t.showReports=!1}}},[e("v-list-item-content",[e("v-list-item-title",{staticClass:"pr-4"},[e("v-icon",[t._v(t._s(i.icon))]),t._v("\n                      "+t._s(i.title)+"\n                  ")],1)],1)],1):t._e()})),1)],1):t._e()})),1)],1)],1),t._v(" "),e("v-spacer"),t._v(" "),"development"===t.VueEnv?e("v-chip",{staticClass:"ma-2",attrs:{color:"#3FB27F",outlined:""}},[e("v-icon",{attrs:{left:""}},[t._v(" mdi-vuejs")]),t._v("\n      Dev\n    ")],1):t._e(),t._v(" "),"local"===t.LaravelEnv?e("v-chip",{staticClass:"ma-2",attrs:{color:"#FF2D20",outlined:""}},[e("v-icon",{attrs:{left:""}},[t._v(" mdi-laravel")]),t._v("\n      Dev\n    ")],1):t._e(),t._v(" "),e("ConsultaFiliacionSis",{ref:"ConsultaFiliacion",attrs:{"show-open-btn":!1,"hide-button-accept":""}}),t._v(" "),e("v-btn",{attrs:{icon:""}},[e("v-avatar",{attrs:{color:"#00609A",size:"38"},on:{click:function(e){return t.$refs.ConsultaFiliacion.open()}}},[e("span",{staticClass:"white--text"},[e("b",[t._v("SIS")])])])],1),t._v(" "),e("notifications"),t._v(" "),e("v-btn",{attrs:{fab:"",dark:"",outlined:"",title:"Actualizar",small:"",color:"primary"},on:{click:t.update}},[e("v-icon",[t._v("mdi-refresh")])],1),t._v(" "),e("v-btn",{attrs:{icon:""},on:{click:function(e){e.stopPropagation(),t.rightDrawer=!t.rightDrawer}}},[e("v-icon",[t._v("mdi-cog")])],1)],1),t._v(" "),e("v-main",[e("div",[e("transition",{attrs:{mode:"out-in"}},[e("router-view")],1)],1)]),t._v(" "),e("navegation-drawer-right",{attrs:{id:"custom-nav-right",right:t.right,rightDrawer:t.rightDrawer},on:{"update:right":function(e){t.right=e},"update:rightDrawer":function(e){t.rightDrawer=e},"update:right-drawer":function(e){t.rightDrawer=e}}}),t._v(" "),e("password-form",{attrs:{showDialog:t.showPassForm,return:t.returnPassForm},on:{"update:showDialog":function(e){t.showPassForm=e},"update:show-dialog":function(e){t.showPassForm=e},"update:return":function(e){t.returnPassForm=e}}})],1)}),[],!1,null,"a0df4f52",null));e.default=V.exports},naYa:function(t,e,i){"use strict";i.r(e),e.default={icon:"img-doctor-paciente",clave:"KX",title:"Consulta Externa",items:[{icon:"mdi-clipboard-account-outline",title:"Atenciones",to:{name:"externa.atenciones"},clave:"AtencionesCE"},{icon:"mdi-tooth-outline",title:"Odontología",to:{name:"ce.odonto"},clave:"AdmisionCE"},{icon:"mdi-heart-pulse",title:"Triajes",to:{name:"ce.triajes"},clave:"AtencionesTriaje"}]}},oiHO:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-shield-lock",clave:"SG",title:"Seguridad",items:[{icon:"mdi-account-group",title:"Empleados",to:{name:"common.seguridad.empleados"},clave:"Empleado"},{icon:"mdi-tag-multiple",title:"Roles",to:{name:"common.seguridad.roles"},clave:"Roles"}]}},pFP9:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-floor-plan",clave:"ALM",title:"Almacén",items:[{icon:"mdi-warehouse",title:"Almacenes",to:{name:"alm.almacen"},clave:"ALMALM"},{icon:"mdi-clipboard-edit-outline",title:"Inventario",to:{name:"alm.inventario"},clave:"ALMINV"},{icon:"mdi-home-import-outline",title:"Ingresos",to:{name:"alm.ingresos"},clave:"ALMING"},{icon:"mdi-file-document-outline",title:"Solicitudes",to:{name:"alm.solicitudes"},clave:"ALMSOL"},{icon:"mdi-swap-horizontal",title:"Movimientos",to:{name:"alm.movimientos"},clave:"ALMMOV"},{icon:"mdi-merge",title:"Saldos",to:{name:"alm.saldos"},clave:"ALMSAL"}]}},plz4:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-file-document",clave:"LABORATORIO",title:"Laboratorio",color:"",items:[{icon:"mdi-file-document",title:"Resultados por Servicios",to:{name:"laboratorio.reportes.resultados.servicio"},clave:"ID_LabTipoAnalisisResultados",color:""},{icon:"mdi-file-document",title:"Producion por Área",to:{name:"laboratorio.reportes.produccion.area"},clave:"ID_LabProduccion",color:""},{icon:"mdi-file-document",title:"Producion Diaria",to:{name:"laboratorio.reportes.produccion.diaria"},clave:"ID_LabProduccion",color:""},{icon:"mdi-file-document",title:"Producion por Servicio",to:{name:"laboratorio.reportes.produccion.servicio"},clave:"ID_LabProduccion",color:""},{icon:"mdi-file-document",title:"Examenes por Paciente",to:{name:"laboratorio.reportes.examen.paciente"},clave:"ID_LabProduccion",color:""},{icon:"mdi-file-document",title:"Consolidado por Paciente",to:{name:"laboratorio.reportes.consolidado.mensual.paciente"},clave:"ID_LabProduccion",color:""},{icon:"mdi-file-document",title:"Atenciones Diarias",to:{name:"lb.reportes.atencion.diaria"},clave:"ID_LabProduccion",color:""}]}},tXCe:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-flask",clave:"LA",title:"Laboratorio",items:[{icon:"mdi-clipboard-edit-outline",title:"Ordenes",to:{name:"laboratorio.orden.index"},clave:"OrdenesPatologia"},{icon:"mdi-account-outline",title:"Personal",to:{name:"personal-index"},clave:"restringido"},{icon:"mdi-notebook-outline",title:"Plantillas",to:{name:"examen-plantillas"},clave:"LabPlantillas"},{icon:"mdi-test-tube",title:"Pruebas",to:{name:"items-plantilla"},clave:"LabPlantillas"}]}},tg1b:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-file-document",clave:"EMERGENCIA",title:"Emergencia",color:"",items:[{icon:"mdi-file-document",title:"Ingresos diarios",to:{name:"hospitalizacion.reporte.emergencia_hospitalizacion_diaria"},clave:"ID_IngresosEmergencia",color:""},{icon:"mdi-file-document-multiple",title:"Ocupación Camas",to:{name:"emer.reporte.ocupacion-camas"},clave:"ID_Emergencia",color:""}]}},wMHp:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-file-document",clave:"FARMACIA",title:"Farmacia",color:"",items:[{icon:"mdi-file-document",title:"ICI Diario",to:{name:"farmacia.reporte.ici_diario"},clave:"ID_FormatoICI",color:""},{icon:"mdi-file-document",title:"ICI/IDI Mensual",to:{name:"farmacia.reporte.ici_mensual"},clave:"ID_FormatoICI",color:""},{icon:"mdi-file-document",title:"Saldos por almacén",to:{name:"farmacia.reporte.saldo_almacen"},clave:"id_saldos",color:""},{icon:"mdi-file-document",title:"Consumo por pac/diag",to:{name:"farmacia.reporte.consumo_diagnostico"},clave:"ID_ConsumoporNCuenta",color:""},{icon:"mdi-file-document",title:"Consumo por cuenta",to:{name:"farmacia.reporte.consumo_cuenta"},clave:"ID_ConsumoporNCuenta",color:""},{icon:"mdi-file-document",title:"Consumo de farmacias",to:{name:"farmacia.reporte.consumo_total_mensualizado"},clave:"id_saldos",color:""},{icon:"mdi-file-document",title:"Notas Salida",to:{name:"farmacia.reporte.nota_salida"},clave:"id_saldos",color:""},{icon:"mdi-file-document",title:"Movimientos detallados",to:{name:"farmacia.reporte.movimiento.detallado"},clave:"ID_MovimientodeDocumentosdeEntradaySalida",color:""},{icon:"mdi-file-document",title:"Recetas diarias",to:{name:"farmacia.reporte.recetas.diarias"},clave:"ID_MovimientodeDocumentosdeEntradaySalida",color:""}]}},x7sr:function(t,e,i){"use strict";i.r(e),e.default={icon:"img-ambulancia",clave:"KE",title:"Emergencia",items:[{icon:"img-hospital-ingreso",title:"Ingresos",to:{name:"emer.ingresos"},clave:"IngresoTriajeE"},{icon:"img-recepcion",title:"Admisión",to:{name:"emer.admisiones"},clave:"AdmisionConsultorioEmerg"},{icon:"img-registro-medico",title:"Atenciones",to:{name:"emer.atenciones"},clave:"AtencionesE"},{icon:"img-folder-paciente",title:"Pacientes",to:{name:"emer.pacientes"},clave:"PacienteEmerg"}]}},xRWy:function(t,e,i){"use strict";i.r(e),e.default={icon:"mdi-progress-wrench",clave:"SG",title:"Mantenimiento",items:[{icon:"mdi-account-settings",title:"Usuarios y Roles",to:{name:"mantenimiento-usuarios"},clave:"Empleado"},{icon:"mdi-file-table-outline",title:"Catalogo Servicios",to:{name:"mantenimiento-facturacion-catalogo-servicios"},clave:"FacturacionCatalogoServicios"}]}}}]);
>>>>>>> 01f964586b1edb7c5bf6cd9579d066715c4ee347
