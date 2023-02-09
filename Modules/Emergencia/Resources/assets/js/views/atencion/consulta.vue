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

            <Anamnesis ref="Anamnesis" :IdAtencion="IdAtencion"/>

            <!-- <v-tabs
                v-model="tab"
                centered
                slider-color="yellow"
            >
                <v-tab href="#tab-anamnesis">
                    ANAMNESIS
                </v-tab>
                <v-tab href="#tab-diagnosticos">
                    DIAGNOSTICOS
                </v-tab>
            </v-tabs>

            <v-tabs-items v-model="tab">
                <v-tab-item value="tab-anamnesis" eager>

                </v-tab-item>
                <v-tab-item value="tab-diagnosticos" eager>
                    <AtencionDiagnosticos ref="AtencionDiagnosticos"
                        :IdAtencion="IdAtencion"
                        :IdClasificacion="2"
                    />
                </v-tab-item>
            </v-tabs-items> -->
        </v-col>
    </v-row>
</template>

<script>
import { mapState } from 'vuex'
import Anamnesis from './../../components/Consulta/Anamnesis.vue'
import TriajeIngreso from './../../components/Consulta/TriajeIngreso.vue'
import AtencionDiagnosticos from './../../components/AtencionDiagnostico/Index.vue'
import Alergias from '@moduleEmer/components/Alergia/Index.vue'

export default {
    components: {
        AtencionDiagnosticos,
        Anamnesis,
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
