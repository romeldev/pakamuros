(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[0],{

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/DialogPassChange.vue?vue&type=script&lang=js&":
/*!***************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/DialogPassChange.vue?vue&type=script&lang=js& ***!
  \***************************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  props: {
    showDialog: {
      type: Boolean,
      "default": false,
      required: true
    },
    "return": {
      type: Boolean,
      "default": false,
      required: true
    }
  },
  data: function data() {
    return {
      valid: false,
      password: "",
      btnLoading: false,
      lockState: true,
      btnDisable: false,
      passwordConfirm: "",
      errors: [],
      passRules: [function (v) {
        return !!v || "No se puede dejar este campo vacio";
      }, function (v) {
        return v.length >= 6 || "Debe de contener más de 6 caracteres";
      }]
    };
  },
  computed: {
    dialogState: {
      get: function get() {
        return this.showDialog;
      },
      set: function set(val) {
        this.password = "";
        this.passwordConfirm = "";
        this.$emit("update:showDialog", val);
      }
    }
  },
  watch: {
    password: function password(val) {
      if (val.length > 6) {
        this.errors = [];
      }
    }
  },
  methods: {
    checkPass: function checkPass(value) {
      if (value != this.password) {
        this.btnDisable = true;
        return "La confirmacion no coincide";
      } else {
        this.btnDisable = false;
        return true;
      }
    },
    save: function save() {
      var _this = this;
      var crsfToken = document.querySelector('meta[name="csrf-token"]').getAttribute("content");
      window.axios.defaults.headers.common["X-CSRF-TOKEN"] = crsfToken;
      this.btnLoading = true;
      axios.post("/acount/update", {
        pass: this.password,
        passConfirm: this.passwordConfirm
      }).then(function (_ref) {
        var data = _ref.data;
        if (data.status === 200) {
          Toast.fire({
            icon: "success",
            title: data.message
          });
          location.reload(true);
          _this.dialogState = false;
        } else {
          Toast.fire({
            icon: "error",
            title: data.message
          });
        }
      })["catch"](function (error) {
        if (error.response.status == 422) {
          Toast.fire({
            icon: "error",
            title: "Los datos ingresados no son validos"
          });
          _this.errors = error.response.data.errors;
        } else {
          Toast.fire({
            icon: "error",
            title: error.response.data.message
          });
        }
      })["finally"](function () {
        _this.btnLoading = false;
      });
    },
    close: function close() {
      this.$emit("update:return", false);
      this.dialogState = false;
    },
    changeIcon: function changeIcon() {
      this.lockState = !this.lockState;
    }
  }
});

/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/layouts/Dashboard.vue?vue&type=script&lang=js&":
/*!*****************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/layouts/Dashboard.vue?vue&type=script&lang=js& ***!
  \*****************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _components_DialogPassChange__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../components/DialogPassChange */ "./resources/js/components/DialogPassChange.vue");
/* harmony import */ var _NavegationDraweLeft_vue__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./NavegationDraweLeft.vue */ "./resources/js/layouts/NavegationDraweLeft.vue");
/* harmony import */ var _config_reports__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ../config/reports */ "./resources/js/config/reports/index.js");
/* harmony import */ var vuex__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! vuex */ "./node_modules/vuex/dist/vuex.esm.js");
function _typeof(o) { "@babel/helpers - typeof"; return _typeof = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function (o) { return typeof o; } : function (o) { return o && "function" == typeof Symbol && o.constructor === Symbol && o !== Symbol.prototype ? "symbol" : typeof o; }, _typeof(o); }
function ownKeys(e, r) { var t = Object.keys(e); if (Object.getOwnPropertySymbols) { var o = Object.getOwnPropertySymbols(e); r && (o = o.filter(function (r) { return Object.getOwnPropertyDescriptor(e, r).enumerable; })), t.push.apply(t, o); } return t; }
function _objectSpread(e) { for (var r = 1; r < arguments.length; r++) { var t = null != arguments[r] ? arguments[r] : {}; r % 2 ? ownKeys(Object(t), !0).forEach(function (r) { _defineProperty(e, r, t[r]); }) : Object.getOwnPropertyDescriptors ? Object.defineProperties(e, Object.getOwnPropertyDescriptors(t)) : ownKeys(Object(t)).forEach(function (r) { Object.defineProperty(e, r, Object.getOwnPropertyDescriptor(t, r)); }); } return e; }
function _defineProperty(obj, key, value) { key = _toPropertyKey(key); if (key in obj) { Object.defineProperty(obj, key, { value: value, enumerable: true, configurable: true, writable: true }); } else { obj[key] = value; } return obj; }
function _toPropertyKey(arg) { var key = _toPrimitive(arg, "string"); return _typeof(key) === "symbol" ? key : String(key); }
function _toPrimitive(input, hint) { if (_typeof(input) !== "object" || input === null) return input; var prim = input[Symbol.toPrimitive]; if (prim !== undefined) { var res = prim.call(input, hint || "default"); if (_typeof(res) !== "object") return res; throw new TypeError("@@toPrimitive must return a primitive value."); } return (hint === "string" ? String : Number)(input); }




/* harmony default export */ __webpack_exports__["default"] = ({
  components: {
    passwordForm: _components_DialogPassChange__WEBPACK_IMPORTED_MODULE_0__["default"],
    navegationDrawerLeft: _NavegationDraweLeft_vue__WEBPACK_IMPORTED_MODULE_1__["default"],
    notifications: notifications,
    NavegationDrawerRight: NavegationDrawerRight
  },
  props: ["user"],
  data: function data() {
    return {
      darkTheme: false,
      clipped: false,
      returnPassForm: false,
      showReports: false,
      showPassForm: false,
      VueEnv: "development",
      LaravelEnv: "local",
      drawer: false,
      fixed: false,
      noAction: false,
      miniVariant: false,
      right: true,
      rightDrawer: false,
      title: "JOEL TORRES FARRO",
      idUser: null,
      ReportGroups: []
    };
  },
  mounted: function mounted() {
    var userEx = this.$store.getters.GET_USER;
    this.title = "".concat(userEx.Nombres, " ").concat(userEx.ApellidoPaterno, " ").concat(userEx.ApellidoMaterno);
    //SET USER AGENT
    var userAgent = this.$store.getters.GET_USER_ID + '|' + this.$store.getters.GET_USER_FULLNAME;
    window.axios.defaults.headers.common['X-User-Agent'] = userAgent;
    //SET USER AGENT
    this.idUser = userEx.IdEmpleado;
    this.title = this.title.toUpperCase();
    this.VueEnv = this.$store.getters.GET_ENV_VUE;
    this.LaravelEnv = this.$store.getters.GET_ENV_LARAVEL;
    this.ReportGroups = _config_reports__WEBPACK_IMPORTED_MODULE_2__["reportOptions"];
    this.$store.commit('SET_ZOOM', this.zoom);
    this.startSocket();

    // let pulling = this.$store.state.system?.config?.PrinterPulling || 600000
    // this.$store.dispatch('printer/fetchConnections')
    // setInterval(() => {
    //     this.$store.dispatch('printer/fetchConnections')
    // }, pulling)
  },

  computed: _objectSpread({
    themeMessage: function themeMessage() {
      return this.darkTheme === true ? "MODO DIA" : "MODO NOCHE";
    }
  }, Object(vuex__WEBPACK_IMPORTED_MODULE_3__["mapState"])({
    zoom: function zoom(state) {
      return state.config.zoom;
    }
  })),
  beforeDestroy: function beforeDestroy() {
    this.finishSocket();
  },
  methods: {
    startSocket: function startSocket() {
      var _this = this;
      Echo["private"]('auth').listen('.watch-printers', function (e) {
        var data = e.payload;
        _this.$store.commit('printer/SET_CONNECTIONS', data);
      });
    },
    finishSocket: function finishSocket() {
      Echo.leave("auth");
    },
    changeTheme: function changeTheme() {
      this.$vuetify.theme.dark = !this.darkTheme;
      this.darkTheme = !this.darkTheme;
    },
    update: function update() {
      var _this2 = this;
      axios.get("/cache/clear").then(function (response) {})["finally"](function () {
        _this2.$router.replace({
          query: null
        });
        window.location.href = window.location.href;
      });
    },
    logout: function logout() {
      var crsfToken = document.querySelector('meta[name="csrf-token"]').getAttribute("content");
      window.axios.defaults.headers.common["X-CSRF-TOKEN"] = crsfToken;
      axios.post("/logout").then(function (response) {
        window.location.href = window.location.href;
      })["catch"](function (error) {
        console.log(error.config);
      });
    }
  }
});

/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/layouts/NavegationDraweLeft.vue?vue&type=script&lang=js&":
/*!***************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/layouts/NavegationDraweLeft.vue?vue&type=script&lang=js& ***!
  \***************************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _config_groups__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../config/groups */ "./resources/js/config/groups/index.js");

/* harmony default export */ __webpack_exports__["default"] = ({
  props: ["drawer", "miniVariant", "clipped", "noAction"],
  computed: {
    drawerLeft: {
      get: function get() {
        return this.drawer;
      },
      set: function set(val) {
        this.$emit("update:drawer", val);
      }
    },
    _grupos: function _grupos() {
      var _this = this;
      return (_config_groups__WEBPACK_IMPORTED_MODULE_0__["groupsLeft"] || []).map(function (grupo) {
        grupo.items = grupo.items.filter(function (item) {
          return _this.barItem(item.clave);
        });
        return grupo;
      });
    }
  }
});

