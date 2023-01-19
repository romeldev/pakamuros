export const lab = {
    state: {
        paciente: null,
        pruebaOrden: null,
        examenesOrden: '[]',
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
            commit("SET_EXAMENES_ORDEN", []);
        },
        MATCH_AND_LOAD_EXAMENES: ({ getters, commit, dispatch }, detalles) => {
            dispatch("CLEAR_EXAMENES_ORDEN");
            let plantillas = getters.GET_EXAM_PLANTILLAS;
            let examenes = [];
            detalles.forEach(detalle => {
                let plantilla = plantillas.find(plantilla => plantilla.codigo == detalle.codigoSIS);
                if (plantilla) {
                    examenes.push(plantilla);
                }
            });
            commit("SET_EXAMENES_ORDEN", examenes);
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
                let { data } = await axios.get('/laboratorio/examen/interfaz/fecth_resultados/' + examenId)
                return data;
            } catch (error) {
                return null;
            }
        },
        FETCH_MEDICOS: async ({ commit, state }) => {
            try {
                if (state.sync_medicos) {
                    return JSON.parse(state.medicos);
                }
                let { data } = await axios.get('/laboratorio/common', { params: { service: 'getMedicos' } })
                commit('SET_MEDICOS', data.medicos)
                commit('SET_SYNC_MEDICOS', true)
                return data.medicos;
            } catch (error) {
                return null;
            }
        },
        FETCH_SERVICIOS: async ({ commit, state }) => {
            try {
                if (state.sync_servicios) {
                    return JSON.parse(state.servicios);
                }
                let { data } = await axios.get('/laboratorio/common', { params: { service: 'getServicios' } })
                commit('SET_SERVICIOS', data.servicios)
                commit('SET_SYNC_SERVICIOS', true)
                return data.servicios;
            } catch (error) {
                return null;
            }
        },
        FETCH_EXAM_PLANTILLAS: async ({ commit, state }) => {
            try {
                if (state.sync_exam_plantillas) {
                    return JSON.parse(state.exam_plantillas);
                }
                let { data } = await axios.get('/laboratorio/common', { params: { service: 'getExamPlantillas' } })
                commit('SET_EXAM_PLANTILLAS', data.exam_plantillas)
                commit('SET_SYNC_EXAM_PLANTILLAS', true)
                return data.exam_plantillas;
            } catch (error) {
                return null;
            }
        },
        FETCH_ORDEN_MED: async ({ commit, dispatch }, ordenId) => {
            try {
                let params_ = { params: { service: 'getOrdenMedica', ordenId: ordenId } };
                let { data } = await axios.get('/laboratorio/common', params_);
                let orden = data.orden;
                dispatch('MATCH_AND_LOAD_EXAMENES', orden.detalles);
                return data;
            } catch (error) {
                let status = error.response.status;
                if (status == 404) {
                    dispatch('SHOW_WARNING', {message: 'No se encontró la orden médica'} );
                } else {
                    dispatch('SHOW_ERROR', error);
                }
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
