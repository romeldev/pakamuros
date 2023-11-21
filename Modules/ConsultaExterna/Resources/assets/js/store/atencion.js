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


        canNavCe: true,

        periodoGestante: { entrevista: {}, controles: [] },
        periodoGestanteLoaded: false,

        gestantePeriodo: null,
        gestantePeriodoLoaded: false,

        gestanteControles: null,
        gestanteControlesLoaded: false,
    },

    getters: {
        // GET_DEMO: (state) => state.someValue,

        IdPrograma: (state) => {
            return state.consulta.EsControlGestante===true? 1: null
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

            state.paciente.EsGestante = value.PacienteEsGestante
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

        SET_PERIODO_GESTANTE: (state, value) => {
            state.periodoGestante = value
            state.periodoGestanteLoaded = true
        },

        SET_GESTANTE_PERIODO: (state, value) => {
            state.gestantePeriodo = value
            state.gestantePeriodoLoaded = true
        },

        SET_GESTANTE_CONTROLES: (state, value) => {
            state.gestanteControles = value
            state.gestanteControlesLoaded = true
        },

        SET_UPDATE_CONTROL: (state, value) => {
            const index = state.gestanteControles.findIndex( c => c.IdControl === value.IdControl )
            if(index !== -1) {
                state.gestanteControles.splice(index, 1, value)
            }
        },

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

            state.canNavCe = true

            state.periodoGestante = { entrevista: {}, controles: [] }
            state.periodoGestanteLoaded = false


            state.gestantePeriodo = null
            state.gestantePeriodoLoaded = false

            state.gestanteControles = []
            state.gestanteControlesLoaded = false
        },
    },

    actions: {
        fetch( store, {url, method, data={}, params={}} ) {
            return new Promise((resolve, reject) => {
                axios({ method, url, data, params})
                .then( ({data}) => {
                    resolve(data.data)
                    return data.data
                }, err => {
                    reject(err)
                    return null
                })
            })
        },

        resetState({commit}) {
            commit('RESET_STATE')
        },

        fetchAtencion({ dispatch, commit }, IdAtencion) {
            commit('SET_ID_ATENCION', IdAtencion)
            return dispatch('fetch', {
                url: `/externa/atenciones/${IdAtencion}`,
                method: 'GET',
            }).then( data => {
                commit('SET_ATENCION', data)
                commit('SET_CONSULTA', data.Consulta)
                commit('SET_PACIENTE', data.Paciente)
                commit('SET_DIAGNOSTICOS', data.Diagnosticos)

                commit('SET_RECETAS_FARM', data.RecetasFarm)
                commit('SET_RECETAS_SERV', data.RecetasServ)
                commit('SET_INTERCONSULTAS', data.Interconsultas)
                commit('SET_SOLICITUDES_PROCEDIMIENTOS', data.SolicitudesProcedimientos)
                commit('SET_ORDENES_TERAPIAS', data.OrdenesTerapias)
                commit('SET_PROCEDIMIENTOS', data.Procedimientos)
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

        fetchGestantePeriodo({ state, commit }) {
            return new Promise((resolve, reject) => {

                if(!state.consulta.IdPeriodoGestante){
                    reject(null)
                    return
                }

                axios.get(`/externa/gestante-periodos/${state.consulta.IdPeriodoGestante}`)
                .then( ({data}) => {
                    const controles = data.data.Controles
                    const periodo = data.data
                    delete periodo.Controles
                    commit('SET_GESTANTE_PERIODO', periodo)
                    commit('SET_GESTANTE_CONTROLES', controles)
                    resolve(data.data)
                }, error => {
                    console.error('fetchGestantePeriodo', error.message)
                    reject(null)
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

        getGestantePeriodo({dispatch, state}) {
            if(state.gestantePeriodoLoaded) {
                return state.gestantePeriodo
            }else {
                return dispatch('fetchGestantePeriodo')
            }
        },
    },
}
