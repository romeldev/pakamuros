<<<<<<< HEAD
(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[12],{

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/ModalAtencionesRed.vue?vue&type=script&lang=js&":
/*!*******************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/oxigeno/produccion/ModalAtencionesRed.vue?vue&type=script&lang=js& ***!
  \*******************************************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  props: {
    showModal: {
      type: Boolean,
      "default": false
    },
    "return": {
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
      axios.post("/api/oxigeno/buscar/atenciones", {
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

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/ModalAtencionesRed.vue?vue&type=template&id=23fb798a&":
/*!*****************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/oxigeno/produccion/ModalAtencionesRed.vue?vue&type=template&id=23fb798a& ***!
  \*****************************************************************************************************************************************************************************************************************************************************************/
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
    staticClass: "elevation-1",
    attrs: {
      headers: _vm.headers,
      items: _vm.items,
      loading: _vm.loading,
      "loading-text": "Consultando pacientes...",
      "disable-pagination": "",
      "hide-default-footer": true
    },
    scopedSlots: _vm._u([{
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

/***/ "./resources/js/views/oxigeno/produccion/ModalAtencionesRed.vue":
/*!**********************************************************************!*\
  !*** ./resources/js/views/oxigeno/produccion/ModalAtencionesRed.vue ***!
  \**********************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _ModalAtencionesRed_vue_vue_type_template_id_23fb798a___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./ModalAtencionesRed.vue?vue&type=template&id=23fb798a& */ "./resources/js/views/oxigeno/produccion/ModalAtencionesRed.vue?vue&type=template&id=23fb798a&");
/* harmony import */ var _ModalAtencionesRed_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./ModalAtencionesRed.vue?vue&type=script&lang=js& */ "./resources/js/views/oxigeno/produccion/ModalAtencionesRed.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ../../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");





/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__["default"])(
  _ModalAtencionesRed_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _ModalAtencionesRed_vue_vue_type_template_id_23fb798a___WEBPACK_IMPORTED_MODULE_0__["render"],
  _ModalAtencionesRed_vue_vue_type_template_id_23fb798a___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  null,
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/views/oxigeno/produccion/ModalAtencionesRed.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/views/oxigeno/produccion/ModalAtencionesRed.vue?vue&type=script&lang=js&":
/*!***********************************************************************************************!*\
  !*** ./resources/js/views/oxigeno/produccion/ModalAtencionesRed.vue?vue&type=script&lang=js& ***!
  \***********************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_ModalAtencionesRed_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/babel-loader/lib??ref--4-0!../../../../../node_modules/vue-loader/lib??vue-loader-options!./ModalAtencionesRed.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/ModalAtencionesRed.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_ModalAtencionesRed_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/views/oxigeno/produccion/ModalAtencionesRed.vue?vue&type=template&id=23fb798a&":
/*!*****************************************************************************************************!*\
  !*** ./resources/js/views/oxigeno/produccion/ModalAtencionesRed.vue?vue&type=template&id=23fb798a& ***!
  \*****************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_ModalAtencionesRed_vue_vue_type_template_id_23fb798a___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/babel-loader/lib??ref--4-0!../../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../../../node_modules/vue-loader/lib??vue-loader-options!./ModalAtencionesRed.vue?vue&type=template&id=23fb798a& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/ModalAtencionesRed.vue?vue&type=template&id=23fb798a&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_ModalAtencionesRed_vue_vue_type_template_id_23fb798a___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_ModalAtencionesRed_vue_vue_type_template_id_23fb798a___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ })

}]);
=======
/*! For license information please see 12.js.LICENSE.txt */
(window.webpackJsonp=window.webpackJsonp||[]).push([[12],{mnRW:function(t,e,r){"use strict";r.r(e);var n=r("L2JU");function o(t){return(o="function"==typeof Symbol&&"symbol"==typeof Symbol.iterator?function(t){return typeof t}:function(t){return t&&"function"==typeof Symbol&&t.constructor===Symbol&&t!==Symbol.prototype?"symbol":typeof t})(t)}function i(t,e){var r=Object.keys(t);if(Object.getOwnPropertySymbols){var n=Object.getOwnPropertySymbols(t);e&&(n=n.filter((function(e){return Object.getOwnPropertyDescriptor(t,e).enumerable}))),r.push.apply(r,n)}return r}function a(t,e,r){return(e=function(t){var e=function(t,e){if("object"!==o(t)||null===t)return t;var r=t[Symbol.toPrimitive];if(void 0!==r){var n=r.call(t,e||"default");if("object"!==o(n))return n;throw new TypeError("@@toPrimitive must return a primitive value.")}return("string"===e?String:Number)(t)}(t,"string");return"symbol"===o(e)?e:String(e)}(e))in t?Object.defineProperty(t,e,{value:r,enumerable:!0,configurable:!0,writable:!0}):t[e]=r,t}var c={props:{placeholder:{type:String},readonly:{type:Boolean},value:{type:void 0},label:{type:String},returnObject:{type:Boolean},dense:{type:Boolean},outlined:{type:Boolean},disabled:{type:Boolean},error:{type:Boolean},errorMessages:{type:void 0}},data:function(){return{loading:!1}},computed:function(t){for(var e=1;e<arguments.length;e++){var r=null!=arguments[e]?arguments[e]:{};e%2?i(Object(r),!0).forEach((function(e){a(t,e,r[e])})):Object.getOwnPropertyDescriptors?Object.defineProperties(t,Object.getOwnPropertyDescriptors(r)):i(Object(r)).forEach((function(e){Object.defineProperty(t,e,Object.getOwnPropertyDescriptor(r,e))}))}return t}({},Object(n.e)({printers:function(t){return t.printer.printers}})),methods:{initFocus:function(){var t=this;this.$nextTick((function(){t.$refs.input.focus()}))}}},u=r("KHd+"),s=Object(u.a)(c,(function(){var t=this,e=t._self._c;return e("v-autocomplete",{ref:"autocomplete",attrs:{dense:t.dense,outlined:t.outlined,label:t.label,items:t.printers,value:t.value,loading:t.loading,"hide-details":"auto",error:t.error,"error-messages":t.errorMessages,"return-object":t.returnObject,disabled:t.disabled,readonly:t.readonly,placeholder:t.placeholder,"item-value":"IdImpresora"},on:{input:function(e){return t.$emit("input",e)}},scopedSlots:t._u([{key:"item",fn:function(r){var n=r.item;return[e("v-list-item-content",[e("v-list-item-title",[t._v(t._s(n.Nombre))]),t._v(" "),e("v-list-item-subtitle",[t._v(t._s(n.Conexion))])],1),t._v(" "),e("v-list-item-action",[e("v-chip",{attrs:{"x-small":"",color:n.Online?"success":"error"}},[t._v("\n                "+t._s(n.OnlineStatus)+"\n            ")])],1)]}}])})}),[],!1,null,null,null).exports;function l(t){return(l="function"==typeof Symbol&&"symbol"==typeof Symbol.iterator?function(t){return typeof t}:function(t){return t&&"function"==typeof Symbol&&t.constructor===Symbol&&t!==Symbol.prototype?"symbol":typeof t})(t)}function f(){f=function(){return t};var t={},e=Object.prototype,r=e.hasOwnProperty,n=Object.defineProperty||function(t,e,r){t[e]=r.value},o="function"==typeof Symbol?Symbol:{},i=o.iterator||"@@iterator",a=o.asyncIterator||"@@asyncIterator",c=o.toStringTag||"@@toStringTag";function u(t,e,r){return Object.defineProperty(t,e,{value:r,enumerable:!0,configurable:!0,writable:!0}),t[e]}try{u({},"")}catch(t){u=function(t,e,r){return t[e]=r}}function s(t,e,r,o){var i=e&&e.prototype instanceof d?e:d,a=Object.create(i.prototype),c=new S(o||[]);return n(a,"_invoke",{value:L(t,r,c)}),a}function h(t,e,r){try{return{type:"normal",arg:t.call(e,r)}}catch(t){return{type:"throw",arg:t}}}t.wrap=s;var p={};function d(){}function v(){}function m(){}var y={};u(y,i,(function(){return this}));var g=Object.getPrototypeOf,b=g&&g(g(k([])));b&&b!==e&&r.call(b,i)&&(y=b);var w=m.prototype=d.prototype=Object.create(y);function x(t){["next","throw","return"].forEach((function(e){u(t,e,(function(t){return this._invoke(e,t)}))}))}function _(t,e){var o;n(this,"_invoke",{value:function(n,i){function a(){return new e((function(o,a){!function n(o,i,a,c){var u=h(t[o],t,i);if("throw"!==u.type){var s=u.arg,f=s.value;return f&&"object"==l(f)&&r.call(f,"__await")?e.resolve(f.__await).then((function(t){n("next",t,a,c)}),(function(t){n("throw",t,a,c)})):e.resolve(f).then((function(t){s.value=t,a(s)}),(function(t){return n("throw",t,a,c)}))}c(u.arg)}(n,i,o,a)}))}return o=o?o.then(a,a):a()}})}function L(t,e,r){var n="suspendedStart";return function(o,i){if("executing"===n)throw new Error("Generator is already running");if("completed"===n){if("throw"===o)throw i;return P()}for(r.method=o,r.arg=i;;){var a=r.delegate;if(a){var c=O(a,r);if(c){if(c===p)continue;return c}}if("next"===r.method)r.sent=r._sent=r.arg;else if("throw"===r.method){if("suspendedStart"===n)throw n="completed",r.arg;r.dispatchException(r.arg)}else"return"===r.method&&r.abrupt("return",r.arg);n="executing";var u=h(t,e,r);if("normal"===u.type){if(n=r.done?"completed":"suspendedYield",u.arg===p)continue;return{value:u.arg,done:r.done}}"throw"===u.type&&(n="completed",r.method="throw",r.arg=u.arg)}}}function O(t,e){var r=e.method,n=t.iterator[r];if(void 0===n)return e.delegate=null,"throw"===r&&t.iterator.return&&(e.method="return",e.arg=void 0,O(t,e),"throw"===e.method)||"return"!==r&&(e.method="throw",e.arg=new TypeError("The iterator does not provide a '"+r+"' method")),p;var o=h(n,t.iterator,e.arg);if("throw"===o.type)return e.method="throw",e.arg=o.arg,e.delegate=null,p;var i=o.arg;return i?i.done?(e[t.resultName]=i.value,e.next=t.nextLoc,"return"!==e.method&&(e.method="next",e.arg=void 0),e.delegate=null,p):i:(e.method="throw",e.arg=new TypeError("iterator result is not an object"),e.delegate=null,p)}function E(t){var e={tryLoc:t[0]};1 in t&&(e.catchLoc=t[1]),2 in t&&(e.finallyLoc=t[2],e.afterLoc=t[3]),this.tryEntries.push(e)}function j(t){var e=t.completion||{};e.type="normal",delete e.arg,t.completion=e}function S(t){this.tryEntries=[{tryLoc:"root"}],t.forEach(E,this),this.reset(!0)}function k(t){if(t){var e=t[i];if(e)return e.call(t);if("function"==typeof t.next)return t;if(!isNaN(t.length)){var n=-1,o=function e(){for(;++n<t.length;)if(r.call(t,n))return e.value=t[n],e.done=!1,e;return e.value=void 0,e.done=!0,e};return o.next=o}}return{next:P}}function P(){return{value:void 0,done:!0}}return v.prototype=m,n(w,"constructor",{value:m,configurable:!0}),n(m,"constructor",{value:v,configurable:!0}),v.displayName=u(m,c,"GeneratorFunction"),t.isGeneratorFunction=function(t){var e="function"==typeof t&&t.constructor;return!!e&&(e===v||"GeneratorFunction"===(e.displayName||e.name))},t.mark=function(t){return Object.setPrototypeOf?Object.setPrototypeOf(t,m):(t.__proto__=m,u(t,c,"GeneratorFunction")),t.prototype=Object.create(w),t},t.awrap=function(t){return{__await:t}},x(_.prototype),u(_.prototype,a,(function(){return this})),t.AsyncIterator=_,t.async=function(e,r,n,o,i){void 0===i&&(i=Promise);var a=new _(s(e,r,n,o),i);return t.isGeneratorFunction(r)?a:a.next().then((function(t){return t.done?t.value:a.next()}))},x(w),u(w,c,"Generator"),u(w,i,(function(){return this})),u(w,"toString",(function(){return"[object Generator]"})),t.keys=function(t){var e=Object(t),r=[];for(var n in e)r.push(n);return r.reverse(),function t(){for(;r.length;){var n=r.pop();if(n in e)return t.value=n,t.done=!1,t}return t.done=!0,t}},t.values=k,S.prototype={constructor:S,reset:function(t){if(this.prev=0,this.next=0,this.sent=this._sent=void 0,this.done=!1,this.delegate=null,this.method="next",this.arg=void 0,this.tryEntries.forEach(j),!t)for(var e in this)"t"===e.charAt(0)&&r.call(this,e)&&!isNaN(+e.slice(1))&&(this[e]=void 0)},stop:function(){this.done=!0;var t=this.tryEntries[0].completion;if("throw"===t.type)throw t.arg;return this.rval},dispatchException:function(t){if(this.done)throw t;var e=this;function n(r,n){return a.type="throw",a.arg=t,e.next=r,n&&(e.method="next",e.arg=void 0),!!n}for(var o=this.tryEntries.length-1;o>=0;--o){var i=this.tryEntries[o],a=i.completion;if("root"===i.tryLoc)return n("end");if(i.tryLoc<=this.prev){var c=r.call(i,"catchLoc"),u=r.call(i,"finallyLoc");if(c&&u){if(this.prev<i.catchLoc)return n(i.catchLoc,!0);if(this.prev<i.finallyLoc)return n(i.finallyLoc)}else if(c){if(this.prev<i.catchLoc)return n(i.catchLoc,!0)}else{if(!u)throw new Error("try statement without catch or finally");if(this.prev<i.finallyLoc)return n(i.finallyLoc)}}}},abrupt:function(t,e){for(var n=this.tryEntries.length-1;n>=0;--n){var o=this.tryEntries[n];if(o.tryLoc<=this.prev&&r.call(o,"finallyLoc")&&this.prev<o.finallyLoc){var i=o;break}}i&&("break"===t||"continue"===t)&&i.tryLoc<=e&&e<=i.finallyLoc&&(i=null);var a=i?i.completion:{};return a.type=t,a.arg=e,i?(this.method="next",this.next=i.finallyLoc,p):this.complete(a)},complete:function(t,e){if("throw"===t.type)throw t.arg;return"break"===t.type||"continue"===t.type?this.next=t.arg:"return"===t.type?(this.rval=this.arg=t.arg,this.method="return",this.next="end"):"normal"===t.type&&e&&(this.next=e),p},finish:function(t){for(var e=this.tryEntries.length-1;e>=0;--e){var r=this.tryEntries[e];if(r.finallyLoc===t)return this.complete(r.completion,r.afterLoc),j(r),p}},catch:function(t){for(var e=this.tryEntries.length-1;e>=0;--e){var r=this.tryEntries[e];if(r.tryLoc===t){var n=r.completion;if("throw"===n.type){var o=n.arg;j(r)}return o}}throw new Error("illegal catch attempt")},delegateYield:function(t,e,r){return this.delegate={iterator:k(t),resultName:e,nextLoc:r},"next"===this.method&&(this.arg=void 0),p}},t}function h(t,e,r,n,o,i,a){try{var c=t[i](a),u=c.value}catch(t){return void r(t)}c.done?e(u):Promise.resolve(u).then(n,o)}var p={props:{multiple:{type:Boolean,default:!1}},components:{SelectPrinter:s},data:function(){return{icon:"mdi-printer",title:"IMPRESION",apiResource:"/soporte/printers/send/print",saving:!1,loading:!1,dialog:!1,sources:[{text:"URL",value:"url"},{text:"Archivo",value:"file"}],form:new Form({items:[{source:"url",content:"https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf",printer:null},{source:"file",content:"file1.pdf",printer:null}]}),headers:[{text:"Fuente",value:"source",width:"150",align:"center"},{text:"Contenido",value:"content"},{text:"Impresora",value:"printer",width:"250",align:"center"},{text:"",value:"actions",width:"50",align:"center"}]}},methods:{open:function(){var t=arguments.length>0&&void 0!==arguments[0]?arguments[0]:[];this.form.clear(),this.form.reset(),this.dialog=!0,this.form.items=t},close:function(){this.form.clear(),this.form.reset(),this.dialog=!1},addNew:function(){this.form.items.push({source:null,content:null,printer:null})},onFileChange:function(t,e){if(t){var r=new FileReader;r.readAsDataURL(t),r.onload=function(){var t=r.result.split(",")[1];e.content=t}}else e.content=null},onSend:function(){var t,e=this;return(t=f().mark((function t(){return f().wrap((function(t){for(;;)switch(t.prev=t.next){case 0:return t.prev=0,e.loading=!0,t.next=4,e.form.post(e.apiResource);case 4:t.sent.data,t.next=11;break;case 8:t.prev=8,t.t0=t.catch(0),e.$toast("error",t.t0.message);case 11:return t.prev=11,e.loading=!1,t.finish(11);case 14:case"end":return t.stop()}}),t,null,[[0,8,11,14]])})),function(){var e=this,r=arguments;return new Promise((function(n,o){var i=t.apply(e,r);function a(t){h(i,n,o,a,c,"next",t)}function c(t){h(i,n,o,a,c,"throw",t)}a(void 0)}))})()}}};function d(t){return(d="function"==typeof Symbol&&"symbol"==typeof Symbol.iterator?function(t){return typeof t}:function(t){return t&&"function"==typeof Symbol&&t.constructor===Symbol&&t!==Symbol.prototype?"symbol":typeof t})(t)}function v(){v=function(){return t};var t={},e=Object.prototype,r=e.hasOwnProperty,n=Object.defineProperty||function(t,e,r){t[e]=r.value},o="function"==typeof Symbol?Symbol:{},i=o.iterator||"@@iterator",a=o.asyncIterator||"@@asyncIterator",c=o.toStringTag||"@@toStringTag";function u(t,e,r){return Object.defineProperty(t,e,{value:r,enumerable:!0,configurable:!0,writable:!0}),t[e]}try{u({},"")}catch(t){u=function(t,e,r){return t[e]=r}}function s(t,e,r,o){var i=e&&e.prototype instanceof h?e:h,a=Object.create(i.prototype),c=new S(o||[]);return n(a,"_invoke",{value:L(t,r,c)}),a}function l(t,e,r){try{return{type:"normal",arg:t.call(e,r)}}catch(t){return{type:"throw",arg:t}}}t.wrap=s;var f={};function h(){}function p(){}function m(){}var y={};u(y,i,(function(){return this}));var g=Object.getPrototypeOf,b=g&&g(g(k([])));b&&b!==e&&r.call(b,i)&&(y=b);var w=m.prototype=h.prototype=Object.create(y);function x(t){["next","throw","return"].forEach((function(e){u(t,e,(function(t){return this._invoke(e,t)}))}))}function _(t,e){var o;n(this,"_invoke",{value:function(n,i){function a(){return new e((function(o,a){!function n(o,i,a,c){var u=l(t[o],t,i);if("throw"!==u.type){var s=u.arg,f=s.value;return f&&"object"==d(f)&&r.call(f,"__await")?e.resolve(f.__await).then((function(t){n("next",t,a,c)}),(function(t){n("throw",t,a,c)})):e.resolve(f).then((function(t){s.value=t,a(s)}),(function(t){return n("throw",t,a,c)}))}c(u.arg)}(n,i,o,a)}))}return o=o?o.then(a,a):a()}})}function L(t,e,r){var n="suspendedStart";return function(o,i){if("executing"===n)throw new Error("Generator is already running");if("completed"===n){if("throw"===o)throw i;return P()}for(r.method=o,r.arg=i;;){var a=r.delegate;if(a){var c=O(a,r);if(c){if(c===f)continue;return c}}if("next"===r.method)r.sent=r._sent=r.arg;else if("throw"===r.method){if("suspendedStart"===n)throw n="completed",r.arg;r.dispatchException(r.arg)}else"return"===r.method&&r.abrupt("return",r.arg);n="executing";var u=l(t,e,r);if("normal"===u.type){if(n=r.done?"completed":"suspendedYield",u.arg===f)continue;return{value:u.arg,done:r.done}}"throw"===u.type&&(n="completed",r.method="throw",r.arg=u.arg)}}}function O(t,e){var r=e.method,n=t.iterator[r];if(void 0===n)return e.delegate=null,"throw"===r&&t.iterator.return&&(e.method="return",e.arg=void 0,O(t,e),"throw"===e.method)||"return"!==r&&(e.method="throw",e.arg=new TypeError("The iterator does not provide a '"+r+"' method")),f;var o=l(n,t.iterator,e.arg);if("throw"===o.type)return e.method="throw",e.arg=o.arg,e.delegate=null,f;var i=o.arg;return i?i.done?(e[t.resultName]=i.value,e.next=t.nextLoc,"return"!==e.method&&(e.method="next",e.arg=void 0),e.delegate=null,f):i:(e.method="throw",e.arg=new TypeError("iterator result is not an object"),e.delegate=null,f)}function E(t){var e={tryLoc:t[0]};1 in t&&(e.catchLoc=t[1]),2 in t&&(e.finallyLoc=t[2],e.afterLoc=t[3]),this.tryEntries.push(e)}function j(t){var e=t.completion||{};e.type="normal",delete e.arg,t.completion=e}function S(t){this.tryEntries=[{tryLoc:"root"}],t.forEach(E,this),this.reset(!0)}function k(t){if(t){var e=t[i];if(e)return e.call(t);if("function"==typeof t.next)return t;if(!isNaN(t.length)){var n=-1,o=function e(){for(;++n<t.length;)if(r.call(t,n))return e.value=t[n],e.done=!1,e;return e.value=void 0,e.done=!0,e};return o.next=o}}return{next:P}}function P(){return{value:void 0,done:!0}}return p.prototype=m,n(w,"constructor",{value:m,configurable:!0}),n(m,"constructor",{value:p,configurable:!0}),p.displayName=u(m,c,"GeneratorFunction"),t.isGeneratorFunction=function(t){var e="function"==typeof t&&t.constructor;return!!e&&(e===p||"GeneratorFunction"===(e.displayName||e.name))},t.mark=function(t){return Object.setPrototypeOf?Object.setPrototypeOf(t,m):(t.__proto__=m,u(t,c,"GeneratorFunction")),t.prototype=Object.create(w),t},t.awrap=function(t){return{__await:t}},x(_.prototype),u(_.prototype,a,(function(){return this})),t.AsyncIterator=_,t.async=function(e,r,n,o,i){void 0===i&&(i=Promise);var a=new _(s(e,r,n,o),i);return t.isGeneratorFunction(r)?a:a.next().then((function(t){return t.done?t.value:a.next()}))},x(w),u(w,c,"Generator"),u(w,i,(function(){return this})),u(w,"toString",(function(){return"[object Generator]"})),t.keys=function(t){var e=Object(t),r=[];for(var n in e)r.push(n);return r.reverse(),function t(){for(;r.length;){var n=r.pop();if(n in e)return t.value=n,t.done=!1,t}return t.done=!0,t}},t.values=k,S.prototype={constructor:S,reset:function(t){if(this.prev=0,this.next=0,this.sent=this._sent=void 0,this.done=!1,this.delegate=null,this.method="next",this.arg=void 0,this.tryEntries.forEach(j),!t)for(var e in this)"t"===e.charAt(0)&&r.call(this,e)&&!isNaN(+e.slice(1))&&(this[e]=void 0)},stop:function(){this.done=!0;var t=this.tryEntries[0].completion;if("throw"===t.type)throw t.arg;return this.rval},dispatchException:function(t){if(this.done)throw t;var e=this;function n(r,n){return a.type="throw",a.arg=t,e.next=r,n&&(e.method="next",e.arg=void 0),!!n}for(var o=this.tryEntries.length-1;o>=0;--o){var i=this.tryEntries[o],a=i.completion;if("root"===i.tryLoc)return n("end");if(i.tryLoc<=this.prev){var c=r.call(i,"catchLoc"),u=r.call(i,"finallyLoc");if(c&&u){if(this.prev<i.catchLoc)return n(i.catchLoc,!0);if(this.prev<i.finallyLoc)return n(i.finallyLoc)}else if(c){if(this.prev<i.catchLoc)return n(i.catchLoc,!0)}else{if(!u)throw new Error("try statement without catch or finally");if(this.prev<i.finallyLoc)return n(i.finallyLoc)}}}},abrupt:function(t,e){for(var n=this.tryEntries.length-1;n>=0;--n){var o=this.tryEntries[n];if(o.tryLoc<=this.prev&&r.call(o,"finallyLoc")&&this.prev<o.finallyLoc){var i=o;break}}i&&("break"===t||"continue"===t)&&i.tryLoc<=e&&e<=i.finallyLoc&&(i=null);var a=i?i.completion:{};return a.type=t,a.arg=e,i?(this.method="next",this.next=i.finallyLoc,f):this.complete(a)},complete:function(t,e){if("throw"===t.type)throw t.arg;return"break"===t.type||"continue"===t.type?this.next=t.arg:"return"===t.type?(this.rval=this.arg=t.arg,this.method="return",this.next="end"):"normal"===t.type&&e&&(this.next=e),f},finish:function(t){for(var e=this.tryEntries.length-1;e>=0;--e){var r=this.tryEntries[e];if(r.finallyLoc===t)return this.complete(r.completion,r.afterLoc),j(r),f}},catch:function(t){for(var e=this.tryEntries.length-1;e>=0;--e){var r=this.tryEntries[e];if(r.tryLoc===t){var n=r.completion;if("throw"===n.type){var o=n.arg;j(r)}return o}}throw new Error("illegal catch attempt")},delegateYield:function(t,e,r){return this.delegate={iterator:k(t),resultName:e,nextLoc:r},"next"===this.method&&(this.arg=void 0),f}},t}function m(t,e,r,n,o,i,a){try{var c=t[i](a),u=c.value}catch(t){return void r(t)}c.done?e(u):Promise.resolve(u).then(n,o)}var y={components:{DialogPrinter:Object(u.a)(p,(function(){var t=this,e=t._self._c;return e("v-dialog",{attrs:{width:"700",scrollable:"",persistent:"",fullscreen:t.$vuetify.breakpoint.xsOnly},model:{value:t.dialog,callback:function(e){t.dialog=e},expression:"dialog"}},[e("v-card",[e("v-card-title",[e("v-icon",{attrs:{left:""}},[t._v("mdi-printer")]),t._v("\n            "+t._s(t.title)+"\n\n            "),t.multiple?e("v-btn",{staticClass:"ml-3",attrs:{small:"",icon:"",color:"primary"},on:{click:t.addNew}},[e("v-icon",[t._v("mdi-plus")])],1):t._e(),t._v(" "),e("v-spacer"),t._v(" "),e("v-btn",{attrs:{icon:""},on:{click:function(e){return t.close()}}},[e("v-icon",[t._v("mdi-close")])],1)],1),t._v(" "),e("v-divider",{staticClass:"my-0"}),t._v(" "),e("v-card-text",{staticClass:"pa-0"},[e("v-data-table",{attrs:{headers:t.headers,items:t.form.items,"disable-filtering":"","disable-pagination":"","disable-sort":"","hide-default-footer":""},scopedSlots:t._u([{key:"item.source",fn:function(r){var n=r.item,o=r.index;return[e("v-select",{attrs:{outlined:"",dense:"",items:t.sources,placeholder:"Fuente","hide-details":"auto",errors:t.form.errors.has("items.".concat(o,".source")),"error-messages":t.form.errors.get("items.".concat(o,".source"))},on:{change:function(t){n.content=null}},model:{value:n.source,callback:function(e){t.$set(n,"source",e)},expression:"item.source"}})]}},{key:"item.content",fn:function(r){var n=r.item,o=r.index;return["url"==n.source?e("v-text-field",{attrs:{outlined:"",dense:"",clearable:"",placeholder:"Contenido","hide-details":"auto",errors:t.form.errors.has("items.".concat(o,".content")),"error-messages":t.form.errors.get("items.".concat(o,".content")),"append-icon":"mdi-web",type:"url"},model:{value:n.content,callback:function(e){t.$set(n,"content",e)},expression:"item.content"}}):e("v-file-input",{attrs:{outlined:"",dense:"",placeholder:"Contenido","hide-details":"auto",errors:t.form.errors.has("items.".concat(o,".content")),"error-messages":t.form.errors.get("items.".concat(o,".content")),"append-icon":"mdi-link","prepend-icon":"",accept:"application/pdf"},on:{change:function(e){return t.onFileChange(e,n)}}})]}},{key:"item.printer",fn:function(r){var n=r.item,o=r.index;return[e("select-printer",{attrs:{outlined:"",dense:"",placeholder:"Impresora","hide-details":"auto",errors:t.form.errors.has("items.".concat(o,".printer")),"error-messages":t.form.errors.get("items.".concat(o,".printer"))},model:{value:n.printer,callback:function(e){t.$set(n,"printer",e)},expression:"item.printer"}})]}},{key:"item.actions",fn:function(r){var n=r.index;return[e("v-btn",{attrs:{small:"",icon:"",color:"grey"},on:{click:function(e){return t.form.items.splice(n,1)}}},[e("v-icon",{attrs:{small:""}},[t._v("mdi-delete")])],1)]}}],null,!0)})],1),t._v(" "),e("v-card-actions",[e("v-spacer"),t._v(" "),e("v-btn",{attrs:{color:"primary",text:"",loading:t.loading},on:{click:t.onSend}},[t._v("Enviar")])],1)],1)],1)}),[],!1,null,null,null).exports},data:function(){return{}},mounted:function(){this.$refs.DialogPrinter.open([{source:"url",content:"http://sgh.test/common/receta-servs/74246/ticket",printer:null}])},methods:{generateReport:function(){this.validaGeneraHis();var t=["IdMedico=".concat(this.form.IdMedico),"IdServicio=".concat(this.form.IdServicio),"BuscarPor=".concat(this.form.BuscarPor),"Fecha=".concat(this.form.Fecha),"Turno=".concat(this.form.Turno)].join("&");window.open("/externa/atenciones/reporte/his?".concat(t),"_blank")},validaGeneraHis:function(){},onChangeBuscarPor:function(){"MesAtencion"==this.form.BuscarPor?null==this.form.Fecha?this.form.Fecha=this.$moment().format("YYYY-MM"):this.form.Fecha=this.$moment(this.form.Fecha).format("YYYY-MM"):null==this.form.Fecha?this.form.Fecha=this.$moment().format("YYYY-MM-DD"):this.form.Fecha=this.$moment(this.form.Fecha).format("YYYY-MM-DD")},getMeta:function(){var t,e=this;return(t=v().mark((function t(){var r,n,o;return v().wrap((function(t){for(;;)switch(t.prev=t.next){case 0:return t.prev=0,e.loadingMeta=!0,r={service:"getMetaReporteHis"},t.next=5,e.form.get("/externa/common",{params:r});case 5:n=t.sent,o=n.data,e.meta=o,e.loadedMeta=!0,t.next=14;break;case 11:t.prev=11,t.t0=t.catch(0),e.$toast("error",t.t0.message);case 14:return t.prev=14,e.loadingMeta=!1,t.finish(14);case 17:case"end":return t.stop()}}),t,null,[[0,11,14,17]])})),function(){var e=this,r=arguments;return new Promise((function(n,o){var i=t.apply(e,r);function a(t){m(i,n,o,a,c,"next",t)}function c(t){m(i,n,o,a,c,"throw",t)}a(void 0)}))})()}}},g=Object(u.a)(y,(function(){var t=this._self._c;return t("div",[t("DialogPrinter",{ref:"DialogPrinter",attrs:{multiple:""}})],1)}),[],!1,null,null,null);e.default=g.exports}}]);
>>>>>>> 593ba9f84c432ccc3edfae136325102b852bdb61
