import moment from 'moment';
export default {
    namespaced: true,
    state: () => ({
        meta: new Object(),
        diabetesLoaded: false,
        dataOriginal: null,
        prevRoute: null,
        form: new Form({
            IdCuentaAtencion: null,
            Atencion: new Object(),
            Seguimiento: {
                EsControl: true,
                IdSeguimiento: null,
                IdPaciente: null,
                EESS: null,
                NroHistoriaClinica: null,
                NroFicha: null,
                ApellidosNombres: null,
                ApellidoPaterno: null,
                ApellidoMaterno: null,
                Nombres: null,
                IdSexo: null,
                IdPais: null,
                IdDepartamento: null,
                IdProvincia: null,
                IdDistrito: null,
                FechaNacimiento: null,
                Edad: null,
                IdGradoInstruccion: null,
                IdDocIdentidad: null,
                NroDocumento: null,
                UbigeoRes: null,
                Direccion: null,
                Telefono: null,
                TelefonoAcompanante: null,
                Asegurado: 2,
                IdTipoSeguro: null,
                OtroSeguro: null,
            },
            Captacion: {
                IdCaptacion: null,
                FechaCaptacion: moment().startOf('month').format('YYYY-MM-DD'),
                IdTipoCaso: null,
                TiempoEnfAnios: null,
                TiempoEnfMeses: null,
                IdTipoDiabetes: null,
                OtroTipoDiabetes: null,
                Peso: null,
                Talla: null,
                IMC: null,
                PerimetroCintura: null,
                Presion: null,
                NroConsultas: null,
                NroHospi: null,
            },
            Laboratorio: {
                IdLab: null,
                Glicemia: null,
                GlicemiaPostPrandial: null,
                TTG: null,
                HemoGlicolisada: null,
                Microalbuminuria: null,
                Proteinuria: null,
                ColesterolLDL: null,
                ColesterolHDL: null,
                ColesterolTotal: null,
                Trigliceridos: null,
                CreatininaSerica: null,
                IdEstadoCaso: null,
            },
            Comorbilidad: {
                IdComorbilidad: null,
                HipertensionArt: 0,
                Obesidad: null,
                Dislipidemia: null,
                Anemia: null,
                HigadoGraso: null,
                EnfTiroidea: null,
                Tuberculosis: null,
                Tabaquismo: null,
                Cancer: null,
                OtroCancer: null,
                Otros: 0,
                OtraComorbilidad: null,
            },
            Complicacion: {
                IdComplicacion: null,
                Evaluado: 2,
                Neuropatia: null,
                NoProliferativa: null,
                Proliferativa: null,
                SinAmputacion: null,
                ConAmputacion: null,
                Hipoglicemia: null,
                Nefropatia: null,
                EnfIsquemica: null,
                EnfCerebroVascular: null,
                EnfArterial: null,
            },
            Tratamiento: {
                IdTratamiento: null,
                TratamientoNoMed: false,
                Metformina: null,
                Sulfolinurea: null,
                InhibidoresDPP4: null,
                InsulinaHuman: null,
                InsulinaAnalogas: null,
                Glargina100: null,
                Glargina300: null,
                Lyspro: null,
                Glusilina: null,
                Aspart: null,
                Deglude: null,
                Glitazonas: null,
                Glifozinas: null,
                Agonistas: null,
                OtroTratamiento: null,
                TiempoAnios: null,
                TiempoMeses: null,
                Educacion: 2,
                IdCumplimiento: null,
                Medico: null,
                cmp: null,

            },
            DatosAdicionales: {
                IdAdicional: null,
                IdSeguimiento: null,
                IdMedicoTratante: null,
                CmpMedicoTratante: null,
                IdProfesionalCompleto: null,
                IdColegioProfCompleto: null,
                ColegiaturaProf: null,
                PuedeEnviar: false,
                Observaciones: null,
            }
        })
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
        SET_SEGUIMIENTO(state, value) {
            state.form.Seguimiento = value;
        },
        SET_CAPTACION(state, value) {
            state.form.Captacion = value;
        },
        SET_LABORATORIO(state, value) {
            state.form.Laboratorio = value;
        },
        SET_COMORBILIDAD(state, value) {
            state.form.Comorbilidad = value;
        },
        SET_COMPLICACION(state, value) {
            state.form.Complicacion = value;
        },
        SET_TRATAMIENTO(state, value) {
            state.form.Tratamiento = value;
        },
        SET_DATOS_ADICIONALES(state, value) {
            state.form.DatosAdicionales = value;
        },
        SET_PREV_ROUTE(state, value) {
            state.prevRoute = value.name == 'epi.diabetes' ? value : state.prevRoute;
        }
    },
    actions: {
        FETCH_TO_COMMON: async ({ dispatch }, values) => {
            let { FETCH } = providers;
            let fallback = (error) => { store.dispatch("SHOW_ERROR", error) }
            return FETCH['COMMON_V2']('/epidemio/common', values, fallback);
        },
        FETCH_MAESTRAS: async ({ commit, dispatch }) => {
            try {
                const { data } = await dispatch('FETCH_TO_COMMON', "diabetesMeta");
                commit('SET_MAESTRAS', data);
                return data;
            } catch (error) {
                let { COMMON } = providers;
                console.error(COMMON.http_msg(error));
                return null;
            }
        },
        async fetchSeguimiento({ dispatch, commit, state }, IdRegistro) {
            try {
                let { data } = await state.form.get(`/epidemio/diabetes/${IdRegistro}`);
                state.form.fill(data);
                state.diabetesLoaded = true;
                dispatch('resetDataOriginal');
            } catch (error) {
                let { COMMON } = providers;
                console.error(COMMON.http_msg(error));
            }
        },
        getRegistro({ dispatch, state }, IdRegistro) {
            if (state.diabetesLoaded) {
                return state.form;
            } else {
                return dispatch('fetchSeguimiento', IdRegistro)
            }
        },
        resetState({ state }) {
            state.form.reset();
            state.form.clear();
            state.diabetesLoaded = false;
        },
        resetDataOriginal({ state }) {
            state.dataOriginal = JSON.stringify(state.form.data());
        }

    }
}
