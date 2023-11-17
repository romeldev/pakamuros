<<<<<<< HEAD
(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[6],{

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=script&lang=js&":
/*!************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=script&lang=js& ***!
  \************************************************************************************************************************************************************************************************************/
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
    examenes: {
      type: Object / Array
    },
    Paciente: {
      type: Object / Array
    },
    action: {
      type: String
    },
    createdAt: {
      type: String
    },
    streamVal: {
      type: Object,
      required: true
    }
  },
  data: function data() {
    return {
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
    }
  }
});

/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=template&id=18c96816&scoped=true&":
/*!**********************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=template&id=18c96816&scoped=true& ***!
  \**********************************************************************************************************************************************************************************************************************************************************************************************/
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
};
var staticRenderFns = [];
render._withStripped = true;


/***/ }),

/***/ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=style&index=0&id=18c96816&scoped=true&lang=css&":
/*!*******************************************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/css-loader??ref--6-1!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src??ref--6-2!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=style&index=0&id=18c96816&scoped=true&lang=css& ***!
  \*******************************************************************************************************************************************************************************************************************************************************************************************************************************************/
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {

exports = module.exports = __webpack_require__(/*! ../../../../../../node_modules/css-loader/lib/css-base.js */ "./node_modules/css-loader/lib/css-base.js")(false);
// imports


// module
exports.push([module.i, "\ntable > tr > td[data-v-18c96816] {\r\n  display: table-cell;\r\n  vertical-align: top;\n}\r\n", ""]);

// exports


/***/ }),

/***/ "./node_modules/style-loader/index.js!./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=style&index=0&id=18c96816&scoped=true&lang=css&":
/*!***********************************************************************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/style-loader!./node_modules/css-loader??ref--6-1!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src??ref--6-2!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=style&index=0&id=18c96816&scoped=true&lang=css& ***!
  \***********************************************************************************************************************************************************************************************************************************************************************************************************************************************************************/
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {


var content = __webpack_require__(/*! !../../../../../../node_modules/css-loader??ref--6-1!../../../../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../../../../node_modules/postcss-loader/src??ref--6-2!../../../../../../node_modules/vue-loader/lib??vue-loader-options!./componente-examenes.vue?vue&type=style&index=0&id=18c96816&scoped=true&lang=css& */ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=style&index=0&id=18c96816&scoped=true&lang=css&");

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

/***/ "./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue":
/*!***************************************************************************************!*\
  !*** ./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue ***!
  \***************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _componente_examenes_vue_vue_type_template_id_18c96816_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./componente-examenes.vue?vue&type=template&id=18c96816&scoped=true& */ "./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=template&id=18c96816&scoped=true&");
/* harmony import */ var _componente_examenes_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./componente-examenes.vue?vue&type=script&lang=js& */ "./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _componente_examenes_vue_vue_type_style_index_0_id_18c96816_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ./componente-examenes.vue?vue&type=style&index=0&id=18c96816&scoped=true&lang=css& */ "./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=style&index=0&id=18c96816&scoped=true&lang=css&");
/* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! ../../../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");






/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_3__["default"])(
  _componente_examenes_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _componente_examenes_vue_vue_type_template_id_18c96816_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"],
  _componente_examenes_vue_vue_type_template_id_18c96816_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  "18c96816",
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=script&lang=js&":
/*!****************************************************************************************************************!*\
  !*** ./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=script&lang=js& ***!
  \****************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_componente_examenes_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../../node_modules/babel-loader/lib??ref--4-0!../../../../../../node_modules/vue-loader/lib??vue-loader-options!./componente-examenes.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_componente_examenes_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=style&index=0&id=18c96816&scoped=true&lang=css&":
/*!************************************************************************************************************************************************!*\
  !*** ./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=style&index=0&id=18c96816&scoped=true&lang=css& ***!
  \************************************************************************************************************************************************/
/*! no static exports found */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_componente_examenes_vue_vue_type_style_index_0_id_18c96816_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../../node_modules/style-loader!../../../../../../node_modules/css-loader??ref--6-1!../../../../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../../../../node_modules/postcss-loader/src??ref--6-2!../../../../../../node_modules/vue-loader/lib??vue-loader-options!./componente-examenes.vue?vue&type=style&index=0&id=18c96816&scoped=true&lang=css& */ "./node_modules/style-loader/index.js!./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=style&index=0&id=18c96816&scoped=true&lang=css&");
/* harmony import */ var _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_componente_examenes_vue_vue_type_style_index_0_id_18c96816_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_componente_examenes_vue_vue_type_style_index_0_id_18c96816_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__);
/* harmony reexport (unknown) */ for(var __WEBPACK_IMPORT_KEY__ in _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_componente_examenes_vue_vue_type_style_index_0_id_18c96816_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__) if(["default"].indexOf(__WEBPACK_IMPORT_KEY__) < 0) (function(key) { __webpack_require__.d(__webpack_exports__, key, function() { return _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_componente_examenes_vue_vue_type_style_index_0_id_18c96816_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__[key]; }) }(__WEBPACK_IMPORT_KEY__));


