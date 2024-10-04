<<<<<<< HEAD
<<<<<<< HEAD
<<<<<<< HEAD
(window.webpackJsonp=window.webpackJsonp||[]).push([[17],{"2ZIm":function(e,t,a){"use strict";a.r(t);var n={props:{dialog:{type:Boolean,default:!1},prescripcion:{type:Object/Array}},data:function(){return{page:1,totalPages:0,loading:!1,pageSize:6,pageSizes:[3,6,9],items:[],headers:[],footerProps:[],reglaNull:[],errors:[]}},computed:{dialogState:{get:function(){return this.dialog&&this.search(),this.dialog},set:function(e){this.$emit("update:dialog",e)}}},watch:{showModal:function(e){}},mounted:function(){this.headers=[{text:"N° Cuenta",value:"id_atencion",sortable:!1},{text:"Receta",value:"receta",sortable:!1},{text:"Paciente",value:"Paciente",sortable:!1},{text:"Flujo",value:"cantidad",sortable:!1},{text:"Consumo",value:"total",sortable:!1},{text:"Apertura",value:"fecha_apertura",sortable:!1},{text:"Ultimo calc.",value:"fecha_last_cal",sortable:!1},{text:"Cierre",value:"fecha_cierre",sortable:!1},{text:"Estado",value:"estado",sortable:!1},{text:"Contenedores",value:"contenedores",sortable:!1},{text:"",value:"actions",sortable:!1}],this.footerProps={"disable-items-per-page":!0}},methods:{initialForm:function(){this.page=1,this.totalPages=0,this.items=[]},search:function(){var e=this;this.loading=!0,this.items=[],axios.post("/api/oxigeno/prescripciones/detalles",{id_atencion:this.prescripcion.id_atencion,page:this.page,pagesize:this.pageSize}).then((function(t){var a=t.data;e.items=a.resultado.data,e.totalPages=a.resultado.last_page})).catch((function(e){e.response?e.response.status:e.request})).finally((function(){e.loading=!1}))},handlePageChange:function(e){this.page=e,this.search()},handlePageSizeChange:function(e){this.pageSize=e,this.page=1,this.search()},close:function(){this.$emit("update:dialog",!1),this.initialForm()},swalMessage:function(e){var t=arguments.length>1&&void 0!==arguments[1]?arguments[1]:"Advertencia!",a=arguments.length>2&&void 0!==arguments[2]?arguments[2]:"warning";Swal.fire({title:t,text:e,icon:a,confirmButtonText:"Ok"})}}},i=a("KHd+"),o=Object(i.a)(n,(function(){var e=this,t=e._self._c;return t("v-row",{attrs:{justify:"center"}},[t("v-dialog",{attrs:{persistent:"","max-width":"100vw"},model:{value:e.dialogState,callback:function(t){e.dialogState=t},expression:"dialogState"}},[t("v-card",[t("v-card-title",[t("h6",[e._v("Detalles de prescripción")])]),e._v(" "),t("v-card-text",{staticClass:"pb-0"},[t("v-data-table",{staticClass:"elevation-1",attrs:{headers:e.headers,items:e.items,loading:e.loading,"loading-text":"Cargando...","disable-pagination":"","hide-default-footer":!0},scopedSlots:e._u([{key:"item.cantidad",fn:function(a){var n=a.item;return[t("span",[e._v(e._s("".concat(parseFloat(n.cantidad)," "))+"L/min")])]}},{key:"item.total",fn:function(a){var n=a.item;return[t("span",[e._v(e._s("".concat(parseFloat(n.total).toFixed(3)," "))+"m"),t("sup",[e._v("3")])])]}},{key:"item.estado",fn:function(a){var n=a.item;return[t("v-chip",{attrs:{color:"Abierto"===n.estado?"green":"","x-small":""}},[t("b",[e._v(e._s(n.estado))])])]}},{key:"item.contenedores",fn:function(a){var n=a.item;return[t("ul",e._l(n.contenedores,(function(a,n){return t("li",{key:n},[e._v("\n                "+e._s("".concat(a.tipo," - ").concat(a.serie))+"\n              ")])})),0)]}},{key:"item.fecha_apertura",fn:function(a){var n=a.item;return[t("span",[e._v(e._s("".concat(n.fecha_apertura," ").concat(n.hora_apertura)))])]}},{key:"item.fecha_last_cal",fn:function(a){var n=a.item;return[t("span",[e._v(e._s("".concat(n.fecha_last_cal?n.fecha_last_cal:""," ").concat(n.hora_last_cal?n.hora_last_cal:"")))])]}},{key:"item.fecha_cierre",fn:function(a){var n=a.item;return[t("span",[e._v(e._s("".concat(n.fecha_cierre?n.fecha_cierre:""," ").concat(n.hora_cierre?n.hora_cierre:"")))])]}}])}),e._v(" "),t("v-row",[t("v-col",{attrs:{cols:"4",sm:"3"}},[t("v-select",{attrs:{items:e.pageSizes,label:"Elementos por página"},on:{change:e.handlePageSizeChange},model:{value:e.pageSize,callback:function(t){e.pageSize=t},expression:"pageSize"}})],1),e._v(" "),t("v-col",{attrs:{cols:"12",sm:"9"}},[t("v-pagination",{staticClass:"align-content-end",attrs:{length:e.totalPages,"total-visible":"7","next-icon":"mdi-menu-right","prev-icon":"mdi-menu-left"},on:{input:e.handlePageChange},model:{value:e.page,callback:function(t){e.page=t},expression:"page"}})],1)],1)],1),e._v(" "),t("v-card-actions",[t("v-spacer"),e._v(" "),t("v-btn",{attrs:{color:"blue darken-1",text:""},on:{click:function(t){return e.close()}}},[e._v(" Cerrar")])],1)],1)],1)],1)}),[],!1,null,null,null);t.default=o.exports}}]);
=======
<<<<<<< HEAD
(window.webpackJsonp=window.webpackJsonp||[]).push([[17],{"2ZIm":function(e,t,a){"use strict";a.r(t);var n={props:{dialog:{type:Boolean,default:!1},prescripcion:{type:Object/Array}},data:function(){return{page:1,totalPages:0,loading:!1,pageSize:6,pageSizes:[3,6,9],items:[],headers:[],footerProps:[],reglaNull:[],errors:[]}},computed:{dialogState:{get:function(){return this.dialog&&this.search(),this.dialog},set:function(e){this.$emit("update:dialog",e)}}},watch:{showModal:function(e){}},mounted:function(){this.headers=[{text:"N° Cuenta",value:"id_atencion",sortable:!1},{text:"Receta",value:"receta",sortable:!1},{text:"Paciente",value:"Paciente",sortable:!1},{text:"Flujo",value:"cantidad",sortable:!1},{text:"Consumo",value:"total",sortable:!1},{text:"Apertura",value:"fecha_apertura",sortable:!1},{text:"Ultimo calc.",value:"fecha_last_cal",sortable:!1},{text:"Cierre",value:"fecha_cierre",sortable:!1},{text:"Estado",value:"estado",sortable:!1},{text:"Contenedores",value:"contenedores",sortable:!1},{text:"",value:"actions",sortable:!1}],this.footerProps={"disable-items-per-page":!0}},methods:{initialForm:function(){this.page=1,this.totalPages=0,this.items=[]},search:function(){var e=this;this.loading=!0,this.items=[],axios.post("/api/oxigeno/prescripciones/detalles",{id_atencion:this.prescripcion.id_atencion,page:this.page,pagesize:this.pageSize}).then((function(t){var a=t.data;e.items=a.resultado.data,e.totalPages=a.resultado.last_page})).catch((function(e){e.response?e.response.status:e.request})).finally((function(){e.loading=!1}))},handlePageChange:function(e){this.page=e,this.search()},handlePageSizeChange:function(e){this.pageSize=e,this.page=1,this.search()},close:function(){this.$emit("update:dialog",!1),this.initialForm()},swalMessage:function(e){var t=arguments.length>1&&void 0!==arguments[1]?arguments[1]:"Advertencia!",a=arguments.length>2&&void 0!==arguments[2]?arguments[2]:"warning";Swal.fire({title:t,text:e,icon:a,confirmButtonText:"Ok"})}}},i=a("KHd+"),o=Object(i.a)(n,(function(){var e=this,t=e._self._c;return t("v-row",{attrs:{justify:"center"}},[t("v-dialog",{attrs:{persistent:"","max-width":"100vw"},model:{value:e.dialogState,callback:function(t){e.dialogState=t},expression:"dialogState"}},[t("v-card",[t("v-card-title",[t("h6",[e._v("Detalles de prescripción")])]),e._v(" "),t("v-card-text",{staticClass:"pb-0"},[t("v-data-table",{staticClass:"elevation-1",attrs:{headers:e.headers,items:e.items,loading:e.loading,"loading-text":"Cargando...","disable-pagination":"","hide-default-footer":!0},scopedSlots:e._u([{key:"item.cantidad",fn:function(a){var n=a.item;return[t("span",[e._v(e._s("".concat(parseFloat(n.cantidad)," "))+"L/min")])]}},{key:"item.total",fn:function(a){var n=a.item;return[t("span",[e._v(e._s("".concat(parseFloat(n.total).toFixed(3)," "))+"m"),t("sup",[e._v("3")])])]}},{key:"item.estado",fn:function(a){var n=a.item;return[t("v-chip",{attrs:{color:"Abierto"===n.estado?"green":"","x-small":""}},[t("b",[e._v(e._s(n.estado))])])]}},{key:"item.contenedores",fn:function(a){var n=a.item;return[t("ul",e._l(n.contenedores,(function(a,n){return t("li",{key:n},[e._v("\n                "+e._s("".concat(a.tipo," - ").concat(a.serie))+"\n              ")])})),0)]}},{key:"item.fecha_apertura",fn:function(a){var n=a.item;return[t("span",[e._v(e._s("".concat(n.fecha_apertura," ").concat(n.hora_apertura)))])]}},{key:"item.fecha_last_cal",fn:function(a){var n=a.item;return[t("span",[e._v(e._s("".concat(n.fecha_last_cal?n.fecha_last_cal:""," ").concat(n.hora_last_cal?n.hora_last_cal:"")))])]}},{key:"item.fecha_cierre",fn:function(a){var n=a.item;return[t("span",[e._v(e._s("".concat(n.fecha_cierre?n.fecha_cierre:""," ").concat(n.hora_cierre?n.hora_cierre:"")))])]}}])}),e._v(" "),t("v-row",[t("v-col",{attrs:{cols:"4",sm:"3"}},[t("v-select",{attrs:{items:e.pageSizes,label:"Elementos por página"},on:{change:e.handlePageSizeChange},model:{value:e.pageSize,callback:function(t){e.pageSize=t},expression:"pageSize"}})],1),e._v(" "),t("v-col",{attrs:{cols:"12",sm:"9"}},[t("v-pagination",{staticClass:"align-content-end",attrs:{length:e.totalPages,"total-visible":"7","next-icon":"mdi-menu-right","prev-icon":"mdi-menu-left"},on:{input:e.handlePageChange},model:{value:e.page,callback:function(t){e.page=t},expression:"page"}})],1)],1)],1),e._v(" "),t("v-card-actions",[t("v-spacer"),e._v(" "),t("v-btn",{attrs:{color:"blue darken-1",text:""},on:{click:function(t){return e.close()}}},[e._v(" Cerrar")])],1)],1)],1)],1)}),[],!1,null,null,null);t.default=o.exports}}]);
=======
<<<<<<< HEAD
=======
>>>>>>> 78ab42b74affb26df9591c0febb25c7c1a17581e
=======
<<<<<<< HEAD
=======
(window.webpackJsonp=window.webpackJsonp||[]).push([[17],{"2ZIm":function(e,t,a){"use strict";a.r(t);var n={props:{dialog:{type:Boolean,default:!1},prescripcion:{type:Object/Array}},data:function(){return{page:1,totalPages:0,loading:!1,pageSize:6,pageSizes:[3,6,9],items:[],headers:[],footerProps:[],reglaNull:[],errors:[]}},computed:{dialogState:{get:function(){return this.dialog&&this.search(),this.dialog},set:function(e){this.$emit("update:dialog",e)}}},watch:{showModal:function(e){}},mounted:function(){this.headers=[{text:"N° Cuenta",value:"id_atencion",sortable:!1},{text:"Receta",value:"receta",sortable:!1},{text:"Paciente",value:"Paciente",sortable:!1},{text:"Flujo",value:"cantidad",sortable:!1},{text:"Consumo",value:"total",sortable:!1},{text:"Apertura",value:"fecha_apertura",sortable:!1},{text:"Ultimo calc.",value:"fecha_last_cal",sortable:!1},{text:"Cierre",value:"fecha_cierre",sortable:!1},{text:"Estado",value:"estado",sortable:!1},{text:"Contenedores",value:"contenedores",sortable:!1},{text:"",value:"actions",sortable:!1}],this.footerProps={"disable-items-per-page":!0}},methods:{initialForm:function(){this.page=1,this.totalPages=0,this.items=[]},search:function(){var e=this;this.loading=!0,this.items=[],axios.post("/api/oxigeno/prescripciones/detalles",{id_atencion:this.prescripcion.id_atencion,page:this.page,pagesize:this.pageSize}).then((function(t){var a=t.data;e.items=a.resultado.data,e.totalPages=a.resultado.last_page})).catch((function(e){e.response?e.response.status:e.request})).finally((function(){e.loading=!1}))},handlePageChange:function(e){this.page=e,this.search()},handlePageSizeChange:function(e){this.pageSize=e,this.page=1,this.search()},close:function(){this.$emit("update:dialog",!1),this.initialForm()},swalMessage:function(e){var t=arguments.length>1&&void 0!==arguments[1]?arguments[1]:"Advertencia!",a=arguments.length>2&&void 0!==arguments[2]?arguments[2]:"warning";Swal.fire({title:t,text:e,icon:a,confirmButtonText:"Ok"})}}},i=a("KHd+"),o=Object(i.a)(n,(function(){var e=this,t=e._self._c;return t("v-row",{attrs:{justify:"center"}},[t("v-dialog",{attrs:{persistent:"","max-width":"100vw"},model:{value:e.dialogState,callback:function(t){e.dialogState=t},expression:"dialogState"}},[t("v-card",[t("v-card-title",[t("h6",[e._v("Detalles de prescripción")])]),e._v(" "),t("v-card-text",{staticClass:"pb-0"},[t("v-data-table",{staticClass:"elevation-1",attrs:{headers:e.headers,items:e.items,loading:e.loading,"loading-text":"Cargando...","disable-pagination":"","hide-default-footer":!0},scopedSlots:e._u([{key:"item.cantidad",fn:function(a){var n=a.item;return[t("span",[e._v(e._s("".concat(parseFloat(n.cantidad)," "))+"L/min")])]}},{key:"item.total",fn:function(a){var n=a.item;return[t("span",[e._v(e._s("".concat(parseFloat(n.total).toFixed(3)," "))+"m"),t("sup",[e._v("3")])])]}},{key:"item.estado",fn:function(a){var n=a.item;return[t("v-chip",{attrs:{color:"Abierto"===n.estado?"green":"","x-small":""}},[t("b",[e._v(e._s(n.estado))])])]}},{key:"item.contenedores",fn:function(a){var n=a.item;return[t("ul",e._l(n.contenedores,(function(a,n){return t("li",{key:n},[e._v("\n                "+e._s("".concat(a.tipo," - ").concat(a.serie))+"\n              ")])})),0)]}},{key:"item.fecha_apertura",fn:function(a){var n=a.item;return[t("span",[e._v(e._s("".concat(n.fecha_apertura," ").concat(n.hora_apertura)))])]}},{key:"item.fecha_last_cal",fn:function(a){var n=a.item;return[t("span",[e._v(e._s("".concat(n.fecha_last_cal?n.fecha_last_cal:""," ").concat(n.hora_last_cal?n.hora_last_cal:"")))])]}},{key:"item.fecha_cierre",fn:function(a){var n=a.item;return[t("span",[e._v(e._s("".concat(n.fecha_cierre?n.fecha_cierre:""," ").concat(n.hora_cierre?n.hora_cierre:"")))])]}}])}),e._v(" "),t("v-row",[t("v-col",{attrs:{cols:"4",sm:"3"}},[t("v-select",{attrs:{items:e.pageSizes,label:"Elementos por página"},on:{change:e.handlePageSizeChange},model:{value:e.pageSize,callback:function(t){e.pageSize=t},expression:"pageSize"}})],1),e._v(" "),t("v-col",{attrs:{cols:"12",sm:"9"}},[t("v-pagination",{staticClass:"align-content-end",attrs:{length:e.totalPages,"total-visible":"7","next-icon":"mdi-menu-right","prev-icon":"mdi-menu-left"},on:{input:e.handlePageChange},model:{value:e.page,callback:function(t){e.page=t},expression:"page"}})],1)],1)],1),e._v(" "),t("v-card-actions",[t("v-spacer"),e._v(" "),t("v-btn",{attrs:{color:"blue darken-1",text:""},on:{click:function(t){return e.close()}}},[e._v(" Cerrar")])],1)],1)],1)],1)}),[],!1,null,null,null);t.default=o.exports}}]);
=======
<<<<<<< HEAD
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
=======
>>>>>>> d19aede926ff37da56bfac1485635c0dbcbf35e8
>>>>>>> f6cb789b68d7cbea6956270113675625dc027270
(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[17],{

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionDetalles.vue?vue&type=script&lang=js&":
/*!*********************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/oxigeno/produccion/PrescripcionDetalles.vue?vue&type=script&lang=js& ***!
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
    prescripcion: {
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
      reglaNull: [],
      errors: []
    };
  },
  computed: {
    dialogState: {
      get: function get() {
        if (this.dialog) {
          this.search();
        }
        return this.dialog;
      },
      set: function set(val) {
        this.$emit("update:dialog", val);
      }
    }
  },
  watch: {
    showModal: function showModal(val) {
      if (val == true) {}
    }
  },
  mounted: function mounted() {
    // Tabla
    this.headers = [{
      text: "N° Cuenta",
      value: "id_atencion",
      sortable: false
    }, {
      text: "Receta",
      value: "receta",
      sortable: false
    }, {
      text: "Paciente",
      value: "Paciente",
      sortable: false
    }, {
      text: "Flujo",
      value: "cantidad",
      sortable: false
    }, {
      text: "Consumo",
      value: "total",
      sortable: false
    }, {
      text: "Apertura",
      value: "fecha_apertura",
      sortable: false
    }, {
      text: "Ultimo calc.",
      value: "fecha_last_cal",
      sortable: false
    }, {
      text: "Cierre",
      value: "fecha_cierre",
      sortable: false
    }, {
      text: "Estado",
      value: "estado",
      sortable: false
    }, {
      text: "Contenedores",
      value: "contenedores",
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
      axios.post("/api/oxigeno/prescripciones/detalles", {
        id_atencion: this.prescripcion.id_atencion,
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
    close: function close() {
      this.$emit("update:dialog", false);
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

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionDetalles.vue?vue&type=template&id=1818a326&":
/*!*******************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/oxigeno/produccion/PrescripcionDetalles.vue?vue&type=template&id=1818a326& ***!
  \*******************************************************************************************************************************************************************************************************************************************************************/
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
      "max-width": "100vw"
    },
    model: {
      value: _vm.dialogState,
      callback: function callback($$v) {
        _vm.dialogState = $$v;
      },
      expression: "dialogState"
    }
  }, [_c("v-card", [_c("v-card-title", [_c("h6", [_vm._v("Detalles de prescripción")])]), _vm._v(" "), _c("v-card-text", {
    staticClass: "pb-0"
  }, [_c("v-data-table", {
    staticClass: "elevation-1",
    attrs: {
      headers: _vm.headers,
      items: _vm.items,
      loading: _vm.loading,
      "loading-text": "Cargando...",
      "disable-pagination": "",
      "hide-default-footer": true
    },
    scopedSlots: _vm._u([{
      key: "item.cantidad",
      fn: function fn(_ref) {
        var item = _ref.item;
        return [_c("span", [_vm._v(_vm._s("".concat(parseFloat(item.cantidad), " ")) + "L/min")])];
      }
    }, {
      key: "item.total",
      fn: function fn(_ref2) {
        var item = _ref2.item;
        return [_c("span", [_vm._v(_vm._s("".concat(parseFloat(item.total).toFixed(3), " ")) + "m"), _c("sup", [_vm._v("3")])])];
      }
    }, {
      key: "item.estado",
      fn: function fn(_ref3) {
        var item = _ref3.item;
        return [_c("v-chip", {
          attrs: {
            color: item.estado === "Abierto" ? "green" : "",
            "x-small": ""
          }
        }, [_c("b", [_vm._v(_vm._s(item.estado))])])];
      }
    }, {
      key: "item.contenedores",
      fn: function fn(_ref4) {
        var item = _ref4.item;
        return [_c("ul", _vm._l(item.contenedores, function (item, key) {
          return _c("li", {
            key: key
          }, [_vm._v("\n                " + _vm._s("".concat(item.tipo, " - ").concat(item.serie)) + "\n              ")]);
        }), 0)];
      }
    }, {
      key: "item.fecha_apertura",
      fn: function fn(_ref5) {
        var item = _ref5.item;
        return [_c("span", [_vm._v(_vm._s("".concat(item.fecha_apertura, " ").concat(item.hora_apertura)))])];
      }
    }, {
      key: "item.fecha_last_cal",
      fn: function fn(_ref6) {
        var item = _ref6.item;
        return [_c("span", [_vm._v(_vm._s("".concat(item.fecha_last_cal ? item.fecha_last_cal : "", " ").concat(item.hora_last_cal ? item.hora_last_cal : "")))])];
      }
    }, {
      key: "item.fecha_cierre",
      fn: function fn(_ref7) {
        var item = _ref7.item;
        return [_c("span", [_vm._v(_vm._s("".concat(item.fecha_cierre ? item.fecha_cierre : "", " ").concat(item.hora_cierre ? item.hora_cierre : "")))])];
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

/***/ "./resources/js/views/oxigeno/produccion/PrescripcionDetalles.vue":
/*!************************************************************************!*\
  !*** ./resources/js/views/oxigeno/produccion/PrescripcionDetalles.vue ***!
  \************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _PrescripcionDetalles_vue_vue_type_template_id_1818a326___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./PrescripcionDetalles.vue?vue&type=template&id=1818a326& */ "./resources/js/views/oxigeno/produccion/PrescripcionDetalles.vue?vue&type=template&id=1818a326&");
/* harmony import */ var _PrescripcionDetalles_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./PrescripcionDetalles.vue?vue&type=script&lang=js& */ "./resources/js/views/oxigeno/produccion/PrescripcionDetalles.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ../../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");





/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__["default"])(
  _PrescripcionDetalles_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _PrescripcionDetalles_vue_vue_type_template_id_1818a326___WEBPACK_IMPORTED_MODULE_0__["render"],
  _PrescripcionDetalles_vue_vue_type_template_id_1818a326___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  null,
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/views/oxigeno/produccion/PrescripcionDetalles.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/views/oxigeno/produccion/PrescripcionDetalles.vue?vue&type=script&lang=js&":
/*!*************************************************************************************************!*\
  !*** ./resources/js/views/oxigeno/produccion/PrescripcionDetalles.vue?vue&type=script&lang=js& ***!
  \*************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionDetalles_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/babel-loader/lib??ref--4-0!../../../../../node_modules/vue-loader/lib??vue-loader-options!./PrescripcionDetalles.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionDetalles.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionDetalles_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/views/oxigeno/produccion/PrescripcionDetalles.vue?vue&type=template&id=1818a326&":
/*!*******************************************************************************************************!*\
  !*** ./resources/js/views/oxigeno/produccion/PrescripcionDetalles.vue?vue&type=template&id=1818a326& ***!
  \*******************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionDetalles_vue_vue_type_template_id_1818a326___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/babel-loader/lib??ref--4-0!../../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../../../node_modules/vue-loader/lib??vue-loader-options!./PrescripcionDetalles.vue?vue&type=template&id=1818a326& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionDetalles.vue?vue&type=template&id=1818a326&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionDetalles_vue_vue_type_template_id_1818a326___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionDetalles_vue_vue_type_template_id_1818a326___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ })

<<<<<<< HEAD
}]);
=======
(window.webpackJsonp=window.webpackJsonp||[]).push([[17],{"2ZIm":function(e,t,a){"use strict";a.r(t);var n={props:{dialog:{type:Boolean,default:!1},prescripcion:{type:Object/Array}},data:function(){return{page:1,totalPages:0,loading:!1,pageSize:6,pageSizes:[3,6,9],items:[],headers:[],footerProps:[],reglaNull:[],errors:[]}},computed:{dialogState:{get:function(){return this.dialog&&this.search(),this.dialog},set:function(e){this.$emit("update:dialog",e)}}},watch:{showModal:function(e){}},mounted:function(){this.headers=[{text:"N° Cuenta",value:"id_atencion",sortable:!1},{text:"Receta",value:"receta",sortable:!1},{text:"Paciente",value:"Paciente",sortable:!1},{text:"Flujo",value:"cantidad",sortable:!1},{text:"Consumo",value:"total",sortable:!1},{text:"Apertura",value:"fecha_apertura",sortable:!1},{text:"Ultimo calc.",value:"fecha_last_cal",sortable:!1},{text:"Cierre",value:"fecha_cierre",sortable:!1},{text:"Estado",value:"estado",sortable:!1},{text:"Contenedores",value:"contenedores",sortable:!1},{text:"",value:"actions",sortable:!1}],this.footerProps={"disable-items-per-page":!0}},methods:{initialForm:function(){this.page=1,this.totalPages=0,this.items=[]},search:function(){var e=this;this.loading=!0,this.items=[],axios.post("/api/oxigeno/prescripciones/detalles",{id_atencion:this.prescripcion.id_atencion,page:this.page,pagesize:this.pageSize}).then((function(t){var a=t.data;e.items=a.resultado.data,e.totalPages=a.resultado.last_page})).catch((function(e){e.response?e.response.status:e.request})).finally((function(){e.loading=!1}))},handlePageChange:function(e){this.page=e,this.search()},handlePageSizeChange:function(e){this.pageSize=e,this.page=1,this.search()},close:function(){this.$emit("update:dialog",!1),this.initialForm()},swalMessage:function(e){var t=arguments.length>1&&void 0!==arguments[1]?arguments[1]:"Advertencia!",a=arguments.length>2&&void 0!==arguments[2]?arguments[2]:"warning";Swal.fire({title:t,text:e,icon:a,confirmButtonText:"Ok"})}}},i=a("KHd+"),o=Object(i.a)(n,(function(){var e=this,t=e._self._c;return t("v-row",{attrs:{justify:"center"}},[t("v-dialog",{attrs:{persistent:"","max-width":"100vw"},model:{value:e.dialogState,callback:function(t){e.dialogState=t},expression:"dialogState"}},[t("v-card",[t("v-card-title",[t("h6",[e._v("Detalles de prescripción")])]),e._v(" "),t("v-card-text",{staticClass:"pb-0"},[t("v-data-table",{staticClass:"elevation-1",attrs:{headers:e.headers,items:e.items,loading:e.loading,"loading-text":"Cargando...","disable-pagination":"","hide-default-footer":!0},scopedSlots:e._u([{key:"item.cantidad",fn:function(a){var n=a.item;return[t("span",[e._v(e._s("".concat(parseFloat(n.cantidad)," "))+"L/min")])]}},{key:"item.total",fn:function(a){var n=a.item;return[t("span",[e._v(e._s("".concat(parseFloat(n.total).toFixed(3)," "))+"m"),t("sup",[e._v("3")])])]}},{key:"item.estado",fn:function(a){var n=a.item;return[t("v-chip",{attrs:{color:"Abierto"===n.estado?"green":"","x-small":""}},[t("b",[e._v(e._s(n.estado))])])]}},{key:"item.contenedores",fn:function(a){var n=a.item;return[t("ul",e._l(n.contenedores,(function(a,n){return t("li",{key:n},[e._v("\n                "+e._s("".concat(a.tipo," - ").concat(a.serie))+"\n              ")])})),0)]}},{key:"item.fecha_apertura",fn:function(a){var n=a.item;return[t("span",[e._v(e._s("".concat(n.fecha_apertura," ").concat(n.hora_apertura)))])]}},{key:"item.fecha_last_cal",fn:function(a){var n=a.item;return[t("span",[e._v(e._s("".concat(n.fecha_last_cal?n.fecha_last_cal:""," ").concat(n.hora_last_cal?n.hora_last_cal:"")))])]}},{key:"item.fecha_cierre",fn:function(a){var n=a.item;return[t("span",[e._v(e._s("".concat(n.fecha_cierre?n.fecha_cierre:""," ").concat(n.hora_cierre?n.hora_cierre:"")))])]}}])}),e._v(" "),t("v-row",[t("v-col",{attrs:{cols:"4",sm:"3"}},[t("v-select",{attrs:{items:e.pageSizes,label:"Elementos por página"},on:{change:e.handlePageSizeChange},model:{value:e.pageSize,callback:function(t){e.pageSize=t},expression:"pageSize"}})],1),e._v(" "),t("v-col",{attrs:{cols:"12",sm:"9"}},[t("v-pagination",{staticClass:"align-content-end",attrs:{length:e.totalPages,"total-visible":"7","next-icon":"mdi-menu-right","prev-icon":"mdi-menu-left"},on:{input:e.handlePageChange},model:{value:e.page,callback:function(t){e.page=t},expression:"page"}})],1)],1)],1),e._v(" "),t("v-card-actions",[t("v-spacer"),e._v(" "),t("v-btn",{attrs:{color:"blue darken-1",text:""},on:{click:function(t){return e.close()}}},[e._v(" Cerrar")])],1)],1)],1)],1)}),[],!1,null,null,null);t.default=o.exports}}]);
<<<<<<< HEAD
>>>>>>> e1abcd1db954a3c05d797102808f5d8b656a4fa3
>>>>>>> d67a132e33fbf217af0bf886a46dceba315598e4
>>>>>>> 1d29f8b207dc813fecd5b5780514374bd4fe82a9
=======
}]);
>>>>>>> 78ab42b74affb26df9591c0febb25c7c1a17581e
=======
<<<<<<< HEAD
>>>>>>> 26f249bbbbb4a65b90ffce597f04fe99ab4564e8
=======
>>>>>>> e1abcd1db954a3c05d797102808f5d8b656a4fa3
>>>>>>> d67a132e33fbf217af0bf886a46dceba315598e4
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
=======
}]);
>>>>>>> d19aede926ff37da56bfac1485635c0dbcbf35e8
>>>>>>> f6cb789b68d7cbea6956270113675625dc027270