/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/DialogPassChange.vue?vue&type=template&id=58394f18&":
/*!*************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/DialogPassChange.vue?vue&type=template&id=58394f18& ***!
  \*************************************************************************************************************************************************************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "render", function() { return render; });
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return staticRenderFns; });
var render = function render() {
  var _vm = this,
    _c = _vm._self._c;
  return _c("div", {
    staticClass: "text-center"
  }, [_c("v-dialog", {
    attrs: {
      width: "500"
    },
    model: {
      value: _vm.dialogState,
      callback: function callback($$v) {
        _vm.dialogState = $$v;
      },
      expression: "dialogState"
    }
  }, [_c("v-card", [_c("v-card-title", [_vm._v(" Cambiar contraseña ")]), _vm._v(" "), _c("v-card-text", [_c("v-form", {
    model: {
      value: _vm.valid,
      callback: function callback($$v) {
        _vm.valid = $$v;
      },
      expression: "valid"
    }
  }, [_c("v-container", [_c("v-row", [_c("v-col", {
    attrs: {
      cols: "12"
    }
  }, [_c("v-text-field", {
    attrs: {
      rules: _vm.passRules,
      "error-messages": _vm.errors.pass,
      "append-outer-icon": _vm.lockState ? "mdi-eye-off" : "mdi-eye",
      type: _vm.lockState ? "password" : "text",
      label: "Nueva contraseña",
      required: ""
    },
    on: {
      "click:append-outer": _vm.changeIcon
    },
    model: {
      value: _vm.password,
      callback: function callback($$v) {
        _vm.password = $$v;
      },
      expression: "password"
    }
  })], 1), _vm._v(" "), _c("v-col", {
    attrs: {
      cols: "12"
    }
  }, [_c("v-text-field", {
    attrs: {
      "error-messages": _vm.errors.passConfirm,
      "append-outer-icon": _vm.lockState ? "mdi-eye-off" : "mdi-eye",
      rules: [_vm.checkPass],
      type: _vm.lockState ? "password" : "text",
      label: "Repetir contraseña",
      required: ""
    },
    on: {
      "click:append-outer": _vm.changeIcon
    },
    model: {
      value: _vm.passwordConfirm,
      callback: function callback($$v) {
        _vm.passwordConfirm = $$v;
      },
      expression: "passwordConfirm"
    }
  })], 1)], 1)], 1)], 1)], 1), _vm._v(" "), _c("v-card-actions", {
    staticClass: "d-flex justify-space-between"
  }, [_c("v-btn", {
    staticClass: "m-2",
    attrs: {
      outlined: "",
      color: "red"
    },
    on: {
      click: _vm.close
    }
  }, [_vm._v(" Cancelar ")]), _vm._v(" "), _c("v-btn", {
    staticClass: "m-2",
    attrs: {
      color: "primary",
      disabled: _vm.btnDisable,
      loading: _vm.btnLoading
    },
    on: {
      click: _vm.save
    }
  }, [_vm._v("\n          Guardar cambios\n        ")])], 1)], 1)], 1)], 1);
};
var staticRenderFns = [];
render._withStripped = true;


/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/layouts/Dashboard.vue?vue&type=template&id=533aa8e0&scoped=true&":
/*!***************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/layouts/Dashboard.vue?vue&type=template&id=533aa8e0&scoped=true& ***!
  \***************************************************************************************************************************************************************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "render", function() { return render; });
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return staticRenderFns; });
var render = function render() {
  var _vm = this,
    _c = _vm._self._c;
  return _c("v-app", {
    attrs: {
      dark: ""
    }
  }, [_c("navegation-drawer-left", {
    attrs: {
      drawer: _vm.drawer,
      clipped: _vm.clipped,
      miniVariant: _vm.miniVariant,
      noAction: _vm.noAction
    },
    on: {
      "update:drawer": function updateDrawer($event) {
        _vm.drawer = $event;
      },
      "update:clipped": function updateClipped($event) {
        _vm.clipped = $event;
      },
      "update:miniVariant": function updateMiniVariant($event) {
        _vm.miniVariant = $event;
      },
      "update:mini-variant": function updateMiniVariant($event) {
        _vm.miniVariant = $event;
      },
      "update:noAction": function updateNoAction($event) {
        _vm.noAction = $event;
      },
      "update:no-action": function updateNoAction($event) {
        _vm.noAction = $event;
      }
    }
  }), _vm._v(" "), _c("v-app-bar", {
    attrs: {
      "clipped-left": _vm.clipped,
      fixed: "",
      app: ""
    }
  }, [_c("v-app-bar-nav-icon", {
    on: {
      click: function click($event) {
        $event.stopPropagation();
        _vm.drawer = !_vm.drawer;
      }
    }
  }), _vm._v(" "), _c("v-btn", {
    attrs: {
      icon: ""
    },
    on: {
      click: function click($event) {
        return _vm.$router.push({
          name: "home.logs"
        });
      }
    }
  }, [_c("v-icon", [_vm._v("mdi-home")])], 1), _vm._v(" "), _c("v-toolbar-title", [_c("v-menu", {
    attrs: {
      bottom: "",
      "offset-y": ""
    },
    scopedSlots: _vm._u([{
      key: "activator",
      fn: function fn(_ref) {
        var on = _ref.on,
          attrs = _ref.attrs;
        return [_c("v-btn", _vm._g(_vm._b({
          staticClass: "ma-2",
          attrs: {
            text: ""
          }
        }, "v-btn", attrs, false), on), [_c("v-icon", {
          attrs: {
            left: "",
            dark: ""
          }
        }, [_vm._v("mdi-account-circle-outline\n                          ")]), _vm._v("\n                          " + _vm._s(_vm.title) + "\n                          "), _c("v-icon", {
          attrs: {
            right: "",
            dark: ""
          }
        }, [_vm._v(" mdi-arrow-down-drop-circle-outline ")])], 1)];
      }
    }])
  }, [_vm._v(" "), _c("v-list", [_c("v-list-item", {
    on: {
      click: function click($event) {
        _vm.showPassForm = true;
      }
    }
  }, [_c("v-list-item-action", [_c("v-icon", {
    attrs: {
      light: ""
    }
  }, [_vm._v("mdi-shield-lock-outline")])], 1), _vm._v(" "), _c("v-list-item-title", [_vm._v("Cambiar clave web")])], 1), _vm._v(" "), _c("v-list-item", {
    on: {
      click: function click($event) {
        return _vm.$router.push({
          name: "home.logs"
        });
      }
    }
  }, [_c("v-list-item-action", [_c("v-icon", {
    attrs: {
      light: ""
    }
  }, [_vm._v("mdi-fingerprint")])], 1), _vm._v(" "), _c("v-list-item-title", [_vm._v("Registro de actividades")])], 1), _vm._v(" "), _c("v-list-item", {
    on: {
      click: _vm.logout
    }
  }, [_c("v-list-item-action", [_c("v-icon", {
    attrs: {
      light: ""
    }
  }, [_vm._v("mdi-power-standby")])], 1), _vm._v(" "), _c("v-list-item-title", [_vm._v("Cerrar sesión")])], 1)], 1)], 1), _vm._v(" "), _c("v-menu", {
    attrs: {
      bottom: "",
      "offset-y": "",
      value: _vm.showReports
    },
    scopedSlots: _vm._u([{
      key: "activator",
      fn: function fn(_ref2) {
        var on = _ref2.on,
          attrs = _ref2.attrs;
        return [_c("v-btn", _vm._g(_vm._b({
          staticClass: "ma-2",
          attrs: {
            text: ""
          },
          on: {
            click: function click($event) {
              _vm.showReports = true;
            }
          }
        }, "v-btn", attrs, false), on), [_c("v-icon", {
          attrs: {
            left: "",
            dark: ""
          }
        }, [_vm._v("mdi-file-document")]), _vm._v("\n                          REPORTES\n                          "), _c("v-icon", {
          attrs: {
            right: "",
            dark: ""
          }
        }, [_vm._v(" mdi-arrow-down-drop-circle-outline ")])], 1)];
      }
    }])
  }, [_vm._v(" "), _c("v-list", {
    staticClass: "py-0"
  }, _vm._l(_vm.ReportGroups, function (grupo, i) {
    return _vm.$canReportGroup(grupo.clave) ? _c("v-menu", {
      key: i,
      attrs: {
        top: "",
        "offset-x": "",
        "open-on-hover": ""
      },
      scopedSlots: _vm._u([{
        key: "activator",
        fn: function fn(_ref3) {
          var on = _ref3.on,
            attrs = _ref3.attrs;
          return [_c("v-list-item", _vm._g(_vm._b({
            attrs: {
              link: ""
            }
          }, "v-list-item", attrs, false), on), [_c("v-list-item-title", [_c("v-icon", {
            attrs: {
              light: "",
              color: grupo.color
            }
          }, [_vm._v(_vm._s(grupo.icon))]), _vm._v("\n                                      " + _vm._s(grupo.title) + "\n                                  ")], 1)], 1)];
        }
      }], null, true)
    }, [_vm._v(" "), _c("v-list", {
      staticClass: "py-0",
      attrs: {
        dense: ""
      }
    }, _vm._l(grupo.items, function (item, j) {
      return _vm.canReportItem(item.clave) ? _c("v-list-item", {
        key: j,
        attrs: {
          to: item.to,
          link: "",
          router: "",
          exact: ""
        },
        on: {
          click: function click($event) {
            _vm.showReports = false;
          }
        }
      }, [_c("v-list-item-action", [_c("v-icon", [_vm._v(_vm._s(item.icon))])], 1), _vm._v(" "), _c("v-list-item-content", [_c("v-list-item-title", [_c("div", {
        staticClass: "text-wrap",
        staticStyle: {
          width: "6rem"
        }
      }, [_vm._v("\n                                              " + _vm._s(item.title) + "\n                                          ")])])], 1)], 1) : _vm._e();
    }), 1)], 1) : _vm._e();
  }), 1)], 1)], 1), _vm._v(" "), _c("v-spacer"), _vm._v(" "), (_vm.VueEnv === "development" ? true : false) ? _c("v-chip", {
    staticClass: "ma-2",
    attrs: {
      color: "#3FB27F",
      outlined: ""
    }
  }, [_c("v-icon", {
    attrs: {
      left: ""
    }
  }, [_vm._v(" mdi-vuejs")]), _vm._v("\n              Dev\n          ")], 1) : _vm._e(), _vm._v(" "), (_vm.LaravelEnv === "local" ? true : false) ? _c("v-chip", {
    staticClass: "ma-2",
    attrs: {
      color: "#FF2D20",
      outlined: ""
    }
  }, [_c("v-icon", {
    attrs: {
      left: ""
    }
  }, [_vm._v(" mdi-laravel")]), _vm._v("\n              Dev\n          ")], 1) : _vm._e(), _vm._v(" "), _c("ConsultaFiliacionSis", {
    ref: "ConsultaFiliacion",
    attrs: {
      "show-open-btn": false,
      "hide-button-accept": ""
    }
  }), _vm._v(" "), _c("v-btn", {
    attrs: {
      icon: ""
    }
  }, [_c("v-avatar", {
    attrs: {
      color: "#00609A",
      size: "38"
    },
    on: {
      click: function click($event) {
        return _vm.$refs.ConsultaFiliacion.open();
      }
    }
  }, [_c("span", {
    staticClass: "white--text"
  }, [_c("b", [_vm._v("SIS")])])])], 1), _vm._v(" "), _c("notifications"), _vm._v(" "), _c("v-btn", {
    attrs: {
      fab: "",
      dark: "",
      outlined: "",
      title: "Actualizar",
      small: "",
      color: "primary"
    },
    on: {
      click: _vm.update
    }
  }, [_c("v-icon", [_vm._v("mdi-refresh")])], 1), _vm._v(" "), _c("v-btn", {
    attrs: {
      icon: ""
    },
    on: {
      click: function click($event) {
        $event.stopPropagation();
        _vm.rightDrawer = !_vm.rightDrawer;
      }
    }
  }, [_c("v-icon", [_vm._v("mdi-cog")])], 1)], 1), _vm._v(" "), _c("v-main", [_c("div", [_c("transition", {
    attrs: {
      mode: "out-in"
    }
  }, [_c("router-view")], 1)], 1), _vm._v(" "), _c("v-footer", {
    attrs: {
      padless: ""
    }
  }, [_c("v-card", {
    staticClass: "flex",
    attrs: {
      flat: "",
      tile: ""
    }
  }, [_c("v-card-title", {
    staticClass: "light"
  }, [_c("v-spacer"), _vm._v(" "), _c("v-spacer"), _vm._v(" "), _c("v-spacer"), _vm._v(" "), _c("v-row", {
    staticClass: "fill-height ma-0 justify-end"
  }, [_c("v-col", {
    attrs: {
      cols: "6",
      sm: "4"
    }
  }, [_c("v-img", {
    attrs: {
      src: "/img/BuenasPracticasServir.png",
      width: "300"
    }
  })], 1), _vm._v(" "), _c("v-col", {
    attrs: {
      cols: "6",
      sm: "4"
    }
  }, [_c("v-img", {
    attrs: {
      src: "/img/PcmLogo.png",
      width: "300"
    }
  })], 1)], 1)], 1), _vm._v(" "), _c("v-card-text", {
    staticClass: "py-2 gray--text text-right"
  }, [_vm._v("\n              " + _vm._s(new Date().getFullYear()) + " — "), _c("strong", [_vm._v("Pakamuros Soft")])])], 1)], 1)], 1), _vm._v(" "), _c("navegation-drawer-right", {
    attrs: {
      id: "custom-nav-right",
      right: _vm.right,
      rightDrawer: _vm.rightDrawer
    },
    on: {
      "update:right": function updateRight($event) {
        _vm.right = $event;
      },
      "update:rightDrawer": function updateRightDrawer($event) {
        _vm.rightDrawer = $event;
      },
      "update:right-drawer": function updateRightDrawer($event) {
        _vm.rightDrawer = $event;
      }
    }
  }), _vm._v(" "), _c("password-form", {
    attrs: {
      showDialog: _vm.showPassForm,
      "return": _vm.returnPassForm
    },
    on: {
      "update:showDialog": function updateShowDialog($event) {
        _vm.showPassForm = $event;
      },
      "update:show-dialog": function updateShowDialog($event) {
        _vm.showPassForm = $event;
      },
      "update:return": function updateReturn($event) {
        _vm.returnPassForm = $event;
      }
    }
  })], 1);
};
var staticRenderFns = [];
render._withStripped = true;


/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/layouts/NavegationDraweLeft.vue?vue&type=template&id=3a6d5138&scoped=true&":
/*!*************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/layouts/NavegationDraweLeft.vue?vue&type=template&id=3a6d5138&scoped=true& ***!
  \*************************************************************************************************************************************************************************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "render", function() { return render; });
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return staticRenderFns; });
var render = function render() {
  var _vm = this,
    _c = _vm._self._c;
  return _c("v-navigation-drawer", {
    staticStyle: {
      height: "calc(100%) !important"
    },
    attrs: {
      "mini-variant": _vm.miniVariant,
      clipped: _vm.clipped,
      fixed: "",
      app: ""
    },
    model: {
      value: _vm.drawerLeft,
      callback: function callback($$v) {
        _vm.drawerLeft = $$v;
      },
      expression: "drawerLeft"
    }
  }, [_c("v-list", _vm._l(_vm._grupos, function (grupo, i) {
    return grupo.items.length > 0 && _vm.barGroup(grupo.clave) ? _c("v-list-group", {
      key: i,
      attrs: {
        value: false,
        "no-action": _vm.noAction
      },
      scopedSlots: _vm._u([{
        key: "prependIcon",
        fn: function fn() {
          return [_c("VueIcon", {
            attrs: {
              icon: grupo.icon
            }
          })];
        },
        proxy: true
      }, {
        key: "activator",
        fn: function fn() {
          return [_c("v-list-item-content", [_c("v-list-item-title", [_c("div", {
            staticClass: "text-wrap"
          }, [_vm._v("\n                            " + _vm._s(grupo.title) + "\n                        ")])])], 1)];
        },
        proxy: true
      }], null, true)
    }, [_vm._v(" "), _vm._v(" "), _vm._l(grupo.items, function (item, j) {
      return _vm.barItem(item.clave) ? _c("v-list-item", {
        key: j,
        staticClass: "ml-3",
        attrs: {
          to: item.to,
          router: "",
          exact: ""
        }
      }, [_c("v-list-item-action", [_c("VueIcon", {
        attrs: {
          icon: item.icon
        }
      })], 1), _vm._v(" "), _c("v-list-item-content", [_c("v-list-item-title", [_c("div", {
        staticClass: "text-wrap",
        staticStyle: {
          width: "6rem"
        }
      }, [_vm._v("\n                            " + _vm._s(item.title) + "\n                        ")])])], 1)], 1) : _vm._e();
    })], 2) : _vm._e();
  }), 1)], 1);
};
var staticRenderFns = [];
render._withStripped = true;


/***/ }),

