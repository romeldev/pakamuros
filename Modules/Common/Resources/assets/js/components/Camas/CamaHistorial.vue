<template>
  <div>
    <!-- Botón para abrir el diálogo -->
    <v-btn small color="error" class="mt-n1" @click="openVisualizacion()">
      <v-icon small left>mdi-history</v-icon>Historial
    </v-btn>

    <!-- Diálogo principal -->
    <v-dialog v-model="visualizacionDialog" width="950" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
      <v-card :loading="visualizacionLoading">
        <v-card-title>
          <v-icon left>mdi-bed</v-icon>
          CAMAS
          <v-chip class="ml-2" color="primary" text-color="white" small>
            <v-icon left size="24">mdi-bed</v-icon>
            Total camas: {{ totalCamas }}
          </v-chip>
          <v-text-field
            v-model="search" rounded outlined dense
            append-icon="mdi-magnify"
            label="Buscar servicio o especialidad"
            hide-details clearable
            class="shrink ml-2"
          ></v-text-field>
          <v-spacer></v-spacer>
          <v-btn dark fab x-small absolute right color="error" style="right: 20px;top: 16px;" @click="visualizacionDialog = false">
            <v-icon>mdi-close</v-icon>
          </v-btn>
        </v-card-title>
        
        <v-divider class="ma-0 mb-2"></v-divider>
        
        <v-card-text class="pt-3">
          <!-- Expansion panels para especialidades -->
          <v-expansion-panels multiple>
            <v-expansion-panel v-for="especialidad in filteredEspecialidades" :key="especialidad.IdEspecialidad">
              <v-expansion-panel-header>
                <template v-slot:default="{ open }">
                  <div class="d-flex align-center">
                    <v-icon left>{{ open ? 'mdi-chevron-down' : 'mdi-chevron-right' }}</v-icon>
                    <span class="font-weight-bold">{{ especialidad.NombreEspecialidad }}</span>
                    <v-spacer></v-spacer>
                    <v-chip small color="info">
                      {{ especialidad.TotalServicios }} {{ especialidad.TotalServicios === 1 ? 'servicio' : 'servicios' }}
                    </v-chip>
                    <v-chip small color="primary" class="ml-2">
                      {{ especialidad.TotalCamasEspecialidad }} {{ especialidad.TotalCamasEspecialidad === 1 ? 'cama' : 'camas' }}
                    </v-chip>
                  </div>
                </template>
              </v-expansion-panel-header>
              <v-expansion-panel-content>
                <v-row>
                  <v-col 
                    v-for="servicio in especialidad.Servicios" 
                    :key="servicio.IdServicioPropietario"
                    cols="12" sm="6" md="4"
                  >
                    <v-hover v-slot="{ hover }">
                      <!-- Tu card actual de servicio (sin cambios) -->
                      <v-card
                        :elevation="hover ? 8 : 2"
                        :class="{'primary lighten-5': hover}"
                        class="transition-swing"
                      >
                      <v-card-title class="d-flex align-center">
                        <v-avatar color="primary" size="40">
                          <span class="white--text">{{ servicio.TotalCamas }}</span>
                        </v-avatar>
                        <div class="ml-3" style="min-width: 0; width: calc(100% - 52px);"> <!-- 52px = avatar(40px) + margin(12px) -->
                            <v-tooltip top>
                            <template v-slot:activator="{ on, attrs }">
                                <div 
                                v-bind="attrs"
                                v-on="on"
                                class="subtitle-1 font-weight-bold text-truncate"
                                style="width: 100%"
                                >
                                {{ servicio.NombreServicio }}
                                </div>
                            </template>
                            <span>{{ servicio.NombreServicio }}</span>
                            </v-tooltip>
                            
                            <div class="caption">
                            {{ servicio.TotalCamas }} {{ servicio.TotalCamas == 1 ? 'cama' : 'camas' }}
                            </div>
                            <div class="mb-0">
                              <v-chip color="success" text-color="white" hide-details small>
                                <!-- <v-icon left size="24">mdi-bed</v-icon> -->
                                Disponibles: {{ servicio.CamasDisponibles }}
                              </v-chip>
                            </div>
                            <div class="mb-n4">
                              <v-chip color="error" text-color="white" hide-details small>
                                <!-- <v-icon left size="24">mdi-bed</v-icon> -->
                                Ocupadas: {{ servicio.CamasOcupadas }}
                              </v-chip>
                            </div>
                            <!-- <div class="mb-n2">
                              <v-progress-linear
                                :value="(servicio.CamasDisponibles / servicio.TotalCamas) * 100"
                                height="10"
                                :color="getProgressColor(servicio.CamasDisponibles, servicio.TotalCamas)"
                                rounded
                              ></v-progress-linear>
                            </div> -->
                        </div>
                      </v-card-title>
                      <v-divider></v-divider>
                      <v-card-actions class="mt-n4">
                        <v-btn @click="filtrarPorServicio(servicio.IdServicioPropietario)" x-small color="primary">
                            Detalles
                        </v-btn>
                        <v-spacer></v-spacer>
                        <v-chip small :color="getAvailabilityColor(servicio.CamasDisponibles, servicio.TotalCamas)" dark>
                          ID: {{ servicio.IdServicioPropietario }}
                        </v-chip>
                      </v-card-actions>
                      </v-card>
                    </v-hover>
                  </v-col>
                </v-row>
              </v-expansion-panel-content>
            </v-expansion-panel>
          </v-expansion-panels>
        </v-card-text>
      </v-card>
    </v-dialog>

    <!-- Diálogo de detalle (sin cambios) -->
    <DetalleCamas 
      v-if="servicioSeleccionado"
      v-model="dialogDetalleCamas"
      :servicio="servicioSeleccionado"
      @show-history="abrirHistorialMovimientos"
    />
  </div>
