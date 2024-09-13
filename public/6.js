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
(window.webpackJsonp=window.webpackJsonp||[]).push([[6],{"/Kf4":function(t,e,a){"use strict";a("Dlvc")},Dlvc:function(t,e,a){var i=a("EeR9");"string"==typeof i&&(i=[[t.i,i,""]]);var o={hmr:!0,transform:void 0,insertInto:void 0};a("aET+")(i,o);i.locals&&(t.exports=i.locals)},EeR9:function(t,e,a){(t.exports=a("I1BE")(!1)).push([t.i,"fieldset[data-v-48072335]{display:block;margin-inline-start:2px!important;margin-inline-end:2px!important;padding-block-start:.35em!important;padding-inline-start:.75em!important;padding-inline-end:.75em!important;padding-block-end:.625em!important;min-inline-size:-moz-min-content!important;min-inline-size:min-content!important;border:1px groove threedface!important;-o-border-image:initial!important;border-image:initial!important;width:100%;height:100%}legend[data-v-48072335]{font-size:14px;display:block!important;padding-inline-start:2px!important;padding-inline-end:2px!important;border:initial none!important;border-color:initial!important;-o-border-image:initial!important;border-image:initial!important}tr>td[data-v-48072335],tr>th[data-v-48072335]{font-size:.7rem!important}div.scroll[data-v-48072335]{margin:4px,4px;padding:4px;height:20vh;overflow-x:hidden;overflow-y:auto;text-align:justify}.input-x-small[data-v-48072335]{height:1.5rem!important;font-size:.8rem!important}#inputGroupSelectPac[data-v-48072335],.table td[data-v-48072335],.table th[data-v-48072335]{padding:0}#dateOfPadding[data-v-48072335],#timeOfPadding[data-v-48072335]{padding:0 1px}#btn-x-small[data-v-48072335]{width:1.5rem}#autocomplete[data-v-48072335],#btn-x-small[data-v-48072335]{height:1.5rem}",""])},qlQf:function(t,e,a){"use strict";a.r(e);var i={name:"FormPatologiaClinica",props:{showModal:{type:Boolean,default:!1},action:{type:String},ordenSelected:{type:Object/Array,default:{}},boletaSelected:{type:Object/Array,default:{}},return:{type:Object/Array,default:[]}},data:function(){return{tab:"1",cabecera:{nro_movim:"",estado:"Registrado",fech_reg:(new Date).toLocaleString("en-GB",{timeZone:"America/Lima"}).substr(0,10),fech_cpt:"".concat((new Date).toLocaleString("en-GB",{timeZone:"America/Lima"}).substr(0,17).replace(",",""))},orden:{IdMovimiento:null,IdOrden:null,IdPaciente:null,FechaCreacion:null,IdCuentaAtencion:null,nroHistoriaClinica:null,ApellidoPaterno:null,ApellidoMaterno:null,regOrden:null,IdMedicoIngreso:null},entriesPaciente:{NroHistoriaClinica:"",IdTipoNumeracion:"",ApellidoPaterno:"",ApellidoMaterno:"",PrimerNombre:"",SegundoNombre:"",IdTipoSexo:"Seleccione sexo...",FechaNacimiento:"",HoraNac:"",Edad:""},detalleFacOrden:[],entriesPruebas:[],entriesTipFinFarm:[],entriesMedicosSolicita:[],entriesRegistranOrden:[],entriesTiposNumeracionHistoria:[],entriesRecetas:[],entriesAtencion:{IdFormaPago:"",servicio:{},dFuenteFinanciamiento:"",IdMedicoIngreso:"",medico_detalles:""},entriesComprobante:{idOrdenPago:"",RazonSocial:"",IdPaciente:"",IdCuentaAtencion:""},pruebaSelected:{},search:{nroCuenta:"",serie:"",correlativo:"",nroReceta:""},chkOpciones:{IAFANoCubre:!1,tieneCuenta:!0},medicoSolitaSelected:{idEmpleado:"",ApNom:"",Colegiatura:""}}},watch:{"entriesComprobante.IdCuentaAtencion":{handler:function(t,e){if(t)this.search.nroCuenta=t,this.atencionesSelecionarPorCuenta();else{var a=this.entriesComprobante.RazonSocial.split(" ");this.entriesPaciente.ApellidoPaterno=a[0]?a[0]:"",this.entriesPaciente.ApellidoMaterno=a[1]?a[1]:"",this.entriesPaciente.PrimerNombre=a[2]?a[2]:"",this.entriesPaciente.SegundoNombre=a[3]?a[3]:""}}},"entriesAtencion.IdPaciente":{handler:function(t,e){t&&this.searcPacientePorId(t)}},"entriesRecetas.idCuentaAtencion":{handler:function(t,e){t&&(this.search.nroCuenta=t,this.atencionesSelecionarPorCuenta())}},"atencion.IdEmpleado":{handler:function(t,e){if(t){var a=this.entriesMedicosSolicita.findIndex((function(e){return e.idEmpleado==t}));Object.assign(this.medicoSolitaSelected,this.entriesMedicosSolicita[a])}}}},computed:{title:function(){switch(this.action){case"edit":return"Modificar Órdenes Anatomía Patológica";case"search":return"Consultar Órdenes Anatomía Patológica";default:return"Agregar Órdenes Anatomía Patológica"}},modalState:{get:function(){return this.showModal},set:function(t){this.$emit("update:showModal",t)}},subTotalPrueba:function(){var t=0;return this.pruebaSelected.IdProducto&&(t=parseFloat(this.pruebaSelected.Cantidad)*parseFloat(this.pruebaSelected.PrecioUnitario)),t},pruebasItems:function(){return this.entriesPruebas.map((function(t){var e="".concat(t.Codigo,"-").concat(t.Nombre);return Object.assign({},t,{Nombre:e})}))},atencion:function(){var t="",e=this.entriesAtencion,a=e.FechaIngreso,i=void 0===a?"":a,o=e.dTipoServicio,n=void 0===o?"":o,s=e.estadoCta,r=void 0===s?"":s,l=e.IdFormaPago,c=void 0===l?"":l,p=e.IdEmpleado,d=void 0===p?"":p;return(i=i.length>9?new Date(i).toLocaleString("en-GB",{timeZone:"America/Lima"}).substr(0,10):"").length>9&&(t="F.Ing: ".concat(i," - ").concat(n," - (Est: ").concat(r,")")),this.orden.IdMedicoIngreso=d,c=this.chkOpciones.IAFANoCubre?1:c,Object.assign({},this.entriesAtencion,{detalles:t,IdFormaPago:c})},datosPaciente:function(){var t=this.entriesPaciente.FechaNacimiento,e=void 0===t?"":t,a=e.substr(11,16);return e=e.substr(0,10),Object.assign({},this.entriesPaciente,{FechaNacimiento:e,HoraNac:a})}},mounted:function(){},created:function(){this.getPruebasSelect(),this.getTiposFinanciamientoFarmacia(),this.getRegistranOrden(),this.getMedicosSolita(),this.getTiposNumeracionHistoria()},methods:{getPruebasSelect:function(){var t=this;this.loading=!0,axios.post("/api/laboratorio/anato-patologica/listar-pruebas-select",{param:this.search}).then((function(e){var a=e.data;t.entriesPruebas=a.resultado})).catch((function(t){t.response?t.response.status:t.request})).finally((function(){t.loading=!1}))},getTiposFinanciamientoFarmacia:function(){var t=this;this.loading=!0,axios.post("/api/laboratorio/anato-patologica/listar-tipos-financiamiento-farmacia").then((function(e){var a=e.data;t.entriesTipFinFarm=a.resultado})).catch((function(t){t.response?t.response.status:t.request})).finally((function(){t.loading=!1}))},getRegistranOrden:function(){var t=this;this.loading=!0,axios.post("/api/laboratorio/anato-patologica/listar-registran-orden").then((function(e){var a=e.data;t.entriesRegistranOrden=a.resultado})).catch((function(t){t.response?t.response.status:t.request})).finally((function(){t.loading=!1}))},getMedicosSolita:function(){var t=this;this.loading=!0,axios.post("/api/laboratorio/anato-patologica/listar-medico-solicita").then((function(e){var a=e.data;t.entriesMedicosSolicita=a.resultado})).catch((function(t){t.response?t.response.status:t.request})).finally((function(){t.loading=!1}))},getTiposNumeracionHistoria:function(){var t=this;this.loading=!0,axios.post("/api/laboratorio/anato-patologica/listar-tipos-numeracion-historia").then((function(e){var a=e.data;t.entriesTiposNumeracionHistoria=a.resultado})).catch((function(t){t.response?t.response.status:t.request})).finally((function(){t.loading=!1}))},searcPacientePorId:function(t){var e=this;this.loading=!0,axios.post("/api/laboratorio/anato-patologica/buscar-paciente-por-id",{param:{idPaciente:t}}).then((function(t){var a=t.data;e.entriesPaciente=a.resultado})).catch((function(t){t.response?t.response.status:t.request})).finally((function(){e.loading=!1}))},atencionesSelecionarPorCuenta:function(){var t=this;this.loading=!0,axios.post("/api/laboratorio/anato-patologica/atenciones-selecionar-por-cuenta",{param:this.search}).then((function(e){var a=e.data;a.resultado.length>0&&(t.entriesAtencion=a.resultado[0])})).catch((function(t){t.response?t.response.status:t.request})).finally((function(){t.loading=!1}))},comprobantePorNroSerie:function(){var t=this;this.loading=!0,axios.post("/api/laboratorio/anato-patologica/buscar-comprobantes-por-nro-serie",{param:this.search}).then((function(e){var a=e.data;a.resultado.length>0&&(t.entriesComprobante=a.resultado[0])})).catch((function(t){t.response?t.response.status:t.request})).finally((function(){t.loading=!1}))},recetasConCabeceraYdetalleSoloCpt:function(){var t=this;this.loading=!0,axios.post("/api/laboratorio/anato-patologica/buscar-detalles-recetas",{param:this.search}).then((function(e){var a=e.data;a.resultado.length>0&&(t.entriesRecetas=a.resultado[0])})).catch((function(t){t.response?t.response.status:t.request})).finally((function(){t.loading=!1}))},addDetalleFacOrden:function(){var t=this;if(-1===this.detalleFacOrden.findIndex((function(e){return e.IdProducto===t.pruebaSelected.IdProducto}))&&this.pruebaSelected.IdProducto){this.pruebaSelected.SubTotal=this.subTotalPrueba;var e={},a=this.pruebaSelected.Nombre;a=(a=a.split("-"))[1],Object.assign(e,this.pruebaSelected,{Nombre:a}),this.detalleFacOrden.unshift(e)}else this.$store.dispatch("SWAL_MESSAGE",{message:"Esta prueba ya se encuentra registrada"});this.pruebaSelected={}},removeDetalleFacOrden:function(t){var e,a=t.IdProducto;e=this.detalleFacOrden.findIndex((function(t){return t.IdProducto===a})),this.detalleFacOrden.splice(e,1)},saveOrden:function(){var t=this;this.loading=!0;var e={param:{IdUsuario:this.$store.getters.GET_USER_ID}};axios.post("/api/laboratorio/anato-patologica/registrar-orden",e).then((function(t){var e=t.data;console.log(e)})).catch((function(t){t.response?t.response.status:t.request})).finally((function(){t.loading=!1}))},clearFormDetalleFacOrden:function(){},save:function(){},close:function(){this.$emit("update:showModal",!1)}}},o=(a("/Kf4"),a("KHd+")),n=Object(o.a)(i,(function(){var t=this,e=t._self._c;return e("v-row",{attrs:{justify:"center"}},[e("v-dialog",{attrs:{persistent:"",fullscreen:"","max-width":"80vw"},model:{value:t.modalState,callback:function(e){t.modalState=e},expression:"modalState"}},[e("v-card",[e("v-card-title",{staticClass:"py-1"},[t._v("\n        "+t._s(t.title)+"\n      ")]),t._v(" "),e("v-card-text",[e("v-row",[e("v-col",{staticClass:"pt-0 px-1",attrs:{cols:"9"}},[e("fieldset",[e("legend",[t._v("Datos de cabecera")]),t._v(" "),e("v-row",[e("v-col",{staticClass:"px-1 pt-1 pb-1 mt-1",attrs:{cols:"3"}},[e("div",{staticClass:"input-group"},[e("span",{staticClass:"input-group-text input-x-small",staticStyle:{width:"5rem !important"}},[t._v("N° Movim:\n                    ")]),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.cabecera.nro_movim,expression:"cabecera.nro_movim"}],staticClass:"form-control input-x-small",staticStyle:{width:"4rem !important"},attrs:{type:"number",disabled:""},domProps:{value:t.cabecera.nro_movim},on:{input:function(e){e.target.composing||t.$set(t.cabecera,"nro_movim",e.target.value)}}})])]),t._v(" "),e("v-col",{staticClass:"px-1 pt-1 pb-1 mt-1",attrs:{cols:"3"}},[e("div",{staticClass:"input-group"},[e("span",{staticClass:"input-group-text input-x-small",staticStyle:{width:"5rem !important"}},[t._v("Estado:\n                    ")]),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.cabecera.estado,expression:"cabecera.estado"}],staticClass:"form-control input-x-small",staticStyle:{width:"6rem !important"},attrs:{type:"text",disabled:""},domProps:{value:t.cabecera.estado},on:{input:function(e){e.target.composing||t.$set(t.cabecera,"estado",e.target.value)}}})])]),t._v(" "),e("v-col",{staticClass:"px-1 pt-1 pb-1 mt-1",attrs:{cols:"3"}},[e("div",{staticClass:"input-group"},[e("span",{staticClass:"input-group-text input-x-small",staticStyle:{width:"5rem !important"}},[t._v("Fech.Reg:\n                    ")]),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.cabecera.fech_reg,expression:"cabecera.fech_reg"}],staticClass:"form-control input-x-small",attrs:{type:"datetime",disabled:""},domProps:{value:t.cabecera.fech_reg},on:{input:function(e){e.target.composing||t.$set(t.cabecera,"fech_reg",e.target.value)}}})])]),t._v(" "),e("v-col",{staticClass:"px-1 pt-1 pb-1 mt-1",attrs:{cols:"3"}},[e("div",{staticClass:"input-group"},[e("span",{staticClass:"input-group-text input-x-small",staticStyle:{width:"5rem !important"}},[t._v("F. CPT:\n                    ")]),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.cabecera.fech_cpt,expression:"cabecera.fech_cpt"}],staticClass:"form-control input-x-small",attrs:{type:"datetime"},domProps:{value:t.cabecera.fech_cpt},on:{input:function(e){e.target.composing||t.$set(t.cabecera,"fech_cpt",e.target.value)}}})])])],1),t._v(" "),e("v-row",[e("v-col",{staticClass:"pt-0 px-2",attrs:{cols:"12"}},[e("fieldset",[e("legend",{staticStyle:{display:"flex !important","justify-content":"space-around !important"}},[e("div",{staticClass:"form-check form-check-inline"},[e("input",{directives:[{name:"model",rawName:"v-model",value:t.tab,expression:"tab"}],staticClass:"form-check-input",attrs:{type:"radio",name:"procedencia",value:"1"},domProps:{checked:t._q(t.tab,"1")},on:{change:function(e){t.tab="1"}}}),t._v(" "),e("label",{staticClass:"form-check-label",attrs:{for:"flexCheckDefault"}},[t._v("\n                          Paciente (Con N° de cuenta)\n                        ")])]),t._v(" "),e("div",{staticClass:"form-check form-check-inline"},[e("input",{directives:[{name:"model",rawName:"v-model",value:t.tab,expression:"tab"}],staticClass:"form-check-input",attrs:{type:"radio",name:"procedencia",value:"0"},domProps:{checked:t._q(t.tab,"0")},on:{change:function(e){t.tab="0"}}}),t._v(" "),e("label",{staticClass:"form-check-label",attrs:{for:"flexCheckDefault"}},[t._v("\n                          Externo (Con Boleta)\n                        ")])])]),t._v(" "),"1"==t.tab?e("v-row",[e("v-col",{staticClass:"mb-1 pb-1",attrs:{cols:"12"}},[e("v-row",[e("v-col",{staticClass:"py-1 pl-2 pr-0",attrs:{cols:"3"}},[e("div",{staticClass:"input-group"},[e("span",{staticClass:"input-group-text input-x-small",staticStyle:{width:"5rem !important"}},[t._v("N° Cuenta:\n                              ")]),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.search.nroCuenta,expression:"search.nroCuenta"}],staticClass:"form-control input-x-small",attrs:{type:"number"},domProps:{value:t.search.nroCuenta},on:{keyup:function(e){return!e.type.indexOf("key")&&t._k(e.keyCode,"enter",13,e.key,"Enter")?null:t.atencionesSelecionarPorCuenta()},input:function(e){e.target.composing||t.$set(t.search,"nroCuenta",e.target.value)}}}),t._v(" "),e("v-btn",{attrs:{"x-small":"",fab:"",id:"btn-x-small"}},[e("v-icon",[t._v("mdi-magnify")])],1)],1)]),t._v(" "),e("v-col",{staticClass:"py-1 pl-1 pr-0",attrs:{cols:"6"}},[e("div",{staticClass:"input-group"},[e("input",{directives:[{name:"model",rawName:"v-model",value:t.atencion.detalles,expression:"atencion.detalles"}],staticClass:"form-control input-x-small",attrs:{type:"text",disabled:""},domProps:{value:t.atencion.detalles},on:{input:function(e){e.target.composing||t.$set(t.atencion,"detalles",e.target.value)}}})])]),t._v(" "),e("v-col",{staticClass:"py-1 pl-2 pr-2",attrs:{cols:"3"}},[e("div",{staticClass:"input-group"},[e("span",{staticClass:"input-group-text input-x-small",staticStyle:{width:"5rem !important"}},[t._v("N° Receta:\n                              ")]),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.search.nroReceta,expression:"search.nroReceta"}],staticClass:"form-control input-x-small",attrs:{type:"number"},domProps:{value:t.search.nroReceta},on:{keyup:function(e){return!e.type.indexOf("key")&&t._k(e.keyCode,"enter",13,e.key,"Enter")?null:t.recetasConCabeceraYdetalleSoloCpt()},input:function(e){e.target.composing||t.$set(t.search,"nroReceta",e.target.value)}}}),t._v(" "),e("v-btn",{attrs:{"x-small":"",fab:"",id:"btn-x-small"}},[e("v-icon",[t._v("mdi-magnify")])],1)],1)])],1),t._v(" "),e("v-row",[e("v-col",{staticClass:"py-1 pl-2 pr-0",attrs:{cols:"9"}},[e("div",{staticClass:"input-group"},[e("span",{staticClass:"input-group-text input-x-small",staticStyle:{width:"7rem !important"}},[t._v("Procedencia:\n                              ")]),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.atencion.servicio.Nombre,expression:"atencion.servicio.Nombre"}],staticClass:"form-control input-x-small",staticStyle:{width:"7rem !important"},attrs:{type:"text",disabled:""},domProps:{value:t.atencion.servicio.Nombre},on:{input:function(e){e.target.composing||t.$set(t.atencion.servicio,"Nombre",e.target.value)}}}),t._v(" "),e("select",{directives:[{name:"model",rawName:"v-model",value:t.atencion.IdFormaPago,expression:"atencion.IdFormaPago"}],staticClass:"form-select form-control input-x-small",staticStyle:{width:"4rem !important"},attrs:{id:"inputGroupSelectPac"},on:{change:function(e){var a=Array.prototype.filter.call(e.target.options,(function(t){return t.selected})).map((function(t){return"_value"in t?t._value:t.value}));t.$set(t.atencion,"IdFormaPago",e.target.multiple?a:a[0])}}},t._l(t.entriesTipFinFarm,(function(a,i){return e("option",{key:i,attrs:{disabled:""},domProps:{value:a.IdTipoFinanciamiento}},[t._v("\n                                  "+t._s(a.Descripcion)+"\n                                ")])})),0)])]),t._v(" "),e("v-col",{staticClass:"py-1 pl-2 pr-0",attrs:{cols:"3"}},[e("div",{staticClass:"form-check form-check-inline"},[e("input",{directives:[{name:"model",rawName:"v-model",value:t.chkOpciones.IAFANoCubre,expression:"chkOpciones.IAFANoCubre"}],staticClass:"form-check-input",attrs:{type:"checkbox",name:"procedencia"},domProps:{checked:Array.isArray(t.chkOpciones.IAFANoCubre)?t._i(t.chkOpciones.IAFANoCubre,null)>-1:t.chkOpciones.IAFANoCubre},on:{change:function(e){var a=t.chkOpciones.IAFANoCubre,i=e.target,o=!!i.checked;if(Array.isArray(a)){var n=t._i(a,null);i.checked?n<0&&t.$set(t.chkOpciones,"IAFANoCubre",a.concat([null])):n>-1&&t.$set(t.chkOpciones,"IAFANoCubre",a.slice(0,n).concat(a.slice(n+1)))}else t.$set(t.chkOpciones,"IAFANoCubre",o)}}}),t._v(" "),e("label",{staticClass:"form-check-label",attrs:{for:"flexCheckDefault"}},[t._v("\n                                IAFA NO CUBRE\n                              ")])])])],1),t._v(" "),e("v-row",[e("v-col",{staticClass:"py-1 pl-2 pr-2",attrs:{cols:"6"}},[e("div",{staticClass:"input-group"},[e("span",{staticClass:"input-group-text input-x-small",staticStyle:{width:"7rem !important"}},[t._v("Fte.Finan/IAFA:\n                              ")]),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.atencion.dFuenteFinanciamiento,expression:"atencion.dFuenteFinanciamiento"}],staticClass:"form-control input-x-small",attrs:{type:"text",disabled:""},domProps:{value:t.atencion.dFuenteFinanciamiento},on:{input:function(e){e.target.composing||t.$set(t.atencion,"dFuenteFinanciamiento",e.target.value)}}})])]),t._v(" "),e("v-col",{staticClass:"py-1 pl-2 pr-2",attrs:{cols:"3"}},[e("div",{staticClass:"input-group"},[e("span",{staticClass:"input-group-text input-x-small",staticStyle:{width:"7rem !important"}},[t._v("N° Cita:\n                              ")]),t._v(" "),e("input",{staticClass:"form-control input-x-small",attrs:{type:"number"}})])])],1)],1)],1):t._e(),t._v(" "),"0"==t.tab?e("v-row",[e("v-col",{staticClass:"mb-1 pb-1",attrs:{cols:"12"}},[e("v-row",[e("v-col",{staticClass:"py-1 pl-2 pr-0",attrs:{cols:"4"}},[e("div",{staticClass:"input-group"},[e("span",{staticClass:"input-group-text input-x-small",staticStyle:{width:"5rem !important"}},[t._v("N° Boleta:\n                              ")]),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.search.serie,expression:"search.serie"}],staticClass:"form-control input-x-small",attrs:{type:"text"},domProps:{value:t.search.serie},on:{input:function(e){e.target.composing||t.$set(t.search,"serie",e.target.value)}}}),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.search.correlativo,expression:"search.correlativo"}],staticClass:"form-control input-x-small",staticStyle:{width:"3rem !important"},attrs:{type:"number"},domProps:{value:t.search.correlativo},on:{keyup:function(e){return!e.type.indexOf("key")&&t._k(e.keyCode,"enter",13,e.key,"Enter")?null:t.comprobantePorNroSerie()},input:function(e){e.target.composing||t.$set(t.search,"correlativo",e.target.value)}}})])]),t._v(" "),e("v-col",{staticClass:"py-1 pl-1 pr-0",attrs:{cols:"5"}}),t._v(" "),e("v-col",{staticClass:"py-1 pl-2 pr-2",attrs:{cols:"3"}},[e("div",{staticClass:"input-group"},[e("span",{staticClass:"input-group-text input-x-small",staticStyle:{width:"5rem !important"}},[t._v("N° Orden:\n                              ")]),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.entriesComprobante.idOrdenPago,expression:"entriesComprobante.idOrdenPago"}],staticClass:"form-control input-x-small",attrs:{type:"number",disabled:""},domProps:{value:t.entriesComprobante.idOrdenPago},on:{input:function(e){e.target.composing||t.$set(t.entriesComprobante,"idOrdenPago",e.target.value)}}})])])],1)],1)],1):t._e(),t._v(" "),e("v-row",[e("v-col",{staticClass:"py-1 pl-2 pr-2",attrs:{cols:"6"}},[e("div",{staticClass:"input-group"},[e("span",{staticClass:"input-group-text input-x-small",staticStyle:{width:"7rem !important"}},[t._v("Registra Orden:\n                          ")]),t._v(" "),e("select",{directives:[{name:"model",rawName:"v-model",value:t.orden.regOrden,expression:"orden.regOrden"}],staticClass:"form-select form-control input-x-small",staticStyle:{width:"4rem !important"},attrs:{id:"inputGroupSelectPac"},on:{change:function(e){var a=Array.prototype.filter.call(e.target.options,(function(t){return t.selected})).map((function(t){return"_value"in t?t._value:t.value}));t.$set(t.orden,"regOrden",e.target.multiple?a:a[0])}}},t._l(t.entriesRegistranOrden,(function(a,i){return e("option",{key:i,domProps:{value:a.IdEmpleado}},[t._v("\n                              "+t._s(a.ApNom)+"\n                            ")])})),0)])])],1),t._v(" "),e("v-row",[e("v-col",{staticClass:"pt-1 pb-3 pl-2 pr-2",attrs:{cols:"6"}},[e("div",{staticClass:"input-group"},[e("span",{staticClass:"input-group-text input-x-small",staticStyle:{width:"7rem !important"}},[t._v("Medico Solicita:\n                          ")]),t._v(" "),e("select",{directives:[{name:"model",rawName:"v-model",value:t.medicoSolitaSelected,expression:"medicoSolitaSelected"}],staticClass:"form-select form-control input-x-small",staticStyle:{width:"4rem !important"},attrs:{id:"inputGroupSelectPac"},on:{change:function(e){var a=Array.prototype.filter.call(e.target.options,(function(t){return t.selected})).map((function(t){return"_value"in t?t._value:t.value}));t.medicoSolitaSelected=e.target.multiple?a:a[0]}}},t._l(t.entriesMedicosSolicita,(function(a,i){return e("option",{key:i,domProps:{value:a}},[t._v("\n                              "+t._s(a.ApNom)+"\n                            ")])})),0)])]),t._v(" "),e("v-col",{staticClass:"pt-1 pb-3 pl-2 pr-2",attrs:{cols:"3"}},[e("div",{staticClass:"input-group"},[e("span",{staticClass:"input-group-text input-x-small",staticStyle:{width:"7rem !important"}},[t._v("N° Colegiatura:\n                          ")]),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.medicoSolitaSelected.Colegiatura,expression:"medicoSolitaSelected.Colegiatura"}],staticClass:"form-control input-x-small",attrs:{type:"text",disabled:""},domProps:{value:t.medicoSolitaSelected.Colegiatura},on:{input:function(e){e.target.composing||t.$set(t.medicoSolitaSelected,"Colegiatura",e.target.value)}}})])])],1)],1)])],1)],1)]),t._v(" "),e("v-col",{staticClass:"pt-0 pb-1 px-1",attrs:{cols:"3"}},[e("fieldset",[e("legend",{staticClass:"pb-0 mb-0"},[t._v("Datos del paciente")]),t._v(" "),e("div",{staticClass:"input-group"},[e("span",{staticClass:"input-group-text input-x-small"},[t._v("N° H.C: ")]),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.datosPaciente.NroHistoriaClinica,expression:"datosPaciente.NroHistoriaClinica"}],staticClass:"form-control input-x-small",attrs:{type:"number",disabled:""},domProps:{value:t.datosPaciente.NroHistoriaClinica},on:{input:function(e){e.target.composing||t.$set(t.datosPaciente,"NroHistoriaClinica",e.target.value)}}}),t._v(" "),e("select",{directives:[{name:"model",rawName:"v-model",value:t.datosPaciente.IdTipoNumeracion,expression:"datosPaciente.IdTipoNumeracion"}],staticClass:"form-select form-control input-x-small",staticStyle:{width:"4rem !important"},attrs:{id:"inputGroupSelectPac"},on:{change:function(e){var a=Array.prototype.filter.call(e.target.options,(function(t){return t.selected})).map((function(t){return"_value"in t?t._value:t.value}));t.$set(t.datosPaciente,"IdTipoNumeracion",e.target.multiple?a:a[0])}}},t._l(t.entriesTiposNumeracionHistoria,(function(a,i){return e("option",{key:i,attrs:{disabled:""},domProps:{value:a.IdTipoNumeracion}},[t._v("\n                    "+t._s(a.DescripcionLarga)+"\n                  ")])})),0)]),t._v(" "),e("div",{staticClass:"input-group mt-1"},[e("span",{staticClass:"input-group-text input-x-small",staticStyle:{width:"8rem !important"}},[t._v("Apellido Paterno:\n                ")]),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.datosPaciente.ApellidoPaterno,expression:"datosPaciente.ApellidoPaterno"}],staticClass:"form-control input-x-small",staticStyle:{width:"8rem !important"},attrs:{type:"text"},domProps:{value:t.datosPaciente.ApellidoPaterno},on:{input:function(e){e.target.composing||t.$set(t.datosPaciente,"ApellidoPaterno",e.target.value)}}})]),t._v(" "),e("div",{staticClass:"input-group mt-1"},[e("span",{staticClass:"input-group-text input-x-small",staticStyle:{width:"8rem !important"}},[t._v("Apellido Materno:\n                ")]),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.datosPaciente.ApellidoMaterno,expression:"datosPaciente.ApellidoMaterno"}],staticClass:"form-control input-x-small",staticStyle:{width:"8rem !important"},attrs:{type:"text"},domProps:{value:t.datosPaciente.ApellidoMaterno},on:{input:function(e){e.target.composing||t.$set(t.datosPaciente,"ApellidoMaterno",e.target.value)}}})]),t._v(" "),e("div",{staticClass:"input-group mt-1"},[e("span",{staticClass:"input-group-text input-x-small",staticStyle:{width:"8rem !important"}},[t._v("Primer Nombre:\n                ")]),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.datosPaciente.PrimerNombre,expression:"datosPaciente.PrimerNombre"}],staticClass:"form-control input-x-small",staticStyle:{width:"8rem !important"},attrs:{type:"text"},domProps:{value:t.datosPaciente.PrimerNombre},on:{input:function(e){e.target.composing||t.$set(t.datosPaciente,"PrimerNombre",e.target.value)}}})]),t._v(" "),e("div",{staticClass:"input-group mt-1"},[e("span",{staticClass:"input-group-text input-x-small",staticStyle:{width:"8rem !important"}},[t._v("Segundo Nombre:\n                ")]),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.datosPaciente.SegundoNombre,expression:"datosPaciente.SegundoNombre"}],staticClass:"form-control input-x-small",staticStyle:{width:"8rem !important"},attrs:{type:"text"},domProps:{value:t.datosPaciente.SegundoNombre},on:{input:function(e){e.target.composing||t.$set(t.datosPaciente,"SegundoNombre",e.target.value)}}})]),t._v(" "),e("div",{staticClass:"input-group mt-1"},[e("span",{staticClass:"input-group-text input-x-small",staticStyle:{width:"8rem !important"}},[t._v("Sexo:")]),t._v(" "),e("select",{directives:[{name:"model",rawName:"v-model",value:t.datosPaciente.IdTipoSexo,expression:"datosPaciente.IdTipoSexo"}],staticClass:"form-select form-control input-x-small",attrs:{id:"inputGroupSelectPac"},on:{change:function(e){var a=Array.prototype.filter.call(e.target.options,(function(t){return t.selected})).map((function(t){return"_value"in t?t._value:t.value}));t.$set(t.datosPaciente,"IdTipoSexo",e.target.multiple?a:a[0])}}},[e("option",{attrs:{disabled:"",selected:""}},[t._v("Seleccione sexo...")]),t._v(" "),e("option",{attrs:{disabled:"",value:"1"}},[t._v("Masculino")]),t._v(" "),e("option",{attrs:{disabled:"",value:"2"}},[t._v("Femenino")])])]),t._v(" "),e("div",{staticClass:"input-group mt-1"},[e("span",{staticClass:"input-group-text input-x-small",staticStyle:{width:"7rem !important"}},[t._v("F.Nacimiento:\n                ")]),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.datosPaciente.FechaNacimiento,expression:"datosPaciente.FechaNacimiento"}],staticClass:"form-control input-x-small",attrs:{type:"date",id:"dateOfPadding"},domProps:{value:t.datosPaciente.FechaNacimiento},on:{input:function(e){e.target.composing||t.$set(t.datosPaciente,"FechaNacimiento",e.target.value)}}}),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.datosPaciente.HoraNac,expression:"datosPaciente.HoraNac"}],staticClass:"form-control input-x-small",attrs:{type:"time",id:"timeOfPadding"},domProps:{value:t.datosPaciente.HoraNac},on:{input:function(e){e.target.composing||t.$set(t.datosPaciente,"HoraNac",e.target.value)}}})]),t._v(" "),e("div",{staticClass:"input-group mt-1",staticStyle:{width:"8rem !important"}},[e("span",{staticClass:"input-group-text input-x-small",staticStyle:{width:"5rem !important"}},[t._v("Edad:\n                ")]),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.datosPaciente.Edad,expression:"datosPaciente.Edad"}],staticClass:"form-control input-x-small",attrs:{type:"text",disabled:""},domProps:{value:t.datosPaciente.Edad},on:{input:function(e){e.target.composing||t.$set(t.datosPaciente,"Edad",e.target.value)}}})])])])],1),t._v(" "),e("v-row",[e("v-col",{staticClass:"pt-0 pb-1 px-1",attrs:{cols:"2"}},[e("div",{staticClass:"input-group"},[e("span",{staticClass:"input-group-text input-x-small",staticStyle:{width:"5rem !important"}},[t._v("FUM:\n              ")]),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.cabecera.fech_reg,expression:"cabecera.fech_reg"}],staticClass:"form-control input-x-small",attrs:{type:"date",id:"dateOfPadding",disabled:""},domProps:{value:t.cabecera.fech_reg},on:{input:function(e){e.target.composing||t.$set(t.cabecera,"fech_reg",e.target.value)}}})])]),t._v(" "),e("v-col",{staticClass:"pt-0 pb-1 px-1",attrs:{cols:"2"}},[e("div",{staticClass:"input-group"},[e("span",{staticClass:"input-group-text input-x-small",staticStyle:{width:"7rem !important"}},[t._v("EG:\n              ")]),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.cabecera.estado,expression:"cabecera.estado"}],staticClass:"form-control input-x-small",attrs:{type:"text"},domProps:{value:t.cabecera.estado},on:{input:function(e){e.target.composing||t.$set(t.cabecera,"estado",e.target.value)}}})])])],1),t._v(" "),e("v-row",[e("v-col",{staticClass:"pt-0 px-1"},[e("fieldset",[e("legend",[t._v("Registro de Pruebas")]),t._v(" "),e("v-row",[e("v-col",{staticClass:"pt-0 px-1",attrs:{cols:"3"}},[e("div",{staticClass:"input-group"},[e("v-autocomplete",{attrs:{dense:"",solo:"","hide-details":"","single-line":"",label:"Seleccione prueba",id:"autocomplete",items:t.pruebasItems,"item-value":"IdProducto","item-text":"Nombre","return-object":"",clearable:""},model:{value:t.pruebaSelected,callback:function(e){t.pruebaSelected=e},expression:"pruebaSelected"}})],1)]),t._v(" "),e("v-col",{staticClass:"pt-0 px-1",attrs:{cols:"2"}},[e("div",{staticClass:"input-group"},[e("span",{staticClass:"input-group-text",staticStyle:{width:"7rem !important"}},[t._v("Cantidad:\n                    ")]),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.pruebaSelected.Cantidad,expression:"pruebaSelected.Cantidad"}],staticClass:"form-control",attrs:{type:"number",min:"1"},domProps:{value:t.pruebaSelected.Cantidad},on:{input:function(e){e.target.composing||t.$set(t.pruebaSelected,"Cantidad",e.target.value)}}})])]),t._v(" "),e("v-col",{staticClass:"pt-0 px-1",attrs:{cols:"2"}},[e("div",{staticClass:"input-group"},[e("span",{staticClass:"input-group-text",staticStyle:{width:"7rem !important"}},[t._v("Precio UNI.:\n                    ")]),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.pruebaSelected.PrecioUnitario,expression:"pruebaSelected.PrecioUnitario"}],staticClass:"form-control",attrs:{type:"number",disabled:""},domProps:{value:t.pruebaSelected.PrecioUnitario},on:{input:function(e){e.target.composing||t.$set(t.pruebaSelected,"PrecioUnitario",e.target.value)}}})])]),t._v(" "),e("v-col",{staticClass:"pt-0 px-1",attrs:{cols:"2"}},[e("div",{staticClass:"input-group"},[e("span",{staticClass:"input-group-text",staticStyle:{width:"7rem !important"}},[t._v("Sub-Total:\n                    ")]),t._v(" "),e("input",{directives:[{name:"model",rawName:"v-model",value:t.subTotalPrueba,expression:"subTotalPrueba"}],staticClass:"form-control",attrs:{type:"number",disabled:""},domProps:{value:t.subTotalPrueba},on:{input:function(e){e.target.composing||(t.subTotalPrueba=e.target.value)}}})])]),t._v(" "),e("v-col",{staticClass:"pt-0 px-1",attrs:{cols:"3"}},[e("div",{staticClass:"input-group"},[e("span",{staticClass:"input-group-text",staticStyle:{width:"7rem !important"}},[t._v("Observación:\n                    ")]),t._v(" "),e("textarea",{directives:[{name:"model",rawName:"v-model",value:t.pruebaSelected.Observacion,expression:"pruebaSelected.Observacion"}],staticClass:"form-control",attrs:{rows:"1"},domProps:{value:t.pruebaSelected.Observacion},on:{input:function(e){e.target.composing||t.$set(t.pruebaSelected,"Observacion",e.target.value)}}}),t._v(" "),e("v-btn",{staticClass:"ml-2",attrs:{"x-small":"",fab:"",color:"primary",disabled:!t.pruebaSelected.IdProducto},on:{click:t.addDetalleFacOrden}},[e("v-icon",[t._v("mdi-plus")])],1)],1)])],1)],1)])],1),t._v(" "),e("v-row",[e("v-col",{staticClass:"pt-0 mt-0"},[e("div",{staticClass:"scroll"},[e("table",{staticClass:"table"},[e("thead",[e("tr",[e("th",{attrs:{width:"5%"}},[t._v("Código")]),t._v(" "),e("th",[t._v("Descripción")]),t._v(" "),e("th",{attrs:{width:"5%"}},[t._v("Cantidad")]),t._v(" "),e("th",{attrs:{width:"5%"}},[t._v("P.U.(S/.)")]),t._v(" "),e("th",{attrs:{width:"5%"}},[t._v("Sub Total")]),t._v(" "),e("th",{attrs:{width:"10%"}},[t._v("Resultado Automático")]),t._v(" "),e("th",{attrs:{width:"25%"}},[t._v("Obs. Receta")]),t._v(" "),e("th",{attrs:{width:"3%"}})])]),t._v(" "),e("tbody",t._l(t.detalleFacOrden,(function(a,i){return e("tr",{key:i},[e("td",[t._v(t._s(a.Codigo))]),t._v(" "),e("td",[t._v(t._s(a.Nombre))]),t._v(" "),e("td",[t._v(t._s(a.Cantidad))]),t._v(" "),e("td",[t._v("S/."+t._s(parseFloat(a.PrecioUnitario)))]),t._v(" "),e("td",[t._v("S/."+t._s(a.SubTotal))]),t._v(" "),e("td",[e("input",{staticClass:"blue--color",attrs:{type:"checkbox",disabled:""},domProps:{checked:0!=a.ResultadoAutomatico}})]),t._v(" "),e("td",[t._v(t._s(a.Observacion))]),t._v(" "),e("td",[e("v-btn",{staticClass:"error",attrs:{"x-small":"",fab:"",id:"btn-x-small"},on:{click:function(e){return t.removeDetalleFacOrden(a)}}},[e("v-icon",[t._v("mdi-minus")])],1)],1)])})),0)])])])],1)],1),t._v(" "),e("v-card-actions",{staticClass:"justify-center"},[e("v-btn",{attrs:{color:"primary"},on:{click:function(e){return t.saveOrden()}}},[t._v(" ACEPTAR ")]),t._v(" "),e("v-btn",{attrs:{color:"error"},on:{click:function(e){return t.close()}}},[t._v(" CANCELAR ")])],1)],1)],1)],1)}),[],!1,null,"48072335",null);e.default=n.exports}}]);
>>>>>>> e1abcd1db954a3c05d797102808f5d8b656a4fa3
