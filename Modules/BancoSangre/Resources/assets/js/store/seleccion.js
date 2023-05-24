import Form from "@/plugins/modules/Form"
import Moment from 'moment';
Moment.locale('es');
export default {
    namespaced: true,

    state: {
        postulanteForm: new Form({
            id: null,
            postulante_id: null,
            edad_postulante_anos: null,
            postulante: {},
            fechaSolicitud: Moment().format("YYYY-MM-DD"),
            horaSolicitud: Moment().format("HH:mm"),
            codigoPostulante: null,
            estadoexamenfisico_id: null,
            obser_examenFisico: null,
            precalificacion_id: null,
            tipodonante_id: null,
            calificadonante_id: null,
            id_pacienteGalenhos: null,
            pacienteGalenhos: null,
            viajes: [],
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
        postulante: new Form({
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
        }),
    },

    getters: {
    },

    mutations: {
        setSeleccion(state, { postulante }) {
            state.postulante.fillForce(data);
        }
    },
    actions: {
    },
}
