import store from './index'
import router from '../../routes'
export const auth = {
    state: {
        user: null,
        items: null,
        cargos: null,
        groups: null,
        specialPermissions: null,
        reportPermissions: null,
        auth: false,
        roles: [],
    },
    getters: {
        GET_USER: (state) => {
            return JSON.parse(state.user);
        },
        GET_USER_ID: (state) => {
            let user = JSON.parse(state.user);
            return user.IdEmpleado;
        },
        GET_USER_FULLNAME: (state) => {
            if (state.user == null) return null;
            let user = JSON.parse(state.user);
            return `${user.Nombres} ${user.ApellidoPaterno} ${user.ApellidoMaterno}`;
        },
        GET_API_TOKEN: (state) => {
            let user = JSON.parse(state.user);
            return user.ApiTokenAuthorization;
        },
        GET_ROLES: (state) => {
            return state.roles;
        },
        GET_CARGOS: (state) => {
            return JSON.parse(state.cargos);
        },
        GET_ITEMS: (state) => {
            return JSON.parse(state.items);
        },
        GET_GROUPS: (state) => {
            return JSON.parse(state.groups);
        },
        GET_SPECIAL_PERMISSIONS: (state) => {
            return JSON.parse(state.specialPermissions);
        },
        GET_REPORT_PERMISSIONS: (state) => {
            return JSON.parse(state.reportPermissions);
        },
    },
    actions: {
        can({ commit, dispatch }, permission) {
            var ObPermissions = store.getters.GET_ITEMS;
            var permissions = [];
            for (var i = 0; i < ObPermissions.length; i++) {
                permissions.push(ObPermissions[i].ClaveItem)
            };
            if (!Array.isArray(permissions)) {
                return router.push({ name: "unauthorized" });
            };
            if (permissions.includes(permission)) {
                return true;
            } else {
                return router.push({ name: "unauthorized" });
            };
        },
        async loadQueryParams({ commit, dispatch }, newQueryParams) {
            let query = Object.assign({}, router.history.current.query);
            let tempKey = {};
            Object.keys(newQueryParams).forEach((key, index) => {
                if (key in query) {
                    newQueryParams[key] = /^\d+$/.test(query[key])
                        ? Number(query[key])
                        : query[key];

                } else {
                    tempKey[key] = newQueryParams[key];
                    Object.assign(query, tempKey);
                    router.push({ query });
                }
            });
            return newQueryParams;
        },
        asignQueryParams({ commit, dispatch }, newQuery) {
            let query = Object.assign({}, router.history.current.query);
            let tempKey = {};
            Object.keys(newQuery).forEach((key, index) => {
                if (key in query) {
                    let tempValue = /^\d+$/.test(query[key])
                        ? Number(query[key])
                        : query[key];
                    if (newQuery[key] != tempValue) {
                        tempKey[key] = newQuery[key];
                        Object.assign(query, tempKey);
                        router.push({ query });
                    }
                } else {
                    tempKey[key] = newQuery[key];
                    let queryRoot = Object.assign({}, router.history.current.query);
                    Object.assign(queryRoot, tempKey);
                    router.push({ queryRoot });
                }
            });
        },
        is({ commit, dispatch }, permission) {
            var grupos = store.getters.GET_GROUPS;
            if (!Array.isArray(grupos)) {
                return router.push({ name: "unauthorized" });
            };
            if (grupos.includes(permission)) {
                return true;
            } else {
                return router.push({ name: "unauthorized" });
            };
        },
        checkSubModulosAccess({ commit, dispatch }, value) {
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
                return router.push({ name: "unauthorized" });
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
            if (_return) {
                return _return;

            } else {
                return router.push({ name: "unauthorized" });
            }
        },
        async authenticate({ commit, state }) {
            /**
             * Si no existe el token, hara un return y acaba el proceso
             */
            if (!state.user) {
                window.location.href = window.location.href;
            }

            try {
                await axios.get('/authenticate/me')
                commit('SET_AUTH', true);
            } catch (error) {
                commit('SET_AUTH', false);
                commit('SET_USER', null);
                commit('SET_CARGOS', null);
                commit('SET_ITEMS', null);
                commit('SET_GROUPS', null);
            }
            return state.auth;
        },
    },
    mutations: {
        SET_AUTH(state, value) {
            state.auth = value;
        },
        SET_USER(state, value) {
            state.user = JSON.stringify(value);
        },
        SET_ROLES(state, value) {
            state.roles = value;
        },
        SET_CARGOS(state, value) {
            state.cargos = JSON.stringify(value);
        },
        SET_ITEMS(state, value) {
            state.items = JSON.stringify(value);
        },
        SET_GROUPS(state, value) {
            state.groups = JSON.stringify(value);
        },
        SET_SPECIAL_PERMISSIONS(state, value) {
            state.specialPermissions = JSON.stringify(value);
        },
        SET_REPORT_PERMISSIONS(state, value) {
            state.reportPermissions = JSON.stringify(value);
        },
    }
}
