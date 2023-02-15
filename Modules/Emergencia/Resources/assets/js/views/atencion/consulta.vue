<template>
    <v-row>
        <v-col cols="12" sm="6">
            <TriajeIngreso :sv="atencion.SvIngreso" />
        </v-col>

        <v-col cols="12" sm="6">
            Historial de alergias del paciente
            <Alergias />
        </v-col>

        <v-col cols="12">
            <AtencionEmergencia ref="AtencionEmergencia" :atencion="atencion"/>
        </v-col>
    </v-row>
</template>

<script>
import { mapState } from 'vuex'
import AtencionEmergencia from '../../components/Consulta/AtencionEmergencia.vue'
import TriajeIngreso from './../../components/Consulta/TriajeIngreso.vue'
import AtencionDiagnosticos from './../../components/AtencionDiagnostico/Index.vue'
import Alergias from '@moduleEmer/components/Alergia/Index.vue'

export default {
    components: {
        AtencionDiagnosticos,
        AtencionEmergencia,
        TriajeIngreso,
        Alergias,
    },

    data() {
        return {
            tab: 'tab-anamnesis',
            loading: false,

            atencion2: new Form({
                IdAtencion: null,
                IdCuenta: null,
                IdServicioIngreso: null,
                IdMedicoIngreso: null,
                FechaHoraIngreso: null,
                IdTipoGravedad: null,
                IdFuenteFinanciamiento: null,
                IdTipoFinanciamiento: null,
                IdTipoServicio: null,
                IdOrigenAtencion: null,

                // Relaciones
                TipoServicio: null,
                Origen: null,
                ServicioIngreso: null,
                MedicoIngreso: null,
                Gravedad: null,
                FuenteFinanciamiento: null,
                TipoFinanciamiento: null,

                // Paciente
                paciente: {
                    IdPaciente: null,
                    ApellidosNombres: null,
                    NroDocumento: null,
                    NroHistoriaClinica: null,
                    EdadText: null,
                    Sexo: null,
                    Ocupacion: null,
                    EstadoCivil: null,
                },

                // Ocupaciones
                estancias: [],
            }),

            diagnosticos: [],

            selectedEstancia: null,
        }
    },

    computed: {
        ...mapState({
            IdAtencion: (state) => state.emergencia.atencion.IdAtencion,
            atencion: (state) => state.emergencia.atencion.atencion,
        }),
    },

    mounted() {

    },

    methods: {

    }
}
</script>

<style>

</style>
