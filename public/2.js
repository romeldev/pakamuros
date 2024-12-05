<<<<<<< HEAD
(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[2],{

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/ChatExample.vue?vue&type=script&lang=js&":
/*!**********************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/ChatExample.vue?vue&type=script&lang=js& ***!
  \**********************************************************************************************************************************************************************/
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
      title: 'Chat on Real Time',
      sending: false,
      messages: [],
      message: null,
      authChannel: null
    };
  },
  mounted: function mounted() {
    this.startSocket();
    this.scrollToBottom();
  },
  updated: function updated() {
    this.scrollToBottom();
  },
  beforeDestroy: function beforeDestroy() {
    // this.finishSocket()
    this.stopListeningToChat();
  },
  computed: {
    userId: function userId() {
      return this.$user().IdEmpleado;
    }
  },
  methods: {
    handleKeyPress: function handleKeyPress(event) {
      if (event.key === 'Enter') {
        if (event.shiftKey) {
          // Si se presiona Shift + Enter, añade una nueva línea
          this.message += '\n';
          event.preventDefault(); // Evita que se envíe el formulario
        } else {
          // Si solo se presiona Enter, envía el mensaje
          this.onSend();
          event.preventDefault(); // Evita el salto de línea
        }
      }
    },
    scrollToBottom: function scrollToBottom() {
      var _this = this;
      this.$nextTick(function () {
        var container = _this.$refs.messagesContainer;
        container.scrollTop = container.scrollHeight;
      });
    },
    startSocket: function startSocket() {
      var _this2 = this;
      this.authChannel = Echo["private"]("auth").listen('.chat-new-message', function (e) {
        var data = e.payload;
        _this2.messages.push(data);
      });
    },
    stopListeningToChat: function stopListeningToChat() {
      if (this.authChannel) {
        this.authChannel.stopListening('.chat-new-message');
      }
      this.finishSocket();
    },
    finishSocket: function finishSocket() {
      Echo.leave("private-channel");
    },
    hasMessage: function hasMessage() {
      return this.message && this.message.length > 0;
    },
    onSend: function onSend() {
      var _this3 = this;
      return _asyncToGenerator( /*#__PURE__*/_regeneratorRuntime().mark(function _callee() {
        var _yield$axios$post, data;
        return _regeneratorRuntime().wrap(function _callee$(_context) {
          while (1) switch (_context.prev = _context.next) {
            case 0:
              if (_this3.hasMessage()) {
                _context.next = 2;
                break;
              }
              return _context.abrupt("return");
            case 2:
              _context.prev = 2;
              _this3.sending = true;
              _context.next = 6;
              return axios.post('/common/ws/chat', {
                message: _this3.message
              });
            case 6:
              _yield$axios$post = _context.sent;
              data = _yield$axios$post.data;
              _this3.message = null;
              _this3.$nextTick(function () {
                _this3.$refs.inputMessage.focus();
              });
              _context.next = 15;
              break;
            case 12:
              _context.prev = 12;
              _context.t0 = _context["catch"](2);
              _this3.$toast('error', _context.t0.message);
            case 15:
              _context.prev = 15;
              _this3.sending = false;
              return _context.finish(15);
            case 18:
            case "end":
              return _context.stop();
          }
        }, _callee, null, [[2, 12, 15, 18]]);
      }))();
    }
  }
});

/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/Example.vue?vue&type=script&lang=js&":
/*!*************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/Example.vue?vue&type=script&lang=js& ***!
  \*************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _components_ChatExample_vue__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../components/ChatExample.vue */ "./resources/js/components/ChatExample.vue");

/* harmony default export */ __webpack_exports__["default"] = ({
  components: {
    ChatExample: _components_ChatExample_vue__WEBPACK_IMPORTED_MODULE_0__["default"]
  }
});

