import DienteClass from "./Classes/odonto/DienteClass";
import CondicionClass from "./Classes/odonto/CondicionClass";
export const odontoMod = {
    namespaced: true,
    state: () => ({
        odontogramaInicial: {
            sup: [],
            inf: [],
            sup_infante: [],
            inf_infante: [],
        },
        odontograma: {
            sup: [],
            inf: [],
            sup_infante: [],
            inf_infante: [],
        }
    }),
    mutations: {
        SET_ODONTOGRAMA(state, value) {
            Object.keys(value).forEach(function (key) {
                state.odontograma[key] = value[key].map(
                    (diente) => new DienteClass(diente)
                )
            });
        },
        SET_CUADRANTE(state, { cuadrante, value }) {
            console.log('cuadrante')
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
        GET_CONDICIONES({ commit }, { cudrante, dienteId }) {
            let cuadrante = cudrante
                .replace("_der", "")
                .replace("_izq", "");
            return state.odontograma[cuadrante].find(
                (diente) => diente.id === dienteId
            ).condiciones;
        },
        async LOAD_ODONTOGRAMA({ commit, state }, target = 'CURRENT') {
            console.log('LOAD_ODONTOGRAMA')
            try {
                let resp = await axios.get('/ce/common', { params: { service: 'getMetaCRUDOdonto' } })
                commit('SET_ODONTOGRAMA', resp.data.odontograma);
            } catch (error) {
                console.log(error)
            }
            return state.auth;
        },
    },
    getters: {
        GET_ODONTOGRAMA(state) {
            return state.odontograma;
        },
    }
}
