<<<<<<< HEAD
(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[15],{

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
/*! For license information please see 15.js.LICENSE.txt */
(window.webpackJsonp=window.webpackJsonp||[]).push([[15],{WRZQ:function(t,e,r){"use strict";r.r(e);function o(t){return(o="function"==typeof Symbol&&"symbol"==typeof Symbol.iterator?function(t){return typeof t}:function(t){return t&&"function"==typeof Symbol&&t.constructor===Symbol&&t!==Symbol.prototype?"symbol":typeof t})(t)}function n(t,e){var r=Object.keys(t);if(Object.getOwnPropertySymbols){var o=Object.getOwnPropertySymbols(t);e&&(o=o.filter((function(e){return Object.getOwnPropertyDescriptor(t,e).enumerable}))),r.push.apply(r,o)}return r}function i(t,e,r){return(e=function(t){var e=function(t,e){if("object"!==o(t)||null===t)return t;var r=t[Symbol.toPrimitive];if(void 0!==r){var n=r.call(t,e||"default");if("object"!==o(n))return n;throw new TypeError("@@toPrimitive must return a primitive value.")}return("string"===e?String:Number)(t)}(t,"string");return"symbol"===o(e)?e:String(e)}(e))in t?Object.defineProperty(t,e,{value:r,enumerable:!0,configurable:!0,writable:!0}):t[e]=r,t}function a(){a=function(){return e};var t,e={},r=Object.prototype,n=r.hasOwnProperty,i=Object.defineProperty||function(t,e,r){t[e]=r.value},c="function"==typeof Symbol?Symbol:{},s=c.iterator||"@@iterator",l=c.asyncIterator||"@@asyncIterator",u=c.toStringTag||"@@toStringTag";function f(t,e,r){return Object.defineProperty(t,e,{value:r,enumerable:!0,configurable:!0,writable:!0}),t[e]}try{f({},"")}catch(t){f=function(t,e,r){return t[e]=r}}function d(t,e,r,o){var n=e&&e.prototype instanceof g?e:g,a=Object.create(n.prototype),c=new P(o||[]);return i(a,"_invoke",{value:E(t,r,c)}),a}function m(t,e,r){try{return{type:"normal",arg:t.call(e,r)}}catch(t){return{type:"throw",arg:t}}}e.wrap=d;var h="suspendedStart",p="executing",v="completed",y={};function g(){}function b(){}function _(){}var w={};f(w,s,(function(){return this}));var x=Object.getPrototypeOf,M=x&&x(x(C([])));M&&M!==r&&n.call(M,s)&&(w=M);var O=_.prototype=g.prototype=Object.create(w);function Y(t){["next","throw","return"].forEach((function(e){f(t,e,(function(t){return this._invoke(e,t)}))}))}function k(t,e){function r(i,a,c,s){var l=m(t[i],t,a);if("throw"!==l.type){var u=l.arg,f=u.value;return f&&"object"==o(f)&&n.call(f,"__await")?e.resolve(f.__await).then((function(t){r("next",t,c,s)}),(function(t){r("throw",t,c,s)})):e.resolve(f).then((function(t){u.value=t,c(u)}),(function(t){return r("throw",t,c,s)}))}s(l.arg)}var a;i(this,"_invoke",{value:function(t,o){function n(){return new e((function(e,n){r(t,o,e,n)}))}return a=a?a.then(n,n):n()}})}function E(e,r,o){var n=h;return function(i,a){if(n===p)throw new Error("Generator is already running");if(n===v){if("throw"===i)throw a;return{value:t,done:!0}}for(o.method=i,o.arg=a;;){var c=o.delegate;if(c){var s=D(c,o);if(s){if(s===y)continue;return s}}if("next"===o.method)o.sent=o._sent=o.arg;else if("throw"===o.method){if(n===h)throw n=v,o.arg;o.dispatchException(o.arg)}else"return"===o.method&&o.abrupt("return",o.arg);n=p;var l=m(e,r,o);if("normal"===l.type){if(n=o.done?v:"suspendedYield",l.arg===y)continue;return{value:l.arg,done:o.done}}"throw"===l.type&&(n=v,o.method="throw",o.arg=l.arg)}}}function D(e,r){var o=r.method,n=e.iterator[o];if(n===t)return r.delegate=null,"throw"===o&&e.iterator.return&&(r.method="return",r.arg=t,D(e,r),"throw"===r.method)||"return"!==o&&(r.method="throw",r.arg=new TypeError("The iterator does not provide a '"+o+"' method")),y;var i=m(n,e.iterator,r.arg);if("throw"===i.type)return r.method="throw",r.arg=i.arg,r.delegate=null,y;var a=i.arg;return a?a.done?(r[e.resultName]=a.value,r.next=e.nextLoc,"return"!==r.method&&(r.method="next",r.arg=t),r.delegate=null,y):a:(r.method="throw",r.arg=new TypeError("iterator result is not an object"),r.delegate=null,y)}function j(t){var e={tryLoc:t[0]};1 in t&&(e.catchLoc=t[1]),2 in t&&(e.finallyLoc=t[2],e.afterLoc=t[3]),this.tryEntries.push(e)}function L(t){var e=t.completion||{};e.type="normal",delete e.arg,t.completion=e}function P(t){this.tryEntries=[{tryLoc:"root"}],t.forEach(j,this),this.reset(!0)}function C(e){if(e||""===e){var r=e[s];if(r)return r.call(e);if("function"==typeof e.next)return e;if(!isNaN(e.length)){var i=-1,a=function r(){for(;++i<e.length;)if(n.call(e,i))return r.value=e[i],r.done=!1,r;return r.value=t,r.done=!0,r};return a.next=a}}throw new TypeError(o(e)+" is not iterable")}return b.prototype=_,i(O,"constructor",{value:_,configurable:!0}),i(_,"constructor",{value:b,configurable:!0}),b.displayName=f(_,u,"GeneratorFunction"),e.isGeneratorFunction=function(t){var e="function"==typeof t&&t.constructor;return!!e&&(e===b||"GeneratorFunction"===(e.displayName||e.name))},e.mark=function(t){return Object.setPrototypeOf?Object.setPrototypeOf(t,_):(t.__proto__=_,f(t,u,"GeneratorFunction")),t.prototype=Object.create(O),t},e.awrap=function(t){return{__await:t}},Y(k.prototype),f(k.prototype,l,(function(){return this})),e.AsyncIterator=k,e.async=function(t,r,o,n,i){void 0===i&&(i=Promise);var a=new k(d(t,r,o,n),i);return e.isGeneratorFunction(r)?a:a.next().then((function(t){return t.done?t.value:a.next()}))},Y(O),f(O,u,"Generator"),f(O,s,(function(){return this})),f(O,"toString",(function(){return"[object Generator]"})),e.keys=function(t){var e=Object(t),r=[];for(var o in e)r.push(o);return r.reverse(),function t(){for(;r.length;){var o=r.pop();if(o in e)return t.value=o,t.done=!1,t}return t.done=!0,t}},e.values=C,P.prototype={constructor:P,reset:function(e){if(this.prev=0,this.next=0,this.sent=this._sent=t,this.done=!1,this.delegate=null,this.method="next",this.arg=t,this.tryEntries.forEach(L),!e)for(var r in this)"t"===r.charAt(0)&&n.call(this,r)&&!isNaN(+r.slice(1))&&(this[r]=t)},stop:function(){this.done=!0;var t=this.tryEntries[0].completion;if("throw"===t.type)throw t.arg;return this.rval},dispatchException:function(e){if(this.done)throw e;var r=this;function o(o,n){return c.type="throw",c.arg=e,r.next=o,n&&(r.method="next",r.arg=t),!!n}for(var i=this.tryEntries.length-1;i>=0;--i){var a=this.tryEntries[i],c=a.completion;if("root"===a.tryLoc)return o("end");if(a.tryLoc<=this.prev){var s=n.call(a,"catchLoc"),l=n.call(a,"finallyLoc");if(s&&l){if(this.prev<a.catchLoc)return o(a.catchLoc,!0);if(this.prev<a.finallyLoc)return o(a.finallyLoc)}else if(s){if(this.prev<a.catchLoc)return o(a.catchLoc,!0)}else{if(!l)throw new Error("try statement without catch or finally");if(this.prev<a.finallyLoc)return o(a.finallyLoc)}}}},abrupt:function(t,e){for(var r=this.tryEntries.length-1;r>=0;--r){var o=this.tryEntries[r];if(o.tryLoc<=this.prev&&n.call(o,"finallyLoc")&&this.prev<o.finallyLoc){var i=o;break}}i&&("break"===t||"continue"===t)&&i.tryLoc<=e&&e<=i.finallyLoc&&(i=null);var a=i?i.completion:{};return a.type=t,a.arg=e,i?(this.method="next",this.next=i.finallyLoc,y):this.complete(a)},complete:function(t,e){if("throw"===t.type)throw t.arg;return"break"===t.type||"continue"===t.type?this.next=t.arg:"return"===t.type?(this.rval=this.arg=t.arg,this.method="return",this.next="end"):"normal"===t.type&&e&&(this.next=e),y},finish:function(t){for(var e=this.tryEntries.length-1;e>=0;--e){var r=this.tryEntries[e];if(r.finallyLoc===t)return this.complete(r.completion,r.afterLoc),L(r),y}},catch:function(t){for(var e=this.tryEntries.length-1;e>=0;--e){var r=this.tryEntries[e];if(r.tryLoc===t){var o=r.completion;if("throw"===o.type){var n=o.arg;L(r)}return n}}throw new Error("illegal catch attempt")},delegateYield:function(e,r,o){return this.delegate={iterator:C(e),resultName:r,nextLoc:o},"next"===this.method&&(this.arg=t),y}},e}function c(t,e,r,o,n,i,a){try{var c=t[i](a),s=c.value}catch(t){return void r(t)}c.done?e(s):Promise.resolve(s).then(o,n)}var s={props:{form:{type:Object,required:!0},donwload:{type:Boolean,default:!1},resource:{type:String,required:!0}},data:function(){return{see_more:!0,loading_submit:!1,meta:new Array,records:new Array,periods:[{value:"month",text:"Por mes"},{value:"between_months",text:"Entre meses"},{value:"date",text:"Por fecha"},{value:"between_dates",text:"Entre fechas"}],pickerOptionsDates:{disabledDate:function(t){return t=Moment(t).format("YYYY-MM-DD"),(void 0).form.date_start>t}}}},mounted:function(){var t,e=this;return(t=a().mark((function t(){return a().wrap((function(t){for(;;)switch(t.prev=t.next){case 0:return t.next=2,axios.get("/".concat(e.resource,"/filter")).then((function(t){e.meta=t.data}));case 2:case"end":return t.stop()}}),t)})),function(){var e=this,r=arguments;return new Promise((function(o,n){var i=t.apply(e,r);function a(t){c(i,o,n,a,s,"next",t)}function s(t){c(i,o,n,a,s,"throw",t)}a(void 0)}))})()},methods:{clickSeeMore:function(){this.see_more=!this.see_more},clickDownload:function(t){var e=QueryString.stringify(function(t){for(var e=1;e<arguments.length;e++){var r=null!=arguments[e]?arguments[e]:{};e%2?n(Object(r),!0).forEach((function(e){i(t,e,r[e])})):Object.getOwnPropertyDescriptors?Object.defineProperties(t,Object.getOwnPropertyDescriptors(r)):n(Object(r)).forEach((function(e){Object.defineProperty(t,e,Object.getOwnPropertyDescriptor(r,e))}))}return t}({},this.form));window.open("/".concat(this.resource,"/").concat(t,"/?").concat(e),"_blank")},changeDisabledDates:function(){this.form.date_end<this.form.date_start&&(this.form.date_end=this.form.date_start)},changeDisabledMonths:function(){this.form.month_end<this.form.month_start&&(this.form.month_end=this.form.month_start)},changePeriod:function(){"month"===this.form.period&&(this.form.month_start=Moment().format("YYYY-MM"),this.form.month_end=Moment().format("YYYY-MM")),"between_months"===this.form.period&&(this.form.month_start=Moment().startOf("year").format("YYYY-MM"),this.form.month_end=Moment().endOf("year").format("YYYY-MM")),"date"===this.form.period&&(this.form.date_start=Moment().format("YYYY-MM-DD"),this.form.date_end=Moment().format("YYYY-MM-DD")),"between_dates"===this.form.period&&(this.form.date_start=Moment().startOf("month").format("YYYY-MM-DD"),this.form.date_end=Moment().endOf("month").format("YYYY-MM-DD"))}}},l=r("KHd+"),u=Object(l.a)(s,(function(){var t=this,e=t._self._c;return e("div",{staticClass:"row"},[e("div",{staticClass:"col-md-12 col-lg-12 col-xl-12"},[e("div",{staticClass:"row"},[e("div",{staticClass:"col-lg-8 col-md-8 py-1"},[e("div",{staticClass:"form-group my-0"},[t._m(0),t._v(" "),t.see_more?[e("a",{staticClass:"control-label font-weight-bold text-info font-custom",on:{click:t.clickSeeMore}},[e("strong",[t._v(" [- Ver menos]")])])]:[e("a",{staticClass:"control-label font-weight-bold text-info font-custom",on:{click:t.clickSeeMore}},[e("strong",[t._v(" [+ Ver más]")])])]],2)])]),t._v(" "),t.see_more?e("div",{staticClass:"row mt-2"},[[e("div",{staticClass:"col-md-4 col-lg-3"},[e("v-autocomplete",{attrs:{items:t.meta.almacenes,label:"Farmacia","hide-details":"",dense:"",outlined:"",clearable:"","item-value":"idAlmacen","item-text":"descripcion"},model:{value:t.form.almacen_id,callback:function(e){t.$set(t.form,"almacen_id",e)},expression:"form.almacen_id"}})],1)],t._v(" "),[e("div",{staticClass:"col-md-4 col-lg-3"},[e("v-autocomplete",{attrs:{items:t.meta.conceptos,label:"Concepto","hide-details":"",dense:"",outlined:"",clearable:"","item-value":"idTipoConcepto","item-text":"Concepto"},model:{value:t.form.concepto_id,callback:function(e){t.$set(t.form,"concepto_id",e)},expression:"form.concepto_id"}})],1)],t._v(" "),e("div",{staticClass:"col-md-3 col-lg-2"},[e("v-select",{attrs:{items:t.periods,label:"Periodo","hide-details":"",dense:"",outlined:""},on:{change:t.changePeriod},model:{value:t.form.period,callback:function(e){t.$set(t.form,"period",e)},expression:"form.period"}})],1),t._v(" "),"month"===t.form.period||"between_months"===t.form.period?[e("div",{staticClass:"col-md-4 col-lg-2"},[e("v-text-field",{attrs:{type:"month","value-format":"yyyy-MM",format:"MM/yyyy",label:"Mes de","hide-details":"",dense:"",outlined:""},on:{change:t.changeDisabledMonths},model:{value:t.form.month_start,callback:function(e){t.$set(t.form,"month_start",e)},expression:"form.month_start"}})],1)]:t._e(),t._v(" "),"between_months"===t.form.period?[e("div",{staticClass:"col-md-4 col-lg-2"},[e("v-text-field",{attrs:{type:"month","picker-options":t.pickerOptionsMonths,"value-format":"yyyy-MM",format:"MM/yyyy",label:"Mes al","hide-details":"",dense:"",outlined:""},model:{value:t.form.month_end,callback:function(e){t.$set(t.form,"month_end",e)},expression:"form.month_end"}})],1)]:t._e(),t._v(" "),"date"===t.form.period||"between_dates"===t.form.period?[e("div",{staticClass:"col-md-4 col-lg-2"},[e("v-text-field",{attrs:{type:"date","value-format":"yyyy-MM-dd",format:"dd/MM/yyyy",label:"Fecha del","hide-details":"",dense:"",outlined:""},on:{change:t.changeDisabledDates},model:{value:t.form.date_start,callback:function(e){t.$set(t.form,"date_start",e)},expression:"form.date_start"}})],1)]:t._e(),t._v(" "),"between_dates"===t.form.period?[e("div",{staticClass:"col-md-4 col-lg-2"},[e("v-text-field",{attrs:{type:"date","picker-options":t.pickerOptionsDates,"value-format":"yyyy-MM-dd",format:"dd/MM/yyyy",label:"Fecha al","hide-details":"",dense:"",outlined:""},model:{value:t.form.date_end,callback:function(e){t.$set(t.form,"date_end",e)},expression:"form.date_end"}})],1)]:t._e(),t._v(" "),e("div",{staticClass:"col-md-4 col-lg-2"},[e("v-btn",{attrs:{color:"primary",loading:t.loading_submit},on:{click:function(e){return e.preventDefault(),t.$emit("clicked")}}},[e("v-icon",{attrs:{left:""}},[t._v(" mdi-magnify ")]),t._v("\n          Buscar\n        ")],1)],1)],2):t._e()]),t._v(" "),t.donwload?e("div",{staticClass:"col-12"},[[e("v-btn",{attrs:{color:"error",disabled:"",loading:t.loading_submit},on:{click:function(e){return e.preventDefault(),t.clickDownload("pdf")}}},[e("v-icon",{attrs:{left:""}},[t._v(" mdi-file-document ")]),t._v("Exportar PDF")],1),t._v(" "),e("v-btn",{attrs:{color:"success",loading:t.loading_submit},on:{click:function(e){return e.preventDefault(),t.clickDownload("excel")}}},[e("v-icon",{attrs:{left:""}},[t._v(" mdi-microsoft-excel ")]),t._v("Exportar Excel")],1)]],2):t._e()])}),[function(){var t=this._self._c;return t("label",{staticClass:"control-label font-custom"},[t("strong",[this._v("Filtros de busqueda")])])}],!1,null,null,null);e.default=u.exports}}]);
>>>>>>> b1856d6953e9612549cfa776ec9b130229a94ecf