/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/ChatExample.vue?vue&type=template&id=384f54d7&scoped=true&":
/*!********************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/ChatExample.vue?vue&type=template&id=384f54d7&scoped=true& ***!
  \********************************************************************************************************************************************************************************************************************************************************/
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
      outlined: ""
    }
  }, [_c("v-card-title", {
    staticClass: "text-center"
  }, [_c("v-icon", {
    attrs: {
      left: ""
    }
  }, [_vm._v("mdi-chat")]), _vm._v("\n        " + _vm._s(_vm.title) + "\n    ")], 1), _vm._v(" "), _c("v-divider", {
    staticClass: "my-0"
  }), _vm._v(" "), _c("v-card-text", {
    ref: "messagesContainer",
    staticClass: "messages-container"
  }, [_c("v-row", {
    attrs: {
      "no-gutters": ""
    }
  }, _vm._l(_vm.messages, function (message, key) {
    return _c("v-col", {
      key: key,
      attrs: {
        cols: "12"
      }
    }, [_c("b", {
      "class": message.user_id == _vm.userId ? "green--text" : "blue--text"
    }, [_vm._v(_vm._s(message.user_name) + ":")]), _vm._v(" "), _c("span", {
      staticStyle: {
        "white-space": "pre-line"
      },
      domProps: {
        innerHTML: _vm._s(message.message)
      }
    })]);
  }), 1)], 1), _vm._v(" "), _c("v-divider", {
    staticClass: "my-0"
  }), _vm._v(" "), _c("v-card-actions", [_c("v-textarea", {
    ref: "inputMessage",
    staticClass: "custom-input",
    attrs: {
      dense: "",
      outlined: "",
      rows: "1",
      "auto-grow": "",
      "hide-details": "auto",
      disabled: _vm.sending
    },
    on: {
      keydown: _vm.handleKeyPress
    },
    scopedSlots: _vm._u([{
      key: "append-outer",
      fn: function fn() {
        return [_c("v-btn", {
          attrs: {
            icon: "",
            loading: _vm.sending,
            disabled: !_vm.hasMessage()
          },
          on: {
            click: _vm.onSend
          }
        }, [_c("v-icon", [_vm._v("mdi-send")])], 1)];
      },
      proxy: true
    }]),
    model: {
      value: _vm.message,
      callback: function callback($$v) {
        _vm.message = $$v;
      },
      expression: "message"
    }
  })], 1)], 1);
};
var staticRenderFns = [];
render._withStripped = true;


/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/Example.vue?vue&type=template&id=b1583eca&":
/*!***********************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/Example.vue?vue&type=template&id=b1583eca& ***!
  \***********************************************************************************************************************************************************************************************************************************/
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
    staticClass: "ma-3"
  }, [_c("ChatExample")], 1);
};
var staticRenderFns = [];
render._withStripped = true;


/***/ }),

/***/ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/ChatExample.vue?vue&type=style&index=0&id=384f54d7&scoped=true&lang=css&":
/*!*****************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/css-loader??ref--6-1!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src??ref--6-2!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/ChatExample.vue?vue&type=style&index=0&id=384f54d7&scoped=true&lang=css& ***!
  \*****************************************************************************************************************************************************************************************************************************************************************************************************/
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {

exports = module.exports = __webpack_require__(/*! ../../../node_modules/css-loader/lib/css-base.js */ "./node_modules/css-loader/lib/css-base.js")(false);
// imports


// module
exports.push([module.i, "\n.custom-input[data-v-384f54d7] .v-input__append-outer {\r\n    margin-top: 2px !important;\r\n    /* background: red; */\n}\n.messages-container[data-v-384f54d7] {\r\n    max-height: 200px;\r\n    overflow-y: auto;\n}\r\n", ""]);

// exports


/***/ }),

