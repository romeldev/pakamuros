export default {
    namespaced: true,

    state: {
        printers: [],
        connections: [],

        loadingConnection: false,
    },

    mutations: {
        SET_PRINTERS: (state, value) => {
            state.printers = value.map(x => {
                return {
                    ...x,
                    value: x.IdImpresora,
                    text: x.Nombre
                }
            })
        },

        SET_CONNECTIONS: (state, value) => {
            state.connections = value

            state.printers.forEach(printer => {
                const connection = state.connections.find(connection => connection.name.toUpperCase() === printer.Conexion.toUpperCase())
                if (connection) {
                    printer.Online = connection.status==0
                    printer.OnlineStatus = connection.status_text
                }
            })
        },
    },

    actions: {
        fetchPrinters({commit, state}) {
            return new Promise((resolve, reject) => {
                axios.get(`/soporte/printers/printers`)
                .then( ({data}) => {
                    commit('SET_PRINTERS', data)
                    resolve(data.data)
                }, error => {
                    console.error('Error fetchPrinters', error.message)
                    resolve(null)
                })
            })
        },

        fetchConnections({commit, state}) {
            return new Promise((resolve, reject) => {

                if(state.loadingConnection) {
                    console.log('fetchConnections already running')
                    resolve(null)
                    return
                }

                state.loadingConnection = true

                axios.get(`/soporte/printers/connections`)
                .then( ({data}) => {
                    // console.log('fetchConnections succcess!')
                    commit('SET_CONNECTIONS', data)
                    resolve(data.data)
                })
                .catch(error => {
                    console.error('fetchConnections fail!')
                    resolve(null)
                })
                .finally(() => {
                    // console.log('fetchConnections finally')
                    state.loadingConnection = false
                })
            })
        },
    },
}
