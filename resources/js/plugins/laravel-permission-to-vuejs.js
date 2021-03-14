import store from '../store/'
export default {
    install(Vue, options) {
        Vue.prototype.barItem = function (value) {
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
            if (!Array.isArray(cargos)) {
                return false;
            }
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
        Vue.prototype.can = function (clave, accion) {
            const ObPermissions = store.getters.GET_ITEMS;
            var _return = false;
            for (var i = 0; i < ObPermissions.length; i++) {
                if (ObPermissions[i].ClaveItem === clave && ObPermissions[i][accion]) {
                    _return = true;
                }
            }
            return _return;
        }
        Vue.prototype.verificarResultadosExamen = function (examen) {
            var _return = false;
            let _pruebas = examen.pruebas;
            _pruebas.forEach(element => {
                if (element.Resultado == "") {
                    element.Resultado = null;
                }
                if (element.Resultado != null) {
                    _return = true;
                }
            });
            return _return;
        }
    }
}
