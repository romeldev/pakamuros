import store from '@/config/store/index';
export default {
    namespaced: true,
    state: () => ({
        meta: new Object(),
    }),
    mutations: {
        SET_MAESTRAS(state, value) {
            state.meta = value;
        },
        RESET(state) {
            state.meta = new Object();
        },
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
