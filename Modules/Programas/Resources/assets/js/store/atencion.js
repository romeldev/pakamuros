

export default {
    namespaced: true,

    state: {
        IdAtencion: null,
        atencion: {},
        atencionLoaded: false,

        paciente: {},
        pacienteLoaded: false,

        controlGestante: {},
        controlGestanteLoaded: false,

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

        procedimientos: [],
        procedimientosLoaded: false,

        historial: [],
        historialLoaded: false,

        canNavCe: true,

        periodoMaterno: null,
        periodosMaternoLoaded: false,

        historiaMaterna: null,
        historiaMaternaLoaded: false,

        gestanteControles: null,
        gestanteControlesLoaded: false,

        
    },

    getters: {
        // GET_DEMO: (state) => state.someValue,

        IdPrograma: (state) => {
            return state.consulta.EsControlGestante===true? 1: null
        },

        canEdit: (state, getters, rootState, rootGetters) => {
            // #entrar al store de auth.js
            const user = rootGetters.GET_USER

            const IdMedicoUsuario = user.medico?.IdMedico || null

            const IdMedicoIngreso = state.atencion.IdMedicoIngreso || null

            return state.periodoMaterno!==null && IdMedicoIngreso===IdMedicoUsuario 
        }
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

        SET_PERIODO_MATERNO: (state, value) => {
            state.periodoMaterno = value
            state.periodosMaternoLoaded = true
        },

        SET_CONTROL_GESTANTE: (state, value) => {
            state.controlGestante = value
            state.controlGestanteLoaded = true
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

        SET_HISTORIA_MATERNA: (state, value) => {
            state.historiaMaterna = value
            state.historiaMaternaLoaded = true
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

            state.controlGestante = {}
            state.controlGestanteLoaded = false

            state.recetasFarm = []
            state.recetasFarmLoaded = false

            state.recetasServ = []
            state.recetasServLoaded = false

            state.consulta = {}
            state.consultaLoaded = false


            state.interconsultas = []
            state.interconsultasLoaded = false

            state.solicitudesProcedimientos = []
            state.solicitudesProcedimientosLoaded = false

            state.procedimientos = []
            state.procedimientosLoaded = false

            state.historial = []
            state.historialLoaded = false

            state.canNavCe = true

            state.historiaMaterna = null
            state.historiaMaternaLoaded = false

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

        fetchAtencion({ commit }, IdAtencion) {
            commit('SET_ID_ATENCION', IdAtencion)

            return new Promise((resolve, reject) => {
                axios.get(`/programas/atenciones/${IdAtencion}`)
                .then( res => {

                    let atencion = res.data.data

                    const paciente = atencion.Paciente
                    const controlGestante = atencion.ControlGestante
                    const periodoMaterno = atencion.PeriodoMaterno
                    const historiaMaterna = atencion.HistoriaMaterna

                    delete atencion.Paciente
                    delete atencion.ControlGestante
                    delete atencion.PeriodosMaterno
                    delete atencion.HistoriaMaterna

                    commit('SET_ATENCION', atencion)
                    commit('SET_PACIENTE', paciente)
                    commit('SET_CONTROL_GESTANTE', controlGestante)
                    commit('SET_PERIODO_MATERNO', periodoMaterno)
                    commit('SET_HISTORIA_MATERNA', historiaMaterna)
                    resolve(res.data.data)
                }, error => {
                    console.error('fetchAtencion', error.message)
                    resolve(null)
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
    },
}
