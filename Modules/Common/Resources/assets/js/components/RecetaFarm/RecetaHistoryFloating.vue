<template>
    <v-container>
      <div
        v-if="showFloating"
        class="floating-box"
        :style="{ left: `${posX}px`, top: `${posY}px` }"
      >
      <v-card outlined>
            <v-card-subtitle class="d-flex py-2 draggable custom-title" @pointerdown="startDrag">
                <v-icon left>mdi-timeline</v-icon>
                HISTORIAL RECETAS
                <v-spacer></v-spacer>
                <v-btn icon x-small @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-subtitle>
            <v-divider class="ma-0"></v-divider>
            <v-card-text class="pl-0 overflow-y">
                <v-timeline align-top dense>
                    <v-timeline-item v-if="evolucion.RecetasFarm.length > 0" v-for="(evolucion, key) in evoluciones"
                        :key="key"
                        :color="evolucion.IdEvolucion === IdEvolucion ? 'purple lighten-3' : 'teal lighten-3'" small>
                        <v-expansion-panels>
                            <v-expansion-panel>
                                <v-expansion-panel-header>
                                    <v-row class="pt-1">
                                        <v-col cols="12" sm="3">
                                            <strong>{{ evolucion.Fecha | moment('DD/MM/YYYY HH:mm A') }}</strong>
                                        </v-col>
                                        <v-col cols="12" sm="9">
                                            {{ evolucion.Servicio }}
                                            <v-chip small dark color="purple lighten-3"
                                                v-if="evolucion.IdEvolucion === IdEvolucion">
                                                actual
                                            </v-chip>
                                        </v-col>
                                    </v-row>
                                </v-expansion-panel-header>
                                <v-expansion-panel-content>
                                    <table class="table table-sm" style="font-size: .78rem">

                                        <tbody v-for="receta in evolucion.RecetasFarm">
                                            <tr>
                                              <td colspan="7" class="text-center" style="border: none;">
                                                <em>RECETA N° {{ receta.IdReceta }}</em>
                                                <v-chip x-small outlined
                                                      :color="receta.EstadoColor"
                                                  >{{ receta.Estado }}</v-chip>
                                              </td>
                                            </tr>
                                            <tr class="text-center" style="background-color: #f1f1f1" v-if="receta.Detalles.some(x => x.TipoProducto==0)">
                                                <th>MEDICAMENTOS</th>
                                                <th>VIA</th>
                                                <th>DOSIS</th>
                                                <th>UM</th>
                                                <th>FREC.</th>
                                                <th>DURACIÓN</th>
                                                <th>CANT</th>
                                            </tr>
                                            <tr v-for="det in receta.Detalles.filter(x => x.TipoProducto==0)" style="font-size: .83rem">
                                                <td>{{ det.Nombre }}</td>
                                                <td class="text-center">{{ det.Via }}</td>
                                                <td class="text-center">{{ det.DosisUnitaria }}</td>
                                                <td class="text-center">{{ det.UnidadMedida }}</td>
                                                <td class="text-center">{{ det.Frecuencia }}</td>
                                                <td class="text-center">{{ det.DuracionTratamiento }}</td>
                                                <td class="text-center">{{ det.Cantidad }}</td>
                                            </tr>
                                            <tr class="text-center" style="background-color: #f1f1f1" v-if="receta.Detalles.some(x => x.TipoProducto==1)">
                                                <th colspan="6">INSUMOS</th>
                                                <th>CANT</th>
                                            </tr>
                                            <tr v-for="det in receta.Detalles.filter(x => x.TipoProducto==1)" style="font-size: .83rem">
                                                <td colspan="6">{{ det.Nombre }}</td>
                                                <td class="text-center">{{ det.Cantidad }}</td>
                                            </tr>
                                            
                                        </tbody>
                                        
                                    </table>
                                </v-expansion-panel-content>
                            </v-expansion-panel>
                        </v-expansion-panels>
                    </v-timeline-item>
                </v-timeline>
            </v-card-text>
        </v-card>
      </div>
    </v-container>
  </template>
  
  <script>
  export default {
    props: {
        title: { type: String, default: '' },
        items: { type: Array, default: () => [] },
        Cuenta: { type: Number },
        IdEvolucion: { type: Number },
    },
    data() {
      return {
        showFloating: false,
        dragging: false,
        offsetX: 0,
        offsetY: 0,
        posX: 100,
        posY: 100,

        evoluciones: []
      };
    },

    async created(){
      await this.getData()
    },

    computed: {

    },
    methods: {
      startDrag(event) {
        this.dragging = true;
        this.offsetX = event.clientX - this.posX;
        this.offsetY = event.clientY - this.posY;
  
        document.addEventListener("pointermove", this.drag);
        document.addEventListener("pointerup", this.stopDrag);
      },
      drag(event) {
        if (this.dragging) {
          this.posX = event.clientX - this.offsetX;
          this.posY = event.clientY - this.offsetY;
        }
      },
      stopDrag() {
        this.dragging = false;
        document.removeEventListener("pointermove", this.drag);
        document.removeEventListener("pointerup", this.stopDrag);
      },

      close(){
        this.showFloating = false
      },

      getItems(text) {
            if( text == null ) return [];

            return text.split("\n")
      },

      async getData(){
        try {
          const params = {
            service: "getHistorialRecetaCuenta",
            cuenta: this.Cuenta
          };
          const { data } = await axios.get("/emergencia/common", { params })
          this.evoluciones = data.Evoluciones.concat(data.EmerHosp?.Evoluciones || []).sort((a, b) => b.IdEvolucion - a.IdEvolucion)
        } catch (error) {
          this.$toast('error', error.message)
        } finally {
          this.saving = false
        }
      }
    },
  };
  </script>
  
  <style scoped>
  .floating-box {
    position: fixed;
    width: 650px;
    z-index: 1000;
    background: white;
    border-radius: 8px;
    box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.2);
  }
  
  .draggable {
    cursor: move;
    background: #f5f5f5;
    padding: 10px;
    font-size: 24px;
  }

  .custom-title {
    font-size: 16px;
    padding: 8px; 
  }

  .overflow-y {
    max-height: 700px;
    overflow-y: auto;
  }

  </style>
  