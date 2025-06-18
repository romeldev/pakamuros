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

        recetasFarm: [],
        recetasFarmLoaded: false,

        recetasServ: [],
        recetasServLoaded: false,

        interconsultas: [],
        interconsultasLoaded: false,

        solicitudesProcedimientos: [],
        solicitudesProcedimientostasLoaded: false,

        ordenesTerapias: [],
        ordenesTerapiasLoaded: false,

        procedimientos: [],
        procedimientosLoaded: false,

        historial: [],
        historialLoaded: false,

        odontoEvaluacion: {},
        odontoEvaluacionLoaded: false,

        servicioIngreso:{},
        servicioIngresoLoaded:false,


        canNavCe: true,

        otrasActividades: [],
        otrasActividadesLoaded: false,

        contrareferencia: {},
        contrareferenciaLoaded: false,

        referencia: {},
        referenciaLoaded: false,

        fua: {},
        fuaLoaded: false,

        his: {},
        hisLoaded: false,

        historiaCe: {},
        historiaCeLoaded: false,

        labs: [],
        labsLoaded:false,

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

        SET_RECETAS_FARM: (state, value) => {
            state.recetasFarm = value
            state.recetasFarmLoaded = true
        },

        SET_RECETAS_SERV: (state, value) => {
            state.recetasServ = value
            state.recetasServLoaded = true
        },

        SET_INTERCONSULTAS: (state, value) => {
            state.interconsultas = value
            state.interconsultasLoaded = true
        },

        SET_SOLICITUDES_PROCEDIMIENTOS: (state, value) => {
            state.solicitudesProcedimientos = value
            state.solicitudesProcedimientosLoaded = true
        },

        SET_PROCEDIMIENTOS: (state, value) => {
            state.procedimientos = value
            state.procedimientosLoaded = true
        },

        SET_CONSULTA: (state, value) => {
            state.consulta = value
            state.consultaLoaded = true
        },

        SET_ORDENES_TERAPIAS: (state, value) => {
            state.ordenesTerapias = value
            state.ordenesTerapiasLoaded = true
        },

        SET_EGRESO: (state, value) => {
            state.atencion.Egreso = value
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

        SET_ODONTO_EVALUACION: (state, value) => {
            state.odontoEvaluacion = value
            state.odontoEvaluacionLoaded = true
        },

        SET_ACTIVIDADES: (state, value) => {
            state.otrasActividades = value
            state.otrasActividadesLoaded = true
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

        SET_HISTORIA_CE: (state, value={}) => {
            state.historiaCe = value
            state.historiaCeLoaded = true
        },

        SET_LABS:(state, value={}) =>{
            state.labs = value
            state.labsLoaded = true
        },

        SET_RIA: (state, value) =>  state.ria = value,

        RESET_STATE: (state) => {
            state.IdAtencion = null
            state.atencion = { paciente: {} }
            state.atencionLoaded = false

            state.diagnosticos = [],
            state.diagnosticosLoaded = false

            state.paciente = {}
            state.pacienteLoaded = false

            state.recetasFarm = []
            state.recetasFarmLoaded = false

            state.recetasServ = []
            state.recetasServLoaded = false

            state.consulta = {}
            state.consultaLoaded = false

            state.ordenesTerapias = []
            state.ordenesTerapiasLoaded = false

            state.interconsultas = []
            state.interconsultasLoaded = false

            state.solicitudesProcedimientos = []
            state.solicitudesProcedimientosLoaded = false

            state.procedimientos = []
            state.procedimientosLoaded = false

            state.historial = []
            state.historialLoaded = false

            state.odontoEvaluacion = {}
            state.odontoEvaluacionLoaded = false

            state.canNavCe = true

            state.otrasActividades = [], //His
            state.otrasActividadesLoaded = false //His

            state.contrareferencia = {}
            state.contrareferenciaLoaded = false

            state.referencia = {}
            state.referenciaLoaded = false

            state.fua = {}
            state.fuaLoaded = false

            state.his = {}
            state.hisLoaded = false

            state.historiaCe = {}
            state.historiaCeLoaded = false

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

            var url = `/externa/atenciones/${IdAtencion}`
            if(state.ria) url += '?ria=1'

            return dispatch('fetch', {
                url: url,
                method: 'GET',
            }).then( data => {
                commit('SET_CONSULTA', data.Consulta)
                commit('SET_PACIENTE', data.Paciente)
                commit('SET_DIAGNOSTICOS', data.Diagnosticos)

                commit('SET_RECETAS_FARM', data.RecetasFarm)
                commit('SET_RECETAS_SERV', data.RecetasServ)

                commit('SET_INTERCONSULTAS', data.Interconsultas)
                commit('SET_SOLICITUDES_PROCEDIMIENTOS', data.SolicitudesProcedimientos)
                commit('SET_ORDENES_TERAPIAS', data.OrdenesTerapias)
                commit('SET_PROCEDIMIENTOS', data.Procedimientos)
                commit('SET_ODONTO_EVALUACION', data.OdontoEvaluacion)

                commit('SET_ACTIVIDADES', data.OtrasActividades) //His

                commit('SET_CONTRAREFERENCIA', data.Contrareferencia)
                delete data.Contrareferencia

                commit('SET_REFERENCIA', data.Referencia)
                delete data.Referencia

                commit('SET_FUA', data.Fua)
                delete data.Fua

                commit('SET_HIS', data.His)
                delete data.His

                commit('SET_HISTORIA_CE', data.HistoriaCe)
                delete data.HistoriaCe

                commit('SET_ATENCION', data)

            })
        },
        //Para Farmacia e Insumos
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

        fetchInterconsultas({ state, dispatch, commit }) {
            return dispatch('fetch', {
                url: `/common/interconsultas?IdAtencion=${state.IdAtencion}`,
                method: 'GET',
            }).then( data => {
                commit('SET_INTERCONSULTAS', data)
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

        fetchTerapias({ state, dispatch, commit }) {
            return new Promise((resolve, reject) => {
                axios.get(`/rehabilitacion/ordenes-ordenesTerapias?IdAtencion=${state.IdAtencion}`)
                .then( ({data}) => {
                    commit('SET_ORDENES_TERAPIAS', data.data)
                    resolve(data.data)
                }, error => {
                    console.error('fetchTerapias', error.message)
                    reject([])
                })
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

        fetchLabs({ state, dispatch, commit }){
            return dispatch('fetch', {
                url: `/externa/common`,
                method: 'GET',
                params: {service: "getLabs"}
            }).then( data => {
                commit('SET_LABS', data)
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
        //Para Farmacia y Servicios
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


        getInterconsultas({dispatch, state}) {
            if(state.interconsultasLoaded) {
                return state.interconsultas
            }else {
                return dispatch('fetchInterconsultas')
            }
        },

        getConsulta({dispatch, state}) {
            if(state.consultaLoaded) {
                return state.consulta
            }else {
                return dispatch('fetchConsulta')
            }
        },

        getTerapias({dispatch, state}) {
            if(state.ordenesTerapiasLoaded) {
                return state.ordenesTerapias
            }else {
                return dispatch('fetchTerapias')
            }
        },


        getHistorial({dispatch, state}) {
            if(state.historialLoaded) {
                return state.historial
            }else {
                return dispatch('fetchHistorial')
            }
        },

        getLabs({dispatch, state}) {
            if(state.labsLoaded) {
                return state.labs
            }else {
                return dispatch('fetchLabs')
            }
        },

    },
}
