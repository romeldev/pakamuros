import store from '@/config/store/index';
export default {
    namespaced: true,
    state: () => ({
        almacenes: [],
        prescriptores: [],
        tiposRecetas: [],
        financiamientos: [],
    }),
    mutations: {
        SET_ALMACENES(state, value) {
            state.almacenes = value;
        },
        SET_PRESCRIPTORES(state, value) {
            state.prescriptores = value;
        },
        SET_TIPOS_RECETAS(state, value) {
            state.tiposRecetas = value;
        },
        SET_FINANCIAMIENTOS(state, value) {
            state.financiamientos = value;
        },
        RESET(state) {
            state.almacenes = [];
            state.prescriptores = [];
            state.tiposRecetas = [];
            state.financiamientos = [];
        }
    },
    actions: {
        FETCH_TO_COMMON: async ({ dispatch }, values) => {
            let { FETCH } = providers;
            let fallback = (error) => { store.dispatch("SHOW_ERROR", error) }
            return FETCH['COMMON_V2']('/farmacia/common', values, fallback);
        },
        FETCH_MAESTRAS: async ({ commit, dispatch }) => {
            try {
                let { data } = await dispatch('FETCH_TO_COMMON', "getMaestras");
                commit('SET_ALMACENES', data.almacenes);
                commit('SET_FINANCIAMIENTOS', data.financiamientos);
                commit('SET_PRESCRIPTORES', data.prescriptores);
                commit('SET_TIPOS_RECETAS', data.tiposRecetas);
                return data;
            } catch (error) {
                return null;
            }
        }
    }
}
