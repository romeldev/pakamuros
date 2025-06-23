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

        procedimientos: [],
        procedimientosLoaded: false,

        servicioIngreso:{},
        servicioIngresoLoaded:false,

        canNavTopico: true,

        otrasActividades: [],
        otrasActividadesLoaded: false,

        fua: {},
        fuaLoaded: false,

        his: {},
        hisLoaded: false,

        reporteTopico: {},
        reporteTopicoLoaded: false,

        ria: 0,
    },

    getters: {
        editable: (state) => {
            return false
        },
    },

    mutations: {

        SET_CAN_NAV_TOPICO: (state, value) => {
            state.canNavTopico = value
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

        SET_MOTIVO: (state, value) => {
        // Actualización inmutable del motivo
            state.atencion = { 
                ...state.atencion, 
                Motivo: value 
            }
        },
        
        SET_CONSULTA: (state, value) => {
            state.consulta = value
            state.consultaLoaded = true
        },

        SET_INFORME_TOPICO: (state, value={}) => {
            state.reporteTopico = value
            state.reporteTopicoLoaded = true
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

        SET_EGRESO: (state, value) => {
            state.atencion.Egreso = value
        },

        SET_ID_FUA: (state, value) => {
            state.atencion.IdFua = value
        },

        SET_HISTORIAL: (state, value) => {
            state.historial = value
            state.historialLoaded = true
        },

        SET_ACTIVIDADES: (state, value) => {
            state.otrasActividades = value
            state.otrasActividadesLoaded = true
        },

        SET_ATENCION_PROP: (state, {prop, value}) => {
            // console.log('SET_ATENCION_PROP', prop, value)
            state.atencion[prop] = value
        },

        SET_FUA: (state, value={}) => {
            state.fua = value
            state.fuaLoaded = true
        },

        SET_HIS: (state, value={}) => {
            state.his = value
            state.hisLoaded = true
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
            
            state.consulta = {}
            state.consultaLoaded = false

            state.recetasFarm = []
            state.recetasFarmLoaded = false

            state.recetasServ = []
            state.recetasServLoaded = false

            state.procedimientos = []
            state.procedimientosLoaded = false

            state.canNavTopico = true

            state.motivo
            state.motivoLoaded = false

            state.otrasActividades = [], //His
            state.otrasActividadesLoaded = false //His

            state.fua = {}
            state.fuaLoaded = false

            state.his = {}
            state.hisLoaded = false

            state.reporteTopico = {}
            state.reporteTopicoLoaded = false

            state.ria = 0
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

        fetchAtencion({ dispatch, commit, state }, IdAtencion) {
            commit('SET_ID_ATENCION', IdAtencion)

            var url = `/topico/atenciones/${IdAtencion}`
            if(state.ria) url += '?ria=1'

            return dispatch('fetch', {
                url: url,
                method: 'GET',
            }).then( data => {
                // commit('SET_MOTIVO', data.Motivo)
                commit('SET_CONSULTA', data.Consulta)
                commit('SET_PACIENTE', data.Paciente)
                commit('SET_DIAGNOSTICOS', data.Diagnosticos)

                commit('SET_RECETAS_FARM', data.RecetasFarm)
                commit('SET_RECETAS_SERV', data.RecetasServ)

                commit('SET_PROCEDIMIENTOS', data.Procedimientos)

                commit('SET_ACTIVIDADES', data.OtrasActividades) //His

                commit('SET_INFORME_TOPICO', data.ReporteTopico)
                delete data.ReporteTopico

                commit('SET_FUA', data.Fua)
                delete data.Fua

                commit('SET_HIS', data.His)
                delete data.His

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
        fetchSoloDiagnosticos({ commit, state, dispatch }) {
            return dispatch('fetch', {
                url: `/topico/atenciones/${state.IdAtencion}`,
                method: 'GET',
            }).then(data => {
                // Actualiza solo los diagnósticos
                commit('SET_DIAGNOSTICOS', data.Diagnosticos);
                // Devuelve solo los diagnósticos para uso posterior
                return data.Diagnosticos; 
            });
        },
        fetchConsulta({ state, dispatch, commit }) {
            return dispatch('fetch', {
                url: `/topico/atenciones/${state.IdAtencion}/consulta`,
                method: 'GET',
            }).then( data => {
                commit('SET_CONSULTA', data)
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

        getConsulta({dispatch, state}) {
            if(state.consultaLoaded) {
                return state.consulta
            }else {
                return dispatch('fetchConsulta')
            }
        },

    },
}
