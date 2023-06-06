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
                        v-model="form.VacunaBcg"
                        hide-details="auto"
                        :error="form.errors.has('VacunaBcg')"
                        :error-messages="form.errors.get('VacunaBcg')"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="DTP"
                        v-model="form.VacunaDtp"
                        hide-details="auto"
                        :error="form.errors.has('VacunaDtp')"
                        :error-messages="form.errors.get('VacunaDtp')"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="APO"
                        v-model="form.VacunaApo"
                        hide-details="auto"
                        :error="form.errors.has('VacunaApo')"
                        :error-messages="form.errors.get('VacunaApo')"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="ASA"
                        v-model="form.VacunaAsa"
                        hide-details="auto"
                        :error="form.errors.has('VacunaAsa')"
                        :error-messages="form.errors.get('VacunaAsa')"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="SPR"
                        v-model="form.VacunaSpr"
                        hide-details="auto"
                        :error="form.errors.has('VacunaSpr')"
                        :error-messages="form.errors.get('VacunaSpr')"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="SR"
                        v-model="form.VacunaSr"
                        hide-details="auto"
                        :error="form.errors.has('VacunaSr')"
                        :error-messages="form.errors.get('VacunaSr')"
                    ></v-text-field>
                </v-col>

                <!-- dos -->
                 <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="HVB"
                        v-model="form.VacunaHvb"
                        hide-details="auto"
                        :error="form.errors.has('VacunaHvb')"
                        :error-messages="form.errors.get('VacunaHvb')"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="INFLUENZA"
                        v-model="form.VacunaInfluenza"
                        hide-details="auto"
                        :error="form.errors.has('VacunaInfluenza')"
                        :error-messages="form.errors.get('VacunaInfluenza')"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="PAROTID"
                        v-model="form.VacunaParotid"
                        hide-details="auto"
                        :error="form.errors.has('VacunaParotid')"
                        :error-messages="form.errors.get('VacunaParotid')"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="RUBEOLA"
                        v-model="form.VacunaRubeola"
                        hide-details="auto"
                        :error="form.errors.has('VacunaRubeola')"
                        :error-messages="form.errors.get('VacunaRubeola')"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="ROTAVIRUS"
                        v-model="form.VacunaRotavirus"
                        hide-details="auto"
                        :error="form.errors.has('VacunaRotavirus')"
                        :error-messages="form.errors.get('VacunaRotavirus')"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="DT ADULTO"
                        v-model="form.VacunaDtAdulto"
                        hide-details="auto"
                        :error="form.errors.has('VacunaDtAdulto')"
                        :error-messages="form.errors.get('VacunaDtAdulto')"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="IPV"
                        v-model="form.VacunaIpv"
                        hide-details="auto"
                        :error="form.errors.has('VacunaIpv')"
                        :error-messages="form.errors.get('VacunaIpv')"
                    ></v-text-field>
                </v-col>

                <!-- tres -->
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="PENTAVAL"
                        v-model="form.VacunaPentaval"
                        hide-details="auto"
                        :error="form.errors.has('VacunaPentaval')"
                        :error-messages="form.errors.get('VacunaPentaval')"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="ANTIAMARILICA"
                        v-model="form.VacunaAntiamarilica"
                        hide-details="auto"
                        :error="form.errors.has('VacunaAntiamarilica')"
                        :error-messages="form.errors.get('VacunaAntiamarilica')"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="ANTINEUMOC"
                        v-model="form.VacunaAntineumoc"
                        hide-details="auto"
                        :error="form.errors.has('VacunaAntineumoc')"
                        :error-messages="form.errors.get('VacunaAntineumoc')"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        label="ANTITETANICA"
                        v-model="form.VacunaAntitetanica"
                        hide-details="auto"
                        :error="form.errors.has('VacunaAntitetanica')"
                        :error-messages="form.errors.get('VacunaAntitetanica')"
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
                        v-model="form.VacunaVph"
                        hide-details="auto"
                        :error="form.errors.has('VacunaVph')"
                        :error-messages="form.errors.get('VacunaVph')"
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
                        v-model="form.VacunaGruposRiesgoHvb"
                        hide-details="auto"
                        :error="form.errors.has('VacunaGruposRiesgoHvb')"
                        :error-messages="form.errors.get('VacunaGruposRiesgoHvb')"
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
