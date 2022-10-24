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
        },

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

        buscarPacientePorDocumento({ dispatch }, {NroDocumento, IdDocIdentidad=1}) {
            return dispatch('fetchRepo', {
                service: 'buscarPacientePorDocumento',
                IdDocIdentidad,
                NroDocumento,
            })
        },

        getMedicosPorEspecialidad({ dispatch }, {IdEspecialidad}) {
            return dispatch('fetchRepo', {
                service: 'getMedicosPorEspecialidad',
                IdEspecialidad,
            })
        },

        getMedicosPorServicio({ dispatch }, {IdServicio}) {
            return dispatch('fetchRepo', {
                service: 'getMedicosPorServicio',
                IdServicio,
            })
        },

        getCamasPorServicio({ dispatch }, {IdServicio}) {
            return dispatch('fetchRepo', {
                service: 'getCamasPorServicio',
                IdServicio,
            })
        },
    },
}
