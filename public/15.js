<<<<<<< HEAD
<<<<<<< HEAD
<<<<<<< HEAD
(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[15],{

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/ModalAtencionesRed.vue?vue&type=script&lang=js&":
/*!*******************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/oxigeno/produccion/ModalAtencionesRed.vue?vue&type=script&lang=js& ***!
  \*******************************************************************************************************************************************************************************************/
=======
(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[15],{

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionDetalles.vue?vue&type=script&lang=js&":
/*!*********************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/oxigeno/produccion/PrescripcionDetalles.vue?vue&type=script&lang=js& ***!
  \*********************************************************************************************************************************************************************************************/
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  props: {
<<<<<<< HEAD
    showModal: {
      type: Boolean,
      "default": false
    },
    "return": {
=======
    dialog: {
      type: Boolean,
      "default": false
    },
    prescripcion: {
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
      type: Object / Array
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
<<<<<<< HEAD
      tipBusSelecPac: {},
      tiposBusquedasPac: [],
      paramBusPac: "",
=======
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
      reglaNull: [],
      errors: []
    };
  },
<<<<<<< HEAD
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
    }];
    // Opcion seleccionada del combo
    this.tipBusSelecPac = {
      id: "ApeNom",
      nombre: "Apellidos y Nombres"
    };
    // Tabla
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
=======
  computed: {
    dialogState: {
      get: function get() {
        if (this.dialog) {
          this.search();
        }
        return this.dialog;
      },
      set: function set(val) {
        this.$emit("update:dialog", val);
      }
    }
  },
  watch: {
    showModal: function showModal(val) {
      if (val == true) {}
    }
  },
  mounted: function mounted() {
    // Tabla
    this.headers = [{
      text: "N° Cuenta",
      value: "id_atencion",
      sortable: false
    }, {
      text: "Receta",
      value: "receta",
      sortable: false
    }, {
      text: "Paciente",
      value: "Paciente",
      sortable: false
    }, {
      text: "Flujo",
      value: "cantidad",
      sortable: false
    }, {
      text: "Consumo",
      value: "total",
      sortable: false
    }, {
      text: "Apertura",
      value: "fecha_apertura",
      sortable: false
    }, {
      text: "Ultimo calc.",
      value: "fecha_last_cal",
      sortable: false
    }, {
      text: "Cierre",
      value: "fecha_cierre",
      sortable: false
    }, {
      text: "Estado",
      value: "estado",
      sortable: false
    }, {
      text: "Contenedores",
      value: "contenedores",
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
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
<<<<<<< HEAD
      axios.post("/api/oxigeno/buscar/atenciones", {
        tipo: this.tipBusSelecPac.id,
        parametro: this.paramBusPac,
=======
      axios.post("/api/oxigeno/prescripciones/detalles", {
        id_atencion: this.prescripcion.id_atencion,
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
        page: this.page,
        pagesize: this.pageSize
      }).then(function (_ref) {
        var data = _ref.data;
        _this.items = data.resultado.data;
        _this.totalPages = data.resultado.last_page;
      })["catch"](function (error) {
        if (error.response) {
          if (error.response.status === 401) {}
        } else if (error.request) {
          // console.log(error.request);
        } else {
          // console.log("Error", error.message);
        }
        // console.log(error.config);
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
<<<<<<< HEAD
    addItem: function addItem(item) {
      this.$emit("update:return", item);
      this.close();
    },
    close: function close() {
      this.$emit("update:showModal", false);
=======
    close: function close() {
      this.$emit("update:dialog", false);
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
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

<<<<<<< HEAD
/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/ModalAtencionesRed.vue?vue&type=template&id=23fb798a&":
/*!*****************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/oxigeno/produccion/ModalAtencionesRed.vue?vue&type=template&id=23fb798a& ***!
  \*****************************************************************************************************************************************************************************************************************************************************************/
=======
/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionDetalles.vue?vue&type=template&id=1818a326&":
/*!*******************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/oxigeno/produccion/PrescripcionDetalles.vue?vue&type=template&id=1818a326& ***!
  \*******************************************************************************************************************************************************************************************************************************************************************/
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "render", function() { return render; });
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return staticRenderFns; });
var render = function render() {
  var _vm = this,
    _c = _vm._self._c;
  return _c("v-row", {
    attrs: {
      justify: "center"
    }
  }, [_c("v-dialog", {
    attrs: {
      persistent: "",
<<<<<<< HEAD
      width: "75rem"
    },
    model: {
      value: _vm.showModal,
      callback: function callback($$v) {
        _vm.showModal = $$v;
      },
      expression: "showModal"
    }
  }, [_c("v-card", [_c("v-card-title", [_c("h6", [_vm._v("Buscar paciente")])]), _vm._v(" "), _c("v-card-text", {
    staticClass: "pb-0"
  }, [_c("v-row", [_c("v-col", {
    staticClass: "py-0",
    attrs: {
      cols: "5"
    }
  }, [_c("v-select", {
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
      callback: function callback($$v) {
        _vm.tipBusSelecPac = $$v;
      },
      expression: "tipBusSelecPac"
    }
  })], 1), _vm._v(" "), _c("v-col", {
    staticClass: "py-0",
    attrs: {
      cols: "5"
    }
  }, [_c("v-text-field", {
    ref: "paciente_input_buscar",
    attrs: {
      "error-messages": _vm.errors.IdPaciente,
      rules: _vm.reglaNull
    },
    on: {
      keyup: function keyup($event) {
        if (!$event.type.indexOf("key") && _vm._k($event.keyCode, "enter", 13, $event.key, "Enter")) return null;
        return _vm.search();
      }
    },
    model: {
      value: _vm.paramBusPac,
      callback: function callback($$v) {
        _vm.paramBusPac = $$v;
      },
      expression: "paramBusPac"
    }
  })], 1), _vm._v(" "), _c("v-col", {
    attrs: {
      cols: "2"
    }
  }, [_c("v-btn", {
    staticClass: "align-content-end",
    attrs: {
      color: "primary",
      block: "",
      dark: ""
    },
    on: {
      click: function click($event) {
        return _vm.search();
      }
    }
  }, [_c("span", {
    staticClass: "fa fa-search"
  })])], 1)], 1), _vm._v(" "), _c("v-data-table", {
=======
      "max-width": "100vw"
    },
    model: {
      value: _vm.dialogState,
      callback: function callback($$v) {
        _vm.dialogState = $$v;
      },
      expression: "dialogState"
    }
  }, [_c("v-card", [_c("v-card-title", [_c("h6", [_vm._v("Detalles de prescripción")])]), _vm._v(" "), _c("v-card-text", {
    staticClass: "pb-0"
  }, [_c("v-data-table", {
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
    staticClass: "elevation-1",
    attrs: {
      headers: _vm.headers,
      items: _vm.items,
      loading: _vm.loading,
<<<<<<< HEAD
      "loading-text": "Consultando pacientes...",
=======
      "loading-text": "Cargando...",
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
      "disable-pagination": "",
      "hide-default-footer": true
    },
    scopedSlots: _vm._u([{
<<<<<<< HEAD
      key: "item.Estado",
      fn: function fn(_ref) {
        var item = _ref.item;
        return [_c("v-chip", {
          attrs: {
            label: "",
            "x-small": "",
            color: item.Estado === "Abierto" ? "success" : "error"
          },
          domProps: {
            textContent: _vm._s(item.Estado)
          }
        })];
      }
    }, {
      key: "item.actions",
      fn: function fn(_ref2) {
        var item = _ref2.item;
        return [_c("v-btn", {
          attrs: {
            color: "primary",
            fab: "",
            disabled: item.Estado != "Abierto",
            "x-small": ""
          },
          on: {
            click: function click($event) {
              return _vm.addItem(item);
            }
          }
        }, [_c("v-icon", [_vm._v("mdi-plus")])], 1)];
=======
      key: "item.cantidad",
      fn: function fn(_ref) {
        var item = _ref.item;
        return [_c("span", [_vm._v(_vm._s("".concat(parseFloat(item.cantidad), " ")) + "L/min")])];
      }
    }, {
      key: "item.total",
      fn: function fn(_ref2) {
        var item = _ref2.item;
        return [_c("span", [_vm._v(_vm._s("".concat(parseFloat(item.total).toFixed(3), " ")) + "m"), _c("sup", [_vm._v("3")])])];
      }
    }, {
      key: "item.estado",
      fn: function fn(_ref3) {
        var item = _ref3.item;
        return [_c("v-chip", {
          attrs: {
            color: item.estado === "Abierto" ? "green" : "",
            "x-small": ""
          }
        }, [_c("b", [_vm._v(_vm._s(item.estado))])])];
      }
    }, {
      key: "item.contenedores",
      fn: function fn(_ref4) {
        var item = _ref4.item;
        return [_c("ul", _vm._l(item.contenedores, function (item, key) {
          return _c("li", {
            key: key
          }, [_vm._v("\n                " + _vm._s("".concat(item.tipo, " - ").concat(item.serie)) + "\n              ")]);
        }), 0)];
      }
    }, {
      key: "item.fecha_apertura",
      fn: function fn(_ref5) {
        var item = _ref5.item;
        return [_c("span", [_vm._v(_vm._s("".concat(item.fecha_apertura, " ").concat(item.hora_apertura)))])];
      }
    }, {
      key: "item.fecha_last_cal",
      fn: function fn(_ref6) {
        var item = _ref6.item;
        return [_c("span", [_vm._v(_vm._s("".concat(item.fecha_last_cal ? item.fecha_last_cal : "", " ").concat(item.hora_last_cal ? item.hora_last_cal : "")))])];
      }
    }, {
      key: "item.fecha_cierre",
      fn: function fn(_ref7) {
        var item = _ref7.item;
        return [_c("span", [_vm._v(_vm._s("".concat(item.fecha_cierre ? item.fecha_cierre : "", " ").concat(item.hora_cierre ? item.hora_cierre : "")))])];
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
      }
    }])
  }), _vm._v(" "), _c("v-row", [_c("v-col", {
    attrs: {
      cols: "4",
      sm: "3"
    }
  }, [_c("v-select", {
    attrs: {
      items: _vm.pageSizes,
      label: "Elementos por página"
    },
    on: {
      change: _vm.handlePageSizeChange
    },
    model: {
      value: _vm.pageSize,
      callback: function callback($$v) {
        _vm.pageSize = $$v;
      },
      expression: "pageSize"
    }
  })], 1), _vm._v(" "), _c("v-col", {
    attrs: {
      cols: "12",
      sm: "9"
    }
  }, [_c("v-pagination", {
    staticClass: "align-content-end",
    attrs: {
      length: _vm.totalPages,
      "total-visible": "7",
      "next-icon": "mdi-menu-right",
      "prev-icon": "mdi-menu-left"
    },
    on: {
      input: _vm.handlePageChange
    },
    model: {
      value: _vm.page,
      callback: function callback($$v) {
        _vm.page = $$v;
      },
      expression: "page"
    }
  })], 1)], 1)], 1), _vm._v(" "), _c("v-card-actions", [_c("v-spacer"), _vm._v(" "), _c("v-btn", {
    attrs: {
      color: "blue darken-1",
      text: ""
    },
    on: {
      click: function click($event) {
        return _vm.close();
      }
    }
  }, [_vm._v(" Cerrar")])], 1)], 1)], 1)], 1);
};
var staticRenderFns = [];
render._withStripped = true;


/***/ }),

<<<<<<< HEAD
/***/ "./resources/js/views/oxigeno/produccion/ModalAtencionesRed.vue":
/*!**********************************************************************!*\
  !*** ./resources/js/views/oxigeno/produccion/ModalAtencionesRed.vue ***!
  \**********************************************************************/
=======
/***/ "./resources/js/views/oxigeno/produccion/PrescripcionDetalles.vue":
/*!************************************************************************!*\
  !*** ./resources/js/views/oxigeno/produccion/PrescripcionDetalles.vue ***!
  \************************************************************************/
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
<<<<<<< HEAD
/* harmony import */ var _ModalAtencionesRed_vue_vue_type_template_id_23fb798a___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./ModalAtencionesRed.vue?vue&type=template&id=23fb798a& */ "./resources/js/views/oxigeno/produccion/ModalAtencionesRed.vue?vue&type=template&id=23fb798a&");
/* harmony import */ var _ModalAtencionesRed_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./ModalAtencionesRed.vue?vue&type=script&lang=js& */ "./resources/js/views/oxigeno/produccion/ModalAtencionesRed.vue?vue&type=script&lang=js&");
=======
/* harmony import */ var _PrescripcionDetalles_vue_vue_type_template_id_1818a326___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./PrescripcionDetalles.vue?vue&type=template&id=1818a326& */ "./resources/js/views/oxigeno/produccion/PrescripcionDetalles.vue?vue&type=template&id=1818a326&");
/* harmony import */ var _PrescripcionDetalles_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./PrescripcionDetalles.vue?vue&type=script&lang=js& */ "./resources/js/views/oxigeno/produccion/PrescripcionDetalles.vue?vue&type=script&lang=js&");
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
/* empty/unused harmony star reexport *//* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ../../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");





/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__["default"])(
<<<<<<< HEAD
  _ModalAtencionesRed_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _ModalAtencionesRed_vue_vue_type_template_id_23fb798a___WEBPACK_IMPORTED_MODULE_0__["render"],
  _ModalAtencionesRed_vue_vue_type_template_id_23fb798a___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
=======
  _PrescripcionDetalles_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _PrescripcionDetalles_vue_vue_type_template_id_1818a326___WEBPACK_IMPORTED_MODULE_0__["render"],
  _PrescripcionDetalles_vue_vue_type_template_id_1818a326___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
  false,
  null,
  null,
  null
  
)

/* hot reload */
if (false) { var api; }
<<<<<<< HEAD
component.options.__file = "resources/js/views/oxigeno/produccion/ModalAtencionesRed.vue"
=======
component.options.__file = "resources/js/views/oxigeno/produccion/PrescripcionDetalles.vue"
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

<<<<<<< HEAD
/***/ "./resources/js/views/oxigeno/produccion/ModalAtencionesRed.vue?vue&type=script&lang=js&":
/*!***********************************************************************************************!*\
  !*** ./resources/js/views/oxigeno/produccion/ModalAtencionesRed.vue?vue&type=script&lang=js& ***!
  \***********************************************************************************************/
=======
/***/ "./resources/js/views/oxigeno/produccion/PrescripcionDetalles.vue?vue&type=script&lang=js&":
/*!*************************************************************************************************!*\
  !*** ./resources/js/views/oxigeno/produccion/PrescripcionDetalles.vue?vue&type=script&lang=js& ***!
  \*************************************************************************************************/
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
<<<<<<< HEAD
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_ModalAtencionesRed_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/babel-loader/lib??ref--4-0!../../../../../node_modules/vue-loader/lib??vue-loader-options!./ModalAtencionesRed.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/ModalAtencionesRed.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_ModalAtencionesRed_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/views/oxigeno/produccion/ModalAtencionesRed.vue?vue&type=template&id=23fb798a&":
/*!*****************************************************************************************************!*\
  !*** ./resources/js/views/oxigeno/produccion/ModalAtencionesRed.vue?vue&type=template&id=23fb798a& ***!
  \*****************************************************************************************************/
=======
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionDetalles_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/babel-loader/lib??ref--4-0!../../../../../node_modules/vue-loader/lib??vue-loader-options!./PrescripcionDetalles.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionDetalles.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionDetalles_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/views/oxigeno/produccion/PrescripcionDetalles.vue?vue&type=template&id=1818a326&":
/*!*******************************************************************************************************!*\
  !*** ./resources/js/views/oxigeno/produccion/PrescripcionDetalles.vue?vue&type=template&id=1818a326& ***!
  \*******************************************************************************************************/
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
<<<<<<< HEAD
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_ModalAtencionesRed_vue_vue_type_template_id_23fb798a___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/babel-loader/lib??ref--4-0!../../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../../../node_modules/vue-loader/lib??vue-loader-options!./ModalAtencionesRed.vue?vue&type=template&id=23fb798a& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/ModalAtencionesRed.vue?vue&type=template&id=23fb798a&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_ModalAtencionesRed_vue_vue_type_template_id_23fb798a___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_ModalAtencionesRed_vue_vue_type_template_id_23fb798a___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });
=======
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionDetalles_vue_vue_type_template_id_1818a326___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/babel-loader/lib??ref--4-0!../../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../../../node_modules/vue-loader/lib??vue-loader-options!./PrescripcionDetalles.vue?vue&type=template&id=1818a326& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionDetalles.vue?vue&type=template&id=1818a326&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionDetalles_vue_vue_type_template_id_1818a326___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionDetalles_vue_vue_type_template_id_1818a326___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594



/***/ })

<<<<<<< HEAD
}]);
=======
(window.webpackJsonp=window.webpackJsonp||[]).push([[15],{pKka:function(e,t,a){"use strict";a.r(t);var s={props:{showModal:{type:Boolean,default:!1},return:{type:Object/Array}},data:function(){return{page:1,totalPages:0,loading:!1,pageSize:6,pageSizes:[3,6,9],items:[],headers:[],footerProps:[],tipBusSelecPac:{},tiposBusquedasPac:[],paramBusPac:"",reglaNull:[],errors:[]}},watch:{showModal:function(e){1==e&&(this.paramBusPac="",this.tipBusSelecPac={id:"ApeNom",nombre:"Apellidos y Nombres"})}},mounted:function(){this.tiposBusquedasPac=[{id:"IdAtencion",nombre:"N° Cuenta"},{id:"NroHistoriaClinica",nombre:"Historia Clínica"},{id:"NroDocumento",nombre:"N° Documento"},{id:"ApeNom",nombre:"Apellidos y nombres"}],this.tipBusSelecPac={id:"ApeNom",nombre:"Apellidos y Nombres"},this.headers=[{text:"N° Cuenta",value:"IdAtencion",sortable:!1},{text:"N° Documento",value:"NroDocumento",sortable:!1},{text:"Apellidos y Nombres",value:"ApellidosNombres",sortable:!1},{text:"N° Historia",value:"NroHistoriaClinica"},{text:"Servicio",value:"Servicio",sortable:!1},{text:"Estado",value:"Estado",sortable:!1},{text:"Fecha",value:"Fecha",sortable:!1},{text:"",value:"actions",sortable:!1}],this.footerProps={"disable-items-per-page":!0}},methods:{initialForm:function(){this.page=1,this.totalPages=0,this.items=[]},search:function(){var e=this;this.loading=!0,this.items=[],axios.post("/api/oxigeno/buscar/atenciones",{tipo:this.tipBusSelecPac.id,parametro:this.paramBusPac,page:this.page,pagesize:this.pageSize}).then((function(t){var a=t.data;e.items=a.resultado.data,e.totalPages=a.resultado.last_page})).catch((function(e){e.response?e.response.status:e.request})).finally((function(){e.loading=!1}))},handlePageChange:function(e){this.page=e,this.search()},handlePageSizeChange:function(e){this.pageSize=e,this.page=1,this.search()},addItem:function(e){this.$emit("update:return",e),this.close()},close:function(){this.$emit("update:showModal",!1),this.initialForm()},swalMessage:function(e){var t=arguments.length>1&&void 0!==arguments[1]?arguments[1]:"Advertencia!",a=arguments.length>2&&void 0!==arguments[2]?arguments[2]:"warning";Swal.fire({title:t,text:e,icon:a,confirmButtonText:"Ok"})}}},i=a("KHd+"),o=Object(i.a)(s,(function(){var e=this,t=e._self._c;return t("v-row",{attrs:{justify:"center"}},[t("v-dialog",{attrs:{persistent:"",width:"75rem"},model:{value:e.showModal,callback:function(t){e.showModal=t},expression:"showModal"}},[t("v-card",[t("v-card-title",[t("h6",[e._v("Buscar paciente")])]),e._v(" "),t("v-card-text",{staticClass:"pb-0"},[t("v-row",[t("v-col",{staticClass:"py-0",attrs:{cols:"5"}},[t("v-select",{staticClass:"pr-4",attrs:{dense:"",filled:"",label:"Tip. Busq. Paciente",items:e.tiposBusquedasPac,"item-value":"id","item-text":"nombre","persistent-hint":"","return-object":""},model:{value:e.tipBusSelecPac,callback:function(t){e.tipBusSelecPac=t},expression:"tipBusSelecPac"}})],1),e._v(" "),t("v-col",{staticClass:"py-0",attrs:{cols:"5"}},[t("v-text-field",{ref:"paciente_input_buscar",attrs:{"error-messages":e.errors.IdPaciente,rules:e.reglaNull},on:{keyup:function(t){return!t.type.indexOf("key")&&e._k(t.keyCode,"enter",13,t.key,"Enter")?null:e.search()}},model:{value:e.paramBusPac,callback:function(t){e.paramBusPac=t},expression:"paramBusPac"}})],1),e._v(" "),t("v-col",{attrs:{cols:"2"}},[t("v-btn",{staticClass:"align-content-end",attrs:{color:"primary",block:"",dark:""},on:{click:function(t){return e.search()}}},[t("span",{staticClass:"fa fa-search"})])],1)],1),e._v(" "),t("v-data-table",{staticClass:"elevation-1",attrs:{headers:e.headers,items:e.items,loading:e.loading,"loading-text":"Consultando pacientes...","disable-pagination":"","hide-default-footer":!0},scopedSlots:e._u([{key:"item.Estado",fn:function(a){var s=a.item;return[t("v-chip",{attrs:{label:"","x-small":"",color:"Abierto"===s.Estado?"success":"error"},domProps:{textContent:e._s(s.Estado)}})]}},{key:"item.actions",fn:function(a){var s=a.item;return[t("v-btn",{attrs:{color:"primary",fab:"",disabled:"Abierto"!=s.Estado,"x-small":""},on:{click:function(t){return e.addItem(s)}}},[t("v-icon",[e._v("mdi-plus")])],1)]}}])}),e._v(" "),t("v-row",[t("v-col",{attrs:{cols:"4",sm:"3"}},[t("v-select",{attrs:{items:e.pageSizes,label:"Elementos por página"},on:{change:e.handlePageSizeChange},model:{value:e.pageSize,callback:function(t){e.pageSize=t},expression:"pageSize"}})],1),e._v(" "),t("v-col",{attrs:{cols:"12",sm:"9"}},[t("v-pagination",{staticClass:"align-content-end",attrs:{length:e.totalPages,"total-visible":"7","next-icon":"mdi-menu-right","prev-icon":"mdi-menu-left"},on:{input:e.handlePageChange},model:{value:e.page,callback:function(t){e.page=t},expression:"page"}})],1)],1)],1),e._v(" "),t("v-card-actions",[t("v-spacer"),e._v(" "),t("v-btn",{attrs:{color:"blue darken-1",text:""},on:{click:function(t){return e.close()}}},[e._v(" Cerrar")])],1)],1)],1)],1)}),[],!1,null,null,null);t.default=o.exports}}]);
>>>>>>> 0b8ac9b8c1b9cb6a306437ae4d88ed14dcd03bd5
=======
}]);
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
=======
(window.webpackJsonp=window.webpackJsonp||[]).push([[15],{pKka:function(e,t,a){"use strict";a.r(t);var s={props:{showModal:{type:Boolean,default:!1},return:{type:Object/Array}},data:function(){return{page:1,totalPages:0,loading:!1,pageSize:6,pageSizes:[3,6,9],items:[],headers:[],footerProps:[],tipBusSelecPac:{},tiposBusquedasPac:[],paramBusPac:"",reglaNull:[],errors:[]}},watch:{showModal:function(e){1==e&&(this.paramBusPac="",this.tipBusSelecPac={id:"ApeNom",nombre:"Apellidos y Nombres"})}},mounted:function(){this.tiposBusquedasPac=[{id:"IdAtencion",nombre:"N° Cuenta"},{id:"NroHistoriaClinica",nombre:"Historia Clínica"},{id:"NroDocumento",nombre:"N° Documento"},{id:"ApeNom",nombre:"Apellidos y nombres"}],this.tipBusSelecPac={id:"ApeNom",nombre:"Apellidos y Nombres"},this.headers=[{text:"N° Cuenta",value:"IdAtencion",sortable:!1},{text:"N° Documento",value:"NroDocumento",sortable:!1},{text:"Apellidos y Nombres",value:"ApellidosNombres",sortable:!1},{text:"N° Historia",value:"NroHistoriaClinica"},{text:"Servicio",value:"Servicio",sortable:!1},{text:"Estado",value:"Estado",sortable:!1},{text:"Fecha",value:"Fecha",sortable:!1},{text:"",value:"actions",sortable:!1}],this.footerProps={"disable-items-per-page":!0}},methods:{initialForm:function(){this.page=1,this.totalPages=0,this.items=[]},search:function(){var e=this;this.loading=!0,this.items=[],axios.post("/api/oxigeno/buscar/atenciones",{tipo:this.tipBusSelecPac.id,parametro:this.paramBusPac,page:this.page,pagesize:this.pageSize}).then((function(t){var a=t.data;e.items=a.resultado.data,e.totalPages=a.resultado.last_page})).catch((function(e){e.response?e.response.status:e.request})).finally((function(){e.loading=!1}))},handlePageChange:function(e){this.page=e,this.search()},handlePageSizeChange:function(e){this.pageSize=e,this.page=1,this.search()},addItem:function(e){this.$emit("update:return",e),this.close()},close:function(){this.$emit("update:showModal",!1),this.initialForm()},swalMessage:function(e){var t=arguments.length>1&&void 0!==arguments[1]?arguments[1]:"Advertencia!",a=arguments.length>2&&void 0!==arguments[2]?arguments[2]:"warning";Swal.fire({title:t,text:e,icon:a,confirmButtonText:"Ok"})}}},i=a("KHd+"),o=Object(i.a)(s,(function(){var e=this,t=e._self._c;return t("v-row",{attrs:{justify:"center"}},[t("v-dialog",{attrs:{persistent:"",width:"75rem"},model:{value:e.showModal,callback:function(t){e.showModal=t},expression:"showModal"}},[t("v-card",[t("v-card-title",[t("h6",[e._v("Buscar paciente")])]),e._v(" "),t("v-card-text",{staticClass:"pb-0"},[t("v-row",[t("v-col",{staticClass:"py-0",attrs:{cols:"5"}},[t("v-select",{staticClass:"pr-4",attrs:{dense:"",filled:"",label:"Tip. Busq. Paciente",items:e.tiposBusquedasPac,"item-value":"id","item-text":"nombre","persistent-hint":"","return-object":""},model:{value:e.tipBusSelecPac,callback:function(t){e.tipBusSelecPac=t},expression:"tipBusSelecPac"}})],1),e._v(" "),t("v-col",{staticClass:"py-0",attrs:{cols:"5"}},[t("v-text-field",{ref:"paciente_input_buscar",attrs:{"error-messages":e.errors.IdPaciente,rules:e.reglaNull},on:{keyup:function(t){return!t.type.indexOf("key")&&e._k(t.keyCode,"enter",13,t.key,"Enter")?null:e.search()}},model:{value:e.paramBusPac,callback:function(t){e.paramBusPac=t},expression:"paramBusPac"}})],1),e._v(" "),t("v-col",{attrs:{cols:"2"}},[t("v-btn",{staticClass:"align-content-end",attrs:{color:"primary",block:"",dark:""},on:{click:function(t){return e.search()}}},[t("span",{staticClass:"fa fa-search"})])],1)],1),e._v(" "),t("v-data-table",{staticClass:"elevation-1",attrs:{headers:e.headers,items:e.items,loading:e.loading,"loading-text":"Consultando pacientes...","disable-pagination":"","hide-default-footer":!0},scopedSlots:e._u([{key:"item.Estado",fn:function(a){var s=a.item;return[t("v-chip",{attrs:{label:"","x-small":"",color:"Abierto"===s.Estado?"success":"error"},domProps:{textContent:e._s(s.Estado)}})]}},{key:"item.actions",fn:function(a){var s=a.item;return[t("v-btn",{attrs:{color:"primary",fab:"",disabled:"Abierto"!=s.Estado,"x-small":""},on:{click:function(t){return e.addItem(s)}}},[t("v-icon",[e._v("mdi-plus")])],1)]}}])}),e._v(" "),t("v-row",[t("v-col",{attrs:{cols:"4",sm:"3"}},[t("v-select",{attrs:{items:e.pageSizes,label:"Elementos por página"},on:{change:e.handlePageSizeChange},model:{value:e.pageSize,callback:function(t){e.pageSize=t},expression:"pageSize"}})],1),e._v(" "),t("v-col",{attrs:{cols:"12",sm:"9"}},[t("v-pagination",{staticClass:"align-content-end",attrs:{length:e.totalPages,"total-visible":"7","next-icon":"mdi-menu-right","prev-icon":"mdi-menu-left"},on:{input:e.handlePageChange},model:{value:e.page,callback:function(t){e.page=t},expression:"page"}})],1)],1)],1),e._v(" "),t("v-card-actions",[t("v-spacer"),e._v(" "),t("v-btn",{attrs:{color:"blue darken-1",text:""},on:{click:function(t){return e.close()}}},[e._v(" Cerrar")])],1)],1)],1)],1)}),[],!1,null,null,null);t.default=o.exports}}]);
>>>>>>> 5d152d22012246db08ce744145c08cabc69ace55
