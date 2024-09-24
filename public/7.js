<<<<<<< HEAD
<<<<<<< HEAD
<<<<<<< HEAD
(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[7],{

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=script&lang=js&":
/*!*********************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=script&lang=js& ***!
  \*********************************************************************************************************************************************************************************************/
=======
(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[7],{

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionForm.vue?vue&type=script&lang=js&":
/*!*****************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/oxigeno/produccion/PrescripcionForm.vue?vue&type=script&lang=js& ***!
  \*****************************************************************************************************************************************************************************************/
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
<<<<<<< HEAD
      required: false,
      "default": "CREATE"
    }
  },
  components: {
    //ModalAtencionesRed: () => import("./ModalAtencionesRed"),
=======
      "default": "CREATE"
    },
    prescripcion: {
      type: Object
    }
  },
  components: {
    ModalAtencionesRed: function ModalAtencionesRed() {
      return __webpack_require__.e(/*! import() */ 14).then(__webpack_require__.bind(null, /*! ./ModalAtencionesRed */ "./resources/js/views/oxigeno/produccion/ModalAtencionesRed.vue"));
    }
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
  },
  data: function data() {
    return {
      loading: false,
      dialogoBusquedaPac: false,
      editedItem: {
<<<<<<< HEAD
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
=======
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
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
      },
      rules: {
        counter: function counter(value) {
          return 1 <= value <= 15 || "Min 1 - Max 15";
        }
      },
<<<<<<< HEAD
      entriesContenedores: [],
      entriesPlantas: [],
      entriesPersonal: [],
      items_detail: [],
      errors: []
=======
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
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
    };
  },
  computed: {
    formTitle: function formTitle() {
<<<<<<< HEAD
      return this.actions === "CREATE" ? "Formulario Contabilizar Producción" : "Formulario Actualizar Consumo";
=======
      return this.actions === "CREATE" ? "Formulario Nueva Prescripción" : "Formulario Actualizar Consumo";
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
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
<<<<<<< HEAD
          this.initState();
        }
=======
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

>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
        return this.dialog;
      },
      set: function set(val) {
        if (val === false) {
<<<<<<< HEAD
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
=======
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
          this.errors = [];
        }
        this.$emit("update:dialog", val);
      }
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
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
  },
  methods: {
    initState: function initState() {
      var date = Moment(new Date()).format("YYYY-MM-DD HH:mm");
      this.editedItem.fecha_apertura = date.substr(0, 10);
      this.editedItem.hora_apertura = date.substr(11, 17);
    },
<<<<<<< HEAD
    getPersonal: function getPersonal() {
      var _this = this;
      axios.post("/api/oxigeno/personal-select").then(function (_ref) {
        var data = _ref.data;
        _this.entriesPersonal = data.resultados;
=======
    getContenedores: function getContenedores() {
      var _this2 = this;
      axios.post("/api/oxigeno/contenedor/select-from-hospital").then(function (_ref) {
        var data = _ref.data;
        _this2.entriesContenedores = data;
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
      })["catch"](function (error) {
        Toast.fire({
          icon: "error",
          title: error.response.data.message
        });
      });
    },
    getPrescriptores: function getPrescriptores() {
<<<<<<< HEAD
      var _this2 = this;
      axios.post("/api/oxigeno/prescriptores-select").then(function (_ref2) {
        var data = _ref2.data;
        _this2.entriesPrescriptores = data.resultados;
=======
      var _this3 = this;
      axios.post("/api/oxigeno/prescriptores-select").then(function (_ref2) {
        var data = _ref2.data;
        _this3.entriesPrescriptores = data.resultados;
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
      })["catch"](function (error) {
        Toast.fire({
          icon: "error",
          title: error.response.data.message
        });
      });
    },
    getFlujoConsumo: function getFlujoConsumo() {
<<<<<<< HEAD
      var _this3 = this;
      axios.post("/api/oxigeno/flujo-consumo-select").then(function (_ref3) {
        var data = _ref3.data;
        _this3.entriesFlujoConsumo = data.resultados;
=======
      var _this4 = this;
      axios.post("/api/oxigeno/flujo-consumo-select").then(function (_ref3) {
        var data = _ref3.data;
        _this4.entriesFlujoConsumo = data.resultados;
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
      })["catch"](function (error) {
        Toast.fire({
          icon: "error",
          title: error.response.data.message
        });
      });
    },
<<<<<<< HEAD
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
=======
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
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
        if (data.status == "200") {
          Toast.fire({
            icon: "success",
            title: data.message
          });
<<<<<<< HEAD
          _this6.dialogState = false;
=======
          _this5.$emit("update:actions", "SUCCESS");
          _this5.dialogState = false;
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
        } else {
          Toast.fire({
            icon: "error",
            title: data.message
          });
        }
<<<<<<< HEAD
      })["finally"](function () {
        _this6.loading = false;
      });
=======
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
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
    }
  }
});

/***/ }),

<<<<<<< HEAD
/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=template&id=1d44bc4e&scoped=true&":
/*!*******************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=template&id=1d44bc4e&scoped=true& ***!
  \*******************************************************************************************************************************************************************************************************************************************************************************/
=======
/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionForm.vue?vue&type=template&id=2fda39d5&scoped=true&":
/*!***************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/oxigeno/produccion/PrescripcionForm.vue?vue&type=template&id=2fda39d5&scoped=true& ***!
  \***************************************************************************************************************************************************************************************************************************************************************************/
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
<<<<<<< HEAD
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
=======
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
    }
  })], 1), _vm._v(" "), _c("v-col", {
    staticClass: "py-1 pr-1",
    attrs: {
      cols: "auto"
    }
  }, [_c("v-text-field", {
    attrs: {
      type: "date",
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
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
    }
  })], 1)], 1), _vm._v(" "), _c("v-row", [_c("v-col", {
    staticClass: "py-1 px-1",
    attrs: {
      cols: "12"
    }
<<<<<<< HEAD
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
=======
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
<<<<<<< HEAD
        return _vm.closeLote();
=======
        return _vm.save();
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
      }
    }
  }, [_vm._v("GUARDAR")])], 1)], 1)], 1);
};
var staticRenderFns = [];
render._withStripped = true;


/***/ }),

<<<<<<< HEAD
/***/ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=style&index=0&id=1d44bc4e&scoped=true&lang=css&":
/*!****************************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/css-loader??ref--6-1!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src??ref--6-2!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=style&index=0&id=1d44bc4e&scoped=true&lang=css& ***!
  \****************************************************************************************************************************************************************************************************************************************************************************************************************************/
