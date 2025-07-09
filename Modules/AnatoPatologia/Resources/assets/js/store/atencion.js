export default {
    namespaced: true,

    state: {
        IdAtencion: null,
        atencion: { paciente: {} },
        atencionLoaded: false,

        paciente: {},
        pacienteLoaded: false,

        estancias: [],
        estanciasLoaded: false,

        evoluciones: [],
        evolucionesLoaded: false,

        diagnosticos: [],
        diagnosticosLoaded: false,

        procedimientos: [],
        procedimientosLoaded: false,

        contrareferencia: {},
        contrareferenciaLoaded: false,

        fua: {},
        fuaLoaded: false,

        his: {},
        hisLoaded: false,
    },

    getters: {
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

        SET_PROCEDIMIENTOS: (state, value) => {
            state.procedimientos = value
            state.procedimientosLoaded = true
        },

        SET_EGRESO: (state, value) => {
            state.atencion.Egreso = value
        },
        SET_ID_FUA: (state, value) => {
            state.atencion.IdFua = value
        },
        SET_CONTRAREFERENCIA: (state, value={}) => {
            state.contrareferencia = value
            state.contrareferenciaLoaded = true
        },

        SET_FUA: (state, value={}) => {
            state.fua = value
            state.fuaLoaded = true
        },

        SET_HIS: (state, value={}) => {
            state.his = value
            state.hisLoaded = true
        },

        RESET_STATE: (state) => {
            state.IdAtencion = null
            state.atencion = { paciente: {} }
            state.atencionLoaded = false

            state.estancias = []
            state.estanciasLoaded = false

            state.evoluciones = []
            state.evolucionesLoaded = false

            state.diagnosticos = [],
            state.diagnosticosLoaded = false

            state.procedimientos = [],
            state.procedimientosLoaded = false

            state.contrareferencia = {}
            state.contrareferenciaLoaded = false

            state.fua = {}
            state.fuaLoaded = false

            state.his = {}
            state.hisLoaded = false

            state.paciente = {}
            state.pacienteLoaded = false
        },
    },

    actions: {
        fetch( store, {url, method, data={}, params={}} ) {
            return new Promise((resolve, reject) => {
                axios({ method, url, data, params})
                .then( ({data}) => {
                    resolve(data.data)
                    return data.data
                }, err => {
                    reject(err)
                    return null
                })
            })
        },

        resetState({commit}) {
            commit('RESET_STATE')
        },

        fetchAtencion({ dispatch, commit }, IdAtencion) {
            commit('SET_ID_ATENCION', IdAtencion)
            return dispatch('fetch', {
                url: `/anatopatologia/atenciones/${IdAtencion}`,
                method: 'GET',
            }).then( data => {
                commit('SET_ATENCION', data)
                commit('SET_PACIENTE', data.Paciente)
                commit('SET_ESTANCIAS', data.Estancias)
                commit('SET_DIAGNOSTICOS', data.Diagnosticos)
                commit('SET_PROCEDIMIENTOS', data.Procedimientos)
                commit('SET_CONTRAREFERENCIA', data.Contrareferencia)
                delete data.Contrareferencia

                commit('SET_FUA', data.Fua)
                delete data.Fua
                commit('SET_HIS', data.His)
                delete data.His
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
