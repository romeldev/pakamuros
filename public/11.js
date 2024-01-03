(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[11],{

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/Example.vue?vue&type=script&lang=js&":
/*!*************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/Example.vue?vue&type=script&lang=js& ***!
  \*************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _moduleCE_components_Admision_AdmisionForm_vue__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! @moduleCE/components/Admision/AdmisionForm.vue */ "./Modules/ConsultaExterna/Resources/assets/js/components/Admision/AdmisionForm.vue");
/* harmony import */ var _Modules_ConsultaExterna_Resources_assets_js_components_Admision_PrintTicket_vue__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ../../../Modules/ConsultaExterna/Resources/assets/js/components/Admision/PrintTicket.vue */ "./Modules/ConsultaExterna/Resources/assets/js/components/Admision/PrintTicket.vue");


/* harmony default export */ __webpack_exports__["default"] = ({
  components: {
    AdmisionForm: _moduleCE_components_Admision_AdmisionForm_vue__WEBPACK_IMPORTED_MODULE_0__["default"],
    PrintTicket: _Modules_ConsultaExterna_Resources_assets_js_components_Admision_PrintTicket_vue__WEBPACK_IMPORTED_MODULE_1__["default"]
  },
  data: function data() {
    return {
      form: new Form({
        IdProgramacion: '31653'
      })
    };
  },
  mounted: function mounted() {
    var _this = this;
    this.$nextTick(function () {
      // this.onSearch()

      _this.$refs.PrintTicket.open(646631);
    });
  },
  methods: {
    onSearch: function onSearch() {
      // this.$refs.AdmisionForm.open({action: 'delete', item: {
      //     IdAtencion: null, // adicional hoy
      // }})

      // this.$refs.AdmisionForm.open({action: 'create', item: {
      //     IdProgramacion: 35631,
      //     HoraInicio: '11:00',
      //     HoraFin: '11:15',
      // }})

      // this.$refs.AdmisionForm.open({action: 'create', item: {
      //     IdProgramacion: 35631,
      //     HoraInicio: '11:30',
      //     HoraFin: '11:45',
      // }})

      this.$refs.AdmisionForm.open({
        action: 'create',
        item: {
          IdProgramacion: 36688,
          HoraInicio: '12:00',
          HoraFin: '12:15',
          EsCitaAdicional: true
        }
      });

      // this.$refs.AdmisionForm.open({action: 'edit', item: {
      //     IdAtencion: 640968,
      // }})

      // this.$refs.AdmisionForm.open({action: 'delete', item: {
      //     IdAtencion: 640968,
      // }})

      // this.$refs.AdmisionForm.open({action: 'delete', item: {
      //     IdAtencion: 634489, // ya atendido el 4 de dic
      // }})
    }
  }
});

/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/Example.vue?vue&type=template&id=b1583eca&":
/*!***********************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/Example.vue?vue&type=template&id=b1583eca& ***!
  \***********************************************************************************************************************************************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "render", function() { return render; });
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return staticRenderFns; });
var render = function render() {
  var _vm = this,
    _c = _vm._self._c;
  return _c("v-card", {
    staticClass: "mx-auto mt-5",
    attrs: {
      width: "300",
      outlined: ""
    }
  }, [_c("v-card-text", [_c("v-text-field", {
    attrs: {
      dense: "",
      outlined: "",
      label: "IdProgramacion",
      "hide-details": "auto",
      error: _vm.form.errors.has("IdProgramacion"),
      "error-messages": _vm.form.errors.get("IdProgramacion"),
      "append-icon": "mdi-magnify"
    },
    on: {
      "click:append": function clickAppend($event) {
        return _vm.onSearch();
      }
    },
    model: {
      value: _vm.form.IdProgramacion,
      callback: function callback($$v) {
        _vm.$set(_vm.form, "IdProgramacion", $$v);
      },
      expression: "form.IdProgramacion"
    }
  })], 1), _vm._v(" "), _c("AdmisionForm", {
    ref: "AdmisionForm"
  }), _vm._v(" "), _c("PrintTicket", {
    ref: "PrintTicket"
  })], 1);
};
var staticRenderFns = [];
render._withStripped = true;


/***/ }),

/***/ "./resources/js/views/Example.vue":
/*!****************************************!*\
  !*** ./resources/js/views/Example.vue ***!
  \****************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _Example_vue_vue_type_template_id_b1583eca___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./Example.vue?vue&type=template&id=b1583eca& */ "./resources/js/views/Example.vue?vue&type=template&id=b1583eca&");
/* harmony import */ var _Example_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./Example.vue?vue&type=script&lang=js& */ "./resources/js/views/Example.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");





/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__["default"])(
  _Example_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _Example_vue_vue_type_template_id_b1583eca___WEBPACK_IMPORTED_MODULE_0__["render"],
  _Example_vue_vue_type_template_id_b1583eca___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  null,
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/views/Example.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/views/Example.vue?vue&type=script&lang=js&":
/*!*****************************************************************!*\
  !*** ./resources/js/views/Example.vue?vue&type=script&lang=js& ***!
  \*****************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Example_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../node_modules/babel-loader/lib??ref--4-0!../../../node_modules/vue-loader/lib??vue-loader-options!./Example.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/Example.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Example_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/views/Example.vue?vue&type=template&id=b1583eca&":
/*!***********************************************************************!*\
  !*** ./resources/js/views/Example.vue?vue&type=template&id=b1583eca& ***!
  \***********************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_Example_vue_vue_type_template_id_b1583eca___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../node_modules/babel-loader/lib??ref--4-0!../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../node_modules/vue-loader/lib??vue-loader-options!./Example.vue?vue&type=template&id=b1583eca& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/Example.vue?vue&type=template&id=b1583eca&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_Example_vue_vue_type_template_id_b1583eca___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_Example_vue_vue_type_template_id_b1583eca___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ })

}]);