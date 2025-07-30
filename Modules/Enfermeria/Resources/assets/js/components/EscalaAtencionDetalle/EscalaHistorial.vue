<template>
    <div style="margin-top: -2px;">
        <v-btn rounded class="ml-1" x-small color="error" @click="open()">
            <v-icon small>mdi-clipboard-text-clock</v-icon>&nbsp;HISTORIAL
        </v-btn>
        <v-dialog v-model="dialog" width="1200" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}
                <v-chip v-if="paciente.EsPediatricoEscala || paciente.EsAdultoEscala"
                    class="ma-2" small color="cyan" text-color="white" >
                    {{ paciente.EsPediatricoEscala ? 'Paciente Pediátrico' : 'Paciente Adulto' }} ({{ paciente.edadEscalaTexto }}) - {{ paciente.ApellidosNombres }}
                    <!-- - {{ paciente.edadEscala }} -->
                </v-chip>
                <v-spacer></v-spacer>
                <v-btn dark fab x-small absolute right color="error" style="right: 20px;top: 16px;" @click="closeForm()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0"></v-divider>
            <v-card-text>
<!-- Línea de tiempo para mostrar las escalas -->
        <v-timeline align-top dense class="ml-n10">
          <v-timeline-item
            v-for="(escala, index) in groupedData"
            :key="escala.nombreEscala + index"
            small
            color="primary"
          >
            <!-- Encabezado de la escala -->
            <template v-slot:opposite>
              <span class="font-weight-bold">{{ escala.FechaRegistro }}</span>
            </template>

            <!-- Panel expandible para mostrar los detalles de la escala -->
            <v-expansion-panels class="ml-n5">
              <v-expansion-panel>
                <v-expansion-panel-header>
                  <!-- <strong>{{ escala.nombreEscala }}</strong> -  -->
                  <strong>{{ escala.subescalas[0].nombreSubescala }}</strong>
                </v-expansion-panel-header>
                <v-expansion-panel-content>
                  <!-- Tabla para mostrar los campos y registros -->
                  <v-simple-table dense class="elevation-2 rounded mt-n2">
                    <thead>
                        <tr>
                        <th>Fecha de Registro</th>
                        <th v-for="(registro, index) in escala.registros" :key="index">
                          {{ new Date(registro.FechaRegistro).toLocaleString('es-ES', { day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit' }) }}
                        </th>
                      </tr>
                      <tr>
                        <th style="background-color: #358bc6">Campo</th>
                        <th style="background-color: #358bc6" v-for="(registro, index) in escala.registros" :key="index">
                          Puntaje: [{{ registro.Puntaje }}]
                        </th>
                      </tr>
                    </thead>
                    <tbody>
                        <tr v-for="campo in escala.campos" :key="campo.nombreCampo">
                            <td>{{ campo.nombreCampo }}</td>
                            <td v-for="(registro, index) in escala.registros" :key="index">
                            <!-- Tooltip para mostrar la descripción -->
                                <v-tooltip bottom>
                                    <template v-slot:activator="{ on, attrs }">
                                        <span v-bind="attrs" v-on="on">
                                            {{ obtenerValor(registro, campo.nombreCampo) }}
                                        </span>
                                    </template>
                                    <span>{{ obtenerDescripcion(registro, campo.nombreCampo) }}</span>
                                </v-tooltip>
                            </td>
                        </tr>
                        <!-- Fila para el comentario de cada subescala -->
                        <tr v-for="subescala in escala.subescalas" :key="subescala.IdSubescala">
                            <td>Comentario</td>
                            <td v-for="(registro, index) in escala.registros" :key="index">
                            
                            <v-tooltip bottom>
                                <template v-slot:activator="{ on, attrs }">
                                <span v-bind="attrs" v-on="on">
                                    <v-icon small color="success">mdi-comment-eye</v-icon>
                                </span>
                                </template>
                                <span>{{ registro.comentarios[subescala.IdSubescala] || 'SIN COMENTARIO' }}</span>
                            </v-tooltip>
                            </td>
                        </tr>
                        </tbody>
                  </v-simple-table>
                </v-expansion-panel-content>
              </v-expansion-panel>
            </v-expansion-panels>
          </v-timeline-item>
        </v-timeline>
      </v-card-text>
        </v-card>
    </v-dialog>
    </div>
</template>

<script>
import { mapState, mapActions } from 'vuex';

export default {
    props: {
        IdAtencion: { type: Number },
        Atencion: { type: Object },
    },
    data() {
        return {
            icon: 'mdi-ruler',
            title: 'ESCALAS',
            dialog: false,
            saving: false,
            loading: false,
            apiResource: '/enfermeria/escaladetalle',
            action: null,
            loadingForm: false,
            items: [],
            groupedData: [],
            loadedData: false,
        };
    },
    computed: {
        ...mapState('repo/escalas', [
            'escalasList', // Lista de escalas desde Vuex
            'subescalasList', // Lista de subescalas desde Vuex
            'camposList', // Lista de campos desde Vuex
            'valoresCampoList', // Lista de valores desde Vuex
        ]),

        paciente() {
            return this.Atencion.Paciente || this.Atencion.paciente ;
        },
        readonly() {
            return ['delete', 'show'].includes(this.action);
        },
        clearable() {
            return ['create', 'edit'].includes(this.action);
        },
    },

    methods: {
        ...mapActions('repo/escalas', [
            'getEscalas', // Acción para cargar las escalas
        ]),
        open() {
            this.dialog = true
            this.loadHistorialData(); // Carga los datos del historial
        },

        // close() {
        //     this.dialog = false
        // },
        closeForm() {
            this.action = null;
            this.dialog = false;
        },
        async loadHistorialData() {
            this.loading = true; // Activa el estado de carga
            try {
                // Realiza la solicitud HTTP al backend
                const response = await axios.get(`/enfermeria/escaladetalle/historial/${this.IdAtencion}`);
                this.groupedData = this.agruparDatos(response.data.data);  // Asigna los datos agrupados
            } catch (error) {
                console.error('Error al obtener el historial:', error);
            } finally {
                this.loading = false; // Desactiva el estado de carga
            }
        },
        // Método para agrupar los datos en el formato deseado
        agruparDatos(data) {
        const grouped = [];

        data.forEach((escala) => {
            const nombreEscala = escala.nombreEscala;

            // Buscar si la escala ya está en el array agrupado
            let escalaExistente = grouped.find((e) => e.nombreEscala === nombreEscala);

            if (!escalaExistente) {
            // Si no existe, crear una nueva entrada
            escalaExistente = {
                nombreEscala: nombreEscala,
                FechaRegistro: escala.FechaRegistro, // Fecha de registro
                subescalas: escala.subescalas, // Subescalas
                campos: this.obtenerCamposUnicos(escala.subescalas), // Obtener campos únicos
                registros: [], // Almacenar los registros (fechas y valores)
            };
            grouped.push(escalaExistente);
            }

            // Agregar el registro actual
            escalaExistente.registros.push({
            FechaRegistro: escala.FechaRegistro,
            Puntaje: this.obtenerPuntajeTotal(escala.subescalas), // Obtener el puntaje total
            comentarios: this.obtenerComentariosPorSubescala(escala.subescalas), // Obtener los comentarios por subescala
            valores: this.obtenerValoresPorCampo(escala.subescalas),
            });
        });

        return grouped;
        },
        
        obtenerValor(registro, nombreCampo) {
            const valor = registro.valores[nombreCampo];
            return valor ? valor.valorItem : 'N/A'; // Devuelve el valorItem
        },

        obtenerDescripcion(registro, nombreCampo) {
            const valor = registro.valores[nombreCampo];
            return valor ? valor.descripcionItem : 'N/A'; // Devuelve la descripcionItem completa
        },
        // Método para obtener el puntaje total de las subescalas
        obtenerPuntajeTotal(subescalas) {
            return subescalas.reduce((total, subescala) => total + (subescala.Puntaje || 0), 0);
        },
        // Método para obtener los comentarios por subescala
        obtenerComentariosPorSubescala(subescalas) {
            const comentarios = {};

            subescalas.forEach((subescala) => {
                comentarios[subescala.IdSubescala] = subescala.Comentario || 'SIN COMENTARIOS';
            });

            return comentarios;
        },

        // Método para obtener los campos únicos de las subescalas
        obtenerCamposUnicos(subescalas) {
        const camposUnicos = new Set();

        subescalas.forEach((subescala) => {
            subescala.camposDetalle.forEach((campo) => {
            camposUnicos.add(campo.nombreCampo);
            });
        });

        return Array.from(camposUnicos).map((nombreCampo) => ({ nombreCampo }));
        },
        // Método para obtener los valores de los campos por registro
        obtenerValoresPorCampo(subescalas) {
            const valores = {};

            subescalas.forEach((subescala) => {
                subescala.camposDetalle.forEach((campo) => {
                valores[campo.nombreCampo] = {
                    descripcionItem: campo.descripcionItem, // Descripción del campo
                    valorItem: campo.valorItem, // Valor del campo
                };
                });
            });

            return valores;
        }
        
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
</style>