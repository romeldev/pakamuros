<<<<<<< HEAD
(window.webpackJsonp=window.webpackJsonp||[]).push([[12],{mnRW:function(o,r,n){"use strict";n.r(r);var i=n("M2UX"),t=n("Yzh0"),e={components:{AdmisionForm:i.a,PrintTicket:t.a},data:function(){return{form:new Form({IdProgramacion:"31653"})}},mounted:function(){var o=this;this.$nextTick((function(){o.$refs.PrintTicket.open(646631)}))},methods:{onSearch:function(){this.$refs.AdmisionForm.open({action:"create",item:{IdProgramacion:36688,HoraInicio:"12:00",HoraFin:"12:15",EsCitaAdicional:!0}})}}},a=n("KHd+"),c=Object(a.a)(e,(function(){var o=this,r=o._self._c;return r("v-card",{staticClass:"mx-auto mt-5",attrs:{width:"300",outlined:""}},[r("v-card-text",[r("v-text-field",{attrs:{dense:"",outlined:"",label:"IdProgramacion","hide-details":"auto",error:o.form.errors.has("IdProgramacion"),"error-messages":o.form.errors.get("IdProgramacion"),"append-icon":"mdi-magnify"},on:{"click:append":function(r){return o.onSearch()}},model:{value:o.form.IdProgramacion,callback:function(r){o.$set(o.form,"IdProgramacion",r)},expression:"form.IdProgramacion"}})],1),o._v(" "),r("AdmisionForm",{ref:"AdmisionForm"}),o._v(" "),r("PrintTicket",{ref:"PrintTicket"})],1)}),[],!1,null,null,null);r.default=c.exports}}]);
=======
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
>>>>>>> 558e558b1f1fbfced3e5062d4d55e56ac474e4ff
