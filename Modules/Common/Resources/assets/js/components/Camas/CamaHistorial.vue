<template>
  <div>
    <v-btn rounded class="ml-1" small color="info" @click="openVisualizacion()">
      <v-icon>mdi-view-grid</v-icon>&nbsp;
    </v-btn>

    <v-dialog v-model="visualizacionDialog" width="950" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
      <v-card :loading="visualizacionLoading">
        <v-card-title>
          <v-icon left>mdi-bed</v-icon>
          CAMAS 
          <v-chip class="ml-2" color="primary" text-color="white" small>
            <v-icon left size="24">mdi-bed</v-icon>
            Total: {{ totalCamas }}
          </v-chip>
          <v-text-field
            v-model="search" rounded outlined dense
            append-icon="mdi-magnify"
            label="Buscar servicio"
            hide-details
            class="shrink ml-2"
          ></v-text-field>
          <v-spacer></v-spacer>
          <v-btn dark fab x-small absolute right color="error" style="right: 20px;top: 16px;" @click="visualizacionDialog = false">
            <v-icon>mdi-close</v-icon>
          </v-btn>
        </v-card-title>
        <v-divider class="ma-0 mb-2"></v-divider>
        <v-card-text class="pt-3">
          <v-row>
            <v-col 
              v-for="servicio in filteredServicios" 
              :key="servicio.IdServicioPropietario"
              cols="12" sm="6" md="4"
            >
              <v-hover v-slot="{ hover }">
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
        </v-card-text>
      </v-card>
    </v-dialog>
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
      servicios: [],
      search: '',
      servicioSeleccionado: null,
      dialogDetalleCamas: false
    }
  },
  computed: {
    filteredServicios() {
      if (!this.search) return this.servicios;
      return this.servicios.filter(servicio => 
        servicio.NombreServicio.toLowerCase().includes(this.search.toLowerCase()) ||
        servicio.IdServicioPropietario.toString().includes(this.search)
      );
    },
    totalCamas() {
      // Asegurando que TotalCamas sea tratado como número
      return this.servicios.reduce((total, servicio) => {
        return total + parseInt(servicio.TotalCamas, 10);
      }, 0);
    }
  },
  methods: {
    async openVisualizacion() {
      this.visualizacionDialog = true;
      try {
        this.visualizacionLoading = true;
        const { data } = await axios.get('/common/camas-por-servicio');
        this.servicios = data;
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
    
    getColorByCamas(total) {
      // Puedes personalizar estos colores según tu tema
      // if (total > 20) return 'deep-purple';
      // if (total > 15) return 'indigo';
      // if (total > 10) return 'teal';
      // if (total > 5) return 'light-blue';
      // return 'blue-grey';
      return 'light-blue'
    },
    
    filtrarPorServicio(idServicio) {
      this.servicioSeleccionado = this.servicios.find(s => 
        s.IdServicioPropietario === idServicio
      );
      this.dialogDetalleCamas = true;
      // this.visualizacionDialog = true;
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