export const printserver = {
    namespaced: true,

    state: {
        config: {
            icon: 'mdi-printer',
            title: 'Impresion',
            open: false,
            printName: null,
            url: null,
        },
    },

    mutations: {
        SET_CONFIG: (state, value) => {
            Object.assign(state.config, value)
            // console.log('SET_CONFIG', value, state.config)
        },
    },

    actions: {
        fetch( store, {url, method, data={}, params={}} ) {
            return new Promise((resolve, reject) => {
                window.axios({ method, url, data, params})
                .then( ({data}) => {
                    resolve(data.data)
                    return data.data
                }, err => {
                    reject(err)
                    return null
                })
            })
        },

        open({ commit }, data) {
            data.open = true
            commit('SET_CONFIG', data)
        },

        close({ commit }) {
            const data = {
                icon: 'mdi-printer',
                title: 'Impresion',
                open: false,
                printName: null,
                url: null,
            }
            commit('SET_CONFIG', data)
        },

        print({ dispatch, commit }, IdAtencion) {
            commit('SET_ID_ATENCION', IdAtencion)
            return dispatch('fetch', {
                url: `/emergencia/atenciones/${IdAtencion}/info`,
                method: 'GET',
                params: { IdAtencion },
            }).then( data => {
                commit('SET_ATENCION', data)
                commit('SET_ESTANCIAS', data.estancias)
                // dispatch('getEstancias')
            })
        },
    },
}
