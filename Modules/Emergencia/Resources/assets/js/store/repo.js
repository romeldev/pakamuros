export default {
    namespaced: true,

    state: {
        appname: 'demo',
    },
    getters: {
        GET_APPNAME: (state) => state.appname
    },

    mutations: {

    },

    actions: {
        fetchPaciente({ getters, commit, dispatch }, {IdPaciente}) {
            return new Promise((resolve, reject) => {
                axios.get(`/emergencia/pacientes/${IdPaciente}`)
                .then( ({data}) => {
                    resolve(data.data)
                    return data.data
                }, err => {
                    reject(err)
                    return null
                })
            })
        },

        buscarPacientePorDocumento({ getters, commit, dispatch }, {NroDocumento, IdDocIdentidad=1}) {
            return dispatch('fetchRepo', {
                service: 'buscarPacientePorDocumento',
                IdDocIdentidad,
                NroDocumento,
            })
        },

        fetchRepo( store, params ) {
            return new Promise((resolve, reject) => {
                axios.get(`/repo`, {params})
                .then( ({data}) => {
                    resolve(data.data)
                    return data.data
                }, err => {
                    reject(err)
                    return null
                })
            })
        }
    },
}