=======
/***/ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionForm.vue?vue&type=style&index=0&id=2fda39d5&scoped=true&lang=css&":
/*!************************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/css-loader??ref--6-1!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src??ref--6-2!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/oxigeno/produccion/PrescripcionForm.vue?vue&type=style&index=0&id=2fda39d5&scoped=true&lang=css& ***!
  \************************************************************************************************************************************************************************************************************************************************************************************************************************/
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {

exports = module.exports = __webpack_require__(/*! ../../../../../node_modules/css-loader/lib/css-base.js */ "./node_modules/css-loader/lib/css-base.js")(false);
// imports


// module
<<<<<<< HEAD
exports.push([module.i, "\n.input-x-small[data-v-1d44bc4e] {\r\n  height: 1.5rem !important;\r\n  width: 10rem !important;\r\n  font-size: 0.8rem !important;\n}\n.span-x-small[data-v-1d44bc4e] {\r\n  height: 1.5rem !important;\r\n  width: 7rem !important;\r\n  font-size: 0.8rem !important;\n}\n.width-input-x-small[data-v-1d44bc4e] {\r\n  width: 10rem !important;\r\n  font-size: 0.8rem !important;\n}\n.height-input-x-small[data-v-1d44bc4e] {\r\n  height: 1.5rem !important;\r\n  font-size: 0.8rem !important;\n}\n#btn-x-small[data-v-1d44bc4e] {\r\n  width: 1.5rem;\r\n  height: 1.5rem;\n}\r\n", ""]);
=======
exports.push([module.i, "\n.input-x-small[data-v-2fda39d5] {\r\n  height: 1.5rem !important;\r\n  width: 10rem !important;\r\n  font-size: 0.8rem !important;\n}\n.span-x-small[data-v-2fda39d5] {\r\n  height: 1.5rem !important;\r\n  width: 7rem !important;\r\n  font-size: 0.8rem !important;\n}\n.width-input-x-small[data-v-2fda39d5] {\r\n  width: 10rem !important;\r\n  font-size: 0.8rem !important;\n}\n.height-input-x-small[data-v-2fda39d5] {\r\n  height: 1.5rem !important;\r\n  font-size: 0.8rem !important;\n}\n#btn-x-small[data-v-2fda39d5] {\r\n  width: 1.5rem;\r\n  height: 1.5rem;\n}\nfieldset[data-v-2fda39d5] {\r\n  display: block;\r\n  margin-inline-start: 2px !important;\r\n  margin-inline-end: 2px !important;\r\n  padding-block-start: 0.35em !important;\r\n  padding-inline-start: 0.75em !important;\r\n  padding-inline-end: 0.75em !important;\r\n  padding-block-end: 0.625em !important;\r\n  min-inline-size: -moz-min-content !important;\r\n  min-inline-size: min-content !important;\r\n  border-width: 1px !important;\r\n  border-style: groove !important;\r\n  border-color: threedface !important;\r\n  -o-border-image: initial !important;\r\n     border-image: initial !important;\r\n  width: 100%;\r\n  height: 100%;\n}\nlegend[data-v-2fda39d5] {\r\n  font-size: 14px;\r\n  display: block !important;\r\n  padding-inline-start: 2px !important;\r\n  padding-inline-end: 2px !important;\r\n  border-width: initial !important;\r\n  border-style: none !important;\r\n  border-color: initial !important;\r\n  -o-border-image: initial !important;\r\n     border-image: initial !important;\n}\r\n", ""]);
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594

// exports


/***/ }),

<<<<<<< HEAD
/***/ "./node_modules/style-loader/index.js!./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=style&index=0&id=1d44bc4e&scoped=true&lang=css&":
/*!********************************************************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/style-loader!./node_modules/css-loader??ref--6-1!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src??ref--6-2!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=style&index=0&id=1d44bc4e&scoped=true&lang=css& ***!
  \********************************************************************************************************************************************************************************************************************************************************************************************************************************************************/
