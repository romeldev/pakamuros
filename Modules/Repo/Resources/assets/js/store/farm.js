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
                axios.get(`/repo/farm`, {params})
                .then( ({data}) => {
                    resolve(data.data)
                    return data.data
                }, err => {
                    reject(err)
                    return null
                })
            })
        },

        farmaciasParaRecetas({ dispatch }) {
            return dispatch('fetch', {
                resource: 'farmaciasParaRecetas',
            })
        },

        
    },
}
