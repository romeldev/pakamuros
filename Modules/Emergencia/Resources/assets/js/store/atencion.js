import { filter } from "lodash";

export default {
    namespaced: true,

    state: {
        IdAtencion: null,
        atencion: { paciente: {} },
        atencionLoaded: false,

        paciente: {},
        pacienteLoaded: false,

        estancias: [],
        estanciasLoaded: false,

        evoluciones: [],
        evolucionesLoaded: false,

        consultaEmergencia: {},
        consultaRapidaLoaded: false,

        triaje: {},
        triajeLoaded: false,

        diagnosticos: [],
        diagnosticosLoaded: false,

        recetas: [],
        recetasLoaded: false,


        recetasFarm: [],
        recetasFarmLoaded: false,

        recetasServ: [],
        recetasServLoaded: false,

        alergias: [],
        alergiasLoaded: false,

        emerHospi: {},
        emerHospiLoaded: false,

        alta: null,

        estanciaActual: null,
    },

    getters: {
        GET_APPNAME: (state) => state.appname,

        GET_ESTANCIA_ACTUAL: (state) => {
            const estancias = state.estancias.filter(estancia => estancia.IdAtencion === state.IdAtencion);
            return estancias.at(0) ||{}
        },

        GET_EVOLUCION_ACTUAL: (state) => {
            const evoluciones = state.evoluciones.filter(evo => evo.IdAtencion === state.IdAtencion);
            return evoluciones.at(0) ||{}
        },

        GET_EVOLUCION_CERO: (state) => {
            const evoluciones = state.evoluciones.filter(evo => evo.IdAtencion === state.IdAtencion);
            return evoluciones.at(-1) ||{}
        },

        GET_ESTANCIA_INGRESO: (state) => {
            const estancias = state.estancias.filter(estancia => estancia.IdAtencion === state.IdAtencion);
            return estancias.at(-1) ||{}
        },

        GET_EVOLUCION_CERO_ATENCION: (state) => (IdAtencion) => {
            const evoluciones = state.evoluciones.filter(evo => evo.IdAtencion === IdAtencion);
            return evoluciones.at(-1) || {};
        },

        GET_EVOLUCION_ENFERMEDAD_ACTUAL: (state) =>{
            const evoluciones = state.evoluciones.filter(evo => evo.IdAtencion === state.IdAtencion && evo.GeneraEnfermedadActual);                                      
            return evoluciones.at(0) || {};
        },
    },

    mutations: {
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

        SET_CONSULTA_EMERGENCIA: (state, value) => {
            state.consultaEmergencia = value
            state.consultaRapidaLoaded = true
        },

        SET_ESTANCIAS: (state, value) => {
            state.estancias = value
            state.estanciasLoaded = true
        },

        SET_EVOLUCIONES: (state, value) => {
            state.evoluciones = value
            state.evolucionesLoaded = true
        },

        SET_TRIAJE: (state, value) => {
            state.triaje = value
            state.triajeLoaded = true
        },

        SET_DIAGNOSTICOS: (state, value) => {
            state.diagnosticos = value
            state.diagnosticosLoaded = true
        },

        SET_RECETAS: (state, value) => {
            state.recetas = value
            state.recetasLoaded = true
        },

        SET_RECETAS_FARM: (state, value) => {
            state.recetasFarm = value
            state.recetasFarmLoaded = true
        },

        SET_RECETAS_SERV: (state, value) => {
            state.recetasServ = value
            state.recetasServLoaded = true
        },

        SET_ALERGIAS: (state, value) => {
            state.alergias = value
            state.alergiasLoaded = true
        },

        SET_PRESCRIPCION: (state, {IdEvolucion, Prescripcion}) => {
            let item = state.evoluciones.find(x => x.IdEvolucion == IdEvolucion)
            if( item) {
                item.Prescripcion = Prescripcion
            }
        },

        SET_ALTA: (state, value) => {
            state.alta = value
        },

        SET_ESTANCIA_ACTUAL: (state, value) => {
            state.estanciaActual = value
        },

        SET_EMER_HOSP: (state, value) => {
            state.emerHospi = value
            if(state.emerHospi?.Estancias){
                state.estancias.push(...state.emerHospi.Estancias)
                state.estancias.sort((a, b) => b.IdEstancia - a.IdEstancia || b.Secuencia - a.Secuencia)
            }
            if(state.emerHospi?.Evoluciones){
                state.evoluciones.push(...state.emerHospi.Evoluciones)
                state.evoluciones.sort((a, b) => b.IdAtencion - a.IdAtencion || b.IdEvolucion - a.IdEvolucion)
            } 
            
        },

        RESET_STATE: (state) => {
            state.IdAtencion = null
            state.atencion = { paciente: {} }
            state.atencionLoaded = false

            state.estancias = []
            state.estanciasLoaded = false

            state.evoluciones = []
            state.evolucionesLoaded = false

            state.consultaEmergencia = {}
            state.consultaRapidaLoaded = false

            state.triaje = {}
            state.triajeLoaded = false

            state.diagnosticos = [],
            state.diagnosticosLoaded = false

            state.recetas = [],
            state.recetasLoaded = false

            state.recetasFarm = []
            state.recetasFarmLoaded = false

            state.recetasServ = []
            state.recetasServLoaded = false

            state.paciente = {}
            state.pacienteLoaded = false

            state.alergias = []
            state.alergiasLoaded = false

            state.alta = null
            state.estanciaActual = null
        },

        SET_PACIENTE_ALERGIAS: (state, value) => {
            state.paciente.TieneAlergias = value.TieneAlergias
            state.paciente.Alergias = value.Alergias
        },


        DELETE_EVOLUCION: (state, value) => {
            const index = state.evoluciones.findIndex(e => e.IdEvolucion == value)
            state.evoluciones.splice(index, 1)
        },

        ADD_EVOLUCION: (state, value) => {
            state.evoluciones.unshift(value)
        },

        UPDATE_EVOLUCION: (state, value) => {
            let evolucion = state.evoluciones.find(x => x.IdEvolucion == value.IdEvolucion)
            Object.keys(value).forEach(val => {
                evolucion[val] = value[val]
            })
        },

        UPDATE_EVOLUCION_SE_HOSPITALIZA: (state, payload) => {
            const { Id, Valor } = payload;
            let evolucion = state.evoluciones.find(x => x.IdEvolucion == Id)
            if (evolucion) {
                evolucion['SeHospitaliza'] = Valor
            } 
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
                url: `/emergencia/atenciones/${IdAtencion}/info`,
                method: 'GET',
            }).then( data => {
                commit('SET_ALTA', data.Alta)
                delete data.Alta

                commit('SET_PACIENTE', data.Paciente)
                delete data.Paciente
                
                commit('SET_EVOLUCIONES', data.Evoluciones)
                delete data.Evoluciones

                commit('SET_DIAGNOSTICOS', data.Diagnosticos)
                delete data.Diagnosticos

                commit('SET_ESTANCIAS', data.Estancias)
                delete data.Estancias

                commit('SET_EMER_HOSP', data.EmerHosp);
                delete data.EmerHosp

                commit('SET_ESTANCIA_ACTUAL', data.EstanciaActual)
                delete data.EstanciaActual

                commit('SET_ATENCION', data)
            })
        },

        fetchEstancias({commit, state}) {
            const params = { IdAtencion: state.IdAtencion }
            return new Promise((resolve, reject) => {
                axios.get('/emergencia/estancias', {params})
                .then( ({data}) => {
                    commit('SET_ESTANCIAS', data.data)
                    resolve(data.data)
                }, error => {
                    console.error('fetchEstancias', error.message)
                    reject([])
                })
            })
        },

        fetchConsultaEmergencia({commit, state}) {
            return new Promise((resolve, reject) => {
                axios.get(`/emergencia/atenciones/${state.IdAtencion}/consulta-emergencia`)
                .then( ({data}) => {
                    commit('SET_CONSULTA_EMERGENCIA', data.data)
                    resolve(data.data)
                }, error => {
                    console.error('fetchConsultaEmergencia', error.message)
                    reject({})
                })
            })
        },

        fetchTriaje({commit, state}) {
            return new Promise((resolve, reject) => {
                axios.get(`/emergencia/atenciones/${state.IdAtencion}/triaje`)
                .then( ({data}) => {
                    commit('SET_TRIAJE', data.data)
                    resolve(data.data)
                }, error => {
                    console.error('fetchTriaje', error.message)
                    reject({})
                })
            })
        },

        fetchDiagnosticos({commit, state}) {
            return new Promise((resolve, reject) => {
                const params = {
                    IdAtencion: state.IdAtencion,
                }
                axios.get(`/emergencia/atencion-diagnosticos`, {params})
                .then( ({data}) => {
                    commit('SET_DIAGNOSTICOS', data.data)
                    resolve(data.data)
                }, error => {
                    console.error('fetchDiagnosticos', error.message)
                    reject({})
                })
            })
        },

        fetchRecetas({commit, state}) {
            return new Promise((resolve, reject) => {
                const params = {
                    IdAtencion: state.IdAtencion,
                }
                axios.get(`/emergencia/recetas`, {params})
                .then( ({data}) => {
                    commit('SET_RECETAS', data.data)
                    resolve(data.data)
                }, error => {
                    console.error('fetchRecetas', error.message)
                    reject({})
                })
            })
        },

        fetchRecetasFarm({commit, state}) {
            return new Promise((resolve, reject) => {
                const params = {
                    IdAtencion: state.IdAtencion,
                }
                axios.get(`/emergencia/receta-farms`, {params})
                .then( ({data}) => {
                    commit('SET_RECETAS_FARM', data.data)
                    resolve(data.data)
                }, error => {
                    console.error('fetchRecetasFarm', error.message)
                    reject([])
                })
            })
        },

        fetchRecetasServ({commit, state}) {
            return new Promise((resolve, reject) => {
                const params = {
                    IdAtencion: state.IdAtencion,
                }
                axios.get(`/emergencia/receta-servs`, {params})
                .then( ({data}) => {
                    commit('SET_RECETAS_SERV', data.data)
                    resolve(data.data)
                }, error => {
                    console.error('fetchRecetasServ', error.message)
                    reject([])
                })
            })
        },

        fetchAlergias({commit, state}) {
            return new Promise((resolve, reject) => {
                const params = {
                    IdPaciente: state.paciente.IdPaciente,
                }
                axios.get(`/emergencia/alergias`, {params})
                .then( ({data}) => {
                    commit('SET_ALERGIAS', data.data)
                    resolve(data.data)
                }, error => {
                    console.error('fetchAlergias', error.message)
                    reject([])
                })
            })
        },

        // ***************** GET ACTIONS *********************

        getAtencion({dispatch, state}, IdAtencion) {
            if(state.atencionLoaded) {
                return state.atencion
            }else {
                return dispatch('fetchAtencion', IdAtencion)
            }
        },

        getDiagnosticos({dispatch, state}) {
            if(state.diagnosticosLoaded) {
                return state.diagnosticos
            }else {
                return dispatch('fetchDiagnosticos')
            }
        },

        getConsultaEmergencia({dispatch, state}) {
            if(state.consultaRapidaLoaded) {
                return state.consultaEmergencia
            }else {
                return dispatch('fetchConsultaEmergencia')
            }
        },

        getTriaje({dispatch, state}) {
            if(state.triajeLoaded) {
                return state.triaje
            }else {
                return dispatch('fetchTriaje')
            }
        },

        getEstancias({dispatch, state}) {
            if(state.estanciasLoaded) {
                return state.estancias
            }else {
                return dispatch('fetchEstancias')
            }
        },

        getRecetas({dispatch, state}) {
            if(state.recetasLoaded) {
                return state.recetas
            }else {
                return dispatch('fetchRecetas')
            }
        },

        getRecetasFarm({dispatch, state}) {
            if(state.recetasFarmLoaded) {
                return state.recetasForm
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

        getAlergias({dispatch, state}) {
            if(state.alergiasLoaded) {
                return state.alergias
            }else {
                return dispatch('fetchAlergias')
            }
        },
    },
}
