export default {
    namespaced: true,

    state: {
        author: null,
    },
    getters: {
        GET_AUTHOR: (state) => state.author
    },

    mutations: {

    },

    actions: {
        getDemo({ getters, commit, dispatch }) {
            console.log('fetch paciente222')
        },
    },

}
