export default {
    namespaced: true,
    state: {

    },
    getters: {

    },
    mutations: {

    },
    actions: {
        fetch( store, params ) {
            return new Promise((resolve, reject) => {
                axios.get(`/repo/fact`, {params})
                .then( ({data}) => {
                    resolve(data.data)
                    return data.data
                }, err => {
                    reject(err)
                    return null
                })
            })
        },

        deudasAnterioresAtenciones({ dispatch }, {IdPaciente, IdAtencion=null}) {
            return dispatch('fetch', {
                resource: 'deudasAnterioresAtenciones',
                IdPaciente,
                IdAtencion,
            })
        },
    },
}
