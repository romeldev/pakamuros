<<<<<<< HEAD
(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[9],{

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=script&lang=js&":
/*!*****************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=script&lang=js& ***!
  \*****************************************************************************************************************************************************************************************************/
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
      "default": "CREATE"
    }
  },
  components: {},
  data: function data() {
    return {
      loading: false,
      dialogoBusquedaPac: false,
      editedItem: {
        withDetails: true,
        fecha: null,
        tipo_flujo: 0
      },
      tipos_contenedores: [{
        value: 0,
        text: "TODOS"
      }, {
        value: 1,
        text: "RED"
      }, {
        value: 2,
        text: "CILINDRO"
      }],
      errors: []
    };
  },
  computed: {
    formTitle: function formTitle() {
      return this.actions === "CREATE" ? "Reporte Producción Diaria" : "Formulario actualizar ubicación";
    },
    max_day: function max_day() {
      /*let d = new Date();
      d.setDate(d.getDate() - 1);*/
      return Moment(new Date()).format("YYYY-MM-DD");
    },
    dialogState: {
      get: function get() {
        if (this.dialog) {
          this.$emit("update:actions", "CREATE");
          this.initState();
        }
        return this.dialog;
      },
      set: function set(val) {
        if (val === false) {
          this.$emit("update:actions", "SUCCESS");
          this.errors = [];
        }
        this.$emit("update:dialog", val);
      }
    }
  },
  watch: {},
  mounted: function mounted() {
    this.initState();
  },
  methods: {
    initState: function initState() {
      var date = Moment(new Date()).format("YYYY-MM-DD HH:mm");
      this.editedItem.fecha = date.substr(0, 10);
    },
    save: function save() {
      this.loading = true;
      var url = this.editedItem.withDetails ? "/oxigeno/prescripcion/reporte/fecha-detallado" : "/oxigeno/prescripcion/reporte/fecha";
      window.open("".concat(url, "?tipo_flujo=").concat(this.editedItem.tipo_flujo, "&fecha=").concat(this.editedItem.fecha), "_blank");
      this.dialogState = false;
    }
  }
});

/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=template&id=2078d65e&scoped=true&":
/*!***************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=template&id=2078d65e&scoped=true& ***!
  \***************************************************************************************************************************************************************************************************************************************************************************************/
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
      "max-width": "350px"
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
    staticClass: "pt-2 pb-0 pr-1",
    attrs: {
      cols: "12"
    }
  }, [_c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.editedItem.withDetails,
      expression: "editedItem.withDetails"
    }],
    attrs: {
      type: "checkbox"
    },
    domProps: {
      checked: Array.isArray(_vm.editedItem.withDetails) ? _vm._i(_vm.editedItem.withDetails, null) > -1 : _vm.editedItem.withDetails
    },
    on: {
      change: function change($event) {
        var $$a = _vm.editedItem.withDetails,
          $$el = $event.target,
          $$c = $$el.checked ? true : false;
        if (Array.isArray($$a)) {
          var $$v = null,
            $$i = _vm._i($$a, $$v);
          if ($$el.checked) {
            $$i < 0 && _vm.$set(_vm.editedItem, "withDetails", $$a.concat([$$v]));
          } else {
            $$i > -1 && _vm.$set(_vm.editedItem, "withDetails", $$a.slice(0, $$i).concat($$a.slice($$i + 1)));
          }
        } else {
          _vm.$set(_vm.editedItem, "withDetails", $$c);
        }
      }
    }
  }), _vm._v(" "), _c("label", {
    attrs: {
      "for": "vehicle3"
    }
  }, [_vm._v(" DETALLADO")])]), _vm._v(" "), _c("v-col", {
    staticClass: "pt-2 pb-0 pr-1",
    attrs: {
      cols: "12"
    }
  }, [_c("v-select", {
    attrs: {
      dense: "",
      outlined: "",
      "hide-details": "",
      "auto-select-first": "",
      label: "Tipo de contenedor",
      items: _vm.tipos_contenedores,
      "item-value": "value",
      "item-text": "text"
    },
    model: {
      value: _vm.editedItem.tipo_flujo,
      callback: function callback($$v) {
        _vm.$set(_vm.editedItem, "tipo_flujo", $$v);
      },
      expression: "editedItem.tipo_flujo"
    }
  })], 1), _vm._v(" "), _c("v-col", {
    staticClass: "py-1 pr-1",
    attrs: {
      cols: "12"
    }
  }, [_c("v-text-field", {
    attrs: {
      type: "date",
      max: _vm.max_day,
      "error-messages": _vm.errors.fecha,
      placeholder: "día/mes/año",
      label: "Fecha producción"
    },
    model: {
      value: _vm.editedItem.fecha,
      callback: function callback($$v) {
        _vm.$set(_vm.editedItem, "fecha", $$v);
      },
      expression: "editedItem.fecha"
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
        return _vm.save();
      }
    }
  }, [_vm._v("GENERAR REPORTE")])], 1)], 1)], 1);
};
var staticRenderFns = [];
render._withStripped = true;


