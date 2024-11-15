export default {
    namespaced: true,
    state: () => ({
        meta: new Object(),
        loaded: false,
        dataOriginal: null,
        form: new Form({
            IdKardex: null,
            IdAtencion: null,
            IdEmpleado: null,
            IdServicio: null,
            Secuencia: null,

            Servicio: null,
            Empleado: null,
            Piso: null,
            Edad: null,
            IdTipoEdad: null,
            TipoEdad: null,
            Peso: null,
            IdFuenteFinanciamiento: null,
            FuenteFinanciamiento: null,
            IdTipoFinanciamiento: null,
            TipoFinanciamiento: null,
            CodigoAsegurado: null,
            DiagnosticosEnf: null,
            IdGradoDependencia: null,
            GradoDependencia: null,

            FechaRegistro: null,
            FechaCierre: null,
            FechaApertura: null,

            Diagnosticos: new Array(),
            Seguimientos: new Array(),
            Soluciones: new Array(),
            Medicamentos: new Array(),
            Intervenciones: new Array(),
            Atencion: new Object(),
            Paciente: new Object(),
            Estancia: new Object(),
        }),
        SeguimientoActual: new Object()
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
        getRegistro({ dispatch, state }, IdRegistro) {
            if (state.loaded) {
                return state.form;
            } else {
                return dispatch('find', IdRegistro)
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
