export default {
    namespaced: true,
    state: () => ({
        defaultPrinter: 0,
        serie: null
    }),
    mutations: {
        SET_DEFAULT_PRINTER(state, value) {
            state.defaultPrinter = value;
        },
    },
    actions:{

    },
    getters: {
        GET_DEFAULT_PRINTER(state) {
            return state.defaultPrinter;
        }
    }
}
