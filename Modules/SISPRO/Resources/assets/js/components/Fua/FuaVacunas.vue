<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            {{ title }}
        </v-card-subtitle>
        <v-card-text>

            <v-row>
                <!-- one -->
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="BCG"
                        v-model="form.Smis.Actividad_102"
                        hide-details="auto"
                        :error="form.errors.has('Smis.Actividad_102')"
                        :error-messages="form.errors.get('Smis.Actividad_102')"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="DTP"
                        v-model="form.Smis.Actividad_117"
                        hide-details="auto"
                        :error="form.errors.has('Smis.Actividad_117')"
                        :error-messages="form.errors.get('Smis.Actividad_117')"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="APO"
                        v-model="form.Smis.Actividad_113"
                        hide-details="auto"
                        :error="form.errors.has('Smis.Actividad_113')"
                        :error-messages="form.errors.get('Smis.Actividad_113')"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="ASA"
                        v-model="form.Smis.Actividad_314"
                        hide-details="auto"
                        :error="form.errors.has('Smis.Actividad_314')"
                        :error-messages="form.errors.get('Smis.Actividad_314')"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="SPR"
                        v-model="form.Smis.Actividad_125"
                        hide-details="auto"
                        :error="form.errors.has('Smis.Actividad_125')"
                        :error-messages="form.errors.get('Smis.Actividad_125')"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="SR"
                        v-model="form.Smis.Actividad_317"
                        hide-details="auto"
                        :error="form.errors.has('Smis.Actividad_317')"
                        :error-messages="form.errors.get('Smis.Actividad_317')"
                    ></v-text-field>
                </v-col>

                <!-- dos -->
                 <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="HVB"
                        v-model="form.Smis.Actividad_315"
                        hide-details="auto"
                        :error="form.errors.has('Smis.Actividad_315')"
                        :error-messages="form.errors.get('Smis.Actividad_315')"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="INFLUENZA"
                        v-model="form.Smis.Actividad_318"
                        hide-details="auto"
                        :error="form.errors.has('Smis.Actividad_318')"
                        :error-messages="form.errors.get('Smis.Actividad_318')"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="PAROTID"
                        v-model="form.Smis.Actividad_121"
                        hide-details="auto"
                        :error="form.errors.has('Smis.Actividad_121')"
                        :error-messages="form.errors.get('Smis.Actividad_121')"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="RUBEOLA"
                        v-model="form.Smis.Actividad_122"
                        hide-details="auto"
                        :error="form.errors.has('Smis.Actividad_122')"
                        :error-messages="form.errors.get('Smis.Actividad_122')"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="ROTAVIRUS"
                        v-model="form.Smis.Actividad_127"
                        hide-details="auto"
                        :error="form.errors.has('Smis.Actividad_127')"
                        :error-messages="form.errors.get('Smis.Actividad_127')"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="DT ADULTO"
                        v-model="form.Smis.Actividad_007"
                        hide-details="auto"
                        :error="form.errors.has('Smis.Actividad_007')"
                        :error-messages="form.errors.get('Smis.Actividad_007')"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="IPV"
                        v-model="form.Smis.Actividad_316"
                        hide-details="auto"
                        :error="form.errors.has('Smis.Actividad_316')"
                        :error-messages="form.errors.get('Smis.Actividad_316')"
                    ></v-text-field>
                </v-col>

                <!-- tres -->
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="PENTAVAL"
                        v-model="form.Smis.Actividad_124"
                        hide-details="auto"
                        :error="form.errors.has('Smis.Actividad_124')"
                        :error-messages="form.errors.get('Smis.Actividad_124')"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="ANTIAMARILICA"
                        v-model="form.Smis.Actividad_211"
                        hide-details="auto"
                        :error="form.errors.has('Smis.Actividad_211')"
                        :error-messages="form.errors.get('Smis.Actividad_211')"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="ANTINEUMOC"
                        v-model="form.Smis.Actividad_126"
                        hide-details="auto"
                        :error="form.errors.has('Smis.Actividad_126')"
                        :error-messages="form.errors.get('Smis.Actividad_126')"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="ANTITETANICA"
                        v-model="form.Smis.Actividad_208"
                        hide-details="auto"
                        :error="form.errors.has('Smis.Actividad_208')"
                        :error-messages="form.errors.get('Smis.Actividad_208')"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="2">
                    <!-- <v-text-field dense outlined
                        label="COMPLETAS/EDAD"
                        v-model="form.Smis.Actividad_410"
                        hide-details="auto"
                        :error="form.errors.has('Smis.Actividad_410')"
                        :error-messages="form.errors.get('Smis.Actividad_410')"
                    ></v-text-field> -->
                    <v-checkbox2 true-value="SI" false-value="NO"
                        label="COMPLETAS/EDAD"
                        v-model="form.Smis.Actividad_410"
                    ></v-checkbox2>
                </v-col>
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="VPH"
                        v-model="form.Smis.Actividad_319"
                        hide-details="auto"
                        :error="form.errors.has('Smis.Actividad_319')"
                        :error-messages="form.errors.get('Smis.Actividad_319')"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="OTRA VACUNA"
                        v-model="form.VacunaOtraVacuna"
                        hide-details="auto"
                        :error="form.errors.has('Smis.VacunaOtraVacuna')"
                        :error-messages="form.errors.get('Smis.VacunaOtraVacuna')"
                        disabled
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="GRUPO RIESGO HVB"
                        v-model="form.Smis.Actividad_406"
                        hide-details="auto"
                        :error="form.errors.has('Smis.Actividad_406')"
                        :error-messages="form.errors.get('Smis.Actividad_406')"
                        disabled
                    ></v-text-field>
                </v-col>

            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        form: {
            type: Object,
        }
    },

    data() {
        return {
            title: 'VACUNAS',
        }
    }
}
</script>

<style scoped>
    .input-cell {
        width: 100% !important;
        outline: 0 !important;

        text-align-last:center !important;
    }

    .input-cell:focus {
        border: solid;
        border-width: 1px !important;
        border-color: #2B81D6 !important
    }

    .input-invalid {
        border: solid;
        border-width: 1px !important;
        border-color: red !important
    }
</style>
