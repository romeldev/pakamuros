export default {
    namespaced: true,

    state: {
        author: 'dira',
        IdAtencion: null,
        data: null,
        dataLoaded: false,

        programacion: null,

        reporteCirujano: null,
        reporteAnestesiologo: null,
        reporteEnfermeria: null,
        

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

        SET_REPORTE_ANESTESIOLOGO: (state, value) => {
            state.reporteAnestesiologo = value
        },
        SET_REPORTE_ENFERMERIA: (state, value) => {
            state.reporteEnfermeria = value
        },

        SET_DOC_REPORTE_CIRUJANO: (state, value) => {
            state.reporteCirujano.IdDocumento = value.IdDocumento 
            state.reporteCirujano.TieneFirmas = value.TieneFirmas
        },

        RESET_STATE: (state) => {
            state.IdAtencion = null
            state.atencion = null
            state.atencionLoaded = false
            state.programacion = null
            state.reporteCirujano = null
            state.reporteAnestesiologo = null
            state.reporteEnfermeria = null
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

                    const reporteAnestesiologo = programacion.ReporteAnestesiologo
                    delete programacion.ReporteAnestesiologo

                    const reporteEnfermeria = programacion.ReporteEnfermeria
                    delete programacion.ReporteEnfermeria

                    commit('SET_REPORTE_CIRUJANO', reporteCirujano)
                    commit('SET_REPORTE_ANESTESIOLOGO', reporteAnestesiologo)
                    commit('SET_REPORTE_ENFERMERIA', reporteEnfermeria)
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

            //llamar a getData de la tienda meta.js
            dispatch('cqx/meta/getData', null, {root: true})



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
