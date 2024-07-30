import store from '@/config/store/index'
export default {
    namespaced: true,
    actions: {
        FETCH_TO_COMMON: async ({ dispatch }, values) => {
            let { FETCH } = providers;
            let fallback = (error) => { store.dispatch("SHOW_ERROR", error) }
            return FETCH['COMMON_V2']('/hl7/common', values, fallback);
        },
    }
}
