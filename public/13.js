<<<<<<< HEAD
(window.webpackJsonp=window.webpackJsonp||[]).push([[13],{"/DJo":function(e,t,s){"use strict";s.r(t);var a={props:{value:{type:Object,default:new Object}},data:function(){return{dialog:!1,loading:!1,newRespuesta:null,RespHeaders:[]}},mounted:function(){this.RespHeaders=[{value:"respuesta",text:"Descripcion"},{value:"actions",text:"",width:"2rem"}]},methods:{addRespuesta:function(){var e=this;if(this.newRespuesta){-1===this.value.respuestasRePregunta.findIndex((function(t){return t.respuesta===e.newRespuesta}))?(this.value.respuestasRePregunta.push({respuesta:this.newRespuesta.toUpperCase()}),this.newRespuesta=null,this.$emit("updated")):window.alert("Respuesta ya registrada")}},removeRespuesta:function(e){var t;-1!=(t=this.value.respuestasRePregunta.findIndex((function(t){return t.respuesta===e.respuesta})))&&(this.value.respuestasRePregunta.splice(t,1),this.$emit("updated"))}}},n=s("KHd+"),r=Object(n.a)(a,(function(){var e=this,t=e._self._c;return t("div",[t("v-dialog",{attrs:{width:"50rem"},scopedSlots:e._u([{key:"activator",fn:function(s){var a=s.on,n=s.attrs;return[t("v-btn",e._g(e._b({attrs:{color:"primary",dark:"","x-small":""}},"v-btn",n,!1),a),[e._v("\n                RESPONDER\n            ")])]}}]),model:{value:e.dialog,callback:function(t){e.dialog=t},expression:"dialog"}},[e._v(" "),t("v-card",[t("v-card-title",[e._v("\n                "+e._s(e.value.pregunta)+"\n                "),t("b",[e._v(e._s(e.value.repregunta))])]),e._v(" "),t("v-card-title",[t("v-text-field",{attrs:{solo:"","single-line":"","hide-details":"",clearable:"",label:"Respuesta","append-outer-icon":"mdi-plus-circle-outline"},on:{"click:append-outer":function(t){return e.addRespuesta()},keyup:function(t){return!t.type.indexOf("key")&&e._k(t.keyCode,"enter",13,t.key,"Enter")?null:e.addRespuesta()}},model:{value:e.newRespuesta,callback:function(t){e.newRespuesta=t},expression:"newRespuesta"}})],1),e._v(" "),t("v-card-text",[t("div",{staticClass:"row"},[t("div",{staticClass:"col-12"},[t("v-data-table",{attrs:{dense:"",headers:e.RespHeaders,items:e.value.respuestasRePregunta,loading:e.loading,"loading-text":"Cargando...","footer-props":{"items-per-page-options":[5]},"items-per-page":5},scopedSlots:e._u([{key:"item.actions",fn:function(s){var a=s.item;return[t("v-btn",{attrs:{icon:""},on:{click:function(t){return e.removeRespuesta(a)}}},[t("v-icon",{attrs:{color:"error"}},[e._v("mdi-minus-circle-outline")])],1)]}}])})],1)])]),e._v(" "),t("v-divider"),e._v(" "),t("v-card-actions",[t("v-spacer"),e._v(" "),t("v-btn",{attrs:{color:"error",text:""},on:{click:function(t){e.dialog=!1}}},[e._v(" Cerrar ")])],1)],1)],1)],1)}),[],!1,null,null,null);t.default=r.exports}}]);
=======
<<<<<<< HEAD
(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[13],{

/***/ "./Modules/BancoSangre/Resources/assets/js/components/seleccion/form/RepreguntaForm.vue":
/*!**********************************************************************************************!*\
  !*** ./Modules/BancoSangre/Resources/assets/js/components/seleccion/form/RepreguntaForm.vue ***!
  \**********************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _RepreguntaForm_vue_vue_type_template_id_68adb415___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./RepreguntaForm.vue?vue&type=template&id=68adb415& */ "./Modules/BancoSangre/Resources/assets/js/components/seleccion/form/RepreguntaForm.vue?vue&type=template&id=68adb415&");
/* harmony import */ var _RepreguntaForm_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./RepreguntaForm.vue?vue&type=script&lang=js& */ "./Modules/BancoSangre/Resources/assets/js/components/seleccion/form/RepreguntaForm.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ../../../../../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");





