(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[6],{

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