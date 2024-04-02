export default {
    namespaced: true,

    state: {
        author: 'dira',
        IdAtencion: null,
        data: null,
        dataLoaded: false,

        programacion: null,

        reporteCirujano: null,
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

        SET_PROGRAMACION: (state, value) => {
            state.programacion = value
        },

        SET_REPORTE_CIRUJANO: (state, value) => {
            state.reporteCirujano = value
        },

        RESET_STATE: (state) => {
            state.IdAtencion = null
            state.atencion = null
            state.atencionLoaded = false
            state.programacion = null
            state.reporteCirujano = null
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

                    const atencion = data.data

                    const programacion = atencion.Programacion
                    delete atencion.Programacion

                    const reporteCirujano = programacion.ReporteCirujano
                    delete programacion.ReporteCirujano

                    commit('SET_REPORTE_CIRUJANO', reporteCirujano)
                    commit('SET_PROGRAMACION', programacion)
                    commit('SET_PROGRAMACION', programacion)
                    commit('SET_DATA', atencion)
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
