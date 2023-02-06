export default {
    namespaced: true,

    state: {
        IdAtencion: null,
        atencion: { paciente: {} },
        atencionLoaded: false,

        estancias: [],
        estanciasLoaded: false,

        anamnesis: {},
        anemesisLoaded: false,

        triaje: {},
        triajeLoaded: false,

        diagnosticos: [],
        diagnosticosLoaded: false,

        recetas: [],
        recetasLoaded: false,


        recetasFarm: [],
        recetasFarmLoaded: false,

        recetasServ: [],
        recetasServLoaded: false,
    },

    getters: {
        GET_APPNAME: (state) => state.appname,

        GET_ESTANCIA_ACTUAL: (state) => {
            return state.estancias.at(0) ||{}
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
            state.atencionLoaded = true
        },

        SET_ANAMNESIS: (state, value) => {
            state.anamnesis = value
            state.anemesisLoaded = true
        },

        SET_ESTANCIAS: (state, value) => {
            state.estancias = value
            state.estanciasLoaded = true
        },

        SET_TRIAJE: (state, value) => {
            state.triaje = value
            state.triajeLoaded = true
        },

        SET_DIAGNOSTICOS: (state, value) => {
            state.diagnosticos = value
            state.diagnosticosLoaded = true
        },

        SET_RECETAS: (state, value) => {
            state.recetas = value
            state.recetasLoaded = true
        },

        SET_RECETAS_FARM: (state, value) => {
            state.recetasFarm = value
            state.recetasFarmLoaded = true
        },

        SET_RECETAS_SERV: (state, value) => {
            state.recetasServ = value
            state.recetasServLoaded = true
        },

        RESET_STATE: (state) => {
            state.IdAtencion = null
            state.atencion = { paciente: {} }
            state.atencionLoaded = false

            state.estancias = []
            state.estanciasLoaded = false

            state.anamnesis = {}
            state.anemesisLoaded = false

            state.triaje = {}
            state.triajeLoaded = false

            state.diagnosticos = [],
            state.diagnosticosLoaded = false

            state.recetas = [],
            state.recetasLoaded = false

            state.recetasFarm = []
            state.recetasFarmLoaded = false

            state.recetasServ = []
            state.recetasServLoaded = false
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
                url: `/emergencia/atenciones/${IdAtencion}/info`,
                method: 'GET',
                params: { IdAtencion },
            }).then( data => {
                commit('SET_ATENCION', data)
                commit('SET_ESTANCIAS', data.estancias)
                commit('SET_DIAGNOSTICOS', data.diagnosticos)
                // dispatch('getEstancias')
            })
        },

        fetchEstancias({commit, state}) {
            const params = { IdAtencion: state.IdAtencion }
            return new Promise((resolve, reject) => {
                axios.get('/emergencia/estancias', {params})
                .then( ({data}) => {
                    commit('SET_ESTANCIAS', data.data)
                    resolve(data.data)
                }, error => {
                    console.error('fetchEstancias', error.message)
                    reject([])
                })
            })
        },

        fetchAnamnesis({commit, state}) {
            return new Promise((resolve, reject) => {
                axios.get(`/emergencia/atenciones/${state.IdAtencion}/anamnesis`)
                .then( ({data}) => {
                    commit('SET_ANAMNESIS', data.data)
                    resolve(data.data)
                }, error => {
                    console.error('fetchAnamnesis', error.message)
                    reject({})
                })
            })
        },

        fetchTriaje({commit, state}) {
            return new Promise((resolve, reject) => {
                axios.get(`/emergencia/atenciones/${state.IdAtencion}/triaje`)
                .then( ({data}) => {
                    commit('SET_TRIAJE', data.data)
                    resolve(data.data)
                }, error => {
                    console.error('fetchAnamnesis', error.message)
                    reject({})
                })
            })
        },

        fetchDiagnosticos({commit, state}) {
            return new Promise((resolve, reject) => {
                const params = {
                    IdAtencion: state.IdAtencion,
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

        fetchRecetas({commit, state}) {
            return new Promise((resolve, reject) => {
                const params = {
                    IdAtencion: state.IdAtencion,
                }
                axios.get(`/emergencia/recetas`, {params})
                .then( ({data}) => {
                    commit('SET_RECETAS', data.data)
                    resolve(data.data)
                }, error => {
                    console.error('fetchRecetas', error.message)
                    reject({})
                })
            })
        },

        // GET ACTIONS
        fetchRecetasFarm({commit, state}) {
            return new Promise((resolve, reject) => {
                const params = {
                    IdAtencion: state.IdAtencion,
                }
                axios.get(`/emergencia/receta-farms`, {params})
                .then( ({data}) => {
                    commit('SET_RECETAS_FARM', data.data)
                    resolve(data.data)
                }, error => {
                    console.error('getRecetasFarm', error.message)
                    reject([])
                })
            })
        },

        fetchRecetasServ({commit, state}) {
            return new Promise((resolve, reject) => {
                const params = {
                    IdAtencion: state.IdAtencion,
                }
                axios.get(`/emergencia/receta-servs`, {params})
                .then( ({data}) => {
                    commit('SET_RECETAS_SERV', data.data)
                    resolve(data.data)
                }, error => {
                    console.error('getRecetasServ', error.message)
                    reject([])
                })
            })
        },

        getAtencion({dispatch, state}, IdAtencion) {
            if(state.atencionLoaded) {
                return state.atencion
            }else {
                return dispatch('fetchAtencion', IdAtencion)
            }
        },

        getDiagnosticos({dispatch, state}) {
            if(state.diagnosticosLoaded) {
                return state.diagnosticos
            }else {
                return dispatch('fetchDiagnosticos')
            }
        },

        getAnamnesis({dispatch, state}) {
            if(state.anemesisLoaded) {
                return state.anamnesis
            }else {
                return dispatch('fetchAnamnesis')
            }
        },

        getTriaje({dispatch, state}) {
            if(state.triajeLoaded) {
                return state.triaje
            }else {
                return dispatch('fetchTriaje')
            }
        },

        getEstancias({dispatch, state}) {
            if(state.estanciasLoaded) {
                return state.estancias
            }else {
                return dispatch('fetchEstancias')
            }
        },

        getRecetas({dispatch, state}) {
            if(state.recetasLoaded) {
                return state.recetas
            }else {
                return dispatch('fetchRecetas')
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
    },
}
