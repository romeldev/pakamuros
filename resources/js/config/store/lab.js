export const lab = {
    state: {
        paciente: null,
        pruebaOrden: null,
        examenesOrden: null,
        empleados: '[]',
        sync_empleados: false,
        medicos: '[]',
        sync_medicos: false,
        servicios: '[]',
        sync_servicios: false,
        exam_plantillas: '[]',
        sync_exam_plantillas: false,
    },
    getters: {
        GET_PACIENTE: (state) => {
            return JSON.parse(state.paciente);
        },
        GET_PRUEBA_ORDEN: (state) => {
            return state.pruebaOrden;
        },
        GET_EXAMENES_ORDEN: (state) => {
            return JSON.parse(state.examenesOrden);
        },
        GET_EMPLEADOS: (state) => {
            return JSON.parse(state.empleados);
        },
        GET_MEDICOS: (state) => {
            return JSON.parse(state.medicos);
        },
        GET_SERVICIOS: (state) => {
            return JSON.parse(state.servicios);
        },
        GET_EXAM_PLANTILLAS: (state) => {
            return JSON.parse(state.exam_plantillas);
        }
    },
    actions: {
        CLEAR_EXAMENES_ORDEN: ({ commit }) => {
            commit("SET_EXAMENES_ORDEN", null);
        },
        FETCH_EMPLEADOS: async ({ commit, state }) => {
            try {
                if (state.sync_empleados) {
                    return JSON.parse(state.empleados);
                }
                let resp = await axios.get('/laboratorio/common', { params: { service: 'getEmpleados' } })
                commit('SET_EMPLEADOS', resp.data.empleados)
                commit('SET_SYNC_EMPLEADOS', true)
                return resp.data.empleados;
            } catch (error) {
                return null;
            }
        },
        FETCH_INTERFAZ_RESULTADOS: async ({ commit, state }, examenId) => {
            try {
                let resp = await axios.get('/laboratorio/examen/interfaz/fecth_resultados/' + examenId)
                return resp.data;
            } catch (error) {
                return null;
            }
        },
        FETCH_MEDICOS: async ({ commit, state }) => {
            try {
                if (state.sync_medicos) {
                    return JSON.parse(state.medicos);
                }
                let resp = await axios.get('/laboratorio/common', { params: { service: 'getMedicos' } })
                commit('SET_MEDICOS', resp.data.medicos)
                commit('SET_SYNC_MEDICOS', true)
                return resp.data.medicos;
            } catch (error) {
                return null;
            }
        },
        FETCH_SERVICIOS: async ({ commit, state }) => {
            try {
                if (state.sync_servicios) {
                    return JSON.parse(state.servicios);
                }
                let resp = await axios.get('/laboratorio/common', { params: { service: 'getServicios' } })
                commit('SET_SERVICIOS', resp.data.servicios)
                commit('SET_SYNC_SERVICIOS', true)
                return resp.data.servicios;
            } catch (error) {
                return null;
            }
        },
        FETCH_EXAM_PLANTILLAS: async ({ commit, state }) => {
            try {
                if (state.sync_exam_plantillas) {
                    return JSON.parse(state.exam_plantillas);
                }
                let resp = await axios.get('/laboratorio/common', { params: { service: 'getExamPlantillas' } })
                commit('SET_EXAM_PLANTILLAS', resp.data.exam_plantillas)
                commit('SET_SYNC_EXAM_PLANTILLAS', true)
                return resp.data.exam_plantillas;
            } catch (error) {
                return null;
            }
        }
    },
    mutations: {
        SET_PACIENTE(state, value) {
            state.paciente = JSON.stringify(value);
        },
        SET_PRUEBA_ORDEN(state, value) {
            state.pruebaOrden = value;
        },
        SET_EXAMENES_ORDEN(state, value) {
            state.examenesOrden = JSON.stringify(value);
        },
        SET_EMPLEADOS(state, value) {
            state.empleados = JSON.stringify(value);
        },
        SET_SYNC_EMPLEADOS(state, value) {
            state.sync_empleados = value;
        },
        SET_MEDICOS(state, value) {
            state.medicos = JSON.stringify(value);
        },
        SET_SYNC_MEDICOS(state, value) {
            state.sync_medicos = value;
        },
        SET_SERVICIOS(state, value) {
            state.servicios = JSON.stringify(value);
        },
        SET_SYNC_SERVICIOS(state, value) {
            state.sync_servicios = value;
        },
        SET_EXAM_PLANTILLAS(state, value) {
            state.exam_plantillas = JSON.stringify(value);
        },
        SET_SYNC_EXAM_PLANTILLAS(state, value) {
            state.sync_exam_plantillas = value;
        },
    }
}
