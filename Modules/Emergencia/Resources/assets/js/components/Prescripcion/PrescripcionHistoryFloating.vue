<template>
    <v-container>
      <v-floating
        ref="Floating"
        title="HISTORIAL PRESCRIPCIÓN"
        icon="mdi-timeline"
        :width="600" 
      >
        <v-timeline align-top dense>
          <v-timeline-item v-if="evolucion.Prescripcion" v-for="(evolucion, key) in evoluciones"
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
                        <ol>
                            <li
                                v-for="(text, key) in getItems(evolucion.Prescripcion)" :key="key"
                                v-html="text"
                            ></li>
                        </ol>
                      </v-expansion-panel-content>
                  </v-expansion-panel>
              </v-expansion-panels>
          </v-timeline-item>
        </v-timeline>
      </v-floating>
      
              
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
        evoluciones: [],
        loaded: false,
      };
    },

    computed: {

    },
    methods: {
      getItems(text) {
            if( text == null ) return [];

            return text.split("\n")
      },

      async getData(){
        try {
          const params = {
            service: "getHistorialPrescripcionCuenta",
            cuenta: this.Cuenta
          };
          const { data } = await axios.get("/emergencia/common", { params })
          this.evoluciones = data.Evoluciones.concat(data.EmerHosp?.Evoluciones || []).sort((a, b) => b.IdEvolucion - a.IdEvolucion)
          this.loaded = true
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
    width: 600px;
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
  