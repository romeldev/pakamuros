import store from '@/config/store/index'
export default {
    namespaced: true,
    state: () => ({
        servicios: [],
        diagnosticos: [],
    }),
    mutations: {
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
                FETCH['FETCH_TO_COMMON']('/hospitalizacion/common', service, params)
                    .then((response) => {
                        resolve(response);
                    })
                    .catch((error) => {
                        store.dispatch("SHOW_ERROR", error);
                        reject(error);
                    });
            });
        },
    },
    getters: {
        GET_SERVICIOS(state) {
            return state.servicios;
        },
    }
}
