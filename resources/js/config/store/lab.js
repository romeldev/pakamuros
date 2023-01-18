export const lab = {
    state: {
        paciente: null,
        pruebaOrden: null,
        examenesOrden: null,
        empleados: '[]',
        sync_empleados: false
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
        }
    }
}
