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

        diagnosticos: [],
        diagnosticosLoaded: false,
    },

    getters: {
        GET_APPNAME: (state) => state.appname,

        // GET_ESTANCIA_ACTUAL: (state) => {
        //     console.log('🧪 Getter - IdAtencion:', state.IdAtencion);
        //     console.log('🧪 Getter - estancias:', state.estancias);
        //     const estancias = state.estancias.filter(estancia => estancia.IdAtencion === state.IdAtencion)
        //     return estancias.at(0) ||{}
        //     //return [...state.estancias].sort((a, b) => b.Secuencia - a.Secuencia).at(0) || {}
        // },
        GET_ESTANCIA_ACTUAL: (state) => {
            console.log('🧪 Getter - IdAtencion:', state.IdAtencion);
            console.log('🧪 Getter - estancias:', state.estancias);
        
            if (!state.IdAtencion || !Array.isArray(state.estancias)) return {}
        
            const idAtencionStr = String(state.IdAtencion)
            const estancias = state.estancias.filter(estancia =>
                String(estancia.IdAtencion) === idAtencionStr
            )
        
            return estancias.at(0) || {}
        },

        GET_EVOLUCION_ACTUAL: (state) => {
            const evoluciones = state.evoluciones.filter(evo => evo.IdAtencion === state.IdAtencion) 
            return evoluciones.at(0) ||{}
        },

        GET_EVOLUCION_CERO: (state) => {
            const evoluciones = state.evoluciones.filter(evo => evo.IdAtencion === state.IdAtencion);
            return evoluciones.at(-1) ||{}
        },

        GET_ESTANCIA_INGRESO: (state) => {
            const estancias = state.estancias.filter(estancia => estancia.IdAtencion === state.IdAtencion);
            return estancias.at(-1) ||{}
        }
    },

    mutations: {
        SET_ID_ATENCION: (state, value) => {
            state.IdAtencion = value
        },

        SET_ATENCION: (state, value) => {
            state.atencion = value
            state.paciente = value.paciente
            state.atencionLoaded = true
        },

        SET_PACIENTE: (state, value) => {
            state.paciente = value
            state.pacienteLoaded = true
        },

        SET_ESTANCIAS: (state, value) => {
            console.log('🚀 Mutación SET_ESTANCIAS:', value);
            state.estancias = [...value]; // crea un nuevo array
            state.estanciasLoaded = true;
        },

        SET_EVOLUCIONES: (state, value) => {
            state.evoluciones = value
            state.evolucionesLoaded = true
        },

        SET_DIAGNOSTICOS: (state, value) => {
            state.diagnosticos = value
            state.diagnosticosLoaded = true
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

            state.diagnosticos = [],
            state.diagnosticosLoaded = false

            state.paciente = {}
            state.pacienteLoaded = false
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

        // fetchAtencion({ dispatch, commit }, IdAtencion) {
        //     commit('SET_ID_ATENCION', IdAtencion)
        //     return dispatch('fetch', {
        //         url: `/obstetricia/atenciones/${IdAtencion}`,
        //         method: 'GET',
        //     }).then( data => {
        //         console.log('👉 fetchAtencion resultado:', data); // Aquí ves todos los datos
        //         console.log('📋 Estancias recibidas:', data.Estancias); // 👈 Este es el log específico


        //         commit('SET_ATENCION', data)
        //         commit('SET_PACIENTE', data.Paciente)
        //         commit('SET_ESTANCIAS', data.Estancias)
        //         commit('SET_DIAGNOSTICOS', data.Diagnosticos)
        //         commit('SET_EVOLUCIONES', data.Evoluciones)
        //         commit('SET_EMER_HOSP', data.EmerHosp);
        //     })
        // },
        fetchAtencion({ dispatch, commit }, IdAtencion) {
            commit('SET_ID_ATENCION', IdAtencion)
        
            return dispatch('fetch', {
                url: `/obstetricia/atenciones/${IdAtencion}`,
                method: 'GET',
            }).then(data => {
                console.log('👉 fetchAtencion resultado:', data);
        
                commit('SET_ATENCION', data)
                commit('SET_PACIENTE', data.Paciente)
                commit('SET_ESTANCIAS', data.Estancias)
                commit('SET_DIAGNOSTICOS', data.Diagnosticos)
                commit('SET_EVOLUCIONES', data.Evoluciones)
                commit('SET_EMER_HOSP', data.EmerHosp);

                
        
                // // primero los de emerg
                // if (data.EmerHosp) {
                //     commit('SET_EMER_HOSP', data.EmerHosp)
                // }
        
                // // luego los principales
                // commit('SET_ESTANCIAS', data.Estancias)
            })
        },
        

        getAtencion({dispatch, state}, IdAtencion) {
            if(state.atencionLoaded) {
                return state.atencion
            }else {
                return dispatch('fetchAtencion', IdAtencion)
            }
        },
    },
}
