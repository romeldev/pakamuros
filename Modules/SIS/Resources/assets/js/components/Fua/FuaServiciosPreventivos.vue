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
                                v-model="form.Actividad_003"
                                hide-details="auto"
                                :error="form.errors.has('Actividad_003')"
                                :error-messages="form.errors.get('Actividad_003')"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="4">
                            <v-text-field dense outlined
                                label="Talla"
                                v-model="form.Actividad_004"
                                hide-details="auto"
                                :error="form.errors.has('Actividad_004')"
                                :error-messages="form.errors.get('Actividad_004')"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="4">
                            <v-text-field dense outlined
                                label="P.A(mmHg)"
                                v-model="form.Actividad_901_301"
                                hide-details="auto"
                                :error="form.errors.has('Actividad_901_301')"
                                :error-messages="form.errors.get('Actividad_901_301')"
                            ></v-text-field>
                        </v-col>
                    </v-row>

                    <b class="d-flex my-2">De la Gestante</b>
                    <v-row>
                        <v-col cols="12" sm="4">
                            <v-text-field dense outlined
                                label="CPN(N°)"
                                v-model="form.Actividad_300"
                                hide-details="auto"
                                :error="form.errors.has('Actividad_300')"
                                :error-messages="form.errors.get('Actividad_300')"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="4">
                            <v-text-field dense outlined
                                label="Edad Gest(Sem)"
                                v-model="form.Actividad_005"
                                hide-details="auto"
                                :error="form.errors.has('Actividad_005')"
                                :error-messages="form.errors.get('Actividad_005')"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="4">
                            <v-text-field dense outlined
                                label="Altura Uter(cm)"
                                v-model="form.Actividad_010"
                                hide-details="auto"
                                :error="form.errors.has('Actividad_010')"
                                :error-messages="form.errors.get('Actividad_010')"
                            ></v-text-field>
                        </v-col>

                        <v-col cols="12" sm="6">
                            <v-checkbox3
                                label="Parto Vertical"
                                v-model="form.Actividad_408"
                            ></v-checkbox3>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-text-field dense outlined
                                label="Control Puer(N°)"
                                v-model="form.Actividad_209"
                                hide-details="auto"
                                :error="form.errors.has('Actividad_209')"
                                :error-messages="form.errors.get('Actividad_209')"
                            ></v-text-field>
                        </v-col>
                    </v-row>

                    <b class="d-flex my-2">Del recien nacido</b>
                    <v-row>
                        <v-col cols="12" sm="6">
                            <v-text-field dense outlined
                                label="Edad Gest RN(Sem)"
                                v-model="form.Actividad_304"
                                hide-details="auto"
                                :error="form.errors.has('Actividad_304')"
                                :error-messages="form.errors.get('Actividad_304')"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-text-field dense outlined
                                label="Corte Tardio Cordón (2-3 min)"
                                v-model="form.Actividad_409"
                                hide-details="auto"
                                :error="form.errors.has('Actividad_409')"
                                :error-messages="form.errors.get('Actividad_409')"
                            ></v-text-field>
                        </v-col>

                        <v-col cols="12" sm="6">
                            <v-text-field dense outlined
                                label="APGAR 1°"
                                v-model="form.Actividad_305"
                                hide-details="auto"
                                :error="form.errors.has('Actividad_305')"
                                :error-messages="form.errors.get('Actividad_305')"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-text-field dense outlined
                                label="APGAR 2°"
                                v-model="form.Actividad_306"
                                hide-details="auto"
                                :error="form.errors.has('Actividad_306')"
                                :error-messages="form.errors.get('Actividad_306')"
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
                                v-model="form.Actividad_120"
                                hide-details="auto"
                                :error="form.errors.has('Actividad_120')"
                                :error-messages="form.errors.get('Actividad_120')"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-text-field dense outlined
                                label="Pab(cm)"
                                v-model="form.Actividad_015"
                                hide-details="auto"
                                :error="form.errors.has('Actividad_015')"
                                :error-messages="form.errors.get('Actividad_015')"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-checkbox3
                                label="RN Prematuro"
                                v-model="form.Actividad_019"
                            ></v-checkbox3>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-checkbox3
                                label="EEDP/TEPSI"
                                v-model="form.Actividad_312"
                            ></v-checkbox3>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-checkbox3
                                label="Bajo peso al nacer"
                                v-model="form.Actividad_020"
                            ></v-checkbox3>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-checkbox3
                                label="Consej. Nutricional"
                                v-model="form.Actividad_307"
                            ></v-checkbox3>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-checkbox3
                                label="Secuela al nacer"
                                v-model="form.Actividad_021"
                            ></v-checkbox3>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-checkbox3
                                label="Consej. Integral"
                                v-model="form.Actividad_013"
                            ></v-checkbox3>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-checkbox3
                                label="N° Fam.Gest/Puerp"
                                v-model="form.Actividad_404"
                            ></v-checkbox3>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-checkbox3
                                label="IMC(Kg/m2)"
                                v-model="form.Actividad_014"
                            ></v-checkbox3>
                        </v-col>
                    </v-row>

                    <b class="d-flex my-2">Jove y adulto</b>
                    <v-row>
                        <v-col cols="12">
                            <v-checkbox3
                                label="Evaluacion integral"
                                v-model="form.Actividad_401"
                            ></v-checkbox3>
                        </v-col>
                    </v-row>

                    <b class="d-flex my-2">Adulto mayor</b>
                    <v-row>
                        <v-col cols="12" sm="6">
                            <v-text-field dense outlined
                                label="VACAM"
                                v-model="form.Actividad_018"
                                hide-details="auto"
                                :error="form.errors.has('Actividad_018')"
                                :error-messages="form.errors.get('Actividad_018')"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-text-field dense outlined
                                label="Tamizaje"
                                v-model="form.Actividad_407"
                                hide-details="auto"
                                :error="form.errors.has('Actividad_407')"
                                :error-messages="form.errors.get('Actividad_407')"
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
