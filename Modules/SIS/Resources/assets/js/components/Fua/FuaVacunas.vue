<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            {{ title }}
        </v-card-subtitle>
        <v-card-text>

            <v-row>
                <!-- one -->
                <!-- ok -->
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="BCG"
                        v-model="form.Actividad_102"
                        hide-details="auto"
                        :error="form.errors.has('Actividad_102')"
                        :error-messages="form.errors.get('Actividad_102')"
                    ></v-text-field>

                </v-col>
                <!-- ok -->
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="DTP"
                        v-model="form.Actividad_117"
                        hide-details="auto"
                        :error="form.errors.has('Actividad_117')"
                        :error-messages="form.errors.get('Actividad_117')"
                    ></v-text-field>
                </v-col>
                <!-- ok -->
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="APO"
                        v-model="form.Actividad_113"
                        hide-details="auto"
                        :error="form.errors.has('Actividad_113')"
                        :error-messages="form.errors.get('Actividad_113')"
                    ></v-text-field>
                </v-col>

                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="ASA"
                        v-model="form.Actividad_ASA"
                        hide-details="auto"
                        :error="form.errors.has('Actividad_ASA')"
                        :error-messages="form.errors.get('Actividad_ASA')"
                    ></v-text-field>
                </v-col>

                <!-- ok -->
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="SPR"
                        v-model="form.Actividad_125"
                        hide-details="auto"
                        :error="form.errors.has('Actividad_125')"
                        :error-messages="form.errors.get('Actividad_125')"
                    ></v-text-field>
                </v-col>
                <!-- ok -->
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="SR"
                        v-model="form.Actividad_317"
                        hide-details="auto"
                        :error="form.errors.has('Actividad_317')"
                        :error-messages="form.errors.get('Actividad_317')"
                    ></v-text-field>
                </v-col>

                <!-- dos -->
                 <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="HVB"
                        v-model="form.Actividad_104"
                        hide-details="auto"
                        :error="form.errors.has('Actividad_104')"
                        :error-messages="form.errors.get('Actividad_104')"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="INFLUENZA"
                        v-model="form.Actividad_318"
                        hide-details="auto"
                        :error="form.errors.has('Actividad_318')"
                        :error-messages="form.errors.get('Actividad_318')"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="PAROTID"
                        v-model="form.Actividad_121"
                        hide-details="auto"
                        :error="form.errors.has('Actividad_121')"
                        :error-messages="form.errors.get('Actividad_121')"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="RUBEOLA"
                        v-model="form.Actividad_122"
                        hide-details="auto"
                        :error="form.errors.has('Actividad_122')"
                        :error-messages="form.errors.get('Actividad_122')"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="ROTAVIRUS"
                        v-model="form.Actividad_127"
                        hide-details="auto"
                        :error="form.errors.has('Actividad_127')"
                        :error-messages="form.errors.get('Actividad_127')"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="DT ADULTO"
                        v-model="form.Actividad_007"
                        hide-details="auto"
                        :error="form.errors.has('Actividad_007')"
                        :error-messages="form.errors.get('Actividad_007')"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="IPV"
                        v-model="form.Actividad_316"
                        hide-details="auto"
                        :error="form.errors.has('Actividad_316')"
                        :error-messages="form.errors.get('Actividad_316')"
                    ></v-text-field>
                </v-col>

                <!-- tres -->
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="PENTAVAL"
                        v-model="form.Actividad_124"
                        hide-details="auto"
                        :error="form.errors.has('Actividad_124')"
                        :error-messages="form.errors.get('Actividad_124')"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="ANTIAMARILICA"
                        v-model="form.Actividad_211"
                        hide-details="auto"
                        :error="form.errors.has('Actividad_211')"
                        :error-messages="form.errors.get('Actividad_211')"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="ANTINEUMOC"
                        v-model="form.Actividad_126"
                        hide-details="auto"
                        :error="form.errors.has('Actividad_126')"
                        :error-messages="form.errors.get('Actividad_126')"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="ANTITETANICA"
                        v-model="form.Actividad_208"
                        hide-details="auto"
                        :error="form.errors.has('Actividad_208')"
                        :error-messages="form.errors.get('Actividad_208')"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="COMPLETAS/EDAD"
                        v-model="form.VacunaCompletasEdad"
                        hide-details="auto"
                        :error="form.errors.has('VacunaCompletasEdad')"
                        :error-messages="form.errors.get('VacunaCompletasEdad')"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="VPH"
                        v-model="form.Actividad_319"
                        hide-details="auto"
                        :error="form.errors.has('Actividad_319')"
                        :error-messages="form.errors.get('Actividad_319')"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="OTRA VACUNA"
                        v-model="form.VacunaOtraVacuna"
                        hide-details="auto"
                        :error="form.errors.has('VacunaOtraVacuna')"
                        :error-messages="form.errors.get('VacunaOtraVacuna')"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="GRUPO RIESGO HVB"
                        v-model="form.Actividad_406"
                        hide-details="auto"
                        :error="form.errors.has('Actividad_406')"
                        :error-messages="form.errors.get('Actividad_406')"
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
