<<<<<<< HEAD
(window.webpackJsonp=window.webpackJsonp||[]).push([[7],{"8Uud":function(e,t,i){"use strict";i.r(t);var o={props:{dialog:{type:Boolean,default:!1},actions:{type:String,default:"CREATE"},prescripcion:{type:Object}},components:{ModalAtencionesRed:function(){return i.e(15).then(i.bind(null,"pKka"))}},data:function(){return{loading:!1,dialogoBusquedaPac:!1,editedItem:{id_paciente:null,id_empleado_prescribe:null,id_atencion:null,cantidad:null,fecha_apertura:"",hora_apertura:"",receta:null,tipo_flujo_contenedor:"RED",contenedores:[]},atencion:{ApellidosNombres:null,IdAtencion:null,Servicio:null},rules:{counter:function(e){return 1<=e<=15||"Min 1 - Max 15"}},entriesPrescriptores:[],entriesFlujoConsumo:[],entriesContenedores:[],contenedorSelected:null,entriesTiposFlujoContenedor:[{value:"RED"},{value:"CILINDRO"}],errors:[],headers:[]}},computed:{formTitle:function(){return"CREATE"===this.actions?"Formulario Nueva Prescripción":"Formulario Actualizar Consumo"},dateLabel:function(){return"UPDATE"===this.actions?"Fecha actualización":"Fecha apertura"},timeLabel:function(){return"UPDATE"===this.actions?"Hora actualización":"Hora apertura"},dialogState:{get:function(){return this.dialog&&("UPDATE"===this.actions?(Object.assign(this.editedItem,this.prescripcion),"RED"!=this.editedItem.tipo_flujo_contenedor&&(this.editedItem.contenedores=[]),this.editedItem.receta=null,this.buscarAtencion()):this.editedItem.contenedores=[{id:"1",id_tipo_contenedor:"5",disponibilidad:".14",capacidad:"100000.00",serie:"R. HOSPITAL 01",n_iden_propietario:"20230089630",tipo:"RED",text:"R. HOSPITAL 01-RED"}]),this.dialog},set:function(e){!1===e&&(Object.assign(this.editedItem,{id_paciente:null,id_empleado_prescribe:null,id_atencion:null,cantidad:null,fecha_apertura:"",hora_apertura:"",receta:null,tipo_flujo_contenedor:"RED",contenedores:[]}),Object.assign(this.atencion,{ApellidosNombres:null,IdAtencion:null,Servicio:null}),this.errors=[]),this.$emit("update:dialog",e)}},contenedoresItems:function(){return this.entriesContenedores.map((function(e){var t="".concat(e.serie,"-").concat(e.tipo);return Object.assign({},e,{text:t})}))},contenedoresItemsFilter:function(){var e=this;return this.contenedoresItems.filter((function(t){var i=t.id_tipo_contenedor;return"CILINDRO"===e.editedItem.tipo_flujo_contenedor&&1==i||"CILINDRO"!==e.editedItem.tipo_flujo_contenedor&&1!=i}))}},watch:{"atencion.IdAtencion":{handler:function(e,t){this.editedItem.id_atencion=e}},"atencion.IdPaciente":{handler:function(e,t){this.editedItem.id_paciente=e}},"editedItem.tipo_flujo_contenedor":{handler:function(e,t){var i=this.editedItem.contenedores;"CILINDRO"===e?i=i.filter((function(e){return 1==e.id_tipo_contenedor})):(i.forEach((function(e,t){1==e.id_tipo_contenedor&&i.splice(t,1)})),i=[{id:"1",id_tipo_contenedor:"5",disponibilidad:".14",capacidad:"100000.00",serie:"R. HOSPITAL 01",n_iden_propietario:"20230089630",tipo:"RED",text:"R. HOSPITAL 01-RED"}]),this.editedItem.contenedores=i}}},mounted:function(){this.getPrescriptores(),this.getFlujoConsumo(),this.getContenedores(),this.headers=[{text:"Serie",value:"serie",sortable:!1,width:"22%"},{text:"Tipo",value:"tipo",sortable:!1,width:"26%"},{text:"Capacidad",value:"capacidad",sortable:!1,width:"20%"},{text:"Disponibilidad",value:"disponibilidad",sortable:!1,width:"20%"},{text:"",value:"actions",sortable:!1,width:"12%"}]},methods:{initState:function(){var e=Moment(new Date).format("YYYY-MM-DD HH:mm");this.editedItem.fecha_apertura=e.substr(0,10),this.editedItem.hora_apertura=e.substr(11,17)},getContenedores:function(){var e=this;axios.post("/api/oxigeno/contenedor/select-from-hospital").then((function(t){var i=t.data;e.entriesContenedores=i})).catch((function(e){Toast.fire({icon:"error",title:e.response.data.message})}))},getPrescriptores:function(){var e=this;axios.post("/api/oxigeno/prescriptores-select").then((function(t){var i=t.data;e.entriesPrescriptores=i.resultados})).catch((function(e){Toast.fire({icon:"error",title:e.response.data.message})}))},getFlujoConsumo:function(){var e=this;axios.post("/api/oxigeno/flujo-consumo-select").then((function(t){var i=t.data;e.entriesFlujoConsumo=i.resultados})).catch((function(e){Toast.fire({icon:"error",title:e.response.data.message})}))},save:function(){var e=this,t=this.$store.getters.GET_USER_ID;this.editedItem.id_empleado_apertura=t;var i=[];if(this.editedItem.contenedores.forEach((function(e){i.push(e.id)})),0===this.editedItem.contenedores.length)return this.$store.dispatch("SWAL_MESSAGE",{message:"Debes de seleccionar al menos una fuente de oxigeno"});this.editedItem.id_contenedores=i;var o="UPDATE"===this.actions?"/api/oxigeno/prescripcion/update":"/api/oxigeno/prescripcion/store";axios.post(o,this.editedItem).then((function(t){var i=t.data;"200"==i.status?(Toast.fire({icon:"success",title:i.message}),e.$emit("update:actions","SUCCESS"),e.dialogState=!1):Toast.fire({icon:"error",title:i.message})})).catch((function(t){Toast.fire({icon:"error",title:t.response.data.message}),422==t.response.status&&(e.errors=t.response.data.errors)}))},buscarAtencion:function(){var e=this;this.loading=!0,this.items=[],axios.post("/api/oxigeno/buscar/atenciones",{tipo:"IdAtencion",parametro:this.editedItem.id_atencion,page:1,pagesize:6}).then((function(t){var i=t.data;i.resultado.data.length>0&&(e.atencion=i.resultado.data[0])})).catch((function(e){e.response?e.response.status:e.request})).finally((function(){e.loading=!1}))},addContenedores:function(){var e=this;if(null!=this.contenedorSelected){-1===this.editedItem.contenedores.findIndex((function(t){return t.id===e.contenedorSelected.id}))?(this.editedItem.contenedores.push(this.contenedorSelected),this.contenedorSelected=null):window.alert("Contendor ya registrado")}else window.alert("Seleccione primero un contenedor")},removeContenedor:function(e){var t;-1!=(t=this.editedItem.contenedores.findIndex((function(t){return t.id===e.id})))&&this.editedItem.contenedores.splice(t,1)}}},n=(i("JgPE"),i("KHd+")),a=Object(n.a)(o,(function(){var e=this,t=e._self._c;return t("v-dialog",{attrs:{"max-width":"45rem"},model:{value:e.dialogState,callback:function(t){e.dialogState=t},expression:"dialogState"}},[t("v-card",[t("v-card-title",[t("span",{staticClass:"headline"},[e._v(e._s(e.formTitle))])]),e._v(" "),t("v-card-text",[t("v-row",[t("v-col",{staticClass:"py-1 px-1",attrs:{cols:"auto"}},[t("v-text-field",{staticStyle:{width:"10rem !important"},attrs:{type:"number",min:"0",label:"N° Cuenta","append-outer-icon":"mdi-magnify","error-messages":e.errors.id_atencion,disabled:"UPDATE"===e.actions},on:{keyup:function(t){return!t.type.indexOf("key")&&e._k(t.keyCode,"enter",13,t.key,"Enter")?null:e.buscarAtencion()},"click:append-outer":function(t){e.dialogoBusquedaPac=!0}},model:{value:e.editedItem.id_atencion,callback:function(t){e.$set(e.editedItem,"id_atencion",t)},expression:"editedItem.id_atencion"}})],1),e._v(" "),t("v-col",{staticClass:"py-1 pr-1",attrs:{cols:"auto"}},[t("v-text-field",{attrs:{type:"date",placeholder:"día/mes/año",label:e.dateLabel},model:{value:e.editedItem.fecha_apertura,callback:function(t){e.$set(e.editedItem,"fecha_apertura",t)},expression:"editedItem.fecha_apertura"}})],1),e._v(" "),t("v-col",{staticClass:"py-1",attrs:{cols:"auto"}},[t("v-text-field",{staticStyle:{width:"6rem !important"},attrs:{type:"time",label:e.timeLabel,"error-messages":e.errors.hora_apertura},model:{value:e.editedItem.hora_apertura,callback:function(t){e.$set(e.editedItem,"hora_apertura",t)},expression:"editedItem.hora_apertura"}})],1),e._v(" "),t("v-col",{staticClass:"py-1",attrs:{cols:"auto"}},[t("v-autocomplete",{staticStyle:{width:"10rem !important"},attrs:{outlined:"",dense:"",label:"Oxigeno L/min",items:e.entriesFlujoConsumo,"error-messages":e.errors.cantidad,"item-value":"cantidad","item-text":"descripcion",clearable:""},model:{value:e.editedItem.cantidad,callback:function(t){e.$set(e.editedItem,"cantidad",t)},expression:"editedItem.cantidad"}})],1)],1),e._v(" "),t("v-row",[t("v-col",{staticClass:"py-1 px-1",attrs:{cols:"auto"}},[t("v-text-field",{staticStyle:{width:"17rem !important"},attrs:{dense:"",value:e.atencion.ApellidosNombres,label:"Paciente","error-messages":e.errors.id_paciente,disabled:"UPDATE"===e.actions}})],1),e._v(" "),t("v-col",{staticClass:"py-1",attrs:{cols:"auto"}},[t("v-text-field",{attrs:{dense:"",value:e.atencion.Servicio,placeholder:"Servicio",label:"Servicio",disabled:"UPDATE"===e.actions}})],1)],1),e._v(" "),t("v-row",[t("v-col",{staticClass:"py-1 px-1",attrs:{cols:"6"}},[t("v-autocomplete",{staticClass:"form-control",attrs:{dense:"",solo:"",label:"Seleccione el prescriptor",items:e.entriesPrescriptores,"error-messages":e.errors.id_empleado_prescribe,"item-value":"IdEmpleado","item-text":"ApellidosNombres",clearable:""},model:{value:e.editedItem.id_empleado_prescribe,callback:function(t){e.$set(e.editedItem,"id_empleado_prescribe",t)},expression:"editedItem.id_empleado_prescribe"}})],1),e._v(" "),t("v-col",{staticClass:"py-1 px-1",attrs:{cols:"6"}},[t("v-text-field",{staticStyle:{width:"15rem !important"},attrs:{dense:"",solo:"",label:"N° Receta","error-messages":e.errors.receta},model:{value:e.editedItem.receta,callback:function(t){e.$set(e.editedItem,"receta",t)},expression:"editedItem.receta"}})],1)],1),e._v(" "),t("v-divider"),e._v(" "),t("fieldset",{staticClass:"mb-1"},[t("legend",{staticStyle:{"font-size":"11px !important"}},[e._v("FUENTE DE OXIGENO")]),e._v(" "),t("v-row",[t("v-col",{staticClass:"py-1 px-1",attrs:{cols:"auto"}},[t("v-select",{staticStyle:{width:"15rem !important"},attrs:{outlined:"",dense:"","hide-details":"",label:"Tipo Fuente",items:e.entriesTiposFlujoContenedor,"error-messages":e.errors.tipo_flujo_contenedor,"item-value":"value","item-text":"value"},model:{value:e.editedItem.tipo_flujo_contenedor,callback:function(t){e.$set(e.editedItem,"tipo_flujo_contenedor",t)},expression:"editedItem.tipo_flujo_contenedor"}})],1),e._v(" "),t("v-col",{staticClass:"py-1 px-1",attrs:{cols:"auto"}},[t("v-autocomplete",{staticStyle:{width:"15rem !important"},attrs:{outlined:"",dense:"","hide-details":"",label:"Contenedor",items:e.contenedoresItemsFilter,disabled:"RED"===e.editedItem.tipo_flujo_contenedor,"append-outer-icon":"mdi-plus-circle-outline","return-object":""},on:{"click:append-outer":function(t){return e.addContenedores()}},model:{value:e.contenedorSelected,callback:function(t){e.contenedorSelected=t},expression:"contenedorSelected"}})],1)],1),e._v(" "),t("v-row",[t("v-col",{staticClass:"py-1 px-1",attrs:{cols:"12"}},[t("v-data-table",{attrs:{headers:e.headers,"no-data-text":"No se ha seleccionado ninguna fuente de oxigeno","full-width":"",dense:"",items:e.editedItem.contenedores,"footer-props":{"items-per-page-options":[5]},"items-per-page":5},scopedSlots:e._u([{key:"item.actions",fn:function(i){var o=i.item;return[t("v-btn",{attrs:{icon:"",disabled:"RED"===e.editedItem.tipo_flujo_contenedor},on:{click:function(t){return e.removeContenedor(o)}}},[t("v-icon",{attrs:{color:"error"}},[e._v("mdi-minus-circle-outline")])],1)]}}])})],1)],1)],1),e._v(" "),t("modal-atenciones-red",{attrs:{showModal:e.dialogoBusquedaPac,return:e.atencion},on:{"update:showModal":function(t){e.dialogoBusquedaPac=t},"update:show-modal":function(t){e.dialogoBusquedaPac=t},"update:return":function(t){e.atencion=t}}})],1),e._v(" "),t("v-card-actions",[t("v-spacer"),e._v(" "),t("v-btn",{attrs:{color:"error"},on:{click:function(t){e.dialogState=!1}}},[e._v("CANCELAR")]),e._v(" "),t("v-btn",{attrs:{color:"primary"},on:{click:function(t){return e.save()}}},[e._v("GUARDAR")])],1)],1)],1)}),[],!1,null,"8554f184",null);t.default=a.exports},JgPE:function(e,t,i){"use strict";i("Sl3v")},L1uc:function(e,t,i){(e.exports=i("I1BE")(!1)).push([e.i,".input-x-small[data-v-8554f184]{width:10rem!important}.input-x-small[data-v-8554f184],.span-x-small[data-v-8554f184]{height:1.5rem!important;font-size:.8rem!important}.span-x-small[data-v-8554f184]{width:7rem!important}.width-input-x-small[data-v-8554f184]{width:10rem!important;font-size:.8rem!important}.height-input-x-small[data-v-8554f184]{height:1.5rem!important;font-size:.8rem!important}#btn-x-small[data-v-8554f184]{width:1.5rem;height:1.5rem}fieldset[data-v-8554f184]{display:block;margin-inline-start:2px!important;margin-inline-end:2px!important;padding-block-start:.35em!important;padding-inline-start:.75em!important;padding-inline-end:.75em!important;padding-block-end:.625em!important;min-inline-size:-moz-min-content!important;min-inline-size:min-content!important;border:1px groove threedface!important;-o-border-image:initial!important;border-image:initial!important;width:100%;height:100%}legend[data-v-8554f184]{font-size:14px;display:block!important;padding-inline-start:2px!important;padding-inline-end:2px!important;border:initial none!important;border-color:initial!important;-o-border-image:initial!important;border-image:initial!important}",""])},Sl3v:function(e,t,i){var o=i("L1uc");"string"==typeof o&&(o=[[e.i,o,""]]);var n={hmr:!0,transform:void 0,insertInto:void 0};i("aET+")(o,n);o.locals&&(e.exports=o.locals)}}]);
=======
<<<<<<< HEAD
(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[7],{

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
(window.webpackJsonp=window.webpackJsonp||[]).push([[7],{"8Uud":function(e,t,i){"use strict";i.r(t);var o={props:{dialog:{type:Boolean,default:!1},actions:{type:String,default:"CREATE"},prescripcion:{type:Object}},components:{ModalAtencionesRed:function(){return i.e(15).then(i.bind(null,"pKka"))}},data:function(){return{loading:!1,dialogoBusquedaPac:!1,editedItem:{id_paciente:null,id_empleado_prescribe:null,id_atencion:null,cantidad:null,fecha_apertura:"",hora_apertura:"",receta:null,tipo_flujo_contenedor:"RED",contenedores:[]},atencion:{ApellidosNombres:null,IdAtencion:null,Servicio:null},rules:{counter:function(e){return 1<=e<=15||"Min 1 - Max 15"}},entriesPrescriptores:[],entriesFlujoConsumo:[],entriesContenedores:[],contenedorSelected:null,entriesTiposFlujoContenedor:[{value:"RED"},{value:"CILINDRO"}],errors:[],headers:[]}},computed:{formTitle:function(){return"CREATE"===this.actions?"Formulario Nueva Prescripción":"Formulario Actualizar Consumo"},dateLabel:function(){return"UPDATE"===this.actions?"Fecha actualización":"Fecha apertura"},timeLabel:function(){return"UPDATE"===this.actions?"Hora actualización":"Hora apertura"},dialogState:{get:function(){return this.dialog&&("UPDATE"===this.actions?(Object.assign(this.editedItem,this.prescripcion),"RED"!=this.editedItem.tipo_flujo_contenedor&&(this.editedItem.contenedores=[]),this.editedItem.receta=null,this.buscarAtencion()):this.editedItem.contenedores=[{id:"1",id_tipo_contenedor:"5",disponibilidad:".14",capacidad:"100000.00",serie:"R. HOSPITAL 01",n_iden_propietario:"20230089630",tipo:"RED",text:"R. HOSPITAL 01-RED"}]),this.dialog},set:function(e){!1===e&&(Object.assign(this.editedItem,{id_paciente:null,id_empleado_prescribe:null,id_atencion:null,cantidad:null,fecha_apertura:"",hora_apertura:"",receta:null,tipo_flujo_contenedor:"RED",contenedores:[]}),Object.assign(this.atencion,{ApellidosNombres:null,IdAtencion:null,Servicio:null}),this.errors=[]),this.$emit("update:dialog",e)}},contenedoresItems:function(){return this.entriesContenedores.map((function(e){var t="".concat(e.serie,"-").concat(e.tipo);return Object.assign({},e,{text:t})}))},contenedoresItemsFilter:function(){var e=this;return this.contenedoresItems.filter((function(t){var i=t.id_tipo_contenedor;return"CILINDRO"===e.editedItem.tipo_flujo_contenedor&&1==i||"CILINDRO"!==e.editedItem.tipo_flujo_contenedor&&1!=i}))}},watch:{"atencion.IdAtencion":{handler:function(e,t){this.editedItem.id_atencion=e}},"atencion.IdPaciente":{handler:function(e,t){this.editedItem.id_paciente=e}},"editedItem.tipo_flujo_contenedor":{handler:function(e,t){var i=this.editedItem.contenedores;"CILINDRO"===e?i=i.filter((function(e){return 1==e.id_tipo_contenedor})):(i.forEach((function(e,t){1==e.id_tipo_contenedor&&i.splice(t,1)})),i=[{id:"1",id_tipo_contenedor:"5",disponibilidad:".14",capacidad:"100000.00",serie:"R. HOSPITAL 01",n_iden_propietario:"20230089630",tipo:"RED",text:"R. HOSPITAL 01-RED"}]),this.editedItem.contenedores=i}}},mounted:function(){this.getPrescriptores(),this.getFlujoConsumo(),this.getContenedores(),this.headers=[{text:"Serie",value:"serie",sortable:!1,width:"22%"},{text:"Tipo",value:"tipo",sortable:!1,width:"26%"},{text:"Capacidad",value:"capacidad",sortable:!1,width:"20%"},{text:"Disponibilidad",value:"disponibilidad",sortable:!1,width:"20%"},{text:"",value:"actions",sortable:!1,width:"12%"}]},methods:{initState:function(){var e=Moment(new Date).format("YYYY-MM-DD HH:mm");this.editedItem.fecha_apertura=e.substr(0,10),this.editedItem.hora_apertura=e.substr(11,17)},getContenedores:function(){var e=this;axios.post("/api/oxigeno/contenedor/select-from-hospital").then((function(t){var i=t.data;e.entriesContenedores=i})).catch((function(e){Toast.fire({icon:"error",title:e.response.data.message})}))},getPrescriptores:function(){var e=this;axios.post("/api/oxigeno/prescriptores-select").then((function(t){var i=t.data;e.entriesPrescriptores=i.resultados})).catch((function(e){Toast.fire({icon:"error",title:e.response.data.message})}))},getFlujoConsumo:function(){var e=this;axios.post("/api/oxigeno/flujo-consumo-select").then((function(t){var i=t.data;e.entriesFlujoConsumo=i.resultados})).catch((function(e){Toast.fire({icon:"error",title:e.response.data.message})}))},save:function(){var e=this,t=this.$store.getters.GET_USER_ID;this.editedItem.id_empleado_apertura=t;var i=[];if(this.editedItem.contenedores.forEach((function(e){i.push(e.id)})),0===this.editedItem.contenedores.length)return this.$store.dispatch("SWAL_MESSAGE",{message:"Debes de seleccionar al menos una fuente de oxigeno"});this.editedItem.id_contenedores=i;var o="UPDATE"===this.actions?"/api/oxigeno/prescripcion/update":"/api/oxigeno/prescripcion/store";axios.post(o,this.editedItem).then((function(t){var i=t.data;"200"==i.status?(Toast.fire({icon:"success",title:i.message}),e.$emit("update:actions","SUCCESS"),e.dialogState=!1):Toast.fire({icon:"error",title:i.message})})).catch((function(t){Toast.fire({icon:"error",title:t.response.data.message}),422==t.response.status&&(e.errors=t.response.data.errors)}))},buscarAtencion:function(){var e=this;this.loading=!0,this.items=[],axios.post("/api/oxigeno/buscar/atenciones",{tipo:"IdAtencion",parametro:this.editedItem.id_atencion,page:1,pagesize:6}).then((function(t){var i=t.data;i.resultado.data.length>0&&(e.atencion=i.resultado.data[0])})).catch((function(e){e.response?e.response.status:e.request})).finally((function(){e.loading=!1}))},addContenedores:function(){var e=this;if(null!=this.contenedorSelected){-1===this.editedItem.contenedores.findIndex((function(t){return t.id===e.contenedorSelected.id}))?(this.editedItem.contenedores.push(this.contenedorSelected),this.contenedorSelected=null):window.alert("Contendor ya registrado")}else window.alert("Seleccione primero un contenedor")},removeContenedor:function(e){var t;-1!=(t=this.editedItem.contenedores.findIndex((function(t){return t.id===e.id})))&&this.editedItem.contenedores.splice(t,1)}}},n=(i("JgPE"),i("KHd+")),a=Object(n.a)(o,(function(){var e=this,t=e._self._c;return t("v-dialog",{attrs:{"max-width":"45rem"},model:{value:e.dialogState,callback:function(t){e.dialogState=t},expression:"dialogState"}},[t("v-card",[t("v-card-title",[t("span",{staticClass:"headline"},[e._v(e._s(e.formTitle))])]),e._v(" "),t("v-card-text",[t("v-row",[t("v-col",{staticClass:"py-1 px-1",attrs:{cols:"auto"}},[t("v-text-field",{staticStyle:{width:"10rem !important"},attrs:{type:"number",min:"0",label:"N° Cuenta","append-outer-icon":"mdi-magnify","error-messages":e.errors.id_atencion,disabled:"UPDATE"===e.actions},on:{keyup:function(t){return!t.type.indexOf("key")&&e._k(t.keyCode,"enter",13,t.key,"Enter")?null:e.buscarAtencion()},"click:append-outer":function(t){e.dialogoBusquedaPac=!0}},model:{value:e.editedItem.id_atencion,callback:function(t){e.$set(e.editedItem,"id_atencion",t)},expression:"editedItem.id_atencion"}})],1),e._v(" "),t("v-col",{staticClass:"py-1 pr-1",attrs:{cols:"auto"}},[t("v-text-field",{attrs:{type:"date",placeholder:"día/mes/año",label:e.dateLabel},model:{value:e.editedItem.fecha_apertura,callback:function(t){e.$set(e.editedItem,"fecha_apertura",t)},expression:"editedItem.fecha_apertura"}})],1),e._v(" "),t("v-col",{staticClass:"py-1",attrs:{cols:"auto"}},[t("v-text-field",{staticStyle:{width:"6rem !important"},attrs:{type:"time",label:e.timeLabel,"error-messages":e.errors.hora_apertura},model:{value:e.editedItem.hora_apertura,callback:function(t){e.$set(e.editedItem,"hora_apertura",t)},expression:"editedItem.hora_apertura"}})],1),e._v(" "),t("v-col",{staticClass:"py-1",attrs:{cols:"auto"}},[t("v-autocomplete",{staticStyle:{width:"10rem !important"},attrs:{outlined:"",dense:"",label:"Oxigeno L/min",items:e.entriesFlujoConsumo,"error-messages":e.errors.cantidad,"item-value":"cantidad","item-text":"descripcion",clearable:""},model:{value:e.editedItem.cantidad,callback:function(t){e.$set(e.editedItem,"cantidad",t)},expression:"editedItem.cantidad"}})],1)],1),e._v(" "),t("v-row",[t("v-col",{staticClass:"py-1 px-1",attrs:{cols:"auto"}},[t("v-text-field",{staticStyle:{width:"17rem !important"},attrs:{dense:"",value:e.atencion.ApellidosNombres,label:"Paciente","error-messages":e.errors.id_paciente,disabled:"UPDATE"===e.actions}})],1),e._v(" "),t("v-col",{staticClass:"py-1",attrs:{cols:"auto"}},[t("v-text-field",{attrs:{dense:"",value:e.atencion.Servicio,placeholder:"Servicio",label:"Servicio",disabled:"UPDATE"===e.actions}})],1)],1),e._v(" "),t("v-row",[t("v-col",{staticClass:"py-1 px-1",attrs:{cols:"6"}},[t("v-autocomplete",{staticClass:"form-control",attrs:{dense:"",solo:"",label:"Seleccione el prescriptor",items:e.entriesPrescriptores,"error-messages":e.errors.id_empleado_prescribe,"item-value":"IdEmpleado","item-text":"ApellidosNombres",clearable:""},model:{value:e.editedItem.id_empleado_prescribe,callback:function(t){e.$set(e.editedItem,"id_empleado_prescribe",t)},expression:"editedItem.id_empleado_prescribe"}})],1),e._v(" "),t("v-col",{staticClass:"py-1 px-1",attrs:{cols:"6"}},[t("v-text-field",{staticStyle:{width:"15rem !important"},attrs:{dense:"",solo:"",label:"N° Receta","error-messages":e.errors.receta},model:{value:e.editedItem.receta,callback:function(t){e.$set(e.editedItem,"receta",t)},expression:"editedItem.receta"}})],1)],1),e._v(" "),t("v-divider"),e._v(" "),t("fieldset",{staticClass:"mb-1"},[t("legend",{staticStyle:{"font-size":"11px !important"}},[e._v("FUENTE DE OXIGENO")]),e._v(" "),t("v-row",[t("v-col",{staticClass:"py-1 px-1",attrs:{cols:"auto"}},[t("v-select",{staticStyle:{width:"15rem !important"},attrs:{outlined:"",dense:"","hide-details":"",label:"Tipo Fuente",items:e.entriesTiposFlujoContenedor,"error-messages":e.errors.tipo_flujo_contenedor,"item-value":"value","item-text":"value"},model:{value:e.editedItem.tipo_flujo_contenedor,callback:function(t){e.$set(e.editedItem,"tipo_flujo_contenedor",t)},expression:"editedItem.tipo_flujo_contenedor"}})],1),e._v(" "),t("v-col",{staticClass:"py-1 px-1",attrs:{cols:"auto"}},[t("v-autocomplete",{staticStyle:{width:"15rem !important"},attrs:{outlined:"",dense:"","hide-details":"",label:"Contenedor",items:e.contenedoresItemsFilter,disabled:"RED"===e.editedItem.tipo_flujo_contenedor,"append-outer-icon":"mdi-plus-circle-outline","return-object":""},on:{"click:append-outer":function(t){return e.addContenedores()}},model:{value:e.contenedorSelected,callback:function(t){e.contenedorSelected=t},expression:"contenedorSelected"}})],1)],1),e._v(" "),t("v-row",[t("v-col",{staticClass:"py-1 px-1",attrs:{cols:"12"}},[t("v-data-table",{attrs:{headers:e.headers,"no-data-text":"No se ha seleccionado ninguna fuente de oxigeno","full-width":"",dense:"",items:e.editedItem.contenedores,"footer-props":{"items-per-page-options":[5]},"items-per-page":5},scopedSlots:e._u([{key:"item.actions",fn:function(i){var o=i.item;return[t("v-btn",{attrs:{icon:"",disabled:"RED"===e.editedItem.tipo_flujo_contenedor},on:{click:function(t){return e.removeContenedor(o)}}},[t("v-icon",{attrs:{color:"error"}},[e._v("mdi-minus-circle-outline")])],1)]}}])})],1)],1)],1),e._v(" "),t("modal-atenciones-red",{attrs:{showModal:e.dialogoBusquedaPac,return:e.atencion},on:{"update:showModal":function(t){e.dialogoBusquedaPac=t},"update:show-modal":function(t){e.dialogoBusquedaPac=t},"update:return":function(t){e.atencion=t}}})],1),e._v(" "),t("v-card-actions",[t("v-spacer"),e._v(" "),t("v-btn",{attrs:{color:"error"},on:{click:function(t){e.dialogState=!1}}},[e._v("CANCELAR")]),e._v(" "),t("v-btn",{attrs:{color:"primary"},on:{click:function(t){return e.save()}}},[e._v("GUARDAR")])],1)],1)],1)}),[],!1,null,"8554f184",null);t.default=a.exports},JgPE:function(e,t,i){"use strict";i("Sl3v")},L1uc:function(e,t,i){(e.exports=i("I1BE")(!1)).push([e.i,".input-x-small[data-v-8554f184]{width:10rem!important}.input-x-small[data-v-8554f184],.span-x-small[data-v-8554f184]{height:1.5rem!important;font-size:.8rem!important}.span-x-small[data-v-8554f184]{width:7rem!important}.width-input-x-small[data-v-8554f184]{width:10rem!important;font-size:.8rem!important}.height-input-x-small[data-v-8554f184]{height:1.5rem!important;font-size:.8rem!important}#btn-x-small[data-v-8554f184]{width:1.5rem;height:1.5rem}fieldset[data-v-8554f184]{display:block;margin-inline-start:2px!important;margin-inline-end:2px!important;padding-block-start:.35em!important;padding-inline-start:.75em!important;padding-inline-end:.75em!important;padding-block-end:.625em!important;min-inline-size:-moz-min-content!important;min-inline-size:min-content!important;border:1px groove threedface!important;-o-border-image:initial!important;border-image:initial!important;width:100%;height:100%}legend[data-v-8554f184]{font-size:14px;display:block!important;padding-inline-start:2px!important;padding-inline-end:2px!important;border:initial none!important;border-color:initial!important;-o-border-image:initial!important;border-image:initial!important}",""])},Sl3v:function(e,t,i){var o=i("L1uc");"string"==typeof o&&(o=[[e.i,o,""]]);var n={hmr:!0,transform:void 0,insertInto:void 0};i("aET+")(o,n);o.locals&&(e.exports=o.locals)}}]);
>>>>>>> bd0859fc0e4bbaa91781b9768932624ff4c822f8
>>>>>>> 825a9052fa8d86a700f5503e088cc55ca72609dd
