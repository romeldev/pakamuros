(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[6],{

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/movimiento_contenedor/MovimientoForm.vue?vue&type=script&lang=js&":
/*!**************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/oxigeno/movimiento_contenedor/MovimientoForm.vue?vue&type=script&lang=js& ***!
  \**************************************************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _recursosGenerales_ModalAtencionByPaciente_vue__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../../recursosGenerales/ModalAtencionByPaciente.vue */ "./resources/js/views/recursosGenerales/ModalAtencionByPaciente.vue");
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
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
    dialog: {
      type: Boolean,
      "default": false
    },
    actions: {
      type: String,
      "default": "CREATE"
    },
    item: {
      type: Object
    }
  },
  components: {
    ModalAtencionByPaciente: _recursosGenerales_ModalAtencionByPaciente_vue__WEBPACK_IMPORTED_MODULE_0__["default"]
  },
  data: function data() {
    return {
      loading: false,
      dialogoBusquedaPac: false,
      editedItem: {
        id_motivo: "4",
        is_externo: false,
        id_contenedor: null,
        tipo_cliente: "PACIENTE_INTERNO",
        serie: null,
        nro_documento: null,
        id_atencion: null,
        id_paciente: null,
        id_dependencia: null,
        cliente: null,
        id_servicio_origen: null,
        id_servicio_destino: null,
        servicio_destino: null,
        id_empleado_registra: null,
        id_empleado_transporta: null,
        id_empleado_recibe: null,
        fecha_traslado: null,
        hora_traslado: null,
        contenedores: [],
        observacion: null
      },
      rules: {
        counter: function counter(value) {
          return 1 <= value <= 15 || "Min 1 - Max 15";
        }
      },
      entriesMotivosMovimiento: [],
      entriesServicios: [],
      entriesPrescriptores: [],
      entriesContenedoresItems: [],
      entriesDependencias: [],
      show: {
        atencionModal: false
      },
      atencion: {
        ApellidosNombres: null,
        IdAtencion: null,
        Servicio: null
      },
      comprobante: {
        RazonSocial: null,
        detalles: []
      },
      contenedorSelected: null,
      headers: [],
      errors: []
    };
  },
  computed: {
    formTitle: function formTitle() {
      return this.actions === "CREATE" ? "Nuevo Movimiento" : "Actualizar Movimiento";
    },
    dialogState: {
      get: function get() {
        if (this.dialog) {
          if (this.actions === "UPDATE") {
            this.editedItem = this.item;
            this.editedItem.receta = null;
          }

          this.initState();
        }

        return this.dialog;
      },
      set: function set(val) {
        if (val === false) {
          this.clearEditedItem();
          this.errors = [];
        }

        this.$emit("update:dialog", val);
      }
    },
    contenedoresItemsFiltered: function contenedoresItemsFiltered() {
      var _this = this;

      return this.entriesContenedoresItems.filter(function (entry) {
        var id_servicio_actual = entry.id_servicio_actual;
        var id_motivo = _this.editedItem.id_motivo;

        if (id_motivo === "4" || id_motivo === "5") {
          return id_servicio_actual !== "1276";
        } else {
          return id_servicio_actual == "1276";
        }
      });
    }
  },
  watch: {
    atencion: function atencion(val) {
      this.editedItem.id_atencion = val.IdAtencion;
      this.editedItem.cliente = val.ApellidosNombres;
      this.editedItem.servicio_destino = val.Servicio;
      this.editedItem.id_servicio_destino = val.IdServicio;
    },
    "editedItem.id_motivo": {
      handler: function handler(val, oldVal) {
        //1276 almacen de oxigeno
        this.editedItem.id_servicio_destino = null;
        this.editedItem.id_dependencia = null;

        if (val === "1" || val === "2" || val === "3") {
          this.editedItem.id_servicio_origen = "1276";
          this.editedItem.tipo_cliente = "PACIENTE_INTERNO";
        }

        if (val === "3") {
          this.editedItem.tipo_cliente = "DEPENDENCIA";
          this.editedItem.id_servicio_destino = "1277";
        }

        if (val === "5") {
          this.editedItem.id_servicio_destino = "1276";
        }
      }
    },
    "atencion.IdAtencion": {
      handler: function handler(val, oldVal) {
        this.editedItem.id_atencion = val;
      }
    },
    "editedItem.tipo_cliente": {
      handler: function handler(val, oldVal) {
        this.clearAtencion();
        this.clearComprobante();
      }
    },
    "comprobante.RazonSocial": {
      handler: function handler(val, oldVal) {
        this.editedItem.cliente = val;
      }
    }
  },
  mounted: function mounted() {
    this.getFormFilters();
    this.headers = [{
      text: "Serie",
      value: "serie",
      sortable: false,
      width: "22%"
    }, {
      text: "Tipo",
      value: "tipo",
      sortable: false,
      width: "26%"
    }, {
      text: "Capacidad",
      value: "capacidad",
      sortable: false,
      width: "20%"
    }, {
      text: "Disponibilidad",
      value: "disponibilidad",
      sortable: false,
      width: "20%"
    }, {
      text: "",
      value: "actions",
      sortable: false,
      width: "12%"
    }];
  },
  methods: {
    initState: function initState() {
      var date = Moment(new Date()).format("YYYY-MM-DD HH:mm");
      this.editedItem.fecha_traslado = date.substr(0, 10);
      this.editedItem.hora_traslado = date.substr(11, 17);
    },
    buscarAtencion: function buscarAtencion() {
      var _this2 = this;

      this.loading = true;
      axios.post("/api/oxigeno/buscar/atenciones", {
        tipo: "IdAtencion",
        parametro: this.editedItem.id_atencion
      }).then(function (_ref) {
        var data = _ref.data;

        if (data.resultado.data.length > 0) {
          _this2.atencion = data.resultado.data[0];
        }
      })["finally"](function () {
        _this2.loading = false;
      });
    },
    buscarComprobante: function buscarComprobante() {
      var _this3 = this;

      this.loading = true;
      axios.post("/api/oxigeno/buscar/comprobante", {
        serie: this.editedItem.serie,
        nro_documento: this.editedItem.nro_documento
      }).then(function (_ref2) {
        var data = _ref2.data;

        if (data.resultados.length > 0) {
          _this3.comprobante = data.resultados[0];
        }
      })["catch"](function (error) {
        if (error.response) {
          Toast.fire({
            icon: "error",
            title: error.response.data.message
          });
        }
      })["finally"](function () {
        _this3.loading = false;
      });
    },
    getFormFilters: function getFormFilters() {
      var _this4 = this;

      axios.post("/api/oxigeno/movimiento-contenedor/movimiento-form-filters").then(function (_ref3) {
        var data = _ref3.data;
        _this4.entriesMotivosMovimiento = data.motivos;
        _this4.entriesContenedoresItems = data.contenedores;
        _this4.entriesServicios = data.servicios;
        _this4.entriesDependencias = data.dependencias;
      })["catch"](function (error) {
        Toast.fire({
          icon: "error",
          title: error.response.data.message
        });
      });
    },
    getServicioActualContenedor: function getServicioActualContenedor() {
      var _this5 = this;

      axios.post("/api/oxigeno/movimiento-contenedor/contenedor/servicio-actual?id_contenedor=".concat(this.editedItem.id_contenedor)).then(function (_ref4) {
        var data = _ref4.data;
        _this5.editedItem.id_servicio_origen = data.current_location;
      })["catch"](function (error) {
        Toast.fire({
          icon: "error",
          title: error.response.data.message
        });
      });
    },
    save: function save() {
      var _this6 = this;

      var id = this.$store.getters.GET_USER_ID;
      this.editedItem.id_empleado_registra = id;
      var resp = [];

      if (["1", "2", "3"].some(function (element) {
        return element === _this6.editedItem.id_motivo;
      })) {
        this.editedItem.contenedores.forEach(function (element) {
          console.log(element);
          resp.push(element.id);
        });
      } else {
        resp.push(this.editedItem.id_contenedor);
      }

      this.editedItem.id_contenedores = resp;
      var url_action = this.actions === "UPDATE" ? "/api/oxigeno/movimiento-contenedor/update" : "/api/oxigeno/movimiento-contenedor/store";
      axios.post(url_action, this.editedItem).then(function (_ref5) {
        var data = _ref5.data;

        if (data.status == "200") {
          Toast.fire({
            icon: "success",
            title: data.message
          });

          _this6.$emit("update:actions", "SUCCESS");

          _this6.dialogState = false;
        } else {
          Toast.fire({
            icon: "error",
            title: data.message
          });
        }
      })["catch"](function (error) {
        Toast.fire({
          icon: "error",
          title: error.response.data.message
        });

        if (error.response.status == 422) {
          //console.log(errors);
          _this6.errors = error.response.data.errors;
        } // console.log(error.config);

      });
    },
    clearEditedItem: function clearEditedItem() {
      this.editedItem = {
        id_motivo: "4",
        is_externo: false,
        tipo_cliente: "PACIENTE_INTERNO",
        serie: null,
        nro_documento: null,
        id_atencion: null,
        id_paciente: null,
        cliente: null,
        id_servicio_origen: null,
        id_servicio_destino: null,
        servicio_destino: null,
        id_empleado_registra: null,
        id_empleado_transporta: null,
        id_empleado_recibe: null,
        fecha_traslado: null,
        hora_traslado: null,
        contenedores: [],
        observacion: null
      };
    },
    clearAtencion: function clearAtencion() {
      Object.assign(this.atencion, {
        ApellidosNombres: null,
        IdAtencion: null,
        Servicio: null
      });
    },
    clearComprobante: function clearComprobante() {
      Object.assign(this.comprobante, {
        RazonSocial: null,
        detalles: []
      });
    },
    addContenedores: function addContenedores() {
      var _this7 = this;

      if (this.contenedorSelected != null) {
        var foundIndex = null;
        foundIndex = this.editedItem.contenedores.findIndex(function (x) {
          return x.id === _this7.contenedorSelected.id;
        });

        if (foundIndex === -1) {
          this.editedItem.contenedores.push(this.contenedorSelected);
          this.contenedorSelected = null;
        } else {
          window.alert("Contendor ya registrado");
        }
      } else {
        window.alert("Seleccione primero un contenedor");
      }
    },
    removeContenedor: function removeContenedor(item) {
      var foundIndex = null;
      foundIndex = this.editedItem.contenedores.findIndex(function (x) {
        return x.id === item.id;
      });

      if (foundIndex != -1) {
        this.editedItem.contenedores.splice(foundIndex, 1);
      }
    }
  }
});