/***/ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/layouts/Dashboard.vue?vue&type=style&index=0&id=533aa8e0&scoped=true&lang=css&":
/*!************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/css-loader??ref--6-1!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src??ref--6-2!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/layouts/Dashboard.vue?vue&type=style&index=0&id=533aa8e0&scoped=true&lang=css& ***!
  \************************************************************************************************************************************************************************************************************************************************************************************************/
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {

exports = module.exports = __webpack_require__(/*! ../../../node_modules/css-loader/lib/css-base.js */ "./node_modules/css-loader/lib/css-base.js")(false);
// imports


// module
exports.push([module.i, "\n.v-enter-active[data-v-533aa8e0],\r\n.v-leave-active[data-v-533aa8e0] {\r\n    transition: opacity 0.3s;\n}\n.v-enter[data-v-533aa8e0],\r\n.v-leave-to[data-v-533aa8e0]\r\n\r\n/* .fade-leave-active below version 2.1.8 */\r\n    {\r\n    opacity: 0;\n}\r\n", ""]);

// exports


/***/ }),

/***/ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/layouts/NavegationDraweLeft.vue?vue&type=style&index=0&id=3a6d5138&scoped=true&lang=css&":
/*!**********************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/css-loader??ref--6-1!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src??ref--6-2!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/layouts/NavegationDraweLeft.vue?vue&type=style&index=0&id=3a6d5138&scoped=true&lang=css& ***!
  \**********************************************************************************************************************************************************************************************************************************************************************************************************/
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {

exports = module.exports = __webpack_require__(/*! ../../../node_modules/css-loader/lib/css-base.js */ "./node_modules/css-loader/lib/css-base.js")(false);
// imports


// module
exports.push([module.i, "\r\n/* .v-list-item {\r\n    padding: 0px 0px 0px 16px;\r\n}\r\n\r\n.v-application--is-ltr .v-list-item__action:first-child,\r\n.v-application--is-ltr .v-list-item__icon:first-child {\r\n    margin-right: 24px;\r\n}\r\n\r\n.v-application--is-ltr .v-list-item__icon:last-of-type:not(:only-child) {\r\n    margin-left: 0px;\r\n} */\r\n", ""]);

// exports


/***/ }),

