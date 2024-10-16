<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{ icon }}</v-icon>
            <b class="mt-1">{{ title }}</b>
        </v-card-subtitle>
        <!-- <v-divider class="ma-0"></v-divider> -->
        <v-card-text>
            <v-row>
                <v-col cols="12" md="6">
                    <v-row dense>
                        <v-col cols="6" md="6">
                            <v-text-field dense outlined rows="1" label="Hb" v-model="form.Laboratorio.Hemoglobina"
                                hide-details="auto" :error="form.errors.has('Laboratorio.Hemoglobina')" clearable
                                :error-messages="form.errors.get('Laboratorio.Hemoglobina')" :readonly="readonly">
                            </v-text-field>
                        </v-col>
                        <v-col cols="6" md="6">
                            <v-text-field dense outlined rows="1" label="Htto" v-model="form.Laboratorio.Hematocrito"
                                hide-details="auto" :error="form.errors.has('Laboratorio.Hematocrito')" clearable
                                :error-messages="form.errors.get('Laboratorio.Hematocrito')" :readonly="readonly">
                            </v-text-field>
                        </v-col>
                        <v-col cols="6" md="6">
                            <v-text-field dense outlined rows="1" label="Plaq" v-model="form.Laboratorio.Plaquetas"
                                hide-details="auto" :error="form.errors.has('Laboratorio.Plaquetas')" clearable
                                :error-messages="form.errors.get('Laboratorio.Plaquetas')" :readonly="readonly">
                            </v-text-field>
                        </v-col>
                        <v-col cols="6" md="6">
                            <v-text-field dense outlined rows="1" label="GS" v-model="form.Laboratorio.GrupoSanguineo"
                                hide-details="auto" :error="form.errors.has('Laboratorio.GrupoSanguineo')" clearable
                                :error-messages="form.errors.get('Laboratorio.GrupoSanguineo')" :readonly="readonly">
                            </v-text-field>
                        </v-col>
                        <v-col cols="6" md="6">
                            <v-text-field dense outlined rows="1" label="RH" v-model="form.Laboratorio.FactorRH"
                                hide-details="auto" :error="form.errors.has('Laboratorio.FactorRH')" clearable
                                :error-messages="form.errors.get('Laboratorio.FactorRH')" :readonly="readonly">
                            </v-text-field>
                        </v-col>
                        <v-col cols="6" md="6">
                            <v-text-field dense outlined rows="1" label="TP"
                                v-model="form.Laboratorio.TiempoProtrombina" hide-details="auto"
                                :error="form.errors.has('Laboratorio.TiempoProtrombina')" clearable
                                :error-messages="form.errors.get('Laboratorio.TiempoProtrombina')" :readonly="readonly">
                            </v-text-field>
                        </v-col>
                        <v-col cols="6" md="6">
                            <v-text-field dense outlined rows="1" label="TTPA"
                                v-model="form.Laboratorio.TiempoTromboplastina" hide-details="auto"
                                :error="form.errors.has('Laboratorio.TiempoTromboplastina')" clearable
                                :error-messages="form.errors.get('Laboratorio.TiempoTromboplastina')"
                                :readonly="readonly">
                            </v-text-field>
                        </v-col>
                        <v-col cols="6" md="6">
                            <v-text-field dense outlined rows="1" label="INR" v-model="form.Laboratorio.INR"
                                hide-details="auto" :error="form.errors.has('Laboratorio.INR')" clearable
                                :error-messages="form.errors.get('Laboratorio.INR')" :readonly="readonly">
                            </v-text-field>
                        </v-col>
                    </v-row>
                </v-col>
                <v-col cols="12" md="6">
                    <v-row dense>
                        <v-col cols="6" md="6">
                            <v-text-field dense outlined rows="1" label="Glucosa" v-model="form.Laboratorio.Glucosa"
                                hide-details="auto" :error="form.errors.has('Laboratorio.Glucosa')" clearable
                                :error-messages="form.errors.get('Laboratorio.Glucosa')" :readonly="readonly">
                            </v-text-field>
                        </v-col>
                        <v-col cols="6" md="6">
                            <v-text-field dense outlined rows="1" label="Úrea" v-model="form.Laboratorio.Urea"
                                hide-details="auto" :error="form.errors.has('Laboratorio.Urea')" clearable
                                :error-messages="form.errors.get('Laboratorio.Urea')" :readonly="readonly">
                            </v-text-field>
                        </v-col>
                        <v-col cols="6" md="6">
                            <v-text-field dense outlined rows="1" label="Creatinina"
                                v-model="form.Laboratorio.Creatinina" hide-details="auto"
                                :error="form.errors.has('Laboratorio.Creatinina')" clearable
                                :error-messages="form.errors.get('Laboratorio.Creatinina')" :readonly="readonly">
                            </v-text-field>
                        </v-col>
                        <v-col cols="6" md="6">
                            <v-text-field dense outlined rows="1" label="Sodio" v-model="form.Laboratorio.Sodio"
                                hide-details="auto" :error="form.errors.has('Laboratorio.Sodio')" clearable
                                :error-messages="form.errors.get('Laboratorio.Sodio')" :readonly="readonly">
                            </v-text-field>
                        </v-col>
                        <v-col cols="6" md="6">
                            <v-text-field dense outlined rows="1" label="Potasio" v-model="form.Laboratorio.Potasio"
                                hide-details="auto" :error="form.errors.has('Laboratorio.Potasio')" clearable
                                :error-messages="form.errors.get('Laboratorio.Potasio')" :readonly="readonly">
                            </v-text-field>
                        </v-col>
                        <v-col cols="6" md="6">
                            <v-text-field dense outlined rows="1" label="Cloro" v-model="form.Laboratorio.Cloro"
                                hide-details="auto" :error="form.errors.has('Laboratorio.Cloro')" clearable
                                :error-messages="form.errors.get('Laboratorio.Cloro')" :readonly="readonly">
                            </v-text-field>
                        </v-col>
                        <v-col cols="6" md="6">
                            <v-text-field dense outlined rows="1" label="VIH" v-model="form.Laboratorio.VIH"
                                hide-details="auto" :error="form.errors.has('Laboratorio.VIH')" clearable
                                :error-messages="form.errors.get('Laboratorio.VIH')" :readonly="readonly">
                            </v-text-field>
                        </v-col>
                        <v-col cols="6" md="6">
                            <v-text-field dense outlined rows="1" label="AgHVB" v-model="form.Laboratorio.HepatitisB"
                                hide-details="auto" :error="form.errors.has('Laboratorio.HepatitisB')" clearable
                                :error-messages="form.errors.get('Laboratorio.HepatitisB')" :readonly="readonly">
                            </v-text-field>
                        </v-col>
                        <v-col cols="6" md="6">
                            <v-text-field dense outlined rows="1" label="VDRL" v-model="form.Laboratorio.Sifilis"
                                hide-details="auto" :error="form.errors.has('Laboratorio.Sifilis')" clearable
                                :error-messages="form.errors.get('Laboratorio.Sifilis')" :readonly="readonly">
                            </v-text-field>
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
        readonly: { type: Boolean },
        form: { type: Object },
    },

    data() {
        return {
            icon: 'mdi-flask-plus',
            title: 'LABORATORIO',
        }
    },
}
</script>

<style></style>
