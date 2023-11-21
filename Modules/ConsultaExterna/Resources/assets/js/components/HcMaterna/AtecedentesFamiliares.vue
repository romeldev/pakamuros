<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <b>{{  title }}</b>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>

            <v-row>
                <v-col cols="12" sm="6">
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
                                v-model="form[formProp].Alergias"
                                label="Alergias"
                                hide-details="auto"
                                :error="form.errors.has(`${formProp}.Alergias`)"
                                :error-messages="form.errors.get(`${formProp}.Alergias`)"
                            ></v-checkbox>
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense outlined
                                v-model="form[formProp].EnfHipertensEmb"
                                label="Enf.Hipertens.Emb"
                                hide-details="auto"
                                :error="form.errors.has(`${formProp}.EnfHipertensEmb`)"
                                :error-messages="form.errors.get(`${formProp}.EnfHipertensEmb`)"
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
                                v-model="form[formProp].Diabetes"
                                label="Diabetes"
                                hide-details="auto"
                                :error="form.errors.has(`${formProp}.Diabetes`)"
                                :error-messages="form.errors.get(`${formProp}.Diabetes`)"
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
                                v-model="form[formProp].Gemelares"
                                label="Gemelares"
                                hide-details="auto"
                                :error="form.errors.has(`${formProp}.Gemelares`)"
                                :error-messages="form.errors.get(`${formProp}.Gemelares`)"
                            ></v-checkbox>
                        </v-col>
                    </v-row>
                </v-col>

                <v-col cols="12" sm="6">
                    <v-row no-gutters>
                        <v-col cols="12">
                            <v-checkbox dense outlined
                                v-model="form[formProp].Malaria"
                                label="Malaria"
                                hide-details="auto"
                                :error="form.errors.has(`${formProp}.Malaria`)"
                                :error-messages="form.errors.get(`${formProp}.Malaria`)"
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
                                v-model="form[formProp].Hipotiroidismo"
                                label="Hipotiroidismo"
                                hide-details="auto"
                                :error="form.errors.has(`${formProp}.Hipotiroidismo`)"
                                :error-messages="form.errors.get(`${formProp}.Hipotiroidismo`)"
                            ></v-checkbox>
                        </v-col>
                        <v-col cols="12">
                            <v-checkbox dense outlined
                                v-model="form[formProp].Neoplasia"
                                label="Neoplasia"
                                hide-details="auto"
                                :error="form.errors.has(`${formProp}.Neoplasia`)"
                                :error-messages="form.errors.get(`${formProp}.Neoplasia`)"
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
                            <v-textarea dense outlined
                                rows="2"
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
            title: 'Atecedentes Familiares',
        }
    }
}
</script>

<style>

</style>