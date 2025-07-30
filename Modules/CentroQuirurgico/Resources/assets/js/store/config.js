import store from '@/config/store/index'
export default {
    namespaced: true,
    state: () => ({
        servicios: [],
        diagnosticos: [],
        tipo: [],
    }),
    mutations: {
    },
    actions: {
        FETCH_TO_COMMON: async ({ dispatch }, values) => {
            let { FETCH } = providers;
            let fallback = (error) => { store.dispatch("SHOW_ERROR", error) }
            return FETCH['COMMON_V2']('/cqx/common', values, fallback);
        },
    },
    getters: {
        GET_SERVICIOS(state) {
            return state.servicios;
        },
        GET_TIPO(state) {
            return state.tipo;
        },
    }
}
