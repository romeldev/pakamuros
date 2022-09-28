import DienteClass from "./Classes/odonto/DienteClass";
import CondicionClass from "./Classes/odonto/CondicionClass";
export const odontoMod = {
    namespaced: true,
    state: () => ({
        odontograma: {
            sup: [],
            inf: [],
            sup_infante: [],
            inf_infante: [],
        },
        sync: false
    }),
    mutations: {
        SET_SYNC(state, value) {
            state.sync = value;
        },
        SET_ODONTOGRAMA(state, value) {
            state.odontograma = value;
            /*Object.keys(value).forEach(function (key) {
                state.odontograma[key] = value[key].map(
                    (diente) => new DienteClass(diente)
                )
            });*/
        },
        SET_CUADRANTE(state, { cuadrante, value }) {
            state.odontograma[cuadrante] = value;
        },
        SET_CONDICIONES_DIENTE(state, diente) {
            let cuadrante = diente.cuadrante_text
                .replace("_der", "")
                .replace("_izq", "");
            let index = state.odontograma[cuadrante].findIndex(
                (item) => item.id == diente.id
            );
            state.odontograma[cuadrante][index].condiciones = diente.condiciones;
        }
    },
    actions: {
        async REQUEST_ODONTOGRAMA({ commit, state, dispatch }) {
            try {
                if (state.sync) {
                    return Object.assign({}, state.odontograma);
                }
                let resp = await axios.get('/ce/common', { params: { service: 'getOdontograma' } })
                commit('SET_ODONTOGRAMA', resp.data.odontograma)
                commit('SET_SYNC', true)
                return Object.assign({}, state.odontograma);
            } catch (error) {
                return null;
            }
        },
        async LOAD_ODONTOGRAMA({ commit, state, dispatch }) {
            let odontograma = await dispatch('REQUEST_ODONTOGRAMA');
            if (odontograma) {
                odontograma = await dispatch('PROCESS_ODONTOGRAMA', odontograma);
            }
            return odontograma
        },
        GET_CONDICIONES({ commit }, { cudrante, dienteId }) {
            let cuadrante = cudrante
                .replace("_der", "")
                .replace("_izq", "");
            return state.odontograma[cuadrante].find(
                (diente) => diente.id === dienteId
            ).condiciones;
        },
        PROCESS_ODONTOGRAMA({ commit }, value) {
            let odonto = new Object();
            Object.keys(value).forEach(function (key) {
                odonto[key] = value[key].map((diente) => new DienteClass(diente))
            });
            return odonto;
        },
        PROCESS_DIENTES_RAW({ commit }, dientes) {
            return dientes.map((diente) => new DienteClass(diente))
        },
        PROCESS_CONDICIONES_DIENTE(state, { odontograma, diente }) {
            let cuadrante = diente.cuadrante_text
                .replace("_der", "")
                .replace("_izq", "");
            let index = odontograma[cuadrante].findIndex(
                (item) => item.id == diente.id
            );
            odontograma[cuadrante][index].condiciones = diente.condiciones;
            return odontograma;
        },
        PROCESS_CONDICIONES_DIENTES({ commit, state, dispatch }, { odontograma, dientes }) {
            //console.log('PROCESS_CONDICIONES_DIENTES',dientes);
            odontograma = Object.assign({}, odontograma);
            dientes.forEach((diente) => {
                let cuadrante = diente.cuadrante_text
                    .replace("_der", "")
                    .replace("_izq", "");
                let index = odontograma[cuadrante].findIndex(
                    (item) => item.id == diente.id
                );
                odontograma[cuadrante][index].condiciones = diente.condiciones;
            });
            return odontograma;
        },
        EXPORT_DIENTES({ commit, state, dispatch }, dientes) {
            //CONVERT MAP CONDICIONES TO ARRAY
            return dientes.map((diente) => {
                diente.condiciones = Array.from(diente.condiciones.values());
                return diente;
            });
        }
    },
    getters: {
        GET_ODONTOGRAMA(state) {
            return state.odontograma;
        },
    }
}
