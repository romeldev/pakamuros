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
                axios.get(`/repo/ubigeo`, {params})
                .then( ({data}) => {
                    resolve(data.data)
                    return data.data
                }, err => {
                    reject(err)
                    return null
                })
            })
        },

        departamentos({ dispatch }) {
            return dispatch('fetch', {
                resource: 'departamentos',
            })
        },
        provincias({ dispatch }, {IdDepartamento}) {
            return dispatch('fetch', {
                resource: 'provincias',
                IdDepartamento,
            })
        },
        distritos({ dispatch }, {IdProvincia}) {
            return dispatch('fetch', {
                resource: 'distritos',
                IdProvincia,
            })
        },
        centrosPoblados({ dispatch }, {IdDistrito}) {
            return dispatch('fetch', {
                resource: 'centrosPoblados',
                IdDistrito,
            })
        },
    },
}
