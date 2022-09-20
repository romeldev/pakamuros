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
        }
    }),
    mutations: {
        SET_ODONTOGRAMA(state, value) {
            Object.keys(value).forEach(function (key) {
                state.odontograma[key] = value[key].map(
                    (diente) => new DienteClass(diente)
                )
            });
            //state.odontograma = value;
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
            let tempCond = new Object();
            Object.keys(diente.condiciones).forEach((key) => {
                tempCond[key] = new CondicionClass(diente.condiciones[key]);
            });
            state.odontograma[cuadrante][index].condiciones = tempCond;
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
    },
    getters: {
        GET_ODONTOGRAMA(state) {
            return state.odontograma;
        },
    }
}
