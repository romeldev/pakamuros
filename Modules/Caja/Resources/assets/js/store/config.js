import store from '@/config/store/index'
export default {
    namespaced: true,
    state: () => ({
        defaultPrinterFormat: 0,
        serie: null,
        cajas: [],
        turnos: [],
        metaCRUDComprobante: [],
        syncCRUDComprobante: false,
        servicios: [],
    }),
    mutations: {
        SET_DEFAULT_PRINTER_FORMAT(state, value) {
            state.defaultPrinterFormat = value;
        },
        SET_CAJAS(state, value) {
            state.cajas = value;
        },
        SET_SYNC_CRUD_COMPROBANTE(state, value) {
            state.syncCRUDComprobante = value;
        },
        SET_CRUD_COMPROBANTE(state, value) {
            state.metaCRUDComprobante = value;
        },
        SET_SERVICIOS(state, value) {
            state.servicios = value;
        },
        SET_TURNOS(state, value) {
            state.turnos = value;
        }
    },
    actions: {
        FETCH_TO_COMMON: async ({ dispatch }, values) => {
            let { FETCH } = providers;
            let service = values;
            let params = {};
            if (typeof values === 'object') {
                service = values.service;
                params = values.params;
            }
            return new Promise((resolve, reject) => {
                FETCH['FETCH_TO_COMMON']('/caja/common', service, params)
                    .then((response) => {
                        resolve(response);
                    })
                    .catch((error) => {
                        store.dispatch("SHOW_ERROR", error);
                        reject(error);
                    });
            });
        },
        FETCH_OPENING_CRUD: async ({ commit, dispatch }) => {
            try {
                let { data } = await dispatch('FETCH_TO_COMMON', "getMetaCRUDApertura");
                commit('SET_CAJAS', data.cajas);
                commit('SET_TURNOS', data.turnos);
                return data;
            } catch (error) {
                return null;
            }
        },
        FETCH_COMPROBANTE_CRUD: async ({ commit, dispatch, state }) => {
            try {
                if (state.syncCRUDComprobante) {
                    return state.metaCRUDComprobante;
                }
                let { data } = await dispatch('FETCH_TO_COMMON', "getMetaCRUDComprobante");
                commit('SET_SYNC_CRUD_COMPROBANTE', true);
                commit('SET_CRUD_COMPROBANTE', data);
                return data;
            } catch (error) {
                return null;
            }
        },
        FETCH_SERVICIOS: async ({ commit, dispatch, state }) => {
            try {
                if (state.servicios.length > 0) {
                    return state.servicios;
                }
                let { data } = await dispatch('FETCH_TO_COMMON', "getCatalogoServicios");
                data = data.sort((a, b) => (a.Nombre > b.Nombre ? 1 : -1));
                commit('SET_SERVICIOS', data);
                return data;
            } catch (error) {
                return null;
            }
        },
    },
    getters: {
        GET_DEFAULT_PRINTER(state) {
            return state.defaultPrinterFormat;
        },
        GET_CAJAS(state) {
            return state.cajas;
        },
        GET_SYNC_CRUD_COMPROBANTE(state) {
            return state.syncCRUDComprobante;
        },
        GET_CRUD_COMPROBANTE(state) {
            return state.metaCRUDComprobante;
        },
        GET_TURNOS(state) {
            return state.turnos;
        },
        GET_SERVICIOS(state) {
            return state.servicios;
        },
    }
}
