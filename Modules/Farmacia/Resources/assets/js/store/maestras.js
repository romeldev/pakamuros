import store from '@/config/store/index';
export default {
    namespaced: true,
    state: () => ({
        meta: new Object(),
        IdFarmVenta: null,
        IdFarmNIF: null,
        IdFarmNSF: null,
        IdFarmNS: null,
        IdFarmNI: null,
        IdFarmIntervSan: null,
        IdFarmDonacion: null,
        ShowProductoVencido: true,
    }),
    mutations: {
        SET_MAESTRAS(state, value) {
            state.meta = value;
        },
        SET_ID_FARM_VENTA(state, value) {
            state.IdFarmVenta = value;
        },
        SET_ID_FARM_NIF(state, value) {
            state.IdFarmNIF = value;
        },
        SET_ID_FARM_NSF(state, value) {
            state.IdFarmNSF = value;
        },
        SET_ID_FARM_NS(state, value) {
            state.IdFarmNS = value;
        },
        SET_ID_FARM_NI(state, value) {
            state.IdFarmNI = value;
        },
        SET_ID_FARM_INTERV_SAN(state, value) {
            state.IdFarmIntervSan = value;
        },
        SET_ID_FARM_DONACION(state, value) {
            state.IdFarmDonacion = value;
        },
        RESET(state) {
            state.meta = new Object();
        },
        SET_SHOW_PRODUCTO_VENCIDO(state, value) {
            state.ShowProductoVencido = value;
        }
    },
    actions: {
        FETCH_TO_COMMON: async ({ dispatch }, values) => {
            let { FETCH } = providers;
            let fallback = (error) => { store.dispatch("SHOW_ERROR", error) }
            return FETCH['COMMON_V2']('/farmacia/common', values, fallback);
        },
        FETCH_MAESTRAS: async ({ commit, dispatch }) => {
            try {
                const { data } = await dispatch('FETCH_TO_COMMON', "getMaestras");
                commit('SET_MAESTRAS', data);
                return data;
            } catch (error) {
                return null;
            }
        }
    }
}