/***/ }),

/***/ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/movimiento_contenedor/MovimientoForm.vue?vue&type=style&index=0&id=698a8620&scoped=true&lang=css&":
/*!*********************************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/css-loader??ref--6-1!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src??ref--6-2!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/oxigeno/movimiento_contenedor/MovimientoForm.vue?vue&type=style&index=0&id=698a8620&scoped=true&lang=css& ***!
  \*********************************************************************************************************************************************************************************************************************************************************************************************************************************/
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {

exports = module.exports = __webpack_require__(/*! ../../../../../node_modules/css-loader/lib/css-base.js */ "./node_modules/css-loader/lib/css-base.js")(false);
// imports


// module
exports.push([module.i, "\nfieldset[data-v-698a8620] {\n  display: block;\n  -webkit-margin-start: 2px !important;\n          margin-inline-start: 2px !important;\n  -webkit-margin-end: 2px !important;\n          margin-inline-end: 2px !important;\n  -webkit-padding-before: 0.35em !important;\n          padding-block-start: 0.35em !important;\n  -webkit-padding-start: 0.75em !important;\n          padding-inline-start: 0.75em !important;\n  -webkit-padding-end: 0.75em !important;\n          padding-inline-end: 0.75em !important;\n  -webkit-padding-after: 0.625em !important;\n          padding-block-end: 0.625em !important;\n  min-inline-size: -webkit-min-content !important;\n  min-inline-size: -moz-min-content !important;\n  min-inline-size: min-content !important;\n  border-width: 1px !important;\n  border-style: groove !important;\n  border-color: threedface !important;\n  -o-border-image: initial !important;\n     border-image: initial !important;\n  width: 100%;\n  height: 100%;\n}\nlegend[data-v-698a8620] {\n  font-size: 14px;\n  display: block !important;\n  -webkit-padding-start: 2px !important;\n          padding-inline-start: 2px !important;\n  -webkit-padding-end: 2px !important;\n          padding-inline-end: 2px !important;\n  border-width: initial !important;\n  border-style: none !important;\n  border-color: initial !important;\n  -o-border-image: initial !important;\n     border-image: initial !important;\n}\n.l-s-a[data-v-698a8620] {\n  display: flex !important;\n  justify-content: space-around !important;\n}\n", ""]);

// exports


/***/ }),