=======
/***/ "./node_modules/style-loader/index.js!./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionForm.vue?vue&type=style&index=0&id=2fda39d5&scoped=true&lang=css&":
/*!****************************************************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/style-loader!./node_modules/css-loader??ref--6-1!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src??ref--6-2!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/oxigeno/produccion/PrescripcionForm.vue?vue&type=style&index=0&id=2fda39d5&scoped=true&lang=css& ***!
  \****************************************************************************************************************************************************************************************************************************************************************************************************************************************************/
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {


<<<<<<< HEAD
var content = __webpack_require__(/*! !../../../../../node_modules/css-loader??ref--6-1!../../../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../../../node_modules/postcss-loader/src??ref--6-2!../../../../../node_modules/vue-loader/lib??vue-loader-options!./ContabilizarProdForm.vue?vue&type=style&index=0&id=1d44bc4e&scoped=true&lang=css& */ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=style&index=0&id=1d44bc4e&scoped=true&lang=css&");
=======
var content = __webpack_require__(/*! !../../../../../node_modules/css-loader??ref--6-1!../../../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../../../node_modules/postcss-loader/src??ref--6-2!../../../../../node_modules/vue-loader/lib??vue-loader-options!./PrescripcionForm.vue?vue&type=style&index=0&id=2fda39d5&scoped=true&lang=css& */ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionForm.vue?vue&type=style&index=0&id=2fda39d5&scoped=true&lang=css&");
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
/***/ "./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue":
/*!************************************************************************!*\
  !*** ./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue ***!
  \************************************************************************/
=======
/***/ "./resources/js/views/oxigeno/produccion/PrescripcionForm.vue":
/*!********************************************************************!*\
  !*** ./resources/js/views/oxigeno/produccion/PrescripcionForm.vue ***!
  \********************************************************************/
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
<<<<<<< HEAD
/* harmony import */ var _ContabilizarProdForm_vue_vue_type_template_id_1d44bc4e_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./ContabilizarProdForm.vue?vue&type=template&id=1d44bc4e&scoped=true& */ "./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=template&id=1d44bc4e&scoped=true&");
/* harmony import */ var _ContabilizarProdForm_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./ContabilizarProdForm.vue?vue&type=script&lang=js& */ "./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _ContabilizarProdForm_vue_vue_type_style_index_0_id_1d44bc4e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ./ContabilizarProdForm.vue?vue&type=style&index=0&id=1d44bc4e&scoped=true&lang=css& */ "./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=style&index=0&id=1d44bc4e&scoped=true&lang=css&");
=======
/* harmony import */ var _PrescripcionForm_vue_vue_type_template_id_2fda39d5_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./PrescripcionForm.vue?vue&type=template&id=2fda39d5&scoped=true& */ "./resources/js/views/oxigeno/produccion/PrescripcionForm.vue?vue&type=template&id=2fda39d5&scoped=true&");
/* harmony import */ var _PrescripcionForm_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./PrescripcionForm.vue?vue&type=script&lang=js& */ "./resources/js/views/oxigeno/produccion/PrescripcionForm.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _PrescripcionForm_vue_vue_type_style_index_0_id_2fda39d5_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ./PrescripcionForm.vue?vue&type=style&index=0&id=2fda39d5&scoped=true&lang=css& */ "./resources/js/views/oxigeno/produccion/PrescripcionForm.vue?vue&type=style&index=0&id=2fda39d5&scoped=true&lang=css&");
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
/* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! ../../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");






/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_3__["default"])(
<<<<<<< HEAD
  _ContabilizarProdForm_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _ContabilizarProdForm_vue_vue_type_template_id_1d44bc4e_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"],
  _ContabilizarProdForm_vue_vue_type_template_id_1d44bc4e_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  "1d44bc4e",
=======
  _PrescripcionForm_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _PrescripcionForm_vue_vue_type_template_id_2fda39d5_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"],
  _PrescripcionForm_vue_vue_type_template_id_2fda39d5_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  "2fda39d5",
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
  null
  
)

/* hot reload */
if (false) { var api; }
<<<<<<< HEAD
component.options.__file = "resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue"
=======
component.options.__file = "resources/js/views/oxigeno/produccion/PrescripcionForm.vue"
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

<<<<<<< HEAD
/***/ "./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=script&lang=js&":
/*!*************************************************************************************************!*\
  !*** ./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=script&lang=js& ***!
  \*************************************************************************************************/
=======
/***/ "./resources/js/views/oxigeno/produccion/PrescripcionForm.vue?vue&type=script&lang=js&":
/*!*********************************************************************************************!*\
  !*** ./resources/js/views/oxigeno/produccion/PrescripcionForm.vue?vue&type=script&lang=js& ***!
  \*********************************************************************************************/
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
<<<<<<< HEAD
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_ContabilizarProdForm_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/babel-loader/lib??ref--4-0!../../../../../node_modules/vue-loader/lib??vue-loader-options!./ContabilizarProdForm.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_ContabilizarProdForm_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=style&index=0&id=1d44bc4e&scoped=true&lang=css&":
/*!*********************************************************************************************************************************!*\
  !*** ./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=style&index=0&id=1d44bc4e&scoped=true&lang=css& ***!
  \*********************************************************************************************************************************/
=======
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionForm_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/babel-loader/lib??ref--4-0!../../../../../node_modules/vue-loader/lib??vue-loader-options!./PrescripcionForm.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionForm.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionForm_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/views/oxigeno/produccion/PrescripcionForm.vue?vue&type=style&index=0&id=2fda39d5&scoped=true&lang=css&":
/*!*****************************************************************************************************************************!*\
  !*** ./resources/js/views/oxigeno/produccion/PrescripcionForm.vue?vue&type=style&index=0&id=2fda39d5&scoped=true&lang=css& ***!
  \*****************************************************************************************************************************/
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
/*! no static exports found */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
<<<<<<< HEAD
/* harmony import */ var _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_ContabilizarProdForm_vue_vue_type_style_index_0_id_1d44bc4e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/style-loader!../../../../../node_modules/css-loader??ref--6-1!../../../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../../../node_modules/postcss-loader/src??ref--6-2!../../../../../node_modules/vue-loader/lib??vue-loader-options!./ContabilizarProdForm.vue?vue&type=style&index=0&id=1d44bc4e&scoped=true&lang=css& */ "./node_modules/style-loader/index.js!./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=style&index=0&id=1d44bc4e&scoped=true&lang=css&");
/* harmony import */ var _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_ContabilizarProdForm_vue_vue_type_style_index_0_id_1d44bc4e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_ContabilizarProdForm_vue_vue_type_style_index_0_id_1d44bc4e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__);
/* harmony reexport (unknown) */ for(var __WEBPACK_IMPORT_KEY__ in _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_ContabilizarProdForm_vue_vue_type_style_index_0_id_1d44bc4e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__) if(["default"].indexOf(__WEBPACK_IMPORT_KEY__) < 0) (function(key) { __webpack_require__.d(__webpack_exports__, key, function() { return _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_ContabilizarProdForm_vue_vue_type_style_index_0_id_1d44bc4e_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__[key]; }) }(__WEBPACK_IMPORT_KEY__));
=======
/* harmony import */ var _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionForm_vue_vue_type_style_index_0_id_2fda39d5_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/style-loader!../../../../../node_modules/css-loader??ref--6-1!../../../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../../../node_modules/postcss-loader/src??ref--6-2!../../../../../node_modules/vue-loader/lib??vue-loader-options!./PrescripcionForm.vue?vue&type=style&index=0&id=2fda39d5&scoped=true&lang=css& */ "./node_modules/style-loader/index.js!./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionForm.vue?vue&type=style&index=0&id=2fda39d5&scoped=true&lang=css&");
/* harmony import */ var _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionForm_vue_vue_type_style_index_0_id_2fda39d5_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionForm_vue_vue_type_style_index_0_id_2fda39d5_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__);
/* harmony reexport (unknown) */ for(var __WEBPACK_IMPORT_KEY__ in _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionForm_vue_vue_type_style_index_0_id_2fda39d5_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__) if(["default"].indexOf(__WEBPACK_IMPORT_KEY__) < 0) (function(key) { __webpack_require__.d(__webpack_exports__, key, function() { return _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionForm_vue_vue_type_style_index_0_id_2fda39d5_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__[key]; }) }(__WEBPACK_IMPORT_KEY__));
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594


/***/ }),

<<<<<<< HEAD
/***/ "./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=template&id=1d44bc4e&scoped=true&":
/*!*******************************************************************************************************************!*\
  !*** ./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=template&id=1d44bc4e&scoped=true& ***!
  \*******************************************************************************************************************/
=======
/***/ "./resources/js/views/oxigeno/produccion/PrescripcionForm.vue?vue&type=template&id=2fda39d5&scoped=true&":
/*!***************************************************************************************************************!*\
  !*** ./resources/js/views/oxigeno/produccion/PrescripcionForm.vue?vue&type=template&id=2fda39d5&scoped=true& ***!
  \***************************************************************************************************************/
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
<<<<<<< HEAD
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_ContabilizarProdForm_vue_vue_type_template_id_1d44bc4e_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/babel-loader/lib??ref--4-0!../../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../../../node_modules/vue-loader/lib??vue-loader-options!./ContabilizarProdForm.vue?vue&type=template&id=1d44bc4e&scoped=true& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=template&id=1d44bc4e&scoped=true&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_ContabilizarProdForm_vue_vue_type_template_id_1d44bc4e_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_ContabilizarProdForm_vue_vue_type_template_id_1d44bc4e_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });
=======
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionForm_vue_vue_type_template_id_2fda39d5_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/babel-loader/lib??ref--4-0!../../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../../../node_modules/vue-loader/lib??vue-loader-options!./PrescripcionForm.vue?vue&type=template&id=2fda39d5&scoped=true& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionForm.vue?vue&type=template&id=2fda39d5&scoped=true&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionForm_vue_vue_type_template_id_2fda39d5_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_PrescripcionForm_vue_vue_type_template_id_2fda39d5_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594