/***/ }),

/***/ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=style&index=0&id=2078d65e&scoped=true&lang=css&":
/*!************************************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/css-loader??ref--6-1!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src??ref--6-2!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=style&index=0&id=2078d65e&scoped=true&lang=css& ***!
  \************************************************************************************************************************************************************************************************************************************************************************************************************************************/
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {

exports = module.exports = __webpack_require__(/*! ../../../../../node_modules/css-loader/lib/css-base.js */ "./node_modules/css-loader/lib/css-base.js")(false);
// imports


// module
exports.push([module.i, "\n.input-x-small[data-v-2078d65e] {\r\n  height: 1.5rem !important;\r\n  width: 10rem !important;\r\n  font-size: 0.8rem !important;\n}\n.span-x-small[data-v-2078d65e] {\r\n  height: 1.5rem !important;\r\n  width: 7rem !important;\r\n  font-size: 0.8rem !important;\n}\n.width-input-x-small[data-v-2078d65e] {\r\n  width: 10rem !important;\r\n  font-size: 0.8rem !important;\n}\n.height-input-x-small[data-v-2078d65e] {\r\n  height: 1.5rem !important;\r\n  font-size: 0.8rem !important;\n}\n#btn-x-small[data-v-2078d65e] {\r\n  width: 1.5rem;\r\n  height: 1.5rem;\n}\r\n", ""]);

// exports


/***/ }),