/***/ "./node_modules/style-loader/index.js!./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/movimiento_contenedor/MovimientoForm.vue?vue&type=style&index=0&id=698a8620&scoped=true&lang=css&":
/*!*************************************************************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/style-loader!./node_modules/css-loader??ref--6-1!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src??ref--6-2!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/oxigeno/movimiento_contenedor/MovimientoForm.vue?vue&type=style&index=0&id=698a8620&scoped=true&lang=css& ***!
  \*************************************************************************************************************************************************************************************************************************************************************************************************************************************************************/
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {


var content = __webpack_require__(/*! !../../../../../node_modules/css-loader??ref--6-1!../../../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../../../node_modules/postcss-loader/src??ref--6-2!../../../../../node_modules/vue-loader/lib??vue-loader-options!./MovimientoForm.vue?vue&type=style&index=0&id=698a8620&scoped=true&lang=css& */ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/movimiento_contenedor/MovimientoForm.vue?vue&type=style&index=0&id=698a8620&scoped=true&lang=css&");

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

/***/ "./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/movimiento_contenedor/MovimientoForm.vue?vue&type=template&id=698a8620&scoped=true&":
/*!******************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/vue-loader/lib/loaders/templateLoader.js??vue-loader-options!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/oxigeno/movimiento_contenedor/MovimientoForm.vue?vue&type=template&id=698a8620&scoped=true& ***!
  \******************************************************************************************************************************************************************************************************************************************************/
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
    "v-dialog",
    {
      attrs: { "max-width": "60rem" },
      model: {
        value: _vm.dialogState,
        callback: function($$v) {
          _vm.dialogState = $$v
        },
        expression: "dialogState"
      }
    },
    [
      _c(
        "v-card",
        [
          _c("v-card-title", [
            _c("span", { staticClass: "headline" }, [
              _vm._v(_vm._s(_vm.formTitle))
            ])
          ]),
          _vm._v(" "),
          _c(
            "v-card-text",
            [
              _c(
                "v-row",
                [
                  _c(
                    "v-col",
                    { staticClass: "py-1 px-1", attrs: { cols: "auto" } },
                    [
                      _c("v-autocomplete", {
                        staticStyle: { width: "20rem !important" },
                        attrs: {
                          outlined: "",
                          dense: "",
                          "hide-details": "",
                          label: "Motivo",
                          items: _vm.entriesMotivosMovimiento,
                          "error-messages": _vm.errors.id_motivo,
                          "item-value": "id",
                          "item-text": "nombre"
                        },
                        model: {
                          value: _vm.editedItem.id_motivo,
                          callback: function($$v) {
                            _vm.$set(_vm.editedItem, "id_motivo", $$v)
                          },
                          expression: "editedItem.id_motivo"
                        }
                      })
                    ],
                    1
                  )
                ],
                1
              ),
              _vm._v(" "),
              _c("hr"),
              _vm._v(" "),
              ["1", "2"].some(function(elem) {
                return elem === _vm.editedItem.id_motivo
              })
                ? _c(
                    "fieldset",
                    { staticClass: "mb-7" },
                    [
                      _c("legend", { staticClass: "l-s-a" }, [
                        _c(
                          "div",
                          { staticClass: "form-check form-check-inline" },
                          [
                            _c("input", {
                              directives: [
                                {
                                  name: "model",
                                  rawName: "v-model",
                                  value: _vm.editedItem.tipo_cliente,
                                  expression: "editedItem.tipo_cliente"
                                }
                              ],
                              staticClass: "form-check-input",
                              attrs: {
                                type: "radio",
                                name: "procedencia",
                                value: "PACIENTE_INTERNO"
                              },
                              domProps: {
                                checked: _vm._q(
                                  _vm.editedItem.tipo_cliente,
                                  "PACIENTE_INTERNO"
                                )
                              },
                              on: {
                                change: function($event) {
                                  return _vm.$set(
                                    _vm.editedItem,
                                    "tipo_cliente",
                                    "PACIENTE_INTERNO"
                                  )
                                }
                              }
                            }),
                            _vm._v(" "),
                            _c(
                              "label",
                              {
                                staticClass: "form-check-label",
                                attrs: { for: "flexCheckDefault" }
                              },
                              [
                                _vm._v(
                                  "\n              Paciente (Con N° de cuenta)\n            "
                                )
                              ]
                            )
                          ]
                        ),
                        _vm._v(" "),
                        "2" === _vm.editedItem.id_motivo
                          ? _c(
                              "div",
                              { staticClass: "form-check form-check-inline" },
                              [
                                _c("input", {
                                  directives: [
                                    {
                                      name: "model",
                                      rawName: "v-model",
                                      value: _vm.editedItem.tipo_cliente,
                                      expression: "editedItem.tipo_cliente"
                                    }
                                  ],
                                  staticClass: "form-check-input",
                                  attrs: {
                                    type: "radio",
                                    name: "procedencia",
                                    value: "PACIENTE_EXTERNO"
                                  },
                                  domProps: {
                                    checked: _vm._q(
                                      _vm.editedItem.tipo_cliente,
                                      "PACIENTE_EXTERNO"
                                    )
                                  },
                                  on: {
                                    change: function($event) {
                                      return _vm.$set(
                                        _vm.editedItem,
                                        "tipo_cliente",
                                        "PACIENTE_EXTERNO"
                                      )
                                    }
                                  }
                                }),
                                _vm._v(" "),
                                _c(
                                  "label",
                                  {
                                    staticClass: "form-check-label",
                                    attrs: { for: "flexCheckDefault" }
                                  },
                                  [
                                    _vm._v(
                                      "\n              Externo (Con Boleta)\n            "
                                    )
                                  ]
                                )
                              ]
                            )
                          : _vm._e()
                      ]),
                      _vm._v(" "),
                      _c(
                        "v-row",
                        { attrs: { justify: "space-around" } },
                        [
                          _vm.editedItem.tipo_cliente === "PACIENTE_INTERNO"
                            ? _c(
                                "v-col",
                                {
                                  staticClass: "py-1 px-1",
                                  attrs: { cols: "auto" }
                                },
                                [
                                  _c("v-text-field", {
                                    staticStyle: { width: "10rem !important" },
                                    attrs: {
                                      dense: "",
                                      type: "number",
                                      min: "0",
                                      label: "N° Cuenta",
                                      "persistent-hint": "",
                                      outlined: "",
                                      "append-outer-icon": "mdi-magnify",
                                      "error-messages": _vm.errors.id_atencion,
                                      disabled: _vm.actions === "UPDATE"
                                    },
                                    on: {
                                      keyup: function($event) {
                                        if (
                                          !$event.type.indexOf("key") &&
                                          _vm._k(
                                            $event.keyCode,
                                            "enter",
                                            13,
                                            $event.key,
                                            "Enter"
                                          )
                                        ) {
                                          return null
                                        }
                                        return _vm.buscarAtencion()
                                      },
                                      "click:append-outer": function($event) {
                                        _vm.show.atencionModal = true
                                      }
                                    },
                                    model: {
                                      value: _vm.editedItem.id_atencion,
                                      callback: function($$v) {
                                        _vm.$set(
                                          _vm.editedItem,
                                          "id_atencion",
                                          $$v
                                        )
                                      },
                                      expression: "editedItem.id_atencion"
                                    }
                                  })
                                ],
                                1
                              )
                            : _vm._e(),
                          _vm._v(" "),
                          _vm.editedItem.tipo_cliente === "PACIENTE_EXTERNO"
                            ? _c(
                                "v-col",
                                {
                                  staticClass: "py-1 px-1",
                                  attrs: { cols: "auto" }
                                },
                                [
                                  _c(
                                    "div",
                                    { staticClass: "input-group" },
                                    [
                                      _c("v-text-field", {
                                        staticStyle: {
                                          width: "7rem !important"
                                        },
                                        attrs: {
                                          dense: "",
                                          outlined: "",
                                          label: "Serie",
                                          "error-messages": _vm.errors.serie,
                                          disabled: _vm.actions === "UPDATE"
                                        },
                                        model: {
                                          value: _vm.editedItem.serie,
                                          callback: function($$v) {
                                            _vm.$set(
                                              _vm.editedItem,
                                              "serie",
                                              $$v
                                            )
                                          },
                                          expression: "editedItem.serie"
                                        }
                                      }),
                                      _vm._v(" "),
                                      _c("v-text-field", {
                                        staticStyle: {
                                          width: "10rem !important"
                                        },
                                        attrs: {
                                          dense: "",
                                          outlined: "",
                                          label: "Correlativo",
                                          "append-outer-icon": "mdi-magnify",
                                          "error-messages":
                                            _vm.errors.nro_documento,
                                          disabled: _vm.actions === "UPDATE"
                                        },
                                        on: {
                                          keyup: function($event) {
                                            if (
                                              !$event.type.indexOf("key") &&
                                              _vm._k(
                                                $event.keyCode,
                                                "enter",
                                                13,
                                                $event.key,
                                                "Enter"
                                              )
                                            ) {
                                              return null
                                            }
                                            return _vm.buscarComprobante()
                                          },
                                          "click:append-outer": function(
                                            $event
                                          ) {
                                            return _vm.buscarComprobante()
                                          }
                                        },
                                        model: {
                                          value: _vm.editedItem.nro_documento,
                                          callback: function($$v) {
                                            _vm.$set(
                                              _vm.editedItem,
                                              "nro_documento",
                                              $$v
                                            )
                                          },
                                          expression: "editedItem.nro_documento"
                                        }
                                      })
                                    ],
                                    1
                                  )
                                ]
                              )
                            : _vm._e(),
                          _vm._v(" "),
                          _c(
                            "v-col",
                            {
                              staticClass: "py-1 px-1",
                              attrs: { cols: "auto" }
                            },
                            [
                              _c("v-text-field", {
                                staticStyle: { width: "17rem !important" },
                                attrs: {
                                  dense: "",
                                  value: _vm.editedItem.cliente,
                                  label: "Cliente",
                                  disabled: ""
                                }
                              })
                            ],
                            1
                          ),
                          _vm._v(" "),
                          _c(
                            "v-col",
                            { staticClass: "py-1", attrs: { cols: "auto" } },
                            [
                              _c("v-text-field", {
                                attrs: {
                                  dense: "",
                                  value: _vm.editedItem.servicio_destino,
                                  placeholder: "Servicio",
                                  label: "Servicio",
                                  disabled: ""
                                }
                              })
                            ],
                            1
                          )
                        ],
                        1
                      )
                    ],
                    1
                  )
                : _vm._e(),
              _vm._v(" "),
              "3" === _vm.editedItem.id_motivo
                ? _c(
                    "fieldset",
                    { staticClass: "mb-7" },
                    [
                      _c("legend", { staticClass: "l-s-a" }, [
                        _vm._v("Dependencia Externa")
                      ]),
                      _vm._v(" "),
                      _c(
                        "v-row",
                        [
                          _c(
                            "v-col",
                            { staticClass: "py-1 px-1", attrs: { cols: "6" } },
                            [
                              _c("v-autocomplete", {
                                attrs: {
                                  dense: "",
                                  outlined: "",
                                  label: "Dependencia externa",
                                  items: _vm.entriesDependencias,
                                  "error-messages": _vm.errors.id_dependencia,
                                  "item-value": "idAlmacen",
                                  "item-text": "descripcion"
                                },
                                model: {
                                  value: _vm.editedItem.id_dependencia,
                                  callback: function($$v) {
                                    _vm.$set(
                                      _vm.editedItem,
                                      "id_dependencia",
                                      $$v
                                    )
                                  },
                                  expression: "editedItem.id_dependencia"
                                }
                              })
                            ],
                            1
                          )
                        ],
                        1
                      )
                    ],
                    1
                  )
                : _vm._e(),
              _vm._v(" "),
              ["5", "4"].some(function(element) {
                return element === _vm.editedItem.id_motivo
              })
                ? _c(
                    "fieldset",
                    { staticClass: "mb-7" },
                    [
                      _c("legend", { staticClass: "l-s-a" }, [
                        _vm._v("Contenedor")
                      ]),
                      _vm._v(" "),
                      _c(
                        "v-row",
                        [
                          _c(
                            "v-col",
                            {
                              staticClass: "py-1 px-1",
                              attrs: { cols: "auto" }
                            },
                            [
                              _c("v-autocomplete", {
                                staticStyle: { width: "20rem !important" },
                                attrs: {
                                  dense: "",
                                  outlined: "",
                                  label: "Contenedor",
                                  items: _vm.contenedoresItemsFiltered,
                                  "item-value": "id",
                                  "error-messages": _vm.errors.contenedores
                                },
                                on: {
                                  change: function($event) {
                                    return _vm.getServicioActualContenedor()
                                  }
                                },
                                model: {
                                  value: _vm.editedItem.id_contenedor,
                                  callback: function($$v) {
                                    _vm.$set(
                                      _vm.editedItem,
                                      "id_contenedor",
                                      $$v
                                    )
                                  },
                                  expression: "editedItem.id_contenedor"
                                }
                              })
                            ],
                            1
                          )
                        ],
                        1
                      )
                    ],
                    1
                  )
                : _vm._e(),
              _vm._v(" "),
              _c(
                "v-row",
                [
                  _c(
                    "v-col",
                    { staticClass: "py-1 px-1", attrs: { cols: "auto" } },
                    [
                      _c("v-autocomplete", {
                        staticStyle: { width: "15rem !important" },
                        attrs: {
                          outlined: "",
                          dense: "",
                          disabled: "3" === _vm.editedItem.id_motivo,
                          label: "Serv. Origen",
                          items: _vm.entriesServicios,
                          "error-messages": _vm.errors.id_servicio_origen,
                          "item-value": "IdServicio",
                          "item-text": "Nombre"
                        },
                        model: {
                          value: _vm.editedItem.id_servicio_origen,
                          callback: function($$v) {
                            _vm.$set(_vm.editedItem, "id_servicio_origen", $$v)
                          },
                          expression: "editedItem.id_servicio_origen"
                        }
                      })
                    ],
                    1
                  ),
                  _vm._v(" "),
                  _c(
                    "v-col",
                    { staticClass: "py-1 pr-1", attrs: { cols: "auto" } },
                    [
                      _c("v-autocomplete", {
                        staticStyle: { width: "15rem !important" },
                        attrs: {
                          outlined: "",
                          dense: "",
                          disabled: "3" === _vm.editedItem.id_motivo,
                          label: "Serv. Destino",
                          items: _vm.entriesServicios,
                          "error-messages": _vm.errors.id_servicio_destino,
                          "item-value": "IdServicio",
                          "item-text": "Nombre"
                        },
                        model: {
                          value: _vm.editedItem.id_servicio_destino,
                          callback: function($$v) {
                            _vm.$set(_vm.editedItem, "id_servicio_destino", $$v)
                          },
                          expression: "editedItem.id_servicio_destino"
                        }
                      })
                    ],
                    1
                  ),
                  _vm._v(" "),
                  _c(
                    "v-col",
                    { staticClass: "py-1", attrs: { cols: "auto" } },
                    [
                      _c("v-text-field", {
                        attrs: {
                          type: "date",
                          dense: "",
                          "error-messages": _vm.errors.fecha_traslado,
                          placeholder: "día/mes/año",
                          label: "Fecha traslado"
                        },
                        model: {
                          value: _vm.editedItem.fecha_traslado,
                          callback: function($$v) {
                            _vm.$set(_vm.editedItem, "fecha_traslado", $$v)
                          },
                          expression: "editedItem.fecha_traslado"
                        }
                      })
                    ],
                    1
                  ),
                  _vm._v(" "),
                  _c(
                    "v-col",
                    { staticClass: "py-1", attrs: { cols: "auto" } },
                    [
                      _c("v-text-field", {
                        staticStyle: { width: "6rem !important" },
                        attrs: {
                          dense: "",
                          type: "time",
                          label: "Hora traslado",
                          "error-messages": _vm.errors.hora_traslado
                        },
                        model: {
                          value: _vm.editedItem.hora_traslado,
                          callback: function($$v) {
                            _vm.$set(_vm.editedItem, "hora_traslado", $$v)
                          },
                          expression: "editedItem.hora_traslado"
                        }
                      })
                    ],
                    1
                  )
                ],
                1
              ),
              _vm._v(" "),
              _c("hr"),
              _vm._v(" "),
              ["1", "2", "3"].some(function(element) {
                return element === _vm.editedItem.id_motivo
              })
                ? _c(
                    "fieldset",
                    { staticClass: "mb-1" },
                    [
                      _c("legend", [_vm._v("Contenedores")]),
                      _vm._v(" "),
                      _c(
                        "v-row",
                        [
                          _c(
                            "v-col",
                            {
                              staticClass: "py-1 px-1",
                              attrs: { cols: "auto" }
                            },
                            [
                              _c("v-autocomplete", {
                                attrs: {
                                  outlined: "",
                                  dense: "",
                                  "hide-details": "",
                                  label: "Contenedor",
                                  items: _vm.contenedoresItemsFiltered,
                                  "append-outer-icon":
                                    "mdi-plus-circle-outline",
                                  "return-object": ""
                                },
                                on: {
                                  "click:append-outer": function($event) {
                                    return _vm.addContenedores()
                                  }
                                },
                                model: {
                                  value: _vm.contenedorSelected,
                                  callback: function($$v) {
                                    _vm.contenedorSelected = $$v
                                  },
                                  expression: "contenedorSelected"
                                }
                              })
                            ],
                            1
                          )
                        ],
                        1
                      ),
                      _vm._v(" "),
                      _c(
                        "v-row",
                        [
                          _c(
                            "v-col",
                            { staticClass: "py-1 px-1", attrs: { cols: "12" } },
                            [
                              _c("v-data-table", {
                                attrs: {
                                  headers: _vm.headers,
                                  "no-data-text":
                                    "No se ha seleccionado ninguna fuente de oxigeno",
                                  "full-width": "",
                                  dense: "",
                                  items: _vm.editedItem.contenedores,
                                  "footer-props": {
                                    "items-per-page-options": [5]
                                  },
                                  "items-per-page": 5
                                },
                                scopedSlots: _vm._u(
                                  [
                                    {
                                      key: "item.actions",
                                      fn: function(ref) {
                                        var item = ref.item
                                        return [
                                          _c(
                                            "v-btn",
                                            {
                                              attrs: { icon: "" },
                                              on: {
                                                click: function($event) {
                                                  return _vm.removeContenedor(
                                                    item
                                                  )
                                                }
                                              }
                                            },
                                            [
                                              _c(
                                                "v-icon",
                                                { attrs: { color: "error" } },
                                                [
                                                  _vm._v(
                                                    "mdi-minus-circle-outline"
                                                  )
                                                ]
                                              )
                                            ],
                                            1
                                          )
                                        ]
                                      }
                                    }
                                  ],
                                  null,
                                  false,
                                  2304521782
                                )
                              })
                            ],
                            1
                          )
                        ],
                        1
                      )
                    ],
                    1
                  )
                : _vm._e(),
              _vm._v(" "),
              _c("modal-atencion-by-paciente", {
                attrs: {
                  showModal: _vm.show.atencionModal,
                  return: _vm.atencion
                },
                on: {
                  "update:showModal": function($event) {
                    return _vm.$set(_vm.show, "atencionModal", $event)
                  },
                  "update:show-modal": function($event) {
                    return _vm.$set(_vm.show, "atencionModal", $event)
                  },
                  "update:return": function($event) {
                    _vm.atencion = $event
                  }
                }
              })
            ],
            1
          ),
          _vm._v(" "),
          _c(
            "v-card-actions",
            [
              _c("v-spacer"),
              _vm._v(" "),
              _c(
                "v-btn",
                {
                  attrs: { color: "error" },
                  on: {
                    click: function($event) {
                      _vm.dialogState = false
                    }
                  }
                },
                [_vm._v("CANCELAR")]
              ),
              _vm._v(" "),
              _c(
                "v-btn",
                {
                  attrs: { color: "primary" },
                  on: {
                    click: function($event) {
                      return _vm.save()
                    }
                  }
                },
                [_vm._v("GUARDAR")]
              )
            ],
            1
          )
        ],
        1
      )
    ],
    1
  )
}
var staticRenderFns = []
render._withStripped = true



