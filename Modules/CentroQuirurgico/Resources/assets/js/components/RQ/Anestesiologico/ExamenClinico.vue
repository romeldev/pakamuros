<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{ icon }}</v-icon>
            <b class="mt-1">{{ title }}</b>
        </v-card-subtitle>
        <v-card-text>
            <v-row dense>
                <v-col cols="4" sm="6" class="d-flex justify-content-end">
                    Apertura Bucal:
                </v-col>
                <v-col cols="8" sm="6">
                    <VueSwitch v-model="form.Clinico.AperturaBucal" labelFalse="< 5cm" labelTrue="> 5cm" />
                </v-col>
                <v-col cols="4" sm="6" class="d-flex justify-content-end">
                    <span class="mt-1">Profusión mandíbula:</span>
                </v-col>
                <v-col cols="8" sm="6">
                    <v-radio-group v-model="form.Clinico.ProfusionMandibular" row dense hide-details single-line class="mt-0">
                        <v-radio dense label="1" :value="1"></v-radio>
                        <v-radio dense label="2" :value="2"></v-radio>
                        <v-radio dense label="3" :value="3"></v-radio>
                    </v-radio-group>
                </v-col>
                <v-col cols="4" sm="6" class="d-flex justify-content-end">
                    Distancia tiromentoniana:
                </v-col>
                <v-col cols="8" sm="6">
                    <VueSwitch v-model="form.Clinico.DistanciaTiromentoniana" labelFalse="< 6cm" labelTrue="> 6cm" />
                </v-col>
                <v-col cols="4" sm="6" class="d-flex justify-content-end">
                    Retrognatia:
                </v-col>
                <v-col cols="8" sm="6">
                    <VueSwitch v-model="form.Clinico.Retrognatia" labelFalse="NO" labelTrue="SI" />
                </v-col>
                <v-col cols="4" sm="6" class="d-flex justify-content-end">
                    Movilidad Cervical:
                </v-col>
                <v-col cols="8" sm="6">
                    <VueSwitch v-model="form.Clinico.MovilidadCervical" labelFalse="NO" labelTrue="SI" />
                </v-col>
                <v-col cols="4" sm="6" class="d-flex justify-content-end">
                    <span class="mt-1">Mallampati:</span>
                </v-col>
                <v-col cols="8" sm="6">
                    <v-radio-group v-model="form.Clinico.Mallampati" row dense hide-details single-line class="mt-0">
                        <v-radio dense label="I" value="I"></v-radio>
                        <v-radio dense label="II" value="II"></v-radio>
                        <v-radio dense label="III" value="III"></v-radio>
                        <v-radio dense label="IV" value="IV"></v-radio>
                    </v-radio-group>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        readonly: { type: Boolean },
        form: { type: Object },
    },

    data() {
        return {
            icon: 'mdi-heart-pulse',
            title: 'EXAMEN CLÍNICO',
        }
    },
}
</script>
<style scoped>
.v-radio>>>label {
    margin-bottom: 0 !important;
}
</style>
