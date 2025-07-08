<template>
    <div class="mt-3">
        <AtencionSummary :atencion="atencion" />
        <v-card>
            <v-tabs
                v-model="tab"
                background-color="primary"
                dark
            >
                <v-tab
                    v-for="item in items"
                    :key="item.tab"
                    :href="`#${item.tab}`"
                    @click="handleTab"
                >
                    <v-icon left>{{ item.icon }}</v-icon>
                    {{ item.title }}
                </v-tab>
            </v-tabs>

            <v-tabs-items v-model="tab">
                <v-tab-item
                    v-for="item in items"
                    :key="item.tab"
                    :value="item.tab"
                >
                    <v-card flat>
                    {{item.body}}
                    </v-card>
                </v-tab-item>
            </v-tabs-items>
        </v-card>
    </div>

</template>

<script>
import AtencionSummary from './Summary.vue'

export default {

    components: {
        AtencionSummary
    },

    data() {
        return {
            tab: null,
            items: [
                { tab: 'admision', title: 'Admision', icon: 'mdi-view-dashboard', body: 'datos de admision...' },
                { tab: 'consulta', title: 'Consulta', icon: 'mdi-clipboard-file-outline', body: 'datos de consulta...' },
                { tab: 'evolucion', title: 'Evolucion', icon: 'mdi-chart-timeline-variant', body: 'datos de evolucion...' },
                { tab: 'visitas', title: 'Visitas', icon: 'mdi-bed', body: 'datos de visitas...' },
                { tab: 'derivaciones', title: 'Derivaciones', icon: 'mdi-swap-horizontal', body: 'datos de derivaciones...' },
            ],

            right: null,

            IdAtencion: 373403,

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
                TipoServicio: null,
                Origen: null,
                ServicioIngreso: null,
                MedicoIngreso: null,
                Gravedad: null,
                FuenteFinanciamiento: null,
                TipoFinanciamiento: null,
                IdEstanciaActual: null,
                IdServicioActual: null,
                IdMedicoActual: null,
                LlegoAlServicioActual: null,
                MedicoActual: null,
                ServicioActual: null,
                paciente: {
                    IdPaciente: null,
                    ApellidosNombres: null,
                    NroDocumento: null,
                    NroHistoriaClinica: null,
                    EdadText: null,
                    Sexo: null,
                    Ocupacion: null,
                    EstadoCivil: null
                },
                estancias: [],
            })
        }
    },

    mounted() {
        this.getAtencion()
    },

    methods: {
        handleTab(e) {
            console.log('handleTab', e)
        },

        async getAtencion() {
            try {
                this.loading = true
                const {data} = await axios.get(`/emergencia/atenciones/${this.IdAtencion}/show-in-consulta`)
                this.atencion.fill(data.data)
            } catch (error) {
                this.$toast('error', 'No se pudo cargar los datos de la atencion')
            } finally {
                this.loading = false
            }
        }
    }
};
</script>

<style>
</style>
