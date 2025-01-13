import store from '../config/store/'
export default {
    install(Vue, options) {
        Vue.prototype.barItem = function (value) {
            if (!value) { return true; }
            const ObPermissions = store.getters.GET_ITEMS;
            var permissions = [];
            for (var i = 0; i < ObPermissions.length; i++) {
                permissions.push(ObPermissions[i].ClaveItem)
            }
            // var jsPermissions = localStorage.getItem("permissions")
            var _return = false;
            if (value.trim() === "specialItem") {
                return true;
            }
            if (!Array.isArray(permissions)) {
                return false;
            }
            if (value.includes('|')) {
                value.split('|').forEach(function (item) {
                    if (permissions.includes(item.trim())) {
                        _return = true;
                    }
                });
            } else if (value.includes('&')) {
                _return = true;
                value.split('&').forEach(function (item) {
                    if (!permissions.includes(item.trim())) {
                        _return = false;
                    }
                });
            } else {
                _return = permissions.includes(value.trim());
            }
            return _return;
        }

        Vue.prototype.barGroup = function (value) {
            const roles = store.getters.GET_GROUPS;
            var _return = false;
            if (!Array.isArray(roles)) {
                return false;
            }
            if (value.includes('|')) {
                value.split('|').forEach(function (item) {
                    if (roles.includes(item.trim())) {
                        _return = true;
                    }
                });
            } else if (value.includes('&')) {
                _return = true;
                value.split('&').forEach(function (item) {
                    if (!roles.includes(item.trim())) {
                        _return = false;
                    }
                });
            } else {
                _return = roles.includes(value.trim());
            }
            return _return;
        }

        Vue.prototype.cargos = function (value) {
            const cargos = store.getters.GET_CARGOS;
            var _return = false;
            if (!Array.isArray(cargos)) return false;

            if (value.includes('|')) {
                value.split('|').forEach(function (item) {
                    if (cargos.includes(item.trim())) {
                        _return = true;
                    }
                });
            } else if (value.includes('&')) {
                _return = true;
                value.split('&').forEach(function (item) {
                    if (!cargos.includes(item.trim())) {
                        _return = false;
                    }
                });
            } else {
                _return = cargos.includes(value.trim());
            }
            return _return;
        }
        /**
        * usa dos parametros.
        * @param {string} clave clave deL sub-modulo que se quiere validar acción.
        * @param {string} accion accion que se quiere validar (Agregar,Modificar,Eliminar,Consultar).
        * @return {boolean} retorna si tienen o no permiso para ejecutar esa acción.
        */
        Vue.prototype.can = function (clave, accion) {
            const ObPermissions = store.getters.GET_ITEMS;
            accion = accion == 'A' ? 'Agregar' : accion == 'M' ? 'Modificar' : accion == 'E' ? 'Eliminar' : accion == 'C' ? 'Consultar' : accion;
            return ObPermissions.some(function (item) {
                return item.ClaveItem === clave && item[accion];
            });
            // var _return = false;

            // for (var i = 0; i < ObPermissions.length; i++) {
            //     if (ObPermissions[i].ClaveItem === clave && ObPermissions[i][accion]) {
            //         _return = true;
            //         break;
            //     }
            // }
            // return _return;
        }
        Vue.prototype.$can = Vue.prototype.can;

        Vue.prototype.canReportItem = function (value) {
            const report_permissions = store.getters.GET_REPORT_PERMISSIONS;
            var _return = false;
            for (var i = 0; i < report_permissions.length; i++) {
                if (report_permissions[i].IdMenuReporte === value.toUpperCase()) {
                    _return = true;
                    break;
                }
            }
            return _return;
        }
        Vue.prototype.$canReportGroup = function (value) {
            const report_permissions = store.getters.GET_REPORT_PERMISSIONS;
            var _return = false;
            for (var i = 0; i < report_permissions.length; i++) {
                if (report_permissions[i].MODULO === value.toUpperCase()) {
                    _return = true;
                    break;
                }
            }
            return _return;
        }
        Vue.prototype.$canPermissions = function (rawValue) {
            let value = rawValue.trim().toUpperCase();
            const _permissions = store.getters.GET_SPECIAL_PERMISSIONS;
            let permissions = _permissions.map(function (item) {
                return item.Descripcion.toUpperCase();
            });
            if (value.includes('|')) {
                value.split('|').forEach(function (item) {
                    if (permissions.includes(item.trim())) {
                        return true;
                    }
                });
            } else if (value.includes('&')) {
                value.split('&').forEach(function (item) {
                    if (!permissions.includes(item.trim())) {
                        return false;
                    }
                });
                return true;
            } else {
                return permissions.includes(value.trim());
            }
        }
    }
}
