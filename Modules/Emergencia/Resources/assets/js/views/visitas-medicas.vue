<template>

    <v-row>
        <v-col cols="12" md="4" lg="3">
            <v-row>
                <!-- Estancias -->
                <v-col cols="12" class="mt-3">
                    <v-select dense outlined
                        :items="atencion.estancias"
                        item-value="IdEstancia"
                        item-text="Servicio"
                        label="SERVICIO"
                        v-model="selectedEstancia"
                        hide-details="auto"
                        return-object
                        item-color="warning"
                        :loading="loading"
                        @change="handleChangeEstancia"
                    >
                        <template v-slot:selection="{item}">
                            <v-list-item >
                                <v-list-item-content>
                                    <v-list-item-title>{{item.Servicio}}</v-list-item-title>
                                    <v-list-item-subtitle>
                                        {{item.MedicoRecibe}}
                                        <span class="d-flex">
                                            <v-icon small left>mdi-calendar</v-icon>
                                            {{ item.FechaHoraOcupacion | moment('DD/MM/YYYY HH:mm')}}
                                        </span>
                                    </v-list-item-subtitle>
                                </v-list-item-content>
                            </v-list-item >
                        </template>
                        <template v-slot:item="{item}">
                            <v-list-item-content>
                                <v-list-item-title>{{item.Servicio}}</v-list-item-title>
                                <v-list-item-subtitle>
                                    {{item.MedicoRecibe}}
                                    <span class="d-flex">
                                        <v-icon small left>mdi-calendar</v-icon>
                                        {{ item.FechaHoraOcupacion | moment('DD/MM/YYYY HH:mm')}}
                                    </span>
                                </v-list-item-subtitle>
                            </v-list-item-content>
                        </template>
                    </v-select>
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
            <!-- <pre>{{ selectedEstancia }}</pre> -->

            Servicio actual: {{ atencion.IdServicioActual }} <br>
            Servicio seleccionado: {{ selectedEstancia? selectedEstancia.IdServicio: null }}
            <VisitasMedicas
                ref="VisitasMedicas"
                :IdAtencion="atencion.IdAtencion"
                :IdCuenta="atencion.IdCuenta"
                :IdTipoFinanciamiento="atencion.IdTipoFinanciamiento"

                :IdServicioActual="atencion.IdServicioActual"
                :IdMedicoActual="atencion.IdMedicoActual"
                :IdEstanciaActual="atencion.IdEstanciaActual"
            />
        </v-col>
    </v-row>
</template>

<script>
import InfoPaciente from './../components/Consulta/InfoPaciente.vue'
import InfoAdmision from './../components/Consulta/InfoAdmision.vue'
import VisitasMedicas from './../components/VisitaMedica/Index.vue'

export default {
    components: {
        InfoPaciente,
        InfoAdmision,
        VisitasMedicas,
    },

    data() {
        return {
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

                IdEstanciaActual: null,
                IdServicioActual: null,
                IdMedicoActual: null,
                LlegoAlServicioActual: null,
                MedicoActual: null,
                ServicioActual: null,
            }),

            diagnosticos: [],

            selectedEstancia: null,
        }
    },

    mounted() {
        this.atencion.IdAtencion = parseInt(this.$route.params.id)
        this.getAtencion(this.atencion.IdAtencion)
    },

    methods: {
        handleChangeEstancia() {
            if(this.selectedEstancia) {
                this.$refs.VisitasMedicas.getData(this.selectedEstancia)
            }
        },

        async getAtencion(IdAtencion){
            try {
                this.loadingAtencion = true
                const {data} = await this.atencion.get(`/emergencia/atenciones/${IdAtencion}/show-in-consulta`)
                this.atencion.fill(data.data)
                this.selectedEstancia = this.atencion.estancias.length? JSON.parse(JSON.stringify(this.atencion.estancias[0])): null
                this.handleChangeEstancia()
            } catch (error) {
                console.error(error.message)
                this.$toast('error', "No se pudo cargar los datos de la atencion")
            } finally {
                this.loadingAtencion = false
            }
        }
    }
}
</script>

<style>

</style>
