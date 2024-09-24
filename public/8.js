<<<<<<< HEAD
<<<<<<< HEAD
<<<<<<< HEAD
(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[8],{

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionForm.vue?vue&type=script&lang=js&":
/*!*****************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/oxigeno/produccion/PrescripcionForm.vue?vue&type=script&lang=js& ***!
  \*****************************************************************************************************************************************************************************************/
=======
(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[8],{

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=script&lang=js&":
/*!*****************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=script&lang=js& ***!
  \*****************************************************************************************************************************************************************************************************/
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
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
<<<<<<< HEAD
    },
    prescripcion: {
      type: Object
    }
  },
  components: {
    ModalAtencionesRed: function ModalAtencionesRed() {
      return __webpack_require__.e(/*! import() */ 15).then(__webpack_require__.bind(null, /*! ./ModalAtencionesRed */ "./resources/js/views/oxigeno/produccion/ModalAtencionesRed.vue"));
    }
  },
=======
    }
  },
  components: {},
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
  data: function data() {
    return {
      loading: false,
      dialogoBusquedaPac: false,
      editedItem: {
<<<<<<< HEAD
        id_paciente: null,
        id_empleado_prescribe: null,
        id_atencion: null,
        cantidad: null,
        fecha_apertura: "",
        hora_apertura: "",
        receta: null,
        tipo_flujo_contenedor: "RED",
        contenedores: []
      },
      atencion: {
        ApellidosNombres: null,
        IdAtencion: null,
        Servicio: null
      },
      rules: {
        counter: function counter(value) {
          return 1 <= value <= 15 || "Min 1 - Max 15";
        }
      },
      entriesPrescriptores: [],
      entriesFlujoConsumo: [],
      entriesContenedores: [],
      contenedorSelected: null,
      entriesTiposFlujoContenedor: [{
        value: "RED"
      }, {
        value: "CILINDRO"
      }],
      errors: [],
      headers: []
=======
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
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
    };
  },
  computed: {
    formTitle: function formTitle() {
<<<<<<< HEAD
      return this.actions === "CREATE" ? "Formulario Nueva Prescripción" : "Formulario Actualizar Consumo";
    },
    dateLabel: function dateLabel() {
      return this.actions === "UPDATE" ? "Fecha actualización" : "Fecha apertura";
    },
    timeLabel: function timeLabel() {
      return this.actions === "UPDATE" ? "Hora actualización" : "Hora apertura";
=======
      return this.actions === "CREATE" ? "Reporte Producción Diaria" : "Formulario actualizar ubicación";
    },
    max_day: function max_day() {
      /*let d = new Date();
      d.setDate(d.getDate() - 1);*/
      return Moment(new Date()).format("YYYY-MM-DD");
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
    },
    dialogState: {
      get: function get() {
        if (this.dialog) {
<<<<<<< HEAD
          if (this.actions === "UPDATE") {
            Object.assign(this.editedItem, this.prescripcion);
            if (this.editedItem.tipo_flujo_contenedor != "RED") {
              this.editedItem.contenedores = [];
            }
            this.editedItem.receta = null;
            //this.editedItem.cantidad = null;
            this.buscarAtencion();
          } else {
            this.editedItem.contenedores = [{
              id: "1",
              id_tipo_contenedor: "5",
              disponibilidad: ".14",
              capacidad: "100000.00",
              serie: "R. HOSPITAL 01",
              n_iden_propietario: "20230089630",
              tipo: "RED",
              text: "R. HOSPITAL 01-RED"
            }];
          }
          //this.initState();
        }

=======
          this.$emit("update:actions", "CREATE");
          this.initState();
        }
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
        return this.dialog;
      },
      set: function set(val) {
        if (val === false) {
<<<<<<< HEAD
          Object.assign(this.editedItem, {
            id_paciente: null,
            id_empleado_prescribe: null,
            id_atencion: null,
            cantidad: null,
            fecha_apertura: "",
            hora_apertura: "",
            receta: null,
            tipo_flujo_contenedor: "RED",
            contenedores: []
          });
          Object.assign(this.atencion, {
            ApellidosNombres: null,
            IdAtencion: null,
            Servicio: null
          });
=======
          this.$emit("update:actions", "SUCCESS");
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
          this.errors = [];
        }
        this.$emit("update:dialog", val);
      }
<<<<<<< HEAD
    },
    contenedoresItems: function contenedoresItems() {
      return this.entriesContenedores.map(function (entry) {
        var text = "".concat(entry.serie, "-").concat(entry.tipo);
        return Object.assign({}, entry, {
          text: text
        });
      });
    },
    contenedoresItemsFilter: function contenedoresItemsFilter() {
      var _this = this;
      return this.contenedoresItems.filter(function (entry) {
        var id_tipo_contenedor = entry.id_tipo_contenedor;
        if (_this.editedItem.tipo_flujo_contenedor === "CILINDRO" && id_tipo_contenedor == 1) {
          return true;
        }
        if (_this.editedItem.tipo_flujo_contenedor !== "CILINDRO" && id_tipo_contenedor != 1) {
          return true;
        }
        return false;
      });
    }
  },
  watch: {
    "atencion.IdAtencion": {
      handler: function handler(val, oldVal) {
        this.editedItem.id_atencion = val;
      }
    },
    "atencion.IdPaciente": {
      handler: function handler(val, oldVal) {
        this.editedItem.id_paciente = val;
      }
    },
    "editedItem.tipo_flujo_contenedor": {
      handler: function handler(val, oldVal) {
        var contenedores = this.editedItem.contenedores;
        if (val === "CILINDRO") {
          contenedores = contenedores.filter(function (item) {
            return item.id_tipo_contenedor == 1;
          });
        } else {
          contenedores.forEach(function (element, index) {
            if (element.id_tipo_contenedor == 1) {
              contenedores.splice(index, 1);
            }
          });
          contenedores = [{
            id: "1",
            id_tipo_contenedor: "5",
            disponibilidad: ".14",
            capacidad: "100000.00",
            serie: "R. HOSPITAL 01",
            n_iden_propietario: "20230089630",
            tipo: "RED",
            text: "R. HOSPITAL 01-RED"
          }];
        }
        this.editedItem.contenedores = contenedores;
      }
    }
  },
  mounted: function mounted() {
    this.getPrescriptores();
    this.getFlujoConsumo();
    this.getContenedores();
    this.headers = [{
      text: "Serie",
      value: "serie",
      sortable: false,
      width: "22%"
    }, {
      text: "Tipo",
      value: "tipo",
      sortable: false,
      width: "26%"
    }, {
      text: "Capacidad",
      value: "capacidad",
      sortable: false,
      width: "20%"
    }, {
      text: "Disponibilidad",
      value: "disponibilidad",
      sortable: false,
      width: "20%"
    }, {
      text: "",
      value: "actions",
      sortable: false,
      width: "12%"
    }];
=======
    }
  },
  watch: {},
  mounted: function mounted() {
    this.initState();
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
  },
  methods: {
    initState: function initState() {
      var date = Moment(new Date()).format("YYYY-MM-DD HH:mm");
<<<<<<< HEAD
      this.editedItem.fecha_apertura = date.substr(0, 10);
      this.editedItem.hora_apertura = date.substr(11, 17);
    },
    getContenedores: function getContenedores() {
      var _this2 = this;
      axios.post("/api/oxigeno/contenedor/select-from-hospital").then(function (_ref) {
        var data = _ref.data;
        _this2.entriesContenedores = data;
      })["catch"](function (error) {
        Toast.fire({
          icon: "error",
          title: error.response.data.message
        });
      });
    },
    getPrescriptores: function getPrescriptores() {
      var _this3 = this;
      axios.post("/api/oxigeno/prescriptores-select").then(function (_ref2) {
        var data = _ref2.data;
        _this3.entriesPrescriptores = data.resultados;
      })["catch"](function (error) {
        Toast.fire({
          icon: "error",
          title: error.response.data.message
        });
      });
    },
    getFlujoConsumo: function getFlujoConsumo() {
      var _this4 = this;
      axios.post("/api/oxigeno/flujo-consumo-select").then(function (_ref3) {
        var data = _ref3.data;
        _this4.entriesFlujoConsumo = data.resultados;
      })["catch"](function (error) {
        Toast.fire({
          icon: "error",
          title: error.response.data.message
        });
      });
    },
    save: function save() {
      var _this5 = this;
      var id = this.$store.getters.GET_USER_ID;
      this.editedItem.id_empleado_apertura = id;
      var resp = [];
      this.editedItem.contenedores.forEach(function (element) {
        resp.push(element.id);
      });
      if (this.editedItem.contenedores.length === 0) {
        return this.$store.dispatch("SWAL_MESSAGE", {
          message: "Debes de seleccionar al menos una fuente de oxigeno"
        });
      }
      this.editedItem.id_contenedores = resp;
      var url_action = this.actions === "UPDATE" ? "/api/oxigeno/prescripcion/update" : "/api/oxigeno/prescripcion/store";
      axios.post(url_action, this.editedItem).then(function (_ref4) {
        var data = _ref4.data;
        if (data.status == "200") {
          Toast.fire({
            icon: "success",
            title: data.message
          });
          _this5.$emit("update:actions", "SUCCESS");
          _this5.dialogState = false;
        } else {
          Toast.fire({
            icon: "error",
            title: data.message
          });
        }
      })["catch"](function (error) {
        Toast.fire({
          icon: "error",
          title: error.response.data.message
        });
        if (error.response.status == 422) {
          //console.log(errors);
          _this5.errors = error.response.data.errors;
        }
        // console.log(error.config);
      });
    },
    buscarAtencion: function buscarAtencion() {
      var _this6 = this;
      this.loading = true;
      this.items = [];
      axios.post("/api/oxigeno/buscar/atenciones", {
        tipo: "IdAtencion",
        parametro: this.editedItem.id_atencion,
        page: 1,
        pagesize: 6
      }).then(function (_ref5) {
        var data = _ref5.data;
        if (data.resultado.data.length > 0) {
          _this6.atencion = data.resultado.data[0];
        }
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
        _this6.loading = false;
      });
    },
    addContenedores: function addContenedores() {
      var _this7 = this;
      if (this.contenedorSelected != null) {
        var foundIndex = null;
        foundIndex = this.editedItem.contenedores.findIndex(function (x) {
          return x.id === _this7.contenedorSelected.id;
        });
        if (foundIndex === -1) {
          this.editedItem.contenedores.push(this.contenedorSelected);
          this.contenedorSelected = null;
        } else {
          window.alert("Contendor ya registrado");
        }
      } else {
        window.alert("Seleccione primero un contenedor");
      }
    },
    removeContenedor: function removeContenedor(item) {
      var foundIndex = null;
      foundIndex = this.editedItem.contenedores.findIndex(function (x) {
        return x.id === item.id;
      });
      if (foundIndex != -1) {
        this.editedItem.contenedores.splice(foundIndex, 1);
      }
=======
      this.editedItem.fecha = date.substr(0, 10);
    },
    save: function save() {
      this.loading = true;
      var url = this.editedItem.withDetails ? "/oxigeno/prescripcion/reporte/fecha-detallado" : "/oxigeno/prescripcion/reporte/fecha";
      window.open("".concat(url, "?tipo_flujo=").concat(this.editedItem.tipo_flujo, "&fecha=").concat(this.editedItem.fecha), "_blank");
      this.dialogState = false;
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
    }
  }
});

