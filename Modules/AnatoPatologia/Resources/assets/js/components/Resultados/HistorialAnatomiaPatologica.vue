<template>
    <div>
        <v-btn class="hover-underline" icon @click="open()" title="HISTORIAL DE ANATOMÍA PATOLÓGICA">
            <v-icon size="26" color="white">mdi-microscope</v-icon>
        </v-btn>

        <v-dialog v-model="dialog" width="800" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
            <v-card :loading="loading">
                <v-card-title>
                    <v-icon left v-if="icon">{{icon}}</v-icon>
                    {{ title }}<!-- - {{ Atencion.IdAtencion }} -->
                     <!-- <v-chip v-if="paciente.EsPediatricoEscala || paciente.EsAdultoEscala"
                        class="ma-2" small color="cyan" text-color="white" >
                        <-- {{ paciente.EsPediatricoEscala ? 'Paciente Pediátrico' : 'Paciente Adulto' }}-- {{ paciente.ApellidosNombres }} ({{ paciente.edadEscalaTexto }}) 
                    </v-chip>  -->
                    <v-spacer></v-spacer>
                    <v-btn dark fab x-small absolute right color="error" style="right: 20px;top: 16px;" @click="dialog = false">
                        <v-icon>mdi-close</v-icon>
                    </v-btn>
                </v-card-title>
                <v-divider class="ma-0"></v-divider>
                <v-card-text>
                    <v-timeline align-top dense class="ml-n10" v-if="historialData.length > 0">
                        <v-timeline-item
                            v-for="(solicitud, index) in historialData"
                            :key="solicitud.IdInforme + index"
                            small
                            color="primary"
                        >
                            <template v-slot:opposite>
                                <span class="font-weight-bold"></span>
                            </template>
                            <v-expansion-panels class="ml-n5">
                                <v-expansion-panel>
                                    <v-expansion-panel-header>
                                        <strong>{{ solicitud.nombreSolicitud }}</strong>
                                        <v-spacer></v-spacer>
                                        <v-chip :color="getEstadoColor(solicitud.EstadoPro)" small style="text-align: center; display: flex; justify-content: center;">
                                            {{ getEstadoTexto(solicitud.EstadoPro) }} - {{ solicitud.CodigoMuestra }}
                                        </v-chip>
                                    </v-expansion-panel-header>
                                    <v-expansion-panel-content>
                                        <v-simple-table dense class="elevation-2 rounded mt-n2">
                                            <thead>
                                                <tr>
                                                    <th style="background-color: #358bc6">PDF</th>
                                                    <th style="background-color: #358bc6">Proceso</th>
                                                    <th style="background-color: #358bc6">Fecha</th>
                                                    <th style="background-color: #358bc6">Usuario</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="proceso in solicitud.procesos" :key="proceso.nombre">
                                                    <td>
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
                                    </v-expansion-panel-content>
                                </v-expansion-panel>
                            </v-expansion-panels>
                        </v-timeline-item>
                    </v-timeline>

                    <v-alert v-else type="error" class="mt-6">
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
        IdAtencion: { type: Number },
        Atencion: { type: Object, default: () => ({
                Paciente: {}, // Asegúrate de que Paciente esté definido
            }), },
    },
    data() {
        return {
            icon: 'mdi-ruler',
            title: 'HISTORIAL DE ANATOMÍA PATOLÓGICA',

            dialog: false,
            saving: false,
            loading: false,
            apiResource: '/anatopatologia/historialSR',
            action: null,
            loadingForm: false,
            items: [],
            historialData: [], // Almacena los datos del historial
            loadedData: false,
        };
    },
    computed: {

        paciente() {
            return this.Atencion.Paciente;
        },
    },

    methods: {
        open() {
            this.dialog = true
            this.loadHistorialData();
        },
        // Método para obtener el color según el estado
            getEstadoColor(estado) {
                switch (estado) {
                    case 0: // Pendiente
                        return 'primary';
                    case 1: // En Proceso
                        return 'warning';
                    case 2: // Finalizado
                        return 'success';
                    default:
                        return 'error'; // Color por defecto en caso de un estado desconocido
                }
            },

            // Método para obtener el texto según el estado
            getEstadoTexto(estado) {
                switch (estado) {
                    case 0: // Pendiente
                        return 'Pendiente';
                    case 1: // En Proceso
                        return 'En Proceso';
                    case 2: // Finalizado
                        return 'Finalizado';
                    default:
                        return 'Desconocido'; // Texto por defecto en caso de un estado desconocido
                }
            },
        async loadHistorialData() {
            this.loading = true; // Activa el estado de carga
            try {
                // Realiza la solicitud HTTP al backend
                const response = await axios.get(`/anatopatologia/informes/historial/${this.IdAtencion}`);
                
                // Verifica la estructura de la respuesta
                console.log('Respuesta del backend:', response.data);

                // Accede a la propiedad "data" que contiene el array de solicitudes
                const data = response.data.data;

                // Transformar los datos para que coincidan con el formato esperado
                this.historialData = data.map(solicitud => ({
                    IdInforme: solicitud.IdInforme,
                    IdSolicitud: solicitud.IdSolicitud,
                    nombreSolicitud: solicitud.nombreSolicitud,
                    CodigoMuestra: solicitud.CodigoMuestra,
                    EstadoPro: solicitud.EstadoPro,
                    procesos: this.getProcesosFromSolicitud(solicitud), // Mapear los procesos
                }));
            } catch (error) {
                console.error('Error al obtener el historial:', error);
                this.mensajeError = "Error al cargar el historial. Intente nuevamente.";
            } finally {
                this.loading = false; // Desactiva el estado de carga
            }
        },

        // Método para mapear los procesos de una solicitud
        getProcesosFromSolicitud(solicitud) {
            const procesos = [
                {
                    nombre: 'Solicitud',
                    fecha: solicitud.FechaSolicitud || null,
                    usuario: solicitud.UsuarioSolicitud || null,
                },
                {
                    nombre: 'Informe',
                    fecha: solicitud.FechaRecepcion || null,
                    usuario: solicitud.nombreUsuario || null,
                },
            ];

            // Agregar "Resultados" solo si el estado es 2 (Finalizado)
            if (solicitud.EstadoPro === 2) {
                procesos.push({
                    nombre: 'Resultados',
                    fecha: solicitud.FechaFinaliza || null,
                    usuario: solicitud.UsuarioFinaliza || null,
                });
            }

            // Filtrar procesos donde tanto la fecha como el usuario no sean null
            return procesos.filter(proceso => proceso.fecha !== null || proceso.usuario !== null);
        },
        generateSolicitud(IdSolicitud) {
            const url = `/anatopatologia/solicitudes/${IdSolicitud}/solicitud`
            window.open(url, '_blank');
        },
        generateInforme(IdInforme) {
            const url = `/anatopatologia/resultados/${IdInforme}/informe`
            window.open(url, '_blank');
        },
        
    },
};
</script>

<style scoped>
    /* Estilos personalizados si es necesario */
    .text-h6 {
    color: #1976d2; /* Color azul para los títulos de las escalas */
    }

    .v-data-table {
    margin-top: 16px; /* Espacio arriba de la tabla */
    text-align: center;
    }

    .v-data-table th {
    font-weight: bold; /* Negrita para los encabezados de la tabla */
    text-align: center !important;
    }

    .v-expansion-panel-header {
    font-weight: bold; /* Negrita para el encabezado del panel */
    }
    .hover-underline:hover {
        text-decoration: underline;
        text-decoration-color: #f0f8ff;
        text-decoration-thickness: 2px;
        text-underline-offset: 4px;
    }
</style>