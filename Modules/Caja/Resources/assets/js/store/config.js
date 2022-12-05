export default {
    namespaced: true,
    state: () => ({
        defaultPrinter: 0,
    }),
    mutations: {
        SET_DEFAULT_PRINTER(state, value) {
            state.defaultPrinter = value;
        },
    },
    getters: {
        GET_DEFAULT_PRINTER(state) {
            return state.defaultPrinter;
        }
    }
}
