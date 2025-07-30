<template>
    <div>
        <v-btn class="hover-underline" icon @click="open()" title="HISTORIAL DE ANATOMÍA PATOLÓGICA">
            <v-icon size="26" color="white">mdi-microscope</v-icon>
        </v-btn>

        <v-dialog v-model="dialog" width="800" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
            <v-card :loading="loading">
                <v-card-title>
                    <v-icon left>mdi-microscope</v-icon>
                    HISTORIAL DE ANATOMÍA PATOLÓGICA 
                    <!-- - {{ paciente.ApellidosNombres }} -->
                    <v-spacer></v-spacer>
                    <v-btn dark fab x-small color="error" @click="dialog = false">
                        <v-icon>mdi-close</v-icon>
                    </v-btn>
                </v-card-title>
                <v-divider class="ma-0"></v-divider>
                <v-card-text class="pt-3">
                    <v-expansion-panels accordion multiple class="elevation-0" v-if="historialData.length > 0">
                        <v-expansion-panel v-for="atencion in historialData" :key="atencion.IdAtencion">
                            <v-expansion-panel-header class="py-2">
                                <div class="d-flex align-center">
                                    <v-icon left color="primary">mdi-hospital-box</v-icon>
                                    <div>
                                        <strong>N° Atención - {{ atencion.IdAtencion }}</strong>
                                        <v-chip small color="warning">{{atencion.Servicio}}</v-chip>
                                        <!-- <div class="text-caption">
                                            {{ (atencion.FechaIngreso) }} • {{ atencion.TipoAtencion }}
                                        </div> -->
                                    </div>
                                </div>
                                <template v-slot:actions>
                                    <v-chip small color="info" class="mr-2">
                                        {{ atencion.solicitudes.length }} solicitud(es)
                                    </v-chip>
                                    <v-icon color="primary">$expand</v-icon>
                                </template>
                            </v-expansion-panel-header>
                            
                            <v-expansion-panel-content class="pa-0">
                                <v-timeline dense class="ml-n9 mt-n4">
                                    <v-timeline-item
                                        v-for="(solicitud, index) in atencion.solicitudes"
                                        :key="`${atencion.IdAtencion}-${solicitud.IdSolicitud}-${index}`"
                                        small
                                        color="primary"
                                    >
                                        <v-card outlined class="elevation-1 ml-n4 mt-n2">
                                            <v-card-title class="mt-n1 d-flexz justify-center">
                                                <h6><b>{{ solicitud.nombreSolicitud }}</b></h6>
                                                <v-spacer></v-spacer>
                                                <v-chip class="mt-n2" :color="getEstadoColor(solicitud.Estado)" small>
                                                    {{ getEstadoTexto(solicitud.Estado) }} • {{ solicitud.CodigoMuestra }}
                                                </v-chip>
                                            </v-card-title>
                                            
                                            <v-simple-table dense class="elevation-0 mt-n4">
                                                <thead>
                                                    <tr>
                                                        <th style="background-color: #358bc6; width: 60px">PDF</th>
                                                        <th style="background-color: #358bc6">Proceso</th>
                                                        <th style="background-color: #358bc6">Fecha</th>
                                                        <th style="background-color: #358bc6">Usuario</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="proceso in solicitud.procesos" :key="proceso.nombre">
                                                        <td class="text-center">
                                                            <v-btn v-if="proceso.nombre === 'Solicitud'" icon small @click="generateSolicitud(solicitud.IdSolicitud)">
                                                                <v-icon color="error">mdi-file-pdf-box</v-icon>
                                                            </v-btn>
                                                            <v-btn v-if="proceso.nombre === 'Resultados'" icon small @click="generateInforme(solicitud.IdInforme)">
                                                                <v-icon color="error">mdi-file-pdf-box</v-icon>
                                                            </v-btn>
                                                        </td>
                                                        <td>{{ proceso.nombre }}</td>
                                                        <td>{{ proceso.fecha }}</td>
                                                        <td>{{ proceso.usuario }}</td>
                                                    </tr>
                                                </tbody>
                                            </v-simple-table>
                                        </v-card>
                                    </v-timeline-item>
                                </v-timeline>
                            </v-expansion-panel-content>
                        </v-expansion-panel>
                    </v-expansion-panels>
                    <v-alert v-else type="error" class="mt-4">
                        No hay datos de historial disponibles.
                    </v-alert>
                </v-card-text>
            </v-card>
        </v-dialog>
    </div>
</template>

<script>
export default {
    props: {
        paciente: { type: Object, required: true }, // Ahora recibimos directamente el paciente
    },
    data() {
        return {
            icon: 'mdi-microscope',
            title: 'HISTORIAL DE ANATOMÍA PATOLÓGICA',
            dialog: false,
            loading: false,
            historialData: [],
        };
    },
    methods: {
        open() {
            this.dialog = true;
            this.loadHistorialData();
        },
        
        getEstadoColor(estado) {
            switch (estado) {
                case '0': return 'primary';
                case '1': return 'warning';
                case '2': return 'success';
                default: return 'error';
            }
        },

        getEstadoTexto(estado) {
            switch (estado) {
                case '0': return 'Pendiente';
                case '1': return 'En Proceso';
                case '2': return 'Finalizado';
                default: return 'Desconocido';
            }
        },

        async loadHistorialData() {
            this.loading = true;
            try {
                const response = await axios.get(`/anatopatologia/historial-paciente/${this.paciente.IdPaciente}`);
                this.historialData = response.data.data;
            } catch (error) {
                console.error('Error al obtener el historial:', error);
                this.$store.dispatch('showSnackbar', {
                    text: 'Error al cargar el historial',
                    color: 'error'
                });
            } finally {
                this.loading = false;
            }
        },

        generateSolicitud(IdSolicitud) {
            const url = `/anatopatologia/solicitudes/${IdSolicitud}/solicitud`;
            window.open(url, '_blank');
        },

        generateInforme(IdInforme) {
            const url = `/anatopatologia/resultados/${IdInforme}/informe`;
            window.open(url, '_blank');
        }
    }
};
</script>

<style scoped>
.hover-underline:hover {
    text-decoration: underline;
    text-decoration-color: #f0f8ff;
    text-decoration-thickness: 2px;
    text-underline-offset: 4px;
}

.v-data-table {
    margin-top: 16px;
    text-align: center;
}

.v-data-table th {
    font-weight: bold;
    text-align: center !important;
}

.v-expansion-panel-header {
    font-weight: bold;
}
</style>