/***/ "./node_modules/style-loader/index.js!./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=style&index=0&id=2078d65e&scoped=true&lang=css&":
/*!****************************************************************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/style-loader!./node_modules/css-loader??ref--6-1!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src??ref--6-2!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=style&index=0&id=2078d65e&scoped=true&lang=css& ***!
  \****************************************************************************************************************************************************************************************************************************************************************************************************************************************************************/
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {


var content = __webpack_require__(/*! !../../../../../node_modules/css-loader??ref--6-1!../../../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../../../node_modules/postcss-loader/src??ref--6-2!../../../../../node_modules/vue-loader/lib??vue-loader-options!./PrescripcionProductionReport.vue?vue&type=style&index=0&id=2078d65e&scoped=true&lang=css& */ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=style&index=0&id=2078d65e&scoped=true&lang=css&");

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

/***/ "./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue":
/*!********************************************************************************!*\
  !*** ./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue ***!
  \********************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _PrescripcionProductionReport_vue_vue_type_template_id_2078d65e_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./PrescripcionProductionReport.vue?vue&type=template&id=2078d65e&scoped=true& */ "./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=template&id=2078d65e&scoped=true&");
/* harmony import */ var _PrescripcionProductionReport_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./PrescripcionProductionReport.vue?vue&type=script&lang=js& */ "./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _PrescripcionProductionReport_vue_vue_type_style_index_0_id_2078d65e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ./PrescripcionProductionReport.vue?vue&type=style&index=0&id=2078d65e&scoped=true&lang=css& */ "./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=style&index=0&id=2078d65e&scoped=true&lang=css&");
/* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! ../../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");






/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_3__["default"])(
  _PrescripcionProductionReport_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _PrescripcionProductionReport_vue_vue_type_template_id_2078d65e_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"],
  _PrescripcionProductionReport_vue_vue_type_template_id_2078d65e_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  "2078d65e",
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=script&lang=js&":
/*!*********************************************************************************************************!*\
  !*** ./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=script&lang=js& ***!
  \*********************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionProductionReport_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/babel-loader/lib??ref--4-0!../../../../../node_modules/vue-loader/lib??vue-loader-options!./PrescripcionProductionReport.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionProductionReport_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=style&index=0&id=2078d65e&scoped=true&lang=css&":
/*!*****************************************************************************************************************************************!*\
  !*** ./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=style&index=0&id=2078d65e&scoped=true&lang=css& ***!
  \*****************************************************************************************************************************************/
/*! no static exports found */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionProductionReport_vue_vue_type_style_index_0_id_2078d65e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/style-loader!../../../../../node_modules/css-loader??ref--6-1!../../../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../../../node_modules/postcss-loader/src??ref--6-2!../../../../../node_modules/vue-loader/lib??vue-loader-options!./PrescripcionProductionReport.vue?vue&type=style&index=0&id=2078d65e&scoped=true&lang=css& */ "./node_modules/style-loader/index.js!./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=style&index=0&id=2078d65e&scoped=true&lang=css&");
/* harmony import */ var _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionProductionReport_vue_vue_type_style_index_0_id_2078d65e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionProductionReport_vue_vue_type_style_index_0_id_2078d65e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__);
/* harmony reexport (unknown) */ for(var __WEBPACK_IMPORT_KEY__ in _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionProductionReport_vue_vue_type_style_index_0_id_2078d65e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__) if(["default"].indexOf(__WEBPACK_IMPORT_KEY__) < 0) (function(key) { __webpack_require__.d(__webpack_exports__, key, function() { return _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionProductionReport_vue_vue_type_style_index_0_id_2078d65e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__[key]; }) }(__WEBPACK_IMPORT_KEY__));


/***/ }),