/***/ }),

<<<<<<< HEAD
/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionForm.vue?vue&type=template&id=2fda39d5&scoped=true&":
/*!***************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/oxigeno/produccion/PrescripcionForm.vue?vue&type=template&id=2fda39d5&scoped=true& ***!
  \***************************************************************************************************************************************************************************************************************************************************************************/
=======
/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=template&id=2078d65e&scoped=true&":
/*!***************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=template&id=2078d65e&scoped=true& ***!
  \***************************************************************************************************************************************************************************************************************************************************************************************/
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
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
<<<<<<< HEAD
      "max-width": "45rem"
=======
      "max-width": "350px"
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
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
<<<<<<< HEAD
    staticClass: "py-1 px-1",
    attrs: {
      cols: "auto"
    }
  }, [_c("v-text-field", {
    staticStyle: {
      width: "10rem !important"
    },
    attrs: {
      type: "number",
      min: "0",
      label: "N° Cuenta",
      "append-outer-icon": "mdi-magnify",
      "error-messages": _vm.errors.id_atencion,
      disabled: _vm.actions === "UPDATE"
    },
    on: {
      keyup: function keyup($event) {
        if (!$event.type.indexOf("key") && _vm._k($event.keyCode, "enter", 13, $event.key, "Enter")) return null;
        return _vm.buscarAtencion();
      },
      "click:append-outer": function clickAppendOuter($event) {
        _vm.dialogoBusquedaPac = true;
      }
    },
    model: {
      value: _vm.editedItem.id_atencion,
      callback: function callback($$v) {
        _vm.$set(_vm.editedItem, "id_atencion", $$v);
      },
      expression: "editedItem.id_atencion"
=======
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
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
    }
  })], 1), _vm._v(" "), _c("v-col", {
    staticClass: "py-1 pr-1",
    attrs: {
<<<<<<< HEAD
      cols: "auto"
=======
      cols: "12"
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
    }
  }, [_c("v-text-field", {
    attrs: {
      type: "date",
<<<<<<< HEAD
      placeholder: "día/mes/año",
      label: _vm.dateLabel
    },
    model: {
      value: _vm.editedItem.fecha_apertura,
      callback: function callback($$v) {
        _vm.$set(_vm.editedItem, "fecha_apertura", $$v);
      },
      expression: "editedItem.fecha_apertura"
    }
  })], 1), _vm._v(" "), _c("v-col", {
    staticClass: "py-1",
    attrs: {
      cols: "auto"
    }
  }, [_c("v-text-field", {
    staticStyle: {
      width: "6rem !important"
    },
    attrs: {
      type: "time",
      label: _vm.timeLabel,
      "error-messages": _vm.errors.hora_apertura
    },
    model: {
      value: _vm.editedItem.hora_apertura,
      callback: function callback($$v) {
        _vm.$set(_vm.editedItem, "hora_apertura", $$v);
      },
      expression: "editedItem.hora_apertura"
    }
  })], 1), _vm._v(" "), _c("v-col", {
    staticClass: "py-1",
    attrs: {
      cols: "auto"
    }
  }, [_c("v-autocomplete", {
    staticStyle: {
      width: "10rem !important"
    },
    attrs: {
      outlined: "",
      dense: "",
      label: "Oxigeno L/min",
      items: _vm.entriesFlujoConsumo,
      "error-messages": _vm.errors.cantidad,
      "item-value": "cantidad",
      "item-text": "descripcion",
      clearable: ""
    },
    model: {
      value: _vm.editedItem.cantidad,
      callback: function callback($$v) {
        _vm.$set(_vm.editedItem, "cantidad", $$v);
      },
      expression: "editedItem.cantidad"
    }
  })], 1)], 1), _vm._v(" "), _c("v-row", [_c("v-col", {
    staticClass: "py-1 px-1",
    attrs: {
      cols: "auto"
    }
  }, [_c("v-text-field", {
    staticStyle: {
      width: "17rem !important"
    },
    attrs: {
      dense: "",
      value: _vm.atencion.ApellidosNombres,
      label: "Paciente",
      "error-messages": _vm.errors.id_paciente,
      disabled: _vm.actions === "UPDATE"
    }
  })], 1), _vm._v(" "), _c("v-col", {
    staticClass: "py-1",
    attrs: {
      cols: "auto"
    }
  }, [_c("v-text-field", {
    attrs: {
      dense: "",
      value: _vm.atencion.Servicio,
      placeholder: "Servicio",
      label: "Servicio",
      disabled: _vm.actions === "UPDATE"
    }
  })], 1)], 1), _vm._v(" "), _c("v-row", [_c("v-col", {
    staticClass: "py-1 px-1",
    attrs: {
      cols: "6"
    }
  }, [_c("v-autocomplete", {
    staticClass: "form-control",
    attrs: {
      dense: "",
      solo: "",
      label: "Seleccione el prescriptor",
      items: _vm.entriesPrescriptores,
      "error-messages": _vm.errors.id_empleado_prescribe,
      "item-value": "IdEmpleado",
      "item-text": "ApellidosNombres",
      clearable: ""
    },
    model: {
      value: _vm.editedItem.id_empleado_prescribe,
      callback: function callback($$v) {
        _vm.$set(_vm.editedItem, "id_empleado_prescribe", $$v);
      },
      expression: "editedItem.id_empleado_prescribe"
    }
  })], 1), _vm._v(" "), _c("v-col", {
    staticClass: "py-1 px-1",
    attrs: {
      cols: "6"
    }
  }, [_c("v-text-field", {
    staticStyle: {
      width: "15rem !important"
    },
    attrs: {
      dense: "",
      solo: "",
      label: "N° Receta",
      "error-messages": _vm.errors.receta
    },
    model: {
      value: _vm.editedItem.receta,
      callback: function callback($$v) {
        _vm.$set(_vm.editedItem, "receta", $$v);
      },
      expression: "editedItem.receta"
    }
  })], 1)], 1), _vm._v(" "), _c("v-divider"), _vm._v(" "), _c("fieldset", {
    staticClass: "mb-1"
  }, [_c("legend", {
    staticStyle: {
      "font-size": "11px !important"
    }
  }, [_vm._v("FUENTE DE OXIGENO")]), _vm._v(" "), _c("v-row", [_c("v-col", {
    staticClass: "py-1 px-1",
    attrs: {
      cols: "auto"
    }
  }, [_c("v-select", {
    staticStyle: {
      width: "15rem !important"
    },
    attrs: {
      outlined: "",
      dense: "",
      "hide-details": "",
      label: "Tipo Fuente",
      items: _vm.entriesTiposFlujoContenedor,
      "error-messages": _vm.errors.tipo_flujo_contenedor,
      "item-value": "value",
      "item-text": "value"
    },
    model: {
      value: _vm.editedItem.tipo_flujo_contenedor,
      callback: function callback($$v) {
        _vm.$set(_vm.editedItem, "tipo_flujo_contenedor", $$v);
      },
      expression: "editedItem.tipo_flujo_contenedor"
    }
  })], 1), _vm._v(" "), _c("v-col", {
    staticClass: "py-1 px-1",
    attrs: {
      cols: "auto"
    }
  }, [_c("v-autocomplete", {
    staticStyle: {
      width: "15rem !important"
    },
    attrs: {
      outlined: "",
      dense: "",
      "hide-details": "",
      label: "Contenedor",
      items: _vm.contenedoresItemsFilter,
      disabled: _vm.editedItem.tipo_flujo_contenedor === "RED",
      "append-outer-icon": "mdi-plus-circle-outline",
      "return-object": ""
    },
    on: {
      "click:append-outer": function clickAppendOuter($event) {
        return _vm.addContenedores();
      }
    },
    model: {
      value: _vm.contenedorSelected,
      callback: function callback($$v) {
        _vm.contenedorSelected = $$v;
      },
      expression: "contenedorSelected"
    }
  })], 1)], 1), _vm._v(" "), _c("v-row", [_c("v-col", {
    staticClass: "py-1 px-1",
    attrs: {
      cols: "12"
    }
  }, [_c("v-data-table", {
    attrs: {
      headers: _vm.headers,
      "no-data-text": "No se ha seleccionado ninguna fuente de oxigeno",
      "full-width": "",
      dense: "",
      items: _vm.editedItem.contenedores,
      "footer-props": {
        "items-per-page-options": [5]
      },
      "items-per-page": 5
    },
    scopedSlots: _vm._u([{
      key: "item.actions",
      fn: function fn(_ref) {
        var item = _ref.item;
        return [_c("v-btn", {
          attrs: {
            icon: "",
            disabled: _vm.editedItem.tipo_flujo_contenedor === "RED"
          },
          on: {
            click: function click($event) {
              return _vm.removeContenedor(item);
            }
          }
        }, [_c("v-icon", {
          attrs: {
            color: "error"
          }
        }, [_vm._v("mdi-minus-circle-outline")])], 1)];
      }
    }])
  })], 1)], 1)], 1), _vm._v(" "), _c("modal-atenciones-red", {
    attrs: {
      showModal: _vm.dialogoBusquedaPac,
      "return": _vm.atencion
    },
    on: {
      "update:showModal": function updateShowModal($event) {
        _vm.dialogoBusquedaPac = $event;
      },
      "update:show-modal": function updateShowModal($event) {
        _vm.dialogoBusquedaPac = $event;
      },
      "update:return": function updateReturn($event) {
        _vm.atencion = $event;
      }
    }
  })], 1), _vm._v(" "), _c("v-card-actions", [_c("v-spacer"), _vm._v(" "), _c("v-btn", {
=======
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
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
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
<<<<<<< HEAD
  }, [_vm._v("GUARDAR")])], 1)], 1)], 1);
