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
/*! For license information please see 6.js.LICENSE.txt */
(window.webpackJsonp=window.webpackJsonp||[]).push([[6],{"/svU":function(e,t,r){var a=r("tkSm");"string"==typeof a&&(a=[[e.i,a,""]]);var o={hmr:!0,transform:void 0,insertInto:void 0};r("aET+")(a,o);a.locals&&(e.exports=a.locals)},"7cEo":function(e,t,r){"use strict";r("/svU")},hlel:function(e,t,r){"use strict";r.r(t);function a(e){return(a="function"==typeof Symbol&&"symbol"==typeof Symbol.iterator?function(e){return typeof e}:function(e){return e&&"function"==typeof Symbol&&e.constructor===Symbol&&e!==Symbol.prototype?"symbol":typeof e})(e)}function o(){o=function(){return e};var e={},t=Object.prototype,r=t.hasOwnProperty,n=Object.defineProperty||function(e,t,r){e[t]=r.value},i="function"==typeof Symbol?Symbol:{},s=i.iterator||"@@iterator",c=i.asyncIterator||"@@asyncIterator",l=i.toStringTag||"@@toStringTag";function u(e,t,r){return Object.defineProperty(e,t,{value:r,enumerable:!0,configurable:!0,writable:!0}),e[t]}try{u({},"")}catch(e){u=function(e,t,r){return e[t]=r}}function d(e,t,r,a){var o=t&&t.prototype instanceof v?t:v,i=Object.create(o.prototype),s=new I(a||[]);return n(i,"_invoke",{value:E(e,r,s)}),i}function f(e,t,r){try{return{type:"normal",arg:e.call(t,r)}}catch(e){return{type:"throw",arg:e}}}e.wrap=d;var p={};function v(){}function m(){}function h(){}var g={};u(g,s,(function(){return this}));var y=Object.getPrototypeOf,_=y&&y(y(k([])));_&&_!==t&&r.call(_,s)&&(g=_);var b=h.prototype=v.prototype=Object.create(g);function x(e){["next","throw","return"].forEach((function(t){u(e,t,(function(e){return this._invoke(t,e)}))}))}function w(e,t){var o;n(this,"_invoke",{value:function(n,i){function s(){return new t((function(o,s){!function o(n,i,s,c){var l=f(e[n],e,i);if("throw"!==l.type){var u=l.arg,d=u.value;return d&&"object"==a(d)&&r.call(d,"__await")?t.resolve(d.__await).then((function(e){o("next",e,s,c)}),(function(e){o("throw",e,s,c)})):t.resolve(d).then((function(e){u.value=e,s(u)}),(function(e){return o("throw",e,s,c)}))}c(l.arg)}(n,i,o,s)}))}return o=o?o.then(s,s):s()}})}function E(e,t,r){var a="suspendedStart";return function(o,n){if("executing"===a)throw new Error("Generator is already running");if("completed"===a){if("throw"===o)throw n;return S()}for(r.method=o,r.arg=n;;){var i=r.delegate;if(i){var s=R(i,r);if(s){if(s===p)continue;return s}}if("next"===r.method)r.sent=r._sent=r.arg;else if("throw"===r.method){if("suspendedStart"===a)throw a="completed",r.arg;r.dispatchException(r.arg)}else"return"===r.method&&r.abrupt("return",r.arg);a="executing";var c=f(e,t,r);if("normal"===c.type){if(a=r.done?"completed":"suspendedYield",c.arg===p)continue;return{value:c.arg,done:r.done}}"throw"===c.type&&(a="completed",r.method="throw",r.arg=c.arg)}}}function R(e,t){var r=t.method,a=e.iterator[r];if(void 0===a)return t.delegate=null,"throw"===r&&e.iterator.return&&(t.method="return",t.arg=void 0,R(e,t),"throw"===t.method)||"return"!==r&&(t.method="throw",t.arg=new TypeError("The iterator does not provide a '"+r+"' method")),p;var o=f(a,e.iterator,t.arg);if("throw"===o.type)return t.method="throw",t.arg=o.arg,t.delegate=null,p;var n=o.arg;return n?n.done?(t[e.resultName]=n.value,t.next=e.nextLoc,"return"!==t.method&&(t.method="next",t.arg=void 0),t.delegate=null,p):n:(t.method="throw",t.arg=new TypeError("iterator result is not an object"),t.delegate=null,p)}function C(e){var t={tryLoc:e[0]};1 in e&&(t.catchLoc=e[1]),2 in e&&(t.finallyLoc=e[2],t.afterLoc=e[3]),this.tryEntries.push(t)}function T(e){var t=e.completion||{};t.type="normal",delete t.arg,e.completion=t}function I(e){this.tryEntries=[{tryLoc:"root"}],e.forEach(C,this),this.reset(!0)}function k(e){if(e){var t=e[s];if(t)return t.call(e);if("function"==typeof e.next)return e;if(!isNaN(e.length)){var a=-1,o=function t(){for(;++a<e.length;)if(r.call(e,a))return t.value=e[a],t.done=!1,t;return t.value=void 0,t.done=!0,t};return o.next=o}}return{next:S}}function S(){return{value:void 0,done:!0}}return m.prototype=h,n(b,"constructor",{value:h,configurable:!0}),n(h,"constructor",{value:m,configurable:!0}),m.displayName=u(h,l,"GeneratorFunction"),e.isGeneratorFunction=function(e){var t="function"==typeof e&&e.constructor;return!!t&&(t===m||"GeneratorFunction"===(t.displayName||t.name))},e.mark=function(e){return Object.setPrototypeOf?Object.setPrototypeOf(e,h):(e.__proto__=h,u(e,l,"GeneratorFunction")),e.prototype=Object.create(b),e},e.awrap=function(e){return{__await:e}},x(w.prototype),u(w.prototype,c,(function(){return this})),e.AsyncIterator=w,e.async=function(t,r,a,o,n){void 0===n&&(n=Promise);var i=new w(d(t,r,a,o),n);return e.isGeneratorFunction(r)?i:i.next().then((function(e){return e.done?e.value:i.next()}))},x(b),u(b,l,"Generator"),u(b,s,(function(){return this})),u(b,"toString",(function(){return"[object Generator]"})),e.keys=function(e){var t=Object(e),r=[];for(var a in t)r.push(a);return r.reverse(),function e(){for(;r.length;){var a=r.pop();if(a in t)return e.value=a,e.done=!1,e}return e.done=!0,e}},e.values=k,I.prototype={constructor:I,reset:function(e){if(this.prev=0,this.next=0,this.sent=this._sent=void 0,this.done=!1,this.delegate=null,this.method="next",this.arg=void 0,this.tryEntries.forEach(T),!e)for(var t in this)"t"===t.charAt(0)&&r.call(this,t)&&!isNaN(+t.slice(1))&&(this[t]=void 0)},stop:function(){this.done=!0;var e=this.tryEntries[0].completion;if("throw"===e.type)throw e.arg;return this.rval},dispatchException:function(e){if(this.done)throw e;var t=this;function a(r,a){return i.type="throw",i.arg=e,t.next=r,a&&(t.method="next",t.arg=void 0),!!a}for(var o=this.tryEntries.length-1;o>=0;--o){var n=this.tryEntries[o],i=n.completion;if("root"===n.tryLoc)return a("end");if(n.tryLoc<=this.prev){var s=r.call(n,"catchLoc"),c=r.call(n,"finallyLoc");if(s&&c){if(this.prev<n.catchLoc)return a(n.catchLoc,!0);if(this.prev<n.finallyLoc)return a(n.finallyLoc)}else if(s){if(this.prev<n.catchLoc)return a(n.catchLoc,!0)}else{if(!c)throw new Error("try statement without catch or finally");if(this.prev<n.finallyLoc)return a(n.finallyLoc)}}}},abrupt:function(e,t){for(var a=this.tryEntries.length-1;a>=0;--a){var o=this.tryEntries[a];if(o.tryLoc<=this.prev&&r.call(o,"finallyLoc")&&this.prev<o.finallyLoc){var n=o;break}}n&&("break"===e||"continue"===e)&&n.tryLoc<=t&&t<=n.finallyLoc&&(n=null);var i=n?n.completion:{};return i.type=e,i.arg=t,n?(this.method="next",this.next=n.finallyLoc,p):this.complete(i)},complete:function(e,t){if("throw"===e.type)throw e.arg;return"break"===e.type||"continue"===e.type?this.next=e.arg:"return"===e.type?(this.rval=this.arg=e.arg,this.method="return",this.next="end"):"normal"===e.type&&t&&(this.next=t),p},finish:function(e){for(var t=this.tryEntries.length-1;t>=0;--t){var r=this.tryEntries[t];if(r.finallyLoc===e)return this.complete(r.completion,r.afterLoc),T(r),p}},catch:function(e){for(var t=this.tryEntries.length-1;t>=0;--t){var r=this.tryEntries[t];if(r.tryLoc===e){var a=r.completion;if("throw"===a.type){var o=a.arg;T(r)}return o}}throw new Error("illegal catch attempt")},delegateYield:function(e,t,r){return this.delegate={iterator:k(e),resultName:t,nextLoc:r},"next"===this.method&&(this.arg=void 0),p}},e}function n(e,t,r,a,o,n,i){try{var s=e[n](i),c=s.value}catch(e){return void r(e)}s.done?t(c):Promise.resolve(c).then(a,o)}function i(e){return function(){var t=this,r=arguments;return new Promise((function(a,o){var i=e.apply(t,r);function s(e){n(i,a,o,s,c,"next",e)}function c(e){n(i,a,o,s,c,"throw",e)}s(void 0)}))}}var s={props:{examenes:{type:Object/Array},Paciente:{type:Object/Array},action:{type:String},createdAt:{type:String},streamVal:{type:Object,required:!0}},data:function(){return{loading:!0,tiposMuestras:["SUERO","PLASMA","SANGRE TOTAL","ORINA","LCR","LIQUIDO PLEURAL","LIQUIDO ASCITICO","HECES","SECRECION","ESPUTO","SEMEN","RASPADO DE PIEL","SECRECION FARINGEA","SECRECION VAGINAL","SECRECION DE HERIDA"],loadingValidar:!1,loadingGuardar:!1}},methods:{addDateNow:function(){return Moment(new Date(this.createdAt)).format("YYYY-MM-DD")},addTimeNow:function(e){return Moment(new Date(this.createdAt)).format("HH:mm")},searchPreviousResul:function(e){var t=this;return i(o().mark((function r(){var a;return o().wrap((function(r){for(;;)switch(r.prev=r.next){case 0:if(a=e.IdPrueba,null!=e.clave_p){r.next=3;break}return r.abrupt("return",!0);case 3:if(null==e.previos_res){r.next=5;break}return r.abrupt("return",!0);case 5:if(!e.in_sync){r.next=7;break}return r.abrupt("return",!0);case 7:t.streamVal.total+=1,axios.get("/laboratorio/pruebas/resultados-previos?IdPrueba=".concat(a,"&clave_p=").concat(e.clave_p),{cancelToken:t.streamVal.cancelToken.token}).then((function(r){var a=r.data;e.in_sync=!0,e.previos_res=a.respuesta,t.streamVal.loaded+=1}));case 9:case"end":return r.stop()}}),r)})))()},saveExamen:function(e){var t=this;this.loadingGuardar=!0;var r=this.$store.getters.GET_USER_ID;axios.post("/api/laboratorio/examen/completar",{examen:e,IdEmpleado:r}).then((function(e){var r=e.data;"200"==r.status?Toast.fire({icon:"success",title:r.message}):t.swalMessage(r.message)})).catch((function(e){e.response?(Toast.fire({icon:"error",title:e.response.data.message}),422==e.response.status?t.errors=e.response.data.errors:t.close()):t.verificarConexion(e)})).finally((function(){t.loadingGuardar=!1}))},validar:function(e){var t=this,r=this.$store.getters.GET_USER_ID;Swal.fire({title:"Estas seguro?",text:"Una vez validado no se podrán modificar los resultados de este examen!",icon:"warning",showCancelButton:!0,confirmButtonColor:"#3085d6",cancelButtonColor:"#d33",confirmButtonText:"Si, validar examen!",cancelButtonText:"Cancelar"}).then((function(a){a.isConfirmed&&(t.loadingValidar=!0,t.loadingGuardar=!0,axios.post("/api/laboratorio/examen/completar",{examen:e,IdEmpleado:r}).then((function(a){var o=a.data;"200"==o.status?axios.post("/api/laboratorio/orden/examen/validar/".concat(e.IdExamen),{IdEmpleado:r}).then((function(e){var r=e.data;"200"==r.status?(Toast.fire({icon:"success",title:r.message}),t.$emit("update:action","valido")):t.swalMessage(r.message)})).catch((function(e){e.response?(Toast.fire({icon:"error",title:e.response.data.message}),422==e.response.status?t.errors=e.response.data.errors:t.close()):t.verificarConexion(e)})).finally((function(){t.loadingValidar=!1})):t.swalMessage(o.message)})).catch((function(e){e.response?(Toast.fire({icon:"error",title:e.response.data.message}),422==e.response.status?t.errors=e.response.data.errors:t.close()):t.verificarConexion(e)})).finally((function(){t.loadingGuardar=!1})))}))},saveExamenAsync:function(e){var t=this;return i(o().mark((function r(){var a,n;return o().wrap((function(r){for(;;)switch(r.prev=r.next){case 0:a=!1,t.loadingGuardar=!0,n=t.$store.getters.GET_USER_ID,axios.post("/api/laboratorio/examen/completar",{examen:e,IdEmpleado:n,IdOrdenLaboratorio:t.IdOrdenLaboratorio}).then((function(e){var r=e.data;"200"==r.status?a=!0:t.swalMessage(r.message)})).catch((function(e){e.response?(Toast.fire({icon:"error",title:e.response.data.message}),422==e.response.status?t.errors=e.response.data.errors:t.close()):t.verificarConexion(e)})).finally((function(){return t.loadingGuardar=!1,a}));case 4:case"end":return r.stop()}}),r)})))()},verificar:function(e){var t=this;return i(o().mark((function r(){var a;return o().wrap((function(r){for(;;)switch(r.prev=r.next){case 0:return a=t.$store.getters.GET_USER_ID,r.next=3,t.saveExamenAsync(e);case 3:t.loadingGuardar=!0,axios.post("/api/laboratorio/orden/examen/verificar/".concat(e.IdExamen),{IdEmpleado:a}).then((function(e){var r=e.data;"200"==r.status?(Toast.fire({icon:"success",title:r.message}),t.$emit("update:action","valido")):t.swalMessage(r.message)})).catch((function(e){e.response?(Toast.fire({icon:"error",title:e.response.data.message}),422==e.response.status?t.errors=e.response.data.errors:t.close()):t.verificarConexion(e)})).finally((function(){t.loadingValidar=!1}));case 5:case"end":return r.stop()}}),r)})))()},getValorReferencial:function(e){switch(e.TipoValorReferencial){case"rango":return"".concat(e.MinimoValorReferencial," A ").concat(e.MaximoValorReferencial);case"menorQue":return"< ".concat(e.MaximoValorReferencial);case"mayorQue":return"".concat(e.MinimoValorReferencial," <");default:return""}},checkInput:function(e){var t=this,r="",a=e.TieneValorReferencial,o=e.TipoValorReferencial,n=e.TipoCampo,i=e.Resultado,s=e.MinimoValorReferencial,c=e.MaximoValorReferencial,l=e.tiene_val_ref_det,u=null;return e.parentvalrefdet&&(u=e.parentvalrefdet.val_ref_det),a&&i&&"number"===n&&i.length>0&&(r=this.switchInput(o,i,s,c)),l&&this.checkParentRef(e)&&i&&"number"===n&&i.length>0&&this.Paciente.categoria&&u.every((function(e){return e.id===t.Paciente.categoria?(r=t.switchInput(e.tipo,i,e.min,e.max),!1):e.id!==t.Paciente.sexo||(r=t.switchInput(e.tipo,i,e.min,e.max),!1)})),r},switchInput:function(e,t,r,a){var o="";switch(e){case"rango":parseFloat(t)<parseFloat(r)&&(o="indigo--text"),parseFloat(t)>parseFloat(a)&&(o="red--text");break;case"menorQue":parseFloat(t)>=parseFloat(a)&&(o="red--text");break;case"mayorQue":parseFloat(t)<=parseFloat(r)&&(o="indigo--text");break;default:o=""}return o},checkParentRef:function(e){var t=!1;return e.parentvalrefdet&&e.parentvalrefdet.val_ref_det&&(t=!0),t},swalMessage:function(e){var t=arguments.length>1&&void 0!==arguments[1]?arguments[1]:"Advertencia!",r=arguments.length>2&&void 0!==arguments[2]?arguments[2]:"warning";Swal.fire({title:t,text:e,icon:r,confirmButtonText:"Ok"})},deshabilitarInput:function(e,t){var r=!1;return r=null!=t.empleado_valido,this.cargos("Respons.Laboratorio")&&(r=!1),r},formatearFechaHora:function(e){var t=e.FechaValidacion,r=e.HoraValidacion;return"".concat(t," ").concat(r.slice(0,8))},verificarConexion:function(e){var t=this.$store.getters.GET_USER_ID;-1!==JSON.stringify(e).indexOf("Network Error")&&(this.swalMessage("El sistema no pudo comunicarse con el servidor","Error de conexion","error"),this.$store.dispatch("STORE_LOG",{accion:"error-conexion",tabla:null,id_referencia:null,detalle:{FechaHoraEvento:Moment().format("Y-M-D HH:mm:ss"),detalles:e},id_empleado:t}))}}},c=(r("7cEo"),r("KHd+")),l=Object(c.a)(s,(function(){var e=this,t=e._self._c;return t("div",{staticClass:"row"},e._l(e.examenes,(function(r,a){return t("div",{key:a,class:r.pruebas.divide().length>1?"col-12":"col-6"},[t("v-card",{key:a,staticClass:"mb-4",attrs:{elevation:"0",outlined:""}},[t("v-card-title",[e._v(e._s(r.Descripcion)+" ")]),e._v(" "),t("v-card-title",[t("v-row",[t("v-col",{attrs:{cols:"auto"}},[t("v-text-field",{attrs:{disabled:e.deshabilitarInput(r.HoraTomaPrueba,r),name:"txtFecha",label:"FECHA DE TOMA DE MUESTRA","hide-details":"",dense:"",outlined:"",type:"date","append-outer-icon":"mdi-google-downasaur"},on:{"click:append-outer":function(){r.FechaTomaPrueba=e.addDateNow()}},model:{value:r.FechaTomaPrueba,callback:function(t){e.$set(r,"FechaTomaPrueba",t)},expression:"subexamen.FechaTomaPrueba"}})],1),e._v(" "),t("v-col",{attrs:{cols:"auto"}},[t("div",{staticStyle:{width:"15rem"}},[t("v-text-field",{attrs:{type:"time",outlined:"","hide-details":"",dense:"",disabled:e.deshabilitarInput(r.HoraTomaPrueba,r),label:"HORA DE TOMA DE MUESTRA","append-outer-icon":"mdi-google-downasaur"},on:{"click:append-outer":function(t){r.HoraTomaPrueba=e.addTimeNow()}},model:{value:r.HoraTomaPrueba,callback:function(t){e.$set(r,"HoraTomaPrueba",t)},expression:"subexamen.HoraTomaPrueba"}})],1)]),e._v(" "),t("v-col",{attrs:{cols:"auto"}},[t("v-autocomplete",{attrs:{dense:"","hide-details":"",outlined:"",disabled:e.deshabilitarInput(r.TipoMuestra,r),label:"TIPO DE MUESTRA",items:e.tiposMuestras,"auto-select-first":""},model:{value:r.TipoMuestra,callback:function(t){e.$set(r,"TipoMuestra",t)},expression:"subexamen.TipoMuestra"}})],1)],1)],1),e._v(" "),t("v-card-text",[t("table",{attrs:{width:"100%"}},[t("tr",e._l(r.pruebas.divide(),(function(a,o){return t("td",{key:o},[t("table",{attrs:{width:"100%"}},[t("thead",[t("tr",[t("th",{staticClass:"text-left"},[e._v("Descripción")]),e._v(" "),t("th",{staticClass:"text-left"},[e._v("Resultado")]),e._v(" "),10124==r.clave_e?t("th",{staticClass:"text-left",attrs:{width:"15%"}},[e._v("\n                      MIC\n                    ")]):e._e(),e._v(" "),t("th",{staticClass:"text-left"},[e._v("Resul. Previos")]),e._v(" "),t("th",{staticClass:"text-left"},[e._v("Val. Refer.")])])]),e._v(" "),t("tbody",e._l(a,(function(a,o){return t("tr",{key:o,class:e.checkInput(a)},[t("td",[t("div",{staticClass:"text-wrap",staticStyle:{width:"6rem","font-size":"0.7rem"}},[e._v("\n                        "+e._s(a.Descripcion)+"\n                      ")])]),e._v(" "),t("td",["number"==a.TipoCampo?t("v-text-field",{attrs:{type:"number",disabled:e.deshabilitarInput(a.Resultado,r),rules:[function(e){return!!e||"requerido."}]},model:{value:a.Resultado,callback:function(t){e.$set(a,"Resultado",t)},expression:"input.Resultado"}}):e._e(),e._v(" "),"string"==a.TipoCampo?t("v-text-field",{attrs:{type:"text",disabled:e.deshabilitarInput(a.Resultado,r),rules:[function(e){return!!e||"requerido."}]},model:{value:a.Resultado,callback:function(t){e.$set(a,"Resultado",t)},expression:"input.Resultado"}}):e._e(),e._v(" "),"combo"==a.TipoCampo?t("select",{directives:[{name:"model",rawName:"v-model",value:a.Resultado,expression:"input.Resultado"}],staticClass:"custom-select",attrs:{disabled:e.deshabilitarInput(a.Resultado,r)},on:{change:function(t){var r=Array.prototype.filter.call(t.target.options,(function(e){return e.selected})).map((function(e){return"_value"in e?e._value:e.value}));e.$set(a,"Resultado",t.target.multiple?r:r[0])}}},[t("option",{attrs:{selected:"",value:""}},[e._v("\n                          Seleccione resultado...\n                        ")]),e._v(" "),e._l(a.DatosCombo,(function(r,a){return t("option",{key:a},[e._v("\n                          "+e._s(r)+"\n                        ")])}))],2):e._e(),e._v(" "),"text"==a.TipoCampo?t("textarea",{directives:[{name:"model",rawName:"v-model",value:a.Resultado,expression:"input.Resultado"}],staticClass:"form-control",attrs:{rows:"6",disabled:e.deshabilitarInput(a.Resultado,r),placeholder:"Ingrese resultado",required:""},domProps:{value:a.Resultado},on:{input:function(t){t.target.composing||e.$set(a,"Resultado",t.target.value)}}}):e._e()],1),e._v(" "),10124==r.clave_e?t("td",[t("input",{directives:[{name:"model",rawName:"v-model",value:a.adicional,expression:"input.adicional"}],staticClass:"form-control",attrs:{disabled:e.deshabilitarInput(a.Resultado,r),type:"text"},domProps:{value:a.adicional},on:{input:function(t){t.target.composing||e.$set(a,"adicional",t.target.value)}}})]):e._e(),e._v(" "),a.in_sync?t("td",[e._v("\n                      "+e._s(a.previos_res)+"\n                    ")]):t("td",[t("v-btn",{attrs:{tabindex:"-100",icon:""},on:{click:function(t){return e.searchPreviousResul(a)}}},[t("v-icon",[e._v("mdi-eye-off")])],1)],1),e._v(" "),t("td",[t("div",{staticStyle:{"font-size":"0.7rem"}},[a.TieneValorReferencial?t("div",[e._v("\n                          "+e._s(e.getValorReferencial(a))+"\n                        ")]):e._e(),e._v(" "),e.checkParentRef(a)?t("ul",{attrs:{type:"”A”"}},e._l(a.parentvalrefdet.val_ref_det,(function(r,a){return t("li",{key:a,domProps:{textContent:e._s(e.formatRefDet(r))}})})),0):e._e()])])])})),0)])])})),0)])]),e._v(" "),t("v-card-actions",[t("textarea",{directives:[{name:"model",rawName:"v-model",value:r.Comentarios,expression:"subexamen.Comentarios"}],staticClass:"form-control",attrs:{rows:"4",disabled:e.deshabilitarInput(r.Comentarios,r),placeholder:"Comentario"},domProps:{value:r.Comentarios},on:{input:function(t){t.target.composing||e.$set(r,"Comentarios",t.target.value)}}})]),e._v(" "),t("v-card-actions",{staticClass:"my-0 py-0"},[t("v-chip",{staticClass:"ma-2",attrs:{color:null===r.empleado_valido?"error":"green darken-3",outlined:"",label:""}},[t("v-icon",{attrs:{left:""}},[e._v("\n            "+e._s(null===r.empleado_valido?"mdi-close-octagon-outline":"mdi-book-check-outline")+"\n          ")]),e._v("\n          "+e._s(null===r.empleado_valido?"Validación pendiente":"Validado por: ".concat(r.empleado_valido.ApellidoPaterno," ").concat(r.empleado_valido.ApellidoMaterno," ").concat(r.empleado_valido.Nombres," "))+"\n        ")],1),e._v(" "),t("v-spacer"),e._v(" "),null===r.empleado_valido&&e.verificarInputsExamen(r)?t("v-btn",{staticClass:"mr-2",attrs:{color:"primary",disabled:e.loadingGuardar,loading:e.loadingGuardar},on:{click:function(t){return e.saveExamen(r)}}},[e._v("\n          Guardar\n        ")]):e._e(),e._v(" "),e.cargos("Validar resultados (Laboratorio)")&&null===r.empleado_valido&&e.verificarInputsExamen(r)?t("v-btn",{staticClass:"white--text mr-2",attrs:{color:"success",outlined:"",loading:e.loadingValidar,title:"Verifica que el resultado es correcto"},on:{click:function(t){return e.validar(r)}}},[e._v("Validar")]):e._e(),e._v(" "),e.cargos("Verificar resultados (Laboratorio)")&&e.verificarInputsExamen(r)&&null===r.empleado_verifico?t("v-btn",{staticClass:"white--text mr-2",attrs:{color:"primary",outlined:"",loading:e.loadingValidar,title:"Verifica que el resultado es correcto"},on:{click:function(t){return e.verificar(r)}}},[e._v("Verificar")]):e._e()],1),e._v(" "),null!=r.FechaValidacion||null!=r.FechaVerificacion?t("v-card-actions",{staticClass:"my-0 py-0"},[null!=r.FechaValidacion?t("v-chip",{staticClass:"ma-2",attrs:{color:"green darken-3",outlined:"",label:""}},[e._v("\n          "+e._s("Fecha y hora de validación: ".concat(e.formatearFechaHora(r)))+"\n        ")]):e._e()],1):e._e(),e._v(" "),r.FechaVerificacion?t("v-card-actions",{staticClass:"my-0 py-0"},[t("v-chip",{staticClass:"ma-2",attrs:{color:null===r.empleado_verifico?"error":"indigo darken-3",outlined:"",label:""}},[t("v-icon",{attrs:{left:""}},[e._v("\n            "+e._s(null===r.empleado_verifico?"mdi-close-octagon-outline":"mdi-book-check-outline")+"\n          ")]),e._v("\n          "+e._s(null===r.empleado_verifico?"Verificación pendiente":"Verificado por: ".concat(r.empleado_verifico.ApellidoPaterno," ").concat(r.empleado_verifico.ApellidoMaterno," ").concat(r.empleado_verifico.Nombres," "))+"\n        ")],1)],1):e._e(),e._v(" "),r.FechaVerificacion?t("v-card-actions",{staticClass:"my-0 py-0"},[r.FechaVerificacion?t("v-chip",{staticClass:"ma-2",attrs:{color:"indigo darken-3",outlined:"",label:""}},[e._v("\n          "+e._s("Fecha y hora de verificación: ".concat(r.FechaVerificacion))+"\n        ")]):e._e()],1):e._e()],1)],1)})),0)}),[],!1,null,"2ff714de",null);t.default=l.exports},tkSm:function(e,t,r){(e.exports=r("I1BE")(!1)).push([e.i,"table>tr>td[data-v-2ff714de]{display:table-cell;vertical-align:top}",""])}}]);
>>>>>>> a464c5681211d6c10d9360fd4d1d6cb2e7bd957c
