export const repo = {
    state: {
        user: null,
    },
    getters: {
        GET_USER: (state) => state.user
    },

    mutations: {
        SET_LOGS(state, value) {
            state.logs = JSON.stringify(value);
        },
        SET_ADD_LOG(state, value) {
            let _logs = JSON.parse(state.logs);
            _logs.push(value);
            state.logs = JSON.stringify(_logs);
        },
    },

    actions: {
        getPaciente({ getters, commit, dispatch }) {
            new Promise
        },
    },

}
