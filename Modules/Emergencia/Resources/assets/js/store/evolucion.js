import { set } from "lodash"

export default {
    namespaced: true,

    state: {
        evolucion: null,

        evoluciones: [],
        diagnosticos: [],
        dietas: [],
        prescripciones: [],
        recetasFarm: [],
        recetasServ: [],
        interconsultas: [],

        loaded: false,

        prescripcionesCopiadas: [],

        action: null,

        tab: 'tab-info',
    },

    getters: {
        GET_EVOLUCION_ACTUAL: (state) => {
            return state.evoluciones.at(0) || {}
        },
    },

    mutations: {

        SET_DATA: (state, value) => {
            state.evolucion = value.evolucion
            state.evoluciones = value.Evoluciones.sort((a, b) => b.IdEvolucion - a.IdEvolucion)
            state.diagnosticos = value.Diagnosticos
            state.dietas = value.Dietas
            state.prescripciones = value.Prescripciones
            state.recetasFarm = value.RecetasFarm
            state.recetasServ = value.RecetasServ
            state.interconsultas = value.Interconsultas
            state.loaded = true
        },

        RESET_STATE: (state) => {
            state.evolucion = {}
            state.evoluciones = []
            state.diagnosticos = []
            state.dietas = []
            state.prescripciones = []
            state.recetasFarm = []
            state.recetasServ = []
            state.interconsultas = []
            state.loaded = false,
            state.action = null,
            state.tab = 'tab-info'
        },

        ADD_DIAGNOSTICOS: (state, data) => {
            data.forEach(diagnostico => {
                state.diagnosticos.unshift(diagnostico)
            })
        },

        SET_COPY_PRESCRIPCIONES(state, value) {
            state.prescripcionesCopiadas = value
        },

        SET_EVOLUCION(state, value) {
            state.evolucion = value
        },

        SET_TAB(state, value) {
            state.tab = value
        },

        SET_ACTION(state, value) {
            state.action = value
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

        fetchData({ dispatch, commit }, IdAtencion) {
            return new Promise((resolve, reject) => {
                axios.get(`/emergencia/atenciones/${IdAtencion}/evoluciones`)
                .then( ({data}) => {
                    commit('SET_DATA', data.data)
                    resolve(true)
                }, error => {
                    console.error('fetchData', error.message)
                    resolve(false)
                })
            })
        },

        // ***************** GET ACTIONS *********************

        loadData({dispatch, state}, IdAtencion) {
            if(state.loaded) {
                return true
            }else {
                return dispatch('fetchData', IdAtencion)
            }
        },


        copyPrescripciones({commit}, data) {
            commit('SET_COPY_PRESCRIPCIONES', data)
        },
    },
}