/***/ "./node_modules/style-loader/index.js!./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/layouts/Dashboard.vue?vue&type=style&index=0&id=533aa8e0&scoped=true&lang=css&":
/*!****************************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/style-loader!./node_modules/css-loader??ref--6-1!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src??ref--6-2!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/layouts/Dashboard.vue?vue&type=style&index=0&id=533aa8e0&scoped=true&lang=css& ***!
  \****************************************************************************************************************************************************************************************************************************************************************************************************************************/
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {


var content = __webpack_require__(/*! !../../../node_modules/css-loader??ref--6-1!../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../node_modules/postcss-loader/src??ref--6-2!../../../node_modules/vue-loader/lib??vue-loader-options!./Dashboard.vue?vue&type=style&index=0&id=533aa8e0&scoped=true&lang=css& */ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/layouts/Dashboard.vue?vue&type=style&index=0&id=533aa8e0&scoped=true&lang=css&");

if(typeof content === 'string') content = [[module.i, content, '']];

var transform;
var insertInto;



var options = {"hmr":true}

options.transform = transform
options.insertInto = undefined;

var update = __webpack_require__(/*! ../../../node_modules/style-loader/lib/addStyles.js */ "./node_modules/style-loader/lib/addStyles.js")(content, options);

if(content.locals) module.exports = content.locals;

if(false) {}

/***/ }),

/***/ "./node_modules/style-loader/index.js!./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/layouts/NavegationDraweLeft.vue?vue&type=style&index=0&id=3a6d5138&scoped=true&lang=css&":
/*!**************************************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/style-loader!./node_modules/css-loader??ref--6-1!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src??ref--6-2!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/layouts/NavegationDraweLeft.vue?vue&type=style&index=0&id=3a6d5138&scoped=true&lang=css& ***!
  \**************************************************************************************************************************************************************************************************************************************************************************************************************************************/
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {


var content = __webpack_require__(/*! !../../../node_modules/css-loader??ref--6-1!../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../node_modules/postcss-loader/src??ref--6-2!../../../node_modules/vue-loader/lib??vue-loader-options!./NavegationDraweLeft.vue?vue&type=style&index=0&id=3a6d5138&scoped=true&lang=css& */ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/layouts/NavegationDraweLeft.vue?vue&type=style&index=0&id=3a6d5138&scoped=true&lang=css&");

if(typeof content === 'string') content = [[module.i, content, '']];

var transform;
var insertInto;



var options = {"hmr":true}

options.transform = transform
options.insertInto = undefined;

var update = __webpack_require__(/*! ../../../node_modules/style-loader/lib/addStyles.js */ "./node_modules/style-loader/lib/addStyles.js")(content, options);

if(content.locals) module.exports = content.locals;

if(false) {}

/***/ }),

/***/ "./resources/js/components/DialogPassChange.vue":
/*!******************************************************!*\
  !*** ./resources/js/components/DialogPassChange.vue ***!
  \******************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _DialogPassChange_vue_vue_type_template_id_58394f18___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./DialogPassChange.vue?vue&type=template&id=58394f18& */ "./resources/js/components/DialogPassChange.vue?vue&type=template&id=58394f18&");
/* harmony import */ var _DialogPassChange_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./DialogPassChange.vue?vue&type=script&lang=js& */ "./resources/js/components/DialogPassChange.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");





/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__["default"])(
  _DialogPassChange_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _DialogPassChange_vue_vue_type_template_id_58394f18___WEBPACK_IMPORTED_MODULE_0__["render"],
  _DialogPassChange_vue_vue_type_template_id_58394f18___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  null,
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/components/DialogPassChange.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/components/DialogPassChange.vue?vue&type=script&lang=js&":
/*!*******************************************************************************!*\
  !*** ./resources/js/components/DialogPassChange.vue?vue&type=script&lang=js& ***!
  \*******************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_DialogPassChange_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../node_modules/babel-loader/lib??ref--4-0!../../../node_modules/vue-loader/lib??vue-loader-options!./DialogPassChange.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/DialogPassChange.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_DialogPassChange_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/components/DialogPassChange.vue?vue&type=template&id=58394f18&":
/*!*************************************************************************************!*\
  !*** ./resources/js/components/DialogPassChange.vue?vue&type=template&id=58394f18& ***!
  \*************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_DialogPassChange_vue_vue_type_template_id_58394f18___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../node_modules/babel-loader/lib??ref--4-0!../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../node_modules/vue-loader/lib??vue-loader-options!./DialogPassChange.vue?vue&type=template&id=58394f18& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/DialogPassChange.vue?vue&type=template&id=58394f18&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_DialogPassChange_vue_vue_type_template_id_58394f18___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_DialogPassChange_vue_vue_type_template_id_58394f18___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ }),

/***/ "./resources/js/config/groups/index.js":
/*!*********************************************!*\
  !*** ./resources/js/config/groups/index.js ***!
  \*********************************************/
/*! exports provided: groupsLeft */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "groupsLeft", function() { return groupsLeft; });
var files = __webpack_require__("./resources/js/config/groups/modules sync recursive \\.js$/");
var dataset = new Array();
files.keys().forEach(function (e) {
  dataset.push(files(e)["default"]);
});
var groupsLeft = dataset;

/***/ }),

/***/ "./resources/js/config/groups/modules sync recursive \\.js$/":
/*!********************************************************!*\
  !*** ./resources/js/config/groups/modules sync \.js$/ ***!
  \********************************************************/
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {

var map = {
	"./01consultaExterna.js": "./resources/js/config/groups/modules/01consultaExterna.js",
	"./02emergencia.js": "./resources/js/config/groups/modules/02emergencia.js",
	"./03hospitalizacion.js": "./resources/js/config/groups/modules/03hospitalizacion.js",
	"./04centroQuirurgico.js": "./resources/js/config/groups/modules/04centroQuirurgico.js",
	"./05laboratorio.js": "./resources/js/config/groups/modules/05laboratorio.js",
	"./06farmacia.js": "./resources/js/config/groups/modules/06farmacia.js",
	"./07bancoSangre.js": "./resources/js/config/groups/modules/07bancoSangre.js",
	"./07caja.js": "./resources/js/config/groups/modules/07caja.js",
	"./07enfermeria.js": "./resources/js/config/groups/modules/07enfermeria.js",
	"./08rehabilitacion.js": "./resources/js/config/groups/modules/08rehabilitacion.js",
	"./09programacion.js": "./resources/js/config/groups/modules/09programacion.js",
	"./10archivoClinico.js": "./resources/js/config/groups/modules/10archivoClinico.js",
	"./10interconsulta.js": "./resources/js/config/groups/modules/10interconsulta.js",
	"./11sis.js": "./resources/js/config/groups/modules/11sis.js",
	"./12general.js": "./resources/js/config/groups/modules/12general.js",
	"./common.js": "./resources/js/config/groups/modules/common.js",
	"./inventario.js": "./resources/js/config/groups/modules/inventario.js",
	"./oxigeno.js": "./resources/js/config/groups/modules/oxigeno.js",
	"./soporte.js": "./resources/js/config/groups/modules/soporte.js",
	"./supervisor.js": "./resources/js/config/groups/modules/supervisor.js",
	"./z_almacen.js": "./resources/js/config/groups/modules/z_almacen.js",
	"./z_configuracion.js": "./resources/js/config/groups/modules/z_configuracion.js"
};


function webpackContext(req) {
	var id = webpackContextResolve(req);
	return __webpack_require__(id);
}
function webpackContextResolve(req) {
	if(!__webpack_require__.o(map, req)) {
		var e = new Error("Cannot find module '" + req + "'");
		e.code = 'MODULE_NOT_FOUND';
		throw e;
	}
	return map[req];
}
webpackContext.keys = function webpackContextKeys() {
	return Object.keys(map);
};
webpackContext.resolve = webpackContextResolve;
module.exports = webpackContext;
webpackContext.id = "./resources/js/config/groups/modules sync recursive \\.js$/";

/***/ }),

/***/ "./resources/js/config/groups/modules/01consultaExterna.js":
/*!*****************************************************************!*\
  !*** ./resources/js/config/groups/modules/01consultaExterna.js ***!
  \*****************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "img-doctor-paciente",
  clave: "KX",
  title: "Consulta Externa",
  items: [{
    icon: "mdi-calendar",
    title: "Citas",
    to: {
      name: "externa.citas"
    },
    clave: "AdmisionCE"
  }, {
    icon: "mdi-clipboard-account-outline",
    title: "Atenciones",
    to: {
      name: "externa.atenciones"
    },
    clave: "AtencionesCE"
  },
  // {
  //     icon: "mdi-tooth-outline",
  //     title: "Odontología",
  //     to: {name: "ce.odonto"},
  //     clave: "AtencionesCE",
  // },
  {
    icon: "mdi-heart-pulse",
    title: "Triajes",
    to: {
      name: "ce.triajes"
    },
    clave: "AtencionesTriaje"
  }]
});

/***/ }),

