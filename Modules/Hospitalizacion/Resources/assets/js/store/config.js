import store from '@/config/store/index'
export default {
    namespaced: true,
    state: () => ({
        servicios: [],
        metaOrden: {},
        brazaleteFmtList: [
            { text: 'NEO-NATO', value: 'neonato' },
            { text: 'INFANTE', value: 'infante' },
            { text: 'ADULTO', value: 'adulto' }
        ],
        brazaleteFmt: 'adulto',
    }),
    mutations: {
        SET_BRASALETE_FMT(state, value) {
            state.brazaleteFmt = value;
        }
    },
    actions: {
        FETCH_TO_COMMON: async ({ dispatch }, values) => {
            let { FETCH } = providers;
            let fallback = (error) => { store.dispatch("SHOW_ERROR", error) }
            return FETCH['COMMON_V2']('/hospitalizacion/common', values, fallback);
        },
        FETCH_META_ORDEN: async ({ dispatch, state }) => {
            if (state.metaOrden.hasOwnProperty('medicos')) return;
            let { data } = await dispatch('FETCH_TO_COMMON', "getMetaCRUDOrdenHosp");
            state.metaOrden = data;
        },
    },
    getters: {
        GET_SERVICIOS(state) {
            return state.servicios;
        },
        GET_META_ORDEN(state) {
            return state.metaOrden;
        }
    }
}