/***/ })

<<<<<<< HEAD
}]);
=======
(window.webpackJsonp=window.webpackJsonp||[]).push([[7],{"8Uud":function(e,t,i){"use strict";i.r(t);var o={props:{dialog:{type:Boolean,default:!1},actions:{type:String,default:"CREATE"},prescripcion:{type:Object}},components:{ModalAtencionesRed:function(){return i.e(15).then(i.bind(null,"pKka"))}},data:function(){return{loading:!1,dialogoBusquedaPac:!1,editedItem:{id_paciente:null,id_empleado_prescribe:null,id_atencion:null,cantidad:null,fecha_apertura:"",hora_apertura:"",receta:null,tipo_flujo_contenedor:"RED",contenedores:[]},atencion:{ApellidosNombres:null,IdAtencion:null,Servicio:null},rules:{counter:function(e){return 1<=e<=15||"Min 1 - Max 15"}},entriesPrescriptores:[],entriesFlujoConsumo:[],entriesContenedores:[],contenedorSelected:null,entriesTiposFlujoContenedor:[{value:"RED"},{value:"CILINDRO"}],errors:[],headers:[]}},computed:{formTitle:function(){return"CREATE"===this.actions?"Formulario Nueva Prescripción":"Formulario Actualizar Consumo"},dateLabel:function(){return"UPDATE"===this.actions?"Fecha actualización":"Fecha apertura"},timeLabel:function(){return"UPDATE"===this.actions?"Hora actualización":"Hora apertura"},dialogState:{get:function(){return this.dialog&&("UPDATE"===this.actions?(Object.assign(this.editedItem,this.prescripcion),"RED"!=this.editedItem.tipo_flujo_contenedor&&(this.editedItem.contenedores=[]),this.editedItem.receta=null,this.buscarAtencion()):this.editedItem.contenedores=[{id:"1",id_tipo_contenedor:"5",disponibilidad:".14",capacidad:"100000.00",serie:"R. HOSPITAL 01",n_iden_propietario:"20230089630",tipo:"RED",text:"R. HOSPITAL 01-RED"}]),this.dialog},set:function(e){!1===e&&(Object.assign(this.editedItem,{id_paciente:null,id_empleado_prescribe:null,id_atencion:null,cantidad:null,fecha_apertura:"",hora_apertura:"",receta:null,tipo_flujo_contenedor:"RED",contenedores:[]}),Object.assign(this.atencion,{ApellidosNombres:null,IdAtencion:null,Servicio:null}),this.errors=[]),this.$emit("update:dialog",e)}},contenedoresItems:function(){return this.entriesContenedores.map((function(e){var t="".concat(e.serie,"-").concat(e.tipo);return Object.assign({},e,{text:t})}))},contenedoresItemsFilter:function(){var e=this;return this.contenedoresItems.filter((function(t){var i=t.id_tipo_contenedor;return"CILINDRO"===e.editedItem.tipo_flujo_contenedor&&1==i||"CILINDRO"!==e.editedItem.tipo_flujo_contenedor&&1!=i}))}},watch:{"atencion.IdAtencion":{handler:function(e,t){this.editedItem.id_atencion=e}},"atencion.IdPaciente":{handler:function(e,t){this.editedItem.id_paciente=e}},"editedItem.tipo_flujo_contenedor":{handler:function(e,t){var i=this.editedItem.contenedores;"CILINDRO"===e?i=i.filter((function(e){return 1==e.id_tipo_contenedor})):(i.forEach((function(e,t){1==e.id_tipo_contenedor&&i.splice(t,1)})),i=[{id:"1",id_tipo_contenedor:"5",disponibilidad:".14",capacidad:"100000.00",serie:"R. HOSPITAL 01",n_iden_propietario:"20230089630",tipo:"RED",text:"R. HOSPITAL 01-RED"}]),this.editedItem.contenedores=i}}},mounted:function(){this.getPrescriptores(),this.getFlujoConsumo(),this.getContenedores(),this.headers=[{text:"Serie",value:"serie",sortable:!1,width:"22%"},{text:"Tipo",value:"tipo",sortable:!1,width:"26%"},{text:"Capacidad",value:"capacidad",sortable:!1,width:"20%"},{text:"Disponibilidad",value:"disponibilidad",sortable:!1,width:"20%"},{text:"",value:"actions",sortable:!1,width:"12%"}]},methods:{initState:function(){var e=Moment(new Date).format("YYYY-MM-DD HH:mm");this.editedItem.fecha_apertura=e.substr(0,10),this.editedItem.hora_apertura=e.substr(11,17)},getContenedores:function(){var e=this;axios.post("/api/oxigeno/contenedor/select-from-hospital").then((function(t){var i=t.data;e.entriesContenedores=i})).catch((function(e){Toast.fire({icon:"error",title:e.response.data.message})}))},getPrescriptores:function(){var e=this;axios.post("/api/oxigeno/prescriptores-select").then((function(t){var i=t.data;e.entriesPrescriptores=i.resultados})).catch((function(e){Toast.fire({icon:"error",title:e.response.data.message})}))},getFlujoConsumo:function(){var e=this;axios.post("/api/oxigeno/flujo-consumo-select").then((function(t){var i=t.data;e.entriesFlujoConsumo=i.resultados})).catch((function(e){Toast.fire({icon:"error",title:e.response.data.message})}))},save:function(){var e=this,t=this.$store.getters.GET_USER_ID;this.editedItem.id_empleado_apertura=t;var i=[];if(this.editedItem.contenedores.forEach((function(e){i.push(e.id)})),0===this.editedItem.contenedores.length)return this.$store.dispatch("SWAL_MESSAGE",{message:"Debes de seleccionar al menos una fuente de oxigeno"});this.editedItem.id_contenedores=i;var o="UPDATE"===this.actions?"/api/oxigeno/prescripcion/update":"/api/oxigeno/prescripcion/store";axios.post(o,this.editedItem).then((function(t){var i=t.data;"200"==i.status?(Toast.fire({icon:"success",title:i.message}),e.$emit("update:actions","SUCCESS"),e.dialogState=!1):Toast.fire({icon:"error",title:i.message})})).catch((function(t){Toast.fire({icon:"error",title:t.response.data.message}),422==t.response.status&&(e.errors=t.response.data.errors)}))},buscarAtencion:function(){var e=this;this.loading=!0,this.items=[],axios.post("/api/oxigeno/buscar/atenciones",{tipo:"IdAtencion",parametro:this.editedItem.id_atencion,page:1,pagesize:6}).then((function(t){var i=t.data;i.resultado.data.length>0&&(e.atencion=i.resultado.data[0])})).catch((function(e){e.response?e.response.status:e.request})).finally((function(){e.loading=!1}))},addContenedores:function(){var e=this;if(null!=this.contenedorSelected){-1===this.editedItem.contenedores.findIndex((function(t){return t.id===e.contenedorSelected.id}))?(this.editedItem.contenedores.push(this.contenedorSelected),this.contenedorSelected=null):window.alert("Contendor ya registrado")}else window.alert("Seleccione primero un contenedor")},removeContenedor:function(e){var t;-1!=(t=this.editedItem.contenedores.findIndex((function(t){return t.id===e.id})))&&this.editedItem.contenedores.splice(t,1)}}},n=(i("JgPE"),i("KHd+")),a=Object(n.a)(o,(function(){var e=this,t=e._self._c;return t("v-dialog",{attrs:{"max-width":"45rem"},model:{value:e.dialogState,callback:function(t){e.dialogState=t},expression:"dialogState"}},[t("v-card",[t("v-card-title",[t("span",{staticClass:"headline"},[e._v(e._s(e.formTitle))])]),e._v(" "),t("v-card-text",[t("v-row",[t("v-col",{staticClass:"py-1 px-1",attrs:{cols:"auto"}},[t("v-text-field",{staticStyle:{width:"10rem !important"},attrs:{type:"number",min:"0",label:"N° Cuenta","append-outer-icon":"mdi-magnify","error-messages":e.errors.id_atencion,disabled:"UPDATE"===e.actions},on:{keyup:function(t){return!t.type.indexOf("key")&&e._k(t.keyCode,"enter",13,t.key,"Enter")?null:e.buscarAtencion()},"click:append-outer":function(t){e.dialogoBusquedaPac=!0}},model:{value:e.editedItem.id_atencion,callback:function(t){e.$set(e.editedItem,"id_atencion",t)},expression:"editedItem.id_atencion"}})],1),e._v(" "),t("v-col",{staticClass:"py-1 pr-1",attrs:{cols:"auto"}},[t("v-text-field",{attrs:{type:"date",placeholder:"día/mes/año",label:e.dateLabel},model:{value:e.editedItem.fecha_apertura,callback:function(t){e.$set(e.editedItem,"fecha_apertura",t)},expression:"editedItem.fecha_apertura"}})],1),e._v(" "),t("v-col",{staticClass:"py-1",attrs:{cols:"auto"}},[t("v-text-field",{staticStyle:{width:"6rem !important"},attrs:{type:"time",label:e.timeLabel,"error-messages":e.errors.hora_apertura},model:{value:e.editedItem.hora_apertura,callback:function(t){e.$set(e.editedItem,"hora_apertura",t)},expression:"editedItem.hora_apertura"}})],1),e._v(" "),t("v-col",{staticClass:"py-1",attrs:{cols:"auto"}},[t("v-autocomplete",{staticStyle:{width:"10rem !important"},attrs:{outlined:"",dense:"",label:"Oxigeno L/min",items:e.entriesFlujoConsumo,"error-messages":e.errors.cantidad,"item-value":"cantidad","item-text":"descripcion",clearable:""},model:{value:e.editedItem.cantidad,callback:function(t){e.$set(e.editedItem,"cantidad",t)},expression:"editedItem.cantidad"}})],1)],1),e._v(" "),t("v-row",[t("v-col",{staticClass:"py-1 px-1",attrs:{cols:"auto"}},[t("v-text-field",{staticStyle:{width:"17rem !important"},attrs:{dense:"",value:e.atencion.ApellidosNombres,label:"Paciente","error-messages":e.errors.id_paciente,disabled:"UPDATE"===e.actions}})],1),e._v(" "),t("v-col",{staticClass:"py-1",attrs:{cols:"auto"}},[t("v-text-field",{attrs:{dense:"",value:e.atencion.Servicio,placeholder:"Servicio",label:"Servicio",disabled:"UPDATE"===e.actions}})],1)],1),e._v(" "),t("v-row",[t("v-col",{staticClass:"py-1 px-1",attrs:{cols:"6"}},[t("v-autocomplete",{staticClass:"form-control",attrs:{dense:"",solo:"",label:"Seleccione el prescriptor",items:e.entriesPrescriptores,"error-messages":e.errors.id_empleado_prescribe,"item-value":"IdEmpleado","item-text":"ApellidosNombres",clearable:""},model:{value:e.editedItem.id_empleado_prescribe,callback:function(t){e.$set(e.editedItem,"id_empleado_prescribe",t)},expression:"editedItem.id_empleado_prescribe"}})],1),e._v(" "),t("v-col",{staticClass:"py-1 px-1",attrs:{cols:"6"}},[t("v-text-field",{staticStyle:{width:"15rem !important"},attrs:{dense:"",solo:"",label:"N° Receta","error-messages":e.errors.receta},model:{value:e.editedItem.receta,callback:function(t){e.$set(e.editedItem,"receta",t)},expression:"editedItem.receta"}})],1)],1),e._v(" "),t("v-divider"),e._v(" "),t("fieldset",{staticClass:"mb-1"},[t("legend",{staticStyle:{"font-size":"11px !important"}},[e._v("FUENTE DE OXIGENO")]),e._v(" "),t("v-row",[t("v-col",{staticClass:"py-1 px-1",attrs:{cols:"auto"}},[t("v-select",{staticStyle:{width:"15rem !important"},attrs:{outlined:"",dense:"","hide-details":"",label:"Tipo Fuente",items:e.entriesTiposFlujoContenedor,"error-messages":e.errors.tipo_flujo_contenedor,"item-value":"value","item-text":"value"},model:{value:e.editedItem.tipo_flujo_contenedor,callback:function(t){e.$set(e.editedItem,"tipo_flujo_contenedor",t)},expression:"editedItem.tipo_flujo_contenedor"}})],1),e._v(" "),t("v-col",{staticClass:"py-1 px-1",attrs:{cols:"auto"}},[t("v-autocomplete",{staticStyle:{width:"15rem !important"},attrs:{outlined:"",dense:"","hide-details":"",label:"Contenedor",items:e.contenedoresItemsFilter,disabled:"RED"===e.editedItem.tipo_flujo_contenedor,"append-outer-icon":"mdi-plus-circle-outline","return-object":""},on:{"click:append-outer":function(t){return e.addContenedores()}},model:{value:e.contenedorSelected,callback:function(t){e.contenedorSelected=t},expression:"contenedorSelected"}})],1)],1),e._v(" "),t("v-row",[t("v-col",{staticClass:"py-1 px-1",attrs:{cols:"12"}},[t("v-data-table",{attrs:{headers:e.headers,"no-data-text":"No se ha seleccionado ninguna fuente de oxigeno","full-width":"",dense:"",items:e.editedItem.contenedores,"footer-props":{"items-per-page-options":[5]},"items-per-page":5},scopedSlots:e._u([{key:"item.actions",fn:function(i){var o=i.item;return[t("v-btn",{attrs:{icon:"",disabled:"RED"===e.editedItem.tipo_flujo_contenedor},on:{click:function(t){return e.removeContenedor(o)}}},[t("v-icon",{attrs:{color:"error"}},[e._v("mdi-minus-circle-outline")])],1)]}}])})],1)],1)],1),e._v(" "),t("modal-atenciones-red",{attrs:{showModal:e.dialogoBusquedaPac,return:e.atencion},on:{"update:showModal":function(t){e.dialogoBusquedaPac=t},"update:show-modal":function(t){e.dialogoBusquedaPac=t},"update:return":function(t){e.atencion=t}}})],1),e._v(" "),t("v-card-actions",[t("v-spacer"),e._v(" "),t("v-btn",{attrs:{color:"error"},on:{click:function(t){e.dialogState=!1}}},[e._v("CANCELAR")]),e._v(" "),t("v-btn",{attrs:{color:"primary"},on:{click:function(t){return e.save()}}},[e._v("GUARDAR")])],1)],1)],1)}),[],!1,null,"8554f184",null);t.default=a.exports},JgPE:function(e,t,i){"use strict";i("Sl3v")},L1uc:function(e,t,i){(e.exports=i("I1BE")(!1)).push([e.i,".input-x-small[data-v-8554f184]{width:10rem!important}.input-x-small[data-v-8554f184],.span-x-small[data-v-8554f184]{height:1.5rem!important;font-size:.8rem!important}.span-x-small[data-v-8554f184]{width:7rem!important}.width-input-x-small[data-v-8554f184]{width:10rem!important;font-size:.8rem!important}.height-input-x-small[data-v-8554f184]{height:1.5rem!important;font-size:.8rem!important}#btn-x-small[data-v-8554f184]{width:1.5rem;height:1.5rem}fieldset[data-v-8554f184]{display:block;margin-inline-start:2px!important;margin-inline-end:2px!important;padding-block-start:.35em!important;padding-inline-start:.75em!important;padding-inline-end:.75em!important;padding-block-end:.625em!important;min-inline-size:-moz-min-content!important;min-inline-size:min-content!important;border:1px groove threedface!important;-o-border-image:initial!important;border-image:initial!important;width:100%;height:100%}legend[data-v-8554f184]{font-size:14px;display:block!important;padding-inline-start:2px!important;padding-inline-end:2px!important;border:initial none!important;border-color:initial!important;-o-border-image:initial!important;border-image:initial!important}",""])},Sl3v:function(e,t,i){var o=i("L1uc");"string"==typeof o&&(o=[[e.i,o,""]]);var n={hmr:!0,transform:void 0,insertInto:void 0};i("aET+")(o,n);o.locals&&(e.exports=o.locals)}}]);
>>>>>>> 0b8ac9b8c1b9cb6a306437ae4d88ed14dcd03bd5
=======
}]);
>>>>>>> 39cd6747828052e3c8511c9f13a8564bbbe1b594
=======
(window.webpackJsonp=window.webpackJsonp||[]).push([[7],{"8Uud":function(e,t,i){"use strict";i.r(t);var o={props:{dialog:{type:Boolean,default:!1},actions:{type:String,default:"CREATE"},prescripcion:{type:Object}},components:{ModalAtencionesRed:function(){return i.e(15).then(i.bind(null,"pKka"))}},data:function(){return{loading:!1,dialogoBusquedaPac:!1,editedItem:{id_paciente:null,id_empleado_prescribe:null,id_atencion:null,cantidad:null,fecha_apertura:"",hora_apertura:"",receta:null,tipo_flujo_contenedor:"RED",contenedores:[]},atencion:{ApellidosNombres:null,IdAtencion:null,Servicio:null},rules:{counter:function(e){return 1<=e<=15||"Min 1 - Max 15"}},entriesPrescriptores:[],entriesFlujoConsumo:[],entriesContenedores:[],contenedorSelected:null,entriesTiposFlujoContenedor:[{value:"RED"},{value:"CILINDRO"}],errors:[],headers:[]}},computed:{formTitle:function(){return"CREATE"===this.actions?"Formulario Nueva Prescripción":"Formulario Actualizar Consumo"},dateLabel:function(){return"UPDATE"===this.actions?"Fecha actualización":"Fecha apertura"},timeLabel:function(){return"UPDATE"===this.actions?"Hora actualización":"Hora apertura"},dialogState:{get:function(){return this.dialog&&("UPDATE"===this.actions?(Object.assign(this.editedItem,this.prescripcion),"RED"!=this.editedItem.tipo_flujo_contenedor&&(this.editedItem.contenedores=[]),this.editedItem.receta=null,this.buscarAtencion()):this.editedItem.contenedores=[{id:"1",id_tipo_contenedor:"5",disponibilidad:".14",capacidad:"100000.00",serie:"R. HOSPITAL 01",n_iden_propietario:"20230089630",tipo:"RED",text:"R. HOSPITAL 01-RED"}]),this.dialog},set:function(e){!1===e&&(Object.assign(this.editedItem,{id_paciente:null,id_empleado_prescribe:null,id_atencion:null,cantidad:null,fecha_apertura:"",hora_apertura:"",receta:null,tipo_flujo_contenedor:"RED",contenedores:[]}),Object.assign(this.atencion,{ApellidosNombres:null,IdAtencion:null,Servicio:null}),this.errors=[]),this.$emit("update:dialog",e)}},contenedoresItems:function(){return this.entriesContenedores.map((function(e){var t="".concat(e.serie,"-").concat(e.tipo);return Object.assign({},e,{text:t})}))},contenedoresItemsFilter:function(){var e=this;return this.contenedoresItems.filter((function(t){var i=t.id_tipo_contenedor;return"CILINDRO"===e.editedItem.tipo_flujo_contenedor&&1==i||"CILINDRO"!==e.editedItem.tipo_flujo_contenedor&&1!=i}))}},watch:{"atencion.IdAtencion":{handler:function(e,t){this.editedItem.id_atencion=e}},"atencion.IdPaciente":{handler:function(e,t){this.editedItem.id_paciente=e}},"editedItem.tipo_flujo_contenedor":{handler:function(e,t){var i=this.editedItem.contenedores;"CILINDRO"===e?i=i.filter((function(e){return 1==e.id_tipo_contenedor})):(i.forEach((function(e,t){1==e.id_tipo_contenedor&&i.splice(t,1)})),i=[{id:"1",id_tipo_contenedor:"5",disponibilidad:".14",capacidad:"100000.00",serie:"R. HOSPITAL 01",n_iden_propietario:"20230089630",tipo:"RED",text:"R. HOSPITAL 01-RED"}]),this.editedItem.contenedores=i}}},mounted:function(){this.getPrescriptores(),this.getFlujoConsumo(),this.getContenedores(),this.headers=[{text:"Serie",value:"serie",sortable:!1,width:"22%"},{text:"Tipo",value:"tipo",sortable:!1,width:"26%"},{text:"Capacidad",value:"capacidad",sortable:!1,width:"20%"},{text:"Disponibilidad",value:"disponibilidad",sortable:!1,width:"20%"},{text:"",value:"actions",sortable:!1,width:"12%"}]},methods:{initState:function(){var e=Moment(new Date).format("YYYY-MM-DD HH:mm");this.editedItem.fecha_apertura=e.substr(0,10),this.editedItem.hora_apertura=e.substr(11,17)},getContenedores:function(){var e=this;axios.post("/api/oxigeno/contenedor/select-from-hospital").then((function(t){var i=t.data;e.entriesContenedores=i})).catch((function(e){Toast.fire({icon:"error",title:e.response.data.message})}))},getPrescriptores:function(){var e=this;axios.post("/api/oxigeno/prescriptores-select").then((function(t){var i=t.data;e.entriesPrescriptores=i.resultados})).catch((function(e){Toast.fire({icon:"error",title:e.response.data.message})}))},getFlujoConsumo:function(){var e=this;axios.post("/api/oxigeno/flujo-consumo-select").then((function(t){var i=t.data;e.entriesFlujoConsumo=i.resultados})).catch((function(e){Toast.fire({icon:"error",title:e.response.data.message})}))},save:function(){var e=this,t=this.$store.getters.GET_USER_ID;this.editedItem.id_empleado_apertura=t;var i=[];if(this.editedItem.contenedores.forEach((function(e){i.push(e.id)})),0===this.editedItem.contenedores.length)return this.$store.dispatch("SWAL_MESSAGE",{message:"Debes de seleccionar al menos una fuente de oxigeno"});this.editedItem.id_contenedores=i;var o="UPDATE"===this.actions?"/api/oxigeno/prescripcion/update":"/api/oxigeno/prescripcion/store";axios.post(o,this.editedItem).then((function(t){var i=t.data;"200"==i.status?(Toast.fire({icon:"success",title:i.message}),e.$emit("update:actions","SUCCESS"),e.dialogState=!1):Toast.fire({icon:"error",title:i.message})})).catch((function(t){Toast.fire({icon:"error",title:t.response.data.message}),422==t.response.status&&(e.errors=t.response.data.errors)}))},buscarAtencion:function(){var e=this;this.loading=!0,this.items=[],axios.post("/api/oxigeno/buscar/atenciones",{tipo:"IdAtencion",parametro:this.editedItem.id_atencion,page:1,pagesize:6}).then((function(t){var i=t.data;i.resultado.data.length>0&&(e.atencion=i.resultado.data[0])})).catch((function(e){e.response?e.response.status:e.request})).finally((function(){e.loading=!1}))},addContenedores:function(){var e=this;if(null!=this.contenedorSelected){-1===this.editedItem.contenedores.findIndex((function(t){return t.id===e.contenedorSelected.id}))?(this.editedItem.contenedores.push(this.contenedorSelected),this.contenedorSelected=null):window.alert("Contendor ya registrado")}else window.alert("Seleccione primero un contenedor")},removeContenedor:function(e){var t;-1!=(t=this.editedItem.contenedores.findIndex((function(t){return t.id===e.id})))&&this.editedItem.contenedores.splice(t,1)}}},n=(i("JgPE"),i("KHd+")),a=Object(n.a)(o,(function(){var e=this,t=e._self._c;return t("v-dialog",{attrs:{"max-width":"45rem"},model:{value:e.dialogState,callback:function(t){e.dialogState=t},expression:"dialogState"}},[t("v-card",[t("v-card-title",[t("span",{staticClass:"headline"},[e._v(e._s(e.formTitle))])]),e._v(" "),t("v-card-text",[t("v-row",[t("v-col",{staticClass:"py-1 px-1",attrs:{cols:"auto"}},[t("v-text-field",{staticStyle:{width:"10rem !important"},attrs:{type:"number",min:"0",label:"N° Cuenta","append-outer-icon":"mdi-magnify","error-messages":e.errors.id_atencion,disabled:"UPDATE"===e.actions},on:{keyup:function(t){return!t.type.indexOf("key")&&e._k(t.keyCode,"enter",13,t.key,"Enter")?null:e.buscarAtencion()},"click:append-outer":function(t){e.dialogoBusquedaPac=!0}},model:{value:e.editedItem.id_atencion,callback:function(t){e.$set(e.editedItem,"id_atencion",t)},expression:"editedItem.id_atencion"}})],1),e._v(" "),t("v-col",{staticClass:"py-1 pr-1",attrs:{cols:"auto"}},[t("v-text-field",{attrs:{type:"date",placeholder:"día/mes/año",label:e.dateLabel},model:{value:e.editedItem.fecha_apertura,callback:function(t){e.$set(e.editedItem,"fecha_apertura",t)},expression:"editedItem.fecha_apertura"}})],1),e._v(" "),t("v-col",{staticClass:"py-1",attrs:{cols:"auto"}},[t("v-text-field",{staticStyle:{width:"6rem !important"},attrs:{type:"time",label:e.timeLabel,"error-messages":e.errors.hora_apertura},model:{value:e.editedItem.hora_apertura,callback:function(t){e.$set(e.editedItem,"hora_apertura",t)},expression:"editedItem.hora_apertura"}})],1),e._v(" "),t("v-col",{staticClass:"py-1",attrs:{cols:"auto"}},[t("v-autocomplete",{staticStyle:{width:"10rem !important"},attrs:{outlined:"",dense:"",label:"Oxigeno L/min",items:e.entriesFlujoConsumo,"error-messages":e.errors.cantidad,"item-value":"cantidad","item-text":"descripcion",clearable:""},model:{value:e.editedItem.cantidad,callback:function(t){e.$set(e.editedItem,"cantidad",t)},expression:"editedItem.cantidad"}})],1)],1),e._v(" "),t("v-row",[t("v-col",{staticClass:"py-1 px-1",attrs:{cols:"auto"}},[t("v-text-field",{staticStyle:{width:"17rem !important"},attrs:{dense:"",value:e.atencion.ApellidosNombres,label:"Paciente","error-messages":e.errors.id_paciente,disabled:"UPDATE"===e.actions}})],1),e._v(" "),t("v-col",{staticClass:"py-1",attrs:{cols:"auto"}},[t("v-text-field",{attrs:{dense:"",value:e.atencion.Servicio,placeholder:"Servicio",label:"Servicio",disabled:"UPDATE"===e.actions}})],1)],1),e._v(" "),t("v-row",[t("v-col",{staticClass:"py-1 px-1",attrs:{cols:"6"}},[t("v-autocomplete",{staticClass:"form-control",attrs:{dense:"",solo:"",label:"Seleccione el prescriptor",items:e.entriesPrescriptores,"error-messages":e.errors.id_empleado_prescribe,"item-value":"IdEmpleado","item-text":"ApellidosNombres",clearable:""},model:{value:e.editedItem.id_empleado_prescribe,callback:function(t){e.$set(e.editedItem,"id_empleado_prescribe",t)},expression:"editedItem.id_empleado_prescribe"}})],1),e._v(" "),t("v-col",{staticClass:"py-1 px-1",attrs:{cols:"6"}},[t("v-text-field",{staticStyle:{width:"15rem !important"},attrs:{dense:"",solo:"",label:"N° Receta","error-messages":e.errors.receta},model:{value:e.editedItem.receta,callback:function(t){e.$set(e.editedItem,"receta",t)},expression:"editedItem.receta"}})],1)],1),e._v(" "),t("v-divider"),e._v(" "),t("fieldset",{staticClass:"mb-1"},[t("legend",{staticStyle:{"font-size":"11px !important"}},[e._v("FUENTE DE OXIGENO")]),e._v(" "),t("v-row",[t("v-col",{staticClass:"py-1 px-1",attrs:{cols:"auto"}},[t("v-select",{staticStyle:{width:"15rem !important"},attrs:{outlined:"",dense:"","hide-details":"",label:"Tipo Fuente",items:e.entriesTiposFlujoContenedor,"error-messages":e.errors.tipo_flujo_contenedor,"item-value":"value","item-text":"value"},model:{value:e.editedItem.tipo_flujo_contenedor,callback:function(t){e.$set(e.editedItem,"tipo_flujo_contenedor",t)},expression:"editedItem.tipo_flujo_contenedor"}})],1),e._v(" "),t("v-col",{staticClass:"py-1 px-1",attrs:{cols:"auto"}},[t("v-autocomplete",{staticStyle:{width:"15rem !important"},attrs:{outlined:"",dense:"","hide-details":"",label:"Contenedor",items:e.contenedoresItemsFilter,disabled:"RED"===e.editedItem.tipo_flujo_contenedor,"append-outer-icon":"mdi-plus-circle-outline","return-object":""},on:{"click:append-outer":function(t){return e.addContenedores()}},model:{value:e.contenedorSelected,callback:function(t){e.contenedorSelected=t},expression:"contenedorSelected"}})],1)],1),e._v(" "),t("v-row",[t("v-col",{staticClass:"py-1 px-1",attrs:{cols:"12"}},[t("v-data-table",{attrs:{headers:e.headers,"no-data-text":"No se ha seleccionado ninguna fuente de oxigeno","full-width":"",dense:"",items:e.editedItem.contenedores,"footer-props":{"items-per-page-options":[5]},"items-per-page":5},scopedSlots:e._u([{key:"item.actions",fn:function(i){var o=i.item;return[t("v-btn",{attrs:{icon:"",disabled:"RED"===e.editedItem.tipo_flujo_contenedor},on:{click:function(t){return e.removeContenedor(o)}}},[t("v-icon",{attrs:{color:"error"}},[e._v("mdi-minus-circle-outline")])],1)]}}])})],1)],1)],1),e._v(" "),t("modal-atenciones-red",{attrs:{showModal:e.dialogoBusquedaPac,return:e.atencion},on:{"update:showModal":function(t){e.dialogoBusquedaPac=t},"update:show-modal":function(t){e.dialogoBusquedaPac=t},"update:return":function(t){e.atencion=t}}})],1),e._v(" "),t("v-card-actions",[t("v-spacer"),e._v(" "),t("v-btn",{attrs:{color:"error"},on:{click:function(t){e.dialogState=!1}}},[e._v("CANCELAR")]),e._v(" "),t("v-btn",{attrs:{color:"primary"},on:{click:function(t){return e.save()}}},[e._v("GUARDAR")])],1)],1)],1)}),[],!1,null,"8554f184",null);t.default=a.exports},JgPE:function(e,t,i){"use strict";i("Sl3v")},L1uc:function(e,t,i){(e.exports=i("I1BE")(!1)).push([e.i,".input-x-small[data-v-8554f184]{width:10rem!important}.input-x-small[data-v-8554f184],.span-x-small[data-v-8554f184]{height:1.5rem!important;font-size:.8rem!important}.span-x-small[data-v-8554f184]{width:7rem!important}.width-input-x-small[data-v-8554f184]{width:10rem!important;font-size:.8rem!important}.height-input-x-small[data-v-8554f184]{height:1.5rem!important;font-size:.8rem!important}#btn-x-small[data-v-8554f184]{width:1.5rem;height:1.5rem}fieldset[data-v-8554f184]{display:block;margin-inline-start:2px!important;margin-inline-end:2px!important;padding-block-start:.35em!important;padding-inline-start:.75em!important;padding-inline-end:.75em!important;padding-block-end:.625em!important;min-inline-size:-moz-min-content!important;min-inline-size:min-content!important;border:1px groove threedface!important;-o-border-image:initial!important;border-image:initial!important;width:100%;height:100%}legend[data-v-8554f184]{font-size:14px;display:block!important;padding-inline-start:2px!important;padding-inline-end:2px!important;border:initial none!important;border-color:initial!important;-o-border-image:initial!important;border-image:initial!important}",""])},Sl3v:function(e,t,i){var o=i("L1uc");"string"==typeof o&&(o=[[e.i,o,""]]);var n={hmr:!0,transform:void 0,insertInto:void 0};i("aET+")(o,n);o.locals&&(e.exports=o.locals)}}]);
>>>>>>> 5d152d22012246db08ce744145c08cabc69ace55
