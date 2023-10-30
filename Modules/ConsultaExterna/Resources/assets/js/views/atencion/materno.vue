<template>
    <v-card tile flat>
        <v-tabs v-model="tab"
            centered
            dark
            background-color="cyan"
        >
            <v-tabs-slider color="yellow"></v-tabs-slider>

            <v-tab href="#tab-general">
                General
            </v-tab>

            <v-tab href="#tab-control">
                Control
            </v-tab>
        </v-tabs>

        <v-tabs-items v-model="tab">
            <v-tab-item value="tab-general">
                <v-row class="mt-1">
                    <v-col cols="12" sm="6">
                        <GestanteEntrevista />
                    </v-col>
                    <v-col cols="12" sm="3">
                        <GraficoAlturaUterina />
                    </v-col>
                    <v-col cols="12" sm="3">
                        <GraficoIncrementoPeso />
                    </v-col>
                </v-row>
            </v-tab-item>
            <v-tab-item value="tab-control">
                <GestanteControl />
            </v-tab-item>
        </v-tabs-items>
    </v-card>

</template>

<script>
import GestanteControl from '../../components/Anamnesis/Gestante/GestanteControl.vue'
import GestanteEntrevista from '../../components/Anamnesis/Gestante/GestanteEntrevista.vue'
import GraficoAlturaUterina from '../../components/Anamnesis/Gestante/GraficoAlturaUterina.vue'
import GraficoIncrementoPeso from '../../components/Anamnesis/Gestante/GraficoIncrementoPeso.vue'
export default {
    components: {
        GestanteControl,
        GestanteEntrevista,
        GraficoAlturaUterina,
        GraficoIncrementoPeso,
    },
    data() {
        return {
            tab: 'tab-control',
        }
    }
}
</script>

<style>

</style>