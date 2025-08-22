
<template> 
  <v-card tile elevation="10">
    <v-tabs
      class="triaje-tabs"
        background-color="#ffeb94"
      dense
      show-arrows
      centered
    >
      <v-tabs-slider color="#FFEB94"></v-tabs-slider>

      <v-tab>
        PA: {{ triaje.Presion }}
      </v-tab>
      <v-tab>
        Temp: {{ triaje.Temp }}°C
      </v-tab>
      <v-tab>
        Peso: {{ triaje.Peso }} Kg
      </v-tab>
      <v-tab>
        Talla: {{ triaje.Talla }} cm
      </v-tab>
      <v-tab>
        Pulso: {{ triaje.Pulso }}
      </v-tab>
      <v-tab>
        SatO2: {{ triaje.SatO2 }}%
      </v-tab>
      <v-tab>
        FR: {{ triaje.Fr }}
      </v-tab>
      <v-tab>
        FC: {{ triaje.Fc }}
      </v-tab>
      <v-tab>
        PAB: {{ triaje.Pab }}
      </v-tab>
      <v-tab>
        IMC: {{ imc }} {{ nivel ? `(${nivel})` : '' }}
      </v-tab>
    </v-tabs>
  </v-card>
</template>


<script>
export default {
    props: {
        triaje: { type: Object, default: () => {} }
    },

    data() {
        return {

        }
    },

    computed: {
        imc() {
            if (!this.triaje.Peso || !this.triaje.Talla) {
                return null
            }

            return (this.triaje.Peso / Math.pow(this.triaje.Talla / 100, 2)).toFixed(1)
        },

        nivel() {
            // Por debajo de 18.5	Bajo peso
            // 18.5—24.9	Peso saludable
            // 25.0—29.9	Sobrepeso
            // 30.0 o más	Obesi

            if(this.imc===null) return null

            if (this.imc < 18.5) {
                return 'Bajo peso'
            } else if (this.imc >= 18.5 && this.imc <= 24.9) {
                return 'Peso saludable'
            } else if (this.imc >= 25.0 && this.imc <= 29.9) {
                return 'Sobrepeso'
            } else if (this.imc >= 30.0) {
                return 'Obesidad'
            }
        }
    }
}
</script>
<style scoped>
.v-tab {
    text-transform: none !important;
    cursor: auto !important;
    color: #616161 !important;
}
.triaje-tabs {
  box-shadow: 0 6px 15px rgba(0, 0, 0, 0.5); /* sombra más fuerte y extendida */
  border-radius: 8px;
}
</style>