/***/ "./resources/js/config/groups/modules/02emergencia.js":
/*!************************************************************!*\
  !*** ./resources/js/config/groups/modules/02emergencia.js ***!
  \************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  // icon: "mdi-ambulance",
  icon: "img-ambulancia",
  clave: "KE",
  title: "Emergencia",
  items: [{
    // icon: "mdi-stethoscope",
    icon: "img-hospital-ingreso",
    title: "Ingresos",
    // title: "Ingreso Triaje",
    to: {
      name: "emer.ingresos"
    },
    clave: "IngresoTriajeE"
  }, {
    // icon: "mdi-file-document-outline",
    icon: "img-recepcion",
    title: "Admisión",
    to: {
      name: "emer.admisiones"
    },
    clave: "AdmisionConsultorioEmerg"
  }, {
    // icon: "mdi-clipboard-file-outline ",
    icon: "img-registro-medico",
    title: "Atenciones",
    to: {
      name: "emer.atenciones"
    },
    clave: "AtencionesE"
  }, {
    // icon: "mdi-folder-account-outline",
    icon: "img-folder-paciente",
    title: "Pacientes",
    to: {
      name: "emer.pacientes"
    },
    clave: "PacienteEmerg"
  }
  // {
  //     icon: "mdi-file-document-outline",
  //     title: "Órdenes médicas",
  //     to: { name: "orden_medica" },
  //     clave: "RecetasE",
  // },
  ]
});

/***/ }),

/***/ "./resources/js/config/groups/modules/03hospitalizacion.js":
/*!*****************************************************************!*\
  !*** ./resources/js/config/groups/modules/03hospitalizacion.js ***!
  \*****************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "mdi-hospital-box",
  clave: "KH",
  title: "Hospitalización",
  items: [{
    icon: "img-solicitud-hosp",
    title: "Solicitudes Hosp.",
    to: {
      name: "hospitalizacion.orden"
    },
    clave: "KH.OH"
  }, {
    icon: "mdi-file-document-outline",
    title: "Admisión",
    to: {
      name: "hospitalizacion.admision"
    },
    clave: "AdmisionHospitalizacion"
  }, {
    icon: "mdi-doctor",
    title: "Enfermería",
    to: {
      name: "hospitalizacion.enfermeria"
    },
    clave: "EnfermeriaHospitalizacion"
  }, {
    icon: "mdi-bed",
    title: "Camas",
    to: {
      name: "hospitalizacion.camas"
    },
    clave: "CamasHospitalizacion"
  }]
});

/***/ }),

/***/ "./resources/js/config/groups/modules/04centroQuirurgico.js":
/*!******************************************************************!*\
  !*** ./resources/js/config/groups/modules/04centroQuirurgico.js ***!
  \******************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "img-cirugia",
  clave: "CQ",
  title: "Centro Quirúrgico",
  items: [{
    icon: "img-sala-de-operaciones",
    title: "Solicitud SOP",
    to: {
      name: "CQ.solicitudSOP"
    },
    clave: "SalaOp"
  }, {
    icon: "img-programacion",
    title: "Programación SOP",
    to: {
      name: "CQ.programacionSOP"
    },
    clave: "PCMX"
  }]
});

/***/ }),

/***/ "./resources/js/config/groups/modules/05laboratorio.js":
/*!*************************************************************!*\
  !*** ./resources/js/config/groups/modules/05laboratorio.js ***!
  \*************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "mdi-flask",
  clave: "LA",
  title: "Laboratorio",
  items: [{
    icon: "mdi-clipboard-edit-outline",
    title: "Ordenes",
    to: {
      name: "laboratorio.orden.index"
    },
    clave: "OrdenesPatologia"
  },
  /* {
      icon: "mdi-xamarin-outline",
      title: "Anatomía Patológica",
      to: { name: "anatomiaPatologica.orden.index" },
      clave: "OrdenesPatologia",
  }, 
  {
      icon: "mdi-clipboard-edit-outline",
      title: "Reportes",
      to: { name: "laboratorio.orden.reportes" },
      clave: "specialItem",
  }, */
  {
    icon: "mdi-account-outline",
    title: "Personal",
    to: {
      name: "personal-index"
    },
    clave: "restringido"
  }, {
    icon: "mdi-notebook-outline",
    title: "Plantillas",
    to: {
      name: "examen-plantillas"
    },
    clave: "LabPlantillas"
  }, {
    icon: "mdi-test-tube",
    title: "Pruebas",
    to: {
      name: "items-plantilla"
    },
    clave: "LabPlantillas"
  }]
});

/***/ }),

/***/ "./resources/js/config/groups/modules/06farmacia.js":
/*!**********************************************************!*\
  !*** ./resources/js/config/groups/modules/06farmacia.js ***!
  \**********************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "img-farmacia",
  clave: "SG",
  title: "Farmacia",
  items: [{
    icon: "img-ventas",
    title: "Ventas",
    to: {
      name: "farmacia.ventas"
    },
    clave: "Ventas"
  }]
});

/***/ }),

/***/ "./resources/js/config/groups/modules/07bancoSangre.js":
/*!*************************************************************!*\
  !*** ./resources/js/config/groups/modules/07bancoSangre.js ***!
  \*************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "img-banco-de-sangre",
  clave: "bs",
  title: "Banco Sangre",
  items: [{
    icon: "img-consentimiento",
    title: "Selección de Donante",
    to: {
      name: "bs.seleccion"
    },
    clave: "bs.seleccion"
  }, {
    icon: "img-gota-de-sangre",
    title: "Banco Sangre",
    to: {
      name: "bs.ordenes"
    },
    clave: "BS"
  }]
});

/***/ }),

/***/ "./resources/js/config/groups/modules/07caja.js":
/*!******************************************************!*\
  !*** ./resources/js/config/groups/modules/07caja.js ***!
  \******************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "mdi-cash-register",
  clave: "CA",
  title: "Caja",
  items: [{
    icon: "mdi-account-cash-outline",
    title: "Gestión",
    to: {
      name: "caja.gestion"
    },
    clave: "GestionCaja"
  }, {
    icon: "mdi-cash",
    title: "Nota de crédito",
    to: {
      name: "caja-notacredito"
    },
    clave: "NotaCredito"
  }, {
    icon: "mdi-file-document",
    title: "Reporte caja diario",
    to: {
      name: "caja-reporte"
    },
    clave: "GestionCaja"
  }, {
    icon: "mdi-file-document",
    title: "Reporte detallado",
    to: {
      name: "caja.comprobante.detalle"
    },
    clave: "GestionCaja"
  }, {
    icon: "gif-recibo",
    title: "Fact control",
    to: {
      name: "caja.fact.control"
    },
    clave: "FactControl"
  }]
});

/***/ }),

/***/ "./resources/js/config/groups/modules/07enfermeria.js":
/*!************************************************************!*\
  !*** ./resources/js/config/groups/modules/07enfermeria.js ***!
  \************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "img-nurse",
  clave: "EN",
  title: "Enfermería",
  items: [{
    icon: "mdi-bed",
    title: "Recepcion Camas",
    to: {
      name: "enfermeria.camas"
    },
    clave: "GestionCama"
  }, {
    icon: "mdi-clipboard-account-outline",
    title: "Atenciones",
    to: {
      name: "enfermeria.atenciones"
    },
    clave: "GestionCama"
  }]
});

/***/ }),

/***/ "./resources/js/config/groups/modules/08rehabilitacion.js":
/*!****************************************************************!*\
  !*** ./resources/js/config/groups/modules/08rehabilitacion.js ***!
  \****************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "img-rehabilitacion",
  clave: "RE",
  title: "Rehabilitación",
  items: [{
    icon: "mdi-file",
    title: "Ordenes Terapia",
    to: {
      name: "rehabilitacion.ordenes-terapias"
    },
    clave: "OrdenTerapia"
  }]
});

/***/ }),

/***/ "./resources/js/config/groups/modules/09programacion.js":
/*!**************************************************************!*\
  !*** ./resources/js/config/groups/modules/09programacion.js ***!
  \**************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "mdi-calendar-clock",
  clave: "KP",
  title: "Programación",
  items: [{
    icon: "mdi-clipboard-check",
    title: "Gestión de Turnos",
    to: {
      name: "prog.turnos"
    }
  }, {
    icon: "mdi-calendar-plus-outline",
    title: "Calendarizar",
    to: {
      name: "prog.programacion"
    }
  }, {
    icon: "mdi-calendar",
    title: "Periodos",
    to: {
      name: "prog.periodos"
    }
  }]
});

/***/ }),

/***/ "./resources/js/config/groups/modules/10archivoClinico.js":
/*!****************************************************************!*\
  !*** ./resources/js/config/groups/modules/10archivoClinico.js ***!
  \****************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "img-archivador",
  clave: "KA",
  title: "Archivo Clínico",
  items: [{
    icon: "img-folder-paciente",
    title: "Pacientes",
    to: {
      name: "archivo.pacientes"
    },
    clave: "PacienteCE"
  }, {
    icon: "mdi-text-box-check-outline",
    title: "Asignación de HC",
    to: {
      name: "archivo.archivero"
    },
    clave: "Archivero"
  }, {
    icon: "mdi-text-box-check-outline",
    title: "Citas Asignadas",
    to: {
      name: "archivo.cita-asignada"
    },
    clave: "MovimientoHistoria"
  }, {
    icon: "mdi-text-box-check-outline",
    title: "Movimineto HC",
    to: {
      name: "archivo.movimientohc"
    },
    clave: "MovimientoHistoria"
  }, {
    icon: "img-pergamino",
    title: "Repositorio S/Cuenta",
    to: {
      name: "archivo.antiguas"
    },
    clave: "KA.RISC"
  }, {
    icon: "img-tableta",
    title: "Repositorio Informatizado",
    to: {
      name: "archivo.informatizado"
    },
    clave: "KA.RI"
  }]
});

/***/ }),