/***/ }),

/***/ "./resources/js/views/oxigeno/movimiento_contenedor/MovimientoForm.vue":
/*!*****************************************************************************!*\
  !*** ./resources/js/views/oxigeno/movimiento_contenedor/MovimientoForm.vue ***!
  \*****************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _MovimientoForm_vue_vue_type_template_id_698a8620_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./MovimientoForm.vue?vue&type=template&id=698a8620&scoped=true& */ "./resources/js/views/oxigeno/movimiento_contenedor/MovimientoForm.vue?vue&type=template&id=698a8620&scoped=true&");
/* harmony import */ var _MovimientoForm_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./MovimientoForm.vue?vue&type=script&lang=js& */ "./resources/js/views/oxigeno/movimiento_contenedor/MovimientoForm.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _MovimientoForm_vue_vue_type_style_index_0_id_698a8620_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ./MovimientoForm.vue?vue&type=style&index=0&id=698a8620&scoped=true&lang=css& */ "./resources/js/views/oxigeno/movimiento_contenedor/MovimientoForm.vue?vue&type=style&index=0&id=698a8620&scoped=true&lang=css&");
/* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! ../../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");






/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_3__["default"])(
  _MovimientoForm_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _MovimientoForm_vue_vue_type_template_id_698a8620_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"],
  _MovimientoForm_vue_vue_type_template_id_698a8620_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  "698a8620",
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/views/oxigeno/movimiento_contenedor/MovimientoForm.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/views/oxigeno/movimiento_contenedor/MovimientoForm.vue?vue&type=script&lang=js&":
/*!******************************************************************************************************!*\
  !*** ./resources/js/views/oxigeno/movimiento_contenedor/MovimientoForm.vue?vue&type=script&lang=js& ***!
  \******************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_MovimientoForm_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/babel-loader/lib??ref--4-0!../../../../../node_modules/vue-loader/lib??vue-loader-options!./MovimientoForm.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/movimiento_contenedor/MovimientoForm.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_MovimientoForm_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/views/oxigeno/movimiento_contenedor/MovimientoForm.vue?vue&type=style&index=0&id=698a8620&scoped=true&lang=css&":
/*!**************************************************************************************************************************************!*\
  !*** ./resources/js/views/oxigeno/movimiento_contenedor/MovimientoForm.vue?vue&type=style&index=0&id=698a8620&scoped=true&lang=css& ***!
  \**************************************************************************************************************************************/