/***/ "./node_modules/style-loader/index.js!./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/ChatExample.vue?vue&type=style&index=0&id=384f54d7&scoped=true&lang=css&":
/*!*********************************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/style-loader!./node_modules/css-loader??ref--6-1!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src??ref--6-2!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/ChatExample.vue?vue&type=style&index=0&id=384f54d7&scoped=true&lang=css& ***!
  \*********************************************************************************************************************************************************************************************************************************************************************************************************************************/
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {


var content = __webpack_require__(/*! !../../../node_modules/css-loader??ref--6-1!../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../node_modules/postcss-loader/src??ref--6-2!../../../node_modules/vue-loader/lib??vue-loader-options!./ChatExample.vue?vue&type=style&index=0&id=384f54d7&scoped=true&lang=css& */ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/ChatExample.vue?vue&type=style&index=0&id=384f54d7&scoped=true&lang=css&");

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

/***/ "./resources/js/components/ChatExample.vue":
/*!*************************************************!*\
  !*** ./resources/js/components/ChatExample.vue ***!
  \*************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _ChatExample_vue_vue_type_template_id_384f54d7_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./ChatExample.vue?vue&type=template&id=384f54d7&scoped=true& */ "./resources/js/components/ChatExample.vue?vue&type=template&id=384f54d7&scoped=true&");
/* harmony import */ var _ChatExample_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./ChatExample.vue?vue&type=script&lang=js& */ "./resources/js/components/ChatExample.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _ChatExample_vue_vue_type_style_index_0_id_384f54d7_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ./ChatExample.vue?vue&type=style&index=0&id=384f54d7&scoped=true&lang=css& */ "./resources/js/components/ChatExample.vue?vue&type=style&index=0&id=384f54d7&scoped=true&lang=css&");
/* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! ../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");






/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_3__["default"])(
  _ChatExample_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _ChatExample_vue_vue_type_template_id_384f54d7_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"],
  _ChatExample_vue_vue_type_template_id_384f54d7_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  "384f54d7",
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/components/ChatExample.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/components/ChatExample.vue?vue&type=script&lang=js&":
/*!**************************************************************************!*\
  !*** ./resources/js/components/ChatExample.vue?vue&type=script&lang=js& ***!
  \**************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_ChatExample_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../node_modules/babel-loader/lib??ref--4-0!../../../node_modules/vue-loader/lib??vue-loader-options!./ChatExample.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/ChatExample.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_ChatExample_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/components/ChatExample.vue?vue&type=style&index=0&id=384f54d7&scoped=true&lang=css&":
/*!**********************************************************************************************************!*\
  !*** ./resources/js/components/ChatExample.vue?vue&type=style&index=0&id=384f54d7&scoped=true&lang=css& ***!
  \**********************************************************************************************************/
/*! no static exports found */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_ChatExample_vue_vue_type_style_index_0_id_384f54d7_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../node_modules/style-loader!../../../node_modules/css-loader??ref--6-1!../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../node_modules/postcss-loader/src??ref--6-2!../../../node_modules/vue-loader/lib??vue-loader-options!./ChatExample.vue?vue&type=style&index=0&id=384f54d7&scoped=true&lang=css& */ "./node_modules/style-loader/index.js!./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/ChatExample.vue?vue&type=style&index=0&id=384f54d7&scoped=true&lang=css&");
/* harmony import */ var _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_ChatExample_vue_vue_type_style_index_0_id_384f54d7_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_ChatExample_vue_vue_type_style_index_0_id_384f54d7_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__);
/* harmony reexport (unknown) */ for(var __WEBPACK_IMPORT_KEY__ in _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_ChatExample_vue_vue_type_style_index_0_id_384f54d7_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__) if(["default"].indexOf(__WEBPACK_IMPORT_KEY__) < 0) (function(key) { __webpack_require__.d(__webpack_exports__, key, function() { return _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_ChatExample_vue_vue_type_style_index_0_id_384f54d7_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__[key]; }) }(__WEBPACK_IMPORT_KEY__));


/***/ }),

/***/ "./resources/js/components/ChatExample.vue?vue&type=template&id=384f54d7&scoped=true&":
/*!********************************************************************************************!*\
  !*** ./resources/js/components/ChatExample.vue?vue&type=template&id=384f54d7&scoped=true& ***!
  \********************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_ChatExample_vue_vue_type_template_id_384f54d7_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../node_modules/babel-loader/lib??ref--4-0!../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../node_modules/vue-loader/lib??vue-loader-options!./ChatExample.vue?vue&type=template&id=384f54d7&scoped=true& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/ChatExample.vue?vue&type=template&id=384f54d7&scoped=true&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_ChatExample_vue_vue_type_template_id_384f54d7_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_ChatExample_vue_vue_type_template_id_384f54d7_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ }),

/***/ "./resources/js/views/Example.vue":
/*!****************************************!*\
  !*** ./resources/js/views/Example.vue ***!
  \****************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _Example_vue_vue_type_template_id_b1583eca___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./Example.vue?vue&type=template&id=b1583eca& */ "./resources/js/views/Example.vue?vue&type=template&id=b1583eca&");
/* harmony import */ var _Example_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./Example.vue?vue&type=script&lang=js& */ "./resources/js/views/Example.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");





