const state = {
    solicitudes: [], // Lista de solicitudes
    informes: [],    // Lista de informes
};

const mutations = {
    SET_SOLICITUDES(state, solicitudes) {
        state.solicitudes = solicitudes;
    },
    SET_INFORMES(state, informes) {
        state.informes = informes;
    },
    UPDATE_SOLICITUD(state, solicitude) {
        const index = state.solicitudes.findIndex(s => s.IdSolicitud === solicitude.IdSolicitud);
        if (index !== -1) {
            state.solicitudes.splice(index, 1, solicitude);
        }
    },
    ADD_INFORME(state, informe) {
        state.informes.push(informe);
    },
};

const actions = {
    async fetchSolicitudes({ commit }) {
        const response = await axios.get('/anatopatologia/solicitudes');
        commit('SET_SOLICITUDES', response.data.data);
    },
    async fetchInformes({ commit }) {
        const response = await axios.get('/anatopatologia/informes');
        commit('SET_INFORMES', response.data.data);
    },
    async procesarSolicitud({ commit }, id) {
        const response = await axios.post(`/anatopatologia/solicitudes/${id}/procesar`);
        commit('UPDATE_SOLICITUD', response.data.solicitude);
        commit('ADD_INFORME', response.data.informe);
    },
};

export default {
    namespaced: true,
    state,
    mutations,
    actions,
};
