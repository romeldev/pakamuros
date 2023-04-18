import { set } from "lodash"
import Form from "vform"

export default {
    namespaced: true,

    state: {
        loaded: false,
        author: null,

        form: new Form({
            IdAtencion: null,
            IdEvolucion: null,
            IdServicio: null,
            IdEspecialidad: null,
            IdMedico: null,
            Fecha: null,
            SecuenciaEstancia: null,

            Evolucion: null,
            Subjetivo: null,
            Apreciacion: null,
            Plan: null,
            EFGeneral: null,
            EFRespiratorio: null,
            EFCardiovascular: null,
            EFAbdomen: null,
            EFNeurologico: null,
            EFGenitourinario: null,
            EFLocomotor: null,
            Otros: null,

            Motivo: null,
            TiempoEnfermedad: null,
            Relato: null,
            Antecedentes: null,
            
            IdSignoVital: null,
            SignoVital: {},

            Servicio: null,
            Medico: null,

            Diagnosticos: [],
            Dietas: [],
            RecetasFarm:  [],
            RecetasServ:  [],
            Prescripcion: [],
            Interconsultas: [],
        }),
    },

    getters: {

    },

    mutations: {
        SET_DATA: (state, value) => {
            state.form.fill(value)
            state.loaded = true
        },

        RESET_STATE: (state) => {
            state.form.clear()
            state.form.reset()
        },

        ADD_DIAGNOSTICOS: (state, data) => {
            data.forEach(diagnostico => {
                state.form.Diagnosticos.unshift(diagnostico)
            })
        },

        SET_EVOLUCION(state, value) {
            state.evolucion = value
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

        fetchData({ dispatch, commit }, IdEvolucion) {
            return new Promise((resolve, reject) => {
                axios.get(`/emergencia/evoluciones/${IdEvolucion}/info`)
                .then( ({data}) => {
                    commit('SET_DATA', data.data)
                    resolve(true)
                }, error => {
                    console.error('fetchData', error.message)
                    resolve(false)
                })
            })
        },

        resetState({commit}) {
            commit('RESET_STATE')
        },


        // ***************** GET ACTIONS *********************
        loadData({dispatch, state}, IdAtencion) {
            if(state.loaded) {
                return true
            }else {
                return dispatch('fetchData', IdAtencion)
            }
        },

        getEvolucion({dispatch, state}, IdEvolucion) {
            if(this.loadData){
                return state.evolucion
            }else {
                return dispatch('fetchData', IdEvolucion)
            }
        }
    },
}