=======
  }, [_vm._v("GENERAR REPORTE")])], 1)], 1)], 1);
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
};
var staticRenderFns = [];
render._withStripped = true;


/***/ }),

<<<<<<< HEAD
/***/ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionForm.vue?vue&type=style&index=0&id=2fda39d5&scoped=true&lang=css&":
/*!************************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/css-loader??ref--6-1!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src??ref--6-2!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/oxigeno/produccion/PrescripcionForm.vue?vue&type=style&index=0&id=2fda39d5&scoped=true&lang=css& ***!
  \************************************************************************************************************************************************************************************************************************************************************************************************************************/
=======
/***/ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=style&index=0&id=2078d65e&scoped=true&lang=css&":
/*!************************************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/css-loader??ref--6-1!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src??ref--6-2!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=style&index=0&id=2078d65e&scoped=true&lang=css& ***!
  \************************************************************************************************************************************************************************************************************************************************************************************************************************************/
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {

exports = module.exports = __webpack_require__(/*! ../../../../../node_modules/css-loader/lib/css-base.js */ "./node_modules/css-loader/lib/css-base.js")(false);
// imports


// module
<<<<<<< HEAD
exports.push([module.i, "\n.input-x-small[data-v-2fda39d5] {\r\n  height: 1.5rem !important;\r\n  width: 10rem !important;\r\n  font-size: 0.8rem !important;\n}\n.span-x-small[data-v-2fda39d5] {\r\n  height: 1.5rem !important;\r\n  width: 7rem !important;\r\n  font-size: 0.8rem !important;\n}\n.width-input-x-small[data-v-2fda39d5] {\r\n  width: 10rem !important;\r\n  font-size: 0.8rem !important;\n}\n.height-input-x-small[data-v-2fda39d5] {\r\n  height: 1.5rem !important;\r\n  font-size: 0.8rem !important;\n}\n#btn-x-small[data-v-2fda39d5] {\r\n  width: 1.5rem;\r\n  height: 1.5rem;\n}\nfieldset[data-v-2fda39d5] {\r\n  display: block;\r\n  margin-inline-start: 2px !important;\r\n  margin-inline-end: 2px !important;\r\n  padding-block-start: 0.35em !important;\r\n  padding-inline-start: 0.75em !important;\r\n  padding-inline-end: 0.75em !important;\r\n  padding-block-end: 0.625em !important;\r\n  min-inline-size: -moz-min-content !important;\r\n  min-inline-size: min-content !important;\r\n  border-width: 1px !important;\r\n  border-style: groove !important;\r\n  border-color: threedface !important;\r\n  -o-border-image: initial !important;\r\n     border-image: initial !important;\r\n  width: 100%;\r\n  height: 100%;\n}\nlegend[data-v-2fda39d5] {\r\n  font-size: 14px;\r\n  display: block !important;\r\n  padding-inline-start: 2px !important;\r\n  padding-inline-end: 2px !important;\r\n  border-width: initial !important;\r\n  border-style: none !important;\r\n  border-color: initial !important;\r\n  -o-border-image: initial !important;\r\n     border-image: initial !important;\n}\r\n", ""]);
=======
exports.push([module.i, "\n.input-x-small[data-v-2078d65e] {\r\n  height: 1.5rem !important;\r\n  width: 10rem !important;\r\n  font-size: 0.8rem !important;\n}\n.span-x-small[data-v-2078d65e] {\r\n  height: 1.5rem !important;\r\n  width: 7rem !important;\r\n  font-size: 0.8rem !important;\n}\n.width-input-x-small[data-v-2078d65e] {\r\n  width: 10rem !important;\r\n  font-size: 0.8rem !important;\n}\n.height-input-x-small[data-v-2078d65e] {\r\n  height: 1.5rem !important;\r\n  font-size: 0.8rem !important;\n}\n#btn-x-small[data-v-2078d65e] {\r\n  width: 1.5rem;\r\n  height: 1.5rem;\n}\r\n", ""]);
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594

// exports


/***/ }),

