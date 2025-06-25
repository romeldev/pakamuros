export default {
    namespaced: true,

    state: {
        IdAtencion: null,
        atencion: {
            Paciente: {},
            Egreso: {},
            Antecedentes: {},
            ExamenFisico: {},
            Anamnesis: {},
        },
        atencionLoaded: false,

        paciente: {},
        pacienteLoaded: false,

        consulta: {},
        consultaLoaded: false,

        diagnosticos: [],
        diagnosticosLoaded: false,

        diagnosticosEgreso: [],
        diagnosticosEgresoLoaded: false,

        datosAdicionales: [],
        datosAdicionalesLoaded: false,

        recetasFarm: [],
        recetasFarmLoaded: false,

        procedimientos: [],
        procedimientosLoaded: false,

        historial: [],
        historialLoaded: false,

        servicioIngreso:{},
        servicioIngresoLoaded:false,


        canNavCe: true,

        contrareferencia: {},
        contrareferenciaLoaded: false,

        fua: {},
        fuaLoaded: false,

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
            state.atencionLoaded = true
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

        SET_PROCEDIMIENTOS: (state, value) => {
            state.procedimientos = value
            state.procedimientosLoaded = true
        },

        SET_CONSULTA: (state, value) => {
            state.consulta = value
            state.consultaLoaded = true
        },

        SET_EGRESO: (state, value) => {
            state.atencion.Egreso = value
        },

        SET_DATOS_ADICIONALES: (state, value) => {
            state.datosAdicionales = value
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

        SET_FUA: (state, value={}) => {
            state.fua = value
            state.fuaLoaded = true
        },

        SET_DOC_INFORME_PROCEDIMIENTO: (state, value={}) => {
            state.docInformeProcedimiento = value
            state.docInformeProcedimientoLoaded = true
        },

        SET_RIA: (state, value) =>  state.ria = value,

        RESET_STATE: (state) => {
            state.IdAtencion = null
            state.atencion = { paciente: {} }
            state.atencionLoaded = false

            state.diagnosticos = [],
            state.diagnosticosLoaded = false

            state.diagnosticosEgreso = [],
            state.diagnosticosEgresoLoaded = false

            state.paciente = {}
            state.pacienteLoaded = false

            state.recetasFarm = []
            state.recetasFarmLoaded = false

            state.datosAdicionales =  {},
            state.datosAdicionalesLoaded = false,

            state.consulta = {}
            state.consultaLoaded = false

            state.procedimientos = []
            state.procedimientosLoaded = false

            state.historial = []
            state.historialLoaded = false

            state.canNavCe = true

            state.contrareferencia = {}
            state.contrareferenciaLoaded = false

            state.fua = {}
            state.fuaLoaded = false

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

        fetchAtencion({ dispatch, commit, state }, IdAtencion) {

            commit('SET_ID_ATENCION', IdAtencion)

            var url = `/procedimiento/atenciones/${IdAtencion}`
            if(state.ria) url += '?ria=1'

            return dispatch('fetch', {
                url: url,
                method: 'GET',
            }).then( data => {
                commit('SET_CONSULTA', data.Consulta)
                commit('SET_PACIENTE', data.Paciente)
                commit('SET_DIAGNOSTICOS', data.Diagnosticos)
                commit('SET_DIAGNOSTICOSEGRESO', data.DiagnosticosEgreso)

                commit('SET_DATOS_ADICIONALES', data.DatosAdicionales)

                commit('SET_PROCEDIMIENTOS', data.Procedimientos)
                commit('SET_RECETAS_FARM', data.RecetasFarm)

                commit('SET_CONTRAREFERENCIA', data.Contrareferencia)
                delete data.Contrareferencia

                commit('SET_FUA', data.Fua)
                delete data.Fua

                commit('SET_DOC_INFORME_PROCEDIMIENTO', data.DocInformeProcedimiento)
                delete data.DocInformeProcedimiento

                commit('SET_ATENCION', data)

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

        getAtencion({dispatch, state}, IdAtencion) {
            if(state.atencionLoaded) {
                return state.atencion
            }else {
                return dispatch('fetchAtencion', IdAtencion)
            }
        },

        getRecetasFarm({dispatch, state}) {
            if(state.recetasFarmLoaded) {
                return state.recetasFarm
            }else {
                return dispatch('fetchRecetasFarm')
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