/***/ "./resources/js/config/groups/modules/10interconsulta.js":
/*!***************************************************************!*\
  !*** ./resources/js/config/groups/modules/10interconsulta.js ***!
  \***************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "mdi-handshake",
  clave: "IN",
  title: "Interconsulta",
  items: [{
    icon: "mdi-folder-arrow-left-outline",
    title: "Solicitudes",
    to: {
      name: "interconsultas"
    },
    clave: "Empleado"
  }]
});

/***/ }),

/***/ "./resources/js/config/groups/modules/11sis.js":
/*!*****************************************************!*\
  !*** ./resources/js/config/groups/modules/11sis.js ***!
  \*****************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "mdi-alpha-s-circle",
  clave: "SI",
  title: "SIS",
  items: [{
    icon: "mdi-file-document-edit-outline",
    title: "Registro",
    to: {
      name: "sis.fua.registros"
    },
    clave: "Fuas"
  }, {
    icon: "mdi-package",
    title: "Paquetes",
    to: {
      name: "sis.fua.paquetes"
    },
    clave: "SisPaquetes"
  }, {
    icon: "mdi-file-check-outline",
    title: "Fuas Enviados",
    to: {
      name: "sis.fua.enviados"
    },
    clave: "SisEnviados"
  }, {
    icon: "mdi-file-cancel-outline",
    title: "Fuas Observados",
    to: {
      name: "sis.fua.observados"
    },
    clave: "SisObservados"
  }, {
    icon: "mdi-calendar",
    title: "Periodos",
    to: {
      name: "sis.periodos"
    },
    clave: "SisPeriodos"
  }]
});

/***/ }),

/***/ "./resources/js/config/groups/modules/12general.js":
/*!*********************************************************!*\
  !*** ./resources/js/config/groups/modules/12general.js ***!
  \*********************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "img-config",
  clave: "KG",
  title: "General",
  items: [{
    icon: "mdi-loupe",
    title: "Diagnosticos",
    to: {
      name: "general.diagnosticos"
    },
    clave: "Diagnosticos"
  },
  // Fact - Config
  {
    icon: "mdi-table",
    title: "Bienes e Insumos",
    to: {
      name: "general.bienes-insumos"
    },
    clave: "CatalogoBienes"
  }, {
    icon: "mdi-table",
    title: "Catalogo de Servicios",
    to: {
      name: "general.catalogo-servicios"
    },
    clave: "FacturacionCatalogoServicios"
  },
  // General
  {
    icon: "mdi-table",
    title: "Parametros",
    to: {
      name: "general.parametros"
    },
    clave: "Parametros"
  }, {
    icon: "mdi-shopping",
    title: "Ups Hospital",
    to: {
      name: "common.ups"
    },
    clave: "Especialidades"
  }, {
    icon: "mdi-store-cog-outline",
    title: "Servicios Hospital",
    to: {
      name: "common.servicio"
    },
    clave: "Especialidades"
  }, {
    icon: "mdi-package-up",
    title: "Punto Carga",
    to: {
      name: "common.puntoCarga"
    },
    clave: "Especialidades"
  }, {
    icon: "mdi-package",
    title: "Producto / Plan",
    to: {
      name: "common.productoPlan"
    },
    clave: "Especialidades"
  }, {
    icon: "mdi-clipboard-account",
    title: "Fuente Financiamiento",
    to: {
      name: "common.fuenteFinanciamiento"
    },
    clave: "Especialidades"
  }, {
    icon: "mdi-store-cog-outline",
    title: "Consultorios",
    to: {
      name: "general.consultorios"
    },
    clave: "Especialidades"
  }, {
    icon: "mdi-monitor",
    title: "Sistema",
    to: {
      name: "general.sistema"
    },
    clave: "Sistema"
  }]
});

/***/ }),

/***/ "./resources/js/config/groups/modules/common.js":
/*!******************************************************!*\
  !*** ./resources/js/config/groups/modules/common.js ***!
  \******************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "mdi-shield-lock",
  clave: "SG",
  title: "Seguridad",
  items: [{
    icon: "mdi-account-group",
    title: "Empleados",
    to: {
      name: "common.seguridad.empleados"
    },
    clave: "Empleado"
  }, {
    icon: "mdi-tag-multiple",
    title: "Roles",
    to: {
      name: "common.seguridad.roles"
    },
    clave: "Roles"
  }]
});

/***/ }),

/***/ "./resources/js/config/groups/modules/inventario.js":
/*!**********************************************************!*\
  !*** ./resources/js/config/groups/modules/inventario.js ***!
  \**********************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "mdi-clipboard-edit-outline",
  clave: "INVGEN",
  title: "Inventario",
  items: [{
    icon: "mdi-warehouse",
    title: "Almacenes",
    to: {
      name: "invent.almacen"
    },
    clave: "INVGENALM"
  }, {
    icon: "mdi-database-import",
    title: "Migración SIGA",
    to: {
      name: "invent.migracion"
    },
    clave: "INVGENALM"
  }]
});

/***/ }),

/***/ "./resources/js/config/groups/modules/oxigeno.js":
/*!*******************************************************!*\
  !*** ./resources/js/config/groups/modules/oxigeno.js ***!
  \*******************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "mdi-hospital-box-outline",
  clave: "OX",
  title: "Oxígeno",
  items: [{
    icon: "mdi-file-document-edit-outline",
    title: "Prescripción",
    to: {
      name: "prescripcion"
    },
    clave: "OXPRESC"
  }, {
    icon: "mdi-swap-horizontal",
    title: "Movimiento contenedores",
    to: {
      name: "ox-movimiento-contenedor"
    },
    clave: "OXMC"
  }, {
    icon: "mdi-clipboard-edit-outline",
    title: "Bienes contenedores",
    to: {
      name: "gestion-contenedor"
    },
    clave: "OXBC"
  }, {
    icon: "mdi-transfer",
    title: "Trasiego",
    to: {
      name: "trasiego"
    },
    clave: "OXTR"
  }, {
    icon: "mdi-water-minus",
    title: "Registro de consumo",
    to: {
      name: "registro-consumo"
    },
    clave: "OXCO"
  }, {
    icon: "mdi-water-plus",
    title: "Registro de ingresos",
    to: {
      name: "registro-ingreso"
    },
    clave: "OXIN"
  }, {
    icon: "mdi-shape-circle-plus",
    title: "Producción",
    to: {
      name: "produccion"
    },
    clave: "OXPR"
  }, {
    icon: "mdi-file-document",
    title: "Reportes",
    to: {
      name: "reportes"
    },
    clave: "OXRE"
  }]
});

/***/ }),

/***/ "./resources/js/config/groups/modules/soporte.js":
/*!*******************************************************!*\
  !*** ./resources/js/config/groups/modules/soporte.js ***!
  \*******************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "mdi-shield-account-outline",
  clave: "SOP",
  title: "Soporte",
  items: [{
    icon: "mdi-calendar",
    title: "Reprog. citas",
    to: {
      name: "soporte.reprogramacion"
    },
    clave: "SORC"
  }, {
    icon: "mdi-file-document",
    title: "Corregir SIS",
    to: {
      name: "mantenimiento-asegurado"
    },
    clave: "SOSIS"
  }, {
    icon: "mdi-account-voice",
    title: "Solicitudes",
    to: {
      name: "soporte.solicitud"
    },
    clave: "SOSOL"
  }, {
    icon: "mdi-printer-wireless",
    title: "Printers",
    to: {
      name: "soporte.impresoras"
    }
  }, {
    icon: "mdi-progress-wrench",
    title: "Fix Atención SIS",
    to: {
      name: "soporte.sis_atencion_fix"
    }
  }, {
    icon: "mdi-pill",
    title: "Discriminar Med/Ins",
    to: {
      name: "soporte.discriminar_med_ins"
    }
  }]
});

/***/ }),

/***/ "./resources/js/config/groups/modules/supervisor.js":
/*!**********************************************************!*\
  !*** ./resources/js/config/groups/modules/supervisor.js ***!
  \**********************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "mdi-eye-outline",
  clave: "SG",
  title: "Supervisor",
  items: [{
    icon: "mdi-shield-key-outline",
    title: "Tokens",
    to: {
      name: "supervisor.tokens"
    },
    clave: "EmpleadoX"
  }]
});

/***/ }),

/***/ "./resources/js/config/groups/modules/z_almacen.js":
/*!*********************************************************!*\
  !*** ./resources/js/config/groups/modules/z_almacen.js ***!
  \*********************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "mdi-floor-plan",
  clave: "ALM",
  title: "Almacén",
  items: [{
    icon: "mdi-warehouse",
    title: "Almacenes",
    to: {
      name: "alm.almacen"
    },
    clave: "ALMALM"
  }, {
    icon: "mdi-clipboard-edit-outline",
    title: "Inventario",
    to: {
      name: "alm.inventario"
    },
    clave: "ALMINV"
  }, {
    icon: "mdi-home-import-outline",
    title: "Ingresos",
    to: {
      name: "alm.ingresos"
    },
    clave: "ALMING"
  }, {
    icon: "mdi-file-document-outline",
    title: "Solicitudes",
    to: {
      name: "alm.solicitudes"
    },
    clave: "ALMSOL"
  }, {
    icon: "mdi-swap-horizontal",
    title: "Movimientos",
    to: {
      name: "alm.movimientos"
    },
    clave: "ALMMOV"
  }, {
    icon: "mdi-merge",
    title: "Saldos",
    to: {
      name: "alm.saldos"
    },
    clave: "ALMSAL"
  }]
});

/***/ }),

