export default {
    namespaced: true,
    state: () => ({
        cab: {},
    }),
    mutations: {
        setCab(state, value) {
            state.cab = value
        }
    },
    actions: {

    },
    getters: {
        GET_FECHA_FMT(state) {
            return state.cab.fecha_fmt
        }
    }
}
