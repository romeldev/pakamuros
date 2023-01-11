export default {
    namespaced: true,
    state: () => ({
        IdGestionCaja: null,
        IdTipoComprobante: null,
        IdTurno: null,
        IdCaja: null,
    }),
    mutations: {
        SET_DEFAULT_PRINTER(state, value) {
            state.defaultPrinter = value;
        },
    },
    actions:{
        FETCH_APERTURAR_CAJA({ commit, dispatch }, { IdGestionCaja, IdTipoComprobante, IdTurno, IdCaja }) {
            commit("SET_ID_GESTION_CAJA", IdGestionCaja);
            commit("SET_ID_TIPO_COMPROBANTE", IdTipoComprobante);
            commit("SET_ID_TURNO", IdTurno);
            commit("SET_ID_CAJA", IdCaja);
        }
    },
    getters: {
        GET_DEFAULT_PRINTER(state) {
            return state.defaultPrinter;
        }
    }
}
