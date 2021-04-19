(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[1],{

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=script&lang=js&":
/*!************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=script&lang=js& ***!
  \************************************************************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _babel_runtime_regenerator__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! @babel/runtime/regenerator */ "./node_modules/@babel/runtime/regenerator/index.js");
/* harmony import */ var _babel_runtime_regenerator__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_babel_runtime_regenerator__WEBPACK_IMPORTED_MODULE_0__);


function asyncGeneratorStep(gen, resolve, reject, _next, _throw, key, arg) { try { var info = gen[key](arg); var value = info.value; } catch (error) { reject(error); return; } if (info.done) { resolve(value); } else { Promise.resolve(value).then(_next, _throw); } }

function _asyncToGenerator(fn) { return function () { var self = this, args = arguments; return new Promise(function (resolve, reject) { var gen = fn.apply(self, args); function _next(value) { asyncGeneratorStep(gen, resolve, reject, _next, _throw, "next", value); } function _throw(err) { asyncGeneratorStep(gen, resolve, reject, _next, _throw, "throw", err); } _next(undefined); }); }; }

//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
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
    saveExamen: function saveExamen(examen) {
      var _this = this;

      this.loadingGuardar = true; //Empleado

      var id = this.$store.getters.GET_USER_ID;
      this.$store.dispatch("STORE_LOG", {
        accion: "click-guardar-resultados-examen",
        tabla: "Examenes",
        id_referencia: examen.IdExamen,
        detalle: {
          FechaHoraEvento: Moment().format("Y-M-D HH:mm:ss"),
          detalles: examen
        },
        id_empleado: id
      });
      axios.post("/api/laboratorio/examen/completar", {
        examen: examen,
        IdEmpleado: id
      }).then(function (_ref) {
        var data = _ref.data;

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
          _this.swalMessage(data.message);
        }
      })["catch"](function (error) {
        if (error.response) {
          Toast.fire({
            icon: "error",
            title: error.response.data.message
          });

          if (error.response.status == 422) {
            //console.log(errors);
            _this.errors = error.response.data.errors;
          } else {
            _this.close();
          }
        } else {
          _this.verificarConexion(error);
        } // console.log(error.config);

      })["finally"](function () {
        _this.loadingGuardar = false;
      });
    },
    validar: function validar(examen) {
      var _this2 = this;

      //Empleado
      var id = this.$store.getters.GET_USER_ID;
      this.$store.dispatch("STORE_LOG", {
        accion: "click-validar-resultados-examen",
        tabla: "Examenes",
        id_referencia: examen.IdExamen,
        detalle: {
          FechaHoraEvento: Moment().format("Y-M-D HH:mm:ss"),
          detalles: examen
        },
        id_empleado: id
      });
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
          _this2.loadingValidar = true;
          _this2.loadingGuardar = true;
          axios.post("/api/laboratorio/examen/completar", {
            examen: examen,
            IdEmpleado: id
          }).then(function (_ref2) {
            var data = _ref2.data;

            if (data.status == "200") {
              axios.post("/api/laboratorio/orden/examen/validar/".concat(examen.IdExamen), {
                IdEmpleado: id
              }).then(function (_ref3) {
                var data = _ref3.data;

                if (data.status == "200") {
                  Toast.fire({
                    icon: "success",
                    title: data.message
                  });

                  _this2.$emit("update:action", "valido");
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
                } // console.log(error.config);

              })["finally"](function () {
                _this2.loadingValidar = false;
              });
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
            } // console.log(error.config);

          })["finally"](function () {
            _this2.loadingGuardar = false;
          });
        }
      });
    },
    saveExamenAsync: function saveExamenAsync(examen) {
      var _this3 = this;

      return _asyncToGenerator( /*#__PURE__*/_babel_runtime_regenerator__WEBPACK_IMPORTED_MODULE_0___default.a.mark(function _callee() {
        var _state, id;

        return _babel_runtime_regenerator__WEBPACK_IMPORTED_MODULE_0___default.a.wrap(function _callee$(_context) {
          while (1) {
            switch (_context.prev = _context.next) {
              case 0:
                _state = false;
                _this3.loadingGuardar = true; //Empleado

                id = _this3.$store.getters.GET_USER_ID;
                axios.post("/api/laboratorio/examen/completar", {
                  examen: examen,
                  IdEmpleado: id,
                  IdOrdenLaboratorio: _this3.IdOrdenLaboratorio
                }).then(function (_ref4) {
                  var data = _ref4.data;

                  if (data.status == "200") {
                    _state = true;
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
                  } // console.log(error.config);

                })["finally"](function () {
                  _this3.loadingGuardar = false;
                  return _state;
                });

              case 4:
              case "end":
                return _context.stop();
            }
          }
        }, _callee);
      }))();
    },
    verificar: function verificar(examen) {
      var _this4 = this;

      return _asyncToGenerator( /*#__PURE__*/_babel_runtime_regenerator__WEBPACK_IMPORTED_MODULE_0___default.a.mark(function _callee2() {
        var id;
        return _babel_runtime_regenerator__WEBPACK_IMPORTED_MODULE_0___default.a.wrap(function _callee2$(_context2) {
          while (1) {
            switch (_context2.prev = _context2.next) {
              case 0:
                //Empleado
                id = _this4.$store.getters.GET_USER_ID;
                _context2.next = 3;
                return _this4.saveExamenAsync(examen);

              case 3:
                _this4.loadingGuardar = true;
                axios.post("/api/laboratorio/orden/examen/verificar/".concat(examen.IdExamen), {
                  IdEmpleado: id
                }).then(function (_ref5) {
                  var data = _ref5.data;

                  if (data.status == "200") {
                    Toast.fire({
                      icon: "success",
                      title: data.message
                    });

                    _this4.$emit("update:action", "valido");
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
                  } // console.log(error.config);

                })["finally"](function () {
                  _this4.loadingValidar = false;
                });

              case 5:
              case "end":
                return _context2.stop();
            }
          }
        }, _callee2);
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
      var _this5 = this;

      var color = "black--text";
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
                  if (element.id === _this5.Paciente.categoria) {
                    color = _this5.switchInput(element.tipo, result, element.min, element.max);
                    return false;
                  }

                  if (element.id === _this5.Paciente.sexo) {
                    color = _this5.switchInput(element.tipo, result, element.min, element.max);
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
      var _cls = "black--text";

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
    formatearFechaHora: function formatearFechaHora(_ref6) {
      var FechaValidacion = _ref6.FechaValidacion,
          HoraValidacion = _ref6.HoraValidacion;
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

/***/ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=style&index=0&id=18c96816&scoped=true&lang=css&":
/*!*******************************************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/css-loader??ref--7-1!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src??ref--7-2!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=style&index=0&id=18c96816&scoped=true&lang=css& ***!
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
  !*** ./node_modules/style-loader!./node_modules/css-loader??ref--7-1!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src??ref--7-2!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=style&index=0&id=18c96816&scoped=true&lang=css& ***!
  \***********************************************************************************************************************************************************************************************************************************************************************************************************************************************************************/
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {


var content = __webpack_require__(/*! !../../../../../../node_modules/css-loader??ref--7-1!../../../../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../../../../node_modules/postcss-loader/src??ref--7-2!../../../../../../node_modules/vue-loader/lib??vue-loader-options!./componente-examenes.vue?vue&type=style&index=0&id=18c96816&scoped=true&lang=css& */ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=style&index=0&id=18c96816&scoped=true&lang=css&");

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

/***/ "./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=template&id=18c96816&scoped=true&":
/*!****************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/vue-loader/lib/loaders/templateLoader.js??vue-loader-options!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=template&id=18c96816&scoped=true& ***!
  \****************************************************************************************************************************************************************************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "render", function() { return render; });
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return staticRenderFns; });
var render = function() {
  var _vm = this
  var _h = _vm.$createElement
  var _c = _vm._self._c || _h
  return _c(
    "v-card",
    { staticClass: "d-flex flex-wrap mt-3", attrs: { flat: "", tile: "" } },
    [
      _c(
        "v-row",
        { attrs: { justify: "center" } },
        _vm._l(_vm.examenes, function(subexamen, index_s) {
          return _c(
            "div",
            { key: index_s },
            [
              _c(
                "v-card",
                {
                  key: index_s,
                  staticClass: "mb-4 ml-2",
                  attrs: {
                    elevation: "0",
                    outlined: "",
                    width:
                      subexamen.pruebas.divide().length > 1 ? "95vw" : "47vw"
                  }
                },
                [
                  _c("v-card-title", [
                    _vm._v(_vm._s(subexamen.Descripcion) + " ")
                  ]),
                  _vm._v(" "),
                  _c(
                    "v-card-title",
                    [
                      _c(
                        "v-row",
                        [
                          _c("v-col", { attrs: { cols: "12" } }, [
                            _c("div", { staticClass: "input-group" }, [
                              _c(
                                "span",
                                {
                                  staticClass: "input-group-text",
                                  staticStyle: { width: "250px !important" },
                                  attrs: { id: "input-date" }
                                },
                                [
                                  _vm._v(
                                    "Fecha de toma de muestra:\n                "
                                  )
                                ]
                              ),
                              _vm._v(" "),
                              _c(
                                "div",
                                { staticStyle: { width: "250px !important" } },
                                [
                                  _c("v-text-field", {
                                    staticClass: "form-control my-0 py-0",
                                    attrs: {
                                      disabled: _vm.deshabilitarInput(
                                        subexamen.HoraTomaPrueba,
                                        subexamen
                                      ),
                                      name: "txtFecha",
                                      type: "date"
                                    },
                                    model: {
                                      value: subexamen.FechaTomaPrueba,
                                      callback: function($$v) {
                                        _vm.$set(
                                          subexamen,
                                          "FechaTomaPrueba",
                                          $$v
                                        )
                                      },
                                      expression: "subexamen.FechaTomaPrueba"
                                    }
                                  })
                                ],
                                1
                              )
                            ])
                          ]),
                          _vm._v(" "),
                          _c("v-col", { attrs: { cols: "12" } }, [
                            _c("div", { staticClass: "form-group" }, [
                              _c("div", { staticClass: "input-group" }, [
                                _c(
                                  "span",
                                  {
                                    staticClass: "input-group-text",
                                    staticStyle: { width: "250px !important" },
                                    attrs: { id: "input-edad" }
                                  },
                                  [
                                    _vm._v(
                                      "Hora de toma de muestra:\n                  "
                                    )
                                  ]
                                ),
                                _vm._v(" "),
                                _c(
                                  "div",
                                  {
                                    staticStyle: { width: "250px !important" }
                                  },
                                  [
                                    _c("v-text-field", {
                                      staticClass: "form-control my-0 py-0",
                                      attrs: {
                                        type: "time",
                                        disabled: _vm.deshabilitarInput(
                                          subexamen.HoraTomaPrueba,
                                          subexamen
                                        )
                                      },
                                      model: {
                                        value: subexamen.HoraTomaPrueba,
                                        callback: function($$v) {
                                          _vm.$set(
                                            subexamen,
                                            "HoraTomaPrueba",
                                            $$v
                                          )
                                        },
                                        expression: "subexamen.HoraTomaPrueba"
                                      }
                                    })
                                  ],
                                  1
                                )
                              ])
                            ])
                          ])
                        ],
                        1
                      ),
                      _vm._v(" "),
                      _c(
                        "v-row",
                        [
                          _c(
                            "v-col",
                            { staticClass: "pt-0", attrs: { cols: "12" } },
                            [
                              _c("div", { staticClass: "input-group" }, [
                                _c(
                                  "span",
                                  {
                                    staticClass: "input-group-text",
                                    staticStyle: { width: "250px !important" },
                                    attrs: { id: "inputGroup-sizing-default" }
                                  },
                                  [_vm._v("Tipo de muestra:")]
                                ),
                                _vm._v(" "),
                                _c(
                                  "div",
                                  [
                                    _c("v-autocomplete", {
                                      staticClass: "form-control",
                                      attrs: {
                                        dense: "",
                                        solo: "",
                                        "hide-details": "",
                                        "single-line": "",
                                        disabled: _vm.deshabilitarInput(
                                          subexamen.TipoMuestra,
                                          subexamen
                                        ),
                                        label: "Seleccione el tipo de muestra",
                                        items: _vm.tiposMuestras,
                                        "auto-select-first": ""
                                      },
                                      model: {
                                        value: subexamen.TipoMuestra,
                                        callback: function($$v) {
                                          _vm.$set(
                                            subexamen,
                                            "TipoMuestra",
                                            $$v
                                          )
                                        },
                                        expression: "subexamen.TipoMuestra"
                                      }
                                    })
                                  ],
                                  1
                                )
                              ])
                            ]
                          )
                        ],
                        1
                      )
                    ],
                    1
                  ),
                  _vm._v(" "),
                  _c("v-card-text", [
                    _c("table", { attrs: { width: "98%" } }, [
                      _c(
                        "tr",
                        _vm._l(subexamen.pruebas.divide(), function(
                          col,
                          index_col
                        ) {
                          return _c(
                            "td",
                            { key: index_col },
                            [
                              _c("v-simple-table", {
                                scopedSlots: _vm._u(
                                  [
                                    {
                                      key: "default",
                                      fn: function() {
                                        return [
                                          _c("thead", [
                                            _c("tr", [
                                              _c(
                                                "th",
                                                { staticClass: "text-left" },
                                                [_vm._v("Descripción")]
                                              ),
                                              _vm._v(" "),
                                              _c(
                                                "th",
                                                { staticClass: "text-left" },
                                                [_vm._v("Medida")]
                                              ),
                                              _vm._v(" "),
                                              _c(
                                                "th",
                                                { staticClass: "text-left" },
                                                [_vm._v("Valor Referencial")]
                                              ),
                                              _vm._v(" "),
                                              _c(
                                                "th",
                                                { staticClass: "text-left" },
                                                [_vm._v("Resultado")]
                                              )
                                            ])
                                          ]),
                                          _vm._v(" "),
                                          _c(
                                            "tbody",
                                            _vm._l(col, function(
                                              input,
                                              index_in
                                            ) {
                                              return _c(
                                                "tr",
                                                {
                                                  key: index_in,
                                                  class: _vm.checkInput(input)
                                                },
                                                [
                                                  _c("td", [
                                                    _c(
                                                      "div",
                                                      {
                                                        staticClass:
                                                          "text-wrap",
                                                        staticStyle: {
                                                          width: "6rem",
                                                          "font-size": "0.7rem"
                                                        }
                                                      },
                                                      [
                                                        _vm._v(
                                                          "\n                            " +
                                                            _vm._s(
                                                              input.Descripcion
                                                            ) +
                                                            "\n                          "
                                                        )
                                                      ]
                                                    )
                                                  ]),
                                                  _vm._v(" "),
                                                  _c("td", [
                                                    _c(
                                                      "div",
                                                      {
                                                        staticStyle: {
                                                          "font-size": "0.7rem"
                                                        }
                                                      },
                                                      [
                                                        _vm._v(
                                                          "\n                            " +
                                                            _vm._s(
                                                              input.Medida
                                                            ) +
                                                            "\n                          "
                                                        )
                                                      ]
                                                    )
                                                  ]),
                                                  _vm._v(" "),
                                                  _c("td", [
                                                    _c(
                                                      "div",
                                                      {
                                                        staticStyle: {
                                                          "font-size": "0.7rem"
                                                        }
                                                      },
                                                      [
                                                        input.TieneValorReferencial
                                                          ? _c("div", [
                                                              _vm._v(
                                                                "\n                              " +
                                                                  _vm._s(
                                                                    _vm.getValorReferencial(
                                                                      input
                                                                    )
                                                                  ) +
                                                                  "\n                            "
                                                              )
                                                            ])
                                                          : _vm._e(),
                                                        _vm._v(" "),
                                                        _vm.checkParentRef(
                                                          input
                                                        )
                                                          ? _c(
                                                              "ul",
                                                              {
                                                                attrs: {
                                                                  type: "”A”"
                                                                }
                                                              },
                                                              _vm._l(
                                                                input
                                                                  .parentvalrefdet
                                                                  .val_ref_det,
                                                                function(
                                                                  vrd,
                                                                  ivr
                                                                ) {
                                                                  return _c(
                                                                    "li",
                                                                    {
                                                                      key: ivr,
                                                                      domProps: {
                                                                        textContent: _vm._s(
                                                                          _vm.formatRefDet(
                                                                            vrd
                                                                          )
                                                                        )
                                                                      }
                                                                    }
                                                                  )
                                                                }
                                                              ),
                                                              0
                                                            )
                                                          : _vm._e()
                                                      ]
                                                    )
                                                  ]),
                                                  _vm._v(" "),
                                                  _c(
                                                    "td",
                                                    [
                                                      input.TipoCampo ==
                                                      "number"
                                                        ? _c("v-text-field", {
                                                            attrs: {
                                                              type: "number",
                                                              disabled: _vm.deshabilitarInput(
                                                                input.Resultado,
                                                                subexamen
                                                              ),
                                                              rules: [
                                                                function(
                                                                  value
                                                                ) {
                                                                  return (
                                                                    !!value ||
                                                                    "requerido."
                                                                  )
                                                                }
                                                              ]
                                                            },
                                                            model: {
                                                              value:
                                                                input.Resultado,
                                                              callback: function(
                                                                $$v
                                                              ) {
                                                                _vm.$set(
                                                                  input,
                                                                  "Resultado",
                                                                  $$v
                                                                )
                                                              },
                                                              expression:
                                                                "input.Resultado"
                                                            }
                                                          })
                                                        : _vm._e(),
                                                      _vm._v(" "),
                                                      input.TipoCampo ==
                                                      "string"
                                                        ? _c("v-text-field", {
                                                            attrs: {
                                                              type: "text",
                                                              disabled: _vm.deshabilitarInput(
                                                                input.Resultado,
                                                                subexamen
                                                              ),
                                                              rules: [
                                                                function(
                                                                  value
                                                                ) {
                                                                  return (
                                                                    !!value ||
                                                                    "requerido."
                                                                  )
                                                                }
                                                              ]
                                                            },
                                                            model: {
                                                              value:
                                                                input.Resultado,
                                                              callback: function(
                                                                $$v
                                                              ) {
                                                                _vm.$set(
                                                                  input,
                                                                  "Resultado",
                                                                  $$v
                                                                )
                                                              },
                                                              expression:
                                                                "input.Resultado"
                                                            }
                                                          })
                                                        : _vm._e(),
                                                      _vm._v(" "),
                                                      input.TipoCampo == "combo"
                                                        ? _c(
                                                            "select",
                                                            {
                                                              directives: [
                                                                {
                                                                  name: "model",
                                                                  rawName:
                                                                    "v-model",
                                                                  value:
                                                                    input.Resultado,
                                                                  expression:
                                                                    "input.Resultado"
                                                                }
                                                              ],
                                                              staticClass:
                                                                "custom-select",
                                                              attrs: {
                                                                disabled: _vm.deshabilitarInput(
                                                                  input.Resultado,
                                                                  subexamen
                                                                )
                                                              },
                                                              on: {
                                                                change: function(
                                                                  $event
                                                                ) {
                                                                  var $$selectedVal = Array.prototype.filter
                                                                    .call(
                                                                      $event
                                                                        .target
                                                                        .options,
                                                                      function(
                                                                        o
                                                                      ) {
                                                                        return o.selected
                                                                      }
                                                                    )
                                                                    .map(
                                                                      function(
                                                                        o
                                                                      ) {
                                                                        var val =
                                                                          "_value" in
                                                                          o
                                                                            ? o._value
                                                                            : o.value
                                                                        return val
                                                                      }
                                                                    )
                                                                  _vm.$set(
                                                                    input,
                                                                    "Resultado",
                                                                    $event
                                                                      .target
                                                                      .multiple
                                                                      ? $$selectedVal
                                                                      : $$selectedVal[0]
                                                                  )
                                                                }
                                                              }
                                                            },
                                                            [
                                                              _c(
                                                                "option",
                                                                {
                                                                  attrs: {
                                                                    selected:
                                                                      "",
                                                                    value: ""
                                                                  }
                                                                },
                                                                [
                                                                  _vm._v(
                                                                    "\n                              Seleccione resultado...\n                            "
                                                                  )
                                                                ]
                                                              ),
                                                              _vm._v(" "),
                                                              _vm._l(
                                                                input.DatosCombo,
                                                                function(
                                                                  value,
                                                                  index_val
                                                                ) {
                                                                  return _c(
                                                                    "option",
                                                                    {
                                                                      key: index_val
                                                                    },
                                                                    [
                                                                      _vm._v(
                                                                        "\n                              " +
                                                                          _vm._s(
                                                                            value
                                                                          ) +
                                                                          "\n                            "
                                                                      )
                                                                    ]
                                                                  )
                                                                }
                                                              )
                                                            ],
                                                            2
                                                          )
                                                        : _vm._e(),
                                                      _vm._v(" "),
                                                      input.TipoCampo == "text"
                                                        ? _c("textarea", {
                                                            directives: [
                                                              {
                                                                name: "model",
                                                                rawName:
                                                                  "v-model",
                                                                value:
                                                                  input.Resultado,
                                                                expression:
                                                                  "input.Resultado"
                                                              }
                                                            ],
                                                            staticClass:
                                                              "form-control",
                                                            attrs: {
                                                              rows: "6",
                                                              disabled: _vm.deshabilitarInput(
                                                                input.Resultado,
                                                                subexamen
                                                              ),
                                                              placeholder:
                                                                "Ingrese resultado",
                                                              required: ""
                                                            },
                                                            domProps: {
                                                              value:
                                                                input.Resultado
                                                            },
                                                            on: {
                                                              input: function(
                                                                $event
                                                              ) {
                                                                if (
                                                                  $event.target
                                                                    .composing
                                                                ) {
                                                                  return
                                                                }
                                                                _vm.$set(
                                                                  input,
                                                                  "Resultado",
                                                                  $event.target
                                                                    .value
                                                                )
                                                              }
                                                            }
                                                          })
                                                        : _vm._e()
                                                    ],
                                                    1
                                                  )
                                                ]
                                              )
                                            }),
                                            0
                                          )
                                        ]
                                      },
                                      proxy: true
                                    }
                                  ],
                                  null,
                                  true
                                )
                              })
                            ],
                            1
                          )
                        }),
                        0
                      )
                    ])
                  ]),
                  _vm._v(" "),
                  _c("v-card-actions", [
                    _c("textarea", {
                      directives: [
                        {
                          name: "model",
                          rawName: "v-model",
                          value: subexamen.Comentarios,
                          expression: "subexamen.Comentarios"
                        }
                      ],
                      staticClass: "form-control",
                      attrs: {
                        rows: "4",
                        disabled: _vm.deshabilitarInput(
                          subexamen.Comentarios,
                          subexamen
                        ),
                        placeholder: "Comentario"
                      },
                      domProps: { value: subexamen.Comentarios },
                      on: {
                        input: function($event) {
                          if ($event.target.composing) {
                            return
                          }
                          _vm.$set(
                            subexamen,
                            "Comentarios",
                            $event.target.value
                          )
                        }
                      }
                    })
                  ]),
                  _vm._v(" "),
                  _c(
                    "v-card-actions",
                    { staticClass: "my-0 py-0" },
                    [
                      _c(
                        "v-chip",
                        {
                          staticClass: "ma-2",
                          attrs: {
                            color:
                              subexamen.empleado_valido === null
                                ? "error"
                                : "green darken-3",
                            outlined: "",
                            label: ""
                          }
                        },
                        [
                          _c("v-icon", { attrs: { left: "" } }, [
                            _vm._v(
                              "\n              " +
                                _vm._s(
                                  subexamen.empleado_valido === null
                                    ? "mdi-close-octagon-outline"
                                    : "mdi-book-check-outline"
                                ) +
                                "\n            "
                            )
                          ]),
                          _vm._v(
                            "\n            " +
                              _vm._s(
                                subexamen.empleado_valido === null
                                  ? "Validacion pendiente"
                                  : "Validado por: " +
                                      subexamen.empleado_valido
                                        .ApellidoPaterno +
                                      " " +
                                      subexamen.empleado_valido
                                        .ApellidoMaterno +
                                      " " +
                                      subexamen.empleado_valido.Nombres +
                                      " "
                              ) +
                              "\n          "
                          )
                        ],
                        1
                      ),
                      _vm._v(" "),
                      _c("v-spacer"),
                      _vm._v(" "),
                      subexamen.empleado_valido === null &&
                      _vm.verificarInputsExamen(subexamen)
                        ? _c(
                            "v-btn",
                            {
                              staticClass: "mr-2",
                              attrs: {
                                color: "primary",
                                disabled: _vm.loadingGuardar,
                                loading: _vm.loadingGuardar
                              },
                              on: {
                                click: function($event) {
                                  return _vm.saveExamen(subexamen)
                                }
                              }
                            },
                            [_vm._v("\n            Guardar\n          ")]
                          )
                        : _vm._e(),
                      _vm._v(" "),
                      _vm.cargos("Validar resultados (Laboratorio)") &&
                      subexamen.empleado_valido === null &&
                      _vm.verificarInputsExamen(subexamen)
                        ? _c(
                            "v-btn",
                            {
                              staticClass: "white--text mr-2",
                              attrs: {
                                color: "success",
                                outlined: "",
                                loading: _vm.loadingValidar,
                                title: "Verifica que el resultado es correcto"
                              },
                              on: {
                                click: function($event) {
                                  return _vm.validar(subexamen)
                                }
                              }
                            },
                            [_vm._v("Validar")]
                          )
                        : _vm._e(),
                      _vm._v(" "),
                      _vm.cargos("Verificar resultados (Laboratorio)") &&
                      _vm.verificarInputsExamen(subexamen) &&
                      subexamen.empleado_verifico === null
                        ? _c(
                            "v-btn",
                            {
                              staticClass: "white--text mr-2",
                              attrs: {
                                color: "primary",
                                outlined: "",
                                loading: _vm.loadingValidar,
                                title: "Verifica que el resultado es correcto"
                              },
                              on: {
                                click: function($event) {
                                  return _vm.verificar(subexamen)
                                }
                              }
                            },
                            [_vm._v("Verificar")]
                          )
                        : _vm._e()
                    ],
                    1
                  ),
                  _vm._v(" "),
                  subexamen.FechaValidacion != null ||
                  subexamen.FechaVerificacion != null
                    ? _c(
                        "v-card-actions",
                        { staticClass: "my-0 py-0" },
                        [
                          subexamen.FechaValidacion != null
                            ? _c(
                                "v-chip",
                                {
                                  staticClass: "ma-2",
                                  attrs: {
                                    color: "green darken-3",
                                    outlined: "",
                                    label: ""
                                  }
                                },
                                [
                                  _vm._v(
                                    "\n            " +
                                      _vm._s(
                                        "Fecha y hora de validación: " +
                                          _vm.formatearFechaHora(subexamen)
                                      ) +
                                      "\n          "
                                  )
                                ]
                              )
                            : _vm._e()
                        ],
                        1
                      )
                    : _vm._e(),
                  _vm._v(" "),
                  subexamen.FechaVerificacion
                    ? _c(
                        "v-card-actions",
                        { staticClass: "my-0 py-0" },
                        [
                          _c(
                            "v-chip",
                            {
                              staticClass: "ma-2",
                              attrs: {
                                color:
                                  subexamen.empleado_verifico === null
                                    ? "error"
                                    : "indigo darken-3",
                                outlined: "",
                                label: ""
                              }
                            },
                            [
                              _c("v-icon", { attrs: { left: "" } }, [
                                _vm._v(
                                  "\n              " +
                                    _vm._s(
                                      subexamen.empleado_verifico === null
                                        ? "mdi-close-octagon-outline"
                                        : "mdi-book-check-outline"
                                    ) +
                                    "\n            "
                                )
                              ]),
                              _vm._v(
                                "\n            " +
                                  _vm._s(
                                    subexamen.empleado_verifico === null
                                      ? "Verificacion pendiente"
                                      : "Verificado por: " +
                                          subexamen.empleado_verifico
                                            .ApellidoPaterno +
                                          " " +
                                          subexamen.empleado_verifico
                                            .ApellidoMaterno +
                                          " " +
                                          subexamen.empleado_verifico.Nombres +
                                          " "
                                  ) +
                                  "\n          "
                              )
                            ],
                            1
                          )
                        ],
                        1
                      )
                    : _vm._e(),
                  _vm._v(" "),
                  subexamen.FechaVerificacion
                    ? _c(
                        "v-card-actions",
                        { staticClass: "my-0 py-0" },
                        [
                          subexamen.FechaVerificacion
                            ? _c(
                                "v-chip",
                                {
                                  staticClass: "ma-2",
                                  attrs: {
                                    color: "indigo darken-3",
                                    outlined: "",
                                    label: ""
                                  }
                                },
                                [
                                  _vm._v(
                                    "\n            " +
                                      _vm._s(
                                        "Fecha y hora de verificacion: " +
                                          subexamen.FechaVerificacion
                                      ) +
                                      "\n          "
                                  )
                                ]
                              )
                            : _vm._e()
                        ],
                        1
                      )
                    : _vm._e()
                ],
                1
              )
            ],
            1
          )
        }),
        0
      )
    ],
    1
  )
}
var staticRenderFns = []
render._withStripped = true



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
/* harmony import */ var _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_7_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_7_2_node_modules_vue_loader_lib_index_js_vue_loader_options_componente_examenes_vue_vue_type_style_index_0_id_18c96816_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../../node_modules/style-loader!../../../../../../node_modules/css-loader??ref--7-1!../../../../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../../../../node_modules/postcss-loader/src??ref--7-2!../../../../../../node_modules/vue-loader/lib??vue-loader-options!./componente-examenes.vue?vue&type=style&index=0&id=18c96816&scoped=true&lang=css& */ "./node_modules/style-loader/index.js!./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=style&index=0&id=18c96816&scoped=true&lang=css&");
/* harmony import */ var _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_7_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_7_2_node_modules_vue_loader_lib_index_js_vue_loader_options_componente_examenes_vue_vue_type_style_index_0_id_18c96816_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_7_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_7_2_node_modules_vue_loader_lib_index_js_vue_loader_options_componente_examenes_vue_vue_type_style_index_0_id_18c96816_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__);
/* harmony reexport (unknown) */ for(var __WEBPACK_IMPORT_KEY__ in _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_7_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_7_2_node_modules_vue_loader_lib_index_js_vue_loader_options_componente_examenes_vue_vue_type_style_index_0_id_18c96816_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__) if(["default"].indexOf(__WEBPACK_IMPORT_KEY__) < 0) (function(key) { __webpack_require__.d(__webpack_exports__, key, function() { return _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_7_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_7_2_node_modules_vue_loader_lib_index_js_vue_loader_options_componente_examenes_vue_vue_type_style_index_0_id_18c96816_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__[key]; }) }(__WEBPACK_IMPORT_KEY__));


/***/ }),

/***/ "./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=template&id=18c96816&scoped=true&":
/*!**********************************************************************************************************************************!*\
  !*** ./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=template&id=18c96816&scoped=true& ***!
  \**********************************************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vue_loader_lib_index_js_vue_loader_options_componente_examenes_vue_vue_type_template_id_18c96816_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??vue-loader-options!../../../../../../node_modules/vue-loader/lib??vue-loader-options!./componente-examenes.vue?vue&type=template&id=18c96816&scoped=true& */ "./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/laboratorio/laboratorio/resultados/componente-examenes.vue?vue&type=template&id=18c96816&scoped=true&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vue_loader_lib_index_js_vue_loader_options_componente_examenes_vue_vue_type_template_id_18c96816_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vue_loader_lib_index_js_vue_loader_options_componente_examenes_vue_vue_type_template_id_18c96816_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ })

}]);