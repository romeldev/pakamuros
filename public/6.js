<<<<<<< HEAD
(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[6],{

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=script&lang=js&":
/*!*********************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=script&lang=js& ***!
  \*********************************************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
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
      required: false,
      "default": "CREATE"
    }
  },
  components: {//ModalAtencionesRed: () => import("./ModalAtencionesRed"),
  },
  data: function data() {
    return {
      loading: false,
      dialogoBusquedaPac: false,
      editedItem: {
        id_empleado: null,
        contenedores: [],
        id_contenedor_red: 1,
        cantidad: null,
        produccion: {
          id: null,
          id_contenedor: 1067,
          lote: null,
          fecha: null,
          hora: null,
          responsable_planta: null,
          quimico_responsable: null,
          cantidad_llenado: null,
          estado: null
        },
        fecha_apertura: "",
        hora_apertura: "",
        receta: null
      },
      rules: {
        counter: function counter(value) {
          return 1 <= value <= 15 || "Min 1 - Max 15";
        }
      },
      entriesContenedores: [],
      entriesPlantas: [],
      entriesPersonal: [],
      items_detail: [],
      errors: []
    };
  },
  computed: {
    formTitle: function formTitle() {
      return this.actions === "CREATE" ? "Formulario Contabilizar Producción" : "Formulario Actualizar Consumo";
    },
    dateLabel: function dateLabel() {
      return this.actions === "UPDATE" ? "Fecha actualización" : "Fecha apertura";
    },
    timeLabel: function timeLabel() {
      return this.actions === "UPDATE" ? "Hora actualización" : "Hora apertura";
    },
    dialogState: {
      get: function get() {
        if (this.dialog) {
          this.initState();
        }

        return this.dialog;
      },
      set: function set(val) {
        if (val === false) {
          this.editedItem = {
            id_empleado: null,
            contenedores: [],
            id_contenedor_red: 1,
            cantidad: null,
            produccion: {
              id: null,
              id_contenedor: 1067,
              lote: null,
              fecha: null,
              hora: null,
              responsable_planta: null,
              quimico_responsable: null,
              cantidad_llenado: null,
              estado: null
            },
            fecha_apertura: "",
            hora_apertura: "",
            receta: null
          }, this.errors = [];
        }

        this.$emit("update:actions", "SUCCESS");
        this.$emit("update:dialog", val);
      }
    }
  },
  watch: {},
  created: function created() {
    this.editedItem.id_empleado = this.$store.getters.GET_USER_ID;
  },
  mounted: function mounted() {
    this.getPrescriptores();
    this.getPersonal();
    this.getFlujoConsumo();
    this.getPlantas();
    this.getContenedores();
  },
  methods: {
    initState: function initState() {
      var date = Moment(new Date()).format("YYYY-MM-DD HH:mm");
      this.editedItem.fecha_apertura = date.substr(0, 10);
      this.editedItem.hora_apertura = date.substr(11, 17);
    },
    getPersonal: function getPersonal() {
      var _this = this;

      axios.post("/api/oxigeno/personal-select").then(function (_ref) {
        var data = _ref.data;
        _this.entriesPersonal = data.resultados;
      })["catch"](function (error) {
        Toast.fire({
          icon: "error",
          title: error.response.data.message
        });
      });
    },
    getPrescriptores: function getPrescriptores() {
      var _this2 = this;

      axios.post("/api/oxigeno/prescriptores-select").then(function (_ref2) {
        var data = _ref2.data;
        _this2.entriesPrescriptores = data.resultados;
      })["catch"](function (error) {
        Toast.fire({
          icon: "error",
          title: error.response.data.message
        });
      });
    },
    getFlujoConsumo: function getFlujoConsumo() {
      var _this3 = this;

      axios.post("/api/oxigeno/flujo-consumo-select").then(function (_ref3) {
        var data = _ref3.data;
        _this3.entriesFlujoConsumo = data.resultados;
      })["catch"](function (error) {
        Toast.fire({
          icon: "error",
          title: error.response.data.message
        });
      });
    },
    getPlantas: function getPlantas() {
      var _this4 = this;

      axios.post("/api/oxigeno/contenedor/select", {
        consulta: "IP"
      }).then(function (_ref4) {
        var data = _ref4.data;
        _this4.entriesPlantas = data;
      });
    },
    getContenedores: function getContenedores() {
      var _this5 = this;

      axios.post("/api/oxigeno/contenedor/select", {
        consulta: "IPR"
      }).then(function (_ref5) {
        var data = _ref5.data;
        _this5.entriesContenedores = data;
      });
    },
    closeLote: function closeLote() {
      var _this6 = this;

      this.loading = true;
      this.editedItem.id_empleado = this.$store.getters.GET_USER_ID;
      axios.post("/api/oxigeno/prescripciones/lote/cerrar", this.editedItem).then(function (_ref6) {
        var data = _ref6.data;

        if (data.status == "200") {
          Toast.fire({
            icon: "success",
            title: data.message
          });
          _this6.dialogState = false;
        } else {
          Toast.fire({
            icon: "error",
            title: data.message
          });
        }
      })["finally"](function () {
        _this6.loading = false;
      });
    }
  }
});

/***/ }),

