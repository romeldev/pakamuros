import Form from "@/plugins/modules/Form"
import Moment from 'moment';
Moment.locale('es');
export default {
    namespaced: true,

    state: {
        form: new Form({
            id: null,
            postulante_id: null,
            edad_postulante_anos: null,
            fechaSolicitud: Moment().format("YYYY-MM-DD"),
            horaSolicitud: Moment().format("HH:mm"),
            codigoPostulante: null,
            estadoexamenfisico_id: null,
            obser_examenFisico: null,
            precalificacion_id: null,
            tipodonante_id: null,
            calificadonante_id: null,
            especialista_entrev_id: null,
            especialista_validador_id: null,
            id_pacienteGalenhos: null,
            diferido: false,
            motivo_diferido: null,
            pacienteGalenhos: null,
            otros: null,
        }),
        examLabForm: new Form({
            id: null,
            solicitud_id: null,
            tomo_prueba_id: null,
            valido_prueba_id: null,
            gruposanguineo_id: null,
            grupo_sanguineo: null,
            factor_rh: null,
            titulacion: null,
            score: null,
            hemoglobina: null,
            hematocrito: null,
            fenotipo_id: null,
            diferido: false,
            motivo_diferido: null,
            acces_venoso_id: null,
        }),
        examFisicoForm: new Form({
            id: null,
            solicitud_id: null,
            especialista_id: null,
            peso: null,
            talla: null,
            presion_sistolica: null,
            presion_diastolica: null,
            frec_cardiaca: null,
            temperatura: null,
            acces_venoso_id: null,
            estadoexamenfisico_id: null,
            observacion: null,
        }),
        cuestExamForm: new Form({
            id: null,
            solicitud_id: null,
            respuestasExaminador: [],
        }),
        precalificionForm: new Form({
            id: null,
            solicitud_id: null,
            tiempo: null,
            permanencia_id: 3,
            fecha_habilitacion: null,
            motivo: null,
            precalificacion_id: 1,
        }),
        postulanteForm: new Form({
            id: null,
            Email: null,
            ApellidoPaterno: null,
            ApellidoMaterno: null,
            Nombres: null,
            FechaNacimiento: null,
            IdDocIdentidad: 1,
            NroDocumento: null,
            Telefono: null,
            IdTipoSexo: null,
            IdProcedencia: null,
            IdGradoInstruccion: null,
            IdEstadoCivil: null,
            IdTipoOcupacion: null,
            IdPaisDomicilio: null,
            IdDepartamentoDomicilio: null,
            IdProvinciaDomicilio: null,
            IdDistritoDomicilio: null,
            IdCentroPobladoDomicilio: null,
            DireccionDomicilio: null,
            IdEtnia: null,
            isUpdated: false,
            //ADD
            viajes: [],
            solicitudes: [],
        }),
    },

    getters: {
    },

    mutations: {
        SET_POSTULANTE(state, value) {
            state.postulanteForm.fillForce(value);
            state.postulanteForm.isUpdated = false;
            state.postulanteForm.edad_postulante_anos = value.Edad;
        },
        SET_EXAMEN_LAB(state, value) {
            state.examLabForm.innerAssignForm(value);
        },
        SET_EXAMEN_FISICO(state, value) {
            state.examFisicoForm.innerAssignForm(value);
        },
        SET_CUEST_EXAM(state, value) {
            state.cuestExamForm.innerAssignForm(value);
        },
        SET_PRECALIFICACION(state, value) {
            state.precalificionForm.fill(value);
        },
    },
    actions: {
        FILL_DATA({ commit, state }, value) {
            let { postulante, paciente, examenPreDonacion, examenFisico, respuestasExaminador, precalificacionDetalle } = value;
            state.form.innerAssignForm(value);
            let solicitud_id = state.form.id;
            if (postulante) {
                if (paciente) {
                    postulante.id_pacienteGalenhos = paciente.IdPaciente;
                    postulante.pacienteGalenhos = paciente.ApellidosNombres;
                    postulante.solicitud_id = solicitud_id;
                }
                commit('SET_POSTULANTE', postulante);
            }
            if (examenPreDonacion) {
                examenPreDonacion.solicitud_id = solicitud_id;
                commit('SET_EXAMEN_LAB', examenPreDonacion);
            }
            if (examenFisico) {
                examenFisico.solicitud_id = solicitud_id;
                commit('SET_EXAMEN_FISICO', examenFisico);
            }
            if (respuestasExaminador) {
                respuestasExaminador.respuestasExaminador = respuestasExaminador;
                respuestasExaminador.solicitud_id = solicitud_id;
                commit('SET_CUEST_EXAM', respuestasExaminador);
            }
            if (precalificacionDetalle) {
                precalificacionDetalle.solicitud_id = solicitud_id;
                commit('SET_PRECALIFICACION', precalificacionDetalle);
            }
        }
    },
}
