<template>
    <v-card tile>
        <v-tabs class="triajeData-tabs" dense
            :background-color="color"
            show-arrows
            centered
        >
            <v-tabs-slider :color="color"></v-tabs-slider>

            <v-tab>
                PA: {{ triajeData?.Presion || null }}
            </v-tab>
            <v-tab>
                Temp: {{ triajeData?.Temp || null }}°C
            </v-tab>
            <v-tab>
                Peso: {{ triajeData?.Peso || null }} Kg
            </v-tab>
            <v-tab>
                Talla: {{ triajeData?.Talla || null }} cm
            </v-tab>
            <v-tab>
                Pulso: {{ triajeData?.Pulso || null }}
            </v-tab>
            <v-tab>
                SatO2: {{ triajeData?.SatO2 || null }}%
            </v-tab>
            <v-tab>
                FR: {{ triajeData?.Fr || null }}
            </v-tab>
            <v-tab>
                FC: {{ triajeData?.Fc || null }}
            </v-tab>
            <v-tab>
                IMC: {{ imc }} {{ nivel? `(${nivel})`: '' }}
            </v-tab>
        </v-tabs>
    </v-card>
</template>

<script>
export default {
    props: {
        color: { type: String },
        triajeData: { type: Object, default: () => {} },
    },

    data() {
        return {

        }
    },

    computed: {
        imc() {
            const peso = this.triajeData?.Peso || null
            const talla = this.triajeData?.Talla || null

            if (!peso || !talla) return null

            return (peso / Math.pow(talla / 100, 2)).toFixed(1)
        },

        nivel() {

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
</style>
