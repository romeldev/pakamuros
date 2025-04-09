<template>
  <div>
    <v-btn rounded class="ml-1" small color="info" @click="openVisualizacion()">
      <v-icon>mdi-view-grid</v-icon>&nbsp;
    </v-btn>

    <v-dialog v-model="visualizacionDialog" width="1000" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
      <v-card :loading="visualizacionLoading">
        <v-card-title>
          <v-icon left>mdi-bed</v-icon>
          CAMAS POR SERVICIO PROPIETARIO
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
              cols="12" sm="6" md="4" lg="3"
            >
              <v-hover v-slot="{ hover }">
                <v-card
                  :elevation="hover ? 8 : 2"
                  :class="{'primary lighten-5': hover}"
                  class="transition-swing"
                  @click="filtrarPorServicio(servicio.IdServicioPropietario)"
                >
                  <v-card-title class="d-flex align-center">
                    <v-avatar :color="getColorByCamas(servicio.TotalCamas)" size="40">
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
                    </div>
                  </v-card-title>
                  <v-divider></v-divider>
                  <v-card-actions class="pa-2">
                    <v-btn x-small color="primary">
                        Detalles
                    </v-btn>
                    <v-spacer></v-spacer>
                    <v-chip small :color="getColorByCamas(servicio.TotalCamas)" dark>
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
  </div>
</template>

<script>
export default {
  data() {
    return {
      visualizacionDialog: false,
      visualizacionLoading: false,
      servicios: [],
      search: ''
    }
  },
  computed: {
    filteredServicios() {
      if (!this.search) return this.servicios;
      return this.servicios.filter(servicio => 
        servicio.NombreServicio.toLowerCase().includes(this.search.toLowerCase()) ||
        servicio.IdServicioPropietario.toString().includes(this.search)
      );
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
    
    getColorByCamas(total) {
      // Puedes personalizar estos colores según tu tema
      if (total > 20) return 'deep-purple';
      if (total > 15) return 'indigo';
      if (total > 10) return 'teal';
      if (total > 5) return 'light-blue';
      return 'blue-grey';
    },
    
    filtrarPorServicio(idServicio) {
      this.$emit('filter-by-service', idServicio);
      this.visualizacionDialog = false;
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