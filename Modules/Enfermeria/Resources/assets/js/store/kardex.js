import providers from '@/providers';
let { PERMISSIONS } = providers();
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
        },
        readonlySeguimientoActual: state => {
            return state.form.FechaCierre != null
                || state.SeguimientoActual.FechaCierre != null
                || !PERMISSIONS.CAN('KardexSeguimiento', 'M')
        }
    },
    mutations: {
        SET_MAESTRAS(state, value) {
            state.meta = value;
        },
        SET_SEGUIMIENTO_ACTUAL(state, value) {
            state.SeguimientoActual = value;
        },
        SET_SEGUIMIENTOS(state, value) {
            state.form.Seguimientos = value;
        }
    },

    actions: {
        async find({ dispatch, commit, state }, { id, IdSeguimiento = null }) {
            try {
                let { data } = await state.form.get(`/enfermeria/kardex/${id}`);
                state.form.fill(data);
                state.loaded = true;
                dispatch('getSeguimientoActual', IdSeguimiento);
                dispatch('resetDataOriginal');
            } catch (error) {
                let { COMMON } = providers;
                console.error(COMMON.http_msg(error));
            }
        },
        getRegistro({ dispatch, state }, { id, IdSeguimiento = null }) {
            if (state.loaded) {
                dispatch('getSeguimientoActual', IdSeguimiento);
                return state.form;
            } else {
                return dispatch('find', { id, IdSeguimiento })
            }
        },
        getSeguimientoActual({ commit, state }, IdSeguimiento = null) {
            if (!IdSeguimiento) return;
            let seguimiento = state.form.Seguimientos.find(s => s.IdSeguimiento == IdSeguimiento) || {};
            commit('SET_SEGUIMIENTO_ACTUAL', seguimiento);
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
