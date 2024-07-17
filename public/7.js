<<<<<<< HEAD
(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[7],{

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=script&lang=js&":
/*!*********************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=script&lang=js& ***!
  \*********************************************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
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
  components: {
    //ModalAtencionesRed: () => import("./ModalAtencionesRed"),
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

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=template&id=1d44bc4e&scoped=true&":
/*!*******************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=template&id=1d44bc4e&scoped=true& ***!
  \*******************************************************************************************************************************************************************************************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "render", function() { return render; });
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return staticRenderFns; });
var render = function render() {
  var _vm = this,
    _c = _vm._self._c;
  return _c("v-dialog", {
    attrs: {
      "max-width": "45rem"
    },
    model: {
      value: _vm.dialogState,
      callback: function callback($$v) {
        _vm.dialogState = $$v;
      },
      expression: "dialogState"
    }
  }, [_c("v-card", [_c("v-card-title", [_c("span", {
    staticClass: "headline"
  }, [_vm._v(_vm._s(_vm.formTitle))])]), _vm._v(" "), _c("v-card-text", [_c("v-row", [_c("v-col", {
    staticClass: "py-1 px-1",
    attrs: {
      cols: "12"
    }
  }, [_c("v-select", {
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
      callback: function callback($$v) {
        _vm.$set(_vm.editedItem.produccion, "id_contenedor", $$v);
      },
      expression: "editedItem.produccion.id_contenedor"
    }
  })], 1)], 1), _vm._v(" "), _c("v-row", [_c("v-col", {
    staticClass: "py-1 px-1",
    attrs: {
      cols: "12"
    }
  }, [_c("v-select", {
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
      callback: function callback($$v) {
        _vm.$set(_vm.editedItem, "id_contenedor_red", $$v);
      },
      expression: "editedItem.id_contenedor_red"
    }
  })], 1)], 1), _vm._v(" "), _c("v-row", [_c("v-col", {
    staticClass: "py-1 pl-1",
    attrs: {
      cols: "6"
    }
  }, [_c("v-autocomplete", {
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
      callback: function callback($$v) {
        _vm.$set(_vm.editedItem.produccion, "responsable_planta", $$v);
      },
      expression: "editedItem.produccion.responsable_planta"
    }
  })], 1), _vm._v(" "), _c("v-col", {
    staticClass: "py-1 pr-1",
    attrs: {
      cols: "6"
    }
  }, [_c("v-autocomplete", {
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
      callback: function callback($$v) {
        _vm.$set(_vm.editedItem.produccion, "quimico_responsable", $$v);
      },
      expression: "editedItem.produccion.quimico_responsable"
    }
  })], 1)], 1), _vm._v(" "), _c("v-row", [_c("v-col", {
    staticClass: "py-2 pr-1",
    attrs: {
      cols: "auto"
    }
  }, [_c("v-text-field", {
    staticClass: "my-0 py-0",
    attrs: {
      "error-messages": _vm.errors.registro_sanitario,
      label: "Registro sanitario (Opcional)"
    },
    model: {
      value: _vm.editedItem.produccion.registro_sanitario,
      callback: function callback($$v) {
        _vm.$set(_vm.editedItem.produccion, "registro_sanitario", $$v);
      },
      expression: "editedItem.produccion.registro_sanitario"
    }
  })], 1)], 1)], 1), _vm._v(" "), _c("v-card-actions", [_c("v-spacer"), _vm._v(" "), _c("v-btn", {
    attrs: {
      color: "error"
    },
    on: {
      click: function click($event) {
        _vm.dialogState = false;
      }
    }
  }, [_vm._v("CANCELAR")]), _vm._v(" "), _c("v-btn", {
    attrs: {
      color: "primary"
    },
    on: {
      click: function click($event) {
        return _vm.closeLote();
      }
    }
  }, [_vm._v("GUARDAR")])], 1)], 1)], 1);
};
var staticRenderFns = [];
render._withStripped = true;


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
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_ContabilizarProdForm_vue_vue_type_template_id_1d44bc4e_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/babel-loader/lib??ref--4-0!../../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../../../node_modules/vue-loader/lib??vue-loader-options!./ContabilizarProdForm.vue?vue&type=template&id=1d44bc4e&scoped=true& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=template&id=1d44bc4e&scoped=true&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_ContabilizarProdForm_vue_vue_type_template_id_1d44bc4e_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_ContabilizarProdForm_vue_vue_type_template_id_1d44bc4e_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ })

}]);
=======
(window.webpackJsonp=window.webpackJsonp||[]).push([[7],{"4uYx":function(e,t,o){(e.exports=o("I1BE")(!1)).push([e.i,".input-x-small[data-v-4acbbb22]{width:10rem!important}.input-x-small[data-v-4acbbb22],.span-x-small[data-v-4acbbb22]{height:1.5rem!important;font-size:.8rem!important}.span-x-small[data-v-4acbbb22]{width:7rem!important}.width-input-x-small[data-v-4acbbb22]{width:10rem!important;font-size:.8rem!important}.height-input-x-small[data-v-4acbbb22]{height:1.5rem!important;font-size:.8rem!important}#btn-x-small[data-v-4acbbb22]{width:1.5rem;height:1.5rem}",""])},"8ktH":function(e,t,o){var a=o("4uYx");"string"==typeof a&&(a=[[e.i,a,""]]);var i={hmr:!0,transform:void 0,insertInto:void 0};o("aET+")(a,i);a.locals&&(e.exports=a.locals)},"8yWk":function(e,t,o){"use strict";o.r(t);var a={props:{dialog:{type:Boolean,default:!1},actions:{type:String,required:!1,default:"CREATE"}},components:{},data:function(){return{loading:!1,dialogoBusquedaPac:!1,editedItem:{id_empleado:null,contenedores:[],id_contenedor_red:1,cantidad:null,produccion:{id:null,id_contenedor:1067,lote:null,fecha:null,hora:null,responsable_planta:null,quimico_responsable:null,cantidad_llenado:null,estado:null},fecha_apertura:"",hora_apertura:"",receta:null},rules:{counter:function(e){return 1<=e<=15||"Min 1 - Max 15"}},entriesContenedores:[],entriesPlantas:[],entriesPersonal:[],items_detail:[],errors:[]}},computed:{formTitle:function(){return"CREATE"===this.actions?"Formulario Contabilizar Producción":"Formulario Actualizar Consumo"},dateLabel:function(){return"UPDATE"===this.actions?"Fecha actualización":"Fecha apertura"},timeLabel:function(){return"UPDATE"===this.actions?"Hora actualización":"Hora apertura"},dialogState:{get:function(){return this.dialog&&this.initState(),this.dialog},set:function(e){!1===e&&(this.editedItem={id_empleado:null,contenedores:[],id_contenedor_red:1,cantidad:null,produccion:{id:null,id_contenedor:1067,lote:null,fecha:null,hora:null,responsable_planta:null,quimico_responsable:null,cantidad_llenado:null,estado:null},fecha_apertura:"",hora_apertura:"",receta:null},this.errors=[]),this.$emit("update:actions","SUCCESS"),this.$emit("update:dialog",e)}}},watch:{},created:function(){this.editedItem.id_empleado=this.$store.getters.GET_USER_ID},mounted:function(){this.getPrescriptores(),this.getPersonal(),this.getFlujoConsumo(),this.getPlantas(),this.getContenedores()},methods:{initState:function(){var e=Moment(new Date).format("YYYY-MM-DD HH:mm");this.editedItem.fecha_apertura=e.substr(0,10),this.editedItem.hora_apertura=e.substr(11,17)},getPersonal:function(){var e=this;axios.post("/api/oxigeno/personal-select").then((function(t){var o=t.data;e.entriesPersonal=o.resultados})).catch((function(e){Toast.fire({icon:"error",title:e.response.data.message})}))},getPrescriptores:function(){var e=this;axios.post("/api/oxigeno/prescriptores-select").then((function(t){var o=t.data;e.entriesPrescriptores=o.resultados})).catch((function(e){Toast.fire({icon:"error",title:e.response.data.message})}))},getFlujoConsumo:function(){var e=this;axios.post("/api/oxigeno/flujo-consumo-select").then((function(t){var o=t.data;e.entriesFlujoConsumo=o.resultados})).catch((function(e){Toast.fire({icon:"error",title:e.response.data.message})}))},getPlantas:function(){var e=this;axios.post("/api/oxigeno/contenedor/select",{consulta:"IP"}).then((function(t){var o=t.data;e.entriesPlantas=o}))},getContenedores:function(){var e=this;axios.post("/api/oxigeno/contenedor/select",{consulta:"IPR"}).then((function(t){var o=t.data;e.entriesContenedores=o}))},closeLote:function(){var e=this;this.loading=!0,this.editedItem.id_empleado=this.$store.getters.GET_USER_ID,axios.post("/api/oxigeno/prescripciones/lote/cerrar",this.editedItem).then((function(t){var o=t.data;"200"==o.status?(Toast.fire({icon:"success",title:o.message}),e.dialogState=!1):Toast.fire({icon:"error",title:o.message})})).finally((function(){e.loading=!1}))}}},i=(o("Agw6"),o("KHd+")),s=Object(i.a)(a,(function(){var e=this,t=e._self._c;return t("v-dialog",{attrs:{"max-width":"45rem"},model:{value:e.dialogState,callback:function(t){e.dialogState=t},expression:"dialogState"}},[t("v-card",[t("v-card-title",[t("span",{staticClass:"headline"},[e._v(e._s(e.formTitle))])]),e._v(" "),t("v-card-text",[t("v-row",[t("v-col",{staticClass:"py-1 px-1",attrs:{cols:"12"}},[t("v-select",{staticClass:"mt-0 pt-0",attrs:{dense:"",solo:"","hide-details":"",disabled:"","error-messages":e.errors.id_contenedor,"item-text":"descripcion","item-value":"id",items:e.entriesPlantas,label:"Seleccione planta productora"},model:{value:e.editedItem.produccion.id_contenedor,callback:function(t){e.$set(e.editedItem.produccion,"id_contenedor",t)},expression:"editedItem.produccion.id_contenedor"}})],1)],1),e._v(" "),t("v-row",[t("v-col",{staticClass:"py-1 px-1",attrs:{cols:"12"}},[t("v-select",{staticClass:"mt-0 pt-0",attrs:{dense:"",solo:"","hide-details":"",disabled:"","item-text":"descripcion","item-value":"id",items:e.entriesContenedores,label:"Seleccione cilindro/red a re-abastecer:"},model:{value:e.editedItem.id_contenedor_red,callback:function(t){e.$set(e.editedItem,"id_contenedor_red",t)},expression:"editedItem.id_contenedor_red"}})],1)],1),e._v(" "),t("v-row",[t("v-col",{staticClass:"py-1 pl-1",attrs:{cols:"6"}},[t("v-autocomplete",{attrs:{solo:"",label:"Responsable de planta",items:e.entriesPersonal,"error-messages":e.errors.responsable_planta,"item-value":"ApellidosNombres","item-text":"ApellidosNombres",clearable:""},model:{value:e.editedItem.produccion.responsable_planta,callback:function(t){e.$set(e.editedItem.produccion,"responsable_planta",t)},expression:"editedItem.produccion.responsable_planta"}})],1),e._v(" "),t("v-col",{staticClass:"py-1 pr-1",attrs:{cols:"6"}},[t("v-autocomplete",{attrs:{solo:"",label:"Químico responsable",items:e.entriesPersonal,"error-messages":e.errors.quimico_responsable,"item-value":"ApellidosNombres","item-text":"ApellidosNombres",clearable:""},model:{value:e.editedItem.produccion.quimico_responsable,callback:function(t){e.$set(e.editedItem.produccion,"quimico_responsable",t)},expression:"editedItem.produccion.quimico_responsable"}})],1)],1),e._v(" "),t("v-row",[t("v-col",{staticClass:"py-2 pr-1",attrs:{cols:"auto"}},[t("v-text-field",{staticClass:"my-0 py-0",attrs:{"error-messages":e.errors.registro_sanitario,label:"Registro sanitario (Opcional)"},model:{value:e.editedItem.produccion.registro_sanitario,callback:function(t){e.$set(e.editedItem.produccion,"registro_sanitario",t)},expression:"editedItem.produccion.registro_sanitario"}})],1)],1)],1),e._v(" "),t("v-card-actions",[t("v-spacer"),e._v(" "),t("v-btn",{attrs:{color:"error"},on:{click:function(t){e.dialogState=!1}}},[e._v("CANCELAR")]),e._v(" "),t("v-btn",{attrs:{color:"primary"},on:{click:function(t){return e.closeLote()}}},[e._v("GUARDAR")])],1)],1)],1)}),[],!1,null,"4acbbb22",null);t.default=s.exports},Agw6:function(e,t,o){"use strict";o("8ktH")}}]);
>>>>>>> bd5632abd78b08b81d9ebfcae87db800efd7d5c7
