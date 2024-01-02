(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[7],{

<<<<<<< HEAD
/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=script&lang=js&":
/*!*********************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=script&lang=js& ***!
  \*********************************************************************************************************************************************************************************************/
=======
/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionForm.vue?vue&type=script&lang=js&":
/*!*****************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/views/oxigeno/produccion/PrescripcionForm.vue?vue&type=script&lang=js& ***!
  \*****************************************************************************************************************************************************************************************/
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1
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
      return __webpack_require__.e(/*! import() */ 12).then(__webpack_require__.bind(null, /*! ./ModalAtencionesRed */ "./resources/js/views/oxigeno/produccion/ModalAtencionesRed.vue"));
    }
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1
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
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1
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
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1
    };
  },
  computed: {
    formTitle: function formTitle() {
<<<<<<< HEAD
      return this.actions === "CREATE" ? "Formulario Contabilizar Producción" : "Formulario Actualizar Consumo";
=======
      return this.actions === "CREATE" ? "Formulario Nueva Prescripción" : "Formulario Actualizar Consumo";
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1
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

>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1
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
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1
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
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1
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
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1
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
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1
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
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1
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
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1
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
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1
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
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1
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
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1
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
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1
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
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1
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
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {

exports = module.exports = __webpack_require__(/*! ../../../../../node_modules/css-loader/lib/css-base.js */ "./node_modules/css-loader/lib/css-base.js")(false);
// imports


// module
<<<<<<< HEAD
exports.push([module.i, "\n.input-x-small[data-v-1d44bc4e] {\r\n  height: 1.5rem !important;\r\n  width: 10rem !important;\r\n  font-size: 0.8rem !important;\n}\n.span-x-small[data-v-1d44bc4e] {\r\n  height: 1.5rem !important;\r\n  width: 7rem !important;\r\n  font-size: 0.8rem !important;\n}\n.width-input-x-small[data-v-1d44bc4e] {\r\n  width: 10rem !important;\r\n  font-size: 0.8rem !important;\n}\n.height-input-x-small[data-v-1d44bc4e] {\r\n  height: 1.5rem !important;\r\n  font-size: 0.8rem !important;\n}\n#btn-x-small[data-v-1d44bc4e] {\r\n  width: 1.5rem;\r\n  height: 1.5rem;\n}\r\n", ""]);
=======
exports.push([module.i, "\n.input-x-small[data-v-2fda39d5] {\r\n  height: 1.5rem !important;\r\n  width: 10rem !important;\r\n  font-size: 0.8rem !important;\n}\n.span-x-small[data-v-2fda39d5] {\r\n  height: 1.5rem !important;\r\n  width: 7rem !important;\r\n  font-size: 0.8rem !important;\n}\n.width-input-x-small[data-v-2fda39d5] {\r\n  width: 10rem !important;\r\n  font-size: 0.8rem !important;\n}\n.height-input-x-small[data-v-2fda39d5] {\r\n  height: 1.5rem !important;\r\n  font-size: 0.8rem !important;\n}\n#btn-x-small[data-v-2fda39d5] {\r\n  width: 1.5rem;\r\n  height: 1.5rem;\n}\nfieldset[data-v-2fda39d5] {\r\n  display: block;\r\n  margin-inline-start: 2px !important;\r\n  margin-inline-end: 2px !important;\r\n  padding-block-start: 0.35em !important;\r\n  padding-inline-start: 0.75em !important;\r\n  padding-inline-end: 0.75em !important;\r\n  padding-block-end: 0.625em !important;\r\n  min-inline-size: -moz-min-content !important;\r\n  min-inline-size: min-content !important;\r\n  border-width: 1px !important;\r\n  border-style: groove !important;\r\n  border-color: threedface !important;\r\n  -o-border-image: initial !important;\r\n     border-image: initial !important;\r\n  width: 100%;\r\n  height: 100%;\n}\nlegend[data-v-2fda39d5] {\r\n  font-size: 14px;\r\n  display: block !important;\r\n  padding-inline-start: 2px !important;\r\n  padding-inline-end: 2px !important;\r\n  border-width: initial !important;\r\n  border-style: none !important;\r\n  border-color: initial !important;\r\n  -o-border-image: initial !important;\r\n     border-image: initial !important;\n}\r\n", ""]);
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1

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
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {


<<<<<<< HEAD
var content = __webpack_require__(/*! !../../../../../node_modules/css-loader??ref--6-1!../../../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../../../node_modules/postcss-loader/src??ref--6-2!../../../../../node_modules/vue-loader/lib??vue-loader-options!./ContabilizarProdForm.vue?vue&type=style&index=0&id=1d44bc4e&scoped=true&lang=css& */ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue?vue&type=style&index=0&id=1d44bc4e&scoped=true&lang=css&");
=======
var content = __webpack_require__(/*! !../../../../../node_modules/css-loader??ref--6-1!../../../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../../../node_modules/postcss-loader/src??ref--6-2!../../../../../node_modules/vue-loader/lib??vue-loader-options!./PrescripcionForm.vue?vue&type=style&index=0&id=2fda39d5&scoped=true&lang=css& */ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/views/oxigeno/produccion/PrescripcionForm.vue?vue&type=style&index=0&id=2fda39d5&scoped=true&lang=css&");
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1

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
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1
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
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1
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
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1
  null
  
)

/* hot reload */
if (false) { var api; }
<<<<<<< HEAD
component.options.__file = "resources/js/views/oxigeno/produccion/ContabilizarProdForm.vue"
=======
component.options.__file = "resources/js/views/oxigeno/produccion/PrescripcionForm.vue"
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1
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
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1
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
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1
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
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1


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
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1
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
>>>>>>> 827e13331272835a4e6e27ea33ab240c74ba6ea1



/***/ })

}]);