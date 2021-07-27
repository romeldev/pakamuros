(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[12],{

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/recursosGenerales/ModalAtencionByPaciente.vue?vue&type=script&lang=js&":
/*!***********************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/recursosGenerales/ModalAtencionByPaciente.vue?vue&type=script&lang=js& ***!
  \***********************************************************************************************************************************************************************************************/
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
//
//
//
//
//
//
//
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
    showModal: {
      type: Boolean,
      "default": false,
      required: true
    },
    urlSearchPac: {
      type: String,
      "default": "/api/oxigeno/buscar/atenciones-covid",
      required: false
    },
    "return": {
      type: Object / Array,
      required: true
    }
  },
  data: function data() {
    return {
      page: 1,
      totalPages: 0,
      loading: false,
      pageSize: 6,
      pageSizes: [3, 6, 9],
      items: [],
      headers: [],
      footerProps: [],
      tipBusSelecPac: {},
      tiposBusquedasPac: [],
      paramBusPac: "",
      reglaNull: [],
      errors: []
    };
  },
  watch: {
    showModal: function showModal(val) {
      if (val == true) {
        this.paramBusPac = "";
        this.tipBusSelecPac = {
          id: "ApeNom",
          nombre: "Apellidos y Nombres"
        };
      }
    }
  },
  mounted: function mounted() {
    // Combo
    this.tiposBusquedasPac = [{
      id: "IdAtencion",
      nombre: "N° Cuenta"
    }, {
      id: "NroHistoriaClinica",
      nombre: "Historia Clínica"
    }, {
      id: "NroDocumento",
      nombre: "N° Documento"
    }, {
      id: "ApeNom",
      nombre: "Apellidos y nombres"
    }]; // Opcion seleccionada del combo

    this.tipBusSelecPac = {
      id: "ApeNom",
      nombre: "Apellidos y Nombres"
    }; // Tabla

    this.headers = [{
      text: "N° Cuenta",
      value: "IdAtencion",
      sortable: false
    }, {
      text: "N° Documento",
      value: "NroDocumento",
      sortable: false
    }, {
      text: "Apellidos y Nombres",
      value: "ApellidosNombres",
      sortable: false
    }, {
      text: "N° Historia",
      value: "NroHistoriaClinica"
    }, {
      text: "Servicio",
      value: "Servicio",
      sortable: false
    }, {
      text: "Estado",
      value: "Estado",
      sortable: false
    }, {
      text: "Fecha",
      value: "Fecha",
      sortable: false
    }, {
      text: "",
      value: "actions",
      sortable: false
    }];
    this.footerProps = {
      "disable-items-per-page": true
    };
  },
  methods: {
    initialForm: function initialForm() {
      this.page = 1;
      this.totalPages = 0;
      this.items = [];
    },
    search: function search() {
      var _this = this;

      this.loading = true;
      this.items = [];
      axios.post("/api/oxigeno/buscar/atenciones-covid", {
        tipo: this.tipBusSelecPac.id,
        parametro: this.paramBusPac,
        page: this.page,
        pagesize: this.pageSize
      }).then(function (_ref) {
        var data = _ref.data;
        _this.items = data.resultado.data;
        _this.totalPages = data.resultado.last_page;
      })["catch"](function (error) {
        if (error.response) {
          if (error.response.status === 401) {}
        } else if (error.request) {// console.log(error.request);
        } else {// console.log("Error", error.message);
          } // console.log(error.config);

      })["finally"](function () {
        _this.loading = false;
      });
    },
    handlePageChange: function handlePageChange(value) {
      this.page = value;
      this.search();
    },
    handlePageSizeChange: function handlePageSizeChange(size) {
      this.pageSize = size;
      this.page = 1;
      this.search();
    },
    addItem: function addItem(item) {
      this.$emit("update:return", item);
      this.close();
    },
    close: function close() {
      this.$emit("update:showModal", false);
      this.initialForm();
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
    }
  }
});

/***/ }),

