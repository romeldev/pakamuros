<template>

    <v-row>
        <v-col cols="12" md="4" lg="3">
            <v-row>
                <v-col cols="12">
                    <InfoEstancias
                        ref="InfoEstancias"
                        :estancias="atencion.estancias"
                        :loading="loading"
                        @click:select="handelSelectEstancia"
                    />
                </v-col>
                <v-col cols="12">
                    <InfoPaciente
                        ref="InfoPaciente"
                        :paciente="atencion.paciente"
                        :loading="loading"
                    />
                </v-col>
                <v-col cols="12">
                    <InfoAdmision
                        ref="InfoAdmision"
                        :atencion="atencion"
                        :loading="loading"
                    />
                </v-col>
            </v-row>
        </v-col>
        <v-col cols="12" md="8" lg="9">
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

                <v-tab href="#tab-visitas">
                    VISITAS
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
                        :diagnosticos.sync="diagnosticos"
                    />
                </v-tab-item>
                <v-tab-item value="tab-recetas" eager>
                    <pre>{{ _servicioActual }}</pre>
                    <Recetas ref="Recetas"
                        :IdAtencion="atencion.IdAtencion"
                        :IdCuenta="atencion.IdCuenta"
                        :diagnosticos="diagnosticos"
                        :IdTipoFinanciamiento="atencion.IdTipoFinanciamiento"

                        :IdServicio="_servicioActual.IdServicio"
                        :IdMedico="_servicioActual.IdMedico"
                    />

                    <v-card class="text-right mt-3" tile flat>
                        <v-btn text color="orange" v-if="atencion.IdAtencion" @click="$refs.SolicitudForm.openForm()">
                            Otros CPT
                        </v-btn>

                        <SolicitudForm ref="SolicitudForm" :IdCuenta="atencion.IdAtencion" />
                    </v-card>
                </v-tab-item>
                <v-tab-item value="tab-visitas" eager>
                    <VisitasMedicas ref="VisitasMedicas"
                        :IdAtencion="atencion.IdAtencion"
                        :IdServicio="_servicioActual.IdServicio"
                        :IdMedico="_servicioActual.IdMedico"

                        :IdCuenta="atencion.IdCuenta"
                        :IdTipoFinanciamiento="atencion.IdTipoFinanciamiento"
                    />
                </v-tab-item>
            </v-tabs-items>
        </v-col>
    </v-row>
</template>

<script>
import InfoEstancias from './InfoEstancias.vue'
import InfoPaciente from './InfoPaciente.vue'
import InfoAdmision from './InfoAdmision.vue'
import Anamnesis from './Anamnesis.vue'
import Recetas from './../Receta/Index.vue'
import SolicitudForm from './../Solicitud/SolicitudForm.vue'
import AtencionDiagnosticos from './../AtencionDiagnostico/Index.vue'

import VisitasMedicas from './../VisitaMedica/Index.vue'

export default {
    props: {
        IdPaciente: { type: Number },
        IdAtencion: { type: Number },
    },

    components: {
        InfoEstancias,
        InfoPaciente,
        InfoAdmision,
        AtencionDiagnosticos,
        Recetas,
        SolicitudForm,
        Anamnesis,
        VisitasMedicas,
    },

    data() {
        return {
            tab: 'tab-visitas',
            // tab: 'tab-anamnesis',
            // tab: 'tab-recetas',
            loading: false,

            atencion: new Form({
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
        }
    },

    computed: {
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

    methods: {
        handleUpdateDx(data) {
            console.log('handleUpdateDx', data)
        },

        handleRefreshDiagnosticos(data) {
            this.diagnosticos = data
        },

        handelSelectEstancia({estancia}) {
            console.log('handelSelectEstancia', estancia)
            // this.$refs.Procedimientos.getData(config)
        },

        async getData() {
            // console.log('cargar anamnesis, diagnosticos, solicitudes')
            await this.getAtencion();

            // Selecciona el primer elemento
            this.$refs.InfoEstancias.selectFirst()

            // this.$refs.Anamnesis.getData()
            this.$refs.AtencionDiagnosticos.getData()
            this.$refs.Recetas.getData()
            this.$refs.VisitasMedicas.getData()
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
