export default {
    namespaced: true,
    state: () => ({
        loading: false,
        IdGestionCaja: null,
        ImpresoraDefault: null,
        IdTurno: null,
        IdCaja: null,
        cajaText: null,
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
            state.IdTipoComprobante = value.IdTipoComprobante;
            state.documentos = value.documentos;
            state.ImpresoraDefault = value.ImpresoraDefault;
            state.cajaText = value.cajaText;
        },
        CLEAR_GESTION(state) {
            state.IdGestionCaja = null;
            state.IdTurno = null;
            state.IdCaja = null;
            state.IdTipoComprobante = null;
            state.documentos = [];
            state.ImpresoraDefault = null;
            state.cajaText = null;
        },
        SET_IMPRESION_DEFAULT(state, value) {
            state.ImpresoraDefault = value;
        },
        SET_CAJA_TEXT(state, value) {
            state.cajaText = value;
        }
    },
    actions: {
        FETCH_APERTURA: async ({ commit, dispatch }) => {
            commit("SET_LOADING", true);
            try {
                let { FETCH } = providers;
                let { data } = await FETCH['FETCH_TO_COMMON']('/caja/common', 'getCajaAperturada');
                commit("SET_GESTION", data);
                commit("SET_LOADING", false);
                return data;
            } catch (error) {
                commit("SET_LOADING", false);
                return null;
            }
        },
        CLEAR_APERTURA({ commit }) {
            commit("CLEAR_GESTION");
        },
        INCREMENTAR_CORRELATIVO({ state }, { IdCaja, IdTipoComprobante }) {
            let documento = state.documentos.find(x => x.IdCaja == IdCaja && x.IdTipoComprobante == IdTipoComprobante);
            if (documento) {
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
        GET_CAJA_TEXT(state) {
            return state.cajaText;
        },
        GET_LOADING(state) {
            return state.loading;
        },
        GET_IMPRESORA_DEFAULT(state) {
            return state.ImpresoraDefault;
        }
    }
}
