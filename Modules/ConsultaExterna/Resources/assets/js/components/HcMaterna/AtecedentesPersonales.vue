<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <b>{{  title }}</b>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row>
                <v-col cols="12" sm="4">
                    <v-row no-gutters>
                        <v-col cols="12">
                            <v-checkbox dense outlined
                                v-model="form[formProp].Ninguna"
                                label="Ninguna"
                                hide-details="auto"
                                :error="form.errors.has(`${formProp}.Ninguna`)"
                                :error-messages="form.errors.get(`${formProp}.Ninguna`)"
                            ></v-checkbox>
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense outlined
                                v-model="form[formProp].AbortoHabitual"
                                label="Aborto Habitual"
                                hide-details="auto"
                                :error="form.errors.has(`${formProp}.AbortoHabitual`)"
                                :error-messages="form.errors.get(`${formProp}.AbortoHabitual`)"
                            ></v-checkbox>
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense outlined
                                v-model="form[formProp].Alcoholismo"
                                label="Alcoholismo"
                                hide-details="auto"
                                :error="form.errors.has(`${formProp}.Alcoholismo`)"
                                :error-messages="form.errors.get(`${formProp}.Alcoholismo`)"
                            ></v-checkbox>
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense outlined
                                v-model="form[formProp].AlergiaMedicamentos"
                                label="Alergia a medica."
                                hide-details="auto"
                                :error="form.errors.has(`${formProp}.AlergiaMedicamentos`)"
                                :error-messages="form.errors.get(`${formProp}.AlergiaMedicamentos`)"
                            ></v-checkbox>
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense outlined
                                v-model="form[formProp].Violencia"
                                label="Violencia"
                                hide-details="auto"
                                :error="form.errors.has(`${formProp}.Violencia`)"
                                :error-messages="form.errors.get(`${formProp}.Violencia`)"
                            ></v-checkbox>
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense outlined
                                v-model="form[formProp].AsmaBronquial"
                                label="Asma bronquial"
                                hide-details="auto"
                                :error="form.errors.has(`${formProp}.AsmaBronquial`)"
                                :error-messages="form.errors.get(`${formProp}.AsmaBronquial`)"
                            ></v-checkbox>
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense outlined
                                v-model="form[formProp].Cardiopatia"
                                label="Cardiopatía"
                                hide-details="auto"
                                :error="form.errors.has(`${formProp}.Cardiopatia`)"
                                :error-messages="form.errors.get(`${formProp}.Cardiopatia`)"
                            ></v-checkbox>
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense outlined
                                v-model="form[formProp].CirugiaPelvUterina"
                                label="Cirugia Pelv/Uter"
                                hide-details="auto"
                                :error="form.errors.has(`${formProp}.CirugiaPelvUterina`)"
                                :error-messages="form.errors.get(`${formProp}.CirugiaPelvUterina`)"
                            ></v-checkbox>
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense outlined
                                v-model="form[formProp].Diabetes"
                                label="Diabetes"
                                hide-details="auto"
                                :error="form.errors.has(`${formProp}.Diabetes`)"
                                :error-messages="form.errors.get(`${formProp}.Diabetes`)"
                            ></v-checkbox>
                        </v-col>
                    </v-row>
                </v-col>

                <v-col cols="12" sm="4">
                    <v-row no-gutters>
                        <v-col cols="12">
                            <v-checkbox dense outlined
                                v-model="form[formProp].Eclampsia"
                                label="Eclampsia"
                                hide-details="auto"
                                :error="form.errors.has(`${formProp}.Eclampsia`)"
                                :error-messages="form.errors.get(`${formProp}.Eclampsia`)"
                            ></v-checkbox>
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense outlined
                                v-model="form[formProp].EnfCongenitas"
                                label="Enf.Congenitas"
                                hide-details="auto"
                                :error="form.errors.has(`${formProp}.EnfCongenitas`)"
                                :error-messages="form.errors.get(`${formProp}.EnfCongenitas`)"
                            ></v-checkbox>
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense outlined
                                v-model="form[formProp].EnfInfecciosas"
                                label="Enf.Infecciosas"
                                hide-details="auto"
                                :error="form.errors.has(`${formProp}.EnfInfecciosas`)"
                                :error-messages="form.errors.get(`${formProp}.EnfInfecciosas`)"
                            ></v-checkbox>
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense outlined
                                v-model="form[formProp].Epilepsia"
                                label="Epilepsia"
                                hide-details="auto"
                                :error="form.errors.has(`${formProp}.Epilepsia`)"
                                :error-messages="form.errors.get(`${formProp}.Epilepsia`)"
                            ></v-checkbox>
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense outlined
                                v-model="form[formProp].HemorraPostParto"
                                label="Hemorra.Postparto"
                                hide-details="auto"
                                :error="form.errors.has(`${formProp}.HemorraPostParto`)"
                                :error-messages="form.errors.get(`${formProp}.HemorraPostParto`)"
                            ></v-checkbox>
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense outlined
                                v-model="form[formProp].HipertensionArterial"
                                label="Hipertens.Arterial"
                                hide-details="auto"
                                :error="form.errors.has(`${formProp}.HipertensionArterial`)"
                                :error-messages="form.errors.get(`${formProp}.HipertensionArterial`)"
                            ></v-checkbox>
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense outlined
                                v-model="form[formProp].HojaCoca"
                                label="Hoja coca"
                                hide-details="auto"
                                :error="form.errors.has(`${formProp}.HojaCoca`)"
                                :error-messages="form.errors.get(`${formProp}.HojaCoca`)"
                            ></v-checkbox>
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense outlined
                                v-model="form[formProp].Infertilidad"
                                label="Infertilidad"
                                hide-details="auto"
                                :error="form.errors.has(`${formProp}.Infertilidad`)"
                                :error-messages="form.errors.get(`${formProp}.Infertilidad`)"
                            ></v-checkbox>
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense outlined
                                v-model="form[formProp].Neoplasias"
                                label="Neoplasias"
                                hide-details="auto"
                                :error="form.errors.has(`${formProp}.Neoplasias`)"
                                :error-messages="form.errors.get(`${formProp}.Neoplasias`)"
                            ></v-checkbox>
                        </v-col>
                    </v-row>
                </v-col>

                <v-col cols="12" sm="4">
                    <v-row no-gutters>
                        <v-col cols="12">
                            <v-checkbox dense outlined
                                v-model="form[formProp].OtrasDrogas"
                                label="Otras drogas"
                                hide-details="auto"
                                :error="form.errors.has(`${formProp}.OtrasDrogas`)"
                                :error-messages="form.errors.get(`${formProp}.OtrasDrogas`)"
                            ></v-checkbox>
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense outlined
                                v-model="form[formProp].PartoProlog"
                                label="Parto prolog."
                                hide-details="auto"
                                :error="form.errors.has(`${formProp}.PartoProlog`)"
                                :error-messages="form.errors.get(`${formProp}.PartoProlog`)"
                            ></v-checkbox>
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense outlined
                                v-model="form[formProp].Preeclampsia"
                                label="Preeclampsia"
                                hide-details="auto"
                                :error="form.errors.has(`${formProp}.Preeclampsia`)"
                                :error-messages="form.errors.get(`${formProp}.Preeclampsia`)"
                            ></v-checkbox>
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense outlined
                                v-model="form[formProp].Prematuridad"
                                label="Prematuridad"
                                hide-details="auto"
                                :error="form.errors.has(`${formProp}.Prematuridad`)"
                                :error-messages="form.errors.get(`${formProp}.Prematuridad`)"
                            ></v-checkbox>
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense outlined
                                v-model="form[formProp].RetenPlacenta"
                                label="Reten.Placenta"
                                hide-details="auto"
                                :error="form.errors.has(`${formProp}.RetenPlacenta`)"
                                :error-messages="form.errors.get(`${formProp}.RetenPlacenta`)"
                            ></v-checkbox>
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense outlined
                                v-model="form[formProp].Tabaco"
                                label="Tabaco"
                                hide-details="auto"
                                :error="form.errors.has(`${formProp}.Tabaco`)"
                                :error-messages="form.errors.get(`${formProp}.Tabaco`)"
                            ></v-checkbox>
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense outlined
                                v-model="form[formProp].TbcPulmonar"
                                label="TBC Pulmonar"
                                hide-details="auto"
                                :error="form.errors.has(`${formProp}.TbcPulmonar`)"
                                :error-messages="form.errors.get(`${formProp}.TbcPulmonar`)"
                            ></v-checkbox>
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense outlined
                                v-model="form[formProp].TranstormMentales"
                                label="Transtorm.Mentales"
                                hide-details="auto"
                                :error="form.errors.has(`${formProp}.TranstormMentales`)"
                                :error-messages="form.errors.get(`${formProp}.TranstormMentales`)"
                            ></v-checkbox>
                        </v-col>
                        <v-col cols="12">
                            <v-textarea dense outlined
                                rows="1"
                                v-model="form[formProp].Otros"
                                label="Otros"
                                hide-details="auto"
                                :error="form.errors.has(`${formProp}.Otros`)"
                                :error-messages="form.errors.get(`${formProp}.Otros`)"
                            ></v-textarea>
                        </v-col>
                    </v-row>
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
            required: true
        },
        formProp: {
            type: String,
            required: true
        }
    },

    data() {
        return {
            title: 'Atecedentes Personales',
        }
    }
}
</script>

<style>

</style>