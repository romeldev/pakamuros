<template>
    <v-card tile>
        <v-tabs class="triaje-tabs" dense
            background-color="#FFEB94"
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
}
</script>
<style scoped>
.v-tab {
    text-transform: none !important;
    cursor: auto !important;
    color: #616161 !important;
}
</style>
