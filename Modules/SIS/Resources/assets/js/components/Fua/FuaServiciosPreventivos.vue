<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            {{ title }}
        </v-card-subtitle>
        <v-card-text>

            <v-row>
                <v-col cols="12" sm="6">
                    <b class="d-flex mb-2">Otras actividades</b>
                    <v-row>
                        <v-col cols="12" sm="4">
                            <v-text-field dense outlined
                                label="Peso"
                                v-model="form.Peso"
                                hide-details="auto"
                                :error="form.errors.has('Peso')"
                                :error-messages="form.errors.get('Peso')"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="4">
                            <v-text-field dense outlined
                                label="Talla"
                                v-model="form.Talla"
                                hide-details="auto"
                                :error="form.errors.has('Talla')"
                                :error-messages="form.errors.get('Talla')"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="4">
                            <v-text-field dense outlined
                                label="Presion"
                                v-model="form.Presion"
                                hide-details="auto"
                                :error="form.errors.has('Presion')"
                                :error-messages="form.errors.get('Presion')"
                            ></v-text-field>
                        </v-col>
                    </v-row>

                    <b class="d-flex my-2">De la Gestante</b>
                    <v-row>
                        <v-col cols="12" sm="4">
                            <v-text-field dense outlined
                                label="CPN(N°)"
                                v-model="form.ges_cpn"
                                hide-details="auto"
                                :error="form.errors.has('ges_cpn')"
                                :error-messages="form.errors.get('ges_cpn')"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="4">
                            <v-text-field dense outlined
                                label="Edad Gest(Sem)"
                                v-model="form.GesEdadGestacional"
                                hide-details="auto"
                                :error="form.errors.has('GesEdadGestacional')"
                                :error-messages="form.errors.get('GesEdadGestacional')"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="4">
                            <v-text-field dense outlined
                                label="Altura Uter(cm)"
                                v-model="form.GesAlturaUterina"
                                hide-details="auto"
                                :error="form.errors.has('GesAlturaUterina')"
                                :error-messages="form.errors.get('GesAlturaUterina')"
                            ></v-text-field>
                        </v-col>

                        <v-col cols="12" sm="6">
                            <v-checkbox3
                                label="Parto Vertical"
                                v-model="form.GesPartoVertical"
                            ></v-checkbox3>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-text-field dense outlined
                                label="Control Puer(N°)"
                                v-model="form.GesNroCtrlPuerperio"
                                hide-details="auto"
                                :error="form.errors.has('GesNroCtrlPuerperio')"
                                :error-messages="form.errors.get('GesNroCtrlPuerperio')"
                            ></v-text-field>
                        </v-col>
                    </v-row>

                    <b class="d-flex my-2">Del recien nacido</b>
                    <v-row>
                        <v-col cols="12" sm="6">
                            <v-text-field dense outlined
                                label="Edad Gest RN(Sem)"
                                v-model="form.RnEdadGestacional"
                                hide-details="auto"
                                :error="form.errors.has('RnEdadGestacional')"
                                :error-messages="form.errors.get('RnEdadGestacional')"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-text-field dense outlined
                                label="Corte Tardio Cordón (2-3 min)"
                                v-model="form.RnCorteTardioCordon"
                                hide-details="auto"
                                :error="form.errors.has('RnCorteTardioCordon')"
                                :error-messages="form.errors.get('RnCorteTardioCordon')"
                            ></v-text-field>
                        </v-col>

                        <v-col cols="12" sm="6">
                            <v-text-field dense outlined
                                label="APGAR 1°"
                                v-model="form.RnApgar1"
                                hide-details="auto"
                                :error="form.errors.has('RnApgar1')"
                                :error-messages="form.errors.get('RnApgar1')"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-text-field dense outlined
                                label="APGAR 2°"
                                v-model="form.RnApgar2"
                                hide-details="auto"
                                :error="form.errors.has('RnApgar2')"
                                :error-messages="form.errors.get('RnApgar2')"
                            ></v-text-field>
                        </v-col>
                    </v-row>
                </v-col>
                <v-col cols="12" sm="6">
                    <b class="d-flex my-2">Gestante | RN | Niño | Adolescente | Joven y adulto | Adulto mayor</b>
                    <v-row>
                        <v-col cols="12" sm="6">
                            <v-text-field dense outlined
                                label="Cred(N°)"
                                v-model="form.TodosNroCred"
                                hide-details="auto"
                                :error="form.errors.has('TodosNroCred')"
                                :error-messages="form.errors.get('TodosNroCred')"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-text-field dense outlined
                                label="Pab(cm)"
                                v-model="form.TodosPab"
                                hide-details="auto"
                                :error="form.errors.has('TodosPab')"
                                :error-messages="form.errors.get('TodosPab')"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-checkbox3
                                label="RN Prematuro"
                                v-model="form.TodosRnPrematuro"
                            ></v-checkbox3>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-checkbox3
                                label="EEDP/TEPSI"
                                v-model="form.TodosTabEedpTepsi"
                            ></v-checkbox3>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-checkbox3
                                label="Bajo peso al nacer"
                                v-model="form.TodosBajoPesoNacer"
                            ></v-checkbox3>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-checkbox3
                                label="Consej. Nutricional"
                                v-model="form.TodosConsejeriaNutricional"
                            ></v-checkbox3>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-checkbox3
                                label="Secuela al nacer"
                                v-model="form.TodosEnfCongenita"
                            ></v-checkbox3>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-checkbox3
                                label="Consej. Integral"
                                v-model="form.TodosConsejeriaIntegral"
                            ></v-checkbox3>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-checkbox3
                                label="N° Fam.Gest/Puerp"
                                v-model="form.TodosNroFamiliaresGest"
                            ></v-checkbox3>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-checkbox3
                                label="IMC(Kg/m2)"
                                v-model="form.TodosImc"
                            ></v-checkbox3>
                        </v-col>
                    </v-row>

                    <b class="d-flex my-2">Jove y adulto</b>
                    <v-row>
                        <v-col cols="12">
                            <v-checkbox3
                                label="Evaluacion integral"
                                v-model="form.JoadEvaluacionIntegral"
                            ></v-checkbox3>
                        </v-col>
                    </v-row>

                    <b class="d-flex my-2">Adulto mayor</b>
                    <v-row>
                        <v-col cols="12" sm="6">
                            <v-text-field dense outlined
                                label="VACAM"
                                v-model="form.AdmaVacam"
                                hide-details="auto"
                                :error="form.errors.has('AdmaVacam')"
                                :error-messages="form.errors.get('AdmaVacam')"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-text-field dense outlined
                                label="Tamizaje"
                                v-model="form.AdmaTamizajeSaludMental"
                                hide-details="auto"
                                :error="form.errors.has('AdmaTamizajeSaludMental')"
                                :error-messages="form.errors.get('AdmaTamizajeSaludMental')"
                            ></v-text-field>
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
        }
    },

    data() {
        return {
            title: 'SERVICIOS PREVENTIVOS',
        }
    }
}
</script>
