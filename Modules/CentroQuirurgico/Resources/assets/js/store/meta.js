export default {
    namespaced: true,

    state: {
        tiposAnestesia: [],
        destinosPaciente: [],
        tiposRecuentoGasas: [],
        tiposDrenaje: [],

        loaded: false,
    },

    getters: {
        GET_AUTHOR: (state) => state.author,
    },

    mutations: {
        SET_DATA: (state, value) => {
            state.tiposAnestesia = value.tiposAnestesia
            state.destinosPaciente = value.destinosPaciente
            state.tiposRecuentoGasas = value.tiposRecuentoGasas
            state.tiposDrenaje = value.tiposDrenaje
            state.loaded = true
        },

        RESET_STATE: (state) => {
            state.IdAtencion = null
            state.atencion = null
            state.atencionLoaded = false
            state.programacion = null
            state.reporteCirujano = null
            state.tiposRecuentoGasas = null
            state.tiposDrenaje = null
        },
    },

    actions: {
        resetState({commit}) {
            commit('RESET_STATE')
        },

        fetchData({commit, state}) {
            return new Promise((resolve, reject) => {
                axios.get(`/cqx/common?service=getMetaProgramacionDashboard`)
                .then( ({data}) => {
                    commit('SET_DATA', data.data)
                    resolve(state)
                }, error => {
                    console.error('Error fetching data getMetaProgramacionDashboard', error.message)
                    resolve(null)
                })
            })
        },

        // ***************** GET ACTIONS *********************
        getData({dispatch, state}) {
            if(state.loaded) {
                return new Promise((resolve) => {
                    resolve(state)
                })
            }else {
                return dispatch('fetchData')
            }
        },
    },
}