/*! no static exports found */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_MovimientoForm_vue_vue_type_style_index_0_id_698a8620_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/style-loader!../../../../../node_modules/css-loader??ref--6-1!../../../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../../../node_modules/postcss-loader/src??ref--6-2!../../../../../node_modules/vue-loader/lib??vue-loader-options!./MovimientoForm.vue?vue&type=style&index=0&id=698a8620&scoped=true&lang=css& */ "./node_modules/style-loader/index.js!./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/movimiento_contenedor/MovimientoForm.vue?vue&type=style&index=0&id=698a8620&scoped=true&lang=css&");
/* harmony import */ var _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_MovimientoForm_vue_vue_type_style_index_0_id_698a8620_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_MovimientoForm_vue_vue_type_style_index_0_id_698a8620_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__);
/* harmony reexport (unknown) */ for(var __WEBPACK_IMPORT_KEY__ in _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_MovimientoForm_vue_vue_type_style_index_0_id_698a8620_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__) if(["default"].indexOf(__WEBPACK_IMPORT_KEY__) < 0) (function(key) { __webpack_require__.d(__webpack_exports__, key, function() { return _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_MovimientoForm_vue_vue_type_style_index_0_id_698a8620_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__[key]; }) }(__WEBPACK_IMPORT_KEY__));


/***/ }),

/***/ "./resources/js/views/oxigeno/movimiento_contenedor/MovimientoForm.vue?vue&type=template&id=698a8620&scoped=true&":
/*!************************************************************************************************************************!*\
  !*** ./resources/js/views/oxigeno/movimiento_contenedor/MovimientoForm.vue?vue&type=template&id=698a8620&scoped=true& ***!
  \************************************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vue_loader_lib_index_js_vue_loader_options_MovimientoForm_vue_vue_type_template_id_698a8620_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??vue-loader-options!../../../../../node_modules/vue-loader/lib??vue-loader-options!./MovimientoForm.vue?vue&type=template&id=698a8620&scoped=true& */ "./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/movimiento_contenedor/MovimientoForm.vue?vue&type=template&id=698a8620&scoped=true&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vue_loader_lib_index_js_vue_loader_options_MovimientoForm_vue_vue_type_template_id_698a8620_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vue_loader_lib_index_js_vue_loader_options_MovimientoForm_vue_vue_type_template_id_698a8620_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ })

}]);