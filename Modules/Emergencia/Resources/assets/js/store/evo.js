export default {
    namespaced: true,

    state: {
        IdAtencion: null,
        IdEvolucion: null,

        evolucion: {},
        evolucionLoaded: false,

        prescripcion: {},
        prescripcionLoaded: false,

        diagnosticos: [],
        diagnosticosLoaded: false,

        recetasFarm: [],
        recetasFarmLoaded: false,

        recetasServ: [],
        recetasServLoaded: false,

        dietas: [],
        dietasLoaded: false,

        interconsultas: [],
        interconsultasLoaded: false,

        dietas: [],
        dietasLoaded: false,
    },

    getters: {
        // GET_APPNAME: (state) => state.appname,
    },

    mutations: {
        SET_ID_EVOLUCION: (state, value) => {
            state.IdEvolucion = value
        },

        SET_ID_ATENCION: (state, value) => {
            state.IdAtencion = value
        },

        SET_EVOLUCION: (state, value) => {
            state.evolucion = value
            state.evolucionLoaded = true
        },

        SET_PRESCRIPCION: (state, value) => {
            state.prescripcion = value
            state.prescripcionLoaded = true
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

        SET_DIETAS: (state, value) => {
            state.dietas = value
            state.dietasLoaded = true
        },

        SET_INTERCONSULTAS: (state, value) => {
            state.interconsultas = value
            state.interconsultasLoaded = true
        },

        SET_PRESCRIPCION: (state, value) => {
            state.prescripcion = value
        },

        RESET_STATE: (state) => {
            state.IdAtencion = null
            state.IdEvolucion = null

            state.evolucion = {}
            state.evolucionLoaded = false

            state.prescripcion = {}
            state.prescripcionLoaded = false

            state.diagnosticos = [],
            state.diagnosticosLoaded = false

            state.recetasFarm = []
            state.recetasFarmLoaded = false

            state.recetasServ = []
            state.recetasServLoaded = false

            state.dietas = []
            state.dietasLoaded = false

            state.interconsultas = []
            state.interconsultasLoaded = false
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

        fetchEvolucion({ dispatch, commit }, {IdEvolucion, IdAtencion}) {

            commit('SET_ID_ATENCION', IdAtencion)
            commit('SET_ID_EVOLUCION', IdEvolucion)

            return new Promise((resolve, reject) => {
                axios.get(`/emergencia/evoluciones/${IdEvolucion}`)
                .then( ({data}) => {
                    commit('SET_EVOLUCION', data.data)
                    commit('SET_DIAGNOSTICOS', data.data.Diagnosticos)
                    commit('SET_DIETAS', data.data.Dietas)
                    commit('SET_RECETAS_FARM', data.data.RecetasFarm)
                    commit('SET_RECETAS_SERV', data.data.RecetasServ)
                    commit('SET_INTERCONSULTAS', data.data.Interconsultas)

                    resolve(data.data)
                }, error => {
                    console.error('fetchDiagnosticos', error.message)
                    reject({})
                })
            })
        },

        fetchDiagnosticos({commit, state}) {
            return new Promise((resolve, reject) => {
                const params = {
                    IdEvolucion: state.IdEvolucion,
                }
                axios.get(`/emergencia/atencion-diagnosticos`, {params})
                .then( ({data}) => {
                    commit('SET_DIAGNOSTICOS', data.data)
                    resolve(data.data)
                }, error => {
                    console.error('fetchDiagnosticos', error.message)
                    reject({})
                })
            })
        },

        fetchRecetasFarm({commit, state}) {
            return new Promise((resolve, reject) => {
                const params = {
                    IdAtencion: state.IdAtencion,
                    IdEvolucion: state.IdEvolucion,
                }
                axios.get(`/common/receta-farms`, {params})
                .then( ({data}) => {
                    commit('SET_RECETAS_FARM', data.data)
                    resolve(data.data)
                }, error => {
                    console.error('fetchRecetasFarm', error.message)
                    reject([])
                })
            })
        },

        fetchRecetasServ({commit, state}) {
            return new Promise((resolve, reject) => {
                const params = {
                    IdAtencion: state.IdAtencion,
                    IdEvolucion: state.IdEvolucion,
                }
                axios.get(`/common/receta-servs`, {params})
                .then( ({data}) => {
                    commit('SET_RECETAS_SERV', data.data)
                    resolve(data.data)
                }, error => {
                    console.error('fetchRecetasServ', error.message)
                    reject([])
                })
            })
        },

        fetchInterconsultas({ state, dispatch, commit }) {
            const params = {
                IdAtencion: state.IdAtencion,
                IdEvolucion: state.IdEvolucion,
            }

            return new Promise((resolve, reject) => {
                axios.get(`/common/interconsultas`, {params})
                .then( ({data}) => {
                    commit('SET_INTERCONSULTAS', data.data)
                    resolve(data.data)
                }, error => {
                    console.error('fetchInterconsultas', error.message)
                    reject([])
                })
            })
        },


        fetchDietas({ state, dispatch, commit }) {
            const params = {
                IdAtencion: state.IdAtencion,
                IdEvolucion: state.IdEvolucion,
            }
            return new Promise((resolve, reject) => {
                axios.get(`/emergencia/evolucion-dietas`, {params})
                .then( ({data}) => {
                    commit('SET_DIETAS', data.data)
                    resolve(data.data)
                }, error => {
                    console.error('fetchDietas', error.message)
                    reject([])
                })
            })
        },

        // ***************** GET ACTIONS *********************

        getEvolucion({dispatch, state}, {IdEvolucion, IdAtencion}) {
            if(state.evolucionLoaded) {
                return state.evolucion
            }else {
                return dispatch('fetchEvolucion', {IdEvolucion, IdAtencion})
            }
        },

        getDiagnosticos({dispatch, state}) {
            if(state.diagnosticosLoaded) {
                return state.diagnosticos
            }else {
                return dispatch('fetchDiagnosticos')
            }
        },


        getRecetasFarm({dispatch, state}) {
            if(state.recetasFarmLoaded) {
                return state.recetasForm
            }else {
                return dispatch('fetchRecetasFarm')
            }
        },

        getRecetasServ({dispatch, state}) {
            if(state.recetasServLoaded) {
                return state.recetasServ
            }else {
                return dispatch('fetchRecetasServ')
            }
        },

        getInterconsultas({dispatch, state}) {
            if(state.interconsultasLoaded) {
                return state.interconsultas
            }else {
                return dispatch('fetchInterconsultas')
            }
        },

        getDietas({dispatch, state}) {
            if(state.dietasLoaded) {
                return state.dietas
            }else {
                return dispatch('fetchDietas')
            }
        },
    },
}