/***/ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=style&index=0&id=1d44bc4e&scoped=true&lang=css&":
/*!****************************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/css-loader??ref--6-1!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src??ref--6-2!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=style&index=0&id=1d44bc4e&scoped=true&lang=css& ***!
  \****************************************************************************************************************************************************************************************************************************************************************************************************************************/
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {

exports = module.exports = __webpack_require__(/*! ../../../../../node_modules/css-loader/lib/css-base.js */ "./node_modules/css-loader/lib/css-base.js")(false);
// imports


// module
exports.push([module.i, "\n.input-x-small[data-v-1d44bc4e] {\r\n  height: 1.5rem !important;\r\n  width: 10rem !important;\r\n  font-size: 0.8rem !important;\n}\n.span-x-small[data-v-1d44bc4e] {\r\n  height: 1.5rem !important;\r\n  width: 7rem !important;\r\n  font-size: 0.8rem !important;\n}\n.width-input-x-small[data-v-1d44bc4e] {\r\n  width: 10rem !important;\r\n  font-size: 0.8rem !important;\n}\n.height-input-x-small[data-v-1d44bc4e] {\r\n  height: 1.5rem !important;\r\n  font-size: 0.8rem !important;\n}\n#btn-x-small[data-v-1d44bc4e] {\r\n  width: 1.5rem;\r\n  height: 1.5rem;\n}\r\n", ""]);

// exports


/***/ }),