/***/ }),

/***/ "./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=template&id=18c96816&scoped=true&":
/*!**********************************************************************************************************************************!*\
  !*** ./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=template&id=18c96816&scoped=true& ***!
  \**********************************************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_componente_examenes_vue_vue_type_template_id_18c96816_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../../node_modules/babel-loader/lib??ref--4-0!../../../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../../../../node_modules/vue-loader/lib??vue-loader-options!./componente-examenes.vue?vue&type=template&id=18c96816&scoped=true& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=template&id=18c96816&scoped=true&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_componente_examenes_vue_vue_type_template_id_18c96816_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_componente_examenes_vue_vue_type_template_id_18c96816_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ })

}]);
=======
/*! For license information please see 6.js.LICENSE.txt */
(window.webpackJsonp=window.webpackJsonp||[]).push([[6],{"/svU":function(e,t,r){var a=r("tkSm");"string"==typeof a&&(a=[[e.i,a,""]]);var o={hmr:!0,transform:void 0,insertInto:void 0};r("aET+")(a,o);a.locals&&(e.exports=a.locals)},"7cEo":function(e,t,r){"use strict";r("/svU")},hlel:function(e,t,r){"use strict";r.r(t);function a(e){return(a="function"==typeof Symbol&&"symbol"==typeof Symbol.iterator?function(e){return typeof e}:function(e){return e&&"function"==typeof Symbol&&e.constructor===Symbol&&e!==Symbol.prototype?"symbol":typeof e})(e)}function o(){o=function(){return e};var e={},t=Object.prototype,r=t.hasOwnProperty,n=Object.defineProperty||function(e,t,r){e[t]=r.value},i="function"==typeof Symbol?Symbol:{},s=i.iterator||"@@iterator",c=i.asyncIterator||"@@asyncIterator",l=i.toStringTag||"@@toStringTag";function u(e,t,r){return Object.defineProperty(e,t,{value:r,enumerable:!0,configurable:!0,writable:!0}),e[t]}try{u({},"")}catch(e){u=function(e,t,r){return e[t]=r}}function d(e,t,r,a){var o=t&&t.prototype instanceof v?t:v,i=Object.create(o.prototype),s=new I(a||[]);return n(i,"_invoke",{value:E(e,r,s)}),i}function f(e,t,r){try{return{type:"normal",arg:e.call(t,r)}}catch(e){return{type:"throw",arg:e}}}e.wrap=d;var p={};function v(){}function m(){}function h(){}var g={};u(g,s,(function(){return this}));var y=Object.getPrototypeOf,_=y&&y(y(k([])));_&&_!==t&&r.call(_,s)&&(g=_);var b=h.prototype=v.prototype=Object.create(g);function x(e){["next","throw","return"].forEach((function(t){u(e,t,(function(e){return this._invoke(t,e)}))}))}function w(e,t){var o;n(this,"_invoke",{value:function(n,i){function s(){return new t((function(o,s){!function o(n,i,s,c){var l=f(e[n],e,i);if("throw"!==l.type){var u=l.arg,d=u.value;return d&&"object"==a(d)&&r.call(d,"__await")?t.resolve(d.__await).then((function(e){o("next",e,s,c)}),(function(e){o("throw",e,s,c)})):t.resolve(d).then((function(e){u.value=e,s(u)}),(function(e){return o("throw",e,s,c)}))}c(l.arg)}(n,i,o,s)}))}return o=o?o.then(s,s):s()}})}function E(e,t,r){var a="suspendedStart";return function(o,n){if("executing"===a)throw new Error("Generator is already running");if("completed"===a){if("throw"===o)throw n;return S()}for(r.method=o,r.arg=n;;){var i=r.delegate;if(i){var s=R(i,r);if(s){if(s===p)continue;return s}}if("next"===r.method)r.sent=r._sent=r.arg;else if("throw"===r.method){if("suspendedStart"===a)throw a="completed",r.arg;r.dispatchException(r.arg)}else"return"===r.method&&r.abrupt("return",r.arg);a="executing";var c=f(e,t,r);if("normal"===c.type){if(a=r.done?"completed":"suspendedYield",c.arg===p)continue;return{value:c.arg,done:r.done}}"throw"===c.type&&(a="completed",r.method="throw",r.arg=c.arg)}}}function R(e,t){var r=t.method,a=e.iterator[r];if(void 0===a)return t.delegate=null,"throw"===r&&e.iterator.return&&(t.method="return",t.arg=void 0,R(e,t),"throw"===t.method)||"return"!==r&&(t.method="throw",t.arg=new TypeError("The iterator does not provide a '"+r+"' method")),p;var o=f(a,e.iterator,t.arg);if("throw"===o.type)return t.method="throw",t.arg=o.arg,t.delegate=null,p;var n=o.arg;return n?n.done?(t[e.resultName]=n.value,t.next=e.nextLoc,"return"!==t.method&&(t.method="next",t.arg=void 0),t.delegate=null,p):n:(t.method="throw",t.arg=new TypeError("iterator result is not an object"),t.delegate=null,p)}function C(e){var t={tryLoc:e[0]};1 in e&&(t.catchLoc=e[1]),2 in e&&(t.finallyLoc=e[2],t.afterLoc=e[3]),this.tryEntries.push(t)}function T(e){var t=e.completion||{};t.type="normal",delete t.arg,e.completion=t}function I(e){this.tryEntries=[{tryLoc:"root"}],e.forEach(C,this),this.reset(!0)}function k(e){if(e){var t=e[s];if(t)return t.call(e);if("function"==typeof e.next)return e;if(!isNaN(e.length)){var a=-1,o=function t(){for(;++a<e.length;)if(r.call(e,a))return t.value=e[a],t.done=!1,t;return t.value=void 0,t.done=!0,t};return o.next=o}}return{next:S}}function S(){return{value:void 0,done:!0}}return m.prototype=h,n(b,"constructor",{value:h,configurable:!0}),n(h,"constructor",{value:m,configurable:!0}),m.displayName=u(h,l,"GeneratorFunction"),e.isGeneratorFunction=function(e){var t="function"==typeof e&&e.constructor;return!!t&&(t===m||"GeneratorFunction"===(t.displayName||t.name))},e.mark=function(e){return Object.setPrototypeOf?Object.setPrototypeOf(e,h):(e.__proto__=h,u(e,l,"GeneratorFunction")),e.prototype=Object.create(b),e},e.awrap=function(e){return{__await:e}},x(w.prototype),u(w.prototype,c,(function(){return this})),e.AsyncIterator=w,e.async=function(t,r,a,o,n){void 0===n&&(n=Promise);var i=new w(d(t,r,a,o),n);return e.isGeneratorFunction(r)?i:i.next().then((function(e){return e.done?e.value:i.next()}))},x(b),u(b,l,"Generator"),u(b,s,(function(){return this})),u(b,"toString",(function(){return"[object Generator]"})),e.keys=function(e){var t=Object(e),r=[];for(var a in t)r.push(a);return r.reverse(),function e(){for(;r.length;){var a=r.pop();if(a in t)return e.value=a,e.done=!1,e}return e.done=!0,e}},e.values=k,I.prototype={constructor:I,reset:function(e){if(this.prev=0,this.next=0,this.sent=this._sent=void 0,this.done=!1,this.delegate=null,this.method="next",this.arg=void 0,this.tryEntries.forEach(T),!e)for(var t in this)"t"===t.charAt(0)&&r.call(this,t)&&!isNaN(+t.slice(1))&&(this[t]=void 0)},stop:function(){this.done=!0;var e=this.tryEntries[0].completion;if("throw"===e.type)throw e.arg;return this.rval},dispatchException:function(e){if(this.done)throw e;var t=this;function a(r,a){return i.type="throw",i.arg=e,t.next=r,a&&(t.method="next",t.arg=void 0),!!a}for(var o=this.tryEntries.length-1;o>=0;--o){var n=this.tryEntries[o],i=n.completion;if("root"===n.tryLoc)return a("end");if(n.tryLoc<=this.prev){var s=r.call(n,"catchLoc"),c=r.call(n,"finallyLoc");if(s&&c){if(this.prev<n.catchLoc)return a(n.catchLoc,!0);if(this.prev<n.finallyLoc)return a(n.finallyLoc)}else if(s){if(this.prev<n.catchLoc)return a(n.catchLoc,!0)}else{if(!c)throw new Error("try statement without catch or finally");if(this.prev<n.finallyLoc)return a(n.finallyLoc)}}}},abrupt:function(e,t){for(var a=this.tryEntries.length-1;a>=0;--a){var o=this.tryEntries[a];if(o.tryLoc<=this.prev&&r.call(o,"finallyLoc")&&this.prev<o.finallyLoc){var n=o;break}}n&&("break"===e||"continue"===e)&&n.tryLoc<=t&&t<=n.finallyLoc&&(n=null);var i=n?n.completion:{};return i.type=e,i.arg=t,n?(this.method="next",this.next=n.finallyLoc,p):this.complete(i)},complete:function(e,t){if("throw"===e.type)throw e.arg;return"break"===e.type||"continue"===e.type?this.next=e.arg:"return"===e.type?(this.rval=this.arg=e.arg,this.method="return",this.next="end"):"normal"===e.type&&t&&(this.next=t),p},finish:function(e){for(var t=this.tryEntries.length-1;t>=0;--t){var r=this.tryEntries[t];if(r.finallyLoc===e)return this.complete(r.completion,r.afterLoc),T(r),p}},catch:function(e){for(var t=this.tryEntries.length-1;t>=0;--t){var r=this.tryEntries[t];if(r.tryLoc===e){var a=r.completion;if("throw"===a.type){var o=a.arg;T(r)}return o}}throw new Error("illegal catch attempt")},delegateYield:function(e,t,r){return this.delegate={iterator:k(e),resultName:t,nextLoc:r},"next"===this.method&&(this.arg=void 0),p}},e}function n(e,t,r,a,o,n,i){try{var s=e[n](i),c=s.value}catch(e){return void r(e)}s.done?t(c):Promise.resolve(c).then(a,o)}function i(e){return function(){var t=this,r=arguments;return new Promise((function(a,o){var i=e.apply(t,r);function s(e){n(i,a,o,s,c,"next",e)}function c(e){n(i,a,o,s,c,"throw",e)}s(void 0)}))}}var s={props:{examenes:{type:Object/Array},Paciente:{type:Object/Array},action:{type:String},createdAt:{type:String},streamVal:{type:Object,required:!0}},data:function(){return{loading:!0,tiposMuestras:["SUERO","PLASMA","SANGRE TOTAL","ORINA","LCR","LIQUIDO PLEURAL","LIQUIDO ASCITICO","HECES","SECRECION","ESPUTO","SEMEN","RASPADO DE PIEL","SECRECION FARINGEA","SECRECION VAGINAL","SECRECION DE HERIDA"],loadingValidar:!1,loadingGuardar:!1}},methods:{addDateNow:function(){return Moment(new Date(this.createdAt)).format("YYYY-MM-DD")},addTimeNow:function(e){return Moment(new Date(this.createdAt)).format("HH:mm")},searchPreviousResul:function(e){var t=this;return i(o().mark((function r(){var a;return o().wrap((function(r){for(;;)switch(r.prev=r.next){case 0:if(a=e.IdPrueba,null!=e.clave_p){r.next=3;break}return r.abrupt("return",!0);case 3:if(null==e.previos_res){r.next=5;break}return r.abrupt("return",!0);case 5:if(!e.in_sync){r.next=7;break}return r.abrupt("return",!0);case 7:t.streamVal.total+=1,axios.get("/laboratorio/pruebas/resultados-previos?IdPrueba=".concat(a,"&clave_p=").concat(e.clave_p),{cancelToken:t.streamVal.cancelToken.token}).then((function(r){var a=r.data;e.in_sync=!0,e.previos_res=a.respuesta,t.streamVal.loaded+=1}));case 9:case"end":return r.stop()}}),r)})))()},saveExamen:function(e){var t=this;this.loadingGuardar=!0;var r=this.$store.getters.GET_USER_ID;axios.post("/api/laboratorio/examen/completar",{examen:e,IdEmpleado:r}).then((function(e){var r=e.data;"200"==r.status?Toast.fire({icon:"success",title:r.message}):t.swalMessage(r.message)})).catch((function(e){e.response?(Toast.fire({icon:"error",title:e.response.data.message}),422==e.response.status?t.errors=e.response.data.errors:t.close()):t.verificarConexion(e)})).finally((function(){t.loadingGuardar=!1}))},validar:function(e){var t=this,r=this.$store.getters.GET_USER_ID;Swal.fire({title:"Estas seguro?",text:"Una vez validado no se podrán modificar los resultados de este examen!",icon:"warning",showCancelButton:!0,confirmButtonColor:"#3085d6",cancelButtonColor:"#d33",confirmButtonText:"Si, validar examen!",cancelButtonText:"Cancelar"}).then((function(a){a.isConfirmed&&(t.loadingValidar=!0,t.loadingGuardar=!0,axios.post("/api/laboratorio/examen/completar",{examen:e,IdEmpleado:r}).then((function(a){var o=a.data;"200"==o.status?axios.post("/api/laboratorio/orden/examen/validar/".concat(e.IdExamen),{IdEmpleado:r}).then((function(e){var r=e.data;"200"==r.status?(Toast.fire({icon:"success",title:r.message}),t.$emit("update:action","valido")):t.swalMessage(r.message)})).catch((function(e){e.response?(Toast.fire({icon:"error",title:e.response.data.message}),422==e.response.status?t.errors=e.response.data.errors:t.close()):t.verificarConexion(e)})).finally((function(){t.loadingValidar=!1})):t.swalMessage(o.message)})).catch((function(e){e.response?(Toast.fire({icon:"error",title:e.response.data.message}),422==e.response.status?t.errors=e.response.data.errors:t.close()):t.verificarConexion(e)})).finally((function(){t.loadingGuardar=!1})))}))},saveExamenAsync:function(e){var t=this;return i(o().mark((function r(){var a,n;return o().wrap((function(r){for(;;)switch(r.prev=r.next){case 0:a=!1,t.loadingGuardar=!0,n=t.$store.getters.GET_USER_ID,axios.post("/api/laboratorio/examen/completar",{examen:e,IdEmpleado:n,IdOrdenLaboratorio:t.IdOrdenLaboratorio}).then((function(e){var r=e.data;"200"==r.status?a=!0:t.swalMessage(r.message)})).catch((function(e){e.response?(Toast.fire({icon:"error",title:e.response.data.message}),422==e.response.status?t.errors=e.response.data.errors:t.close()):t.verificarConexion(e)})).finally((function(){return t.loadingGuardar=!1,a}));case 4:case"end":return r.stop()}}),r)})))()},verificar:function(e){var t=this;return i(o().mark((function r(){var a;return o().wrap((function(r){for(;;)switch(r.prev=r.next){case 0:return a=t.$store.getters.GET_USER_ID,r.next=3,t.saveExamenAsync(e);case 3:t.loadingGuardar=!0,axios.post("/api/laboratorio/orden/examen/verificar/".concat(e.IdExamen),{IdEmpleado:a}).then((function(e){var r=e.data;"200"==r.status?(Toast.fire({icon:"success",title:r.message}),t.$emit("update:action","valido")):t.swalMessage(r.message)})).catch((function(e){e.response?(Toast.fire({icon:"error",title:e.response.data.message}),422==e.response.status?t.errors=e.response.data.errors:t.close()):t.verificarConexion(e)})).finally((function(){t.loadingValidar=!1}));case 5:case"end":return r.stop()}}),r)})))()},getValorReferencial:function(e){switch(e.TipoValorReferencial){case"rango":return"".concat(e.MinimoValorReferencial," A ").concat(e.MaximoValorReferencial);case"menorQue":return"< ".concat(e.MaximoValorReferencial);case"mayorQue":return"".concat(e.MinimoValorReferencial," <");default:return""}},checkInput:function(e){var t=this,r="",a=e.TieneValorReferencial,o=e.TipoValorReferencial,n=e.TipoCampo,i=e.Resultado,s=e.MinimoValorReferencial,c=e.MaximoValorReferencial,l=e.tiene_val_ref_det,u=null;return e.parentvalrefdet&&(u=e.parentvalrefdet.val_ref_det),a&&i&&"number"===n&&i.length>0&&(r=this.switchInput(o,i,s,c)),l&&this.checkParentRef(e)&&i&&"number"===n&&i.length>0&&this.Paciente.categoria&&u.every((function(e){return e.id===t.Paciente.categoria?(r=t.switchInput(e.tipo,i,e.min,e.max),!1):e.id!==t.Paciente.sexo||(r=t.switchInput(e.tipo,i,e.min,e.max),!1)})),r},switchInput:function(e,t,r,a){var o="";switch(e){case"rango":parseFloat(t)<parseFloat(r)&&(o="indigo--text"),parseFloat(t)>parseFloat(a)&&(o="red--text");break;case"menorQue":parseFloat(t)>=parseFloat(a)&&(o="red--text");break;case"mayorQue":parseFloat(t)<=parseFloat(r)&&(o="indigo--text");break;default:o=""}return o},checkParentRef:function(e){var t=!1;return e.parentvalrefdet&&e.parentvalrefdet.val_ref_det&&(t=!0),t},swalMessage:function(e){var t=arguments.length>1&&void 0!==arguments[1]?arguments[1]:"Advertencia!",r=arguments.length>2&&void 0!==arguments[2]?arguments[2]:"warning";Swal.fire({title:t,text:e,icon:r,confirmButtonText:"Ok"})},deshabilitarInput:function(e,t){var r=!1;return r=null!=t.empleado_valido,this.cargos("Respons.Laboratorio")&&(r=!1),r},formatearFechaHora:function(e){var t=e.FechaValidacion,r=e.HoraValidacion;return"".concat(t," ").concat(r.slice(0,8))},verificarConexion:function(e){var t=this.$store.getters.GET_USER_ID;-1!==JSON.stringify(e).indexOf("Network Error")&&(this.swalMessage("El sistema no pudo comunicarse con el servidor","Error de conexion","error"),this.$store.dispatch("STORE_LOG",{accion:"error-conexion",tabla:null,id_referencia:null,detalle:{FechaHoraEvento:Moment().format("Y-M-D HH:mm:ss"),detalles:e},id_empleado:t}))}}},c=(r("7cEo"),r("KHd+")),l=Object(c.a)(s,(function(){var e=this,t=e._self._c;return t("div",{staticClass:"row"},e._l(e.examenes,(function(r,a){return t("div",{key:a,class:r.pruebas.divide().length>1?"col-12":"col-6"},[t("v-card",{key:a,staticClass:"mb-4",attrs:{elevation:"0",outlined:""}},[t("v-card-title",[e._v(e._s(r.Descripcion)+" ")]),e._v(" "),t("v-card-title",[t("v-row",[t("v-col",{attrs:{cols:"auto"}},[t("v-text-field",{attrs:{disabled:e.deshabilitarInput(r.HoraTomaPrueba,r),name:"txtFecha",label:"FECHA DE TOMA DE MUESTRA","hide-details":"",dense:"",outlined:"",type:"date","append-outer-icon":"mdi-google-downasaur"},on:{"click:append-outer":function(){r.FechaTomaPrueba=e.addDateNow()}},model:{value:r.FechaTomaPrueba,callback:function(t){e.$set(r,"FechaTomaPrueba",t)},expression:"subexamen.FechaTomaPrueba"}})],1),e._v(" "),t("v-col",{attrs:{cols:"auto"}},[t("div",{staticStyle:{width:"15rem"}},[t("v-text-field",{attrs:{type:"time",outlined:"","hide-details":"",dense:"",disabled:e.deshabilitarInput(r.HoraTomaPrueba,r),label:"HORA DE TOMA DE MUESTRA","append-outer-icon":"mdi-google-downasaur"},on:{"click:append-outer":function(t){r.HoraTomaPrueba=e.addTimeNow()}},model:{value:r.HoraTomaPrueba,callback:function(t){e.$set(r,"HoraTomaPrueba",t)},expression:"subexamen.HoraTomaPrueba"}})],1)]),e._v(" "),t("v-col",{attrs:{cols:"auto"}},[t("v-autocomplete",{attrs:{dense:"","hide-details":"",outlined:"",disabled:e.deshabilitarInput(r.TipoMuestra,r),label:"TIPO DE MUESTRA",items:e.tiposMuestras,"auto-select-first":""},model:{value:r.TipoMuestra,callback:function(t){e.$set(r,"TipoMuestra",t)},expression:"subexamen.TipoMuestra"}})],1)],1)],1),e._v(" "),t("v-card-text",[t("table",{attrs:{width:"100%"}},[t("tr",e._l(r.pruebas.divide(),(function(a,o){return t("td",{key:o},[t("table",{attrs:{width:"100%"}},[t("thead",[t("tr",[t("th",{staticClass:"text-left"},[e._v("Descripción")]),e._v(" "),t("th",{staticClass:"text-left"},[e._v("Resultado")]),e._v(" "),10124==r.clave_e?t("th",{staticClass:"text-left",attrs:{width:"15%"}},[e._v("\n                      MIC\n                    ")]):e._e(),e._v(" "),t("th",{staticClass:"text-left"},[e._v("Resul. Previos")]),e._v(" "),t("th",{staticClass:"text-left"},[e._v("Val. Refer.")])])]),e._v(" "),t("tbody",e._l(a,(function(a,o){return t("tr",{key:o,class:e.checkInput(a)},[t("td",[t("div",{staticClass:"text-wrap",staticStyle:{width:"6rem","font-size":"0.7rem"}},[e._v("\n                        "+e._s(a.Descripcion)+"\n                      ")])]),e._v(" "),t("td",["number"==a.TipoCampo?t("v-text-field",{attrs:{type:"number",disabled:e.deshabilitarInput(a.Resultado,r),rules:[function(e){return!!e||"requerido."}]},model:{value:a.Resultado,callback:function(t){e.$set(a,"Resultado",t)},expression:"input.Resultado"}}):e._e(),e._v(" "),"string"==a.TipoCampo?t("v-text-field",{attrs:{type:"text",disabled:e.deshabilitarInput(a.Resultado,r),rules:[function(e){return!!e||"requerido."}]},model:{value:a.Resultado,callback:function(t){e.$set(a,"Resultado",t)},expression:"input.Resultado"}}):e._e(),e._v(" "),"combo"==a.TipoCampo?t("select",{directives:[{name:"model",rawName:"v-model",value:a.Resultado,expression:"input.Resultado"}],staticClass:"custom-select",attrs:{disabled:e.deshabilitarInput(a.Resultado,r)},on:{change:function(t){var r=Array.prototype.filter.call(t.target.options,(function(e){return e.selected})).map((function(e){return"_value"in e?e._value:e.value}));e.$set(a,"Resultado",t.target.multiple?r:r[0])}}},[t("option",{attrs:{selected:"",value:""}},[e._v("\n                          Seleccione resultado...\n                        ")]),e._v(" "),e._l(a.DatosCombo,(function(r,a){return t("option",{key:a},[e._v("\n                          "+e._s(r)+"\n                        ")])}))],2):e._e(),e._v(" "),"text"==a.TipoCampo?t("textarea",{directives:[{name:"model",rawName:"v-model",value:a.Resultado,expression:"input.Resultado"}],staticClass:"form-control",attrs:{rows:"6",disabled:e.deshabilitarInput(a.Resultado,r),placeholder:"Ingrese resultado",required:""},domProps:{value:a.Resultado},on:{input:function(t){t.target.composing||e.$set(a,"Resultado",t.target.value)}}}):e._e()],1),e._v(" "),10124==r.clave_e?t("td",[t("input",{directives:[{name:"model",rawName:"v-model",value:a.adicional,expression:"input.adicional"}],staticClass:"form-control",attrs:{disabled:e.deshabilitarInput(a.Resultado,r),type:"text"},domProps:{value:a.adicional},on:{input:function(t){t.target.composing||e.$set(a,"adicional",t.target.value)}}})]):e._e(),e._v(" "),a.in_sync?t("td",[e._v("\n                      "+e._s(a.previos_res)+"\n                    ")]):t("td",[t("v-btn",{attrs:{tabindex:"-100",icon:""},on:{click:function(t){return e.searchPreviousResul(a)}}},[t("v-icon",[e._v("mdi-eye-off")])],1)],1),e._v(" "),t("td",[t("div",{staticStyle:{"font-size":"0.7rem"}},[a.TieneValorReferencial?t("div",[e._v("\n                          "+e._s(e.getValorReferencial(a))+"\n                        ")]):e._e(),e._v(" "),e.checkParentRef(a)?t("ul",{attrs:{type:"”A”"}},e._l(a.parentvalrefdet.val_ref_det,(function(r,a){return t("li",{key:a,domProps:{textContent:e._s(e.formatRefDet(r))}})})),0):e._e()])])])})),0)])])})),0)])]),e._v(" "),t("v-card-actions",[t("textarea",{directives:[{name:"model",rawName:"v-model",value:r.Comentarios,expression:"subexamen.Comentarios"}],staticClass:"form-control",attrs:{rows:"4",disabled:e.deshabilitarInput(r.Comentarios,r),placeholder:"Comentario"},domProps:{value:r.Comentarios},on:{input:function(t){t.target.composing||e.$set(r,"Comentarios",t.target.value)}}})]),e._v(" "),t("v-card-actions",{staticClass:"my-0 py-0"},[t("v-chip",{staticClass:"ma-2",attrs:{color:null===r.empleado_valido?"error":"green darken-3",outlined:"",label:""}},[t("v-icon",{attrs:{left:""}},[e._v("\n            "+e._s(null===r.empleado_valido?"mdi-close-octagon-outline":"mdi-book-check-outline")+"\n          ")]),e._v("\n          "+e._s(null===r.empleado_valido?"Validación pendiente":"Validado por: ".concat(r.empleado_valido.ApellidoPaterno," ").concat(r.empleado_valido.ApellidoMaterno," ").concat(r.empleado_valido.Nombres," "))+"\n        ")],1),e._v(" "),t("v-spacer"),e._v(" "),null===r.empleado_valido&&e.verificarInputsExamen(r)?t("v-btn",{staticClass:"mr-2",attrs:{color:"primary",disabled:e.loadingGuardar,loading:e.loadingGuardar},on:{click:function(t){return e.saveExamen(r)}}},[e._v("\n          Guardar\n        ")]):e._e(),e._v(" "),e.cargos("Validar resultados (Laboratorio)")&&null===r.empleado_valido&&e.verificarInputsExamen(r)?t("v-btn",{staticClass:"white--text mr-2",attrs:{color:"success",outlined:"",loading:e.loadingValidar,title:"Verifica que el resultado es correcto"},on:{click:function(t){return e.validar(r)}}},[e._v("Validar")]):e._e(),e._v(" "),e.cargos("Verificar resultados (Laboratorio)")&&e.verificarInputsExamen(r)&&null===r.empleado_verifico?t("v-btn",{staticClass:"white--text mr-2",attrs:{color:"primary",outlined:"",loading:e.loadingValidar,title:"Verifica que el resultado es correcto"},on:{click:function(t){return e.verificar(r)}}},[e._v("Verificar")]):e._e()],1),e._v(" "),null!=r.FechaValidacion||null!=r.FechaVerificacion?t("v-card-actions",{staticClass:"my-0 py-0"},[null!=r.FechaValidacion?t("v-chip",{staticClass:"ma-2",attrs:{color:"green darken-3",outlined:"",label:""}},[e._v("\n          "+e._s("Fecha y hora de validación: ".concat(e.formatearFechaHora(r)))+"\n        ")]):e._e()],1):e._e(),e._v(" "),r.FechaVerificacion?t("v-card-actions",{staticClass:"my-0 py-0"},[t("v-chip",{staticClass:"ma-2",attrs:{color:null===r.empleado_verifico?"error":"indigo darken-3",outlined:"",label:""}},[t("v-icon",{attrs:{left:""}},[e._v("\n            "+e._s(null===r.empleado_verifico?"mdi-close-octagon-outline":"mdi-book-check-outline")+"\n          ")]),e._v("\n          "+e._s(null===r.empleado_verifico?"Verificación pendiente":"Verificado por: ".concat(r.empleado_verifico.ApellidoPaterno," ").concat(r.empleado_verifico.ApellidoMaterno," ").concat(r.empleado_verifico.Nombres," "))+"\n        ")],1)],1):e._e(),e._v(" "),r.FechaVerificacion?t("v-card-actions",{staticClass:"my-0 py-0"},[r.FechaVerificacion?t("v-chip",{staticClass:"ma-2",attrs:{color:"indigo darken-3",outlined:"",label:""}},[e._v("\n          "+e._s("Fecha y hora de verificación: ".concat(r.FechaVerificacion))+"\n        ")]):e._e()],1):e._e()],1)],1)})),0)}),[],!1,null,"2ff714de",null);t.default=l.exports},tkSm:function(e,t,r){(e.exports=r("I1BE")(!1)).push([e.i,"table>tr>td[data-v-2ff714de]{display:table-cell;vertical-align:top}",""])}}]);
>>>>>>> 593ba9f84c432ccc3edfae136325102b852bdb61