/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__["default"])(
  _Example_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _Example_vue_vue_type_template_id_b1583eca___WEBPACK_IMPORTED_MODULE_0__["render"],
  _Example_vue_vue_type_template_id_b1583eca___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  null,
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/views/Example.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/views/Example.vue?vue&type=script&lang=js&":
/*!*****************************************************************!*\
  !*** ./resources/js/views/Example.vue?vue&type=script&lang=js& ***!
  \*****************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Example_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../node_modules/babel-loader/lib??ref--4-0!../../../node_modules/vue-loader/lib??vue-loader-options!./Example.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/Example.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Example_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/views/Example.vue?vue&type=template&id=b1583eca&":
/*!***********************************************************************!*\
  !*** ./resources/js/views/Example.vue?vue&type=template&id=b1583eca& ***!
  \***********************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_Example_vue_vue_type_template_id_b1583eca___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../node_modules/babel-loader/lib??ref--4-0!../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../node_modules/vue-loader/lib??vue-loader-options!./Example.vue?vue&type=template&id=b1583eca& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/Example.vue?vue&type=template&id=b1583eca&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_Example_vue_vue_type_template_id_b1583eca___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_Example_vue_vue_type_template_id_b1583eca___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ })

}]);
=======
(window.webpackJsonp=window.webpackJsonp||[]).push([[2],{"2kju":function(e,t,o){"use strict";o("HEBs")},HEBs:function(e,t,o){var s=o("xqVL");"string"==typeof s&&(s=[[e.i,s,""]]);var n={hmr:!0,transform:void 0,insertInto:void 0};o("aET+")(s,n);s.locals&&(e.exports=s.locals)},IPkk:function(e,t,o){"use strict";o.r(t);var s={props:{dialog:{type:Boolean,default:!1},actions:{type:String,default:"CREATE"},item:{type:Object}},components:{FormCentroCosto:function(){return o.e(3).then(o.bind(null,"rzya"))}},data:function(){return{FormCentroCostoloading:!1,dialogoBusquedaPac:!1,loading:!1,editedItem:{id:null,nombre:null,centro_costo_id:null,centro_costo:null,responsables:[],responsables_id:[]},showForm:{centro_costo:!1},action:{centro_costo:"CREATE"},rules:{counter:function(e){return 1<=e<=15||"Min 1 - Max 15"}},RespHeaders:[{text:"Responsables",value:"nombre",sortable:!1},{text:"",value:"actions",sortable:!1,width:"15px"}],selectedResp:null,entriesCentroCosto:[],entriesResponsables:[],outputResponsables:[],errors:[]}},computed:{formTitle:function(){return"CREATE"===this.actions?"Formulario Nuevo almacen":"Formulario Actualizar almacen"},dialogState:{get:function(){return this.dialog&&("UPDATE"===this.actions&&(this.editedItem=this.item),this.initState()),this.dialog},set:function(e){!1===e&&(this.editedItem={id:null,nombre:null,centro_costo_id:null,centro_costo:null,responsables:[]},this.errors=[]),this.$emit("update:dialog",e)}}},watch:{"action.centro_costo":{handler:function(e,t){"SUCCESS"===e&&this.getFormMeans()}}},mounted:function(){this.initState()},methods:{initState:function(){this.getFormMeans(),this.getResponsables()},openFormCentroCosto:function(){this.showForm.centro_costo=!0,this.action.centro_costo="CREATE"},getFormMeans:function(){var e=this;axios.post("/almacen/almacen/form-alm").then((function(t){var o=t.data;e.entriesCentroCosto=o.centro_costo})).catch((function(e){Toast.fire({icon:"error",title:e.response.data.message})}))},getResponsables:function(){var e=this;axios.post("/almacen/responsable/list-select").then((function(t){var o=t.data;e.entriesResponsables=o})).catch((function(e){Toast.fire({icon:"error",title:e.response.data.message})}))},save:function(){var e=this,t=this.$store.getters.GET_USER_ID;this.editedItem.empleado_id=t;var o=[];this.editedItem.responsables.forEach((function(e){o.push(e.IdEmpleado)})),this.editedItem.responsables_id=o;var s="UPDATE"===this.actions?"/almacen/almacen/update":"/almacen/almacen/store";axios.post(s,this.editedItem).then((function(t){var o=t.data;"200"==o.status?(Toast.fire({icon:"success",title:o.message}),e.$emit("update:actions","SUCCESS"),e.dialogState=!1):Toast.fire({icon:"error",title:o.message})})).catch((function(t){Toast.fire({icon:"error",title:t.response.data.message}),422==t.response.status&&(e.errors=t.response.data.errors)}))},addResponsable:function(){var e=this;if(null!=this.selectedResp){-1===this.editedItem.responsables.findIndex((function(t){return t.IdEmpleado===e.selectedResp.IdEmpleado}))?(this.editedItem.responsables.push(this.selectedResp),this.selectedResp=null):window.alert("Responsable ya registrado")}},removeResponsable:function(e){var t;-1!=(t=this.editedItem.responsables.findIndex((function(t){return t.IdEmpleado===e.IdEmpleado})))&&this.editedItem.responsables.splice(t,1)}}},n=(o("2kju"),o("KHd+")),a=Object(n.a)(s,(function(){var e=this,t=e._self._c;return t("v-dialog",{attrs:{"max-width":"60rem",height:"50rem"},model:{value:e.dialogState,callback:function(t){e.dialogState=t},expression:"dialogState"}},[t("v-card",[t("v-card-text",{staticClass:"mt-3"},[t("div",{staticClass:"row"},[t("div",{staticClass:"col-12 col-md-6"},[t("div",{staticClass:"col-12"},[t("span",{staticClass:"headline"},[e._v(e._s(e.formTitle))])]),e._v(" "),t("div",{staticClass:"col-12"},[t("v-text-field",{attrs:{label:"Nombre","error-messages":e.errors.nombre},model:{value:e.editedItem.nombre,callback:function(t){e.$set(e.editedItem,"nombre",t)},expression:"editedItem.nombre"}})],1),e._v(" "),t("div",{staticClass:"col-12"},[t("v-autocomplete",{attrs:{solo:"",label:"Centro costo",items:e.entriesCentroCosto,"error-messages":e.errors.centro_costo_id,"append-outer-icon":"mdi-map-marker-plus-outline","item-value":"id","item-text":"nombre",clearable:""},on:{"click:append-outer":function(t){return e.openFormCentroCosto()}},model:{value:e.editedItem.centro_costo_id,callback:function(t){e.$set(e.editedItem,"centro_costo_id",t)},expression:"editedItem.centro_costo_id"}})],1)]),e._v(" "),t("div",{staticClass:"col-12 col-md-6"},[t("div",{staticClass:"row"},[t("div",{staticClass:"col-12"},[t("v-autocomplete",{attrs:{solo:"","single-line":"","hide-details":"",label:"Responsable",items:e.entriesResponsables,"append-outer-icon":"mdi-plus-circle-outline","return-object":"","item-value":"IdEmpleado","item-text":"nombre",clearable:""},on:{"click:append-outer":function(t){return e.addResponsable()}},model:{value:e.selectedResp,callback:function(t){e.selectedResp=t},expression:"selectedResp"}})],1),e._v(" "),t("div",{staticClass:"col-12"},[t("v-data-table",{attrs:{dense:"",headers:e.RespHeaders,items:e.editedItem.responsables,loading:e.loading,"loading-text":"Cargando...","footer-props":{"items-per-page-options":[5]},"items-per-page":5},scopedSlots:e._u([{key:"item.actions",fn:function(o){var s=o.item;return[t("v-btn",{attrs:{icon:""},on:{click:function(t){return e.removeResponsable(s)}}},[t("v-icon",{attrs:{color:"error"}},[e._v("mdi-minus-circle-outline")])],1)]}}])})],1)])])])]),e._v(" "),t("v-card-actions",[t("v-spacer"),e._v(" "),t("v-btn",{attrs:{color:"error"},on:{click:function(t){e.dialogState=!1}}},[e._v("CANCELAR")]),e._v(" "),t("v-btn",{attrs:{color:"primary"},on:{click:function(t){return e.save()}}},[e._v("GUARDAR")])],1),e._v(" "),t("form-centro-costo",{attrs:{dialog:e.showForm.centro_costo,actions:e.action.centro_costo},on:{"update:dialog":function(t){return e.$set(e.showForm,"centro_costo",t)},"update:actions":function(t){return e.$set(e.action,"centro_costo",t)}}})],1)],1)}),[],!1,null,"95e4c976",null);t.default=a.exports},xqVL:function(e,t,o){(e.exports=o("I1BE")(!1)).push([e.i,".input-x-small[data-v-95e4c976]{width:10rem!important}.input-x-small[data-v-95e4c976],.span-x-small[data-v-95e4c976]{height:1.5rem!important;font-size:.8rem!important}.span-x-small[data-v-95e4c976]{width:7rem!important}.width-input-x-small[data-v-95e4c976]{width:10rem!important;font-size:.8rem!important}.height-input-x-small[data-v-95e4c976]{height:1.5rem!important;font-size:.8rem!important}#btn-x-small[data-v-95e4c976]{width:1.5rem;height:1.5rem}",""])}}]);
>>>>>>> 6666eef25374fafbc6733941527febc40824da08