</template>

<script>
import DetalleCamas from './DetalleCamas.vue';

export default {
  components: { DetalleCamas },
  data() {
    return {
      visualizacionDialog: false,
      visualizacionLoading: false,
      especialidades: [], // Ahora recibimos especialidades con servicios anidados
      search: '',
      servicioSeleccionado: null,
      dialogDetalleCamas: false
    }
  },
  computed: {
    filteredEspecialidades() {
      if (!this.search) return this.especialidades;
      
      const searchLower = this.search.toLowerCase();
      return this.especialidades.map(esp => {
        // Filtrar servicios dentro de cada especialidad
        const serviciosFiltrados = esp.Servicios.filter(servicio => 
          servicio.NombreServicio.toLowerCase().includes(searchLower) ||
          servicio.IdServicioPropietario.toString().includes(searchLower) ||
          esp.NombreEspecialidad.toLowerCase().includes(searchLower));
        
        // Retornar copia de la especialidad con servicios filtrados
        return {
          ...esp,
          Servicios: serviciosFiltrados,
          TotalServicios: serviciosFiltrados.length,
          TotalCamasEspecialidad: serviciosFiltrados.reduce((sum, s) => sum + parseInt(s.TotalCamas, 10), 0)
        };
      }).filter(esp => esp.Servicios.length > 0); // Solo especialidades con servicios que coincidan
    },
    totalCamas() {
      return this.especialidades.reduce((total, esp) => {
        return total + esp.Servicios.reduce((sum, s) => sum + parseInt(s.TotalCamas, 10), 0);
      }, 0);
    }
  },
  methods: {
    async openVisualizacion() {
      this.visualizacionDialog = true;
      try {
        this.visualizacionLoading = true;
        const { data } = await axios.get('/common/camas-por-servicio');
        this.especialidades = data;
      } catch (error) {
        this.$toast('error', 'Error al cargar datos: ' + error.message);
      } finally {
        this.visualizacionLoading = false;
      }
    },
    getAvailabilityColor(disponibles, total) {
      if (total === 0) return 'grey'; // Por si acaso hay división por cero
      const porcentaje = (disponibles / total) * 100;
      
      if (porcentaje === 0) return 'error'; // Rojo (0%)
      if (porcentaje < 20) return 'warning'; // Naranja (<20%)
      return 'success'; // Verde (>=20%)
    },
    // Mantén tu método existente para la barra de progreso
    getProgressColor(disponibles, total) {
      return this.getAvailabilityColor(disponibles, total);
    },
    
    filtrarPorServicio(idServicio) {
      // Buscar en todas las especialidades y sus servicios
      for (const especialidad of this.especialidades) {
        const servicioEncontrado = especialidad.Servicios.find(
          s => s.IdServicioPropietario === idServicio
        );
        if (servicioEncontrado) {
          this.servicioSeleccionado = servicioEncontrado;
          this.dialogDetalleCamas = true;
          return;
        }
      }
      
      // Si no se encuentra, mostrar error
      this.$toast('error', 'No se encontró el servicio solicitado');
    },
    
    abrirHistorialMovimientos(cama) {
      // Implementar lógica para mostrar historial
      console.log('Mostrar historial de:', cama);
    }
  }
}
</script>
<style scoped>
.v-card {
  transition: all 0.3s ease;
  cursor: pointer;
}
</style>