<<<<<<< HEAD
/***/ "./node_modules/style-loader/index.js!./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionForm.vue?vue&type=style&index=0&id=2fda39d5&scoped=true&lang=css&":
/*!****************************************************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/style-loader!./node_modules/css-loader??ref--6-1!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src??ref--6-2!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/oxigeno/produccion/PrescripcionForm.vue?vue&type=style&index=0&id=2fda39d5&scoped=true&lang=css& ***!
  \****************************************************************************************************************************************************************************************************************************************************************************************************************************************************/
=======
/***/ "./node_modules/style-loader/index.js!./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=style&index=0&id=2078d65e&scoped=true&lang=css&":
/*!****************************************************************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/style-loader!./node_modules/css-loader??ref--6-1!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src??ref--6-2!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=style&index=0&id=2078d65e&scoped=true&lang=css& ***!
  \****************************************************************************************************************************************************************************************************************************************************************************************************************************************************************/
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {


<<<<<<< HEAD
var content = __webpack_require__(/*! !../../../../../node_modules/css-loader??ref--6-1!../../../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../../../node_modules/postcss-loader/src??ref--6-2!../../../../../node_modules/vue-loader/lib??vue-loader-options!./PrescripcionForm.vue?vue&type=style&index=0&id=2fda39d5&scoped=true&lang=css& */ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionForm.vue?vue&type=style&index=0&id=2fda39d5&scoped=true&lang=css&");
=======
var content = __webpack_require__(/*! !../../../../../node_modules/css-loader??ref--6-1!../../../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../../../node_modules/postcss-loader/src??ref--6-2!../../../../../node_modules/vue-loader/lib??vue-loader-options!./PrescripcionProductionReport.vue?vue&type=style&index=0&id=2078d65e&scoped=true&lang=css& */ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=style&index=0&id=2078d65e&scoped=true&lang=css&");
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594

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

<<<<<<< HEAD
/***/ "./resources/js/views/oxigeno/produccion/PrescripcionForm.vue":
/*!********************************************************************!*\
  !*** ./resources/js/views/oxigeno/produccion/PrescripcionForm.vue ***!
  \********************************************************************/
=======
/***/ "./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue":
/*!********************************************************************************!*\
  !*** ./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue ***!
  \********************************************************************************/
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
<<<<<<< HEAD
/* harmony import */ var _PrescripcionForm_vue_vue_type_template_id_2fda39d5_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./PrescripcionForm.vue?vue&type=template&id=2fda39d5&scoped=true& */ "./resources/js/views/oxigeno/produccion/PrescripcionForm.vue?vue&type=template&id=2fda39d5&scoped=true&");
/* harmony import */ var _PrescripcionForm_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./PrescripcionForm.vue?vue&type=script&lang=js& */ "./resources/js/views/oxigeno/produccion/PrescripcionForm.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _PrescripcionForm_vue_vue_type_style_index_0_id_2fda39d5_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ./PrescripcionForm.vue?vue&type=style&index=0&id=2fda39d5&scoped=true&lang=css& */ "./resources/js/views/oxigeno/produccion/PrescripcionForm.vue?vue&type=style&index=0&id=2fda39d5&scoped=true&lang=css&");
=======
/* harmony import */ var _PrescripcionProductionReport_vue_vue_type_template_id_2078d65e_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./PrescripcionProductionReport.vue?vue&type=template&id=2078d65e&scoped=true& */ "./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=template&id=2078d65e&scoped=true&");
/* harmony import */ var _PrescripcionProductionReport_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./PrescripcionProductionReport.vue?vue&type=script&lang=js& */ "./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _PrescripcionProductionReport_vue_vue_type_style_index_0_id_2078d65e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ./PrescripcionProductionReport.vue?vue&type=style&index=0&id=2078d65e&scoped=true&lang=css& */ "./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=style&index=0&id=2078d65e&scoped=true&lang=css&");
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
/* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! ../../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");






/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_3__["default"])(
<<<<<<< HEAD
  _PrescripcionForm_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _PrescripcionForm_vue_vue_type_template_id_2fda39d5_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"],
  _PrescripcionForm_vue_vue_type_template_id_2fda39d5_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  "2fda39d5",
=======
  _PrescripcionProductionReport_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _PrescripcionProductionReport_vue_vue_type_template_id_2078d65e_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"],
  _PrescripcionProductionReport_vue_vue_type_template_id_2078d65e_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  "2078d65e",
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
  null
  
)

/* hot reload */
if (false) { var api; }
<<<<<<< HEAD
component.options.__file = "resources/js/views/oxigeno/produccion/PrescripcionForm.vue"
=======
component.options.__file = "resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue"
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

<<<<<<< HEAD
/***/ "./resources/js/views/oxigeno/produccion/PrescripcionForm.vue?vue&type=script&lang=js&":
/*!*********************************************************************************************!*\
  !*** ./resources/js/views/oxigeno/produccion/PrescripcionForm.vue?vue&type=script&lang=js& ***!
  \*********************************************************************************************/
=======
/***/ "./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=script&lang=js&":
/*!*********************************************************************************************************!*\
  !*** ./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=script&lang=js& ***!
  \*********************************************************************************************************/
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
<<<<<<< HEAD
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionForm_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/babel-loader/lib??ref--4-0!../../../../../node_modules/vue-loader/lib??vue-loader-options!./PrescripcionForm.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionForm.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionForm_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/views/oxigeno/produccion/PrescripcionForm.vue?vue&type=style&index=0&id=2fda39d5&scoped=true&lang=css&":
/*!*****************************************************************************************************************************!*\
  !*** ./resources/js/views/oxigeno/produccion/PrescripcionForm.vue?vue&type=style&index=0&id=2fda39d5&scoped=true&lang=css& ***!
  \*****************************************************************************************************************************/
=======
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionProductionReport_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/babel-loader/lib??ref--4-0!../../../../../node_modules/vue-loader/lib??vue-loader-options!./PrescripcionProductionReport.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionProductionReport_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=style&index=0&id=2078d65e&scoped=true&lang=css&":
/*!*****************************************************************************************************************************************!*\
  !*** ./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=style&index=0&id=2078d65e&scoped=true&lang=css& ***!
  \*****************************************************************************************************************************************/
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
/*! no static exports found */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
<<<<<<< HEAD
/* harmony import */ var _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionForm_vue_vue_type_style_index_0_id_2fda39d5_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/style-loader!../../../../../node_modules/css-loader??ref--6-1!../../../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../../../node_modules/postcss-loader/src??ref--6-2!../../../../../node_modules/vue-loader/lib??vue-loader-options!./PrescripcionForm.vue?vue&type=style&index=0&id=2fda39d5&scoped=true&lang=css& */ "./node_modules/style-loader/index.js!./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionForm.vue?vue&type=style&index=0&id=2fda39d5&scoped=true&lang=css&");
/* harmony import */ var _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionForm_vue_vue_type_style_index_0_id_2fda39d5_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionForm_vue_vue_type_style_index_0_id_2fda39d5_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__);
/* harmony reexport (unknown) */ for(var __WEBPACK_IMPORT_KEY__ in _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionForm_vue_vue_type_style_index_0_id_2fda39d5_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__) if(["default"].indexOf(__WEBPACK_IMPORT_KEY__) < 0) (function(key) { __webpack_require__.d(__webpack_exports__, key, function() { return _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionForm_vue_vue_type_style_index_0_id_2fda39d5_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__[key]; }) }(__WEBPACK_IMPORT_KEY__));
=======
/* harmony import */ var _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionProductionReport_vue_vue_type_style_index_0_id_2078d65e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/style-loader!../../../../../node_modules/css-loader??ref--6-1!../../../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../../../node_modules/postcss-loader/src??ref--6-2!../../../../../node_modules/vue-loader/lib??vue-loader-options!./PrescripcionProductionReport.vue?vue&type=style&index=0&id=2078d65e&scoped=true&lang=css& */ "./node_modules/style-loader/index.js!./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=style&index=0&id=2078d65e&scoped=true&lang=css&");
/* harmony import */ var _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionProductionReport_vue_vue_type_style_index_0_id_2078d65e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionProductionReport_vue_vue_type_style_index_0_id_2078d65e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__);
/* harmony reexport (unknown) */ for(var __WEBPACK_IMPORT_KEY__ in _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionProductionReport_vue_vue_type_style_index_0_id_2078d65e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__) if(["default"].indexOf(__WEBPACK_IMPORT_KEY__) < 0) (function(key) { __webpack_require__.d(__webpack_exports__, key, function() { return _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionProductionReport_vue_vue_type_style_index_0_id_2078d65e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__[key]; }) }(__WEBPACK_IMPORT_KEY__));
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594


