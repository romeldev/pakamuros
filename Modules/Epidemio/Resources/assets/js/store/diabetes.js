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
    },
    actions: {
        FETCH_TO_COMMON: async ({ dispatch }, values) => {
            let { FETCH } = providers;
            let fallback = (error) => { store.dispatch("SHOW_ERROR", error) }
            return FETCH['COMMON_V2']('/epidemio/common', values, fallback);
        },
        FETCH_MAESTRAS: async ({ commit, dispatch }) => {
            try {
                const { data } = await dispatch('FETCH_TO_COMMON', "diabetesMeta");
                commit('SET_MAESTRAS', data);
                return data;
            } catch (error) {
                return null;
            }
        }
    }
}
