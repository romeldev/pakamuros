export default {
    namespaced: true,
    state: () => ({
        resultados: {
            areasHidden: [],
        }
    }),
    mutations: {
        SET_RES_AREAS_HIDDEN(state, value) {
            state.resultados.areasHidden = value;
        },
    },
    getters: {
        GET_RES_AREAS_HIDDEN(state) {
            return state.resultados.areasHidden;
        },
    }
}