/***/ "./resources/js/config/groups/modules/z_configuracion.js":
/*!***************************************************************!*\
  !*** ./resources/js/config/groups/modules/z_configuracion.js ***!
  \***************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "mdi-tools",
  clave: "SO",
  title: "Ajustes SGP",
  items: [{
    icon: "mdi-database-import",
    title: "Migración tarifario",
    to: {
      name: "migracion-tarifario"
    },
    clave: "FacturacionCatalogoServicios"
  }]
});

/***/ }),

/***/ "./resources/js/config/reports/index.js":
/*!**********************************************!*\
  !*** ./resources/js/config/reports/index.js ***!
  \**********************************************/
/*! exports provided: reportOptions */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "reportOptions", function() { return reportOptions; });
var files = __webpack_require__("./resources/js/config/reports/modules sync recursive \\.js$/");
var dataset = new Array();
files.keys().forEach(function (e) {
  dataset.push(files(e)["default"]);
});
var reportOptions = dataset;

/***/ }),

/***/ "./resources/js/config/reports/modules sync recursive \\.js$/":
/*!*********************************************************!*\
  !*** ./resources/js/config/reports/modules sync \.js$/ ***!
  \*********************************************************/
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {

var map = {
	"./archivoclinico.js": "./resources/js/config/reports/modules/archivoclinico.js",
	"./ce.js": "./resources/js/config/reports/modules/ce.js",
	"./emergencia.js": "./resources/js/config/reports/modules/emergencia.js",
	"./estadistica.js": "./resources/js/config/reports/modules/estadistica.js",
	"./farmacia.js": "./resources/js/config/reports/modules/farmacia.js",
	"./hospitalizacion.js": "./resources/js/config/reports/modules/hospitalizacion.js",
	"./laboratorio.js": "./resources/js/config/reports/modules/laboratorio.js"
};


function webpackContext(req) {
	var id = webpackContextResolve(req);
	return __webpack_require__(id);
}
function webpackContextResolve(req) {
	if(!__webpack_require__.o(map, req)) {
		var e = new Error("Cannot find module '" + req + "'");
		e.code = 'MODULE_NOT_FOUND';
		throw e;
	}
	return map[req];
}
webpackContext.keys = function webpackContextKeys() {
	return Object.keys(map);
};
webpackContext.resolve = webpackContextResolve;
module.exports = webpackContext;
webpackContext.id = "./resources/js/config/reports/modules sync recursive \\.js$/";

/***/ }),

/***/ "./resources/js/config/reports/modules/archivoclinico.js":
/*!***************************************************************!*\
  !*** ./resources/js/config/reports/modules/archivoclinico.js ***!
  \***************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "mdi-file-document",
  clave: "ARCHIVO CLINICO",
  title: "Archivo clínico",
  color: "",
  items: [{
    icon: "mdi-file-document",
    title: "Citas Solicitadas",
    to: {
      name: "report-hc-solicitudes"
    },
    clave: "ID_HCSOLICPORSERV",
    color: ""
  }, {
    icon: "mdi-file-document",
    title: "Movimientos",
    to: {
      name: "hc.movimientos"
    },
    clave: "ID_HCSOLICPORSERV",
    color: ""
  }]
});

/***/ }),

/***/ "./resources/js/config/reports/modules/ce.js":
/*!***************************************************!*\
  !*** ./resources/js/config/reports/modules/ce.js ***!
  \***************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "mdi-file-document",
  clave: "CONSULTA EXTERNA",
  title: "Consulta Externa",
  color: "",
  items: [{
    icon: "mdi-file-document",
    title: "Ordenes Medicas",
    to: {
      name: "ce.ordenes"
    },
    clave: "ID_EgresosConsultaExterna(Epicrisis)",
    color: ""
  }, {
    icon: "mdi-file-document",
    title: "Imprime Formato HIS",
    to: {
      name: "externa.reportes.his"
    },
    clave: "ID_ImprimeFormatoHIS",
    color: ""
  }]
});

/***/ }),

/***/ "./resources/js/config/reports/modules/emergencia.js":
/*!***********************************************************!*\
  !*** ./resources/js/config/reports/modules/emergencia.js ***!
  \***********************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "mdi-file-document",
  clave: "EMERGENCIA",
  title: "Emergencia",
  color: "",
  items: [{
    icon: "mdi-file-document",
    title: "Ingresos diarios",
    to: {
      name: "hospitalizacion.reporte.emergencia_hospitalizacion_diaria"
    },
    clave: "ID_IngresosEmergencia",
    color: ""
  }, {
    icon: "mdi-file-document-multiple",
    title: "Ocupación Camas",
    to: {
      name: "emer.reporte.ocupacion-camas"
    },
    clave: "ID_Emergencia",
    color: ""
  }]
});

/***/ }),

/***/ "./resources/js/config/reports/modules/estadistica.js":
/*!************************************************************!*\
  !*** ./resources/js/config/reports/modules/estadistica.js ***!
  \************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "mdi-file-document",
  clave: "Estadistica",
  title: "Estadística",
  color: "",
  items: [{
    icon: "mdi-file-document",
    title: "Egresos Hospitalarios",
    to: {
      name: "report.estadistica.egresosHosp"
    },
    clave: "ID_EgresosHospitalarios",
    color: ""
  }]
});

/***/ }),

/***/ "./resources/js/config/reports/modules/farmacia.js":
/*!*********************************************************!*\
  !*** ./resources/js/config/reports/modules/farmacia.js ***!
  \*********************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "mdi-file-document",
  clave: "FARMACIA",
  title: "Farmacia",
  color: "",
  items: [{
    icon: "mdi-file-document",
    title: "ICI Diario",
    to: {
      name: "farmacia.reporte.ici_diario"
    },
    clave: "ID_FormatoICI",
    color: ""
  }, {
    icon: "mdi-file-document",
    title: "ICI/IDI Mensual",
    to: {
      name: "farmacia.reporte.ici_mensual"
    },
    clave: "ID_FormatoICI",
    color: ""
  }, {
    icon: "mdi-file-document",
    title: "Saldos por almacén",
    to: {
      name: "farmacia.reporte.saldo_almacen"
    },
    clave: "id_saldos",
    color: ""
  }, {
    icon: "mdi-file-document",
    title: "Consumo por pac/diag",
    to: {
      name: "farmacia.reporte.consumo_diagnostico"
    },
    clave: "ID_ConsumoporNCuenta",
    color: ""
  }, {
    icon: "mdi-file-document",
    title: "Consumo por cuenta",
    to: {
      name: "farmacia.reporte.consumo_cuenta"
    },
    clave: "ID_ConsumoporNCuenta",
    color: ""
  }, {
    icon: "mdi-file-document",
    title: "Consumo de farmacias",
    to: {
      name: "farmacia.reporte.consumo_total_mensualizado"
    },
    clave: "id_saldos",
    color: ""
  }, {
    icon: "mdi-file-document",
    title: "Notas Salida",
    to: {
      name: "farmacia.reporte.nota_salida"
    },
    clave: "id_saldos",
    color: ""
  }, {
    icon: "mdi-file-document",
    title: "Movimientos detallados",
    to: {
      name: "farmacia.reporte.movimiento.detallado"
    },
    clave: "ID_MovimientodeDocumentosdeEntradaySalida",
    color: ""
  }, {
    icon: "mdi-file-document",
    title: "Recetas diarias",
    to: {
      name: "farmacia.reporte.recetas.diarias"
    },
    clave: "ID_MovimientodeDocumentosdeEntradaySalida",
    color: ""
  }]
});

/***/ }),

/***/ "./resources/js/config/reports/modules/hospitalizacion.js":
/*!****************************************************************!*\
  !*** ./resources/js/config/reports/modules/hospitalizacion.js ***!
  \****************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "mdi-file-document",
  clave: "HOSPITALIZACION",
  title: "Hospitalización",
  color: "",
  items: [{
    icon: "mdi-file-document",
    title: "Relación de camas",
    to: {
      name: "hospitalizacion.reporte.relacion_camas"
    },
    clave: "ID_HCamasH",
    color: ""
  }, {
    icon: "mdi-file-document",
    title: "Cuentas sin Cod. Prestación",
    to: {
      name: "hospitalizacion.reporte.cuentas_sin_codigo_prestacion"
    },
    clave: "ID_IngresosHospitalarios",
    color: ""
  }, {
    icon: "mdi-file-document",
    title: "Ingresos diarios detallado",
    to: {
      name: "hospitalizacion.reporte.emergencia_hospitalizacion_diaria"
    },
    clave: "ID_IngresosHospitalarios",
    color: ""
  }, {
    icon: "mdi-file-document",
    title: "Ingresos diarios",
    to: {
      name: "hospitalizacion.reporte.emergencia_hospitalizacion_diaria_jasper"
    },
    clave: "ID_IngresosHospitalarios",
    color: ""
  }]
});

/***/ }),