/***/ "./node_modules/style-loader/index.js!./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=style&index=0&id=1d44bc4e&scoped=true&lang=css&":
/*!********************************************************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/style-loader!./node_modules/css-loader??ref--6-1!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src??ref--6-2!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=style&index=0&id=1d44bc4e&scoped=true&lang=css& ***!
  \********************************************************************************************************************************************************************************************************************************************************************************************************************************************************/
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {


var content = __webpack_require__(/*! !../../../../../node_modules/css-loader??ref--6-1!../../../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../../../node_modules/postcss-loader/src??ref--6-2!../../../../../node_modules/vue-loader/lib??vue-loader-options!./ContabilizarProdForm.vue?vue&type=style&index=0&id=1d44bc4e&scoped=true&lang=css& */ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=style&index=0&id=1d44bc4e&scoped=true&lang=css&");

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

/***/ "./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=template&id=1d44bc4e&scoped=true&":
/*!*************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/vue-loader/lib/loaders/templateLoader.js??vue-loader-options!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=template&id=1d44bc4e&scoped=true& ***!
  \*************************************************************************************************************************************************************************************************************************************************/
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
      attrs: { "max-width": "45rem" },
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
                    { staticClass: "py-1 px-1", attrs: { cols: "12" } },
                    [
                      _c("v-select", {
                        staticClass: "mt-0 pt-0",
                        attrs: {
                          dense: "",
                          solo: "",
                          "hide-details": "",
                          disabled: "",
                          "error-messages": _vm.errors.id_contenedor,
                          "item-text": "descripcion",
                          "item-value": "id",
                          items: _vm.entriesPlantas,
                          label: "Seleccione planta productora"
                        },
                        model: {
                          value: _vm.editedItem.produccion.id_contenedor,
                          callback: function($$v) {
                            _vm.$set(
                              _vm.editedItem.produccion,
                              "id_contenedor",
                              $$v
                            )
                          },
                          expression: "editedItem.produccion.id_contenedor"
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
                      _c("v-select", {
                        staticClass: "mt-0 pt-0",
                        attrs: {
                          dense: "",
                          solo: "",
                          "hide-details": "",
                          disabled: "",
                          "item-text": "descripcion",
                          "item-value": "id",
                          items: _vm.entriesContenedores,
                          label: "Seleccione cilindro/red a re-abastecer:"
                        },
                        model: {
                          value: _vm.editedItem.id_contenedor_red,
                          callback: function($$v) {
                            _vm.$set(_vm.editedItem, "id_contenedor_red", $$v)
                          },
                          expression: "editedItem.id_contenedor_red"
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
                    { staticClass: "py-1 pl-1", attrs: { cols: "6" } },
                    [
                      _c("v-autocomplete", {
                        attrs: {
                          solo: "",
                          label: "Responsable de planta",
                          items: _vm.entriesPersonal,
                          "error-messages": _vm.errors.responsable_planta,
                          "item-value": "ApellidosNombres",
                          "item-text": "ApellidosNombres",
                          clearable: ""
                        },
                        model: {
                          value: _vm.editedItem.produccion.responsable_planta,
                          callback: function($$v) {
                            _vm.$set(
                              _vm.editedItem.produccion,
                              "responsable_planta",
                              $$v
                            )
                          },
                          expression: "editedItem.produccion.responsable_planta"
                        }
                      })
                    ],
                    1
                  ),
                  _vm._v(" "),
                  _c(
                    "v-col",
                    { staticClass: "py-1 pr-1", attrs: { cols: "6" } },
                    [
                      _c("v-autocomplete", {
                        attrs: {
                          solo: "",
                          label: "Químico responsable",
                          items: _vm.entriesPersonal,
                          "error-messages": _vm.errors.quimico_responsable,
                          "item-value": "ApellidosNombres",
                          "item-text": "ApellidosNombres",
                          clearable: ""
                        },
                        model: {
                          value: _vm.editedItem.produccion.quimico_responsable,
                          callback: function($$v) {
                            _vm.$set(
                              _vm.editedItem.produccion,
                              "quimico_responsable",
                              $$v
                            )
                          },
                          expression:
                            "editedItem.produccion.quimico_responsable"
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
                    { staticClass: "py-2 pr-1", attrs: { cols: "auto" } },
                    [
                      _c("v-text-field", {
                        staticClass: "my-0 py-0",
                        attrs: {
                          "error-messages": _vm.errors.registro_sanitario,
                          label: "Registro sanitario (Opcional)"
                        },
                        model: {
                          value: _vm.editedItem.produccion.registro_sanitario,
                          callback: function($$v) {
                            _vm.$set(
                              _vm.editedItem.produccion,
                              "registro_sanitario",
                              $$v
                            )
                          },
                          expression: "editedItem.produccion.registro_sanitario"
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
                      return _vm.closeLote()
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

/***/ "./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue":
/*!************************************************************************!*\
  !*** ./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue ***!
  \************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _ContabilizarProdForm_vue_vue_type_template_id_1d44bc4e_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./ContabilizarProdForm.vue?vue&type=template&id=1d44bc4e&scoped=true& */ "./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=template&id=1d44bc4e&scoped=true&");
/* harmony import */ var _ContabilizarProdForm_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./ContabilizarProdForm.vue?vue&type=script&lang=js& */ "./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _ContabilizarProdForm_vue_vue_type_style_index_0_id_1d44bc4e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ./ContabilizarProdForm.vue?vue&type=style&index=0&id=1d44bc4e&scoped=true&lang=css& */ "./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=style&index=0&id=1d44bc4e&scoped=true&lang=css&");
/* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! ../../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");






/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_3__["default"])(
  _ContabilizarProdForm_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _ContabilizarProdForm_vue_vue_type_template_id_1d44bc4e_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"],
  _ContabilizarProdForm_vue_vue_type_template_id_1d44bc4e_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  "1d44bc4e",
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=script&lang=js&":
/*!*************************************************************************************************!*\
  !*** ./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=script&lang=js& ***!
  \*************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_ContabilizarProdForm_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/babel-loader/lib??ref--4-0!../../../../../node_modules/vue-loader/lib??vue-loader-options!./ContabilizarProdForm.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_ContabilizarProdForm_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=style&index=0&id=1d44bc4e&scoped=true&lang=css&":
/*!*********************************************************************************************************************************!*\
  !*** ./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=style&index=0&id=1d44bc4e&scoped=true&lang=css& ***!
  \*********************************************************************************************************************************/
/*! no static exports found */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_ContabilizarProdForm_vue_vue_type_style_index_0_id_1d44bc4e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/style-loader!../../../../../node_modules/css-loader??ref--6-1!../../../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../../../node_modules/postcss-loader/src??ref--6-2!../../../../../node_modules/vue-loader/lib??vue-loader-options!./ContabilizarProdForm.vue?vue&type=style&index=0&id=1d44bc4e&scoped=true&lang=css& */ "./node_modules/style-loader/index.js!./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=style&index=0&id=1d44bc4e&scoped=true&lang=css&");
/* harmony import */ var _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_ContabilizarProdForm_vue_vue_type_style_index_0_id_1d44bc4e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_ContabilizarProdForm_vue_vue_type_style_index_0_id_1d44bc4e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__);
/* harmony reexport (unknown) */ for(var __WEBPACK_IMPORT_KEY__ in _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_ContabilizarProdForm_vue_vue_type_style_index_0_id_1d44bc4e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__) if(["default"].indexOf(__WEBPACK_IMPORT_KEY__) < 0) (function(key) { __webpack_require__.d(__webpack_exports__, key, function() { return _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_ContabilizarProdForm_vue_vue_type_style_index_0_id_1d44bc4e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__[key]; }) }(__WEBPACK_IMPORT_KEY__));


/***/ }),

/***/ "./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=template&id=1d44bc4e&scoped=true&":
/*!*******************************************************************************************************************!*\
  !*** ./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=template&id=1d44bc4e&scoped=true& ***!
  \*******************************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vue_loader_lib_index_js_vue_loader_options_ContabilizarProdForm_vue_vue_type_template_id_1d44bc4e_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??vue-loader-options!../../../../../node_modules/vue-loader/lib??vue-loader-options!./ContabilizarProdForm.vue?vue&type=template&id=1d44bc4e&scoped=true& */ "./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=template&id=1d44bc4e&scoped=true&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vue_loader_lib_index_js_vue_loader_options_ContabilizarProdForm_vue_vue_type_template_id_1d44bc4e_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vue_loader_lib_index_js_vue_loader_options_ContabilizarProdForm_vue_vue_type_template_id_1d44bc4e_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ })

}]);
=======
(window.webpackJsonp=window.webpackJsonp||[]).push([[6],{"D5v+":function(e,a,t){var r=t("nqCk");"string"==typeof r&&(r=[[e.i,r,""]]);var o={hmr:!0,transform:void 0,insertInto:void 0};t("aET+")(r,o);r.locals&&(e.exports=r.locals)},gi82:function(e,a,t){"use strict";t("D5v+")},hlel:function(e,a,t){"use strict";t.r(a);var r=t("o0o1"),o=t.n(r);function n(e,a,t,r,o,n,i){try{var s=e[n](i),l=s.value}catch(e){return void t(e)}s.done?a(l):Promise.resolve(l).then(r,o)}function i(e){return function(){var a=this,t=arguments;return new Promise((function(r,o){var i=e.apply(a,t);function s(e){n(i,r,o,s,l,"next",e)}function l(e){n(i,r,o,s,l,"throw",e)}s(void 0)}))}}var s={props:{examenes:{type:Object/Array},Paciente:{type:Object/Array},action:{type:String},createdAt:{type:String},streamVal:{type:Object,required:!0}},data:function(){return{loading:!0,tiposMuestras:["SUERO","PLASMA","SANGRE TOTAL","ORINA","LCR","LIQUIDO PLEURAL","LIQUIDO ASCITICO","HECES","SECRECION","ESPUTO","SEMEN","RASPADO DE PIEL","SECRECION FARINGEA","SECRECION VAGINAL","SECRECION DE HERIDA"],loadingValidar:!1,loadingGuardar:!1}},methods:{addDateNow:function(){return Moment(new Date(this.createdAt)).format("YYYY-MM-DD")},addTimeNow:function(e){return Moment(new Date(this.createdAt)).format("HH:mm")},searchPreviousResul:function(e){var a=this;return i(o.a.mark((function t(){var r;return o.a.wrap((function(t){for(;;)switch(t.prev=t.next){case 0:if(r=e.IdPrueba,null!=e.clave_p){t.next=3;break}return t.abrupt("return",!0);case 3:if(null==e.previos_res){t.next=5;break}return t.abrupt("return",!0);case 5:if(!e.in_sync){t.next=7;break}return t.abrupt("return",!0);case 7:a.streamVal.total+=1,axios.get("/laboratorio/pruebas/resultados-previos?IdPrueba=".concat(r,"&clave_p=").concat(e.clave_p),{cancelToken:a.streamVal.cancelToken.token}).then((function(t){var r=t.data;e.in_sync=!0,e.previos_res=r.respuesta,a.streamVal.loaded+=1}));case 9:case"end":return t.stop()}}),t)})))()},saveExamen:function(e){var a=this;this.loadingGuardar=!0;var t=this.$store.getters.GET_USER_ID;axios.post("/api/laboratorio/examen/completar",{examen:e,IdEmpleado:t}).then((function(e){var t=e.data;"200"==t.status?Toast.fire({icon:"success",title:t.message}):a.swalMessage(t.message)})).catch((function(e){e.response?(Toast.fire({icon:"error",title:e.response.data.message}),422==e.response.status?a.errors=e.response.data.errors:a.close()):a.verificarConexion(e)})).finally((function(){a.loadingGuardar=!1}))},validar:function(e){var a=this,t=this.$store.getters.GET_USER_ID;Swal.fire({title:"Estas seguro?",text:"Una vez validado no se podran modificar los resultados de este examen!",icon:"warning",showCancelButton:!0,confirmButtonColor:"#3085d6",cancelButtonColor:"#d33",confirmButtonText:"Si, validar examen!",cancelButtonText:"Cancelar"}).then((function(r){r.isConfirmed&&(a.loadingValidar=!0,a.loadingGuardar=!0,axios.post("/api/laboratorio/examen/completar",{examen:e,IdEmpleado:t}).then((function(r){var o=r.data;"200"==o.status?axios.post("/api/laboratorio/orden/examen/validar/".concat(e.IdExamen),{IdEmpleado:t}).then((function(e){var t=e.data;"200"==t.status?(Toast.fire({icon:"success",title:t.message}),a.$emit("update:action","valido")):a.swalMessage(t.message)})).catch((function(e){e.response?(Toast.fire({icon:"error",title:e.response.data.message}),422==e.response.status?a.errors=e.response.data.errors:a.close()):a.verificarConexion(e)})).finally((function(){a.loadingValidar=!1})):a.swalMessage(o.message)})).catch((function(e){e.response?(Toast.fire({icon:"error",title:e.response.data.message}),422==e.response.status?a.errors=e.response.data.errors:a.close()):a.verificarConexion(e)})).finally((function(){a.loadingGuardar=!1})))}))},saveExamenAsync:function(e){var a=this;return i(o.a.mark((function t(){var r,n;return o.a.wrap((function(t){for(;;)switch(t.prev=t.next){case 0:r=!1,a.loadingGuardar=!0,n=a.$store.getters.GET_USER_ID,axios.post("/api/laboratorio/examen/completar",{examen:e,IdEmpleado:n,IdOrdenLaboratorio:a.IdOrdenLaboratorio}).then((function(e){var t=e.data;"200"==t.status?r=!0:a.swalMessage(t.message)})).catch((function(e){e.response?(Toast.fire({icon:"error",title:e.response.data.message}),422==e.response.status?a.errors=e.response.data.errors:a.close()):a.verificarConexion(e)})).finally((function(){return a.loadingGuardar=!1,r}));case 4:case"end":return t.stop()}}),t)})))()},verificar:function(e){var a=this;return i(o.a.mark((function t(){var r;return o.a.wrap((function(t){for(;;)switch(t.prev=t.next){case 0:return r=a.$store.getters.GET_USER_ID,t.next=3,a.saveExamenAsync(e);case 3:a.loadingGuardar=!0,axios.post("/api/laboratorio/orden/examen/verificar/".concat(e.IdExamen),{IdEmpleado:r}).then((function(e){var t=e.data;"200"==t.status?(Toast.fire({icon:"success",title:t.message}),a.$emit("update:action","valido")):a.swalMessage(t.message)})).catch((function(e){e.response?(Toast.fire({icon:"error",title:e.response.data.message}),422==e.response.status?a.errors=e.response.data.errors:a.close()):a.verificarConexion(e)})).finally((function(){a.loadingValidar=!1}));case 5:case"end":return t.stop()}}),t)})))()},getValorReferencial:function(e){switch(e.TipoValorReferencial){case"rango":return"".concat(e.MinimoValorReferencial," A ").concat(e.MaximoValorReferencial);case"menorQue":return"< ".concat(e.MaximoValorReferencial);case"mayorQue":return"".concat(e.MinimoValorReferencial," <");default:return""}},checkInput:function(e){var a=this,t="",r=e.TieneValorReferencial,o=e.TipoValorReferencial,n=e.TipoCampo,i=e.Resultado,s=e.MinimoValorReferencial,l=e.MaximoValorReferencial,c=e.tiene_val_ref_det,d=null;return e.parentvalrefdet&&(d=e.parentvalrefdet.val_ref_det),r&&i&&"number"===n&&i.length>0&&(t=this.switchInput(o,i,s,l)),c&&this.checkParentRef(e)&&i&&"number"===n&&i.length>0&&this.Paciente.categoria&&d.every((function(e){return e.id===a.Paciente.categoria?(t=a.switchInput(e.tipo,i,e.min,e.max),!1):e.id!==a.Paciente.sexo||(t=a.switchInput(e.tipo,i,e.min,e.max),!1)})),t},switchInput:function(e,a,t,r){var o="";switch(e){case"rango":parseFloat(a)<parseFloat(t)&&(o="indigo--text"),parseFloat(a)>parseFloat(r)&&(o="red--text");break;case"menorQue":parseFloat(a)>=parseFloat(r)&&(o="red--text");break;case"mayorQue":parseFloat(a)<=parseFloat(t)&&(o="indigo--text");break;default:o=""}return o},checkParentRef:function(e){var a=!1;return e.parentvalrefdet&&e.parentvalrefdet.val_ref_det&&(a=!0),a},swalMessage:function(e){var a=arguments.length>1&&void 0!==arguments[1]?arguments[1]:"Advertencia!",t=arguments.length>2&&void 0!==arguments[2]?arguments[2]:"warning";Swal.fire({title:a,text:e,icon:t,confirmButtonText:"Ok"})},deshabilitarInput:function(e,a){var t=!1;return t=null!=a.empleado_valido,this.cargos("Respons.Laboratorio")&&(t=!1),t},formatearFechaHora:function(e){var a=e.FechaValidacion,t=e.HoraValidacion;return"".concat(a," ").concat(t.slice(0,8))},verificarConexion:function(e){var a=this.$store.getters.GET_USER_ID;-1!==JSON.stringify(e).indexOf("Network Error")&&(this.swalMessage("El sistema no pudo comunicarse con el servidor","Error de conexion","error"),this.$store.dispatch("STORE_LOG",{accion:"error-conexion",tabla:null,id_referencia:null,detalle:{FechaHoraEvento:Moment().format("Y-M-D HH:mm:ss"),detalles:e},id_empleado:a}))}}},l=(t("gi82"),t("KHd+")),c=Object(l.a)(s,(function(){var e=this,a=e.$createElement,t=e._self._c||a;return t("div",{staticClass:"row"},e._l(e.examenes,(function(a,r){return t("div",{key:r,class:a.pruebas.divide().length>1?"col-12":"col-6"},[t("v-card",{key:r,staticClass:"mb-4",attrs:{elevation:"0",outlined:""}},[t("v-card-title",[e._v(e._s(a.Descripcion)+" ")]),e._v(" "),t("v-card-title",[t("v-row",[t("v-col",{attrs:{cols:"auto"}},[t("v-text-field",{attrs:{disabled:e.deshabilitarInput(a.HoraTomaPrueba,a),name:"txtFecha",label:"FECHA DE TOMA DE MUESTRA","hide-details":"",dense:"",outlined:"",type:"date","append-outer-icon":"mdi-google-downasaur"},on:{"click:append-outer":function(){a.FechaTomaPrueba=e.addDateNow()}},model:{value:a.FechaTomaPrueba,callback:function(t){e.$set(a,"FechaTomaPrueba",t)},expression:"subexamen.FechaTomaPrueba"}})],1),e._v(" "),t("v-col",{attrs:{cols:"auto"}},[t("div",{staticStyle:{width:"15rem"}},[t("v-text-field",{attrs:{type:"time",outlined:"","hide-details":"",dense:"",disabled:e.deshabilitarInput(a.HoraTomaPrueba,a),label:"HORA DE TOMA DE MUESTRA","append-outer-icon":"mdi-google-downasaur"},on:{"click:append-outer":function(t){a.HoraTomaPrueba=e.addTimeNow()}},model:{value:a.HoraTomaPrueba,callback:function(t){e.$set(a,"HoraTomaPrueba",t)},expression:"subexamen.HoraTomaPrueba"}})],1)]),e._v(" "),t("v-col",{attrs:{cols:"auto"}},[t("v-autocomplete",{attrs:{dense:"","hide-details":"",outlined:"",disabled:e.deshabilitarInput(a.TipoMuestra,a),label:"TIPO DE MUESTRA",items:e.tiposMuestras,"auto-select-first":""},model:{value:a.TipoMuestra,callback:function(t){e.$set(a,"TipoMuestra",t)},expression:"subexamen.TipoMuestra"}})],1)],1)],1),e._v(" "),t("v-card-text",[t("table",{attrs:{width:"100%"}},[t("tr",e._l(a.pruebas.divide(),(function(r,o){return t("td",{key:o},[t("table",{attrs:{width:"100%"}},[t("thead",[t("tr",[t("th",{staticClass:"text-left"},[e._v("Descripción")]),e._v(" "),t("th",{staticClass:"text-left"},[e._v("Resultado")]),e._v(" "),10124==a.clave_e?t("th",{staticClass:"text-left",attrs:{width:"15%"}},[e._v("\n                      MIC\n                    ")]):e._e(),e._v(" "),t("th",{staticClass:"text-left"},[e._v("Resul. Previos")]),e._v(" "),t("th",{staticClass:"text-left"},[e._v("Val. Refer.")])])]),e._v(" "),t("tbody",e._l(r,(function(r,o){return t("tr",{key:o,class:e.checkInput(r)},[t("td",[t("div",{staticClass:"text-wrap",staticStyle:{width:"6rem","font-size":"0.7rem"}},[e._v("\n                        "+e._s(r.Descripcion)+"\n                      ")])]),e._v(" "),t("td",["number"==r.TipoCampo?t("v-text-field",{attrs:{type:"number",disabled:e.deshabilitarInput(r.Resultado,a),rules:[function(e){return!!e||"requerido."}]},model:{value:r.Resultado,callback:function(a){e.$set(r,"Resultado",a)},expression:"input.Resultado"}}):e._e(),e._v(" "),"string"==r.TipoCampo?t("v-text-field",{attrs:{type:"text",disabled:e.deshabilitarInput(r.Resultado,a),rules:[function(e){return!!e||"requerido."}]},model:{value:r.Resultado,callback:function(a){e.$set(r,"Resultado",a)},expression:"input.Resultado"}}):e._e(),e._v(" "),"combo"==r.TipoCampo?t("select",{directives:[{name:"model",rawName:"v-model",value:r.Resultado,expression:"input.Resultado"}],staticClass:"custom-select",attrs:{disabled:e.deshabilitarInput(r.Resultado,a)},on:{change:function(a){var t=Array.prototype.filter.call(a.target.options,(function(e){return e.selected})).map((function(e){return"_value"in e?e._value:e.value}));e.$set(r,"Resultado",a.target.multiple?t:t[0])}}},[t("option",{attrs:{selected:"",value:""}},[e._v("\n                          Seleccione resultado...\n                        ")]),e._v(" "),e._l(r.DatosCombo,(function(a,r){return t("option",{key:r},[e._v("\n                          "+e._s(a)+"\n                        ")])}))],2):e._e(),e._v(" "),"text"==r.TipoCampo?t("textarea",{directives:[{name:"model",rawName:"v-model",value:r.Resultado,expression:"input.Resultado"}],staticClass:"form-control",attrs:{rows:"6",disabled:e.deshabilitarInput(r.Resultado,a),placeholder:"Ingrese resultado",required:""},domProps:{value:r.Resultado},on:{input:function(a){a.target.composing||e.$set(r,"Resultado",a.target.value)}}}):e._e()],1),e._v(" "),10124==a.clave_e?t("td",[t("input",{directives:[{name:"model",rawName:"v-model",value:r.adicional,expression:"input.adicional"}],staticClass:"form-control",attrs:{type:"text"},domProps:{value:r.adicional},on:{input:function(a){a.target.composing||e.$set(r,"adicional",a.target.value)}}})]):e._e(),e._v(" "),r.in_sync?t("td",[e._v("\n                      "+e._s(r.previos_res)+"\n                    ")]):t("td",[t("v-btn",{attrs:{tabindex:"-100",icon:""},on:{click:function(a){return e.searchPreviousResul(r)}}},[t("v-icon",[e._v("mdi-eye-off")])],1)],1),e._v(" "),t("td",[t("div",{staticStyle:{"font-size":"0.7rem"}},[r.TieneValorReferencial?t("div",[e._v("\n                          "+e._s(e.getValorReferencial(r))+"\n                        ")]):e._e(),e._v(" "),e.checkParentRef(r)?t("ul",{attrs:{type:"”A”"}},e._l(r.parentvalrefdet.val_ref_det,(function(a,r){return t("li",{key:r,domProps:{textContent:e._s(e.formatRefDet(a))}})})),0):e._e()])])])})),0)])])})),0)])]),e._v(" "),t("v-card-actions",[t("textarea",{directives:[{name:"model",rawName:"v-model",value:a.Comentarios,expression:"subexamen.Comentarios"}],staticClass:"form-control",attrs:{rows:"4",disabled:e.deshabilitarInput(a.Comentarios,a),placeholder:"Comentario"},domProps:{value:a.Comentarios},on:{input:function(t){t.target.composing||e.$set(a,"Comentarios",t.target.value)}}})]),e._v(" "),t("v-card-actions",{staticClass:"my-0 py-0"},[t("v-chip",{staticClass:"ma-2",attrs:{color:null===a.empleado_valido?"error":"green darken-3",outlined:"",label:""}},[t("v-icon",{attrs:{left:""}},[e._v("\n            "+e._s(null===a.empleado_valido?"mdi-close-octagon-outline":"mdi-book-check-outline")+"\n          ")]),e._v("\n          "+e._s(null===a.empleado_valido?"Validacion pendiente":"Validado por: "+a.empleado_valido.ApellidoPaterno+" "+a.empleado_valido.ApellidoMaterno+" "+a.empleado_valido.Nombres+" ")+"\n        ")],1),e._v(" "),t("v-spacer"),e._v(" "),null===a.empleado_valido&&e.verificarInputsExamen(a)?t("v-btn",{staticClass:"mr-2",attrs:{color:"primary",disabled:e.loadingGuardar,loading:e.loadingGuardar},on:{click:function(t){return e.saveExamen(a)}}},[e._v("\n          Guardar\n        ")]):e._e(),e._v(" "),e.cargos("Validar resultados (Laboratorio)")&&null===a.empleado_valido&&e.verificarInputsExamen(a)?t("v-btn",{staticClass:"white--text mr-2",attrs:{color:"success",outlined:"",loading:e.loadingValidar,title:"Verifica que el resultado es correcto"},on:{click:function(t){return e.validar(a)}}},[e._v("Validar")]):e._e(),e._v(" "),e.cargos("Verificar resultados (Laboratorio)")&&e.verificarInputsExamen(a)&&null===a.empleado_verifico?t("v-btn",{staticClass:"white--text mr-2",attrs:{color:"primary",outlined:"",loading:e.loadingValidar,title:"Verifica que el resultado es correcto"},on:{click:function(t){return e.verificar(a)}}},[e._v("Verificar")]):e._e()],1),e._v(" "),null!=a.FechaValidacion||null!=a.FechaVerificacion?t("v-card-actions",{staticClass:"my-0 py-0"},[null!=a.FechaValidacion?t("v-chip",{staticClass:"ma-2",attrs:{color:"green darken-3",outlined:"",label:""}},[e._v("\n          "+e._s("Fecha y hora de validación: "+e.formatearFechaHora(a))+"\n        ")]):e._e()],1):e._e(),e._v(" "),a.FechaVerificacion?t("v-card-actions",{staticClass:"my-0 py-0"},[t("v-chip",{staticClass:"ma-2",attrs:{color:null===a.empleado_verifico?"error":"indigo darken-3",outlined:"",label:""}},[t("v-icon",{attrs:{left:""}},[e._v("\n            "+e._s(null===a.empleado_verifico?"mdi-close-octagon-outline":"mdi-book-check-outline")+"\n          ")]),e._v("\n          "+e._s(null===a.empleado_verifico?"Verificacion pendiente":"Verificado por: "+a.empleado_verifico.ApellidoPaterno+" "+a.empleado_verifico.ApellidoMaterno+" "+a.empleado_verifico.Nombres+" ")+"\n        ")],1)],1):e._e(),e._v(" "),a.FechaVerificacion?t("v-card-actions",{staticClass:"my-0 py-0"},[a.FechaVerificacion?t("v-chip",{staticClass:"ma-2",attrs:{color:"indigo darken-3",outlined:"",label:""}},[e._v("\n          "+e._s("Fecha y hora de verificacion: "+a.FechaVerificacion)+"\n        ")]):e._e()],1):e._e()],1)],1)})),0)}),[],!1,null,"0bc4456c",null);a.default=c.exports},nqCk:function(e,a,t){(e.exports=t("I1BE")(!1)).push([e.i,"table>tr>td[data-v-0bc4456c]{display:table-cell;vertical-align:top}",""])}}]);
>>>>>>> dd5bc16798fd3903b84a947cb61bcab772fd2d92
