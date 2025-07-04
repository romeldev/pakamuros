<template>
  <v-dialog v-model="dialog" max-width="800" scrollable persistent>
    <v-card :loading="loading">
        <v-card-title>
            <v-icon left>mdi-bed</v-icon>
            Historial de {{ camaData.TipoCama }} [ N° {{ camaData.Codigo }}]
            <v-spacer></v-spacer>
            <v-btn fab dark x-small color="error" @click="dialog = false">
            <v-icon>mdi-close</v-icon>
            </v-btn>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text class="pt-3">
            <!-- Panel de información resumida -->
            <v-card outlined class="mb-4">
            <v-card-text>
                <v-row>
                <v-col cols="12">
                    <div class="d-flex align-center">
                    <strong class="mr-2">Servicio Origen:</strong>
                    <v-chip small color="info">{{ camaData.ServProp }}</v-chip>
                    <v-spacer></v-spacer>
                    <strong class="mr-2">Estado Actual:</strong>
                    <v-chip small dark :color="getEstadoColor(camaData.IdEstadoCama)">
                        {{ camaData.EstadoCama }}
                    </v-chip>
                    </div>
                </v-col>
                <v-col cols="12">
                    <div class="d-flex align-center">
                    <strong class="mr-2">Paciente:</strong>
                    <span>{{ camaData.pacienteCama || 'No asignado' }}</span>
                    </div>
                </v-col>
                </v-row>
            </v-card-text>
            </v-card>

            <v-expansion-panels accordion multiple>
            <!-- Nivel Año -->
            <v-expansion-panel 
                v-for="year in sortedYears" 
                :key="year"
            >
                <v-expansion-panel-header>
                <div class="d-flex align-center">
                    <v-icon left color="primary">mdi-calendar</v-icon>
                    <div>
                    <strong>Año {{ year }}</strong>
                    <div class="text-caption">
                        {{ Object.keys(groupedMovimientos[year].meses).length }} meses • 
                        {{ calcularTotalMovimientosAnio(year) }} movimientos
                    </div>
                    </div>
                </div>
                <template v-slot:actions>
                    <v-chip small color="primary" class="mr-2">
                    {{ formatFecha(groupedMovimientos[year].periodo[0]) }} - {{ formatFecha(groupedMovimientos[year].periodo[1]) }}
                    </v-chip>
                    <v-icon color="primary">$expand</v-icon>
                </template>
                </v-expansion-panel-header>

                <v-expansion-panel-content>
                <!-- Nivel Mes -->
                <v-expansion-panels accordion multiple>
                    <v-expansion-panel 
                    v-for="(mes, monthKey) in groupedMovimientos[year].meses" 
                    :key="monthKey"
                    >
                    <v-expansion-panel-header>
                        <div class="d-flex align-center ml-n2">
                        <v-icon left color="anatoPato">mdi-calendar-month</v-icon>
                        <div>
                            <strong>{{ mes.nombre }}</strong>
                            <div class="text-caption">
                            {{ mes.movimientos.length }} movimiento(s)
                            </div>
                        </div>
                        </div>
                        <template v-slot:actions>
                        <v-chip small dark color="anatoPato" class="mr-2">
                            {{ formatFecha(mes.periodo[0]) }} - {{ formatFecha(mes.periodo[1]) }}
                        </v-chip>
                        <v-icon color="anatoPato">$expand</v-icon>
                        </template>
                    </v-expansion-panel-header>

                    <v-expansion-panel-content>
                        <!-- Lista de movimientos -->
                        <v-timeline dense class="mt-n2 ml-n8">
                        <v-timeline-item
                            v-for="movimiento in mes.movimientos"
                            :key="movimiento.idMovimiento"
                            small
                            color="secondary"
                        >
                            <v-card class="elevation-1">
                            <v-card-title class="py-1 subtitle-2">
                                <v-icon small left color="secondary">
                                mdi-circle
                                </v-icon>
                                {{ movimiento.servicio ? movimiento.servicio.Nombre : 'Sin servicio' }} 
                                <v-chip class="ml-1" small rounded color="success" v-if="camaData.ServProp == movimiento.servicio.Nombre">Devolución</v-chip> 
                                <v-chip class="ml-1" small rounded color="warning" v-else>Préstamo</v-chip>
                            </v-card-title>
                            <v-card-text class="py-1">
                                <v-row dense>
                                    <v-col cols="12">
                                        <span v-if="movimiento.servicioAnterior != null">&nbsp;desde&nbsp;</span> 
                                        <b>{{ movimiento.servicioAnterior ? movimiento.servicioAnterior.Nombre : '' }}</b>
                                    </v-col>
                                <v-col cols="12" sm="12">
                                    <v-icon small>mdi-calendar</v-icon>
                                    {{ formatFecha(movimiento.FechaIngreso) }}
                                </v-col>
                                <!-- <v-col cols="12" sm="4">
                                    <v-icon small>mdi-hospital-building</v-icon>
                                    {{ movimiento.servicio.Nombre }}
                                </v-col>
                                <v-col cols="12" sm="4">
                                    <v-icon small>mdi-clock</v-icon>
                                    {{ calcularDuracion(movimiento) }}
                                </v-col> -->
                                </v-row>
                            </v-card-text>
                            </v-card>
                        </v-timeline-item>
                        </v-timeline>
                    </v-expansion-panel-content>
                    </v-expansion-panel>
                </v-expansion-panels>
                </v-expansion-panel-content>
            </v-expansion-panel>
            </v-expansion-panels>

            <v-alert v-if="Object.keys(groupedMovimientos).length === 0" type="error" class="mt-4">
            No se encontraron movimientos registrados para esta cama
            </v-alert>
        </v-card-text>
    </v-card>
  </v-dialog>
