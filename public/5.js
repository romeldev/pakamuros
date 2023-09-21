<<<<<<< HEAD
(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[5],{

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=script&lang=js&":
/*!************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=script&lang=js& ***!
  \************************************************************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
function _typeof(obj) { "@babel/helpers - typeof"; return _typeof = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function (obj) { return typeof obj; } : function (obj) { return obj && "function" == typeof Symbol && obj.constructor === Symbol && obj !== Symbol.prototype ? "symbol" : typeof obj; }, _typeof(obj); }
function _regeneratorRuntime() { "use strict"; /*! regenerator-runtime -- Copyright (c) 2014-present, Facebook, Inc. -- license (MIT): https://github.com/facebook/regenerator/blob/main/LICENSE */ _regeneratorRuntime = function _regeneratorRuntime() { return exports; }; var exports = {}, Op = Object.prototype, hasOwn = Op.hasOwnProperty, defineProperty = Object.defineProperty || function (obj, key, desc) { obj[key] = desc.value; }, $Symbol = "function" == typeof Symbol ? Symbol : {}, iteratorSymbol = $Symbol.iterator || "@@iterator", asyncIteratorSymbol = $Symbol.asyncIterator || "@@asyncIterator", toStringTagSymbol = $Symbol.toStringTag || "@@toStringTag"; function define(obj, key, value) { return Object.defineProperty(obj, key, { value: value, enumerable: !0, configurable: !0, writable: !0 }), obj[key]; } try { define({}, ""); } catch (err) { define = function define(obj, key, value) { return obj[key] = value; }; } function wrap(innerFn, outerFn, self, tryLocsList) { var protoGenerator = outerFn && outerFn.prototype instanceof Generator ? outerFn : Generator, generator = Object.create(protoGenerator.prototype), context = new Context(tryLocsList || []); return defineProperty(generator, "_invoke", { value: makeInvokeMethod(innerFn, self, context) }), generator; } function tryCatch(fn, obj, arg) { try { return { type: "normal", arg: fn.call(obj, arg) }; } catch (err) { return { type: "throw", arg: err }; } } exports.wrap = wrap; var ContinueSentinel = {}; function Generator() {} function GeneratorFunction() {} function GeneratorFunctionPrototype() {} var IteratorPrototype = {}; define(IteratorPrototype, iteratorSymbol, function () { return this; }); var getProto = Object.getPrototypeOf, NativeIteratorPrototype = getProto && getProto(getProto(values([]))); NativeIteratorPrototype && NativeIteratorPrototype !== Op && hasOwn.call(NativeIteratorPrototype, iteratorSymbol) && (IteratorPrototype = NativeIteratorPrototype); var Gp = GeneratorFunctionPrototype.prototype = Generator.prototype = Object.create(IteratorPrototype); function defineIteratorMethods(prototype) { ["next", "throw", "return"].forEach(function (method) { define(prototype, method, function (arg) { return this._invoke(method, arg); }); }); } function AsyncIterator(generator, PromiseImpl) { function invoke(method, arg, resolve, reject) { var record = tryCatch(generator[method], generator, arg); if ("throw" !== record.type) { var result = record.arg, value = result.value; return value && "object" == _typeof(value) && hasOwn.call(value, "__await") ? PromiseImpl.resolve(value.__await).then(function (value) { invoke("next", value, resolve, reject); }, function (err) { invoke("throw", err, resolve, reject); }) : PromiseImpl.resolve(value).then(function (unwrapped) { result.value = unwrapped, resolve(result); }, function (error) { return invoke("throw", error, resolve, reject); }); } reject(record.arg); } var previousPromise; defineProperty(this, "_invoke", { value: function value(method, arg) { function callInvokeWithMethodAndArg() { return new PromiseImpl(function (resolve, reject) { invoke(method, arg, resolve, reject); }); } return previousPromise = previousPromise ? previousPromise.then(callInvokeWithMethodAndArg, callInvokeWithMethodAndArg) : callInvokeWithMethodAndArg(); } }); } function makeInvokeMethod(innerFn, self, context) { var state = "suspendedStart"; return function (method, arg) { if ("executing" === state) throw new Error("Generator is already running"); if ("completed" === state) { if ("throw" === method) throw arg; return doneResult(); } for (context.method = method, context.arg = arg;;) { var delegate = context.delegate; if (delegate) { var delegateResult = maybeInvokeDelegate(delegate, context); if (delegateResult) { if (delegateResult === ContinueSentinel) continue; return delegateResult; } } if ("next" === context.method) context.sent = context._sent = context.arg;else if ("throw" === context.method) { if ("suspendedStart" === state) throw state = "completed", context.arg; context.dispatchException(context.arg); } else "return" === context.method && context.abrupt("return", context.arg); state = "executing"; var record = tryCatch(innerFn, self, context); if ("normal" === record.type) { if (state = context.done ? "completed" : "suspendedYield", record.arg === ContinueSentinel) continue; return { value: record.arg, done: context.done }; } "throw" === record.type && (state = "completed", context.method = "throw", context.arg = record.arg); } }; } function maybeInvokeDelegate(delegate, context) { var methodName = context.method, method = delegate.iterator[methodName]; if (undefined === method) return context.delegate = null, "throw" === methodName && delegate.iterator["return"] && (context.method = "return", context.arg = undefined, maybeInvokeDelegate(delegate, context), "throw" === context.method) || "return" !== methodName && (context.method = "throw", context.arg = new TypeError("The iterator does not provide a '" + methodName + "' method")), ContinueSentinel; var record = tryCatch(method, delegate.iterator, context.arg); if ("throw" === record.type) return context.method = "throw", context.arg = record.arg, context.delegate = null, ContinueSentinel; var info = record.arg; return info ? info.done ? (context[delegate.resultName] = info.value, context.next = delegate.nextLoc, "return" !== context.method && (context.method = "next", context.arg = undefined), context.delegate = null, ContinueSentinel) : info : (context.method = "throw", context.arg = new TypeError("iterator result is not an object"), context.delegate = null, ContinueSentinel); } function pushTryEntry(locs) { var entry = { tryLoc: locs[0] }; 1 in locs && (entry.catchLoc = locs[1]), 2 in locs && (entry.finallyLoc = locs[2], entry.afterLoc = locs[3]), this.tryEntries.push(entry); } function resetTryEntry(entry) { var record = entry.completion || {}; record.type = "normal", delete record.arg, entry.completion = record; } function Context(tryLocsList) { this.tryEntries = [{ tryLoc: "root" }], tryLocsList.forEach(pushTryEntry, this), this.reset(!0); } function values(iterable) { if (iterable) { var iteratorMethod = iterable[iteratorSymbol]; if (iteratorMethod) return iteratorMethod.call(iterable); if ("function" == typeof iterable.next) return iterable; if (!isNaN(iterable.length)) { var i = -1, next = function next() { for (; ++i < iterable.length;) if (hasOwn.call(iterable, i)) return next.value = iterable[i], next.done = !1, next; return next.value = undefined, next.done = !0, next; }; return next.next = next; } } return { next: doneResult }; } function doneResult() { return { value: undefined, done: !0 }; } return GeneratorFunction.prototype = GeneratorFunctionPrototype, defineProperty(Gp, "constructor", { value: GeneratorFunctionPrototype, configurable: !0 }), defineProperty(GeneratorFunctionPrototype, "constructor", { value: GeneratorFunction, configurable: !0 }), GeneratorFunction.displayName = define(GeneratorFunctionPrototype, toStringTagSymbol, "GeneratorFunction"), exports.isGeneratorFunction = function (genFun) { var ctor = "function" == typeof genFun && genFun.constructor; return !!ctor && (ctor === GeneratorFunction || "GeneratorFunction" === (ctor.displayName || ctor.name)); }, exports.mark = function (genFun) { return Object.setPrototypeOf ? Object.setPrototypeOf(genFun, GeneratorFunctionPrototype) : (genFun.__proto__ = GeneratorFunctionPrototype, define(genFun, toStringTagSymbol, "GeneratorFunction")), genFun.prototype = Object.create(Gp), genFun; }, exports.awrap = function (arg) { return { __await: arg }; }, defineIteratorMethods(AsyncIterator.prototype), define(AsyncIterator.prototype, asyncIteratorSymbol, function () { return this; }), exports.AsyncIterator = AsyncIterator, exports.async = function (innerFn, outerFn, self, tryLocsList, PromiseImpl) { void 0 === PromiseImpl && (PromiseImpl = Promise); var iter = new AsyncIterator(wrap(innerFn, outerFn, self, tryLocsList), PromiseImpl); return exports.isGeneratorFunction(outerFn) ? iter : iter.next().then(function (result) { return result.done ? result.value : iter.next(); }); }, defineIteratorMethods(Gp), define(Gp, toStringTagSymbol, "Generator"), define(Gp, iteratorSymbol, function () { return this; }), define(Gp, "toString", function () { return "[object Generator]"; }), exports.keys = function (val) { var object = Object(val), keys = []; for (var key in object) keys.push(key); return keys.reverse(), function next() { for (; keys.length;) { var key = keys.pop(); if (key in object) return next.value = key, next.done = !1, next; } return next.done = !0, next; }; }, exports.values = values, Context.prototype = { constructor: Context, reset: function reset(skipTempReset) { if (this.prev = 0, this.next = 0, this.sent = this._sent = undefined, this.done = !1, this.delegate = null, this.method = "next", this.arg = undefined, this.tryEntries.forEach(resetTryEntry), !skipTempReset) for (var name in this) "t" === name.charAt(0) && hasOwn.call(this, name) && !isNaN(+name.slice(1)) && (this[name] = undefined); }, stop: function stop() { this.done = !0; var rootRecord = this.tryEntries[0].completion; if ("throw" === rootRecord.type) throw rootRecord.arg; return this.rval; }, dispatchException: function dispatchException(exception) { if (this.done) throw exception; var context = this; function handle(loc, caught) { return record.type = "throw", record.arg = exception, context.next = loc, caught && (context.method = "next", context.arg = undefined), !!caught; } for (var i = this.tryEntries.length - 1; i >= 0; --i) { var entry = this.tryEntries[i], record = entry.completion; if ("root" === entry.tryLoc) return handle("end"); if (entry.tryLoc <= this.prev) { var hasCatch = hasOwn.call(entry, "catchLoc"), hasFinally = hasOwn.call(entry, "finallyLoc"); if (hasCatch && hasFinally) { if (this.prev < entry.catchLoc) return handle(entry.catchLoc, !0); if (this.prev < entry.finallyLoc) return handle(entry.finallyLoc); } else if (hasCatch) { if (this.prev < entry.catchLoc) return handle(entry.catchLoc, !0); } else { if (!hasFinally) throw new Error("try statement without catch or finally"); if (this.prev < entry.finallyLoc) return handle(entry.finallyLoc); } } } }, abrupt: function abrupt(type, arg) { for (var i = this.tryEntries.length - 1; i >= 0; --i) { var entry = this.tryEntries[i]; if (entry.tryLoc <= this.prev && hasOwn.call(entry, "finallyLoc") && this.prev < entry.finallyLoc) { var finallyEntry = entry; break; } } finallyEntry && ("break" === type || "continue" === type) && finallyEntry.tryLoc <= arg && arg <= finallyEntry.finallyLoc && (finallyEntry = null); var record = finallyEntry ? finallyEntry.completion : {}; return record.type = type, record.arg = arg, finallyEntry ? (this.method = "next", this.next = finallyEntry.finallyLoc, ContinueSentinel) : this.complete(record); }, complete: function complete(record, afterLoc) { if ("throw" === record.type) throw record.arg; return "break" === record.type || "continue" === record.type ? this.next = record.arg : "return" === record.type ? (this.rval = this.arg = record.arg, this.method = "return", this.next = "end") : "normal" === record.type && afterLoc && (this.next = afterLoc), ContinueSentinel; }, finish: function finish(finallyLoc) { for (var i = this.tryEntries.length - 1; i >= 0; --i) { var entry = this.tryEntries[i]; if (entry.finallyLoc === finallyLoc) return this.complete(entry.completion, entry.afterLoc), resetTryEntry(entry), ContinueSentinel; } }, "catch": function _catch(tryLoc) { for (var i = this.tryEntries.length - 1; i >= 0; --i) { var entry = this.tryEntries[i]; if (entry.tryLoc === tryLoc) { var record = entry.completion; if ("throw" === record.type) { var thrown = record.arg; resetTryEntry(entry); } return thrown; } } throw new Error("illegal catch attempt"); }, delegateYield: function delegateYield(iterable, resultName, nextLoc) { return this.delegate = { iterator: values(iterable), resultName: resultName, nextLoc: nextLoc }, "next" === this.method && (this.arg = undefined), ContinueSentinel; } }, exports; }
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
        text: "Una vez validado no se podran modificar los resultados de este examen!",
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
    }, [_vm._v("\n            " + _vm._s(subexamen.empleado_valido === null ? "mdi-close-octagon-outline" : "mdi-book-check-outline") + "\n          ")]), _vm._v("\n          " + _vm._s(subexamen.empleado_valido === null ? "Validacion pendiente" : "Validado por: ".concat(subexamen.empleado_valido.ApellidoPaterno, " ").concat(subexamen.empleado_valido.ApellidoMaterno, " ").concat(subexamen.empleado_valido.Nombres, " ")) + "\n        ")], 1), _vm._v(" "), _c("v-spacer"), _vm._v(" "), subexamen.empleado_valido === null && _vm.verificarInputsExamen(subexamen) ? _c("v-btn", {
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
    }, [_vm._v("\n            " + _vm._s(subexamen.empleado_verifico === null ? "mdi-close-octagon-outline" : "mdi-book-check-outline") + "\n          ")]), _vm._v("\n          " + _vm._s(subexamen.empleado_verifico === null ? "Verificacion pendiente" : "Verificado por: ".concat(subexamen.empleado_verifico.ApellidoPaterno, " ").concat(subexamen.empleado_verifico.ApellidoMaterno, " ").concat(subexamen.empleado_verifico.Nombres, " ")) + "\n        ")], 1)], 1) : _vm._e(), _vm._v(" "), subexamen.FechaVerificacion ? _c("v-card-actions", {
      staticClass: "my-0 py-0"
    }, [subexamen.FechaVerificacion ? _c("v-chip", {
      staticClass: "ma-2",
      attrs: {
        color: "indigo darken-3",
        outlined: "",
        label: ""
      }
    }, [_vm._v("\n          " + _vm._s("Fecha y hora de verificacion: ".concat(subexamen.FechaVerificacion)) + "\n        ")]) : _vm._e()], 1) : _vm._e()], 1)], 1);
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
(window.webpackJsonp=window.webpackJsonp||[]).push([[5],{"/Kf4":function(t,e,a){"use strict";a("Dlvc")},Dlvc:function(t,e,a){var i=a("EeR9");"string"==typeof i&&(i=[[t.i,i,""]]);var o={hmr:!0,transform:void 0,insertInto:void 0};a("aET+")(i,o);i.locals&&(t.exports=i.locals)},EeR9:function(t,e,a){(t.exports=a("I1BE")(!1)).push([t.i,"fieldset[data-v-48072335]{display:block;-webkit-margin-start:2px!important;margin-inline-start:2px!important;-webkit-margin-end:2px!important;margin-inline-end:2px!important;-webkit-padding-before:.35em!important;padding-block-start:.35em!important;-webkit-padding-start:.75em!important;padding-inline-start:.75em!important;-webkit-padding-end:.75em!important;padding-inline-end:.75em!important;-webkit-padding-after:.625em!important;padding-block-end:.625em!important;min-inline-size:-moz-min-content!important;min-inline-size:min-content!important;border:1px groove threedface!important;-o-border-image:initial!important;border-image:initial!important;width:100%;height:100%}legend[data-v-48072335]{font-size:14px;display:block!important;-webkit-padding-start:2px!important;padding-inline-start:2px!important;-webkit-padding-end:2px!important;padding-inline-end:2px!important;border:initial none!important;border-color:initial!important;-o-border-image:initial!important;border-image:initial!important}tr>td[data-v-48072335],tr>th[data-v-48072335]{font-size:.7rem!important}div.scroll[data-v-48072335]{margin:4px,4px;padding:4px;height:20vh;overflow-x:hidden;overflow-y:auto;text-align:justify}.input-x-small[data-v-48072335]{height:1.5rem!important;font-size:.8rem!important}#inputGroupSelectPac[data-v-48072335],.table td[data-v-48072335],.table th[data-v-48072335]{padding:0}#dateOfPadding[data-v-48072335],#timeOfPadding[data-v-48072335]{padding:0 1px}#btn-x-small[data-v-48072335]{width:1.5rem}#autocomplete[data-v-48072335],#btn-x-small[data-v-48072335]{height:1.5rem}",""])},qlQf:function(t,e,a){"use strict";a.r(e);var i={name:"FormPatologiaClinica",props:{showModal:{type:Boolean,default:!1},action:{type:String},ordenSelected:{type:Object/Array,default:{}},boletaSelected:{type:Object/Array,default:{}},return:{type:Object/Array,default:[]}},data:function(){return{tab:"1",cabecera:{nro_movim:"",estado:"Registrado",fech_reg:(new Date).toLocaleString("en-GB",{timeZone:"America/Lima"}).substr(0,10),fech_cpt:"".concat((new Date).toLocaleString("en-GB",{timeZone:"America/Lima"}).substr(0,17).replace(",",""))},orden:{IdMovimiento:null,IdOrden:null,IdPaciente:null,FechaCreacion:null,IdCuentaAtencion:null,nroHistoriaClinica:null,ApellidoPaterno:null,ApellidoMaterno:null,regOrden:null,IdMedicoIngreso:null},entriesPaciente:{NroHistoriaClinica:"",IdTipoNumeracion:"",ApellidoPaterno:"",ApellidoMaterno:"",PrimerNombre:"",SegundoNombre:"",IdTipoSexo:"Seleccione sexo...",FechaNacimiento:"",HoraNac:"",Edad:""},detalleFacOrden:[],entriesPruebas:[],entriesTipFinFarm:[],entriesMedicosSolicita:[],entriesRegistranOrden:[],entriesTiposNumeracionHistoria:[],entriesRecetas:[],entriesAtencion:{IdFormaPago:"",servicio:{},dFuenteFinanciamiento:"",IdMedicoIngreso:"",medico_detalles:""},entriesComprobante:{idOrdenPago:"",RazonSocial:"",IdPaciente:"",IdCuentaAtencion:""},pruebaSelected:{},search:{nroCuenta:"",serie:"",correlativo:"",nroReceta:""},chkOpciones:{IAFANoCubre:!1,tieneCuenta:!0},medicoSolitaSelected:{idEmpleado:"",ApNom:"",Colegiatura:""}}},watch:{"entriesComprobante.IdCuentaAtencion":{handler:function(t,e){if(t)this.search.nroCuenta=t,this.atencionesSelecionarPorCuenta();else{var a=this.entriesComprobante.RazonSocial.split(" ");this.entriesPaciente.ApellidoPaterno=a[0]?a[0]:"",this.entriesPaciente.ApellidoMaterno=a[1]?a[1]:"",this.entriesPaciente.PrimerNombre=a[2]?a[2]:"",this.entriesPaciente.SegundoNombre=a[3]?a[3]:""}}},"entriesAtencion.IdPaciente":{handler:function(t,e){t&&this.searcPacientePorId(t)}},"entriesRecetas.idCuentaAtencion":{handler:function(t,e){t&&(this.search.nroCuenta=t,this.atencionesSelecionarPorCuenta())}},"atencion.IdEmpleado":{handler:function(t,e){if(t){var a=this.entriesMedicosSolicita.findIndex((function(e){return e.idEmpleado==t}));Object.assign(this.medicoSolitaSelected,this.entriesMedicosSolicita[a])}}}},computed:{title:function(){switch(this.action){case"edit":return"Modificar Órdenes Anatomía Patológica";case"search":return"Consultar Órdenes Anatomía Patológica";default:return"Agregar Órdenes Anatomía Patológica"}},modalState:{get:function(){return this.showModal},set:function(t){this.$emit("update:showModal",t)}},subTotalPrueba:function(){var t=0;return this.pruebaSelected.IdProducto&&(t=parseFloat(this.pruebaSelected.Cantidad)*parseFloat(this.pruebaSelected.PrecioUnitario)),t},pruebasItems:function(){return this.entriesPruebas.map((function(t){var e="".concat(t.Codigo,"-").concat(t.Nombre);return Object.assign({},t,{Nombre:e})}))},atencion:function(){var t="",e=this.entriesAtencion,a=e.FechaIngreso,i=void 0===a?"":a,o=e.dTipoServicio,n=void 0===o?"":o,s=e.estadoCta,r=void 0===s?"":s,l=e.IdFormaPago,c=void 0===l?"":l,p=e.IdEmpleado,d=void 0===p?"":p;return(i=i.length>9?new Date(i).toLocaleString("en-GB",{timeZone:"America/Lima"}).substr(0,10):"").length>9&&(t="F.Ing: ".concat(i," - ").concat(n," - (Est: ").concat(r,")")),this.orden.IdMedicoIngreso=d,c=this.chkOpciones.IAFANoCubre?1:c,Object.assign({},this.entriesAtencion,{detalles:t,IdFormaPago:c})},datosPaciente:function(){var t=this.entriesPaciente.FechaNacimiento,e=void 0===t?"":t,a=e.substr(11,16);return e=e.substr(0,10),Object.assign({},this.entriesPaciente,{FechaNacimiento:e,HoraNac:a})}},mounted:function(){},created:function(){this.getPruebasSelect(),this.getTiposFinanciamientoFarmacia(),this.getRegistranOrden(),this.getMedicosSolita(),this.getTiposNumeracionHistoria()},methods:{getPruebasSelect:function(){var t=this;this.loading=!0,axios.post("/api/laboratorio/anato-patologica/listar-pruebas-select",{param:this.search}).then((function(e){var a=e.data;t.entriesPruebas=a.resultado})).catch((function(t){t.response?t.response.status:t.request})).finally((function(){t.loading=!1}))},getTiposFinanciamientoFarmacia:function(){var t=this;this.loading=!0,axios.post("/api/laboratorio/anato-patologica/listar-tipos-financiamiento-farmacia").then((function(e){var a=e.data;t.entriesTipFinFarm=a.resultado})).catch((function(t){t.response?t.response.status:t.request})).finally((function(){t.loading=!1}))},getRegistranOrden:function(){var t=this;this.loading=!0,axios.post("/api/laboratorio/anato-patologica/listar-registran-orden").then((function(e){var a=e.data;t.entriesRegistranOrden=a.resultado})).catch((function(t){t.response?t.response.status:t.request})).finally((function(){t.loading=!1}))},getMedicosSolita:function(){var t=this;this.loading=!0,axios.post("/api/laboratorio/anato-patologica/listar-medico-solicita").then((function(e){var a=e.data;t.entriesMedicosSolicita=a.resultado})).catch((function(t){t.response?t.response.status:t.request})).finally((function(){t.loading=!1}))},getTiposNumeracionHistoria:function(){var t=this;this.loading=!0,axios.post("/api/laboratorio/anato-patologica/listar-tipos-numeracion-historia").then((function(e){var a=e.data;t.entriesTiposNumeracionHistoria=a.resultado})).catch((function(t){t.response?t.response.status:t.request})).finally((function(){t.loading=!1}))},searcPacientePorId:function(t){var e=this;this.loading=!0,axios.post("/api/laboratorio/anato-patologica/buscar-paciente-por-id",{param:{idPaciente:t}}).then((function(t){var a=t.data;e.entriesPaciente=a.resultado})).catch((function(t){t.response?t.response.status:t.request})).finally((function(){e.loading=!1}))},atencionesSelecionarPorCuenta:function(){var t=this;this.loading=!0,axios.post("/api/laboratorio/anato-patologica/atenciones-selecionar-por-cuenta",{param:this.search}).then((function(e){var a=e.data;a.resultado.length>0&&(t.entriesAtencion=a.resultado[0])})).catch((function(t){t.response?t.response.status:t.request})).finally((function(){t.loading=!1}))},comprobantePorNroSerie:function(){var t=this;this.loading=!0,axios.post("/api/laboratorio/anato-patologica/buscar-comprobantes-por-nro-serie",{param:this.search}).then((function(e){var a=e.data;a.resultado.length>0&&(t.entriesComprobante=a.resultado[0])})).catch((function(t){t.response?t.response.status:t.request})).finally((function(){t.loading=!1}))},recetasConCabeceraYdetalleSoloCpt:function(){var t=this;this.loading=!0,axios.post("/api/laboratorio/anato-patologica/buscar-detalles-recetas",{param:this.search}).then((function(e){var a=e.data;a.resultado.length>0&&(t.entriesRecetas=a.resultado[0])})).catch((function(t){t.response?t.response.status:t.request})).finally((function(){t.loading=!1}))},addDetalleFacOrden:function(){var t=this;if(-1===this.detalleFacOrden.findIndex((function(e){return e.IdProducto===t.pruebaSelected.IdProducto}))&&this.pruebaSelected.IdProducto){this.pruebaSelected.SubTotal=this.subTotalPrueba;var e={},a=this.pruebaSelected.Nombre;a=(a=a.split("-"))[1],Object.assign(e,this.pruebaSelected,{Nombre:a}),this.detalleFacOrden.unshift(e)}else this.$store.dispatch("SWAL_MESSAGE",{message:"Esta prueba ya se encuentra registrada"});this.pruebaSelected={}},removeDetalleFacOrden:function(t){var e,a=t.IdProducto;e=this.detalleFacOrden.findIndex((function(t){return t.IdProducto===a})),this.detalleFacOrden.splice(e,1)},saveOrden:function(){var t=this;this.loading=!0;var e={param:{IdUsuario:this.$store.getters.GET_USER_ID}};axios.post("/api/laboratorio/anato-patologica/registrar-orden",e).then((function(t){var e=t.data;console.log(e)})).catch((function(t){t.response?t.response.status:t.request})).finally((function(){t.loading=!1}))},clearFormDetalleFacOrden:function(){},save:function(){},close:function(){this.$emit("update:showModal",!1)}}},o=(a("/Kf4"),a("KHd+")),n=Object(o.a)(i,(function(){var t=this,e=t._self._c;return e("v-row",{attrs:{justify:"center"}},[e("v-dialog",{attrs:{persistent:"",fullscreen:"","max-width":"80vw"},model:{value:t.modalState,callback:function(e){t.modalState=e},expression:"modalState"}},[e("v-card",[e("v-card-title",{staticClass:"py-1"},[t._v("\n        "+t._s(t.title)+"\n      ")]),t._v(" "),e("v-card-text",[e("v-row",[e("v-col",{staticClass:"pt-0 px-1",attrs:{cols:"9"}},[e("fieldset",[e("legend",[t._v("Datos de cabecera")]),t._v(" "),e("v-row",[e("v-col",{staticClass:"px-1 pt-1 pb-1 mt-1",attrs:{cols:"3"}},[e("div",{staticClass:"input-group"},[e("span",{staticClass:"input-group-text input-x-small",staticStyle:{width:"5rem !important"}},[t._v("N° Movim:\n                    ")]),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.cabecera.nro_movim,expression:"cabecera.nro_movim"}],staticClass:"form-control input-x-small",staticStyle:{width:"4rem !important"},attrs:{type:"number",disabled:""},domProps:{value:t.cabecera.nro_movim},on:{input:function(e){e.target.composing||t.$set(t.cabecera,"nro_movim",e.target.value)}}})])]),t._v(" "),e("v-col",{staticClass:"px-1 pt-1 pb-1 mt-1",attrs:{cols:"3"}},[e("div",{staticClass:"input-group"},[e("span",{staticClass:"input-group-text input-x-small",staticStyle:{width:"5rem !important"}},[t._v("Estado:\n                    ")]),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.cabecera.estado,expression:"cabecera.estado"}],staticClass:"form-control input-x-small",staticStyle:{width:"6rem !important"},attrs:{type:"text",disabled:""},domProps:{value:t.cabecera.estado},on:{input:function(e){e.target.composing||t.$set(t.cabecera,"estado",e.target.value)}}})])]),t._v(" "),e("v-col",{staticClass:"px-1 pt-1 pb-1 mt-1",attrs:{cols:"3"}},[e("div",{staticClass:"input-group"},[e("span",{staticClass:"input-group-text input-x-small",staticStyle:{width:"5rem !important"}},[t._v("Fech.Reg:\n                    ")]),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.cabecera.fech_reg,expression:"cabecera.fech_reg"}],staticClass:"form-control input-x-small",attrs:{type:"datetime",disabled:""},domProps:{value:t.cabecera.fech_reg},on:{input:function(e){e.target.composing||t.$set(t.cabecera,"fech_reg",e.target.value)}}})])]),t._v(" "),e("v-col",{staticClass:"px-1 pt-1 pb-1 mt-1",attrs:{cols:"3"}},[e("div",{staticClass:"input-group"},[e("span",{staticClass:"input-group-text input-x-small",staticStyle:{width:"5rem !important"}},[t._v("F. CPT:\n                    ")]),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.cabecera.fech_cpt,expression:"cabecera.fech_cpt"}],staticClass:"form-control input-x-small",attrs:{type:"datetime"},domProps:{value:t.cabecera.fech_cpt},on:{input:function(e){e.target.composing||t.$set(t.cabecera,"fech_cpt",e.target.value)}}})])])],1),t._v(" "),e("v-row",[e("v-col",{staticClass:"pt-0 px-2",attrs:{cols:"12"}},[e("fieldset",[e("legend",{staticStyle:{display:"flex !important","justify-content":"space-around !important"}},[e("div",{staticClass:"form-check form-check-inline"},[e("input",{directives:[{name:"model",rawName:"v-model",value:t.tab,expression:"tab"}],staticClass:"form-check-input",attrs:{type:"radio",name:"procedencia",value:"1"},domProps:{checked:t._q(t.tab,"1")},on:{change:function(e){t.tab="1"}}}),t._v(" "),e("label",{staticClass:"form-check-label",attrs:{for:"flexCheckDefault"}},[t._v("\n                          Paciente (Con N° de cuenta)\n                        ")])]),t._v(" "),e("div",{staticClass:"form-check form-check-inline"},[e("input",{directives:[{name:"model",rawName:"v-model",value:t.tab,expression:"tab"}],staticClass:"form-check-input",attrs:{type:"radio",name:"procedencia",value:"0"},domProps:{checked:t._q(t.tab,"0")},on:{change:function(e){t.tab="0"}}}),t._v(" "),e("label",{staticClass:"form-check-label",attrs:{for:"flexCheckDefault"}},[t._v("\n                          Externo (Con Boleta)\n                        ")])])]),t._v(" "),"1"==t.tab?e("v-row",[e("v-col",{staticClass:"mb-1 pb-1",attrs:{cols:"12"}},[e("v-row",[e("v-col",{staticClass:"py-1 pl-2 pr-0",attrs:{cols:"3"}},[e("div",{staticClass:"input-group"},[e("span",{staticClass:"input-group-text input-x-small",staticStyle:{width:"5rem !important"}},[t._v("N° Cuenta:\n                              ")]),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.search.nroCuenta,expression:"search.nroCuenta"}],staticClass:"form-control input-x-small",attrs:{type:"number"},domProps:{value:t.search.nroCuenta},on:{keyup:function(e){return!e.type.indexOf("key")&&t._k(e.keyCode,"enter",13,e.key,"Enter")?null:t.atencionesSelecionarPorCuenta()},input:function(e){e.target.composing||t.$set(t.search,"nroCuenta",e.target.value)}}}),t._v(" "),e("v-btn",{attrs:{"x-small":"",fab:"",id:"btn-x-small"}},[e("v-icon",[t._v("mdi-magnify")])],1)],1)]),t._v(" "),e("v-col",{staticClass:"py-1 pl-1 pr-0",attrs:{cols:"6"}},[e("div",{staticClass:"input-group"},[e("input",{directives:[{name:"model",rawName:"v-model",value:t.atencion.detalles,expression:"atencion.detalles"}],staticClass:"form-control input-x-small",attrs:{type:"text",disabled:""},domProps:{value:t.atencion.detalles},on:{input:function(e){e.target.composing||t.$set(t.atencion,"detalles",e.target.value)}}})])]),t._v(" "),e("v-col",{staticClass:"py-1 pl-2 pr-2",attrs:{cols:"3"}},[e("div",{staticClass:"input-group"},[e("span",{staticClass:"input-group-text input-x-small",staticStyle:{width:"5rem !important"}},[t._v("N° Receta:\n                              ")]),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.search.nroReceta,expression:"search.nroReceta"}],staticClass:"form-control input-x-small",attrs:{type:"number"},domProps:{value:t.search.nroReceta},on:{keyup:function(e){return!e.type.indexOf("key")&&t._k(e.keyCode,"enter",13,e.key,"Enter")?null:t.recetasConCabeceraYdetalleSoloCpt()},input:function(e){e.target.composing||t.$set(t.search,"nroReceta",e.target.value)}}}),t._v(" "),e("v-btn",{attrs:{"x-small":"",fab:"",id:"btn-x-small"}},[e("v-icon",[t._v("mdi-magnify")])],1)],1)])],1),t._v(" "),e("v-row",[e("v-col",{staticClass:"py-1 pl-2 pr-0",attrs:{cols:"9"}},[e("div",{staticClass:"input-group"},[e("span",{staticClass:"input-group-text input-x-small",staticStyle:{width:"7rem !important"}},[t._v("Procedencia:\n                              ")]),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.atencion.servicio.Nombre,expression:"atencion.servicio.Nombre"}],staticClass:"form-control input-x-small",staticStyle:{width:"7rem !important"},attrs:{type:"text",disabled:""},domProps:{value:t.atencion.servicio.Nombre},on:{input:function(e){e.target.composing||t.$set(t.atencion.servicio,"Nombre",e.target.value)}}}),t._v(" "),e("select",{directives:[{name:"model",rawName:"v-model",value:t.atencion.IdFormaPago,expression:"atencion.IdFormaPago"}],staticClass:"form-select form-control input-x-small",staticStyle:{width:"4rem !important"},attrs:{id:"inputGroupSelectPac"},on:{change:function(e){var a=Array.prototype.filter.call(e.target.options,(function(t){return t.selected})).map((function(t){return"_value"in t?t._value:t.value}));t.$set(t.atencion,"IdFormaPago",e.target.multiple?a:a[0])}}},t._l(t.entriesTipFinFarm,(function(a,i){return e("option",{key:i,attrs:{disabled:""},domProps:{value:a.IdTipoFinanciamiento}},[t._v("\n                                  "+t._s(a.Descripcion)+"\n                                ")])})),0)])]),t._v(" "),e("v-col",{staticClass:"py-1 pl-2 pr-0",attrs:{cols:"3"}},[e("div",{staticClass:"form-check form-check-inline"},[e("input",{directives:[{name:"model",rawName:"v-model",value:t.chkOpciones.IAFANoCubre,expression:"chkOpciones.IAFANoCubre"}],staticClass:"form-check-input",attrs:{type:"checkbox",name:"procedencia"},domProps:{checked:Array.isArray(t.chkOpciones.IAFANoCubre)?t._i(t.chkOpciones.IAFANoCubre,null)>-1:t.chkOpciones.IAFANoCubre},on:{change:function(e){var a=t.chkOpciones.IAFANoCubre,i=e.target,o=!!i.checked;if(Array.isArray(a)){var n=t._i(a,null);i.checked?n<0&&t.$set(t.chkOpciones,"IAFANoCubre",a.concat([null])):n>-1&&t.$set(t.chkOpciones,"IAFANoCubre",a.slice(0,n).concat(a.slice(n+1)))}else t.$set(t.chkOpciones,"IAFANoCubre",o)}}}),t._v(" "),e("label",{staticClass:"form-check-label",attrs:{for:"flexCheckDefault"}},[t._v("\n                                IAFA NO CUBRE\n                              ")])])])],1),t._v(" "),e("v-row",[e("v-col",{staticClass:"py-1 pl-2 pr-2",attrs:{cols:"6"}},[e("div",{staticClass:"input-group"},[e("span",{staticClass:"input-group-text input-x-small",staticStyle:{width:"7rem !important"}},[t._v("Fte.Finan/IAFA:\n                              ")]),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.atencion.dFuenteFinanciamiento,expression:"atencion.dFuenteFinanciamiento"}],staticClass:"form-control input-x-small",attrs:{type:"text",disabled:""},domProps:{value:t.atencion.dFuenteFinanciamiento},on:{input:function(e){e.target.composing||t.$set(t.atencion,"dFuenteFinanciamiento",e.target.value)}}})])]),t._v(" "),e("v-col",{staticClass:"py-1 pl-2 pr-2",attrs:{cols:"3"}},[e("div",{staticClass:"input-group"},[e("span",{staticClass:"input-group-text input-x-small",staticStyle:{width:"7rem !important"}},[t._v("N° Cita:\n                              ")]),t._v(" "),e("input",{staticClass:"form-control input-x-small",attrs:{type:"number"}})])])],1)],1)],1):t._e(),t._v(" "),"0"==t.tab?e("v-row",[e("v-col",{staticClass:"mb-1 pb-1",attrs:{cols:"12"}},[e("v-row",[e("v-col",{staticClass:"py-1 pl-2 pr-0",attrs:{cols:"4"}},[e("div",{staticClass:"input-group"},[e("span",{staticClass:"input-group-text input-x-small",staticStyle:{width:"5rem !important"}},[t._v("N° Boleta:\n                              ")]),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.search.serie,expression:"search.serie"}],staticClass:"form-control input-x-small",attrs:{type:"text"},domProps:{value:t.search.serie},on:{input:function(e){e.target.composing||t.$set(t.search,"serie",e.target.value)}}}),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.search.correlativo,expression:"search.correlativo"}],staticClass:"form-control input-x-small",staticStyle:{width:"3rem !important"},attrs:{type:"number"},domProps:{value:t.search.correlativo},on:{keyup:function(e){return!e.type.indexOf("key")&&t._k(e.keyCode,"enter",13,e.key,"Enter")?null:t.comprobantePorNroSerie()},input:function(e){e.target.composing||t.$set(t.search,"correlativo",e.target.value)}}})])]),t._v(" "),e("v-col",{staticClass:"py-1 pl-1 pr-0",attrs:{cols:"5"}}),t._v(" "),e("v-col",{staticClass:"py-1 pl-2 pr-2",attrs:{cols:"3"}},[e("div",{staticClass:"input-group"},[e("span",{staticClass:"input-group-text input-x-small",staticStyle:{width:"5rem !important"}},[t._v("N° Orden:\n                              ")]),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.entriesComprobante.idOrdenPago,expression:"entriesComprobante.idOrdenPago"}],staticClass:"form-control input-x-small",attrs:{type:"number",disabled:""},domProps:{value:t.entriesComprobante.idOrdenPago},on:{input:function(e){e.target.composing||t.$set(t.entriesComprobante,"idOrdenPago",e.target.value)}}})])])],1)],1)],1):t._e(),t._v(" "),e("v-row",[e("v-col",{staticClass:"py-1 pl-2 pr-2",attrs:{cols:"6"}},[e("div",{staticClass:"input-group"},[e("span",{staticClass:"input-group-text input-x-small",staticStyle:{width:"7rem !important"}},[t._v("Registra Orden:\n                          ")]),t._v(" "),e("select",{directives:[{name:"model",rawName:"v-model",value:t.orden.regOrden,expression:"orden.regOrden"}],staticClass:"form-select form-control input-x-small",staticStyle:{width:"4rem !important"},attrs:{id:"inputGroupSelectPac"},on:{change:function(e){var a=Array.prototype.filter.call(e.target.options,(function(t){return t.selected})).map((function(t){return"_value"in t?t._value:t.value}));t.$set(t.orden,"regOrden",e.target.multiple?a:a[0])}}},t._l(t.entriesRegistranOrden,(function(a,i){return e("option",{key:i,domProps:{value:a.IdEmpleado}},[t._v("\n                              "+t._s(a.ApNom)+"\n                            ")])})),0)])])],1),t._v(" "),e("v-row",[e("v-col",{staticClass:"pt-1 pb-3 pl-2 pr-2",attrs:{cols:"6"}},[e("div",{staticClass:"input-group"},[e("span",{staticClass:"input-group-text input-x-small",staticStyle:{width:"7rem !important"}},[t._v("Medico Solicita:\n                          ")]),t._v(" "),e("select",{directives:[{name:"model",rawName:"v-model",value:t.medicoSolitaSelected,expression:"medicoSolitaSelected"}],staticClass:"form-select form-control input-x-small",staticStyle:{width:"4rem !important"},attrs:{id:"inputGroupSelectPac"},on:{change:function(e){var a=Array.prototype.filter.call(e.target.options,(function(t){return t.selected})).map((function(t){return"_value"in t?t._value:t.value}));t.medicoSolitaSelected=e.target.multiple?a:a[0]}}},t._l(t.entriesMedicosSolicita,(function(a,i){return e("option",{key:i,domProps:{value:a}},[t._v("\n                              "+t._s(a.ApNom)+"\n                            ")])})),0)])]),t._v(" "),e("v-col",{staticClass:"pt-1 pb-3 pl-2 pr-2",attrs:{cols:"3"}},[e("div",{staticClass:"input-group"},[e("span",{staticClass:"input-group-text input-x-small",staticStyle:{width:"7rem !important"}},[t._v("N° Colegiatura:\n                          ")]),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.medicoSolitaSelected.Colegiatura,expression:"medicoSolitaSelected.Colegiatura"}],staticClass:"form-control input-x-small",attrs:{type:"text",disabled:""},domProps:{value:t.medicoSolitaSelected.Colegiatura},on:{input:function(e){e.target.composing||t.$set(t.medicoSolitaSelected,"Colegiatura",e.target.value)}}})])])],1)],1)])],1)],1)]),t._v(" "),e("v-col",{staticClass:"pt-0 pb-1 px-1",attrs:{cols:"3"}},[e("fieldset",[e("legend",{staticClass:"pb-0 mb-0"},[t._v("Datos del paciente")]),t._v(" "),e("div",{staticClass:"input-group"},[e("span",{staticClass:"input-group-text input-x-small"},[t._v("N° H.C: ")]),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.datosPaciente.NroHistoriaClinica,expression:"datosPaciente.NroHistoriaClinica"}],staticClass:"form-control input-x-small",attrs:{type:"number",disabled:""},domProps:{value:t.datosPaciente.NroHistoriaClinica},on:{input:function(e){e.target.composing||t.$set(t.datosPaciente,"NroHistoriaClinica",e.target.value)}}}),t._v(" "),e("select",{directives:[{name:"model",rawName:"v-model",value:t.datosPaciente.IdTipoNumeracion,expression:"datosPaciente.IdTipoNumeracion"}],staticClass:"form-select form-control input-x-small",staticStyle:{width:"4rem !important"},attrs:{id:"inputGroupSelectPac"},on:{change:function(e){var a=Array.prototype.filter.call(e.target.options,(function(t){return t.selected})).map((function(t){return"_value"in t?t._value:t.value}));t.$set(t.datosPaciente,"IdTipoNumeracion",e.target.multiple?a:a[0])}}},t._l(t.entriesTiposNumeracionHistoria,(function(a,i){return e("option",{key:i,attrs:{disabled:""},domProps:{value:a.IdTipoNumeracion}},[t._v("\n                    "+t._s(a.DescripcionLarga)+"\n                  ")])})),0)]),t._v(" "),e("div",{staticClass:"input-group mt-1"},[e("span",{staticClass:"input-group-text input-x-small",staticStyle:{width:"8rem !important"}},[t._v("Apellido Paterno:\n                ")]),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.datosPaciente.ApellidoPaterno,expression:"datosPaciente.ApellidoPaterno"}],staticClass:"form-control input-x-small",staticStyle:{width:"8rem !important"},attrs:{type:"text"},domProps:{value:t.datosPaciente.ApellidoPaterno},on:{input:function(e){e.target.composing||t.$set(t.datosPaciente,"ApellidoPaterno",e.target.value)}}})]),t._v(" "),e("div",{staticClass:"input-group mt-1"},[e("span",{staticClass:"input-group-text input-x-small",staticStyle:{width:"8rem !important"}},[t._v("Apellido Materno:\n                ")]),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.datosPaciente.ApellidoMaterno,expression:"datosPaciente.ApellidoMaterno"}],staticClass:"form-control input-x-small",staticStyle:{width:"8rem !important"},attrs:{type:"text"},domProps:{value:t.datosPaciente.ApellidoMaterno},on:{input:function(e){e.target.composing||t.$set(t.datosPaciente,"ApellidoMaterno",e.target.value)}}})]),t._v(" "),e("div",{staticClass:"input-group mt-1"},[e("span",{staticClass:"input-group-text input-x-small",staticStyle:{width:"8rem !important"}},[t._v("Primer Nombre:\n                ")]),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.datosPaciente.PrimerNombre,expression:"datosPaciente.PrimerNombre"}],staticClass:"form-control input-x-small",staticStyle:{width:"8rem !important"},attrs:{type:"text"},domProps:{value:t.datosPaciente.PrimerNombre},on:{input:function(e){e.target.composing||t.$set(t.datosPaciente,"PrimerNombre",e.target.value)}}})]),t._v(" "),e("div",{staticClass:"input-group mt-1"},[e("span",{staticClass:"input-group-text input-x-small",staticStyle:{width:"8rem !important"}},[t._v("Segundo Nombre:\n                ")]),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.datosPaciente.SegundoNombre,expression:"datosPaciente.SegundoNombre"}],staticClass:"form-control input-x-small",staticStyle:{width:"8rem !important"},attrs:{type:"text"},domProps:{value:t.datosPaciente.SegundoNombre},on:{input:function(e){e.target.composing||t.$set(t.datosPaciente,"SegundoNombre",e.target.value)}}})]),t._v(" "),e("div",{staticClass:"input-group mt-1"},[e("span",{staticClass:"input-group-text input-x-small",staticStyle:{width:"8rem !important"}},[t._v("Sexo:")]),t._v(" "),e("select",{directives:[{name:"model",rawName:"v-model",value:t.datosPaciente.IdTipoSexo,expression:"datosPaciente.IdTipoSexo"}],staticClass:"form-select form-control input-x-small",attrs:{id:"inputGroupSelectPac"},on:{change:function(e){var a=Array.prototype.filter.call(e.target.options,(function(t){return t.selected})).map((function(t){return"_value"in t?t._value:t.value}));t.$set(t.datosPaciente,"IdTipoSexo",e.target.multiple?a:a[0])}}},[e("option",{attrs:{disabled:"",selected:""}},[t._v("Seleccione sexo...")]),t._v(" "),e("option",{attrs:{disabled:"",value:"1"}},[t._v("Masculino")]),t._v(" "),e("option",{attrs:{disabled:"",value:"2"}},[t._v("Femenino")])])]),t._v(" "),e("div",{staticClass:"input-group mt-1"},[e("span",{staticClass:"input-group-text input-x-small",staticStyle:{width:"7rem !important"}},[t._v("F.Nacimiento:\n                ")]),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.datosPaciente.FechaNacimiento,expression:"datosPaciente.FechaNacimiento"}],staticClass:"form-control input-x-small",attrs:{type:"date",id:"dateOfPadding"},domProps:{value:t.datosPaciente.FechaNacimiento},on:{input:function(e){e.target.composing||t.$set(t.datosPaciente,"FechaNacimiento",e.target.value)}}}),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.datosPaciente.HoraNac,expression:"datosPaciente.HoraNac"}],staticClass:"form-control input-x-small",attrs:{type:"time",id:"timeOfPadding"},domProps:{value:t.datosPaciente.HoraNac},on:{input:function(e){e.target.composing||t.$set(t.datosPaciente,"HoraNac",e.target.value)}}})]),t._v(" "),e("div",{staticClass:"input-group mt-1",staticStyle:{width:"8rem !important"}},[e("span",{staticClass:"input-group-text input-x-small",staticStyle:{width:"5rem !important"}},[t._v("Edad:\n                ")]),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.datosPaciente.Edad,expression:"datosPaciente.Edad"}],staticClass:"form-control input-x-small",attrs:{type:"text",disabled:""},domProps:{value:t.datosPaciente.Edad},on:{input:function(e){e.target.composing||t.$set(t.datosPaciente,"Edad",e.target.value)}}})])])])],1),t._v(" "),e("v-row",[e("v-col",{staticClass:"pt-0 pb-1 px-1",attrs:{cols:"2"}},[e("div",{staticClass:"input-group"},[e("span",{staticClass:"input-group-text input-x-small",staticStyle:{width:"5rem !important"}},[t._v("FUM:\n              ")]),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.cabecera.fech_reg,expression:"cabecera.fech_reg"}],staticClass:"form-control input-x-small",attrs:{type:"date",id:"dateOfPadding",disabled:""},domProps:{value:t.cabecera.fech_reg},on:{input:function(e){e.target.composing||t.$set(t.cabecera,"fech_reg",e.target.value)}}})])]),t._v(" "),e("v-col",{staticClass:"pt-0 pb-1 px-1",attrs:{cols:"2"}},[e("div",{staticClass:"input-group"},[e("span",{staticClass:"input-group-text input-x-small",staticStyle:{width:"7rem !important"}},[t._v("EG:\n              ")]),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.cabecera.estado,expression:"cabecera.estado"}],staticClass:"form-control input-x-small",attrs:{type:"text"},domProps:{value:t.cabecera.estado},on:{input:function(e){e.target.composing||t.$set(t.cabecera,"estado",e.target.value)}}})])])],1),t._v(" "),e("v-row",[e("v-col",{staticClass:"pt-0 px-1"},[e("fieldset",[e("legend",[t._v("Registro de Pruebas")]),t._v(" "),e("v-row",[e("v-col",{staticClass:"pt-0 px-1",attrs:{cols:"3"}},[e("div",{staticClass:"input-group"},[e("v-autocomplete",{attrs:{dense:"",solo:"","hide-details":"","single-line":"",label:"Seleccione prueba",id:"autocomplete",items:t.pruebasItems,"item-value":"IdProducto","item-text":"Nombre","return-object":"",clearable:""},model:{value:t.pruebaSelected,callback:function(e){t.pruebaSelected=e},expression:"pruebaSelected"}})],1)]),t._v(" "),e("v-col",{staticClass:"pt-0 px-1",attrs:{cols:"2"}},[e("div",{staticClass:"input-group"},[e("span",{staticClass:"input-group-text",staticStyle:{width:"7rem !important"}},[t._v("Cantidad:\n                    ")]),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.pruebaSelected.Cantidad,expression:"pruebaSelected.Cantidad"}],staticClass:"form-control",attrs:{type:"number",min:"1"},domProps:{value:t.pruebaSelected.Cantidad},on:{input:function(e){e.target.composing||t.$set(t.pruebaSelected,"Cantidad",e.target.value)}}})])]),t._v(" "),e("v-col",{staticClass:"pt-0 px-1",attrs:{cols:"2"}},[e("div",{staticClass:"input-group"},[e("span",{staticClass:"input-group-text",staticStyle:{width:"7rem !important"}},[t._v("Precio UNI.:\n                    ")]),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.pruebaSelected.PrecioUnitario,expression:"pruebaSelected.PrecioUnitario"}],staticClass:"form-control",attrs:{type:"number",disabled:""},domProps:{value:t.pruebaSelected.PrecioUnitario},on:{input:function(e){e.target.composing||t.$set(t.pruebaSelected,"PrecioUnitario",e.target.value)}}})])]),t._v(" "),e("v-col",{staticClass:"pt-0 px-1",attrs:{cols:"2"}},[e("div",{staticClass:"input-group"},[e("span",{staticClass:"input-group-text",staticStyle:{width:"7rem !important"}},[t._v("Sub-Total:\n                    ")]),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.subTotalPrueba,expression:"subTotalPrueba"}],staticClass:"form-control",attrs:{type:"number",disabled:""},domProps:{value:t.subTotalPrueba},on:{input:function(e){e.target.composing||(t.subTotalPrueba=e.target.value)}}})])]),t._v(" "),e("v-col",{staticClass:"pt-0 px-1",attrs:{cols:"3"}},[e("div",{staticClass:"input-group"},[e("span",{staticClass:"input-group-text",staticStyle:{width:"7rem !important"}},[t._v("Observación:\n                    ")]),t._v(" "),e("textarea",{directives:[{name:"model",rawName:"v-model",value:t.pruebaSelected.Observacion,expression:"pruebaSelected.Observacion"}],staticClass:"form-control",attrs:{rows:"1"},domProps:{value:t.pruebaSelected.Observacion},on:{input:function(e){e.target.composing||t.$set(t.pruebaSelected,"Observacion",e.target.value)}}}),t._v(" "),e("v-btn",{staticClass:"ml-2",attrs:{"x-small":"",fab:"",color:"primary",disabled:!t.pruebaSelected.IdProducto},on:{click:t.addDetalleFacOrden}},[e("v-icon",[t._v("mdi-plus")])],1)],1)])],1)],1)])],1),t._v(" "),e("v-row",[e("v-col",{staticClass:"pt-0 mt-0"},[e("div",{staticClass:"scroll"},[e("table",{staticClass:"table"},[e("thead",[e("tr",[e("th",{attrs:{width:"5%"}},[t._v("Código")]),t._v(" "),e("th",[t._v("Descripción")]),t._v(" "),e("th",{attrs:{width:"5%"}},[t._v("Cantidad")]),t._v(" "),e("th",{attrs:{width:"5%"}},[t._v("P.U.(S/.)")]),t._v(" "),e("th",{attrs:{width:"5%"}},[t._v("Sub Total")]),t._v(" "),e("th",{attrs:{width:"10%"}},[t._v("Resultado Automático")]),t._v(" "),e("th",{attrs:{width:"25%"}},[t._v("Obs. Receta")]),t._v(" "),e("th",{attrs:{width:"3%"}})])]),t._v(" "),e("tbody",t._l(t.detalleFacOrden,(function(a,i){return e("tr",{key:i},[e("td",[t._v(t._s(a.Codigo))]),t._v(" "),e("td",[t._v(t._s(a.Nombre))]),t._v(" "),e("td",[t._v(t._s(a.Cantidad))]),t._v(" "),e("td",[t._v("S/."+t._s(parseFloat(a.PrecioUnitario)))]),t._v(" "),e("td",[t._v("S/."+t._s(a.SubTotal))]),t._v(" "),e("td",[e("input",{staticClass:"blue--color",attrs:{type:"checkbox",disabled:""},domProps:{checked:0!=a.ResultadoAutomatico}})]),t._v(" "),e("td",[t._v(t._s(a.Observacion))]),t._v(" "),e("td",[e("v-btn",{staticClass:"error",attrs:{"x-small":"",fab:"",id:"btn-x-small"},on:{click:function(e){return t.removeDetalleFacOrden(a)}}},[e("v-icon",[t._v("mdi-minus")])],1)],1)])})),0)])])])],1)],1),t._v(" "),e("v-card-actions",{staticClass:"justify-center"},[e("v-btn",{attrs:{color:"primary"},on:{click:function(e){return t.saveOrden()}}},[t._v(" ACEPTAR ")]),t._v(" "),e("v-btn",{attrs:{color:"error"},on:{click:function(e){return t.close()}}},[t._v(" CANCELAR ")])],1)],1)],1)],1)}),[],!1,null,"48072335",null);e.default=n.exports}}]);
>>>>>>> 01f964586b1edb7c5bf6cd9579d066715c4ee347
