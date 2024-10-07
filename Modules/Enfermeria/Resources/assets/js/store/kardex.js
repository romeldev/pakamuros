export default {
    namespaced: true,
    state: () => ({
        meta: new Object(),
        loaded: false,
        dataOriginal: null,
        form: new Form({
            IdKardex: null,
            IdEmpleado: null,
            IdAtencion: null,
            FechaRegistro: null,
            FechaCierre: null,
            FechaApertura: null,
            SecuenciaEstancia: null,
            IdServicio: null,
            Servicio: null,
            Atencion: new Object(),
            Paciente: new Object(),
            Registro: new Object(),
        }),
    }),
    getters: {
        altered: state => {
            return state.dataOriginal != JSON.stringify(state.form.data());
        }
    },
    mutations: {
        SET_MAESTRAS(state, value) {
            state.meta = value;
        },

    },

    actions: {
        async find({ dispatch, commit, state }, IdRegistro) {
            try {
                let { data } = await state.form.get(`/enfermeria/kardex/${IdRegistro}`);
                state.form.fill(data);
                state.loaded = true;
                dispatch('resetDataOriginal');
            } catch (error) {
                let { COMMON } = providers;
                console.error(COMMON.http_msg(error));
            }
        },
        resetState({ state }) {
            state.form.reset();
            state.form.clear();
            state.loaded = false;
            state.dataOriginal = null;
        },
        resetDataOriginal({ state }) {
            state.dataOriginal = JSON.stringify(state.form.data());
        }
    },
}
