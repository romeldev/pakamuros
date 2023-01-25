export default {
    namespaced: true,
    state: () => ({
        defaultPrinter: 0,
        serie: null,
        cajas: [],
        turnos: [],
    }),
    mutations: {
        SET_DEFAULT_PRINTER(state, value) {
            state.defaultPrinter = value;
        },
        SET_CAJAS(state, value) {
            state.cajas = value;
        },
        SET_TURNOS(state, value) {
            state.turnos = value;
        }
    },
    actions: {
        FETCH_TO_COMMON: async ({ commit }, {service, params = {}}) => {
            let { FETCH } = providers;
            return FETCH['FETCH_TO_COMMON']('/caja/common', service, params);
        },
        FETCH_OPENING_CRUD: async ({ commit, dispatch }) => {
            try {
                let { data } = await dispatch('FETCH_TO_COMMON', {service: 'getMetaCRUDApertura'});
                commit('SET_CAJAS', data.cajas);
                commit('SET_TURNOS', data.turnos);
                return data;
            } catch (error) {
                return null;
            }
        },
        FETCH_ESTADO_CAJA: async ({ commit, dispatch }) => {
            try {
                let { FETCH } = providers;
                let { data } = await FETCH['FETCH_TO_COMMON']('/caja/common', 'getMetaEstadoCaja');
            } catch (error) {
                return null;
            }
        }
    },
    getters: {
        GET_DEFAULT_PRINTER(state) {
            return state.defaultPrinter;
        },
        GET_CAJAS(state) {
            return state.cajas;
        },
        GET_TURNOS(state) {
            return state.turnos;
        }
    }
}
