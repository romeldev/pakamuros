<template>
  <v-dialog v-model="dialog" width="1000" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
    <v-card :loading="loading">
      <v-card-title>
        <v-avatar :color="getColorByCamas(camas.length)" size="40" class="mr-2">
          <span class="white--text">{{ camas.length }}</span>
        </v-avatar>
        {{ servicio.NombreServicio }}
        
        <v-chip class="ml-2" color="primary" text-color="white" small>
          <v-icon left size="18">mdi-bed</v-icon>
          Disponibles: {{ camasDisponibles }}/{{ camas.length }}
        </v-chip>
        
        <v-text-field
          v-model="search"
          rounded outlined dense
          append-icon="mdi-magnify"
          label="Buscar cama"
          hide-details clearable
          class="shrink ml-2"
        ></v-text-field>
        
        <v-spacer></v-spacer>
        <v-btn dark fab x-small color="error" @click="closeDialog">
          <v-icon>mdi-close</v-icon>
        </v-btn>
      </v-card-title>
      
      <v-divider class="ma-0 mb-2"></v-divider>
      
      <v-card-text class="pt-3">
        <v-row>
          <v-col 
            v-for="cama in filteredCamas" 
            :key="cama.IdCama"
            cols="12" sm="6" md="4"
          >
            <v-hover v-slot="{ hover }">
              <v-card
                :elevation="hover ? 8 : 2"
                :class="{'primary lighten-5': hover}"
                class="transition-swing"
              >
                <v-card-title class="d-flex align-center pt-2 pb-1">
                  <v-avatar :color="getEstadoColor(cama.Estado)" size="36">
                    <v-icon dark size="20">mdi-bed</v-icon>
                  </v-avatar>
                  
                  <div class="ml-3" style="min-width: 0; width: calc(100% - 52px);">
                    <div class="subtitle-1 font-weight-bold">
                      {{ cama.TipoCama }}
                    </div>
                    
                    <div class="caption text-truncate">
                      {{ cama.ServicioActual || 'Sin servicio asignado' }}
                    </div>
                    
                    <div class="mt-1">
                      <v-chip :color="getEstadoColor(cama.Estado)" text-color="white" x-small>
                        {{ cama.Estado }}
                      </v-chip>
                    </div>
                  </div>
                </v-card-title>
                
                <v-divider></v-divider>
                
                <v-card-actions class="mt-n2">
                  <v-btn 
                    x-small 
                    color="primary"
                    @click="abrirHistorial(cama)"
                  >
                    <v-icon left size="16">mdi-history</v-icon>
                    Historial
                  </v-btn>
                  
                  <v-spacer></v-spacer>
                  
                  <v-chip small :color="getEstadoColor(cama.Estado)" dark>
                    ID: {{ cama.IdCama }}
                  </v-chip>
                </v-card-actions>
              </v-card>
            </v-hover>
          </v-col>
        </v-row>
      </v-card-text>
      
      <v-divider v-if="totalPaginas > 1"></v-divider>
      <v-card-actions v-if="totalPaginas > 1">
        <v-pagination
          v-model="paginaActual"
          :length="totalPaginas"
          circle
          class="mt-n2"
        ></v-pagination>
      </v-card-actions>
    </v-card>
    <historial-movimientos ref="historialModal" />
  </v-dialog>
</template>

<script>
import HistorialMovimientos from './HistorialMovimientos.vue';
    export default {
      components: {
        HistorialMovimientos
      },
      props: {
          servicio: {
            type: Object,
            required: true,
            validator: (value) => {
              return value.IdServicioPropietario && value.NombreServicio;
            }
          },
          value: {
            type: Boolean,
            default: false
          }
      },
    data() {
        return {
        dialog: this.value,
        camas: [],
        loading: false,
        search: '',
        paginaActual: 1,
        itemsPorPagina: 9,
        }
    },
    computed: {
        filteredCamas() {
        const filtered = this.camas.filter(c => 
            (c.TipoCama || '').toLowerCase().includes(this.search.toLowerCase()) ||
            (c.ServicioActual || '').toLowerCase().includes(this.search.toLowerCase())
        );
        const start = (this.paginaActual - 1) * this.itemsPorPagina;
        return filtered.slice(start, start + this.itemsPorPagina);
        },
        camasDisponibles() {
        return this.camas.filter(c => c.Estado === 'Disponible').length;
        },
        totalPaginas() {
        return Math.ceil(this.camas.length / this.itemsPorPagina);
        }
    },
    watch: {
        value(val) {
        this.dialog = val;
        if (val && this.servicio?.IdServicioPropietario) {
            this.loadCamas();
        }
        },
        dialog(val) {
        this.$emit('input', val);
        },
        servicio: {
        handler(newServicio) {
            if (this.dialog && newServicio?.IdServicioPropietario) {
            this.loadCamas();
            }
        },
        immediate: true,
        deep: true
        }
    },
    methods: {
            abrirHistorial(cama) {
            this.$refs.historialModal.open(cama);
          },
        async loadCamas() {
          this.loading = true;
          try {
              const { data } = await axios.get(`/common/camas-detalle/${this.servicio.IdServicioPropietario}`);
              this.camas = data;
              this.paginaActual = 1;
          } catch (error) {
              this.$toast('error', 'Error al cargar camas: ' + error.message);
          } finally {
              this.loading = false;
          }
        },
        getEstadoColor(estado) {
        const map = {
            'Disponible': 'success',
            'Ocupada': 'error',
            'No Disponible': 'brown',
            'Necesita limpieza': 'blue',
            'Necesita reparación': 'indigo',
            'Reservada': 'orange'
        };
        return map[estado] || 'grey';
        },
        getColorByCamas(total) {
        return 'light-blue';
        },
        // abrirHistorial(cama) {
        // this.$emit('show-history', cama);
        // },
        closeDialog() {
        this.dialog = false;
        }
    }
    }
</script>

<style scoped>
.v-card {
  transition: all 0.3s ease;
  cursor: default;
}
</style>