import store from '@/config/store/index'
export default {
    namespaced: true,

    state: {
        IdAtencion: null,
        IdCuenta: null,
        atencion: { paciente: {} },
        atencionLoaded: false,

        paciente: {},
        pacienteLoaded: false,

        diagnosticos: [],
        diagnosticosLoaded: false,

        recetasFarm: [],
        recetasFarmLoaded: false,

        recetasServ: [],
        recetasServLoaded: false,

        interconsultas: [],
        interconsultasLoaded: false,

        interconsultasOld: [],
        interconsultasOldLoaded: false,

        solicitudesProcedimientos: [],
        solicitudesProcedimientostasLoaded: false,

        terapias: [],
        terapiasLoaded: false,

        files: [],
        filesLoaded: false,
    },

    getters: {
        // GET_DEMO: (state) => state.someValue,
    },

    mutations: {
        SET_ID_ATENCION: (state, value) => {
            state.IdAtencion = value
        },

        SET_ATENCION: (state, value) => {
            state.IdCuenta = value.IdCuenta
            state.atencion = value
            state.atencionLoaded = true
        },

        SET_PACIENTE: (state, value) => {
            state.paciente = value
            state.pacienteLoaded = true
        },

        SET_DIAGNOSTICOS: (state, value) => {
            state.diagnosticos = value
            state.diagnosticosLoaded = true
        },

        SET_RECETAS_FARM: (state, value) => {
            state.recetasFarm = value
            state.recetasFarmLoaded = true
        },

        SET_RECETAS_SERV: (state, value) => {
            state.recetasServ = value
            state.recetasServLoaded = true
        },

        SET_INTERCONSULTAS: (state, value) => {
            state.interconsultas = value
            state.interconsultasLoaded = true
        },

        SET_INTERCONSULTAS_OLD: (state, value) => {
            state.interconsultasOld = value
            state.interconsultasOldLoaded = true
        },

        SET_SOLICITUDES_PROCEDIMIENTOS: (state, value) => {
            state.solicitudesProcedimientos = value
            state.solicitudesProcedimientosLoaded = true
        },

        SET_CONSULTA: (state, value) => {
            state.consulta = value
            state.consultaLoaded = true
        },

        SET_TERAPIAS: (state, value) => {
            state.terapias = value
            state.terapiasLoaded = true
        },

        SET_FILES: (state, value) => {
            state.files = value
            state.filesLoaded = true
        },

        RESET_STATE: (state) => {
            state.IdAtencion = null
            state.IdCuenta = null
            state.atencion = { paciente: {} }
            state.atencionLoaded = false

            state.diagnosticos = [],
            state.diagnosticosLoaded = false

            state.paciente = {}
            state.pacienteLoaded = false

            state.recetasFarm = []
            state.recetasFarmLoaded = false

            state.recetasServ = []
            state.recetasServLoaded = false

            state.consulta = {}
            state.consultaLoaded = false

            state.interconsultas= [],
            state.interconsultasLoaded= false,

            state.interconsultasOld= [],
            state.interconsultasOldLoaded= false,

            state.terapias = []
            state.terapiasLoaded = false

            state.files = []
            state.filesLoaded = false
        },
    },

    actions: {
        fetch( store, {url, method, data={}, params={}} ) {
            let fallback = (error) => { store.dispatch("SHOW_ERROR", error) }
            return new Promise((resolve, reject) => {
                axios({ method, url, data, params})
                .then( ({data}) => {
                    resolve(data.data)
                    return data.data
                }, err => {
                    fallback(err)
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
                url: `/archivoclinico/atenciones/${IdAtencion}`,
                method: 'GET',
            }).then( data => {
                commit('SET_ATENCION', data)
                commit('SET_PACIENTE', data.Paciente)
                commit('SET_DIAGNOSTICOS', data.Diagnosticos)

                commit('SET_RECETAS_FARM', data.RecetasFarm)
                commit('SET_RECETAS_SERV', data.RecetasServ)
                commit('SET_INTERCONSULTAS', data.Interconsultas)
                commit('SET_INTERCONSULTAS_OLD', data.InterconsultasOld)
                commit('SET_SOLICITUDES_PROCEDIMIENTOS', data.SolicitudesProcedimientos)
                commit('SET_FILES', data.Files)
            })
        },

        fetchFiles({ dispatch, commit, state }) {
            return dispatch('fetch', {
                url: `/common/atencion-file?IdCuenta=${state.IdCuenta}`,
                method: 'GET',
            }).then(data => {
                commit('SET_FILES', data)
            })
        },

        // fetchRecetasFarm({ dispatch, commit, state }) {
        //     return dispatch('fetch', {
        //         url: `/common/receta-farms?IdAtencion=${state.IdAtencion}`,
        //         method: 'GET',
        //     }).then( data => {
        //         commit('SET_RECETAS_FARM', data)
        //     })
        // },

        // fetchRecetasServ({ state, dispatch, commit }) {
        //     return dispatch('fetch', {
        //         url: `/common/receta-servs?IdAtencion=${state.IdAtencion}`,
        //         method: 'GET',
        //     }).then( data => {
        //         commit('SET_RECETAS_SERV', data)
        //     })
        // },

        // fetchInterconsultas({ state, dispatch, commit }) {
        //     return dispatch('fetch', {
        //         url: `/common/interconsultas?IdAtencion=${state.IdAtencion}`,
        //         method: 'GET',
        //     }).then( data => {
        //         commit('SET_INTERCONSULTAS', data)
        //     })
        // },

        // fetchConsulta({ state, dispatch, commit }) {
        //     return dispatch('fetch', {
        //         url: `/externa/atenciones/${state.IdAtencion}/consulta`,
        //         method: 'GET',
        //     }).then( data => {
        //         commit('SET_CONSULTA', data)
        //     })
        // },

        // fetchTerapias({ state, dispatch, commit }) {
        //     return new Promise((resolve, reject) => {
        //         axios.get(`/rehabilitacion/ordenes-terapias?IdAtencion=${state.IdAtencion}`)
        //         .then( ({data}) => {
        //             commit('SET_TERAPIAS', data.data)
        //             resolve(data.data)
        //         }, error => {
        //             console.error('fetchTerapias', error.message)
        //             reject([])
        //         })
        //     })
        // },


        // GET DE DATOS

        getAtencion({dispatch, state}, IdAtencion) {
            if(state.atencionLoaded) {
                return state.atencion
            }else {
                return dispatch('fetchAtencion', IdAtencion)
            }
        },

        // getRecetasFarm({dispatch, state}) {
        //     if(state.recetasFarmLoaded) {
        //         return state.recetasFarm
        //     }else {
        //         return dispatch('fetchRecetasFarm')
        //     }
        // },

        // getRecetasServ({dispatch, state}) {
        //     if(state.recetasServLoaded) {
        //         return state.recetasServ
        //     }else {
        //         return dispatch('fetchRecetasServ')
        //     }
        // },

        // getInterconsultas({dispatch, state}) {
        //     if(state.interconsultasLoaded) {
        //         return state.interconsultas
        //     }else {
        //         return dispatch('fetchInterconsultas')
        //     }
        // },

        // getConsulta({dispatch, state}) {
        //     if(state.consultaLoaded) {
        //         return state.consulta
        //     }else {
        //         return dispatch('fetchConsulta')
        //     }
        // },

        // getTerapias({dispatch, state}) {
        //     if(state.terapiasLoaded) {
        //         return state.terapias
        //     }else {
        //         return dispatch('fetchTerapias')
        //     }
        // },
    },
}
