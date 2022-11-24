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
                axios.get(`/repo/main`, {params})
                .then( ({data}) => {
                    resolve(data.data)
                    return data.data
                }, err => {
                    reject(err)
                    return null
                })
            })
        },

        servicios({ dispatch }, {IdTipoServicio}) {
            return dispatch('fetch', {
                resource: 'servicios',
                IdTipoServicio,
            })
        },

        paciente({ dispatch }, {IdPaciente}) {
            return dispatch('fetch', {
                resource: 'paciente',
                IdPaciente,
            })
        },

        pacientePorDocumento({ dispatch }, {NroDocumento, IdDocIdentidad=1}) {
            return dispatch('fetch', {
                resource: 'pacientePorDocumento',
                IdDocIdentidad,
                NroDocumento,
            })
        },
        medicosPorEspecialidad({ dispatch }, {IdEspecialidad}) {
            return dispatch('fetch', {
                resource: 'medicosPorEspecialidad',
                IdEspecialidad,
            })
        },
        medicosPorServicio({ dispatch }, {IdServicio}) {
            return dispatch('fetch', {
                resource: 'medicosPorServicio',
                IdServicio,
            })
        },
        camasPorServicio({ dispatch }, {IdServicio}) {
            return dispatch('fetch', {
                resource: 'camasPorServicio',
                IdServicio,
            })
        },

        tiposFinanciamientoPorFuente({ dispatch }, {IdFuenteFinanciamiento}) {
            return dispatch('fetch', {
                resource: 'tiposFinanciamientoPorFuente',
                IdFuenteFinanciamiento,
            })
        },

        serviciosSIS({ dispatch }, {IdTipoSexo, Edad}) {
            return dispatch('fetch', {
                resource: 'serviciosSIS',
                IdTipoSexo,
                Edad,
            })
        },

        diagnosticoPorCodigo({ dispatch }, {Codigo}) {
            return dispatch('fetch', {
                resource: 'diagnosticoPorCodigo',
                Codigo,
            })
        },

        filiacionSis({ dispatch }, {Codigo}) {
            return dispatch('fetch', {
                resource: 'diagnosticoPorCodigo',
                Codigo,
            })
        },

        paquetes({ dispatch }) {
            return dispatch('fetch', {
                resource: 'paquetes',
            })
        },

        preciosSaldosDinamic({ dispatch }, {IdTipoFinanciamiento, Items, IdFarmacia=null}) {
            return dispatch('fetch', {
                resource: 'preciosSaldosDinamic',
                IdTipoFinanciamiento,
                Items,
                IdFarmacia,
            })
        },
    },
}
