export const config = {
    state: {
        VueEnv: 'development',
        LaravelEnv: 'local',

        navigationLoading: false,
        navigationIdEvolucion: null,

        zoom: localStorage.getItem("zoom")? parseInt(localStorage.getItem("zoom")) : 100,

        darkTheme: localStorage.getItem("darkTheme") || 0,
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

        SET_ZOOM(state, value) {
            state.zoom = value;
            localStorage.setItem("zoom", value);
            
            // Aplica zoom solo al contenido principal (no a toda la app)
            const content = document.querySelector('.v-main__wrap'); // Contenedor de Vuetify
            if (content) {
                content.style.zoom = `${value}%`;
            }
        },

        SET_DARK_THEME(state, value) {
            state.darkTheme = value;
            localStorage.setItem("darkTheme", value)
        }
    }
}