/***/ }),

<<<<<<< HEAD
/***/ "./resources/js/views/oxigeno/produccion/PrescripcionForm.vue?vue&type=template&id=2fda39d5&scoped=true&":
/*!***************************************************************************************************************!*\
  !*** ./resources/js/views/oxigeno/produccion/PrescripcionForm.vue?vue&type=template&id=2fda39d5&scoped=true& ***!
  \***************************************************************************************************************/
=======
/***/ "./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=template&id=2078d65e&scoped=true&":
/*!***************************************************************************************************************************!*\
  !*** ./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=template&id=2078d65e&scoped=true& ***!
  \***************************************************************************************************************************/
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
<<<<<<< HEAD
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionForm_vue_vue_type_template_id_2fda39d5_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/babel-loader/lib??ref--4-0!../../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../../../node_modules/vue-loader/lib??vue-loader-options!./PrescripcionForm.vue?vue&type=template&id=2fda39d5&scoped=true& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionForm.vue?vue&type=template&id=2fda39d5&scoped=true&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionForm_vue_vue_type_template_id_2fda39d5_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionForm_vue_vue_type_template_id_2fda39d5_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });
=======
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionProductionReport_vue_vue_type_template_id_2078d65e_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/babel-loader/lib??ref--4-0!../../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../../../node_modules/vue-loader/lib??vue-loader-options!./PrescripcionProductionReport.vue?vue&type=template&id=2078d65e&scoped=true& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionProductionReport.vue?vue&type=template&id=2078d65e&scoped=true&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionProductionReport_vue_vue_type_template_id_2078d65e_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionProductionReport_vue_vue_type_template_id_2078d65e_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594



