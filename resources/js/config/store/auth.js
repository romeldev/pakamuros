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
    },
    getters: {
        GET_USER: (state) => {
            return JSON.parse(state.user);
        },
        GET_USER_ID: (state) => {
            let user = JSON.parse(state.user);
            return user.IdEmpleado;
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
    },
    mutations: {
        SET_USER(state, value) {
            state.user = JSON.stringify(value);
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
