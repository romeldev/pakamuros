export default {
    namespaced: true,

    state: {
        author: 'dira',
        IdAtencion: null,
        data: null,
        dataLoaded: false,
    },

    getters: {
        GET_AUTHOR: (state) => state.author,
    },

    mutations: {
        SET_ID_ATENCION: (state, value) => {
            state.IdAtencion = value
        },

        SET_DATA: (state, value) => {
            state.data = value
            state.dataLoaded = true
        },

        RESET_STATE: (state) => {
            state.IdAtencion = null
            state.atencion = null
            state.atencionLoaded = false
        },
    },

    actions: {
        resetState({commit}) {
            commit('RESET_STATE')
        },

        fetchData({commit, state}, IdAtencion) {
            return new Promise((resolve, reject) => {
                axios.get(`/cqx/atenciones/${IdAtencion}`)
                .then( ({data}) => {
                    commit('SET_DATA', data.data)
                    resolve(data.data)
                }, error => {
                    console.error('Error fetching data', error.message)
                    resolve(null)
                })
            })
        },

        // ***************** GET ACTIONS *********************
        getData({dispatch, state}, IdAtencion) {
            if(state.dataLoaded) {
                return new Promise((resolve) => {
                    resolve(state.data)
                })
            }else {
                return dispatch('fetchData', IdAtencion)
            }
        },
    },
}
