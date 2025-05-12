export default {
    namespaced: true,

    state: {
        author: 'dira',
        IdAtencion: null,
        atencion: { paciente: {} },
        data: null,
        dataLoaded: false,
        atencionLoaded: false,

        paciente: {},
        pacienteLoaded: false,

        recetasFarm: [], //agregado
        recetasFarmLoaded: false, // agregado
        

        recetasServ: [], //agregado
        recetasServLoaded: false, // agregado

        estancias: [],
        estanciasLoaded: false,

        evoluciones: [],
        evolucionesLoaded: false,

        diagnosticos: [],
        diagnosticosLoaded: false,

        programacion: null,

        reporteCirujano: null,
        reporteAnestesiologo: null,
        reporteEnfermeria: null,
        estanciaActual: null,

    },

    getters: {
        GET_AUTHOR: (state) => state.author,
        GET_APPNAME: (state) => state.appname,

        GET_ESTANCIA_ACTUAL: (state) => {
            return [...state.estancias].sort((a, b) => b.Secuencia - a.Secuencia).at(0) || {}
        },

        GET_EVOLUCION_ACTUAL: (state) => {
            return state.evoluciones.at(0) ||{}
        },

        GET_EVOLUCION_CERO: (state) => {
            return state.evoluciones.at(-1) ||{}
        },

        GET_ESTANCIA_INGRESO: (state) => {
            return state.estancias.at(-1) ||{}
        }
    },

    mutations: {
        SET_ID_ATENCION: (state, value) => {
            state.IdAtencion = value
        },

        SET_DATA: (state, value) => {
            state.data = value
            state.dataLoaded = true
        },

        SET_PROGRAMACION: (state, value) => {
            state.programacion = value
        },

        SET_REPORTE_CIRUJANO: (state, value) => {
            state.reporteCirujano = value
        },

        SET_REPORTE_ANESTESIOLOGO: (state, value) => {
            state.reporteAnestesiologo = value
        },
        SET_ESTANCIA_ACTUAL: (state, value) => {
            state.estanciaActual = value
        },
        SET_REPORTE_ENFERMERIA: (state, value) => {
            state.reporteEnfermeria = value
        },

        SET_DOC_REPORTE_CIRUJANO: (state, value) => {
            state.reporteCirujano.IdDocumento = value.IdDocumento 
            state.reporteCirujano.TieneFirmas = value.TieneFirmas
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
            state.estancias = value
            state.estanciasLoaded = true
        },

        SET_EVOLUCIONES: (state, value) => {
            state.evoluciones = value
            state.evolucionesLoaded = true
        },

        SET_DIAGNOSTICOS: (state, value) => {
            state.diagnosticos = value
            state.diagnosticosLoaded = true
        },
 
        //agregado
        SET_RECETAS_FARM: (state, value) => {
            state.recetasFarm = value
            state.recetasFarmLoaded = true
        },
      
        //agregado
        SET_RECETAS_SERV: (state, value) => {
            state.recetasServ = value
            state.recetasServLoaded = true
        },
   


        RESET_STATE: (state) => {
            state.IdAtencion = null
            state.atencion = null
            state.atencionLoaded = false
            state.programacion = null
            state.reporteCirujano = null
            state.reporteAnestesiologo = null
            state.reporteEnfermeria = null
            state.estancias = []
            state.estanciasLoaded = false

            state.evoluciones = []
            state.evolucionesLoaded = false

            state.diagnosticos = [],
            state.diagnosticosLoaded = false

            state.paciente = {}
            state.pacienteLoaded = false

            state.recetasFarm = [] // agregado
            state.recetasFarmLoaded = false // agregado

            state.recetasServ = [] // agregado
            state.recetasServLoaded = false // agregado

            state.estanciaActual = null


        },
    },

    actions: {
        resetState({commit}) {
            commit('RESET_STATE')
        },

        fetchData({commit, state}, IdAtencion) {
            return new Promise((resolve, reject) => {
                axios.get(`/cqx/atenciones/${IdAtencion}`)
                .then( ({data}) => {
                    // console.log('Datos de atencion recibidos:', data)
                    // console.log(' Ejecutando fetchData con ID:', IdAtencion); //  esto

                    const atencion = data.data

                    const programacion = atencion.Programacion
                    delete atencion.Programacion

                    const RecetasFarm = atencion.RecetasFarm
                    delete atencion.RecetasFarm

                    const diagnosticos = atencion.Diagnosticos
                    // const datadiagnostico = atencion.diagnosticos[0].codigo;
                    delete atencion.diagnosticos

                    const evoluciones = atencion.Evoluciones
                    // const datadiagnostico = atencion.diagnosticos[0].codigo;
                    delete atencion.evoluciones



                    const estanciaActual = atencion.EstanciaActual
                    delete atencion.estanciaActual

 
                    const reporteCirujano = programacion.ReporteCirujano
                    delete programacion.ReporteCirujano

                    const reporteAnestesiologo = programacion.ReporteAnestesiologo
                    delete programacion.ReporteAnestesiologo
                    const reporteEnfermeria = programacion.ReporteEnfermeria
                    delete programacion.ReporteEnfermeria

                    commit('SET_REPORTE_ANESTESIOLOGO', reporteAnestesiologo)
                    commit('SET_REPORTE_CIRUJANO', reporteCirujano)
                    commit('SET_REPORTE_ENFERMERIA', reporteEnfermeria)
                   // commit('SET_EVOLUCIONES', evoluciones)
                    // commit('SET_EVOLUCIONES', data.Evoluciones) 
                    commit('SET_DIAGNOSTICOS', diagnosticos)
                    commit('SET_PROGRAMACION', programacion)
                  //  commit('SET_PROGRAMACION', programacion)
                    commit('SET_DATA', atencion)
                    commit('SET_RECETAS_FARM', RecetasFarm)
                    commit('SET_ESTANCIA_ACTUAL', estanciaActual)
                  //  console.log('Estancias recibidas:', evoluciones)
                    commit('SET_EVOLUCIONES', evoluciones)
                    resolve(data.data)
                }, error => {
                    console.error('Error fetching data', error.message)
                    resolve(null)
                })
            })
        },

        // ***************** GET ACTIONS *********************
        getData({dispatch, state}, IdAtencion) {

            //llamar a getData de la tienda meta.js
            dispatch('cqx/meta/getData', null, {root: true})



            if(state.dataLoaded) {
                return new Promise((resolve) => {
                    resolve(state.data)
                })
            }else {
                return dispatch('fetchData', IdAtencion)
            }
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
