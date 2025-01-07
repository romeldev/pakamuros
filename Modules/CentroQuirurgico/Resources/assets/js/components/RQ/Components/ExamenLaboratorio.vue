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
                        <v-col cols="12" md="6">
                            <v-text-field dense outlined rows="1" label="Hb"
                                v-model="form.Laboratorio.Hemoglobina.Resultado"
                                :hint="form.Laboratorio.Hemoglobina.FechaCreacion" persistent-hint hide-details="auto"
                                :error="form.errors.has('Laboratorio.Hemoglobina')"
                                :error-messages="form.errors.get('Laboratorio.Hemoglobina')" :readonly="readonly">
                            </v-text-field>
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-text-field dense outlined rows="1" label="Htto"
                                v-model="form.Laboratorio.Hematocrito.Resultado"
                                :hint="form.Laboratorio.Hematocrito.FechaCreacion" persistent-hint hide-details="auto"
                                :error="form.errors.has('Laboratorio.Hematocrito')"
                                :error-messages="form.errors.get('Laboratorio.Hematocrito')" :readonly="readonly">
                            </v-text-field>
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-text-field dense outlined rows="1" label="Plaq"
                                v-model="form.Laboratorio.Plaquetas.Resultado"
                                :hint="form.Laboratorio.Plaquetas.FechaCreacion" persistent-hint hide-details="auto"
                                :error="form.errors.has('Laboratorio.Plaquetas')"
                                :error-messages="form.errors.get('Laboratorio.Plaquetas')" :readonly="readonly">
                            </v-text-field>
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-text-field dense outlined rows="1" label="GS"
                                v-model="form.Laboratorio.GrupoSanguineo.Resultado"
                                :hint="form.Laboratorio.GrupoSanguineo.FechaCreacion" persistent-hint
                                hide-details="auto" :error="form.errors.has('Laboratorio.GrupoSanguineo')"
                                :error-messages="form.errors.get('Laboratorio.GrupoSanguineo')" :readonly="readonly">
                            </v-text-field>
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-text-field dense outlined rows="1" label="RH"
                                v-model="form.Laboratorio.FactorRH.Resultado"
                                :hint="form.Laboratorio.FactorRH.FechaCreacion" persistent-hint hide-details="auto"
                                :error="form.errors.has('Laboratorio.FactorRH')"
                                :error-messages="form.errors.get('Laboratorio.FactorRH')" :readonly="readonly">
                            </v-text-field>
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-text-field dense outlined rows="1" label="TP"
                                v-model="form.Laboratorio.TiempoProtrombina.Resultado"
                                :hint="form.Laboratorio.TiempoProtrombina.FechaCreacion" persistent-hint
                                hide-details="auto" :error="form.errors.has('Laboratorio.TiempoProtrombina')"
                                :error-messages="form.errors.get('Laboratorio.TiempoProtrombina')" :readonly="readonly">
                            </v-text-field>
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-text-field dense outlined rows="1" label="TTPA"
                                v-model="form.Laboratorio.TiempoTromboplastina.Resultado"
                                :hint="form.Laboratorio.TiempoTromboplastina.FechaCreacion" persistent-hint
                                hide-details="auto" :error="form.errors.has('Laboratorio.TiempoTromboplastina')"
                                :error-messages="form.errors.get('Laboratorio.TiempoTromboplastina')"
                                :readonly="readonly">
                            </v-text-field>
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-text-field dense outlined rows="1" label="INR" v-model="form.Laboratorio.INR.Resultado"
                                :hint="form.Laboratorio.INR.FechaCreacion" persistent-hint hide-details="auto"
                                :error="form.errors.has('Laboratorio.INR')"
                                :error-messages="form.errors.get('Laboratorio.INR')" :readonly="readonly">
                            </v-text-field>
                        </v-col>
                    </v-row>
                </v-col>
                <v-col cols="12" md="6">
                    <v-row dense>
                        <v-col cols="12" md="6">
                            <v-text-field dense outlined rows="1" label="Glucosa"
                                v-model="form.Laboratorio.Glucosa.Resultado"
                                :hint="form.Laboratorio.Glucosa.FechaCreacion" persistent-hint hide-details="auto"
                                :error="form.errors.has('Laboratorio.Glucosa')"
                                :error-messages="form.errors.get('Laboratorio.Glucosa')" :readonly="readonly">
                            </v-text-field>
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-text-field dense outlined rows="1" label="Urea" v-model="form.Laboratorio.Urea.Resultado"
                                :hint="form.Laboratorio.Urea.FechaCreacion" persistent-hint hide-details="auto"
                                :error="form.errors.has('Laboratorio.Urea')"
                                :error-messages="form.errors.get('Laboratorio.Urea')" :readonly="readonly">
                            </v-text-field>
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-text-field dense outlined rows="1" label="Creatinina"
                                v-model="form.Laboratorio.Creatinina.Resultado"
                                :hint="form.Laboratorio.Creatinina.FechaCreacion" persistent-hint hide-details="auto"
                                :error="form.errors.has('Laboratorio.Creatinina')"
                                :error-messages="form.errors.get('Laboratorio.Creatinina')" :readonly="readonly">
                            </v-text-field>
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-text-field dense outlined rows="1" label="Sodio"
                                v-model="form.Laboratorio.Sodio.Resultado" :hint="form.Laboratorio.Sodio.FechaCreacion"
                                persistent-hint hide-details="auto" :error="form.errors.has('Laboratorio.Sodio')"
                                :error-messages="form.errors.get('Laboratorio.Sodio')" :readonly="readonly">
                            </v-text-field>
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-text-field dense outlined rows="1" label="Potasio"
                                v-model="form.Laboratorio.Potasio.Resultado"
                                :hint="form.Laboratorio.Potasio.FechaCreacion" persistent-hint hide-details="auto"
                                :error="form.errors.has('Laboratorio.Potasio')"
                                :error-messages="form.errors.get('Laboratorio.Potasio')" :readonly="readonly">
                            </v-text-field>
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-text-field dense outlined rows="1" label="Cloro"
                                v-model="form.Laboratorio.Cloro.Resultado" :hint="form.Laboratorio.Cloro.FechaCreacion"
                                persistent-hint hide-details="auto" :error="form.errors.has('Laboratorio.Cloro')"
                                :error-messages="form.errors.get('Laboratorio.Cloro')" :readonly="readonly">
                            </v-text-field>
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-text-field dense outlined rows="1" label="VIH" v-model="form.Laboratorio.VIH.Resultado"
                                :hint="form.Laboratorio.VIH.FechaCreacion" persistent-hint hide-details="auto"
                                :error="form.errors.has('Laboratorio.VIH')"
                                :error-messages="form.errors.get('Laboratorio.VIH')" :readonly="readonly">
                            </v-text-field>
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-text-field dense outlined rows="1" label="AgHVB"
                                v-model="form.Laboratorio.HepatitisB.Resultado"
                                :hint="form.Laboratorio.HepatitisB.FechaCreacion" persistent-hint hide-details="auto"
                                :error="form.errors.has('Laboratorio.HepatitisB')"
                                :error-messages="form.errors.get('Laboratorio.HepatitisB')" :readonly="readonly">
                            </v-text-field>
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-text-field dense outlined rows="1" label="VDRL"
                                v-model="form.Laboratorio.Sifilis.Resultado"
                                :hint="form.Laboratorio.Sifilis.FechaCreacion" persistent-hint hide-details="auto"
                                :error="form.errors.has('Laboratorio.Sifilis')"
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