/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__["default"])(
  _RepreguntaForm_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _RepreguntaForm_vue_vue_type_template_id_68adb415___WEBPACK_IMPORTED_MODULE_0__["render"],
  _RepreguntaForm_vue_vue_type_template_id_68adb415___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  null,
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "Modules/BancoSangre/Resources/assets/js/components/seleccion/form/RepreguntaForm.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./Modules/BancoSangre/Resources/assets/js/components/seleccion/form/RepreguntaForm.vue?vue&type=script&lang=js&":
/*!***********************************************************************************************************************!*\
  !*** ./Modules/BancoSangre/Resources/assets/js/components/seleccion/form/RepreguntaForm.vue?vue&type=script&lang=js& ***!
  \***********************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_RepreguntaForm_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../../../../node_modules/babel-loader/lib??ref--4-0!../../../../../../../../node_modules/vue-loader/lib??vue-loader-options!./RepreguntaForm.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./Modules/BancoSangre/Resources/assets/js/components/seleccion/form/RepreguntaForm.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_RepreguntaForm_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./Modules/BancoSangre/Resources/assets/js/components/seleccion/form/RepreguntaForm.vue?vue&type=template&id=68adb415&":
/*!*****************************************************************************************************************************!*\
  !*** ./Modules/BancoSangre/Resources/assets/js/components/seleccion/form/RepreguntaForm.vue?vue&type=template&id=68adb415& ***!
  \*****************************************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_RepreguntaForm_vue_vue_type_template_id_68adb415___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../../../../node_modules/babel-loader/lib??ref--4-0!../../../../../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../../../../../../node_modules/vue-loader/lib??vue-loader-options!./RepreguntaForm.vue?vue&type=template&id=68adb415& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./Modules/BancoSangre/Resources/assets/js/components/seleccion/form/RepreguntaForm.vue?vue&type=template&id=68adb415&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_RepreguntaForm_vue_vue_type_template_id_68adb415___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_RepreguntaForm_vue_vue_type_template_id_68adb415___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./Modules/BancoSangre/Resources/assets/js/components/seleccion/form/RepreguntaForm.vue?vue&type=script&lang=js&":
/*!*******************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./Modules/BancoSangre/Resources/assets/js/components/seleccion/form/RepreguntaForm.vue?vue&type=script&lang=js& ***!
  \*******************************************************************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  props: {
    value: {
      type: Object,
      "default": new Object()
    }
  },
  data: function data() {
    return {
      dialog: false,
      loading: false,
      newRespuesta: null,
      RespHeaders: []
    };
  },
  mounted: function mounted() {
    this.RespHeaders = [{
      value: "respuesta",
      text: "Descripcion"
    }, {
      value: "actions",
      text: "",
      width: "2rem"
    }];
  },
  methods: {
    addRespuesta: function addRespuesta() {
      var _this = this;
      if (!this.newRespuesta) return;
      var foundIndex = null;
      foundIndex = this.value.respuestasRePregunta.findIndex(function (x) {
        return x.respuesta === _this.newRespuesta;
      });
      if (foundIndex === -1) {
        this.value.respuestasRePregunta.push({
          respuesta: this.newRespuesta.toUpperCase()
        });
        this.newRespuesta = null;
        this.$emit("updated");
      } else {
        window.alert("Respuesta ya registrada");
      }
    },
    removeRespuesta: function removeRespuesta(item) {
      var foundIndex = null;
      foundIndex = this.value.respuestasRePregunta.findIndex(function (x) {
        return x.respuesta === item.respuesta;
      });
      if (foundIndex != -1) {
        this.value.respuestasRePregunta.splice(foundIndex, 1);
        this.$emit("updated");
      }
    }
  }
});

/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./Modules/BancoSangre/Resources/assets/js/components/seleccion/form/RepreguntaForm.vue?vue&type=template&id=68adb415&":
/*!*****************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./Modules/BancoSangre/Resources/assets/js/components/seleccion/form/RepreguntaForm.vue?vue&type=template&id=68adb415& ***!
  \*****************************************************************************************************************************************************************************************************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "render", function() { return render; });
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return staticRenderFns; });
var render = function render() {
  var _vm = this,
    _c = _vm._self._c;
  return _c("div", [_c("v-dialog", {
    attrs: {
      width: "50rem"
    },
    scopedSlots: _vm._u([{
      key: "activator",
      fn: function fn(_ref) {
        var on = _ref.on,
          attrs = _ref.attrs;
        return [_c("v-btn", _vm._g(_vm._b({
          attrs: {
            color: "primary",
            dark: "",
            "x-small": ""
          }
        }, "v-btn", attrs, false), on), [_vm._v("\n                RESPONDER\n            ")])];
      }
    }]),
    model: {
      value: _vm.dialog,
      callback: function callback($$v) {
        _vm.dialog = $$v;
      },
      expression: "dialog"
    }
  }, [_vm._v(" "), _c("v-card", [_c("v-card-title", [_vm._v("\n                " + _vm._s(_vm.value.pregunta) + "\n                "), _c("b", [_vm._v(_vm._s(_vm.value.repregunta))])]), _vm._v(" "), _c("v-card-title", [_c("v-text-field", {
    attrs: {
      solo: "",
      "single-line": "",
      "hide-details": "",
      clearable: "",
      label: "Respuesta",
      "append-outer-icon": "mdi-plus-circle-outline"
    },
    on: {
      "click:append-outer": function clickAppendOuter($event) {
        return _vm.addRespuesta();
      },
      keyup: function keyup($event) {
        if (!$event.type.indexOf("key") && _vm._k($event.keyCode, "enter", 13, $event.key, "Enter")) return null;
        return _vm.addRespuesta();
      }
    },
    model: {
      value: _vm.newRespuesta,
      callback: function callback($$v) {
        _vm.newRespuesta = $$v;
      },
      expression: "newRespuesta"
    }
  })], 1), _vm._v(" "), _c("v-card-text", [_c("div", {
    staticClass: "row"
  }, [_c("div", {
    staticClass: "col-12"
  }, [_c("v-data-table", {
    attrs: {
      dense: "",
      headers: _vm.RespHeaders,
      items: _vm.value.respuestasRePregunta,
      loading: _vm.loading,
      "loading-text": "Cargando...",
      "footer-props": {
        "items-per-page-options": [5]
      },
      "items-per-page": 5
    },
    scopedSlots: _vm._u([{
      key: "item.actions",
      fn: function fn(_ref2) {
        var item = _ref2.item;
        return [_c("v-btn", {
          attrs: {
            icon: ""
          },
          on: {
            click: function click($event) {
              return _vm.removeRespuesta(item);
            }
          }
        }, [_c("v-icon", {
          attrs: {
            color: "error"
          }
        }, [_vm._v("mdi-minus-circle-outline")])], 1)];
      }
    }])
  })], 1)])]), _vm._v(" "), _c("v-divider"), _vm._v(" "), _c("v-card-actions", [_c("v-spacer"), _vm._v(" "), _c("v-btn", {
    attrs: {
      color: "error",
      text: ""
    },
    on: {
      click: function click($event) {
        _vm.dialog = false;
      }
    }
  }, [_vm._v(" Cerrar ")])], 1)], 1)], 1)], 1);
};
var staticRenderFns = [];
render._withStripped = true;


/***/ })

}]);
=======
(window.webpackJsonp=window.webpackJsonp||[]).push([[13],{"/DJo":function(e,t,s){"use strict";s.r(t);var a={props:{value:{type:Object,default:new Object}},data:function(){return{dialog:!1,loading:!1,newRespuesta:null,RespHeaders:[]}},mounted:function(){this.RespHeaders=[{value:"respuesta",text:"Descripcion"},{value:"actions",text:"",width:"2rem"}]},methods:{addRespuesta:function(){var e=this;if(this.newRespuesta){-1===this.value.respuestasRePregunta.findIndex((function(t){return t.respuesta===e.newRespuesta}))?(this.value.respuestasRePregunta.push({respuesta:this.newRespuesta.toUpperCase()}),this.newRespuesta=null,this.$emit("updated")):window.alert("Respuesta ya registrada")}},removeRespuesta:function(e){var t;-1!=(t=this.value.respuestasRePregunta.findIndex((function(t){return t.respuesta===e.respuesta})))&&(this.value.respuestasRePregunta.splice(t,1),this.$emit("updated"))}}},n=s("KHd+"),r=Object(n.a)(a,(function(){var e=this,t=e._self._c;return t("div",[t("v-dialog",{attrs:{width:"50rem"},scopedSlots:e._u([{key:"activator",fn:function(s){var a=s.on,n=s.attrs;return[t("v-btn",e._g(e._b({attrs:{color:"primary",dark:"","x-small":""}},"v-btn",n,!1),a),[e._v("\n                RESPONDER\n            ")])]}}]),model:{value:e.dialog,callback:function(t){e.dialog=t},expression:"dialog"}},[e._v(" "),t("v-card",[t("v-card-title",[e._v("\n                "+e._s(e.value.pregunta)+"\n                "),t("b",[e._v(e._s(e.value.repregunta))])]),e._v(" "),t("v-card-title",[t("v-text-field",{attrs:{solo:"","single-line":"","hide-details":"",clearable:"",label:"Respuesta","append-outer-icon":"mdi-plus-circle-outline"},on:{"click:append-outer":function(t){return e.addRespuesta()},keyup:function(t){return!t.type.indexOf("key")&&e._k(t.keyCode,"enter",13,t.key,"Enter")?null:e.addRespuesta()}},model:{value:e.newRespuesta,callback:function(t){e.newRespuesta=t},expression:"newRespuesta"}})],1),e._v(" "),t("v-card-text",[t("div",{staticClass:"row"},[t("div",{staticClass:"col-12"},[t("v-data-table",{attrs:{dense:"",headers:e.RespHeaders,items:e.value.respuestasRePregunta,loading:e.loading,"loading-text":"Cargando...","footer-props":{"items-per-page-options":[5]},"items-per-page":5},scopedSlots:e._u([{key:"item.actions",fn:function(s){var a=s.item;return[t("v-btn",{attrs:{icon:""},on:{click:function(t){return e.removeRespuesta(a)}}},[t("v-icon",{attrs:{color:"error"}},[e._v("mdi-minus-circle-outline")])],1)]}}])})],1)])]),e._v(" "),t("v-divider"),e._v(" "),t("v-card-actions",[t("v-spacer"),e._v(" "),t("v-btn",{attrs:{color:"error",text:""},on:{click:function(t){e.dialog=!1}}},[e._v(" Cerrar ")])],1)],1)],1)],1)}),[],!1,null,null,null);t.default=r.exports}}]);
>>>>>>> bd0859fc0e4bbaa91781b9768932624ff4c822f8
>>>>>>> 825a9052fa8d86a700f5503e088cc55ca72609dd
