export default {
    namespaced: true,

    state: {
        author: 'dira',
        IdAtencion: null,
        atencion: { paciente: {} },
        data: null,
        dataLoaded: false,
        atencionLoaded: false,

        paciente: {},
        pacienteLoaded: false,

        estancias: [],
        estanciasLoaded: false,

        evoluciones: [],
        evolucionesLoaded: false,

        diagnosticos: [],
        diagnosticosLoaded: false,

        programacion: null,

        reporteCirujano: null,
        reporteAnestesiologo: null,
    },

    getters: {
        GET_AUTHOR: (state) => state.author,
        GET_APPNAME: (state) => state.appname,

        GET_ESTANCIA_ACTUAL: (state) => {
            return [...state.estancias].sort((a, b) => b.Secuencia - a.Secuencia).at(0) || {}
        },

        GET_EVOLUCION_ACTUAL: (state) => {
            return state.evoluciones.at(0) ||{}
        },

        GET_EVOLUCION_CERO: (state) => {
            return state.evoluciones.at(-1) ||{}
        },

        GET_ESTANCIA_INGRESO: (state) => {
            return state.estancias.at(-1) ||{}
        }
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

        SET_DOC_REPORTE_CIRUJANO: (state, value) => {
            state.reporteCirujano.IdDocumento = value.IdDocumento 
            state.reporteCirujano.TieneFirmas = value.TieneFirmas
        },
        
        SET_ATENCION: (state, value) => {
            state.atencion = value
            state.paciente = value.paciente
            state.atencionLoaded = true
        },

        SET_PACIENTE: (state, value) => {
            state.paciente = value
            state.pacienteLoaded = true
        },

        SET_ESTANCIAS: (state, value) => {
            state.estancias = value
            state.estanciasLoaded = true
        },

        SET_EVOLUCIONES: (state, value) => {
            state.evoluciones = value
            state.evolucionesLoaded = true
        },

        SET_DIAGNOSTICOS: (state, value) => {
            state.diagnosticos = value
            state.diagnosticosLoaded = true
        },

        RESET_STATE: (state) => {
            state.IdAtencion = null
            state.atencion = null
            state.atencionLoaded = false
            state.programacion = null
            state.reporteCirujano = null
            state.reporteAnestesiologo = null
            state.estancias = []
            state.estanciasLoaded = false

            state.evoluciones = []
            state.evolucionesLoaded = false

            state.diagnosticos = [],
            state.diagnosticosLoaded = false

            state.paciente = {}
            state.pacienteLoaded = false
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

                    commit('SET_REPORTE_ANESTESIOLOGO', reporteAnestesiologo)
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
        fetchAtencion({ dispatch, commit }, IdAtencion) {
            commit('SET_ID_ATENCION', IdAtencion)
            return dispatch('fetch', {
                url: `/cqx/atenciones/${IdAtencion}`,
                method: 'GET',
            }).then( data => {
                commit('SET_ATENCION', data)
                commit('SET_PACIENTE', data.Paciente)
                commit('SET_ESTANCIAS', data.Estancias)
                commit('SET_DIAGNOSTICOS', data.Diagnosticos)
                commit('SET_EVOLUCIONES', data.Evoluciones)
            })
        },

        getAtencion({dispatch, state}, IdAtencion) {
            if(state.atencionLoaded) {
                return state.atencion
            }else {
                return dispatch('fetchAtencion', IdAtencion)
            }
        },
    },
}