/***/ "./resources/js/config/reports/modules/laboratorio.js":
/*!************************************************************!*\
  !*** ./resources/js/config/reports/modules/laboratorio.js ***!
  \************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ({
  icon: "mdi-file-document",
  clave: "LABORATORIO",
  title: "Laboratorio",
  color: "",
  items: [{
    icon: "mdi-file-document",
    title: "Resultados por Servicios",
    to: {
      name: "laboratorio.reportes.resultados.servicio"
    },
    clave: "ID_LabTipoAnalisisResultados",
    color: ""
  }, {
    icon: "mdi-file-document",
    title: "Producion por Área",
    to: {
      name: "laboratorio.reportes.produccion.area"
    },
    clave: "ID_LabProduccion",
    color: ""
  }, {
    icon: "mdi-file-document",
    title: "Producion Diaria",
    to: {
      name: "laboratorio.reportes.produccion.diaria"
    },
    clave: "ID_LabProduccion",
    color: ""
  }, {
    icon: "mdi-file-document",
    title: "Producion por Servicio",
    to: {
      name: "laboratorio.reportes.produccion.servicio"
    },
    clave: "ID_LabProduccion",
    color: ""
  }, {
    icon: "mdi-file-document",
    title: "Examenes por Paciente",
    to: {
      name: "laboratorio.reportes.examen.paciente"
    },
    clave: "ID_LabProduccion",
    color: ""
  }, {
    icon: "mdi-file-document",
    title: "Consolidado por Paciente",
    to: {
      name: "laboratorio.reportes.consolidado.mensual.paciente"
    },
    clave: "ID_LabProduccion",
    color: ""
  }, {
    icon: "mdi-file-document",
    title: "Atenciones Diarias",
    to: {
      name: "lb.reportes.atencion.diaria"
    },
    clave: "ID_LabProduccion",
    color: ""
  }]
});

/***/ }),

/***/ "./resources/js/layouts/Dashboard.vue":
/*!********************************************!*\
  !*** ./resources/js/layouts/Dashboard.vue ***!
  \********************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _Dashboard_vue_vue_type_template_id_533aa8e0_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./Dashboard.vue?vue&type=template&id=533aa8e0&scoped=true& */ "./resources/js/layouts/Dashboard.vue?vue&type=template&id=533aa8e0&scoped=true&");
/* harmony import */ var _Dashboard_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./Dashboard.vue?vue&type=script&lang=js& */ "./resources/js/layouts/Dashboard.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _Dashboard_vue_vue_type_style_index_0_id_533aa8e0_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ./Dashboard.vue?vue&type=style&index=0&id=533aa8e0&scoped=true&lang=css& */ "./resources/js/layouts/Dashboard.vue?vue&type=style&index=0&id=533aa8e0&scoped=true&lang=css&");
/* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! ../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");






/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_3__["default"])(
  _Dashboard_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _Dashboard_vue_vue_type_template_id_533aa8e0_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"],
  _Dashboard_vue_vue_type_template_id_533aa8e0_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  "533aa8e0",
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/layouts/Dashboard.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/layouts/Dashboard.vue?vue&type=script&lang=js&":
/*!*********************************************************************!*\
  !*** ./resources/js/layouts/Dashboard.vue?vue&type=script&lang=js& ***!
  \*********************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Dashboard_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../node_modules/babel-loader/lib??ref--4-0!../../../node_modules/vue-loader/lib??vue-loader-options!./Dashboard.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/layouts/Dashboard.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Dashboard_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/layouts/Dashboard.vue?vue&type=style&index=0&id=533aa8e0&scoped=true&lang=css&":
/*!*****************************************************************************************************!*\
  !*** ./resources/js/layouts/Dashboard.vue?vue&type=style&index=0&id=533aa8e0&scoped=true&lang=css& ***!
  \*****************************************************************************************************/
/*! no static exports found */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_Dashboard_vue_vue_type_style_index_0_id_533aa8e0_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../node_modules/style-loader!../../../node_modules/css-loader??ref--6-1!../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../node_modules/postcss-loader/src??ref--6-2!../../../node_modules/vue-loader/lib??vue-loader-options!./Dashboard.vue?vue&type=style&index=0&id=533aa8e0&scoped=true&lang=css& */ "./node_modules/style-loader/index.js!./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/layouts/Dashboard.vue?vue&type=style&index=0&id=533aa8e0&scoped=true&lang=css&");
/* harmony import */ var _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_Dashboard_vue_vue_type_style_index_0_id_533aa8e0_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_Dashboard_vue_vue_type_style_index_0_id_533aa8e0_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__);
/* harmony reexport (unknown) */ for(var __WEBPACK_IMPORT_KEY__ in _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_Dashboard_vue_vue_type_style_index_0_id_533aa8e0_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__) if(["default"].indexOf(__WEBPACK_IMPORT_KEY__) < 0) (function(key) { __webpack_require__.d(__webpack_exports__, key, function() { return _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_Dashboard_vue_vue_type_style_index_0_id_533aa8e0_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__[key]; }) }(__WEBPACK_IMPORT_KEY__));


/***/ }),

/***/ "./resources/js/layouts/Dashboard.vue?vue&type=template&id=533aa8e0&scoped=true&":
/*!***************************************************************************************!*\
  !*** ./resources/js/layouts/Dashboard.vue?vue&type=template&id=533aa8e0&scoped=true& ***!
  \***************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_Dashboard_vue_vue_type_template_id_533aa8e0_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../node_modules/babel-loader/lib??ref--4-0!../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../node_modules/vue-loader/lib??vue-loader-options!./Dashboard.vue?vue&type=template&id=533aa8e0&scoped=true& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/layouts/Dashboard.vue?vue&type=template&id=533aa8e0&scoped=true&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_Dashboard_vue_vue_type_template_id_533aa8e0_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_Dashboard_vue_vue_type_template_id_533aa8e0_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ }),

/***/ "./resources/js/layouts/NavegationDraweLeft.vue":
/*!******************************************************!*\
  !*** ./resources/js/layouts/NavegationDraweLeft.vue ***!
  \******************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _NavegationDraweLeft_vue_vue_type_template_id_3a6d5138_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./NavegationDraweLeft.vue?vue&type=template&id=3a6d5138&scoped=true& */ "./resources/js/layouts/NavegationDraweLeft.vue?vue&type=template&id=3a6d5138&scoped=true&");
/* harmony import */ var _NavegationDraweLeft_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./NavegationDraweLeft.vue?vue&type=script&lang=js& */ "./resources/js/layouts/NavegationDraweLeft.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _NavegationDraweLeft_vue_vue_type_style_index_0_id_3a6d5138_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ./NavegationDraweLeft.vue?vue&type=style&index=0&id=3a6d5138&scoped=true&lang=css& */ "./resources/js/layouts/NavegationDraweLeft.vue?vue&type=style&index=0&id=3a6d5138&scoped=true&lang=css&");
/* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! ../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");






/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_3__["default"])(
  _NavegationDraweLeft_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _NavegationDraweLeft_vue_vue_type_template_id_3a6d5138_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"],
  _NavegationDraweLeft_vue_vue_type_template_id_3a6d5138_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  "3a6d5138",
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/layouts/NavegationDraweLeft.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/layouts/NavegationDraweLeft.vue?vue&type=script&lang=js&":
/*!*******************************************************************************!*\
  !*** ./resources/js/layouts/NavegationDraweLeft.vue?vue&type=script&lang=js& ***!
  \*******************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_NavegationDraweLeft_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../node_modules/babel-loader/lib??ref--4-0!../../../node_modules/vue-loader/lib??vue-loader-options!./NavegationDraweLeft.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/layouts/NavegationDraweLeft.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_NavegationDraweLeft_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/layouts/NavegationDraweLeft.vue?vue&type=style&index=0&id=3a6d5138&scoped=true&lang=css&":
/*!***************************************************************************************************************!*\
  !*** ./resources/js/layouts/NavegationDraweLeft.vue?vue&type=style&index=0&id=3a6d5138&scoped=true&lang=css& ***!
  \***************************************************************************************************************/
/*! no static exports found */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_NavegationDraweLeft_vue_vue_type_style_index_0_id_3a6d5138_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../node_modules/style-loader!../../../node_modules/css-loader??ref--6-1!../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../node_modules/postcss-loader/src??ref--6-2!../../../node_modules/vue-loader/lib??vue-loader-options!./NavegationDraweLeft.vue?vue&type=style&index=0&id=3a6d5138&scoped=true&lang=css& */ "./node_modules/style-loader/index.js!./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/layouts/NavegationDraweLeft.vue?vue&type=style&index=0&id=3a6d5138&scoped=true&lang=css&");
/* harmony import */ var _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_NavegationDraweLeft_vue_vue_type_style_index_0_id_3a6d5138_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_NavegationDraweLeft_vue_vue_type_style_index_0_id_3a6d5138_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__);
/* harmony reexport (unknown) */ for(var __WEBPACK_IMPORT_KEY__ in _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_NavegationDraweLeft_vue_vue_type_style_index_0_id_3a6d5138_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__) if(["default"].indexOf(__WEBPACK_IMPORT_KEY__) < 0) (function(key) { __webpack_require__.d(__webpack_exports__, key, function() { return _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_6_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_6_2_node_modules_vue_loader_lib_index_js_vue_loader_options_NavegationDraweLeft_vue_vue_type_style_index_0_id_3a6d5138_scoped_true_lang_css___WEBPACK_IMPORTED_MODULE_0__[key]; }) }(__WEBPACK_IMPORT_KEY__));


/***/ }),

/***/ "./resources/js/layouts/NavegationDraweLeft.vue?vue&type=template&id=3a6d5138&scoped=true&":
/*!*************************************************************************************************!*\
  !*** ./resources/js/layouts/NavegationDraweLeft.vue?vue&type=template&id=3a6d5138&scoped=true& ***!
  \*************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_NavegationDraweLeft_vue_vue_type_template_id_3a6d5138_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../node_modules/babel-loader/lib??ref--4-0!../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../node_modules/vue-loader/lib??vue-loader-options!./NavegationDraweLeft.vue?vue&type=template&id=3a6d5138&scoped=true& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/layouts/NavegationDraweLeft.vue?vue&type=template&id=3a6d5138&scoped=true&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_NavegationDraweLeft_vue_vue_type_template_id_3a6d5138_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_NavegationDraweLeft_vue_vue_type_template_id_3a6d5138_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ })

}]);