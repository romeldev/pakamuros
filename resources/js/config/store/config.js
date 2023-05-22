export const config = {
    state: {
        VueEnv: 'development',
        LaravelEnv: 'local',

        navigationLoading: false,
        navigationIdEvolucion: null,
    },
    getters: {
        GET_ENV_VUE: (state) => {
            return state.VueEnv;
        },
        GET_ENV_LARAVEL: (state) => {
            return state.LaravelEnv;
        },
    },
    actions: {
        FETCH_TO_COMMON: async ({ dispatch }, values) => {
            let { FETCH } = providers;
            let fallback = (error) => { dispatch("SHOW_ERROR", error) }
            return FETCH['COMMON_V2']('/common', values, fallback);
        },
    },
    mutations: {
        SET_ENV_VUE(state, value) {
            state.VueEnv = value;
        },
        SET_ENV_LARAVEL(state, value) {
            state.LaravelEnv = value;
        },
    }
}
