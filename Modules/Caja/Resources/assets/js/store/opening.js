export default {
    namespaced: true,
    state: () => ({
        loading: false,
        IdGestionCaja: null,
        ImpresoraDefault: null,
        IdTurno: null,
        IdCaja: null,
        IdTipoComprobante: null,
        documentos: []
    }),
    mutations: {
        SET_ID_GESTION_CAJA(state, value) {
            state.IdGestionCaja = value;
        },
        SET_ID_TURNO(state, value) {
            state.IdTurno = value;
        },
        SET_ID_CAJA(state, value) {
            state.IdCaja = value;
        },
        SET_LOADING(state, value) {
            state.loading = value;
        },
        SET_DOCUMENTOS(state, value) {
            state.documentos = value;
        },
        SET_ID_TIPO_COMPROBANTE(state, value) {
            state.IdTipoComprobante = value;
        },
        SET_GESTION(state, value) {
            state.IdGestionCaja = value.IdGestionCaja;
            state.IdTurno = value.IdTurno;
            state.IdCaja = value.IdCaja;
        },
        SET_IMPRESION_DEFAULT(state, value) {
            state.ImpresoraDefault = value;
        }
    },
    actions: {
        FETCH_APERTURA: async ({ commit, dispatch }) => {
            commit("SET_LOADING", true);
            try {
                let { FETCH } = providers;
                let { data } = await FETCH['FETCH_TO_COMMON']('/caja/common', 'getCajaAperturada');
                commit("SET_ID_GESTION_CAJA", data.IdGestionCaja);
                commit("SET_ID_TURNO", data.IdTurno);
                commit("SET_ID_CAJA", data.IdCaja);
                commit("SET_ID_TIPO_COMPROBANTE", data.IdTipoComprobante);
                commit("SET_DOCUMENTOS", data.documentos);
                commit("SET_IMPRESION_DEFAULT", data.ImpresoraDefault);
                commit("SET_LOADING", false);
                return data;
            } catch (error) {
                commit("SET_LOADING", false);
                return null;
            }
        },
        CLEAR_APERTURA({ commit }) {
            commit("SET_ID_GESTION_CAJA", null);
            commit("SET_ID_TURNO", null);
            commit("SET_ID_CAJA", null);
        },
        INCREMENTAR_CORRELATIVO({state}, serie){
            let documento = state.documentos.find(x => x.NroSerie == serie);
            console.log(documento);
            if(documento){
                documento.NroDocumento++;
            }
        }
    },
    getters: {
        GET_ID_GESTION_CAJA(state) {
            return state.IdGestionCaja;
        },
        GET_ID_TURNO(state) {
            return state.IdTurno;
        },
        GET_ID_CAJA(state) {
            return state.IdCaja;
        },
        GET_DOCUMENTOS(state) {
            return state.documentos;
        },
        GET_ID_TIPO_COMPROBANTE(state) {
            return state.IdTipoComprobante;
        },
        GET_LOADING(state) {
            return state.loading;
        },
        GET_IMPRESORA_DEFAULT(state) {
            return state.ImpresoraDefault;
        }
    }
}
