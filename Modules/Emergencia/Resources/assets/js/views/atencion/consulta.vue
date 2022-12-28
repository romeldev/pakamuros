<template>
    <v-row>
        <v-col cols="12">
            <v-tabs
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
                <v-tab href="#tab-recetas">
                    SOLICITUDES Y RECETAS
                </v-tab>
            </v-tabs>

            <v-tabs-items v-model="tab">
                <v-tab-item value="tab-anamnesis" eager>
                    <Anamnesis ref="Anamnesis"
                        :IdAtencion="IdAtencion"
                    />
                </v-tab-item>
                <v-tab-item value="tab-diagnosticos" eager>
                    <AtencionDiagnosticos ref="AtencionDiagnosticos"
                        :IdAtencion="IdAtencion"
                        :IdClasificacion="2"
                    />
                </v-tab-item>
                <v-tab-item value="tab-recetas" eager>
                    <Recetas ref="Recetas"
                        :IdAtencion="IdAtencion"
                        :IdCuenta="atencion.IdCuenta"
                        :IdTipoFinanciamiento="atencion.IdTipoFinanciamiento"

                        :IdServicio="atencion.IdServicioIngreso"
                        :IdMedico="atencion.IdMedicoIngreso"
                    />

                    <!-- <v-card class="text-right mt-3" tile flat>
                        <v-btn text color="orange" v-if="atencion.IdAtencion" @click="$refs.SolicitudForm.openForm()">
                            Otros CPT
                        </v-btn>
                        <SolicitudForm ref="SolicitudForm" :IdCuenta="atencion.IdAtencion" />
                    </v-card> -->
                </v-tab-item>
            </v-tabs-items>
        </v-col>
    </v-row>
</template>

<script>
import { mapState } from 'vuex'
import Anamnesis from './../../components/Consulta/Anamnesis.vue'
import Recetas from './../../components/Receta/Index.vue'
// import SolicitudForm from './../../components/Solicitud/SolicitudForm.vue'
import AtencionDiagnosticos from './../../components/AtencionDiagnostico/Index.vue'


export default {
    components: {
        AtencionDiagnosticos,
        Recetas,
        // SolicitudForm,
        Anamnesis,
    },

    data() {
        return {
            tab: 'tab-anamnesis',
            // tab: 'tab-recetas',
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

        _servicioActual() {
            const estancia = this.atencion.estancias[0]

            return estancia? {
                IdServicio: estancia.IdServicio,
                IdMedico: estancia.IdMedicoOrdena,
                Servicio: estancia.Servicio,
                Medico: estancia.MedicoOrdena,
                LlegoAlServicio: estancia.LlegoAlServicio,
            }: {
                IdServicio: null,
                IdMedico: null,
                Servicio: null,
                Medico: null,
                LlegoAlServicio: false,
            }
        }
    },

    mounted() {
        // this.getData()
    },

    methods: {
        handleUpdateDx(data) {
            console.log('handleUpdateDx', data)
        },

        handleRefreshDiagnosticos(data) {
            this.diagnosticos = data
        },

        handelSelectEstancia({estancia}) {
            // console.log('handelSelectEstancia', estancia)
            this.selectedEstancia = estancia
            this.loadRecetas()
        },

        async getData() {
            // console.log('cargar anamnesis, diagnosticos, solicitudes')
            // await this.getAtencion();
            // const diagnosticos =  await this.$store.dispatch('emergencia/atencion/getDiagnosticos')
            // this.$refs.Anamnesis.getData()
            // this.$refs.AtencionDiagnosticos.getData()


            // this.loadRecetas()
        },

        loadRecetas() {
            const config = {
                IdServicio: this.selectedEstancia.IdServicio,
                IdMedico: this.selectedEstancia.IdMedicoRecibe,
                IdVisitaMedica: null,
            }
            this.$refs.Recetas.getData(config)
        },

        async getAtencion(){
            try {
                this.loading = true
                const {data} = await this.atencion.get(`/emergencia/atenciones/${this.IdAtencion}/show-in-consulta`)
                this.atencion.fill(data.data)
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        }
    }
}
</script>

<style>

</style>
