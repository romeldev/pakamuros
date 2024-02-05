<<<<<<< HEAD
(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[11],{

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
/*! For license information please see 11.js.LICENSE.txt */
(window.webpackJsonp=window.webpackJsonp||[]).push([[11],{d9s3:function(e,t,r){"use strict";r.r(t);function o(e){return(o="function"==typeof Symbol&&"symbol"==typeof Symbol.iterator?function(e){return typeof e}:function(e){return e&&"function"==typeof Symbol&&e.constructor===Symbol&&e!==Symbol.prototype?"symbol":typeof e})(e)}function n(){n=function(){return t};var e,t={},r=Object.prototype,i=r.hasOwnProperty,a=Object.defineProperty||function(e,t,r){e[t]=r.value},s="function"==typeof Symbol?Symbol:{},c=s.iterator||"@@iterator",l=s.asyncIterator||"@@asyncIterator",u=s.toStringTag||"@@toStringTag";function f(e,t,r){return Object.defineProperty(e,t,{value:r,enumerable:!0,configurable:!0,writable:!0}),e[t]}try{f({},"")}catch(e){f=function(e,t,r){return e[t]=r}}function d(e,t,r,o){var n=t&&t.prototype instanceof g?t:g,i=Object.create(n.prototype),s=new j(o||[]);return a(i,"_invoke",{value:I(e,r,s)}),i}function m(e,t,r){try{return{type:"normal",arg:e.call(t,r)}}catch(e){return{type:"throw",arg:e}}}t.wrap=d;var v="suspendedStart",h="executing",p="completed",y={};function g(){}function b(){}function x(){}var w={};f(w,c,(function(){return this}));var D=Object.getPrototypeOf,_=D&&D(D(T([])));_&&_!==r&&i.call(_,c)&&(w=_);var E=x.prototype=g.prototype=Object.create(w);function P(e){["next","throw","return"].forEach((function(t){f(e,t,(function(e){return this._invoke(t,e)}))}))}function k(e,t){function r(n,a,s,c){var l=m(e[n],e,a);if("throw"!==l.type){var u=l.arg,f=u.value;return f&&"object"==o(f)&&i.call(f,"__await")?t.resolve(f.__await).then((function(e){r("next",e,s,c)}),(function(e){r("throw",e,s,c)})):t.resolve(f).then((function(e){u.value=e,s(u)}),(function(e){return r("throw",e,s,c)}))}c(l.arg)}var n;a(this,"_invoke",{value:function(e,o){function i(){return new t((function(t,n){r(e,o,t,n)}))}return n=n?n.then(i,i):i()}})}function I(t,r,o){var n=v;return function(i,a){if(n===h)throw new Error("Generator is already running");if(n===p){if("throw"===i)throw a;return{value:e,done:!0}}for(o.method=i,o.arg=a;;){var s=o.delegate;if(s){var c=O(s,o);if(c){if(c===y)continue;return c}}if("next"===o.method)o.sent=o._sent=o.arg;else if("throw"===o.method){if(n===v)throw n=p,o.arg;o.dispatchException(o.arg)}else"return"===o.method&&o.abrupt("return",o.arg);n=h;var l=m(t,r,o);if("normal"===l.type){if(n=o.done?p:"suspendedYield",l.arg===y)continue;return{value:l.arg,done:o.done}}"throw"===l.type&&(n=p,o.method="throw",o.arg=l.arg)}}}function O(t,r){var o=r.method,n=t.iterator[o];if(n===e)return r.delegate=null,"throw"===o&&t.iterator.return&&(r.method="return",r.arg=e,O(t,r),"throw"===r.method)||"return"!==o&&(r.method="throw",r.arg=new TypeError("The iterator does not provide a '"+o+"' method")),y;var i=m(n,t.iterator,r.arg);if("throw"===i.type)return r.method="throw",r.arg=i.arg,r.delegate=null,y;var a=i.arg;return a?a.done?(r[t.resultName]=a.value,r.next=t.nextLoc,"return"!==r.method&&(r.method="next",r.arg=e),r.delegate=null,y):a:(r.method="throw",r.arg=new TypeError("iterator result is not an object"),r.delegate=null,y)}function L(e){var t={tryLoc:e[0]};1 in e&&(t.catchLoc=e[1]),2 in e&&(t.finallyLoc=e[2],t.afterLoc=e[3]),this.tryEntries.push(t)}function S(e){var t=e.completion||{};t.type="normal",delete t.arg,e.completion=t}function j(e){this.tryEntries=[{tryLoc:"root"}],e.forEach(L,this),this.reset(!0)}function T(t){if(t||""===t){var r=t[c];if(r)return r.call(t);if("function"==typeof t.next)return t;if(!isNaN(t.length)){var n=-1,a=function r(){for(;++n<t.length;)if(i.call(t,n))return r.value=t[n],r.done=!1,r;return r.value=e,r.done=!0,r};return a.next=a}}throw new TypeError(o(t)+" is not iterable")}return b.prototype=x,a(E,"constructor",{value:x,configurable:!0}),a(x,"constructor",{value:b,configurable:!0}),b.displayName=f(x,u,"GeneratorFunction"),t.isGeneratorFunction=function(e){var t="function"==typeof e&&e.constructor;return!!t&&(t===b||"GeneratorFunction"===(t.displayName||t.name))},t.mark=function(e){return Object.setPrototypeOf?Object.setPrototypeOf(e,x):(e.__proto__=x,f(e,u,"GeneratorFunction")),e.prototype=Object.create(E),e},t.awrap=function(e){return{__await:e}},P(k.prototype),f(k.prototype,l,(function(){return this})),t.AsyncIterator=k,t.async=function(e,r,o,n,i){void 0===i&&(i=Promise);var a=new k(d(e,r,o,n),i);return t.isGeneratorFunction(r)?a:a.next().then((function(e){return e.done?e.value:a.next()}))},P(E),f(E,u,"Generator"),f(E,c,(function(){return this})),f(E,"toString",(function(){return"[object Generator]"})),t.keys=function(e){var t=Object(e),r=[];for(var o in t)r.push(o);return r.reverse(),function e(){for(;r.length;){var o=r.pop();if(o in t)return e.value=o,e.done=!1,e}return e.done=!0,e}},t.values=T,j.prototype={constructor:j,reset:function(t){if(this.prev=0,this.next=0,this.sent=this._sent=e,this.done=!1,this.delegate=null,this.method="next",this.arg=e,this.tryEntries.forEach(S),!t)for(var r in this)"t"===r.charAt(0)&&i.call(this,r)&&!isNaN(+r.slice(1))&&(this[r]=e)},stop:function(){this.done=!0;var e=this.tryEntries[0].completion;if("throw"===e.type)throw e.arg;return this.rval},dispatchException:function(t){if(this.done)throw t;var r=this;function o(o,n){return s.type="throw",s.arg=t,r.next=o,n&&(r.method="next",r.arg=e),!!n}for(var n=this.tryEntries.length-1;n>=0;--n){var a=this.tryEntries[n],s=a.completion;if("root"===a.tryLoc)return o("end");if(a.tryLoc<=this.prev){var c=i.call(a,"catchLoc"),l=i.call(a,"finallyLoc");if(c&&l){if(this.prev<a.catchLoc)return o(a.catchLoc,!0);if(this.prev<a.finallyLoc)return o(a.finallyLoc)}else if(c){if(this.prev<a.catchLoc)return o(a.catchLoc,!0)}else{if(!l)throw new Error("try statement without catch or finally");if(this.prev<a.finallyLoc)return o(a.finallyLoc)}}}},abrupt:function(e,t){for(var r=this.tryEntries.length-1;r>=0;--r){var o=this.tryEntries[r];if(o.tryLoc<=this.prev&&i.call(o,"finallyLoc")&&this.prev<o.finallyLoc){var n=o;break}}n&&("break"===e||"continue"===e)&&n.tryLoc<=t&&t<=n.finallyLoc&&(n=null);var a=n?n.completion:{};return a.type=e,a.arg=t,n?(this.method="next",this.next=n.finallyLoc,y):this.complete(a)},complete:function(e,t){if("throw"===e.type)throw e.arg;return"break"===e.type||"continue"===e.type?this.next=e.arg:"return"===e.type?(this.rval=this.arg=e.arg,this.method="return",this.next="end"):"normal"===e.type&&t&&(this.next=t),y},finish:function(e){for(var t=this.tryEntries.length-1;t>=0;--t){var r=this.tryEntries[t];if(r.finallyLoc===e)return this.complete(r.completion,r.afterLoc),S(r),y}},catch:function(e){for(var t=this.tryEntries.length-1;t>=0;--t){var r=this.tryEntries[t];if(r.tryLoc===e){var o=r.completion;if("throw"===o.type){var n=o.arg;S(r)}return n}}throw new Error("illegal catch attempt")},delegateYield:function(t,r,o){return this.delegate={iterator:T(t),resultName:r,nextLoc:o},"next"===this.method&&(this.arg=e),y}},t}function i(e,t,r,o,n,i,a){try{var s=e[i](a),c=s.value}catch(e){return void r(e)}s.done?t(c):Promise.resolve(c).then(o,n)}var a={props:{dialogWidth:{type:String,default:"40rem"}},data:function(){return{dialog:!1,dateMax:Moment().format("YYYY-MM-DD"),meta:[],rules:{required:function(e){return!!e||"Requerido."}},form:new Form({id:null,Lugar:null,ValorPermanencia:null,PermanenciaId:null,Permanencia:null,FechaViaje:null,edit:!0})}},computed:{permanencia:{get:function(){return this.form.PermanenciaId},set:function(e){if(e){var t=this.meta.permanencias.find((function(t){return t.value==e}));this.form.PermanenciaId=t.value,this.form.Permanencia=t.text}}}},created:function(){this.getMeta()},methods:{close:function(){this.dialog=!1},getMeta:function(){var e,t=this;return(e=n().mark((function e(){var r,o,i;return n().wrap((function(e){for(;;)switch(e.prev=e.next){case 0:return e.prev=0,r={service:"getPermanencias"},e.next=4,t.form.get("/bancosangre/common",{params:r});case 4:o=e.sent,i=o.data,t.meta=i,e.next=12;break;case 9:e.prev=9,e.t0=e.catch(0),Toastr.error(params.service);case 12:case"end":return e.stop()}}),e,null,[[0,9]])})),function(){var t=this,r=arguments;return new Promise((function(o,n){var a=e.apply(t,r);function s(e){i(a,o,n,s,c,"next",e)}function c(e){i(a,o,n,s,c,"throw",e)}s(void 0)}))})()},add:function(){this.validateForm()&&(this.$emit("add",this.form.data()),this.form.clear(),this.form.reset(),this.$refs.form.reset(),Toast.fire({icon:"success",title:"VIAJE CARGADO SATISFACTORIAMENTE"}))},validateForm:function(){return!!this.form.Lugar&&(!!this.form.ValorPermanencia&&(!!this.form.PermanenciaId&&!!this.form.FechaViaje))}}},s=r("KHd+"),c=Object(s.a)(a,(function(){var e=this,t=e._self._c;return t("div",{staticClass:"text-center"},[t("v-dialog",{attrs:{persistent:"","max-width":e.dialogWidth},scopedSlots:e._u([{key:"activator",fn:function(r){var o=r.on,n=r.attrs;return[t("v-btn",e._g(e._b({attrs:{block:"",color:"primary"}},"v-btn",n,!1),o),[e._v("REGISTRAR VIAJE")])]}}]),model:{value:e.dialog,callback:function(t){e.dialog=t},expression:"dialog"}},[e._v(" "),t("v-card",[t("v-card-title",[t("h6",[e._v("REGISTRO DE VIAJE")])]),e._v(" "),t("v-card-text",{staticClass:"pb-0"},[t("v-form",{ref:"form"},[t("div",{staticClass:"row"},[t("div",{staticClass:"col-sm-6"},[t("v-text-field",{attrs:{max:e.dateMax,rules:[e.rules.required],hideDetails:"auto",outlined:"",type:"date",dense:"",label:"Fecha Viaje"},model:{value:e.form.FechaViaje,callback:function(t){e.$set(e.form,"FechaViaje",t)},expression:"form.FechaViaje"}})],1),e._v(" "),t("div",{staticClass:"col-sm-6"},[t("v-text-field",{attrs:{rules:[e.rules.required],hideDetails:"auto",outlined:"",dense:"",label:"Lugar"},model:{value:e.form.Lugar,callback:function(t){e.$set(e.form,"Lugar",t)},expression:"form.Lugar"}})],1),e._v(" "),t("div",{staticClass:"col-sm-6"},[t("v-select",{attrs:{items:e.meta.permanencias,rules:[e.rules.required],hideDetails:"auto",outlined:"",dense:"",label:"Duracion"},model:{value:e.permanencia,callback:function(t){e.permanencia=t},expression:"permanencia"}})],1),e._v(" "),t("div",{staticClass:"col-sm-6"},[t("v-text-field",{attrs:{rules:[e.rules.required],hideDetails:"auto",outlined:"",dense:"",label:"Permanencia"},model:{value:e.form.ValorPermanencia,callback:function(t){e.$set(e.form,"ValorPermanencia",t)},expression:"form.ValorPermanencia"}})],1)])])],1),e._v(" "),t("v-card-actions",[t("v-spacer"),e._v(" "),t("v-btn",{attrs:{color:"danger",text:""},on:{click:function(t){return e.close()}}},[e._v(" Cerrar")]),e._v(" "),t("v-btn",{attrs:{color:"primary",text:""},on:{click:function(t){return e.add()}}},[e._v(" Agregar")])],1)],1)],1)],1)}),[],!1,null,null,null).exports,l={props:{value:{type:Array,default:function(){return[]}},readonly:{type:Boolean,default:!1}},components:{ViajeForm:c},data:function(){return{viajesHeader:[{value:"Lugar",text:"Lugar"},{value:"Permanencia",text:"Permanencia"},{value:"FechaViaje",text:"Fecha"},{value:"action",text:"",width:"1rem"}]}},computed:{valueCmp:{get:function(){return this.value},set:function(e){this.$emit("input",e)}}},methods:{removeTable:function(e,t){this.valueCmp.splice(t,1)}}},u=Object(s.a)(l,(function(){var e=this,t=e._self._c;return t("div",[t("ViajeForm",{on:{add:function(t){return e.valueCmp.push(t)}}}),e._v(" "),t("v-data-table",{staticClass:"elevation-1",attrs:{dense:"",headers:e.viajesHeader,items:e.valueCmp,"disable-sort":"","disable-pagination":"","disable-filtering":"","hide-default-footer":""},scopedSlots:e._u([{key:"item.action",fn:function(r){var o=r.item,n=r.index;return[t("v-btn",{attrs:{icon:"",small:"",title:"Eliminar"},on:{click:function(t){return e.removeTable(o,n)}}},[t("v-icon",{attrs:{small:"",color:"error"}},[e._v("mdi-close")])],1)]}},{key:"item.Permanencia",fn:function(r){var o=r.item;r.index;return[t("span",[e._v(e._s(o.valorPermanencia))]),e._v(" "),t("span",[e._v(e._s(o.Permanencia))])]}}])})],1)}),[],!1,null,null,null).exports,f=r("L2JU");function d(e){return(d="function"==typeof Symbol&&"symbol"==typeof Symbol.iterator?function(e){return typeof e}:function(e){return e&&"function"==typeof Symbol&&e.constructor===Symbol&&e!==Symbol.prototype?"symbol":typeof e})(e)}function m(){m=function(){return t};var e,t={},r=Object.prototype,o=r.hasOwnProperty,n=Object.defineProperty||function(e,t,r){e[t]=r.value},i="function"==typeof Symbol?Symbol:{},a=i.iterator||"@@iterator",s=i.asyncIterator||"@@asyncIterator",c=i.toStringTag||"@@toStringTag";function l(e,t,r){return Object.defineProperty(e,t,{value:r,enumerable:!0,configurable:!0,writable:!0}),e[t]}try{l({},"")}catch(e){l=function(e,t,r){return e[t]=r}}function u(e,t,r,o){var i=t&&t.prototype instanceof g?t:g,a=Object.create(i.prototype),s=new j(o||[]);return n(a,"_invoke",{value:I(e,r,s)}),a}function f(e,t,r){try{return{type:"normal",arg:e.call(t,r)}}catch(e){return{type:"throw",arg:e}}}t.wrap=u;var v="suspendedStart",h="executing",p="completed",y={};function g(){}function b(){}function x(){}var w={};l(w,a,(function(){return this}));var D=Object.getPrototypeOf,_=D&&D(D(T([])));_&&_!==r&&o.call(_,a)&&(w=_);var E=x.prototype=g.prototype=Object.create(w);function P(e){["next","throw","return"].forEach((function(t){l(e,t,(function(e){return this._invoke(t,e)}))}))}function k(e,t){function r(n,i,a,s){var c=f(e[n],e,i);if("throw"!==c.type){var l=c.arg,u=l.value;return u&&"object"==d(u)&&o.call(u,"__await")?t.resolve(u.__await).then((function(e){r("next",e,a,s)}),(function(e){r("throw",e,a,s)})):t.resolve(u).then((function(e){l.value=e,a(l)}),(function(e){return r("throw",e,a,s)}))}s(c.arg)}var i;n(this,"_invoke",{value:function(e,o){function n(){return new t((function(t,n){r(e,o,t,n)}))}return i=i?i.then(n,n):n()}})}function I(t,r,o){var n=v;return function(i,a){if(n===h)throw new Error("Generator is already running");if(n===p){if("throw"===i)throw a;return{value:e,done:!0}}for(o.method=i,o.arg=a;;){var s=o.delegate;if(s){var c=O(s,o);if(c){if(c===y)continue;return c}}if("next"===o.method)o.sent=o._sent=o.arg;else if("throw"===o.method){if(n===v)throw n=p,o.arg;o.dispatchException(o.arg)}else"return"===o.method&&o.abrupt("return",o.arg);n=h;var l=f(t,r,o);if("normal"===l.type){if(n=o.done?p:"suspendedYield",l.arg===y)continue;return{value:l.arg,done:o.done}}"throw"===l.type&&(n=p,o.method="throw",o.arg=l.arg)}}}function O(t,r){var o=r.method,n=t.iterator[o];if(n===e)return r.delegate=null,"throw"===o&&t.iterator.return&&(r.method="return",r.arg=e,O(t,r),"throw"===r.method)||"return"!==o&&(r.method="throw",r.arg=new TypeError("The iterator does not provide a '"+o+"' method")),y;var i=f(n,t.iterator,r.arg);if("throw"===i.type)return r.method="throw",r.arg=i.arg,r.delegate=null,y;var a=i.arg;return a?a.done?(r[t.resultName]=a.value,r.next=t.nextLoc,"return"!==r.method&&(r.method="next",r.arg=e),r.delegate=null,y):a:(r.method="throw",r.arg=new TypeError("iterator result is not an object"),r.delegate=null,y)}function L(e){var t={tryLoc:e[0]};1 in e&&(t.catchLoc=e[1]),2 in e&&(t.finallyLoc=e[2],t.afterLoc=e[3]),this.tryEntries.push(t)}function S(e){var t=e.completion||{};t.type="normal",delete t.arg,e.completion=t}function j(e){this.tryEntries=[{tryLoc:"root"}],e.forEach(L,this),this.reset(!0)}function T(t){if(t||""===t){var r=t[a];if(r)return r.call(t);if("function"==typeof t.next)return t;if(!isNaN(t.length)){var n=-1,i=function r(){for(;++n<t.length;)if(o.call(t,n))return r.value=t[n],r.done=!1,r;return r.value=e,r.done=!0,r};return i.next=i}}throw new TypeError(d(t)+" is not iterable")}return b.prototype=x,n(E,"constructor",{value:x,configurable:!0}),n(x,"constructor",{value:b,configurable:!0}),b.displayName=l(x,c,"GeneratorFunction"),t.isGeneratorFunction=function(e){var t="function"==typeof e&&e.constructor;return!!t&&(t===b||"GeneratorFunction"===(t.displayName||t.name))},t.mark=function(e){return Object.setPrototypeOf?Object.setPrototypeOf(e,x):(e.__proto__=x,l(e,c,"GeneratorFunction")),e.prototype=Object.create(E),e},t.awrap=function(e){return{__await:e}},P(k.prototype),l(k.prototype,s,(function(){return this})),t.AsyncIterator=k,t.async=function(e,r,o,n,i){void 0===i&&(i=Promise);var a=new k(u(e,r,o,n),i);return t.isGeneratorFunction(r)?a:a.next().then((function(e){return e.done?e.value:a.next()}))},P(E),l(E,c,"Generator"),l(E,a,(function(){return this})),l(E,"toString",(function(){return"[object Generator]"})),t.keys=function(e){var t=Object(e),r=[];for(var o in t)r.push(o);return r.reverse(),function e(){for(;r.length;){var o=r.pop();if(o in t)return e.value=o,e.done=!1,e}return e.done=!0,e}},t.values=T,j.prototype={constructor:j,reset:function(t){if(this.prev=0,this.next=0,this.sent=this._sent=e,this.done=!1,this.delegate=null,this.method="next",this.arg=e,this.tryEntries.forEach(S),!t)for(var r in this)"t"===r.charAt(0)&&o.call(this,r)&&!isNaN(+r.slice(1))&&(this[r]=e)},stop:function(){this.done=!0;var e=this.tryEntries[0].completion;if("throw"===e.type)throw e.arg;return this.rval},dispatchException:function(t){if(this.done)throw t;var r=this;function n(o,n){return s.type="throw",s.arg=t,r.next=o,n&&(r.method="next",r.arg=e),!!n}for(var i=this.tryEntries.length-1;i>=0;--i){var a=this.tryEntries[i],s=a.completion;if("root"===a.tryLoc)return n("end");if(a.tryLoc<=this.prev){var c=o.call(a,"catchLoc"),l=o.call(a,"finallyLoc");if(c&&l){if(this.prev<a.catchLoc)return n(a.catchLoc,!0);if(this.prev<a.finallyLoc)return n(a.finallyLoc)}else if(c){if(this.prev<a.catchLoc)return n(a.catchLoc,!0)}else{if(!l)throw new Error("try statement without catch or finally");if(this.prev<a.finallyLoc)return n(a.finallyLoc)}}}},abrupt:function(e,t){for(var r=this.tryEntries.length-1;r>=0;--r){var n=this.tryEntries[r];if(n.tryLoc<=this.prev&&o.call(n,"finallyLoc")&&this.prev<n.finallyLoc){var i=n;break}}i&&("break"===e||"continue"===e)&&i.tryLoc<=t&&t<=i.finallyLoc&&(i=null);var a=i?i.completion:{};return a.type=e,a.arg=t,i?(this.method="next",this.next=i.finallyLoc,y):this.complete(a)},complete:function(e,t){if("throw"===e.type)throw e.arg;return"break"===e.type||"continue"===e.type?this.next=e.arg:"return"===e.type?(this.rval=this.arg=e.arg,this.method="return",this.next="end"):"normal"===e.type&&t&&(this.next=t),y},finish:function(e){for(var t=this.tryEntries.length-1;t>=0;--t){var r=this.tryEntries[t];if(r.finallyLoc===e)return this.complete(r.completion,r.afterLoc),S(r),y}},catch:function(e){for(var t=this.tryEntries.length-1;t>=0;--t){var r=this.tryEntries[t];if(r.tryLoc===e){var o=r.completion;if("throw"===o.type){var n=o.arg;S(r)}return n}}throw new Error("illegal catch attempt")},delegateYield:function(t,r,o){return this.delegate={iterator:T(t),resultName:r,nextLoc:o},"next"===this.method&&(this.arg=e),y}},t}function v(e,t,r,o,n,i,a){try{var s=e[i](a),c=s.value}catch(e){return void r(e)}s.done?t(c):Promise.resolve(c).then(o,n)}function h(e){return function(){var t=this,r=arguments;return new Promise((function(o,n){var i=e.apply(t,r);function a(e){v(i,o,n,a,s,"next",e)}function s(e){v(i,o,n,a,s,"throw",e)}a(void 0)}))}}function p(e,t){var r=Object.keys(e);if(Object.getOwnPropertySymbols){var o=Object.getOwnPropertySymbols(e);t&&(o=o.filter((function(t){return Object.getOwnPropertyDescriptor(e,t).enumerable}))),r.push.apply(r,o)}return r}function y(e){for(var t=1;t<arguments.length;t++){var r=null!=arguments[t]?arguments[t]:{};t%2?p(Object(r),!0).forEach((function(t){g(e,t,r[t])})):Object.getOwnPropertyDescriptors?Object.defineProperties(e,Object.getOwnPropertyDescriptors(r)):p(Object(r)).forEach((function(t){Object.defineProperty(e,t,Object.getOwnPropertyDescriptor(r,t))}))}return e}function g(e,t,r){return(t=function(e){var t=function(e,t){if("object"!==d(e)||null===e)return e;var r=e[Symbol.toPrimitive];if(void 0!==r){var o=r.call(e,t||"default");if("object"!==d(o))return o;throw new TypeError("@@toPrimitive must return a primitive value.")}return("string"===t?String:Number)(e)}(e,"string");return"symbol"===d(t)?t:String(t)}(t))in e?Object.defineProperty(e,t,{value:r,enumerable:!0,configurable:!0,writable:!0}):e[t]=r,e}var b={name:"PostulanteForm",components:{ViajesList:u},props:{idSolicitud:{type:Number/String,default:null},value:{type:Number/String,default:null},action:{type:String,default:"create"},readonly:{type:Boolean,default:!1}},data:function(){return{url:"/bancosangre/donacion/postulante",meta:[],form:new Form({id:null,IdDocIdentidad:1,postulante_id:null,Edad:null,ApellidoPaterno:null,ApellidoMaterno:null,Nombres:null,FechaNacimiento:null,NroDocumento:null,Telefono:null,IdTipoSexo:null,Email:null,IdEstadoCivil:null,IdTipoOcupacion:null,IdPaisDomicilio:null,IdDepartamentoDomicilio:null,IdProvinciaDomicilio:null,IdDistritoDomicilio:null,IdCentroPobladoDomicilio:null,DireccionDomicilio:null,IdEtnia:null,Otros:null,Viajes:[],Historico:[]}),original:null,historicoHeaders:[{text:"F. Solicitud",sortable:!1,value:"FechaSolicitud"},{text:"Tip. Don.",sortable:!1,value:"TipoDonante"},{text:"Diferido",sortable:!1,value:"MotivoDiferido"},{text:"Exam. Fisico",sortable:!1,value:"EstadoExamenFisico"},{text:"Precalificación",sortable:!1,value:"Precalificacion"},{text:"",sortable:!1,value:"actions",width:"0.5rem"}]}},computed:{valueCmp:{get:function(){return this.value},set:function(e){this.find(),this.$emit("input",e)}},altered:function(){return this.original!=JSON.stringify(this.form.data())},isCreate:function(){return"create"==this.action},historico:function(){var e=this;return this.idSolicitud?this.form.Historico.filter((function(t){return t.Id!=e.idSolicitud})):this.form.Historico}},watch:{"form.id":{handler:function(e){this.valueCmp=e},deep:!0},value:function(e){this.form.id=e}},mounted:function(){this.original=JSON.stringify(this.form.data()),this.geMeta()},methods:y(y({},Object(f.b)({fetchBSCommon:"bs/config/FETCH_TO_COMMON"})),{},{resetAltered:function(){this.original=JSON.stringify(this.form.data())},clearForm:function(){this.form.reset(),this.form.clear(),this.resetAltered()},find:function(){var e=this;return h(m().mark((function t(){var r,o;return m().wrap((function(t){for(;;)switch(t.prev=t.next){case 0:if(!e.isNull(e.value)){t.next=2;break}return t.abrupt("return");case 2:return t.prev=2,t.next=5,e.form.get("".concat(e.url,"/").concat(e.value));case 5:return r=t.sent,o=r.data,e.form.fill(o),e.resetAltered(),t.next=11,e.$nextTick();case 11:return t.next=13,e.getUbigeo();case 13:t.next=18;break;case 15:t.prev=15,t.t0=t.catch(2),e.$toast2("error",t.t0);case 18:case"end":return t.stop()}}),t,null,[[2,15]])})))()},geMeta:function(){var e=this;return h(m().mark((function t(){var r,o,n,i,a;return m().wrap((function(t){for(;;)switch(t.prev=t.next){case 0:if(!(e.meta.length>0)){t.next=2;break}return t.abrupt("return");case 2:return t.prev=2,e.busy=!0,r=providers,o=r.FETCH,n=function(t){e.toast2("error",t)},t.next=8,o.COMMON_V2("/bancosangre/common","getMetaCRUDDonacion",n);case 8:i=t.sent,a=i.data,e.meta=a,e.loaded=!0,t.next=17;break;case 14:t.prev=14,t.t0=t.catch(2),e.toast2("error",t.t0);case 17:return t.prev=17,e.busy=!1,t.finish(17);case 20:case"end":return t.stop()}}),t,null,[[2,14,17,20]])})))()},clearPostulante:function(){this.valueCmp=null,this.clearForm()},fetchPostulante:function(){var e=this;return h(m().mark((function t(){var r,o,n;return m().wrap((function(t){for(;;)switch(t.prev=t.next){case 0:if(!e.isNull(e.form.IdDocIdentidad)&&!e.isNull(e.form.NroDocumento)){t.next=2;break}return t.abrupt("return");case 2:return r={service:"postulanteByNroDoc",params:{nroDoc:e.form.NroDocumento,tipoDoc:e.form.IdDocIdentidad}},t.prev=3,e.form.busy=!0,t.next=7,e.fetchBSCommon(r);case 7:return o=t.sent,n=o.data,e.form.fill(n),n.id&&(e.original=JSON.stringify(e.form.data())),t.next=13,e.$nextTick();case 13:return t.next=15,e.getUbigeo();case 15:t.next=20;break;case 17:t.prev=17,t.t0=t.catch(3),e.$toast2("error",t.t0);case 20:return t.prev=20,e.form.busy=!1,t.finish(20);case 23:case"end":return t.stop()}}),t,null,[[3,17,20,23]])})))()},getProvincias:function(){var e=this;return h(m().mark((function t(){var r,o,n;return m().wrap((function(t){for(;;)switch(t.prev=t.next){case 0:if(t.prev=0,e.form.busy=!0,e.form.IdDepartamentoDomicilio){t.next=4;break}return t.abrupt("return");case 4:return r={service:"getProvincias",IdDepartamento:e.form.IdDepartamentoDomicilio},t.next=7,axios.get("/common",{params:r});case 7:o=t.sent,n=o.data,e.meta.provincias=n,t.next=15;break;case 12:t.prev=12,t.t0=t.catch(0),e.$toast2("error",t.t0);case 15:return t.prev=15,e.form.busy=!1,t.finish(15);case 18:case"end":return t.stop()}}),t,null,[[0,12,15,18]])})))()},getDistritos:function(){var e=this;return h(m().mark((function t(){var r,o,n;return m().wrap((function(t){for(;;)switch(t.prev=t.next){case 0:if(t.prev=0,e.form.busy=!0,e.form.IdProvinciaDomicilio){t.next=4;break}return t.abrupt("return");case 4:return r={service:"getDistritos",IdProvincia:e.form.IdProvinciaDomicilio},t.next=7,axios.get("/common",{params:r});case 7:o=t.sent,n=o.data,e.meta.distritos=n,t.next=15;break;case 12:t.prev=12,t.t0=t.catch(0),e.$toast2("error",t.t0);case 15:return t.prev=15,e.form.busy=!1,t.finish(15);case 18:case"end":return t.stop()}}),t,null,[[0,12,15,18]])})))()},getCentrosPoblados:function(){var e=this;return h(m().mark((function t(){var r,o,n;return m().wrap((function(t){for(;;)switch(t.prev=t.next){case 0:if(t.prev=0,e.form.busy=!0,e.form.IdDistritoDomicilio){t.next=4;break}return t.abrupt("return");case 4:return r={service:"getCentrosPoblados",IdDistrito:e.form.IdDistritoDomicilio},t.next=7,axios.get("/common",{params:r});case 7:o=t.sent,n=o.data,e.meta.centrosPoblados=n,t.next=15;break;case 12:t.prev=12,t.t0=t.catch(0),e.$toast2("error",t.t0);case 15:return t.prev=15,e.form.busy=!1,t.finish(15);case 18:case"end":return t.stop()}}),t,null,[[0,12,15,18]])})))()},save:function(){var e=this;return h(m().mark((function t(){var r,o,n,i;return m().wrap((function(t){for(;;)switch(t.prev=t.next){case 0:return t.prev=0,e.form.busy=!0,r="/bancosangre/donacion/postulante","put"==(o=e.form.id?"put":"post")&&(r+="/".concat(e.form.id)),t.next=7,e.form.submit(o,r);case 7:n=t.sent,i=n.data,e.form.fill(i),e.resetAltered(),e.$toast2("success","Postulante guardado"),t.next=17;break;case 14:t.prev=14,t.t0=t.catch(0),e.$toast2("error",t.t0);case 17:return t.prev=17,e.form.busy=!1,t.finish(17);case 20:case"end":return t.stop()}}),t,null,[[0,14,17,20]])})))()},getUbigeo:function(){var e=this;return h(m().mark((function t(){return m().wrap((function(t){for(;;)switch(t.prev=t.next){case 0:return t.next=2,e.getProvincias();case 2:return t.next=4,e.getDistritos();case 4:return t.next=6,e.getCentrosPoblados();case 6:case"end":return t.stop()}}),t)})))()},openSolicitud:function(e){var t=this.$router.resolve({name:"bs.seleccion.form",params:{id:e}});window.open(t.href,"_blank")}})},x=Object(s.a)(b,(function(){var e=this,t=e._self._c;return t("v-card",[t("v-card-text",[t("v-row",{attrs:{dense:""}},[t("v-col",{attrs:{cols:"7",md:"8"}},[t("v-row",{attrs:{dense:""}},[t("v-col",{attrs:{cols:"6",md:"3"}},[t("v-select",{attrs:{dense:"",outlined:"",loading:e.form.busy,items:e.meta.tipos_doc,"hide-details":"auto",label:"Tip. Doc","error-messages":e.form.errors.get("IdDocIdentidad")},model:{value:e.form.IdDocIdentidad,callback:function(t){e.$set(e.form,"IdDocIdentidad",t)},expression:"form.IdDocIdentidad"}})],1),e._v(" "),t("v-col",{attrs:{cols:"6",md:"3"}},[t("v-text-field",{attrs:{dense:"",outlined:"",loading:e.form.busy,label:"N° Documento",clearable:e.isCreate,"append-outer-icon":"mdi-account-search-outline","hide-details":"auto","error-messages":e.form.errors.get("NroDocumento")},on:{"click:append-outer":function(t){return e.fetchPostulante()},keyup:function(t){return!t.type.indexOf("key")&&e._k(t.keyCode,"enter",13,t.key,"Enter")?null:e.fetchPostulante()},"click:clear":function(t){return e.clearPostulante()}},model:{value:e.form.NroDocumento,callback:function(t){e.$set(e.form,"NroDocumento",t)},expression:"form.NroDocumento"}})],1),e._v(" "),t("v-col",{attrs:{cols:"6",md:"3"}},[t("v-text-field",{attrs:{dense:"",outlined:"",loading:e.form.busy,label:"Apellido Paterno",clearable:"","hide-details":"auto","error-messages":e.form.errors.get("ApellidoPaterno")},model:{value:e.form.ApellidoPaterno,callback:function(t){e.$set(e.form,"ApellidoPaterno",t)},expression:"form.ApellidoPaterno"}})],1),e._v(" "),t("v-col",{attrs:{cols:"6",md:"3"}},[t("v-text-field",{attrs:{dense:"",outlined:"",loading:e.form.busy,label:"Apellido Materno",clearable:"","hide-details":"auto","error-messages":e.form.errors.get("ApellidoMaterno")},model:{value:e.form.ApellidoMaterno,callback:function(t){e.$set(e.form,"ApellidoMaterno",t)},expression:"form.ApellidoMaterno"}})],1),e._v(" "),t("v-col",{attrs:{cols:"6",md:"3"}},[t("v-text-field",{attrs:{dense:"",outlined:"",loading:e.form.busy,label:"Nombres",clearable:"","hide-details":"auto","error-messages":e.form.errors.get("Nombres")},model:{value:e.form.Nombres,callback:function(t){e.$set(e.form,"Nombres",t)},expression:"form.Nombres"}})],1),e._v(" "),t("v-col",{attrs:{cols:"6",md:"3"}},[t("v-select",{attrs:{dense:"",outlined:"",loading:e.form.busy,items:e.meta.sexos,label:"Sexo*","hide-details":"auto",error:e.form.errors.has("IdTipoSexo"),"error-messages":e.form.errors.get("IdTipoSexo")},model:{value:e.form.IdTipoSexo,callback:function(t){e.$set(e.form,"IdTipoSexo",t)},expression:"form.IdTipoSexo"}})],1),e._v(" "),t("v-col",{attrs:{cols:"6",md:"3"}},[t("v-text-field",{attrs:{dense:"",outlined:"",loading:e.form.busy,type:"date",label:"Fecha Nacimiento",clearable:"","hide-details":"auto","error-messages":e.form.errors.get("FechaNacimiento")},model:{value:e.form.FechaNacimiento,callback:function(t){e.$set(e.form,"FechaNacimiento",t)},expression:"form.FechaNacimiento"}})],1),e._v(" "),t("v-col",{attrs:{cols:"6",md:"3"}},[t("v-text-field",{attrs:{dense:"",outlined:"",loading:e.form.busy,label:"Edad(Años)*",clearable:"","hide-details":"auto","error-messages":e.form.errors.get("Edad"),readonly:""},model:{value:e.form.Edad,callback:function(t){e.$set(e.form,"Edad",t)},expression:"form.Edad"}})],1),e._v(" "),t("v-col",{attrs:{cols:"6",md:"3"}},[t("v-select",{attrs:{dense:"",outlined:"",loading:e.form.busy,items:e.meta.estados_civil,label:"Estado Civil","hide-details":"auto","error-messages":e.form.errors.get("IdEstadoCivil"),readonly:e.readonly},model:{value:e.form.IdEstadoCivil,callback:function(t){e.$set(e.form,"IdEstadoCivil",t)},expression:"form.IdEstadoCivil"}})],1),e._v(" "),t("v-col",{attrs:{cols:"6",md:"3"}},[t("v-autocomplete",{attrs:{loading:e.form.busy,dense:"",outlined:"",items:e.meta.ocupaciones,label:"Ocupación","hide-details":"auto",readonly:e.readonly,"error-messages":e.form.errors.get("IdTipoOcupacion")},model:{value:e.form.IdTipoOcupacion,callback:function(t){e.$set(e.form,"IdTipoOcupacion",t)},expression:"form.IdTipoOcupacion"}})],1),e._v(" "),t("v-col",{attrs:{cols:"6",md:"3"}},[t("v-text-field",{attrs:{dense:"",outlined:"",loading:e.form.busy,label:"Telefono*",clearable:"","hide-details":"auto","error-messages":e.form.errors.get("Telefono")},model:{value:e.form.Telefono,callback:function(t){e.$set(e.form,"Telefono",t)},expression:"form.Telefono"}})],1),e._v(" "),t("v-col",{attrs:{cols:"6",md:"3"}},[t("v-autocomplete",{attrs:{loading:e.form.busy,dense:"",outlined:"",items:e.meta.etnias,label:"Etnia*","hide-details":"auto",readonly:e.readonly,"error-messages":e.form.errors.get("IdEtnia")},model:{value:e.form.IdEtnia,callback:function(t){e.$set(e.form,"IdEtnia",t)},expression:"form.IdEtnia"}})],1),e._v(" "),t("v-col",{attrs:{cols:"12",md:"12"}},[t("v-text-field",{attrs:{dense:"",outlined:"",loading:e.form.busy,label:"Email*",clearable:"","hide-details":"auto","error-messages":e.form.errors.get("Email")},model:{value:e.form.Email,callback:function(t){e.$set(e.form,"Email",t)},expression:"form.Email"}})],1),e._v(" "),t("v-col",{attrs:{cols:"12",md:"3"}},[t("v-autocomplete",{attrs:{loading:e.form.busy,items:e.meta.departamentos,dense:"",outlined:"",label:"Departamento","hide-details":"auto","error-messages":e.form.errors.get("IdDepartamentoDomicilio"),readonly:e.readonly},on:{change:function(t){return e.getProvincias()}},model:{value:e.form.IdDepartamentoDomicilio,callback:function(t){e.$set(e.form,"IdDepartamentoDomicilio",t)},expression:"form.IdDepartamentoDomicilio"}})],1),e._v(" "),t("v-col",{attrs:{cols:"12",md:"3"}},[t("v-autocomplete",{attrs:{loading:e.form.busy,items:e.meta.provincias,dense:"",outlined:"",label:"Provincia","hide-details":"auto","error-messages":e.form.errors.get("IdProvinciaDomicilio"),readonly:e.readonly},on:{change:function(t){return e.getDistritos()}},model:{value:e.form.IdProvinciaDomicilio,callback:function(t){e.$set(e.form,"IdProvinciaDomicilio",t)},expression:"form.IdProvinciaDomicilio"}})],1),e._v(" "),t("v-col",{attrs:{cols:"12",md:"3"}},[t("v-autocomplete",{attrs:{loading:e.form.busy,items:e.meta.distritos,dense:"",outlined:"",label:"Distrito","hide-details":"auto","error-messages":e.form.errors.get("IdDistritoDomicilio"),readonly:e.readonly},on:{change:function(t){return e.getCentrosPoblados()}},model:{value:e.form.IdDistritoDomicilio,callback:function(t){e.$set(e.form,"IdDistritoDomicilio",t)},expression:"form.IdDistritoDomicilio"}})],1),e._v(" "),t("v-col",{attrs:{cols:"12",md:"3"}},[t("v-autocomplete",{attrs:{loading:e.form.busy,items:e.meta.centrosPoblados,dense:"",outlined:"",label:"Centro Poblado","hide-details":"auto","error-messages":e.form.errors.get("IdCentroPobladoDomicilio"),readonly:e.readonly},model:{value:e.form.IdCentroPobladoDomicilio,callback:function(t){e.$set(e.form,"IdCentroPobladoDomicilio",t)},expression:"form.IdCentroPobladoDomicilio"}})],1),e._v(" "),t("v-col",{attrs:{cols:"12"}},[t("v-text-field",{attrs:{dense:"",outlined:"",loading:e.form.busy,label:"Dirección domicilio",clearable:"","hide-details":"auto","error-messages":e.form.errors.get("DireccionDomicilio")},model:{value:e.form.DireccionDomicilio,callback:function(t){e.$set(e.form,"DireccionDomicilio",t)},expression:"form.DireccionDomicilio"}})],1)],1)],1),e._v(" "),t("v-col",{attrs:{cols:"5",md:"4"}},[e.historico.length>0?t("CSlimDataTable",{attrs:{respHeaders:e.historicoHeaders,items:e.historico},scopedSlots:e._u([{key:"top",fn:function(){return[t("strong",{staticClass:"ml-5"},[e._v("HISTORICO POSTULANTE")])]},proxy:!0},{key:"FechaSolicitud",fn:function(r){var o=r.item;return[t("v-chip",{attrs:{"x-small":"",outlined:"",label:""}},[t("strong",[e._v(e._s(o.FechaSolicitud))])])]}},{key:"EstadoExamenFisico",fn:function(e){var r=e.item;return[t("CState",{attrs:{values:r.EstadoExamenFisico,xsmall:""}})]}},{key:"Precalificacion",fn:function(e){var r=e.item;return[t("CState",{attrs:{values:r.Precalificacion,xsmall:""}})]}},{key:"actions",fn:function(r){var o=r.item;return[t("v-btn",{attrs:{icon:"","x-small":""},on:{click:function(t){return e.openSolicitud(o.Id)}}},[t("v-icon",[e._v("mdi-eye")])],1)]}}],null,!1,2619926047)}):e._e(),e._v(" "),t("ViajesList",{model:{value:e.form.Viajes,callback:function(t){e.$set(e.form,"Viajes",t)},expression:"form.Viajes"}}),e._v(" "),e.form.errors.has("tables")?t("small",{staticClass:"error--text",domProps:{innerHTML:e._s(e.form.errors.get("tables"))}}):e._e()],1)],1)],1)],1)}),[],!1,null,null,null);t.default=x.exports}}]);
>>>>>>> 7fbfd799c9539969fc1b7f564783f7b184547ba0