/***/ "./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=template&id=2078d65e&scoped=true&":
/*!***************************************************************************************************************************!*\
  !*** ./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=template&id=2078d65e&scoped=true& ***!
  \***************************************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionProductionReport_vue_vue_type_template_id_2078d65e_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/babel-loader/lib??ref--4-0!../../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../../../node_modules/vue-loader/lib??vue-loader-options!./PrescripcionProductionReport.vue?vue&type=template&id=2078d65e&scoped=true& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=template&id=2078d65e&scoped=true&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionProductionReport_vue_vue_type_template_id_2078d65e_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionProductionReport_vue_vue_type_template_id_2078d65e_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ })

}]);
=======
(window.webpackJsonp=window.webpackJsonp||[]).push([[9],{"9EdJ":function(t,e,a){"use strict";a("QT/n")},Jx26:function(t,e,a){"use strict";a.r(e);var i={props:{dialog:{type:Boolean,default:!1},actions:{type:String,default:"CREATE"}},components:{},data:function(){return{loading:!1,dialogoBusquedaPac:!1,editedItem:{withDetails:!0,fecha:null,tipo_flujo:0},tipos_contenedores:[{value:0,text:"TODOS"},{value:1,text:"RED"},{value:2,text:"CILINDRO"}],errors:[]}},computed:{formTitle:function(){return"CREATE"===this.actions?"Reporte Producción Diaria":"Formulario actualizar ubicación"},max_day:function(){return Moment(new Date).format("YYYY-MM-DD")},dialogState:{get:function(){return this.dialog&&(this.$emit("update:actions","CREATE"),this.initState()),this.dialog},set:function(t){!1===t&&(this.$emit("update:actions","SUCCESS"),this.errors=[]),this.$emit("update:dialog",t)}}},watch:{},mounted:function(){this.initState()},methods:{initState:function(){var t=Moment(new Date).format("YYYY-MM-DD HH:mm");this.editedItem.fecha=t.substr(0,10)},save:function(){this.loading=!0;var t=this.editedItem.withDetails?"/oxigeno/prescripcion/reporte/fecha-detallado":"/oxigeno/prescripcion/reporte/fecha";window.open("".concat(t,"?tipo_flujo=").concat(this.editedItem.tipo_flujo,"&fecha=").concat(this.editedItem.fecha),"_blank"),this.dialogState=!1}}},o=(a("9EdJ"),a("KHd+")),s=Object(o.a)(i,(function(){var t=this,e=t._self._c;return e("v-dialog",{attrs:{"max-width":"350px"},model:{value:t.dialogState,callback:function(e){t.dialogState=e},expression:"dialogState"}},[e("v-card",[e("v-card-title",[e("span",{staticClass:"headline"},[t._v(t._s(t.formTitle))])]),t._v(" "),e("v-card-text",[e("v-row",[e("v-col",{staticClass:"pt-2 pb-0 pr-1",attrs:{cols:"12"}},[e("input",{directives:[{name:"model",rawName:"v-model",value:t.editedItem.withDetails,expression:"editedItem.withDetails"}],attrs:{type:"checkbox"},domProps:{checked:Array.isArray(t.editedItem.withDetails)?t._i(t.editedItem.withDetails,null)>-1:t.editedItem.withDetails},on:{change:function(e){var a=t.editedItem.withDetails,i=e.target,o=!!i.checked;if(Array.isArray(a)){var s=t._i(a,null);i.checked?s<0&&t.$set(t.editedItem,"withDetails",a.concat([null])):s>-1&&t.$set(t.editedItem,"withDetails",a.slice(0,s).concat(a.slice(s+1)))}else t.$set(t.editedItem,"withDetails",o)}}}),t._v(" "),e("label",{attrs:{for:"vehicle3"}},[t._v(" DETALLADO")])]),t._v(" "),e("v-col",{staticClass:"pt-2 pb-0 pr-1",attrs:{cols:"12"}},[e("v-select",{attrs:{dense:"",outlined:"","hide-details":"","auto-select-first":"",label:"Tipo de contenedor",items:t.tipos_contenedores,"item-value":"value","item-text":"text"},model:{value:t.editedItem.tipo_flujo,callback:function(e){t.$set(t.editedItem,"tipo_flujo",e)},expression:"editedItem.tipo_flujo"}})],1),t._v(" "),e("v-col",{staticClass:"py-1 pr-1",attrs:{cols:"12"}},[e("v-text-field",{attrs:{type:"date",max:t.max_day,"error-messages":t.errors.fecha,placeholder:"día/mes/año",label:"Fecha producción"},model:{value:t.editedItem.fecha,callback:function(e){t.$set(t.editedItem,"fecha",e)},expression:"editedItem.fecha"}})],1)],1)],1),t._v(" "),e("v-card-actions",[e("v-spacer"),t._v(" "),e("v-btn",{attrs:{color:"error"},on:{click:function(e){t.dialogState=!1}}},[t._v("CANCELAR")]),t._v(" "),e("v-btn",{attrs:{color:"primary"},on:{click:function(e){return t.save()}}},[t._v("GENERAR REPORTE")])],1)],1)],1)}),[],!1,null,"e79cab18",null);e.default=s.exports},POny:function(t,e,a){(t.exports=a("I1BE")(!1)).push([t.i,".input-x-small[data-v-e79cab18]{width:10rem!important}.input-x-small[data-v-e79cab18],.span-x-small[data-v-e79cab18]{height:1.5rem!important;font-size:.8rem!important}.span-x-small[data-v-e79cab18]{width:7rem!important}.width-input-x-small[data-v-e79cab18]{width:10rem!important;font-size:.8rem!important}.height-input-x-small[data-v-e79cab18]{height:1.5rem!important;font-size:.8rem!important}#btn-x-small[data-v-e79cab18]{width:1.5rem;height:1.5rem}",""])},"QT/n":function(t,e,a){var i=a("POny");"string"==typeof i&&(i=[[t.i,i,""]]);var o={hmr:!0,transform:void 0,insertInto:void 0};a("aET+")(i,o);i.locals&&(t.exports=i.locals)}}]);
>>>>>>> bd5632abd78b08b81d9ebfcae87db800efd7d5c7
