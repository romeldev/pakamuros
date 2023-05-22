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

        // paquetesFarmacia({ dispatch }) {
        //     return dispatch('fetch', {
        //         resource: 'paquetesFarmacia',
        //     })
        // },

        // paquetesServicios({ dispatch }) {
        //     return dispatch('fetch', {
        //         resource: 'paquetesServicios',
        //     })
        // },

        paquetes({ dispatch }) {
            return dispatch('fetch', {
                resource: 'catalogoPaquetes',
            })
        },

        medicamentos({ dispatch }) {
            return dispatch('fetch', {
                resource: 'medicamentos',
            })
        },

        procedimientos({ dispatch }) {
            return dispatch('fetch', {
                resource: 'procedimientos',
            })
        },
    },
}