</template>

<script>
export default {
    name: 'CamaHistorialExpansion',
    data() {
        return {
        dialog: false,
        loading: false,
        camaData: {},
        movimientos: []
        }
    },
    computed: {
        groupedMovimientos() {
            if (!Array.isArray(this.movimientos)) return {};
            
            const gruposPorAnio = {};
            
            this.movimientos.forEach(mov => {
            const fecha = this.$moment(mov.FechaIngreso);
            const year = fecha.format('YYYY');
            const month = fecha.format('MMMM'); // Nombre completo del mes
            const monthKey = fecha.format('MM'); // Clave numérica para ordenar
            
            if (!gruposPorAnio[year]) {
                gruposPorAnio[year] = {
                year: year,
                meses: {},
                periodo: [mov.FechaIngreso, mov.FechaIngreso]
                };
            }
            
            if (!gruposPorAnio[year].meses[monthKey]) {
                gruposPorAnio[year].meses[monthKey] = {
                nombre: month,
                movimientos: [],
                periodo: [mov.FechaIngreso, mov.FechaIngreso]
                };
            }
            
            // Agregar movimiento al mes correspondiente
            gruposPorAnio[year].meses[monthKey].movimientos.push(mov);
            
            // Actualizar períodos
            this.actualizarPeriodo(gruposPorAnio[year], mov);
            this.actualizarPeriodo(gruposPorAnio[year].meses[monthKey], mov);
            });
            
            return gruposPorAnio;
        },
        
        // Ordenar años descendentes
        sortedYears() {
            return Object.keys(this.groupedMovimientos).sort((a, b) => b - a);
        }
    },
    methods: {
        calcularTotalMovimientosAnio(year) {
            if (!this.groupedMovimientos[year]) return 0;
            return Object.values(this.groupedMovimientos[year].meses)
            .reduce((total, mes) => total + mes.movimientos.length, 0);
        },
        actualizarPeriodo(grupo, mov) {
            if (new Date(mov.FechaIngreso) < new Date(grupo.periodo[0])) {
            grupo.periodo[0] = mov.FechaIngreso;
            }
            if (new Date(mov.FechaIngreso) > new Date(grupo.periodo[1])) {
            grupo.periodo[1] = mov.FechaIngreso;
            }
        },
        open(cama) {
            this.camaData = { ...cama };
            this.dialog = true;
            this.loadHistorial();
        },
    
        async loadHistorial() {
            this.loading = true;
            try {
                const response = await axios.get(`/common/gestioncamas/${this.camaData.IdCama}/movimientos`);
                
                // Asegurar que movimientos sea un array
                this.movimientos = response.data.movimientos || [];
                Object.assign(this.camaData, response.data.cama);
            } catch (error) {
                console.error('Error al cargar historial:', error);
                this.$store.dispatch('showSnackbar', {
                text: 'Error al cargar el historial',
                color: 'error'
                });
            } finally {
                this.loading = false;
            }
        },
    
    getEstadoColor(estadoId) {
      const colors = {
        1: 'green',    // Disponible
        2: 'orange',   // Ocupada
        3: 'red',      // Mantenimiento
        4: 'cyan',     // Inactiva
        5: 'indigo',     // Inactiva
        6: 'brown',     // Inactiva
      };
      return colors[estadoId] || 'grey';
    },
    
    formatFecha(fecha) {
      if (!fecha) return '--/--/----';
      return this.$moment(fecha).format('DD/MM/YYYY HH:mm:ss');
    },
    
    calcularDuracion(movimiento) {
      if (!movimiento.FechaSalida) return 'En curso';
      const inicio = this.$moment(movimiento.FechaIngreso);
      const fin = this.$moment(movimiento.FechaSalida);
      return fin.diff(inicio, 'hours') + ' horas';
    }
  }
}
</script>

<style scoped>
.v-expansion-panel-header {
  font-weight: 00;
}
</style>