/***/ })

<<<<<<< HEAD
}]);
=======
(window.webpackJsonp=window.webpackJsonp||[]).push([[8],{"9EdJ":function(t,e,a){"use strict";a("QT/n")},Jx26:function(t,e,a){"use strict";a.r(e);var i={props:{dialog:{type:Boolean,default:!1},actions:{type:String,default:"CREATE"}},components:{},data:function(){return{loading:!1,dialogoBusquedaPac:!1,editedItem:{withDetails:!0,fecha:null,tipo_flujo:0},tipos_contenedores:[{value:0,text:"TODOS"},{value:1,text:"RED"},{value:2,text:"CILINDRO"}],errors:[]}},computed:{formTitle:function(){return"CREATE"===this.actions?"Reporte Producción Diaria":"Formulario actualizar ubicación"},max_day:function(){return Moment(new Date).format("YYYY-MM-DD")},dialogState:{get:function(){return this.dialog&&(this.$emit("update:actions","CREATE"),this.initState()),this.dialog},set:function(t){!1===t&&(this.$emit("update:actions","SUCCESS"),this.errors=[]),this.$emit("update:dialog",t)}}},watch:{},mounted:function(){this.initState()},methods:{initState:function(){var t=Moment(new Date).format("YYYY-MM-DD HH:mm");this.editedItem.fecha=t.substr(0,10)},save:function(){this.loading=!0;var t=this.editedItem.withDetails?"/oxigeno/prescripcion/reporte/fecha-detallado":"/oxigeno/prescripcion/reporte/fecha";window.open("".concat(t,"?tipo_flujo=").concat(this.editedItem.tipo_flujo,"&fecha=").concat(this.editedItem.fecha),"_blank"),this.dialogState=!1}}},o=(a("9EdJ"),a("KHd+")),s=Object(o.a)(i,(function(){var t=this,e=t._self._c;return e("v-dialog",{attrs:{"max-width":"350px"},model:{value:t.dialogState,callback:function(e){t.dialogState=e},expression:"dialogState"}},[e("v-card",[e("v-card-title",[e("span",{staticClass:"headline"},[t._v(t._s(t.formTitle))])]),t._v(" "),e("v-card-text",[e("v-row",[e("v-col",{staticClass:"pt-2 pb-0 pr-1",attrs:{cols:"12"}},[e("input",{directives:[{name:"model",rawName:"v-model",value:t.editedItem.withDetails,expression:"editedItem.withDetails"}],attrs:{type:"checkbox"},domProps:{checked:Array.isArray(t.editedItem.withDetails)?t._i(t.editedItem.withDetails,null)>-1:t.editedItem.withDetails},on:{change:function(e){var a=t.editedItem.withDetails,i=e.target,o=!!i.checked;if(Array.isArray(a)){var s=t._i(a,null);i.checked?s<0&&t.$set(t.editedItem,"withDetails",a.concat([null])):s>-1&&t.$set(t.editedItem,"withDetails",a.slice(0,s).concat(a.slice(s+1)))}else t.$set(t.editedItem,"withDetails",o)}}}),t._v(" "),e("label",{attrs:{for:"vehicle3"}},[t._v(" DETALLADO")])]),t._v(" "),e("v-col",{staticClass:"pt-2 pb-0 pr-1",attrs:{cols:"12"}},[e("v-select",{attrs:{dense:"",outlined:"","hide-details":"","auto-select-first":"",label:"Tipo de contenedor",items:t.tipos_contenedores,"item-value":"value","item-text":"text"},model:{value:t.editedItem.tipo_flujo,callback:function(e){t.$set(t.editedItem,"tipo_flujo",e)},expression:"editedItem.tipo_flujo"}})],1),t._v(" "),e("v-col",{staticClass:"py-1 pr-1",attrs:{cols:"12"}},[e("v-text-field",{attrs:{type:"date",max:t.max_day,"error-messages":t.errors.fecha,placeholder:"día/mes/año",label:"Fecha producción"},model:{value:t.editedItem.fecha,callback:function(e){t.$set(t.editedItem,"fecha",e)},expression:"editedItem.fecha"}})],1)],1)],1),t._v(" "),e("v-card-actions",[e("v-spacer"),t._v(" "),e("v-btn",{attrs:{color:"error"},on:{click:function(e){t.dialogState=!1}}},[t._v("CANCELAR")]),t._v(" "),e("v-btn",{attrs:{color:"primary"},on:{click:function(e){return t.save()}}},[t._v("GENERAR REPORTE")])],1)],1)],1)}),[],!1,null,"e79cab18",null);e.default=s.exports},POny:function(t,e,a){(t.exports=a("I1BE")(!1)).push([t.i,".input-x-small[data-v-e79cab18]{width:10rem!important}.input-x-small[data-v-e79cab18],.span-x-small[data-v-e79cab18]{height:1.5rem!important;font-size:.8rem!important}.span-x-small[data-v-e79cab18]{width:7rem!important}.width-input-x-small[data-v-e79cab18]{width:10rem!important;font-size:.8rem!important}.height-input-x-small[data-v-e79cab18]{height:1.5rem!important;font-size:.8rem!important}#btn-x-small[data-v-e79cab18]{width:1.5rem;height:1.5rem}",""])},"QT/n":function(t,e,a){var i=a("POny");"string"==typeof i&&(i=[[t.i,i,""]]);var o={hmr:!0,transform:void 0,insertInto:void 0};a("aET+")(i,o);i.locals&&(t.exports=i.locals)}}]);
>>>>>>> 0b8ac9b8c1b9cb6a306437ae4d88ed14dcd03bd5
=======
}]);
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
=======
(window.webpackJsonp=window.webpackJsonp||[]).push([[8],{"9EdJ":function(t,e,a){"use strict";a("QT/n")},Jx26:function(t,e,a){"use strict";a.r(e);var i={props:{dialog:{type:Boolean,default:!1},actions:{type:String,default:"CREATE"}},components:{},data:function(){return{loading:!1,dialogoBusquedaPac:!1,editedItem:{withDetails:!0,fecha:null,tipo_flujo:0},tipos_contenedores:[{value:0,text:"TODOS"},{value:1,text:"RED"},{value:2,text:"CILINDRO"}],errors:[]}},computed:{formTitle:function(){return"CREATE"===this.actions?"Reporte Producción Diaria":"Formulario actualizar ubicación"},max_day:function(){return Moment(new Date).format("YYYY-MM-DD")},dialogState:{get:function(){return this.dialog&&(this.$emit("update:actions","CREATE"),this.initState()),this.dialog},set:function(t){!1===t&&(this.$emit("update:actions","SUCCESS"),this.errors=[]),this.$emit("update:dialog",t)}}},watch:{},mounted:function(){this.initState()},methods:{initState:function(){var t=Moment(new Date).format("YYYY-MM-DD HH:mm");this.editedItem.fecha=t.substr(0,10)},save:function(){this.loading=!0;var t=this.editedItem.withDetails?"/oxigeno/prescripcion/reporte/fecha-detallado":"/oxigeno/prescripcion/reporte/fecha";window.open("".concat(t,"?tipo_flujo=").concat(this.editedItem.tipo_flujo,"&fecha=").concat(this.editedItem.fecha),"_blank"),this.dialogState=!1}}},o=(a("9EdJ"),a("KHd+")),s=Object(o.a)(i,(function(){var t=this,e=t._self._c;return e("v-dialog",{attrs:{"max-width":"350px"},model:{value:t.dialogState,callback:function(e){t.dialogState=e},expression:"dialogState"}},[e("v-card",[e("v-card-title",[e("span",{staticClass:"headline"},[t._v(t._s(t.formTitle))])]),t._v(" "),e("v-card-text",[e("v-row",[e("v-col",{staticClass:"pt-2 pb-0 pr-1",attrs:{cols:"12"}},[e("input",{directives:[{name:"model",rawName:"v-model",value:t.editedItem.withDetails,expression:"editedItem.withDetails"}],attrs:{type:"checkbox"},domProps:{checked:Array.isArray(t.editedItem.withDetails)?t._i(t.editedItem.withDetails,null)>-1:t.editedItem.withDetails},on:{change:function(e){var a=t.editedItem.withDetails,i=e.target,o=!!i.checked;if(Array.isArray(a)){var s=t._i(a,null);i.checked?s<0&&t.$set(t.editedItem,"withDetails",a.concat([null])):s>-1&&t.$set(t.editedItem,"withDetails",a.slice(0,s).concat(a.slice(s+1)))}else t.$set(t.editedItem,"withDetails",o)}}}),t._v(" "),e("label",{attrs:{for:"vehicle3"}},[t._v(" DETALLADO")])]),t._v(" "),e("v-col",{staticClass:"pt-2 pb-0 pr-1",attrs:{cols:"12"}},[e("v-select",{attrs:{dense:"",outlined:"","hide-details":"","auto-select-first":"",label:"Tipo de contenedor",items:t.tipos_contenedores,"item-value":"value","item-text":"text"},model:{value:t.editedItem.tipo_flujo,callback:function(e){t.$set(t.editedItem,"tipo_flujo",e)},expression:"editedItem.tipo_flujo"}})],1),t._v(" "),e("v-col",{staticClass:"py-1 pr-1",attrs:{cols:"12"}},[e("v-text-field",{attrs:{type:"date",max:t.max_day,"error-messages":t.errors.fecha,placeholder:"día/mes/año",label:"Fecha producción"},model:{value:t.editedItem.fecha,callback:function(e){t.$set(t.editedItem,"fecha",e)},expression:"editedItem.fecha"}})],1)],1)],1),t._v(" "),e("v-card-actions",[e("v-spacer"),t._v(" "),e("v-btn",{attrs:{color:"error"},on:{click:function(e){t.dialogState=!1}}},[t._v("CANCELAR")]),t._v(" "),e("v-btn",{attrs:{color:"primary"},on:{click:function(e){return t.save()}}},[t._v("GENERAR REPORTE")])],1)],1)],1)}),[],!1,null,"e79cab18",null);e.default=s.exports},POny:function(t,e,a){(t.exports=a("I1BE")(!1)).push([t.i,".input-x-small[data-v-e79cab18]{width:10rem!important}.input-x-small[data-v-e79cab18],.span-x-small[data-v-e79cab18]{height:1.5rem!important;font-size:.8rem!important}.span-x-small[data-v-e79cab18]{width:7rem!important}.width-input-x-small[data-v-e79cab18]{width:10rem!important;font-size:.8rem!important}.height-input-x-small[data-v-e79cab18]{height:1.5rem!important;font-size:.8rem!important}#btn-x-small[data-v-e79cab18]{width:1.5rem;height:1.5rem}",""])},"QT/n":function(t,e,a){var i=a("POny");"string"==typeof i&&(i=[[t.i,i,""]]);var o={hmr:!0,transform:void 0,insertInto:void 0};a("aET+")(i,o);i.locals&&(t.exports=i.locals)}}]);
>>>>>>> 5d152d22012246db08ce744145c08cabc69ace55
