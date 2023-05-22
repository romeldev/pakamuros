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
            let service = values;
            let params = {};
            if (typeof values === 'object') {
                service = values.service;
                params = values.params;
            }
            return new Promise((resolve, reject) => {
                FETCH['FETCH_TO_COMMON']('/common', service, params)
                    .then((response) => {
                        resolve(response);
                    })
                    .catch((error) => {
                        dispatch("SHOW_ERROR", error);
                        reject(error);
                    });
            });
        }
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
