import store from './index'
export default {
    namespaced: true,

    state: {
        printerServerURL: null,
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
                const connection = state.connections.find(connection => connection.name?.toUpperCase() === printer.Conexion?.toUpperCase())
                if (connection) {
                    printer.Online = connection.status == 0
                    printer.OnlineStatus = connection.status_text
                }
            })
        },

        SET_PRINTER_SERVER_URL: (state, value) => {
            state.printerServerURL = value
        }
    },

    actions: {
        fetchPrinters({ commit, state }) {
            return new Promise((resolve, reject) => {
                axios.get(`/soporte/printers/printers`)
                    .then(({ data }) => {
                        commit('SET_PRINTERS', data)
                        resolve(data.data)
                    }, error => {
                        console.error('Error fetchPrinters', error.message)
                        resolve(null)
                    })
            })
        },

        fetchConnections({ commit, state }) {
            return new Promise((resolve, reject) => {

                if (state.loadingConnection) {
                    console.log('fetchConnections already running')
                    resolve(null)
                    return
                }

                state.loadingConnection = true

                axios.get(`/soporte/printers/connections`)
                    .then(({ data }) => {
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

        sendToPrintMany({ commit, state }, data) {
            let IdPrinterOficio = data.IdPrinterOficio;
            let IdPrinterTicket = data.IdPrinterTicket;
            let reportes = data.Reportes;
            reportes = reportes.map(x => {
                x.url = new URL(x.url, window.location.origin).href;
                return x
            });
            let tickets = reportes.filter(x => x.format == 'TICKET');
            let oficios = reportes.filter(x => x.format == 'OFICIO');
            let files = [];
            if (tickets.length > 0) {
                let printer = state.printers.find(x => x.IdImpresora == IdPrinterTicket);
                tickets.forEach(ticket => {
                    let copies = "copies=" + (ticket.copies || 1);
                    files.push({
                        url: ticket.url,
                        printer_name: printer.Conexion,
                        print_settings: ['check-printer', 'scale=shrink', copies],
                        authorization: store.getters.GET_API_TOKEN || ''
                    });
                });
            }
            if (oficios.length > 0) {
                let printer = state.printers.find(x => x.IdImpresora == IdPrinterOficio);
                oficios.forEach(oficio => {
                    let copies = "copies=" + (oficio.copies || 1);
                    files.push({
                        url: oficio.url,
                        printer_name: printer.Conexion,
                        print_settings: ['check-printer', 'scale=shrink', copies],
                        authorization: store.getters.GET_API_TOKEN || ''
                    });
                });
            }

            let userAgent = store.getters.GET_USER_ID + '|' + store.getters.GET_USER_FULLNAME
            const options = {
                // credentials: "omit",
                // mode: 'no-cors', // No-CORS mode
                method: 'POST', // Método de la petición
                headers: {
                    'Content-Type': 'application/json', // Tipo de contenido que se envía en el cuerpo de la petición
                    'Access-Control-Allow-Origin': '*',
                    'X-User-agent': userAgent
                },
                referrerPolicy: 'no-referrer', // No enviar el Referer
                body: JSON.stringify({ files }) // Convertir los datos a formato JSON antes de enviarlos
            };

            let url = new URL('/api/print/many', state.printerServerURL);

            return new Promise((resolve, reject) => {
                fetch(url.href, options)
                    .then((resp) => {
                        resolve(resp)
                    }, error => {
                        reject(error)
                    })
            })
        },

        sendToPrintOne({ commit, state }, data) {
            let printer = state.printers.find(x => x.Nombre == data.PrintName);
            // console.log(state.printers, data.PrintName, printer)
            let userAgent = store.getters.GET_USER_ID + '|' + store.getters.GET_USER_FULLNAME
            let body = {
                url: new URL(data.Url, window.location.origin).href,
                printer_name: printer.Conexion,
                print_settings: ['check-printer', 'scale=shrink'],
                authorization: store.getters.GET_API_TOKEN || ''
            }
            const options = {
                // credentials: "omit",
                // mode: 'no-cors', // No-CORS mode
                method: 'POST', // Método de la petición
                headers: {
                    'Content-Type': 'application/json', // Tipo de contenido que se envía en el cuerpo de la petición
                    'Access-Control-Allow-Origin': '*',
                    'X-User-agent': userAgent
                },
                referrerPolicy: 'no-referrer', // No enviar el Referer
                body: JSON.stringify(body) // Convertir los datos a formato JSON antes de enviarlos
            };

            let url = new URL('/api/print', state.printerServerURL);

            return new Promise((resolve, reject) => {
                fetch(url.href, options)
                    .then((resp) => {
                        resolve(resp)
                    }, error => {
                        reject(error)
                    })
            })
        }
    },
}