/***/ "./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/recursosGenerales/ModalAtencionByPaciente.vue?vue&type=template&id=5287d1f8&":
/*!***************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/vue-loader/lib/loaders/templateLoader.js??vue-loader-options!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/recursosGenerales/ModalAtencionByPaciente.vue?vue&type=template&id=5287d1f8& ***!
  \***************************************************************************************************************************************************************************************************************************************/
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
    "v-row",
    { attrs: { justify: "center" } },
    [
      _c(
        "v-dialog",
        {
          attrs: { persistent: "", "max-width": "70vw" },
          model: {
            value: _vm.showModal,
            callback: function($$v) {
              _vm.showModal = $$v
            },
            expression: "showModal"
          }
        },
        [
          _c(
            "v-card",
            [
              _c("v-card-title", [_c("h6", [_vm._v("Buscar paciente")])]),
              _vm._v(" "),
              _c(
                "v-card-text",
                { staticClass: "pb-0" },
                [
                  _c(
                    "v-row",
                    [
                      _c(
                        "v-col",
                        { staticClass: "py-0", attrs: { cols: "5" } },
                        [
                          _c("v-select", {
                            staticClass: "pr-4",
                            attrs: {
                              dense: "",
                              filled: "",
                              label: "Tip. Busq. Paciente",
                              items: _vm.tiposBusquedasPac,
                              "item-value": "id",
                              "item-text": "nombre",
                              "persistent-hint": "",
                              "return-object": ""
                            },
                            model: {
                              value: _vm.tipBusSelecPac,
                              callback: function($$v) {
                                _vm.tipBusSelecPac = $$v
                              },
                              expression: "tipBusSelecPac"
                            }
                          })
                        ],
                        1
                      ),
                      _vm._v(" "),
                      _c(
                        "v-col",
                        { staticClass: "py-0", attrs: { cols: "5" } },
                        [
                          _c("v-text-field", {
                            ref: "paciente_input_buscar",
                            attrs: {
                              "error-messages": _vm.errors.IdPaciente,
                              rules: _vm.reglaNull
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
                                return _vm.search()
                              }
                            },
                            model: {
                              value: _vm.paramBusPac,
                              callback: function($$v) {
                                _vm.paramBusPac = $$v
                              },
                              expression: "paramBusPac"
                            }
                          })
                        ],
                        1
                      ),
                      _vm._v(" "),
                      _c(
                        "v-col",
                        { attrs: { cols: "2" } },
                        [
                          _c(
                            "v-btn",
                            {
                              staticClass: "align-content-end",
                              attrs: { color: "primary", block: "", dark: "" },
                              on: {
                                click: function($event) {
                                  return _vm.search()
                                }
                              }
                            },
                            [_c("span", { staticClass: "fa fa-search" })]
                          )
                        ],
                        1
                      )
                    ],
                    1
                  ),
                  _vm._v(" "),
                  _c("v-data-table", {
                    staticClass: "elevation-1",
                    attrs: {
                      headers: _vm.headers,
                      items: _vm.items,
                      loading: _vm.loading,
                      "loading-text": "Consultando pacientes...",
                      "disable-pagination": "",
                      "hide-default-footer": true
                    },
                    scopedSlots: _vm._u([
                      {
                        key: "item.Estado",
                        fn: function(ref) {
                          var item = ref.item
                          return [
                            _c("v-chip", {
                              attrs: {
                                label: "",
                                "x-small": "",
                                color:
                                  item.Estado === "Registrado" ? "" : "error"
                              },
                              domProps: { textContent: _vm._s(item.Estado) }
                            })
                          ]
                        }
                      },
                      {
                        key: "item.actions",
                        fn: function(ref) {
                          var item = ref.item
                          return [
                            _c(
                              "v-btn",
                              {
                                attrs: {
                                  color: "primary",
                                  fab: "",
                                  disabled: item.Estado != "Registrado",
                                  "x-small": ""
                                },
                                on: {
                                  click: function($event) {
                                    return _vm.addItem(item)
                                  }
                                }
                              },
                              [_c("v-icon", [_vm._v("mdi-plus")])],
                              1
                            )
                          ]
                        }
                      }
                    ])
                  }),
                  _vm._v(" "),
                  _c(
                    "v-row",
                    [
                      _c(
                        "v-col",
                        { attrs: { cols: "4", sm: "3" } },
                        [
                          _c("v-select", {
                            attrs: {
                              items: _vm.pageSizes,
                              label: "Elementos por página"
                            },
                            on: { change: _vm.handlePageSizeChange },
                            model: {
                              value: _vm.pageSize,
                              callback: function($$v) {
                                _vm.pageSize = $$v
                              },
                              expression: "pageSize"
                            }
                          })
                        ],
                        1
                      ),
                      _vm._v(" "),
                      _c(
                        "v-col",
                        { attrs: { cols: "12", sm: "9" } },
                        [
                          _c("v-pagination", {
                            staticClass: "align-content-end",
                            attrs: {
                              length: _vm.totalPages,
                              "total-visible": "7",
                              "next-icon": "mdi-menu-right",
                              "prev-icon": "mdi-menu-left"
                            },
                            on: { input: _vm.handlePageChange },
                            model: {
                              value: _vm.page,
                              callback: function($$v) {
                                _vm.page = $$v
                              },
                              expression: "page"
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
                      attrs: { color: "blue darken-1", text: "" },
                      on: {
                        click: function($event) {
                          return _vm.close()
                        }
                      }
                    },
                    [_vm._v(" Cerrar")]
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
    ],
    1
  )
}
var staticRenderFns = []
render._withStripped = true



/***/ }),

/***/ "./resources/js/views/recursosGenerales/ModalAtencionByPaciente.vue":
/*!**************************************************************************!*\
  !*** ./resources/js/views/recursosGenerales/ModalAtencionByPaciente.vue ***!
  \**************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _ModalAtencionByPaciente_vue_vue_type_template_id_5287d1f8___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./ModalAtencionByPaciente.vue?vue&type=template&id=5287d1f8& */ "./resources/js/views/recursosGenerales/ModalAtencionByPaciente.vue?vue&type=template&id=5287d1f8&");
/* harmony import */ var _ModalAtencionByPaciente_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./ModalAtencionByPaciente.vue?vue&type=script&lang=js& */ "./resources/js/views/recursosGenerales/ModalAtencionByPaciente.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");





/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__["default"])(
  _ModalAtencionByPaciente_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _ModalAtencionByPaciente_vue_vue_type_template_id_5287d1f8___WEBPACK_IMPORTED_MODULE_0__["render"],
  _ModalAtencionByPaciente_vue_vue_type_template_id_5287d1f8___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  null,
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/views/recursosGenerales/ModalAtencionByPaciente.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/views/recursosGenerales/ModalAtencionByPaciente.vue?vue&type=script&lang=js&":
/*!***************************************************************************************************!*\
  !*** ./resources/js/views/recursosGenerales/ModalAtencionByPaciente.vue?vue&type=script&lang=js& ***!
  \***************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_ModalAtencionByPaciente_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/babel-loader/lib??ref--4-0!../../../../node_modules/vue-loader/lib??vue-loader-options!./ModalAtencionByPaciente.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/recursosGenerales/ModalAtencionByPaciente.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_ModalAtencionByPaciente_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/views/recursosGenerales/ModalAtencionByPaciente.vue?vue&type=template&id=5287d1f8&":
/*!*********************************************************************************************************!*\
  !*** ./resources/js/views/recursosGenerales/ModalAtencionByPaciente.vue?vue&type=template&id=5287d1f8& ***!
  \*********************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vue_loader_lib_index_js_vue_loader_options_ModalAtencionByPaciente_vue_vue_type_template_id_5287d1f8___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??vue-loader-options!../../../../node_modules/vue-loader/lib??vue-loader-options!./ModalAtencionByPaciente.vue?vue&type=template&id=5287d1f8& */ "./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/recursosGenerales/ModalAtencionByPaciente.vue?vue&type=template&id=5287d1f8&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vue_loader_lib_index_js_vue_loader_options_ModalAtencionByPaciente_vue_vue_type_template_id_5287d1f8___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vue_loader_lib_index_js_vue_loader_options_ModalAtencionByPaciente_vue_vue_type_template_id_5287d1f8___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ })

}]);