export default {
    namespaced: true,

    state: {
        IdAtencion: null,
        orden: {},
        ordenLoaded: false,

        atencion: {},
        atencionLoaded: false,

        paciente: {},
        pacienteLoaded: false,

        consulta: {},
        consultaLoaded: false,

        diagnosticos: [],
        diagnosticosLoaded: false,

        diagnosticosEgreso: [],
        diagnosticosEgresoLoaded: false,

        datosOrden: [],
        datosOrdenLoaded: false,

        recetasFarm: [],
        recetasFarmLoaded: false,

        recetasServ: [],
        recetasServLoaded: false,

        procedimientos: [],
        procedimientosLoaded: false,

        historial: [],
        historialLoaded: false,

        servicioIngreso:{},
        servicioIngresoLoaded:false,


        canNavCe: true,

        contrareferencia: {},
        contrareferenciaLoaded: false,

        referencia: {},
        referenciaLoaded: false,

        fua: {},
        fuaLoaded: false,

        his: {},
        hisLoaded: false,

        docInformeProcedimiento: {},
        docInformeProcedimientoLoaded: false,

        ria: 0,
    },

    getters: {
        editable: (state) => {
            return false
        },
    },

    mutations: {

        SET_CAN_NAV_CE: (state, value) => {
            state.canNavCe = value
        },

        SET_ID_ATENCION: (state, value) => {
            state.IdAtencion = value
        },

        SET_ATENCION: (state, value) => {
            state.atencion = value
            state.atncionLoaded = true
        },

        SET_ORDEN: (state, value) => {
            state.orden = value
            state.ordenLoaded = true
        },

        SET_PACIENTE: (state, value) => {
            state.paciente = value
            state.pacienteLoaded = true
        },

        SET_DIAGNOSTICOS: (state, value) => {
            state.diagnosticos = value
            state.diagnosticosLoaded = true
        },

        SET_DIAGNOSTICOSEGRESO: (state, value) => {
            state.diagnosticosEgreso = value
            state.diagnosticosEgresoLoaded = true
        },

        SET_RECETAS_FARM: (state, value) => {
            state.recetasFarm = value
            state.recetasFarmLoaded = true
        },

        SET_RECETAS_SERV: (state, value) => {
            state.recetasServ = value
            state.recetasServLoaded = true
        },

        SET_PROCEDIMIENTOS: (state, value) => {
            state.procedimientos = value
            state.procedimientosLoaded = true
        },

        SET_CONSULTA: (state, value) => {
            state.consulta = value
            state.consultaLoaded = true
        },

        SET_EGRESO: (state, value) => {
            state.orden.Egreso = value
        },

        SET_DATOS_ORDEN: (state, value) => {
            state.datosOrden = value
        },

        SET_ANTECEDENTES: (state, value) => {
            state.atencion.Antecedentes = value
        },

        SET_EXAMEN_FISICO: (state, value) => {
            state.atencion.ExamenFisico = value
        },

        SET_ANAMNESIS: (state, value) => {
            state.atencion.Anamnesis = value
        },

        SET_ID_FUA: (state, value) => {
            state.atencion.IdFua = value
        },

        SET_HISTORIAL: (state, value) => {
            state.historial = value
            state.historialLoaded = true
        },

        SET_ATENCION_PROP: (state, {prop, value}) => {
            // console.log('SET_ATENCION_PROP', prop, value)
            state.atencion[prop] = value
        },

        SET_CONTRAREFERENCIA: (state, value={}) => {
            state.contrareferencia = value
            state.contrareferenciaLoaded = true
        },

        SET_REFERENCIA: (state, value={}) => {
            state.referencia = value
            state.referenciaLoaded = true
        },


        SET_FUA: (state, value={}) => {
            state.fua = value
            state.fuaLoaded = true
        },

        SET_HIS: (state, value={}) => {
            state.his = value
            state.hisLoaded = true
        },

        SET_DOC_INFORME_PROCEDIMIENTO: (state, value={}) => {
            state.docInformeProcedimiento = value
            state.docInformeProcedimientoLoaded = true
        },

        SET_RIA: (state, value) =>  state.ria = value,

        RESET_STATE: (state) => {
            state.IdAtencion = null
            state.orden = {}
            state.ordenLoaded = false

            state.atencion = {}
            state.atencion = false

            state.diagnosticos = [],
            state.diagnosticosLoaded = false

            state.diagnosticosEgreso = [],
            state.diagnosticosEgresoLoaded = false

            state.paciente = {}
            state.pacienteLoaded = false

            state.recetasFarm = []
            state.recetasFarmLoaded = false

            state.recetasServ = []
            state.recetasServLoaded = false

            state.datosOrden =  {},
            state.datosOrdenLoaded = false,

            state.consulta = {}
            state.consultaLoaded = false

            state.procedimientos = []
            state.procedimientosLoaded = false

            state.historial = []
            state.historialLoaded = false

            state.canNavCe = true

            state.contrareferencia = {}
            state.contrareferenciaLoaded = false

            state.referencia = {}
            state.referenciaLoaded = false

            state.fua = {}
            state.fuaLoaded = false

            state.his = {}
            state.hisLoaded = false

            state.docInformeProcedimiento = {}
            state.docInformeProcedimientoLoaded = false

            state.ria = 0
        },
    },

    actions: {
        fetch( store, {url, method, data={}, params={}} ) {
            return new Promise((resolve, reject) => {
                axios({ method, url, data, params})
                .then( ({data}) => {
                    resolve(data.data ?? data)
                    return data.data ?? data
                }, err => {
                    reject(err)
                    return null
                })
            })
        },

        resetState({commit}) {
            commit('RESET_STATE')
        },

        fetchAtencion({ dispatch, commit, state }, IdOrden) {

            //commit('SET_ID_ATENCION', IdAtencion)

            var url = `/procedimiento/ordenes/${IdOrden}`
            if(state.ria) url += '?ria=1'

            return dispatch('fetch', {
                url: url,
                method: 'GET',
            }).then( data => {
                //commit('SET_CONSULTA', data.Consulta)
                commit('SET_PACIENTE', data.Atencion.Paciente)
                commit('SET_DIAGNOSTICOS', data.Diagnosticos)
                commit('SET_DIAGNOSTICOSEGRESO', data.DiagnosticosEgreso)

                commit('SET_DATOS_ORDEN', data.DatosOrden)

                commit('SET_PROCEDIMIENTOS', data.Procedimientos)
                commit('SET_RECETAS_FARM', data.RecetasFarm)
                commit('SET_RECETAS_SERV', data.RecetasServ)

                commit('SET_CONTRAREFERENCIA', data.Atencion.Contrareferencia)
                delete data.Atencion.Contrareferencia

                commit('SET_REFERENCIA', data.Atencion.Referencia)
                delete data.Atencion.Referencia

                commit('SET_FUA', data.Atencion.Fua)
                delete data.Atencion.Fua

                commit('SET_HIS', data.Atencion.His)
                delete data.Atencion.His

                commit('SET_DOC_INFORME_PROCEDIMIENTO', data.DocInformeProcedimiento)
                delete data.DocInformeProcedimiento

                commit('SET_ATENCION', data.Atencion)

                commit('SET_ORDEN', data)

            })
        },

        fetchRecetasFarm({ dispatch, commit, state }) {
            return dispatch('fetch', {
                url: `/common/receta-farms?IdAtencion=${state.IdAtencion}`,
                method: 'GET',
            }).then( data => {
                commit('SET_RECETAS_FARM', data)
            })
        },

        fetchRecetasServ({ state, dispatch, commit }) {
            return dispatch('fetch', {
                url: `/common/receta-servs?IdAtencion=${state.IdAtencion}`,
                method: 'GET',
            }).then( data => {
                commit('SET_RECETAS_SERV', data)
            })
        },

        fetchConsulta({ state, dispatch, commit }) {
            return dispatch('fetch', {
                url: `/externa/atenciones/${state.IdAtencion}/consulta`,
                method: 'GET',
            }).then( data => {
                commit('SET_CONSULTA', data)
            })
        },


        fetchHistorial({ state, commit }) {
            return new Promise((resolve, reject) => {
                axios.get(`/externa/atenciones/${state.IdAtencion}/historial`)
                .then( ({data}) => {
                    commit('SET_HISTORIAL', data.data)
                    resolve(data.data)
                }, error => {
                    console.error('fetchTerapias', error.message)
                    reject([])
                })
            })
        },


        // GET DE DATOS

        getAtencion({dispatch, state}, IdOrden) {
            if(state.ordenLoaded) {
                return state.orden
            }else {
                return dispatch('fetchAtencion', IdOrden)
            }
        },

        getRecetasFarm({dispatch, state}) {
            if(state.recetasFarmLoaded) {
                return state.recetasFarm
            }else {
                return dispatch('fetchRecetasFarm')
            }
        },

        getRecetasServ({dispatch, state}) {
            if(state.recetasServLoaded) {
                return state.recetasServ
            }else {
                return dispatch('fetchRecetasServ')
            }
        },

        getConsulta({dispatch, state}) {
            if(state.consultaLoaded) {
                return state.consulta
            }else {
                return dispatch('fetchConsulta')
            }
        },


        getHistorial({dispatch, state}) {
            if(state.historialLoaded) {
                return state.historial
            }else {
                return dispatch('fetchHistorial')
            }
        },

    },
}
