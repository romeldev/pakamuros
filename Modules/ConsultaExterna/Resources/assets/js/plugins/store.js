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
            state.odontograma = value;
        },
        SET_CUADRANTE(state, { cuadrante, value }) {
            state.odontograma[cuadrante] = value;
        },
        SET_CONDICIONES_DIENTE(state, value) {
            let cuadrante = value.cuadrante_text
                .replace("_der", "")
                .replace("_izq", "");
            let index = state.odontograma[cuadrante].findIndex(
                (diente) => diente.id === value.id
            );
            state.odontograma[cuadrante][index].condiciones = value.condiciones;
        }
    },
    actions: {},
    getters: {
        GET_ODONTOGRAMA(state) {
            return state.odontograma;
        }
    }
}
